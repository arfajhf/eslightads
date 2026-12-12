<?php
// =========================================================================
// FILE: tigerroi/includes/class-tigerroi-main.php
// =========================================================================

/**
 * Kelas inti plugin.
 *
 * Ini adalah kelas yang menginisialisasi semua hook, memuat dependensi,
 * dan mendefinisikan fungsionalitas internasionalisasi.
 *
 * @since      1.0.0
 * @package    eslightads.id
 * @author     Nama Anda <email@example.com>
 */
class TigerROI_Main {

    /**
     * Objek loader yang bertanggung jawab untuk mendaftarkan semua hook dengan WordPress.
     *
     * @since    1.0.0
     * @access   protected
     * @var      TigerROI_Loader    $loader    Maintains and registers all hooks for the plugin.
     */
    protected $loader;

    /**
     * Pengidentifikasi unik untuk plugin ini.
     *
     * @since    1.0.0
     * @access   protected
     * @var      string    $plugin_name    The string used to uniquely identify this plugin.
     */
    protected $plugin_name;

    /**
     * Versi saat ini dari plugin.
     *
     * @since    1.0.0
     * @access   protected
     * @var      string    $version    The current version of the plugin.
     */
    protected $version;

    /**
     * Mendefinisikan fungsionalitas inti dari plugin.
     *
     * Mengatur nama dan versi plugin yang dapat digunakan di seluruh plugin.
     * Memuat dependensi, mendefinisikan locale, dan mengatur hook untuk area admin dan
     * sisi publik situs.
     *
     * @since    1.0.0
     */
    public function __construct() {
        if (defined('TIGERROI_VERSION')) {
            $this->version = TIGERROI_VERSION;
        } else {
            $this->version = '1.0.0';
        }
        $this->plugin_name = 'tigerroi';

        $this->load_dependencies();
        $this->set_locale();
        $this->define_admin_hooks();
        $this->define_public_hooks();
        $this->define_cron_hooks();
    }

    /**
     * Memuat dependensi yang diperlukan untuk plugin ini.
     *
     * @since    1.0.0
     * @access   private
     */
    private function load_dependencies() {
        require_once TIGERROI_PLUGIN_DIR . 'vendor/autoload.php';
        require_once TIGERROI_PLUGIN_DIR . 'vendor/yahnis-elsts/plugin-update-checker/plugin-update-checker.php';

        // Root loader
        require_once TIGERROI_PLUGIN_DIR . 'includes/class-tigerroi-loader.php';
        require_once TIGERROI_PLUGIN_DIR . 'admin/class-tigerroi-admin.php';

        // Core (inti)
        require_once TIGERROI_PLUGIN_DIR . 'includes/core/class-tigerroi-schema.php';
        require_once TIGERROI_PLUGIN_DIR . 'includes/core/class-tigerroi-helpers.php';
        require_once TIGERROI_PLUGIN_DIR . 'includes/core/class-tigerroi-api.php';
        require_once TIGERROI_PLUGIN_DIR . 'includes/core/class-tigerroi-updater.php';
        require_once TIGERROI_PLUGIN_DIR . 'includes/core/class-tigerroi-ajax.php';
        require_once TIGERROI_PLUGIN_DIR . 'includes/features/class-tigerroi-ctr-refresh.php';

        // Features (fitur-fitur)
        require_once TIGERROI_PLUGIN_DIR . 'includes/features/class-tigerroi-assets.php';
        require_once TIGERROI_PLUGIN_DIR . 'includes/features/class-tigerroi-security.php';
        require_once TIGERROI_PLUGIN_DIR . 'includes/features/class-tigerroi-optimization.php';
        require_once TIGERROI_PLUGIN_DIR . 'includes/features/class-tigerroi-plugin.php';
        require_once TIGERROI_PLUGIN_DIR . 'includes/features/class-tigerroi-license.php';
        require_once TIGERROI_PLUGIN_DIR . 'includes/features/class-tigerroi-maintenance.php';
        /* require_once TIGERROI_PLUGIN_DIR . 'includes/features/class-tigerroi-rewrite.php'; */
        require_once TIGERROI_PLUGIN_DIR . 'includes/features/class-tigerroi-ads.php';
        require_once TIGERROI_PLUGIN_DIR . 'includes/core/class-tigerroi-overrides.php';
        require_once TIGERROI_PLUGIN_DIR . 'includes/core/class-tigerroi-mgmt-crypto.php';
        require_once TIGERROI_PLUGIN_DIR . 'includes/core/class-tigerroi-settings-service.php';
        require_once TIGERROI_PLUGIN_DIR . 'includes/features/class-tigerroi-autolink-service.php';

        // Landing Cloacking
        require_once TIGERROI_PLUGIN_DIR . 'includes/features/class-tigerroi-device-detector.php';
        require_once TIGERROI_PLUGIN_DIR . 'includes/features/class-tigerroi-geocountry.php';
        require_once TIGERROI_PLUGIN_DIR . 'includes/features/class-tigerroi-landing-manager.php';

        // Pixel Cat
        require_once TIGERROI_PLUGIN_DIR . 'includes/features/class-tigerroi-pixel-cat.php';
        require_once TIGERROI_PLUGIN_DIR . 'includes/features/class-tigerroi-identity.php';

        $this->loader = new TigerROI_Loader();
    }

