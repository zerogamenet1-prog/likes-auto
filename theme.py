import re

PACKS = {
    "peak": {
        "label": "Peakerr Lime",
        "hint": "โทนเขียว Peakerr 100% — พื้นมืด + ไลม์ #8EE31F ตาม peakerr.com",
        "bg": "#020804",
        "text": "#f4f7f2",
        "muted": "#a8b5ab",
        "accent": "#8ee31f",
        "accent2": "#5eb516",
        "cyan": "#b4f54b",
    },
    "violet": {
        "label": "Night Violet",
        "hint": "โทนมืดม่วงส้ม — โทนหลักของเว็บ",
        "bg": "#080614",
        "text": "#f6f2ff",
        "muted": "#b9adce",
        "accent": "#a855f7",
        "accent2": "#c026d3",
        "cyan": "#67e8f9",
    },
    "navy": {
        "label": "Midnight Navy",
        "hint": "โทนกลางคืนเยือกเย็น — คู่โทนเดียวกับสวิตช์ Peakerr",
        "bg": "#0b1020",
        "text": "#eef2ff",
        "muted": "#a8b4cc",
        "accent": "#3b82f6",
        "accent2": "#6366f1",
        "cyan": "#38bdf8",
    },
    "light": {
        "label": "Peakerr Soft",
        "hint": "พื้นสว่าง Peakerr — #F4F7F2 เขียวอ่อน อ่านง่ายตอนกลางวัน",
        "bg": "#f4f7f2",
        "text": "#172019",
        "muted": "#6f7a72",
        "accent": "#5eb516",
        "accent2": "#4f9f14",
        "cyan": "#07855a",
    },
}


COLOR_FIELDS = [
    ("bg", "พื้นหลัง"),
    ("text", "ตัวอักษร"),
    ("muted", "ข้อความรอง"),
    ("accent", "สีหลัก"),
    ("accent2", "สีรอง"),
    ("cyan", "สีไฮไลต์"),
]

KEYS = ("bg", "text", "muted", "accent", "accent2", "cyan")
HEX = re.compile(r"^#([0-9a-fA-F]{6})$")
PACK_ORDER = ("peak", "violet", "navy", "light")

HOME_LAYOUT_ORDER = (
    "classic", "ed01", "ed02", "ed03", "ed04", "ed05",
    "ed06", "ed07", "ed08", "ed09", "ed10",
)

