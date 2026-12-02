<?php
/**
 * LikesAuto Studio High-Performance API Bridge
 * Handles AI Script Generation & Neural Thai Voice Synthesis (TTS)
 */

$origin = $_SERVER['HTTP_ORIGIN'] ?? '';
$originHost = parse_url($origin, PHP_URL_HOST);
if (in_array($originHost, ['likes-auto.com', 'www.likes-auto.com', 'localhost', '127.0.0.1'], true)
    || preg_match('/^chrome-extension:\/\/[a-p]{32}$/D', $origin)) {
    header('Access-Control-Allow-Origin: ' . $origin);
    header('Vary: Origin');
}
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization, x-goog-api-key, x-studio-gemini-relay');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

$action = $_GET['action'] ?? ($_POST['action'] ?? '');
if ($action === 'privacy') {
    header('Content-Type: text/html; charset=utf-8');
    echo '<!DOCTYPE html><html lang="th"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">'
       . '<title>นโยบายความเป็นส่วนตัว — LikesAuto Studio AI Extension</title>'
       . '<style>body{margin:0;font-family:-apple-system,BlinkMacSystemFont,"Segoe UI","Noto Sans Thai",sans-serif;background:#0b1120;color:#f8fafc;line-height:1.7;padding:32px 16px}.wrap{max-width:780px;margin:0 auto;background:#111827;border:1px solid #1e293b;border-radius:18px;padding:32px}h1{margin:0 0 8px;font-size:24px}h2{font-size:17px;color:#38bdf8;margin:22px 0 8px}p,li{color:#cbd5e1;font-size:14.5px}.meta{color:#94a3b8;font-size:13px;margin-bottom:20px;padding-bottom:14px;border-bottom:1px solid #1e293b}a{color:#38bdf8}</style>'
       . '</head><body><div class="wrap"><h1>นโยบายความเป็นส่วนตัว (Privacy Policy)</h1>'
       . '<div class="meta">LikesAuto Studio AI — Chrome Extension &amp; Web Studio · อัปเดตล่าสุด: 26 พฤศจิกายน 2026</div>'
       . '<h2>1. ข้อมูลที่ส่วนขยายเข้าถึงและวัตถุประสงค์</h2>'
       . '<p>ส่วนขยาย <strong>LikesAuto Studio AI</strong> ทำงานร่วมกับเว็บแอป LikesAuto Studio เฉพาะเมื่อผู้ใช้งานกดสั่งงานด้วยตนเองเท่านั้น ได้แก่ การดึงรายการสินค้าและลิงก์ Shopee Affiliate จากบัญชีที่ล็อกอินอยู่, การสร้างวิดีโอผ่าน Meta AI, การดึงรายชื่อเพจและโพสต์ Facebook Reels ไปยังเพจที่ผู้ใช้เลือก และการบันทึกการตั้งค่าในเครื่อง (Local Storage)</p>'
       . '<h2>2. การจัดเก็บและคุ้มครองข้อมูล</h2>'
       . '<ul><li>ส่วนขยาย<strong>ไม่จัดเก็บ รวบรวม หรือขาย</strong>ข้อมูลส่วนตัว รหัสผ่าน หรือคุกกี้ของผู้ใช้งานให้บุคคลที่สาม</li>'
       . '<li>เซสชันของ Shopee, Meta AI และ Facebook ถูกใช้เฉพาะในเครื่องของผู้ใช้งานเพื่อดำเนินการตามคำสั่งที่กดเลือกเท่านั้น</li>'
       . '<li>ไม่มีการติดตามประวัติการท่องเว็บนอกเหนือจากโดเมนที่จำเป็นต่อการทำงานของส่วนขยาย</li></ul>'
       . '<h2>3. การปฏิบัติตามนโยบาย Chrome Web Store</h2>'
       . '<p>การเข้าถึงข้อมูลทั้งหมดเป็นไปตามนโยบาย <em>Chrome Web Store User Data Policy</em> และข้อกำหนด Limited Use อย่างเคร่งครัด</p>'
       . '<h2>4. ติดต่อเรา</h2><p>ติดต่อสอบถามได้ที่ <a href="/studio">LikesAuto Studio</a></p>'
       . '</div></body></html>';
    exit;
}
$customApiKey = trim($_GET['api_key'] ?? ($_POST['api_key'] ?? ($_SERVER['HTTP_X_GOOG_API_KEY'] ?? '')));
if (!empty($customApiKey) && strlen($customApiKey) > 10) {
    $apiKey = $customApiKey;
} else {
    $apiKey = getenv('GEMINI_API_KEY') ?: '';

    // Try reading local .env if available
    $envPaths = [__DIR__ . '/.env', dirname(__DIR__) . '/.env', dirname(dirname(__DIR__)) . '/.env', dirname(dirname(dirname(__DIR__))) . '/.env'];
    foreach ($envPaths as $p) {
        if (file_exists($p)) {
            $lines = file($p, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            foreach ($lines as $line) {
                if (strpos(trim($line), 'GEMINI_API_KEY=') === 0) {
                    $val = trim(substr(trim($line), 15), " \"'");
                    if (strlen($val) > 10) {
                        $apiKey = $val;
                        break 2;
                    }
                }
            }
        }
    }


}

$backupGeminiKeys = array_values(array_filter(array_map('trim', explode(',', getenv('GEMINI_BACKUP_KEYS') ?: ''))));
$apiKeys = [];
if (!empty($apiKey) && strlen($apiKey) > 10) {
    $apiKeys[] = $apiKey;
}
foreach ($backupGeminiKeys as $bk) {
    if (!in_array($bk, $apiKeys, true)) {
        $apiKeys[] = $bk;
    }
}
if (empty($apiKey)) {
    $apiKey = $apiKeys[0];
}

if ($action === 'relay' && file_exists(__DIR__ . '/studio_relay.php')) {
    require __DIR__ . '/studio_relay.php';
}

// -------------------------------------------------------------
// ACTION: FETCH_PRODUCT (Extract product title, image, price from Shopee/TikTok/Lazada URL)
// -------------------------------------------------------------
if ($action === 'fetch_product') {
    header('Content-Type: application/json; charset=utf-8');
    $url = trim($_GET['url'] ?? ($_POST['url'] ?? ''));
    if (empty($url) || !preg_match('#^https?://#i', $url)) {
        echo json_encode(['ok' => false, 'error' => 'กรุณากรอกลิงก์สินค้าที่ขึ้นต้นด้วย http:// หรือ https://'], JSON_UNESCAPED_UNICODE);
        exit;
    }

    $platform = 'ทั่วไป';
    if (stripos($url, 'shopee') !== false) $platform = 'Shopee';
    elseif (stripos($url, 'tiktok') !== false) $platform = 'TikTok Shop';
    elseif (stripos($url, 'lazada') !== false) $platform = 'Lazada';

    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_MAXREDIRS => 5,
        CURLOPT_TIMEOUT => 12,
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_USERAGENT => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/126.0.0.0 Safari/537.36',
        CURLOPT_HTTPHEADER => ['Accept-Language: th-TH,th;q=0.9,en;q=0.8']
    ]);
    $html = curl_exec($ch);
    $finalUrl = curl_getinfo($ch, CURLINFO_EFFECTIVE_URL) ?: $url;
    curl_close($ch);

    if (stripos($finalUrl, 'shopee') !== false) $platform = 'Shopee';
    elseif (stripos($finalUrl, 'tiktok') !== false) $platform = 'TikTok Shop';
    elseif (stripos($finalUrl, 'lazada') !== false) $platform = 'Lazada';

    $title = '';
    $image = '';
    $desc = '';
    $price = '';

    if ($html) {
        if (preg_match('/<meta[^>]+property=["\']og:title["\'][^>]+content=["\']([^"\']+)["\']/i', $html, $m)
            || preg_match('/<meta[^>]+content=["\']([^"\']+)["\'][^>]+property=["\']og:title["\']/i', $html, $m)) {
            $title = html_entity_decode(trim($m[1]), ENT_QUOTES, 'UTF-8');
        } elseif (preg_match('/<title[^>]*>(.*?)<\/title>/is', $html, $m)) {
            $title = html_entity_decode(trim(strip_tags($m[1])), ENT_QUOTES, 'UTF-8');
        }
        if (preg_match('/<meta[^>]+property=["\']og:image["\'][^>]+content=["\']([^"\']+)["\']/i', $html, $m)
            || preg_match('/<meta[^>]+content=["\']([^"\']+)["\'][^>]+property=["\']og:image["\']/i', $html, $m)
            || preg_match('/<meta[^>]+name=["\']twitter:image["\'][^>]+content=["\']([^"\']+)["\']/i', $html, $m)
            || preg_match('/"image"\s*:\s*"(https?:\/\/[^"]+)"/i', $html, $m)) {
            $image = html_entity_decode(trim($m[1]), ENT_QUOTES, 'UTF-8');
        }
        if (preg_match('/<meta[^>]+property=["\']og:description["\'][^>]+content=["\']([^"\']+)["\']/i', $html, $m)
            || preg_match('/<meta[^>]+content=["\']([^"\']+)["\'][^>]+property=["\']og:description["\']/i', $html, $m)) {
            $desc = html_entity_decode(trim($m[1]), ENT_QUOTES, 'UTF-8');
        }
        if (preg_match('/(?:฿|THB|ราคา)\s*([0-9,]+(?:\.[0-9]{1,2})?)/u', $html, $m)) {
            $price = str_replace(',', '', $m[1]);
        }
    }

    $shopId = '';
    $itemId = '';
    if (preg_match('/-i\.(\d+)\.(\d+)/', $finalUrl, $m) || preg_match('#/product/(\d+)/(\d+)#', $finalUrl, $m)) {
        $shopId = $m[1];
        $itemId = $m[2];
    } elseif (preg_match('#product_offer/(\d+)#', $finalUrl, $m)) {
        $itemId = $m[1];
    }

    // Fallback: extract readable slug from Shopee/Lazada URL if anti-bot blocked HTML
    if (empty($title) || stripos($title, 'Shopee') === 0 || stripos($title, 'Just a moment') !== false) {
        $path = parse_url($finalUrl, PHP_URL_PATH) ?: '';
        $slug = urldecode(basename($path));
        $slug = preg_replace('/-i\.\d+\.\d+.*$/', '', $slug);
        $slug = preg_replace('/\.html.*$/', '', $slug);
        $slug = trim(str_replace(['-', '_'], ' ', $slug));
        if (mb_strlen($slug) > 4) {
            $title = $slug;
        }
    }

    // Clean boilerplate site suffixes
    $title = preg_replace('/\s*[\|\-]\s*(Shopee Thailand|Lazada\.co\.th|TikTok Shop).*$/i', '', $title);
    if (empty($title)) $title = 'สินค้าจากลิงก์ ' . $platform;
    if (empty($desc)) $desc = 'สินค้าขายดีตรงปก คุ้มราคา จัดส่งไว พร้อมโค้ดส่วนลดพิเศษ';

    $priceNum = floatval($price ?: '99');
    $commRate = ($platform === 'TikTok Shop') ? 15 : 12;
    $commBaht = round($priceNum * ($commRate / 100), 1);

    echo json_encode([
        'ok' => true,
        'name' => mb_substr($title, 0, 120),
        'image' => $image,
        'item_id' => $itemId,
        'shop_id' => $shopId,
        'price' => (string)$priceNum,
        'orig_price' => (string)round($priceNum * 1.45),
        'comm_rate' => $commRate,
        'comm_baht' => $commBaht,
        'sold' => '2.5 พัน',
        'rating' => '4.9',
        'platform' => $platform,
        'url' => $finalUrl,
        'desc' => mb_substr($desc, 0, 180)
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

// -------------------------------------------------------------
// ACTION: SHOPEE_GRAPHQL (Official Shopee Affiliate Open API productOfferV2 — Multi-Page)
// -------------------------------------------------------------
if ($action === 'shopee_graphql') {
    header('Content-Type: application/json; charset=utf-8');
    $envAppId = getenv('SHOPEE_AFF_APP_ID') ?: '';
    $envSecret = getenv('SHOPEE_AFF_SECRET') ?: '';
    if (empty($envAppId) || empty($envSecret)) {
        $envPaths = [__DIR__ . '/.env', dirname(__DIR__) . '/.env', dirname(dirname(__DIR__)) . '/.env', dirname(dirname(dirname(__DIR__))) . '/.env'];
        foreach ($envPaths as $p) {
            if (!file_exists($p)) continue;
            foreach (file($p, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
                $t = trim($line);
                if (empty($envAppId) && strpos($t, 'SHOPEE_AFF_APP_ID=') === 0) $envAppId = trim(substr($t, 18), " \"'");
                if (empty($envSecret) && strpos($t, 'SHOPEE_AFF_SECRET=') === 0) $envSecret = trim(substr($t, 18), " \"'");
            }
        }
    }
    $appId = trim($_POST['app_id'] ?? ($_GET['app_id'] ?? $envAppId));
    $secret = trim($_POST['secret'] ?? ($_GET['secret'] ?? $envSecret));
    $keyword = trim($_POST['keyword'] ?? ($_GET['keyword'] ?? ''));
    $page = max(1, min(50, intval($_POST['page'] ?? ($_GET['page'] ?? 1))));
    $limit = max(4, min(50, intval($_POST['limit'] ?? ($_GET['limit'] ?? 30))));
    $sortType = intval($_POST['sort_type'] ?? ($_GET['sort_type'] ?? 5)); // 5 = highest commission, 2 = top sales

    if (empty($appId) || empty($secret)) {
        echo json_encode([
            'ok' => false,
            'needs_credentials' => true,
            'error' => 'ยังไม่ได้ตั้งค่า Shopee Affiliate App ID / Secret (ตั้งค่าได้ฟรีที่ affiliate.shopee.co.th -> Open API)'
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    $vars = ['lim' => $limit, 'pg' => $page, 'st' => $sortType];
    if ($keyword !== '') {
        $vars['kw'] = $keyword;
        $query = 'query($kw: String, $lim: Int, $pg: Int, $st: Int) { productOfferV2(keyword: $kw, sortType: $st, limit: $lim, page: $pg) { nodes { itemId productName imageUrl offerLink productLink priceMin priceMax commissionRate commission sales ratingStar } pageInfo { page limit hasNextPage } } }';
    } else {
        $query = 'query($lim: Int, $pg: Int, $st: Int) { productOfferV2(listType: 1, sortType: $st, limit: $lim, page: $pg) { nodes { itemId productName imageUrl offerLink productLink priceMin priceMax commissionRate commission sales ratingStar } pageInfo { page limit hasNextPage } } }';
    }
    $payload = json_encode(['query' => $query, 'variables' => $vars], JSON_UNESCAPED_UNICODE);
    $ts = time();
    $sig = hash('sha256', $appId . $ts . $payload . $secret);
    $authHeader = "SHA256 Credential={$appId}, Timestamp={$ts}, Signature={$sig}";

    $ch = curl_init('https://open-api.affiliate.shopee.co.th/graphql');
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => $payload,
        CURLOPT_HTTPHEADER => ['Content-Type: application/json', 'Authorization: ' . $authHeader],
        CURLOPT_TIMEOUT => 15,
        CURLOPT_SSL_VERIFYPEER => false
    ]);
    $resp = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($httpCode !== 200 || !$resp) {
        echo json_encode(['ok' => false, 'error' => 'ไม่สามารถเชื่อมต่อ Shopee Affiliate Open API (HTTP ' . $httpCode . ')'], JSON_UNESCAPED_UNICODE);
        exit;
    }
    $j = json_decode($resp, true);
    $nodes = $j['data']['productOfferV2']['nodes'] ?? [];
    $pageInfo = $j['data']['productOfferV2']['pageInfo'] ?? ['page' => $page, 'limit' => $limit, 'hasNextPage' => false];
    if (empty($nodes)) {
        $errMsg = $j['errors'][0]['message'] ?? 'ไม่พบสินค้าหรือ App ID / Secret ไม่ถูกต้อง';
        echo json_encode(['ok' => false, 'error' => $errMsg], JSON_UNESCAPED_UNICODE);
        exit;
    }

    $items = [];
    foreach ($nodes as $n) {
        $name = $n['productName'] ?? 'สินค้า Shopee';
        $lower = mb_strtolower($name, 'UTF-8');
        $cat = 'home';
        if (preg_match('/(เซรั่ม|ครีม|ลิป|มาสคาร่า|แป้ง|กันแดด|สกินแคร์|บิวตี้|สบู่|แชมพู|โลชั่น|น้ำหอม|คอลลาเจน|serum|cream|lip|mask|lotion|beauty)/u', $lower)) {
            $cat = 'beauty';
        } elseif (preg_match('/(หูฟัง|ลำโพง|ชาร์จ|พาวเวอร์แบงค์|มือถือ|คอม|คีย์บอร์ด|เมาส์|กล้อง|พัดลม|ไฟฉาย|usb|bluetooth|led|airpods|smart|watch|gadget)/u', $lower)) {
            $cat = 'gadget';
        }
        $pMin = floatval($n['priceMin'] ?? 0);
        $rateRaw = floatval($n['commissionRate'] ?? 0);
        $ratePct = $rateRaw <= 1 ? round($rateRaw * 100, 1) : round($rateRaw, 1);
        $commBaht = isset($n['commission']) && floatval($n['commission']) > 0
            ? round(floatval($n['commission']), 1)
            : round($pMin * ($ratePct / 100), 1);
        $sales = intval($n['sales'] ?? 0);
        $soldTxt = $sales >= 1000 ? number_format($sales / 1000, 1) . ' พัน' : (string)$sales;
        $items[] = [
            'id' => 'shopee_' . ($n['itemId'] ?? uniqid()),
            'cat' => $cat,
            'name' => $name,
            'price' => (string)round($pMin),
            'orig_price' => (string)round(max($pMin * 1.35, floatval($n['priceMax'] ?? $pMin))),
            'comm_rate' => $ratePct,
            'comm_baht' => $commBaht,
            'sold' => $soldTxt,
            'rating' => number_format(floatval($n['ratingStar'] ?? 4.9), 1),
            'platform' => 'Shopee',
            'url' => $n['offerLink'] ?: ($n['productLink'] ?? 'https://s.shopee.co.th/'),
            'desc' => 'สินค้าจริงจาก Shopee Affiliate • ค่าคอม ' . $ratePct . '% (ประมาณ ฿' . $commBaht . '/ชิ้น) • ขายแล้ว ' . $soldTxt . ' ชิ้น',
            'image' => $n['imageUrl'] ?? ''
        ];
    }
    echo json_encode([
        'ok' => true,
        'products' => $items,
        'page' => intval($pageInfo['page'] ?? $page),
        'hasNextPage' => !empty($pageInfo['hasNextPage'])
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

// -------------------------------------------------------------
// ACTION: SCRIPT (Generate Tailored Thai Sales Script from Video & Product)
// -------------------------------------------------------------
if ($action === 'script') {
    header('Content-Type: application/json; charset=utf-8');
    $product = trim($_GET['product'] ?? ($_POST['product'] ?? ''));
    $style = trim($_GET['style'] ?? ($_POST['style'] ?? 'creator_viral'));
    $clipDur = intval($_POST['duration'] ?? ($_GET['duration'] ?? 10));
    if ($clipDur <= 0) $clipDur = 10;

    // Calibrated to real Gemini Thai TTS speed (~13.0 Thai chars/sec):
    // 10s clip -> 14-15s voice (5 phrases, ~180-200 chars)
    // 20s clip -> 25-26s voice (8 phrases, ~325-350 chars)
    // 30s clip -> 35-37s voice (11 phrases, ~455-490 chars)
    // 60s clip -> 65-68s voice (20 phrases, ~840-890 chars)
    if ($clipDur >= 45) {
        $targetVoiceSec = '65-68';
        $phraseCount = 20;
        $minChars = 830;
        $maxChars = 900;
    } elseif ($clipDur >= 25) {
        $targetVoiceSec = '35-37';
        $phraseCount = 11;
        $minChars = 450;
        $maxChars = 500;
    } elseif ($clipDur >= 15) {
        $targetVoiceSec = '25-26';
        $phraseCount = 8;
        $minChars = 320;
        $maxChars = 360;
    } else {
        $targetVoiceSec = '14-15';
        $phraseCount = 5;
        $minChars = 175;
        $maxChars = 205;
    }

    // Collect all uploaded frames for comprehensive multimodal analysis
    $frames = [];
    if (!empty($_POST['frame'])) $frames[] = $_POST['frame'];
    if (!empty($_POST['frame2'])) $frames[] = $_POST['frame2'];
    if (!empty($_POST['frame3'])) $frames[] = $_POST['frame3'];

    $cleanProd = mb_substr($product, 0, 100);
    $lines = preg_split('/[\n,]+/', $product);
    $mainName = trim($lines[0]);
    if (mb_strlen($mainName) > 40) {
        $mainName = mb_substr($mainName, 0, 40);
    }
    if (empty($mainName)) {
        $mainName = 'ขาตั้งกล้องมือถือสำหรับไลฟ์สด';
    }

    $parts = [];
    foreach ($frames as $fData) {
        $cleanB64 = preg_replace('#^data:image/\w+;base64,#i', '', $fData);
        if (!empty($cleanB64)) {
            $parts[] = [
                "inlineData" => [
                    "mimeType" => "image/jpeg",
                    "data" => $cleanB64
                ]
            ];
        }
    }

    $prompt = "คุณคือนักพากย์และครีเอเตอร์รีวิวสินค้ามืออาชีพบน TikTok และ Facebook Reels\n" .
        "ภารกิจสำคัญที่สุด: ดูภาพสินค้าจริงและข้อมูลสินค้าอย่างละเอียด:\n" .
        "1. ระบุชื่อสินค้า แบรนด์ รุ่น และคุณสมบัติเด่นของสินค้าที่เห็นให้ถูกต้อง 100%\n" .
        ($product ? "ข้อมูลสินค้าจากผู้ขาย: {$product}\n" : "") .
        "2. แต่งบทพากย์รีวิวภาษาไทยที่เจาะจงสินค้าตัวนี้โดยเฉพาะ พูดถึงปัญหาที่สินค้านี้ช่วยแก้ วิธีใช้งานจริง ความรู้สึกหลังใช้จริง และความคุ้มค่า (ห้ามพูดกว้างๆ ลอยๆ เด็ดขาด!)\n" .
        "3. ความยาวคลิปคือ {$clipDur} วินาที — บังคับให้แต่งบทพากย์ยาวกว่าคลิปเพื่อให้เสียงพากย์ยาวพอดี {$targetVoiceSec} วินาที!\n" .
        "   - แบ่งเป็นจำนวน {$phraseCount} วรรคพอดี\n" .
        "   - ความยาวรวมทั้งบทพูดต้องอยู่ระหว่าง {$minChars}-{$maxChars} ตัวอักษร (ห้ามสั้นกว่า {$minChars} และห้ามยาวเกิน {$maxChars} ตัวอักษร! เฉลี่ยวรรคละ 34-42 ตัวอักษร)\n" .
        "ตอบกลับเป็น JSON ตามรูปแบบนี้เท่านั้น (ห้ามใส่ Markdown หรือ backticks):\n" .
        "{\n" .
        "  \"detected_product\": \"ชื่อสินค้าจริงที่เห็น\",\n" .
        "  \"title\": \"🔥 รีวิว (ชื่อสินค้าจริง) ของแท้ลดราคาพิเศษ\",\n" .
        "  \"phrases\": [\n" .
        "    \"วรรคที่ 1 เปิดคลิปหยุดนิ้วพูดถึงปัญหาและชื่อสินค้าจริง\",\n" .
        "    \"วรรคที่ 2 จุดเด่นและวัสดุ/สเปกจริงของสินค้านี้\",\n" .
        "    \"... เขียนต่อเนื่องให้ครบทั้งหมด {$phraseCount} วรรค ...\",\n" .
        "    \"วรรคสุดท้าย ปิดการขายชวนกดสั่งที่ตะกร้าด้านล่าง\"\n" .
        "  ],\n" .
        "  \"caption\": \"แคปชันสั้นน่าซื้อตรงกับสินค้า + 4 แฮชแท็ก #TikTokShop #ปักตะกร้า\",\n" .
        "  \"first_comment\": \"📌 สนใจสั่งซื้อพิกัดสินค้าจิ้มที่ตะกร้าด้านล่างได้เลยครับ!\"\n" .
        "}";

    $parts[] = ["text" => $prompt];

    $result = null;

    // Call Gemini Multimodal Vision models (with automatic multi-key failover)
    if (!empty($apiKeys)) {
        $models = ["gemini-2.5-flash", "gemini-3.5-flash-lite", "gemini-3.5-flash", "gemini-2.5-flash-lite"];
        foreach ($apiKeys as $tryKey) {
            foreach ($models as $m) {
                $ch = curl_init("https://generativelanguage.googleapis.com/v1beta/models/{$m}:generateContent?key=" . urlencode($tryKey));
                $payload = json_encode([
                    "contents" => [["parts" => $parts]],
                    "generationConfig" => ["responseMimeType" => "application/json", "temperature" => 0.4]
                ]);
                curl_setopt_array($ch, [
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_POST => true,
                    CURLOPT_POSTFIELDS => $payload,
                    CURLOPT_HTTPHEADER => ["Content-Type: application/json", "x-goog-api-key: " . $tryKey],
                    CURLOPT_TIMEOUT => 14,
                    CURLOPT_SSL_VERIFYPEER => false
                ]);
                $resp = curl_exec($ch);
                $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
                curl_close($ch);

                if ($httpCode === 200 && $resp) {
                    $j = json_decode($resp, true);
                    $rawText = $j['candidates'][0]['content']['parts'][0]['text'] ?? '';
                    $cleanJson = trim(preg_replace('/^```(?:json)?\s*|\s*```$/i', '', $rawText));
                    $parsed = json_decode($cleanJson, true);
                    if (!empty($parsed) && !empty($parsed['phrases']) && count($parsed['phrases']) >= 3) {
                        $result = $parsed;
                        break 2;
                    }
                }
                if ($httpCode === 429) {
                    break; // Quota exceeded on this key -> immediately rotate to next backup key!
                }
            }
        }
    }

    if (!$result) {
        $fallbackPool = [
            "ใครกำลังมองหา {$mainName} ที่ใช้งานได้จริงและคุ้มเกินราคา หยุดดูคลิปนี้ก่อนเลยครับ",
            "ตัวนี้พอลองแกะออกมาใช้งานจริงแล้วบอกเลยว่าประทับใจมาก งานประกอบแน่นและตรงปกสุดๆ",
            "ออกแบบมาให้หยิบใช้งานง่ายมาก มือใหม่ก็เริ่มใช้ได้ทันทีไม่ต้องเสียเวลาศึกษาให้ยุ่งยาก",
            "ช่วยแก้ปัญหาจุกจิกในชีวิตประจำวันได้ตรงจุด ประหยัดทั้งเวลาและแรงไปได้เยอะเลยครับ",
            "ลองดูรายละเอียดและคุณภาพงานจริงใกล้ๆ จะเห็นเลยว่าวัสดุแข็งแรงทนทานใช้ได้ยาวๆ",
            "หลายคนซื้อไปใช้แล้วกลับมาบอกต่อและซื้อซ้ำกันเยอะมาก เพราะมันตอบโจทย์จริงทุกวัน",
            "เทียบคุณภาพกับราคาโปรโมชันรอบนี้ถือว่าคุ้มมาก ปกติสเปกแบบนี้แพงกว่านี้เยอะเลยครับ",
            "จะซื้อติดบ้านไว้ใช้เองหรือซื้อฝากคนในครอบครัวก็รับรองว่าถูกใจและได้หยิบใช้บ่อยแน่นอน",
            "ตอนนี้ทางร้านมีโปรลดราคาพิเศษพร้อมโค้ดส่งฟรีด้วย สต็อกวิ่งไวมากช้าเดี๋ยวของหมดนะครับ",
            "สนใจ {$mainName} ของแท้ตรงปก กดสั่งซื้อที่พิกัดตะกร้าด้านล่างนี้ได้เลยครับ!"
        ];
        $picked = array_slice($fallbackPool, 0, min($phraseCount, count($fallbackPool)));
        while (count($picked) < $phraseCount) {
            $picked[] = "ย้ำอีกครั้งว่า {$mainName} ตัวนี้คุ้มจริง รีบกดเก็บใส่ตะกร้าก่อนโปรหมดนะครับ";
        }
        $result = [
            "ok" => true,
            "detected_product" => $mainName,
            "title" => "🔥 รีวิว {$mainName} ของแท้ลดราคาพิเศษ",
            "phrases" => $picked,
            "caption" => "ของดีบอกต่อ {$mainName} ใช้งานจริงคุ้มเกินราคา! #TikTokShop #ปักตะกร้า #รีวิวของดี #ของใช้ดีบอกต่อ",
            "first_comment" => "📌 สนใจสั่งซื้อพิกัดสินค้าจิ้มที่ตะกร้าด้านล่างได้เลยครับ!"
        ];
    }

    // Keep total script length calibrated inside [minChars, maxChars+35] so WAV duration hits 14-15s (10s clip) / 25-26s (20s clip)
    if (!empty($result['phrases']) && is_array($result['phrases'])) {
        $allP = array_values(array_filter(array_map('trim', $result['phrases'])));
        $cta = count($allP) > 1 ? array_pop($allP) : '';
        $kept = [];
        $acc = mb_strlen(preg_replace('/\s+/u', '', $cta));
        foreach ($allP as $line) {
            $lLen = mb_strlen(preg_replace('/\s+/u', '', $line));
            if ($acc + $lLen <= ($maxChars + 25) || count($kept) < 3) {
                $kept[] = $line;
                $acc += $lLen;
            }
        }
        if ($cta !== '') $kept[] = $cta;
        $result['phrases'] = $kept;
    }

    $result['ok'] = true;
    $result['script'] = implode(' ', $result['phrases']);
    echo json_encode($result, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;
}

// -------------------------------------------------------------
// ACTION: TTS (Synthesize Thai Speech with Google AI Studio Speech ONLY)
// -------------------------------------------------------------
if ($action === 'tts') {
    $text = trim($_GET['text'] ?? ($_POST['text'] ?? ''));
    if (empty($text)) {
        $text = 'สินค้าตัวนี้คุณภาพดีมาก คุ้มราคาแน่นอน สั่งซื้อในตะกร้าได้เลยครับ';
    }
    if (mb_strlen($text) > 2400) {
        http_response_code(400); echo json_encode(['error' => 'Narration exceeds 2400 characters']); exit;
    }
    $voice = trim($_GET['voice'] ?? ($_POST['voice'] ?? 'Kore'));
    $validVoices = [
        "Kore", "Aoede", "Leda", "Zephyr", "Callirrhoe", "Autonoe", "Despina", "Erinome",
        "Laomedeia", "Achernar", "Gacrux", "Vindemiatrix", "Sulafat", "Pulcherrima",
        "Puck", "Fenrir", "Charon", "Orus", "Enceladus", "Iapetus", "Umbriel", "Algieba",
        "Algenib", "Rasalgethi", "Alnilam", "Schedar", "Achird", "Zubenelgenubi",
        "Sadachbia", "Sadaltager"
    ];
    if (!in_array($voice, $validVoices, true)) {
        $voice = "Kore";
    }

    // Official Google AI Studio Speech Models ONLY (Gemini TTS with smart key + separate-bucket model failover + disk cache)
    $models = ["gemini-2.5-flash-preview-tts", "gemini-2.5-pro-preview-tts", "gemini-3.8-flash-lite-tts", "gemini-3.8-flash-tts"];
    $wavData = null;
    $usedModel = '';
    $usedKeyIdx = 0;
    $lastHttpCode = 0;
    $lastErrMsg = '';
    $mood = trim($_GET['mood'] ?? ($_POST['mood'] ?? 'viral_hype'));
    $moodDirectives = [
        'viral_hype'  => 'Read the following Thai product review aloud with bright, energetic, scroll-stopping TikTok creator enthusiasm, lively natural pacing, and warm persuasion (output audio only):',
        'real_friend' => 'Read the following Thai script aloud like a real Thai friend casually telling a close friend about a great find at home—completely natural, conversational, warm, honest, zero commercial announcer tone (output audio only):',
        'urgent_sale' => 'Read the following Thai flash-sale pitch aloud with high-energy urgency, crisp emphasis on value and deal excitement like a top Thai TikTok Shop live-commerce host closing a deal fast (output audio only):',
        'luxury_soft' => 'Read the following Thai narration aloud in a smooth, soft, refined, aesthetic beauty-and-lifestyle tone—calm, soothing, classy, and effortlessly persuasive (output audio only):',
        'shock_wow'   => 'Read the following Thai viral hook aloud with genuine amazed excitement and jaw-dropping enthusiasm right from the very first word, brisk engaging rhythm (output audio only):',
        'pro_expert'  => 'Read the following Thai product review aloud with confident, clear, trustworthy expert authority—articulate, crisp, and convincing like a seasoned product reviewer (output audio only):',
    ];
    $directive = $moodDirectives[$mood] ?? $moodDirectives['viral_hype'];
    // Clean decorative emojis so Gemini TTS focuses purely on natural Thai speech
    $cleanText = trim(preg_replace('/[\x{1F300}-\x{1FAFF}\x{2600}-\x{27BF}]+/u', ' ', $text));
    if (empty($cleanText)) $cleanText = $text;
    $ttsPrompt = $directive . "\n" . $cleanText;

    // 1. Check 6-hour disk cache first (instant 5ms response, zero quota burn on re-renders/previews!)
    $cacheDir = sys_get_temp_dir();
    $cacheFile = $cacheDir . DIRECTORY_SEPARATOR . 'la_tts_' . md5($voice . '|' . $mood . '|' . $cleanText) . '.wav';
    if (is_file($cacheFile) && (time() - @filemtime($cacheFile)) < 21600 && @filesize($cacheFile) > 500) {
        $cachedWav = @file_get_contents($cacheFile);
        if ($cachedWav && strlen($cachedWav) > 500) {
            header('Content-Type: audio/wav');
            header('Content-Length: ' . strlen($cachedWav));
            header('Cache-Control: public, max-age=86400');
            header('X-Voice-Source: Gemini TTS (Cached · ' . $voice . ')');
            echo $cachedWav;
            exit;
        }
    }

    // 2. Order API keys with last known healthy key FIRST so exhausted keys don't burn time
    $bestKeyFile = $cacheDir . DIRECTORY_SEPARATOR . 'la_tts_best_key.txt';
    $bestIdx = is_file($bestKeyFile) ? intval(@file_get_contents($bestKeyFile)) : 0;
    $orderedKeys = [];
    if (!empty($apiKeys)) {
        $totalKeys = count($apiKeys);
        for ($i = 0; $i < $totalKeys; $i++) {
            $idx = ($bestIdx + $i) % $totalKeys;
            $orderedKeys[] = ['idx' => $idx, 'key' => $apiKeys[$idx]];
        }
    }

    $callGeminiTts = function($tryKey, $modelName) use ($ttsPrompt, $voice) {
        $ch = curl_init("https://generativelanguage.googleapis.com/v1beta/models/{$modelName}:generateContent?key=" . urlencode($tryKey));
        $payload = json_encode([
            "contents" => [["parts" => [["text" => $ttsPrompt]]]],
            "generationConfig" => [
                "responseModalities" => ["AUDIO"],
                "speechConfig" => [
                    "voiceConfig" => [
                        "prebuiltVoiceConfig" => ["voiceName" => $voice]
                    ]
                ]
            ]
        ]);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => $payload,
            CURLOPT_HTTPHEADER => ["Content-Type: application/json", "x-goog-api-key: " . $tryKey],
            CURLOPT_TIMEOUT => 24,
            CURLOPT_CONNECTTIMEOUT => 6,
            CURLOPT_SSL_VERIFYPEER => false
        ]);
        $resp = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        return [$httpCode, $resp];
    };

    $extractWav = function($resp) {
        $data = json_decode($resp, true);
        $b64 = $data['candidates'][0]['content']['parts'][0]['inlineData']['data'] ?? '';
        if (empty($b64)) return null;
        $rawPcm = base64_decode($b64);
        if (substr($rawPcm, 0, 4) === 'RIFF') return $rawPcm;
        $sampleRate = 24000;
        $channels = 1;
        $bitsPerSample = 16;
        $byteRate = $sampleRate * $channels * ($bitsPerSample / 8);
        $blockAlign = $channels * ($bitsPerSample / 8);
        $dataLen = strlen($rawPcm);
        $riffLen = $dataLen + 36;
        $header = "RIFF" . pack("V", $riffLen) . "WAVE";
        $header .= "fmt " . pack("V", 16) . pack("v", 1) . pack("v", $channels);
        $header .= pack("V", $sampleRate) . pack("V", $byteRate);
        $header .= pack("v", $blockAlign) . pack("v", $bitsPerSample);
        $header .= "data" . pack("V", $dataLen);
        return $header . $rawPcm;
    };

    // 3. Model-first across all keys (so 429 on flash-preview-tts immediately uses pro-preview-tts's separate RPM bucket!)
    if (!empty($orderedKeys)) {
        for ($pass = 0; $pass < 2 && !$wavData; $pass++) {
            if ($pass === 1) {
                if ($lastHttpCode !== 429) break;
                sleep(3); // Brief RPM cooldown retry before giving up
            }
            $modelsToTry = ($pass === 0) ? $models : ["gemini-2.5-flash-preview-tts", "gemini-2.5-pro-preview-tts"];
            foreach ($modelsToTry as $m) {
                foreach ($orderedKeys as $entry) {
                    $kIdx = $entry['idx'];
                    $tryKey = $entry['key'];
                    list($httpCode, $resp) = $callGeminiTts($tryKey, $m);
                    $lastHttpCode = $httpCode;
                    if ($httpCode === 200 && $resp) {
                        $built = $extractWav($resp);
                        if ($built && strlen($built) > 500) {
                            $wavData = $built;
                            $usedModel = $m;
                            $usedKeyIdx = $kIdx + 1;
                            @file_put_contents($bestKeyFile, strval($kIdx));
                            @file_put_contents($cacheFile, $wavData);
                            break 3;
                        }
                    } elseif ($resp) {
                        $errJson = json_decode($resp, true);
                        if (!empty($errJson['error']['message'])) {
                            $lastErrMsg = $errJson['error']['message'];
                        }
                    }
                }
            }
        }
    }

    if ($wavData && strlen($wavData) > 500) {
        header('Content-Type: audio/wav');
        header('Content-Length: ' . strlen($wavData));
        header('Cache-Control: public, max-age=86400');
        header('X-Voice-Source: Gemini TTS (' . $usedModel . ' · Key #' . $usedKeyIdx . ')');
        echo $wavData;
        exit;
    }

    $respStatus = ($lastHttpCode === 429) ? 429 : 503;
    http_response_code($respStatus);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode([
        "ok" => false,
        "error" => ($lastHttpCode === 429)
            ? "โควตา Gemini TTS เต็ม (HTTP 429) กรุณาเปลี่ยน Gemini API Key หรือตรวจสอบ Billing ใน Google AI Studio"
            : ("Gemini TTS ไม่พร้อมใช้งาน (HTTP " . $lastHttpCode . ")"),
        "detail" => mb_substr($lastErrMsg, 0, 240),
        "code" => $respStatus,
        "service" => "google_ai_studio_speech"
    ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;
}

// -------------------------------------------------------------
// ACTION: VISUAL_LOCK (Extract exact physical appearance of product from photo via Gemini Vision)
// -------------------------------------------------------------
if ($action === 'visual_lock') {
    header('Content-Type: application/json; charset=utf-8');
    $product = trim($_POST['product'] ?? ($_GET['product'] ?? ''));
    $imageUrl = trim($_POST['image_url'] ?? ($_GET['image_url'] ?? ''));
    $imageB64 = trim($_POST['image'] ?? '');
    $mime = 'image/jpeg';

    $cacheKey = md5('v2|' . $imageUrl . '|' . substr($imageB64, 0, 200) . '|' . $product);
    $cacheFile = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'la_vlock_' . $cacheKey . '.json';
    if (is_file($cacheFile) && (time() - @filemtime($cacheFile)) < 86400) {
        $cached = @file_get_contents($cacheFile);
        if ($cached) { echo $cached; exit; }
    }

    $cleanB64 = '';
    if (!empty($imageB64)) {
        if (preg_match('#^data:(image/[a-z0-9.+-]+);base64,(.+)$#i', $imageB64, $m)) {
            $mime = strtolower($m[1]);
            $cleanB64 = $m[2];
        } else {
            $cleanB64 = $imageB64;
        }
    } elseif (!empty($imageUrl) && preg_match('#^https?://#i', $imageUrl)) {
        $ch = curl_init($imageUrl);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_TIMEOUT => 8,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_USERAGENT => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 Chrome/131.0.0.0 Safari/537.36',
            CURLOPT_HTTPHEADER => ['Accept: image/jpeg,image/png,image/webp,*/*;q=0.8'],
        ]);
        $imgRaw = curl_exec($ch);
        $imgCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $ct = strtolower(trim(explode(';', (string)curl_getinfo($ch, CURLINFO_CONTENT_TYPE))[0]));
        curl_close($ch);
        if ($imgCode === 200 && $imgRaw && strlen($imgRaw) > 200 && strlen($imgRaw) < 6000000) {
            if (in_array($ct, ['image/jpeg', 'image/png', 'image/webp'], true)) $mime = $ct;
            $cleanB64 = base64_encode($imgRaw);
        }
    }

    if (empty($cleanB64) || empty($apiKeys)) {
        echo json_encode(["ok" => false, "visual" => "", "action" => ""], JSON_UNESCAPED_UNICODE);
        exit;
    }

    $visionPrompt = "Look closely at the REAL 3D physical product in this e-commerce photo"
        . ($product ? " (Product name: {$product})" : "") . ".\n"
        . "COMPLETELY IGNORE all flat promotional text overlays, Thai/English marketing banners, price stickers, discount badges, and borders.\n"
        . "Return ONLY valid JSON with exactly 2 English string keys (no markdown fences):\n"
        . "{\n"
        . "  \"visual\": \"ONE vivid English sentence (25-42 words) describing ONLY the exact physical product itself: exact object type, shape, body/handle/lid colors, material/finish, and any brand logo printed directly on the product.\",\n"
        . "  \"action\": \"ONE concrete English sentence (18-32 words) describing real human hands actively using/operating THIS exact product in its real-world task (e.g. cutting a blue PVC pipe, spraying/brushing paint, pressing power button, dispensing cream, opening zipper).\"\n"
        . "}";

    $parts = [
        ["inlineData" => ["mimeType" => $mime, "data" => $cleanB64]],
        ["text" => $visionPrompt],
    ];
    $visual = '';
    $usageAction = '';
    $lastHttp = 0;
    $lastErr = '';
    $models = ["gemini-2.5-flash", "gemini-3.5-flash-lite", "gemini-3.5-flash", "gemini-2.5-flash-lite"];
    foreach ($apiKeys as $tryKey) {
        foreach ($models as $m) {
            $ch = curl_init("https://generativelanguage.googleapis.com/v1beta/models/{$m}:generateContent?key=" . urlencode($tryKey));
            $payload = json_encode([
                "contents" => [["parts" => $parts]],
                "generationConfig" => ["temperature" => 0.2, "maxOutputTokens" => 500, "responseMimeType" => "application/json"]
            ]);
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_POST => true,
                CURLOPT_POSTFIELDS => $payload,
                CURLOPT_HTTPHEADER => ["Content-Type: application/json", "x-goog-api-key: " . $tryKey],
                CURLOPT_TIMEOUT => 12,
                CURLOPT_SSL_VERIFYPEER => false
            ]);
            $resp = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);
            $lastHttp = $httpCode;
            if ($httpCode === 200 && $resp) {
                $j = json_decode($resp, true);
                $txtOut = '';
                foreach (($j['candidates'][0]['content']['parts'] ?? []) as $pt) {
                    if (!empty($pt['text']) && empty($pt['thought'])) {
                        $txtOut .= ' ' . $pt['text'];
                    }
                }
                $txtOut = trim($txtOut);
                $txtOut = preg_replace('/^```(?:json)?\s*|\s*```$/i', '', $txtOut);
                $parsed = json_decode($txtOut, true);
                if (is_array($parsed) && !empty($parsed['visual'])) {
                    $visual = mb_substr(trim(preg_replace('/[\r\n]+/', ' ', (string)$parsed['visual']), " \"'`"), 0, 320);
                    $usageAction = mb_substr(trim(preg_replace('/[\r\n]+/', ' ', (string)($parsed['action'] ?? '')), " \"'`"), 0, 260);
                    if (strlen($visual) >= 15) break 2;
                } else {
                    $plain = trim(preg_replace('/[\r\n]+/', ' ', $txtOut), " \"'`");
                    if (strlen($plain) >= 15) {
                        $visual = mb_substr($plain, 0, 320);
                        break 2;
                    }
                }
            } elseif ($resp) {
                $ej = json_decode($resp, true);
                $lastErr = (string)($ej['error']['message'] ?? substr($resp, 0, 120));
            }
            if ($httpCode === 429) break;
        }
    }

    $outJson = json_encode(["ok" => !empty($visual), "visual" => $visual, "action" => $usageAction, "http" => $lastHttp, "err" => $visual ? "" : mb_substr($lastErr, 0, 160)], JSON_UNESCAPED_UNICODE);
    if (!empty($visual)) @file_put_contents($cacheFile, $outJson);
    echo $outJson;
    exit;
}

// Default response
header('Content-Type: application/json');
echo json_encode(["ok" => true, "service" => "LikesAuto Studio API", "version" => "3.0"]);
