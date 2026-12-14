<?php
declare(strict_types=1);

/**
 * STYLE 01: Stripe Pro Clients Data Table for /admin/clients
 * - Reads live client records, wallet balances, order counts, and VIP top-up sums directly from Visperhost SQLite.
 * - Live search + Sort (ล่าสุด, เครดิตสูงสุด, VIP เติมสูงสุด).
 * - 1-Click links to /admin/orders?q=user and /admin/payments?q=user + expandable drawer with
 *   Balance adjust (+/-), Status toggle, Password reset, and API key reset forms.
 * - 100% Mobile Card responsive (<= 860px).
 */
function la_patch_admin_clients(string $html): string {
    $mStart = strpos($html, '<main class="dash-content">');
    if ($mStart === false) return $html;
    $mEnd = strpos($html, '</main>', $mStart);
    if ($mEnd === false) return $html;

    $dbFile = is_file(__DIR__ . '/.la-db-restore-latest.db')
        ? __DIR__ . '/.la-db-restore-latest.db'
        : __DIR__ . '/.la-db-restore-d1qyg5az73cs4unx8jl9trbw.db';
    if (!is_file($dbFile) || !class_exists('SQLite3')) {
        return $html;
    }

    $okMsg = !empty($_GET['ok']) ? htmlspecialchars(urldecode((string)$_GET['ok']), ENT_QUOTES, 'UTF-8') : '';
    $errMsg = !empty($_GET['err']) ? htmlspecialchars(urldecode((string)$_GET['err']), ENT_QUOTES, 'UTF-8') : '';
    $qInit = trim((string)($_GET['q'] ?? ''));
    $sortMode = trim((string)($_GET['sort'] ?? ''));

    $clients = [];
    $totalBal = 0.0;
    $activeCount = 0;
    $vipCount = 0;
    $totalTopup = 0.0;

    try {
        $db = new SQLite3($dbFile, SQLITE3_OPEN_READONLY);
        $db->busyTimeout(3000);

        $ordMap = [];
        $r1 = @$db->query("SELECT LOWER(client) u, COUNT(*) cnt, COALESCE(SUM(charge),0) spent FROM orders GROUP BY LOWER(client)");
        if ($r1) {
            while ($x = $r1->fetchArray(SQLITE3_ASSOC)) {
                $ordMap[(string)$x['u']] = ['cnt' => (int)$x['cnt'], 'spent' => (float)$x['spent']];
            }
        }
        $paidMap = [];
        $r2 = @$db->query("SELECT LOWER(client) u, COALESCE(SUM(amount),0) paid FROM payments WHERE status='paid' GROUP BY LOWER(client)");
        if ($r2) {
            while ($x = $r2->fetchArray(SQLITE3_ASSOC)) {
                $paidMap[(string)$x['u']] = (float)$x['paid'];
            }
        }

        $res = @$db->query("SELECT id, username, email, balance, status, created_at FROM clients ORDER BY id DESC");
        if ($res) {
            while ($row = $res->fetchArray(SQLITE3_ASSOC)) {
                $cid = (int)$row['id'];
                $username = trim((string)($row['username'] ?? ''));
                $email = trim((string)($row['email'] ?? ''));
                $bal = (float)($row['balance'] ?? 0);
                $st = strtolower(trim((string)($row['status'] ?? 'active'))) ?: 'active';
                $created = trim((string)($row['created_at'] ?? ''));
                $ukey = strtolower($username);
                $ordCnt = $ordMap[$ukey]['cnt'] ?? 0;
                $paidSum = $paidMap[$ukey] ?? 0.0;

                $totalBal += $bal;
                $totalTopup += $paidSum;
                if ($st === 'active') $activeCount++;
                if ($paidSum > 0 || $ordCnt > 0) $vipCount++;

                $clients[] = [
                    'id' => $cid,
                    'username' => $username,
                    'email' => $email,
                    'balance' => $bal,
                    'status' => $st,
                    'created_at' => $created,
                    'ord_cnt' => $ordCnt,
                    'paid_sum' => $paidSum,
                ];
            }
        }
        $db->close();
    } catch (\Throwable $e) {
        return $html;
    }

    if ($sortMode === 'bal') {
        usort($clients, fn($a, $b) => $b['balance'] <=> $a['balance']);
    } elseif ($sortMode === 'vip') {
        usort($clients, fn($a, $b) => $b['paid_sum'] <=> $a['paid_sum']);
    }

    $totalClients = count($clients);
    ob_start();
    ?>
    <main class="dash-content">
      <style id="la-clients-s01-css">
        .cl-wrap{display:flex;flex-direction:column;gap:16px;width:100%;}
        .cl-alert-ok{padding:10px 14px;border-radius:12px;background:rgba(34,197,94,0.14);border:1px solid rgba(34,197,94,0.4);color:#4ade80;font-size:13px;font-weight:700;}
        .cl-alert-err{padding:10px 14px;border-radius:12px;background:rgba(239,68,68,0.14);border:1px solid rgba(239,68,68,0.4);color:#f87171;font-size:13px;font-weight:700;}
        .cl-kpis{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:12px;}
        .cl-kpi{background:#0e1522;border:1px solid rgba(148,163,184,0.16);border-radius:16px;padding:14px 16px;display:flex;justify-content:space-between;align-items:center;}
        .cl-kpi small{display:block;font-size:11.5px;color:#94a3b8;font-weight:700;}
        .cl-kpi b{font-size:21px;font-weight:900;color:#f8fafc;font-variant-numeric:tabular-nums;}
        .cl-bar{display:flex;align-items:center;justify-content:space-between;gap:10px;flex-wrap:wrap;background:#0e1522;border:1px solid rgba(148,163,184,0.16);border-radius:14px;padding:10px 14px;}
        .cl-search{flex:1;min-width:200px;background:#141e30;border:1px solid rgba(148,163,184,0.20);border-radius:10px;padding:8px 12px;color:#f8fafc;font-size:13px;outline:none;}
        .cl-search:focus{border-color:#38bdf8;}
        .cl-sorts{display:flex;gap:6px;flex-wrap:wrap;}
        .cl-sort{padding:6px 12px;border-radius:999px;font-size:12px;font-weight:700;text-decoration:none;background:#141e30;border:1px solid rgba(148,163,184,0.18);color:#94a3b8;}
        .cl-sort.is-on,.cl-sort:hover{background:#38bdf8;color:#041322;border-color:transparent;}
        .cl-tblwrap{width:100%;overflow-x:auto;background:#0e1522;border:1px solid rgba(148,163,184,0.16);border-radius:18px;box-shadow:0 20px 50px -26px rgba(0,0,0,0.55);}
        table.cl-tbl{width:100%;border-collapse:collapse;font-size:13px;min-width:820px;}
        table.cl-tbl thead th{text-align:left;padding:13px 15px;background:#141e30;color:#94a3b8;font-size:11.5px;font-weight:800;border-bottom:1px solid rgba(148,163,184,0.16);white-space:nowrap;}
        table.cl-tbl tbody tr.cl-row{display:table-row;cursor:pointer;transition:background .15s;}
        table.cl-tbl tbody tr.cl-row td{display:table-cell;padding:12px 15px;border-bottom:1px solid rgba(148,163,184,0.11);vertical-align:middle;color:#f1f5f9;}
        table.cl-tbl tbody tr.cl-row:hover td{background:rgba(56,189,248,0.06);}
        table.cl-tbl tbody tr.cl-row.is-open td{background:rgba(56,189,248,0.09);border-bottom-color:transparent;}
        .cl-id{font-weight:900;font-size:12px;padding:3px 8px;border-radius:7px;background:#141e30;border:1px solid rgba(148,163,184,0.20);}
        .cl-user{font-weight:800;color:#f8fafc;font-size:13.5px;}
        .cl-sub{font-size:11.5px;color:#94a3b8;margin-top:2px;}
        .cl-bal{font-weight:900;font-size:14.5px;color:#4ade80;font-variant-numeric:tabular-nums;}
        .cl-vip{display:inline-flex;align-items:center;gap:4px;font-size:10.5px;font-weight:800;padding:2px 7px;border-radius:999px;background:rgba(245,158,11,0.16);color:#fbbf24;border:1px solid rgba(245,158,11,0.35);margin-left:6px;}
        .cl-acts{display:inline-flex;align-items:center;justify-content:flex-end;gap:6px;}
        .cl-ibtn{height:32px;padding:0 10px;border-radius:9px;border:1px solid rgba(148,163,184,0.20);background:#141e30;color:#e2e8f0;display:inline-flex;align-items:center;gap:5px;text-decoration:none;font-size:12px;font-weight:700;cursor:pointer;}
        .cl-ibtn:hover{border-color:#38bdf8;color:#38bdf8;}
        tr.cl-drow{display:none;}
        tr.cl-drow.is-open{display:table-row;}
        tr.cl-drow td{padding:14px 16px;background:rgba(15,23,42,0.75);border-bottom:1px solid rgba(148,163,184,0.16);}
        .cl-dbox{display:flex;flex-wrap:wrap;gap:10px;align-items:center;}
        .cl-dbox form{display:inline-flex;align-items:center;gap:6px;flex-wrap:wrap;background:#141e30;border:1px solid rgba(148,163,184,0.18);border-radius:10px;padding:7px 10px;}
        .cl-dbox input,.cl-dbox select{background:#0e1522;border:1px solid rgba(148,163,184,0.24);border-radius:7px;padding:5px 8px;color:#f8fafc;font-size:12px;}
        .cl-dbox button{background:#38bdf8;color:#041322;border:0;border-radius:7px;padding:6px 10px;font-size:12px;font-weight:800;cursor:pointer;}
        .cl-dbox button.is-ok{background:#22c55e;color:#fff;}
        .cl-dbox button.is-warn{background:#f59e0b;color:#041322;}
        @media(max-width:860px){
          .cl-kpis{grid-template-columns:repeat(2,1fr);}
          .cl-tblwrap{background:transparent;border:0;box-shadow:none;overflow:visible;}
          table.cl-tbl,table.cl-tbl tbody{display:block;width:100%;min-width:0;}
          table.cl-tbl thead{display:none;}
          table.cl-tbl tbody tr.cl-row{display:grid;grid-template-columns:1fr auto;gap:8px;background:#0e1522;border:1px solid rgba(148,163,184,0.18);border-radius:16px;padding:14px;margin-bottom:10px;}
          table.cl-tbl tbody tr.cl-row td{display:block;padding:0;border:0;}
          .cl-c-act,.cl-c-stat,.cl-c-user{grid-column:1 / -1;}
          tr.cl-drow.is-open{display:block;margin-bottom:10px;}
          tr.cl-drow td{display:block;border-radius:0 0 16px 16px;}
        }
      </style>

      <div class="cl-wrap">
        <?php if ($okMsg !== ''): ?><div class="cl-alert-ok"><i class="ri-checkbox-circle-fill"></i> <?= $okMsg ?></div><?php endif; ?>
        <?php if ($errMsg !== ''): ?><div class="cl-alert-err"><i class="ri-error-warning-fill"></i> <?= $errMsg ?></div><?php endif; ?>

        <div class="cl-kpis">
          <div class="cl-kpi"><div><small>ลูกค้าทั้งหมด</small><b><?= number_format($totalClients) ?></b></div><span class="adm-badge active"><?= $activeCount ?> ใช้งาน</span></div>
          <div class="cl-kpi"><div><small>เครดิตคงเหลือรวมในระบบ</small><b style="color:#4ade80;">฿<?= number_format($totalBal, 2) ?></b></div><i class="ri-wallet-3-line" style="font-size:22px;color:#4ade80;"></i></div>
          <div class="cl-kpi"><div><small>ลูกค้าที่เคยสั่ง/เติม (VIP)</small><b style="color:#fbbf24;"><?= number_format($vipCount) ?></b></div><i class="ri-vip-crown-line" style="font-size:22px;color:#fbbf24;"></i></div>
          <div class="cl-kpi"><div><small>ยอดเติมเงินอนุมัติรวม</small><b style="color:#38bdf8;">฿<?= number_format($totalTopup, 2) ?></b></div><i class="ri-coins-line" style="font-size:22px;color:#38bdf8;"></i></div>
        </div>

        <div class="cl-bar">
          <input type="text" class="cl-search" id="clSearchInp" value="<?= htmlspecialchars($qInit, ENT_QUOTES, 'UTF-8') ?>" placeholder="ค้นหาลูกค้าทันที: ชื่อผู้ใช้, อีเมล, #ID..." oninput="clFilter(this.value)">
          <div class="cl-sorts">
            <a href="/admin/clients" class="cl-sort <?= $sortMode === '' ? 'is-on' : '' ?>">ล่าสุด</a>
            <a href="/admin/clients?sort=bal" class="cl-sort <?= $sortMode === 'bal' ? 'is-on' : '' ?>">เครดิตสูงสุด</a>
            <a href="/admin/clients?sort=vip" class="cl-sort <?= $sortMode === 'vip' ? 'is-on' : '' ?>">VIP เติมสูงสุด</a>
          </div>
        </div>

        <div class="cl-tblwrap">
          <table class="cl-tbl">
            <thead>
              <tr>
                <th>#ID</th>
                <th>ลูกค้า (User / อีเมล)</th>
                <th>เครดิตคงเหลือ</th>
                <th>ออเดอร์ / เติมเงินรวม</th>
                <th>สถานะ</th>
                <th style="text-align:right;">จัดการ 1 คลิก</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($clients as $c):
                $searchStr = strtolower($c['id'] . ' ' . $c['username'] . ' ' . $c['email']);
                $emailSafe = str_replace('@', '&#64;', htmlspecialchars($c['email'], ENT_QUOTES, 'UTF-8'));
                $isActive = ($c['status'] === 'active');
              ?>
              <tr class="cl-row" id="clRow-<?= $c['id'] ?>" data-search="<?= htmlspecialchars($searchStr, ENT_QUOTES, 'UTF-8') ?>" onclick="clToggle(<?= $c['id'] ?>)">
                <td>
                  <span class="cl-id">#<?= $c['id'] ?></span>
                  <?php if ($c['created_at'] !== ''): ?><div class="cl-sub"><?= htmlspecialchars(substr($c['created_at'], 0, 10)) ?></div><?php endif; ?>
                </td>
                <td class="cl-c-user">
                  <!--email_off-->
                  <div class="cl-user">&#64;<?= htmlspecialchars($c['username'], ENT_QUOTES, 'UTF-8') ?><?php if ($c['paid_sum'] >= 100): ?><span class="cl-vip">★ VIP</span><?php endif; ?></div>
                  <div class="cl-sub"><?= $emailSafe ?: '-' ?></div>
                  <!--/email_off-->
                </td>
                <td><div class="cl-bal">฿<?= number_format($c['balance'], 2) ?></div></td>
                <td class="cl-c-stat">
                  <div><strong><?= number_format($c['ord_cnt']) ?></strong> ออเดอร์</div>
                  <div class="cl-sub">เติมแล้ว ฿<?= number_format($c['paid_sum'], 2) ?></div>
                </td>
                <td><span class="adm-badge <?= $isActive ? 'active' : 'suspended' ?>"><?= $isActive ? 'ใช้งาน' : 'พักบัญชี' ?></span></td>
                <td class="cl-c-act" style="text-align:right;" onclick="event.stopPropagation()">
                  <div class="cl-acts">
                    <a class="cl-ibtn" href="/admin/orders?q=<?= urlencode($c['username']) ?>" title="ดูออเดอร์ของลูกค้านี้"><i class="ri-shopping-bag-3-line"></i> ออเดอร์</a>
                    <a class="cl-ibtn" href="/admin/payments?q=<?= urlencode($c['username']) ?>" title="ดูประวัติเติมเงิน"><i class="ri-wallet-line"></i> เติมเงิน</a>
                    <button type="button" class="cl-ibtn" onclick="clToggle(<?= $c['id'] ?>)" title="เติม/หักเครดิต และตั้งค่าบัญชี"><i class="ri-tools-line"></i> จัดการ</button>
                  </div>
                </td>
              </tr>
              <tr class="cl-drow" id="clDraw-<?= $c['id'] ?>">
                <td colspan="6">
                  <div class="cl-dbox">
                    <form method="post" action="/admin/clients/<?= $c['id'] ?>/balance">
                      <span style="font-size:12px;font-weight:800;color:#cbd5e1;">ปรับเครดิต (+/-):</span>
                      <input type="number" step="0.01" name="delta" placeholder="+100 หรือ -50" required style="width:125px;">
                      <button type="submit" class="is-ok">บันทึกเครดิต</button>
                    </form>
                    <form method="post" action="/admin/clients/<?= $c['id'] ?>/status">
                      <input type="hidden" name="status" value="<?= $isActive ? 'suspended' : 'active' ?>">
                      <button type="submit" class="is-warn"><?= $isActive ? 'พักบัญชีชั่วคราว' : 'เปิดใช้งานบัญชี' ?></button>
                    </form>
                    <form method="post" action="/admin/clients/<?= $c['id'] ?>/password">
                      <input type="text" name="password" placeholder="รหัสผ่านใหม่" required style="width:120px;">
                      <button type="submit">เปลี่ยนรหัส</button>
                    </form>
                    <form method="post" action="/admin/clients/<?= $c['id'] ?>/apikey">
                      <button type="submit">ออก API Key ใหม่</button>
                    </form>
                  </div>
                </td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>

      <script>
        function clToggle(id) {
          var r = document.getElementById('clRow-' + id);
          var d = document.getElementById('clDraw-' + id);
          if (r) r.classList.toggle('is-open');
          if (d) d.classList.toggle('is-open');
        }
        function clFilter(q) {
          q = (q || '').toLowerCase().trim();
          document.querySelectorAll('.cl-row').forEach(function(r) {
            var ok = !q || (r.getAttribute('data-search') || '').indexOf(q) !== -1;
            r.style.display = ok ? '' : 'none';
            var d = document.getElementById('clDraw-' + r.id.replace('clRow-', ''));
            if (d && !ok) { r.classList.remove('is-open'); d.classList.remove('is-open'); }
          });
        }
        (function(){
          var inp = document.getElementById('clSearchInp');
          if (inp && inp.value.trim()) clFilter(inp.value);
        })();
      </script>
    </main>
    <?php
    $newMain = ob_get_clean();
    return substr($html, 0, $mStart) . $newMain . substr($html, $mEnd + strlen('</main>'));
}