HOME_LAYOUTS = {
    "classic": {
        "id": "classic",
        "code": "CLASSIC",
        "label": "ธีมเดิมปัจจุบัน (Classic Likes Auto)",
        "hint": "คงรูปแบบหน้าแรกเดิมที่ใช้งานอยู่ปัจจุบันไว้ครบทุกส่วน",
        "font_label": "ฟอนต์ระบบเดิม",
        "font_family": "",
        "font_url": "",
        "swatches": ["#080614", "#8ee31f", "#a855f7", "#38bdf8"],
        "is_light": False,
    },
    "ed01": {
        "id": "ed01",
        "code": "EDITION 01",
        "label": "Quantum Liquid Glass (ควอนตัมกระจกเหลว)",
        "hint": "น้ำเงินไพลินลึก + กระจกเหลวโปร่งแสง + ฟังก์ชัน 3-in-1 ครบชุด",
        "font_label": "Prompt + Space Grotesk",
        "font_family": "'Prompt', 'Space Grotesk', sans-serif",
        "font_url": "https://fonts.googleapis.com/css2?family=Prompt:wght@400;600;700;800&family=Space+Grotesk:wght@600;700&display=swap",
        "swatches": ["#040b1a", "#0f2140", "#38bdf8", "#a78bfa"],
        "bg": "radial-gradient(circle at 12% 10%, rgba(56,189,248,.22), transparent 38%), radial-gradient(circle at 88% 18%, rgba(167,139,250,.22), transparent 40%), #040b1a",
        "bg_solid": "#040b1a",
        "card": "rgba(15,29,58,.72)",
        "card2": "rgba(9,18,38,.88)",
        "border": "rgba(148,163,184,.24)",
        "text": "#f8fafc",
        "muted": "#94a3b8",
        "accent": "#38bdf8",
        "accent2": "#a78bfa",
        "btn_bg": "linear-gradient(90deg,#0ea5e9,#8b5cf6)",
        "btn_text": "#ffffff",
        "badge_bg": "rgba(56,189,248,.16)",
        "badge_text": "#7dd3fc",
        "is_light": False,
    },
    "ed02": {
        "id": "ed02",
        "code": "EDITION 02",
        "label": "Cyber-Tokyo Neon HUD (ไซเบอร์โตเกียว)",
        "hint": "ชมพูเลเซอร์ตัดฟ้าไซอัน กรอบ HUD เหลี่ยมคม ล้ำอนาคต",
        "font_label": "Chakra Petch + Orbitron",
        "font_family": "'Chakra Petch', 'Orbitron', sans-serif",
        "font_url": "https://fonts.googleapis.com/css2?family=Chakra+Petch:wght@400;600;700&family=Orbitron:wght@700;800&display=swap",
        "swatches": ["#07030f", "#140926", "#ff2a85", "#00f0ff"],
        "bg": "radial-gradient(circle at 85% 5%, rgba(255,42,133,.26), transparent 36%), radial-gradient(circle at 10% 30%, rgba(0,240,255,.18), transparent 38%), #07030f",
        "bg_solid": "#07030f",
        "card": "rgba(20,9,38,.86)",
        "card2": "rgba(11,5,22,.94)",
        "border": "rgba(0,240,255,.32)",
        "text": "#ffffff",
        "muted": "#c4b5fd",
        "accent": "#00f0ff",
        "accent2": "#ff2a85",
        "btn_bg": "linear-gradient(90deg,#ff2a85,#00f0ff)",
        "btn_text": "#07030f",
        "badge_bg": "rgba(255,42,133,.18)",
        "badge_text": "#ff7eb6",
        "is_light": False,
    },
    "ed03": {
        "id": "ed03",
        "code": "EDITION 03",
        "label": "Swiss Ivory & Cobalt (สวิสโมเดิร์น)",
        "hint": "ขาวงาช้างตัดน้ำเงินโคบอลต์ สว่างคลีน น่าเชื่อถือระดับแบรนด์ใหญ่",
        "font_label": "Anuphan + Inter",
        "font_family": "'Anuphan', 'Inter', sans-serif",
        "font_url": "https://fonts.googleapis.com/css2?family=Anuphan:wght@400;600;700&family=Inter:wght@600;800&display=swap",
        "swatches": ["#f6f4ef", "#ffffff", "#0047ff", "#111111"],
        "bg": "#f6f4ef",
        "bg_solid": "#f6f4ef",
        "card": "#ffffff",
        "card2": "#efede6",
        "border": "#dcd8cd",
        "text": "#111111",
        "muted": "#57534e",
        "accent": "#0047ff",
        "accent2": "#0ea5e9",
        "btn_bg": "#0047ff",
        "btn_text": "#ffffff",
        "badge_bg": "rgba(0,71,255,.10)",
        "badge_text": "#0047ff",
        "is_light": True,
    },
    "ed04": {
        "id": "ed04",
        "code": "EDITION 04",
        "label": "Royal Emerald & Gold (มรกต-ทอง VIP)",
        "hint": "เขียวมรกตกำมะหยี่ตัดทองแชมเปญ หรูหราระดับพรีเมียม",
        "font_label": "Noto Serif Thai + Playfair",
        "font_family": "'Noto Serif Thai', 'Playfair Display', serif",
        "font_url": "https://fonts.googleapis.com/css2?family=Noto+Serif+Thai:wght@400;600;700;800&family=Playfair+Display:wght@700&display=swap",
        "swatches": ["#031b16", "#072b23", "#e6c373", "#fef3c7"],
        "bg": "radial-gradient(ellipse at top, rgba(230,195,115,.16), transparent 50%), #031b16",
        "bg_solid": "#031b16",
        "card": "#072b23",
        "card2": "#04211b",
        "border": "rgba(230,195,115,.30)",
        "text": "#fefce8",
        "muted": "#a7c4bc",
        "accent": "#e6c373",
        "accent2": "#34d399",
        "btn_bg": "linear-gradient(135deg,#f3d991,#c59738)",
        "btn_text": "#031b16",
        "badge_bg": "rgba(230,195,115,.15)",
        "badge_text": "#f3d991",
        "is_light": False,
    },
    "ed05": {
        "id": "ed05",
        "code": "EDITION 05",
        "label": "Solar Eclipse Obsidian (ดำ-ส้มเพลิง 3D)",
        "hint": "ดำภูเขาไฟตัดแสงสุริยุปราคาสีส้ม-อำพัน ทรงพลังสายครีเอเตอร์",
        "font_label": "Kanit + Syne",
        "font_family": "'Kanit', 'Syne', sans-serif",
        "font_url": "https://fonts.googleapis.com/css2?family=Kanit:wght@400;600;700;800&family=Syne:wght@700;800&display=swap",
        "swatches": ["#0a0705", "#17110d", "#ff5e00", "#ffb703"],
        "bg": "radial-gradient(circle at 50% -5%, rgba(255,94,0,.35), transparent 46%), #0a0705",
        "bg_solid": "#0a0705",
        "card": "#17110d",
        "card2": "#100c09",
        "border": "rgba(255,138,0,.28)",
        "text": "#fff7ed",
        "muted": "#c2a895",
        "accent": "#ff6d00",
        "accent2": "#ffb703",
        "btn_bg": "linear-gradient(90deg,#ff5e00,#ffb703)",
        "btn_text": "#0a0705",
        "badge_bg": "rgba(255,94,0,.18)",
        "badge_text": "#fdba74",
        "is_light": False,
    },
    "ed06": {
        "id": "ed06",
        "code": "EDITION 06",
        "label": "Arctic Spatial Pearl (เพิร์ลสว่าง visionOS)",
        "hint": "สว่างโปร่งแสงสไตล์ visionOS โทนเพิร์ล-ฟ้าไอซ์บลู สบายตา",
        "font_label": "Sora + Noto Sans Thai",
        "font_family": "'Noto Sans Thai', 'Sora', sans-serif",
        "font_url": "https://fonts.googleapis.com/css2?family=Noto+Sans+Thai:wght@400;600;700;800&family=Sora:wght@600;800&display=swap",
        "swatches": ["#eaf2fb", "#ffffff", "#2563eb", "#06b6d4"],
        "bg": "linear-gradient(155deg,#e2eefc 0%,#f8fbff 50%,#e0f7fa 100%)",
        "bg_solid": "#f0f7ff",
        "card": "rgba(255,255,255,.86)",
        "card2": "rgba(255,255,255,.96)",
        "border": "rgba(37,99,235,.18)",
        "text": "#0f172a",
        "muted": "#475569",
        "accent": "#2563eb",
        "accent2": "#0891b2",
        "btn_bg": "linear-gradient(90deg,#2563eb,#06b6d4)",
        "btn_text": "#ffffff",
        "badge_bg": "rgba(37,99,235,.10)",
        "badge_text": "#1d4ed8",
        "is_light": True,
    },
    "ed07": {
        "id": "ed07",
        "code": "EDITION 07",
        "label": "Cosmic Nebula AI (เนบิวลาอวกาศ)",
        "hint": "อวกาศสีม่วงครามตัดแสงชมพูเนบิวลา ลุค AI ออโตเมชันล้ำสมัย",
        "font_label": "Bai Jamjuree + Outfit",
        "font_family": "'Bai Jamjuree', 'Outfit', sans-serif",
        "font_url": "https://fonts.googleapis.com/css2?family=Bai+Jamjuree:wght@400;600;700&family=Outfit:wght@600;800&display=swap",
        "swatches": ["#080418", "#140d30", "#8b5cf6", "#ec4899"],
        "bg": "radial-gradient(circle at 20% 0%, rgba(139,92,246,.32), transparent 45%), radial-gradient(circle at 80% 40%, rgba(236,72,153,.20), transparent 40%), #080418",
        "bg_solid": "#080418",
        "card": "rgba(20,13,48,.84)",
        "card2": "rgba(12,8,30,.94)",
        "border": "rgba(167,139,250,.28)",
        "text": "#f5f3ff",
        "muted": "#c4b5fd",
        "accent": "#a855f7",
        "accent2": "#ec4899",
        "btn_bg": "linear-gradient(90deg,#8b5cf6,#ec4899)",
        "btn_text": "#ffffff",
        "badge_bg": "rgba(139,92,246,.20)",
        "badge_text": "#ddd6fe",
        "is_light": False,
    },
    "ed08": {
        "id": "ed08",
        "code": "EDITION 08",
        "label": "Carbon Titanium Volt (คาร์บอน-โวลต์)",
        "hint": "เทาคาร์บอนด้านตัดเขียวโวลต์ (#c8ff00) สปอร์ตดุดันสายความเร็ว",
        "font_label": "IBM Plex Sans Thai + Space Grotesk",
        "font_family": "'IBM Plex Sans Thai', 'Space Grotesk', sans-serif",
        "font_url": "https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Thai:wght@400;600;700&family=Space+Grotesk:wght@700&display=swap",
        "swatches": ["#0d0f12", "#161a20", "#c8ff00", "#ffffff"],
        "bg": "#0d0f12",
        "bg_solid": "#0d0f12",
        "card": "#161a20",
        "card2": "#101318",
        "border": "#2a303b",
        "text": "#f3f4f6",
        "muted": "#9ca3af",
        "accent": "#c8ff00",
        "accent2": "#38bdf8",
        "btn_bg": "#c8ff00",
        "btn_text": "#0d0f12",
        "badge_bg": "rgba(200,255,0,.14)",
        "badge_text": "#c8ff00",
        "is_light": False,
    },
    "ed09": {
        "id": "ed09",
        "code": "EDITION 09",
        "label": "Sakura Rose Quartz (โรสควอตซ์)",
        "hint": "ชมพูโรสควอตซ์ตัดพลัมเข้ม หรูละมุนสายบิวตี้ แฟชั่น และร้านค้า",
        "font_label": "Mitr + Plus Jakarta Sans",
        "font_family": "'Mitr', 'Plus Jakarta Sans', sans-serif",
        "font_url": "https://fonts.googleapis.com/css2?family=Mitr:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;800&display=swap",
        "swatches": ["#fff5f8", "#ffffff", "#e11d48", "#3b0724"],
        "bg": "linear-gradient(180deg,#fff5f8 0%,#ffffff 60%,#fdf2f8 100%)",
        "bg_solid": "#fff5f8",
        "card": "#ffffff",
        "card2": "#fff1f5",
        "border": "#fbcfe8",
        "text": "#3b0724",
        "muted": "#831843",
        "accent": "#e11d48",
        "accent2": "#db2777",
        "btn_bg": "linear-gradient(90deg,#e11d48,#db2777)",
        "btn_text": "#ffffff",
        "badge_bg": "#ffe4e6",
        "badge_text": "#be123c",
        "is_light": True,
    },
    "ed10": {
        "id": "ed10",
        "code": "EDITION 10",
        "label": "Bio-Luminescent Matrix (เขียวอควาเรืองแสง)",
        "hint": "ดำมรกตลึกตัดเขียวนีออนอควา (#00ffc8) ลุคห้องแล็บอนาคต",
        "font_label": "IBM Plex Sans Thai + JetBrains Mono",
        "font_family": "'IBM Plex Sans Thai', 'JetBrains Mono', monospace",
        "font_url": "https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Thai:wght@400;600;700&family=JetBrains+Mono:wght@600;700&display=swap",
        "swatches": ["#02100e", "#071f1b", "#00ffc8", "#38bdf8"],
        "bg": "radial-gradient(circle at 80% 0%, rgba(0,255,200,.18), transparent 42%), #02100e",
        "bg_solid": "#02100e",
        "card": "#071f1b",
        "card2": "#041613",
        "border": "rgba(0,255,200,.25)",
        "text": "#ecfdf5",
        "muted": "#6ee7b7",
        "accent": "#00ffc8",
        "accent2": "#38bdf8",
        "btn_bg": "#00ffc8",
        "btn_text": "#02100e",
        "badge_bg": "rgba(0,255,200,.14)",
        "badge_text": "#00ffc8",
        "is_light": False,
    },
}


