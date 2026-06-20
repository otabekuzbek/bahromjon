<?php
/* ============================================================
   PROMET — Tom markazi | Yadro sozlamalari (config.php)
   Bu fayl ma'lumotlarni saqlash, login va Telegram'ni boshqaradi.
   ============================================================ */

if (session_status() === PHP_SESSION_NONE) session_start();

/* mbstring bo'lmagan hostlar uchun himoya (polyfill) */
if (!function_exists('mb_substr')) {
    function mb_substr($str, $start, $length = null, $enc = null) {
        $arr = preg_split('//u', (string)$str, -1, PREG_SPLIT_NO_EMPTY);
        return implode('', array_slice($arr, $start, $length));
    }
}
if (!function_exists('mb_strlen')) {
    function mb_strlen($str, $enc = null) {
        return count(preg_split('//u', (string)$str, -1, PREG_SPLIT_NO_EMPTY));
    }
}

define('BASE_DIR', __DIR__);
define('DATA_DIR', __DIR__ . '/data');
define('UPLOAD_DIR', __DIR__ . '/assets/uploads');
define('UPLOAD_URL', 'assets/uploads');

/* ---------- JSON o'qish / yozish ---------- */
function load_json($file, $default = []) {
    $path = DATA_DIR . '/' . $file;
    if (!file_exists($path)) { save_json($file, $default); return $default; }
    $raw = file_get_contents($path);
    $data = json_decode($raw, true);
    return is_array($data) ? $data : $default;
}
function save_json($file, $data) {
    if (!is_dir(DATA_DIR)) @mkdir(DATA_DIR, 0775, true);
    $path = DATA_DIR . '/' . $file;
    file_put_contents($path, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), LOCK_EX);
}

/* ---------- Sayt matnlari (standart qiymatlar) ---------- */
function default_content() {
    return [
        'phone_display' => "88 260-66-66",
        'phone_tel'     => "+998882606666",
        'telegram_url'  => "https://t.me/",
        'instagram_url' => "https://instagram.com/",

        'hero_eyebrow'      => "O'zbekiston bo'ylab • Pod kalit xizmat",
        'hero_title_1'      => "Tomingizni pod kalit yopamiz — ",
        'hero_title_accent' => "10 yil kafolat",
        'hero_title_2'      => " bilan",
        'hero_sub'          => "14 yillik tajriba. Materialdan montajgacha — hammasini o'zimiz bajaramiz. Barcha viloyatlarda o'z ustalarimiz bor.",
        'hero_chips'        => ["14 yil tajriba", "10 yil kafolat", "Barcha viloyatlar"],

        'stats' => [
            ["14", "yillik tajriba"],
            ["10 yil", "tomga kafolat"],
            ["Barcha", "viloyatlarda ustalar"],
            ["Pod kalit", "to'liq xizmat"],
        ],

        'services_title' => "Tom bilan bog'liq barcha ish — bitta markazda",
        'materials'      => ["Metalcherepitsa", "Profnastil", "Falsli tom", "Yumshoq cherepitsa", "Ondulin"],
        'services' => [
            ["Pod kalit tom yopish", "Material, karkas, izolyatsiya va qoplama — boshidan oxirigacha biz bajaramiz."],
            ["Tomni ta'mirlash", "Oqayotgan yoki shikastlangan tomni tez va sifatli tuzatamiz."],
            ["Falsli tom", "Mahkamlagichi ko'rinmaydigan, oqmaydigan premium metall tom."],
            ["Vodostok tizimi", "Novlar, suv quvurlari va qor ushlagichlarni o'rnatamiz."],
            ["Issiqlik izolyatsiyasi", "Qishda issiq, yozda salqin saqlaydigan to'g'ri tom tizimi."],
            ["Eski tomni almashtirish", "Eskirgan qoplamani to'liq demontaj qilib, yangisini o'rnatamiz."],
        ],

        'why_title' => "Tomni ishonib topshirishingiz uchun",
        'why' => [
            ["14 yillik tajriba", "Ishni puxta biladigan, sinovdan o'tgan jamoa."],
            ["10 yil kafolat", "Yopilgan tomga yozma kafolat beramiz."],
            ["Pod kalit xizmat", "Bitta jamoa — materialdan montajgacha hammasi."],
            ["Barcha viloyatlar", "O'zbekiston bo'ylab o'z ustalarimiz bor."],
            ["Original material", "Sifatli, sertifikatlangan materiallar bilan ishlaymiz."],
            ["Toza va o'z vaqtida", "Kelishilgan muddatda, axlatni o'zimiz olib chiqib."],
        ],

        'gallery_title' => "So'nggi ob'ektlarimiz",
        'gallery' => [
            ["Toshkent", "Shaxsiy uy — metalcherepitsa", ""],
            ["Samarqand", "Kottej — falsli tom", ""],
            ["Andijon", "Tom ta'miri — profnastil", ""],
            ["Farg'ona", "Mansarda — yumshoq cherepitsa", ""],
            ["Buxoro", "Vodostok tizimi", ""],
            ["Namangan", "Ombor tomi — profnastil", ""],
        ],

        'cta_title' => "Tomingiz uchun bepul o'lchovga yoziling",
        'cta_sub'   => "Formani to'ldiring — tez orada bog'lanib, sizga qulay vaqtga o'lchovga chiqamiz. Hech qanday majburiyat yo'q.",

        'footer_about' => "O'zbekiston bo'ylab pod kalit tom yopish xizmati. 14 yillik tajriba, yopilgan tomga 10 yil kafolat.",
    ];
}