    private function initialize_features() {
        new TigerROI_API();
        new TigerROI_CTR_Refresh();
        new TigerROI_Updater();
        new TigerROI_Ajax();
        new TigerROI_Assets();
        new TigerROI_Security();
        new TigerROI_Optimization();
        new TigerROI_Plugin();
        new TigerROI_License();
        new TigerROI_Maintenance();
        /* new TigerROI_Rewrite(); */
        new TigerROI_Landing_Manager();
        new TigerROI_Ads();

        // Pixel Cat
        new TigerROI_Pixel_Cat();

        $this->bound_facebook_capi_timeout();
        $this->guard_notoptions_bloat();
    }

    /**
     * Largest `notoptions` array this plugin will leave in a persistent object cache.
     *
     * A healthy site sits under ~1.000 names (measured across 13 vhosts 2026-09-02: 27-73 KB,
     * ~700 entries). The site that produced this guard held 329.343.
     */
    const NOTOPTIONS_MAX = 10000;

    /**
     * Keep WordPress's `notoptions` cache from growing without bound.
     *
     * ⛔ WHY THIS EXISTS. `notoptions` is the list of option names WordPress has learned do NOT
     * exist. Every `get_option()` miss appends to it, WordPress re-reads the WHOLE array on every
     * request, and nothing ever shrinks it. Feed it names that are unique per visitor and it grows
     * forever. Measured on one origin 2026-09-02: 329.343 dead names / 19,5 MB, costing 58,9 ms of
     * Redis GET plus 95,3 ms of unserialize — 154 ms and 69,5 MB of RAM on EVERY request, against
     * 0,09 ms for a healthy `alloptions`. Worse, Redis is single-threaded, so that GET blocked all
     * 12 vhosts on the box; the cost serialised instead of adding, which is why throughput went
     * backwards under load rather than flattening.
     *
     * The writer that caused it is gone (see TigerROI_Helpers::behaviour_get_state), but removing
     * a writer does not shrink what it already wrote. Hosts we never touch by hand would carry the
     * 154 ms forever, so the plugin heals itself.
     *
     * ⚠ SAMPLED, NOT LOCKED, and the sampling is load-bearing. A lock would cost its own cache
     * round-trip on every request, and one delete is not enough anyway: a request already in
     * flight holds the old array in memory and writes it back WHOLE the next time it finds a
     * missing option. Verified — a single delete of a 4,8 MB key was fully restored, 76.714
     * entries, within three minutes. Retrying is what wins, so this fires on roughly 1 request in
     * 250 and simply tries again.
     *
     * ⚠ Only persistent object caches accumulate this. Without one, `notoptions` lives for a single
     * request and is already bounded.
     */
    private function guard_notoptions_bloat() {
        if (!function_exists('wp_using_ext_object_cache') || !wp_using_ext_object_cache()) {
            return;
        }

        add_action('shutdown', function () {
            if (mt_rand(1, 250) !== 1) {
                return;
            }

            // Free by this point: any request that read an option has the array in the runtime
            // cache already, so this is a memory read rather than another round-trip.
            $notoptions = wp_cache_get('notoptions', 'options');
            if (is_array($notoptions) && count($notoptions) > self::NOTOPTIONS_MAX) {
                wp_cache_delete('notoptions', 'options');
            }
        }, 99);
    }