def home_layout_id(value):
    key = (value or "classic").strip().lower()
    return key if key in HOME_LAYOUTS else "classic"


def home_layout_meta(settings, override=""):
    lid = home_layout_id(override or (settings or {}).get("home_layout"))
    return HOME_LAYOUTS[lid]


def is_hex(value):
    return bool(value and HEX.match(str(value).strip()))


def clean_hex(value, fallback):
    raw = (value or "").strip()
    if is_hex(raw):
        return raw.lower()
    return fallback


def pack_id(value):
    key = (value or "peak").strip().lower()
    return key if key in PACKS else "peak"


def theme_switch_on(settings):
    return (settings or {}).get("theme_switch", "1") != "0"


def theme_pack(settings):
    return pack_id((settings or {}).get("theme_pack"))


def pack_colors(settings, pack):
    pack = pack_id(pack)
    base = PACKS[pack]
    out = {k: base[k] for k in KEYS}
    out["label"] = base["label"]
    out["hint"] = base["hint"]
    s = settings or {}
    for key in KEYS:
        out[key] = clean_hex(s.get("theme_%s_%s" % (pack, key)), base[key])
    return out


def _mix(hex_color, other, amount):
    a = hex_color.lstrip("#")
    b = other.lstrip("#")
    ar = [int(a[i:i + 2], 16) for i in (0, 2, 4)]
    br = [int(b[i:i + 2], 16) for i in (0, 2, 4)]
    mix = [int(ar[i] * (1 - amount) + br[i] * amount) for i in range(3)]
    return "#%02x%02x%02x" % tuple(mix)


