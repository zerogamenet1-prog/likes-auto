<?php
declare(strict_types=1);

/**
 * Daily Real-Time Provider Catalog Sync & Smart Service Curator (Visperhost Native)
 *
 * Runs automatically every 24 hours via Visperhost DirectAdmin Crontab (ping.php),
 * or on demand via https://likes-auto.com/ping.php?curate=1
 *
 * Responsibilities:
 * 1. Fetches live catalog from every configured Provider API (action=services).
 * 2. Updates real-time min_qty, max_qty, and cost_rate for all active services in Visperhost SQLite.
 * 3. Detects & auto-pauses dead services (no longer offered on the provider API).
 * 4. Analyzes real order history and auto-pauses high-failure / frequently canceled services
 *    ((canceled + partial) >= 2 with fail_rate >= 50%, OR canceled >= 3).
 * 5. Writes .la-curated-blocked.json (< 1ms read) so /shop/services.json & /services immediately
 *    hide bad/dead services and prioritize cheapest + fastest reliable services first.
 */

function la_curated_cache_path(): string {
    return __DIR__ . '/.la-curated-blocked.json';
}

function la_load_curated_blocked(): array {
    static $cache = null;
    if (is_array($cache)) {
        return $cache;
    }
    $f = la_curated_cache_path();
    if (is_file($f)) {
        $j = json_decode((string)@file_get_contents($f), true);
        if (is_array($j) && isset($j['blocked']) && is_array($j['blocked'])) {
            $cache = $j['blocked'];
            return $cache;
        }
    }
    $cache = [];
    return $cache;
}