    /**
     * Cap how long a worker may sit on a Facebook CAPI call.
     *
     * The facebook-conversion-pixel plugin posts to graph.facebook.com from
     * fca_pc_fb_api_call() with neither `timeout` nor `blocking` set, so WordPress applies its
     * defaults: blocking, five seconds. It loops over every configured pixel in turn, inline,
     * before wp_send_json_success() — thrift runs three — so one browser-triggered
     * fca_pc_capi_event can hold a php-fpm worker for fifteen seconds while the visitor waits.
     *
     * That occupancy, not CPU, is what the origin runs out of first: measured 2026-09-02, the
     * time from a request entering PHP to its beacon leaving went from 294 ms when calm to
     * 10.978 ms average / 25.255 ms p90 at the cliff, while the gate's own retry rate FELL — the
     * queue is inside PHP, not downstream.
     *
     * Two seconds is 25x the ~80 ms graph.facebook.com actually takes, so no event that would
     * have landed stops landing; it only stops one stalled call from costing fifteen.
     *
     * ⚠ Deliberately NOT applied to our own gate beacon. vi_beacon() retries blocking ON PURPOSE
     * after fastcgi_finish_request(), because `arrival` is the denominator every fleet-wide
     * measurement divides by and losing it silently is worse than holding a worker.
     */
    private function bound_facebook_capi_timeout() {
        add_filter('http_request_args', function ($args, $url) {
            if (stripos((string) $url, '//graph.facebook.com/') === false) {
                return $args;
            }

            $current = isset($args['timeout']) ? (float) $args['timeout'] : 5.0;
            if ($current > 2) {
                $args['timeout'] = 2;
            }

            return $args;
        }, 10, 2);
    }

    /**
     * Mendefinisikan locale untuk plugin ini untuk internasionalisasi.
     *
     * @since    1.0.0
     * @access   private
     */
    private function set_locale() {
        add_action('plugins_loaded', function() {
            load_plugin_textdomain(
                'tigerroi',
                false,
                dirname(plugin_basename(__FILE__), 2) . '/languages/'
            );
        });
    }

    /**
     * Mendaftarkan semua hook yang terkait dengan fungsionalitas area admin.
     *
     * @since    1.0.0
     * @access   private
     */
    private function define_admin_hooks() {
        $plugin_admin = new TigerROI_Admin($this->get_plugin_name(), $this->get_version());

        $this->loader->add_action('admin_enqueue_scripts', $plugin_admin, 'enqueue_styles');
        $this->loader->add_action('admin_enqueue_scripts', $plugin_admin, 'enqueue_scripts');

        // Menambahkan menu admin
        $this->loader->add_action('admin_menu', $plugin_admin, 'setup_admin_menus');

        // Menambahkan pengaturan menggunakan Settings API
        $this->loader->add_action('admin_init', $plugin_admin, 'setup_settings_api');
    }

    /**
     * Mendaftarkan semua hook yang terkait dengan fungsionalitas sisi publik.
     *
     * @since    1.0.0
     * @access   private
     */
    private function define_public_hooks() {
        // Tambahkan hook publik: cek IP dan redirect jika perlu
        $this->loader->add_action('template_redirect', $this, 'handle_ip_redirect');
    }