def _rgba(hex_color, alpha):
    raw = hex_color.lstrip("#")
    r, g, b = int(raw[0:2], 16), int(raw[2:4], 16), int(raw[4:6], 16)
    return "rgba(%s,%s,%s,%s)" % (r, g, b, alpha)


def css_for_pack(settings, pack):
    c = pack_colors(settings, pack)
    bg = c["bg"]
    text = c["text"]
    muted = c["muted"]
    accent = c["accent"]
    accent2 = c["accent2"]
    cyan = c["cyan"]
    if pack == "light":
        card = "#ffffff"
        surface = "#fbfcf9"
        stroke = _rgba("#172019", 0.12)
        soft = _mix("#ffffff", accent, 0.10)
        glow = _rgba(accent, 0.16)
        glow2 = _rgba(accent2, 0.12)
        glow3 = _rgba(cyan, 0.10)
        nav = "rgba(255,255,255,.92)"
        nav_scrolled = "rgba(255,255,255,.98)"
        ink = text
        ink_dim = muted
        foot = "#ffffff"
        btn_text = "#071006"
        grad_text = "linear-gradient(90deg,%s 0%%,%s 55%%,%s 100%%)" % (accent, accent2, cyan)
    elif pack == "peak":
        # Exact Peakerr public palette
        card = "#07130a"
        surface = "#0d2111"
        stroke = _rgba("#b4f54b", 0.14)
        soft = _rgba("#8ee31f", 0.12)
        glow = _rgba("#8ee31f", 0.35)
        glow2 = _rgba("#5eb516", 0.22)
        glow3 = _rgba("#b4f54b", 0.16)
        nav = "rgba(1,6,3,.96)"
        nav_scrolled = "rgba(2,8,4,.98)"
        ink = "#ffffff"
        ink_dim = _rgba("#f4f7f2", 0.78)
        foot = "#071006"
        btn_text = "#071006"
        grad_text = "linear-gradient(90deg,%s 0%%,%s 52%%,%s 100%%)" % (accent, accent2, cyan)
    else:
        card = _mix(bg, "#ffffff", 0.08)
        surface = _mix(bg, "#ffffff", 0.05)
        stroke = _rgba("#ffffff", 0.12)
        soft = _mix(bg, accent, 0.18)
        glow = _rgba(accent, 0.42)
        glow2 = _rgba(accent2, 0.28)
        glow3 = _rgba(cyan, 0.18)
        nav = _rgba(bg, 0.48)
        nav_scrolled = _rgba(_mix(bg, "#000000", 0.22), 0.90)
        ink = "#ffffff"
        ink_dim = _rgba("#ffffff", 0.72)
        foot = _mix(bg, "#000000", 0.18)
        btn_text = "#ffffff"
        grad_text = "linear-gradient(90deg,%s 0%%,%s 52%%,%s 100%%)" % (accent2, accent, cyan)
    grad = "linear-gradient(135deg,%s 0%%,%s 52%%,%s 100%%)" % (accent, accent2, cyan)
    return {
        "bg": bg, "text": text, "muted": muted, "accent": accent, "accent2": accent2, "cyan": cyan,
        "card": card, "surface": surface, "stroke": stroke, "soft": soft,
        "glow": glow, "glow2": glow2, "glow3": glow3, "grad": grad, "grad_text": grad_text,
        "nav": nav, "nav_scrolled": nav_scrolled, "ink": ink, "ink_dim": ink_dim, "foot": foot,
        "btn_text": btn_text,
    }


