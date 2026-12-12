<?php
/** Standalone staging endpoint + password protected panel. No WordPress or database. */
$ctr_replica_password_hash = '__PANEL_PASSWORD_HASH__';
$ctr_replica_state_file = __DIR__ . '/' . pathinfo(__FILE__, PATHINFO_FILENAME) . '-state.php';
const CTR_REPLICA_GUARD = "<?php exit; ?>\n";

function ctr_replica_defaults(): array {
    return ['impressions' => 1000, 'clicks' => 40, 'warning_percent' => 6,
        'emergency_percent' => 8, 'min_impressions' => 50, 'ttl_seconds' => 600, 'mode' => 'valid'];
}
function ctr_replica_clean(array $input): ?array {
    $result = [];
    foreach (['impressions', 'clicks', 'min_impressions', 'ttl_seconds'] as $key) {
        $value = $input[$key] ?? null;
        if (!(is_string($value) || is_int($value)) || !preg_match('/^\d{1,13}$/', (string) $value)) return null;
        $result[$key] = (int) $value;
    }
    foreach (['warning_percent', 'emergency_percent'] as $key) {
        $value = $input[$key] ?? null;
        if (!(is_string($value) || is_int($value) || is_float($value)) || !is_numeric($value) || !is_finite((float) $value)) return null;
        $result[$key] = (float) $value;
    }
    $mode = $input['mode'] ?? 'valid';
    if (!is_string($mode) || !in_array($mode, ['valid', 'stale', 'error'], true)
        || $result['impressions'] > 1000000000000 || $result['clicks'] > $result['impressions']
        || $result['min_impressions'] < 1 || $result['min_impressions'] > 1000000000000
        || $result['warning_percent'] < 0 || $result['emergency_percent'] <= $result['warning_percent']
        || $result['emergency_percent'] > 100 || $result['ttl_seconds'] < 60 || $result['ttl_seconds'] > 600) return null;
    $result['mode'] = $mode;
    return $result;
}
function ctr_replica_read(string $file): ?array {
    if (!file_exists($file)) return ctr_replica_defaults();
    $raw = @file_get_contents($file);
    if (!is_string($raw) || strpos($raw, CTR_REPLICA_GUARD) !== 0) return null;
    $data = json_decode(substr($raw, strlen(CTR_REPLICA_GUARD)), true);
    return is_array($data) ? ctr_replica_clean($data) : null;
}
function ctr_replica_write(string $file, array $data): bool {
    // Atomic rename prevents the endpoint from observing half-written JSON.
    $temp = @tempnam(dirname($file), '.ctr-replica-');
    if ($temp === false) return false;
    $body = CTR_REPLICA_GUARD . json_encode($data, JSON_PRETTY_PRINT);
    $ok = @file_put_contents($temp, $body, LOCK_EX) === strlen($body) && @rename($temp, $file);
    if (!$ok) @unlink($temp);
    return $ok;
}
function ctr_replica_metrics(array $data): array {
    $ctr = $data['impressions'] > 0 ? round($data['clicks'] / $data['impressions'] * 100, 2) : 0;
    $status = $ctr >= $data['emergency_percent'] ? 'emergency' : ($ctr >= $data['warning_percent'] ? 'warning' : 'safe');
    return [$ctr, $status];
}
function ctr_replica_escape($value): string { return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }

header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('X-Content-Type-Options: nosniff');
header('X-Robots-Tag: noindex, nofollow');
$panel = ($_GET['panel'] ?? '') === '1';
$state = ctr_replica_read($ctr_replica_state_file);

if (!$panel) {
    header('Content-Type: application/json; charset=utf-8');
    header('X-CTR-Test-API: replica');
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET') {
        http_response_code(405); header('Allow: GET'); echo json_encode(['error' => 'Gunakan GET.']); return;
    }
    if ($state === null || $state['mode'] === 'error') {
        http_response_code(503); echo json_encode(['error' => $state === null ? 'Data replika tidak dapat dibaca.' : 'Simulasi API gagal.']); return;
    }
    $host = $_GET['subdomain'] ?? 'wptest.eslightads.id';
    $slug = $_GET['slug'] ?? 'test-lp';
    if (!is_string($host) || $host === '' || strlen($host) > 253 || !is_string($slug) || $slug === '' || strlen($slug) > 200) {
        http_response_code(400); echo json_encode(['error' => 'Subdomain atau slug tidak valid.']); return;
    }
    [$ctr, $status] = ctr_replica_metrics($state);
    $now = time();
    echo json_encode([
        'subdomain' => $host, 'slug' => $slug, 'date' => gmdate('Y-m-d', $now),
        'impressions' => $state['impressions'], 'clicks' => $state['clicks'],
        'ctr_percent' => $ctr, 'ctr_status' => $status,
        'thresholds' => ['warning_percent' => $state['warning_percent'], 'emergency_percent' => $state['emergency_percent'], 'min_impressions' => $state['min_impressions']],
        'interval_minutes' => $state['ttl_seconds'] / 60, 'next_check_seconds' => $state['ttl_seconds'],
        'synced_at' => gmdate('Y-m-d\TH:i:s\Z', $state['mode'] === 'stale' ? $now - 1200 : $now),
        'source' => 'manual_staging_replica', 'cached_until' => gmdate('Y-m-d\TH:i:s\Z', $now + $state['ttl_seconds']),
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE);
    return;
}

