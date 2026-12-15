<?php
declare(strict_types=1);

/**
 * Likes Auto — 11-Theme Homepage Switcher (Classic + 10 Signature Editions)
 * Runs directly on Visperhost PHP Bridge (la.php) with zero Render redeploy needed.
 */

function la_home_layouts(): array {
    return [
        'classic' => [
            'id' => 'classic',
            'code' => 'CLASSIC',
            'label' => 'ธีมเดิมปัจจุบัน (Classic Likes Auto)',
            'hint' => 'คงรูปแบบหน้าแรกเดิมที่ใช้งานอยู่ปัจจุบันไว้ครบทุกส่วน',
            'font_label' => 'ฟอนต์ระบบเดิม',
            'font_family' => '',
            'font_url' => '',
            'swatches' => ['#080614', '#8ee31f', '#a855f7', '#38bdf8'],
            'is_light' => false,
        ],
        'ed01' => [
            'id' => 'ed01',
            'code' => 'EDITION 01',
            'label' => 'Quantum Liquid Glass (ควอนตัมกระจกเหลว)',
            'hint' => 'น้ำเงินไพลินลึก + กระจกเหลวโปร่งแสง + ฟังก์ชัน 3-in-1 ครบชุด',
            'font_label' => 'Prompt + Space Grotesk',
            'font_family' => "'Prompt', 'Space Grotesk', sans-serif",
            'font_url' => 'https://fonts.googleapis.com/css2?family=Prompt:wght@400;600;700;800&family=Space+Grotesk:wght@600;700&display=swap',
            'swatches' => ['#040b1a', '#0f2140', '#38bdf8', '#a78bfa'],
            'bg' => 'radial-gradient(circle at 12% 10%, rgba(56,189,248,.22), transparent 38%), radial-gradient(circle at 88% 18%, rgba(167,139,250,.22), transparent 40%), #040b1a',
            'card' => 'rgba(15,29,58,.72)',
            'card2' => 'rgba(9,18,38,.88)',
            'border' => 'rgba(148,163,184,.24)',
            'text' => '#f8fafc',
            'muted' => '#94a3b8',
            'accent' => '#38bdf8',
            'accent2' => '#a78bfa',
            'btn_bg' => 'linear-gradient(90deg,#0ea5e9,#8b5cf6)',
            'btn_text' => '#ffffff',
            'badge_bg' => 'rgba(56,189,248,.16)',
            'badge_text' => '#7dd3fc',
            'nav_bg' => 'rgba(4,11,26,.92)',
            'is_light' => false,
        ],
        'ed02' => [
            'id' => 'ed02',
            'code' => 'EDITION 02',
            'label' => 'Cyber-Tokyo Neon HUD (ไซเบอร์โตเกียว)',
            'hint' => 'ชมพูเลเซอร์ตัดฟ้าไซอัน กรอบ HUD เหลี่ยมคม ล้ำอนาคต',
            'font_label' => 'Chakra Petch + Orbitron',
            'font_family' => "'Chakra Petch', 'Orbitron', sans-serif",
            'font_url' => 'https://fonts.googleapis.com/css2?family=Chakra+Petch:wght@400;600;700&family=Orbitron:wght@700;800&display=swap',
            'swatches' => ['#07030f', '#140926', '#ff2a85', '#00f0ff'],
            'bg' => 'radial-gradient(circle at 85% 5%, rgba(255,42,133,.26), transparent 36%), radial-gradient(circle at 10% 30%, rgba(0,240,255,.18), transparent 38%), #07030f',
            'card' => 'rgba(20,9,38,.86)',
            'card2' => 'rgba(11,5,22,.94)',
            'border' => 'rgba(0,240,255,.32)',
            'text' => '#ffffff',
            'muted' => '#b4a5e8',
            'accent' => '#00f0ff',
            'accent2' => '#ff2a85',
            'btn_bg' => 'linear-gradient(90deg,#ff2a85,#00f0ff)',
            'btn_text' => '#07030f',
            'badge_bg' => 'rgba(255,42,133,.18)',
            'badge_text' => '#ff7eb6',
            'nav_bg' => 'rgba(7,3,15,.92)',
            'is_light' => false,
        ],
        'ed03' => [
            'id' => 'ed03',
            'code' => 'EDITION 03',
            'label' => 'Swiss Ivory & Cobalt (สวิสโมเดิร์น)',
            'hint' => 'ขาวงาช้างตัดน้ำเงินโคบอลต์ สว่างคลีน น่าเชื่อถือระดับแบรนด์ใหญ่',
            'font_label' => 'Anuphan + Inter',
            'font_family' => "'Anuphan', 'Inter', sans-serif",
            'font_url' => 'https://fonts.googleapis.com/css2?family=Anuphan:wght@400;600;700&family=Inter:wght@600;800&display=swap',
            'swatches' => ['#f6f4ef', '#ffffff', '#0047ff', '#111111'],
            'bg' => '#f6f4ef',
            'card' => '#ffffff',
            'card2' => '#efede6',
            'border' => '#dcd8cd',
            'text' => '#111111',
            'muted' => '#57534e',
            'accent' => '#0047ff',
            'accent2' => '#0ea5e9',
            'btn_bg' => '#0047ff',
            'btn_text' => '#ffffff',
            'badge_bg' => 'rgba(0,71,255,.10)',
            'badge_text' => '#0047ff',
            'nav_bg' => 'rgba(246,244,239,.94)',
            'is_light' => true,
        ],
        'ed04' => [
            'id' => 'ed04',
            'code' => 'EDITION 04',
            'label' => 'Royal Emerald & Gold (มรกต-ทอง VIP)',
            'hint' => 'เขียวมรกตกำมะหยี่ตัดทองแชมเปญ หรูหราระดับพรีเมียม',
            'font_label' => 'Noto Serif Thai + Playfair',
            'font_family' => "'Noto Serif Thai', 'Playfair Display', serif",
            'font_url' => 'https://fonts.googleapis.com/css2?family=Noto+Serif+Thai:wght@400;600;700;800&family=Playfair+Display:wght@700&display=swap',
            'swatches' => ['#031b16', '#072b23', '#e6c373', '#fef3c7'],
            'bg' => 'radial-gradient(ellipse at top, rgba(230,195,115,.16), transparent 50%), #031b16',
            'card' => '#072b23',
            'card2' => '#04211b',
            'border' => 'rgba(230,195,115,.30)',
            'text' => '#fefce8',
            'muted' => '#a7c4bc',
            'accent' => '#e6c373',
            'accent2' => '#34d399',
            'btn_bg' => 'linear-gradient(135deg,#f3d991,#c59738)',
            'btn_text' => '#031b16',
            'badge_bg' => 'rgba(230,195,115,.15)',
            'badge_text' => '#f3d991',
            'nav_bg' => 'rgba(3,27,22,.92)',
            'is_light' => false,
        ],
        'ed05' => [
            'id' => 'ed05',
            'code' => 'EDITION 05',
            'label' => 'Solar Eclipse Obsidian (ดำ-ส้มเพลิง 3D)',
            'hint' => 'ดำภูเขาไฟตัดแสงสุริยุปราคาสีส้ม-อำพัน ทรงพลังสายครีเอเตอร์',
            'font_label' => 'Kanit + Syne',
            'font_family' => "'Kanit', 'Syne', sans-serif",
            'font_url' => 'https://fonts.googleapis.com/css2?family=Kanit:wght@400;600;700;800&family=Syne:wght@700;800&display=swap',
            'swatches' => ['#0a0705', '#17110d', '#ff5e00', '#ffb703'],
            'bg' => 'radial-gradient(circle at 50% -5%, rgba(255,94,0,.35), transparent 46%), #0a0705',
            'card' => '#17110d',
            'card2' => '#100c09',
            'border' => 'rgba(255,138,0,.28)',
            'text' => '#fff7ed',
            'muted' => '#c7b09e',
            'accent' => '#ff7b1a',
            'accent2' => '#ffb703',
            'btn_bg' => 'linear-gradient(90deg,#ff5e00,#ffb703)',
            'btn_text' => '#0a0705',
            'badge_bg' => 'rgba(255,94,0,.18)',
            'badge_text' => '#fdba74',
            'nav_bg' => 'rgba(10,7,5,.92)',
            'is_light' => false,
        ],
        'ed06' => [
            'id' => 'ed06',
            'code' => 'EDITION 06',
            'label' => 'Arctic Spatial Pearl (เพิร์ลสว่าง visionOS)',
            'hint' => 'สว่างโปร่งแสงสไตล์ visionOS โทนเพิร์ล-ฟ้าไอซ์บลู สบายตา',
            'font_label' => 'Sora + Noto Sans Thai',
            'font_family' => "'Noto Sans Thai', 'Sora', sans-serif",
            'font_url' => 'https://fonts.googleapis.com/css2?family=Noto+Sans+Thai:wght@400;600;700;800&family=Sora:wght@600;800&display=swap',
            'swatches' => ['#eaf2fb', '#ffffff', '#2563eb', '#06b6d4'],
            'bg' => 'linear-gradient(155deg,#e2eefc 0%,#f8fbff 50%,#e0f7fa 100%)',
            'card' => 'rgba(255,255,255,.88)',
            'card2' => 'rgba(241,247,255,.96)',
            'border' => 'rgba(37,99,235,.18)',
            'text' => '#0f172a',
            'muted' => '#475569',
            'accent' => '#2563eb',
            'accent2' => '#0891b2',
            'btn_bg' => 'linear-gradient(90deg,#2563eb,#06b6d4)',
            'btn_text' => '#ffffff',
            'badge_bg' => 'rgba(37,99,235,.10)',
            'badge_text' => '#1d4ed8',
            'nav_bg' => 'rgba(240,247,255,.92)',
            'is_light' => true,
        ],
        'ed07' => [
            'id' => 'ed07',
            'code' => 'EDITION 07',
            'label' => 'Cosmic Nebula AI (เนบิวลาอวกาศ)',
            'hint' => 'อวกาศสีม่วงครามตัดแสงชมพูเนบิวลา ลุค AI ออโตเมชันล้ำสมัย',
            'font_label' => 'Bai Jamjuree + Outfit',
            'font_family' => "'Bai Jamjuree', 'Outfit', sans-serif",
            'font_url' => 'https://fonts.googleapis.com/css2?family=Bai+Jamjuree:wght@400;600;700&family=Outfit:wght@600;800&display=swap',
            'swatches' => ['#080418', '#140d30', '#8b5cf6', '#ec4899'],
            'bg' => 'radial-gradient(circle at 20% 0%, rgba(139,92,246,.32), transparent 45%), radial-gradient(circle at 80% 40%, rgba(236,72,153,.20), transparent 40%), #080418',
            'card' => 'rgba(20,13,48,.84)',
            'card2' => 'rgba(12,8,30,.94)',
            'border' => 'rgba(167,139,250,.28)',
            'text' => '#f5f3ff',
            'muted' => '#b8aee0',
            'accent' => '#c084fc',
            'accent2' => '#f472b6',
            'btn_bg' => 'linear-gradient(90deg,#8b5cf6,#ec4899)',
            'btn_text' => '#ffffff',
            'badge_bg' => 'rgba(139,92,246,.22)',
            'badge_text' => '#e9d5ff',
            'nav_bg' => 'rgba(8,4,24,.92)',
            'is_light' => false,
        ],
        'ed08' => [
            'id' => 'ed08',
            'code' => 'EDITION 08',
            'label' => 'Carbon Titanium Volt (คาร์บอน-โวลต์)',
            'hint' => 'เทาคาร์บอนด้านตัดเขียวโวลต์ (#c8ff00) สปอร์ตดุดันสายความเร็ว',
            'font_label' => 'IBM Plex Sans Thai + Space Grotesk',
            'font_family' => "'IBM Plex Sans Thai', 'Space Grotesk', sans-serif",
            'font_url' => 'https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Thai:wght@400;600;700&family=Space+Grotesk:wght@700&display=swap',
            'swatches' => ['#0d0f12', '#161a20', '#c8ff00', '#ffffff'],
            'bg' => '#0d0f12',
            'card' => '#161a20',
            'card2' => '#101318',
            'border' => '#2a303b',
            'text' => '#f3f4f6',
            'muted' => '#9ca3af',
            'accent' => '#c8ff00',
            'accent2' => '#38bdf8',
            'btn_bg' => '#c8ff00',
            'btn_text' => '#0d0f12',
            'badge_bg' => 'rgba(200,255,0,.14)',
            'badge_text' => '#d9ff4d',
            'nav_bg' => 'rgba(13,15,18,.92)',
            'is_light' => false,
        ],
        'ed09' => [
            'id' => 'ed09',
            'code' => 'EDITION 09',
            'label' => 'Sakura Rose Quartz (โรสควอตซ์)',
            'hint' => 'ชมพูโรสควอตซ์ตัดพลัมเข้ม หรูละมุนสายบิวตี้ แฟชั่น และร้านค้า',
            'font_label' => 'Mitr + Plus Jakarta Sans',
            'font_family' => "'Mitr', 'Plus Jakarta Sans', sans-serif",
            'font_url' => 'https://fonts.googleapis.com/css2?family=Mitr:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;800&display=swap',
            'swatches' => ['#fff5f8', '#ffffff', '#e11d48', '#3b0724'],
            'bg' => 'linear-gradient(180deg,#fff5f8 0%,#ffffff 60%,#fdf2f8 100%)',
            'card' => '#ffffff',
            'card2' => '#fff1f5',
            'border' => '#fbcfe8',
            'text' => '#3b0724',
            'muted' => '#6b2145',
            'accent' => '#e11d48',
            'accent2' => '#db2777',
            'btn_bg' => 'linear-gradient(90deg,#e11d48,#db2777)',
            'btn_text' => '#ffffff',
            'badge_bg' => '#ffe4e6',
            'badge_text' => '#be123c',
            'nav_bg' => 'rgba(255,245,248,.94)',
            'is_light' => true,
        ],
        'ed10' => [
            'id' => 'ed10',
            'code' => 'EDITION 10',
            'label' => 'Bio-Luminescent Matrix (เขียวอควาเรืองแสง)',
            'hint' => 'ดำมรกตลึกตัดเขียวนีออนอควา (#00ffc8) ลุคห้องแล็บอนาคต',
            'font_label' => 'IBM Plex Sans Thai + JetBrains Mono',
            'font_family' => "'IBM Plex Sans Thai', 'JetBrains Mono', monospace",
            'font_url' => 'https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Thai:wght@400;600;700&family=JetBrains+Mono:wght@600;700&display=swap',
            'swatches' => ['#02100e', '#071f1b', '#00ffc8', '#38bdf8'],
            'bg' => 'radial-gradient(circle at 80% 0%, rgba(0,255,200,.18), transparent 42%), #02100e',
            'card' => '#071f1b',
            'card2' => '#041613',
            'border' => 'rgba(0,255,200,.25)',
            'text' => '#ecfdf5',
            'muted' => '#94c9bc',
            'accent' => '#00ffc8',
            'accent2' => '#38bdf8',
            'btn_bg' => '#00ffc8',
            'btn_text' => '#02100e',
            'badge_bg' => 'rgba(0,255,200,.14)',
            'badge_text' => '#00ffc8',
            'nav_bg' => 'rgba(2,16,14,.92)',
            'is_light' => false,
        ],
    ];
}

function la_get_home_layout(): string {
    $layouts = la_home_layouts();
    $jsonFile = __DIR__ . '/home_layout.json';
    if (is_file($jsonFile)) {
        $data = json_decode((string)@file_get_contents($jsonFile), true);
        $val = strtolower(trim((string)($data['home_layout'] ?? '')));
        if ($val !== '' && isset($layouts[$val])) {
            return $val;
        }
    }
    return 'classic';
}

function la_get_password_login_enabled(): bool {
    $jsonFile = __DIR__ . '/home_layout.json';
    if (is_file($jsonFile)) {
        $data = json_decode((string)@file_get_contents($jsonFile), true);
        if (is_array($data) && array_key_exists('password_login_enabled', $data)) {
            return (bool)$data['password_login_enabled'];
        }
    }
    return false;
}

function la_save_password_login_enabled(bool $enabled): bool {
    $jsonFile = __DIR__ . '/home_layout.json';
    $data = [];
    if (is_file($jsonFile)) {
        $prev = json_decode((string)@file_get_contents($jsonFile), true);
        if (is_array($prev)) {
            $data = $prev;
        }
    }
    if (empty($data['home_layout'])) {
        $data['home_layout'] = la_get_home_layout();
    }
    $data['password_login_enabled'] = $enabled;
    $data['updated_at'] = date('c');
    @file_put_contents($jsonFile, json_encode($data, JSON_PRETTY_PRINT));

    $dbPaths = [
        __DIR__ . '/.la-db-restore-latest.db',
        __DIR__ . '/.la-db-restore-d1qyg5az73cs4unx8jl9trbw.db',
    ];
    foreach ($dbPaths as $p) {
        if (is_file($p) && class_exists('SQLite3')) {
            try {
                $db = new SQLite3($p, SQLITE3_OPEN_READWRITE);
                $db->busyTimeout(5000);
                $st = $db->prepare("INSERT INTO settings(key,value) VALUES('password_login_enabled',:v) ON CONFLICT(key) DO UPDATE SET value=excluded.value");
                $st->bindValue(':v', $enabled ? '1' : '0', SQLITE3_TEXT);
                @$st->execute();
                $db->close();
            } catch (\Throwable $e) {}
        }
    }
    return $enabled;
}

function la_save_home_layout(string $layoutId): string {
    $layouts = la_home_layouts();
    $clean = strtolower(trim($layoutId));
    if (!isset($layouts[$clean])) {
        $clean = 'classic';
    }
    $pwEnabled = la_get_password_login_enabled();
    @file_put_contents(
        __DIR__ . '/home_layout.json',
        json_encode([
            'home_layout' => $clean,
            'password_login_enabled' => $pwEnabled,
            'updated_at' => date('c'),
        ], JSON_PRETTY_PRINT)
    );
    $dbPaths = [
        __DIR__ . '/.la-db-restore-latest.db',
        __DIR__ . '/.la-db-restore-d1qyg5az73cs4unx8jl9trbw.db',
    ];
    foreach ($dbPaths as $p) {
        if (is_file($p) && class_exists('SQLite3')) {
            try {
                $db = new SQLite3($p, SQLITE3_OPEN_READWRITE);
                $db->busyTimeout(5000);
                $st = $db->prepare("INSERT INTO settings(key,value) VALUES('home_layout',:v) ON CONFLICT(key) DO UPDATE SET value=excluded.value");
                $st->bindValue(':v', $clean, SQLITE3_TEXT);
                @$st->execute();
                $db->close();
            } catch (\Throwable $e) {}
        }
    }
    return $clean;
}

function la_patch_admin_themes(string $html): string {
    if (stripos($html, 'name="home_layout"') !== false) {
        return $html;
    }
    $layouts = la_home_layouts();
    $active = la_get_home_layout();
    $pwLoginOn = la_get_password_login_enabled();

    ob_start();
    ?>
    <section class="adm-card" style="margin-bottom:18px; padding:18px;">
      <input type="hidden" name="password_login_toggle_present" value="1">
      <div style="display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:14px;">
        <div style="min-width:0; flex:1 1 280px;">
          <h3 style="margin:0 0 6px; font-size:15.5px; line-height:1.4;">🔐 รูปแบบการเข้าสู่ระบบหน้าเว็บ (Google / ชื่อผู้ใช้-รหัสผ่าน)</h3>
          <p class="adm-muted" style="margin:0; font-size:12.5px; line-height:1.6;">
            <?php if ($pwLoginOn): ?>
              <span style="color:#fbbf24; font-weight:700;">● เปิดใช้งานทั้ง Google และช่องใส่ ชื่อผู้ใช้ / รหัสผ่าน</span> — ลูกค้าสามารถเลือกเข้าสู่ระบบได้ทั้ง 2 แบบ
            <?php else: ?>
              <span style="color:#4ade80; font-weight:700;">● โหมด Google 1-Click เท่านั้น (ซ่อนช่องใส่ชื่อผู้ใช้/รหัสผ่าน)</span> — หน้าล็อกอินสะอาด กดเข้าใช้งานได้ใน 1 คลิก
            <?php endif; ?>
          </p>
        </div>
        <div style="display:flex; align-items:center; gap:12px; flex-wrap:wrap;">
          <label style="display:inline-flex; align-items:center; gap:10px; padding:10px 14px; border-radius:12px; cursor:pointer; background:rgba(15,23,42,0.55); border:1px solid <?= $pwLoginOn ? '#fbbf24' : 'rgba(148,163,184,0.28)' ?>; font-size:13px; font-weight:700;">
            <input type="checkbox" name="password_login_enabled" value="1" <?= $pwLoginOn ? 'checked' : '' ?> style="width:18px; height:18px; accent-color:#8ee31f; cursor:pointer;">
            <span>เปิดช่องใส่ User / Pass</span>
          </label>
          <button class="la-btn la-btn-mini" type="submit" name="action" value="save">บันทึกการตั้งค่า</button>
        </div>
      </div>
    </section>

    <section class="adm-card" style="margin-bottom:20px; padding:18px;">
      <div style="display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:10px; margin-bottom:14px;">
        <div>
          <h3 style="margin:0 0 4px; font-size:16px;">✨ เลือกรูปแบบหน้าแรก (ธีมเดิม + 10 Signature Editions ใหม่)</h3>
          <p class="adm-muted" style="margin:0; font-size:12.5px;">สลับได้ทันทีตลอดเวลา และยังคงธีมเดิมปัจจุบันไว้ให้เลือกกลับได้เสมอ กด "ดูตัวอย่าง" เพื่อชมก่อนบันทึก</p>
        </div>
        <button class="la-btn la-btn-mini" type="submit" name="action" value="save">บันทึกการเลือกธีม</button>
      </div>
      <div style="display:grid; grid-template-columns:repeat(auto-fill, minmax(min(240px, 100%), 1fr)); gap:12px;">
        <?php foreach ($layouts as $hl): $isOn = ($active === $hl['id']); $sw = $hl['swatches']; ?>
        <label style="min-width:0; display:flex; flex-direction:column; justify-content:space-between; gap:8px; padding:12px; border-radius:12px; cursor:pointer; border:2px solid <?= $isOn ? '#3b82f6' : 'rgba(148,163,184,0.22)' ?>; background:<?= $isOn ? 'rgba(59,130,246,0.12)' : 'rgba(15,23,42,0.45)' ?>;">
          <div>
            <div style="display:flex; align-items:center; justify-content:space-between; gap:6px; margin-bottom:8px;">
              <span style="display:inline-flex; align-items:center; gap:6px; font-size:11px; font-weight:700;">
                <input type="radio" name="home_layout" value="<?= htmlspecialchars($hl['id']) ?>" <?= $isOn ? 'checked' : '' ?>>
                <span style="padding:2px 8px; border-radius:999px; background:rgba(59,130,246,0.18); color:#93c5fd;"><?= htmlspecialchars($hl['code']) ?></span>
              </span>
              <span style="display:inline-flex; gap:4px;">
                <?php foreach ($sw as $hex): ?>
                <span style="width:12px; height:12px; border-radius:50%; background:<?= htmlspecialchars($hex) ?>; border:1px solid rgba(255,255,255,0.25);"></span>
                <?php endforeach; ?>
              </span>
            </div>
            <div style="height:26px; border-radius:8px; margin-bottom:8px; background:linear-gradient(120deg, <?= htmlspecialchars($sw[0]) ?> 0%, <?= htmlspecialchars($sw[2]) ?> 60%, <?= htmlspecialchars($sw[3]) ?> 100%);"></div>
            <div style="font-weight:700; font-size:13px; margin-bottom:3px;"><?= htmlspecialchars($hl['label']) ?></div>
            <div style="font-size:11.5px; opacity:0.8; line-height:1.45;"><?= htmlspecialchars($hl['hint']) ?></div>
            <div style="font-size:11px; opacity:0.65; margin-top:4px;">Aa <?= htmlspecialchars($hl['font_label']) ?></div>
          </div>
          <div style="display:flex; align-items:center; justify-content:space-between; gap:8px; padding-top:6px; border-top:1px solid rgba(148,163,184,0.15);">
            <span style="font-size:11px; font-weight:700; color:<?= $isOn ? '#4ade80' : '#94a3b8' ?>;"><?= $isOn ? '● กำลังใช้งาน' : 'คลิกเพื่อเลือก' ?></span>
            <a href="/?preview_layout=<?= urlencode($hl['id']) ?>" target="_blank" rel="noopener" class="la-btn la-btn-mini la-btn-ghost" onclick="event.stopPropagation();" style="padding:4px 10px; font-size:11px;">ดูตัวอย่าง ↗</a>
          </div>
        </label>
        <?php endforeach; ?>
      </div>
    </section>
    <?php
    $inject = ob_get_clean();

    $anchor = '<label class="theme-switch-row">';
    $pos = strpos($html, $anchor);
    if ($pos !== false) {
        return substr($html, 0, $pos) . $inject . "\n" . substr($html, $pos);
    }
    return $html;
}

