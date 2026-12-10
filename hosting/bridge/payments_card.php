<?php
declare(strict_types=1);

/**
 * Modern Admin Payments Desk & Slip Inspector for LIKES-AUTO.
 * Fully responsive, showing complete client details, current wallet balance,
 * Thai promptpay digital E-slip visualization, physical slip image viewer with
 * interactive Lightbox zoom modal, admin slip upload/attachment tool,
 * and 1-click approve/reject/recheck/unlock management actions.
 */
function la_patch_admin_payments(string $html): string {
    $mStart = strpos($html, '<main class="dash-content">');
    if ($mStart === false) {
        return $html;
    }
    $mEnd = strpos($html, '</main>', $mStart);
    if ($mEnd === false) {
        return $html;
    }

    // Extract any existing alert from URL or session
    $okMsg = '';
    $errMsg = '';
    if (isset($_GET['ok']) && $_GET['ok'] !== '') {
        $okKey = trim((string)$_GET['ok']);
        $okMap = [
            'paid' => 'อนุมัติการเติมเงินและเพิ่มเครดิตเข้ากระเป๋าลูกค้าสำเร็จเรียบร้อย',
            'canceled' => 'ปฏิเสธรายการเติมเงินเรียบร้อยแล้ว',
            'matched' => 'จับคู่ยอดเงินโอนและอนุมัติเข้ากระเป๋าลูกค้าสำเร็จ',
            'recheck_ok' => 'ตรวจสลิปใหม่ผ่าน — เพิ่มเครดิตเข้ากระเป๋าลูกค้าแล้ว',
            'unlock_ok' => 'ปลดล็อกประวัติสลิปแล้ว สามารถนำมาตรวจใหม่ได้',
            'note_ok' => 'บันทึกโน้ตข้อมูลเรียบร้อยแล้ว',
            'upload_ok' => 'อัปโหลดและแนบไฟล์สลิปใหม่สำเร็จเรียบร้อย',
        ];
        $okMsg = $okMap[$okKey] ?? htmlspecialchars(urldecode($okKey));
    }
    if (isset($_GET['err']) && $_GET['err'] !== '') {
        $errMsg = htmlspecialchars(urldecode((string)$_GET['err']));
    }

    // Active filters
    $statusFilter = isset($_GET['status']) ? trim((string)$_GET['status']) : '';
    $searchQuery = isset($_GET['q']) ? trim((string)$_GET['q']) : '';
    $methodFilter = isset($_GET['method']) ? trim((string)$_GET['method']) : '';

    // Database lookup
    $possibleDbPaths = [
        __DIR__ . '/.la-db-restore-latest.db',
        __DIR__ . '/.la-db-restore-d1qyg5az73cs4unx8jl9trbw.db',
        __DIR__ . '/../.la-db-restore-latest.db',
        __DIR__ . '/../.la-db-restore-d1qyg5az73cs4unx8jl9trbw.db',
        dirname(__DIR__, 2) . '/live_app.db',
    ];
    $dbPath = '';
    foreach ($possibleDbPaths as $p) {
        if (file_exists($p)) {
            $dbPath = $p;
            break;
        }
    }

    $payments = [];
    $clientsMap = [];
    $methodsList = [];

    $counts = [
        'all' => 0,
        'pending' => 0,
        'paid' => 0,
        'canceled' => 0,
    ];
    $sums = [
        'all' => 0.0,
        'pending' => 0.0,
        'paid' => 0.0,
        'canceled' => 0.0,
    ];

    $byId = [];
    if ($dbPath !== '' && class_exists('SQLite3')) {
        try {
            $db = new SQLite3($dbPath, SQLITE3_OPEN_READONLY);
            $db->busyTimeout(3000);

            // Fetch clients map
            $cRes = @$db->query('SELECT id, username, email, balance FROM clients');
            if ($cRes) {
                while ($cRow = $cRes->fetchArray(SQLITE3_ASSOC)) {
                    $clientsMap[$cRow['username']] = $cRow;
                }
            }

            // Fetch payments from SQLite
            $pRes = @$db->query('SELECT id, client, method, amount, status, created_at, slip, note, ref_code, method_id, kind, trans_ref FROM payments ORDER BY id DESC');
            if ($pRes) {
                while ($row = $pRes->fetchArray(SQLITE3_ASSOC)) {
                    $byId[(int)$row['id']] = $row;
                }
            }
            $db->close();
        } catch (\Throwable $e) {}
    }

    // ── REAL-TIME MERGE: Parse live payment rows directly from Render's fresh HTML ──
    // Ensures brand-new top-ups, live slips, and live client balances appear IMMEDIATELY even before DB backup flushes!
    $origMain = substr($html, $mStart, $mEnd - $mStart);
    if (preg_match_all('#<article\b[^>]*class="[^"]*pm-card[^"]*"[^>]*data-pid="(\d+)"[^>]*>(.*?)</article>#s', $origMain, $mLive, PREG_SET_ORDER)) {
        foreach ($mLive as $mItem) {
            $lPid = (int)$mItem[1];
            $cardTag = $mItem[0];
            $cardBody = $mItem[2];
            if ($lPid <= 0) continue;

            $lSt = 'pending';
            if (preg_match('/data-status="([^"]+)"/', $cardTag, $ms)) $lSt = trim($ms[1]);
            $lAmt = 0.0;
            if (preg_match('#class="pm-amt-num"[^>]*>\s*฿?([\d,\.]+)#u', $cardBody, $ma)) {
                $lAmt = floatval(str_replace(',', '', $ma[1]));
            }
            $lCl = '';
            if (preg_match('#class="pm-client-tag"[^>]*>.*?<b>(.*?)</b>#s', $cardBody, $mc)) {
                $lCl = trim(html_entity_decode(strip_tags($mc[1]), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
            } elseif (preg_match('/data-client="([^"]+)"/', $cardTag, $mc2)) {
                $lCl = trim($mc2[1]);
            }
            if ($lCl !== '' && preg_match('#class="pm-bal-tag"[^>]*>[^0-9]*([\d,\.]+)#u', $cardBody, $mb)) {
                $liveBal = floatval(str_replace(',', '', $mb[1]));
                if (!isset($clientsMap[$lCl])) $clientsMap[$lCl] = ['username' => $lCl, 'email' => '', 'balance' => $liveBal];
                else $clientsMap[$lCl]['balance'] = $liveBal;
            }
            $lRef = '';
            if (preg_match('#class="pm-ref-tag"[^>]*>(.*?)</span>#s', $cardBody, $mr)) {
                $lRef = trim(html_entity_decode(strip_tags($mr[1]), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
            }
            $lMethod = 'PromptPay';
            if (preg_match('#<i class="ri-qr-code-line"></i>\s*([^<]+)#u', $cardBody, $mm)) {
                $lMethod = trim(html_entity_decode($mm[1], ENT_QUOTES | ENT_HTML5, 'UTF-8'));
            }
            $lTime = '';
            if (preg_match('#<i class="ri-time-line"></i>\s*(\d{4}-\d{2}-\d{2}[^<]*)#u', $cardBody, $mt)) {
                $lTime = trim($mt[1]);
            }
            $lSlip = '';
            if (preg_match('#<img\b[^>]*src="([^"]*uploads/slips/[^"]+)"#i', $cardBody, $msl)) {
                $lSlip = trim($msl[1]);
            }
            $lTrans = '';
            if (preg_match('#Bank Trans Ref:.*?<code[^>]*>(.*?)</code>#s', $cardBody, $mtr)) {
                $lTrans = trim(html_entity_decode(strip_tags($mtr[1]), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
            }
            $lNote = '';
            if (preg_match('#name="note"[^>]*value="([^"]*)"#i', $cardBody, $mn)) {
                $lNote = trim(html_entity_decode($mn[1], ENT_QUOTES | ENT_HTML5, 'UTF-8'));
            }

            if (!isset($byId[$lPid])) {
                $byId[$lPid] = [
                    'id' => $lPid,
                    'client' => $lCl,
                    'method' => $lMethod,
                    'amount' => $lAmt,
                    'status' => $lSt,
                    'created_at' => $lTime,
                    'slip' => $lSlip,
                    'note' => $lNote,
                    'ref_code' => $lRef,
                    'method_id' => 0,
                    'kind' => '',
                    'trans_ref' => $lTrans,
                ];
            } else {
                // Keep Render's fresher status/slip/trans_ref/note when SQLite backup lags behind
                if ($lSt !== '' && ($byId[$lPid]['status'] ?? '') === 'pending' && $lSt !== 'pending') {
                    $byId[$lPid]['status'] = $lSt;
                }
                if ($lSlip !== '' && trim((string)($byId[$lPid]['slip'] ?? '')) === '') {
                    $byId[$lPid]['slip'] = $lSlip;
                }
                if ($lTrans !== '' && trim((string)($byId[$lPid]['trans_ref'] ?? '')) === '') {
                    $byId[$lPid]['trans_ref'] = $lTrans;
                }
                if ($lNote !== '' && trim((string)($byId[$lPid]['note'] ?? '')) === '') {
                    $byId[$lPid]['note'] = $lNote;
                }
            }
        }
    }

    // Merge payments_override.json on top for instant local admin actions
    $ovFile = __DIR__ . '/payments_override.json';
    if (is_file($ovFile)) {
        $pOverrides = json_decode((string)file_get_contents($ovFile), true) ?: [];
        foreach ($byId as $pId => &$pRow) {
            $ov = $pOverrides[$pId] ?? ($pOverrides[(string)$pId] ?? null);
            if (is_array($ov)) {
                if (isset($ov['status'])) $pRow['status'] = $ov['status'];
                if (isset($ov['slip'])) $pRow['slip'] = $ov['slip'];
                if (isset($ov['note'])) $pRow['note'] = $ov['note'];
                if (isset($ov['trans_ref'])) $pRow['trans_ref'] = $ov['trans_ref'];
            }
        }
        unset($pRow);
    }

    // Sort newest first & compute real-time KPI counts, sums, and filtered list
    krsort($byId, SORT_NUMERIC);
    foreach ($byId as $row) {
        $st = $row['status'] ?: 'pending';
        $amt = floatval($row['amount'] ?? 0);
        $m = trim((string)($row['method'] ?? ''));
        if ($m !== '' && !in_array($m, $methodsList, true)) {
            $methodsList[] = $m;
        }

        $counts['all']++;
        $sums['all'] += $amt;
        if ($st === 'pending') {
            $counts['pending']++;
            $sums['pending'] += $amt;
        } elseif ($st === 'paid') {
            $counts['paid']++;
            $sums['paid'] += $amt;
        } elseif ($st === 'canceled') {
            $counts['canceled']++;
            $sums['canceled'] += $amt;
        }

        if ($statusFilter !== '' && $st !== $statusFilter) continue;
        if ($methodFilter !== '' && $m !== $methodFilter) continue;
        if ($searchQuery !== '') {
            $ql = mb_strtolower($searchQuery);
            $tString = mb_strtolower((string)$row['id'] . ' ' . ($row['client'] ?? '') . ' ' . $m . ' ' . ($row['ref_code'] ?? '') . ' ' . ($row['trans_ref'] ?? '') . ' ' . ($row['note'] ?? '') . ' ' . $amt);
            if (mb_strpos($tString, $ql) === false) continue;
        }
        $payments[] = $row;
    }

    ob_start();
    ?>
    <style>
      /* Reset & Container */
      .pm-desk-wrap {
        display: flex !important;
        flex-direction: column !important;
        gap: 12px !important;
        margin-bottom: 2.5rem !important;
        font-family: inherit !important;
        width: 100% !important;
        max-width: 1200px !important;
        margin-left: auto !important;
        margin-right: auto !important;
        box-sizing: border-box !important;
      }
      .pm-desk-wrap * {
        box-sizing: border-box !important;
      }

      /* KPI Counters: 4 cols on desktop, 2x2 on mobile */
      .pm-kpi-grid {
        display: grid !important;
        grid-template-columns: repeat(4, 1fr) !important;
        gap: 10px !important;
        width: 100% !important;
      }
      @media (max-width: 860px) {
        .pm-kpi-grid {
          grid-template-columns: repeat(2, 1fr) !important;
          gap: 8px !important;
        }
      }

      .pm-kpi-card {
        background: #141c2b !important;
        border: 1px solid #1f2d45 !important;
        border-radius: 10px !important;
        padding: 10px 12px !important;
        display: flex !important;
        align-items: center !important;
        justify-content: space-between !important;
        text-decoration: none !important;
        color: inherit !important;
        transition: transform .18s ease, border-color .18s ease !important;
        min-width: 0 !important;
        overflow: hidden !important;
      }
      .pm-kpi-card:hover {
        transform: translateY(-2px) !important;
        border-color: #3b82f6 !important;
      }
      .pm-kpi-card.is-active {
        border-color: #3b82f6 !important;
        background: linear-gradient(145deg, #162238 0%, #111a29 100%) !important;
        box-shadow: 0 0 0 1px #3b82f6 !important;
      }
      .pm-kpi-card.is-pending-alert {
        border-color: #f59e0b !important;
        background: linear-gradient(145deg, #2a2012 0%, #161a24 100%) !important;
      }
      .pm-kpi-card.is-pending-alert .pm-kpi-icon {
        color: #f59e0b !important;
        background: rgba(245, 158, 11, 0.15) !important;
      }
      .pm-kpi-info {
        min-width: 0 !important;
        flex: 1 !important;
        overflow: hidden !important;
      }
      .pm-kpi-title {
        display: block !important;
        font-size: 11px !important;
        color: #94a3b8 !important;
        font-weight: 500 !important;
        margin-bottom: 2px !important;
        white-space: nowrap !important;
        overflow: hidden !important;
        text-overflow: ellipsis !important;
      }
      .pm-kpi-val {
        font-size: 20px !important;
        font-weight: 800 !important;
        color: #f8fafc !important;
        line-height: 1.15 !important;
        display: block !important;
        white-space: nowrap !important;
      }
      .pm-kpi-sub {
        display: block !important;
        font-size: 11px !important;
        color: #cbd5e1 !important;
        margin-top: 2px !important;
        white-space: nowrap !important;
        overflow: hidden !important;
        text-overflow: ellipsis !important;
      }
      .pm-kpi-icon {
        width: 36px !important;
        height: 36px !important;
        border-radius: 8px !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        font-size: 18px !important;
        background: rgba(59, 130, 246, 0.12) !important;
        color: #3b82f6 !important;
        flex-shrink: 0 !important;
        margin-left: 6px !important;
      }
      .pm-kpi-card.kpi-paid .pm-kpi-icon {
        color: #10b981 !important;
        background: rgba(16, 185, 129, 0.12) !important;
      }
      .pm-kpi-card.kpi-canceled .pm-kpi-icon {
        color: #ef4444 !important;
        background: rgba(239, 68, 68, 0.12) !important;
      }

      /* Toolbar */
      .pm-toolbar {
        background: #141c2b !important;
        border: 1px solid #1f2d45 !important;
        border-radius: 10px !important;
        padding: 10px 12px !important;
        display: flex !important;
        flex-direction: column !important;
        gap: 8px !important;
        width: 100% !important;
      }
      .pm-toolbar-top {
        display: flex !important;
        align-items: center !important;
        justify-content: space-between !important;
        flex-wrap: wrap !important;
        gap: 6px !important;
      }
      .pm-tabs {
        display: inline-flex !important;
        gap: 3px !important;
        background: #0d131f !important;
        padding: 2px !important;
        border-radius: 6px !important;
        border: 1px solid #1f2d45 !important;
        flex-wrap: wrap !important;
      }
      .pm-tab-btn {
        padding: 5px 9px !important;
        font-size: 11px !important;
        font-weight: 500 !important;
        color: #94a3b8 !important;
        border-radius: 5px !important;
        text-decoration: none !important;
        transition: all .15s ease !important;
        display: inline-flex !important;
        align-items: center !important;
        gap: 4px !important;
        white-space: nowrap !important;
      }
      .pm-tab-btn:hover {
        color: #f8fafc !important;
        background: rgba(255,255,255,0.04) !important;
      }
      .pm-tab-btn.is-active {
        background: #3b82f6 !important;
        color: #fff !important;
        font-weight: 600 !important;
      }
      .pm-tab-badge {
        font-size: 10px !important;
        padding: 1px 4px !important;
        border-radius: 999px !important;
        background: rgba(0,0,0,0.3) !important;
      }

      .pm-quick-actions {
        display: flex !important;
        align-items: center !important;
        gap: 6px !important;
        flex-wrap: wrap !important;
      }
      .pm-match-form {
        display: inline-flex !important;
        align-items: center !important;
        gap: 4px !important;
        background: #0d131f !important;
        border: 1px solid #2a3b5c !important;
        padding: 2px 4px !important;
        border-radius: 6px !important;
      }
      .pm-match-input {
        background: transparent !important;
        border: none !important;
        color: #f8fafc !important;
        font-size: 11px !important;
        padding: 3px 5px !important;
        outline: none !important;
        width: 105px !important;
        font-weight: 600 !important;
      }
      .pm-match-input::placeholder {
        color: #64748b !important;
        font-weight: normal !important;
      }

      .pm-search-row {
        display: flex !important;
        align-items: center !important;
        gap: 6px !important;
        flex-wrap: wrap !important;
        width: 100% !important;
      }
      .pm-search-box {
        position: relative !important;
        flex: 1 !important;
        min-width: 160px !important;
      }
      .pm-search-box i {
        position: absolute !important;
        left: 8px !important;
        top: 50% !important;
        transform: translateY(-50%) !important;
        color: #64748b !important;
        font-size: 13px !important;
      }
      .pm-search-input {
        width: 100% !important;
        background: #0d131f !important;
        border: 1px solid #1f2d45 !important;
        border-radius: 6px !important;
        padding: 5px 8px 5px 26px !important;
        color: #f8fafc !important;
        font-size: 11px !important;
        outline: none !important;
      }
      .pm-search-input:focus {
        border-color: #3b82f6 !important;
      }
      .pm-method-select {
        background: #0d131f !important;
        border: 1px solid #1f2d45 !important;
        border-radius: 6px !important;
        padding: 5px 8px !important;
        color: #f8fafc !important;
        font-size: 11px !important;
        outline: none !important;
      }

      /* Alert */
      .pm-alert-ok {
        background: rgba(16, 185, 129, 0.15) !important;
        border: 1px solid rgba(16, 185, 129, 0.4) !important;
        color: #34d399 !important;
        padding: 8px 12px !important;
        border-radius: 6px !important;
        font-size: 12px !important;
        display: flex !important;
        align-items: center !important;
        gap: 6px !important;
      }
      .pm-alert-err {
        background: rgba(239, 68, 68, 0.15) !important;
        border: 1px solid rgba(239, 68, 68, 0.4) !important;
        color: #f87171 !important;
        padding: 8px 12px !important;
        border-radius: 6px !important;
        font-size: 12px !important;
        display: flex !important;
        align-items: center !important;
        gap: 6px !important;
      }

      /* Cards List */
      .pm-cards-list {
        display: flex !important;
        flex-direction: column !important;
        gap: 8px !important;
        width: 100% !important;
      }
      .pm-card {
        display: flex !important;
        flex-direction: column !important;
        grid-template-columns: none !important;
        width: 100% !important;
        background: #141c2b !important;
        border: 1px solid #1f2d45 !important;
        border-radius: 10px !important;
        overflow: hidden !important;
        transition: border-color .15s ease !important;
      }
      .pm-card:hover {
        border-color: #2b3e61 !important;
      }
      .pm-card.status-pending {
        border-left: 4px solid #f59e0b !important;
      }
      .pm-card.status-paid {
        border-left: 4px solid #10b981 !important;
      }
      .pm-card.status-canceled {
        border-left: 4px solid #64748b !important;
      }

      /* Perfectly Responsive Card Header */
      .pm-card-header {
        padding: 10px 12px !important;
        cursor: pointer !important;
        user-select: none !important;
        background: rgba(255, 255, 255, 0.015) !important;
        display: flex !important;
        flex-direction: column !important;
        gap: 6px !important;
        width: 100% !important;
      }
      .pm-card-header:hover {
        background: rgba(255, 255, 255, 0.035) !important;
      }

      .pm-hdr-top {
        display: flex !important;
        align-items: center !important;
        justify-content: space-between !important;
        width: 100% !important;
        gap: 8px !important;
      }
      .pm-hdr-badges {
        display: flex !important;
        align-items: center !important;
        gap: 6px !important;
        flex-wrap: wrap !important;
        min-width: 0 !important;
      }
      .pm-id-badge {
        font-family: monospace !important;
        font-weight: 700 !important;
        font-size: 11px !important;
        padding: 2px 5px !important;
        background: #1e293b !important;
        color: #cbd5e1 !important;
        border-radius: 4px !important;
        border: 1px solid #334155 !important;
        white-space: nowrap !important;
      }
      .pm-status-pill {
        display: inline-flex !important;
        align-items: center !important;
        gap: 3px !important;
        font-size: 10px !important;
        font-weight: 600 !important;
        padding: 2px 6px !important;
        border-radius: 999px !important;
        white-space: nowrap !important;
      }
      .pm-st-pending {
        background: rgba(245, 158, 11, 0.15) !important;
        color: #f59e0b !important;
        border: 1px solid rgba(245, 158, 11, 0.35) !important;
      }
      .pm-st-paid {
        background: rgba(16, 185, 129, 0.15) !important;
        color: #10b981 !important;
        border: 1px solid rgba(16, 185, 129, 0.35) !important;
      }
      .pm-st-canceled {
        background: rgba(148, 163, 184, 0.15) !important;
        color: #94a3b8 !important;
        border: 1px solid rgba(148, 163, 184, 0.35) !important;
      }

      .pm-amt-box {
        display: inline-flex !important;
        align-items: baseline !important;
        gap: 2px !important;
        white-space: nowrap !important;
        margin-left: 2px !important;
      }
      .pm-amt-num {
        font-size: 15px !important;
        font-weight: 800 !important;
        color: #10b981 !important;
      }
      .pm-card.status-pending .pm-amt-num {
        color: #fbbf24 !important;
      }
      .pm-card.status-canceled .pm-amt-num {
        color: #94a3b8 !important;
      }
      .pm-amt-unit {
        font-size: 10px !important;
        color: #64748b !important;
      }

      .pm-toggle-btn {
        background: #1e293b !important;
        border: 1px solid #334155 !important;
        color: #cbd5e1 !important;
        width: 24px !important;
        height: 24px !important;
        border-radius: 5px !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        font-size: 12px !important;
        transition: transform .18s ease !important;
        flex-shrink: 0 !important;
      }
      .pm-card.is-open .pm-toggle-btn {
        transform: rotate(180deg) !important;
        background: #3b82f6 !important;
        color: #fff !important;
      }

      .pm-hdr-sub {
        display: flex !important;
        align-items: center !important;
        gap: 6px 10px !important;
        flex-wrap: wrap !important;
        font-size: 11px !important;
        color: #94a3b8 !important;
        width: 100% !important;
      }
      .pm-client-tag {
        display: inline-flex !important;
        align-items: center !important;
        gap: 3px !important;
        font-size: 11px !important;
        color: #f1f5f9 !important;
        white-space: nowrap !important;
      }
      .pm-client-tag a {
        color: #60a5fa !important;
        text-decoration: none !important;
        font-weight: 600 !important;
      }
      .pm-bal-tag {
        font-size: 10px !important;
        background: #0f172a !important;
        border: 1px solid #1e293b !important;
        color: #94a3b8 !important;
        padding: 1px 4px !important;
        border-radius: 4px !important;
        white-space: nowrap !important;
      }
      .pm-ref-tag {
        font-family: monospace !important;
        font-size: 10px !important;
        color: #93c5fd !important;
        background: #0d131f !important;
        padding: 1px 4px !important;
        border-radius: 4px !important;
        border: 1px solid #1e293b !important;
        white-space: nowrap !important;
      }
      .pm-meta-txt {
        font-size: 10px !important;
        color: #94a3b8 !important;
        display: inline-flex !important;
        align-items: center !important;
        gap: 2px !important;
        white-space: nowrap !important;
      }
      .pm-slip-badge {
        font-size: 10px !important;
        padding: 1px 5px !important;
        border-radius: 4px !important;
        display: inline-flex !important;
        align-items: center !important;
        gap: 2px !important;
        white-space: nowrap !important;
      }
      .pm-slip-has {
        background: rgba(16, 185, 129, 0.15) !important;
        color: #34d399 !important;
        border: 1px solid rgba(16, 185, 129, 0.3) !important;
      }
      .pm-slip-digi {
        background: rgba(59, 130, 246, 0.15) !important;
        color: #60a5fa !important;
        border: 1px solid rgba(59, 130, 246, 0.3) !important;
      }
      .pm-slip-empty {
        background: rgba(148, 163, 184, 0.1) !important;
        color: #94a3b8 !important;
      }

      /* Card Drawer */
      .pm-drawer {
        display: none !important;
        border-top: 1px solid #1f2d45 !important;
        padding: 12px !important;
        background: #0d131f !important;
        width: 100% !important;
      }
      .pm-card.is-open .pm-drawer {
        display: block !important;
      }
      .pm-drawer-grid {
        display: grid !important;
        grid-template-columns: 1fr 1fr 1fr !important;
        gap: 12px !important;
        width: 100% !important;
      }
      @media (max-width: 860px) {
        .pm-drawer-grid {
          grid-template-columns: 1fr !important;
          gap: 10px !important;
        }
      }

      .pm-box {
        background: #141c2b !important;
        border: 1px solid #1f2d45 !important;
        border-radius: 8px !important;
        padding: 10px !important;
        display: flex !important;
        flex-direction: column !important;
        gap: 8px !important;
        width: 100% !important;
        min-width: 0 !important;
      }
      .pm-box-title {
        font-size: 11px !important;
        font-weight: 700 !important;
        color: #f1f5f9 !important;
        display: flex !important;
        align-items: center !important;
        gap: 5px !important;
        border-bottom: 1px solid #1f2d45 !important;
        padding-bottom: 5px !important;
      }
      .pm-box-title i {
        color: #3b82f6 !important;
      }

      .pm-kv-list {
        display: flex !important;
        flex-direction: column !important;
        gap: 5px !important;
        font-size: 11px !important;
        width: 100% !important;
      }
      .pm-kv-row {
        display: flex !important;
        align-items: center !important;
        justify-content: space-between !important;
        gap: 6px !important;
        width: 100% !important;
      }
      .pm-kv-lbl {
        color: #94a3b8 !important;
        white-space: nowrap !important;
        flex-shrink: 0 !important;
      }
      .pm-kv-val {
        color: #f8fafc !important;
        font-weight: 500 !important;
        text-align: right !important;
        word-break: break-all !important;
        min-width: 0 !important;
      }
      .pm-kv-val code {
        font-family: monospace !important;
        background: #0d131f !important;
        padding: 1px 4px !important;
        border-radius: 4px !important;
        border: 1px solid #1e293b !important;
        color: #60a5fa !important;
      }

      /* Slip Photo Box */
      .pm-slip-photo-wrap {
        position: relative !important;
        background: #090d15 !important;
        border: 1px solid #1f2d45 !important;
        border-radius: 6px !important;
        overflow: hidden !important;
        cursor: pointer !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        min-height: 160px !important;
        max-height: 280px !important;
      }
      .pm-slip-thumb {
        max-width: 100% !important;
        max-height: 280px !important;
        object-fit: contain !important;
        display: block !important;
        transition: transform .2s ease !important;
      }
      .pm-slip-photo-wrap:hover .pm-slip-thumb {
        transform: scale(1.02) !important;
      }
      .pm-slip-zoom-hint {
        position: absolute !important;
        bottom: 6px !important;
        right: 6px !important;
        background: rgba(15, 23, 42, 0.85) !important;
        color: #fff !important;
        padding: 2px 6px !important;
        border-radius: 4px !important;
        font-size: 10px !important;
        display: flex !important;
        align-items: center !important;
        gap: 3px !important;
      }
      .pm-slip-actions {
        display: flex !important;
        gap: 5px !important;
        margin-top: 2px !important;
      }

      /* Thai Digital E-Slip Card */
      .pm-eslip-card {
        background: linear-gradient(180deg, #0e1e38 0%, #0a1324 100%) !important;
        border: 1px solid #23385d !important;
        border-radius: 8px !important;
        padding: 10px !important;
        display: flex !important;
        flex-direction: column !important;
        gap: 6px !important;
        position: relative !important;
        overflow: hidden !important;
        box-shadow: 0 4px 10px rgba(0,0,0,0.3) !important;
      }
      .pm-eslip-card::before {
        content: '' !important;
        position: absolute !important;
        top: 0 !important;
        left: 0 !important;
        right: 0 !important;
        height: 3px !important;
        background: linear-gradient(90deg, #0056b3, #00a86b) !important;
      }
      .pm-eslip-header {
        display: flex !important;
        align-items: center !important;
        justify-content: space-between !important;
        border-bottom: 1px dashed #23385d !important;
        padding-bottom: 5px !important;
      }
      .pm-promptpay-tag {
        font-size: 10px !important;
        font-weight: 700 !important;
        color: #38bdf8 !important;
        display: flex !important;
        align-items: center !important;
        gap: 3px !important;
      }
      .pm-eslip-status-tag {
        font-size: 9px !important;
        padding: 1px 5px !important;
        border-radius: 999px !important;
        font-weight: 600 !important;
        display: flex !important;
        align-items: center !important;
        gap: 2px !important;
      }
      .pm-eslip-status-tag.tag-paid {
        background: rgba(16, 185, 129, 0.2) !important;
        color: #34d399 !important;
        border: 1px solid rgba(16, 185, 129, 0.4) !important;
      }
      .pm-eslip-status-tag.tag-pending {
        background: rgba(245, 158, 11, 0.2) !important;
        color: #fbbf24 !important;
        border: 1px solid rgba(245, 158, 11, 0.4) !important;
      }

      .pm-eslip-amt-box {
        text-align: center !important;
        padding: 5px 0 !important;
        background: rgba(15, 23, 42, 0.5) !important;
        border-radius: 6px !important;
        border: 1px solid #1e293b !important;
      }
      .pm-eslip-amt-lbl {
        display: block !important;
        font-size: 9px !important;
        color: #94a3b8 !important;
      }
      .pm-eslip-amt-val {
        font-size: 18px !important;
        font-weight: 800 !important;
        color: #34d399 !important;
      }

      .pm-eslip-row {
        display: flex !important;
        justify-content: space-between !important;
        align-items: center !important;
        font-size: 10px !important;
        gap: 4px !important;
      }
      .pm-eslip-lbl {
        color: #94a3b8 !important;
        display: flex !important;
        align-items: center !important;
        gap: 3px !important;
        white-space: nowrap !important;
      }
      .pm-eslip-val {
        color: #f8fafc !important;
        text-align: right !important;
        white-space: nowrap !important;
      }
      .pm-eslip-code {
        font-family: monospace !important;
        font-size: 10px !important;
        background: #090e18 !important;
        padding: 1px 3px !important;
        border-radius: 3px !important;
        border: 1px solid #1e293b !important;
        color: #93c5fd !important;
      }

      /* Admin Upload Tool */
      .pm-upload-box {
        margin-top: 2px !important;
        background: #0a0f19 !important;
        border: 1px dashed #2a3b5c !important;
        border-radius: 6px !important;
        padding: 6px !important;
        display: flex !important;
        flex-direction: column !important;
        gap: 4px !important;
      }
      .pm-upload-lbl {
        font-size: 10px !important;
        color: #94a3b8 !important;
        display: flex !important;
        align-items: center !important;
        gap: 3px !important;
      }
      .pm-upload-inputs {
        display: flex !important;
        gap: 4px !important;
        align-items: center !important;
      }
      .pm-upload-file {
        flex: 1 !important;
        font-size: 10px !important;
        color: #94a3b8 !important;
      }

      /* Action Buttons */
      .pm-act-group {
        display: flex !important;
        flex-direction: column !important;
        gap: 6px !important;
      }
      .pm-act-btn {
        width: 100% !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 4px !important;
        padding: 7px 10px !important;
        border-radius: 6px !important;
        font-weight: 600 !important;
        font-size: 11px !important;
        cursor: pointer !important;
        transition: all .15s ease !important;
        border: none !important;
      }
      .pm-btn-approve {
        background: #059669 !important;
        color: #fff !important;
        border: 1px solid #10b981 !important;
      }
      .pm-btn-approve:hover {
        background: #10b981 !important;
      }
      .pm-btn-reject {
        background: #dc2626 !important;
        color: #fff !important;
        border: 1px solid #ef4444 !important;
      }
      .pm-btn-reject:hover {
        background: #ef4444 !important;
      }
      .pm-reject-box {
        display: flex !important;
        flex-direction: column !important;
        gap: 4px !important;
        background: #0d131f !important;
        padding: 6px !important;
        border-radius: 6px !important;
        border: 1px solid #3b2020 !important;
      }
      .pm-reject-input {
        background: #141c2b !important;
        border: 1px solid #4a2828 !important;
        border-radius: 4px !important;
        padding: 4px 6px !important;
        color: #f8fafc !important;
        font-size: 11px !important;
        outline: none !important;
      }
      .pm-note-form {
        display: flex !important;
        gap: 4px !important;
      }
      .pm-note-input {
        flex: 1 !important;
        background: #0d131f !important;
        border: 1px solid #1f2d45 !important;
        border-radius: 4px !important;
        padding: 4px 6px !important;
        color: #f8fafc !important;
        font-size: 11px !important;
        outline: none !important;
      }

      /* Modal */
      .pm-modal {
        display: none;
        position: fixed;
        inset: 0;
        z-index: 999999;
        background: rgba(0, 0, 0, 0.85);
        backdrop-filter: blur(4px);
        align-items: center;
        justify-content: center;
        padding: 1rem;
      }
      .pm-modal.is-active {
        display: flex !important;
      }
      .pm-modal-content {
        max-width: 800px;
        width: 100%;
        max-height: 90vh;
        background: #141c2b;
        border: 1px solid #1f2d45;
        border-radius: 10px;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        box-shadow: 0 20px 40px rgba(0,0,0,0.6);
      }
      .pm-modal-bar {
        padding: 8px 12px;
        background: #0d131f;
        border-bottom: 1px solid #1f2d45;
        display: flex;
        align-items: center;
        justify-content: space-between;
      }
      .pm-modal-title {
        font-size: 12px;
        font-weight: 700;
        color: #f8fafc;
      }
      .pm-modal-actions {
        display: flex;
        align-items: center;
        gap: 5px;
      }
      .pm-modal-close {
        background: #1e293b;
        border: 1px solid #334155;
        color: #f8fafc;
        width: 26px;
        height: 26px;
        border-radius: 5px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
      }
      .pm-modal-close:hover {
        background: #ef4444;
      }
      .pm-modal-body {
        padding: 10px;
        overflow: auto;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #090d15;
      }
      .pm-modal-body img {
        max-width: 100%;
        max-height: 75vh;
        object-fit: contain;
        border-radius: 5px;
      }

      /* ── STYLE 01: Stripe Pro Payments Table + Inline Slip & Mobile Cards ── */
      .pm-s01-wrap {
        width: 100% !important;
      }
      .pm-s01-tblwrap {
        width: 100% !important;
        overflow-x: auto !important;
        background: #0e1522 !important;
        border: 1px solid rgba(148,163,184,0.16) !important;
        border-radius: 18px !important;
        box-shadow: 0 20px 50px -26px rgba(0,0,0,0.55) !important;
      }
      table.pm-s01-tbl {
        width: 100% !important;
        border-collapse: collapse !important;
        font-size: 13px !important;
        min-width: 860px !important;
      }
      table.pm-s01-tbl thead th {
        text-align: left !important;
        padding: 13px 15px !important;
        background: #141e30 !important;
        color: #94a3b8 !important;
        font-size: 11.5px !important;
        font-weight: 800 !important;
        letter-spacing: 0.02em !important;
        border-bottom: 1px solid rgba(148,163,184,0.16) !important;
        white-space: nowrap !important;
      }
      table.pm-s01-tbl tbody tr.pm-s01-row {
        display: table-row !important;
        cursor: pointer !important;
        background: transparent !important;
        border: 0 !important;
        border-radius: 0 !important;
        transition: background .15s ease !important;
      }
      table.pm-s01-tbl tbody tr.pm-s01-row td {
        display: table-cell !important;
        padding: 12px 15px !important;
        border-bottom: 1px solid rgba(148,163,184,0.11) !important;
        vertical-align: middle !important;
        color: #f1f5f9 !important;
      }
      table.pm-s01-tbl tbody tr.pm-s01-row.status-pending td:first-child {
        box-shadow: inset 3px 0 0 #f59e0b !important;
      }
      table.pm-s01-tbl tbody tr.pm-s01-row.status-paid td:first-child {
        box-shadow: inset 3px 0 0 #22c55e !important;
      }
      table.pm-s01-tbl tbody tr.pm-s01-row.status-canceled td:first-child {
        box-shadow: inset 3px 0 0 #64748b !important;
      }
      table.pm-s01-tbl tbody tr.pm-s01-row:hover td {
        background: rgba(56,189,248,0.06) !important;
      }
      table.pm-s01-tbl tbody tr.pm-s01-row.is-open td {
        background: rgba(56,189,248,0.09) !important;
        border-bottom-color: transparent !important;
      }
      .pm-s01-sub {
        font-size: 11.5px !important;
        color: #94a3b8 !important;
        margin-top: 3px !important;
        white-space: nowrap !important;
      }
      .pm-s01-user a {
        color: #f8fafc !important;
        font-weight: 800 !important;
        text-decoration: none !important;
        font-size: 13px !important;
      }
      .pm-s01-user a:hover {
        color: #38bdf8 !important;
      }
      .pm-s01-slipcell {
        display: flex !important;
        align-items: center !important;
        gap: 10px !important;
        min-width: 210px !important;
      }
      .pm-s01-thumb {
        width: 40px !important;
        height: 48px !important;
        border-radius: 9px !important;
        overflow: hidden !important;
        flex-shrink: 0 !important;
        border: 1px solid rgba(148,163,184,0.28) !important;
        background: #141e30 !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        color: #64748b !important;
        font-size: 17px !important;
        position: relative !important;
        cursor: pointer !important;
      }
      .pm-s01-thumb img {
        width: 100% !important;
        height: 100% !important;
        object-fit: cover !important;
        display: block !important;
      }
      .pm-s01-thumb.has-img:hover {
        border-color: #38bdf8 !important;
        transform: scale(1.05) !important;
      }
      .pm-s01-method {
        display: inline-flex !important;
        align-items: center !important;
        gap: 4px !important;
        font-size: 11px !important;
        font-weight: 800 !important;
        padding: 2px 8px !important;
        border-radius: 6px !important;
        background: rgba(56,189,248,0.14) !important;
        color: #38bdf8 !important;
      }
      .pm-s01-note {
        font-size: 11.5px !important;
        color: #94a3b8 !important;
        margin-top: 3px !important;
        max-width: 220px !important;
        white-space: nowrap !important;
        overflow: hidden !important;
        text-overflow: ellipsis !important;
      }
      .pm-s01-amt {
        font-weight: 900 !important;
        font-size: 15px !important;
        color: #22c55e !important;
        font-variant-numeric: tabular-nums !important;
        white-space: nowrap !important;
      }
      .pm-s01-row.status-pending .pm-s01-amt {
        color: #fbbf24 !important;
      }
      .pm-s01-row.status-canceled .pm-s01-amt {
        color: #94a3b8 !important;
      }
      .pm-s01-acts {
        display: inline-flex !important;
        align-items: center !important;
        justify-content: flex-end !important;
        gap: 6px !important;
        flex-wrap: nowrap !important;
      }
      .pm-s01-btn-ok {
        display: inline-flex !important;
        align-items: center !important;
        gap: 4px !important;
        height: 32px !important;
        padding: 0 11px !important;
        border-radius: 9px !important;
        border: 0 !important;
        background: linear-gradient(135deg, #22c55e, #16a34a) !important;
        color: #ffffff !important;
        font-size: 12px !important;
        font-weight: 800 !important;
        cursor: pointer !important;
        white-space: nowrap !important;
      }
      .pm-s01-btn-ok:hover {
        filter: brightness(1.08) !important;
      }
      .pm-s01-ibtn {
        width: 32px !important;
        height: 32px !important;
        border-radius: 9px !important;
        border: 1px solid rgba(148,163,184,0.20) !important;
        background: #141e30 !important;
        color: #e2e8f0 !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        cursor: pointer !important;
        font-size: 15px !important;
        transition: all .15s ease !important;
      }
      .pm-s01-ibtn:hover {
        border-color: #38bdf8 !important;
        color: #38bdf8 !important;
      }
      .pm-s01-ibtn.is-ocr {
        color: #f59e0b !important;
        border-color: rgba(245,158,11,0.35) !important;
      }
      .pm-s01-ibtn.is-rej {
        color: #f43f5e !important;
        border-color: rgba(244,63,94,0.35) !important;
      }
      tr.pm-s01-row.is-open .pm-s01-ibtn.is-exp i {
        transform: rotate(180deg) !important;
      }
      tr.pm-s01-drawer-row {
        display: none !important;
      }
      tr.pm-s01-drawer-row.is-open {
        display: table-row !important;
      }
      tr.pm-s01-drawer-row td.pm-s01-drawer-cell {
        padding: 0 15px 16px !important;
        background: rgba(15,23,42,0.72) !important;
        border-bottom: 1px solid rgba(148,163,184,0.16) !important;
      }
      tr.pm-s01-drawer-row.is-open .pm-drawer {
        display: block !important;
        border-top: 1px dashed rgba(148,163,184,0.18) !important;
        padding-top: 14px !important;
      }

      @media (max-width: 860px) {
        .pm-s01-tblwrap {
          background: transparent !important;
          border: 0 !important;
          box-shadow: none !important;
          overflow: visible !important;
        }
        table.pm-s01-tbl,
        table.pm-s01-tbl tbody {
          display: block !important;
          width: 100% !important;
          min-width: 0 !important;
        }
        table.pm-s01-tbl thead {
          display: none !important;
        }
        table.pm-s01-tbl tbody tr.pm-s01-row {
          display: grid !important;
          grid-template-columns: 1fr auto !important;
          gap: 8px 12px !important;
          background: #0e1522 !important;
          border: 1px solid rgba(148,163,184,0.18) !important;
          border-radius: 16px !important;
          padding: 14px !important;
          margin-bottom: 10px !important;
        }
        table.pm-s01-tbl tbody tr.pm-s01-row.is-open {
          border-bottom-left-radius: 0 !important;
          border-bottom-right-radius: 0 !important;
          margin-bottom: 0 !important;
        }
        table.pm-s01-tbl tbody tr.pm-s01-row td {
          display: block !important;
          padding: 0 !important;
          border: 0 !important;
          background: transparent !important;
        }
        .pm-s01-c-id { grid-column: 1 / 2 !important; }
        .pm-s01-c-amt { grid-column: 2 / 3 !important; text-align: right !important; }
        .pm-s01-c-user,
        .pm-s01-c-slip,
        .pm-s01-c-st,
        .pm-s01-c-act {
          grid-column: 1 / -1 !important;
        }
        .pm-s01-note {
          max-width: 100% !important;
        }
        .pm-s01-acts {
          width: 100% !important;
          justify-content: flex-end !important;
          padding-top: 8px !important;
          border-top: 1px dashed rgba(148,163,184,0.14) !important;
        }
        .pm-s01-btn-ok {
          flex: 1 !important;
          justify-content: center !important;
          height: 36px !important;
        }
        .pm-s01-ibtn {
          width: 38px !important;
          height: 36px !important;
        }
        tr.pm-s01-drawer-row.is-open {
          display: block !important;
          margin-bottom: 10px !important;
        }
        tr.pm-s01-drawer-row td.pm-s01-drawer-cell {
          display: block !important;
          border-radius: 0 0 16px 16px !important;
          border: 1px solid rgba(148,163,184,0.18) !important;
          border-top: 0 !important;
          padding: 10px 12px 14px !important;
        }
      }
      .pm-live-pill {
        display: inline-flex !important;
        align-items: center !important;
        gap: 6px !important;
        padding: 4px 10px !important;
        border-radius: 999px !important;
        background: rgba(34,197,94,0.14) !important;
        border: 1px solid rgba(34,197,94,0.34) !important;
        color: #4ade80 !important;
        font-size: 11px !important;
        font-weight: 800 !important;
        cursor: pointer !important;
        white-space: nowrap !important;
      }
      .pm-live-pill.is-paused {
        background: rgba(148,163,184,0.14) !important;
        border-color: rgba(148,163,184,0.30) !important;
        color: #94a3b8 !important;
      }
      .pm-live-dot {
        width: 7px !important;
        height: 7px !important;
        border-radius: 50% !important;
        background: #22c55e !important;
        box-shadow: 0 0 8px #22c55e !important;
        animation: pmLivePulse 1.8s infinite !important;
      }
      .pm-live-pill.is-paused .pm-live-dot {
        background: #64748b !important;
        box-shadow: none !important;
        animation: none !important;
      }
      @keyframes pmLivePulse {
        0%, 100% { opacity: 1; transform: scale(1); }
        50% { opacity: 0.4; transform: scale(0.85); }
      }
      @keyframes pmNewFlash {
        0% { background: rgba(34,197,94,0.28) !important; }
        100% { background: transparent !important; }
      }
      tr.pm-s01-row.is-new-flash td {
        animation: pmNewFlash 2.2s ease-out !important;
      }
    </style>

    <div class="pm-desk-wrap">
      <!-- Flash Alert -->
      <?php if ($okMsg !== ''): ?>
        <div class="pm-alert-ok">
          <i class="ri-checkbox-circle-fill"></i>
          <span><?= $okMsg ?></span>
        </div>
      <?php endif; ?>
      <?php if ($errMsg !== ''): ?>
        <div class="pm-alert-err">
          <i class="ri-error-warning-fill"></i>
          <span><?= $errMsg ?></span>
        </div>
      <?php endif; ?>

      <!-- 4 KPI Summary Cards (Clean 4 cols on desktop, 2x2 on mobile) -->
      <div class="pm-kpi-grid">
        <a class="pm-kpi-card <?= $statusFilter === '' ? 'is-active' : '' ?>" href="/admin/payments">
          <div class="pm-kpi-info">
            <span class="pm-kpi-title">รายการทั้งหมด</span>
            <b class="pm-kpi-val"><?= number_format($counts['all']) ?></b>
            <small class="pm-kpi-sub">ยอดรวม ฿<?= number_format($sums['all'], 2) ?></small>
          </div>
          <div class="pm-kpi-icon"><i class="ri-wallet-3-line"></i></div>
        </a>

        <a class="pm-kpi-card kpi-pending <?= $statusFilter === 'pending' ? 'is-active' : '' ?> <?= $counts['pending'] > 0 ? 'is-pending-alert' : '' ?>" href="/admin/payments?status=pending">
          <div class="pm-kpi-info">
            <span class="pm-kpi-title">รอตรวจสอบยอด</span>
            <b class="pm-kpi-val"><?= number_format($counts['pending']) ?></b>
            <small class="pm-kpi-sub">รอยืนยัน ฿<?= number_format($sums['pending'], 2) ?></small>
          </div>
          <div class="pm-kpi-icon"><i class="ri-time-line"></i></div>
        </a>

        <a class="pm-kpi-card kpi-paid <?= $statusFilter === 'paid' ? 'is-active' : '' ?>" href="/admin/payments?status=paid">
          <div class="pm-kpi-info">
            <span class="pm-kpi-title">อนุมัติสำเร็จแล้ว</span>
            <b class="pm-kpi-val"><?= number_format($counts['paid']) ?></b>
            <small class="pm-kpi-sub">สำเร็จ ฿<?= number_format($sums['paid'], 2) ?></small>
          </div>
          <div class="pm-kpi-icon"><i class="ri-checkbox-circle-line"></i></div>
        </a>

        <a class="pm-kpi-card kpi-canceled <?= $statusFilter === 'canceled' ? 'is-active' : '' ?>" href="/admin/payments?status=canceled">
          <div class="pm-kpi-info">
            <span class="pm-kpi-title">ปฏิเสธ / ยกเลิก</span>
            <b class="pm-kpi-val"><?= number_format($counts['canceled']) ?></b>
            <small class="pm-kpi-sub">ยกเลิก ฿<?= number_format($sums['canceled'], 2) ?></small>
          </div>
          <div class="pm-kpi-icon"><i class="ri-close-circle-line"></i></div>
        </a>
      </div>

      <!-- Quick Toolbar & Matcher -->
      <div class="pm-toolbar">
        <div class="pm-toolbar-top">
          <!-- Status Tabs -->
          <div class="pm-tabs">
            <a href="/admin/payments" class="pm-tab-btn <?= $statusFilter === '' ? 'is-active' : '' ?>">
              ทั้งหมด <span class="pm-tab-badge"><?= $counts['all'] ?></span>
            </a>
            <a href="/admin/payments?status=pending" class="pm-tab-btn <?= $statusFilter === 'pending' ? 'is-active' : '' ?>">
              รอตรวจ <span class="pm-tab-badge"><?= $counts['pending'] ?></span>
            </a>
            <a href="/admin/payments?status=paid" class="pm-tab-btn <?= $statusFilter === 'paid' ? 'is-active' : '' ?>">
              อนุมัติแล้ว <span class="pm-tab-badge"><?= $counts['paid'] ?></span>
            </a>
            <a href="/admin/payments?status=canceled" class="pm-tab-btn <?= $statusFilter === 'canceled' ? 'is-active' : '' ?>">
              ปฏิเสธ <span class="pm-tab-badge"><?= $counts['canceled'] ?></span>
            </a>
          </div>

          <!-- Quick Actions -->
          <div class="pm-quick-actions">
            <form class="pm-match-form" method="post" action="/admin/payments/match">
              <input type="hidden" name="next" value="<?= htmlspecialchars($statusFilter) ?>">
              <i class="ri-focus-3-line" style="color:#60a5fa; margin-left:2px;"></i>
              <input class="pm-match-input" name="amount" inputmode="decimal" placeholder="จับคู่ยอด เช่น 14.16" required>
              <button type="submit" class="la-btn la-btn-mini la-btn-primary" style="padding:3px 7px; font-size:11px;"><i class="ri-link"></i> จับคู่ & อนุมัติ</button>
            </form>
            <button type="button" id="pmLiveToggle" class="pm-live-pill" onclick="togglePmRealtime()" title="อัปเดตข้อมูลเติมเงินอัตโนมัติทุก 8 วินาที (คลิกเพื่อพัก/เปิด)">
              <span class="pm-live-dot"></span>
              <span id="pmLiveLabel">เรียลไทม์ 8 วิ</span>
            </button>
            <button type="button" class="la-btn la-btn-mini la-btn-ghost" onclick="pmPollRealtime(true)" style="padding:3px 7px; font-size:11px;" title="ดึงข้อมูลล่าสุดทันที"><i class="ri-refresh-line"></i> รีเฟรช</button>
            <a href="/admin/settings/payments" class="la-btn la-btn-mini la-btn-ghost" style="padding:3px 7px; font-size:11px;"><i class="ri-settings-3-line"></i> ตั้งค่า</a>
            <a href="/addfunds" target="_blank" class="la-btn la-btn-mini la-btn-ghost" style="padding:3px 7px; font-size:11px;"><i class="ri-external-link-line"></i> หน้าลูกค้า</a>
          </div>
        </div>

        <!-- Live Search Bar -->
        <div class="pm-search-row">
          <div class="pm-search-box">
            <i class="ri-search-line"></i>
            <input type="text" id="pmLiveSearch" class="pm-search-input" placeholder="ค้นหาด่วน: #ID, ลูกค้า, ยอดเงิน, รหัสอ้างอิง..." value="<?= htmlspecialchars($searchQuery) ?>" oninput="onPmLiveSearch(this.value)">
          </div>
          <?php if (!empty($methodsList)): ?>
            <select class="pm-method-select" onchange="onPmMethodFilter(this.value)">
              <option value="">ทุกช่องทาง (<?= count($methodsList) ?>)</option>
              <?php foreach ($methodsList as $mItem): ?>
                <option value="<?= htmlspecialchars($mItem) ?>" <?= $methodFilter === $mItem ? 'selected' : '' ?>><?= htmlspecialchars($mItem) ?></option>
              <?php endforeach; ?>
            </select>
          <?php endif; ?>
        </div>
      </div>

      <!-- STYLE 01: Stripe Pro Payments Table -->
      <div class="pm-s01-wrap" id="pmCardsContainer">
        <?php if (empty($payments)): ?>
          <div style="background:#0e1522; border:1px solid rgba(148,163,184,0.16); border-radius:16px; padding:2.5rem 1.5rem; text-align:center; color:#94a3b8;">
            <i class="ri-inbox-line" style="font-size:2.2rem; color:#475569; display:block; margin-bottom:0.5rem;"></i>
            <h3 style="color:#f8fafc; font-size:1rem; margin-bottom:0.2rem;">ไม่พบรายการเติมเงิน</h3>
            <p style="font-size:0.8rem;">ยังไม่มีรายการที่ตรงกับเงื่อนไขการค้นหาหรือตัวกรองในขณะนี้</p>
          </div>
        <?php else: ?>
        <div class="pm-s01-tblwrap">
          <table class="pm-s01-tbl">
            <thead>
              <tr>
                <th>#ID / เวลา</th>
                <th>ลูกค้า / Ref</th>
                <th>สลิป &amp; ช่องทาง</th>
                <th>ยอดโอน</th>
                <th>สถานะ</th>
                <th style="text-align:right;">จัดการ 1 คลิก</th>
              </tr>
            </thead>
            <tbody>
        <?php foreach ($payments as $p): ?>
          <?php
            $pid = (int)$p['id'];
            $st = $p['status'] ?: 'pending';
            $amt = floatval($p['amount'] ?? 0);
            $cl = trim((string)($p['client'] ?? ''));
            $cData = $clientsMap[$cl] ?? [];
            $cBal = isset($cData['balance']) ? floatval($cData['balance']) : null;
            $cEmail = trim((string)($cData['email'] ?? ''));
            $m = trim((string)($p['method'] ?? 'PromptPay'));
            $slip = trim((string)($p['slip'] ?? ''));
            $transRef = trim((string)($p['trans_ref'] ?? ''));
            $refCode = trim((string)($p['ref_code'] ?? ''));
            $note = trim((string)($p['note'] ?? ''));
            $createdAt = trim((string)($p['created_at'] ?? ''));

            // Check physical file existence
            $hasPhysicalSlip = false;
            $docRoot = $_SERVER['DOCUMENT_ROOT'] ?? '';
            if ($slip !== '') {
                $cleanPath = ltrim($slip, '/');
                if ($docRoot !== '' && is_file($docRoot . '/' . $cleanPath)) {
                    $hasPhysicalSlip = true;
                } elseif (is_file(__DIR__ . '/' . $cleanPath)) {
                    $hasPhysicalSlip = true;
                } elseif (is_file(__DIR__ . '/../' . $cleanPath)) {
                    $hasPhysicalSlip = true;
                } elseif (is_file(dirname(__DIR__, 2) . '/' . $cleanPath)) {
                    $hasPhysicalSlip = true;
                }
            }
            // Auto-discover slip file by PID if exact path not matched
            if (!$hasPhysicalSlip && $pid > 0) {
                $searchDirs = [
                    ($docRoot !== '' ? $docRoot : __DIR__) . '/static/uploads/slips',
                    __DIR__ . '/static/uploads/slips',
                    __DIR__ . '/../static/uploads/slips',
                    dirname(__DIR__, 2) . '/py-app/static/uploads/slips',
                ];
                foreach ($searchDirs as $sDir) {
                    if (is_dir($sDir)) {
                        $matches = glob($sDir . '/p' . $pid . '_*.*');
                        if (empty($matches)) {
                            $matches = glob($sDir . '/p' . $pid . '.*');
                        }
                        if (!empty($matches)) {
                            $hasPhysicalSlip = true;
                            $slip = '/static/uploads/slips/' . basename($matches[0]);
                            break;
                        }
                    }
                }
            }
            $summaryNote = $note !== '' ? $note : ($transRef !== '' ? ('Ref: ' . $transRef) : ($hasPhysicalSlip ? 'แนบภาพสลิปแล้ว (คลิกซูม)' : 'รอแนบสลิป'));
          ?>
          <tr class="pm-s01-row status-<?= $st ?>"
              id="pmCard-<?= $pid ?>"
              data-pid="<?= $pid ?>"
              data-status="<?= $st ?>"
              data-client="<?= htmlspecialchars(mb_strtolower($cl)) ?>"
              data-method="<?= htmlspecialchars(mb_strtolower($m)) ?>"
              data-search="<?= htmlspecialchars(mb_strtolower($pid . ' ' . $cl . ' ' . $amt . ' ' . $m . ' ' . $refCode . ' ' . $transRef . ' ' . $note)) ?>"
              onclick="togglePmDrawer(<?= $pid ?>)">

            <!-- Col 1: #ID / Time -->
            <td class="pm-s01-c-id">
              <span class="pm-id-badge">#<?= $pid ?></span>
              <div class="pm-s01-sub"><?= htmlspecialchars($createdAt) ?></div>
            </td>

            <!-- Col 2: Client / Ref -->
            <td class="pm-s01-c-user">
              <div class="pm-s01-user">
                <a href="/admin/clients?q=<?= urlencode($cl) ?>" onclick="event.stopPropagation()">@<?= htmlspecialchars($cl) ?></a>
                <?php if ($cBal !== null): ?>
                  <span class="pm-bal-tag" style="margin-left:4px;">฿<?= number_format($cBal, 2) ?></span>
                <?php endif; ?>
              </div>
              <div class="pm-s01-sub"><?= htmlspecialchars($refCode ?: ('LA' . $pid)) ?></div>
            </td>

            <!-- Col 3: Slip Thumb & Channel -->
            <td class="pm-s01-c-slip">
              <div class="pm-s01-slipcell">
                <?php if ($hasPhysicalSlip): ?>
                  <div class="pm-s01-thumb has-img" onclick="event.stopPropagation(); openPmLighbox('<?= htmlspecialchars($slip) ?>', <?= $pid ?>, '<?= htmlspecialchars($cl) ?>', '<?= number_format($amt,2) ?>')" title="คลิกดูภาพสลิปขนาดใหญ่">
                    <img src="<?= htmlspecialchars($slip) ?>" alt="สลิป #<?= $pid ?>" loading="lazy">
                  </div>
                <?php else: ?>
                  <div class="pm-s01-thumb" title="ยังไม่มีภาพสลิป"><i class="<?= $transRef !== '' ? 'ri-file-shield-2-line' : 'ri-attachment-line' ?>"></i></div>
                <?php endif; ?>
                <div style="min-width:0;">
                  <span class="pm-s01-method"><i class="ri-qr-code-line"></i> <?= htmlspecialchars($m) ?></span>
                  <div class="pm-s01-note" title="<?= htmlspecialchars($summaryNote) ?>"><?= htmlspecialchars($summaryNote) ?></div>
                </div>
              </div>
            </td>

            <!-- Col 4: Amount -->
            <td class="pm-s01-c-amt">
              <div class="pm-s01-amt">฿<?= number_format($amt, 2) ?></div>
            </td>

            <!-- Col 5: Status -->
            <td class="pm-s01-c-st">
              <?php if ($st === 'pending'): ?>
                <span class="pm-status-pill pm-st-pending"><i class="ri-time-line"></i> รอตรวจ</span>
              <?php elseif ($st === 'paid'): ?>
                <span class="pm-status-pill pm-st-paid"><i class="ri-checkbox-circle-fill"></i> อนุมัติแล้ว</span>
              <?php else: ?>
                <span class="pm-status-pill pm-st-canceled"><i class="ri-close-circle-fill"></i> ปฏิเสธ</span>
              <?php endif; ?>
            </td>

            <!-- Col 6: 1-Click Actions -->
            <td class="pm-s01-c-act" style="text-align:right;" onclick="event.stopPropagation()">
              <div class="pm-s01-acts">
                <?php if ($st === 'pending'): ?>
                  <form method="post" action="/admin/payments/<?= $pid ?>/approve" style="display:inline;" onsubmit="return confirm('ยืนยันอนุมัติและเติมเงิน ฿<?= number_format($amt,2) ?> เข้ากระเป๋า @<?= htmlspecialchars($cl) ?> ?')">
                    <input type="hidden" name="next" value="<?= htmlspecialchars($statusFilter) ?>">
                    <button type="submit" class="pm-s01-btn-ok" title="อนุมัติและเติมเครดิตทันที"><i class="ri-check-line"></i> อนุมัติ</button>
                  </form>
                  <form method="post" action="/admin/payments/<?= $pid ?>/recheck" style="display:inline;">
                    <input type="hidden" name="next" value="<?= htmlspecialchars($statusFilter) ?>">
                    <button type="submit" class="pm-s01-ibtn is-ocr" title="ตรวจสลิป OCR ใหม่"><i class="ri-refresh-line"></i></button>
                  </form>
                  <form method="post" action="/admin/payments/<?= $pid ?>/reject" style="display:inline;" onsubmit="return confirm('ยืนยันปฏิเสธรายการเติมเงิน #<?= $pid ?> ?')">
                    <input type="hidden" name="next" value="<?= htmlspecialchars($statusFilter) ?>">
                    <button type="submit" class="pm-s01-ibtn is-rej" title="ปฏิเสธรายการ"><i class="ri-close-line"></i></button>
                  </form>
                <?php elseif ($hasPhysicalSlip): ?>
                  <button type="button" class="pm-s01-ibtn" onclick="openPmLighbox('<?= htmlspecialchars($slip) ?>', <?= $pid ?>, '<?= htmlspecialchars($cl) ?>', '<?= number_format($amt,2) ?>')" title="ดูภาพสลิป"><i class="ri-zoom-in-line"></i></button>
                <?php endif; ?>
                <button type="button" class="pm-s01-ibtn is-exp" onclick="togglePmDrawer(<?= $pid ?>)" title="ดูรายละเอียดและเครื่องมือเพิ่มเติม"><i class="ri-arrow-down-s-line"></i></button>
              </div>
            </td>
          </tr>

          <!-- Expandable 3-Box Inspection Drawer Row -->
          <tr class="pm-s01-drawer-row" id="pmDrawerRow-<?= $pid ?>">
            <td colspan="6" class="pm-s01-drawer-cell">
            <div class="pm-drawer">
              <div class="pm-drawer-grid">

                <!-- Box 1: Payment Info -->
                <div class="pm-box">
                  <div class="pm-box-title">
                    <i class="ri-file-list-3-line"></i>
                    <span>ข้อมูลการเติมเงิน (#<?= $pid ?>)</span>
                  </div>
                  <div class="pm-kv-list">
                    <div class="pm-kv-row">
                      <span class="pm-kv-lbl">รหัสรายการ:</span>
                      <span class="pm-kv-val">#<?= $pid ?></span>
                    </div>
                    <div class="pm-kv-row">
                      <span class="pm-kv-lbl">ชื่อลูกค้า:</span>
                      <span class="pm-kv-val">
                        <a href="/admin/clients?q=<?= urlencode($cl) ?>" style="color:#60a5fa; text-decoration:none;"><b><?= htmlspecialchars($cl) ?></b></a>
                        <?php if ($cEmail !== ''): ?>
                          <div style="font-size:10px; color:#64748b;"><?= htmlspecialchars($cEmail) ?></div>
                        <?php endif; ?>
                      </span>
                    </div>
                    <div class="pm-kv-row">
                      <span class="pm-kv-lbl">ยอดกระเป๋าปัจจุบัน:</span>
                      <span class="pm-kv-val" style="color:#34d399; font-weight:700;">฿<?= $cBal !== null ? number_format($cBal, 2) : '-' ?></span>
                    </div>
                    <div class="pm-kv-row">
                      <span class="pm-kv-lbl">ยอดที่ต้องโอน:</span>
                      <span class="pm-kv-val" style="color:#fbbf24; font-size:13px; font-weight:800;">฿<?= number_format($amt, 2) ?></span>
                    </div>
                    <div class="pm-kv-row">
                      <span class="pm-kv-lbl">ช่องทางชำระเงิน:</span>
                      <span class="pm-kv-val"><?= htmlspecialchars($m) ?></span>
                    </div>
                    <div class="pm-kv-row">
                      <span class="pm-kv-lbl">รหัสอ้างอิง (Ref):</span>
                      <span class="pm-kv-val"><code><?= htmlspecialchars($refCode ?: '-') ?></code></span>
                    </div>
                    <?php if ($transRef !== ''): ?>
                      <div class="pm-kv-row">
                        <span class="pm-kv-lbl">Bank Trans Ref:</span>
                        <span class="pm-kv-val"><code style="color:#fbbf24; border-color:#78350f;"><?= htmlspecialchars($transRef) ?></code></span>
                      </div>
                    <?php endif; ?>
                    <div class="pm-kv-row">
                      <span class="pm-kv-lbl">วันที่/เวลา:</span>
                      <span class="pm-kv-val"><?= htmlspecialchars($createdAt) ?></span>
                    </div>
                    <div class="pm-kv-row">
                      <span class="pm-kv-lbl">สถานะ:</span>
                      <span class="pm-kv-val">
                        <?php if ($st === 'pending'): ?>
                          <span style="color:#fbbf24; font-weight:700;">รอตรวจสอบยอด</span>
                        <?php elseif ($st === 'paid'): ?>
                          <span style="color:#34d399; font-weight:700;">อนุมัติเข้ากระเป๋าแล้ว</span>
                        <?php else: ?>
                          <span style="color:#94a3b8; font-weight:700;">ปฏิเสธรายการ</span>
                        <?php endif; ?>
                      </span>
                    </div>
                    <?php if ($note !== ''): ?>
                      <div class="pm-kv-row" style="align-items:flex-start; margin-top:3px; padding-top:3px; border-top:1px dashed #1f2d45;">
                        <span class="pm-kv-lbl">บันทึก:</span>
                        <span class="pm-kv-val" style="color:#cbd5e1;"><?= nl2br(htmlspecialchars($note)) ?></span>
                      </div>
                    <?php endif; ?>
                  </div>
                </div>

                <!-- Box 2: Payment Slip Inspector -->
                <div class="pm-box">
                  <div class="pm-box-title">
                    <i class="ri-shield-check-line"></i>
                    <span>หลักฐานสลิปโอนเงิน</span>
                  </div>

                  <?php if ($hasPhysicalSlip): ?>
                    <!-- Real Attached Slip Image -->
                    <div class="pm-slip-photo-wrap" onclick="openPmLighbox('<?= htmlspecialchars($slip) ?>', <?= $pid ?>, '<?= htmlspecialchars($cl) ?>', '<?= number_format($amt,2) ?>')">
                      <img src="<?= htmlspecialchars($slip) ?>" alt="สลิปโอนเงิน #<?= $pid ?>" class="pm-slip-thumb" loading="lazy">
                      <div class="pm-slip-zoom-hint"><i class="ri-zoom-in-line"></i> คลิกซูมดูรูปใหญ่</div>
                    </div>
                    <div class="pm-slip-actions">
                      <a href="<?= htmlspecialchars($slip) ?>" target="_blank" class="la-btn la-btn-mini la-btn-ghost" style="padding:3px 7px; font-size:11px;"><i class="ri-external-link-line"></i> เปิดภาพเต็ม</a>
                      <a href="<?= htmlspecialchars($slip) ?>" download="slip-<?= $pid ?>.jpg" class="la-btn la-btn-mini la-btn-ghost" style="padding:3px 7px; font-size:11px;"><i class="ri-download-2-line"></i> ดาวน์โหลด</a>
                    </div>
                  <?php else: ?>
                    <!-- Thai PromptPay Digital E-Slip Card -->
                    <div class="pm-eslip-card">
                      <div class="pm-eslip-header">
                        <span class="pm-promptpay-tag"><i class="ri-qr-code-line"></i> PromptPay</span>
                        <span class="pm-eslip-status-tag <?= $st === 'paid' ? 'tag-paid' : 'tag-pending' ?>">
                          <i class="<?= $st === 'paid' ? 'ri-checkbox-circle-fill' : 'ri-time-line' ?>"></i>
                          <?= $st === 'paid' ? 'ชำระเงินสำเร็จ' : 'รอตรวจสอบยอด' ?>
                        </span>
                      </div>
                      <div class="pm-eslip-amt-box">
                        <span class="pm-eslip-amt-lbl">จำนวนเงินที่โอน</span>
                        <span class="pm-eslip-amt-val">฿<?= number_format($amt, 2) ?></span>
                      </div>
                      <div class="pm-eslip-row">
                        <span class="pm-eslip-lbl"><i class="ri-user-line"></i> ลูกค้า:</span>
                        <span class="pm-eslip-val"><b><?= htmlspecialchars($cl) ?></b></span>
                      </div>
                      <div class="pm-eslip-row">
                        <span class="pm-eslip-lbl"><i class="ri-bank-card-line"></i> ช่องทาง:</span>
                        <span class="pm-eslip-val"><?= htmlspecialchars($m ?: 'PromptPay') ?></span>
                      </div>
                      <div class="pm-eslip-row">
                        <span class="pm-eslip-lbl"><i class="ri-hashtag"></i> รหัสอ้างอิง:</span>
                        <span class="pm-eslip-val"><code class="pm-eslip-code"><?= htmlspecialchars($refCode ?: 'LA' . $pid) ?></code></span>
                      </div>
                      <?php if ($transRef !== ''): ?>
                        <div class="pm-eslip-row">
                          <span class="pm-eslip-lbl"><i class="ri-barcode-line"></i> Bank Trans Ref:</span>
                          <span class="pm-eslip-val"><code class="pm-eslip-code" style="color:#fbbf24; border-color:#78350f;"><?= htmlspecialchars($transRef) ?></code></span>
                        </div>
                      <?php endif; ?>
                      <div class="pm-eslip-row">
                        <span class="pm-eslip-lbl"><i class="ri-time-line"></i> เวลาทำรายการ:</span>
                        <span class="pm-eslip-val"><?= htmlspecialchars($createdAt) ?></span>
                      </div>
                    </div>
                  <?php endif; ?>

                  <!-- Admin Attach/Replace Slip Upload Form -->
                  <form class="pm-upload-box" method="post" action="/admin/payments/<?= $pid ?>/upload-slip" enctype="multipart/form-data">
                    <input type="hidden" name="next" value="<?= htmlspecialchars($statusFilter) ?>">
                    <div class="pm-upload-lbl">
                      <i class="ri-upload-cloud-line"></i>
                      <span><?= $hasPhysicalSlip ? 'เปลี่ยนรูปสลิป / อัปโหลดทับ:' : 'แนบรูปสลิปหลักฐานโอนเงิน:' ?></span>
                    </div>
                    <div class="pm-upload-inputs">
                      <input type="file" name="slip_file" accept="image/*" required class="pm-upload-file">
                      <button type="submit" class="la-btn la-btn-mini la-btn-primary" style="padding:3px 7px; font-size:10px;"><i class="ri-save-line"></i> บันทึก</button>
                    </div>
                  </form>
                </div>

                <!-- Box 3: Management Actions -->
                <div class="pm-box">
                  <div class="pm-box-title">
                    <i class="ri-tools-line"></i>
                    <span>เครื่องมือจัดการ & แอ็กชัน</span>
                  </div>

                  <div class="pm-act-group">
                    <?php if ($st === 'pending'): ?>
                      <!-- 1. Approve & Credit Button -->
                      <form method="post" action="/admin/payments/<?= $pid ?>/approve" onsubmit="return confirm('ยืนยันอนุมัติและเติมเงิน ฿<?= number_format($amt,2) ?> เข้ากระเป๋าคุณ <?= htmlspecialchars($cl) ?> ?')">
                        <input type="hidden" name="next" value="<?= htmlspecialchars($statusFilter) ?>">
                        <button type="submit" class="pm-act-btn pm-btn-approve">
                          <i class="ri-checkbox-circle-fill"></i> อนุมัติ & เติมเครดิตทันที
                        </button>
                      </form>

                      <!-- 2. Recheck Slip QR/Satang -->
                      <form method="post" action="/admin/payments/<?= $pid ?>/recheck">
                        <input type="hidden" name="next" value="<?= htmlspecialchars($statusFilter) ?>">
                        <button type="submit" class="la-btn la-btn-ghost pm-act-btn" style="border-color:#334155;">
                          <i class="ri-refresh-line"></i> ตรวจสลิปซ้ำ (Recheck)
                        </button>
                      </form>

                      <!-- 3. Unlock Slip Hash Duplicate -->
                      <form method="post" action="/admin/payments/<?= $pid ?>/unlock-slip" onsubmit="return confirm('ปลดล็อกประวัติสลิป #<?= $pid ?> เพื่อให้สามารถตรวจซ้ำได้?')">
                        <input type="hidden" name="next" value="<?= htmlspecialchars($statusFilter) ?>">
                        <button type="submit" class="la-btn la-btn-ghost pm-act-btn" style="border-color:#334155;">
                          <i class="ri-lock-unlock-line"></i> ปลดล็อกสลิปซ้ำ (Unlock)
                        </button>
                      </form>

                      <!-- 4. Reject Payment Form -->
                      <form class="pm-reject-box" method="post" action="/admin/payments/<?= $pid ?>/reject" onsubmit="return confirm('ยืนยันปฏิเสธรายการเติมเงิน #<?= $pid ?> ?')">
                        <input type="hidden" name="next" value="<?= htmlspecialchars($statusFilter) ?>">
                        <div style="font-size:10px; color:#f87171; font-weight:600;"><i class="ri-close-circle-line"></i> ปฏิเสธรายการ:</div>
                        <input type="text" class="pm-reject-input" name="note" placeholder="เหตุผล (เช่น สลิปปลอม, ยอดไม่เข้า)" value="<?= htmlspecialchars($note) ?>">
                        <button type="submit" class="pm-act-btn pm-btn-reject" style="padding:5px 8px;">
                          <i class="ri-close-line"></i> ยืนยันปฏิเสธ
                        </button>
                      </form>
                    <?php else: ?>
                      <!-- Already Paid or Canceled -->
                      <div style="background:#0d131f; padding:6px; border-radius:6px; border:1px solid #1f2d45; text-align:center;">
                        <span style="font-size:11px; font-weight:600; color:<?= $st === 'paid' ? '#34d399' : '#94a3b8' ?>;">
                          <i class="<?= $st === 'paid' ? 'ri-checkbox-circle-fill' : 'ri-close-circle-fill' ?>"></i>
                          รายการนี้<?= $st === 'paid' ? 'อนุมัติเรียบร้อยแล้ว' : 'ถูกปฏิเสธแล้ว' ?>
                        </span>
                      </div>
                    <?php endif; ?>

                    <!-- Internal Note Form -->
                    <form class="pm-note-form" method="post" action="/admin/payments/<?= $pid ?>/note">
                      <input type="hidden" name="next" value="<?= htmlspecialchars($statusFilter) ?>">
                      <input type="text" class="pm-note-input" name="note" placeholder="บันทึกข้อความภายใน..." value="<?= htmlspecialchars($note) ?>">
                      <button type="submit" class="la-btn la-btn-mini la-btn-ghost" style="padding:3px 7px; font-size:10px;"><i class="ri-save-line"></i> โน้ต</button>
                    </form>
                  </div>
                </div>

              </div>
            </div>
            </td>
          </tr>
        <?php endforeach; ?>
            </tbody>
          </table>
        </div>
        <?php endif; ?>
      </div>
    </div>

    <!-- Interactive Slip Lightbox Modal -->
    <div id="pmLightboxModal" class="pm-modal" onclick="closePmLighbox(event)">
      <div class="pm-modal-content" onclick="event.stopPropagation()">
        <div class="pm-modal-bar">
          <div>
            <div id="pmModalTitle" class="pm-modal-title">หลักฐานสลิปโอนเงิน</div>
            <div id="pmModalSub" style="font-size:10px; color:#94a3b8;"></div>
          </div>
          <div class="pm-modal-actions">
            <a id="pmModalOpenLink" href="#" target="_blank" class="la-btn la-btn-mini la-btn-ghost" style="padding:3px 7px; font-size:11px;"><i class="ri-external-link-line"></i> ภาพเต็ม</a>
            <a id="pmModalDlLink" href="#" download class="la-btn la-btn-mini la-btn-ghost" style="padding:3px 7px; font-size:11px;"><i class="ri-download-2-line"></i> ดาวน์โหลด</a>
            <button type="button" class="pm-modal-close" onclick="closePmLighbox()"><i class="ri-close-line"></i></button>
          </div>
        </div>
        <div class="pm-modal-body">
          <img id="pmModalImg" src="" alt="ภาพสลิป">
        </div>
      </div>
    </div>

    <script>
    function togglePmDrawer(pid) {
      var row = document.getElementById('pmCard-' + pid);
      var dr = document.getElementById('pmDrawerRow-' + pid);
      if (row) row.classList.toggle('is-open');
      if (dr) dr.classList.toggle('is-open');
    }

    function openPmLighbox(url, pid, client, amount) {
      var modal = document.getElementById('pmLightboxModal');
      var img = document.getElementById('pmModalImg');
      var title = document.getElementById('pmModalTitle');
      var sub = document.getElementById('pmModalSub');
      var openLink = document.getElementById('pmModalOpenLink');
      var dlLink = document.getElementById('pmModalDlLink');

      if (!modal || !img) return;

      img.src = url;
      title.innerText = 'หลักฐานสลิปโอนเงิน #' + pid;
      if (sub && client && amount) {
        sub.innerText = 'ลูกค้า: ' + client + ' · ยอดโอน: ฿' + amount + ' บาท';
      }
      if (openLink) openLink.href = url;
      if (dlLink) {
        dlLink.href = url;
        dlLink.setAttribute('download', 'slip-' + pid + '.jpg');
      }

      modal.classList.add('is-active');
      document.body.style.overflow = 'hidden';
    }

    function closePmLighbox(event) {
      if (event && event.target && event.target.closest('.pm-modal-content')) {
        return;
      }
      var modal = document.getElementById('pmLightboxModal');
      if (modal) {
        modal.classList.remove('is-active');
        document.body.style.overflow = '';
      }
    }

    document.addEventListener('keydown', function(e) {
      if (e.key === 'Escape') {
        closePmLighbox();
      }
    });

    function onPmLiveSearch(query) {
      var q = (query || '').toLowerCase().trim();
      var rows = document.querySelectorAll('.pm-s01-row');
      rows.forEach(function(row) {
        var pid = row.getAttribute('data-pid');
        var dr = pid ? document.getElementById('pmDrawerRow-' + pid) : null;
        var sData = row.getAttribute('data-search') || '';
        var show = (!q || sData.indexOf(q) !== -1);
        row.style.display = show ? '' : 'none';
        if (dr && !show) {
          row.classList.remove('is-open');
          dr.classList.remove('is-open');
        }
      });
    }

    function onPmMethodFilter(method) {
      var m = (method || '').toLowerCase().trim();
      var rows = document.querySelectorAll('.pm-s01-row');
      rows.forEach(function(row) {
        var pid = row.getAttribute('data-pid');
        var dr = pid ? document.getElementById('pmDrawerRow-' + pid) : null;
        var cMethod = (row.getAttribute('data-method') || '').toLowerCase().trim();
        var show = (!m || cMethod === m);
        row.style.display = show ? '' : 'none';
        if (dr && !show) {
          row.classList.remove('is-open');
          dr.classList.remove('is-open');
        }
      });
    }

    // ── Zero-Flicker Real-Time Auto-Polling (Every 8 Seconds) ──
    var pmRtEnabled = true;
    var pmRtBusy = false;
    var pmKnownIds = {};
    document.querySelectorAll('.pm-s01-row').forEach(function(r) {
      var id = r.getAttribute('data-pid');
      if (id) pmKnownIds[id] = true;
    });

    function togglePmRealtime() {
      pmRtEnabled = !pmRtEnabled;
      var btn = document.getElementById('pmLiveToggle');
      var lbl = document.getElementById('pmLiveLabel');
      if (btn) btn.classList.toggle('is-paused', !pmRtEnabled);
      if (lbl) lbl.textContent = pmRtEnabled ? 'เรียลไทม์ 8 วิ' : 'พักชั่วคราว';
    }

    function pmIsUserInteracting() {
      var modal = document.getElementById('pmLightboxModal');
      if (modal && modal.classList.contains('is-active')) return true;
      var ae = document.activeElement;
      if (ae && (ae.tagName === 'INPUT' || ae.tagName === 'TEXTAREA' || ae.tagName === 'SELECT')) {
        if (ae.id !== 'pmLiveSearch') return true;
      }
      return false;
    }

    function pmPollRealtime(manual) {
      if (pmRtBusy) return;
      if (!manual && (!pmRtEnabled || document.hidden || pmIsUserInteracting())) return;
      pmRtBusy = true;
      var lbl = document.getElementById('pmLiveLabel');
      if (manual && lbl) lbl.textContent = 'กำลังอัปเดต...';

      var sep = window.location.search ? '&' : '?';
      fetch(window.location.pathname + window.location.search + sep + '_rt=' + Date.now(), {
        cache: 'no-store',
        credentials: 'same-origin',
        headers: { 'X-Requested-With': 'LA-Realtime-Poll' }
      })
      .then(function(r) { return r.ok ? r.text() : ''; })
      .then(function(html) {
        if (!html || html.indexOf('pmCardsContainer') === -1) return;
        var doc = new DOMParser().parseFromString(html, 'text/html');

        // Remember open drawers before DOM swap
        var openIds = {};
        document.querySelectorAll('.pm-s01-row.is-open').forEach(function(r) {
          var id = r.getAttribute('data-pid');
          if (id) openIds[id] = true;
        });

        var newKpi = doc.querySelector('.pm-kpi-grid');
        var curKpi = document.querySelector('.pm-kpi-grid');
        if (newKpi && curKpi) curKpi.innerHTML = newKpi.innerHTML;

        var newTabs = doc.querySelector('.pm-tabs');
        var curTabs = document.querySelector('.pm-tabs');
        if (newTabs && curTabs) curTabs.innerHTML = newTabs.innerHTML;

        var newWrap = doc.getElementById('pmCardsContainer');
        var curWrap = document.getElementById('pmCardsContainer');
        if (newWrap && curWrap) {
          curWrap.innerHTML = newWrap.innerHTML;
          curWrap.querySelectorAll('.pm-s01-row').forEach(function(r) {
            var id = r.getAttribute('data-pid');
            if (!id) return;
            if (openIds[id]) {
              r.classList.add('is-open');
              var dr = document.getElementById('pmDrawerRow-' + id);
              if (dr) dr.classList.add('is-open');
            }
            if (!pmKnownIds[id]) {
              pmKnownIds[id] = true;
              r.classList.add('is-new-flash');
            }
          });
          var sInp = document.getElementById('pmLiveSearch');
          if (sInp && sInp.value.trim()) onPmLiveSearch(sInp.value);
          var mSel = document.querySelector('.pm-method-select');
          if (mSel && mSel.value) onPmMethodFilter(mSel.value);
        }

        if (lbl && pmRtEnabled) {
          var d = new Date();
          var ts = String(d.getHours()).padStart(2,'0') + ':' + String(d.getMinutes()).padStart(2,'0') + ':' + String(d.getSeconds()).padStart(2,'0');
          lbl.textContent = 'สด ' + ts;
        }
      })
      .catch(function() {})
      .finally(function() {
        pmRtBusy = false;
        if (manual && lbl && !pmRtEnabled) lbl.textContent = 'พักชั่วคราว';
      });
    }

    setInterval(function() { pmPollRealtime(false); }, 8000);
    </script>
    <?php
    $newContent = ob_get_clean();

    $html = substr($html, 0, $mStart) . '<main class="dash-content">' . $newContent . '</main>' . substr($html, $mEnd + strlen('</main>'));
    return $html;
}