header('Content-Type: text/html; charset=utf-8');
header("Content-Security-Policy: default-src 'none'; style-src 'unsafe-inline'; script-src 'unsafe-inline'; form-action 'self'; base-uri 'none'; frame-ancestors 'none'");
header('X-Frame-Options: DENY');
session_name('CTRReplica' . substr(hash('sha256', __FILE__), 0, 10));
session_set_cookie_params(['httponly' => true, 'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off', 'samesite' => 'Strict']);
if (!session_start()) { http_response_code(503); echo 'Session PHP tidak tersedia pada hosting ini.'; return; }
if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(24));
if (($_SESSION['last_seen'] ?? 0) < time() - 1800) unset($_SESSION['authenticated']);
$message = ''; $saved = false;
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $csrf = $_POST['csrf'] ?? null;
    if (!is_string($csrf) || !hash_equals($_SESSION['csrf'], $csrf)) {
        http_response_code(403); $message = 'Sesi form tidak valid. Muat ulang panel.';
    } elseif (isset($_POST['login'])) {
        $password = $_POST['password'] ?? null;
        if (is_string($password) && strlen($password) <= 256 && password_verify($password, $ctr_replica_password_hash)) {
            session_regenerate_id(true); $_SESSION['authenticated'] = true; $_SESSION['csrf'] = bin2hex(random_bytes(24));
        } else { http_response_code(401); $message = 'Password tidak sesuai.'; }
    } elseif (isset($_POST['logout'])) {
        unset($_SESSION['authenticated']); $_SESSION['csrf'] = bin2hex(random_bytes(24));
    } elseif (empty($_SESSION['authenticated'])) {
        http_response_code(403); $message = 'Login terlebih dahulu.';
    } else {
        $clean = ctr_replica_clean($_POST);
        if ($clean === null) { http_response_code(400); $message = 'Nilai tidak valid: klik ≤ impresi, threshold emergency > warning, TTL 60–600 detik.'; }
        elseif (!ctr_replica_write($ctr_replica_state_file, $clean)) {
            http_response_code(503); $message = 'Gagal menyimpan. Folder endpoint perlu izin tulis untuk user PHP hosting.';
        } else { $state = $clean; $saved = true; $message = 'Tersimpan. JSON endpoint sudah memakai nilai baru. Plugin membacanya setelah cache sebelumnya habis.'; }
    }
}
if (!empty($_SESSION['authenticated'])) $_SESSION['last_seen'] = time();
$csrf = $_SESSION['csrf']; $authenticated = !empty($_SESSION['authenticated']);
session_write_close();
$corrupt = $state === null; $state = $state ?? ctr_replica_defaults();
[$ctr, $status] = ctr_replica_metrics($state);
$script = $_SERVER['SCRIPT_NAME'] ?? '/ctr-replica.php';
$api_url = 'https://' . ($_SERVER['HTTP_HOST'] ?? 'staging.example.com') . $script;
?>
<!doctype html><html lang="id"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Panel Replika CTR</title>
<style>
:root{color-scheme:dark;font:16px/1.5 system-ui;background:#0c1323;color:#edf3ff}*{box-sizing:border-box}body{max-width:840px;margin:auto;padding:30px 20px}h1{font-size:28px;margin:4px 0}h2{font-size:19px}p,small{color:#b9c8df}.card{padding:24px;margin:20px 0;border:1px solid #30435f;border-radius:14px;background:#162139}.grid{display:grid;grid-template-columns:1fr 1fr;gap:18px}label{display:block}input,select,button{font:inherit;padding:10px;border:1px solid #48617f;border-radius:7px;background:#0e192c;color:white}input,select{width:100%;margin:7px 0}button{cursor:pointer;background:#2860dc;font-weight:600}code{overflow-wrap:anywhere}.metric{font-size:24px;font-weight:700}.message{padding:14px;border-left:3px solid #e7b46a}.success{border-color:#66d9ab}.subtle{font-size:13px}.bar{display:flex;align-items:center;justify-content:space-between;gap:14px}@media(max-width:600px){.grid{grid-template-columns:1fr}}
</style>
<body><small>STAGING • DATA TIRUAN • TANPA DATABASE</small><h1>Panel Replika CTR</h1>
<p>Ubah data di sini. Plugin membaca JSON dari URL endpoint yang tetap sama.</p>
<?php if ($message !== ''): ?><div class="message <?php echo $saved ? 'success' : ''; ?>" role="status"><?php echo ctr_replica_escape($message); ?></div><?php endif; ?>
<?php if (!$authenticated): ?>
<form class="card" method="post"><h2>Login panel</h2><input type="hidden" name="csrf" value="<?php echo ctr_replica_escape($csrf); ?>"><label>Password panel<input type="password" name="password" required autocomplete="current-password" maxlength="256"></label><button name="login" value="1">Masuk</button><p class="subtle">Password tersedia di petunjuk paket. Endpoint JSON tidak membutuhkan login.</p></form>
<?php else: ?>
<div class="card"><div class="bar"><h2>Endpoint untuk pengaturan plugin</h2><form method="post"><input type="hidden" name="csrf" value="<?php echo ctr_replica_escape($csrf); ?>"><button name="logout" value="1">Keluar</button></form></div><input aria-label="URL endpoint" readonly value="<?php echo ctr_replica_escape($api_url); ?>" onclick="this.select()"><p class="subtle">Salin URL ini ke pengaturan CTR plugin di wptest.eslightads.id. Jangan tambahkan ?panel=1. Subdomain dan slug diisi otomatis oleh plugin.</p><a href="<?php echo ctr_replica_escape($script); ?>" target="_blank" rel="noopener" style="color:#94c5ff">Lihat JSON endpoint ↗</a></div>
<?php if ($corrupt): ?><p class="message">File data tidak dapat dibaca. API berhenti dengan HTTP 503. Simpan nilai valid untuk memulihkannya.</p><?php endif; ?>
<form class="card" method="post" id="metrics-form"><input type="hidden" name="csrf" value="<?php echo ctr_replica_escape($csrf); ?>"><h2>Data yang dikirim ke plugin</h2><div class="grid">
<?php foreach (['impressions' => 'Impresi', 'clicks' => 'Klik', 'warning_percent' => 'Threshold warning (%)', 'emergency_percent' => 'Threshold emergency (%)', 'min_impressions' => 'Minimum impresi', 'ttl_seconds' => 'Masa berlaku data (detik)'] as $key => $label): ?>
<label><?php echo $label; ?><input id="<?php echo $key; ?>" name="<?php echo $key; ?>" type="number" required min="<?php echo $key === 'ttl_seconds' ? 60 : ($key === 'min_impressions' ? 1 : 0); ?>" max="<?php echo $key === 'ttl_seconds' ? 600 : (strpos($key, 'percent') !== false ? 100 : '1000000000000'); ?>" step="<?php echo strpos($key, 'percent') !== false ? '0.01' : '1'; ?>" value="<?php echo ctr_replica_escape($state[$key]); ?>"></label>
<?php endforeach; ?>
<label>Mode respons<select name="mode"><option value="valid" <?php echo $state['mode'] === 'valid' ? 'selected' : ''; ?>>Normal — data valid</option><option value="stale" <?php echo $state['mode'] === 'stale' ? 'selected' : ''; ?>>Tes data kedaluwarsa</option><option value="error" <?php echo $state['mode'] === 'error' ? 'selected' : ''; ?>>Tes API gagal (HTTP 503)</option></select></label></div>
<p class="metric" id="preview"><?php echo ctr_replica_escape($ctr . '% — ' . ($state['impressions'] < $state['min_impressions'] ? 'insufficient' : $status)); ?></p>
<p class="subtle">CTR dan status dihitung otomatis dari klik, impresi, dan threshold agar konsisten. Safe/warning atau CTR &lt;9% = 0; emergency 9%–&lt;11% = 25–30 detik; emergency ≥11% = 15–17 detik. Desimal tidak dibulatkan naik. Klik “Simpan” untuk menerapkan.</p><button name="save" value="1">Simpan data endpoint</button>
<p class="subtle">Untuk tes cepat, set masa berlaku 60 detik SEBELUM menghubungkan plugin. 600 detik meniru API 10 menit. Perubahan tidak menghapus cache keputusan yang sudah ada di plugin; tunggu masa berlaku lama habis.</p></form>
<div class="card"><h2>Contoh cepat</h2><p>Impresi 1000 + klik 40 → safe 4%.<br>Impresi 1000 + klik 70 → warning 7%.<br>Impresi 1000 + klik 100 → emergency 10%.</p><p class="subtle">Nilai ini berlaku untuk semua LP yang memakai endpoint ini. File data pendamping dibuat otomatis di folder yang sama; tidak memakai database atau menghubungi layanan luar.</p></div>
<script>
const fields=['impressions','clicks','warning_percent','emergency_percent','min_impressions'];
function preview(){const [i,c,w,e,m]=fields.map(id=>Number(document.getElementById(id).value));const ctr=i>0?Math.round(c/i*10000)/100:0;const s=i<m?'insufficient':ctr>=e?'emergency':ctr>=w?'warning':'safe';document.getElementById('preview').textContent=ctr+'% — '+s+' (preview sebelum disimpan)';}
fields.forEach(id=>document.getElementById(id).addEventListener('input',preview));
</script>
<?php endif; ?></body></html>