def theme_css(settings):
    blocks = []
    for pack in PACK_ORDER:
        v = css_for_pack(settings, pack)
        sel = 'html[data-la-pack="%s"]' % pack
        blocks.append(
            "%s {\n"
            "  --la-bg:%s; --la-text:%s; --la-muted:%s; --la-accent:%s; --la-accent2:%s; --la-cyan:%s;\n"
            "  --la-card:%s; --la-surface:%s; --la-stroke:%s; --la-soft:%s;\n"
            "  --la-glow:%s; --la-glow2:%s; --la-glow3:%s; --la-grad:%s; --la-grad-text:%s;\n"
            "  --la-nav:%s; --la-nav-scrolled:%s; --la-ink:%s; --la-ink-dim:%s; --la-foot:%s;\n"
            "  --la-pink:%s; --la-purple:%s; --la-violet:%s; --la-link:%s;\n"
            "  --la-btn:%s; --la-btn-text:%s; --la-shadow:0 16px 40px %s;\n"
            "  --bg:%s; --bg-2:%s; --card:%s; --line:%s; --text:%s; --muted:%s;\n"
            "  --violet:%s; --pink:%s; --cyan:%s; --grad:%s;\n"
            "  --primary-color:%s; --primary-color-dark:%s; --primary-gradient:%s;\n"
            "  --body-bg:%s; --card-bg:%s; --text-primary:%s; --text-secondary:%s; --border-color:%s;\n"
            "}" % (
                sel,
                v["bg"], v["text"], v["muted"], v["accent"], v["accent2"], v["cyan"],
                v["card"], v["surface"], v["stroke"], v["soft"],
                v["glow"], v["glow2"], v["glow3"], v["grad"], v["grad_text"],
                v["nav"], v["nav_scrolled"], v["ink"], v["ink_dim"], v["foot"],
                v["accent2"], v["accent"], v["accent"], v["cyan"],
                v["grad"], v["btn_text"], v["glow"],
                v["bg"], v["surface"], v["card"], v["stroke"], v["text"], v["muted"],
                v["accent"], v["accent2"], v["cyan"], v["grad"],
                v["accent"], v["accent2"], v["grad"],
                v["bg"], v["card"], v["text"], v["muted"], v["stroke"],
            )
        )
    return "\n".join(blocks)


