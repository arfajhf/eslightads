<?php
/**
 * =========================================================================
 * FILE: includes/job-store.php
 * FUNGSI: Penyimpanan & pemantauan job Auto Post.
 *
 * Menggantikan transient `tigerroi_job_*` sebagai sumber kebenaran, karena
 * transient tidak bisa memberi tiga hal yang dibutuhkan monitoring:
 *   1. Log progresif — transient lama hanya ditulis di akhir proses, sehingga
 *      polling saat `running` selalu mengembalikan `logs: []`.
 *   2. Heartbeat — tanpa `updated_at` yang di-update berkala, job yang PHP
 *      process-nya mati (timeout FPM / OOM / restart) menggantung di status
 *      `running` sampai transient kedaluwarsa.
 *   3. Enumerasi — pada instalasi ber-Redis (`wp_using_ext_object_cache()`)
 *      transient tidak tersimpan di tabel options, jadi tidak bisa di-list.
 *
 * Data berumur pendek tapi wajib bisa di-query → MySQL, sejalan dengan alasan
 * tabel `tgrroi_behaviour` (lihat CLAUDE.md).
 * =========================================================================
 */

if (!defined('ABSPATH')) {
    exit;
}

if (!class_exists('TigerROI_AutoPost_Jobs')) {

    class TigerROI_AutoPost_Jobs {

        /** Nama tabel tanpa prefix. */
        const TABLE_SUFFIX = 'autopost_jobs';

        /** Guard agar dbDelta tidak dijalankan tiap request. */
        const TABLE_FLAG = 'tigerroi_autopost_jobs_table_ok';

        /** Batas jumlah baris log yang disimpan per job. */
        const MAX_LOG_LINES = 500;

        /**
         * Tahapan proses + bobot progres. Dipakai untuk menjawab
         * "job ini lagi ngapain?" saat status masih `running`.
         */
        public static function stages() {
            return [
                'queued'         => ['label' => 'Menunggu diproses',            'progress' => 0],
                'ai_request'     => ['label' => 'Meminta artikel ke AI',        'progress' => 10],
                'ai_parsing'     => ['label' => 'Memproses jawaban AI',         'progress' => 45],
                'saving_post'    => ['label' => 'Menyimpan artikel ke WordPress','progress' => 60],
                'featured_image' => ['label' => 'Mengambil featured image',     'progress' => 75],
                'tagging'        => ['label' => 'Memasang tag & kategori',      'progress' => 90],
                'finished'       => ['label' => 'Selesai',                      'progress' => 100],
                'failed'         => ['label' => 'Gagal',                        'progress' => 100],
                'stalled'        => ['label' => 'Berhenti tanpa kabar',         'progress' => 100],
            ];
        }

        public static function table() {
            global $wpdb;
            return $wpdb->prefix . TIGERROI_DB_PREFIX . self::TABLE_SUFFIX;
        }

        /**
         * Ambang job dianggap mati. Gap terpanjang yang wajar antar-heartbeat
         * adalah satu panggilan AI (timeout 120 dtk) + jeda retry (~9 dtk),
         * jadi 300 dtk memberi margin ~2,3x.
         */
        public static function stale_seconds() {
            $seconds = (int) apply_filters('tigerroi_autopost_stale_seconds', 300);
            return $seconds > 30 ? $seconds : 300;
        }

        /** Berapa lama baris job disimpan sebelum dibersihkan cron. */
        public static function ttl_seconds() {
            $seconds = (int) apply_filters('tigerroi_autopost_job_ttl', DAY_IN_SECONDS);
            return $seconds > 300 ? $seconds : DAY_IN_SECONDS;
        }

        public static function ensure_table() {
            if (get_transient(self::TABLE_FLAG)) return;

            global $wpdb;
            $table = self::table();

            require_once ABSPATH . 'wp-admin/includes/upgrade.php';
            $charset_collate = $wpdb->get_charset_collate();

            dbDelta("CREATE TABLE {$table} (
                id bigint NOT NULL AUTO_INCREMENT,
                job_id varchar(64) NOT NULL,
                source varchar(20) NOT NULL DEFAULT 'rest',
                status varchar(20) NOT NULL DEFAULT 'queued',
                stage varchar(40) NOT NULL DEFAULT 'queued',
                progress tinyint(3) NOT NULL DEFAULT '0',
                keyword varchar(255) DEFAULT NULL,
                message text,
                logs longtext,
                final_payload longtext,
                post_id bigint NOT NULL DEFAULT '0',
                created_at int NOT NULL DEFAULT '0',
                updated_at int NOT NULL DEFAULT '0',
                expires_at int NOT NULL DEFAULT '0',
                PRIMARY KEY  (id),
                UNIQUE KEY uq_job (job_id),
                KEY idx_status_updated (status, updated_at),
                KEY idx_expires (expires_at),
                KEY idx_created (created_at)
            ) {$charset_collate};");

            set_transient(self::TABLE_FLAG, 1, WEEK_IN_SECONDS);
        }

        public static function generate_id() {
            if (function_exists('random_bytes')) {
                try {
                    return bin2hex(random_bytes(8));
                } catch (Exception $e) {
                    // jatuh ke uniqid di bawah
                }
            }
            return substr(md5(uniqid('tgrroi', true)), 0, 16);
        }

        /**
         * Daftarkan job baru. Dipanggil SEBELUM response dini dikirim ke klien
         * supaya job_id yang dikembalikan sudah pasti bisa di-poll.
         */
        public static function create($job_id, $keyword, $source = 'rest') {
            self::ensure_table();

            global $wpdb;
            $now    = time();
            $stages = self::stages();

            $wpdb->insert(self::table(), [
                'job_id'     => $job_id,
                'source'     => $source,
                'status'     => 'running',
                'stage'      => 'queued',
                'progress'   => $stages['queued']['progress'],
                'keyword'    => $keyword,
                'message'    => $stages['queued']['label'],
                'logs'       => wp_json_encode([]),
                'created_at' => $now,
                'updated_at' => $now,
                'expires_at' => $now + self::ttl_seconds(),
            ], ['%s', '%s', '%s', '%s', '%d', '%s', '%s', '%s', '%d', '%d', '%d']);

            return $job_id;
        }

        /**
         * Tandai perpindahan tahap. Ini juga heartbeat: `updated_at` di-refresh
         * sehingga job yang PHP process-nya mati bisa dibedakan dari job lambat.
         */
        public static function tick($job_id, $stage, $message = null) {
            global $wpdb;

            $stages = self::stages();
            $meta   = isset($stages[$stage]) ? $stages[$stage] : ['label' => $stage, 'progress' => 0];

            $wpdb->update(self::table(), [
                'stage'      => $stage,
                'progress'   => $meta['progress'],
                'message'    => $message !== null ? $message : $meta['label'],
                'updated_at' => time(),
            ], ['job_id' => $job_id], ['%s', '%d', '%s', '%d'], ['%s']);
        }

        /**
         * Tulis ulang seluruh array log + heartbeat. Dipanggil oleh
         * TigerROI_AutoPost_JobLog secara throttled saat proses berjalan.
         */
        public static function sync_logs($job_id, array $logs) {
            global $wpdb;

            if (count($logs) > self::MAX_LOG_LINES) {
                $logs = array_slice($logs, -self::MAX_LOG_LINES);
            }

            $wpdb->update(self::table(), [
                'logs'       => wp_json_encode(array_values($logs)),
                'updated_at' => time(),
            ], ['job_id' => $job_id], ['%s', '%d'], ['%s']);
        }

        public static function finish($job_id, array $final, array $logs = []) {
            global $wpdb;

            $stages = self::stages();
            $now    = time();

            $wpdb->update(self::table(), [
                'status'        => 'done',
                'stage'         => 'finished',
                'progress'      => $stages['finished']['progress'],
                'message'       => isset($final['message']) ? $final['message'] : $stages['finished']['label'],
                'logs'          => wp_json_encode(array_values($logs)),
                'final_payload' => wp_json_encode($final),
                'post_id'       => isset($final['post_id']) ? (int) $final['post_id'] : 0,
                'updated_at'    => $now,
            ], ['job_id' => $job_id], ['%s', '%s', '%d', '%s', '%s', '%s', '%d', '%d'], ['%s']);
        }

        public static function fail($job_id, $message, array $logs = [], $stage = 'failed') {
            global $wpdb;

            $final = ['success' => false, 'message' => $message, 'logs' => array_values($logs)];

            $wpdb->update(self::table(), [
                'status'        => 'failed',
                'stage'         => $stage,
                'progress'      => 100,
                'message'       => $message,
                'logs'          => wp_json_encode(array_values($logs)),
                'final_payload' => wp_json_encode($final),
                'updated_at'    => time(),
            ], ['job_id' => $job_id], ['%s', '%s', '%d', '%s', '%s', '%s', '%d'], ['%s']);
        }

        /**
         * Job yang berhenti berdetak dipindah ke `failed` agar terminal —
         * klien berhenti polling, dan operator tahu bedanya "lambat" vs "mati".
         * Berbasis index idx_status_updated, bukan full scan.
         */
        public static function sweep_stalled() {
            global $wpdb;

            $table  = self::table();
            $cutoff = time() - self::stale_seconds();
            $msg    = 'Job berhenti tanpa kabar (stalled) — proses PHP kemungkinan dihentikan server.';

            return (int) $wpdb->query($wpdb->prepare(
                "UPDATE {$table}
                    SET status = 'failed', stage = 'stalled', progress = 100,
                        message = %s, updated_at = %d
                  WHERE status = 'running' AND updated_at < %d",
                $msg,
                time(),
                $cutoff
            ));
        }

        public static function get($job_id) {
            self::ensure_table();

            global $wpdb;
            $table = self::table();

            $row = $wpdb->get_row($wpdb->prepare(
                "SELECT * FROM {$table} WHERE job_id = %s LIMIT 1",
                $job_id
            ), ARRAY_A);

            if (!$row) return null;

            // Sapu hanya baris ini — lebih murah daripada sweep global tiap poll.
            if ($row['status'] === 'running' && (time() - (int) $row['updated_at']) > self::stale_seconds()) {
                self::fail(
                    $job_id,
                    'Job berhenti tanpa kabar (stalled) — proses PHP kemungkinan dihentikan server.',
                    self::decode_logs($row['logs']),
                    'stalled'
                );
                $row = $wpdb->get_row($wpdb->prepare(
                    "SELECT * FROM {$table} WHERE job_id = %s LIMIT 1",
                    $job_id
                ), ARRAY_A);
            }

            return self::normalize($row);
        }

        /**
         * List job untuk pemantauan. Selalu dibatasi limit + diurutkan pada
         * kolom ber-index; `logs` disembunyikan kecuali diminta agar response
         * tetap ringan saat memantau puluhan job.
         */
        public static function query($args = []) {
            self::ensure_table();
            self::sweep_stalled();

            global $wpdb;
            $table = self::table();

            $limit  = isset($args['limit'])  ? (int) $args['limit']  : 20;
            $limit  = max(1, min(100, $limit));
            $offset = isset($args['offset']) ? max(0, (int) $args['offset']) : 0;

            $where  = ['1=1'];
            $params = [];

            if (!empty($args['status'])) {
                $statuses = array_values(array_filter(array_map('trim', explode(',', $args['status']))));
                $statuses = array_intersect($statuses, ['running', 'done', 'failed']);
                if ($statuses) {
                    $where[]  = 'status IN (' . implode(',', array_fill(0, count($statuses), '%s')) . ')';
                    $params   = array_merge($params, array_values($statuses));
                }
            }

            if (!empty($args['since'])) {
                $where[]  = 'created_at >= %d';
                $params[] = (int) $args['since'];
            }

            if (!empty($args['keyword'])) {
                $where[]  = 'keyword LIKE %s';
                $params[] = '%' . $wpdb->esc_like($args['keyword']) . '%';
            }

            $where_sql = implode(' AND ', $where);

            $count_sql = "SELECT COUNT(*) FROM {$table} WHERE {$where_sql}";
            $total     = (int) $wpdb->get_var($params ? $wpdb->prepare($count_sql, $params) : $count_sql);

            $rows_sql   = "SELECT * FROM {$table} WHERE {$where_sql} ORDER BY created_at DESC, id DESC LIMIT %d OFFSET %d";
            $rows       = $wpdb->get_results(
                $wpdb->prepare($rows_sql, array_merge($params, [$limit, $offset])),
                ARRAY_A
            );

            $include_logs = !empty($args['include_logs']);
            $jobs = [];
            foreach ((array) $rows as $row) {
                $job = self::normalize($row);
                if (!$include_logs) {
                    $job['log_count'] = count($job['logs']);
                    unset($job['logs'], $job['final']);
                }
                $jobs[] = $job;
            }

            return [
                'jobs'    => $jobs,
                'total'   => $total,
                'limit'   => $limit,
                'offset'  => $offset,
                'summary' => self::summary(),
            ];
        }

        /** Hitungan per status dalam jendela retensi — untuk dashboard. */
        public static function summary() {
            global $wpdb;
            $table = self::table();

            $rows = $wpdb->get_results("SELECT status, COUNT(*) AS total FROM {$table} GROUP BY status", ARRAY_A);

            $summary = ['running' => 0, 'done' => 0, 'failed' => 0];
            foreach ((array) $rows as $row) {
                $summary[$row['status']] = (int) $row['total'];
            }
            return $summary;
        }

        /** Hapus job kedaluwarsa. Dibatasi agar tidak mengunci tabel. */
        public static function cleanup() {
            self::ensure_table();

            global $wpdb;
            $table = self::table();

            return (int) $wpdb->query($wpdb->prepare(
                "DELETE FROM {$table} WHERE expires_at <= %d LIMIT 500",
                time()
            ));
        }

        public static function decode_logs($raw) {
            $decoded = json_decode((string) $raw, true);
            return is_array($decoded) ? array_values($decoded) : [];
        }

        private static function normalize($row) {
            $now    = time();
            $stages = self::stages();
            $stage  = isset($row['stage']) ? $row['stage'] : 'queued';

            $final = null;
            if (!empty($row['final_payload'])) {
                $decoded = json_decode($row['final_payload'], true);
                if (is_array($decoded)) $final = $decoded;
            }

            $updated = (int) $row['updated_at'];

            return [
                'job_id'       => $row['job_id'],
                'source'       => $row['source'],
                'status'       => $row['status'],
                'stage'        => $stage,
                'stage_label'  => isset($stages[$stage]) ? $stages[$stage]['label'] : $stage,
                'progress'     => (int) $row['progress'],
                'keyword'      => $row['keyword'],
                'message'      => $row['message'],
                'post_id'      => (int) $row['post_id'],
                'logs'         => self::decode_logs($row['logs']),
                'final'        => $final,
                'stalled'      => ($row['status'] === 'failed' && $stage === 'stalled'),
                'created_at'   => (int) $row['created_at'],
                'updated_at'   => $updated,
                'last_update'  => $updated, // alias kompatibilitas dengan konsumen lama
                'expires_at'   => (int) $row['expires_at'],
                'age_seconds'  => $now - (int) $row['created_at'],
                'idle_seconds' => $now - $updated,
            ];
        }
    }
}

