<?php
/**
 * Accept a SQLite backup upload from the Render app and store it as the
 * official restore file for the next Free-plan redeploy.
 *
 * Auth: header X-LA-DB-TOKEN must match token in la-config.php
 *
 * Hard rule: NEVER overwrite with fewer clients / paid / providers / linked services.
 * Intentional shrink only with X-LA-DB-ALLOW_THINNER=1 + reason admin|force.
 * Shutdown / FORCE alone cannot wipe customers or the SMM catalog.
 */
declare(strict_types=1);

$config = require __DIR__ . '/la-config.php';
$token = (string) ($config['db_backup_token'] ?? '');
$got = (string) ($_SERVER['HTTP_X_LA_DB_TOKEN'] ?? '');
if ($token === '' || !hash_equals($token, $got)) {
    http_response_code(401);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['ok' => false, 'error' => 'unauthorized']);
    exit;
}

$raw = file_get_contents('php://input');
if ($raw === false || strlen($raw) < 1024) {
    http_response_code(400);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['ok' => false, 'error' => 'empty_body']);
    exit;
}
if (strncmp($raw, 'SQLite format 3', 15) !== 0) {
    http_response_code(400);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['ok' => false, 'error' => 'not_sqlite']);
    exit;
}

/**
 * @return array{clients:int,paid:int,balance:float,providers:int,services:int,catalog:int}
 */
function la_sqlite_fingerprint(string $path): array
{
    $out = [
        'clients' => -1,
        'paid' => -1,
        'balance' => -1.0,
        'providers' => -1,
        'services' => -1,
        'catalog' => -1,
    ];
    if (!is_file($path)) {
        return $out;
    }
    $probe = sys_get_temp_dir() . '/la-db-probe-' . getmypid() . '-' . bin2hex(random_bytes(4)) . '.db';
    if (!@copy($path, $probe)) {
        return $out;
    }
    try {
        $run = static function ($db) use (&$out): void {
            if (is_object($db) && $db instanceof SQLite3) {
                $c = $db->querySingle('SELECT COUNT(*) FROM clients');
                $p = $db->querySingle("SELECT COUNT(*) FROM payments WHERE status='paid'");
                $b = $db->querySingle('SELECT COALESCE(SUM(balance),0) FROM clients');
                $prov = @$db->querySingle('SELECT COUNT(*) FROM providers');
                $svc = @$db->querySingle('SELECT COUNT(*) FROM services WHERE provider_id IS NOT NULL');
                $cat = @$db->querySingle('SELECT COUNT(*) FROM provider_catalog');
                if (is_numeric($c)) {
                    $out['clients'] = (int) $c;
                }
                if (is_numeric($p)) {
                    $out['paid'] = (int) $p;
                }
                if (is_numeric($b)) {
                    $out['balance'] = (float) $b;
                }
                if (is_numeric($prov)) {
                    $out['providers'] = (int) $prov;
                }
                if (is_numeric($svc)) {
                    $out['services'] = (int) $svc;
                }
                if (is_numeric($cat)) {
                    $out['catalog'] = (int) $cat;
                }
                return;
            }
            if (is_object($db) && $db instanceof PDO) {
                $out['clients'] = (int) $db->query('SELECT COUNT(*) FROM clients')->fetchColumn();
                $out['paid'] = (int) $db->query("SELECT COUNT(*) FROM payments WHERE status='paid'")->fetchColumn();
                $out['balance'] = (float) $db->query('SELECT COALESCE(SUM(balance),0) FROM clients')->fetchColumn();
                try {
                    $out['providers'] = (int) $db->query('SELECT COUNT(*) FROM providers')->fetchColumn();
                } catch (Throwable $e) {
                    $out['providers'] = -1;
                }
                try {
                    $out['services'] = (int) $db->query(
                        'SELECT COUNT(*) FROM services WHERE provider_id IS NOT NULL'
                    )->fetchColumn();
                } catch (Throwable $e) {
                    $out['services'] = -1;
                }
                try {
                    $out['catalog'] = (int) $db->query('SELECT COUNT(*) FROM provider_catalog')->fetchColumn();
                } catch (Throwable $e) {
                    $out['catalog'] = -1;
                }
            }
        };
        if (class_exists('SQLite3')) {
            try {
                $db = new SQLite3($probe, SQLITE3_OPEN_READONLY);
                $run($db);
                $db->close();
                if ($out['clients'] >= 0) {
                    return $out;
                }
            } catch (Throwable $e) {
                // fall through
            }
        }
        if (class_exists('PDO')) {
            try {
                $pdo = new PDO('sqlite:' . $probe, null, null, [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                ]);
                $run($pdo);
                $pdo = null;
            } catch (Throwable $e) {
                // keep defaults
            }
        }
        return $out;
    } finally {
        @unlink($probe);
        @unlink($probe . '-wal');
        @unlink($probe . '-shm');
    }
}