def public_theme_ctx(settings=None):
    s = settings or {}
    packs = []
    for key in PACK_ORDER:
        item = pack_colors(s, key)
        item["id"] = key
        packs.append(item)
    return {
        "theme_pack": theme_pack(s),
        "theme_switch": theme_switch_on(s),
        "theme_css": theme_css(s),
        "theme_packs": packs,
        "theme_fields": COLOR_FIELDS,
        "home_layout": home_layout_id(s.get("home_layout")),
        "home_layouts": [HOME_LAYOUTS[k] for k in HOME_LAYOUT_ORDER],
    }


def save_theme(form):
    from db import save_settings
    values = {}
    pack = pack_id(form.get("theme_pack"))
    values["theme_pack"] = pack
    values["theme_switch"] = "1" if form.get("theme_switch") else "0"
    if form.get("home_layout"):
        values["home_layout"] = home_layout_id(form.get("home_layout"))
    action = (form.get("action") or "save").strip()
    if action.startswith("reset:"):
        reset_pack = pack_id(action.split(":", 1)[1])
        for key in KEYS:
            values["theme_%s_%s" % (reset_pack, key)] = PACKS[reset_pack][key]
        save_settings(values)
        return
    for pid in PACKS:
        for key in KEYS:
            field = "theme_%s_%s" % (pid, key)
            values[field] = clean_hex(form.get(field), PACKS[pid][key])
    save_settings(values)
    try:
        from db_backup import flush_backup_async
        flush_backup_async("settings")
    except Exception:
        pass


def default_settings():
    out = {"theme_pack": "peak", "theme_switch": "1"}
    for pid, meta in PACKS.items():
        for key in KEYS:
            out["theme_%s_%s" % (pid, key)] = meta[key]
    return out
