<?php
declare(strict_types=1);

/**
 * Admin Services Curator & Bulk Profit Margin Control Bar (/admin/services)
 * - Bulk Category Profit Margin (%): Set selling rate across an entire platform in 1 click.
 * - Live Curator Controls: 1-Click Sync & Curate Now + expandable list of auto-blocked services with 1-click Unblock.
 */

function la_handle_admin_services_curator_action(string $path, string $method): bool {
    if ($method !== 'POST') return false;

    if ($path === '/admin/services/curate-now') {
        if (is_file(__DIR__ . '/catalog_curator.php')) {
            require_once __DIR__ . '/catalog_curator.php';
            $rep = la_daily_catalog_curator(true);
            $msg = sprintf(
                'ซิงค์และคัดกรองสำเร็จ: ดึงสด %d บริการ · คัดออก %d รายการ',
                (int)($rep['provider_live_catalog'] ?? 0),
                (int)($rep['blocked_count'] ?? 0)
            );
            header('Location: /admin/services?ok=' . urlencode($msg), true, 303);
            exit;
        }
    }

    if ($path === '/admin/services/unblock') {
        $sid = (int)($_POST['sid'] ?? 0);
        if ($sid > 0) {
            $cacheFile = __DIR__ . '/.la-curated-blocked.json';
            if (is_file($cacheFile)) {
                $j = json_decode((string)@file_get_contents($cacheFile), true);
                if (is_array($j) && isset($j['blocked'][(string)$sid])) {
                    unset($j['blocked'][(string)$sid]);
                    $j['blocked_count'] = count($j['blocked']);
                    @file_put_contents($cacheFile, json_encode($j, JSON_UNESCAPED_UNICODE));
                }
            }
            $dbFile = is_file(__DIR__ . '/.la-db-restore-latest.db')
                ? __DIR__ . '/.la-db-restore-latest.db'
                : __DIR__ . '/.la-db-restore-d1qyg5az73cs4unx8jl9trbw.db';
            if (is_file($dbFile) && class_exists('SQLite3')) {
                try {
                    $db = new SQLite3($dbFile, SQLITE3_OPEN_READWRITE);
                    $db->busyTimeout(4000);
                    $st = $db->prepare("UPDATE services SET status = 'active' WHERE id = :id");
                    $st->bindValue(':id', $sid, SQLITE3_INTEGER);
                    @$st->execute();
                    $db->close();
                } catch (\Throwable $e) {}
            }
            header('Location: /admin/services?ok=' . urlencode('เปิดคืนบริการ #' . $sid . ' เรียบร้อยแล้ว'), true, 303);
            exit;
        }
    }

    if ($path === '/admin/services/bulk-margin') {
        $plat = trim((string)($_POST['platform'] ?? ''));
        $marginPct = (float)($_POST['margin_pct'] ?? 50);
        $usdRate = (float)($_POST['usd_rate'] ?? 35.5);
        if ($marginPct < 5) $marginPct = 5;
        if ($marginPct > 500) $marginPct = 500;
        if ($usdRate < 20 || $usdRate > 60) $usdRate = 35.5;

        $dbFile = is_file(__DIR__ . '/.la-db-restore-latest.db')
            ? __DIR__ . '/.la-db-restore-latest.db'
            : __DIR__ . '/.la-db-restore-d1qyg5az73cs4unx8jl9trbw.db';
        $updated = 0;
        if (is_file($dbFile) && class_exists('SQLite3')) {
            try {
                $db = new SQLite3($dbFile, SQLITE3_OPEN_READWRITE);
                $db->busyTimeout(5000);
                $mult = (1.0 + ($marginPct / 100.0)) * $usdRate;
                if ($plat === '' || $plat === '__ALL__') {
                    $st = $db->prepare("UPDATE services SET rate = ROUND(cost_rate * :mult, 2) WHERE status = 'active' AND cost_rate IS NOT NULL AND cost_rate > 0");
                } else {
                    $st = $db->prepare("UPDATE services SET rate = ROUND(cost_rate * :mult, 2) WHERE status = 'active' AND LOWER(platform) = LOWER(:plat) AND cost_rate IS NOT NULL AND cost_rate > 0");
                    $st->bindValue(':plat', $plat, SQLITE3_TEXT);
                }
                $st->bindValue(':mult', $mult, SQLITE3_FLOAT);
                $st->execute();
                $updated = (int)$db->changes();
                $db->close();
            } catch (\Throwable $e) {}
        }
        $pLabel = ($plat === '' || $plat === '__ALL__') ? 'ทุกหมวด' : $plat;
        header('Location: /admin/services?ok=' . urlencode("ตั้งกำไร +{$marginPct}% หมวด {$pLabel} สำเร็จ ({$updated} บริการ)"), true, 303);
        exit;
    }

    return false;
}

