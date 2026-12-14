<?php
declare(strict_types=1);

/**
 * Modern Admin Dashboard Live Database Synchronizer for LIKES-AUTO.
 * Synchronizes:
 * 1. "ออเดอร์ล่าสุด" (Latest Orders table): live statuses, JAP IDs, exact badge classes matching /admin/orders.
 * 2. KPI metrics: total clients, total orders, total revenue (paid payments sum), pending payments.
 * 3. "เติมเงินรออนุมัติ" (Pending payments widget).
 * 4. "ตั๋วที่เปิดอยู่" (Open tickets widget).
 */
function la_patch_admin_dashboard(string $html): string {
    $dbPaths = [
        __DIR__ . '/.la-db-restore-latest.db',
        __DIR__ . '/.la-db-restore-d1qyg5az73cs4unx8jl9trbw.db',
        __DIR__ . '/../.la-db-restore-latest.db',
        __DIR__ . '/../.la-db-restore-d1qyg5az73cs4unx8jl9trbw.db',
        dirname(__DIR__, 2) . '/live_app.db',
        dirname(__DIR__, 2) . '/live_server_latest.db',
    ];

    $dbFile = null;
    foreach ($dbPaths as $p) {
        if (file_exists($p)) {
            $dbFile = $p;
            break;
        }
    }
    if (!$dbFile || !class_exists('SQLite3')) {
        return $html;
    }

    try {
        $db = new SQLite3($dbFile, SQLITE3_OPEN_READONLY);
        $db->busyTimeout(5000);

        // 1. Live Orders (8 latest)
        $ordRes = @$db->query("SELECT id, client, service, quantity, status, api_orderid, charge, created_at FROM orders ORDER BY id DESC LIMIT 8");
        if ($ordRes) {
            $rowsHtml = '';
            $stLabels = [
                'pending' => 'รอส่ง',
                'processing' => 'กำลังทำ',
                'inprogress' => 'กำลังทำ',
                'completed' => 'สำเร็จ',
                'partial' => 'บางส่วน',
                'canceled' => 'ยกเลิก',
                'refunded' => 'คืนเงิน',
            ];

            while ($row = $ordRes->fetchArray(SQLITE3_ASSOC)) {
                $oid = (int)$row['id'];
                $client = (string)($row['client'] ?? '');
                $service = (string)($row['service'] ?? '');
                $quantity = (int)($row['quantity'] ?? 0);
                $st = strtolower(trim((string)($row['status'] ?? 'pending')));
                $apiOid = trim((string)($row['api_orderid'] ?? ''));

                // Determine badge and label
                $badgeClass = $st;
                $stText = $stLabels[$st] ?? $st;
                if ($st === 'inprogress') {
                    $badgeClass = 'processing';
                    $stText = 'กำลังทำ';
                } elseif ($st === 'pending' && $apiOid !== '' && $apiOid !== '-') {
                    $badgeClass = 'processing';
                    $stText = 'กำลังทำ';
                }

                $rowsHtml .= "\n          <tr>\n";
                $rowsHtml .= "            <td>{$oid}</td>";
                $rowsHtml .= "<td>" . htmlspecialchars($client, ENT_QUOTES, 'UTF-8') . "</td>";
                $rowsHtml .= "<td class=\"wrap\">" . htmlspecialchars($service, ENT_QUOTES, 'UTF-8') . "</td>";
                $rowsHtml .= "<td>" . number_format($quantity) . "</td>\n";
                $rowsHtml .= "            <td><span class=\"adm-badge {$badgeClass}\">{$stText}</span></td>\n";
                $rowsHtml .= "          </tr>";
            }

            if ($rowsHtml !== '') {
                // Replace tbody in latest orders table
                $tablePattern = '#(<div class="dash-card-head">\s*<h2>ออเดอร์ล่าสุด</h2>.*?<table class="adm-table">.*?<tbody>)(.*?)(</tbody>)#su';
                if (preg_match($tablePattern, $html)) {
                    $html = preg_replace($tablePattern, '${1}' . $rowsHtml . "\n        \${3}", $html, 1);
                }
            }
        }

        // 2. Live KPI Counters (merge payments_override.json so approved/canceled items never stay stuck as pending)
        $cntClients = (int)@$db->querySingle("SELECT count(*) FROM clients");
        $cntOrders = (int)@$db->querySingle("SELECT count(*) FROM orders");
        $pOvFile = __DIR__ . '/payments_override.json';
        $pOverrides = is_file($pOvFile) ? (json_decode((string)@file_get_contents($pOvFile), true) ?: []) : [];

        $sumRev = 0.0;
        $cntPendingPay = 0;
        $pendingPayRows = [];
        $allPayRes = @$db->query("SELECT id, client, amount, method, status FROM payments ORDER BY id DESC");
        if ($allPayRes) {
            while ($p = $allPayRes->fetchArray(SQLITE3_ASSOC)) {
                $pid = (int)$p['id'];
                $st = strtolower(trim((string)($p['status'] ?? 'pending')));
                $ov = $pOverrides[$pid] ?? ($pOverrides[(string)$pid] ?? null);
                if (is_array($ov) && !empty($ov['status'])) {
                    $st = strtolower(trim((string)$ov['status']));
                }
                if ($st === 'paid') {
                    $sumRev += (float)($p['amount'] ?? 0);
                } elseif ($st === 'pending') {
                    $cntPendingPay++;
                    if (count($pendingPayRows) < 6) {
                        $pendingPayRows[] = $p;
                    }
                }
            }
        }

        // Replace KPI values in the first kpi-grid
        $html = preg_replace('#(<span>ลูกค้า</span><b>)(\d+)(</b>)#u', '${1}' . $cntClients . '${3}', $html, 1);
        $html = preg_replace('#(<span>ออเดอร์</span><b>)(\d+)(</b>)#u', '${1}' . $cntOrders . '${3}', $html, 1);
        $html = preg_replace('#(<span>รายได้ \(บาท\)</span><b>)([\d,]+)(</b>)#u', '${1}' . number_format(round($sumRev)) . '${3}', $html, 1);
        $html = preg_replace('#(<span>เติมเงินรอตรวจ</span><b>)(\d+)(</b>)#u', '${1}' . $cntPendingPay . '${3}', $html, 1);

        // 3. Pending Payments widget ("เติมเงินรออนุมัติ")
        $payHtml = '';
        foreach ($pendingPayRows as $p) {
            $pid = (int)$p['id'];
            $pcl = (string)($p['client'] ?? '');
            $pamt = (float)($p['amount'] ?? 0);
            $payHtml .= "\n    <div class=\"queue-item\">\n";
            $payHtml .= "      <span>#{$pid} " . htmlspecialchars($pcl, ENT_QUOTES, 'UTF-8') . " · ฿" . number_format($pamt, 2) . "</span>\n";
            $payHtml .= "      <a class=\"la-btn la-btn-mini\" href=\"/admin/payments\">ตรวจ</a>\n";
            $payHtml .= "    </div>";
        }
        if ($payHtml === '') {
            $payHtml = "\n    <p class=\"adm-empty\">ไม่มีรายการค้าง</p>\n  ";
        }
        $payWidgetPattern = '#(<div class="dash-card-head">\s*<h2>เติมเงินรออนุมัติ</h2>\s*<a href="/admin/payments">ทั้งหมด</a>\s*</div>)(.*?)(</article>)#su';
        if (preg_match($payWidgetPattern, $html)) {
            $html = preg_replace($payWidgetPattern, '${1}' . $payHtml . "\${3}", $html, 1);
        }

        // 4. Open Tickets widget ("ตั๋วที่เปิดอยู่") — merge tickets_override.json
        $tOvFile = __DIR__ . '/tickets_override.json';
        $tOverrides = is_file($tOvFile) ? (json_decode((string)@file_get_contents($tOvFile), true) ?: []) : [];
        $tickRes = @$db->query("SELECT id, client, subject, status FROM tickets WHERE status in ('open', 'answered') ORDER BY id DESC LIMIT 12");
        $tickHtml = '';
        $tickShown = 0;
        if ($tickRes) {
            while ($t = $tickRes->fetchArray(SQLITE3_ASSOC)) {
                $tid = (int)$t['id'];
                $tst = strtolower(trim((string)($t['status'] ?? 'open')));
                $tov = $tOverrides[$tid] ?? ($tOverrides[(string)$tid] ?? null);
                if (is_array($tov) && !empty($tov['status'])) {
                    $tst = strtolower(trim((string)$tov['status']));
                }
                if ($tst !== 'open') {
                    continue;
                }
                $tcl = (string)($t['client'] ?? '');
                $tsub = (string)($t['subject'] ?? '');
                $tickHtml .= "\n    <div class=\"queue-item\">\n";
                $tickHtml .= "      <span>#{$tid} " . htmlspecialchars($tsub, ENT_QUOTES, 'UTF-8') . " · " . htmlspecialchars($tcl, ENT_QUOTES, 'UTF-8') . "</span>\n";
                $tickHtml .= "      <a class=\"la-btn la-btn-mini\" href=\"/admin/tickets\">ตอบ</a>\n";
                $tickHtml .= "    </div>";
                $tickShown++;
                if ($tickShown >= 6) {
                    break;
                }
            }
        }
        if ($tickHtml === '') {
            $tickHtml = "\n    <p class=\"adm-empty\">ไม่มีตั๋วค้าง</p>\n  ";
        }
        $tickWidgetPattern = '#(<div class="dash-card-head">\s*<h2>ตั๋วที่เปิดอยู่</h2>\s*<a href="/admin/tickets">ตอบตั๋ว</a>\s*</div>)(.*?)(</article>)#su';
        if (preg_match($tickWidgetPattern, $html)) {
            $html = preg_replace($tickWidgetPattern, '${1}' . $tickHtml . "\${3}", $html, 1);
        }

        // 5. Live Provider Balance (5-min cache from JustAnotherPanel API) + Net Profit & System Health Panel
        $provRow = @$db->querySingle("SELECT id, name, api_url, api_key, balance, currency FROM providers WHERE id = 1 LIMIT 1", true);
        $usdRateRow = @$db->querySingle("SELECT value FROM settings WHERE key = 'usd_rate' LIMIT 1");
        $usdRate = is_numeric($usdRateRow) && (float)$usdRateRow > 10 ? (float)$usdRateRow : 35.5;

        $provBal = (is_array($provRow) && is_numeric($provRow['balance'] ?? null)) ? (float)$provRow['balance'] : null;
        $provCur = is_array($provRow) ? (trim((string)($provRow['currency'] ?? 'USD')) ?: 'USD') : 'USD';
        $provBalCache = __DIR__ . '/.la-prov-bal.json';
        if (is_file($provBalCache) && (time() - (int)@filemtime($provBalCache)) < 300) {
            $pbj = json_decode((string)@file_get_contents($provBalCache), true);
            if (is_array($pbj) && isset($pbj['balance']) && is_numeric($pbj['balance'])) {
                $provBal = (float)$pbj['balance'];
                $provCur = (string)($pbj['currency'] ?? $provCur);
            }
        } elseif (is_array($provRow) && !empty($provRow['api_url']) && !empty($provRow['api_key'])) {
            $chB = curl_init(trim((string)$provRow['api_url']));
            curl_setopt_array($chB, [
                CURLOPT_POST => true,
                CURLOPT_POSTFIELDS => http_build_query(['key' => trim((string)$provRow['api_key']), 'action' => 'balance']),
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_TIMEOUT => 6,
                CURLOPT_CONNECTTIMEOUT => 4,
                CURLOPT_SSL_VERIFYPEER => false,
            ]);
            $rawB = @curl_exec($chB);
            $hcB = (int)curl_getinfo($chB, CURLINFO_HTTP_CODE);
            curl_close($chB);
            if ($hcB === 200 && is_string($rawB)) {
                $jb = json_decode($rawB, true);
                if (is_array($jb) && isset($jb['balance']) && is_numeric($jb['balance'])) {
                    $provBal = (float)$jb['balance'];
                    $provCur = (string)($jb['currency'] ?? 'USD');
                    @file_put_contents($provBalCache, json_encode(['balance' => $provBal, 'currency' => $provCur, 'ts' => time()]));
                }
            }
        }

        // Compute real sales & net profit (all-time, 7d, today in Thailand time)
        date_default_timezone_set('Asia/Bangkok');
        $todayPrefix = date('Y-m-d');
        $weekAgo = date('Y-m-d', strtotime('-7 days'));

        $salesTotal = (float)@$db->querySingle("SELECT COALESCE(SUM(charge), 0) FROM orders WHERE LOWER(IFNULL(status,'')) NOT IN ('canceled','cancelled','refunded')");
        $sales7d = (float)@$db->querySingle("SELECT COALESCE(SUM(charge), 0) FROM orders WHERE LOWER(IFNULL(status,'')) NOT IN ('canceled','cancelled','refunded') AND created_at >= '" . SQLite3::escapeString($weekAgo) . "'");
        $salesToday = (float)@$db->querySingle("SELECT COALESCE(SUM(charge), 0) FROM orders WHERE LOWER(IFNULL(status,'')) NOT IN ('canceled','cancelled','refunded') AND created_at LIKE '" . SQLite3::escapeString($todayPrefix) . "%'");

        // Estimate provider cost from services.cost_rate (USD/1k * usdRate) or fallback ~55% of charge
        $costTotal = (float)@$db->querySingle("
            SELECT COALESCE(SUM(
                CASE WHEN s.cost_rate IS NOT NULL AND s.cost_rate > 0
                     THEN (o.quantity / 1000.0) * s.cost_rate * {$usdRate}
                     ELSE o.charge * 0.55 END
            ), 0)
            FROM orders o
            LEFT JOIN services s ON s.id = o.service_id
            WHERE LOWER(IFNULL(o.status,'')) NOT IN ('canceled','cancelled','refunded')
        ");
        $netProfit = max(0.0, $salesTotal - $costTotal);
        $profitMarginPct = $salesTotal > 0 ? round(($netProfit / $salesTotal) * 100, 1) : 0.0;

        // Live system health statuses
        $cronAgeTxt = 'พร้อมทำงาน';
        if (is_file(__DIR__ . '/cron_state.json')) {
            $cs = json_decode((string)@file_get_contents(__DIR__ . '/cron_state.json'), true);
            $age = max(0, time() - (int)($cs['last_run'] ?? 0));
            $cronAgeTxt = ($age < 120) ? ('รันเมื่อ ' . $age . ' วิก่อน') : ('รันเมื่อ ' . round($age / 60) . ' นาทีก่อน');
        }
        $curatedBlocked = 0;
        if (is_file(__DIR__ . '/.la-curated-blocked.json')) {
            $cb = json_decode((string)@file_get_contents(__DIR__ . '/.la-curated-blocked.json'), true);
            $curatedBlocked = (int)($cb['blocked_count'] ?? 0);
        }
        $privBackups = glob(dirname(__DIR__) . '/private_backups/*.db') ?: [];
        $provBalClass = ($provBal !== null && $provBal < 5.0) ? 'is-danger' : (($provBal !== null && $provBal < 10.0) ? 'is-warn' : 'is-ok');
        $provBalDisp = $provBal !== null ? ('$' . number_format($provBal, 2) . ' ' . htmlspecialchars($provCur, ENT_QUOTES, 'UTF-8')) : '-';
        $provThbDisp = $provBal !== null ? ('~฿' . number_format($provBal * $usdRate, 0)) : '';

        $intelHtml = '<style id="la-dash-intel-css">'
            . '.la-intel-grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:12px;margin:0 0 16px 0;}'
            . '.la-intel-card{background:#0e1522;border:1px solid rgba(148,163,184,0.16);border-radius:16px;padding:14px 16px;display:flex;flex-direction:column;gap:4px;position:relative;overflow:hidden;}'
            . '.la-intel-card.is-profit{border-color:rgba(34,197,94,0.35);background:linear-gradient(135deg,rgba(34,197,94,0.10),#0e1522);}'
            . '.la-intel-card.is-warn{border-color:rgba(245,158,11,0.45);background:linear-gradient(135deg,rgba(245,158,11,0.12),#0e1522);}'
            . '.la-intel-card.is-danger{border-color:rgba(239,68,68,0.55);background:linear-gradient(135deg,rgba(239,68,68,0.16),#0e1522);}'
            . '.la-intel-lbl{font-size:11.5px;font-weight:700;color:#94a3b8;display:flex;align-items:center;justify-content:space-between;gap:6px;}'
            . '.la-intel-val{font-size:22px;font-weight:900;color:#f8fafc;line-height:1.2;font-variant-numeric:tabular-nums;}'
            . '.la-intel-card.is-profit .la-intel-val{color:#4ade80;}'
            . '.la-intel-card.is-danger .la-intel-val{color:#f87171;}'
            . '.la-intel-card.is-warn .la-intel-val{color:#fbbf24;}'
            . '.la-intel-sub{font-size:11.5px;color:#94a3b8;display:flex;align-items:center;justify-content:space-between;gap:6px;flex-wrap:wrap;}'
            . '.la-health-strip{display:flex;align-items:center;justify-content:space-between;gap:10px;flex-wrap:wrap;background:#0e1522;border:1px solid rgba(148,163,184,0.16);border-radius:14px;padding:10px 14px;margin:0 0 16px 0;font-size:12px;color:#cbd5e1;}'
            . '.la-health-pills{display:flex;align-items:center;gap:8px;flex-wrap:wrap;}'
            . '.la-hpill{display:inline-flex;align-items:center;gap:6px;padding:4px 10px;border-radius:999px;background:#141e30;border:1px solid rgba(148,163,184,0.18);font-size:11.5px;font-weight:700;color:#e2e8f0;text-decoration:none;}'
            . '.la-hpill i.dot{width:7px;height:7px;border-radius:50%;background:#22c55e;box-shadow:0 0 8px #22c55e;display:inline-block;}'
            . '.la-hpill:hover{border-color:#38bdf8;color:#38bdf8;}'
            . '@media(max-width:900px){.la-intel-grid{grid-template-columns:repeat(2,minmax(0,1fr));}}'
            . '@media(max-width:520px){.la-intel-grid{grid-template-columns:1fr;}}'
            . '</style>'
            . '<div class="la-intel-grid">'
            . '<div class="la-intel-card is-profit"><span class="la-intel-lbl"><span>กำไรสุทธิโดยประมาณ</span><span style="color:#4ade80;">+' . $profitMarginPct . '%</span></span><b class="la-intel-val">฿' . number_format($netProfit, 2) . '</b><span class="la-intel-sub"><span>ขาย ฿' . number_format($salesTotal, 2) . '</span><span>ทุน ~฿' . number_format($costTotal, 2) . '</span></span></div>'
            . '<div class="la-intel-card"><span class="la-intel-lbl"><span>ยอดขายวันนี้ / 7 วัน</span><i class="ri-line-chart-line" style="color:#38bdf8;"></i></span><b class="la-intel-val">฿' . number_format($salesToday, 2) . '</b><span class="la-intel-sub"><span>7 วันล่าสุด: ฿' . number_format($sales7d, 2) . '</span><a href="/admin/orders" style="color:#38bdf8;text-decoration:none;">ดูออเดอร์ →</a></span></div>'
            . '<div class="la-intel-card ' . $provBalClass . '"><span class="la-intel-lbl"><span>ยอดเงินระบบแม่ (JAP สด)</span><i class="ri-server-line"></i></span><b class="la-intel-val">' . $provBalDisp . '</b><span class="la-intel-sub"><span>' . $provThbDisp . '</span><a href="/admin/providers" style="color:#38bdf8;text-decoration:none;">จัดการ →</a></span></div>'
            . '<div class="la-intel-card"><span class="la-intel-lbl"><span>ตู้เซฟสำรอง DB (5 จุด)</span><i class="ri-shield-check-line" style="color:#4ade80;"></i></span><b class="la-intel-val">' . count($privBackups) . ' ไฟล์</b><span class="la-intel-sub"><span>เก็บรายวัน 14 วัน</span><a href="/admin/backups" style="color:#38bdf8;text-decoration:none;">จัดการ Backup →</a></span></div>'
            . '</div>'
            . '<div class="la-health-strip">'
            . '<div class="la-health-pills">'
            . '<span class="la-hpill"><i class="dot"></i> Cron 1 นาที: ' . htmlspecialchars($cronAgeTxt, ENT_QUOTES, 'UTF-8') . '</span>'
            . '<a class="la-hpill" href="/admin/services"><i class="dot"></i> Curator: ซ่อนบริการพัง ' . $curatedBlocked . ' รายการ</a>'
            . '<a class="la-hpill" href="/admin/backups"><i class="ri-hard-drive-2-line" style="color:#38bdf8;"></i> สำรอง &amp; ดาวน์โหลด DB</a>'
            . '</div>'
            . '<a class="la-hpill" href="/admin/clients"><i class="ri-group-line" style="color:#a855f7;"></i> จัดการลูกค้า (' . $cntClients . ')</a>'
            . '</div>';

        $kpiPos = strpos($html, '<div class="kpi-grid">');
        if ($kpiPos !== false) {
            $html = substr($html, 0, $kpiPos) . $intelHtml . "\n" . substr($html, $kpiPos);
        }

        $db->close();
    } catch (\Throwable $e) {}

    return $html;
}
