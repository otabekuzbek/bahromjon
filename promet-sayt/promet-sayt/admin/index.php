<?php
require __DIR__ . '/../config.php';

/* ---------- Logout ---------- */
if (isset($_GET['logout'])) { logout(); header('Location: index.php'); exit; }

/* ---------- Login ekrani ---------- */
if (!is_logged_in()) {
    $login_error = '';
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login_password'])) {
        if (check_password($_POST['login_password'])) { $_SESSION['promet_admin'] = true; header('Location: index.php'); exit; }
        $login_error = "Parol noto'g'ri.";
    }
    ?>
    <!DOCTYPE html><html lang="uz"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
    <title>PROMET — Kirish</title>
    <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Archivo:wght@700;800;900&family=Manrope:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/admin.css"></head><body>
    <div class="login-wrap"><div class="login-card">
      <div class="lg"><img src="../assets/logo-mark.png" alt=""><b>PROMET</b></div>
      <p>Admin panelga kirish</p>
      <?php if ($login_error): ?><div class="err"><?= e($login_error) ?></div><?php endif; ?>
      <form method="post">
        <label for="p">Parol</label>
        <input type="password" id="p" name="login_password" placeholder="Parolni kiriting" autofocus required>
        <button class="btn btn-green" style="width:100%;margin-top:16px;justify-content:center">Kirish</button>
      </form>
    </div></div></body></html>
    <?php
    exit;
}

/* ================= Bu yerdan keyin — faqat login qilgan admin ================= */

/* ---------- CSV eksport ---------- */
if (($_GET['export'] ?? '') === 'csv') {
    $leads = get_leads();
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="promet-leadlar-' . date('Y-m-d') . '.csv"');
    $out = fopen('php://output', 'w');
    fprintf($out, chr(0xEF).chr(0xBB).chr(0xBF)); // UTF-8 BOM (Excel uchun)
    fputcsv($out, ['Sana', 'Ism', 'Telefon', 'Viloyat', 'Izoh', 'Holat']);
    foreach ($leads as $l) {
        fputcsv($out, [
            date('d.m.Y H:i', $l['created']), $l['name'], $l['phone'],
            $l['region'], $l['message'], $l['status'] === 'done' ? 'Bajarildi' : 'Yangi',
        ]);
    }
    fclose($out);
    exit;
}