function la_patch_home_signature(string $html, string $layoutId, bool $isPreview = false): string {
    $layouts = la_home_layouts();
    if ($layoutId === 'classic' || !isset($layouts[$layoutId])) {
        return $html;
    }
    $sig = $layouts[$layoutId];

    // Fetch live verified services & stats from Visperhost SQLite
    $services = [];
    $statsClients = 98;
    $statsServices = 5592;
    $dbFile = is_file(__DIR__ . '/.la-db-restore-latest.db')
        ? __DIR__ . '/.la-db-restore-latest.db'
        : __DIR__ . '/.la-db-restore-d1qyg5az73cs4unx8jl9trbw.db';
    if (is_file($dbFile) && class_exists('SQLite3')) {
        try {
            $db = new SQLite3($dbFile, SQLITE3_OPEN_READONLY);
            $statsClients = (int)(@$db->querySingle('SELECT COUNT(*) FROM clients') ?: 98);
            $statsServices = (int)(@$db->querySingle("SELECT COUNT(*) FROM services WHERE status='active'") ?: 5592);
            $res = @$db->query("
                SELECT s.id, s.platform, s.name, s.rate
                FROM services s
                LEFT JOIN (
                    SELECT service_id,
                           SUM(CASE WHEN LOWER(IFNULL(status,'')) = 'completed' THEN 1 ELSE 0 END) AS ok_n,
                           SUM(CASE WHEN LOWER(IFNULL(status,'')) IN ('canceled','cancelled','refunded') THEN 1 ELSE 0 END) AS can_n
                    FROM orders WHERE service_id IS NOT NULL GROUP BY service_id
                ) os ON os.service_id = s.id
                WHERE s.status = 'active'
                  AND UPPER(IFNULL(s.name,'')) NOT LIKE '%HIGH DROP%'
                  AND UPPER(IFNULL(s.name,'')) NOT LIKE '%HUGE DROP%'
                  AND UPPER(IFNULL(s.name,'')) NOT LIKE '%PRANK%'
                  AND s.platform IN ('TikTok','Instagram','Facebook','YouTube','Twitter / X')
                ORDER BY CASE WHEN COALESCE(os.ok_n,0) > 0 AND COALESCE(os.can_n,0) = 0 THEN 0 ELSE 1 END ASC, s.rate ASC
                LIMIT 8
            ");
            if ($res) {
                while ($r = $res->fetchArray(SQLITE3_ASSOC)) {
                    $services[] = $r;
                }
            }
            $db->close();
        } catch (\Throwable $e) {}
    }

    // Extract ALL original homepage sections after the hero (<section class="la-statsbar"> .. #contact)
    $origTailHtml = '';
    if (preg_match('#<main\b[^>]*class="[^"]*la-home[^"]*"[^>]*>(.*?)</main>#s', $html, $mMain)) {
        $mainInner = $mMain[1];
        $tailPos = strpos($mainInner, '<section class="la-statsbar"');
        if ($tailPos === false) {
            $tailPos = strpos($mainInner, 'id="about"');
            if ($tailPos !== false) {
                $tailPos = strrpos(substr($mainInner, 0, $tailPos), '<section');
            }
        }
        if ($tailPos !== false) {
            $origTailHtml = substr($mainInner, $tailPos);
        }
    }

    $bgSolid = $sig['swatches'][0] ?? ($sig['is_light'] ? '#ffffff' : '#080614');
    $svgSurface = $sig['is_light'] ? '#ffffff' : ($sig['swatches'][1] ?? $bgSolid);
    $svgSub = $sig['is_light'] ? $sig['card2'] : 'rgba(255,255,255,0.05)';
    $svgStroke = $sig['border'];
    $cardShadow = $sig['is_light'] ? '0 10px 28px rgba(15,23,42,0.06)' : '0 14px 36px rgba(0,0,0,0.30)';

    ob_start();
    ?>
    <?php if (!empty($sig['font_url'])): ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="<?= htmlspecialchars($sig['font_url']) ?>" rel="stylesheet">
    <?php endif; ?>
    <style>
      .sig-page, .sig-page *, .sig-orig-sections, .sig-orig-sections * { box-sizing: border-box; }
      .sig-page { background: <?= $sig['bg'] ?> !important; color: <?= $sig['text'] ?> !important; font-family: <?= $sig['font_family'] ?> !important; min-height: 100vh; padding: 36px 0 72px; max-width: 100vw; overflow-x: clip; line-height: 1.65; }
      .sig-wrap { max-width: 1180px; width: 100%; margin: 0 auto; padding: 0 22px; display: flex; flex-direction: column; gap: 44px; }
      .sig-preview-bar { background: <?= $sig['card2'] ?>; border: 1px solid <?= $sig['accent'] ?>; border-radius: 16px; padding: 14px 18px; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px; font-size: 13.5px; line-height: 1.5; box-shadow: <?= $cardShadow ?>; }
      .sig-hero { display: grid; grid-template-columns: 1.06fr 0.94fr; gap: 40px; align-items: center; }
      .sig-hero > * { min-width: 0; }
      .sig-badge { display: inline-flex; align-items: center; gap: 8px; padding: 7px 15px; border-radius: 999px; font-size: 12.5px; font-weight: 700; line-height: 1.4; background: <?= $sig['badge_bg'] ?>; color: <?= $sig['badge_text'] ?>; border: 1px solid <?= $sig['border'] ?>; margin-bottom: 18px; max-width: 100%; flex-wrap: wrap; }
      .sig-dot { width: 8px; height: 8px; border-radius: 50%; background: <?= $sig['accent'] ?>; display: inline-block; flex-shrink: 0; }
      .sig-h1 { font-size: clamp(1.85rem, 4vw, 3.05rem); font-weight: 800; line-height: 1.28; margin: 0 0 18px; letter-spacing: -0.01em; color: <?= $sig['text'] ?>; word-break: break-word; }
      .sig-h1 span { color: <?= $sig['accent'] ?>; }
      .sig-lead { font-size: 15.5px; line-height: 1.75; color: <?= $sig['muted'] ?>; margin: 0 0 26px; max-width: 560px; }
      .sig-actions { display: flex; flex-wrap: wrap; gap: 12px; margin-bottom: 26px; }
      .sig-btn-pri { display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 13px 24px; min-height: 46px; border-radius: 14px; font-weight: 700; font-size: 14.5px; line-height: 1.3; text-decoration: none; background: <?= $sig['btn_bg'] ?>; color: <?= $sig['btn_text'] ?> !important; border: none; cursor: pointer; text-align: center; transition: transform .15s ease, opacity .15s ease; }
      .sig-btn-pri:hover { transform: translateY(-1px); opacity: .94; }
      .sig-btn-sec { display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 13px 20px; min-height: 46px; border-radius: 14px; font-weight: 700; font-size: 14.5px; line-height: 1.3; text-decoration: none; background: <?= $sig['card'] ?>; color: <?= $sig['text'] ?> !important; border: 1px solid <?= $sig['border'] ?>; cursor: pointer; text-align: center; transition: border-color .15s ease, transform .15s ease; }
      .sig-btn-sec:hover { border-color: <?= $sig['accent'] ?>; transform: translateY(-1px); }
      .sig-stats { display: grid; grid-template-columns: repeat(3, 1fr); gap: 14px; }
      .sig-stat { background: <?= $sig['card'] ?>; border: 1px solid <?= $sig['border'] ?>; border-radius: 16px; padding: 16px 16px; min-width: 0; box-shadow: <?= $cardShadow ?>; }
      .sig-stat small { display: block; font-size: 12.5px; line-height: 1.45; color: <?= $sig['muted'] ?>; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
      .sig-stat strong { display: block; font-size: 20px; font-weight: 800; line-height: 1.3; margin-top: 4px; color: <?= $sig['accent'] ?>; }
      .sig-card { background: <?= $sig['card'] ?>; border: 1px solid <?= $sig['border'] ?>; border-radius: 22px; padding: 26px; backdrop-filter: blur(14px); min-width: 0; box-shadow: <?= $cardShadow ?>; }
      .sig-tabs { display: inline-flex; flex-wrap: nowrap; gap: 6px; padding: 5px; border-radius: 14px; background: <?= $sig['card2'] ?>; border: 1px solid <?= $sig['border'] ?>; overflow-x: auto; max-width: 100%; -webkit-overflow-scrolling: touch; scrollbar-width: none; }
      .sig-tabs::-webkit-scrollbar, .sig-filters::-webkit-scrollbar { display: none; }
      .sig-tab { padding: 9px 15px; min-height: 40px; border-radius: 10px; font-size: 13.5px; font-weight: 700; line-height: 1.3; border: none; cursor: pointer; background: transparent; color: <?= $sig['muted'] ?>; white-space: nowrap; flex-shrink: 0; transition: color .15s ease; }
      .sig-tab:hover { color: <?= $sig['text'] ?>; }
      .sig-tab.is-on { background: <?= $sig['btn_bg'] ?>; color: <?= $sig['btn_text'] ?>; }
      .sig-hub-grid { display: grid; grid-template-columns: 1.4fr 1.1fr 0.95fr; gap: 18px; align-items: center; }
      .sig-hub-grid > * { min-width: 0; }
      .sig-input { width: 100%; padding: 11px 14px; min-height: 46px; border-radius: 12px; background: <?= $sig['card2'] ?>; border: 1px solid <?= $sig['border'] ?>; color: <?= $sig['text'] ?>; font-family: inherit; font-size: 14px; line-height: 1.45; }
      .sig-input option { background-color: <?= $bgSolid ?>; color: <?= $sig['text'] ?>; }
      .sig-filters { display: flex; flex-wrap: nowrap; gap: 8px; overflow-x: auto; max-width: 100%; padding-bottom: 4px; -webkit-overflow-scrolling: touch; scrollbar-width: none; }
      .sig-filter { padding: 8px 16px; min-height: 38px; border-radius: 999px; font-size: 13px; font-weight: 700; line-height: 1.3; border: 1px solid <?= $sig['border'] ?>; background: <?= $sig['card'] ?>; color: <?= $sig['text'] ?>; cursor: pointer; white-space: nowrap; flex-shrink: 0; transition: border-color .15s ease; }
      .sig-filter:hover { border-color: <?= $sig['accent'] ?>; }
      .sig-filter.is-on { background: <?= $sig['btn_bg'] ?>; color: <?= $sig['btn_text'] ?>; border-color: transparent; }
      .sig-svc-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; }
      .sig-svc-card { background: <?= $sig['card'] ?>; border: 1px solid <?= $sig['border'] ?>; border-radius: 18px; padding: 18px; display: flex; flex-direction: column; justify-content: space-between; gap: 12px; min-width: 0; word-break: break-word; box-shadow: <?= $cardShadow ?>; transition: border-color .15s ease, transform .15s ease; }
      .sig-svc-card:hover { border-color: <?= $sig['accent'] ?>; transform: translateY(-2px); }
      .sig-svc-title { font-weight: 700; font-size: 13.5px; line-height: 1.55; color: <?= $sig['text'] ?>; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; min-height: 3.1em; }
      .sig-eco { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; }
      .sig-eco .sig-card { padding: 22px; display: flex; flex-direction: column; gap: 8px; }
      .sig-faq details { background: <?= $sig['card'] ?>; border: 1px solid <?= $sig['border'] ?>; border-radius: 16px; padding: 16px 20px; margin-bottom: 12px; box-shadow: <?= $cardShadow ?>; }
      .sig-faq summary { font-weight: 700; font-size: 14.5px; line-height: 1.5; cursor: pointer; color: <?= $sig['text'] ?>; }
      .sig-faq p { margin: 10px 0 0; font-size: 13.5px; color: <?= $sig['muted'] ?>; line-height: 1.75; }
      .sig-hidden { display: none !important; }
      @media (max-width: 1024px) {
        .sig-svc-grid { grid-template-columns: repeat(2, 1fr); }
      }
      @media (max-width: 900px) {
        .sig-hero { grid-template-columns: 1fr; gap: 26px; }
        .sig-eco { grid-template-columns: repeat(2, 1fr); }
      }
      @media (max-width: 820px) {
        .sig-hub-grid { grid-template-columns: 1fr; gap: 14px; }
      }
      @media (max-width: 640px) {
        .sig-page { padding: 20px 0 52px; }
        .sig-wrap { padding: 0 16px; gap: 28px; }
        .sig-card { padding: 18px; border-radius: 18px; }
        .sig-h1 { font-size: clamp(1.65rem, 6.8vw, 2.25rem); line-height: 1.3; margin-bottom: 14px; }
        .sig-lead { font-size: 14.5px; line-height: 1.7; margin-bottom: 20px; }
        .sig-tabs { width: 100%; }
        .sig-input { font-size: 16px; }
        .sig-stats { gap: 10px; }
        .sig-stat { padding: 12px 10px; border-radius: 14px; }
        .sig-stat small { font-size: 11.5px; }
        .sig-stat strong { font-size: 16px; }
        .sig-svc-grid { grid-template-columns: 1fr; gap: 12px; }
        .sig-svc-title { min-height: auto; }
        .sig-eco { grid-template-columns: 1fr; gap: 12px; }
      }
      @media (max-width: 480px) {
        .sig-actions { flex-direction: column; }
        .sig-actions .sig-btn-pri, .sig-actions .sig-btn-sec { width: 100%; }
        .sig-preview-bar { font-size: 12.5px; padding: 12px 14px; }
        .sig-preview-bar a { flex: 1; text-align: center; }
      }
    </style>

    <main class="sig-page">
      <div class="sig-wrap">
        <?php if ($isPreview): ?>
        <div class="sig-preview-bar">
          <div><strong>โหมดดูตัวอย่างธีม:</strong> <?= htmlspecialchars($sig['code']) ?> — <?= htmlspecialchars($sig['label']) ?> (<?= htmlspecialchars($sig['font_label']) ?>)</div>
          <div style="display:flex; gap:10px;">
            <a class="sig-btn-sec" style="padding:7px 14px; font-size:12px;" href="/admin/appearance/themes">← กลับไปหน้าเลือกธีมแอดมิน</a>
            <a class="sig-btn-pri" style="padding:7px 14px; font-size:12px;" href="/">ดูธีมที่ใช้งานจริง</a>
          </div>
        </div>
        <?php endif; ?>

        <section class="sig-hero">
          <div>
            <div class="sig-badge"><span class="sig-dot"></span> ระบบออโต้ 24 ชม. · คัดเฉพาะบริการใช้ได้จริง <?= number_format($statsServices) ?> รายการ</div>
            <h1 class="sig-h1">ปั้นยอดวิว ไลก์ ผู้ติดตาม<br><span>เห็นผลจริง ออโต้ใน 10 วิ</span></h1>
            <p class="sig-lead">แพลตฟอร์มเพิ่มยอดโซเชียลครบวงจรสำหรับครีเอเตอร์ ร้านค้า และตัวแทน API เติมเงินสแกน QR PromptPay เข้ากระเป๋าใน 5 วินาที ไม่ขอรหัสผ่าน พร้อมคืนเงินอัตโนมัติ</p>
            <div class="sig-actions">
              <a class="sig-btn-pri" href="/google-login">เข้าสู่ระบบด้วย Google ทันที →</a>
              <a class="sig-btn-sec" href="/signin">เข้าสู่ระบบ</a>
              <a class="sig-btn-sec" href="/services">ดูราคาทั้งหมด</a>
            </div>
            <div class="sig-stats">
              <div class="sig-stat"><small>เริ่มต้น / 1,000</small><strong>฿1.31</strong></div>
              <div class="sig-stat"><small>ตรวจสลิป QR</small><strong>5 วินาที</strong></div>
              <div class="sig-stat"><small>สมาชิกใช้งาน</small><strong><?= number_format($statsClients) ?>+</strong></div>
            </div>
          </div>

          <div>
            <svg viewBox="0 0 460 285" style="width:100%; height:auto; display:block; filter:drop-shadow(0 20px 40px rgba(0,0,0,0.22));" xmlns="http://www.w3.org/2000/svg">
              <defs>
                <linearGradient id="sigGlow" x1="0" y1="0" x2="1" y2="1"><stop offset="0%" stop-color="<?= $sig['accent'] ?>" stop-opacity="0.35"/><stop offset="100%" stop-color="<?= $sig['accent2'] ?>" stop-opacity="0.06"/></linearGradient>
                <linearGradient id="sigLine" x1="0" y1="0" x2="1" y2="0"><stop offset="0%" stop-color="<?= $sig['accent'] ?>"/><stop offset="100%" stop-color="<?= $sig['accent2'] ?>"/></linearGradient>
                <linearGradient id="sigArea" x1="0" y1="0" x2="0" y2="1"><stop offset="0%" stop-color="<?= $sig['accent'] ?>" stop-opacity="0.36"/><stop offset="100%" stop-color="<?= $sig['accent'] ?>" stop-opacity="0.0"/></linearGradient>
              </defs>
              <rect x="6" y="6" width="448" height="273" rx="22" fill="<?= $svgSurface ?>" stroke="<?= $svgStroke ?>" stroke-width="1.5"/>
              <circle cx="385" cy="52" r="78" fill="url(#sigGlow)"/>
              <circle cx="30" cy="32" r="5" fill="#ef4444"/><circle cx="46" cy="32" r="5" fill="#f59e0b"/><circle cx="62" cy="32" r="5" fill="#22c55e"/>
              <rect x="86" y="23" width="160" height="18" rx="9" fill="<?= $svgSub ?>"/>
              <text x="100" y="36" fill="<?= $sig['muted'] ?>" font-size="10" font-weight="600">REAL-TIME GROWTH ENGINE</text>
              <rect x="350" y="21" width="86" height="22" rx="11" fill="<?= $sig['badge_bg'] ?>"/>
              <text x="364" y="36" fill="<?= $sig['accent'] ?>" font-size="10" font-weight="700">● 24/7 AUTO</text>
              <path d="M 28 214 C 80 208, 110 176, 160 166 C 210 156, 245 112, 300 96 C 345 83, 385 68, 428 56 L 428 218 L 28 218 Z" fill="url(#sigArea)"/>
              <path d="M 28 214 C 80 208, 110 176, 160 166 C 210 156, 245 112, 300 96 C 345 83, 385 68, 428 56" fill="none" stroke="url(#sigLine)" stroke-width="3.5" stroke-linecap="round"/>
              <circle cx="428" cy="56" r="6" fill="<?= $sig['accent'] ?>"/>
              <rect x="26" y="64" width="174" height="64" rx="14" fill="<?= $svgSub ?>" stroke="<?= $svgStroke ?>" stroke-width="1"/>
              <text x="40" y="86" fill="<?= $sig['muted'] ?>" font-size="11" font-weight="600">TikTok Views Delivered</text>
              <text x="40" y="112" fill="<?= $sig['text'] ?>" font-size="20" font-weight="800">+52,400</text>
              <text x="138" y="111" fill="<?= $sig['accent'] ?>" font-size="11" font-weight="700">100%</text>
              <rect x="256" y="130" width="174" height="60" rx="14" fill="<?= $svgSub ?>" stroke="<?= $svgStroke ?>" stroke-width="1"/>
              <text x="270" y="152" fill="<?= $sig['muted'] ?>" font-size="11" font-weight="600">Auto-Refill &amp; Refund</text>
              <text x="270" y="175" fill="<?= $sig['text'] ?>" font-size="15" font-weight="800">รับประกันเติม 30 วัน</text>
              <rect x="26" y="230" width="408" height="32" rx="10" fill="<?= $svgSub ?>"/>
              <text x="40" y="250" fill="<?= $sig['text'] ?>" font-size="11" font-weight="700">LIKES-AUTO ENGINE</text>
              <text x="168" y="250" fill="<?= $sig['muted'] ?>" font-size="11">ส่งงานอัตโนมัติทันที · คัดบริการเสียออกแล้ว</text>
            </svg>
          </div>
        </section>

        <!-- 3-in-1 Hub -->
        <section class="sig-card">
          <div style="display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:12px; margin-bottom:18px;">
            <div style="font-size:16px; font-weight:800;">⚡ ศูนย์คำสั่งอัตโนมัติ (คำนวณราคา · เช็กออเดอร์ · เติมเงิน QR)</div>
            <div class="sig-tabs" id="sigHubTabs">
              <button type="button" class="sig-tab is-on" data-tab="calc">⚡ คำนวณราคาสด</button>
              <button type="button" class="sig-tab" data-tab="track">🔎 เช็กสถานะออเดอร์</button>
              <button type="button" class="sig-tab" data-tab="qr">💳 เติมเงิน QR</button>
            </div>
          </div>
          <div id="sigPanelCalc" class="sig-hub-grid">
            <div>
              <label style="display:block; font-size:12px; color:<?= $sig['muted'] ?>; margin-bottom:6px;">เลือกบริการยอดนิยม</label>
              <select id="sigCalcSvc" class="sig-input">
                <option value="1.31|3463">🎵 TikTok เพิ่มวิวไว 10M/วัน (฿1.31 / 1K)</option>
                <option value="2.01|3431">🎵 TikTok วิวรับประกัน 30 วัน (฿2.01 / 1K)</option>
                <option value="8.60|1386">📸 Instagram ไลก์ประกัน 30 วัน (฿8.60 / 1K)</option>
                <option value="28.03|323">📘 Facebook ไลก์เพจ + ฟอล (฿28.03 / 1K)</option>
                <option value="10.95|4126">𝕏 Twitter / X รีทวีตใช้ได้จริง (฿10.95 / 1K)</option>
              </select>
            </div>
            <div>
              <div style="display:flex; justify-content:space-between; font-size:12px; margin-bottom:8px;">
                <span style="color:<?= $sig['muted'] ?>;">จำนวนที่ต้องการ</span>
                <strong id="sigCalcQtyLbl" style="color:<?= $sig['accent'] ?>;">10,000</strong>
              </div>
              <input id="sigCalcQty" type="range" min="1000" max="100000" step="1000" value="10000" style="width:100%; accent-color:<?= $sig['accent'] ?>;">
            </div>
            <div style="background:<?= $sig['card2'] ?>; border:1px solid <?= $sig['border'] ?>; border-radius:14px; padding:12px 14px; display:flex; align-items:center; justify-content:space-between; gap:10px;">
              <div>
                <div style="font-size:11px; color:<?= $sig['muted'] ?>;">ราคารวมสุทธิ</div>
                <div id="sigCalcPrice" style="font-size:20px; font-weight:800; color:<?= $sig['accent'] ?>;">฿13.10</div>
              </div>
              <a id="sigCalcGo" href="/neworder?sid=3463" class="sig-btn-pri" style="padding:10px 16px; font-size:13px;">สั่งเลย →</a>
            </div>
          </div>
          <div id="sigPanelTrack" class="sig-hidden" style="display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:14px;">
            <div>
              <div style="font-size:14px; font-weight:700; margin-bottom:4px;">ตรวจสอบความคืบหน้าออเดอร์แบบเรียลไทม์</div>
              <div style="font-size:13px; color:<?= $sig['muted'] ?>;">ดูจำนวนเริ่มนับ คงเหลือ และสถานะจาก API ตลอด 24 ชม.</div>
            </div>
            <a href="/orders" class="sig-btn-pri">เปิดหน้าติดตามออเดอร์ →</a>
          </div>
          <div id="sigPanelQr" class="sig-hidden" style="display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:14px;">
            <div>
              <div style="font-size:14px; font-weight:700; margin-bottom:4px;">สแกน QR PromptPay ตรวจสลิปอัตโนมัติใน 5 วินาที</div>
              <div style="font-size:13px; color:<?= $sig['muted'] ?>;">รองรับทุกธนาคารไทย ฟรีค่าธรรมเนียม พร้อมโบนัสเครดิตเพิ่มอัตโนมัติ</div>
            </div>
            <a href="/addfunds" class="sig-btn-pri">ไปหน้าเติมเงิน QR ทันที →</a>
          </div>
        </section>

        <!-- Verified Services -->
        <section>
          <div style="display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:12px; margin-bottom:14px;">
            <div>
              <h2 style="font-size:20px; font-weight:800; margin:0 0 4px;">🔥 บริการคัดเกรด ใช้ได้จริง 100%</h2>
              <p style="font-size:13px; color:<?= $sig['muted'] ?>; margin:0;">คัดบริการที่โดนยกเลิกบ่อยออกอัตโนมัติ เหลือเฉพาะตัวที่เสถียรที่สุด</p>
            </div>
            <div class="sig-filters" id="sigSvcFilters">
              <button type="button" class="sig-filter is-on" data-plat="">ทั้งหมด</button>
              <button type="button" class="sig-filter" data-plat="TikTok">🎵 TikTok</button>
              <button type="button" class="sig-filter" data-plat="Instagram">📸 Instagram</button>
              <button type="button" class="sig-filter" data-plat="Facebook">📘 Facebook</button>
              <button type="button" class="sig-filter" data-plat="YouTube">▶️ YouTube</button>
            </div>
          </div>
          <div class="sig-svc-grid" id="sigSvcGrid">
            <?php foreach ($services as $item):
              $rawName = trim((string)$item['name']);
              $dispName = mb_strlen($rawName) > 58 ? mb_substr($rawName, 0, 56) . '…' : $rawName;
            ?>
            <div class="sig-svc-card">
              <div style="display:flex; justify-content:space-between; align-items:center; font-size:12px; gap:8px;">
                <span style="padding:4px 10px; border-radius:999px; font-weight:700; background:<?= $sig['badge_bg'] ?>; color:<?= $sig['badge_text'] ?>;"><?= htmlspecialchars((string)$item['platform']) ?></span>
                <span style="color:<?= $sig['muted'] ?>; font-weight:600;">#<?= (int)$item['id'] ?></span>
              </div>
              <div class="sig-svc-title"><?= htmlspecialchars($dispName) ?></div>
              <div style="display:flex; justify-content:space-between; align-items:center; padding-top:8px; border-top:1px solid <?= $sig['border'] ?>; gap:8px;">
                <strong style="font-size:17px; color:<?= $sig['accent'] ?>;">฿<?= number_format((float)$item['rate'], 2) ?> <small style="font-size:11px; color:<?= $sig['muted'] ?>; font-weight:400;">/1K</small></strong>
                <a href="/neworder?sid=<?= (int)$item['id'] ?>" class="sig-btn-pri" style="padding:8px 14px; min-height:36px; font-size:12.5px;">สั่งเลย</a>
              </div>
            </div>
            <?php endforeach; ?>
          </div>
        </section>

        <!-- Ecosystem + FAQ -->
        <section class="sig-eco">
          <div class="sig-card"><div style="font-weight:800; font-size:14.5px; color:<?= $sig['accent'] ?>; line-height:1.4;">💳 เติมเงิน QR ออโต้ 5 วิ</div><div style="font-size:13px; color:<?= $sig['muted'] ?>; line-height:1.65;">รองรับทุกธนาคารไทย ตรวจสลิปเข้าทันที ไม่มีค่าธรรมเนียม</div></div>
          <div class="sig-card"><div style="font-weight:800; font-size:14.5px; color:<?= $sig['accent'] ?>; line-height:1.4;">🛡️ คืนเงินอัตโนมัติ 100%</div><div style="font-size:13px; color:<?= $sig['muted'] ?>; line-height:1.65;">หากออเดอร์ถูกยกเลิกหรือส่งไม่ครบ คืนเครดิตเข้ากระเป๋าทันที</div></div>
          <div class="sig-card"><div style="font-weight:800; font-size:14.5px; color:<?= $sig['accent'] ?>; line-height:1.4;">🎬 LikesAuto Studio</div><div style="font-size:13px; color:<?= $sig['muted'] ?>; line-height:1.65;">เชื่อมต่อระบบสร้างคลิปและดันยอดโซเชียลครบจบในบัญชีเดียว</div></div>
          <div class="sig-card"><div style="font-weight:800; font-size:14.5px; color:<?= $sig['accent'] ?>; line-height:1.4;">🌐 API v2 &amp; เปิดเว็บลูก</div><div style="font-size:13px; color:<?= $sig['muted'] ?>; line-height:1.65;">รองรับตัวแทนเชื่อมต่อ <a href="/api" style="color:<?= $sig['accent'] ?>; font-weight:700;">API</a> หรือ <a href="/panels" style="color:<?= $sig['accent'] ?>; font-weight:700;">เปิดเว็บลูก</a></div></div>
        </section>

        <section class="sig-faq">
          <h3 style="font-size:18px; font-weight:800; line-height:1.4; margin:0 0 14px;">❓ คำถามที่พบบ่อย</h3>
          <details open><summary>ต้องให้รหัสผ่านบัญชีโซเชียลไหม?</summary><p>ไม่ต้องครับ ใช้เพียงลิงก์โพสต์หรือลิงก์ช่องที่เป็นสาธารณะ ปลอดภัย 100%</p></details>
          <details><summary>เติมเงินแล้วรอนานไหม?</summary><p>สแกน QR PromptPay ตรวจสลิปอัตโนมัติเข้ากระเป๋าใน 5 วินาทีตลอด 24 ชม.</p></details>
          <details><summary>ถ้าออเดอร์โดนยกเลิกจะได้เงินคืนไหม?</summary><p>ระบบคืนเงินเข้ากระเป๋าเครดิตให้อัตโนมัติเต็มจำนวน (หรือตามส่วนที่เหลือ) ทันทีครับ</p></details>
        </section>
      </div>

      <?php if ($origTailHtml !== ''): ?>
      <div class="sig-orig-sections" style="margin-top:28px;">
        <?= $origTailHtml ?>
      </div>
      <?php endif; ?>
    </main>

    <script>
    (function(){
      var tabs = document.querySelectorAll('#sigHubTabs .sig-tab');
      var pCalc = document.getElementById('sigPanelCalc'), pTrack = document.getElementById('sigPanelTrack'), pQr = document.getElementById('sigPanelQr');
      tabs.forEach(function(btn){
        btn.addEventListener('click', function(){
          tabs.forEach(function(b){ b.classList.remove('is-on'); });
          btn.classList.add('is-on');
          var t = btn.getAttribute('data-tab');
          pCalc.classList.toggle('sig-hidden', t !== 'calc');
          pTrack.classList.toggle('sig-hidden', t !== 'track');
          pQr.classList.toggle('sig-hidden', t !== 'qr');
        });
      });
      var svcSel = document.getElementById('sigCalcSvc'), qtyInp = document.getElementById('sigCalcQty'), qtyLbl = document.getElementById('sigCalcQtyLbl'), priceEl = document.getElementById('sigCalcPrice'), goBtn = document.getElementById('sigCalcGo');
      function recalc(){
        if (!svcSel || !qtyInp) return;
        var p = svcSel.value.split('|'), rate = parseFloat(p[0] || '1.31'), sid = p[1] || '3463', qty = parseInt(qtyInp.value || '10000', 10);
        qtyLbl.textContent = qty.toLocaleString();
        priceEl.textContent = '฿' + ((qty / 1000) * rate).toFixed(2);
        if (goBtn) goBtn.href = '/neworder?sid=' + encodeURIComponent(sid);
      }
      if (svcSel && qtyInp) { svcSel.addEventListener('change', recalc); qtyInp.addEventListener('input', recalc); recalc(); }
      var filters = document.querySelectorAll('#sigSvcFilters .sig-filter'), grid = document.getElementById('sigSvcGrid');
      function esc(s){ return String(s || '').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;'); }
      filters.forEach(function(btn){
        btn.addEventListener('click', function(){
          filters.forEach(function(b){ b.classList.remove('is-on'); });
          btn.classList.add('is-on');
          var plat = btn.getAttribute('data-plat') || '';
          fetch('/shop/services.json?platform=' + encodeURIComponent(plat) + '&limit=8')
            .then(function(r){ return r.json(); })
            .then(function(data){
              var items = (data && data.items) || [];
              if (!items.length || !grid) return;
              grid.innerHTML = items.map(function(it){
                var badge = esc((it.bits && it.bits[0]) ? it.bits[0] : (it.platform || 'SMM'));
                var nm = esc(it.name_short || it.name || '');
                return '<div class="sig-svc-card"><div style="display:flex; justify-content:space-between; align-items:center; font-size:12px; gap:8px;"><span style="padding:4px 10px; border-radius:999px; font-weight:700; background:<?= $sig['badge_bg'] ?>; color:<?= $sig['badge_text'] ?>;">' + badge + '</span><span style="color:<?= $sig['muted'] ?>; font-weight:600;">#' + parseInt(it.id, 10) + '</span></div><div class="sig-svc-title">' + nm + '</div><div style="display:flex; justify-content:space-between; align-items:center; padding-top:8px; border-top:1px solid <?= $sig['border'] ?>; gap:8px;"><strong style="font-size:17px; color:<?= $sig['accent'] ?>;">฿' + Number(it.rate || 0).toFixed(2) + ' <small style="font-size:11px; color:<?= $sig['muted'] ?>; font-weight:400;">/1K</small></strong><a href="/neworder?sid=' + parseInt(it.id, 10) + '" class="sig-btn-pri" style="padding:8px 14px; min-height:36px; font-size:12.5px;">สั่งเลย</a></div></div>';
              }).join('');
            }).catch(function(){});
        });
      });
    })();
    </script>
    <?php
    $replacement = ob_get_clean();

    // Replace <main class="la-home ...">...</main> inside original homepage HTML
    $patched = preg_replace('#<main\b[^>]*class="[^"]*la-home[^"]*"[^>]*>.*?</main>#s', $replacement, $html, 1);
    return is_string($patched) ? $patched : $html;
}

function la_inject_global_signature_theme(string $html, string $layoutId): string {
    $layouts = la_home_layouts();
    if ($layoutId === 'classic' || !isset($layouts[$layoutId])) {
        return $html;
    }
    if (stripos($html, 'id="la-sig-global-theme"') !== false) {
        return $html;
    }
    $sig = $layouts[$layoutId];
    $navBg = $sig['nav_bg'] ?? ($sig['is_light'] ? 'rgba(255,255,255,0.94)' : 'rgba(6,10,20,0.92)');
    $footBg = $sig['card2'];
    $bgSolid = $sig['swatches'][0] ?? ($sig['is_light'] ? '#ffffff' : '#080614');
    $cardShadow = $sig['is_light'] ? '0 10px 28px rgba(15,23,42,0.06)' : '0 14px 36px rgba(0,0,0,0.28)';

    $fontLinks = '';
    if (!empty($sig['font_url'])) {
        $fontLinks .= '<link rel="preconnect" href="https://fonts.googleapis.com">' . "\n";
        $fontLinks .= '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>' . "\n";
        $fontLinks .= '<link href="' . htmlspecialchars($sig['font_url'], ENT_QUOTES) . '" rel="stylesheet">' . "\n";
    }

    $css = <<<CSS
<style id="la-sig-global-theme">
  :root,
  html,
  html[data-la-pack],
  html[data-la-pack="peak"],
  html[data-la-pack="violet"],
  html[data-la-pack="navy"],
  html[data-la-pack="light"],
  html.la-light,
  body,
  body.la-theme {
    --bg: {$bgSolid} !important;
    --la-bg: {$bgSolid} !important;
    --body-bg: {$bgSolid} !important;
    --card: {$sig['card']} !important;
    --la-card: {$sig['card']} !important;
    --card-bg: {$sig['card']} !important;
    --surface: {$sig['card2']} !important;
    --la-surface: {$sig['card2']} !important;
    --text: {$sig['text']} !important;
    --la-text: {$sig['text']} !important;
    --text-primary: {$sig['text']} !important;
    --ink: {$sig['text']} !important;
    --muted: {$sig['muted']} !important;
    --la-muted: {$sig['muted']} !important;
    --text-secondary: {$sig['muted']} !important;
    --ink-dim: {$sig['muted']} !important;
    --accent: {$sig['accent']} !important;
    --la-accent: {$sig['accent']} !important;
    --accent2: {$sig['accent2']} !important;
    --la-accent2: {$sig['accent2']} !important;
    --cyan: {$sig['accent']} !important;
    --la-cyan: {$sig['accent']} !important;
    --violet: {$sig['accent']} !important;
    --pink: {$sig['accent2']} !important;
    --primary-color: {$sig['accent']} !important;
    --primary-color-dark: {$sig['accent2']} !important;
    --primary-gradient: {$sig['btn_bg']} !important;
    --grad: {$sig['btn_bg']} !important;
    --grad-text: {$sig['btn_bg']} !important;
    --btn-text: {$sig['btn_text']} !important;
    --stroke: {$sig['border']} !important;
    --la-stroke: {$sig['border']} !important;
    --border-color: {$sig['border']} !important;
    --soft: {$sig['badge_bg']} !important;
    --la-soft: {$sig['badge_bg']} !important;
    --nav: {$navBg} !important;
    --nav-scrolled: {$navBg} !important;
    --foot: {$footBg} !important;
  }

  /* Hide old Peakerr background blobs so Signature background shines cleanly */
  .la-fx, .la-fx .blob, .la-fx .la-glow {
    display: none !important;
  }

  html, body, body.la-theme, body.la-dash, .la-dash-main, .la-dash-body {
    background: {$sig['bg']} !important;
    background-attachment: fixed !important;
    color: {$sig['text']} !important;
    font-family: {$sig['font_family']} !important;
    max-width: 100vw !important;
    overflow-x: clip !important;
  }
  @media (max-width: 768px) {
    /* Prevent iOS Safari fixed-background zoom glitch & guarantee 100% mobile fit */
    html, body, body.la-theme, body.la-dash, .la-dash-main, .la-dash-body {
      background-attachment: scroll !important;
    }
    .la-wrap, .sig-orig-sections .la-wrap {
      padding-left: 14px !important;
      padding-right: 14px !important;
      max-width: 100% !important;
    }
    .la-table-wrap, table {
      max-width: 100% !important;
    }
    header.la-header .la-header-inner {
      padding-left: 12px !important;
      padding-right: 12px !important;
      gap: 8px !important;
    }
    footer.la-footer .la-foot-shell {
      padding-left: 14px !important;
      padding-right: 14px !important;
    }
    input.la-input, select.la-input, textarea.la-input {
      font-size: 16px !important;
    }
  }

  /* ── HEADER / NAVBAR / DASHBOARD TOPBAR / MOBILE DRAWER ── */
  header.la-header,
  header.la-header--fz,
  header.la-header.is-scrolled,
  header.la-dash-top,
  .la-header,
  .la-dash-top {
    background: {$navBg} !important;
    color: {$sig['text']} !important;
    border-bottom: 1px solid {$sig['border']} !important;
    backdrop-filter: blur(18px) !important;
    -webkit-backdrop-filter: blur(18px) !important;
    font-family: {$sig['font_family']} !important;
  }
  .la-progress {
    background: {$sig['btn_bg']} !important;
  }
  .la-brand-mark, .pk-brand-mark {
    background: {$sig['btn_bg']} !important;
    color: {$sig['btn_text']} !important;
    box-shadow: 0 4px 16px {$sig['badge_bg']} !important;
  }
  .la-brand-text, .pk-brand-text {
    color: {$sig['text']} !important;
    font-family: {$sig['font_family']} !important;
  }
  .la-brand-text span, .pk-brand-text span {
    color: {$sig['accent']} !important;
  }
  .la-iconbtn, .la-menu-btn, .la-dash-menu, .la-dash-ico {
    background: {$sig['card']} !important;
    color: {$sig['text']} !important;
    border: 1px solid {$sig['border']} !important;
  }
  .la-nav-login, header a:not(.la-btn):not(.pk-signup-btn) {
    color: {$sig['text']} !important;
  }
  .la-nav-login:hover, header a:not(.la-btn):not(.pk-signup-btn):hover {
    color: {$sig['accent']} !important;
  }
  .la-dash-bal, .la-dash-av {
    background: {$sig['badge_bg']} !important;
    color: {$sig['accent']} !important;
    border: 1px solid {$sig['border']} !important;
  }

  /* Mobile Drawer & Customer Dashboard Sidebar */
  #laNav, .la-nav, .la-drawer, .la-drawer-panel, .la-side, aside.la-side {
    background: {$footBg} !important;
    color: {$sig['text']} !important;
    border-color: {$sig['border']} !important;
    font-family: {$sig['font_family']} !important;
  }
  #laNav a, .la-nav a, .la-side a {
    color: {$sig['text']} !important;
  }
  #laNav a:hover, #laNav a.is-on, .la-side a:hover, .la-side a.is-on {
    background: {$sig['badge_bg']} !important;
    color: {$sig['accent']} !important;
  }

  /* ── FOOTER (ENTIRE SITE FOOTER + CTA BANNER + LINKS + COPYRIGHT) ── */
  footer.la-footer, #site-footer, footer {
    background: {$footBg} !important;
    color: {$sig['text']} !important;
    border-top: 1px solid {$sig['border']} !important;
    font-family: {$sig['font_family']} !important;
  }
  .la-foot-cta {
    background: {$sig['card']} !important;
    border-bottom: 1px solid {$sig['border']} !important;
    color: {$sig['text']} !important;
  }
  .la-foot-cta h2, .la-foot-col h5 {
    color: {$sig['text']} !important;
    font-family: {$sig['font_family']} !important;
  }
  .la-foot-cta p, .la-foot-lead, .la-foot-col a, .la-foot-col span, .la-foot-copy, .la-foot-copy span {
    color: {$sig['muted']} !important;
  }
  .la-foot-col a:hover, .la-foot-quick a:hover {
    color: {$sig['accent']} !important;
  }
  .la-foot-live {
    color: {$sig['accent']} !important;
  }
  .la-foot-live i {
    background: {$sig['accent']} !important;
  }
  .la-foot-quick a {
    background: {$sig['card']} !important;
    color: {$sig['text']} !important;
    border: 1px solid {$sig['border']} !important;
  }
  .la-foot-copy {
    border-top: 1px solid {$sig['border']} !important;
  }
  .la-top {
    background: {$sig['btn_bg']} !important;
    color: {$sig['btn_text']} !important;
    border: none !important;
  }

  /* ── LOGIN MODAL & ALL CARDS / PANELS / TABLES / INPUTS / BUTTONS ── */
  .la-modal-card, .la-modal-side, .la-modal-form,
  .la-card, .la-box, .la-panel, .dash-card, .dash-box,
  .la-svc-card, .la-login-card, .la-auth-card, .la-ord-card, .la-pay-card,
  .la-faq-item, .la-blog-card, .la-stat-card, .la-table-wrap,
  .la-section-card, .la-plat-card {
    background: {$sig['card']} !important;
    color: {$sig['text']} !important;
    border-color: {$sig['border']} !important;
    font-family: {$sig['font_family']} !important;
  }
  .la-modal-side {
    background: {$sig['card2']} !important;
  }
  input.la-input, select.la-input, textarea.la-input,
  .la-select, .la-search input, .la-form input, .la-form select, .la-form textarea {
    background: {$sig['card2']} !important;
    color: {$sig['text']} !important;
    border: 1px solid {$sig['border']} !important;
    font-family: {$sig['font_family']} !important;
  }
  select.la-input option, .la-select option, .la-form select option {
    background-color: {$bgSolid} !important;
    color: {$sig['text']} !important;
  }
  .la-btn:not(.la-btn-ghost):not(.la-btn-danger),
  .la-btn-primary,
  .pk-signup-btn,
  button.la-btn[type="submit"],
  .la-float {
    background: {$sig['btn_bg']} !important;
    color: {$sig['btn_text']} !important;
    border-color: transparent !important;
  }
  .la-btn-ghost {
    background: {$sig['card']} !important;
    color: {$sig['text']} !important;
    border: 1px solid {$sig['border']} !important;
  }
  h1, h2, h3, h4, h5, h6 {
    color: {$sig['text']} !important;
    font-family: {$sig['font_family']} !important;
    line-height: 1.32 !important;
    letter-spacing: -0.005em !important;
  }
  .la-muted, .la-sub, .la-lead {
    color: {$sig['muted']} !important;
    line-height: 1.7 !important;
  }

  /* ── ORIGINAL HOMEPAGE SECTIONS INSIDE SIGNATURE EDITIONS ── */
  .sig-orig-sections {
    padding-top: 12px;
  }
  .sig-orig-sections .la-section {
    padding: 46px 0 !important;
  }
  .sig-orig-sections section,
  .sig-orig-sections .la-statsbar,
  .sig-orig-sections .la-about-band,
  .sig-orig-sections .la-hi-band,
  .sig-orig-sections .la-pay-band {
    background: transparent !important;
    color: {$sig['text']} !important;
    border-color: {$sig['border']} !important;
  }
  .sig-orig-sections .la-kicker,
  .sig-orig-sections .la-hi-pill,
  .sig-orig-sections .la-pay-pill {
    background: {$sig['badge_bg']} !important;
    color: {$sig['badge_text']} !important;
    border: 1px solid {$sig['border']} !important;
    display: inline-flex !important;
    align-items: center !important;
    gap: 6px !important;
    padding: 5px 14px !important;
    border-radius: 999px !important;
    font-weight: 700 !important;
    font-size: 12.5px !important;
    line-height: 1.4 !important;
    margin-bottom: 10px !important;
  }
  .sig-orig-sections .la-stat,
  .sig-orig-sections .la-about-card,
  .sig-orig-sections .la-pop-card,
  .sig-orig-sections .la-hi-card,
  .sig-orig-sections .la-pay-card,
  .sig-orig-sections .la-rev-card,
  .sig-orig-sections .la-contact-card,
  .sig-orig-sections .la-plat-tile,
  .sig-orig-sections .la-seo-box,
  .sig-orig-sections .la-cta-band,
  .sig-orig-sections article {
    background: {$sig['card']} !important;
    color: {$sig['text']} !important;
    border: 1px solid {$sig['border']} !important;
    box-shadow: {$cardShadow} !important;
  }
  .sig-orig-sections .la-about-ico,
  .sig-orig-sections .la-hi-plats span {
    background: {$sig['badge_bg']} !important;
    color: {$sig['accent']} !important;
    border: 1px solid {$sig['border']} !important;
  }
  .sig-orig-sections .la-hi-card i,
  .sig-orig-sections .la-cta-checks i,
  .sig-orig-sections .la-pop-meta b,
  .sig-orig-sections .la-rev-card em,
  .sig-orig-sections .la-stat strong,
  .sig-orig-sections .la-stat b {
    color: {$sig['accent']} !important;
  }
  .sig-orig-sections .la-pop-meta span,
  .sig-orig-sections .la-rev-role {
    color: {$sig['muted']} !important;
  }
  .sig-orig-sections .la-rev-nav {
    background: {$sig['card']} !important;
    color: {$sig['text']} !important;
    border: 1px solid {$sig['border']} !important;
  }
  .sig-orig-sections .la-seo-links a {
    background: {$sig['card']} !important;
    color: {$sig['text']} !important;
    border: 1px solid {$sig['border']} !important;
    padding: 7px 14px !important;
    border-radius: 999px !important;
    font-size: 13px !important;
    line-height: 1.4 !important;
  }
  .sig-orig-sections .la-seo-links a:hover {
    border-color: {$sig['accent']} !important;
    color: {$sig['accent']} !important;
  }
  .sig-orig-sections h2 {
    margin: 8px 0 12px !important;
    line-height: 1.32 !important;
  }
  .sig-orig-sections h3 {
    margin: 0 0 8px !important;
    line-height: 1.42 !important;
  }
  .sig-orig-sections p,
  .sig-orig-sections li,
  .sig-orig-sections small,
  .sig-orig-sections .sub,
  .sig-orig-sections .la-sec-sub {
    color: {$sig['muted']} !important;
    line-height: 1.75 !important;
  }
  .sig-orig-sections strong,
  .sig-orig-sections b {
    color: {$sig['text']} !important;
  }
  .sig-orig-sections .la-cta-band {
    padding: 36px 28px !important;
    border-radius: 24px !important;
  }
  @media (max-width: 640px) {
    .sig-orig-sections .la-section {
      padding: 32px 0 !important;
    }
    .sig-orig-sections .la-cta-band {
      padding: 24px 18px !important;
      border-radius: 18px !important;
    }
  }

  /* Hide old 4-color mini switcher when a Signature Edition is forced site-wide */
  .pk-theme-strip, .la-pack-switch {
    display: none !important;
  }
