<?php
/* So'rovni (lead) qabul qilish */
require __DIR__ . '/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: index.php'); exit; }

$is_ajax = (strtolower($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'xmlhttprequest');

function respond($ok, $msg, $is_ajax) {
    if ($is_ajax) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['ok' => $ok, 'message' => $msg], JSON_UNESCAPED_UNICODE);
    } else {
        header('Content-Type: text/html; charset=utf-8');
        echo '<!doctype html><meta charset="utf-8"><div style="font-family:sans-serif;max-width:480px;margin:80px auto;text-align:center">'
           . '<h2 style="color:#16345E">' . e($msg) . '</h2>'
           . '<a href="index.php" style="color:#2F8A33;font-weight:700">← Saytga qaytish</a></div>';
    }
    exit;
}

// Spam himoyasi: yashirin "website" maydoni to'ldirilgan bo'lsa — bot
if (!empty($_POST['website'])) { respond(true, "Rahmat!", $is_ajax); }

$name   = trim($_POST['name'] ?? '');
$phone  = trim($_POST['phone'] ?? '');
$region = trim($_POST['region'] ?? '');
$msg    = trim($_POST['msg'] ?? '');

$digits = preg_replace('/\D/', '', $phone);
if (strlen($digits) < 7) {
    respond(false, "Iltimos, to'g'ri telefon raqam kiriting.", $is_ajax);
}

// Uzunlikni cheklash
$name   = mb_substr($name, 0, 80);
$phone  = mb_substr($phone, 0, 40);
$region = mb_substr($region, 0, 60);
$msg    = mb_substr($msg, 0, 800);

$lead = [
    'id'      => uniqid('ld_', true),
    'created' => time(),
    'name'    => $name,
    'phone'   => $phone,
    'region'  => $region,
    'message' => $msg,
    'status'  => 'new',
    'ip'      => $_SERVER['REMOTE_ADDR'] ?? '',
];
add_lead($lead);

// Telegram xabari
$tg = "🆕 <b>Yangi so'rov — PROMET</b>\n\n"
    . "👤 Ism: " . ($name ?: '—') . "\n"
    . "📞 Tel: " . $phone . "\n"
    . "📍 Viloyat: " . ($region ?: '—') . "\n"
    . ($msg ? ("📝 Izoh: " . $msg . "\n") : '')
    . "🕒 " . date('d.m.Y H:i');
send_telegram($tg);

// Email (ixtiyoriy)
$s = get_settings();
if (!empty($s['notify_email'])) {
    $body = "Yangi so'rov (PROMET)\n\nIsm: $name\nTel: $phone\nViloyat: $region\nIzoh: $msg\nVaqt: " . date('d.m.Y H:i');
    @mail($s['notify_email'], "PROMET — yangi so'rov", $body, "Content-Type: text/plain; charset=utf-8");
}

respond(true, "So'rovingiz qabul qilindi! Tez orada bog'lanamiz.", $is_ajax);