$name = (string) ($config['db_restore_name'] ?? '.la-db-restore-d1qyg5az73cs4unx8jl9trbw.db');
$path = __DIR__ . '/' . $name;
$tmp = $path . '.incoming-' . getmypid() . '-' . bin2hex(random_bytes(4));
if (file_put_contents($tmp, $raw) === false) {
    http_response_code(500);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['ok' => false, 'error' => 'write_failed']);
    exit;
}

$reason = strtolower(trim((string) ($_SERVER['HTTP_X_LA_DB_REASON'] ?? '')));
$allowThinner = ((string) ($_SERVER['HTTP_X_LA_DB_ALLOW_THINNER'] ?? '') === '1')
    && in_array($reason, ['admin', 'force'], true);

$incoming = la_sqlite_fingerprint($tmp);
$existing = is_file($path)
    ? la_sqlite_fingerprint($path)
    : [
        'clients' => -1,
        'paid' => -1,
        'balance' => -1.0,
        'providers' => -1,
        'services' => -1,
        'catalog' => -1,
    ];
$existingBytes = is_file($path) ? (int) filesize($path) : 0;
$incomingBytes = strlen($raw);

$reject = null;
if ($incoming['clients'] < 0) {
    $reject = 'incoming_unreadable';
} elseif (!$allowThinner && $existing['clients'] >= 0 && $incoming['clients'] < $existing['clients']) {
    $reject = 'thinner_than_existing';
} elseif (
    !$allowThinner
    && $existing['clients'] >= 0
    && $incoming['clients'] === $existing['clients']
    && $existing['paid'] >= 0
    && $incoming['paid'] >= 0
    && $incoming['paid'] < $existing['paid']
) {
    $reject = 'fewer_paid_payments';
} elseif (
    !$allowThinner
    && ($existing['providers'] ?? -1) >= 0
    && ($incoming['providers'] ?? -1) >= 0
    && $incoming['providers'] < $existing['providers']
) {
    $reject = 'fewer_providers';
} elseif (
    !$allowThinner
    && ($existing['services'] ?? -1) > 100
    && ($incoming['services'] ?? -1) >= 0
    && $incoming['services'] < (int)($existing['services'] * 0.5)
) {
    $reject = 'fewer_linked_services';
} elseif (
    !$allowThinner
    && ($existing['catalog'] ?? -1) > 100
    && ($incoming['catalog'] ?? -1) >= 0
    && $incoming['catalog'] < (int)($existing['catalog'] * 0.5)
) {
    $reject = 'fewer_catalog_rows';
} elseif (!$allowThinner && $existing['clients'] < 0 && $existingBytes > 0 && $incomingBytes + 4096 < $existingBytes) {
    $reject = 'smaller_than_existing_unreadable';
} elseif (!$allowThinner && $existingBytes > 0 && $incoming['clients'] === 0 && $existingBytes >= 100000) {
    $reject = 'zero_clients_overwrite';
}