if (!class_exists('TigerROI_AutoPost_JobLog')) {

    /**
     * Penampung log yang menulis-tembus ke tabel job.
     *
     * Semua generator (`article-generator.php`, `ai-client.php`,
     * `image-generator-bing.php`, `wordpress-handler.php`) menambah log lewat
     * `$logs[] = "..."` pada parameter by-reference. Dengan mengoper instance
     * ini sebagai `$logs`, setiap append ikut tersimpan tanpa perlu menyentuh
     * satu per satu titik log di file-file tersebut.
     *
     * Penulisan di-throttle agar 50 job paralel tidak membanjiri MySQL.
     */
    class TigerROI_AutoPost_JobLog extends ArrayObject {

        private $job_id;
        private $last_flush = 0.0;
        private $dirty = false;

        public function __construct($job_id, array $initial = []) {
            parent::__construct(array_values($initial));
            $this->job_id = $job_id;
        }

        private function flush_interval() {
            $interval = (float) apply_filters('tigerroi_autopost_log_flush_interval', 2.0);
            return $interval > 0.2 ? $interval : 2.0;
        }

        #[\ReturnTypeWillChange]
        public function offsetSet($key, $value) {
            parent::offsetSet($key, $value);
            $this->dirty = true;

            if ((microtime(true) - $this->last_flush) >= $this->flush_interval()) {
                $this->flush();
            }
        }

        public function flush() {
            if (!$this->dirty) return;
            TigerROI_AutoPost_Jobs::sync_logs($this->job_id, $this->toArray());
            $this->last_flush = microtime(true);
            $this->dirty = false;
        }

        public function toArray() {
            return array_values(parent::getArrayCopy());
        }

        public function job_id() {
            return $this->job_id;
        }

        public function last($fallback = '') {
            $items = $this->toArray();
            return $items ? (string) end($items) : $fallback;
        }
    }
}