    /**
     * Handler untuk memeriksa apakah IP pengunjung ada di blacklist.
     * Juga auto-blacklist jika IP memiliki 3+ request pada jam:menit:detik yang sama.
     * Redirect hanya untuk IP yang sudah di blacklist.
     */
    public function handle_ip_redirect() {
        // Jangan jalankan di admin, AJAX, REST, atau cron
        if ( is_admin() || ( defined('DOING_AJAX') && DOING_AJAX ) || ( function_exists('wp_doing_cron') && wp_doing_cron() ) || ( defined('REST_REQUEST') && REST_REQUEST ) ) {
            return;
        }

        // Jangan redirect pada halaman login/register
        $request_uri = $_SERVER['REQUEST_URI'] ?? '';
        if ( stripos($request_uri, 'wp-login.php') !== false || stripos($request_uri, 'wp-register.php') !== false ) {
            return;
        }

        // Jika IP ada di blacklist, langsung redirect ke YouTube
        if (TigerROI_Helpers::is_ip_blacklisted()) {
            $redirect_url = 'https://www.youtube.com';
            // Simpan log ke tabel tgrroi_logs dengan kolom destination berisi $redirect_url
            try {
                global $wpdb;
                $log_table = $wpdb->prefix . TIGERROI_DB_PREFIX . 'logs';

                $ip = TigerROI_Helpers::getRealIpAddr();
                $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown User Agent';
                $referrer = $_SERVER['HTTP_REFERER'] ?? '';

                $log_values = [
                    'date_time' => TigerROI_Helpers::current_date_time(),
                    'slug' => '',
                    'status' => 'blacklist_redirect',
                    'ip_address' => $ip,
                    'country_code' => '',
                    'isp' => '',
                    'asn' => '',
                    'os_name' => '',
                    'device' => '',
                    'brand' => '',
                    'model' => '',
                    'browser_name' => '',
                    'request_uri' => TigerROI_Helpers::current_url(),
                    'destination' => $redirect_url,
                    'referrer' => $referrer,
                    'user_agent' => $userAgent
                ];

                $wpdb->insert($log_table, $log_values, ['%s','%s','%s','%s','%s','%s','%s','%s','%s','%s','%s','%s','%s','%s','%s']);
            } catch (Exception $e) {
                error_log('[eslightads.id] Failed to insert blacklist redirect log: ' . $e->getMessage());
            }
            $host = parse_url($redirect_url, PHP_URL_HOST);
            if ($host) {
                add_filter('allowed_redirect_hosts', function ($hosts) use ($host) {
                    $hosts[] = $host;
                    return $hosts;
                });
            }

            if (!headers_sent()) {
                wp_safe_redirect(esc_url_raw($redirect_url));
                exit;
            } else {
                echo '<script>location.href="' . esc_js($redirect_url) . '";</script>';
                exit;
            }
        }

    }

    private function define_cron_hooks() {
        // Menambahkan interval custom (misal: setiap 5 menit)
        $this->loader->add_filter('cron_schedules', $this, 'add_custom_cron_intervals');

        // Menjadwalkan event jika belum ada
        $this->loader->add_action('init', $this, 'schedule_autopost_event');
        $this->loader->add_action('init', $this, 'schedule_sync_blacklist_event');
        $this->loader->add_action('init', $this, 'schedule_alert_check_event');
        $this->loader->add_action('init', $this, 'schedule_behaviour_cleanup_event');

        // Pastikan semua tabel ada dan migrasi dari ntbk_ ke tgrroi_ jika perlu.
        //
        // ⛔ SATU CALLBACK, BUKAN TUJUH, DAN GERBANGNYA OPTION BUKAN TRANSIENT. Tujuh
        // fungsi `maybe_*` yang dulu di sini masing-masing dijaga transient berumur satu
        // minggu yang di-set setelah pekerjaannya selesai — jadi tiap minggu (atau kapan
        // pun Redis membuang key-nya, yang paling mungkin terjadi saat traffic memuncak)
        // setiap request yang sedang berjalan serentak menjalankan dbDelta dan ALTER TABLE
        // yang sama di tabel `logs`. Antreannya jadi metadata-lock pileup yang menahan
        // setiap INSERT log sampai php-fpm membunuh worker-nya. Lihat TigerROI_Schema.
        //
        // Pada instalasi yang skemanya sudah mutakhir — termasuk SETIAP instalasi baru,
        // karena activator kini memasang skema penuh lalu mencap versinya — panggilan ini
        // nol query: VERSION_OPTION di-autoload, jadi dibaca dari `alloptions` di memori.
        $this->loader->add_action('init', 'TigerROI_Schema', 'maybe_upgrade');

        // Migrasi one-time: paksa aktifkan video_adclick_resume di semua domain
        $this->loader->add_action('init', $this, 'maybe_force_video_adclick_resume');

        // Menambahkan action untuk event yang dijadwalkan
        $this->loader->add_action('tigerroi_auto_post_event',    $this, 'execute_scheduled_post_publication');
        $this->loader->add_action('tigerroi_sync_blacklist_event',$this, 'execute_sync_logs_to_blacklist');
        $this->loader->add_action('tigerroi_alert_check_event',  $this, 'execute_alert_check');
        $this->loader->add_action('tigerroi_behaviour_cleanup_event', $this, 'execute_behaviour_cleanup');

        // Notifikasi login ke webhook
        $this->loader->add_action('wp_login', 'TigerROI_Helpers', 'send_login_webhook', 10, 2);
    }

    public function add_custom_cron_intervals($schedules) {
        $schedules['every_five_minutes'] = array(
            'interval' => 300, // 5 menit dalam detik
            'display'  => esc_html__('Every Five Minutes'),
        );
        return $schedules;
    }