/* Standart + saqlangan qiymatlarni birlashtirish (yangi maydonlar yo'qolmasligi uchun) */
function get_content() {
    $saved = load_json('content.json', null);
    $def = default_content();
    if (!is_array($saved)) { save_json('content.json', $def); return $def; }
    return array_merge($def, $saved);
}

/* ---------- Sozlamalar (parol, pixel, telegram) ---------- */
function default_settings() {
    return [
        // Standart parol: promet123  (PANELGA KIRGACH DARHOL O'ZGARTIRING!)
        'password_hash' => password_hash('promet123', PASSWORD_DEFAULT),
        'pixel_id'      => '',
        'tg_token'      => '',
        'tg_chat'       => '',
        'notify_email'  => '',
    ];
}
function get_settings() {
    $s = load_json('settings.json', null);
    if (!is_array($s) || empty($s['password_hash'])) { $s = default_settings(); save_json('settings.json', $s); }
    return array_merge(default_settings(), $s);
}
function save_settings($s) { save_json('settings.json', $s); }

/* ---------- Leadlar ---------- */
function get_leads() { return load_json('leads.json', []); }
function save_leads($l) { save_json('leads.json', $l); }
function add_lead($lead) {
    $leads = get_leads();
    array_unshift($leads, $lead); // eng yangisi tepada
    save_leads($leads);
}

/* ---------- Autentifikatsiya ---------- */
function is_logged_in() { return !empty($_SESSION['promet_admin']); }
function check_password($pw) {
    $s = get_settings();
    return password_verify($pw, $s['password_hash']);
}
function logout() { $_SESSION['promet_admin'] = false; unset($_SESSION['promet_admin']); }

/* ---------- CSRF ---------- */
function csrf_token() {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(16));
    return $_SESSION['csrf'];
}
function csrf_field() { return '<input type="hidden" name="csrf" value="' . csrf_token() . '">'; }
function verify_csrf() {
    if (($_POST['csrf'] ?? '') !== ($_SESSION['csrf'] ?? 'x')) {
        http_response_code(400);
        die('Xavfsizlik xatosi (CSRF). Sahifani yangilab qayta urinib ko\'ring.');
    }
}

/* ---------- Telegram xabar yuborish ---------- */
function send_telegram($text) {
    $s = get_settings();
    if (empty($s['tg_token']) || empty($s['tg_chat'])) return false;
    $url = "https://api.telegram.org/bot" . $s['tg_token'] . "/sendMessage";
    $params = ['chat_id' => $s['tg_chat'], 'text' => $text, 'parse_mode' => 'HTML', 'disable_web_page_preview' => true];
    if (function_exists('curl_init')) {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => http_build_query($params),
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 12,
            CURLOPT_SSL_VERIFYPEER => false,
        ]);
        $res = curl_exec($ch);
        curl_close($ch);
        return $res !== false;
    }
    // curl bo'lmasa
    $ctx = stream_context_create(['http' => [
        'method' => 'POST',
        'header' => 'Content-Type: application/x-www-form-urlencoded',
        'content' => http_build_query($params),
        'timeout' => 12,
    ]]);
    return @file_get_contents($url, false, $ctx) !== false;
}

/* ---------- Yordamchi ---------- */
function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