</style>
CSS;

    // Inject Google Fonts into <head> and high-priority override CSS right before </body>
    $headPos = stripos($html, '</head>');
    if ($headPos !== false && $fontLinks !== '') {
        $html = substr($html, 0, $headPos) . "\n" . $fontLinks . substr($html, $headPos);
    }
    // Cache-bust order-form.js so STYLE 10 Soft Card Stack dropdown loads immediately
    $html = str_replace('order-form.js?v=pro37', 'order-form.js?v=pro38', $html);

    $bodyPos = strripos($html, '</body>');
    if ($bodyPos !== false) {
        return substr($html, 0, $bodyPos) . "\n" . $css . "\n" . substr($html, $bodyPos);
    }
    return $html . "\n" . $css;
}

function la_patch_google_only_login(string $html): string {
    if (la_get_password_login_enabled()) {
        return $html;
    }

    $googleSvg = '<svg viewBox="0 0 48 48" width="22" height="22" aria-hidden="true">'
        . '<path fill="#FFC107" d="M43.6 20.5H42V20H24v8h11.3C33.7 32.7 29.3 36 24 36c-6.6 0-12-5.4-12-12s5.4-12 12-12c3.1 0 5.8 1.1 8 3l5.7-5.7C34.2 6.1 29.4 4 24 4 12.9 4 4 12.9 4 24s8.9 20 20 20 20-8.9 20-20c0-1.3-.1-2.3-.4-3.5z"/>'
        . '<path fill="#FF3D00" d="M6.3 14.7l6.6 4.8C14.7 16 19 12 24 12c3.1 0 5.8 1.1 8 3l5.7-5.7C34.2 6.1 29.4 4 24 4 16.3 4 9.6 8.3 6.3 14.7z"/>'
        . '<path fill="#4CAF50" d="M24 44c5.2 0 10-2 13.6-5.2l-6.3-5.2C29.2 35.1 26.7 36 24 36c-5.3 0-9.7-3.3-11.3-8l-6.5 5C9.5 39.6 16.2 44 24 44z"/>'
        . '<path fill="#1976D2" d="M43.6 20.5H42V20H24v8h11.3c-1.1 3.2-3.5 5.8-6.7 7.3l6.3 5.2C37.5 38.4 44 33 44 24c0-1.3-.1-2.3-.4-3.5z"/>'
        . '</svg>';

    $googleSvgLg = '<svg viewBox="0 0 48 48" width="28" height="28" aria-hidden="true">'
        . '<path fill="#FFC107" d="M43.6 20.5H42V20H24v8h11.3C33.7 32.7 29.3 36 24 36c-6.6 0-12-5.4-12-12s5.4-12 12-12c3.1 0 5.8 1.1 8 3l5.7-5.7C34.2 6.1 29.4 4 24 4 12.9 4 4 12.9 4 24s8.9 20 20 20 20-8.9 20-20c0-1.3-.1-2.3-.4-3.5z"/>'
        . '<path fill="#FF3D00" d="M6.3 14.7l6.6 4.8C14.7 16 19 12 24 12c3.1 0 5.8 1.1 8 3l5.7-5.7C34.2 6.1 29.4 4 24 4 16.3 4 9.6 8.3 6.3 14.7z"/>'
        . '<path fill="#4CAF50" d="M24 44c5.2 0 10-2 13.6-5.2l-6.3-5.2C29.2 35.1 26.7 36 24 36c-5.3 0-9.7-3.3-11.3-8l-6.5 5C9.5 39.6 16.2 44 24 44z"/>'
        . '<path fill="#1976D2" d="M43.6 20.5H42V20H24v8h11.3c-1.1 3.2-3.5 5.8-6.7 7.3l6.3 5.2C37.5 38.4 44 33 44 24c0-1.3-.1-2.3-.4-3.5z"/>'
        . '</svg>';

    // 1) Replace Homepage Hero Login Card (<aside class="la-hero-login ...">...</aside>) — STYLE 01: Kinetic Lime Aura
    if (preg_match('#<aside class="la-hero-login\b[^"]*"[^>]*>.*?</aside>#s', $html, $mHome)) {
        $newHomeCard = <<<HTML
<aside class="la-hero-login la-login-card la-login-style-6 la-google-only-card la-go-s01">
        <div class="la-go-s01-crest" aria-hidden="true">{$googleSvgLg}</div>
        <div class="la-login-hi la-go-head">
          <h3>เริ่มใช้งานใน 1 คลิก</h3>
          <p>เชื่อมบัญชี Google เข้าสู่แดชบอร์ดอัตโนมัติทันที ไม่ต้องจำรหัสผ่าน</p>
        </div>

        <a class="la-google-btn la-google-spotlight la-go-cta la-go-s01-btn" href="/google-login">
          {$googleSvg}
          <span>เข้าสู่ระบบด้วย Google ทันที</span>
        </a>

        <div class="la-go-s01-stats">
          <div class="la-go-s01-stat"><b>5 วิ</b><span>เติม QR ออโต้</span></div>
          <div class="la-go-s01-stat"><b>100%</b><span>ไม่ขอรหัสโซเชียล</span></div>
          <div class="la-go-s01-stat"><b>24/7</b><span>ส่งงานอัตโนมัติ</span></div>
        </div>

        <p class="la-login-foot la-go-foot">รองรับทั้งสมาชิกใหม่และสมาชิกเดิมผ่านปุ่มเดียว</p>
      </aside>
HTML;
        $html = str_replace($mHome[0], $newHomeCard, $html);
    }

    // 2) Replace Dedicated /signin Page Card — STYLE 01: Kinetic Lime Aura
    if (preg_match('#<div class="la-auth-card la-login-card\b[^"]*"[^>]*>(.*?)</div>\s*</div>\s*</div>\s*</main>#s', $html, $mSignin)) {
        $errorHtml = '';
        if (preg_match('#<div class="adm-error">.*?</div>#s', $mSignin[1], $mErr)) {
            $errorHtml = $mErr[0];
        }
        $newSigninCard = <<<HTML
<div class="la-auth-card la-login-card la-login-style-6 la-google-only-card la-go-s01">
        <div class="la-go-s01-crest" aria-hidden="true">{$googleSvgLg}</div>
        <div class="la-login-hi la-go-head">
          <h1 class="la-auth-card-title">เริ่มใช้งานใน 1 คลิก</h1>
          <p class="la-auth-card-lead">เชื่อมบัญชี Google เข้าสู่แดชบอร์ดอัตโนมัติทันที ไม่ต้องจำรหัสผ่าน</p>
        </div>
        {$errorHtml}
        <a class="la-google-btn la-google-spotlight la-go-cta la-go-s01-btn" href="/google-login">
          {$googleSvg}
          <span>เข้าสู่ระบบด้วย Google ทันที</span>
        </a>

        <div class="la-go-s01-stats">
          <div class="la-go-s01-stat"><b>5 วิ</b><span>เติม QR ออโต้</span></div>
          <div class="la-go-s01-stat"><b>100%</b><span>ไม่ขอรหัสโซเชียล</span></div>
          <div class="la-go-s01-stat"><b>24/7</b><span>ส่งงานอัตโนมัติ</span></div>
        </div>

        <p class="la-login-foot la-go-foot">รองรับทั้งสมาชิกใหม่และสมาชิกเดิมผ่านปุ่มเดียว</p>
      </div>
    </div>
  </div>
</main>
HTML;
        $html = str_replace($mSignin[0], $newSigninCard, $html);
    }

    // 3) Inject STYLE 01 (Kinetic Lime Aura) CSS — works on Classic + all 10 Signature Editions + Login Modal
    if (stripos($html, 'id="la-google-only-style"') === false) {
        $goCss = <<<'CSS'
<style id="la-google-only-style">
  /* STYLE 01: Kinetic Lime Aura — Google-Only Login Card (Classic + All Themes) */
  .la-hero-grid {
    align-items: center !important;
  }
  .la-google-only-card.la-go-s01 {
    --_a: var(--la-accent, var(--accent, #8ee31f));
    --_a2: var(--la-accent2, var(--accent2, #5eb516));
    --_card: var(--la-card, var(--card, #0b120d));
    --_surf: var(--la-surface, var(--surface, rgba(255,255,255,0.03)));
    --_str: var(--la-stroke, var(--stroke, rgba(255,255,255,0.14)));
    --_txt: var(--la-text, var(--text, #f8fafc));
    --_mut: var(--la-muted, var(--muted, #94a69b));
    display: flex !important;
    flex-direction: column !important;
    align-items: center !important;
    text-align: center !important;
    gap: 20px !important;
    padding: 36px 28px 28px !important;
    border-radius: 26px !important;
    width: 100% !important;
    max-width: 440px !important;
    margin-left: auto !important;
    margin-right: auto !important;
    background:
      radial-gradient(circle at 50% -18%, color-mix(in srgb, var(--_a) 26%, transparent), transparent 58%),
      var(--_card) !important;
    border: 1px solid color-mix(in srgb, var(--_a) 32%, var(--_str)) !important;
    box-shadow: 0 24px 56px rgba(0,0,0,0.36), inset 0 1px 0 rgba(255,255,255,0.07) !important;
    backdrop-filter: blur(18px) !important;
    color: var(--_txt) !important;
  }
  html.la-light .la-google-only-card.la-go-s01 {
    background:
      radial-gradient(circle at 50% -18%, color-mix(in srgb, var(--_a) 16%, transparent), transparent 58%),
      var(--_card) !important;
    box-shadow: 0 18px 44px rgba(15,23,42,0.08) !important;
  }
  .la-go-s01-crest {
    width: 64px;
    height: 64px;
    border-radius: 20px;
    background: linear-gradient(135deg, color-mix(in srgb, var(--_a) 22%, transparent), color-mix(in srgb, var(--_a2) 8%, transparent));
    border: 1px solid color-mix(in srgb, var(--_a) 44%, transparent);
    display: grid;
    place-items: center;
    box-shadow: 0 0 34px color-mix(in srgb, var(--_a) 24%, transparent);
    flex-shrink: 0;
  }
  .la-go-head {
    margin: 0 !important;
    text-align: center !important;
    max-width: 340px;
  }
  .la-go-head h3,
  .la-go-head h1 {
    margin: 0 0 8px !important;
    font-size: clamp(1.45rem, 2.6vw, 1.78rem) !important;
    font-weight: 800 !important;
    line-height: 1.3 !important;
    letter-spacing: -0.01em !important;
    color: var(--_txt) !important;
  }
  .la-go-head p {
    margin: 0 !important;
    font-size: 14px !important;
    line-height: 1.68 !important;
    color: var(--_mut) !important;
  }
  .la-go-cta.la-go-s01-btn {
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 12px !important;
    width: 100% !important;
    min-height: 54px !important;
    padding: 14px 20px !important;
    border-radius: 15px !important;
    background: linear-gradient(90deg, #ffffff 0%, color-mix(in srgb, var(--_a) 12%, #ffffff) 100%) !important;
    color: #0f172a !important;
    font-size: 15.5px !important;
    font-weight: 800 !important;
    text-decoration: none !important;
    border: 1px solid color-mix(in srgb, var(--_a) 28%, rgba(15,23,42,0.10)) !important;
    box-shadow: 0 0 0 3px color-mix(in srgb, var(--_a) 24%, transparent), 0 12px 28px rgba(0,0,0,0.28) !important;
    transition: transform .16s ease, box-shadow .16s ease !important;
  }
  .la-go-cta.la-go-s01-btn:hover {
    transform: translateY(-2px) !important;
    box-shadow: 0 0 0 4px color-mix(in srgb, var(--_a) 36%, transparent), 0 16px 34px rgba(0,0,0,0.34) !important;
  }
  .la-go-s01-stats {
    display: grid !important;
    grid-template-columns: repeat(3, 1fr) !important;
    gap: 10px !important;
    width: 100% !important;
  }
  .la-go-s01-stat {
    background: color-mix(in srgb, var(--_a) 5%, var(--_surf)) !important;
    border: 1px solid var(--_str) !important;
    border-radius: 14px !important;
    padding: 12px 8px !important;
    min-width: 0 !important;
  }
  html.la-light .la-go-s01-stat {
    background: var(--_surf) !important;
  }
  .la-go-s01-stat b {
    display: block !important;
    color: var(--_a) !important;
    font-size: 16px !important;
    font-weight: 800 !important;
    line-height: 1.3 !important;
  }
  .la-go-s01-stat span {
    display: block !important;
    margin-top: 2px !important;
    font-size: 11.5px !important;
    line-height: 1.35 !important;
    color: var(--_mut) !important;
  }
  .la-go-foot {
    margin: 0 !important;
    padding-top: 14px !important;
    width: 100% !important;
    border-top: 1px solid var(--_str) !important;
    font-size: 12.5px !important;
    line-height: 1.5 !important;
    text-align: center !important;
    color: var(--_mut) !important;
  }

  /* Hide password form inside Login Modal as well when Google-Only mode is active */
  #laLoginModal form[action*="/signin"],
  #laLoginModal .la-or,
  #laLoginModal .la-login-foot {
    display: none !important;
  }
  #laLoginModal .la-google-btn {
    min-height: 52px !important;
    margin: 14px 0 6px !important;
    font-size: 15px !important;
  }

  @media (max-width: 640px) {
    .la-google-only-card.la-go-s01 {
      padding: 28px 18px 22px !important;
      gap: 16px !important;
      border-radius: 22px !important;
      max-width: 100% !important;
    }
    .la-go-s01-crest {
      width: 56px;
      height: 56px;
      border-radius: 16px;
    }
    .la-go-cta.la-go-s01-btn {
      min-height: 50px !important;
      font-size: 15px !important;
    }
    .la-go-s01-stats {
      gap: 8px !important;
    }
    .la-go-s01-stat {
      padding: 10px 6px !important;
    }
    .la-go-s01-stat b {
      font-size: 15px !important;
    }
    .la-go-s01-stat span {
      font-size: 11px !important;
    }
  }
</style>
CSS;
        // Cache-bust order-form.js so STYLE 10 Soft Card Stack dropdown loads immediately
    $html = str_replace('order-form.js?v=pro37', 'order-form.js?v=pro38', $html);

    $bodyPos = strripos($html, '</body>');
        if ($bodyPos !== false) {
            $html = substr($html, 0, $bodyPos) . "\n" . $goCss . "\n" . substr($html, $bodyPos);
        } else {
            $html .= "\n" . $goCss;
        }
    }

    return $html;
}

function la_patch_statsbar_style03(string $html): string {
    if (stripos($html, 'class="la-statsbar"') === false || stripos($html, 'la-sb-s03') !== false) {
        return $html;
    }

    if (!preg_match('#<section class="la-statsbar"[^>]*>(.*?)</section>#s', $html, $mSec)) {
        return $html;
    }
    $inner = $mSec[1];

    // Preserve live counter targets from backend HTML
    $tOrders = '0';
    $tUsers = '0';
    $tSvcs = '0';
    if (preg_match('#id="c1"[^>]*data-target="([^"]*)"#', $inner, $m)) { $tOrders = $m[1]; }
    if (preg_match('#id="c3"[^>]*data-target="([^"]*)"#', $inner, $m)) { $tUsers = $m[1]; }
    if (preg_match('#id="c2"[^>]*data-target="([^"]*)"#', $inner, $m)) { $tSvcs = $m[1]; }

    $eOrders = htmlspecialchars($tOrders, ENT_QUOTES);
    $eUsers = htmlspecialchars($tUsers, ENT_QUOTES);
    $eSvcs = htmlspecialchars($tSvcs, ENT_QUOTES);

    $newSection = <<<HTML
<section class="la-statsbar la-sb-s03">
    <div class="la-wrap la-bigstats la-sb-s03-grid">
      <div class="la-bigstat la-sb-s03-card la-sb-c1">
        <div class="la-sb-s03-top">
          <span class="la-sb-s03-lbl">ออเดอร์ทั้งหมด</span>
          <i class="la-stat-live la-sb-s03-live">LIVE</i>
        </div>
        <strong id="c1" class="la-sb-s03-num" data-target="{$eOrders}">0</strong>
        <div class="la-sb-s03-sub">▲ อัปเดตเรียลไทม์</div>
      </div>
      <div class="la-bigstat la-sb-s03-card la-sb-c2">
        <div class="la-sb-s03-top">
          <span class="la-sb-s03-lbl">ลูกค้า</span>
        </div>
        <strong id="c3" class="la-sb-s03-num" data-target="{$eUsers}">0</strong>
        <div class="la-sb-s03-sub">● ผู้ใช้งานจริง</div>
      </div>
      <div class="la-bigstat la-sb-s03-card la-sb-c3">
        <div class="la-sb-s03-top">
          <span class="la-sb-s03-lbl">รายการบริการ</span>
        </div>
        <strong id="c2" class="la-sb-s03-num" data-target="{$eSvcs}">0</strong>
        <div class="la-sb-s03-sub">✓ คัดเฉพาะตัวใช้ได้จริง</div>
      </div>
      <div class="la-bigstat la-sb-s03-card la-sb-c4">
        <div class="la-sb-s03-top">
          <span class="la-sb-s03-lbl">ระบบอัตโนมัติ</span>
        </div>
        <strong class="la-sb-s03-num">24/7</strong>
        <div class="la-sb-s03-sub">⚡ ตรวจสลิปใน 5 วิ</div>
      </div>
    </div>
  </section>
HTML;

    $html = str_replace($mSec[0], $newSection, $html);

    if (stripos($html, 'id="la-statsbar-s03-style"') === false) {
        $sbCss = <<<'CSS'
<style id="la-statsbar-s03-style">
  /* STYLE 03: Neon Top-Beam Strip — Stats Bar */
  .la-statsbar.la-sb-s03 {
    --_a: var(--la-accent, var(--accent, #8ee31f));
    --_a2: var(--la-accent2, var(--accent2, #5eb516));
    --_c: var(--la-cyan, var(--cyan, #b4f54b));
    --_card: var(--la-card, var(--card, #0c130e));
    --_str: var(--la-stroke, var(--stroke, rgba(255,255,255,0.09)));
    --_txt: var(--la-text, var(--text, #f8fafc));
    --_mut: var(--la-muted, var(--muted, #94a69b));
    padding: 20px 0 28px !important;
  }
  .la-sb-s03-grid {
    display: grid !important;
    grid-template-columns: repeat(4, 1fr) !important;
    gap: 16px !important;
  }
  .la-sb-s03-card {
    position: relative !important;
    overflow: hidden !important;
    background: var(--_card) !important;
    border: 1px solid var(--_str) !important;
    border-radius: 18px !important;
    padding: 22px 20px 18px !important;
    text-align: left !important;
    display: flex !important;
    flex-direction: column !important;
    align-items: flex-start !important;
    justify-content: space-between !important;
    gap: 6px !important;
    min-width: 0 !important;
    box-shadow: 0 16px 36px rgba(0,0,0,0.28) !important;
    transition: transform .16s ease, border-color .16s ease !important;
  }
  html.la-light .la-sb-s03-card {
    box-shadow: 0 10px 26px rgba(15,23,42,0.06) !important;
  }
  .la-sb-s03-card:hover {
    transform: translateY(-2px) !important;
    border-color: var(--_a) !important;
  }
  .la-sb-s03-card::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 3px;
    background: linear-gradient(90deg, var(--_a), var(--_a2));
    box-shadow: 0 0 18px color-mix(in srgb, var(--_a) 70%, transparent);
  }
  .la-sb-s03-card.la-sb-c2::before {
    background: linear-gradient(90deg, var(--_a2), var(--_c));
    box-shadow: 0 0 18px color-mix(in srgb, var(--_a2) 70%, transparent);
  }
  .la-sb-s03-card.la-sb-c3::before {
    background: linear-gradient(90deg, var(--_c), var(--_a));
    box-shadow: 0 0 18px color-mix(in srgb, var(--_c) 70%, transparent);
  }
  .la-sb-s03-card.la-sb-c4::before {
    background: linear-gradient(90deg, var(--_a), var(--_c));
    box-shadow: 0 0 18px color-mix(in srgb, var(--_a) 70%, transparent);
  }
  .la-sb-s03-top {
    display: flex !important;
    align-items: center !important;
    justify-content: space-between !important;
    gap: 8px !important;
    width: 100% !important;
    margin-bottom: 4px !important;
  }
  .la-sb-s03-lbl {
    font-size: 13px !important;
    font-weight: 600 !important;
    color: var(--_mut) !important;
    line-height: 1.4 !important;
  }
  .la-sb-s03-live {
    position: static !important;
    display: inline-flex !important;
    align-items: center !important;
    gap: 5px !important;
    padding: 3px 9px !important;
    border-radius: 999px !important;
    font-style: normal !important;
    font-size: 10.5px !important;
    font-weight: 800 !important;
    letter-spacing: .04em !important;
    background: color-mix(in srgb, var(--_a) 14%, transparent) !important;
    color: var(--_a) !important;
    border: 1px solid color-mix(in srgb, var(--_a) 36%, transparent) !important;
    flex-shrink: 0 !important;
  }
  .la-sb-s03-live::before {
    content: "";
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: var(--_a);
    box-shadow: 0 0 8px var(--_a);
  }
  .la-sb-s03-num {
    display: block !important;
    font-size: clamp(1.7rem, 2.8vw, 2.15rem) !important;
    font-weight: 800 !important;
    line-height: 1.15 !important;
    color: var(--_txt) !important;
    font-variant-numeric: tabular-nums !important;
    margin: 0 !important;
  }
  .la-sb-s03-sub {
    font-size: 12px !important;
    font-weight: 600 !important;
    color: var(--_a) !important;
    line-height: 1.45 !important;
    margin-top: 2px !important;
  }
  @media (max-width: 900px) {
    .la-sb-s03-grid {
      grid-template-columns: repeat(2, 1fr) !important;
      gap: 12px !important;
    }
  }
  @media (max-width: 520px) {
    .la-sb-s03-grid {
      gap: 10px !important;
    }
    .la-sb-s03-card {
      padding: 16px 14px 14px !important;
      border-radius: 15px !important;
    }
    .la-sb-s03-lbl {
      font-size: 12px !important;
    }
    .la-sb-s03-num {
      font-size: 1.55rem !important;
    }
    .la-sb-s03-sub {
      font-size: 11px !important;
    }
  }
</style>
CSS;
        // Cache-bust order-form.js so STYLE 10 Soft Card Stack dropdown loads immediately
    $html = str_replace('order-form.js?v=pro37', 'order-form.js?v=pro38', $html);

    $bodyPos = strripos($html, '</body>');
        if ($bodyPos !== false) {
            $html = substr($html, 0, $bodyPos) . "\n" . $sbCss . "\n" . substr($html, $bodyPos);
        } else {
            $html .= "\n" . $sbCss;
        }
    }

    return $html;
}

function la_patch_about_style01(string $html): string {
    if (stripos($html, 'id="about"') === false || stripos($html, 'la-ab-s03') !== false) {
        return $html;
    }

    if (!preg_match('#<section class="la-section la-about-band" id="about"[^>]*>(.*?)</section>#s', $html, $mSec)) {
        return $html;
    }
    $inner = $mSec[1];

    $kicker = 'เกี่ยวกับเรา';
    $h2 = 'แผงโซเชียลที่ใช้ง่าย';
    $sub = 'ไลค์ ฟอล วิว จากแดชบอร์ดเดียว ไม่ฝากรหัส';
    if (preg_match('#<div class="la-kicker">(.*?)</div>#s', $inner, $m)) { $kicker = trim($m[1]); }
    if (preg_match('#<h2>(.*?)</h2>#s', $inner, $m)) { $h2 = trim($m[1]); }
    if (preg_match('#<p class="sub">(.*?)</p>#s', $inner, $m)) { $sub = trim($m[1]); }

    $cards = [];
    if (preg_match_all('#<article class="la-about-card">(.*?)</article>#s', $inner, $mCards)) {
        foreach ($mCards[1] as $cHtml) {
            $ico = '<i class="ri-sparkling-2-line"></i>';
            $title = '';
            $desc = '';
            if (preg_match('#<div class="la-about-ico">(.*?)</div>#s', $cHtml, $m)) { $ico = trim($m[1]); }
            if (preg_match('#<h3>(.*?)</h3>#s', $cHtml, $m)) { $title = trim($m[1]); }
            if (preg_match('#<p>(.*?)</p>#s', $cHtml, $m)) { $desc = trim($m[1]); }
            $cards[] = ['ico' => $ico, 'title' => $title, 'desc' => $desc];
        }
    }
    if (count($cards) === 0) {
        return $html;
    }

    $cardsHtml = '';
    foreach ($cards as $c) {
        $cardsHtml .= '<article class="la-about-card la-ab-s03-card">'
            . '<div class="la-about-ico la-ab-s03-ico">' . $c['ico'] . '</div>'
            . '<div class="la-about-copy la-ab-s03-copy">'
            . '<h3>' . $c['title'] . '</h3>'
            . '<p>' . $c['desc'] . '</p>'
            . '</div>'
            . '</article>' . "\n";
    }

    $newSection = <<<HTML
<section class="la-section la-about-band la-ab-s03" id="about">
    <div class="la-wrap">
      <div class="la-ab-s03-shell">
        <header class="la-ab-s03-top">
          <div class="la-kicker la-ab-s03-kicker">{$kicker}</div>
          <h2 class="la-ab-s03-h2">{$h2}</h2>
          <p class="sub la-ab-s03-sub">{$sub}</p>
        </header>
        <div class="la-about-grid la-ab-s03-grid">
          {$cardsHtml}
        </div>
      </div>
    </div>
  </section>
HTML;

    $html = str_replace($mSec[0], $newSection, $html);

    if (stripos($html, 'id="la-about-s03-style"') === false) {
        $abCss = <<<'CSS'
<style id="la-about-s03-style">
  /* STYLE 03: Kinetic Lime Aura Showcase — About Section (#about) */
  .la-section.la-ab-s03 {
    --_a: var(--la-accent, var(--accent, #8ee31f));
    --_a2: var(--la-accent2, var(--accent2, #5eb516));
    --_card: var(--la-card, var(--card, #0a110c));
    --_surf: var(--la-surface, var(--surface, rgba(255,255,255,0.03)));
    --_str: var(--la-stroke, var(--stroke, rgba(255,255,255,0.12)));
    --_txt: var(--la-text, var(--text, #f8fafc));
    --_mut: var(--la-muted, var(--muted, #94a69b));
    padding: 34px 0 46px !important;
    background: transparent !important;
  }
  .la-ab-s03-shell {
    background:
      radial-gradient(circle at 50% -18%, color-mix(in srgb, var(--_a) 22%, transparent), transparent 56%),
      var(--_card) !important;
    border: 1px solid color-mix(in srgb, var(--_a) 28%, var(--_str)) !important;
    border-radius: 26px !important;
    padding: 38px 28px 30px !important;
    box-shadow: 0 22px 52px rgba(0,0,0,0.34), inset 0 1px 0 rgba(255,255,255,0.06) !important;
  }
  html.la-light .la-ab-s03-shell {
    background:
      radial-gradient(circle at 50% -18%, color-mix(in srgb, var(--_a) 14%, transparent), transparent 56%),
      var(--_card) !important;
    box-shadow: 0 14px 36px rgba(15,23,42,0.06) !important;
  }
  .la-ab-s03-top {
    text-align: center !important;
    max-width: 580px !important;
    margin: 0 auto 28px !important;
  }
  .la-ab-s03-kicker {
    display: inline-flex !important;
    align-items: center !important;
    gap: 6px !important;
    padding: 5px 14px !important;
    border-radius: 999px !important;
    font-size: 12px !important;
    font-weight: 700 !important;
    line-height: 1.35 !important;
    color: var(--_a) !important;
    background: color-mix(in srgb, var(--_a) 14%, transparent) !important;
    border: 1px solid color-mix(in srgb, var(--_a) 32%, transparent) !important;
    margin-bottom: 12px !important;
  }
  .la-ab-s03-h2 {
    margin: 0 0 8px !important;
    font-size: clamp(1.5rem, 2.8vw, 2rem) !important;
    font-weight: 800 !important;
    line-height: 1.3 !important;
    color: var(--_txt) !important;
  }
  .la-ab-s03-sub {
    margin: 0 !important;
    font-size: 14.5px !important;
    line-height: 1.68 !important;
    color: var(--_mut) !important;
  }
  .la-ab-s03-grid {
    display: grid !important;
    grid-template-columns: repeat(4, 1fr) !important;
    gap: 16px !important;
  }
  .la-ab-s03-card {
    background: color-mix(in srgb, var(--_a) 4%, var(--_surf)) !important;
    border: 1px solid var(--_str) !important;
    border-radius: 20px !important;
    padding: 24px 18px 22px !important;
    text-align: center !important;
    display: flex !important;
    flex-direction: column !important;
    align-items: center !important;
    gap: 12px !important;
    min-width: 0 !important;
    transition: transform .16s ease, border-color .16s ease !important;
  }
  html.la-light .la-ab-s03-card {
    background: var(--_surf) !important;
  }
  .la-ab-s03-card:hover {
    transform: translateY(-3px) !important;
    border-color: var(--_a) !important;
  }
  .la-ab-s03-ico {
    width: 52px !important;
    height: 52px !important;
    border-radius: 50% !important;
    background: linear-gradient(135deg, color-mix(in srgb, var(--_a) 24%, transparent), color-mix(in srgb, var(--_a2) 8%, transparent)) !important;
    border: 1px solid color-mix(in srgb, var(--_a) 42%, transparent) !important;
    color: var(--_a) !important;
    display: grid !important;
    place-items: center !important;
    font-size: 22px !important;
    box-shadow: 0 0 26px color-mix(in srgb, var(--_a) 22%, transparent) !important;
    flex-shrink: 0 !important;
  }
  .la-ab-s03-copy {
    min-width: 0 !important;
  }
  .la-ab-s03-copy h3 {
    margin: 0 0 6px !important;
    font-size: 16px !important;
    font-weight: 700 !important;
    line-height: 1.4 !important;
    color: var(--_txt) !important;
  }
  .la-ab-s03-copy p {
    margin: 0 !important;
    font-size: 13.5px !important;
    line-height: 1.65 !important;
    color: var(--_mut) !important;
  }
  @media (max-width: 960px) {
    .la-ab-s03-grid {
      grid-template-columns: repeat(2, 1fr) !important;
      gap: 14px !important;
    }
  }
  @media (max-width: 560px) {
    .la-section.la-ab-s03 {
      padding: 24px 0 34px !important;
    }
    .la-ab-s03-shell {
      padding: 26px 16px 20px !important;
      border-radius: 20px !important;
    }
    .la-ab-s03-top {
      margin-bottom: 20px !important;
    }
    .la-ab-s03-grid {
      grid-template-columns: 1fr !important;
      gap: 12px !important;
    }
    .la-ab-s03-card {
      padding: 18px 16px !important;
      border-radius: 16px !important;
    }
    .la-ab-s03-ico {
      width: 46px !important;
      height: 46px !important;
      font-size: 20px !important;
    }
  }
</style>
CSS;
        // Cache-bust order-form.js so STYLE 10 Soft Card Stack dropdown loads immediately
    $html = str_replace('order-form.js?v=pro37', 'order-form.js?v=pro38', $html);

    $bodyPos = strripos($html, '</body>');
        if ($bodyPos !== false) {
            $html = substr($html, 0, $bodyPos) . "\n" . $abCss . "\n" . substr($html, $bodyPos);
        } else {
            $html .= "\n" . $abCss;
        }
    }

    return $html;
}

function la_patch_admin_ticket_badge(string $html): string {
    if (stripos($html, 'class="dash-side"') === false || stripos($html, 'id="la-admin-ticket-badge-style"') !== false) {
        return $html;
    }

    // 1) Compute LIVE unanswered ticket count from Visperhost SQLite + tickets_override.json FIRST
    //    (la.php writes admin replies/closes directly to Visperhost SQLite & tickets_override.json,
    //     so Render's "ตั๋วเปิด N" can be stale after an admin replies!)
    $openCount = null;
    $ovFile = __DIR__ . '/tickets_override.json';
    $tOverrides = is_file($ovFile) ? (json_decode((string)@file_get_contents($ovFile), true) ?: []) : [];

    $dbCandidates = [
        __DIR__ . '/.la-db-restore-latest.db',
        __DIR__ . '/.la-db-restore-d1qyg5az73cs4unx8jl9trbw.db',
    ];
    $dbFile = null;
    foreach ($dbCandidates as $cand) {
        if (is_file($cand) && filesize($cand) > 0) {
            $dbFile = $cand;
            break;
        }
    }

    if ($dbFile !== null && class_exists('SQLite3')) {
        try {
            $db = new SQLite3($dbFile, SQLITE3_OPEN_READONLY);
            $db->busyTimeout(3000);

            // Check available columns in tickets table
            $cols = [];
            $ti = @$db->query("PRAGMA table_info(tickets)");
            if ($ti) {
                while ($c = $ti->fetchArray(SQLITE3_ASSOC)) {
                    $cols[strtolower((string)($c['name'] ?? ''))] = true;
                }
            }
            $hasReplyCol = !empty($cols['reply']);

            // Check if ticket_replies table exists and collect last author per ticket
            $lastReplyAuthor = [];
            $hasAdminReplyMap = [];
            $trCheck = @$db->querySingle("SELECT name FROM sqlite_master WHERE type='table' AND name='ticket_replies'");
            if ($trCheck) {
                $trRes = @$db->query("SELECT ticket_id, author FROM ticket_replies ORDER BY id ASC");
                if ($trRes) {
                    while ($rr = $trRes->fetchArray(SQLITE3_ASSOC)) {
                        $rtid = (int)($rr['ticket_id'] ?? 0);
                        $rauth = strtolower(trim((string)($rr['author'] ?? '')));
                        if ($rtid > 0) {
                            $lastReplyAuthor[$rtid] = $rauth;
                            if ($rauth === 'admin' || $rauth === 'staff') {
                                $hasAdminReplyMap[$rtid] = true;
                            }
                        }
                    }
                }
            }

            $sql = $hasReplyCol
                ? "SELECT id, status, reply FROM tickets"
                : "SELECT id, status, '' AS reply FROM tickets";
            $res = @$db->query($sql);
            if ($res) {
                $openCount = 0;
                while ($row = $res->fetchArray(SQLITE3_ASSOC)) {
                    $tid = (int)($row['id'] ?? 0);
                    $st = strtolower(trim((string)($row['status'] ?? 'open')));
                    $replyTxt = trim((string)($row['reply'] ?? ''));

                    // Merge tickets_override.json (most up-to-date admin actions)
                    $ov = $tOverrides[$tid] ?? ($tOverrides[(string)$tid] ?? null);
                    $reopenedExplicitly = false;
                    if (is_array($ov)) {
                        if (!empty($ov['status'])) {
                            $st = strtolower(trim((string)$ov['status']));
                            if ($st === 'open') {
                                $reopenedExplicitly = true;
                            }
                        }
                        if (!empty($ov['replies']) && is_array($ov['replies'])) {
                            foreach ($ov['replies'] as $oRep) {
                                $oAuth = strtolower(trim((string)($oRep['author'] ?? 'admin')));
                                $lastReplyAuthor[$tid] = $oAuth;
                                if ($oAuth === 'admin' || $oAuth === 'staff') {
                                    $hasAdminReplyMap[$tid] = true;
                                }
                                if (trim((string)($oRep['message'] ?? '')) !== '') {
                                    $replyTxt = trim((string)$oRep['message']);
                                }
                            }
                        }
                    }

                    // Only count tickets that are OPEN / PENDING and NOT yet answered by admin
                    if ($st !== 'open' && $st !== 'pending') {
                        continue;
                    }
                    $lastAuth = $lastReplyAuthor[$tid] ?? '';
                    $alreadyAnswered = ($lastAuth === 'admin' || $lastAuth === 'staff')
                        || ($lastAuth === '' && ($replyTxt !== '' || !empty($hasAdminReplyMap[$tid])));
                    if ($alreadyAnswered && !$reopenedExplicitly) {
                        continue;
                    }
                    $openCount++;
                }
            }
            $db->close();
        } catch (\Throwable $e) {
            $openCount = null;
        }
    }

    // 2) Fallback to Render's alert menu only if SQLite was unavailable
    if ($openCount === null) {
        $openCount = 0;
        if (preg_match('#<a\s+href="/admin/tickets"[^>]*>\s*ตั๋วเปิด\s+(\d+)\s*</a>#u', $html, $mAlert)) {
            $openCount = (int)$mAlert[1];
            // Subtract tickets already marked answered/closed in tickets_override.json
            if (!empty($tOverrides)) {
                $answeredOv = 0;
                foreach ($tOverrides as $ov) {
                    $ost = strtolower(trim((string)($ov['status'] ?? '')));
                    if ($ost === 'answered' || $ost === 'closed') {
                        $answeredOv++;
                    }
                }
                $openCount = max(0, $openCount - $answeredOv);
            }
        }
    }

    // Keep top alert dropdown count consistent with live unanswered count
    $html = preg_replace(
        '#(<a\s+href="/admin/tickets"[^>]*>\s*ตั๋วเปิด\s+)(\d+)(\s*</a>)#u',
        '${1}' . $openCount . '${3}',
        $html
    );

    // 3) Inject badge CSS (always present so badge styling works cleanly)
    $badgeCss = <<<'CSS'
<style id="la-admin-ticket-badge-style">
  .dash-side a[href="/admin/tickets"] {
    display: flex !important;
    align-items: center !important;
    gap: 10px !important;
  }
  .la-nav-badge {
    margin-left: auto !important;
    min-width: 22px;
    height: 22px;
    padding: 0 7px;
    border-radius: 999px;
    background: linear-gradient(135deg, #ef4444, #dc2626);
    color: #ffffff !important;
    font-size: 11.5px;
    font-weight: 800;
    line-height: 22px;
    text-align: center;
    box-shadow: 0 0 12px rgba(239, 68, 68, 0.55);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    animation: laTicketPulse 2.2s infinite;
  }
  @keyframes laTicketPulse {
    0%, 100% { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.55); }
    50% { box-shadow: 0 0 0 6px rgba(239, 68, 68, 0); }
  }
  .dash-menu-btn {
    position: relative !important;
  }
  .la-menu-ticket-dot {
    position: absolute;
    top: -4px;
    right: -4px;
    min-width: 18px;
    height: 18px;
    padding: 0 5px;
    border-radius: 999px;
    background: #ef4444;
    color: #ffffff;
    font-size: 10px;
    font-weight: 800;
    line-height: 18px;
    text-align: center;
    box-shadow: 0 2px 8px rgba(239, 68, 68, 0.6);
    pointer-events: none;
  }

  /* ── Unified Stripe Pro Admin Sidebar Brand Header & Slim Scrollbar ── */
  .dash-side {
    scrollbar-width: thin !important;
    scrollbar-color: rgba(148,163,184,0.28) transparent !important;
  }
  .dash-side::-webkit-scrollbar {
    width: 5px !important;
  }
  .dash-side::-webkit-scrollbar-track {
    background: transparent !important;
  }
  .dash-side::-webkit-scrollbar-thumb {
    background: rgba(148,163,184,0.28) !important;
    border-radius: 999px !important;
  }
  .dash-side .dash-side-top {
    display: flex !important;
    align-items: center !important;
    justify-content: space-between !important;
    gap: 10px !important;
    padding: 10px 12px !important;
    margin: 2px 0 12px !important;
    border-radius: 16px !important;
    background: linear-gradient(135deg, rgba(56,189,248,0.10), rgba(14,21,34,0.96) 65%) !important;
    border: 1px solid rgba(148,163,184,0.18) !important;
    box-shadow: 0 10px 26px -14px rgba(0,0,0,0.55) !important;
  }
  html[data-theme="light"] .dash-side .dash-side-top {
    background: linear-gradient(135deg, rgba(37,99,235,0.08), #ffffff 70%) !important;
    border-color: rgba(15,23,42,0.10) !important;
    box-shadow: 0 6px 18px -12px rgba(15,23,42,0.14) !important;
  }
  .dash-side .dash-brand {
    display: flex !important;
    align-items: center !important;
    gap: 11px !important;
    padding: 0 !important;
    margin: 0 !important;
    background: transparent !important;
    border: 0 !important;
    box-shadow: none !important;
    text-decoration: none !important;
    min-width: 0 !important;
    flex: 1 !important;
  }
  .dash-side .dash-brand::before,
  .dash-side .dash-brand::after {
    display: none !important;
    content: none !important;
  }
  .dash-side .dash-mark {
    width: 38px !important;
    height: 38px !important;
    border-radius: 12px !important;
    background: linear-gradient(135deg, #38bdf8, #6366f1) !important;
    color: #ffffff !important;
    border: 1px solid rgba(255,255,255,0.22) !important;
    box-shadow: 0 8px 20px -6px rgba(56,189,248,0.55) !important;
    display: grid !important;
    place-items: center !important;
    font-size: 20px !important;
    flex-shrink: 0 !important;
    padding: 0 !important;
  }
  .dash-side .dash-mark img {
    display: none !important;
  }
  .dash-side .dash-brand-text {
    display: flex !important;
    flex-direction: column !important;
    gap: 2px !important;
    min-width: 0 !important;
  }
  .dash-side .dash-brand-text strong {
    font-size: 15px !important;
    font-weight: 900 !important;
    letter-spacing: 0.02em !important;
    line-height: 1.15 !important;
    color: #f8fafc !important;
    white-space: nowrap !important;
  }
  .dash-side .dash-brand-text strong em {
    font-style: normal !important;
    color: #38bdf8 !important;
  }
  html[data-theme="light"] .dash-side .dash-brand-text strong {
    color: #0f172a !important;
  }
  html[data-theme="light"] .dash-side .dash-brand-text strong em {
    color: #2563eb !important;
  }
  .dash-side .dash-brand-text small {
    display: inline-flex !important;
    align-items: center !important;
    width: fit-content !important;
    font-size: 9.5px !important;
    font-weight: 800 !important;
    letter-spacing: 0.08em !important;
    padding: 2px 7px !important;
    border-radius: 999px !important;
    background: rgba(56,189,248,0.14) !important;
    border: 1px solid rgba(56,189,248,0.30) !important;
    color: #38bdf8 !important;
    line-height: 1.2 !important;
  }
  html[data-theme="light"] .dash-side .dash-brand-text small {
    background: rgba(37,99,235,0.10) !important;
    border-color: rgba(37,99,235,0.22) !important;
    color: #2563eb !important;
  }
  .dash-side .dash-side-close {
    width: 32px !important;
    height: 32px !important;
    border-radius: 10px !important;
    background: rgba(148,163,184,0.10) !important;
    border: 1px solid rgba(148,163,184,0.20) !important;
    color: #94a3b8 !important;
    flex-shrink: 0 !important;
  }
  .dash-side .dash-side-close:hover {
    border-color: #38bdf8 !important;
    color: #38bdf8 !important;
  }
  @media (min-width: 981px) {
    .dash-side .dash-side-close {
      display: none !important;
    }
  }
</style>
CSS;

    // 4) Remove any stale server-rendered badge first, then inject fresh badge ONLY if unanswered count > 0
    //    Also inject the "สำรองข้อมูล" (/admin/backups) sidebar link right after /admin/settings
    $html = preg_replace_callback(
        '#(<aside class="dash-side">.*?</aside>)#s',
        function ($mAside) use ($openCount) {
            $aside = preg_replace('#\s*<span\b[^>]*class="[^"]*la-nav-badge[^"]*"[^>]*>.*?</span>#s', '', $mAside[1]);
            if ($openCount > 0) {
                $badgeHtml = '<span class="la-nav-badge" title="ตั๋วที่ยังไม่ได้ตอบ ' . $openCount . ' รายการ">' . $openCount . '</span>';
                $aside = preg_replace(
                    '#(<a\s+href="/admin/tickets"[^>]*>)(.*?)(</a>)#s',
                    '$1$2 ' . $badgeHtml . '$3',
                    $aside,
                    1
                );
            }
            if (stripos($aside, 'href="/admin/backups"') === false) {
                $bkLink = "\n      <a href=\"/admin/backups\"><i class=\"ri-hard-drive-2-line\"></i> <span>สำรองข้อมูล</span></a>";
                $aside = preg_replace('#(<a\s+href="/admin/settings[^"]*"[^>]*>.*?</a>)#s', '$1' . $bkLink, $aside, 1);
            }
            // Upgrade admin sidebar brand mark & typography to unified Stripe Pro cyan/indigo look
            $aside = preg_replace(
                '#<span class="dash-mark">.*?</span>#s',
                '<span class="dash-mark" aria-hidden="true"><i class="ri-flashlight-fill"></i></span>',
                $aside,
                1
            );
            $aside = preg_replace(
                '#<strong>\s*LIKES\s+AUTO\s*</strong>#i',
                '<strong>LIKES<em>AUTO</em></strong>',
                $aside,
                1
            );
            return $aside;
        },
        $html,
        1
    );

    // Update mobile hamburger dot as well (only if unanswered > 0)
    $html = preg_replace('#<span\b[^>]*class="[^"]*la-menu-ticket-dot[^"]*"[^>]*>.*?</span>#s', '', $html);
    if ($openCount > 0) {
        $html = preg_replace(
            '#(<button\b[^>]*class="[^"]*dash-menu-btn[^"]*"[^>]*>)(.*?)(</button>)#s',
            '$1$2<span class="la-menu-ticket-dot" title="ตั๋วที่ยังไม่ได้ตอบ ' . $openCount . ' รายการ">' . $openCount . '</span>$3',
            $html,
            1
        );
    }

    // Cache-bust order-form.js so STYLE 10 Soft Card Stack dropdown loads immediately
    $html = str_replace('order-form.js?v=pro37', 'order-form.js?v=pro38', $html);

    $bodyPos = strripos($html, '</body>');
    if ($bodyPos !== false) {
        return substr($html, 0, $bodyPos) . "\n" . $badgeCss . "\n" . substr($html, $bodyPos);
    }
    return $html . "\n" . $badgeCss;
}

function la_patch_addfunds_style03(string $html): string {
    if (stripos($html, 'class="la-credit-card"') === false || stripos($html, 'id="la-addfunds-s03-style"') !== false) {
        return $html;
    }

    // Extract current user balance from header (.la-dash-bal) if present
    $balText = '฿0.00';
    if (preg_match('#class="[^"]*la-dash-bal[^"]*"[^>]*>(.*?)</a>#s', $html, $mBal)
        || preg_match('#class="[^"]*la-dash-bal[^"]*"[^>]*>(.*?)</span>#s', $html, $mBal)) {
        $cleanBal = html_entity_decode(trim(strip_tags($mBal[1])), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        if ($cleanBal !== '') {
            $balText = $cleanBal;
        }
    }

    // 1) Inject Mobile Banking Balance Card right at top of .la-credit-card with official PromptPay logo
    $balCard = '<div class="la-af3-bal">'
        . '<div><div class="la-af3-bal-lbl">กระเป๋าเครดิตของคุณ</div><div class="la-af3-bal-val">' . htmlspecialchars($balText, ENT_QUOTES, 'UTF-8') . '</div></div>'
        . '<div class="la-af3-pp-pill">'
        . '<img src="/static/assets/pay/promptpay.png" alt="PromptPay พร้อมเพย์" class="la-af3-pp-logo">'
        . '</div>'
        . '</div>'
        . '<div class="la-af3-banks" aria-label="รองรับทุกธนาคารไทย">'
        . '<img src="/static/assets/pay/kbank.png" alt="KBank" width="24" height="24">'
        . '<img src="/static/assets/pay/scb.png" alt="SCB" width="24" height="24">'
        . '<img src="/static/assets/pay/bbl.png" alt="BBL" width="24" height="24">'
        . '<img src="/static/assets/pay/ktb.png" alt="KTB" width="24" height="24">'
        . '<span>รองรับทุกธนาคาร &amp; แอปพร้อมเพย์ · ออโต้ 5 วิ</span>'
        . '</div>';

    $html = preg_replace(
        '#(<section class="la-credit-card"[^>]*>)#',
        '$1' . "\n" . $balCard,
        $html,
        1
    );

    // 2) Wrap #laAmt input with big centered currency box + 6 quick-tap chips right inside .la-credit-form
    $quickUi = '<div class="la-af3-amount-box">'
        . '<span class="la-af3-baht">฿</span>'
        . '$1'
        . '</div>'
        . '<div class="la-af3-chips" id="laAf3Chips" aria-label="เลือกยอดด่วน">'
        . '<button type="button" class="la-af3-chip" data-amt="20">฿20</button>'
        . '<button type="button" class="la-af3-chip" data-amt="50">฿50</button>'
        . '<button type="button" class="la-af3-chip" data-amt="100">฿100</button>'
        . '<button type="button" class="la-af3-chip" data-amt="200">฿200</button>'
        . '<button type="button" class="la-af3-chip" data-amt="500">฿500</button>'
        . '<button type="button" class="la-af3-chip" data-amt="1000">฿1,000</button>'
        . '</div>';

    $html = preg_replace(
        '#(<input\b[^>]*id="laAmt"[^>]*>)#',
        $quickUi,
        $html,
        1
    );

    // Update submit button text to clean banking CTA
    $html = str_replace(
        '>ยืนยันการทำรายการ</button>',
        '>ถัดไป · สร้างคิวอาร์โค้ดพร้อมเพย์ →</button>',
        $html
    );

    // 2b) Upgrade #laPendingBox to STYLE 08: Inline QR Preview + Actions
    if (preg_match('#<section class="la-credit-pending" id="laPendingBox"[^>]*>(.*?)</section>#s', $html, $mPend)) {
        $pInner = $mPend[1];
        $pAmt = '';
        if (preg_match('#<b>([^<]+)</b>#', $pInner, $mA)) {
            $pAmt = trim($mA[1]);
        }
        $pId = 0;
        if (preg_match('#/addfunds/pay/(\d+)/cancel#', $pInner, $mPid)) {
            $pId = (int)$mPid[1];
        }
        $hasSave = (stripos($pInner, 'id="laSaveQrBar"') !== false);
        $qrThumb = $pId > 0
            ? '<button type="button" class="la-pend8-qr" id="laOpenQr" title="แตะเพื่อขยาย QR">'
              . '<img src="/addfunds/pay/' . $pId . '/qr.png" alt="PromptPay QR" width="110" height="110">'
              . '<span><i class="ri-zoom-in-line"></i> แตะขยาย QR</span>'
              . '</button>'
            : '<button type="button" class="la-pend8-qr" id="laOpenQr"><i class="ri-qr-code-line" style="font-size:32px;"></i><span>เปิด QR</span></button>';

        $saveBtn = $hasSave
            ? '<button class="la-pend8-sec" type="button" id="laSaveQrBar"><i class="ri-download-2-line"></i> บันทึก QR</button>'
            : '';
        $cancelForm = $pId > 0
            ? '<form method="post" action="/addfunds/pay/' . $pId . '/cancel" data-confirm="ยกเลิกรายการนี้?" style="margin:0; display:flex;">'
              . '<button class="la-pend8-del" type="submit"><i class="ri-close-line"></i> ยกเลิก</button>'
              . '</form>'
            : '';

        $newPend = '<section class="la-credit-pending la-pend8" id="laPendingBox">'
            . '<div class="la-pend8-wrap">'
            . $qrThumb
            . '<div class="la-pend8-info">'
            . '<div class="la-pend8-top">'
            . '<span class="la-pend8-pill">● รอชำระเงิน</span>'
            . '<strong class="la-pend8-amt">' . htmlspecialchars($pAmt, ENT_QUOTES, 'UTF-8') . '</strong>'
            . '</div>'
            . '<p class="la-pend8-sub">โอนตรงยอดทุกสตางค์ แล้วกดแนบสลิปด้านล่าง</p>'
            . '<label class="la-pend8-slip" for="laSlipFile"><i class="ri-upload-2-line"></i> แนบสลิปโอนเงิน</label>'
            . '<div class="la-pend8-row">' . $saveBtn . $cancelForm . '</div>'
            . '</div>'
            . '</div>'
            . '</section>';

        $html = str_replace($mPend[0], $newPend, $html);
    }

    // 3) Inject STYLE 03 Mobile Banking App Sheet CSS + interactive chip script
    $afCss = <<<'HTML'
<style id="la-addfunds-s03-style">
  /* STYLE 03: Mobile Banking App Sheet — Responsive Top-Up (/addfunds) */
  main.la-page.la-credit {
    --_a: var(--la-accent, var(--accent, #8ee31f));
    --_a2: var(--la-accent2, var(--accent2, #5eb516));
    --_card: var(--la-card, var(--card, #0b110d));
    --_surf: var(--la-surface, var(--surface, #111914));
    --_str: var(--la-stroke, var(--stroke, rgba(255,255,255,0.12)));
    --_txt: var(--la-text, var(--text, #f8fafc));
    --_mut: var(--la-muted, var(--muted, #94a69b));
    --_btn: var(--la-btn, var(--grad, linear-gradient(90deg, var(--_a), var(--_a2))));
    --_btxt: var(--la-btn-text, var(--btn-text, #071009));
    padding: 24px 16px 64px !important;
    max-width: 100vw !important;
    overflow-x: clip !important;
  }
  main.la-page.la-credit,
  main.la-page.la-credit * {
    box-sizing: border-box !important;
  }
  .la-credit-wrap {
    max-width: 540px !important;
    width: 100% !important;
    margin: 0 auto !important;
    display: flex !important;
    flex-direction: column !important;
    gap: 18px !important;
  }
  .la-credit-wrap > h1 {
    margin: 0 !important;
    font-size: clamp(1.55rem, 4.5vw, 2rem) !important;
    font-weight: 800 !important;
    text-align: center !important;
    line-height: 1.3 !important;
    color: var(--_txt) !important;
  }
  .la-credit-bc {
    margin: -10px 0 4px !important;
    text-align: center !important;
    font-size: 12.5px !important;
    color: var(--_mut) !important;
  }
  .la-credit-bc a {
    color: var(--_a) !important;
    text-decoration: none !important;
  }

  /* Main App Sheet Card */
  .la-credit-card {
    background: var(--_card) !important;
    border: 1px solid color-mix(in srgb, var(--_a) 26%, var(--_str)) !important;
    border-radius: 26px !important;
    padding: 22px !important;
    box-shadow: 0 22px 52px rgba(0,0,0,0.34) !important;
    display: flex !important;
    flex-direction: column !important;
    gap: 16px !important;
    margin: 0 !important;
  }
  html.la-light .la-credit-card {
    box-shadow: 0 14px 36px rgba(15,23,42,0.08) !important;
  }

  /* Balance Banner inside Sheet */
  .la-af3-bal {
    background: linear-gradient(135deg, color-mix(in srgb, var(--_a) 20%, var(--_surf)), var(--_surf)) !important;
    border: 1px solid color-mix(in srgb, var(--_a) 34%, var(--_str)) !important;
    border-radius: 18px !important;
    padding: 16px 18px !important;
    display: flex !important;
    align-items: center !important;
    justify-content: space-between !important;
    gap: 12px !important;
  }
  .la-af3-bal-lbl {
    font-size: 12px !important;
    color: var(--_mut) !important;
    font-weight: 600 !important;
    line-height: 1.4 !important;
  }
  .la-af3-bal-val {
    font-size: clamp(1.35rem, 5vw, 1.7rem) !important;
    font-weight: 800 !important;
    color: var(--_a) !important;
    line-height: 1.25 !important;
    margin-top: 2px !important;
    font-variant-numeric: tabular-nums !important;
  }
  .la-af3-pp-pill {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    padding: 6px 12px !important;
    border-radius: 14px !important;
    background: #ffffff !important;
    box-shadow: 0 6px 18px rgba(0,0,0,0.22) !important;
    flex-shrink: 0 !important;
  }
  .la-af3-pp-logo {
    height: 34px !important;
    width: auto !important;
    max-width: 118px !important;
    object-fit: contain !important;
    display: block !important;
  }
  .la-af3-banks {
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    flex-wrap: wrap !important;
    gap: 8px !important;
    padding: 8px 12px !important;
    border-radius: 12px !important;
    background: color-mix(in srgb, var(--_a) 5%, var(--_surf)) !important;
    border: 1px solid var(--_str) !important;
    font-size: 12px !important;
    color: var(--_mut) !important;
  }
  .la-af3-banks img {
    width: 22px !important;
    height: 22px !important;
    border-radius: 6px !important;
    object-fit: cover !important;
    display: block !important;
  }

  /* Hide redundant old brand header since balance banner shows PromptPay cleanly */
  .la-credit-brand {
    display: none !important;
  }

  /* Order form & Big Centered Amount Input */
  .la-credit-form {
    order: 2 !important;
    display: flex !important;
    flex-direction: column !important;
    gap: 14px !important;
    margin: 0 !important;
  }
  .la-credit-label {
    text-align: center !important;
    font-size: 13px !important;
    font-weight: 600 !important;
    color: var(--_mut) !important;
    margin: 0 !important;
  }
  .la-af3-amount-box {
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 6px !important;
    padding: 12px 14px 16px !important;
    border-bottom: 1.5px dashed color-mix(in srgb, var(--_a) 32%, var(--_str)) !important;
  }
  .la-af3-baht {
    font-size: 26px !important;
    font-weight: 800 !important;
    color: var(--_mut) !important;
    line-height: 1 !important;
  }
  #laAmt.la-credit-input {
    width: 145px !important;
    max-width: 70% !important;
    background: transparent !important;
    border: none !important;
    outline: none !important;
    box-shadow: none !important;
    text-align: center !important;
    font-size: 40px !important;
    font-weight: 800 !important;
    line-height: 1.15 !important;
    color: var(--_a) !important;
    padding: 2px 4px !important;
    margin: 0 !important;
    font-variant-numeric: tabular-nums !important;
    -moz-appearance: textfield !important;
  }
  #laAmt.la-credit-input::-webkit-outer-spin-button,
  #laAmt.la-credit-input::-webkit-inner-spin-button {
    -webkit-appearance: none !important;
    margin: 0 !important;
  }
  #laAmt.la-credit-input::placeholder {
    color: color-mix(in srgb, var(--_mut) 45%, transparent) !important;
  }

  /* Quick Amount Chips Grid */
  .la-af3-chips {
    display: grid !important;
    grid-template-columns: repeat(3, 1fr) !important;
    gap: 8px !important;
  }
  .la-af3-chip {
    min-height: 44px !important;
    padding: 8px 6px !important;
    border-radius: 12px !important;
    background: color-mix(in srgb, var(--_a) 5%, var(--_surf)) !important;
    border: 1px solid var(--_str) !important;
    color: var(--_txt) !important;
    font-family: inherit !important;
    font-size: 14px !important;
    font-weight: 700 !important;
    cursor: pointer !important;
    transition: transform .12s ease, border-color .15s ease, background .15s ease !important;
  }
  .la-af3-chip:active {
    transform: scale(0.97) !important;
  }
  .la-af3-chip:hover,
  .la-af3-chip.is-on {
    background: color-mix(in srgb, var(--_a) 18%, transparent) !important;
    border-color: var(--_a) !important;
    color: var(--_a) !important;
  }

  /* Primary Submit CTA */
  .la-credit-go {
    width: 100% !important;
    min-height: 54px !important;
    padding: 14px 20px !important;
    border-radius: 15px !important;
    background: var(--_btn) !important;
    color: var(--_btxt) !important;
    border: none !important;
    font-family: inherit !important;
    font-size: 15.5px !important;
    font-weight: 800 !important;
    cursor: pointer !important;
    box-shadow: 0 12px 28px color-mix(in srgb, var(--_a) 26%, transparent) !important;
    transition: transform .15s ease, opacity .15s ease !important;
    margin-top: 4px !important;
  }
  .la-credit-go:hover {
    transform: translateY(-1px) !important;
    opacity: .95 !important;
  }

  /* Compact Points & Warning Below Form */
  .la-credit-points {
    order: 3 !important;
    margin: 2px 0 0 !important;
    padding: 12px 14px !important;
    list-style: none !important;
    background: color-mix(in srgb, var(--_a) 4%, var(--_surf)) !important;
    border: 1px solid var(--_str) !important;
    border-radius: 14px !important;
    display: flex !important;
    flex-direction: column !important;
    gap: 6px !important;
    font-size: 12.5px !important;
    line-height: 1.55 !important;
    color: var(--_mut) !important;
  }
  main.la-page.la-credit .la-credit-points li {
    list-style: none !important;
    padding-left: 22px !important;
    position: relative !important;
    margin: 0 !important;
    color: var(--_mut) !important;
  }
  html.la-light main.la-page.la-credit .la-credit-points li,
  html[data-la-pack="light"] main.la-page.la-credit .la-credit-points li {
    color: #334155 !important;
  }
  html.la-light main.la-page.la-credit .la-af3-banks,
  html[data-la-pack="light"] main.la-page.la-credit .la-af3-banks {
    color: #334155 !important;
  }
  html.la-light main.la-page.la-credit .la-pend-msg,
  html[data-la-pack="light"] main.la-page.la-credit .la-pend-msg,
  html.la-light main.la-page.la-credit .la-hist-empty,
  html[data-la-pack="light"] main.la-page.la-credit .la-hist-empty {
    color: #334155 !important;
  }
  main.la-page.la-credit .la-credit-points li::marker {
    content: "" !important;
    display: none !important;
  }
  main.la-page.la-credit .la-credit-points li::before {
    content: "✓" !important;
    position: absolute !important;
    left: 0 !important;
    top: 0 !important;
    width: auto !important;
    height: auto !important;
    background: transparent !important;
    border: none !important;
    border-radius: 0 !important;
    transform: none !important;
    box-shadow: none !important;
    color: var(--_a) !important;
    font-weight: 800 !important;
    font-size: 13px !important;
    line-height: 1.55 !important;
  }
  main.la-page.la-credit .la-credit-points li::after {
    display: none !important;
    content: none !important;
  }
  .la-credit-warn {
    order: 4 !important;
    margin: 0 !important;
    padding: 10px 12px !important;
    border-radius: 12px !important;
    background: rgba(248, 113, 113, 0.09) !important;
    border: 1px solid rgba(248, 113, 113, 0.24) !important;
    font-size: 12px !important;
    line-height: 1.5 !important;
    color: #fca5a5 !important;
    display: flex !important;
    align-items: center !important;
    gap: 8px !important;
  }
  html.la-light .la-credit-warn {
    color: #b91c1c !important;
  }

  /* Pending Bar (STYLE 08: Inline QR Preview + Actions) & History Card */
  .la-credit-pending,
  .la-credit-hist {
    background: var(--_card) !important;
    border: 1px solid var(--_str) !important;
    border-radius: 22px !important;
    padding: 18px !important;
    margin: 0 !important;
  }
  .la-credit-pending.la-pend8 {
    border-color: color-mix(in srgb, var(--_a) 32%, var(--_str)) !important;
    box-shadow: 0 16px 36px rgba(0,0,0,0.24) !important;
  }
  html.la-light .la-credit-pending.la-pend8 {
    box-shadow: 0 10px 26px rgba(15,23,42,0.06) !important;
  }
  .la-pend8-wrap {
    display: grid !important;
    grid-template-columns: 118px 1fr !important;
    gap: 16px !important;
    align-items: center !important;
  }
  .la-pend8-qr {
    width: 118px !important;
    padding: 8px 8px 6px !important;
    border-radius: 16px !important;
    background: #ffffff !important;
    border: 2px solid var(--_a) !important;
    display: flex !important;
    flex-direction: column !important;
    align-items: center !important;
    gap: 5px !important;
    cursor: pointer !important;
    box-shadow: 0 8px 20px color-mix(in srgb, var(--_a) 22%, transparent) !important;
    transition: transform .15s ease !important;
  }
  .la-pend8-qr:hover {
    transform: scale(1.03) !important;
  }
  .la-pend8-qr img {
    width: 100% !important;
    height: auto !important;
    aspect-ratio: 1 / 1 !important;
    display: block !important;
    border-radius: 8px !important;
    object-fit: contain !important;
  }
  .la-pend8-qr span {
    font-size: 11px !important;
    font-weight: 800 !important;
    color: #0f172a !important;
    display: inline-flex !important;
    align-items: center !important;
    gap: 3px !important;
    line-height: 1.2 !important;
  }
  .la-pend8-info {
    display: flex !important;
    flex-direction: column !important;
    gap: 9px !important;
    min-width: 0 !important;
  }
  .la-pend8-top {
    display: flex !important;
    align-items: center !important;
    justify-content: space-between !important;
    flex-wrap: wrap !important;
    gap: 6px !important;
  }
  .la-pend8-pill {
    display: inline-flex !important;
    align-items: center !important;
    gap: 5px !important;
    padding: 3px 10px !important;
    border-radius: 999px !important;
    font-size: 11.5px !important;
    font-weight: 700 !important;
    background: rgba(251, 191, 36, 0.15) !important;
    color: #f59e0b !important;
    border: 1px solid rgba(251, 191, 36, 0.34) !important;
  }
  .la-pend8-amt {
    font-size: 20px !important;
    font-weight: 800 !important;
    color: var(--_a) !important;
    font-variant-numeric: tabular-nums !important;
    line-height: 1.2 !important;
  }
  .la-pend8-sub {
    margin: 0 !important;
    font-size: 12px !important;
    line-height: 1.45 !important;
    color: var(--_mut) !important;
  }
  html.la-light .la-pend8-sub,
  html[data-la-pack="light"] .la-pend8-sub {
    color: #475569 !important;
  }
  .la-pend8-slip {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 7px !important;
    width: 100% !important;
    min-height: 44px !important;
    padding: 10px 14px !important;
    border-radius: 13px !important;
    background: var(--_btn) !important;
    color: var(--_btxt) !important;
    font-size: 14px !important;
    font-weight: 800 !important;
    cursor: pointer !important;
    box-shadow: 0 8px 20px color-mix(in srgb, var(--_a) 24%, transparent) !important;
  }
  .la-pend8-row {
    display: grid !important;
    grid-template-columns: 1fr 1fr !important;
    gap: 8px !important;
  }
  .la-pend8-sec {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 5px !important;
    width: 100% !important;
    min-height: 38px !important;
    padding: 7px 10px !important;
    border-radius: 11px !important;
    background: var(--_surf) !important;
    color: var(--_txt) !important;
    border: 1px solid var(--_str) !important;
    font-family: inherit !important;
    font-size: 12.5px !important;
    font-weight: 700 !important;
    cursor: pointer !important;
  }
  .la-pend8-del {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 5px !important;
    width: 100% !important;
    min-height: 38px !important;
    padding: 7px 10px !important;
    border-radius: 11px !important;
    background: rgba(248, 113, 113, 0.11) !important;
    color: #f87171 !important;
    border: 1px solid rgba(248, 113, 113, 0.28) !important;
    font-family: inherit !important;
    font-size: 12.5px !important;
    font-weight: 700 !important;
    cursor: pointer !important;
  }
  html.la-light .la-pend8-del,
  html[data-la-pack="light"] .la-pend8-del {
    color: #dc2626 !important;
  }
  @media (max-width: 420px) {
    .la-pend8-wrap {
      grid-template-columns: 96px 1fr !important;
      gap: 12px !important;
    }
    .la-pend8-qr {
      width: 96px !important;
      padding: 6px !important;
    }
    .la-pend8-amt {
      font-size: 18px !important;
    }
  }
  /* Top-Up History Card — Mobile Banking Transaction List */
  .la-credit-hist {
    box-shadow: 0 14px 34px rgba(0,0,0,0.22) !important;
  }
  html.la-light .la-credit-hist {
    box-shadow: 0 10px 26px rgba(15,23,42,0.06) !important;
  }
  .la-hist-head {
    display: flex !important;
    align-items: center !important;
    justify-content: space-between !important;
    padding-bottom: 12px !important;
    margin-bottom: 14px !important;
    border-bottom: 1px solid var(--_str) !important;
  }
  .la-hist-head h2 {
    margin: 0 !important;
    font-size: 16px !important;
    font-weight: 800 !important;
    color: var(--_txt) !important;
  }
  .la-hist-head > span {
    padding: 3px 10px !important;
    border-radius: 999px !important;
    font-size: 11.5px !important;
    font-weight: 700 !important;
    background: color-mix(in srgb, var(--_a) 14%, transparent) !important;
    color: var(--_a) !important;
    border: 1px solid color-mix(in srgb, var(--_a) 28%, transparent) !important;
  }
  .la-hist-list {
    display: flex !important;
    flex-direction: column !important;
    gap: 10px !important;
    margin: 0 !important;
    padding: 0 !important;
    list-style: none !important;
  }
  .la-hist-item {
    background: var(--_surf) !important;
    border: 1px solid var(--_str) !important;
    border-left: 3.5px solid var(--_str) !important;
    border-radius: 15px !important;
    padding: 14px 15px !important;
    display: flex !important;
    flex-direction: column !important;
    gap: 11px !important;
    transition: border-color .15s ease !important;
  }
  .la-hist-item.is-paid {
    border-left-color: #22c55e !important;
  }
  .la-hist-item.is-pending {
    border-left-color: #f59e0b !important;
    border-color: color-mix(in srgb, var(--_a) 24%, var(--_str)) !important;
    border-left-color: #f59e0b !important;
  }
  .la-hist-item.is-rejected,
  .la-hist-item.is-failed,
  .la-hist-item.is-canceled,
  .la-hist-item.is-cancelled {
    border-left-color: #ef4444 !important;
  }
  .la-hist-top {
    display: flex !important;
    align-items: center !important;
    justify-content: space-between !important;
    gap: 10px !important;
  }
  .la-hist-main {
    display: flex !important;
    flex-direction: column !important;
    gap: 3px !important;
    min-width: 0 !important;
  }
  .la-hist-amt {
    color: var(--_txt) !important;
    font-size: 16px !important;
    font-weight: 800 !important;
    line-height: 1.25 !important;
    font-variant-numeric: tabular-nums !important;
  }
  .la-hist-item.is-paid .la-hist-amt {
    color: var(--_a) !important;
  }
  .la-hist-main small {
    color: var(--_mut) !important;
    font-size: 12px !important;
    line-height: 1.4 !important;
    word-break: break-word !important;
  }
  html.la-light .la-hist-main small,
  html[data-la-pack="light"] .la-hist-main small {
    color: #64748b !important;
  }

  /* Status Pills */
  .la-hist-item .la-st {
    display: inline-flex !important;
    align-items: center !important;
    gap: 5px !important;
    padding: 4px 11px !important;
    border-radius: 999px !important;
    font-size: 11.5px !important;
    font-weight: 700 !important;
    white-space: nowrap !important;
    flex-shrink: 0 !important;
  }
  .la-hist-item .la-st-paid {
    background: rgba(34, 197, 94, 0.14) !important;
    color: #4ade80 !important;
    border: 1px solid rgba(34, 197, 94, 0.30) !important;
  }
  html.la-light .la-hist-item .la-st-paid,
  html[data-la-pack="light"] .la-hist-item .la-st-paid {
    color: #15803d !important;
  }
  .la-hist-item .la-st-pending {
    background: rgba(245, 158, 11, 0.14) !important;
    color: #fbbf24 !important;
    border: 1px solid rgba(245, 158, 11, 0.32) !important;
  }
  html.la-light .la-hist-item .la-st-pending,
  html[data-la-pack="light"] .la-hist-item .la-st-pending {
    color: #b45309 !important;
  }
  .la-hist-item .la-st-rejected,
  .la-hist-item .la-st-failed,
  .la-hist-item .la-st-canceled,
  .la-hist-item .la-st-cancelled {
    background: rgba(239, 68, 68, 0.12) !important;
    color: #fca5a5 !important;
    border: 1px solid rgba(239, 68, 68, 0.28) !important;
  }
  html.la-light .la-hist-item .la-st-rejected,
  html[data-la-pack="light"] .la-hist-item .la-st-rejected,
  html.la-light .la-hist-item .la-st-canceled,
  html[data-la-pack="light"] .la-hist-item .la-st-canceled {
    color: #dc2626 !important;
  }

  /* Pending Action Buttons inside History Row */
  .la-hist-act {
    display: grid !important;
    grid-template-columns: 1fr 1fr !important;
    gap: 8px !important;
    padding-top: 10px !important;
    border-top: 1px dashed var(--_str) !important;
  }
  .la-hist-act form {
    margin: 0 !important;
    display: flex !important;
  }
  .la-hist-open {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    width: 100% !important;
    min-height: 40px !important;
    padding: 8px 12px !important;
    border-radius: 11px !important;
    background: var(--_btn) !important;
    color: var(--_btxt) !important;
    border: none !important;
    font-size: 13px !important;
    font-weight: 800 !important;
    text-decoration: none !important;
    box-shadow: 0 6px 16px color-mix(in srgb, var(--_a) 22%, transparent) !important;
  }
  .la-hist-cancel {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    width: 100% !important;
    min-height: 40px !important;
    padding: 8px 12px !important;
    border-radius: 11px !important;
    background: rgba(248, 113, 113, 0.10) !important;
    color: #f87171 !important;
    border: 1px solid rgba(248, 113, 113, 0.28) !important;
    font-family: inherit !important;
    font-size: 13px !important;
    font-weight: 700 !important;
    cursor: pointer !important;
  }
  html.la-light .la-hist-cancel,
  html[data-la-pack="light"] .la-hist-cancel {
    color: #dc2626 !important;
  }

  /* QR Modal Mobile Fit */
  .la-qr-dialog {
    background: var(--_card) !important;
    color: var(--_txt) !important;
    border: 1px solid color-mix(in srgb, var(--_a) 30%, var(--_str)) !important;
    border-radius: 24px !important;
    max-width: min(420px, calc(100vw - 24px)) !important;
    width: 100% !important;
    padding: 24px 20px !important;
  }
  .la-qr-img, #laQr img, #laQr canvas {
    max-width: 100% !important;
    height: auto !important;
    border-radius: 14px !important;
  }
  .la-qr-slip {
    width: 100% !important;
    min-height: 50px !important;
    border-radius: 14px !important;
    background: var(--_btn) !important;
    color: var(--_btxt) !important;
    font-weight: 800 !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
  }

  @media (max-width: 520px) {
    main.la-page.la-credit {
      padding: 16px 12px 54px !important;
    }
    .la-credit-card {
      padding: 16px !important;
      border-radius: 22px !important;
      gap: 14px !important;
    }
    .la-af3-bal {
      padding: 14px 14px !important;
    }
    #laAmt.la-credit-input {
      font-size: 34px !important;
      width: 165px !important;
    }
    .la-af3-chip {
      min-height: 42px !important;
      font-size: 13.5px !important;
    }
    .la-credit-go {
      min-height: 50px !important;
      font-size: 15px !important;
    }
  }
</style>
<script>
(function(){
  var inp = document.getElementById('laAmt');
  var box = document.getElementById('laAf3Chips');
  if (!inp) return;
  inp.setAttribute('inputmode', 'decimal');
  if (!inp.getAttribute('placeholder')) inp.setAttribute('placeholder', '100');
  if (box) {
    var btns = box.querySelectorAll('.la-af3-chip');
    function syncActive() {
      var cur = String(inp.value || '').trim();
      btns.forEach(function(b){ b.classList.toggle('is-on', b.getAttribute('data-amt') === cur); });
    }
    btns.forEach(function(btn){
      btn.addEventListener('click', function(){
        inp.value = btn.getAttribute('data-amt') || '';
        syncActive();
        inp.focus();
      });
    });
    inp.addEventListener('input', syncActive);
    syncActive();
  }
})();
</script>
HTML;

    // Cache-bust order-form.js so STYLE 10 Soft Card Stack dropdown loads immediately
    $html = str_replace('order-form.js?v=pro37', 'order-form.js?v=pro38', $html);

    $bodyPos = strripos($html, '</body>');
    if ($bodyPos !== false) {
        return substr($html, 0, $bodyPos) . "\n" . $afCss . "\n" . substr($html, $bodyPos);
    }
    return $html . "\n" . $afCss;
}

function la_patch_neworder_style01(string $html): string {
    if (stripos($html, 'la-order-page') === false || stripos($html, 'id="la-neworder-s01-style"') !== false) {
        return $html;
    }

    // Safety net: if #platBar only has "ทั้งหมด", populate ALL active platforms from #cat-pick with crisp SVG app icons
    if (preg_match('#(<div class="la-platbar" id="platBar"[^>]*>)(.*?)(</div>)#s', $html, $mPb)) {
        $btnCount = substr_count($mPb[2], '<button');
        if ($btnCount <= 1 && preg_match_all('#data-plat="([^"]+)"#', $html, $mPlats)) {
            $seen = [];
            $iconMap = [
                'tiktok' => 'tiktok.svg',
                'instagram' => 'instagram.svg',
                'facebook' => 'facebook.svg',
                'youtube' => 'youtube.svg',
                'twitter' => 'x.svg',
                'x' => 'x.svg',
                'telegram' => 'telegram.svg',
                'spotify' => 'spotify.svg',
                'shopee' => 'shopee.svg',
                'lazada' => 'lazada.svg',
                'line' => 'line.svg',
                'threads' => 'threads.svg',
                'twitch' => 'twitch.svg',
                'discord' => 'discord.svg',
                'soundcloud' => 'soundcloud.svg',
                'google' => 'google.svg',
                'linkedin' => 'linkedin.svg',
                'pinterest' => 'pinterest.svg',
                'reddit' => 'reddit.svg',
                'snapchat' => 'snapchat.svg',
                'whatsapp' => 'whatsapp.svg',
                'website' => 'website.svg',
                'traffic' => 'website.svg',
            ];
            $extraBtns = '';
            foreach ($mPlats[1] as $rawPlat) {
                $pName = html_entity_decode(trim($rawPlat), ENT_QUOTES | ENT_HTML5, 'UTF-8');
                if ($pName === '' || isset($seen[$pName])) {
                    continue;
                }
                $seen[$pName] = true;
                $low = strtolower($pName);
                $svg = 'app.svg';
                foreach ($iconMap as $kw => $file) {
                    if ($low === $kw || strpos($low, $kw) !== false) {
                        $svg = $file;
                        break;
                    }
                }
                $ePlat = htmlspecialchars($pName, ENT_QUOTES, 'UTF-8');
                $extraBtns .= "\n    <button type=\"button\" data-cat=\"{$ePlat}\"><img class=\"la-platlogo\" src=\"/static/assets/plats/{$svg}\" alt=\"{$ePlat}\"><span>{$ePlat}</span></button>";
            }
            if ($extraBtns !== '') {
                $html = str_replace($mPb[0], $mPb[1] . $mPb[2] . $extraBtns . "\n  " . $mPb[3], $html);
            }
        }
    }

    // Upgrade .la-svc-box.la-announce with high-visibility animated announcement card
    $announceCard = '<article class="la-svc-box la-announce la-ann-pro">'
        . '<span class="la-ann-shimmer" aria-hidden="true"></span>'
        . '<div class="la-ann-head">'
        . '<span class="la-ann-title"><i class="ri-megaphone-fill la-ann-ico"></i> ประกาศแผง</span>'
        . '<span class="la-ann-live"><i></i> พร้อมใช้งาน 100%</span>'
        . '</div>'
        . '<p class="la-ann-msg"><strong>ตอนนี้สมัคร เติมเงิน แล้วสั่งซื้อได้ทันที</strong> ระบบดึงสถานะอัตโนมัติ ระบบทำงานได้ <strong>100%</strong> แล้วครับ</p>'
        . '<div class="la-ann-tags">'
        . '<span><i class="ri-flashlight-fill"></i> สั่งซื้อได้ทันที</span>'
        . '<span><i class="ri-refresh-line"></i> ดึงสถานะออโต้ 24 ชม.</span>'
        . '</div>'
        . '</article>';
    if (stripos($html, 'la-announce') !== false) {
        $html = preg_replace('#<article\b[^>]*class="[^"]*la-announce[^"]*"[^>]*>.*?</article>#s', $announceCard, $html, 1);
    }

    $noCss = <<<'CSS'
<style id="la-neworder-s01-style">
  /* STYLE 01: Mobile Banking Pro Sheet — /neworder (Keeps #svc-explain & .la-platlogo 100%) */
  main.la-page.la-order-page {
    --_a: var(--la-accent, var(--accent, #8ee31f));
    --_a2: var(--la-accent2, var(--accent2, #5eb516));
    --_card: var(--la-card, var(--card, #0f172a));
    --_surf: var(--la-surface, var(--surface, #162033));
    --_str: var(--la-stroke, var(--stroke, rgba(148,163,184,0.18)));
    --_txt: var(--la-text, var(--text, #f8fafc));
    --_mut: var(--la-muted, var(--muted, #94a3b8));
    --_btn: var(--la-btn, var(--grad, linear-gradient(90deg, var(--_a), var(--_a2))));
    --_btxt: var(--la-btn-text, var(--btn-text, #071009));
    max-width: 1180px !important;
    width: 100% !important;
    margin: 0 auto !important;
    padding: 20px 18px 64px !important;
    overflow-x: clip !important;
  }
  main.la-page.la-order-page,
  main.la-page.la-order-page * {
    box-sizing: border-box !important;
  }

  /* 1) Top 3 Compact Stat Cards */
  .la-order-page .la-order-stats {
    display: grid !important;
    grid-template-columns: repeat(3, 1fr) !important;
    gap: 12px !important;
    margin-bottom: 16px !important;
  }
  .la-order-page .la-statcard {
    background: var(--_card) !important;
    border: 1px solid var(--_str) !important;
    border-radius: 18px !important;
    padding: 14px 16px !important;
    display: flex !important;
    align-items: center !important;
    gap: 12px !important;
    min-width: 0 !important;
    text-decoration: none !important;
    box-shadow: 0 10px 26px rgba(0,0,0,0.20) !important;
    transition: transform .15s ease, border-color .15s ease !important;
  }
  html.la-light .la-order-page .la-statcard,
  html[data-la-pack="light"] .la-order-page .la-statcard {
    box-shadow: 0 6px 18px rgba(15,23,42,0.06) !important;
  }
  .la-order-page .la-statcard:hover {
    border-color: var(--_a) !important;
    transform: translateY(-1px) !important;
  }
  .la-order-page .la-statcard > span:last-child {
    min-width: 0 !important;
    display: flex !important;
    flex-direction: column !important;
    gap: 2px !important;
  }
  .la-order-page .la-statcard em {
    font-style: normal !important;
    font-size: 12px !important;
    color: var(--_mut) !important;
    white-space: nowrap !important;
    overflow: hidden !important;
    text-overflow: ellipsis !important;
  }
  .la-order-page .la-statcard strong {
    font-size: clamp(1rem, 2.2vw, 1.3rem) !important;
    font-weight: 800 !important;
    color: var(--_txt) !important;
    font-variant-numeric: tabular-nums !important;
    line-height: 1.2 !important;
  }
  .la-order-page .la-statcard:first-child strong {
    color: var(--_a) !important;
  }
  .la-order-page .la-stat-ico {
    width: 42px !important;
    height: 42px !important;
    border-radius: 13px !important;
    display: grid !important;
    place-items: center !important;
    font-size: 20px !important;
    flex-shrink: 0 !important;
  }

  /* 2) Platform App Icon Grid (Shows ALL Available Apps at a Glance!) */
  .la-order-page .la-platbar {
    display: grid !important;
    grid-template-columns: repeat(auto-fill, minmax(128px, 1fr)) !important;
    gap: 8px !important;
    overflow: visible !important;
    padding: 4px 0 6px !important;
    margin-bottom: 16px !important;
  }
  .la-order-page .la-platbar button {
    display: flex !important;
    flex-direction: row !important;
    align-items: center !important;
    justify-content: flex-start !important;
    gap: 9px !important;
    width: 100% !important;
    min-width: 0 !important;
    min-height: 44px !important;
    padding: 8px 12px !important;
    border-radius: 13px !important;
    background: var(--_card) !important;
    border: 1px solid var(--_str) !important;
    color: var(--_txt) !important;
    font-family: inherit !important;
    font-size: 13px !important;
    font-weight: 700 !important;
    text-align: left !important;
    white-space: nowrap !important;
    cursor: pointer !important;
    box-shadow: 0 4px 12px rgba(0,0,0,0.14) !important;
    transition: border-color .15s ease, transform .12s ease !important;
  }
  html.la-light .la-order-page .la-platbar button,
  html[data-la-pack="light"] .la-order-page .la-platbar button {
    box-shadow: 0 4px 12px rgba(15,23,42,0.05) !important;
  }
  .la-order-page .la-platbar button span {
    overflow: hidden !important;
    text-overflow: ellipsis !important;
    white-space: nowrap !important;
    min-width: 0 !important;
  }
  .la-order-page .la-platbar button:hover {
    border-color: var(--_a) !important;
    transform: translateY(-1px) !important;
  }
  .la-order-page .la-platbar button.is-on {
    background: var(--_btn) !important;
    color: var(--_btxt) !important;
    border-color: transparent !important;
    box-shadow: 0 6px 18px color-mix(in srgb, var(--_a) 26%, transparent) !important;
  }
  .la-order-page .la-platbar .la-platlogo,
  .la-order-page .la-platbar button i {
    width: 22px !important;
    height: 22px !important;
    font-size: 18px !important;
    line-height: 22px !important;
    text-align: center !important;
    border-radius: 6px !important;
    object-fit: contain !important;
    flex-shrink: 0 !important;
  }
  @media (max-width: 560px) {
    .la-order-page .la-platbar {
      grid-template-columns: repeat(3, minmax(0, 1fr)) !important;
      gap: 7px !important;
    }
    .la-order-page .la-platbar button {
      padding: 8px 8px !important;
      gap: 6px !important;
      font-size: 12px !important;
      min-height: 40px !important;
    }
    .la-order-page .la-platbar .la-platlogo,
    .la-order-page .la-platbar button i {
      width: 18px !important;
      height: 18px !important;
      font-size: 16px !important;
      line-height: 18px !important;
    }
  }

  /* 3) Main 2-Column Workspace Grid */
  .la-order-page .la-order-grid {
    display: grid !important;
    grid-template-columns: minmax(0, 1.55fr) minmax(280px, 0.85fr) !important;
    gap: 18px !important;
    align-items: start !important;
  }

  /* Main Mobile Banking Order Sheet (Tight STYLE 01 Rhythm — No Label/Input Double Gap) */
  .la-order-page .la-order-card {
    background: var(--_card) !important;
    border: 1px solid color-mix(in srgb, var(--_a) 22%, var(--_str)) !important;
    border-radius: 24px !important;
    padding: 20px 22px !important;
    box-shadow: 0 20px 48px rgba(0,0,0,0.28) !important;
    display: flex !important;
    flex-direction: column !important;
    gap: 0 !important;
    min-width: 0 !important;
  }
  html.la-light .la-order-page .la-order-card,
  html[data-la-pack="light"] .la-order-page .la-order-card {
    box-shadow: 0 12px 32px rgba(15,23,42,0.07) !important;
  }
  .la-order-page .la-field {
    display: block !important;
    font-size: 12.5px !important;
    font-weight: 700 !important;
    color: var(--_mut) !important;
    margin: 14px 0 6px !important;
    line-height: 1.35 !important;
  }
  html.la-light .la-order-page .la-field,
  html[data-la-pack="light"] .la-order-page .la-field {
    color: #475569 !important;
  }
  .la-order-page .la-order-card > .la-field:first-child,
  .la-order-page #link-wrap .la-field,
  .la-order-page .la-metrics .la-field,
  .la-order-page #comments-wrap .la-field {
    margin-top: 0 !important;
  }
  .la-order-page #link-wrap,
  .la-order-page .la-metrics,
  .la-order-page #comments-wrap {
    margin-top: 14px !important;
  }
  .la-order-page .la-input,
  .la-order-page select.la-input,
  .la-order-page textarea.la-input {
    width: 100% !important;
    min-height: 44px !important;
    padding: 9px 13px !important;
    border-radius: 12px !important;
    background: var(--_surf) !important;
    border: 1px solid var(--_str) !important;
    color: var(--_txt) !important;
    font-family: inherit !important;
    font-size: 14px !important;
    line-height: 1.4 !important;
    margin: 0 !important;
    transition: border-color .15s ease !important;
  }
  .la-order-page .la-input:focus {
    border-color: var(--_a) !important;
    outline: none !important;
  }
  .la-order-page select.la-input option {
    background-color: var(--_card) !important;
    color: var(--_txt) !important;
  }

  /* Service Description Box (#svc-explain) — Compact & Clean */
  .la-order-page .la-explain {
    background: color-mix(in srgb, var(--_a) 5%, var(--_surf)) !important;
    border: 1px solid var(--_str) !important;
    border-radius: 14px !important;
    padding: 12px 14px !important;
    font-size: 13px !important;
    line-height: 1.55 !important;
    color: var(--_txt) !important;
    word-break: break-word !important;
    margin: 0 !important;
  }
  .la-order-page .la-explain p,
  .la-order-page .la-explain li {
    color: var(--_mut) !important;
    line-height: 1.52 !important;
    margin-top: 3px !important;
    margin-bottom: 3px !important;
  }
  html.la-light .la-order-page .la-explain,
  html[data-la-pack="light"] .la-order-page .la-explain,
  html.la-light .la-order-page .la-explain p,
  html[data-la-pack="light"] .la-order-page .la-explain p,
  html.la-light .la-order-page .la-explain li,
  html[data-la-pack="light"] .la-order-page .la-explain li {
    color: #334155 !important;
  }

  /* Link Input + Paste Button (Clean Side-by-Side, Zero Overlap) */
  .la-order-page .la-linkrow {
    display: flex !important;
    gap: 8px !important;
    align-items: stretch !important;
  }
  .la-order-page .la-linkrow .la-input {
    flex: 1 1 auto !important;
    min-width: 0 !important;
  }
  .la-order-page .la-paste {
    position: static !important;
    transform: none !important;
    padding: 0 15px !important;
    min-height: 44px !important;
    border-radius: 12px !important;
    background: color-mix(in srgb, var(--_a) 14%, transparent) !important;
    border: 1px solid color-mix(in srgb, var(--_a) 34%, transparent) !important;
    color: var(--_a) !important;
    font-family: inherit !important;
    font-size: 13px !important;
    font-weight: 700 !important;
    white-space: nowrap !important;
    cursor: pointer !important;
    flex-shrink: 0 !important;
  }

  /* Metrics Row: Quantity + Avg Time + Live Charge */
  .la-order-page .la-metrics {
    display: grid !important;
    grid-template-columns: 1.15fr 0.95fr 1fr !important;
    gap: 10px !important;
  }
  .la-order-page #charge-preview {
    font-weight: 800 !important;
    font-size: 16px !important;
    color: var(--_a) !important;
    border-color: color-mix(in srgb, var(--_a) 36%, var(--_str)) !important;
    background: color-mix(in srgb, var(--_a) 9%, var(--_surf)) !important;
    font-variant-numeric: tabular-nums !important;
  }
  .la-order-page .la-qty-hint {
    margin: 6px 0 0 !important;
    font-size: 12px !important;
    color: var(--_mut) !important;
  }
  html.la-light .la-order-page .la-qty-hint,
  html[data-la-pack="light"] .la-order-page .la-qty-hint {
    color: #475569 !important;
  }

  /* Quick Quantity Chips */
  .la-order-page .la-chips {
    display: flex !important;
    flex-wrap: wrap !important;
    gap: 7px !important;
    margin-top: 8px !important;
  }
  .la-order-page .la-chips button {
    min-height: 36px !important;
    padding: 5px 13px !important;
    border-radius: 10px !important;
    background: var(--_surf) !important;
    border: 1px solid var(--_str) !important;
    color: var(--_txt) !important;
    font-family: inherit !important;
    font-size: 12.5px !important;
    font-weight: 700 !important;
    cursor: pointer !important;
  }
  .la-order-page .la-chips button:hover,
  .la-order-page .la-chips button.is-on {
    border-color: var(--_a) !important;
    color: var(--_a) !important;
    background: color-mix(in srgb, var(--_a) 14%, transparent) !important;
  }

  /* Primary Submit Button */
  .la-order-page .la-order-card button[type="submit"] {
    width: 100% !important;
    min-height: 50px !important;
    border-radius: 14px !important;
    background: var(--_btn) !important;
    color: var(--_btxt) !important;
    border: none !important;
    font-family: inherit !important;
    font-size: 15.5px !important;
    font-weight: 800 !important;
    box-shadow: 0 12px 28px color-mix(in srgb, var(--_a) 26%, transparent) !important;
    cursor: pointer !important;
    margin-top: 16px !important;
  }

  /* 4) Sidebar Cards (Help + Announcement + Recent Orders) */
  .la-order-page .la-order-side {
    display: flex !important;
    flex-direction: column !important;
    gap: 14px !important;
    min-width: 0 !important;
  }
  .la-order-page .la-help-row {
    display: grid !important;
    grid-template-columns: 1fr 1fr !important;
    gap: 10px !important;
  }
  .la-order-page .la-helpbtn {
    min-height: 46px !important;
    border-radius: 14px !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 7px !important;
    font-size: 13.5px !important;
    font-weight: 700 !important;
    text-decoration: none !important;
  }
  .la-order-page .la-svc-box {
    background: var(--_card) !important;
    border: 1px solid var(--_str) !important;
    border-radius: 20px !important;
    padding: 18px !important;
    color: var(--_txt) !important;
    box-shadow: 0 12px 30px rgba(0,0,0,0.20) !important;
  }
  html.la-light .la-order-page .la-svc-box,
  html[data-la-pack="light"] .la-order-page .la-svc-box {
    box-shadow: 0 8px 22px rgba(15,23,42,0.06) !important;
  }
  .la-order-page .la-svc-box .la-kicker {
    color: var(--_a) !important;
    font-weight: 800 !important;
    font-size: 12.5px !important;
    margin-bottom: 10px !important;
  }
  .la-order-page .la-svc-box p {
    color: var(--_mut) !important;
    font-size: 13px !important;
    line-height: 1.65 !important;
  }
  html.la-light .la-order-page .la-svc-box p,
  html[data-la-pack="light"] .la-order-page .la-svc-box p {
    color: #334155 !important;
  }
  .la-order-page .la-recent {
    display: flex !important;
    flex-wrap: wrap !important;
    align-items: center !important;
    justify-content: space-between !important;
    gap: 6px !important;
    padding: 10px 12px !important;
    border-radius: 12px !important;
    background: var(--_surf) !important;
    border: 1px solid var(--_str) !important;
    margin-top: 8px !important;
    text-decoration: none !important;
    color: var(--_txt) !important;
  }
  .la-order-page .la-recent small {
    width: 100% !important;
    color: var(--_mut) !important;
    font-size: 12px !important;
    white-space: nowrap !important;
    overflow: hidden !important;
    text-overflow: ellipsis !important;
  }
  html.la-light .la-order-page .la-recent small,
  html[data-la-pack="light"] .la-order-page .la-recent small {
    color: #475569 !important;
  }

  /* Custom Category & Service Picker (.la-pick) — 100% Mobile Fit & Theme Sync */
  .la-order-page .la-pick {
    position: relative !important;
    width: 100% !important;
    max-width: 100% !important;
    min-width: 0 !important;
    margin: 0 !important;
  }
  .la-order-page .la-pick-btn {
    width: 100% !important;
    max-width: 100% !important;
    min-width: 0 !important;
    min-height: 46px !important;
    padding: 9px 12px !important;
    border-radius: 12px !important;
    background: var(--_surf) !important;
    border: 1px solid var(--_str) !important;
    color: var(--_txt) !important;
    display: flex !important;
    align-items: center !important;
    gap: 8px !important;
    text-align: left !important;
    cursor: pointer !important;
  }
  .la-order-page .la-pick-btn:focus,
  .la-order-page .la-pick.is-open .la-pick-btn {
    border-color: var(--_a) !important;
  }
  .la-order-page .la-pick-label {
    flex: 1 1 auto !important;
    min-width: 0 !important;
    overflow: hidden !important;
    text-overflow: ellipsis !important;
    white-space: nowrap !important;
    display: flex !important;
    align-items: center !important;
    gap: 6px !important;
  }
  .la-order-page .la-pick-copy {
    min-width: 0 !important;
    overflow: hidden !important;
    text-overflow: ellipsis !important;
    white-space: nowrap !important;
  }
  .la-order-page .la-pick-drop {
    left: 0 !important;
    right: 0 !important;
    width: 100% !important;
    max-width: 100% !important;
    background: var(--_card) !important;
    border: 1px solid color-mix(in srgb, var(--_a) 32%, var(--_str)) !important;
    border-radius: 16px !important;
    box-shadow: 0 20px 48px rgba(0,0,0,0.42) !important;
    z-index: 60 !important;
  }
  html.la-light .la-order-page .la-pick-drop,
  html[data-la-pack="light"] .la-order-page .la-pick-drop {
    box-shadow: 0 16px 38px rgba(15,23,42,0.14) !important;
  }
  .la-order-page .la-pick-search {
    background: var(--_surf) !important;
    border-bottom: 1px solid var(--_str) !important;
    padding: 8px 12px !important;
  }
  .la-order-page .la-pick-filter {
    background: transparent !important;
    color: var(--_txt) !important;
    font-family: inherit !important;
    font-size: 16px !important;
    min-height: 36px !important;
    width: 100% !important;
  }
  .la-order-page .la-pick-list {
    max-height: 52vh !important;
    overflow-y: auto !important;
    -webkit-overflow-scrolling: touch !important;
    padding: 6px !important;
  }
  .la-order-page .la-pick-item {
    width: 100% !important;
    min-height: 44px !important;
    padding: 10px 10px !important;
    border-radius: 10px !important;
    color: var(--_txt) !important;
    white-space: normal !important;
    word-break: break-word !important;
    line-height: 1.45 !important;
    text-align: left !important;
    display: flex !important;
    align-items: flex-start !important;
    gap: 8px !important;
  }
  .la-order-page .la-pick-item:hover,
  .la-order-page .la-pick-item.is-on {
    background: color-mix(in srgb, var(--_a) 14%, transparent) !important;
  }
  .la-order-page .la-pick-item .la-pick-copy {
    white-space: normal !important;
    overflow: visible !important;
    text-overflow: clip !important;
    font-size: 13px !important;
  }
  html.la-light .la-order-page .la-pick-item,
  html[data-la-pack="light"] .la-order-page .la-pick-item {
    color: #1e293b !important;
  }

  /* 5) Mobile & Tablet Responsive Breakpoints */
  @media (max-width: 920px) {
    .la-order-page .la-order-grid {
      grid-template-columns: 1fr !important;
    }
  }
  @media (max-width: 640px) {
    html, body, .la-dash-main, .la-dash-body {
      max-width: 100vw !important;
      overflow-x: clip !important;
    }
    main.la-page.la-order-page {
      padding: 12px 10px 56px !important;
    }
    .la-order-page .la-order-stats {
      gap: 7px !important;
      margin-bottom: 12px !important;
    }
    .la-order-page .la-statcard {
      flex-direction: column !important;
      align-items: flex-start !important;
      padding: 10px 9px !important;
      gap: 5px !important;
      border-radius: 14px !important;
    }
    .la-order-page .la-stat-ico {
      width: 30px !important;
      height: 30px !important;
      font-size: 15px !important;
      border-radius: 9px !important;
    }
    .la-order-page .la-statcard em {
      font-size: 10.5px !important;
    }
    .la-order-page .la-statcard strong {
      font-size: 14px !important;
    }
    .la-order-page .la-order-card {
      padding: 15px 14px !important;
      border-radius: 20px !important;
    }
    .la-order-page .la-pick-btn {
      padding: 8px 10px !important;
      font-size: 13.5px !important;
    }
    .la-order-page .la-input,
    .la-order-page select.la-input,
    .la-order-page textarea.la-input {
      font-size: 16px !important;
    }
    .la-order-page .la-paste {
      padding: 0 12px !important;
      font-size: 12.5px !important;
    }
    .la-order-page .la-metrics {
      grid-template-columns: 1fr 1fr !important;
      gap: 8px !important;
    }
    .la-order-page .la-metrics > div:last-child {
      grid-column: span 2 !important;
    }
    .la-order-page .la-chips {
      display: grid !important;
      grid-template-columns: repeat(4, 1fr) !important;
      gap: 6px !important;
    }
    .la-order-page .la-chips button {
      padding: 6px 4px !important;
      font-size: 12px !important;
      text-align: center !important;
    }
    .la-order-page .la-order-card button[type="submit"] {
      min-height: 50px !important;
      font-size: 15.5px !important;
    }
    .la-order-page .la-svc-box {
      padding: 14px !important;
      border-radius: 16px !important;
    }
  }
  @media (max-width: 360px) {
    .la-order-page .la-platbar {
      grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
    }
    .la-order-page .la-chips {
      grid-template-columns: repeat(2, 1fr) !important;
    }
  }

  /* ── High-Visibility Animated Announcement Card (.la-ann-pro) ── */
  .la-order-page .la-svc-box.la-ann-pro {
    position: relative !important;
    overflow: hidden !important;
    background: linear-gradient(135deg, color-mix(in srgb, var(--_a) 16%, var(--_card)), var(--_card) 62%, color-mix(in srgb, var(--_a2) 14%, var(--_card))) !important;
    border: 1.5px solid color-mix(in srgb, var(--_a) 55%, transparent) !important;
    border-radius: 20px !important;
    padding: 18px 18px 16px !important;
    box-shadow: 0 14px 36px -14px color-mix(in srgb, var(--_a) 45%, transparent), inset 0 1px 0 rgba(255,255,255,0.14) !important;
    animation: laAnnGlow 3.2s ease-in-out infinite !important;
  }
  .la-order-page .la-svc-box.la-ann-pro::before {
    content: "" !important;
    position: absolute !important;
    top: 0 !important;
    left: 10% !important;
    right: 10% !important;
    height: 3px !important;
    border-radius: 999px !important;
    background: linear-gradient(90deg, transparent, var(--_a), #22c55e, transparent) !important;
  }
  html.la-light .la-order-page .la-svc-box.la-ann-pro,
  html[data-la-pack="light"] .la-order-page .la-svc-box.la-ann-pro {
    background: linear-gradient(135deg, color-mix(in srgb, var(--_a) 10%, #ffffff), #ffffff 65%, color-mix(in srgb, #22c55e 10%, #ffffff)) !important;
    box-shadow: 0 12px 30px -14px color-mix(in srgb, var(--_a) 30%, transparent) !important;
  }
  .la-ann-shimmer {
    position: absolute !important;
    top: 0 !important;
    left: -120% !important;
    width: 75% !important;
    height: 100% !important;
    background: linear-gradient(110deg, transparent 20%, rgba(255,255,255,0.12) 50%, transparent 80%) !important;
    transform: skewX(-18deg) !important;
    pointer-events: none !important;
    animation: laAnnShimmer 4.2s ease-in-out infinite !important;
  }
  .la-ann-head {
    position: relative !important;
    z-index: 1 !important;
    display: flex !important;
    align-items: center !important;
    justify-content: space-between !important;
    gap: 8px !important;
    flex-wrap: wrap !important;
    margin-bottom: 10px !important;
  }
  .la-ann-title {
    display: inline-flex !important;
    align-items: center !important;
    gap: 7px !important;
    font-size: 14px !important;
    font-weight: 900 !important;
    color: var(--_a) !important;
    letter-spacing: 0.01em !important;
  }
  .la-ann-ico {
    display: inline-block !important;
    font-size: 17px !important;
    animation: laAnnBell 2.4s ease-in-out infinite !important;
    transform-origin: center !important;
  }
  .la-ann-live {
    display: inline-flex !important;
    align-items: center !important;
    gap: 6px !important;
    padding: 3px 10px !important;
    border-radius: 999px !important;
    background: rgba(34,197,94,0.16) !important;
    border: 1px solid rgba(34,197,94,0.42) !important;
    color: #4ade80 !important;
    font-size: 11px !important;
    font-weight: 800 !important;
    white-space: nowrap !important;
  }
  html.la-light .la-ann-live,
  html[data-la-pack="light"] .la-ann-live {
    color: #15803d !important;
    background: rgba(34,197,94,0.14) !important;
  }
  .la-ann-live i {
    width: 7px !important;
    height: 7px !important;
    border-radius: 50% !important;
    background: #22c55e !important;
    box-shadow: 0 0 8px #22c55e !important;
    animation: laAnnDot 1.6s ease-in-out infinite !important;
  }
  .la-ann-msg {
    position: relative !important;
    z-index: 1 !important;
    margin: 0 0 12px !important;
    font-size: 13.5px !important;
    line-height: 1.68 !important;
    color: var(--_txt) !important;
    font-weight: 500 !important;
  }
  .la-ann-msg strong {
    color: var(--_a) !important;
    font-weight: 800 !important;
  }
  html.la-light .la-ann-msg,
  html[data-la-pack="light"] .la-ann-msg {
    color: #0f172a !important;
  }
  .la-ann-tags {
    position: relative !important;
    z-index: 1 !important;
    display: flex !important;
    flex-wrap: wrap !important;
    gap: 7px !important;
  }
  .la-ann-tags span {
    display: inline-flex !important;
    align-items: center !important;
    gap: 5px !important;
    padding: 4px 10px !important;
    border-radius: 999px !important;
    background: color-mix(in srgb, var(--_surf) 85%, transparent) !important;
    border: 1px solid var(--_str) !important;
    font-size: 11.5px !important;
    font-weight: 700 !important;
    color: var(--_txt) !important;
  }
  .la-ann-tags span i {
    color: var(--_a) !important;
    font-size: 13px !important;
  }
  html.la-light .la-ann-tags span,
  html[data-la-pack="light"] .la-ann-tags span {
    background: #f8fafc !important;
    border-color: rgba(15,23,42,0.10) !important;
    color: #1e293b !important;
  }

  @keyframes laAnnShimmer {
    0% { left: -120%; }
    45%, 100% { left: 155%; }
  }
  @keyframes laAnnGlow {
    0%, 100% { box-shadow: 0 12px 30px -14px color-mix(in srgb, var(--_a) 38%, transparent), 0 0 0 0 color-mix(in srgb, var(--_a) 22%, transparent); }
    50% { box-shadow: 0 16px 40px -12px color-mix(in srgb, var(--_a) 62%, transparent), 0 0 0 4px color-mix(in srgb, var(--_a) 10%, transparent); }
  }
  @keyframes laAnnBell {
    0%, 70%, 100% { transform: rotate(0deg) scale(1); }
    75% { transform: rotate(-14deg) scale(1.12); }
    82% { transform: rotate(12deg) scale(1.12); }
    89% { transform: rotate(-8deg) scale(1.06); }
  }
  @keyframes laAnnDot {
    0%, 100% { opacity: 1; transform: scale(1); }
    50% { opacity: 0.45; transform: scale(0.82); }
  }

  /* ── Animated Recent Orders Card (.la-recent) ── */
  .la-order-page .la-svc-box:has(.la-recent) {
    position: relative !important;
    overflow: hidden !important;
    border-color: color-mix(in srgb, var(--_a) 26%, var(--_str)) !important;
  }
  .la-order-page .la-svc-box:has(.la-recent)::before {
    content: "" !important;
    position: absolute !important;
    top: 0 !important;
    left: 12% !important;
    right: 12% !important;
    height: 2px !important;
    border-radius: 999px !important;
    background: linear-gradient(90deg, transparent, var(--_a), transparent) !important;
    opacity: 0.8 !important;
  }
  .la-order-page .la-recent {
    position: relative !important;
    overflow: hidden !important;
    transition: transform .2s ease, border-color .2s ease, box-shadow .2s ease, background .2s ease !important;
    animation: laRecIn .45s cubic-bezier(.22,1,.36,1) both !important;
  }
  .la-order-page .la-recent:nth-of-type(1) { animation-delay: .04s !important; }
  .la-order-page .la-recent:nth-of-type(2) { animation-delay: .12s !important; }
  .la-order-page .la-recent:nth-of-type(3) { animation-delay: .20s !important; }
  .la-order-page .la-recent::after {
    content: "" !important;
    position: absolute !important;
    top: 0 !important;
    left: -130% !important;
    width: 65% !important;
    height: 100% !important;
    background: linear-gradient(110deg, transparent 20%, color-mix(in srgb, var(--_a) 14%, transparent) 50%, transparent 80%) !important;
    transform: skewX(-18deg) !important;
    pointer-events: none !important;
    transition: left .55s ease !important;
  }
  .la-order-page .la-recent:hover {
    transform: translateY(-2px) translateX(2px) !important;
    border-color: color-mix(in srgb, var(--_a) 60%, transparent) !important;
    box-shadow: 0 10px 24px -12px color-mix(in srgb, var(--_a) 45%, transparent) !important;
  }
  .la-order-page .la-recent:hover::after {
    left: 145% !important;
  }
  .la-order-page .la-recent .la-badge-st {
    position: relative !important;
    display: inline-flex !important;
    align-items: center !important;
    gap: 5px !important;
    font-weight: 800 !important;
    transition: transform .18s ease !important;
  }
  .la-order-page .la-recent:hover .la-badge-st {
    transform: scale(1.05) !important;
  }
  .la-order-page .la-recent .la-badge-st.is-processing,
  .la-order-page .la-recent .la-badge-st.is-inprogress,
  .la-order-page .la-recent .la-badge-st.is-pending {
    animation: laStPulse 2s ease-in-out infinite !important;
  }
  .la-order-page .la-recent .la-badge-st.is-processing::before,
  .la-order-page .la-recent .la-badge-st.is-inprogress::before,
  .la-order-page .la-recent .la-badge-st.is-pending::before {
    content: "" !important;
    width: 6px !important;
    height: 6px !important;
    border-radius: 50% !important;
    background: currentColor !important;
    box-shadow: 0 0 8px currentColor !important;
    animation: laAnnDot 1.4s ease-in-out infinite !important;
  }
  .la-order-page .la-recent .la-badge-st.is-completed {
    box-shadow: 0 0 12px -2px rgba(34,197,94,0.45) !important;
  }
  @keyframes laRecIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
  }
  @keyframes laStPulse {
    0%, 100% { box-shadow: 0 0 0 0 rgba(56,189,248,0.40); }
    50% { box-shadow: 0 0 0 5px rgba(56,189,248,0); }
  }

  /* ── STYLE 10: Soft Card Stack Service Dropdown Rows (/neworder) ── */
  .la-order-page .la-pick.is-open {
    z-index: 60 !important;
  }
  .la-order-page .la-pick-drop {
    z-index: 65 !important;
  }
  .la-order-page .la-pick-list {
    padding: 8px !important;
    display: flex !important;
    flex-direction: column !important;
    gap: 8px !important;
    overflow-y: auto !important;
    -webkit-overflow-scrolling: touch !important;
  }
  .la-order-page .la-pick-item,
  .la-order-page .la-pick-item.is-svc,
  .la-order-page .la-pick-item.is-rec {
    flex: 0 0 auto !important;
    flex-shrink: 0 !important;
    display: flex !important;
    align-items: center !important;
    justify-content: space-between !important;
    gap: 12px !important;
    padding: 11px 14px !important;
    margin: 0 !important;
    border-radius: 11px !important;
    background: rgba(15, 23, 42, 0.78) !important;
    border: 1px solid rgba(148, 163, 184, 0.18) !important;
    box-shadow: none !important;
    transition: border-color .16s ease, background .16s ease, box-shadow .16s ease !important;
    min-height: 0 !important;
    height: auto !important;
    width: 100% !important;
    box-sizing: border-box !important;
    overflow: hidden !important;
    text-align: left !important;
  }
  .la-order-page .la-pick-item::before,
  .la-order-page .la-pick-item::after {
    display: none !important;
    content: none !important;
  }
  .la-order-page .la-pick-item:hover {
    border-color: rgba(56, 189, 248, 0.48) !important;
    background: rgba(56, 189, 248, 0.08) !important;
    transform: translateY(-1px) !important;
  }
  .la-order-page .la-pick-item.is-selected,
  .la-order-page .la-pick-item[aria-selected="true"] {
    border-color: #38bdf8 !important;
    background: rgba(56, 189, 248, 0.12) !important;
    box-shadow: 0 4px 16px rgba(56, 189, 248, 0.18) !important;
  }
  .la-order-page .la-pick-btn.is-svcbtn .la-pick-label {
    display: flex !important;
    align-items: center !important;
    justify-content: space-between !important;
    gap: 10px !important;
    width: 100% !important;
    min-width: 0 !important;
    white-space: normal !important;
    overflow: visible !important;
  }
  .la-s10-left {
    display: flex !important;
    align-items: center !important;
    gap: 9px !important;
    min-width: 0 !important;
    flex: 1 1 auto !important;
  }
  .la-s10-left .la-platlogo {
    width: 22px !important;
    height: 22px !important;
    border-radius: 6px !important;
    flex-shrink: 0 !important;
  }
  .la-s10-id {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    flex-shrink: 0 !important;
    font-style: normal !important;
    font-size: 11.5px !important;
    font-weight: 800 !important;
    padding: 3px 9px !important;
    border-radius: 7px !important;
    background: linear-gradient(135deg, #2563eb, #06b6d4) !important;
    color: #ffffff !important;
    min-width: 44px !important;
    letter-spacing: 0.01em !important;
  }
  .la-s10-copy {
    display: block !important;
    min-width: 0 !important;
    flex: 1 1 auto !important;
    font-size: 13.5px !important;
    line-height: 1.42 !important;
    color: var(--la-text, #f8fafc) !important;
    white-space: normal !important;
    overflow: visible !important;
    text-overflow: clip !important;
    word-break: break-word !important;
  }
  .la-order-page .la-pick-btn.is-svcbtn .la-s10-copy {
    white-space: normal !important;
    overflow: visible !important;
    text-overflow: clip !important;
  }
  .la-order-page .la-pick-btn.is-svcbtn {
    height: auto !important;
    min-height: 48px !important;
    padding-top: 9px !important;
    padding-bottom: 9px !important;
  }
  .la-s10-copy b {
    font-weight: 600 !important;
    color: var(--la-text, #f8fafc) !important;
  }
  .la-s10-meta {
    display: inline-block !important;
    font-size: 12px !important;
    font-weight: 500 !important;
    color: #94a3b8 !important;
    margin-left: 6px !important;
  }
  .la-s10-price {
    flex-shrink: 0 !important;
    display: inline-flex !important;
    align-items: baseline !important;
    gap: 3px !important;
    font-variant-numeric: tabular-nums !important;
    white-space: nowrap !important;
    text-align: right !important;
  }
  .la-s10-price b {
    font-size: 14px !important;
    font-weight: 800 !important;
    color: #34d399 !important;
  }
  .la-s10-price small {
    font-size: 11.5px !important;
    font-weight: 500 !important;
    color: #94a3b8 !important;
  }

  /* Light Theme Support for STYLE 10 Dropdown */
  html.la-light .la-order-page .la-pick-item,
  html[data-la-pack="light"] .la-order-page .la-pick-item {
    background: #ffffff !important;
    border-color: rgba(15, 23, 42, 0.10) !important;
  }
  html.la-light .la-order-page .la-pick-item:hover,
  html[data-la-pack="light"] .la-order-page .la-pick-item:hover {
    background: #f0f9ff !important;
    border-color: #38bdf8 !important;
  }
  html.la-light .la-order-page .la-pick-item.is-selected,
  html[data-la-pack="light"] .la-order-page .la-pick-item.is-selected {
    background: #e0f2fe !important;
    border-color: #0284c7 !important;
  }
  html.la-light .la-s10-copy,
  html.la-light .la-s10-copy b,
  html[data-la-pack="light"] .la-s10-copy,
  html[data-la-pack="light"] .la-s10-copy b {
    color: #0f172a !important;
  }
  html.la-light .la-s10-meta,
  html.la-light .la-s10-price small,
  html[data-la-pack="light"] .la-s10-meta,
  html[data-la-pack="light"] .la-s10-price small {
    color: #64748b !important;
  }
  html.la-light .la-s10-price b,
  html[data-la-pack="light"] .la-s10-price b {
    color: #059669 !important;
  }

  /* Mobile Responsive Fit (Clean 2-line wrap, generous touch target, zero overflow) */
  @media (max-width: 640px) {
    .la-order-page .la-pick-list {
      padding: 8px !important;
      gap: 8px !important;
    }
    .la-order-page .la-pick-item,
    .la-order-page .la-pick-item.is-svc,
    .la-order-page .la-pick-item.is-rec {
      flex: 0 0 auto !important;
      flex-shrink: 0 !important;
      padding: 11px 11px !important;
      gap: 8px !important;
      align-items: flex-start !important;
      min-height: 0 !important;
      height: auto !important;
    }
    .la-order-page .la-pick-btn.is-svcbtn {
      padding: 10px 10px !important;
      height: auto !important;
      align-items: center !important;
    }
    .la-order-page .la-pick-btn.is-svcbtn .la-pick-label {
      align-items: flex-start !important;
    }
    .la-s10-left {
      gap: 7px !important;
      align-items: flex-start !important;
    }
    .la-s10-left .la-platlogo {
      width: 20px !important;
      height: 20px !important;
      margin-top: 2px !important;
    }
    .la-s10-id {
      font-size: 11px !important;
      padding: 2px 7px !important;
      min-width: 38px !important;
      margin-top: 1px !important;
    }
    .la-s10-copy {
      white-space: normal !important;
      display: block !important;
      -webkit-line-clamp: unset !important;
      overflow: visible !important;
      text-overflow: clip !important;
      font-size: 12.5px !important;
      line-height: 1.38 !important;
    }
    .la-s10-meta {
      display: block !important;
      margin-left: 0 !important;
      margin-top: 3px !important;
      font-size: 11.5px !important;
      color: #38bdf8 !important;
    }
    .la-s10-price {
      flex-direction: column !important;
      align-items: flex-end !important;
      gap: 0 !important;
      line-height: 1.2 !important;
      padding-top: 1px !important;
    }
    .la-s10-price b {
      font-size: 13px !important;
    }
    .la-s10-price small {
      font-size: 10.5px !important;
    }
    .la-order-page .la-pick-btn.is-svcbtn .la-s10-copy {
      white-space: normal !important;
      display: block !important;
      -webkit-line-clamp: unset !important;
    }
    .la-order-page .la-pick-btn.is-svcbtn .la-s10-meta {
      display: block !important;
    }
  }
</style>
CSS;

    $minSyncJs = <<<'JS'
<script id="la-live-min-sync">
(function () {
  var qty = document.getElementById('qty-pick');
  var svc = document.getElementById('svc-pick');
  if (!qty || !svc) return;
  var lastMin = '';
  function applyExactMin() {
    var m = parseInt(qty.getAttribute('min') || '0', 10);
    var cBox = document.getElementById('comments-wrap');
    if (cBox && !cBox.hidden) return;
    if (m > 0 && String(m) !== lastMin) {
      lastMin = String(m);
      if (String(qty.value) !== String(m)) {
        qty.value = m;
        qty.dispatchEvent(new Event('input', { bubbles: true }));
      }
    }
  }
  svc.addEventListener('change', function () {
    lastMin = '';
    setTimeout(applyExactMin, 30);
  });
  if (window.MutationObserver) {
    new MutationObserver(function () { applyExactMin(); }).observe(qty, { attributes: true, attributeFilter: ['min'] });
  }
  setTimeout(applyExactMin, 300);
})();
</script>
JS;

    // Cache-bust order-form.js so STYLE 10 Soft Card Stack dropdown loads immediately
    $html = str_replace('order-form.js?v=pro37', 'order-form.js?v=pro38', $html);

    $bodyPos = strripos($html, '</body>');
    if ($bodyPos !== false) {
        return substr($html, 0, $bodyPos) . "\n" . $noCss . "\n" . $minSyncJs . "\n" . substr($html, $bodyPos);
    }
    return $html . "\n" . $noCss . "\n" . $minSyncJs;
}

function la_patch_customer_sidebar_style01(string $html): string {
    if (stripos($html, 'id="laSide"') === false || stripos($html, 'id="la-cust-side-s01-style"') !== false) {
        return $html;
    }

    // 1) Add mobile close button next to brand inside #laSide + quick "+ เติม" pill inside user card
    $html = preg_replace_callback(
        '#(<aside class="la-side" id="laSide"[^>]*>)(.*?)(</aside>)#s',
        function ($mSide) {
            $body = $mSide[2];

            // Wrap brand with a clean top row + mobile close button
            $body = preg_replace(
                '#(<a class="la-side-brand"[^>]*>.*?</a>)#s',
                '<div class="la-s01-top">$1<button type="button" class="la-s01-close" onclick="if(window.laCloseNav)laCloseNav();" aria-label="ปิดเมนู"><i class="ri-close-line"></i></button></div>',
                $body,
                1
            );

            // Add "+ เติม" quick top-up badge beside user card if /addfunds link exists in sidebar
            if (stripos($body, 'href="/addfunds"') !== false && stripos($body, 'la-s01-topup') === false) {
                $body = preg_replace(
                    '#(<(?:a|div) class="la-side-user"[^>]*>.*?</(?:a|div)>)#s',
                    '<div class="la-s01-user-wrap">$1<a class="la-s01-topup" href="/addfunds">+ เติม</a></div>',
                    $body,
                    1
                );
            }

            return $mSide[1] . $body . $mSide[3];
        },
        $html,
        1
    );

    // 1b) Upgrade Header Wallet Pill (.la-dash-bal) to STYLE 10: Bold High-Conversion Gradient Pair + Top-Up CTA
    if (stripos($html, 'la-w10-pair') === false) {
        $html = preg_replace_callback(
            '#<a\s+class="la-dash-bal"\s+href="/addfunds"[^>]*>(.*?)</a>#s',
            function ($mBal) {
                $balText = html_entity_decode(trim(strip_tags($mBal[1])), ENT_QUOTES, 'UTF-8');
                if ($balText === '') {
                    $balText = '฿0.00';
                }
                return '<div class="la-w10-pair">'
                    . '<a class="la-w10-bal" href="/addfunds" title="ยอดเงินคงเหลือ">'
                    . '<i class="ri-wallet-3-fill" aria-hidden="true"></i>'
                    . '<span>' . htmlspecialchars($balText, ENT_QUOTES, 'UTF-8') . '</span>'
                    . '</a>'
                    . '<a class="la-w10-cta" href="/addfunds" title="เติมเงินพร้อมเพย์อัตโนมัติ 24 ชม.">'
                    . '<i class="ri-add-circle-fill" aria-hidden="true"></i>'
                    . '<span class="la-w10-full">เติมเงินทันที</span>'
                    . '<span class="la-w10-short">เติมเงิน</span>'
                    . '</a>'
                    . '</div>';
            },
            $html,
            1
        );
    }

    $sbCss = <<<'CSS'
<style id="la-cust-side-s01-style">
  /* STYLE 01: Mobile Banking Pro Rail — Customer Sidebar (#laSide) + Mobile Drawer */
  aside.la-side#laSide {
    --_a: var(--la-accent, var(--accent, #8ee31f));
    --_a2: var(--la-accent2, var(--accent2, #5eb516));
    --_card: var(--la-card, var(--card, #0c1220));
    --_surf: var(--la-surface, var(--surface, #141d30));
    --_str: var(--la-stroke, var(--stroke, rgba(148,163,184,0.16)));
    --_txt: var(--la-text, var(--text, #f8fafc));
    --_mut: var(--la-muted, var(--muted, #94a3b8));
    --_btn: var(--la-btn, var(--grad, linear-gradient(90deg, var(--_a), var(--_a2))));
    --_btxt: var(--la-btn-text, var(--btn-text, #071009));
    background: var(--_card) !important;
    border-right: 1px solid var(--_str) !important;
    padding: 16px 14px calc(22px + env(safe-area-inset-bottom, 0px)) !important;
    display: flex !important;
    flex-direction: column !important;
    gap: 4px !important;
    overflow-y: auto !important;
    -webkit-overflow-scrolling: touch !important;
  }
  aside.la-side#laSide,
  aside.la-side#laSide * {
    box-sizing: border-box !important;
  }

  /* Brand Top Row + Mobile Close Button */
  .la-s01-top {
    display: flex !important;
    align-items: center !important;
    justify-content: space-between !important;
    gap: 10px !important;
    margin-bottom: 10px !important;
  }
  aside.la-side#laSide .la-side-brand {
    flex: 1 1 auto !important;
    margin: 0 !important;
    padding: 8px 10px !important;
    border-radius: 14px !important;
    background: var(--_surf) !important;
    border: 1px solid var(--_str) !important;
    display: inline-flex !important;
    align-items: center !important;
    gap: 10px !important;
    text-decoration: none !important;
  }
  aside.la-side#laSide .la-brand-mark {
    width: 34px !important;
    height: 34px !important;
    border-radius: 10px !important;
    background: var(--_btn) !important;
    color: var(--_btxt) !important;
    display: grid !important;
    place-items: center !important;
    flex-shrink: 0 !important;
  }
  aside.la-side#laSide .la-brand-text {
    font-size: 16px !important;
    font-weight: 800 !important;
    color: var(--_txt) !important;
  }
  aside.la-side#laSide .la-brand-text em {
    font-style: normal !important;
    color: var(--_a) !important;
  }
  .la-s01-close {
    display: none !important;
    width: 38px !important;
    height: 38px !important;
    border-radius: 11px !important;
    background: var(--_surf) !important;
    border: 1px solid var(--_str) !important;
    color: var(--_txt) !important;
    font-size: 20px !important;
    cursor: pointer !important;
    flex-shrink: 0 !important;
    align-items: center !important;
    justify-content: center !important;
  }

  /* Mini Wallet User Card + Quick "+ เติม" Pill */
  .la-s01-user-wrap {
    display: flex !important;
    align-items: center !important;
    justify-content: space-between !important;
    gap: 8px !important;
    padding: 10px 11px !important;
    border-radius: 15px !important;
    background: linear-gradient(135deg, color-mix(in srgb, var(--_a) 12%, var(--_surf)), var(--_surf)) !important;
    border: 1px solid color-mix(in srgb, var(--_a) 26%, var(--_str)) !important;
    margin-bottom: 10px !important;
  }
  .la-s01-user-wrap .la-side-user {
    flex: 1 1 auto !important;
    min-width: 0 !important;
    margin: 0 !important;
    padding: 0 !important;
    background: transparent !important;
    border: none !important;
    display: flex !important;
    align-items: center !important;
    gap: 10px !important;
    text-decoration: none !important;
  }
  aside.la-side#laSide .la-side-av {
    width: 36px !important;
    height: 36px !important;
    border-radius: 11px !important;
    background: var(--_btn) !important;
    color: var(--_btxt) !important;
    font-weight: 800 !important;
    font-size: 14px !important;
    display: grid !important;
    place-items: center !important;
    flex-shrink: 0 !important;
  }
  .la-s01-user-wrap .la-side-user > span:last-child {
    min-width: 0 !important;
    display: flex !important;
    flex-direction: column !important;
  }
  .la-s01-user-wrap .la-side-user b {
    font-size: 13px !important;
    font-weight: 700 !important;
    color: var(--_txt) !important;
    white-space: nowrap !important;
    overflow: hidden !important;
    text-overflow: ellipsis !important;
  }
  .la-s01-user-wrap .la-side-user em {
    font-style: normal !important;
    font-size: 13px !important;
    font-weight: 800 !important;
    color: var(--_a) !important;
    font-variant-numeric: tabular-nums !important;
  }
  .la-s01-topup {
    padding: 5px 10px !important;
    border-radius: 999px !important;
    background: color-mix(in srgb, var(--_a) 16%, transparent) !important;
    border: 1px solid color-mix(in srgb, var(--_a) 38%, transparent) !important;
    color: var(--_a) !important;
    font-size: 11.5px !important;
    font-weight: 800 !important;
    text-decoration: none !important;
    white-space: nowrap !important;
    flex-shrink: 0 !important;
    min-height: 28px !important;
    display: inline-flex !important;
    align-items: center !important;
  }

  /* Group Headers */
  aside.la-side#laSide .la-side-h {
    font-size: 11px !important;
    font-weight: 700 !important;
    color: var(--_mut) !important;
    margin: 10px 0 4px !important;
    padding: 0 10px !important;
    letter-spacing: .03em !important;
  }
  html.la-light aside.la-side#laSide .la-side-h,
  html[data-la-pack="light"] aside.la-side#laSide .la-side-h {
    color: #64748b !important;
  }

  /* Menu Links */
  aside.la-side#laSide > a {
    display: flex !important;
    align-items: center !important;
    gap: 11px !important;
    min-height: 44px !important;
    padding: 9px 12px !important;
    border-radius: 13px !important;
    font-size: 13.5px !important;
    font-weight: 600 !important;
    color: var(--_txt) !important;
    text-decoration: none !important;
    transition: background .15s ease, color .15s ease, transform .12s ease !important;
  }
  aside.la-side#laSide > a i {
    font-size: 18px !important;
    color: var(--_a) !important;
    flex-shrink: 0 !important;
  }
  aside.la-side#laSide > a:hover:not(.is-on) {
    background: color-mix(in srgb, var(--_a) 10%, var(--_surf)) !important;
  }
  aside.la-side#laSide > a.is-on {
    background: var(--_btn) !important;
    color: var(--_btxt) !important;
    font-weight: 800 !important;
    box-shadow: 0 8px 20px color-mix(in srgb, var(--_a) 28%, transparent) !important;
  }
  aside.la-side#laSide > a.is-on i {
    color: var(--_btxt) !important;
  }

  /* Theme Switcher Box Inside Sidebar */
  aside.la-side#laSide .la-side-theme {
    padding: 8px 10px !important;
    border-radius: 12px !important;
    background: var(--_surf) !important;
    border: 1px solid var(--_str) !important;
    margin: 4px 0 6px !important;
  }

  /* Logout Link */
  aside.la-side#laSide > a[href="/logout"] {
    margin-top: 10px !important;
    border-top: 1px solid var(--_str) !important;
    border-radius: 12px !important;
    color: #fca5a5 !important;
    background: rgba(248, 113, 113, 0.08) !important;
  }
  aside.la-side#laSide > a[href="/logout"] i {
    color: #f87171 !important;
  }
  html.la-light aside.la-side#laSide > a[href="/logout"],
  html[data-la-pack="light"] aside.la-side#laSide > a[href="/logout"] {
    color: #dc2626 !important;
  }

  /* Mobile Drawer Optimization (<= 960px) */
  @media (max-width: 960px) {
    .la-s01-close {
      display: inline-flex !important;
    }
    aside.la-side#laSide {
      width: min(300px, 84vw) !important;
      max-width: 84vw !important;
      height: 100dvh !important;
      max-height: 100dvh !important;
      border-radius: 0 22px 22px 0 !important;
      box-shadow: 16px 0 48px rgba(0,0,0,0.48) !important;
    }
    .la-side-scrim {
      backdrop-filter: blur(4px) !important;
      -webkit-backdrop-filter: blur(4px) !important;
    }
    header.la-dash-top {
      padding-left: 10px !important;
      padding-right: 10px !important;
      gap: 8px !important;
    }
    header.la-dash-top .la-dash-title {
      font-size: 15px !important;
      white-space: nowrap !important;
      overflow: hidden !important;
      text-overflow: ellipsis !important;
    }
  }

  /* ── STYLE 10: Bold High-Conversion Gradient Pair (Header Wallet + Top-Up CTA) ── */
  header.la-dash-top .la-dash-tools {
    display: inline-flex !important;
    align-items: center !important;
    gap: 8px !important;
    flex-shrink: 0 !important;
  }
  .la-w10-pair {
    display: inline-flex !important;
    align-items: center !important;
    gap: 7px !important;
    flex-shrink: 0 !important;
  }
  .la-w10-bal {
    display: inline-flex !important;
    align-items: center !important;
    gap: 6px !important;
    height: 36px !important;
    padding: 0 13px !important;
    border-radius: 12px !important;
    background: linear-gradient(135deg, #1e293b, #0f172a) !important;
    border: 1px solid rgba(148, 163, 184, 0.24) !important;
    color: #f8fafc !important;
    font-size: 13.5px !important;
    font-weight: 800 !important;
    font-variant-numeric: tabular-nums !important;
    text-decoration: none !important;
    white-space: nowrap !important;
    box-shadow: 0 4px 12px rgba(2, 6, 23, 0.28) !important;
    transition: transform .16s ease, border-color .16s ease !important;
  }
  .la-w10-bal i {
    color: #34d399 !important;
    font-size: 15px !important;
    line-height: 1 !important;
  }
  .la-w10-bal:hover {
    border-color: rgba(52, 211, 153, 0.55) !important;
    transform: translateY(-1px) !important;
  }
  .la-w10-cta {
    display: inline-flex !important;
    align-items: center !important;
    gap: 6px !important;
    height: 36px !important;
    padding: 0 15px !important;
    border-radius: 12px !important;
    background: linear-gradient(90deg, #2563eb, #06b6d4) !important;
    border: 1px solid rgba(56, 189, 248, 0.35) !important;
    color: #ffffff !important;
    font-size: 13px !important;
    font-weight: 700 !important;
    text-decoration: none !important;
    white-space: nowrap !important;
    box-shadow: 0 6px 20px rgba(6, 182, 212, 0.36) !important;
    transition: transform .16s ease, filter .16s ease, box-shadow .16s ease !important;
  }
  .la-w10-cta i {
    color: #ffffff !important;
    font-size: 15px !important;
    line-height: 1 !important;
  }
  .la-w10-cta:hover {
    transform: translateY(-1px) !important;
    filter: brightness(1.08) !important;
    box-shadow: 0 8px 24px rgba(6, 182, 212, 0.48) !important;
  }
  .la-w10-short { display: none !important; }
  .la-w10-full { display: inline !important; }

  /* Light Theme Support */
  html.la-light .la-w10-bal,
  html[data-la-pack="light"] .la-w10-bal {
    background: linear-gradient(135deg, #f8fafc, #e2e8f0) !important;
    border-color: rgba(15, 23, 42, 0.14) !important;
    color: #0f172a !important;
    box-shadow: 0 3px 10px rgba(15, 23, 42, 0.08) !important;
  }
  html.la-light .la-w10-bal i,
  html[data-la-pack="light"] .la-w10-bal i {
    color: #059669 !important;
  }
  html.la-light .la-w10-cta,
  html[data-la-pack="light"] .la-w10-cta {
    background: linear-gradient(90deg, #2563eb, #0891b2) !important;
    color: #ffffff !important;
    box-shadow: 0 5px 16px rgba(37, 99, 235, 0.28) !important;
  }

  /* Responsive Mobile Fit (Zero Overflow down to 320px) */
  @media (max-width: 640px) {
    header.la-dash-top .la-dash-tools {
      gap: 5px !important;
    }
    .la-w10-pair {
      gap: 5px !important;
    }
    .la-w10-bal {
      height: 32px !important;
      padding: 0 9px !important;
      border-radius: 10px !important;
      font-size: 12px !important;
      gap: 4px !important;
    }
    .la-w10-bal i { font-size: 13.5px !important; }
    .la-w10-cta {
      height: 32px !important;
      padding: 0 10px !important;
      border-radius: 10px !important;
      font-size: 12px !important;
      gap: 4px !important;
      box-shadow: 0 4px 12px rgba(6, 182, 212, 0.30) !important;
    }
    .la-w10-cta i { font-size: 13.5px !important; }
    .la-w10-full { display: none !important; }
    .la-w10-short { display: inline !important; }
  }
  @media (max-width: 440px) {
    header.la-dash-top .la-dash-ico {
      display: none !important;
    }
    header.la-dash-top .la-dash-title {
      font-size: 13.5px !important;
      max-width: 88px !important;
    }
    .la-w10-bal {
      height: 30px !important;
      padding: 0 7px !important;
      font-size: 11.5px !important;
    }
    .la-w10-cta {
      height: 30px !important;
      padding: 0 8px !important;
      font-size: 11.5px !important;
    }
  }
</style>
CSS;

    // Cache-bust order-form.js so STYLE 10 Soft Card Stack dropdown loads immediately
    $html = str_replace('order-form.js?v=pro37', 'order-form.js?v=pro38', $html);

    $bodyPos = strripos($html, '</body>');
    if ($bodyPos !== false) {
        return substr($html, 0, $bodyPos) . "\n" . $sbCss . "\n" . substr($html, $bodyPos);
    }
    return $html . "\n" . $sbCss;
}

function la_patch_header_style03(string $html): string {
    if (stripos($html, 'class="la-header') === false || stripos($html, 'id="la-header-s03-style"') !== false) {
        return $html;
    }

    // 1) Inject Top Announcement Ribbon + Desktop Center Nav inside <header class="la-header ...">
    $ribbon = '<div class="la-hdr3-ribbon">'
        . '<span class="la-hdr3-rib-full">⚡ ระบบเพิ่มยอดโซเชียลอัตโนมัติ 24 ชม. · เติมเงินสแกน QR PromptPay เข้ากระเป๋าใน 5 วินาที</span>'
        . '<span class="la-hdr3-rib-mob">⚡ ออโต้ 24 ชม. · เติมเงิน QR เข้าใน 5 วิ</span>'
        . '</div>';

    $html = preg_replace(
        '#(<header\b[^>]*class="[^"]*la-header[^"]*"[^>]*>)#s',
        '$1' . "\n" . $ribbon,
        $html,
        1
    );

    // Inject clean desktop center nav right before <div class="la-tools"> inside header
    if (stripos($html, 'class="la-hdr3-nav"') === false) {
        $centerNav = '<nav class="la-hdr3-nav" aria-label="เมนูหลัก">'
            . '<a href="/">หน้าแรก</a>'
            . '<a href="/services">ราคาบริการ</a>'
            . '<a href="/faq">FAQ</a>'
            . '<a href="/api">API</a>'
            . '</nav>';
        $html = preg_replace(
            '#(<div class="la-tools")(?![^<]*la-hdr3-nav)#s',
            $centerNav . "\n" . '$1',
            $html,
            1
        );
    }

    $hdrCss = <<<'CSS'
<style id="la-header-s03-style">
  /* STYLE 03: Dual-Layer Command Header (100% Theme-Synced + Zero Mobile Overflow) */
  header.la-header {
    --_a: var(--la-accent, var(--accent, #8ee31f));
    --_a2: var(--la-accent2, var(--accent2, #5eb516));
    --_nav: var(--la-nav, var(--nav, rgba(8, 12, 22, 0.94)));
    --_str: var(--la-stroke, var(--stroke, rgba(148, 163, 184, 0.18)));
    --_txt: var(--la-text, var(--text, #f8fafc));
    --_mut: var(--la-muted, var(--muted, #94a3b8));
    --_btn: var(--la-btn, var(--grad, linear-gradient(90deg, var(--_a), var(--_a2))));
    --_btxt: var(--la-btn-text, var(--btn-text, #071009));
    position: sticky !important;
    top: 0 !important;
    z-index: 90 !important;
    background: var(--_nav) !important;
    border-bottom: 1px solid var(--_str) !important;
    backdrop-filter: blur(18px) !important;
    -webkit-backdrop-filter: blur(18px) !important;
    padding: 0 !important;
    max-width: 100vw !important;
    overflow-x: clip !important;
  }
  header.la-header,
  header.la-header * {
    box-sizing: border-box !important;
  }

  /* Top Announcement Ribbon */
  .la-hdr3-ribbon {
    width: 100% !important;
    padding: 6px 14px !important;
    text-align: center !important;
    font-size: 12px !important;
    font-weight: 700 !important;
    line-height: 1.4 !important;
    color: var(--_txt) !important;
    background: linear-gradient(90deg, color-mix(in srgb, var(--_a) 22%, var(--_nav)), color-mix(in srgb, var(--_a2) 18%, var(--_nav))) !important;
    border-bottom: 1px solid color-mix(in srgb, var(--_a) 24%, var(--_str)) !important;
  }
  html.la-light .la-hdr3-ribbon,
  html[data-la-pack="light"] .la-hdr3-ribbon {
    color: #0f172a !important;
    background: linear-gradient(90deg, color-mix(in srgb, var(--_a) 16%, #ffffff), color-mix(in srgb, var(--_a2) 12%, #ffffff)) !important;
  }
  .la-hdr3-rib-mob {
    display: none !important;
  }

  /* Main Navbar Row */
  header.la-header .la-header-inner {
    max-width: 1200px !important;
    width: 100% !important;
    margin: 0 auto !important;
    padding: 10px 20px !important;
    display: flex !important;
    align-items: center !important;
    justify-content: space-between !important;
    gap: 14px !important;
    min-height: 60px !important;
  }
  header.la-header .la-header-left {
    display: inline-flex !important;
    align-items: center !important;
    gap: 10px !important;
    min-width: 0 !important;
    flex-shrink: 0 !important;
  }

  /* Theme-Synced Brand Logo (Fixes Green-Stuck Logo in Navy/Violet/Light!) */
  header.la-header .la-brand-mark,
  header.la-header .pk-brand-mark {
    width: 34px !important;
    height: 34px !important;
    border-radius: 10px !important;
    background: var(--_btn) !important;
    color: var(--_btxt) !important;
    box-shadow: 0 6px 18px color-mix(in srgb, var(--_a) 34%, transparent) !important;
    display: grid !important;
    place-items: center !important;
    flex-shrink: 0 !important;
  }
  header.la-header .la-brand-mark i,
  header.la-header .pk-brand-mark i {
    color: var(--_btxt) !important;
  }
  header.la-header .la-brand-text,
  header.la-header .pk-brand-text {
    font-size: 18px !important;
    font-weight: 800 !important;
    letter-spacing: -0.015em !important;
    color: var(--_txt) !important;
    text-shadow: none !important;
  }
  header.la-header .la-brand-text span,
  header.la-header .pk-brand-text span {
    color: var(--_a) !important;
    text-shadow: 0 0 14px color-mix(in srgb, var(--_a) 34%, transparent) !important;
  }

  /* Desktop Center Nav Links */
  .la-hdr3-nav {
    display: inline-flex !important;
    align-items: center !important;
    gap: 6px !important;
    padding: 4px 6px !important;
    border-radius: 999px !important;
    background: color-mix(in srgb, var(--_a) 6%, transparent) !important;
    border: 1px solid var(--_str) !important;
  }
  .la-hdr3-nav a {
    padding: 6px 14px !important;
    border-radius: 999px !important;
    font-size: 13px !important;
    font-weight: 600 !important;
    color: var(--_mut) !important;
    text-decoration: none !important;
    transition: background .15s ease, color .15s ease !important;
    white-space: nowrap !important;
  }
  .la-hdr3-nav a:hover {
    background: color-mix(in srgb, var(--_a) 14%, transparent) !important;
    color: var(--_txt) !important;
  }
  html.la-light .la-hdr3-nav a,
  html[data-la-pack="light"] .la-hdr3-nav a {
    color: #334155 !important;
  }

  /* Right Tools */
  header.la-header .la-tools {
    display: inline-flex !important;
    align-items: center !important;
    gap: 8px !important;
    flex-shrink: 0 !important;
  }
  header.la-header .la-nav-login {
    padding: 8px 14px !important;
    border-radius: 11px !important;
    font-size: 13px !important;
    font-weight: 700 !important;
    border: 1px solid var(--_str) !important;
    color: var(--_txt) !important;
    text-decoration: none !important;
    white-space: nowrap !important;
  }
  header.la-header .pk-signup-btn,
  header.la-header .la-btn-mini {
    padding: 8px 15px !important;
    border-radius: 11px !important;
    font-size: 13px !important;
    font-weight: 800 !important;
    background: var(--_btn) !important;
    color: var(--_btxt) !important;
    border: none !important;
    box-shadow: 0 6px 18px color-mix(in srgb, var(--_a) 28%, transparent) !important;
    white-space: nowrap !important;
  }

  /* Tablet & Mobile Responsive (Zero Overflow on 320px–860px) */
  @media (max-width: 880px) {
    .la-hdr3-nav {
      display: none !important;
    }
  }
  @media (max-width: 640px) {
    .la-hdr3-ribbon {
      padding: 5px 10px !important;
      font-size: 11.5px !important;
    }
    .la-hdr3-rib-full {
      display: none !important;
    }
    .la-hdr3-rib-mob {
      display: inline !important;
    }
    header.la-header .la-header-inner {
      padding: 8px 12px !important;
      min-height: 52px !important;
      gap: 6px !important;
    }
    header.la-header .la-brand-mark,
    header.la-header .pk-brand-mark {
      width: 28px !important;
      height: 28px !important;
      border-radius: 8px !important;
      font-size: 13px !important;
    }
    header.la-header .la-brand-text,
    header.la-header .pk-brand-text {
      font-size: 15px !important;
    }
    header.la-header .la-tools {
      gap: 6px !important;
    }
    header.la-header .la-nav-login {
      padding: 6px 10px !important;
      font-size: 12px !important;
    }
    header.la-header .pk-signup-btn,
    header.la-header .la-btn-mini {
      padding: 6px 11px !important;
      font-size: 12px !important;
    }
  }
  @media (max-width: 440px) {
    header.la-header .la-nav-login {
      display: none !important;
    }
    header.la-header .la-pack-switch > i,
    header.la-header .pk-theme-strip > i {
      display: none !important;
    }
  }
</style>
CSS;

    // Cache-bust order-form.js so STYLE 10 Soft Card Stack dropdown loads immediately
    $html = str_replace('order-form.js?v=pro37', 'order-form.js?v=pro38', $html);

    $bodyPos = strripos($html, '</body>');
    if ($bodyPos !== false) {
        return substr($html, 0, $bodyPos) . "\n" . $hdrCss . "\n" . substr($html, $bodyPos);
    }
    return $html . "\n" . $hdrCss;
}

function la_patch_seo_guide_style01(string $html): string {
    if (stripos($html, 'id="seo-guide"') === false || stripos($html, 'id="la-seo-s01-style"') !== false) {
        return $html;
    }

    if (!preg_match('#<section class="la-section" id="seo-guide"[^>]*>(.*?)</section>#s', $html, $mSec)) {
        return $html;
    }
    $inner = $mSec[1];

    $kicker = 'เว็บปั้มไลค์';
    $h2 = 'เว็บปั้มไลค์ ปั้มฟอล ปั้มวิว จากแผงไทย';
    if (preg_match('#<div class="la-kicker">(.*?)</div>#s', $inner, $m)) { $kicker = trim($m[1]); }
    if (preg_match('#<h2>(.*?)</h2>#s', $inner, $m)) { $h2 = trim($m[1]); }

    $parasHtml = '';
    if (preg_match_all('#<p[^>]*>.*?</p>#s', $inner, $mPs)) {
        foreach ($mPs[0] as $pTag) {
            $parasHtml .= $pTag . "\n";
        }
    }

    $linksHtml = '';
    if (preg_match('#<div class="la-seo-links"[^>]*>(.*?)</div>#s', $inner, $mLinks)) {
        $linksHtml = trim($mLinks[1]);
    }

    $newSection = <<<HTML
<section class="la-section la-seo-s01" id="seo-guide">
    <div class="la-wrap">
      <div class="la-seo1-card">
        <div class="la-seo1-left">
          <div class="la-kicker la-seo1-kicker">{$kicker}</div>
          <h2 class="la-seo1-h2">{$h2}</h2>
          <div class="la-seo1-copy">
            {$parasHtml}
          </div>
        </div>
        <aside class="la-seo1-right" aria-label="หมวดหมู่บริการและคู่มือ">
          <div class="la-seo1-rtitle"><i class="ri-links-line"></i> หมวดหมู่บริการ &amp; คู่มือ</div>
          <div class="la-seo-links la-seo1-links">
            {$linksHtml}
          </div>
        </aside>
      </div>
    </div>
  </section>
HTML;

    $html = str_replace($mSec[0], $newSection, $html);

    $seoCss = <<<'CSS'
<style id="la-seo-s01-style">
  /* STYLE 01: Split Knowledge Card + Quick-Link Dock (#seo-guide) */
  .la-section.la-seo-s01 {
    --_a: var(--la-accent, var(--accent, #8ee31f));
    --_card: var(--la-card, var(--card, #0e1628));
    --_surf: var(--la-surface, var(--surface, #152038));
    --_str: var(--la-stroke, var(--stroke, rgba(148,163,184,0.18)));
    --_txt: var(--la-text, var(--text, #f8fafc));
    --_mut: var(--la-muted, var(--muted, #94a3b8));
    padding: 36px 0 46px !important;
    background: transparent !important;
  }
  .la-seo-s01 .la-seo1-card {
    display: grid !important;
    grid-template-columns: minmax(0, 1.35fr) minmax(260px, 0.85fr) !important;
    gap: 24px !important;
    align-items: start !important;
    background: var(--_card) !important;
    border: 1px solid color-mix(in srgb, var(--_a) 22%, var(--_str)) !important;
    border-radius: 24px !important;
    padding: 30px 28px !important;
    box-shadow: 0 20px 46px rgba(0,0,0,0.28) !important;
  }
  html.la-light .la-seo-s01 .la-seo1-card,
  html[data-la-pack="light"] .la-seo-s01 .la-seo1-card {
    box-shadow: 0 12px 32px rgba(15,23,42,0.06) !important;
  }
  .la-seo1-kicker {
    display: inline-flex !important;
    align-items: center !important;
    gap: 6px !important;
    padding: 5px 13px !important;
    border-radius: 999px !important;
    font-size: 12px !important;
    font-weight: 700 !important;
    line-height: 1.35 !important;
    color: var(--_a) !important;
    background: color-mix(in srgb, var(--_a) 14%, transparent) !important;
    border: 1px solid color-mix(in srgb, var(--_a) 30%, transparent) !important;
    margin-bottom: 10px !important;
  }
  .la-seo1-h2 {
    margin: 0 0 14px !important;
    font-size: clamp(1.38rem, 2.6vw, 1.85rem) !important;
    font-weight: 800 !important;
    line-height: 1.32 !important;
    color: var(--_txt) !important;
  }
  .la-seo1-copy {
    display: flex !important;
    flex-direction: column !important;
    gap: 10px !important;
  }
  .la-seo1-copy p {
    margin: 0 !important;
    font-size: 14px !important;
    line-height: 1.72 !important;
    color: var(--_mut) !important;
  }
  html.la-light .la-seo1-copy p,
  html[data-la-pack="light"] .la-seo1-copy p {
    color: #334155 !important;
  }

  /* Right Quick-Link Dock */
  .la-seo1-right {
    background: color-mix(in srgb, var(--_a) 5%, var(--_surf)) !important;
    border: 1px solid var(--_str) !important;
    border-radius: 18px !important;
    padding: 18px !important;
    display: flex !important;
    flex-direction: column !important;
    gap: 12px !important;
    min-width: 0 !important;
  }
  .la-seo1-rtitle {
    display: flex !important;
    align-items: center !important;
    gap: 7px !important;
    font-size: 13.5px !important;
    font-weight: 800 !important;
    color: var(--_a) !important;
    line-height: 1.4 !important;
  }
  .la-seo1-links {
    display: flex !important;
    flex-wrap: wrap !important;
    gap: 8px !important;
    margin: 0 !important;
  }
  .la-seo1-links a {
    display: inline-flex !important;
    align-items: center !important;
    min-height: 36px !important;
    padding: 6px 13px !important;
    border-radius: 999px !important;
    background: var(--_card) !important;
    border: 1px solid var(--_str) !important;
    color: var(--_txt) !important;
    font-size: 12.5px !important;
    font-weight: 600 !important;
    line-height: 1.35 !important;
    text-decoration: none !important;
    transition: border-color .15s ease, color .15s ease, transform .12s ease !important;
  }
  .la-seo1-links a:hover {
    border-color: var(--_a) !important;
    color: var(--_a) !important;
    transform: translateY(-1px) !important;
  }

  @media (max-width: 860px) {
    .la-seo-s01 .la-seo1-card {
      grid-template-columns: 1fr !important;
      gap: 18px !important;
      padding: 22px 18px !important;
      border-radius: 20px !important;
    }
  }
  @media (max-width: 560px) {
    .la-section.la-seo-s01 {
      padding: 24px 0 34px !important;
    }
    .la-seo-s01 .la-seo1-card {
      padding: 18px 15px !important;
      border-radius: 18px !important;
      gap: 16px !important;
    }
    .la-seo1-copy p {
      font-size: 13.5px !important;
      line-height: 1.68 !important;
    }
    .la-seo1-right {
      padding: 14px !important;
      border-radius: 15px !important;
    }
    .la-seo1-links {
      gap: 7px !important;
    }
    .la-seo1-links a {
      padding: 6px 11px !important;
      font-size: 12px !important;
    }
  }
</style>
CSS;

    // Cache-bust order-form.js so STYLE 10 Soft Card Stack dropdown loads immediately
    $html = str_replace('order-form.js?v=pro37', 'order-form.js?v=pro38', $html);

    $bodyPos = strripos($html, '</body>');
    if ($bodyPos !== false) {
        return substr($html, 0, $bodyPos) . "\n" . $seoCss . "\n" . substr($html, $bodyPos);
    }
    return $html . "\n" . $seoCss;
}

/**
 * STYLE 10: Minimal Luxury Frame (Apple-Style) — Homepage Bottom CTA (#contact .la-cta-band)
 * Preserves 100% of original Thai copy, checkmarks, signup/login links (including laOpenLogin),
 * adapts dynamically to all Classic 4 packs + 10 Signature themes (including Light), and fits mobile 100%.
 */
function la_patch_cta_style10(string $html): string
{
    if (stripos($html, 'id="la-cta-s10-style"') !== false) {
        return $html;
    }
    if (stripos($html, 'id="contact"') === false || stripos($html, 'la-cta-band') === false) {
        return $html;
    }

    $html = preg_replace_callback(
        '#<section\b([^>]*\bid="contact"[^>]*)>(.*?)</section>#s',
        function ($m) {
            $attrs = $m[1];
            $inner = $m[2];

            if (stripos($inner, 'la-cta-band') === false) {
                return $m[0];
            }

            if (preg_match('/class="([^"]*)"/', $attrs)) {
                $attrs = preg_replace('/class="([^"]*)"/', 'class="$1 la-cta-s10"', $attrs, 1);
            } else {
                $attrs .= ' class="la-cta-s10"';
            }

            $kicker = 'ส่งงานอัตโนมัติ 24 ชม. · ไม่ขอรหัสผ่าน';
            if (preg_match('#<p\b[^>]*class="[^"]*la-kicker[^"]*"[^>]*>(.*?)</p>#s', $inner, $mk)) {
                $kicker = trim($mk[1]);
            }

            $heading = 'พร้อมดันยอดโซเชียลแล้วหรือยัง?';
            if (preg_match('#<h2\b[^>]*>(.*?)</h2>#s', $inner, $mh)) {
                $heading = trim($mh[1]);
            }

            $sub = 'สมัครฟรี เติมเครดิต แล้วสั่งได้จากแดชบอร์ดทันที';
            if (preg_match('#<p\b[^>]*class="[^"]*\bsub\b[^"]*"[^>]*>(.*?)</p>#s', $inner, $ms)) {
                $sub = trim($ms[1]);
            }

            $checksHtml = '';
            if (preg_match('#<ul\b[^>]*class="[^"]*la-cta-checks[^"]*"[^>]*>(.*?)</ul>#s', $inner, $mc)) {
                if (preg_match_all('#<li\b[^>]*>(.*?)</li>#s', $mc[1], $mLis)) {
                    foreach ($mLis[1] as $liBody) {
                        $txt = trim(strip_tags($liBody));
                        if ($txt !== '') {
                            $checksHtml .= '<span class="la-c10-chk"><i>&#10003;</i><span>' . htmlspecialchars($txt, ENT_QUOTES, 'UTF-8') . '</span></span>';
                        }
                    }
                }
            }
            if ($checksHtml === '') {
                $checksHtml = '<span class="la-c10-chk"><i>&#10003;</i><span>ไม่ขอรหัสผ่าน</span></span>'
                    . '<span class="la-c10-chk"><i>&#10003;</i><span>พร้อมเพย์ • ทรูมันนี่ • โอนธนาคาร</span></span>'
                    . '<span class="la-c10-chk"><i>&#10003;</i><span>อัตโนมัติ 24 ชม.</span></span>';
            }

            $actsHtml = '<a class="la-btn" href="/signup">สมัครใช้งานฟรี</a>'
                . '<a class="la-btn la-btn-ghost" href="/signin" onclick="laOpenLogin(event)">เข้าสู่ระบบ</a>';
            if (preg_match('#<div\b[^>]*class="(?:[^"]*\s)?la-cta(?:\s[^"]*)?"[^>]*>(.*?)</div>#s', $inner, $ma)) {
                $actsHtml = trim($ma[1]);
            }

            $rebuilt = '<div class="la-wrap">'
                . '<div class="la-cta-band la-c10-frame">'
                . '<div class="la-c10-badge"><span class="la-c10-dot" aria-hidden="true"></span><span>' . $kicker . '</span></div>'
                . '<h2 class="la-c10-title">' . $heading . '</h2>'
                . '<p class="la-c10-sub">' . $sub . '</p>'
                . '<div class="la-cta la-c10-acts">' . $actsHtml . '</div>'
                . '<div class="la-c10-meta">' . $checksHtml . '</div>'
                . '</div>'
                . '</div>';

            return '<section' . $attrs . '>' . $rebuilt . '</section>';
        },
        $html,
        1
    );

    $ctaCss = <<<'CSS'
<style id="la-cta-s10-style">
  /* STYLE 10: Minimal Luxury Frame (Apple-Style) — #contact .la-cta-band */
  .la-section.la-cta-s10 {
    --_a: var(--la-accent, var(--accent, #8ee31f));
    --_a2: var(--la-accent2, var(--accent2, #5eb516));
    --_card: var(--la-card, var(--card, #0e151f));
    --_surf: var(--la-surface, var(--surface, #131c29));
    --_str: var(--la-stroke, var(--stroke, rgba(148,163,184,0.16)));
    --_txt: var(--la-text, var(--text, #f8fafc));
    --_mut: var(--la-muted, var(--muted, #94a3b8));
    --_btn: var(--la-btn, var(--grad, linear-gradient(135deg, var(--_a), var(--_a2))));
    --_btxt: var(--la-btn-text, var(--btn-text, #071108));
    padding: 28px 0 46px !important;
  }
  .la-cta-s10,
  .la-cta-s10 * {
    box-sizing: border-box !important;
  }
  .la-cta-s10 .la-cta-band.la-c10-frame {
    position: relative !important;
    overflow: hidden !important;
    text-align: center !important;
    border-radius: 30px !important;
    padding: 52px 36px 40px !important;
    background: var(--_card) !important;
    background-image: radial-gradient(620px 220px at 50% -20%, color-mix(in srgb, var(--_a) 12%, transparent), transparent 72%) !important;
    border: 1px solid var(--_str) !important;
    box-shadow: inset 0 1px 0 rgba(255,255,255,0.10), 0 28px 64px -32px rgba(0,0,0,0.62) !important;
    display: flex !important;
    flex-direction: column !important;
    align-items: center !important;
  }
  .la-cta-s10 .la-cta-band.la-c10-frame::before,
  .la-cta-s10 .la-cta-band.la-c10-frame::after {
    content: none !important;
    display: none !important;
  }
  html.la-light .la-cta-s10 .la-cta-band.la-c10-frame,
  html[data-la-pack="light"] .la-cta-s10 .la-cta-band.la-c10-frame {
    background: #ffffff !important;
    background-image: radial-gradient(620px 220px at 50% -20%, color-mix(in srgb, var(--_a) 10%, transparent), transparent 72%) !important;
    border-color: rgba(15,23,42,0.10) !important;
    box-shadow: inset 0 1px 0 #ffffff, 0 20px 50px -28px rgba(15,23,42,0.16) !important;
  }

  .la-c10-badge {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 8px !important;
    padding: 6px 15px !important;
    border-radius: 999px !important;
    border: 1px solid var(--_str) !important;
    background: color-mix(in srgb, var(--_surf) 75%, transparent) !important;
    font-size: 12.5px !important;
    font-weight: 700 !important;
    color: var(--_mut) !important;
    margin: 0 0 18px !important;
    line-height: 1.4 !important;
  }
  .la-c10-dot {
    width: 8px !important;
    height: 8px !important;
    border-radius: 50% !important;
    background: var(--_a) !important;
    box-shadow: 0 0 10px var(--_a) !important;
    flex-shrink: 0 !important;
  }
  html.la-light .la-c10-badge,
  html[data-la-pack="light"] .la-c10-badge {
    background: #f8fafc !important;
    border-color: rgba(15,23,42,0.10) !important;
    color: #475569 !important;
  }

  .la-c10-title {
    margin: 0 0 12px !important;
    font-size: clamp(1.7rem, 3.8vw, 2.75rem) !important;
    font-weight: 900 !important;
    line-height: 1.15 !important;
    letter-spacing: -0.02em !important;
    color: var(--_txt) !important;
    max-width: 720px !important;
  }
  html.la-light .la-c10-title,
  html[data-la-pack="light"] .la-c10-title {
    color: #0f172a !important;
  }

  .la-c10-sub {
    margin: 0 auto 28px !important;
    font-size: 15.5px !important;
    line-height: 1.65 !important;
    color: var(--_mut) !important;
    max-width: 520px !important;
  }
  html.la-light .la-c10-sub,
  html[data-la-pack="light"] .la-c10-sub {
    color: #475569 !important;
  }

  .la-cta.la-c10-acts {
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    flex-wrap: wrap !important;
    gap: 12px !important;
    margin: 0 0 28px !important;
    width: 100% !important;
  }
  .la-cta.la-c10-acts .la-btn {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 8px !important;
    min-height: 48px !important;
    padding: 12px 28px !important;
    border-radius: 999px !important;
    font-size: 15px !important;
    font-weight: 800 !important;
    text-decoration: none !important;
    background: var(--_btn) !important;
    color: var(--_btxt) !important;
    border: 1px solid transparent !important;
    box-shadow: 0 12px 28px -10px color-mix(in srgb, var(--_a) 55%, transparent) !important;
    transition: transform .16s ease, box-shadow .16s ease !important;
  }
  .la-cta.la-c10-acts .la-btn:hover {
    transform: translateY(-2px) !important;
  }
  .la-cta.la-c10-acts .la-btn.la-btn-ghost {
    background: color-mix(in srgb, var(--_surf) 82%, transparent) !important;
    color: var(--_txt) !important;
    border: 1px solid var(--_str) !important;
    box-shadow: none !important;
  }
  .la-cta.la-c10-acts .la-btn.la-btn-ghost:hover {
    border-color: var(--_a) !important;
    color: var(--_a) !important;
  }
  html.la-light .la-cta.la-c10-acts .la-btn.la-btn-ghost,
  html[data-la-pack="light"] .la-cta.la-c10-acts .la-btn.la-btn-ghost {
    background: #f8fafc !important;
    color: #0f172a !important;
    border-color: rgba(15,23,42,0.14) !important;
  }

  .la-c10-meta {
    display: flex !important;
    flex-wrap: wrap !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 10px 24px !important;
    padding-top: 22px !important;
    border-top: 1px solid var(--_str) !important;
    width: 100% !important;
    max-width: 720px !important;
  }
  html.la-light .la-c10-meta,
  html[data-la-pack="light"] .la-c10-meta {
    border-top-color: rgba(15,23,42,0.10) !important;
  }
  .la-c10-chk {
    display: inline-flex !important;
    align-items: center !important;
    gap: 7px !important;
    font-size: 13px !important;
    font-weight: 600 !important;
    color: var(--_txt) !important;
    line-height: 1.4 !important;
  }
  html.la-light .la-c10-chk,
  html[data-la-pack="light"] .la-c10-chk {
    color: #1e293b !important;
  }
  .la-c10-chk i {
    width: 18px !important;
    height: 18px !important;
    border-radius: 50% !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    font-style: normal !important;
    font-size: 11px !important;
    font-weight: 900 !important;
    background: color-mix(in srgb, var(--_a) 18%, transparent) !important;
    color: var(--_a) !important;
    flex-shrink: 0 !important;
  }

  @media (max-width: 640px) {
    .la-section.la-cta-s10 {
      padding: 18px 0 34px !important;
    }
    .la-cta-s10 .la-cta-band.la-c10-frame {
      border-radius: 22px !important;
      padding: 32px 18px 26px !important;
    }
    .la-c10-badge {
      font-size: 11.5px !important;
      padding: 5px 12px !important;
      margin-bottom: 14px !important;
    }
    .la-c10-title {
      font-size: clamp(1.42rem, 6.4vw, 1.85rem) !important;
      line-height: 1.22 !important;
      margin-bottom: 10px !important;
    }
    .la-c10-sub {
      font-size: 13.5px !important;
      margin-bottom: 20px !important;
    }
    .la-cta.la-c10-acts {
      flex-direction: column !important;
      gap: 10px !important;
      margin-bottom: 20px !important;
    }
    .la-cta.la-c10-acts .la-btn {
      width: 100% !important;
      min-height: 46px !important;
      font-size: 14.5px !important;
    }
    .la-c10-meta {
      gap: 8px 14px !important;
      padding-top: 16px !important;
    }
    .la-c10-chk {
      font-size: 12px !important;
    }
  }
</style>
CSS;

    // Cache-bust order-form.js so STYLE 10 Soft Card Stack dropdown loads immediately
    $html = str_replace('order-form.js?v=pro37', 'order-form.js?v=pro38', $html);

    $bodyPos = strripos($html, '</body>');
    if ($bodyPos !== false) {
        return substr($html, 0, $bodyPos) . "\n" . $ctaCss . "\n" . substr($html, $bodyPos);
    }
    return $html . "\n" . $ctaCss;
}

/**
 * STYLE 01: Balanced Bento Pro Footer (#site-footer)
 * - Moves the 4 payment chips cleanly into .la-foot-brand under the live status pill.
 * - Splits the 16-link "บริการ" column into a balanced 2-column sub-grid.
 * - Preserves 100% of links, icons, logged-in/logged-out account links, quick pills, and copyright.
 * - Adapts dynamically to all Classic 4 packs + 10 Signature themes (including Light) and fits mobile 100%.
 */
function la_patch_footer_style01(string $html): string
{
    if (stripos($html, 'id="la-footer-s01-style"') !== false) {
        return $html;
    }
    if (stripos($html, 'id="site-footer"') === false) {
        return $html;
    }

    $html = preg_replace_callback(
        '#<footer\b([^>]*\bid="site-footer"[^>]*)>(.*?)</footer>#s',
        function ($m) {
            $attrs = $m[1];
            $inner = $m[2];

            if (preg_match('/class="([^"]*)"/', $attrs)) {
                $attrs = preg_replace('/class="([^"]*)"/', 'class="$1 la-foot-s01"', $attrs, 1);
            } else {
                $attrs .= ' class="la-foot-s01"';
            }

            // Extract payment <span> chips from the "ชำระเงิน" column and place them neatly inside .la-foot-brand
            $payChipsHtml = '';
            if (preg_match('#<nav\b[^>]*aria-label="ชำระเงิน"[^>]*>(.*?)</nav>#s', $inner, $mp)) {
                if (preg_match_all('#<span\b[^>]*>.*?</span>#s', $mp[1], $mSpans)) {
                    foreach ($mSpans[0] as $sp) {
                        $payChipsHtml .= '<span class="la-f01-pay">' . preg_replace('#^<span\b[^>]*>|</span>$#s', '', $sp) . '</span>';
                    }
                }
                if ($payChipsHtml !== '') {
                    // Remove the standalone payment column so .la-foot-nav has 3 balanced columns
                    $inner = str_replace($mp[0], '', $inner);
                    // Inject payment chips at the end of .la-foot-brand
                    $inner = preg_replace(
                        '#(<div\b[^>]*class="[^"]*la-foot-brand[^"]*"[^>]*>.*?)(</div>)#s',
                        '$1<div class="la-f01-pays">' . $payChipsHtml . '</div>$2',
                        $inner,
                        1
                    );
                }
            }

            // Wrap links inside "บริการ" nav into a 2-column sub-grid while keeping <h5> as heading
            $inner = preg_replace_callback(
                '#(<nav\b[^>]*aria-label="บริการ"[^>]*>\s*<h5\b[^>]*>.*?</h5>)(.*?)(</nav>)#s',
                function ($ms) {
                    return $ms[1] . '<div class="la-f01-svc2">' . trim($ms[2]) . '</div>' . $ms[3];
                },
                $inner,
                1
            );

            return '<footer' . $attrs . '>' . $inner . '</footer>';
        },
        $html,
        1
    );

    $footCss = <<<'CSS'
<style id="la-footer-s01-style">
  /* STYLE 01: Balanced Bento Pro Footer (#site-footer.la-foot-s01) */
  footer.la-footer.la-foot-s01 {
    --_a: var(--la-accent, var(--accent, #8ee31f));
    --_a2: var(--la-accent2, var(--accent2, #5eb516));
    --_card: var(--la-card, var(--card, #0e151f));
    --_surf: var(--la-surface, var(--surface, #131c29));
    --_str: var(--la-stroke, var(--stroke, rgba(148,163,184,0.16)));
    --_txt: var(--la-text, var(--text, #f8fafc));
    --_mut: var(--la-muted, var(--muted, #94a3b8));
    --_btn: var(--la-btn, var(--grad, linear-gradient(135deg, var(--_a), var(--_a2))));
    --_btxt: var(--la-btn-text, var(--btn-text, #071108));
    background: transparent !important;
    border-top: 0 !important;
    padding: 12px 16px 36px !important;
  }
  footer.la-foot-s01,
  footer.la-foot-s01 * {
    box-sizing: border-box !important;
  }
  footer.la-foot-s01 .la-foot-shell {
    max-width: 1180px !important;
    margin: 0 auto !important;
    background: var(--_card) !important;
    border: 1px solid var(--_str) !important;
    border-radius: 26px !important;
    padding: 36px 36px 24px !important;
    box-shadow: 0 24px 60px -30px rgba(0,0,0,0.55) !important;
    display: grid !important;
    grid-template-columns: 1.05fr 2.45fr !important;
    column-gap: 32px !important;
    row-gap: 0 !important;
    align-items: start !important;
  }
  html.la-light footer.la-foot-s01 .la-foot-shell,
  html[data-la-pack="light"] footer.la-foot-s01 .la-foot-shell {
    background: #ffffff !important;
    border-color: rgba(15,23,42,0.10) !important;
    box-shadow: 0 18px 46px -26px rgba(15,23,42,0.14) !important;
  }

  /* Brand Column */
  footer.la-foot-s01 .la-foot-brand {
    display: flex !important;
    flex-direction: column !important;
    align-items: flex-start !important;
    gap: 12px !important;
    padding-bottom: 24px !important;
  }
  footer.la-foot-s01 .la-brand {
    display: inline-flex !important;
    align-items: center !important;
    gap: 10px !important;
    text-decoration: none !important;
  }
  footer.la-foot-s01 .la-brand-mark {
    width: 36px !important;
    height: 36px !important;
    border-radius: 11px !important;
    display: grid !important;
    place-items: center !important;
    background: var(--_btn) !important;
    color: var(--_btxt) !important;
    font-size: 18px !important;
    box-shadow: 0 8px 20px -6px color-mix(in srgb, var(--_a) 55%, transparent) !important;
  }
  footer.la-foot-s01 .la-brand-text {
    font-size: 19px !important;
    font-weight: 900 !important;
    color: var(--_txt) !important;
    letter-spacing: -0.01em !important;
  }
  footer.la-foot-s01 .la-brand-text em {
    font-style: normal !important;
    color: var(--_a) !important;
  }
  html.la-light footer.la-foot-s01 .la-brand-text,
  html[data-la-pack="light"] footer.la-foot-s01 .la-brand-text {
    color: #0f172a !important;
  }
  footer.la-foot-s01 .la-foot-lead {
    margin: 0 !important;
    font-size: 13px !important;
    line-height: 1.65 !important;
    color: var(--_mut) !important;
    max-width: 290px !important;
  }
  html.la-light footer.la-foot-s01 .la-foot-lead,
  html[data-la-pack="light"] footer.la-foot-s01 .la-foot-lead {
    color: #475569 !important;
  }
  footer.la-foot-s01 .la-foot-live {
    margin: 0 !important;
    display: inline-flex !important;
    align-items: center !important;
    gap: 8px !important;
    padding: 5px 12px !important;
    border-radius: 999px !important;
    background: color-mix(in srgb, var(--_a) 13%, transparent) !important;
    border: 1px solid color-mix(in srgb, var(--_a) 30%, transparent) !important;
    color: var(--_a) !important;
    font-size: 12px !important;
    font-weight: 700 !important;
  }
  footer.la-foot-s01 .la-foot-live i {
    width: 7px !important;
    height: 7px !important;
    border-radius: 50% !important;
    background: var(--_a) !important;
    box-shadow: 0 0 8px var(--_a) !important;
    display: inline-block !important;
  }
  footer.la-foot-s01 .la-f01-pays {
    display: flex !important;
    flex-wrap: wrap !important;
    gap: 7px !important;
    margin-top: 4px !important;
  }
  footer.la-foot-s01 .la-f01-pay {
    display: inline-flex !important;
    align-items: center !important;
    gap: 6px !important;
    padding: 5px 10px !important;
    border-radius: 9px !important;
    background: var(--_surf) !important;
    border: 1px solid var(--_str) !important;
    font-size: 11.5px !important;
    font-weight: 700 !important;
    color: var(--_txt) !important;
  }
  footer.la-foot-s01 .la-f01-pay i {
    color: var(--_a) !important;
    font-size: 13px !important;
  }
  html.la-light footer.la-foot-s01 .la-f01-pay,
  html[data-la-pack="light"] footer.la-foot-s01 .la-f01-pay {
    background: #f8fafc !important;
    border-color: rgba(15,23,42,0.10) !important;
    color: #1e293b !important;
  }

  /* 3 Balanced Nav Columns (Services 2-col + Help + Account) */
  footer.la-foot-s01 .la-foot-nav {
    display: grid !important;
    grid-template-columns: 1.55fr 0.85fr 0.75fr !important;
    gap: 24px !important;
    padding-bottom: 24px !important;
  }
  footer.la-foot-s01 .la-foot-col {
    display: flex !important;
    flex-direction: column !important;
    gap: 7px !important;
    min-width: 0 !important;
  }
  footer.la-foot-s01 .la-foot-col h5 {
    margin: 0 0 6px !important;
    font-size: 13px !important;
    font-weight: 800 !important;
    color: var(--_txt) !important;
    letter-spacing: 0.01em !important;
  }
  html.la-light footer.la-foot-s01 .la-foot-col h5,
  html[data-la-pack="light"] footer.la-foot-s01 .la-foot-col h5 {
    color: #0f172a !important;
  }
  footer.la-foot-s01 .la-f01-svc2 {
    display: grid !important;
    grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
    gap: 7px 14px !important;
  }
  footer.la-foot-s01 .la-foot-col a {
    color: var(--_mut) !important;
    text-decoration: none !important;
    font-size: 13px !important;
    line-height: 1.45 !important;
    transition: color .15s ease !important;
    white-space: nowrap !important;
    overflow: hidden !important;
    text-overflow: ellipsis !important;
  }
  footer.la-foot-s01 .la-foot-col a:hover {
    color: var(--_a) !important;
  }
  html.la-light footer.la-foot-s01 .la-foot-col a,
  html[data-la-pack="light"] footer.la-foot-s01 .la-foot-col a {
    color: #475569 !important;
  }
  html.la-light footer.la-foot-s01 .la-foot-col a:hover,
  html[data-la-pack="light"] footer.la-foot-s01 .la-foot-col a:hover {
    color: var(--_a) !important;
  }

  /* Quick Action Strip (Full Width Row 2) */
  footer.la-foot-s01 .la-foot-quick {
    grid-column: 1 / -1 !important;
    display: flex !important;
    align-items: center !important;
    flex-wrap: wrap !important;
    gap: 9px !important;
    padding: 18px 0 !important;
    border-top: 1px solid var(--_str) !important;
    border-bottom: 1px solid var(--_str) !important;
    margin: 0 !important;
  }
  html.la-light footer.la-foot-s01 .la-foot-quick,
  html[data-la-pack="light"] footer.la-foot-s01 .la-foot-quick {
    border-color: rgba(15,23,42,0.10) !important;
  }
  footer.la-foot-s01 .la-foot-quick a {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 7px !important;
    min-height: 38px !important;
    padding: 7px 14px !important;
    border-radius: 11px !important;
    background: var(--_surf) !important;
    border: 1px solid var(--_str) !important;
    color: var(--_txt) !important;
    text-decoration: none !important;
    font-size: 12.5px !important;
    font-weight: 700 !important;
    transition: border-color .15s ease, color .15s ease, transform .12s ease !important;
  }
  footer.la-foot-s01 .la-foot-quick a i {
    color: var(--_a) !important;
    font-size: 14px !important;
  }
  footer.la-foot-s01 .la-foot-quick a:hover {
    border-color: var(--_a) !important;
    color: var(--_a) !important;
    transform: translateY(-1px) !important;
  }
  html.la-light footer.la-foot-s01 .la-foot-quick a,
  html[data-la-pack="light"] footer.la-foot-s01 .la-foot-quick a {
    background: #f8fafc !important;
    border-color: rgba(15,23,42,0.10) !important;
    color: #0f172a !important;
  }

  /* Copyright Bar (Full Width Row 3) */
  footer.la-foot-s01 .la-foot-copy {
    grid-column: 1 / -1 !important;
    display: flex !important;
    align-items: center !important;
    justify-content: space-between !important;
    flex-wrap: wrap !important;
    gap: 8px 16px !important;
    padding-top: 16px !important;
    margin: 0 !important;
    border-top: 0 !important;
    font-size: 12px !important;
    color: var(--_mut) !important;
    line-height: 1.55 !important;
  }
  html.la-light footer.la-foot-s01 .la-foot-copy,
  html[data-la-pack="light"] footer.la-foot-s01 .la-foot-copy {
    color: #64748b !important;
  }

  /* Tablet */
  @media (max-width: 960px) {
    footer.la-foot-s01 .la-foot-shell {
      grid-template-columns: 1fr !important;
      padding: 28px 24px 20px !important;
    }
    footer.la-foot-s01 .la-foot-brand {
      padding-bottom: 20px !important;
      border-bottom: 1px solid var(--_str) !important;
      margin-bottom: 20px !important;
    }
    footer.la-foot-s01 .la-foot-nav {
      grid-template-columns: 1.4fr 0.8fr 0.8fr !important;
      gap: 20px !important;
    }
  }

  /* Mobile */
  @media (max-width: 640px) {
    footer.la-footer.la-foot-s01 {
      padding: 8px 12px 26px !important;
    }
    footer.la-foot-s01 .la-foot-shell {
      border-radius: 20px !important;
      padding: 22px 16px 18px !important;
    }
    footer.la-foot-s01 .la-foot-nav {
      grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
      gap: 20px 14px !important;
      padding-bottom: 18px !important;
    }
    footer.la-foot-s01 .la-foot-col[aria-label="บริการ"] {
      grid-column: 1 / -1 !important;
    }
    footer.la-foot-s01 .la-f01-svc2 {
      grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
      gap: 7px 12px !important;
    }
    footer.la-foot-s01 .la-foot-col a {
      font-size: 12.5px !important;
    }
    footer.la-foot-s01 .la-foot-quick {
      display: grid !important;
      grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
      gap: 8px !important;
      padding: 14px 0 !important;
    }
    footer.la-foot-s01 .la-foot-quick a {
      width: 100% !important;
      min-height: 40px !important;
      font-size: 12.5px !important;
    }
    footer.la-foot-s01 .la-foot-copy {
      flex-direction: column !important;
      align-items: flex-start !important;
      font-size: 11.5px !important;
      padding-top: 14px !important;
    }
  }
</style>
CSS;

    // Cache-bust order-form.js so STYLE 10 Soft Card Stack dropdown loads immediately
    $html = str_replace('order-form.js?v=pro37', 'order-form.js?v=pro38', $html);

    $bodyPos = strripos($html, '</body>');
    if ($bodyPos !== false) {
        return substr($html, 0, $bodyPos) . "\n" . $footCss . "\n" . substr($html, $bodyPos);
    }
    return $html . "\n" . $footCss;
}

/**
 * High-CTR SEO Boost + FAQPage JSON-LD Schema for Top 7 Money Pages
 * Tailored directly to live Google Search Console top-impression & page-1-boundary queries.
 */
function la_patch_seo_ctr_boost(string $html, string $path): string
{
    if (stripos($html, 'id="la-seo-faq-ld"') !== false) {
        return $html;
    }
    $cleanPath = '/' . trim((string)parse_url($path, PHP_URL_PATH), '/');
    if ($cleanPath === '/') {
        // homepage
    }

    $seoMap = [
        '/' => [
            'title' => 'เว็บปั้มไลค์ ปั้มฟอล ปั้มวิว ราคาถูก เริ่มต้น 1 บาท 24 ชม. | Likes Auto',
            'desc'  => 'เว็บปั้มไลค์ ปั้มฟอล ปั้มวิว ราคาถูก เริ่มต้น 1 บาท รองรับ TikTok Instagram IG Facebook YouTube Twitter ไม่ขอรหัสผ่าน ระบบอัตโนมัติ 24 ชม. เติมพร้อมเพย์สแกน QR เข้าทันที',
            'faqs'  => [
                ['q' => 'เว็บปั้มไลค์ Likes Auto ต้องใช้รหัสผ่านไหม?', 'a' => 'ไม่ต้องใช้รหัสผ่านครับ ใช้เพียงลิงก์โพสต์หรือลิงก์โปรไฟล์สาธารณะเท่านั้น ปลอดภัย 100%'],
                ['q' => 'เติมเครดิตขั้นต่ำกี่บาท และรองรับช่องทางไหนบ้าง?', 'a' => 'เติมเครดิตขั้นต่ำเริ่มต้นเพียง 1 บาท รองรับสแกน QR พร้อมเพย์ทุกธนาคาร ทรูมันนี่ และการโอนเงิน ตรวจสลิปอัตโนมัติ 24 ชม.'],
                ['q' => 'มีบริการปั้มไลค์ ปั้มฟอล ปั้มวิว แพลตฟอร์มไหนบ้าง?', 'a' => 'รองรับครบทุกแพลตฟอร์ม ทั้ง TikTok, Instagram (IG), Facebook, YouTube, X (Twitter), Telegram, Spotify และ Shopee'],
            ],
        ],
        '/tiktok' => [
            'title' => 'ปั้มวิว TikTok ราคาถูก เริ่มต้น 1 บาท ปั้มไลค์ ปั้มฟอล ติ๊กต๊อก 24 ชม. | Likes Auto',
            'desc'  => 'ปั้มวิว TikTok ราคาถูก ปั๊มไลค์ ปั้มฟอล และเพิ่มผู้ติดตามติ๊กต๊อก ดันคลิปขึ้นฟีด FYP เริ่มงานไว ไม่ขอรหัสผ่าน เติมพร้อมเพย์อัตโนมัติ 24 ชม. ทดลองสั่งจำนวนน้อยได้ทันที',
            'faqs'  => [
                ['q' => 'ปั้มวิว TikTok ราคาถูก เริ่มต้นเท่าไร?', 'a' => 'ปั้มวิว TikTok ราคาถูกเริ่มต้นหลักสตางค์ต่อ 1,000 วิว สามารถทดลองสั่งขั้นต่ำน้อยๆ และเติมเครดิตพร้อมเพย์ได้ตลอด 24 ชม.'],
                ['q' => 'ปั๊มไลค์และปั้มฟอลติ๊กต๊อกต้องให้รหัสผ่านไหม?', 'a' => 'ไม่ต้องให้รหัสผ่านครับ แค่เปิดคลิปหรือช่องเป็นสาธารณะแล้ววางลิงก์สั่งงาน ระบบจะส่งยอดให้อัตโนมัติทันที'],
            ],
        ],
        '/youtube' => [
            'title' => 'ปั้มวิว YouTube ยูทูป ราคาถูก ปั้มผู้ติดตาม เพิ่มซับ เพิ่มชั่วโมง | Likes Auto',
            'desc'  => 'เว็บปั้มวิว YouTube ปั้มวิวยูทูป ปั้มผู้ติดตามยูทูป เพิ่มซับ และเพิ่มชั่วโมงรับชม ราคาถูก ไม่ขอรหัสผ่าน เติมพร้อมเพย์อัตโนมัติ 24 ชม. เหมาะสำหรับสายทำช่องและสร้างรายได้',
            'faqs'  => [
                ['q' => 'ปั้มวิว YouTube และเพิ่มชั่วโมงรับชมปลอดภัยไหม?', 'a' => 'ปลอดภัยครับ ระบบใช้เพียงลิงก์วิดีโอหรือลิงก์ช่อง YouTube สาธารณะโดยไม่ขอรหัสผ่าน สามารถเลือกแพ็กเกจที่มีรับประกันเติมยอดได้'],
                ['q' => 'ปั้มผู้ติดตามยูทูป (เพิ่มซับ) ใช้เวลานานไหม?', 'a' => 'ระบบส่งงานอัตโนมัติ 24 ชม. เริ่มทยอยขึ้นตามคิวอย่างเป็นธรรมชาติ สามารถติดตามสถานะได้แบบเรียลไทม์จากหน้าออเดอร์'],
            ],
        ],
        '/instagram' => [
            'title' => 'ปั้มไลค์ IG ไอจี ราคาถูก ปั้มฟอลไอจี เพิ่มผู้ติดตาม Instagram 24 ชม. | Likes Auto',
            'desc'  => 'เว็บปั้มไลค์ IG ปั๊มไลค์ไอจี ปั้มฟอลไอจี ซื้อไลค์ไอจี และเพิ่มวิวรีล Instagram ราคาถูก ไม่ขอรหัสผ่าน เติมพร้อมเพย์อัตโนมัติ 24 ชม. ยอดขึ้นไวเป็นธรรมชาติ',
            'faqs'  => [
                ['q' => 'ปั้มไลค์ IG และปั้มฟอลไอจีต้องตั้งค่าบัญชีอย่างไร?', 'a' => 'เพียงตั้งค่าบัญชี Instagram (IG) เป็นสาธารณะ (Public) แล้ววางลิงก์โปรไฟล์หรือโพสต์ ไม่ต้องให้รหัสผ่าน'],
                ['q' => 'ซื้อไลค์ไอจีและเพิ่มยอดฟอลไอจีมีแบบไม่ลดไหม?', 'a' => 'มีแพ็กเกจคุณภาพสูงและแพ็กเกจรับประกันเติมยอด (Refill) ให้เลือกชัดเจนในหน้าสั่งซื้อครับ'],
            ],
        ],
        '/twitter' => [
            'title' => 'ปั้มผู้ติดตาม Twitter ทวิต ราคาถูก ปั้มฟอลทวิต ปั้มไลค์ รีทวีต X | Likes Auto',
            'desc'  => 'ปั้มผู้ติดตาม Twitter ปั้มฟอลทวิต เพิ่ม Follower X ปั้มไลค์และรีทวีต ราคาถูก เริ่มงานไว ไม่ขอรหัสผ่าน เติมพร้อมเพย์อัตโนมัติ 24 ชม. รองรับทั้งบัญชีทั่วไปและร้านค้า',
            'faqs'  => [
                ['q' => 'ปั้มผู้ติดตามทวิต (Twitter / X) ใช้รหัสผ่านไหม?', 'a' => 'ไม่ใช้รหัสผ่านครับ ใช้เพียงลิงก์โปรไฟล์หรือลิงก์โพสต์ X ที่ตั้งเป็นสาธารณะ ส่งงานอัตโนมัติ 24 ชม.'],
            ],
        ],
        '/facebook' => [
            'title' => 'ปั้มไลค์ Facebook เฟสบุ๊ค ราคาถูก ซื้อไลค์เพจ ปั้มผู้ติดตาม คนดูไลฟ์ | Likes Auto',
            'desc'  => 'เว็บปั้มไลค์ Facebook เฟสบุ๊ค ซื้อไลค์เพจ ซื้อไลค์โพสต์ เพิ่มผู้ติดตามเพจ และคนดูไลฟ์สด ราคาถูก ไม่ขอรหัสผ่าน เติมพร้อมเพย์อัตโนมัติ 24 ชม.',
            'faqs'  => [
                ['q' => 'ซื้อไลค์เพจและปั้มไลค์ Facebook ต้องตั้งเป็นแอดมินเพจไหม?', 'a' => 'ไม่ต้องตั้งเป็นแอดมินและไม่ต้องให้รหัสผ่านครับ ใช้เพียงลิงก์เพจหรือลิงก์โพสต์ที่เปิดสาธารณะเท่านั้น'],
            ],
        ],
        '/thai-likes' => [
            'title' => 'ปั้มไลค์คนไทยแท้ ราคาถูก เริ่มต้น 1 บาท ไม่ขอรหัสผ่าน 24 ชม. | Likes Auto',
            'desc'  => 'บริการปั้มไลค์คนไทยแท้ เพิ่มผู้ติดตามคนไทย Facebook Instagram TikTok ราคาถูก ยอดขึ้นเป็นธรรมชาติ ไม่ขอรหัสผ่าน เติมพร้อมเพย์อัตโนมัติ 24 ชม.',
            'faqs'  => [
                ['q' => 'ปั้มไลค์คนไทยต่างจากไลค์ต่างชาติอย่างไร?', 'a' => 'บัญชีคนไทยจะมีชื่อและโปรไฟล์ภาษาไทย ทำให้โพสต์และเพจร้านค้าดูน่าเชื่อถือยิ่งขึ้นสำหรับลูกค้าในไทยครับ'],
            ],
        ],
    ];

    if (!isset($seoMap[$cleanPath])) {
        return $html;
    }

    $cfg = $seoMap[$cleanPath];
    $eTitle = htmlspecialchars($cfg['title'], ENT_QUOTES, 'UTF-8');
    $eDesc  = htmlspecialchars($cfg['desc'], ENT_QUOTES, 'UTF-8');

    $html = preg_replace('#<title>.*?</title>#s', '<title>' . $eTitle . '</title>', $html, 1);
    $html = preg_replace('#(<meta\b[^>]*name="description"[^>]*content=")[^"]*(")#i', '${1}' . $eDesc . '${2}', $html, 1);
    $html = preg_replace('#(<meta\b[^>]*property="og:title"[^>]*content=")[^"]*(")#i', '${1}' . $eTitle . '${2}', $html, 1);
    $html = preg_replace('#(<meta\b[^>]*property="og:description"[^>]*content=")[^"]*(")#i', '${1}' . $eDesc . '${2}', $html, 1);
    $html = preg_replace('#(<meta\b[^>]*name="twitter:title"[^>]*content=")[^"]*(")#i', '${1}' . $eTitle . '${2}', $html, 1);
    $html = preg_replace('#(<meta\b[^>]*name="twitter:description"[^>]*content=")[^"]*(")#i', '${1}' . $eDesc . '${2}', $html, 1);

    if (!empty($cfg['faqs'])) {
        $mainEntity = [];
        foreach ($cfg['faqs'] as $fq) {
            $mainEntity[] = [
                '@type' => 'Question',
                'name' => $fq['q'],
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => $fq['a'],
                ],
            ];
        }
        $ld = [
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => $mainEntity,
        ];
        $ldJson = json_encode($ld, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        if ($ldJson !== false) {
            $ldTag = '<script id="la-seo-faq-ld" type="application/ld+json">' . $ldJson . '</script>';
            $headPos = stripos($html, '</head>');
            if ($headPos !== false) {
                $html = substr($html, 0, $headPos) . "\n" . $ldTag . "\n" . substr($html, $headPos);
            }
        }
    }

    return $html;
}