/* ---------- Rasm yuklash yordamchisi ---------- */
function handle_upload($key, $index) {
    if (!isset($_FILES[$key]) || !is_array($_FILES[$key]['name'] ?? null)) return null;
    if (($_FILES[$key]['error'][$index] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) return null;
    $tmp = $_FILES[$key]['tmp_name'][$index];
    if (($_FILES[$key]['size'][$index] ?? 0) > 5 * 1024 * 1024) return null;
    $info = @getimagesize($tmp);
    if (!$info) return null;
    $ext = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif'][$info['mime']] ?? null;
    if (!$ext) return null;
    if (!is_dir(UPLOAD_DIR)) @mkdir(UPLOAD_DIR, 0775, true);
    $name = 'g_' . bin2hex(random_bytes(6)) . '.' . $ext;
    return move_uploaded_file($tmp, UPLOAD_DIR . '/' . $name) ? $name : null;
}
function delete_upload($name) {
    $name = basename((string)$name);
    if ($name && file_exists(UPLOAD_DIR . '/' . $name)) @unlink(UPLOAD_DIR . '/' . $name);
}

/* ---------- POST amallari ---------- */
$flash = ''; $flash_err = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? '';

    if ($action === 'save_content') {
        $c = get_content();
        $arr = function($v){ return is_array($v) ? $v : []; };
        $c['phone_display'] = trim($_POST['phone_display'] ?? $c['phone_display']);
        $c['phone_tel']     = trim($_POST['phone_tel'] ?? $c['phone_tel']);
        $c['telegram_url']  = trim($_POST['telegram_url'] ?? '');
        $c['instagram_url'] = trim($_POST['instagram_url'] ?? '');
        $c['hero_eyebrow']      = trim($_POST['hero_eyebrow'] ?? '');
        $c['hero_title_1']      = $_POST['hero_title_1'] ?? '';
        $c['hero_title_accent'] = trim($_POST['hero_title_accent'] ?? '');
        $c['hero_title_2']      = $_POST['hero_title_2'] ?? '';
        $c['hero_sub']          = trim($_POST['hero_sub'] ?? '');
        $c['hero_chips'] = array_values(array_filter(array_map('trim', $arr($_POST['hero_chips'] ?? []))));
        // stats
        $c['stats'] = [];
        foreach ($arr($_POST['stats'] ?? []) as $st) { $c['stats'][] = [trim($st[0] ?? ''), trim($st[1] ?? '')]; }
        // services
        $c['services_title'] = trim($_POST['services_title'] ?? '');
        $mat = preg_split('/[\n,]+/', $_POST['materials'] ?? '');
        $c['materials'] = array_values(array_filter(array_map('trim', $mat)));
        $c['services'] = [];
        foreach ($arr($_POST['services'] ?? []) as $sv) { $c['services'][] = [trim($sv[0] ?? ''), trim($sv[1] ?? '')]; }
        // why
        $c['why_title'] = trim($_POST['why_title'] ?? '');
        $c['why'] = [];
        foreach ($arr($_POST['why'] ?? []) as $w) { $c['why'][] = [trim($w[0] ?? ''), trim($w[1] ?? '')]; }
        // gallery (+ rasm)
        $c['gallery_title'] = trim($_POST['gallery_title'] ?? '');
        $c['gallery'] = [];
        $g_region = $arr($_POST['g_region'] ?? []);
        $g_cap    = $arr($_POST['g_cap'] ?? []);
        $g_exist  = $arr($_POST['g_img_existing'] ?? []);
        $g_remove = $arr($_POST['g_img_remove'] ?? []);
        foreach ($g_region as $i => $reg) {
            $img = $g_exist[$i] ?? '';
            if (!empty($g_remove[$i])) { delete_upload($img); $img = ''; }
            $new = handle_upload('g_img', $i);
            if ($new) { delete_upload($img); $img = $new; }
            $c['gallery'][] = [trim($reg), trim($g_cap[$i] ?? ''), $img];
        }
        $c['cta_title']    = trim($_POST['cta_title'] ?? '');
        $c['cta_sub']      = trim($_POST['cta_sub'] ?? '');
        $c['footer_about'] = trim($_POST['footer_about'] ?? '');
        save_json('content.json', $c);
        $flash = "Sayt matni saqlandi.";
    }

    elseif ($action === 'save_settings') {
        $s = get_settings();
        $s['pixel_id']     = trim($_POST['pixel_id'] ?? '');
        $s['tg_token']     = trim($_POST['tg_token'] ?? '');
        $s['tg_chat']      = trim($_POST['tg_chat'] ?? '');
        $s['notify_email'] = trim($_POST['notify_email'] ?? '');
        save_settings($s);
        $flash = "Sozlamalar saqlandi.";
    }

    elseif ($action === 'change_password') {
        $cur = $_POST['cur_pw'] ?? ''; $new = $_POST['new_pw'] ?? ''; $rep = $_POST['rep_pw'] ?? '';
        if (!check_password($cur)) { $flash = "Joriy parol noto'g'ri."; $flash_err = true; }
        elseif (strlen($new) < 6) { $flash = "Yangi parol kamida 6 ta belgidan iborat bo'lsin."; $flash_err = true; }
        elseif ($new !== $rep) { $flash = "Yangi parollar mos kelmadi."; $flash_err = true; }
        else { $s = get_settings(); $s['password_hash'] = password_hash($new, PASSWORD_DEFAULT); save_settings($s); $flash = "Parol o'zgartirildi."; }
    }

    elseif ($action === 'tg_test') {
        $ok = send_telegram("✅ PROMET — test xabari. Telegram ulanish ishlayapti!");
        if ($ok) { $flash = "Test xabari yuborildi — Telegram'ni tekshiring."; }
        else { $flash = "Xabar yuborilmadi. Token va Chat ID to'g'riligini tekshiring."; $flash_err = true; }
    }

    elseif ($action === 'lead_status') {
        $leads = get_leads();
        foreach ($leads as &$l) { if ($l['id'] === ($_POST['id'] ?? '')) { $l['status'] = $l['status'] === 'done' ? 'new' : 'done'; } }
        unset($l); save_leads($leads); $flash = "Holat yangilandi.";
    }
    elseif ($action === 'lead_delete') {
        $leads = array_values(array_filter(get_leads(), fn($l) => $l['id'] !== ($_POST['id'] ?? '')));
        save_leads($leads); $flash = "So'rov o'chirildi.";
    }
    elseif ($action === 'leads_clear_done') {
        $leads = array_values(array_filter(get_leads(), fn($l) => $l['status'] !== 'done'));
        save_leads($leads); $flash = "Bajarilgan so'rovlar tozalandi.";
    }
}