if (!function_exists('tigerroi_autopost_logs_to_array')) {
    /**
     * $logs bisa berupa array biasa (jalur lama) atau TigerROI_AutoPost_JobLog.
     * Dipakai menggantikan `end($logs)` / akses array langsung di call site.
     */
    function tigerroi_autopost_logs_to_array($logs) {
        if ($logs instanceof ArrayObject) {
            return array_values($logs->getArrayCopy());
        }
        return is_array($logs) ? array_values($logs) : [];
    }
}

if (!function_exists('tigerroi_autopost_stage')) {
    /**
     * Tandai tahap dari dalam generator tanpa perlu meneruskan job_id.
     * No-op bila $logs masih array biasa (jalur keyword.auto.php / validasi).
     */
    function tigerroi_autopost_stage($logs, $stage, $message = null) {
        if ($logs instanceof TigerROI_AutoPost_JobLog) {
            $logs->flush();
            TigerROI_AutoPost_Jobs::tick($logs->job_id(), $stage, $message);
        }
    }
}

if (!function_exists('tigerroi_autopost_last_log')) {
    function tigerroi_autopost_last_log($logs, $fallback = '') {
        $items = tigerroi_autopost_logs_to_array($logs);
        return $items ? (string) end($items) : $fallback;
    }
}