function la_patch_admin_services_curator_bar(string $html): string {
    if (stripos($html, 'id="la-svc-curator-bar"') !== false) return $html;
    $mStart = strpos($html, '<main class="dash-content">');
    if ($mStart === false) return $html;

    $okMsg = !empty($_GET['ok']) ? htmlspecialchars(urldecode((string)$_GET['ok']), ENT_QUOTES, 'UTF-8') : '';
    $blocked = [];
    $lastRun = '-';
    $liveCat = 0;
    $cacheFile = __DIR__ . '/.la-curated-blocked.json';
    if (is_file($cacheFile)) {
        $j = json_decode((string)@file_get_contents($cacheFile), true);
        if (is_array($j)) {
            $blocked = is_array($j['blocked'] ?? null) ? $j['blocked'] : [];
            $lastRun = (string)($j['updated_at'] ?? '-');
            $liveCat = (int)($j['provider_live_catalog'] ?? 0);
        }
    }

    // Fetch active platform list + names of top 30 blocked services
    $plats = ['TikTok', 'Instagram', 'Facebook', 'YouTube', 'Twitter', 'Telegram', 'Shopee', 'Spotify'];
    $blockedRows = [];
    $dbFile = is_file(__DIR__ . '/.la-db-restore-latest.db')
        ? __DIR__ . '/.la-db-restore-latest.db'
        : __DIR__ . '/.la-db-restore-d1qyg5az73cs4unx8jl9trbw.db';
    if (is_file($dbFile) && class_exists('SQLite3')) {
        try {
            $db = new SQLite3($dbFile, SQLITE3_OPEN_READONLY);
            $db->busyTimeout(3000);
            $pr = @$db->query("SELECT DISTINCT platform FROM services WHERE status='active' AND platform IS NOT NULL AND platform != '' ORDER BY platform ASC LIMIT 30");
            if ($pr) {
                $pList = [];
                while ($r = $pr->fetchArray(SQLITE3_ASSOC)) $pList[] = (string)$r['platform'];
                if (!empty($pList)) $plats = $pList;
            }
            if (!empty($blocked)) {
                $ids = array_slice(array_map('intval', array_keys($blocked)), 0, 25);
                $inSql = implode(',', $ids);
                if ($inSql !== '') {
                    $br = @$db->query("SELECT id, platform, name, rate FROM services WHERE id IN ({$inSql})");
                    if ($br) {
                        while ($x = $br->fetchArray(SQLITE3_ASSOC)) {
                            $sid = (string)$x['id'];
                            $blockedRows[] = [
                                'id' => (int)$x['id'],
                                'platform' => (string)($x['platform'] ?? ''),
                                'name' => (string)($x['name'] ?? ''),
                                'rate' => (float)($x['rate'] ?? 0),
                                'reason' => (string)($blocked[$sid] ?? 'blocked'),
                            ];
                        }
                    }
                }
            }
            $db->close();
        } catch (\Throwable $e) {}
    }

    ob_start();
    ?>
    <style>
      #la-svc-curator-bar{display:flex;flex-direction:column;gap:12px;margin:0 0 18px 0;background:#0e1522;border:1px solid rgba(56,189,248,0.28);border-radius:18px;padding:16px 18px;}
      .scb-top{display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;}
      .scb-title{font-size:14.5px;font-weight:900;color:#f8fafc;display:flex;align-items:center;gap:8px;}
      .scb-meta{font-size:12px;color:#94a3b8;margin-top:2px;}
      .scb-row{display:flex;align-items:center;gap:10px;flex-wrap:wrap;padding-top:10px;border-top:1px dashed rgba(148,163,184,0.18);}
      .scb-form{display:inline-flex;align-items:center;gap:8px;flex-wrap:wrap;}
      .scb-inp,.scb-sel{background:#141e30;border:1px solid rgba(148,163,184,0.24);border-radius:9px;padding:7px 10px;color:#f8fafc;font-size:12.5px;font-weight:700;}
      .scb-btn{display:inline-flex;align-items:center;gap:6px;padding:8px 13px;border-radius:10px;font-size:12.5px;font-weight:800;border:1px solid rgba(148,163,184,0.22);background:#141e30;color:#f8fafc;cursor:pointer;}
      .scb-btn-p{background:linear-gradient(135deg,#38bdf8,#3b82f6);color:#041322;border:0;}
      .scb-btn-g{background:linear-gradient(135deg,#22c55e,#16a34a);color:#fff;border:0;}
      .scb-ok{padding:10px 14px;border-radius:10px;background:rgba(34,197,94,0.14);border:1px solid rgba(34,197,94,0.4);color:#4ade80;font-size:13px;font-weight:700;}
      #scbBlockedBox{display:none;margin-top:8px;background:#141e30;border:1px solid rgba(148,163,184,0.16);border-radius:12px;padding:12px;max-height:320px;overflow-y:auto;}
      #scbBlockedBox.is-open{display:block;}
      .scb-brow{display:flex;align-items:center;justify-content:space-between;gap:10px;padding:7px 0;border-bottom:1px solid rgba(148,163,184,0.10);font-size:12px;color:#e2e8f0;}
      .scb-brow:last-child{border-bottom:0;}
    </style>
    <div id="la-svc-curator-bar">
      <?php if ($okMsg !== ''): ?><div class="scb-ok"><i class="ri-checkbox-circle-fill"></i> <?= $okMsg ?></div><?php endif; ?>
      <div class="scb-top">
        <div>
          <div class="scb-title"><i class="ri-magic-line" style="color:#38bdf8;"></i> แผงควบคุมบริการอัจฉริยะ (Curator + ตั้งกำไรยกหมวด)</div>
          <div class="scb-meta">ซิงค์สดจากผู้ให้บริการ <?= number_format($liveCat) ?> บริการ · คัดบริการพัง/ยกเลิกบ่อยออกแล้ว <strong style="color:#fbbf24;"><?= count($blocked) ?> รายการ</strong> · ล่าสุด: <?= htmlspecialchars($lastRun) ?></div>
        </div>
        <div style="display:flex;gap:8px;flex-wrap:wrap;">
          <form method="post" action="/admin/services/curate-now" style="display:inline;">
            <button type="submit" class="scb-btn scb-btn-p"><i class="ri-refresh-line"></i> ซิงค์ &amp; คัดกรองทันที</button>
          </form>
          <button type="button" class="scb-btn" onclick="document.getElementById('scbBlockedBox').classList.toggle('is-open')"><i class="ri-eye-off-line"></i> ดูบริการที่คัดออก (<?= count($blocked) ?>)</button>
        </div>
      </div>

      <div class="scb-row">
        <form method="post" action="/admin/services/bulk-margin" class="scb-form" onsubmit="return confirm('ยืนยันตั้งราคากำไรยกหมวดตามที่เลือก?')">
          <span style="font-size:12.5px;font-weight:800;color:#cbd5e1;"><i class="ri-percent-line" style="color:#4ade80;"></i> ตั้งกำไรยกหมวด:</span>
          <select name="platform" class="scb-sel">
            <option value="__ALL__">ทุกหมวดทั้งหมด</option>
            <?php foreach ($plats as $pl): ?>
              <option value="<?= htmlspecialchars($pl) ?>"><?= htmlspecialchars($pl) ?></option>
            <?php endforeach; ?>
          </select>
          <input type="number" name="margin_pct" class="scb-inp" value="50" min="5" max="500" style="width:92px;" title="เปอร์เซ็นต์กำไร (%)">
          <span style="font-size:12px;color:#94a3b8;">% (เรท USD:</span>
          <input type="number" step="0.1" name="usd_rate" class="scb-inp" value="35.5" style="width:78px;">
          <span style="font-size:12px;color:#94a3b8;">฿)</span>
          <button type="submit" class="scb-btn scb-btn-g"><i class="ri-check-double-line"></i> ตั้งกำไรยกหมวด</button>
        </form>
      </div>

      <div id="scbBlockedBox">
        <?php if (empty($blockedRows)): ?>
          <div style="color:#94a3b8;font-size:12.5px;">ไม่มีบริการที่ถูกคัดออก</div>
        <?php else: foreach ($blockedRows as $br): ?>
          <div class="scb-brow">
            <div style="min-width:0;flex:1;">
              <strong>#<?= $br['id'] ?></strong> [<?= htmlspecialchars($br['platform']) ?>] <?= htmlspecialchars($br['name']) ?>
              <span style="color:#f59e0b;margin-left:6px;">(<?= htmlspecialchars($br['reason']) ?>)</span>
            </div>
            <form method="post" action="/admin/services/unblock" style="display:inline;">
              <input type="hidden" name="sid" value="<?= $br['id'] ?>">
              <button type="submit" class="scb-btn" style="padding:4px 9px;font-size:11.5px;">เปิดคืน</button>
            </form>
          </div>
        <?php endforeach; endif; ?>
      </div>
    </div>
    <?php
    $barHtml = ob_get_clean();
    $insertAt = $mStart + strlen('<main class="dash-content">');
    return substr($html, 0, $insertAt) . "\n" . $barHtml . "\n" . substr($html, $insertAt);
}