/* ---------- Ma'lumotlar ---------- */
$page  = $_GET['page'] ?? 'dashboard';
$leads = get_leads();
$c = get_content();
$s = get_settings();
$new_count   = count(array_filter($leads, fn($l) => $l['status'] === 'new'));
$today_count = count(array_filter($leads, fn($l) => $l['created'] >= strtotime('today')));
$week_count  = count(array_filter($leads, fn($l) => $l['created'] >= strtotime('-7 days')));

function nav_link($p, $cur, $label, $icon, $badge = 0) {
    $active = $p === $cur ? 'active' : '';
    $b = $badge > 0 ? '<span class="badge">' . $badge . '</span>' : '';
    echo '<a class="' . $active . '" href="?page=' . $p . '">' . $icon . '<span>' . $label . '</span>' . $b . '</a>';
}
$IC = [
  'dash'  => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="9"/><rect x="14" y="3" width="7" height="5"/><rect x="14" y="12" width="7" height="9"/><rect x="3" y="16" width="7" height="5"/></svg>',
  'leads' => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92V21H2V3h6l2 3h12v10.92Z"/><path d="M16 21v-6m-4 6v-3m-4 3v-5"/></svg>',
  'edit'  => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4v16h16v-7"/><path d="M18.5 2.5a2.1 2.1 0 0 1 3 3L12 15l-4 1 1-4Z"/></svg>',
  'set'   => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.6 1.6 0 0 0 .3 1.8l.1.1a2 2 0 1 1-2.8 2.8l-.1-.1a1.6 1.6 0 0 0-2.7 1.1V21a2 2 0 1 1-4 0v-.1A1.6 1.6 0 0 0 6.6 19l-.1.1a2 2 0 1 1-2.8-2.8l.1-.1A1.6 1.6 0 0 0 3 13.6H3a2 2 0 1 1 0-4h.1A1.6 1.6 0 0 0 5 6.6l-.1-.1a2 2 0 1 1 2.8-2.8l.1.1A1.6 1.6 0 0 0 10.4 4V3a2 2 0 1 1 4 0v.1a1.6 1.6 0 0 0 2.7 1.1l.1-.1a2 2 0 1 1 2.8 2.8l-.1.1a1.6 1.6 0 0 0 1.1 2.7H21a2 2 0 1 1 0 4h-.1a1.6 1.6 0 0 0-1.5 1Z"/></svg>',
];
?>
<!DOCTYPE html>
<html lang="uz">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>PROMET — Admin panel</title>
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Archivo:wght@700;800;900&family=Manrope:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../assets/admin.css">
</head>
<body>
<div class="layout">
  <aside class="side">
    <div class="brand"><img src="../assets/logo-mark.png" alt=""><div><b>PROMET</b><small>Admin panel</small></div></div>
    <nav>
      <?php
        nav_link('dashboard', $page, 'Boshqaruv', $IC['dash']);
        nav_link('leads', $page, "So'rovlar", $IC['leads'], $new_count);
        nav_link('content', $page, 'Sayt matni', $IC['edit']);
        nav_link('settings', $page, 'Sozlamalar', $IC['set']);
      ?>
    </nav>
    <div class="bottom">
      <a href="../index.php" target="_blank"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><path d="M15 3h6v6M10 14 21 3"/></svg>Saytni ochish</a>
      <a href="?logout=1"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><path d="m16 17 5-5-5-5M21 12H9"/></svg>Chiqish</a>
    </div>
  </aside>

  <main class="main">
    <?php if ($flash): ?>
      <div class="flash <?= $flash_err ? 'err' : '' ?>">
        <?php if (!$flash_err): ?><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M20 6 9 17l-5-5"/></svg><?php endif; ?>
        <?= e($flash) ?>
      </div>
    <?php endif; ?>

    <?php /* ============ DASHBOARD ============ */ if ($page === 'dashboard'): ?>
      <div class="topbar"><div><h1>Boshqaruv</h1><div class="sub">Salom! So'rovlar va sayt holati shu yerda.</div></div>
        <a class="btn btn-green" href="?page=leads">So'rovlarni ko'rish</a></div>
      <div class="cards">
        <div class="card"><div class="lbl">Jami so'rovlar</div><div class="num"><?= count($leads) ?></div></div>
        <div class="card amber"><div class="lbl">Yangi (ko'rilmagan)</div><div class="num"><?= $new_count ?></div></div>
        <div class="card green"><div class="lbl">Bugun</div><div class="num"><?= $today_count ?></div></div>
        <div class="card"><div class="lbl">7 kun ichida</div><div class="num"><?= $week_count ?></div></div>
      </div>
      <div class="panel">
        <div class="panel-head"><h2>So'nggi so'rovlar</h2><a class="btn btn-line btn-sm" href="?page=leads">Hammasi</a></div>
        <?php $recent = array_slice($leads, 0, 6); if (!$recent): ?>
          <div class="empty">
            <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M22 16.92V21H2V3h6l2 3h12v10.92Z"/></svg>
            <div>Hali so'rovlar yo'q. Saytdagi forma to'ldirilsa, shu yerda ko'rinadi.</div>
          </div>
        <?php else: ?>
          <table class="tbl"><thead><tr><th>Sana</th><th>Ism</th><th>Telefon</th><th>Viloyat</th><th>Holat</th></tr></thead><tbody>
          <?php foreach ($recent as $l): ?>
            <tr>
              <td class="muted"><?= date('d.m H:i', $l['created']) ?></td>
              <td><?= e($l['name'] ?: '—') ?></td>
              <td class="phone"><a href="tel:<?= e($l['phone']) ?>"><?= e($l['phone']) ?></a></td>
              <td class="muted"><?= e($l['region'] ?: '—') ?></td>
              <td><span class="tag <?= $l['status'] ?>"><?= $l['status'] === 'done' ? 'Bajarildi' : 'Yangi' ?></span></td>
            </tr>
          <?php endforeach; ?>
          </tbody></table>
        <?php endif; ?>
      </div>

    <?php /* ============ LEADS ============ */ elseif ($page === 'leads'): ?>
      <div class="topbar"><div><h1>So'rovlar (leadlar)</h1><div class="sub">Jami <?= count($leads) ?> ta · Yangi <?= $new_count ?> ta</div></div>
        <div class="row-actions">
          <a class="btn btn-line" href="?page=leads&export=csv">⬇ Excel/CSV</a>
          <form method="post" onsubmit="return confirm('Bajarilgan so\'rovlar o\'chirilsinmi?')" style="display:inline">
            <?= csrf_field() ?><input type="hidden" name="action" value="leads_clear_done">
            <button class="btn btn-line">Bajarilganlarni tozalash</button>
          </form>
        </div>
      </div>
      <div class="panel">
        <?php if (!$leads): ?>
          <div class="empty"><svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M22 16.92V21H2V3h6l2 3h12v10.92Z"/></svg><div>Hali so'rovlar yo'q.</div></div>
        <?php else: ?>
          <table class="tbl"><thead><tr><th>Sana</th><th>Ism</th><th>Telefon</th><th>Viloyat</th><th>Izoh</th><th>Holat</th><th></th></tr></thead><tbody>
          <?php foreach ($leads as $l): ?>
            <tr>
              <td class="muted" style="white-space:nowrap"><?= date('d.m.Y', $l['created']) ?><br><?= date('H:i', $l['created']) ?></td>
              <td><?= e($l['name'] ?: '—') ?></td>
              <td class="phone" style="white-space:nowrap"><a href="tel:<?= e($l['phone']) ?>"><?= e($l['phone']) ?></a></td>
              <td class="muted"><?= e($l['region'] ?: '—') ?></td>
              <td style="max-width:240px"><?= e($l['message'] ?: '—') ?></td>
              <td><span class="tag <?= $l['status'] ?>"><?= $l['status'] === 'done' ? 'Bajarildi' : 'Yangi' ?></span></td>
              <td><div class="row-actions">
                <form method="post" style="display:inline"><?= csrf_field() ?><input type="hidden" name="action" value="lead_status"><input type="hidden" name="id" value="<?= e($l['id']) ?>">
                  <button class="btn btn-line btn-sm" title="Holatni o'zgartirish"><?= $l['status'] === 'done' ? '↩ Yangi' : '✓ Bajarildi' ?></button></form>
                <form method="post" style="display:inline" onsubmit="return confirm('O\'chirilsinmi?')"><?= csrf_field() ?><input type="hidden" name="action" value="lead_delete"><input type="hidden" name="id" value="<?= e($l['id']) ?>">
                  <button class="btn btn-danger btn-sm" title="O'chirish">🗑</button></form>
              </div></td>
            </tr>
          <?php endforeach; ?>
          </tbody></table>
        <?php endif; ?>
      </div>

    <?php /* ============ CONTENT EDITOR ============ */ elseif ($page === 'content'): ?>
      <div class="topbar"><div><h1>Sayt matni</h1><div class="sub">Saytdagi yozuvlar va rasmlarni shu yerdan o'zgartiring.</div></div>
        <a class="btn btn-line" href="../index.php" target="_blank">Saytni ko'rish</a></div>
      <form method="post" enctype="multipart/form-data">
        <?= csrf_field() ?><input type="hidden" name="action" value="save_content">

        <div class="panel"><div class="panel-head"><h2>Aloqa</h2></div><div class="panel-body">
          <div class="grid2">
            <div class="fgroup"><label>Telefon (ko'rinishi)</label><input name="phone_display" value="<?= e($c['phone_display']) ?>"></div>
            <div class="fgroup"><label>Telefon (bosilganda — xalqaro)</label><input name="phone_tel" value="<?= e($c['phone_tel']) ?>"><div class="hint">Masalan: +998882606666</div></div>
            <div class="fgroup"><label>Telegram havola</label><input name="telegram_url" value="<?= e($c['telegram_url']) ?>" placeholder="https://t.me/..."></div>
            <div class="fgroup"><label>Instagram havola</label><input name="instagram_url" value="<?= e($c['instagram_url']) ?>" placeholder="https://instagram.com/..."></div>
          </div>
        </div></div>

        <div class="panel"><div class="panel-head"><h2>Bosh ekran (Hero)</h2></div><div class="panel-body">
          <div class="fgroup"><label>Yuqori yozuv</label><input name="hero_eyebrow" value="<?= e($c['hero_eyebrow']) ?>"></div>
          <div class="grid2">
            <div class="fgroup"><label>Sarlavha — 1-qism</label><input name="hero_title_1" value="<?= e($c['hero_title_1']) ?>"></div>
            <div class="fgroup"><label>Sarlavha — yashil qism</label><input name="hero_title_accent" value="<?= e($c['hero_title_accent']) ?>"></div>
          </div>
          <div class="fgroup"><label>Sarlavha — oxirgi qism</label><input name="hero_title_2" value="<?= e($c['hero_title_2']) ?>"></div>
          <div class="fgroup"><label>Tavsif</label><textarea name="hero_sub"><?= e($c['hero_sub']) ?></textarea></div>
          <div class="fgroup"><label>3 ta belgi (chip)</label>
            <div class="grid2"><?php for ($i=0;$i<3;$i++): ?><input name="hero_chips[]" value="<?= e($c['hero_chips'][$i] ?? '') ?>"><?php endfor; ?></div>
          </div>
        </div></div>

        <div class="panel"><div class="panel-head"><h2>Statistika (4 ta)</h2></div><div class="panel-body">
          <?php foreach ($c['stats'] as $i=>$st): ?>
            <div class="grid2"><div class="fgroup"><label>Raqam/so'z <?= $i+1 ?></label><input name="stats[<?= $i ?>][0]" value="<?= e($st[0]) ?>"></div>
            <div class="fgroup"><label>Izoh <?= $i+1 ?></label><input name="stats[<?= $i ?>][1]" value="<?= e($st[1]) ?>"></div></div>
          <?php endforeach; ?>
        </div></div>

        <div class="panel"><div class="panel-head"><h2>Xizmatlar</h2></div><div class="panel-body">
          <div class="fgroup"><label>Bo'lim sarlavhasi</label><input name="services_title" value="<?= e($c['services_title']) ?>"></div>
          <div class="fgroup"><label>Materiallar (vergul yoki yangi qatordan ajrating)</label><textarea name="materials"><?= e(implode(", ", $c['materials'])) ?></textarea></div>
          <?php foreach ($c['services'] as $i=>$sv): ?>
            <div class="subcard"><h4>Xizmat <?= $i+1 ?></h4>
              <div class="fgroup"><label>Nomi</label><input name="services[<?= $i ?>][0]" value="<?= e($sv[0]) ?>"></div>
              <div class="fgroup"><label>Tavsif</label><textarea name="services[<?= $i ?>][1]"><?= e($sv[1]) ?></textarea></div>
            </div>
          <?php endforeach; ?>
        </div></div>

        <div class="panel"><div class="panel-head"><h2>Nega biz</h2></div><div class="panel-body">
          <div class="fgroup"><label>Bo'lim sarlavhasi</label><input name="why_title" value="<?= e($c['why_title']) ?>"></div>
          <?php foreach ($c['why'] as $i=>$w): ?>
            <div class="subcard"><h4>Sabab <?= $i+1 ?></h4>
              <div class="grid2"><div class="fgroup"><label>Nomi</label><input name="why[<?= $i ?>][0]" value="<?= e($w[0]) ?>"></div>
              <div class="fgroup"><label>Tavsif</label><input name="why[<?= $i ?>][1]" value="<?= e($w[1]) ?>"></div></div>
            </div>
          <?php endforeach; ?>
        </div></div>

        <div class="panel"><div class="panel-head"><h2>Ishlarimiz (galereya)</h2></div><div class="panel-body">
          <div class="fgroup"><label>Bo'lim sarlavhasi</label><input name="gallery_title" value="<?= e($c['gallery_title']) ?>"></div>
          <p class="hint" style="margin-bottom:12px">Har bir katakka o'z foto'ngizni yuklang (JPG/PNG, 5MB gacha). Bo'sh qolsa, chizma ko'rinadi.</p>
          <?php foreach ($c['gallery'] as $i=>$g): $img=$g[2]??''; $has=$img && file_exists(UPLOAD_DIR.'/'.$img); ?>
            <div class="subcard"><h4>Rasm <?= $i+1 ?></h4>
              <div class="grid2">
                <div class="fgroup"><label>Hudud/viloyat</label><input name="g_region[<?= $i ?>]" value="<?= e($g[0]) ?>"></div>
                <div class="fgroup"><label>Izoh</label><input name="g_cap[<?= $i ?>]" value="<?= e($g[1]) ?>"></div>
              </div>
              <input type="hidden" name="g_img_existing[<?= $i ?>]" value="<?= e($img) ?>">
              <div class="upload-row">
                <?php if ($has): ?><img class="thumb" src="../<?= UPLOAD_URL.'/'.e($img) ?>" alt=""><?php else: ?><div class="thumb"></div><?php endif; ?>
                <div style="flex:1">
                  <input type="file" name="g_img[<?= $i ?>]" accept="image/*">
                  <?php if ($has): ?><label class="hint" style="display:flex;gap:6px;align-items:center;margin-top:6px"><input type="checkbox" name="g_img_remove[<?= $i ?>]" value="1"> Rasmni o'chirish</label><?php endif; ?>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div></div>

        <div class="panel"><div class="panel-head"><h2>Pastki qism</h2></div><div class="panel-body">
          <div class="fgroup"><label>Bepul o'lchov — sarlavha</label><input name="cta_title" value="<?= e($c['cta_title']) ?>"></div>
          <div class="fgroup"><label>Bepul o'lchov — tavsif</label><textarea name="cta_sub"><?= e($c['cta_sub']) ?></textarea></div>
          <div class="fgroup"><label>Footer matni</label><textarea name="footer_about"><?= e($c['footer_about']) ?></textarea></div>
        </div></div>

        <div class="savebar"><button class="btn btn-green">💾 Saqlash</button><span class="hint">O'zgarishlar darhol saytda ko'rinadi.</span></div>
      </form>

    <?php /* ============ SETTINGS ============ */ elseif ($page === 'settings'): ?>
      <div class="topbar"><div><h1>Sozlamalar</h1><div class="sub">Telegram bildirishnoma, Facebook Pixel va parol.</div></div></div>

      <form method="post">
        <?= csrf_field() ?><input type="hidden" name="action" value="save_settings">
        <div class="panel"><div class="panel-head"><h2>Telegram bildirishnoma</h2></div><div class="panel-body">
          <p class="hint" style="margin-bottom:12px">Har bir yangi so'rov to'g'ridan-to'g'ri Telegram'ingizga keladi.</p>
          <div class="grid2">
            <div class="fgroup"><label>Bot tokeni</label><input name="tg_token" value="<?= e($s['tg_token']) ?>" placeholder="123456:ABC-..."></div>
            <div class="fgroup"><label>Chat ID</label><input name="tg_chat" value="<?= e($s['tg_chat']) ?>" placeholder="Masalan: 123456789"></div>
          </div>
          <div class="help"><b>Qanday olinadi:</b>
            <ol>
              <li>Telegram'da <code>@BotFather</code> ga <code>/newbot</code> yozib, bot yarating — u <b>token</b> beradi.</li>
              <li>O'sha botingizga "salom" deb yozing.</li>
              <li><code>@userinfobot</code> ga yozsangiz, sizning <b>Chat ID</b> raqamingizni beradi.</li>
              <li>Ikkalasini shu yerga kiriting, saqlang va pastdagi "Test" tugmasini bosing.</li>
            </ol>
          </div>
          <div class="fgroup" style="margin-top:14px"><label>Email (ixtiyoriy)</label><input name="notify_email" value="<?= e($s['notify_email']) ?>" placeholder="email@example.com"></div>
        </div></div>

        <div class="panel"><div class="panel-head"><h2>Facebook Pixel</h2></div><div class="panel-body">
          <div class="fgroup"><label>Pixel ID</label><input name="pixel_id" value="<?= e($s['pixel_id']) ?>" placeholder="Masalan: 1234567890123456"></div>
          <div class="hint">Bu raqamni kiritsangiz, Pixel avtomatik ulanadi (PageView, Lead, Contact).</div>
        </div></div>
        <div class="savebar"><button class="btn btn-green">💾 Saqlash</button></div>
      </form>

      <form method="post" style="margin-top:8px">
        <?= csrf_field() ?><input type="hidden" name="action" value="tg_test">
        <button class="btn btn-line">📨 Telegram'ga test xabar yuborish</button>
      </form>

      <form method="post" style="margin-top:20px">
        <?= csrf_field() ?><input type="hidden" name="action" value="change_password">
        <div class="panel"><div class="panel-head"><h2>Parolni o'zgartirish</h2></div><div class="panel-body">
          <div class="grid2">
            <div class="fgroup"><label>Joriy parol</label><input type="password" name="cur_pw" required></div>
            <div></div>
            <div class="fgroup"><label>Yangi parol</label><input type="password" name="new_pw" required></div>
            <div class="fgroup"><label>Yangi parol (takror)</label><input type="password" name="rep_pw" required></div>
          </div>
          <button class="btn btn-green" style="margin-top:8px">Parolni o'zgartirish</button>
        </div></div>
      </form>
    <?php endif; ?>
  </main>
</div>
</body>
</html>
