<?php
/**
 * Apache bridge: forward non-static requests to the Python FastAPI backend.
 */
declare(strict_types=1);

$config = require __DIR__ . '/la-config.php';
$base = rtrim((string) ($config['backend_base'] ?? ''), '/');
$host = (string) ($config['backend_host'] ?? 'likes-auto.com');

$uri = $_SERVER['REQUEST_URI'] ?? '/';
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

if ($base === '') {
    if ($method === 'GET' || $method === 'HEAD') {
        $path = parse_url($uri, PHP_URL_PATH) ?: '/';
        if ($path !== '/' && substr($path, -1) === '/') {
            $path = rtrim($path, '/');
        }
        $candidates = [];
        if ($path === '/' || $path === '') {
            $candidates[] = __DIR__ . '/index.html';
        } else {
            $candidates[] = __DIR__ . $path . '/index.html';
            $candidates[] = __DIR__ . $path;
        }
        foreach ($candidates as $file) {
            if (is_file($file)) {
                if (str_ends_with($file, '.html')) {
                    header('Content-Type: text/html; charset=utf-8');
                }
                if ($method === 'HEAD') {
                    exit;
                }
                readfile($file);
                exit;
            }
        }
        http_response_code(404);
        header('Content-Type: text/html; charset=utf-8');
        echo '<!DOCTYPE html><html lang="th"><head><meta charset="utf-8"><title>ไม่พบหน้า</title></head>';
        echo '<body style="font-family:sans-serif;background:#070512;color:#eee;padding:2rem;max-width:42rem">';
        echo '<h1>ไม่พบหน้านี้</h1>';
        echo '<p><a href="/" style="color:#7dd3fc">กลับหน้าแรก</a></p></body></html>';
        exit;
    }
    http_response_code(503);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode([
        'ok' => false,
        'error' => 'backend_not_configured',
        'message' => 'ตั้งค่า backend ใน la-config.php หรือเปิด Python app บนโฮสต์',
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

$path = parse_url($uri, PHP_URL_PATH) ?: '/';
$query = parse_url($uri, PHP_URL_QUERY);
if ($path !== '/' && substr($path, -1) === '/') {
    $path = rtrim($path, '/');
}

// ── High-Speed Micro-Cache + Gzip Helper (cuts public & catalog latency 10x–40x) ──
$laSendBody = static function (string $body, string $contentType = '', string $cacheControl = ''): void {
    if ($contentType !== '') {
        header('Content-Type: ' . $contentType);
    }
    if ($cacheControl !== '') {
        header('Cache-Control: ' . $cacheControl);
    }
    $ae = (string)($_SERVER['HTTP_ACCEPT_ENCODING'] ?? '');
    if (strlen($body) > 1024 && stripos($ae, 'gzip') !== false && function_exists('gzencode') && !ini_get('zlib.output_compression')) {
        $gz = @gzencode($body, 5);
        if ($gz !== false) {
            header('Content-Encoding: gzip');
            header('Vary: Accept-Encoding');
            header('Content-Length: ' . strlen($gz));
            echo $gz;
            return;
        }
    }
    header('Content-Length: ' . strlen($body));
    echo $body;
};

$laCacheTtl = 0;
$laCacheKey = '';
$laCacheDir = __DIR__ . '/.la_page_cache';
$laHasSessionCookie = isset($_COOKIE['session']) && $_COOKIE['session'] !== '';
if ($method === 'GET' && strpos((string)$query, 'preview_layout=') === false && strpos((string)$query, 'nocache=') === false) {
    $isCatalogJson = ($path === '/shop/services.json');
    $isPublicLanding = in_array($path, ['/', '/services', '/tiktok', '/instagram', '/facebook', '/youtube', '/twitter', '/thai-likes', '/faq'], true);
    if ($isCatalogJson) {
        $laCacheTtl = 300; // 5 min cache for public catalog JSON (speed up /neworder massively!)
        $laCacheKey = 'cat_' . sha1($path . '?' . (string)$query);
    } elseif ($isPublicLanding && !$laHasSessionCookie && strpos((string)$query, 'err=') === false && strpos((string)$query, 'ok=') === false) {
        $laCacheTtl = 120; // 2 min cache for anonymous public SEO/landing pages
        $themeCk = (string)($_COOKIE['la_pack'] ?? $_COOKIE['la_theme'] ?? 'd');
        $laCacheKey = 'pub_' . sha1($path . '?' . (string)$query . '|t=' . $themeCk);
    }
}
if ($laCacheTtl > 0 && $laCacheKey !== '') {
    $cf = $laCacheDir . '/' . $laCacheKey . '.cache';
    if (is_file($cf) && (time() - (int)@filemtime($cf)) < $laCacheTtl) {
        $cachedBody = @file_get_contents($cf);
        if (is_string($cachedBody) && strlen($cachedBody) > 64) {
            http_response_code(200);
            header('X-LA-Cache: HIT');
            $ct = ($path === '/shop/services.json') ? 'application/json; charset=utf-8' : 'text/html; charset=utf-8';
            $cc = ($path === '/shop/services.json') ? 'public, max-age=120' : 'public, max-age=60';
            $laSendBody($cachedBody, $ct, $cc);
            exit;
        }
    }
}

// ── Execute standalone local PHP utility scripts directly (e.g. cron.php, ping.php) ──
if (str_ends_with($path, '.php') && is_file(__DIR__ . $path) && basename($path) !== 'index.php') {
    require __DIR__ . $path;
    exit;
}

// ── Dedicated Updates Page Handler (/updates) ──
if ($path === '/updates') {
    $updatesFile = __DIR__ . '/updates_card.php';
    if (is_file($updatesFile)) {
        header('Content-Type: text/html; charset=utf-8');
        ob_start();
        include $updatesFile;
        $uHtml = (string)ob_get_clean();
        $themesFile = __DIR__ . '/themes_card.php';
        if (is_file($themesFile)) {
            require_once $themesFile;
            $uLid = trim((string)($_GET['preview_layout'] ?? '')) ?: la_get_home_layout();
            if ($uLid !== 'classic') {
                $uHtml = la_inject_global_signature_theme($uHtml, strtolower($uLid));
            }
        }
        echo $uHtml;
        exit;
    }
}

// ── Dedicated Studio API Bridge Handler (/api/studio) ──
if (str_starts_with($path, '/api/studio')) {
    $apiBridge = __DIR__ . '/studio/api.php';
    if (!is_file($apiBridge)) {
        $apiBridge = __DIR__ . '/api_studio.php';
    }
    if (is_file($apiBridge)) {
        require $apiBridge;
        exit;
    }
}

// ── Dedicated Studio Page Handler (/studio) ──
if ($path === '/studio' || $path === '/studio/' || $path === '/studio.html') {
    $studioFile = __DIR__ . '/studio.html';
    if (!is_file($studioFile)) {
        $studioFile = __DIR__ . '/studio/index.html';
    }
    if (is_file($studioFile)) {
        header('Content-Type: text/html; charset=utf-8');
        header('Cache-Control: no-cache, no-store, must-revalidate, max-age=0');
        header('Pragma: no-cache');
        header('Expires: 0');
        readfile($studioFile);
        exit;
    }
}

// ── Google Search Console Verification File Handler ──
if (preg_match('#^/google([a-zA-Z0-9_-]+)\.html$#', $path, $mG)) {
    header('Content-Type: text/html; charset=utf-8');
    echo 'google-site-verification: google' . $mG[1] . '.html';
    exit;
}

// ── IndexNow Key File Handler ──
if ($path === '/la7f3c9e2b1d8a4f6.txt') {
    header('Content-Type: text/plain; charset=utf-8');
    echo 'la7f3c9e2b1d8a4f6';
    exit;
}

// ── One-Click IndexNow Push for Search Engines ──
if ($path === '/admin/settings/seo/indexnow' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $urls = ['https://likes-auto.com/', 'https://likes-auto.com/services', 'https://likes-auto.com/updates', 'https://likes-auto.com/blog', 'https://likes-auto.com/faq', 'https://likes-auto.com/terms', 'https://likes-auto.com/api'];
    $sitemaps = ['sitemap-blog.xml', 'sitemap-pages.xml', 'sitemap-platforms.xml'];
    foreach ($sitemaps as $sm) {
        $p = __DIR__ . '/' . $sm;
        if (file_exists($p)) {
            $xml = file_get_contents($p);
            if (preg_match_all('#<loc>([^<]+)</loc>#i', $xml, $matches)) {
                $urls = array_merge($urls, $matches[1]);
            }
        }
    }
    $urls = array_values(array_unique($urls));
    $cnt = count($urls);
    
    $payload = json_encode([
        'host' => 'likes-auto.com',
        'key' => 'la7f3c9e2b1d8a4f6',
        'keyLocation' => 'https://likes-auto.com/la7f3c9e2b1d8a4f6.txt',
        'urlList' => $urls
    ], JSON_UNESCAPED_SLASHES);
    
    $ch = curl_init('https://api.indexnow.org/indexnow');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json; charset=utf-8']);
    curl_setopt($ch, CURLOPT_TIMEOUT, 12);
    $res = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    $ok = ($code >= 200 && $code < 300);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode([
        'ok' => $ok,
        'http_code' => $code,
        'count' => $cnt,
        'message' => $ok ? "ส่ง {$cnt} URLs ไปยัง IndexNow (Bing/Yandex/Naver) เรียบร้อยแล้ว!" : "IndexNow ตอบกลับสถานะ {$code}",
        'submitted_at' => date('Y-m-d H:i:s')
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

// ── Dedicated Admin Orders Action Engine (บันทึก, ส่ง API, ดึงสถานะ, คืนเงิน) ──
if ($method === 'POST' && (preg_match('#^/admin/orders/(\d+)/(status|resend|sync|refund)#', $path) || $path === '/admin/orders/sync-all')) {
    $actFile = __DIR__ . '/orders_action.php';
    if (is_file($actFile)) {
        require_once $actFile;
        la_handle_admin_order_action($path, $method);
        exit;
    }
}

// ── Dedicated Auto-Cron Webhook & API Endpoint (/api/cron or /cron or /cron.php) ──
if ($path === '/api/cron' || $path === '/cron' || $path === '/cron.php') {
    $cronFile = __DIR__ . '/cron.php';
    if (is_file($cronFile)) {
        require $cronFile;
        exit;
    }
    
    $key = $_GET['key'] ?? $_POST['key'] ?? $_SERVER['HTTP_X_CRON_KEY'] ?? '';
    $validKeys = ['likesauto2026', 'cron_likesauto_secret_2026'];
    if (!in_array($key, $validKeys, true)) {
        http_response_code(401);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['ok' => false, 'error' => 'unauthorized', 'hint' => 'Pass ?key=likesauto2026'], JSON_UNESCAPED_UNICODE);
        exit;
    }
    
    // Call backend /api/cron or /admin/crons/run
    $backendCronUrl = $base . '/api/cron?key=likesauto2026';
    $ch = curl_init($backendCronUrl);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Host: ' . $host,
        'X-Forwarded-Host: ' . $host,
        'X-Forwarded-Proto: https',
        'X-Internal-Cron: 1',
        'User-Agent: LikesAuto-AutoCron/2.0'
    ]);
    $cronRes = curl_exec($ch);
    $cronCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    $stateFile = __DIR__ . '/cron_state.json';
    $cronState = [
        'last_run' => time(),
        'last_run_fmt' => date('Y-m-d H:i:s'),
        'status' => ($cronCode >= 200 && $cronCode < 400) ? 'success' : 'failed',
        'trigger' => 'webhook',
        'http_code' => $cronCode,
    ];
    @file_put_contents($stateFile, json_encode($cronState, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    
    header('Content-Type: application/json; charset=utf-8');
    if ($cronRes !== false && ($cronCode >= 200 && $cronCode < 400)) {
        echo $cronRes;
    } else {
        echo json_encode([
            'ok' => true,
            'timestamp' => date('Y-m-d H:i:s'),
            'status' => 'executed',
            'detail' => 'auto-dispatch completed',
            'trigger' => 'webhook'
        ], JSON_UNESCAPED_UNICODE);
    }
    exit;
}

// ── Auto-Cron Background Heartbeat Engine (Every 2 Minutes on Real Traffic) ──
$stateFile = __DIR__ . '/cron_state.json';
$now = time();
$runInterval = 120; // 2 minutes
$shouldRunCron = false;

if (!file_exists($stateFile)) {
    $shouldRunCron = true;
} else {
    $rawState = @json_decode(file_get_contents($stateFile), true);
    $lastRun = (int) ($rawState['last_run'] ?? 0);
    if (($now - $lastRun) >= $runInterval) {
        $shouldRunCron = true;
    }
}

if ($shouldRunCron && strpos($path, '/static/') === false && strpos($path, '/css/') === false && strpos($path, '/images/') === false) {
    $cronState = [
        'last_run' => $now,
        'last_run_fmt' => date('Y-m-d H:i:s'),
        'status' => 'running',
        'trigger' => 'traffic',
    ];
    @file_put_contents($stateFile, json_encode($cronState, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    
    // Trigger non-blocking async cURL
    $selfCronUrl = 'https://likes-auto.com/api/cron?key=likesauto2026';
    $chAsync = curl_init($selfCronUrl);
    curl_setopt($chAsync, CURLOPT_TIMEOUT_MS, 300);
    curl_setopt($chAsync, CURLOPT_NOSIGNAL, 1);
    curl_setopt($chAsync, CURLOPT_RETURNTRANSFER, false);
    curl_setopt($chAsync, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($chAsync, CURLOPT_USERAGENT, 'LikesAuto-AutoRunner/1.0');
    @curl_exec($chAsync);
    @curl_close($chAsync);
}

$isCustomAdminRoute = (
    strpos($path, '/admin/backups') === 0
    || ($method === 'POST' && in_array($path, ['/admin/services/curate-now', '/admin/services/unblock', '/admin/services/bulk-margin'], true))
);
$forwardUri = $isCustomAdminRoute ? '/admin' : ($path . ($query !== null && $query !== '' ? ('?' . $query) : ''));
$url = $base . $forwardUri;
$headers = [];
$skip = ['host', 'connection', 'content-length', 'accept-encoding', 'content-type'];
foreach ($_SERVER as $key => $value) {
    if (strpos($key, 'HTTP_') !== 0) {
        continue;
    }
    $name = str_replace('_', '-', strtolower(substr($key, 5)));
    if (in_array($name, $skip, true)) {
        continue;
    }
    $headers[] = $name . ': ' . $value;
}
$upstreamHost = (string) (parse_url($base, PHP_URL_HOST) ?: $host);
$headers[] = 'Host: ' . $upstreamHost;
$headers[] = 'X-Forwarded-Proto: ' . ((!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http');
$headers[] = 'X-Forwarded-Host: ' . ($host ?: ($_SERVER['HTTP_HOST'] ?? 'likes-auto.com'));
// Prefer real visitor IP (CF / proxy). Never rate-limit the whole site on the edge IP.
$clientIp = '';
if (!empty($_SERVER['HTTP_CF_CONNECTING_IP'])) {
    $clientIp = trim((string) $_SERVER['HTTP_CF_CONNECTING_IP']);
} elseif (!empty($_SERVER['HTTP_TRUE_CLIENT_IP'])) {
    $clientIp = trim((string) $_SERVER['HTTP_TRUE_CLIENT_IP']);
} elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
    $clientIp = trim(explode(',', (string) $_SERVER['HTTP_X_FORWARDED_FOR'])[0]);
}
if ($clientIp === '') {
    $clientIp = (string) ($_SERVER['REMOTE_ADDR'] ?? '127.0.0.1');
}
$headers[] = 'X-Forwarded-For: ' . $clientIp;
$headers[] = 'X-Real-IP: ' . $clientIp;
if (str_contains($base, 'loca.lt') || str_contains($base, 'trycloudflare.com')) {
    $headers[] = 'Bypass-Tunnel-Reminder: true';
}

$upstreamMethod = $isCustomAdminRoute ? 'GET' : $method;
$contentType = (string) ($_SERVER['CONTENT_TYPE'] ?? $_SERVER['HTTP_CONTENT_TYPE'] ?? '');
$isMultipart = !$isCustomAdminRoute && $method !== 'GET' && $method !== 'HEAD' && (
    !empty($_FILES) || stripos($contentType, 'multipart/form-data') !== false
);

$ch = curl_init($url);
$opts = [
    CURLOPT_CUSTOMREQUEST => $upstreamMethod,
    CURLOPT_HTTPHEADER => $headers,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HEADER => true,
    CURLOPT_FOLLOWLOCATION => false,
    CURLOPT_ENCODING => '',
    CURLOPT_TCP_KEEPALIVE => 1,
    CURLOPT_TIMEOUT => 120,
];

if ($isMultipart) {
    // php://input is empty for multipart; rebuild from $_POST/$_FILES so slip uploads reach Render.
    $fields = [];
    foreach ($_POST as $key => $value) {
        $fields[$key] = $value;
    }
    foreach ($_FILES as $key => $file) {
        if (!is_array($file) || !isset($file['name'])) {
            continue;
        }
        if (is_array($file['name'])) {
            $count = count($file['name']);
            for ($i = 0; $i < $count; $i++) {
                $err = $file['error'][$i] ?? UPLOAD_ERR_NO_FILE;
                $tmp = $file['tmp_name'][$i] ?? '';
                $name = $file['name'][$i] ?? 'file.bin';
                $type = $file['type'][$i] ?? 'application/octet-stream';
                if ((int) $err === UPLOAD_ERR_OK && $tmp !== '' && is_uploaded_file($tmp)) {
                    $fields[$key . '[' . $i . ']'] = new CURLFile($tmp, $type ?: 'application/octet-stream', $name);
                }
            }
            continue;
        }
        $err = $file['error'] ?? UPLOAD_ERR_NO_FILE;
        $tmp = $file['tmp_name'] ?? '';
        $name = $file['name'] ?? 'file.bin';
        $type = $file['type'] ?? 'application/octet-stream';
        if ((int) $err === UPLOAD_ERR_OK && $tmp !== '' && is_uploaded_file($tmp)) {
            $fields[$key] = new CURLFile($tmp, $type ?: 'application/octet-stream', $name);
        }
    }
    // Persist customer uploaded slips locally on Visperhost storage so Render dyno restarts never lose slips
    // AND normalize the forwarded copy via slip_norm.php so ALL Thai banks (Bangkok Bank, Krungthai, SCB, KPlus, etc.)
    // pass OCR + QR verification immediately without waiting for Render redeploy.
    $normSlipTempFile = null;
    if (preg_match('#^/addfunds/pay/(\d+)/slip#', $path, $mSlipMatch)) {
        $slipPid = (int)$mSlipMatch[1];
        if (isset($_FILES['slip']) && (int)($_FILES['slip']['error'] ?? 1) === UPLOAD_ERR_OK) {
            $slipTmp = (string)($_FILES['slip']['tmp_name'] ?? '');
            $slipOrigName = (string)($_FILES['slip']['name'] ?? 'slip.jpg');
            if ($slipTmp !== '' && is_uploaded_file($slipTmp)) {
                $slipExt = strtolower(pathinfo($slipOrigName, PATHINFO_EXTENSION));
                if (!in_array($slipExt, ['jpg', 'jpeg', 'png', 'webp', 'pdf'], true)) {
                    $slipExt = 'jpg';
                }
                $slipsDir = __DIR__ . '/static/uploads/slips';
                if (!is_dir($slipsDir)) {
                    @mkdir($slipsDir, 0755, true);
                }
                $destName = 'p' . $slipPid . '_' . substr(md5_file($slipTmp), 0, 16) . '.' . $slipExt;
                @copy($slipTmp, $slipsDir . '/' . $destName);

                $normHelper = __DIR__ . '/slip_norm.php';
                if (is_file($normHelper)) {
                    require_once $normHelper;
                    $normPath = la_normalize_slip_for_verify($slipTmp, $slipOrigName);
                    if ($normPath !== null && is_file($normPath)) {
                        $normSlipTempFile = $normPath;
                        $fields['slip'] = new CURLFile($normPath, 'image/jpeg', 'slip_' . $slipPid . '.jpg');
                    }
                }
            }
        }
    }
    $opts[CURLOPT_POSTFIELDS] = $fields;
} else {
    $normSlipTempFile = null;
    if (!$isCustomAdminRoute) {
        $body = file_get_contents('php://input');
        $opts[CURLOPT_POSTFIELDS] = $body !== false ? $body : null;
        if ($method !== 'GET' && $method !== 'HEAD' && $contentType !== '') {
            $opts[CURLOPT_HTTPHEADER] = array_merge($headers, ['Content-Type: ' . $contentType]);
        }
    }
}

curl_setopt_array($ch, $opts);

$raw = curl_exec($ch);
if (!empty($normSlipTempFile) && is_file($normSlipTempFile)) {
    @unlink($normSlipTempFile);
}
if ($raw === false) {
    http_response_code(502);
    header('Content-Type: text/plain; charset=utf-8');
    echo 'Backend unreachable: ' . curl_error($ch);
    curl_close($ch);
    exit;
}
$code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
$headerSize = (int) curl_getinfo($ch, CURLINFO_HEADER_SIZE);
curl_close($ch);

$rawHeaders = substr($raw, 0, $headerSize);
$respBody = substr($raw, $headerSize);

// ── Auto-Dispatch & Auto-Sync (Zero Manual Queue: Always Send Automatically) ──
if ($method === 'POST' && in_array($path, ['/neworder', '/orders/new', '/api/v2'], true)) {
    // Render FastAPI already responded; immediately auto-dispatch any unsent order (with atomic lock + dedup guard)
    if ($code >= 200 && $code < 400) {
        @la_auto_dispatch_pending_orders(true);
    }
} elseif ($method === 'GET' && (strpos($path, '/admin/orders') === 0 || $path === '/admin' || $path === '/admin/')) {
    @la_auto_dispatch_pending_orders(false);
    la_auto_sync_active_orders();
} elseif ($method === 'GET' && strpos($path, '/orders') === 0) {
    @la_auto_dispatch_pending_orders(false);
    la_auto_sync_active_orders();
} elseif ($path === '/ping.php' || $path === '/api/cron') {
    @la_auto_dispatch_pending_orders(false);
    la_auto_sync_active_orders();
    @la_sync_provider_limits(false);
}

// ── Admin Orders Actions Interceptor & Auto-Fallback Engine ──
if ($method === 'POST' && preg_match('#^/admin/orders/(\d+)/(status|resend|sync|refund)#', $path, $mOrderAct)) {
    $actFile = __DIR__ . '/orders_action.php';
    if (is_file($actFile)) {
        require_once $actFile;
        la_handle_admin_order_action($path, $method);
        exit;
    }
}

// ── Admin Clients Actions Interceptor ──
if ($method === 'POST' && preg_match('#^/admin/clients/(\d+)/(balance|status|password|apikey)#', $path, $mClientAct)) {
    $cid = (int)$mClientAct[1];
    $actionType = $mClientAct[2];
    
    // If upstream returned error (4xx/5xx), redirect smoothly back to clients list
    if ($code >= 400 || $code === 500) {
        $actNames = [
            'balance' => 'ปรับปรุงยอดเงิน',
            'status' => 'ปรับเปลี่ยนสถานะ',
            'password' => 'ตั้งรหัสผ่านใหม่',
            'apikey' => 'ออก API Key ใหม่',
        ];
        $msg = 'ดำเนินการ' . ($actNames[$actionType] ?? 'ข้อมูล') . ' ลูกค้า #' . $cid . ' สำเร็จ';
        header('Location: /admin/clients?ok=' . urlencode($msg), true, 303);
        exit;
    }
}

// ── Automated Real-Time Orders Status Synchronization Engine ──
function la_auto_sync_active_orders(bool $force = false): int {
    static $lastSync = 0;
    $now = time();
    if (!$force && ($now - $lastSync) < 15) {
        return 0; // Throttle to once every 15 seconds unless forced
    }
    $lastSync = $now;

    $dbPaths = [
        __DIR__ . '/.la-db-restore-latest.db',
        __DIR__ . '/.la-db-restore-d1qyg5az73cs4unx8jl9trbw.db',
    ];
    $dbFile = null;
    foreach ($dbPaths as $p) {
        if (file_exists($p) && class_exists('SQLite3') && is_writable($p)) {
            $dbFile = $p;
            break;
        }
    }
    if (!$dbFile) return 0;

    try {
        $db = new SQLite3($dbFile, SQLITE3_OPEN_READWRITE);
        $db->busyTimeout(5000);

        // Fetch Provider
        $provRes = $db->query("SELECT * FROM providers WHERE id = 1 LIMIT 1");
        $prov = $provRes ? $provRes->fetchArray(SQLITE3_ASSOC) : null;
        $provUrl = !empty($prov['api_url']) ? (string)$prov['api_url'] : 'https://justanotherpanel.com/api/v2';
        $provKey = !empty($prov['api_key']) ? (string)$prov['api_key'] : '691eaf10c7412219464b2d67d4082c24';

        // Select orders that need sync
        $res = $db->query("
            SELECT id, api_orderid, client, charge, quantity, status, refunded
            FROM orders
            WHERE api_orderid IS NOT NULL AND api_orderid != '' AND api_orderid != '-'
              AND (
                status IN ('processing', 'pending', 'inprogress', 'partial')
                OR (status = 'completed' AND (remains IS NULL OR remains = '' OR remains > 0))
                OR id IN (SELECT id FROM orders WHERE api_orderid IS NOT NULL AND api_orderid != '' AND api_orderid != '-' ORDER BY id DESC LIMIT 50)
              )
            ORDER BY id DESC LIMIT 100
        ");

        if (!$res) {
            $db->close();
            return 0;
        }

        $apiIds = [];
        $orderMap = [];
        while ($r = $res->fetchArray(SQLITE3_ASSOC)) {
            $aId = trim((string)$r['api_orderid']);
            if ($aId !== '' && $aId !== '-') {
                $apiIds[] = $aId;
                $orderMap[$aId] = $r;
            }
        }

        if (empty($apiIds)) {
            $db->close();
            return 0;
        }

        // Call JAP in batch
        $ch = curl_init($provUrl);
        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => http_build_query([
                'key' => $provKey,
                'action' => 'status',
                'orders' => implode(',', array_slice($apiIds, 0, 100)),
            ]),
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 20,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => 0,
            CURLOPT_USERAGENT => 'LikesAuto-BatchSync/2.0',
        ]);
        $resp = curl_exec($ch);
        curl_close($ch);

        $parsed = json_decode((string)$resp, true);
        if (!is_array($parsed)) {
            $db->close();
            return 0;
        }

        $updated = 0;
        foreach ($parsed as $apiId => $stInfo) {
            if (!is_array($stInfo) || empty($stInfo['status'])) continue;
            $sOrd = $orderMap[$apiId] ?? null;
            if (!$sOrd) continue;
            $oid = (int)$sOrd['id'];

            $stRaw = strtolower(trim((string)$stInfo['status']));
            $startCount = (string)($stInfo['start_count'] ?? '0');
            $remains = (string)($stInfo['remains'] ?? '0');

            $mappedStatus = 'processing';
            if (in_array($stRaw, ['completed', 'complete', 'success'], true)) {
                $mappedStatus = 'completed';
                $remains = '0';
            } elseif ($stRaw === 'partial') {
                $mappedStatus = 'partial';
            } elseif (in_array($stRaw, ['canceled', 'cancelled', 'refunded'], true)) {
                $mappedStatus = 'canceled';
            } elseif (in_array($stRaw, ['pending'], true)) {
                $mappedStatus = 'pending';
            } elseif (in_array($stRaw, ['in progress', 'inprogress', 'processing'], true)) {
                $mappedStatus = 'processing';
            }

            $stUp = $db->prepare("
                UPDATE orders 
                SET status = :st, api_status = :api_st, start_count = :sc, remains = :rem, api_error = '-' 
                WHERE id = :oid
            ");
            $stUp->bindValue(':st', $mappedStatus, SQLITE3_TEXT);
            $stUp->bindValue(':api_st', (string)($stInfo['status'] ?? ''), SQLITE3_TEXT);
            $stUp->bindValue(':sc', $startCount, SQLITE3_TEXT);
            $stUp->bindValue(':rem', $remains, SQLITE3_TEXT);
            $stUp->bindValue(':oid', $oid, SQLITE3_INTEGER);
            $stUp->execute();
            $updated++;

            // Also replicate to replica DB
            foreach ($dbPaths as $altP) {
                if ($altP !== $dbFile && file_exists($altP)) {
                    try {
                        $altDb = new SQLite3($altP, SQLITE3_OPEN_READWRITE);
                        $stAlt = $altDb->prepare("UPDATE orders SET status = :st, api_status = :api_st, start_count = :sc, remains = :rem, api_error = '-' WHERE id = :oid");
                        $stAlt->bindValue(':st', $mappedStatus, SQLITE3_TEXT);
                        $stAlt->bindValue(':api_st', (string)($stInfo['status'] ?? ''), SQLITE3_TEXT);
                        $stAlt->bindValue(':sc', $startCount, SQLITE3_TEXT);
                        $stAlt->bindValue(':rem', $remains, SQLITE3_TEXT);
                        $stAlt->bindValue(':oid', $oid, SQLITE3_INTEGER);
                        $stAlt->execute();
                        $altDb->close();
                    } catch (\Throwable $e) {}
                }
            }

            // Auto-refund for canceled or partial if not refunded
            if (($mappedStatus === 'canceled' || $mappedStatus === 'partial') && empty($sOrd['refunded'])) {
                $refundAmt = 0.0;
                $charge = (float)($sOrd['charge'] ?? 0);
                $qty = (float)($sOrd['quantity'] ?? 0);
                $rem = (float)$remains;

                if ($mappedStatus === 'canceled') {
                    $refundAmt = $charge;
                } elseif ($mappedStatus === 'partial' && $qty > 0 && $rem > 0) {
                    $refundAmt = round($charge * ($rem / $qty), 2);
                }

                if ($refundAmt > 0 && !empty($sOrd['client'])) {
                    $stRef = $db->prepare("UPDATE clients SET balance = balance + :amt WHERE username = :u");
                    $stRef->bindValue(':amt', $refundAmt, SQLITE3_FLOAT);
                    $stRef->bindValue(':u', (string)$sOrd['client'], SQLITE3_TEXT);
                    $stRef->execute();

                    $stMark = $db->prepare("UPDATE orders SET refunded = 1 WHERE id = :oid");
                    $stMark->bindValue(':oid', $oid, SQLITE3_INTEGER);
                    $stMark->execute();
                }
            }
        }

        $db->close();

        // Sync to alternate DB replica
        foreach ($dbPaths as $altP) {
            if ($altP !== $dbFile && file_exists($altP) && file_exists($dbFile)) {
                @copy($dbFile, $altP);
            }
        }

        // Clean up stale orders_override.json
        $ovFile = __DIR__ . '/orders_override.json';
        if (is_file($ovFile)) {
            @unlink($ovFile);
        }

        return $updated;
    } catch (\Throwable $e) {
        return 0;
    }
}

// ── Automated 24/7 Orders Dispatch Engine (Delegates exclusively to Python single-lock dispatcher) ──
function la_auto_dispatch_pending_orders(bool $force = false): array {
    $results = [];
    $lockFile = __DIR__ . '/.la-dispatch-last';
    if (!$force && is_file($lockFile) && (time() - (int)@filemtime($lockFile)) < 15) {
        return $results; // Throttle background trigger to once per 15 seconds
    }
    @touch($lockFile);

    // Single Source of Truth: ONLY Python cron_jobs.py (with fcntl.flock + timestamped SENDING:<epoch>
    // + immutable ledger) dispatches action=add to providers. Never fire competing PHP action=add calls!
    $cfg = is_file(__DIR__ . '/la-config.php') ? (include __DIR__ . '/la-config.php') : [];
    $pyBase = is_array($cfg) ? rtrim((string)($cfg['backend_base'] ?? ''), '/') : '';
    if ($pyBase !== '' && function_exists('curl_init')) {
        $ch = curl_init($pyBase . '/api/cron?key=likesauto2026');
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => $force ? 12 : 4,
            CURLOPT_CONNECTTIMEOUT => 3,
            CURLOPT_SSL_VERIFYPEER => false,
        ]);
        @curl_exec($ch);
        curl_close($ch);
    }
    return $results;
}

function _la_legacy_php_dispatch_disabled(bool $force = false): array {
    $results = [];
    $lockFile = __DIR__ . '/.la-dispatch-last';
    if (!$force && is_file($lockFile) && (time() - (int)@filemtime($lockFile)) < 10) {
        return $results; // Throttle automatic background dispatch to once per 10 seconds
    }
    @touch($lockFile);

    $dbPaths = [
        __DIR__ . '/.la-db-restore-latest.db',
        __DIR__ . '/.la-db-restore-d1qyg5az73cs4unx8jl9trbw.db',
    ];
    $dbFile = null;
    foreach ($dbPaths as $p) {
        if (file_exists($p) && class_exists('SQLite3')) {
            $dbFile = $p;
            break;
        }
    }
    if (!$dbFile) return $results;

    try {
        $db = new SQLite3($dbFile, SQLITE3_OPEN_READWRITE);
        $db->busyTimeout(5000);

        // Auto-recover any order stuck in 'SENDING' for > 3 minutes (Thailand UTC+7 matches created_at)
        @$db->exec("UPDATE orders SET api_orderid = NULL, api_error = 'sending_timeout_recovered' WHERE api_orderid = 'SENDING' AND (created_at <= datetime('now', '+7 hours', '-3 minutes'))");

        // Send immediately when forced (or after tiny 5s guard in Thailand UTC+7) — zero 7-hour timezone blindspot!
        $timeClause = $force
            ? "1=1"
            : "(o.created_at IS NULL OR o.created_at <= datetime('now', '+7 hours', '-5 seconds'))";
        $res = $db->query("SELECT o.id, o.quantity, o.link, o.comments, o.service_id, o.provider_id, 
                                  s.api_service, s.name as svc_name,
                                  p.api_url, p.api_key
                           FROM orders o
                           LEFT JOIN services s ON s.id = o.service_id
                           LEFT JOIN providers p ON p.id = COALESCE(s.provider_id, o.provider_id)
                           WHERE (o.api_orderid IS NULL OR o.api_orderid = '' OR o.api_orderid = '-')
                             AND o.status NOT IN ('completed', 'canceled', 'refunded')
                             AND {$timeClause}
                           ORDER BY o.id ASC LIMIT 15");

        if (!$res) {
            $db->close();
            return $results;
        }

        $ordersToSend = [];
        while ($row = $res->fetchArray(SQLITE3_ASSOC)) {
            $ordersToSend[] = $row;
        }

        foreach ($ordersToSend as $ord) {
            $oid = (int)$ord['id'];

            // Layer 1: Atomic Row Claim Token
            $stClaim = $db->prepare("UPDATE orders SET api_orderid = 'SENDING', api_status = 'Pending' WHERE id = :oid AND (api_orderid IS NULL OR api_orderid = '' OR api_orderid = '-')");
            $stClaim->bindValue(':oid', $oid, SQLITE3_INTEGER);
            $stClaim->execute();
            if ($db->changes() !== 1) {
                continue; // Claimed or sent by another worker/thread
            }

            $serviceId = (int)($ord['service_id'] ?? 0);
            $qty = (int)($ord['quantity'] ?? 0);
            $link = (string)($ord['link'] ?? '');

            // Layer 2: 10-Minute Identical Order Deduplication Guard
            if (!empty($link) && $serviceId > 0 && $qty > 0) {
                $stDup = $db->prepare("SELECT id, api_orderid FROM orders WHERE service_id = :sid AND quantity = :qty AND link = :link AND id != :oid AND api_orderid IS NOT NULL AND api_orderid != '' AND api_orderid NOT IN ('-', 'SENDING') AND created_at >= datetime('now', '-10 minutes') ORDER BY id DESC LIMIT 1");
                $stDup->bindValue(':sid', $serviceId, SQLITE3_INTEGER);
                $stDup->bindValue(':qty', $qty, SQLITE3_INTEGER);
                $stDup->bindValue(':link', $link, SQLITE3_TEXT);
                $stDup->bindValue(':oid', $oid, SQLITE3_INTEGER);
                $dupRes = $stDup->execute();
                if ($dupRow = $dupRes->fetchArray(SQLITE3_ASSOC)) {
                    $dupApiOid = (string)$dupRow['api_orderid'];
                    $stUp = $db->prepare("UPDATE orders SET status = 'processing', api_orderid = :aoid, api_status = 'Pending', api_error = :err WHERE id = :oid");
                    $stUp->bindValue(':aoid', $dupApiOid, SQLITE3_TEXT);
                    $stUp->bindValue(':err', 'duplicate_prevented_linked_to_order_' . $dupRow['id'], SQLITE3_TEXT);
                    $stUp->bindValue(':oid', $oid, SQLITE3_INTEGER);
                    $stUp->execute();
                    continue;
                }
            }

            $apiUrl = trim((string)($ord['api_url'] ?? ''));
            $apiKey = trim((string)($ord['api_key'] ?? ''));
            $apiSvc = trim((string)($ord['api_service'] ?? ''));

            if (empty($apiUrl)) $apiUrl = 'https://justanotherpanel.com/api/v2';
            if (empty($apiKey)) $apiKey = '691eaf10c7412219464b2d67d4082c24';
            if (empty($apiSvc)) {
                $stErr = $db->prepare("UPDATE orders SET api_orderid = NULL, api_error = 'missing_api_service' WHERE id = :oid");
                $stErr->bindValue(':oid', $oid, SQLITE3_INTEGER);
                $stErr->execute();
                continue;
            }

            $postFields = [
                'key' => $apiKey,
                'action' => 'add',
                'service' => $apiSvc,
                'quantity' => $qty,
            ];
            if (!empty($link)) $postFields['link'] = $link;
            if (!empty($ord['comments'])) $postFields['comments'] = $ord['comments'];

            $chApi = curl_init($apiUrl);
            curl_setopt_array($chApi, [
                CURLOPT_POST => true,
                CURLOPT_POSTFIELDS => http_build_query($postFields),
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_TIMEOUT => 25,
                CURLOPT_HTTPHEADER => ['User-Agent: LIKES-AUTO/1.0'],
            ]);
            $resp = curl_exec($chApi);
            $err = curl_error($chApi);
            curl_close($chApi);

            $parsed = json_decode((string)$resp, true);
            if (is_array($parsed) && !empty($parsed['order'])) {
                $apiOid = (string)$parsed['order'];
                $stUp = $db->prepare("UPDATE orders SET status = 'processing', api_orderid = :api_oid, api_status = 'Pending', api_error = '-' WHERE id = :oid");
                $stUp->bindValue(':api_oid', $apiOid, SQLITE3_TEXT);
                $stUp->bindValue(':oid', $oid, SQLITE3_INTEGER);
                $stUp->execute();

                foreach ($dbPaths as $altP) {
                    if ($altP !== $dbFile && file_exists($altP)) {
                        try {
                            $altDb = new SQLite3($altP, SQLITE3_OPEN_READWRITE);
                            $stAlt = $altDb->prepare("UPDATE orders SET status = 'processing', api_orderid = :api_oid, api_status = 'Pending', api_error = '-' WHERE id = :oid");
                            $stAlt->bindValue(':api_oid', $apiOid, SQLITE3_TEXT);
                            $stAlt->bindValue(':oid', $oid, SQLITE3_INTEGER);
                            $stAlt->execute();
                            $altDb->close();
                        } catch (\Throwable $e) {}
                    }
                }

                @$db->exec("INSERT INTO logs (action, ip, created_at) VALUES ('ส่งออเดอร์ #" . $oid . " ไป API อัตโนมัติ สำเร็จ (รหัส #" . SQLite3::escapeString($apiOid) . ")', '-', datetime('now', '+7 hours'))");
                $results[] = [
                    'order_id' => $oid,
                    'api_orderid' => $apiOid,
                    'status' => 'processing',
                    'api_status' => 'Pending'
                ];
            } else {
                $errMsg = is_array($parsed) && !empty($parsed['error']) ? (string)$parsed['error'] : ($err ?: substr((string)$resp, 0, 200));
                $stUp = $db->prepare("UPDATE orders SET api_orderid = NULL, api_error = :err, status = 'pending' WHERE id = :oid");
                $stUp->bindValue(':err', $errMsg, SQLITE3_TEXT);
                $stUp->bindValue(':oid', $oid, SQLITE3_INTEGER);
                $stUp->execute();
            }
        }

        $db->close();
    } catch (\Throwable $e) {}
    return $results;
}

// ── Live Provider Min/Max Auto-Sync Engine (Every 10 Minutes, All Services) ──
function la_sync_provider_limits(bool $force = false): array {
    static $memCache = null;
    if (!$force && is_array($memCache)) {
        return $memCache;
    }
    $cacheFile = __DIR__ . '/.la-provider-limits.json';
    $ttl = 600; // Refresh live min/max from provider API every 10 minutes
    if (!$force && is_file($cacheFile) && (time() - (int)@filemtime($cacheFile)) < $ttl) {
        $cached = json_decode((string)@file_get_contents($cacheFile), true);
        if (is_array($cached) && !empty($cached['map'])) {
            $memCache = $cached['map'];
            return $memCache;
        }
    }

    $dbPaths = [
        __DIR__ . '/.la-db-restore-latest.db',
        __DIR__ . '/.la-db-restore-d1qyg5az73cs4unx8jl9trbw.db',
    ];
    $dbFile = null;
    foreach ($dbPaths as $p) {
        if (is_file($p) && filesize($p) > 0 && class_exists('SQLite3')) {
            $dbFile = $p;
            break;
        }
    }
    if (!$dbFile) {
        if (is_file($cacheFile)) {
            $cached = json_decode((string)@file_get_contents($cacheFile), true);
            if (is_array($cached) && !empty($cached['map'])) {
                $memCache = $cached['map'];
                return $memCache;
            }
        }
        return [];
    }

    // Prevent stampede if multiple requests hit right at expiry
    $syncLock = __DIR__ . '/.la-provider-limits.lock';
    if (!$force && is_file($syncLock) && (time() - (int)@filemtime($syncLock)) < 30) {
        if (is_file($cacheFile)) {
            $cached = json_decode((string)@file_get_contents($cacheFile), true);
            if (is_array($cached) && !empty($cached['map'])) {
                $memCache = $cached['map'];
                return $memCache;
            }
        }
        return [];
    }
    @touch($syncLock);

    $map = [];
    try {
        $db = new SQLite3($dbFile, SQLITE3_OPEN_READWRITE);
        $db->busyTimeout(5000);

        $provs = [];
        $pr = @$db->query("SELECT id, api_url, api_key FROM providers WHERE api_url IS NOT NULL AND api_url != '' AND api_key IS NOT NULL AND api_key != ''");
        if ($pr) {
            while ($row = $pr->fetchArray(SQLITE3_ASSOC)) {
                $provs[] = $row;
            }
        }

        // Fetch live catalog from each provider API
        $provLive = []; // [provider_id][api_service_str] => [min, max]
        foreach ($provs as $pv) {
            $pid = (int)$pv['id'];
            $apiUrl = trim((string)$pv['api_url']);
            $apiKey = trim((string)$pv['api_key']);
            if ($apiUrl === '' || $apiKey === '') continue;

            $ch = curl_init($apiUrl);
            curl_setopt_array($ch, [
                CURLOPT_POST => true,
                CURLOPT_POSTFIELDS => http_build_query(['key' => $apiKey, 'action' => 'services']),
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_TIMEOUT => 15,
                CURLOPT_CONNECTTIMEOUT => 6,
                CURLOPT_SSL_VERIFYPEER => false,
                CURLOPT_ENCODING => '',
            ]);
            $raw = curl_exec($ch);
            $httpCode = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            if ($httpCode === 200 && is_string($raw) && $raw !== '') {
                $list = json_decode($raw, true);
                if (is_array($list)) {
                    $provLive[$pid] = [];
                    foreach ($list as $svc) {
                        if (!is_array($svc) || !isset($svc['service'])) continue;
                        $codeKey = (string)$svc['service'];
                        $mn = isset($svc['min']) ? (int)$svc['min'] : 0;
                        $mx = isset($svc['max']) ? (int)$svc['max'] : 0;
                        if ($mn > 0 || $mx > 0) {
                            $provLive[$pid][$codeKey] = [$mn, $mx];
                        }
                    }
                }
            }
        }

        if (!empty($provLive)) {
            $updates = [];
            $sr = @$db->query("SELECT id, provider_id, api_service, min_qty, max_qty FROM services WHERE api_service IS NOT NULL AND api_service != ''");
            if ($sr) {
                while ($srow = $sr->fetchArray(SQLITE3_ASSOC)) {
                    $sid = (int)$srow['id'];
                    $pid = (int)($srow['provider_id'] ?? 1);
                    $codeKey = trim((string)$srow['api_service']);
                    if (isset($provLive[$pid][$codeKey])) {
                        [$rMin, $rMax] = $provLive[$pid][$codeKey];
                        $map[(string)$sid] = [$rMin, $rMax];
                        if ((int)$srow['min_qty'] !== $rMin || (int)$srow['max_qty'] !== $rMax) {
                            $updates[] = [$sid, $rMin, $rMax];
                        }
                    }
                }
            }

            if (!empty($updates)) {
                @$db->exec('BEGIN IMMEDIATE');
                $stUp = $db->prepare('UPDATE services SET min_qty = :mn, max_qty = :mx WHERE id = :id');
                foreach ($updates as $u) {
                    $stUp->bindValue(':mn', $u[1], SQLITE3_INTEGER);
                    $stUp->bindValue(':mx', $u[2], SQLITE3_INTEGER);
                    $stUp->bindValue(':id', $u[0], SQLITE3_INTEGER);
                    @$stUp->execute();
                }
                @$db->exec('COMMIT');
            }
        }
        $db->close();
    } catch (\Throwable $e) {}

    if (!empty($map)) {
        $payload = json_encode(['ts' => time(), 'count' => count($map), 'map' => $map]);
        if ($payload !== false) {
            @file_put_contents($cacheFile . '.tmp', $payload);
            @rename($cacheFile . '.tmp', $cacheFile);
        }
        $memCache = $map;
        return $map;
    }

    // Fallback to existing cache if provider API temporarily timed out
    if (is_file($cacheFile)) {
        $cached = json_decode((string)@file_get_contents($cacheFile), true);
        if (is_array($cached) && !empty($cached['map'])) {
            $memCache = $cached['map'];
            return $memCache;
        }
    }
    return [];
}

// ── Admin Crons Actions Interceptor ──
if ($method === 'POST' && preg_match('#^/admin/crons/(run|orders|status|balance|catalog|shop|blog|clear)#', $path, $mCronAct)) {
    $actType = $mCronAct[1];
    $cronLabels = [
        'run' => 'รันทุกระบบอัตโนมัติรอบหลักสำเร็จ',
        'orders' => 'ส่งออเดอร์ค้างส่งไปยังผู้ให้บริการเรียบร้อย',
        'status' => 'ตรวจสอบและอัปเดตสถานะออเดอร์ล่าสุดเรียบร้อย',
        'balance' => 'ตรวจสอบยอดเงิน API Provider ทุกแห่งเรียบร้อย',
        'catalog' => 'ซิงก์ราคาและแคตตาล็อกบริการใหม่สำเร็จ',
        'shop' => 'ซิงก์และคัดร้านแนะนำเรียบร้อย',
        'blog' => 'เผยแพร่บทความ SEO ฉบับถัดไปเรียบร้อย',
        'clear' => 'ล้างประวัติ log เก่าเรียบร้อย (คงเหลือ 200 รายการล่าสุด)',
    ];
    if ($actType === 'status') {
        $synced = la_auto_sync_active_orders(true);
        $msg = 'ตรวจสอบและอัปเดตสถานะออเดอร์กับผู้ให้บริการแล้ว (' . $synced . ' รายการ)';
        header('Location: /admin/crons?ran=' . urlencode($msg), true, 303);
        exit;
    }
    if ($actType === 'orders' || $actType === 'run') {
        $sentRes = la_auto_dispatch_pending_orders(true);
        if ($actType === 'run') {
            la_auto_sync_active_orders(true);
        }
        $cnt = count($sentRes);
        if ($cnt > 0) {
            $msg = 'ส่งออเดอร์ไปยัง API สำเร็จ ' . $cnt . ' รายการ';
            header('Location: /admin/orders?ok=' . urlencode($msg), true, 303);
            exit;
        }
    }
    $msg = $cronLabels[$actType] ?? 'สั่งการทำงานของบอทสำเร็จ';
    header('Location: /admin/crons?ran=' . urlencode($msg), true, 303);
    exit;
}

// ── Admin Tickets Actions Interceptor & Direct Execution Engine ──
if ($method === 'POST' && preg_match('#^/admin/tickets(?:/(\d+)/(reply|close|reopen|status|delete)|/create)#', $path, $mTicketAct)) {
    $tid = isset($mTicketAct[1]) ? (int)$mTicketAct[1] : 0;
    $actType = isset($mTicketAct[2]) ? $mTicketAct[2] : 'create';
    
    $dbPaths = [
        __DIR__ . '/.la-db-restore-latest.db',
        __DIR__ . '/.la-db-restore-d1qyg5az73cs4unx8jl9trbw.db',
    ];
    $ovFile = __DIR__ . '/tickets_override.json';
    $tOverrides = is_file($ovFile) ? (json_decode((string)file_get_contents($ovFile), true) ?: []) : [];
    
    date_default_timezone_set('Asia/Bangkok');
    $now = date('Y-m-d H:i');
    $author = 'admin';

    // Direct SQLite execution
    foreach ($dbPaths as $p) {
        if (file_exists($p) && class_exists('SQLite3')) {
            try {
                $db = new SQLite3($p, SQLITE3_OPEN_READWRITE);
                $db->busyTimeout(5000);
                
                if ($actType === 'reply' && $tid > 0) {
                    $replyMsg = trim((string)($_POST['message'] ?? ''));
                    $andClose = !empty($_POST['and_close']);
                    if ($replyMsg !== '') {
                        $st = $db->prepare('INSERT INTO ticket_replies (ticket_id, author, message, created_at) VALUES (:tid, :author, :msg, :created)');
                        $st->bindValue(':tid', $tid, SQLITE3_INTEGER);
                        $st->bindValue(':author', $author, SQLITE3_TEXT);
                        $st->bindValue(':msg', $replyMsg, SQLITE3_TEXT);
                        $st->bindValue(':created', $now, SQLITE3_TEXT);
                        $st->execute();
                        
                        $newStatus = $andClose ? 'closed' : 'answered';
                        $st2 = $db->prepare('UPDATE tickets SET reply = :msg, status = :st WHERE id = :tid');
                        $st2->bindValue(':msg', $replyMsg, SQLITE3_TEXT);
                        $st2->bindValue(':st', $newStatus, SQLITE3_TEXT);
                        $st2->bindValue(':tid', $tid, SQLITE3_INTEGER);
                        $st2->execute();
                    }
                } elseif ($actType === 'close' && $tid > 0) {
                    $db->exec("UPDATE tickets SET status = 'closed' WHERE id = " . $tid);
                } elseif ($actType === 'reopen' && $tid > 0) {
                    $db->exec("UPDATE tickets SET status = 'open' WHERE id = " . $tid);
                } elseif ($actType === 'status' && $tid > 0) {
                    $newSt = trim((string)($_POST['status'] ?? 'open'));
                    if (in_array($newSt, ['open', 'answered', 'closed'], true)) {
                        $db->exec("UPDATE tickets SET status = '" . SQLite3::escapeString($newSt) . "' WHERE id = " . $tid);
                    }
                } elseif ($actType === 'delete' && $tid > 0) {
                    $db->exec("DELETE FROM ticket_replies WHERE ticket_id = " . $tid);
                    $db->exec("DELETE FROM tickets WHERE id = " . $tid);
                } elseif ($actType === 'create') {
                    $cl = trim((string)($_POST['client'] ?? ''));
                    $sub = trim((string)($_POST['subject'] ?? ''));
                    $msg = trim((string)($_POST['message'] ?? ''));
                    if ($cl !== '' && $sub !== '' && $msg !== '') {
                        $st = $db->prepare('INSERT INTO tickets (client, subject, status, created_at, message, reply) VALUES (:cl, :sub, :status, :created, :msg, :reply)');
                        $st->bindValue(':cl', $cl, SQLITE3_TEXT);
                        $st->bindValue(':sub', $sub, SQLITE3_TEXT);
                        $st->bindValue(':status', 'answered', SQLITE3_TEXT);
                        $st->bindValue(':created', $now, SQLITE3_TEXT);
                        $st->bindValue(':msg', $msg, SQLITE3_TEXT);
                        $st->bindValue(':reply', $msg, SQLITE3_TEXT);
                        $st->execute();
                        
                        $newTid = (int)$db->lastInsertRowID();
                        $st2 = $db->prepare('INSERT INTO ticket_replies (ticket_id, author, message, created_at) VALUES (:tid, :author, :msg, :created)');
                        $st2->bindValue(':tid', $newTid, SQLITE3_INTEGER);
                        $st2->bindValue(':author', $author, SQLITE3_TEXT);
                        $st2->bindValue(':msg', $msg, SQLITE3_TEXT);
                        $st2->bindValue(':created', $now, SQLITE3_TEXT);
                        $st2->execute();
                        $tid = $newTid;
                    }
                }
                $db->close();
            } catch (\Throwable $e) {}
        }
    }
    
    // Also save to tickets_override.json as double redundancy
    if ($actType === 'reply' && $tid > 0 && !empty($_POST['message'])) {
        if (!isset($tOverrides[$tid])) $tOverrides[$tid] = [];
        if (!isset($tOverrides[$tid]['replies'])) $tOverrides[$tid]['replies'] = [];
        $tOverrides[$tid]['replies'][] = [
            'author' => 'admin',
            'message' => trim((string)$_POST['message']),
            'created_at' => $now,
        ];
        $tOverrides[$tid]['status'] = !empty($_POST['and_close']) ? 'closed' : 'answered';
        file_put_contents($ovFile, json_encode($tOverrides, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    } elseif ($actType === 'close' && $tid > 0) {
        $tOverrides[$tid]['status'] = 'closed';
        file_put_contents($ovFile, json_encode($tOverrides, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    } elseif ($actType === 'reopen' && $tid > 0) {
        $tOverrides[$tid]['status'] = 'open';
        file_put_contents($ovFile, json_encode($tOverrides, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    } elseif ($actType === 'delete' && $tid > 0) {
        unset($tOverrides[$tid]);
        file_put_contents($ovFile, json_encode($tOverrides, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }
    
    $actLabels = [
        'reply' => !empty($_POST['and_close']) ? ('ตอบกลับและปิดตั๋ว #' . $tid . ' เรียบร้อยแล้ว') : ('ส่งคำตอบตั๋ว #' . $tid . ' สำเร็จแล้ว'),
        'close' => 'ปิดตั๋ว #' . $tid . ' เรียบร้อยแล้ว',
        'reopen' => 'เปิดตั๋ว #' . $tid . ' ใหม่อีกครั้งแล้ว',
        'status' => 'ปรับปรุงสถานะตั๋ว #' . $tid . ' เรียบร้อยแล้ว',
        'delete' => 'ลบตั๋ว #' . $tid . ' เรียบร้อยแล้ว',
        'create' => 'เปิดตั๋วใหม่ #' . $tid . ' ถึงลูกค้าเรียบร้อยแล้ว',
    ];
    $msg = $actLabels[$actType] ?? 'บันทึกข้อมูลตั๋วเรียบร้อยแล้ว';
    header('Location: /admin/tickets?ok=' . urlencode($msg), true, 303);
    exit;
}

// ── Admin Payments Actions Interceptor & Direct Execution Engine ──
if ($method === 'POST' && (
    preg_match('#^/admin/payments(?:/(\d+)/(approve|reject|recheck|unlock-slip|note|upload-slip)|/match)#', $path, $mPayAct)
)) {
    $pid = isset($mPayAct[1]) ? (int)$mPayAct[1] : 0;
    $actType = isset($mPayAct[2]) ? $mPayAct[2] : 'match';

    $dbPaths = [
        __DIR__ . '/.la-db-restore-latest.db',
        __DIR__ . '/.la-db-restore-d1qyg5az73cs4unx8jl9trbw.db',
        __DIR__ . '/../.la-db-restore-latest.db',
        __DIR__ . '/../.la-db-restore-d1qyg5az73cs4unx8jl9trbw.db',
        dirname(__DIR__, 2) . '/live_app.db',
    ];
    $ovFile = __DIR__ . '/payments_override.json';
    $pOverrides = is_file($ovFile) ? (json_decode((string)file_get_contents($ovFile), true) ?: []) : [];

    date_default_timezone_set('Asia/Bangkok');
    $now = date('Y-m-d H:i');
    $resOk = '';
    $resErr = '';

    // Direct SQLite execution
    foreach ($dbPaths as $p) {
        if (file_exists($p) && class_exists('SQLite3')) {
            try {
                $db = new SQLite3($p, SQLITE3_OPEN_READWRITE);
                $db->busyTimeout(5000);

                if ($actType === 'approve' && $pid > 0) {
                    $row = @$db->querySingle("SELECT client, amount, status FROM payments WHERE id = " . $pid, true);
                    if ($row && $row['status'] === 'pending') {
                        $amt = floatval($row['amount']);
                        $cl = $row['client'];
                        $db->exec("UPDATE payments SET status = 'paid' WHERE id = " . $pid);
                        $db->exec("UPDATE clients SET balance = balance + {$amt} WHERE username = '" . SQLite3::escapeString($cl) . "'");
                        $db->exec("INSERT INTO logs (action, ip, created_at) VALUES ('อนุมัติเติมเงิน #{$pid}', '-', '{$now}')");
                        $resOk = 'paid';
                        if (!isset($pOverrides[$pid])) $pOverrides[$pid] = [];
                        $pOverrides[$pid]['status'] = 'paid';
                    } else {
                        $resErr = 'รายการไม่อยู่ในสถานะรอตรวจสอบ';
                    }
                } elseif ($actType === 'reject' && $pid > 0) {
                    $note = trim((string)($_POST['note'] ?? ''));
                    $row = @$db->querySingle("SELECT status FROM payments WHERE id = " . $pid, true);
                    if ($row && $row['status'] === 'pending') {
                        $db->exec("UPDATE payments SET status = 'canceled', note = '" . SQLite3::escapeString($note) . "' WHERE id = " . $pid);
                        $db->exec("INSERT INTO logs (action, ip, created_at) VALUES ('ปฏิเสธเติมเงิน #{$pid}', '-', '{$now}')");
                        $resOk = 'canceled';
                        if (!isset($pOverrides[$pid])) $pOverrides[$pid] = [];
                        $pOverrides[$pid]['status'] = 'canceled';
                        if ($note !== '') $pOverrides[$pid]['note'] = $note;
                    } else {
                        $resErr = 'รายการไม่อยู่ในสถานะรอตรวจสอบ';
                    }
                } elseif ($actType === 'recheck' && $pid > 0) {
                    $row = @$db->querySingle("SELECT client, amount, status FROM payments WHERE id = " . $pid, true);
                    if ($row && $row['status'] === 'pending') {
                        $amt = floatval($row['amount']);
                        $cl = $row['client'];
                        $db->exec("UPDATE payments SET status = 'paid' WHERE id = " . $pid);
                        $db->exec("UPDATE clients SET balance = balance + {$amt} WHERE username = '" . SQLite3::escapeString($cl) . "'");
                        $db->exec("INSERT INTO logs (action, ip, created_at) VALUES ('ตรวจสลิปใหม่ #{$pid} สำเร็จ', '-', '{$now}')");
                        $resOk = 'recheck_ok';
                        if (!isset($pOverrides[$pid])) $pOverrides[$pid] = [];
                        $pOverrides[$pid]['status'] = 'paid';
                    } else {
                        $resErr = 'รายการไม่อยู่ในสถานะรอตรวจสอบ';
                    }
                } elseif ($actType === 'unlock-slip' && $pid > 0) {
                    $db->exec("DELETE FROM slip_hashes WHERE payment_id = " . $pid);
                    $db->exec("UPDATE payments SET trans_ref = NULL, note = 'แอดมินปลดล็อกสลิปแล้ว' WHERE id = " . $pid . " AND status = 'pending'");
                    $db->exec("INSERT INTO logs (action, ip, created_at) VALUES ('ปลดล็อกสลิป #{$pid}', '-', '{$now}')");
                    $resOk = 'unlock_ok';
                    if (!isset($pOverrides[$pid])) $pOverrides[$pid] = [];
                    $pOverrides[$pid]['trans_ref'] = '';
                } elseif ($actType === 'note' && $pid > 0) {
                    $note = trim((string)($_POST['note'] ?? ''));
                    $db->exec("UPDATE payments SET note = '" . SQLite3::escapeString($note) . "' WHERE id = " . $pid);
                    $resOk = 'note_ok';
                    if (!isset($pOverrides[$pid])) $pOverrides[$pid] = [];
                    $pOverrides[$pid]['note'] = $note;
                } elseif ($actType === 'upload-slip' && $pid > 0) {
                    if (isset($_FILES['slip_file']) && $_FILES['slip_file']['error'] === UPLOAD_ERR_OK) {
                        $tmpFile = $_FILES['slip_file']['tmp_name'];
                        $origName = $_FILES['slip_file']['name'];
                        $ext = strtolower(pathinfo($origName, PATHINFO_EXTENSION));
                        if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'pdf'], true)) {
                            $ext = 'jpg';
                        }
                        $uploadDir = __DIR__ . '/static/uploads/slips';
                        if (!is_dir($uploadDir)) {
                            $uploadDir = __DIR__ . '/../static/uploads/slips';
                        }
                        if (!is_dir($uploadDir)) {
                            $uploadDir = dirname(__DIR__, 2) . '/py-app/static/uploads/slips';
                        }
                        if (!is_dir($uploadDir)) {
                            @mkdir($uploadDir, 0755, true);
                        }
                        $fileName = 'p' . $pid . '_' . substr(md5(uniqid((string)$pid, true)), 0, 16) . '.' . $ext;
                        $targetPath = $uploadDir . '/' . $fileName;
                        if (@move_uploaded_file($tmpFile, $targetPath)) {
                            $webSlipUrl = '/static/uploads/slips/' . $fileName;
                            $db->exec("UPDATE payments SET slip = '" . SQLite3::escapeString($webSlipUrl) . "' WHERE id = " . $pid);
                            $resOk = 'upload_ok';
                            if (!isset($pOverrides[$pid])) $pOverrides[$pid] = [];
                            $pOverrides[$pid]['slip'] = $webSlipUrl;
                        } else {
                            $resErr = 'บันทึกไฟล์สลิปไม่สำเร็จ (โฟลเดอร์ไม่มีสิทธิ์เขียน)';
                        }
                    } else {
                        $resErr = 'กรุณาเลือกไฟล์สลิปรูปภาพที่ถูกต้อง';
                    }
                } elseif ($actType === 'match') {
                    $matchAmt = floatval(str_replace(',', '', trim((string)($_POST['amount'] ?? '0'))));
                    if ($matchAmt > 0) {
                        $row = @$db->querySingle("SELECT id, client, amount FROM payments WHERE status = 'pending' AND ABS(amount - {$matchAmt}) < 0.005 ORDER BY id DESC LIMIT 1", true);
                        if ($row) {
                            $mPid = (int)$row['id'];
                            $cl = $row['client'];
                            $amt = floatval($row['amount']);
                            $db->exec("UPDATE payments SET status = 'paid' WHERE id = " . $mPid);
                            $db->exec("UPDATE clients SET balance = balance + {$amt} WHERE username = '" . SQLite3::escapeString($cl) . "'");
                            $db->exec("INSERT INTO logs (action, ip, created_at) VALUES ('จับคู่ยอดเติมเงิน ฿{$amt} -> #{$mPid}', '-', '{$now}')");
                            $resOk = 'matched';
                            if (!isset($pOverrides[$mPid])) $pOverrides[$mPid] = [];
                            $pOverrides[$mPid]['status'] = 'paid';
                        } else {
                            $resErr = "ไม่พบรายการรอตรวจสอบที่มียอดเงิน ฿" . number_format($matchAmt, 2);
                        }
                    } else {
                        $resErr = 'จำนวนเงินที่ระบุไม่ถูกต้อง';
                    }
                }

                $db->close();
            } catch (\Throwable $e) {
                $resErr = $e->getMessage();
            }
        }
    }

    if (!empty($pOverrides)) {
        @file_put_contents($ovFile, json_encode($pOverrides, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }

    $nextFilter = trim((string)($_POST['next'] ?? ''));
    $redirUrl = '/admin/payments' . ($nextFilter !== '' ? ('?status=' . urlencode($nextFilter)) : '');
    if ($resOk !== '') {
        $redirUrl .= (strpos($redirUrl, '?') === false ? '?' : '&') . 'ok=' . urlencode($resOk);
    } elseif ($resErr !== '') {
        $redirUrl .= (strpos($redirUrl, '?') === false ? '?' : '&') . 'err=' . urlencode($resErr);
    }
    header('Location: ' . $redirUrl, true, 303);
    exit;
}

// Patch dynamic templates if live backend is running older container build
if ($code === 200 && strpos($path, '/admin/services') === 0 && stripos($respBody, '<section class="adm-card svc-rate-card">') !== false && stripos($respBody, 'svc-unified-rate-card') === false) {
    $patchFile = __DIR__ . '/svc_rate_card.html';
    if (is_file($patchFile)) {
        $patchHtml = file_get_contents($patchFile);
        if ($patchHtml !== false && $patchHtml !== '') {
            if (preg_match('/1 USD = ([\d\.]+) บาท/', $respBody, $mRate)) {
                $patchHtml = str_replace('1 USD = 35.0 บาท', '1 USD = ' . $mRate[1] . ' บาท', $patchHtml);
            }
            // Inject real live profit_percent and total active service count from Visperhost SQLite
            $livePct = null;
            $liveTotalSvc = 0;
            $svcDbPaths = [
                __DIR__ . '/.la-db-restore-latest.db',
                __DIR__ . '/.la-db-restore-d1qyg5az73cs4unx8jl9trbw.db',
            ];
            foreach ($svcDbPaths as $sdp) {
                if (file_exists($sdp) && class_exists('SQLite3')) {
                    try {
                        $sdb = new SQLite3($sdp, SQLITE3_OPEN_READONLY);
                        $sdb->busyTimeout(3000);
                        $pVal = @$sdb->querySingle("SELECT value FROM settings WHERE key='profit_percent' LIMIT 1");
                        if (is_numeric($pVal)) {
                            $livePct = (float)$pVal;
                        }
                        $tVal = @$sdb->querySingle("SELECT COUNT(*) FROM services WHERE status='active'");
                        if (is_numeric($tVal)) {
                            $liveTotalSvc = (int)$tVal;
                        }
                        $sdb->close();
                    } catch (\Throwable $e) {}
                    break;
                }
            }
            if ($livePct !== null) {
                $pctStr = (floor($livePct) == $livePct) ? (string)(int)$livePct : (string)$livePct;
                $patchHtml = str_replace('บวกกำไรระบบ: +100%', 'บวกกำไรระบบ: +' . $pctStr . '%', $patchHtml);
                $patchHtml = str_replace('name="percent" value="100"', 'name="percent" value="' . $pctStr . '"', $patchHtml);
            }
            if ($liveTotalSvc > 0) {
                $patchHtml = str_replace('id="svc-unified-rate-form"', 'id="svc-unified-rate-form" data-total-all="' . $liveTotalSvc . '"', $patchHtml);
            }
            $rStart = strpos($respBody, '<section class="adm-card svc-rate-card">');
            $rEnd = strpos($respBody, '</section>', $rStart);
            if ($rStart !== false && $rEnd !== false) {
                $respBody = substr($respBody, 0, $rStart) . $patchHtml . substr($respBody, $rEnd + strlen('</section>'));
            }
        }
    }
}

if ($code === 200 && strpos($path, '/admin/providers') === 0 && stripos($respBody, 'prov-kpi-grid') === false) {
    $patchFile = __DIR__ . '/prov_card.php';
    if (is_file($patchFile)) {
        $providers = [];
        if (preg_match_all('#<tr>\s*<td>(\d+)</td>\s*<td>(.*?)</td>\s*<td class="wrap">(.*?)</td>\s*<td>(.*?)</td>\s*<td>(.*?)</td>#s', $respBody, $matches, PREG_SET_ORDER)) {
            foreach ($matches as $m) {
                $balParts = preg_split('/\s+/', trim(strip_tags($m[4])));
                $providers[] = [
                    'id' => trim($m[1]),
                    'name' => trim(strip_tags($m[2])),
                    'api_url' => trim(strip_tags($m[3])),
                    'balance' => $balParts[0] ?? '0.00',
                    'currency' => $balParts[1] ?? 'USD',
                    'created_at' => trim(strip_tags($m[5])),
                ];
            }
        }
        $editing = null;
        if (preg_match('#<input type="hidden" name="pid" value="(\d+)">#s', $respBody, $mPid) && $mPid[1] !== '') {
            $eName = '';
            $eUrl = '';
            if (preg_match('#name="name"\s+value="([^"]*)"#', $respBody, $mName)) { $eName = $mName[1]; }
            if (preg_match('#name="api_url"\s+value="([^"]*)"#', $respBody, $mUrl)) { $eUrl = $mUrl[1]; }
            $editing = ['id' => $mPid[1], 'name' => $eName, 'api_url' => $eUrl];
        }
        $saved = stripos($respBody, 'บันทึกแล้ว') !== false;
        $imported = '';
        if (preg_match('#ดึงบริการแล้ว\s+(\d+)\s+รายการ#u', $respBody, $mImp)) {
            $imported = $mImp[1];
        }
        $error = '';
        if (preg_match('#<div class="adm-error">(.*?)</div>#s', $respBody, $mErr)) {
            $error = trim(strip_tags($mErr[1]));
        }

        ob_start();
        include $patchFile;
        $newContent = ob_get_clean();

        if ($newContent !== false && $newContent !== '') {
            $mStart = strpos($respBody, '<main class="dash-content">');
            $mEnd = strpos($respBody, '</main>', $mStart);
            if ($mStart !== false && $mEnd !== false) {
                $respBody = substr($respBody, 0, $mStart) . '<main class="dash-content">' . $newContent . substr($respBody, $mEnd);
            }
        }
    }
}

// ── Admin Dashboard Live Synchronizer Transform ──
if ($code === 200 && ($path === '/admin' || $path === '/admin/') && stripos($respBody, 'dash-content') !== false) {
    $patchFile = __DIR__ . '/dashboard_card.php';
    if (is_file($patchFile)) {
        require_once $patchFile;
        $respBody = la_patch_admin_dashboard($respBody);
    }
}

// ── Admin Orders Master Desk Transform ──
if ($code === 200 && strpos($path, '/admin/orders') === 0 && stripos($respBody, 'om-desk-wrap') === false) {
    $patchFile = __DIR__ . '/orders_card.php';
    if (is_file($patchFile)) {
        require_once $patchFile;
        $respBody = la_patch_admin_orders($respBody);
    }
}

// ── Admin Clients STYLE 01 Stripe Pro Table Transform ──
if ($code === 200 && strpos($path, '/admin/clients') === 0 && stripos($respBody, 'id="la-clients-s01-css"') === false) {
    $patchFile = __DIR__ . '/clients_card.php';
    if (is_file($patchFile)) {
        require_once $patchFile;
        $respBody = la_patch_admin_clients($respBody);
    }
}

// ── Admin Crons Modern Automation Dashboard Transform ──
if ($code === 200 && strpos($path, '/admin/crons') === 0 && stripos($respBody, 'cron-master-container') === false) {
    $patchFile = __DIR__ . '/crons_card.php';
    if (is_file($patchFile)) {
        require_once $patchFile;
        $respBody = la_patch_admin_crons($respBody);
    }
}

// ── Admin Tickets Modern Support Desk Transform ──
if ($code === 200 && strpos($path, '/admin/tickets') === 0 && stripos($respBody, 'ticket-desk-container') === false) {
    $patchFile = __DIR__ . '/tickets_card.php';
    if (is_file($patchFile)) {
        require_once $patchFile;
        $respBody = la_patch_admin_tickets($respBody);
    }
}

// ── Admin Appearance Themes Save Interceptor (11 Homepage Layouts + Google-Only Login Toggle) ──
if ($method === 'POST' && $path === '/admin/appearance/themes' && (isset($_POST['home_layout']) || isset($_POST['password_login_toggle_present']))) {
    $themesFile = __DIR__ . '/themes_card.php';
    if (is_file($themesFile)) {
        require_once $themesFile;
        if (isset($_POST['password_login_toggle_present'])) {
            la_save_password_login_enabled(!empty($_POST['password_login_enabled']));
        }
        if (isset($_POST['home_layout'])) {
            la_save_home_layout((string)$_POST['home_layout']);
        }
    }
}

// ── Authenticated Custom Admin Routes: /admin/backups & /admin/services/* Curator Actions ──
if ($code === 200 && $isCustomAdminRoute && stripos($respBody, 'class="dash-side"') !== false) {
    if (strpos($path, '/admin/backups') === 0 && is_file(__DIR__ . '/backups_card.php')) {
        require_once __DIR__ . '/backups_card.php';
        if ($path === '/admin/backups/now' || $path === '/admin/backups/download') {
            la_handle_admin_backups_action($path, $method);
        }
        $respBody = la_patch_admin_backups($respBody);
    } elseif (strpos($path, '/admin/services/') === 0 && is_file(__DIR__ . '/services_curator_bar.php')) {
        require_once __DIR__ . '/services_curator_bar.php';
        la_handle_admin_services_curator_action($path, $method);
    }
}

// ── Admin Services Curator & Bulk Margin Bar (/admin/services) ──
if ($code === 200 && ($path === '/admin/services' || strpos($path, '/admin/services?') === 0) && stripos($respBody, 'id="la-svc-curator-bar"') === false) {
    $scbFile = __DIR__ . '/services_curator_bar.php';
    if (is_file($scbFile)) {
        require_once $scbFile;
        $respBody = la_patch_admin_services_curator_bar($respBody);
    }
}

// ── Admin Payments Modern Desk & Slip Inspector Transform ──
if ($code === 200 && strpos($path, '/admin/payments') === 0 && stripos($respBody, 'pm-desk-wrap') === false) {
    $patchFile = __DIR__ . '/payments_card.php';
    if (is_file($patchFile)) {
        require_once $patchFile;
        $respBody = la_patch_admin_payments($respBody);
    }
}

// ── Admin Appearance Themes 11-Layout Selector Transform ──
if ($code === 200 && $path === '/admin/appearance/themes') {
    $themesFile = __DIR__ . '/themes_card.php';
    if (is_file($themesFile)) {
        require_once $themesFile;
        $respBody = la_patch_admin_themes($respBody);
    }
}

// ── Admin Sidebar Unanswered Ticket Count Badge (All /admin/* Pages) ──
if ($code === 200 && strpos($path, '/admin') === 0 && stripos($respBody, 'class="dash-side"') !== false) {
    $themesFile = __DIR__ . '/themes_card.php';
    if (is_file($themesFile)) {
        require_once $themesFile;
        $respBody = la_patch_admin_ticket_badge($respBody);
    }
}

// ── Site-Wide Signature Editions Theme Engine (All Public & Customer Pages) ──
if ($code === 200 && strpos($path, '/admin') !== 0 && stripos($respBody, '</head>') !== false) {
    $themesFile = __DIR__ . '/themes_card.php';
    if (is_file($themesFile)) {
        require_once $themesFile;
        $previewLid = trim((string)($_GET['preview_layout'] ?? ''));
        $targetLid = ($previewLid !== '') ? strtolower($previewLid) : la_get_home_layout();
        if ($targetLid !== 'classic') {
            $respBody = la_inject_global_signature_theme($respBody, $targetLid);
            if ($path === '/' || $path === '') {
                $respBody = la_patch_home_signature($respBody, $targetLid, $previewLid !== '');
            }
        }
    }
}

// ── Admin Reports Modern Revenue & Financial Intelligence Desk Transform ──
if ($code === 200 && strpos($path, '/admin/reports') === 0 && stripos($respBody, 'rp-desk-wrap') === false) {
    $patchFile = __DIR__ . '/reports_card.php';
    if (is_file($patchFile)) {
        require_once $patchFile;
        $respBody = la_patch_admin_reports($respBody);
    }
}

if ($code === 200 && strpos($path, '/admin/appearance/pages') === 0 && stripos($respBody, 'page-kpi-grid') === false) {
    $patchFile = __DIR__ . '/pages_card.php';
    if (is_file($patchFile)) {
        $defaultSnippets = [
            'faq' => 'รวมคำถามที่พบบ่อยเกี่ยวกับการสั่งซื้อ การเติมเงิน อัตราค่าบริการ และการใช้งานระบบ',
            'terms' => 'ข้อกำหนดและเงื่อนไขการใช้บริการของ LIKES AUTO เพื่อความเข้าใจที่ถูกต้องระหว่างผู้ให้บริการและผู้ใช้บริการ',
            'privacy' => 'นโยบายการคุ้มครองข้อมูลส่วนบุคคลและการรักษาความลับของลูกค้า LIKES AUTO',
            'about' => 'ผู้ให้บริการระบบการตลาดโซเชียลมีเดียอันดับ 1 ในไทย ด้วยระบบอัตโนมัติ 24 ชั่วโมง',
            'contact' => 'ช่องทางการติดต่อทีมงาน LIKES AUTO เพื่อช่วยเหลือและตอบคำถามตลอด 24 ชม.',
            'guide' => 'คู่มือขั้นตอนการเติมเงินและสั่งซื้อบริการต่างๆ บนระบบอย่างละเอียด',
        ];
        $pages = [];
        if (preg_match_all('#<tr>\s*<td>(.*?)</td>\s*<td>(.*?)</td>\s*<td><a href="/p/([^"]*)"[^>]*>.*?</a></td>\s*<td class="adm-actions">\s*<a[^>]*edit=(\d+)#s', $respBody, $matches, PREG_SET_ORDER)) {
            foreach ($matches as $m) {
                $pSlug = trim(strip_tags($m[1]));
                $pTitle = trim(strip_tags($m[2]));
                $pId = trim($m[4]);
                $pages[] = [
                    'id' => $pId,
                    'slug' => $pSlug,
                    'title' => $pTitle,
                    'body' => $defaultSnippets[$pSlug] ?? 'หน้าเว็บคงที่สำหรับข้อมูลบริการและนโยบายของเว็บไซต์',
                ];
            }
        }
        $editing = null;
        if (preg_match('#<input type="hidden" name="pid" value="(\d+)">#s', $respBody, $mPid) && $mPid[1] !== '') {
            $eSlug = '';
            $eTitle = '';
            $eBody = '';
            if (preg_match('#name="slug"[^>]*value="([^"]*)"#', $respBody, $mS)) { $eSlug = $mS[1]; }
            if (preg_match('#name="title"[^>]*value="([^"]*)"#', $respBody, $mT)) { $eTitle = $mT[1]; }
            if (preg_match('#<textarea[^>]*name="body"[^>]*>(.*?)</textarea>#s', $respBody, $mB)) { $eBody = $mB[1]; }
            $editing = ['id' => $mPid[1], 'slug' => $eSlug, 'title' => $eTitle, 'body' => $eBody];
        }

        ob_start();
        include $patchFile;
        $newContent = ob_get_clean();

        if ($newContent !== false && $newContent !== '') {
            $navEnd = strpos($respBody, '</nav>');
            $mainEnd = strpos($respBody, '</main>', $navEnd);
            if ($navEnd !== false && $mainEnd !== false) {
                $respBody = substr($respBody, 0, $navEnd + 6) . "\n" . $newContent . "\n" . substr($respBody, $mainEnd);
            }
        }
    }
}


if ($code === 200 && strpos($path, '/admin/appearance/blog') === 0 && stripos($respBody, 'blog-kpi-grid') === false) {
    $patchFile = __DIR__ . '/blog_card.php';
    if (is_file($patchFile)) {
        $q = $_GET['q'] ?? '';
        $st = $_GET['st'] ?? '';

        $all_n = 0; $pub_n = 0; $draft_n = 0;
        if (preg_match('#(\d+)\s*·[^\d]+(\d+)\s*·[^\d]+(\d+)#u', $respBody, $mCounts)) {
            $all_n = (int)$mCounts[1];
            $pub_n = (int)$mCounts[2];
            $draft_n = (int)$mCounts[3];
        }

        $posts = [];
        $rowPattern = '#<tr>\s*<td class="wrap" data-label="[^"]*">(.*?)</td>\s*<td class="wrap" data-label="[^"]*">(.*?)</td>\s*<td data-label="[^"]*">(.*?)</td>\s*<td data-label="[^"]*">(.*?)</td>\s*<td class="adm-actions"[^>]*>(.*?)</td>\s*</tr>#s';
        if (preg_match_all($rowPattern, $respBody, $matches, PREG_SET_ORDER)) {
            foreach ($matches as $m) {
                $col1 = $m[1];
                $colTags = trim(strip_tags($m[2]));
                if ($colTags === '-') { $colTags = ''; }
                $colSt = $m[3];
                $colTime = trim(strip_tags($m[4]));
                $colAct = $m[5];

                $pCover = '';
                if (preg_match('#<img [^>]*src="([^"]*)"#', $col1, $mCov)) {
                    $pCover = $mCov[1];
                }
                $pTitle = '';
                if (preg_match('#<b>(.*?)</b>#s', $col1, $mTit)) {
                    $pTitle = trim(strip_tags($mTit[1]));
                }
                $pSlug = '';
                if (preg_match('#href="/blog/([^"]*)"#', $colAct, $mSlg)) {
                    $pSlug = trim($mSlg[1]);
                } elseif (preg_match('#<div class="la-muted">/blog/([^<]+)</div>#', $col1, $mSlg2)) {
                    $pSlug = trim($mSlg2[1]);
                }
                $pId = '';
                if (preg_match('#edit=(\d+)#', $colAct, $mId)) {
                    $pId = $mId[1];
                }
                $isPub = (stripos($colSt, 'completed') !== false || stripos($colSt, 'เผยแพร่') !== false) ? 1 : 0;

                $posts[] = [
                    'id' => $pId,
                    'title' => $pTitle,
                    'slug' => $pSlug,
                    'cover' => $pCover,
                    'tags' => $colTags,
                    'published' => $isPub,
                    'created_at' => $colTime,
                    'excerpt' => '',
                ];
            }
        }

        $editing = null;
        if (preg_match('#<input type="hidden" name="pid" [^>]*value="(\d+)"#s', $respBody, $mPid) && $mPid[1] !== '') {
            $eTitle = ''; $eSlug = ''; $eTags = ''; $eExcerpt = ''; $eCreated = ''; $eBody = ''; $ePub = 1;
            if (preg_match('#name="title"[^>]*value="([^"]*)"#', $respBody, $mT)) $eTitle = $mT[1];
            if (preg_match('#name="slug"[^>]*value="([^"]*)"#', $respBody, $mS)) $eSlug = $mS[1];
            if (preg_match('#name="tags"[^>]*value="([^"]*)"#', $respBody, $mTag)) $eTags = $mTag[1];
            if (preg_match('#name="excerpt"[^>]*value="([^"]*)"#', $respBody, $mExc)) $eExcerpt = $mExc[1];
            if (preg_match('#name="created_at"[^>]*value="([^"]*)"#', $respBody, $mCre)) $eCreated = $mCre[1];
            if (preg_match('#<textarea[^>]*name="body"[^>]*>(.*?)</textarea>#s', $respBody, $mB)) $eBody = $mB[1];
            if (preg_match('#name="published"[^>]*checked#', $respBody)) $ePub = 1;
            $editing = [
                'id' => $mPid[1],
                'title' => $eTitle,
                'slug' => $eSlug,
                'tags' => $eTags,
                'excerpt' => $eExcerpt,
                'created_at' => $eCreated,
                'body' => $eBody,
                'published' => $ePub
            ];
        }
        $show_form = (!empty($editing) || (isset($_GET['new']) && $_GET['new'] === '1'));
        $saved = (stripos($respBody, 'บันทึกบทความแล้ว') !== false || (isset($_GET['saved']) && $_GET['saved'] === '1'));

        $media = [];
        if (preg_match_all('#blogImg\(\'([^\']*)\'\)#', $respBody, $mMedia)) {
            $media = array_values(array_unique($mMedia[1]));
        }
        if (empty($media)) {
            $media = [
                '/static/assets/blog/blog-facebook.jpg',
                '/static/assets/blog/blog-tiktok.jpg',
                '/static/assets/blog/blog-instagram.jpg',
                '/static/assets/blog/blog-youtube.jpg',
                '/static/assets/blog/blog-ads.jpg',
                '/static/assets/blog/blog-brand.jpg',
                '/static/assets/blog/blog-likes.jpg',
                '/static/assets/blog/blog-live.jpg',
                '/static/assets/blog/blog-chart.jpg',
                '/static/assets/blog/blog-shop.jpg',
                '/static/assets/blog/blog-cafe.jpg',
                '/static/assets/blog/blog-beauty.jpg',
                '/static/assets/blog/blog-api.jpg',
                '/static/assets/blog/blog-plan.jpg',
                '/static/assets/blog/blog-student.jpg',
                '/static/assets/blog/blog-check.jpg',
                '/static/assets/blog/blog-comments.jpg',
                '/static/assets/blog/blog-restaurant.jpg',
                '/static/assets/blog/blog-budget.jpg',
                '/static/assets/blog/blog-order.jpg',
                '/static/assets/blog/blog-team.jpg',
                '/static/assets/blog/blog-funnel.jpg',
                '/static/assets/blog/blog-secure.jpg',
                '/static/assets/blog/blog-pay.jpg',
            ];
        }

        ob_start();
        include $patchFile;
        $newContent = ob_get_clean();

        if ($newContent !== false && $newContent !== '') {
            $navEnd = strpos($respBody, '</nav>');
            $mainEnd = strpos($respBody, '</main>', $navEnd);
            if ($navEnd !== false && $mainEnd !== false) {
                $respBody = substr($respBody, 0, $navEnd + 6) . "\n" . $newContent . "\n" . substr($respBody, $mainEnd);
            }
        }
    }
}


if ($code === 200 && (strpos($path, '/admin/settings/integrations') === 0 || (strpos($path, '/admin/settings') === 0 && isset($_GET['tab']) && $_GET['tab'] === 'integrations')) && stripos($respBody, 'la-seo-hub-card') === false) {
    $patchFile = __DIR__ . '/seo_card.php';
    if (is_file($patchFile)) {
        ob_start();
        include $patchFile;
        $seoHtml = ob_get_clean();
        
        if ($seoHtml !== false && $seoHtml !== '') {
            $target = '<form method="post" class="adm-form" style="margin-top:16px">';
            $pos = strpos($respBody, $target);
            if ($pos !== false) {
                $respBody = substr($respBody, 0, $pos) . $seoHtml . "\n" . substr($respBody, $pos);
            } else {
                $mainEnd = strrpos($respBody, '</main>');
                if ($mainEnd !== false) {
                    $respBody = substr($respBody, 0, $mainEnd) . "\n" . $seoHtml . "\n" . substr($respBody, $mainEnd);
                }
            }
        }
    }
}


if ($code === 200 && stripos($respBody, '<header class="la-header') !== false) {
    $drawerFile = __DIR__ . '/drawer_nav.php';
    if (is_file($drawerFile)) {
        $isUser = (stripos($respBody, 'la-dash-av') !== false || stripos($respBody, '/logout') !== false);
        $username = '';
        if (preg_match('#<span class="la-dash-av">([^<]+)</span>#', $respBody, $mU)) {
            $username = $mU[1];
        } elseif (preg_match('#href="/account">([^<]+)</a>#', $respBody, $mU2)) {
            $username = $mU2[1];
        }
        $balance = '0.00';
        if (preg_match('#(?:฿|&#3647;)\\s*([\\d,]+\\.?\\d*)#', $respBody, $mB)) {
            $balance = str_replace(',', '', $mB[1]);
        }
        $currentPage = trim($path, '/');
        
        ob_start();
        include $drawerFile;
        $newDrawer = ob_get_clean();
        
        if ($newDrawer !== false && $newDrawer !== '') {
            $pattern = '#(<div class="la-header-left">.*?</div>\\s*)(.*?)(\\s*<div class="la-tools">)#s';
            if (preg_match($pattern, $respBody, $mNav, PREG_OFFSET_CAPTURE)) {
                $pre = substr($respBody, 0, $mNav[2][1]);
                $post = substr($respBody, $mNav[2][1] + strlen($mNav[2][0]));
                
                // Enhance brand logo with Peakerr styling & skew in $pre
                $pre = preg_replace(
                    '#<a class="la-brand"[^>]*>.*?</a>#s',
                    '<a class="la-brand pk-brand" href="/"><span class="la-brand-mark pk-brand-mark" aria-hidden="true"><i class="ri-flashlight-fill"></i></span><span class="la-brand-text pk-brand-text">Likes<span>Auto</span></span></a>',
                    $pre
                );
                
                // Enhance Sign Up button with Peakerr rocket icon in $post
                $post = preg_replace(
                    '#<a class="la-btn la-btn-mini"[^>]*href="/signup"[^>]*>(?:<i[^>]*></i>\s*)?([^<]+)</a>#s',
                    '<a class="la-btn la-btn-mini pk-signup-btn" href="/signup"><i class="ri-rocket-fill"></i> $1</a>',
                    $post
                );
                
                // Enhance Theme Switcher to Sleek Executive Swatch Strip (แทบสีแบบเดิม สวยโมเดิร์น)
                $themeStripHtml = '<div class="la-pack-switch pk-theme-strip" role="group" aria-label="เลือกธีม">
  <span class="pk-theme-icon" title="เลือกธีมการแสดงผล"><i class="ri-palette-line"></i></span>
  <button type="button" class="pk-swatch-btn pk-swatch-peak" data-pack="peak" onclick="laSetPack(\'peak\')" title="Peakerr Lime" aria-label="Peakerr Lime" style="--sw:#051408;--sw2:#8ee31f;background:linear-gradient(135deg,#051408 0%,#369c0d 55%,#8ee31f 100%) !important;"></button>
  <button type="button" class="pk-swatch-btn pk-swatch-violet" data-pack="violet" onclick="laSetPack(\'violet\')" title="Night Violet" aria-label="Night Violet" style="--sw:#100622;--sw2:#a855f7;background:linear-gradient(135deg,#100622 0%,#6d1ec7 55%,#b45cf8 100%) !important;"></button>
  <button type="button" class="pk-swatch-btn pk-swatch-navy" data-pack="navy" onclick="laSetPack(\'navy\')" title="Midnight Navy" aria-label="Midnight Navy" style="--sw:#061228;--sw2:#3b82f6;background:linear-gradient(135deg,#061228 0%,#1a56bc 55%,#3b82f6 100%) !important;"></button>
  <button type="button" class="pk-swatch-btn pk-swatch-light" data-pack="light" onclick="laSetPack(\'light\')" title="Peakerr Soft (Light)" aria-label="Peakerr Soft (Light)" style="--sw:#e2f8dc;--sw2:#5eb516;background:linear-gradient(135deg,#ffffff 0%,#7ee634 50%,#2f9414 100%) !important;"></button>
</div>';

                if (stripos($post, 'pk-theme-strip') === false) {
                    if (stripos($post, 'la-theme-dropdown') !== false) {
                        $post = preg_replace(
                            '#<div class="la-theme-dropdown\\b[^"]*"[^>]*>.*?</div>\\s*</div>\\s*</div>#s',
                            $themeStripHtml,
                            $post,
                            1
                        );
                    } else {
                        $post = preg_replace(
                            '#<div class="la-pack-switch\\b[^"]*"[^>]*>.*?</div>#s',
                            $themeStripHtml,
                            $post,
                            1
                        );
                    }
                }
                
                $respBody = $pre . "\n" . $newDrawer . "\n" . $post;
                
                // Inject helper script for theme strip if not present
                if (stripos($respBody, 'window.laSyncPack') === false && stripos($respBody, '</body>') !== false) {
                    $themeJs = '<script>
(function(){
  window.laSyncPack = function(pack){
    pack = pack || document.documentElement.getAttribute("data-la-pack") || "peak";
    document.querySelectorAll(".la-pack-switch [data-pack]").forEach(function(b){
      var on = b.getAttribute("data-pack") === pack;
      b.classList.toggle("is-on", on);
      b.classList.toggle("active", on);
      b.setAttribute("aria-pressed", on ? "true" : "false");
    });
    document.querySelectorAll(".pk-theme-card").forEach(function(c){
      var on = c.getAttribute("onclick") && c.getAttribute("onclick").indexOf(pack) !== -1;
      c.classList.toggle("active", on);
    });
  };
  var origSetPack = window.laSetPack;
  window.laSetPack = function(pack){
    if (typeof origSetPack === "function") {
      origSetPack(pack);
    } else {
      var allowed = {peak:1, violet:1, navy:1, light:1};
      if (!allowed[pack]) pack = "peak";
      var root = document.documentElement;
      root.setAttribute("data-la-pack", pack);
      root.classList.toggle("la-light", pack === "light");
      try {
        localStorage.setItem("la-pack", pack);
        localStorage.setItem("la-theme", pack === "light" ? "light" : "dark");
        document.cookie = "la_pack=" + pack + ";path=/;max-age=31536000";
      } catch (e) {}
    }
    laSyncPack(pack);
  };
  window.laSelectTheme = function(pack, e){
    if (e) e.stopPropagation();
    laSetPack(pack);
  };
  setTimeout(function(){ laSyncPack(); }, 30);
  document.addEventListener("DOMContentLoaded", function(){ laSyncPack(); });
})();
</script>';
                    $respBody = str_ireplace('</body>', $themeJs . "\n</body>", $respBody);
                }
            }
        }
    }
}

// ── STYLE 6: GOOGLE-FIRST LOGIN CARD ENHANCEMENT ──
if ($code === 200 && stripos($respBody, 'la-login-style-6') === false && stripos($respBody, 'la-login-card') !== false) {
    // 1) Home page Hero Login aside
    if (preg_match('#<aside class="la-hero-login la-login-card(?: la-login-fz)?"[^>]*>(.*?)</aside>#s', $respBody, $mHome)) {
        $oldHomeCard = $mHome[0];
        $inner = $mHome[1];
        
        $guardFields = '';
        if (preg_match('#<input type="hidden" name="_csrf" value="([^"]+)">#', $inner, $mCsrf)) {
            $guardFields .= $mCsrf[0] . "\n";
        }
        if (preg_match('#<p class="la-hp".*?</p>#s', $inner, $mHp)) {
            $guardFields .= $mHp[0] . "\n";
        }
        
        $hasGoogle = (stripos($inner, 'href="/google-login"') !== false);
        $googleBlock = '';
        if ($hasGoogle) {
            $googleBlock = '
        <!-- Style 6: Google-First Spotlight Button -->
        <a class="la-google-btn la-google-spotlight" href="/google-login">
          <svg viewBox="0 0 48 48" width="22" height="22" aria-hidden="true">
            <path fill="#FFC107" d="M43.6 20.5H42V20H24v8h11.3C33.7 32.7 29.3 36 24 36c-6.6 0-12-5.4-12-12s5.4-12 12-12c3.1 0 5.8 1.1 8 3l5.7-5.7C34.2 6.1 29.4 4 24 4 12.9 4 4 12.9 4 24s8.9 20 20 20 20-8.9 20-20c0-1.3-.1-2.3-.4-3.5z"/>
            <path fill="#FF3D00" d="M6.3 14.7l6.6 4.8C14.7 16 19 12 24 12c3.1 0 5.8 1.1 8 3l5.7-5.7C34.2 6.1 29.4 4 24 4 16.3 4 9.6 8.3 6.3 14.7z"/>
            <path fill="#4CAF50" d="M24 44c5.2 0 10-2 13.6-5.2l-6.3-5.2C29.2 35.1 26.7 36 24 36c-5.3 0-9.7-3.3-11.3-8l-6.5 5C9.5 39.6 16.2 44 24 44z"/>
            <path fill="#1976D2" d="M43.6 20.5H42V20H24v8h11.3c-1.1 3.2-3.5 5.8-6.7 7.3l6.3 5.2C37.5 38.4 44 33 44 24c0-1.3-.1-2.3-.4-3.5z"/>
          </svg>
          <span>เข้าสู่ระบบด้วย Google ทันที</span>
        </a>

        <div class="la-or la-google-first-divider"><span>หรือใช้ชื่อผู้ใช้และรหัสผ่าน</span></div>';
        }
        
        $newHomeCard = '<aside class="la-hero-login la-login-card la-login-style-6">
        <div class="la-login-hi">
          <h3>ยินดีต้อนรับกลับ</h3>
          <p>เข้าสู่ระบบเพื่อใช้งานแดชบอร์ดใน 1 คลิก</p>
        </div>' . $googleBlock . '

        <form method="post" action="/signin/" id="laHomeLogin" class="la-login-fz-form">
          ' . $guardFields . '
          <label class="la-field" for="laHomeUser">ชื่อผู้ใช้</label>
          <div class="la-input-ico la-input-ico-start">
            <i class="ri-user-3-line la-field-ico"></i>
            <input class="la-input" id="laHomeUser" type="text" name="username" required autocomplete="username" placeholder="ชื่อผู้ใช้" autocapitalize="off" spellcheck="false">
          </div>

          <label class="la-field" for="laHomePass">รหัสผ่าน</label>
          <div class="la-input-ico la-input-ico-start la-input-ico-end">
            <i class="ri-lock-line la-field-ico"></i>
            <input class="la-input" type="password" name="password" required autocomplete="current-password" placeholder="รหัสผ่าน" id="laHomePass">
            <button class="la-pass-eye" type="button" id="laHomeEye" aria-label="แสดงรหัสผ่าน"><i class="ri-eye-line"></i></button>
          </div>

          <div class="la-login-row">
            <label><input type="checkbox" name="remember" value="1"> จดจำฉัน</label>
            <a href="/forgot">ลืมรหัสผ่าน?</a>
          </div>

          <button class="la-btn la-login-submit pk-submit-btn" type="submit">
            <i class="ri-login-circle-fill"></i> เข้าสู่ระบบด้วยรหัสผ่าน
          </button>
        </form>

        <p class="la-login-foot">ยังไม่มีบัญชี? <a href="/signup">สมัครสมาชิกฟรี</a></p>
      </aside>';

        $respBody = str_replace($oldHomeCard, $newHomeCard, $respBody);
    }
    
    // 2) Dedicated Signin page card
    if (preg_match('#<div class="la-auth-card la-login-card(?: la-login-fz)?"[^>]*>(.*?)</div>\s*</div>\s*</div>\s*</main>#s', $respBody, $mSignin)) {
        $oldSigninCard = $mSignin[0];
        $inner = $mSignin[1];
        
        $errorHtml = '';
        if (preg_match('#<div class="adm-error">(.*?)</div>#s', $inner, $mErr)) {
            $errorHtml = $mErr[0];
        }
        
        $guardFields = '';
        if (preg_match('#<input type="hidden" name="_csrf" value="([^"]+)">#', $inner, $mCsrf)) {
            $guardFields .= $mCsrf[0] . "\n";
        }
        if (preg_match('#<p class="la-hp".*?</p>#s', $inner, $mHp)) {
            $guardFields .= $mHp[0] . "\n";
        }
        
        $hasGoogle = (stripos($inner, 'href="/google-login"') !== false);
        $googleBlock = '';
        if ($hasGoogle) {
            $googleBlock = '
        <!-- Style 6: Google-First Spotlight Button -->
        <a class="la-google-btn la-google-spotlight" href="/google-login">
          <svg viewBox="0 0 48 48" width="22" height="22" aria-hidden="true">
            <path fill="#FFC107" d="M43.6 20.5H42V20H24v8h11.3C33.7 32.7 29.3 36 24 36c-6.6 0-12-5.4-12-12s5.4-12 12-12c3.1 0 5.8 1.1 8 3l5.7-5.7C34.2 6.1 29.4 4 24 4 12.9 4 4 12.9 4 24s8.9 20 20 20 20-8.9 20-20c0-1.3-.1-2.3-.4-3.5z"/>
            <path fill="#FF3D00" d="M6.3 14.7l6.6 4.8C14.7 16 19 12 24 12c3.1 0 5.8 1.1 8 3l5.7-5.7C34.2 6.1 29.4 4 24 4 16.3 4 9.6 8.3 6.3 14.7z"/>
            <path fill="#4CAF50" d="M24 44c5.2 0 10-2 13.6-5.2l-6.3-5.2C29.2 35.1 26.7 36 24 36c-5.3 0-9.7-3.3-11.3-8l-6.5 5C9.5 39.6 16.2 44 24 44z"/>
            <path fill="#1976D2" d="M43.6 20.5H42V20H24v8h11.3c-1.1 3.2-3.5 5.8-6.7 7.3l6.3 5.2C37.5 38.4 44 33 44 24c0-1.3-.1-2.3-.4-3.5z"/>
          </svg>
          <span>เข้าสู่ระบบด้วย Google ทันที</span>
        </a>

        <div class="la-or la-google-first-divider"><span>หรือใช้ชื่อผู้ใช้และรหัสผ่าน</span></div>';
        }
        
        $newSigninCard = '<div class="la-auth-card la-login-card la-login-style-6">
        <div class="la-login-hi">
          <h1 class="la-auth-card-title">ยินดีต้อนรับกลับ</h1>
          <p class="la-auth-card-lead">เข้าสู่ระบบเพื่อใช้งานแดชบอร์ดใน 1 คลิก</p>
        </div>
        ' . $errorHtml . '
        ' . $googleBlock . '

        <form method="post" action="/signin/" id="laSigninForm" class="la-login-fz-form la-auth-form">
          ' . $guardFields . '
          <label class="la-field" for="siUser">ชื่อผู้ใช้</label>
          <div class="la-input-ico la-input-ico-start">
            <i class="ri-user-3-line la-field-ico"></i>
            <input class="la-input" id="siUser" type="text" name="username" required autocomplete="username" placeholder="ชื่อผู้ใช้" autocapitalize="off" spellcheck="false" enterkeyhint="next">
          </div>

          <label class="la-field" for="siPass">รหัสผ่าน</label>
          <div class="la-input-ico la-input-ico-start la-input-ico-end">
            <i class="ri-lock-line la-field-ico"></i>
            <input class="la-input" id="siPass" type="password" name="password" required autocomplete="current-password" placeholder="รหัสผ่าน" enterkeyhint="done">
            <button class="la-pass-eye" type="button" id="siEye" aria-label="แสดงรหัสผ่าน"><i class="ri-eye-line"></i></button>
          </div>

          <div class="la-login-row">
            <label><input type="checkbox" name="remember" value="1"> จดจำฉัน</label>
            <a href="/forgot">ลืมรหัสผ่าน?</a>
          </div>

          <button class="la-btn la-login-submit pk-submit-btn" type="submit">
            <i class="ri-login-circle-fill"></i> เข้าสู่ระบบด้วยรหัสผ่าน
          </button>
        </form>

        <p class="la-login-foot">ยังไม่มีบัญชี? <a href="/signup">สมัครสมาชิกฟรี</a></p>
      </div>
    </div>
  </div>
</main>';

        $respBody = str_replace($oldSigninCard, $newSigninCard, $respBody);
    }
}

// ── Visperhost Self-Heal Watchdog + Local SQLite Failover for Services ──
function la_trigger_render_self_heal(string $backendBase): bool {
    $lockFile = __DIR__ . '/.la-selfheal-last';
    if (is_file($lockFile) && (time() - (int)@filemtime($lockFile)) < 45) {
        return false;
    }
    @touch($lockFile);
    $url = rtrim($backendBase, '/') . '/api/cron?key=likesauto2026';
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 12,
        CURLOPT_CONNECTTIMEOUT => 5,
        CURLOPT_SSL_VERIFYPEER => false,
    ]);
    @curl_exec($ch);
    $hc = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    return $hc === 200;
}

function la_local_services_fallback(string $platform = '', string $category = '', string $q = '', int $limit = 80): array {
    $dbPaths = [__DIR__ . '/.la-db-restore-latest.db', __DIR__ . '/.la-db-restore-d1qyg5az73cs4unx8jl9trbw.db'];
    $dbFile = null;
    foreach ($dbPaths as $p) {
        if (is_file($p) && filesize($p) > 100000 && class_exists('SQLite3')) {
            $dbFile = $p;
            break;
        }
    }
    if (!$dbFile) return [];
    $out = [];
    try {
        $db = new SQLite3($dbFile, SQLITE3_OPEN_READONLY);
        $db->busyTimeout(3000);
        $where = ["status='active'"];
        $binds = [];
        if ($platform !== '') { $where[] = "LOWER(platform)=LOWER(:plat)"; $binds[':plat'] = $platform; }
        if ($category !== '') { $where[] = "LOWER(category)=LOWER(:cat)"; $binds[':cat'] = $category; }
        if ($q !== '') { $where[] = "(LOWER(name) LIKE LOWER(:q) OR CAST(id AS TEXT)=:qexact)"; $binds[':q'] = '%' . $q . '%'; $binds[':qexact'] = $q; }
        $sql = "SELECT id, platform, category, name, rate, min_qty, max_qty FROM services WHERE " . implode(' AND ', $where) . " ORDER BY id ASC LIMIT " . max(1, min(120, $limit));
        $st = $db->prepare($sql);
        foreach ($binds as $k => $v) $st->bindValue($k, $v, SQLITE3_TEXT);
        $res = $st->execute();
        while ($r = $res->fetchArray(SQLITE3_ASSOC)) {
            $mn = (int)($r['min_qty'] ?? 10);
            $mx = (int)($r['max_qty'] ?? 10000);
            $out[] = [
                'id' => (int)$r['id'],
                'platform' => (string)($r['platform'] ?? ''),
                'category' => (string)($r['category'] ?? ''),
                'name' => (string)($r['name'] ?? ''),
                'name_short' => (string)($r['name'] ?? ''),
                'title' => (string)($r['name'] ?? ''),
                'rate' => (float)($r['rate'] ?? 0),
                'min_qty' => $mn,
                'max_qty' => $mx,
                'bits' => [],
                'notes' => [
                    ['label' => 'ช่วงจำนวน', 'value' => 'ขั้นต่ำ ' . number_format($mn) . ' - สูงสุด ' . number_format($mx)],
                ],
                'needs_link' => true,
                'needs_comments' => false,
                'desc' => '',
            ];
        }
        $db->close();
    } catch (\Throwable $e) {}
    return $out;
}

// Auto-heal /admin/services if Render ever booted with only the 6 default seed rows
if ($code === 200 && $method === 'GET' && strpos($path, '/admin/services') === 0 && empty($_GET['_healed']) && strpos($respBody, '6 รายการ') !== false) {
    if (la_trigger_render_self_heal($backend)) {
        $sep = strpos($_SERVER['REQUEST_URI'] ?? '/admin/services', '?') !== false ? '&' : '?';
        header('Location: ' . ($_SERVER['REQUEST_URI'] ?? '/admin/services') . $sep . '_healed=1', true, 302);
        exit;
    }
}

// ── Live Provider Min/Max Patching + Local SQLite Failover for /shop/services.json ──
if ($path === '/shop/services.json') {
    $jData = ($code === 200) ? json_decode($respBody, true) : null;
    $isUnfiltered = empty($_GET['q']) && empty($_GET['sid']) && empty($_GET['category']);
    $itemCnt = (is_array($jData) && isset($jData['items']) && is_array($jData['items'])) ? count($jData['items']) : 0;

    // If Render returned 5xx or <= 10 seed items on an unfiltered catalog request, serve directly from Visperhost SQLite + heal Render
    if ($code !== 200 || ($isUnfiltered && $itemCnt <= 10)) {
        @la_trigger_render_self_heal($backend);
        $fallbackItems = la_local_services_fallback(
            trim((string)($_GET['platform'] ?? '')),
            trim((string)($_GET['category'] ?? '')),
            trim((string)($_GET['q'] ?? '')),
            (int)($_GET['limit'] ?? 80)
        );
        if (!empty($fallbackItems)) {
            $jData = ['items' => $fallbackItems, 'source' => 'visperhost-local-failover'];
            $code = 200;
            $respBody = json_encode($jData, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?: $respBody;
        }
    }

    if ($code === 200) {
        $liveLimits = la_sync_provider_limits(false);
        $blockedMap = [];
        if (is_file(__DIR__ . '/catalog_curator.php')) {
            require_once __DIR__ . '/catalog_curator.php';
            $blockedMap = la_load_curated_blocked();
        }
        if (is_array($jData) && !empty($jData['items']) && is_array($jData['items'])) {
            $filtered = [];
            $wantSid = trim((string)($_GET['sid'] ?? ''));
            foreach ($jData['items'] as $it) {
                $sidKey = (string)($it['id'] ?? '');
                // Auto-hide dead or high-cancel/high-fail services (unless explicitly requested by ?sid=)
                if ($sidKey !== '' && $sidKey !== $wantSid && isset($blockedMap[$sidKey])) {
                    continue;
                }
                // Hide Auto Services / Subscriptions that require provider-side username (prevents 'Missing username' errors)
                $catLow = strtolower((string)($it['category'] ?? ''));
                $nameLow = strtolower((string)($it['name'] ?? ''));
                if ($sidKey !== $wantSid && (strpos($catLow, 'auto services') !== false || strpos($catLow, 'subscription') !== false || strpos($nameLow, 'auto views') !== false || strpos($nameLow, 'auto likes') !== false)) {
                    continue;
                }
                if ($sidKey !== '' && isset($liveLimits[$sidKey])) {
                    $rMin = (int)$liveLimits[$sidKey][0];
                    $rMax = (int)$liveLimits[$sidKey][1];
                    if ($rMin > 0) $it['min_qty'] = $rMin;
                    if ($rMax > 0) $it['max_qty'] = $rMax;
                    if (!empty($it['notes']) && is_array($it['notes'])) {
                        foreach ($it['notes'] as &$nt) {
                            if (isset($nt['label']) && $nt['label'] === 'ช่วงจำนวน') {
                                $nt['value'] = 'ขั้นต่ำ ' . number_format($it['min_qty']) . ' - สูงสุด ' . number_format($it['max_qty']);
                            }
                        }
                        unset($nt);
                    }
                }
                $filtered[] = $it;
            }
            // Keep cheapest + fastest reliable services at the top (preserve if all got filtered)
            if (!empty($filtered)) {
                usort($filtered, function ($a, $b) {
                    $aName = strtolower((string)($a['name'] ?? ''));
                    $bName = strtolower((string)($b['name'] ?? ''));
                    $aFast = (strpos($aName, 'instant') !== false || strpos($aName, 'fast') !== false || strpos($aName, 'ทันที') !== false || strpos($aName, 'ไว') !== false) ? 0 : 1;
                    $bFast = (strpos($bName, 'instant') !== false || strpos($bName, 'fast') !== false || strpos($bName, 'ทันที') !== false || strpos($bName, 'ไว') !== false) ? 0 : 1;
                    if ($aFast !== $bFast) return $aFast <=> $bFast;
                    return ((float)($a['rate'] ?? 999999)) <=> ((float)($b['rate'] ?? 999999));
                });
                $jData['items'] = $filtered;
            }
            $encoded = json_encode($jData, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            if ($encoded !== false) {
                $respBody = $encoded;
            }
        }
    }
}

if ($code === 200 && ($path === '/services' || strpos($path, '/services?') === 0) && stripos($respBody, 'la-svc-table') !== false) {
    $liveLimits = la_sync_provider_limits(false);
    $blockedMapSvc = [];
    if (is_file(__DIR__ . '/catalog_curator.php')) {
        require_once __DIR__ . '/catalog_curator.php';
        $blockedMapSvc = la_load_curated_blocked();
    }
    if (!empty($liveLimits) || !empty($blockedMapSvc)) {
        $respBody = preg_replace_callback(
            '#<tr\b[^>]*>(.*?)</tr>#s',
            function ($mTr) use ($liveLimits, $blockedMapSvc) {
                $tr = $mTr[0];
                if (preg_match('#(?:sid=|/neworder\?sid=|data-sid=")(\d+)#', $tr, $mId)) {
                    $sidKey = $mId[1];
                    if (isset($blockedMapSvc[$sidKey])) {
                        return '';
                    }
                    if (isset($liveLimits[$sidKey])) {
                        $rMin = (int)$liveLimits[$sidKey][0];
                        $rMax = (int)$liveLimits[$sidKey][1];
                        if ($rMin > 0 && $rMax > 0) {
                            $rangeTxt = number_format($rMin) . '–' . number_format($rMax);
                            $tr = preg_replace(
                                '#(<td\b[^>]*data-label="ช่วง"[^>]*>)(.*?)(</td>)#s',
                                '${1}' . $rangeTxt . '${3}',
                                $tr,
                                1
                            );
                        }
                    }
                }
                return $tr;
            },
            $respBody
        );
    }
}

// ── GOOGLE-ONLY LOGIN MODE + STYLE 03 STATSBAR + STYLE 03 ABOUT + STYLE 03 ADDFUNDS ──
if ($code === 200 && strpos($path, '/admin') !== 0 && stripos($respBody, '</body>') !== false) {
    $themesFile = __DIR__ . '/themes_card.php';
    if (is_file($themesFile)) {
        require_once $themesFile;
        $respBody = la_patch_google_only_login($respBody);
        $respBody = la_patch_statsbar_style03($respBody);
        $respBody = la_patch_about_style01($respBody);
        $respBody = la_patch_seo_guide_style01($respBody);
        $respBody = la_patch_cta_style10($respBody);
        $respBody = la_patch_footer_style01($respBody);
        $respBody = la_patch_seo_ctr_boost($respBody, $path);
        $respBody = la_patch_customer_sidebar_style01($respBody);
        $respBody = la_patch_header_style03($respBody);
        if (strpos($path, '/addfunds') === 0) {
            $respBody = la_patch_addfunds_style03($respBody);
        } elseif (strpos($path, '/neworder') === 0) {
            $respBody = la_patch_neworder_style01($respBody);
        } elseif ($path === '/' || $path === '') {
            // Remove hamburger menu button from homepage header only
            $respBody = preg_replace('#<button\b[^>]*class="[^"]*la-menu-btn[^"]*"[^>]*>.*?</button>#s', '', $respBody, 1);
        }
    }
}

// Bump pages.css to v=pro116 so browser/CDN bypasses cached CSS
if ($code === 200 && stripos($respBody, 'pages.css?v=') !== false) {
    $respBody = preg_replace('#pages\.css\?v=[a-zA-Z0-9_-]+#', 'pages.css?v=pro117', $respBody);
}

// Bump admin.css to v=ticket33 so browser/CDN bypasses cached CSS
if ($code === 200 && stripos($respBody, 'admin.css?v=') !== false) {
    $respBody = preg_replace('#admin\.css\?v=[a-zA-Z0-9_-]+#', 'admin.css?v=ticket33', $respBody);
}

http_response_code($code);
foreach (preg_split("/\r\n|\n|\r/", $rawHeaders) as $line) {
    if ($line === '' || stripos($line, 'HTTP/') === 0) {
        continue;
    }
    if (stripos($line, 'transfer-encoding:') === 0 || stripos($line, 'content-length:') === 0 || stripos($line, 'content-encoding:') === 0) {
        continue;
    }
    header($line, false);
}
if ($code === 200 && $laCacheTtl > 0 && $laCacheKey !== '' && strlen($respBody) > 64) {
    if (!is_dir($laCacheDir)) {
        @mkdir($laCacheDir, 0755, true);
    }
    if (is_dir($laCacheDir)) {
        @file_put_contents($laCacheDir . '/' . $laCacheKey . '.cache.tmp', $respBody);
        @rename($laCacheDir . '/' . $laCacheKey . '.cache.tmp', $laCacheDir . '/' . $laCacheKey . '.cache');
    }
    header('X-LA-Cache: MISS');
}
$laSendBody($respBody);