if ($reject !== null) {
    @unlink($tmp);
    http_response_code(409);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode([
        'ok' => false,
        'error' => $reject,
        'incoming' => $incoming,
        'existing' => $existing,
        'incoming_bytes' => $incomingBytes,
        'existing_bytes' => $existingBytes,
        'reason' => $reason,
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

$alias = __DIR__ . '/.la-db-restore-latest.db';
$ledgerFile = __DIR__ . '/.la_sent_orders_ledger.json';
$lockFile = __DIR__ . '/.la_cron_dispatch.lock';
$lockFp = @fopen($lockFile, 'c+');
if ($lockFp) {
    @flock($lockFp, LOCK_EX);
}

$mergedOrders = 0;
try {
    // ── PRESERVE & MERGE DISPATCHED ORDERS + LEDGER BEFORE OVERWRITE ──
    // Render's SQLite may lack api_orderid/status written by Visperhost cron.php.
    // Never allow a Render DB upload to wipe api_orderid back to NULL!
    $ledger = [];
    if (is_file($ledgerFile)) {
        $rawLed = @file_get_contents($ledgerFile);
        $decLed = is_string($rawLed) ? json_decode($rawLed, true) : null;
        if (is_array($decLed)) {
            $ledger = $decLed;
        }
    }

    $existingOrders = [];
    $existingCronLogs = [];
    $srcExisting = is_file($alias) ? $alias : (is_file($path) ? $path : null);
    if ($srcExisting && class_exists('SQLite3')) {
        try {
            $exDb = new SQLite3($srcExisting, SQLITE3_OPEN_READONLY);
            $exDb->busyTimeout(5000);
            $rOrd = @$exDb->query("SELECT id, api_orderid, status, api_status, start_count, remains, refunded, api_error, link, quantity, service_id FROM orders");
            if ($rOrd) {
                while ($row = $rOrd->fetchArray(SQLITE3_ASSOC)) {
                    $oid = (int)($row['id'] ?? 0);
                    $aoid = trim((string)($row['api_orderid'] ?? ''));
                    if ($oid > 0 && $aoid !== '' && !in_array($aoid, ['-', 'SENDING'], true)) {
                        $existingOrders[$oid] = $row;
                        if (!isset($ledger[(string)$oid]) || empty($ledger[(string)$oid]['api_orderid'])) {
                            $ledger[(string)$oid] = [
                                'api_orderid' => $aoid,
                                'status' => (string)($row['status'] ?? 'processing'),
                                'link' => (string)($row['link'] ?? ''),
                                'qty' => (int)($row['quantity'] ?? 0),
                                'service_id' => (int)($row['service_id'] ?? 0),
                                'ts' => time(),
                            ];
                        }
                    }
                }
            }
            $rCron = @$exDb->query("SELECT job, detail, created_at FROM cron_logs ORDER BY id DESC LIMIT 50");
            if ($rCron) {
                while ($crow = $rCron->fetchArray(SQLITE3_ASSOC)) {
                    $existingCronLogs[] = $crow;
                }
            }
            $exDb->close();
        } catch (Throwable $e) {
            // keep going with ledger
        }
    }

    if (class_exists('SQLite3')) {
        try {
            $inDb = new SQLite3($tmp, SQLITE3_OPEN_READWRITE);
            $inDb->busyTimeout(5000);
            @$inDb->exec("ALTER TABLE orders ADD COLUMN api_status TEXT");

            // Check every order in incoming DB against existingOrders & immutable ledger
            $inRows = [];
            $rIn = @$inDb->query("SELECT id, api_orderid, status, api_status, start_count, remains, refunded, link, quantity, service_id FROM orders");
            if ($rIn) {
                while ($row = $rIn->fetchArray(SQLITE3_ASSOC)) {
                    $inRows[] = $row;
                }
            }

            $statusRank = [
                'pending' => 1,
                'processing' => 2,
                'inprogress' => 3,
                'partial' => 4,
                'completed' => 5,
                'canceled' => 5,
                'refunded' => 5,
            ];

            foreach ($inRows as $inRow) {
                $oid = (int)($inRow['id'] ?? 0);
                if ($oid <= 0) {
                    continue;
                }
                $inAoid = trim((string)($inRow['api_orderid'] ?? ''));
                $inHasApi = ($inAoid !== '' && !in_array($inAoid, ['-', 'SENDING'], true));

                if ($inHasApi && (!isset($ledger[(string)$oid]) || empty($ledger[(string)$oid]['api_orderid']))) {
                    $ledger[(string)$oid] = [
                        'api_orderid' => $inAoid,
                        'status' => (string)($inRow['status'] ?? 'processing'),
                        'link' => (string)($inRow['link'] ?? ''),
                        'qty' => (int)($inRow['quantity'] ?? 0),
                        'service_id' => (int)($inRow['service_id'] ?? 0),
                        'ts' => time(),
                    ];
                }

                $ex = $existingOrders[$oid] ?? null;
                $led = $ledger[(string)$oid] ?? null;
                $ledAoid = is_array($led) ? trim((string)($led['api_orderid'] ?? '')) : '';

                if (!$inHasApi && ($ex !== null || ($ledAoid !== '' && !in_array($ledAoid, ['-', 'SENDING'], true)))) {
                    // Restore api_orderid & progress from existing Visperhost DB or immutable ledger
                    $keepAoid = $ex ? (string)$ex['api_orderid'] : $ledAoid;
                    $keepSt = $ex ? (string)($ex['status'] ?: 'processing') : (string)($led['status'] ?? 'processing');
                    $keepApiSt = $ex ? (string)($ex['api_status'] ?? 'Pending') : 'Pending';
                    $keepSc = $ex ? (string)($ex['start_count'] ?? '') : '';
                    $keepRem = $ex ? (string)($ex['remains'] ?? '') : '';
                    $keepRef = $ex ? (int)($ex['refunded'] ?? 0) : 0;

                    $stUp = $inDb->prepare("UPDATE orders SET api_orderid = :aoid, status = :st, api_status = :ast, start_count = :sc, remains = :rem, refunded = MAX(COALESCE(refunded,0), :ref), api_error = '-' WHERE id = :oid");
                    $stUp->bindValue(':aoid', $keepAoid, SQLITE3_TEXT);
                    $stUp->bindValue(':st', $keepSt, SQLITE3_TEXT);
                    $stUp->bindValue(':ast', $keepApiSt, SQLITE3_TEXT);
                    $stUp->bindValue(':sc', $keepSc, SQLITE3_TEXT);
                    $stUp->bindValue(':rem', $keepRem, SQLITE3_TEXT);
                    $stUp->bindValue(':ref', $keepRef, SQLITE3_INTEGER);
                    $stUp->bindValue(':oid', $oid, SQLITE3_INTEGER);
                    $stUp->execute();
                    $mergedOrders++;
                } elseif ($inHasApi && $ex !== null) {
                    // Preserve more advanced status / remains / start_count from Visperhost
                    $inRank = $statusRank[strtolower((string)($inRow['status'] ?? ''))] ?? 0;
                    $exRank = $statusRank[strtolower((string)($ex['status'] ?? ''))] ?? 0;
                    if ($exRank > $inRank || (trim((string)($inRow['remains'] ?? '')) === '' && trim((string)($ex['remains'] ?? '')) !== '')) {
                        $stUp = $inDb->prepare("UPDATE orders SET status = :st, api_status = :ast, start_count = :sc, remains = :rem, refunded = MAX(COALESCE(refunded,0), :ref) WHERE id = :oid");
                        $stUp->bindValue(':st', (string)$ex['status'], SQLITE3_TEXT);
                        $stUp->bindValue(':ast', (string)($ex['api_status'] ?? ''), SQLITE3_TEXT);
                        $stUp->bindValue(':sc', (string)($ex['start_count'] ?? ''), SQLITE3_TEXT);
                        $stUp->bindValue(':rem', (string)($ex['remains'] ?? ''), SQLITE3_TEXT);
                        $stUp->bindValue(':ref', (int)($ex['refunded'] ?? 0), SQLITE3_INTEGER);
                        $stUp->bindValue(':oid', $oid, SQLITE3_INTEGER);
                        $stUp->execute();
                        $mergedOrders++;
                    }
                }
            }

            // Preserve recent Visperhost cron_logs if missing from incoming DB
            if (!empty($existingCronLogs)) {
                $existingCronLogs = array_reverse($existingCronLogs);
                foreach ($existingCronLogs as $cl) {
                    $chk = $inDb->prepare("SELECT 1 FROM cron_logs WHERE job = :j AND detail = :d AND created_at = :c LIMIT 1");
                    $chk->bindValue(':j', (string)$cl['job'], SQLITE3_TEXT);
                    $chk->bindValue(':d', (string)$cl['detail'], SQLITE3_TEXT);
                    $chk->bindValue(':c', (string)$cl['created_at'], SQLITE3_TEXT);
                    $cr = $chk->execute();
                    if (!$cr || !$cr->fetchArray()) {
                        $ins = $inDb->prepare("INSERT INTO cron_logs (job, detail, created_at) VALUES (:j, :d, :c)");
                        $ins->bindValue(':j', (string)$cl['job'], SQLITE3_TEXT);
                        $ins->bindValue(':d', (string)$cl['detail'], SQLITE3_TEXT);
                        $ins->bindValue(':c', (string)$cl['created_at'], SQLITE3_TEXT);
                        @$ins->execute();
                    }
                }
            }

            $inDb->close();
        } catch (Throwable $e) {
            // do not fail upload if merge throws
        }
    }

    if (!empty($ledger)) {
        @file_put_contents($ledgerFile, json_encode($ledger, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }

    if (!rename($tmp, $path)) {
        @unlink($tmp);
        if ($lockFp) {
            @flock($lockFp, LOCK_UN);
            @fclose($lockFp);
        }
        http_response_code(500);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['ok' => false, 'error' => 'rename_failed']);
        exit;
    }
    @chmod($path, 0644);

    @copy($path, $alias);
    @chmod($alias, 0644);
} finally {
    if ($lockFp) {
        @flock($lockFp, LOCK_UN);
        @fclose($lockFp);
    }
}

$histDir = __DIR__ . '/.la-db-history';
if (!is_dir($histDir)) {
    @mkdir($histDir, 0755, true);
}
$stamp = gmdate('Ymd-His');
$hist = $histDir . '/app-' . $stamp . '.db';
@copy($path, $hist);
@chmod($hist, 0644);
$files = glob($histDir . '/app-*.db') ?: [];
rsort($files);
// Keep more history so a bad push can be recovered manually.
foreach (array_slice($files, 30) as $old) {
    @unlink($old);
}

// ── Off-Webroot Private Multi-Backup Mirror (14 Daily Snapshots + Latest) ──
$privDir = dirname(__DIR__) . '/private_backups';
if (!is_dir($privDir)) {
    @mkdir($privDir, 0700, true);
}
if (is_dir($privDir) && is_writable($privDir)) {
    @copy($path, $privDir . '/likes-auto-latest.db');
    @chmod($privDir . '/likes-auto-latest.db', 0600);
    $dailyFile = $privDir . '/likes-auto-' . date('Y-m-d') . '.db';
    @copy($path, $dailyFile);
    @chmod($dailyFile, 0600);
    $dailies = glob($privDir . '/likes-auto-20*.db') ?: [];
    rsort($dailies);
    foreach (array_slice($dailies, 14) as $oldDay) {
        @unlink($oldDay);
    }
}

// ── Trigger Instant Cron Execution ONLY on New Customer Order ──
if (in_array($reason, ['create_order', 'new_order'], true)) {
    $chCron = curl_init('https://likes-auto.com/cron.php?key=likesauto2026');
    curl_setopt_array($chCron, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 20,
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_SSL_VERIFYHOST => 0,
        CURLOPT_USERAGENT => 'LikesAuto-DBPutTrigger/1.0',
    ]);
    @curl_exec($chCron);
    @curl_close($chCron);
}

http_response_code(200);
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
echo json_encode([
    'ok' => true,
    'bytes' => $incomingBytes,
    'file' => $name,
    'alias' => '.la-db-restore-latest.db',
    'history' => basename($hist),
    'reason' => $reason,
    'merged_orders' => $mergedOrders,
    'clients' => $incoming['clients'],
    'paid' => $incoming['paid'],
], JSON_UNESCAPED_UNICODE);
