<?php
/**
 * Visperhost 12-Minute Keep-Alive, Self-Healing Watchdog & Off-Webroot Daily Backup Mirror.
 * Executed automatically by DirectAdmin Crontab every 12 minutes.
 */
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

$cfg = @include __DIR__ . '/la-config.php';
$backend = is_array($cfg) ? trim((string)($cfg['backend_base'] ?? '')) : '';
$warm = ['ok' => null, 'ms' => null, 'error' => null];
$heal = ['ok' => null, 'ms' => null];
$dailyBackup = ['ok' => false, 'file' => null];
$curate = ['ran' => false];

if (is_file(__DIR__ . '/catalog_curator.php')) {
    require_once __DIR__ . '/catalog_curator.php';
    $forceCurate = !empty($_GET['curate']);
    $curate = la_daily_catalog_curator($forceCurate);
}

if ($backend !== '') {
    // 1) Warm Render /health so it stays awake 24/7
    $url = rtrim($backend, '/') . '/health';
    $t0 = microtime(true);
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 20,
        CURLOPT_CONNECTTIMEOUT => 8,
        CURLOPT_SSL_VERIFYPEER => false,
    ]);
    $res = curl_exec($ch);
    $hc = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $err = curl_error($ch);
    curl_close($ch);
    $warm['ms'] = (int)round((microtime(true) - $t0) * 1000);
    $warm['ok'] = ($hc === 200 && $res !== false);
    $warm['error'] = $warm['ok'] ? null : ($err ?: ('HTTP ' . $hc));

    // 2) Trigger Render self-healing /api/cron (runs ensure_restored_db() if DB ever booted thin)
    $cronUrl = rtrim($backend, '/') . '/api/cron?key=likesauto2026';
    $t1 = microtime(true);
    $ch2 = curl_init($cronUrl);
    curl_setopt_array($ch2, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 25,
        CURLOPT_CONNECTTIMEOUT => 8,
        CURLOPT_SSL_VERIFYPEER => false,
    ]);
    $res2 = curl_exec($ch2);
    $hc2 = (int)curl_getinfo($ch2, CURLINFO_HTTP_CODE);
    curl_close($ch2);
    $heal['ms'] = (int)round((microtime(true) - $t1) * 1000);
    $heal['ok'] = ($hc2 === 200 && $res2 !== false);
}

// 3) Ensure off-webroot daily backup exists on Visperhost (keeps last 14 days)
$srcDb = __DIR__ . '/.la-db-restore-latest.db';
if (is_file($srcDb) && filesize($srcDb) > 100000) {
    $privDir = dirname(__DIR__) . '/private_backups';
    if (!is_dir($privDir)) {
        @mkdir($privDir, 0700, true);
    }
    if (is_dir($privDir) && is_writable($privDir)) {
        $dayFile = $privDir . '/likes-auto-' . date('Y-m-d') . '.db';
        if (!is_file($dayFile) || (time() - (int)@filemtime($dayFile)) > 21600) {
            @copy($srcDb, $dayFile);
            @chmod($dayFile, 0600);
            @copy($srcDb, $privDir . '/likes-auto-latest.db');
            @chmod($privDir . '/likes-auto-latest.db', 0600);
        }
        $dailyBackup['ok'] = is_file($dayFile);
        $dailyBackup['file'] = basename($dayFile);
    }
}

echo json_encode([
    'ok' => true,
    'php' => PHP_VERSION,
    'backend' => $backend,
    'warm' => $warm,
    'self_heal' => $heal,
    'daily_backup' => $dailyBackup,
    'daily_curate' => $curate,
], JSON_UNESCAPED_UNICODE);