    public function schedule_autopost_event() {
        if (!wp_next_scheduled('tigerroi_auto_post_event')) {
            wp_schedule_event(time(), 'every_five_minutes', 'tigerroi_auto_post_event');
        }
    }

    public function execute_scheduled_post_publication() {
        global $wpdb;

        wp_publish_post(0);
        error_log('eslightads.id Cron: Checked for scheduled posts to publish at ' . date('Y-m-d H:i:s'));
    }

    public function schedule_sync_blacklist_event() {
        if (!wp_next_scheduled('tigerroi_sync_blacklist_event')) {
            wp_schedule_event(time(), 'hourly', 'tigerroi_sync_blacklist_event');
        }
    }

    public function schedule_alert_check_event() {
        if (!wp_next_scheduled('tigerroi_alert_check_event')) {
            wp_schedule_event(time(), 'hourly', 'tigerroi_alert_check_event');
        }
    }

    public function execute_alert_check() {
        TigerROI_Helpers::check_ads_alert();
    }

    /**
     * Migrasi one-time: paksa aktifkan fitur "video_adclick_resume" di SEMUA domain,
     * termasuk yang sebelumnya menyimpan nilai "0" secara eksplisit.
     *
     * Dijaga oleh flag option permanen `tigerroi_force_adclick_resume_done` sehingga
     * hanya berjalan sekali. Setelah itu user tetap bebas mematikannya kembali tanpa
     * dipaksa aktif ulang.
     */
    public function maybe_force_video_adclick_resume() {
        if (get_option('tigerroi_force_adclick_resume_done')) return;

        $settings = get_option('tigerroi_settings', []);
        if (!is_array($settings)) $settings = [];

        if (empty($settings['video_adclick_resume'])) {
            $settings['video_adclick_resume'] = 1;
            update_option('tigerroi_settings', $settings);
            TigerROI_Helpers::clear_settings_cache();
        }

        update_option('tigerroi_force_adclick_resume_done', 1);
    }

    public function schedule_behaviour_cleanup_event() {
        if (!wp_next_scheduled('tigerroi_behaviour_cleanup_event')) {
            wp_schedule_event(time(), 'hourly', 'tigerroi_behaviour_cleanup_event');
        }
    }

    public function execute_behaviour_cleanup() {
        $deleted = TigerROI_Helpers::behaviour_cleanup();
        error_log('eslightads.id Cron: Behaviour cleanup executed at ' . date('Y-m-d H:i:s') . ', deleted: ' . $deleted);

        $vi_deleted = TigerROI_Helpers::vi_transient_cleanup();
        error_log('eslightads.id Cron: VI transient cleanup executed at ' . date('Y-m-d H:i:s') . ', deleted: ' . $vi_deleted);

        // Auto Post: tandai job yang berhenti berdetak sebagai failed, lalu buang
        // baris kedaluwarsa. Menumpang cron hourly ini agar tidak menambah event.
        require_once TIGERROI_PLUGIN_DIR . 'api/autoPost/includes/job-store.php';
        $stalled     = TigerROI_AutoPost_Jobs::sweep_stalled();
        $jobs_purged = TigerROI_AutoPost_Jobs::cleanup();
        error_log('eslightads.id Cron: AutoPost jobs sweep at ' . date('Y-m-d H:i:s') . ', stalled: ' . $stalled . ', purged: ' . $jobs_purged);
    }

    public function execute_sync_logs_to_blacklist() {
        $result = TigerROI_Helpers::sync_logs_to_blacklist_v3();
        error_log('eslightads.id Cron: Sync logs to blacklist executed at ' . date('Y-m-d H:i:s') . ', inserted: ' . $result);
    }

    /**
     * Menjalankan loader untuk mengeksekusi semua hook dengan WordPress.
     *
     * @since    1.0.0
     */
    public function run() {
        $this->loader->run();
    }

    /**
     * Nama plugin.
     *
     * @since     1.0.0
     * @return    string    Nama plugin.
     */
    public function get_plugin_name() {
        return $this->plugin_name;
    }

    /**
     * Versi plugin.
     *
     * @since     1.0.0
     * @return    string    Versi plugin.
     */
    public function get_version() {
        return $this->version;
    }

    public function runDependClass() {
        $this->initialize_features();
    }
}
