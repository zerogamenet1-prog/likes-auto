<?php
declare(strict_types=1);

/**
 * Admin 1-Click Backup Command Center (/admin/backups)
 * - Runs natively on Visperhost (authenticated via Render admin shell).
 * - Displays live SQLite health, row counts, 14-day off-webroot private_backups,
 *   and 30-snapshot .la-db-history vault.
 * - Supports 1-Click Backup Now (POST /admin/backups/now) and secure Download (GET /admin/backups/download).
 */

function la_handle_admin_backups_action(string $path, string $method): bool {
    $srcDb = __DIR__ . '/.la-db-restore-latest.db';
    $privDir = dirname(__DIR__) . '/private_backups';
    $histDir = __DIR__ . '/.la-db-history';

    if ($method === 'POST' && $path === '/admin/backups/now') {
        if (!is_file($srcDb) || filesize($srcDb) < 10240) {
            header('Location: /admin/backups?err=' . urlencode('ไม่พบไฟล์ฐานข้อมูลหลัก'), true, 303);
            exit;
        }
        if (!is_dir($privDir)) @mkdir($privDir, 0700, true);
        date_default_timezone_set('Asia/Bangkok');
        $stamp = date('Y-m-d_Hi');
        $dest1 = $privDir . '/likes-auto-manual-' . $stamp . '.db';
        $dest2 = $privDir . '/likes-auto-latest.db';
        $ok = @copy($srcDb, $dest1);
        @chmod($dest1, 0600);
        @copy($srcDb, $dest2);
        @chmod($dest2, 0600);
        if ($ok) {
            header('Location: /admin/backups?ok=' . urlencode('สำรองฐานข้อมูลสำเร็จ: ' . basename($dest1)), true, 303);
        } else {
            header('Location: /admin/backups?err=' . urlencode('ไม่สามารถเขียนไฟล์สำรองได้'), true, 303);
        }
        exit;
    }

    if ($method === 'GET' && $path === '/admin/backups/download') {
        $scope = trim((string)($_GET['scope'] ?? 'latest'));
        $file = basename(trim((string)($_GET['file'] ?? '')));
        $target = null;
        if ($scope === 'latest') {
            $target = $srcDb;
        } elseif ($scope === 'private' && $file !== '' && preg_match('/^[A-Za-z0-9._-]+\.db$/', $file)) {
            $target = $privDir . '/' . $file;
        } elseif ($scope === 'history' && $file !== '' && preg_match('/^[A-Za-z0-9._-]+\.db$/', $file)) {
            $target = $histDir . '/' . $file;
        }
        if ($target && is_file($target)) {
            $dlName = $file !== '' ? $file : ('likes-auto-backup-' . date('Ymd-Hi') . '.db');
            header('Content-Type: application/octet-stream');
            header('Content-Disposition: attachment; filename="' . $dlName . '"');
            header('Content-Length: ' . (string)filesize($target));
            header('Cache-Control: no-store');
            readfile($target);
            exit;
        }
        http_response_code(404);
        echo 'Backup file not found';
        exit;
    }

    return false;
}