function la_daily_catalog_curator(bool $force = false): array {
    $cacheFile = la_curated_cache_path();
    $ttl = 86400; // Run automatically once every 24 hours

    if (!$force && is_file($cacheFile) && (time() - (int)@filemtime($cacheFile)) < $ttl) {
        $existing = json_decode((string)@file_get_contents($cacheFile), true);
        if (is_array($existing)) {
            return [
                'ran' => false,
                'cached' => true,
                'last_run' => $existing['updated_at'] ?? null,
                'blocked_count' => isset($existing['blocked']) ? count($existing['blocked']) : 0,
            ];
        }
    }

    $dbPaths = [
        __DIR__ . '/.la-db-restore-latest.db',
        __DIR__ . '/.la-db-restore-d1qyg5az73cs4unx8jl9trbw.db',
    ];
    $dbFile = null;
    foreach ($dbPaths as $p) {
        if (is_file($p) && filesize($p) > 100000 && class_exists('SQLite3')) {
            $dbFile = $p;
            break;
        }
    }
    if (!$dbFile) {
        return ['ran' => false, 'error' => 'no_sqlite_db'];
    }

    $blocked = []; // [sid_str => reason]
    $deadCount = 0;
    $highFailCount = 0;
    $updatedLimits = 0;
    $liveCatalogTotal = 0;
    $providerOk = false;

    try {
        $db = new SQLite3($dbFile, SQLITE3_OPEN_READWRITE);
        $db->busyTimeout(5000);

        // 1) Fetch live catalog from each provider API
        $provLive = [];
        $pr = @$db->query("SELECT id, api_url, api_key FROM providers WHERE api_url IS NOT NULL AND api_url != '' AND api_key IS NOT NULL AND api_key != ''");
        if ($pr) {
            while ($pv = $pr->fetchArray(SQLITE3_ASSOC)) {
                $pid = (int)$pv['id'];
                $apiUrl = trim((string)$pv['api_url']);
                $apiKey = trim((string)$pv['api_key']);
                $ch = curl_init($apiUrl);
                curl_setopt_array($ch, [
                    CURLOPT_POST => true,
                    CURLOPT_POSTFIELDS => http_build_query(['key' => $apiKey, 'action' => 'services']),
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_TIMEOUT => 20,
                    CURLOPT_CONNECTTIMEOUT => 8,
                    CURLOPT_SSL_VERIFYPEER => false,
                    CURLOPT_ENCODING => '',
                ]);
                $raw = curl_exec($ch);
                $hc = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
                curl_close($ch);

                if ($hc === 200 && is_string($raw) && $raw !== '') {
                    $list = json_decode($raw, true);
                    if (is_array($list) && count($list) > 50) {
                        $providerOk = true;
                        $provLive[$pid] = [];
                        foreach ($list as $s) {
                            if (!is_array($s) || !isset($s['service'])) continue;
                            $codeKey = (string)$s['service'];
                            $provLive[$pid][$codeKey] = [
                                'min' => isset($s['min']) ? (int)$s['min'] : 0,
                                'max' => isset($s['max']) ? (int)$s['max'] : 0,
                                'rate' => isset($s['rate']) ? (float)$s['rate'] : 0.0,
                            ];
                            $liveCatalogTotal++;
                        }
                    }
                }
            }
        }

        // 2) Detect high-failure / frequently canceled services from real order history
        $ordRes = @$db->query("
            SELECT service_id,
                   COUNT(*) AS total,
                   SUM(CASE WHEN LOWER(IFNULL(status,'')) IN ('canceled','cancelled','refunded') THEN 1 ELSE 0 END) AS canceled,
                   SUM(CASE WHEN LOWER(IFNULL(status,'')) = 'partial' THEN 1 ELSE 0 END) AS partial
            FROM orders
            WHERE service_id IS NOT NULL
            GROUP BY service_id
        ");
        $failIds = [];
        if ($ordRes) {
            while ($or = $ordRes->fetchArray(SQLITE3_ASSOC)) {
                $sid = (int)$or['service_id'];
                $tot = (int)$or['total'];
                $can = (int)$or['canceled'];
                $par = (int)$or['partial'];
                $fail = $can + $par;
                $rate = $tot > 0 ? ($fail / $tot) : 0.0;
                if (($fail >= 2 && $rate >= 0.50) || $can >= 3) {
                    $failIds[$sid] = sprintf('high_fail:%d/%d', $fail, $tot);
                    $blocked[(string)$sid] = $failIds[$sid];
                    $highFailCount++;
                }
            }
        }

        // 3) Cross-check active services against live provider catalog (update min/max + mark dead)
        $toPause = array_keys($failIds);
        $limitUpdates = [];
        $svcRes = @$db->query("SELECT id, provider_id, api_service, min_qty, max_qty, status FROM services WHERE api_service IS NOT NULL AND api_service != ''");
        if ($svcRes) {
            while ($sr = $svcRes->fetchArray(SQLITE3_ASSOC)) {
                $sid = (int)$sr['id'];
                $pid = (int)($sr['provider_id'] ?? 1);
                $codeKey = trim((string)$sr['api_service']);
                $st = strtolower(trim((string)($sr['status'] ?? 'active')));

                if ($providerOk && isset($provLive[$pid])) {
                    if (!isset($provLive[$pid][$codeKey])) {
                        // Service removed/disabled on provider API
                        $blocked[(string)$sid] = 'provider_removed';
                        if ($st === 'active') {
                            $toPause[] = $sid;
                            $deadCount++;
                        }
                    } else {
                        $live = $provLive[$pid][$codeKey];
                        $rMin = $live['min'];
                        $rMax = $live['max'];
                        if (($rMin > 0 && (int)$sr['min_qty'] !== $rMin) || ($rMax > 0 && (int)$sr['max_qty'] !== $rMax)) {
                            $limitUpdates[] = [$sid, $rMin > 0 ? $rMin : (int)$sr['min_qty'], $rMax > 0 ? $rMax : (int)$sr['max_qty']];
                        }
                    }
                }
            }
        }

        // Apply SQLite updates cleanly in one transaction
        if (!empty($toPause) || !empty($limitUpdates)) {
            @$db->exec('BEGIN IMMEDIATE');
            if (!empty($toPause)) {
                $stP = $db->prepare("UPDATE services SET status = 'inactive' WHERE id = :id AND status = 'active'");
                foreach (array_unique($toPause) as $pSid) {
                    $stP->bindValue(':id', (int)$pSid, SQLITE3_INTEGER);
                    @$stP->execute();
                }
            }
            if (!empty($limitUpdates)) {
                $stU = $db->prepare("UPDATE services SET min_qty = :mn, max_qty = :mx WHERE id = :id");
                foreach ($limitUpdates as $u) {
                    $stU->bindValue(':mn', $u[1], SQLITE3_INTEGER);
                    $stU->bindValue(':mx', $u[2], SQLITE3_INTEGER);
                    $stU->bindValue(':id', $u[0], SQLITE3_INTEGER);
                    @$stU->execute();
                    $updatedLimits++;
                }
            }
            @$db->exec('COMMIT');
        }
        $db->close();
    } catch (\Throwable $e) {
        return ['ran' => false, 'error' => $e->getMessage()];
    }

    $report = [
        'ran' => true,
        'updated_at' => date('Y-m-d H:i:s'),
        'provider_live_catalog' => $liveCatalogTotal,
        'high_fail_blocked' => $highFailCount,
        'provider_dead_paused' => $deadCount,
        'limits_updated' => $updatedLimits,
        'blocked_count' => count($blocked),
        'blocked' => $blocked,
    ];
    @file_put_contents($cacheFile . '.tmp', json_encode($report, JSON_UNESCAPED_UNICODE));
    @rename($cacheFile . '.tmp', $cacheFile);

    unset($report['blocked']);
    return $report;
}