function la_patch_admin_backups(string $html): string {
    $mStart = strpos($html, '<main class="dash-content">');
    if ($mStart === false) return $html;
    $mEnd = strpos($html, '</main>', $mStart);
    if ($mEnd === false) return $html;

    $okMsg = !empty($_GET['ok']) ? htmlspecialchars(urldecode((string)$_GET['ok']), ENT_QUOTES, 'UTF-8') : '';
    $errMsg = !empty($_GET['err']) ? htmlspecialchars(urldecode((string)$_GET['err']), ENT_QUOTES, 'UTF-8') : '';

    $srcDb = __DIR__ . '/.la-db-restore-latest.db';
    $privDir = dirname(__DIR__) . '/private_backups';
    $histDir = __DIR__ . '/.la-db-history';

    $dbStats = ['services' => 0, 'clients' => 0, 'orders' => 0, 'payments' => 0, 'tickets' => 0, 'integrity' => 'unknown', 'size' => 0];
    if (is_file($srcDb)) {
        $dbStats['size'] = (int)filesize($srcDb);
        if (class_exists('SQLite3')) {
            try {
                $db = new SQLite3($srcDb, SQLITE3_OPEN_READONLY);
                $db->busyTimeout(3000);
                $dbStats['integrity'] = (string)(@$db->querySingle('PRAGMA integrity_check') ?: 'ok');
                foreach (['services', 'clients', 'orders', 'payments', 'tickets'] as $t) {
                    $dbStats[$t] = (int)(@$db->querySingle("SELECT COUNT(*) FROM {$t}") ?: 0);
                }
                $db->close();
            } catch (\Throwable $e) {}
        }
    }

    $privFiles = [];
    if (is_dir($privDir)) {
        foreach (glob($privDir . '/*.db') ?: [] as $fp) {
            $privFiles[] = ['name' => basename($fp), 'size' => (int)filesize($fp), 'mtime' => (int)filemtime($fp), 'scope' => 'private'];
        }
        usort($privFiles, fn($a, $b) => $b['mtime'] <=> $a['mtime']);
    }

    $histFiles = [];
    if (is_dir($histDir)) {
        foreach (glob($histDir . '/*.db') ?: [] as $fp) {
            $histFiles[] = ['name' => basename($fp), 'size' => (int)filesize($fp), 'mtime' => (int)filemtime($fp), 'scope' => 'history'];
        }
        usort($histFiles, fn($a, $b) => $b['mtime'] <=> $a['mtime']);
        $histFiles = array_slice($histFiles, 0, 12);
    }

    date_default_timezone_set('Asia/Bangkok');
    ob_start();
    ?>
    <main class="dash-content">
      <style>
        .bk-wrap{display:flex;flex-direction:column;gap:16px;width:100%;}
        .bk-head{display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;background:#0e1522;border:1px solid rgba(148,163,184,0.16);border-radius:18px;padding:18px 20px;}
        .bk-head h1{margin:0;font-size:19px;font-weight:900;color:#f8fafc;display:flex;align-items:center;gap:8px;}
        .bk-head p{margin:4px 0 0;font-size:12.5px;color:#94a3b8;}
        .bk-acts{display:flex;gap:8px;flex-wrap:wrap;}
        .bk-btn{display:inline-flex;align-items:center;gap:6px;padding:9px 15px;border-radius:11px;font-size:13px;font-weight:800;text-decoration:none;border:1px solid rgba(148,163,184,0.22);background:#141e30;color:#f1f5f9;cursor:pointer;}
        .bk-btn-p{background:linear-gradient(135deg,#22c55e,#16a34a);color:#fff;border:0;}
        .bk-btn-b{background:linear-gradient(135deg,#38bdf8,#3b82f6);color:#041322;border:0;}
        .bk-kpis{display:grid;grid-template-columns:repeat(5,minmax(0,1fr));gap:10px;}
        .bk-kpi{background:#0e1522;border:1px solid rgba(148,163,184,0.16);border-radius:14px;padding:13px 15px;}
        .bk-kpi small{display:block;font-size:11.5px;color:#94a3b8;font-weight:700;}
        .bk-kpi b{font-size:20px;font-weight:900;color:#f8fafc;}
        .bk-card{background:#0e1522;border:1px solid rgba(148,163,184,0.16);border-radius:18px;overflow:hidden;}
        .bk-card-h{padding:14px 18px;background:#141e30;border-bottom:1px solid rgba(148,163,184,0.14);display:flex;align-items:center;justify-content:space-between;font-weight:800;color:#f8fafc;font-size:14px;}
        .bk-tbl{width:100%;border-collapse:collapse;font-size:13px;}
        .bk-tbl th{text-align:left;padding:11px 16px;color:#94a3b8;font-size:11.5px;border-bottom:1px solid rgba(148,163,184,0.14);}
        .bk-tbl td{padding:11px 16px;border-bottom:1px solid rgba(148,163,184,0.10);color:#e2e8f0;}
        .bk-tbl tr:last-child td{border-bottom:0;}
        .bk-ok{padding:11px 14px;border-radius:12px;background:rgba(34,197,94,0.14);border:1px solid rgba(34,197,94,0.4);color:#4ade80;font-size:13px;font-weight:700;}
        .bk-err{padding:11px 14px;border-radius:12px;background:rgba(239,68,68,0.14);border:1px solid rgba(239,68,68,0.4);color:#f87171;font-size:13px;font-weight:700;}
        @media(max-width:860px){.bk-kpis{grid-template-columns:repeat(2,1fr);}}
      </style>
      <div class="bk-wrap">
        <?php if ($okMsg !== ''): ?><div class="bk-ok"><i class="ri-checkbox-circle-fill"></i> <?= $okMsg ?></div><?php endif; ?>
        <?php if ($errMsg !== ''): ?><div class="bk-err"><i class="ri-error-warning-fill"></i> <?= $errMsg ?></div><?php endif; ?>

        <div class="bk-head">
          <div>
            <h1><i class="ri-hard-drive-2-line" style="color:#38bdf8;"></i> ศูนย์สำรองฐานข้อมูล (Backup Vault)</h1>
            <p>สถานะฐานข้อมูลหลัก: <strong style="color:#4ade80;"><?= htmlspecialchars(strtoupper($dbStats['integrity'])) ?></strong> · ขนาด <?= number_format($dbStats['size'] / 1048576, 2) ?> MB · ตู้เซฟนอกเว็บเก็บรายวันอัตโนมัติ 14 วัน</p>
          </div>
          <div class="bk-acts">
            <form method="post" action="/admin/backups/now" style="display:inline;">
              <button type="submit" class="bk-btn bk-btn-p"><i class="ri-save-3-line"></i> สำรองข้อมูลเดี๋ยวนี้</button>
            </form>
            <a href="/admin/backups/download?scope=latest" class="bk-btn bk-btn-b"><i class="ri-download-2-line"></i> ดาวน์โหลด DB ล่าสุด (.db)</a>
          </div>
        </div>

        <div class="bk-kpis">
          <div class="bk-kpi"><small>บริการทั้งหมด</small><b><?= number_format($dbStats['services']) ?></b></div>
          <div class="bk-kpi"><small>ลูกค้า</small><b><?= number_format($dbStats['clients']) ?></b></div>
          <div class="bk-kpi"><small>ออเดอร์</small><b><?= number_format($dbStats['orders']) ?></b></div>
          <div class="bk-kpi"><small>ประวัติเติมเงิน</small><b><?= number_format($dbStats['payments']) ?></b></div>
          <div class="bk-kpi"><small>ตั๋วซัพพอร์ต</small><b><?= number_format($dbStats['tickets']) ?></b></div>
        </div>

        <div class="bk-card">
          <div class="bk-card-h"><span><i class="ri-shield-keyhole-line" style="color:#4ade80;"></i> ตู้เซฟนอกเว็บ (Private Off-Webroot · เก็บรายวัน 14 วัน)</span><span><?= count($privFiles) ?> ไฟล์</span></div>
          <div style="overflow-x:auto;">
            <table class="bk-tbl">
              <thead><tr><th>ชื่อไฟล์สำรอง</th><th>ขนาด</th><th>วันที่ / เวลา</th><th style="text-align:right;">ดาวน์โหลด</th></tr></thead>
              <tbody>
                <?php if (empty($privFiles)): ?>
                  <tr><td colspan="4" style="text-align:center;color:#94a3b8;">ยังไม่มีไฟล์สำรอง</td></tr>
                <?php else: foreach ($privFiles as $bf): ?>
                  <tr>
                    <td><strong><?= htmlspecialchars($bf['name']) ?></strong></td>
                    <td><?= number_format($bf['size'] / 1048576, 2) ?> MB</td>
                    <td><?= date('Y-m-d H:i:s', $bf['mtime']) ?></td>
                    <td style="text-align:right;"><a class="bk-btn" style="padding:5px 10px;font-size:12px;" href="/admin/backups/download?scope=private&amp;file=<?= urlencode($bf['name']) ?>"><i class="ri-download-2-line"></i> โหลด</a></td>
                  </tr>
                <?php endforeach; endif; ?>
              </tbody>
            </table>
          </div>
        </div>

        <div class="bk-card">
          <div class="bk-card-h"><span><i class="ri-history-line" style="color:#38bdf8;"></i> ประวัติสำรองอัตโนมัติล่าสุด (.la-db-history)</span><span><?= count($histFiles) ?> รายการล่าสุด</span></div>
          <div style="overflow-x:auto;">
            <table class="bk-tbl">
              <thead><tr><th>ชื่อไฟล์</th><th>ขนาด</th><th>วันที่ / เวลา</th><th style="text-align:right;">ดาวน์โหลด</th></tr></thead>
              <tbody>
                <?php if (empty($histFiles)): ?>
                  <tr><td colspan="4" style="text-align:center;color:#94a3b8;">ยังไม่มีประวัติสำรอง</td></tr>
                <?php else: foreach ($histFiles as $bf): ?>
                  <tr>
                    <td><?= htmlspecialchars($bf['name']) ?></td>
                    <td><?= number_format($bf['size'] / 1048576, 2) ?> MB</td>
                    <td><?= date('Y-m-d H:i:s', $bf['mtime']) ?></td>
                    <td style="text-align:right;"><a class="bk-btn" style="padding:5px 10px;font-size:12px;" href="/admin/backups/download?scope=history&amp;file=<?= urlencode($bf['name']) ?>"><i class="ri-download-2-line"></i> โหลด</a></td>
                  </tr>
                <?php endforeach; endif; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </main>
    <?php
    $newMain = ob_get_clean();
    $html = substr($html, 0, $mStart) . $newMain . substr($html, $mEnd + strlen('</main>'));
    $html = preg_replace('#<title>.*?</title>#s', '<title>สำรองข้อมูล | Likes Auto Admin</title>', $html, 1);
    return $html;
}
