<?php
require __DIR__ . '/config.php';
$c = get_content();
$s = get_settings();

// Xizmat va "nega biz" uchun ikonkalar (matn admin'dan, ikonka shu yerda)
$svc_icons = [
  '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 12 12 4l9 8"/><path d="M5 11v9h14v-9"/></svg>',
  '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14.7 6.3a4 4 0 0 1-5.6 5.6L3 18v3h3l6.1-6.1a4 4 0 0 0 5.6-5.6Z"/></svg>',
  '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 20 20 4M8 20 20 8M12 20 20 12"/></svg>',
  '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 6h16M6 6v8a4 4 0 0 0 8 0M18 14v4a2 2 0 0 1-2 2h-3"/></svg>',
  '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9h18M3 14h18M7 9v5M12 9v5M17 9v5"/><path d="M2 9 12 4l10 5"/></svg>',
  '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 3v6m0 0 3-3m-3 3L9 6M5 13l-2 8h18l-2-8M7 13l-1-3h12l-1 3"/></svg>',
];
$why_icons = [
  '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>',
  '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2 4 6v6c0 5 3.4 7.7 8 10 4.6-2.3 8-5 8-10V6Z"/><path d="m9 12 2 2 4-4"/></svg>',
  '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 16V8a2 2 0 0 0-1-1.7l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.7l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/><path d="m3.3 7 8.7 5 8.7-5M12 22V12"/></svg>',
  '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>',
  '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m9 11 3 3 8-8"/><path d="M21 12a9 9 0 1 1-6.2-8.6"/></svg>',
  '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 6h18M19 6 18 20a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6M10 11v6M14 11v6"/></svg>',
];
$phone_svg = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92Z"/></svg>';
$check = '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M20 6 9 17l-5-5"/></svg>';
$tg_svg = '<svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M21.9 4.3 18.7 19c-.2 1-.9 1.3-1.8.8l-4.9-3.6-2.4 2.3c-.3.3-.5.5-1 .5l.3-4.9 8.9-8c.4-.3-.1-.5-.6-.2L6.4 13l-4.8-1.5c-1-.3-1-1 .2-1.5l18.7-7.2c.9-.3 1.6.2 1.3 1.5Z"/></svg>';
?>
<!DOCTYPE html>
<html lang="uz">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>PROMET — Tom markazi | Pod kalit tom yopish, 10 yil kafolat</title>
<meta name="description" content="PROMET tom markazi — O'zbekiston bo'ylab pod kalit tom yopish xizmati. 14 yillik tajriba, yopilgan tomga 10 yil kafolat. Bepul o'lchov. Tel: <?= e($c['phone_display']) ?>">
<meta property="og:title" content="PROMET — Tom markazi">
<meta property="og:description" content="Pod kalit tom yopish. 14 yil tajriba, 10 yil kafolat. O'zbekiston bo'ylab.">
<meta property="og:type" content="website">
<link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Cpath d='M9 27 16 6l3 9-3 0-2 6h8l2 6z' fill='%2316345E'/%3E%3Cpath d='M9 27l4-12 3 0-4 12z' fill='%234CB34C'/%3E%3C/svg%3E">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Archivo:wght@600;700;800;900&family=Manrope:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/style.css">
<?php if (!empty($s['pixel_id'])): ?>
<!-- Facebook Pixel -->
<script>
!function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window,document,'script','https://connect.facebook.net/en_US/fbevents.js');
fbq('init','<?= e($s['pixel_id']) ?>');fbq('track','PageView');
</script>
<noscript><img height="1" width="1" style="display:none" src="https://www.facebook.com/tr?id=<?= e($s['pixel_id']) ?>&ev=PageView&noscript=1"/></noscript>
<?php endif; ?>
</head>
<body>

<header class="nav" id="nav">
  <div class="wrap nav-inner">
    <a href="#top" class="brand" aria-label="PROMET bosh sahifa">
      <img src="assets/logo-mark.png" alt="PROMET logotipi">
      <span class="brand-text"><span class="brand-name">PROMET</span><span class="brand-sub">Tom markazi</span></span>
    </a>
    <nav class="nav-links" aria-label="Asosiy menyu">
      <a href="#xizmatlar">Xizmatlar</a>
      <a href="#nega">Nega biz</a>
      <a href="#ishlar">Ishlarimiz</a>
      <a href="#aloqa">Aloqa</a>
    </nav>
    <div class="nav-cta">
      <a href="tel:<?= e($c['phone_tel']) ?>" class="nav-phone" data-fb="contact"><?= $phone_svg ?> <?= e($c['phone_display']) ?></a>
      <a href="#aloqa" class="btn btn-primary">Bepul o'lchov</a>
      <button class="nav-toggle" id="navToggle" aria-label="Menyu" aria-expanded="false" aria-controls="mobileMenu"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M3 6h18M3 12h18M3 18h18"/></svg></button>
    </div>
  </div>
  <div class="mobile-menu" id="mobileMenu">
    <a href="#xizmatlar">Xizmatlar</a><a href="#nega">Nega biz</a><a href="#ishlar">Ishlarimiz</a><a href="#aloqa">Aloqa</a>
    <a href="#aloqa" class="btn btn-primary">Bepul o'lchovga yozilish</a>
  </div>
</header>

<main id="top">
<section class="hero">
  <div class="wrap hero-inner">
    <span class="eyebrow reveal in"><?= e($c['hero_eyebrow']) ?></span>
    <h1 class="reveal in"><?= e($c['hero_title_1']) ?><b><?= e($c['hero_title_accent']) ?></b><?= e($c['hero_title_2']) ?></h1>
    <p class="hero-sub reveal in"><?= e($c['hero_sub']) ?></p>
    <div class="hero-actions reveal in">
      <a href="#aloqa" class="btn btn-primary btn-lg">Bepul o'lchovga yozilish</a>
      <a href="tel:<?= e($c['phone_tel']) ?>" class="btn btn-ghost btn-lg" data-fb="contact"><?= $phone_svg ?> <?= e($c['phone_display']) ?></a>
    </div>
    <div class="hero-trust reveal in">
      <?php foreach ($c['hero_chips'] as $chip): ?><span class="tchip"><?= $check ?><?= e($chip) ?></span><?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section--tight bg-navy-2">
  <div class="wrap">
    <div class="stats stagger">
      <?php foreach ($c['stats'] as $st): ?>
        <div class="stat reveal"><div class="n"><?= e($st[0]) ?></div><div class="l"><?= e($st[1]) ?></div></div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section bg-light" id="xizmatlar">
  <div class="wrap">
    <div class="sec-head">
      <span class="eyebrow reveal">Xizmatlar</span>
      <h2 class="sec-title reveal"><?= e($c['services_title']) ?></h2>
    </div>
    <div class="mat-strip reveal">
      <?php foreach ($c['materials'] as $m): ?><span><?= e($m) ?></span><?php endforeach; ?>
    </div>
    <div class="grid-3 stagger">
      <?php foreach ($c['services'] as $i => $sv): ?>
        <article class="svc reveal">
          <div class="svc-ico"><?= $svc_icons[$i % count($svc_icons)] ?></div>
          <h3><?= e($sv[0]) ?></h3>
          <p><?= e($sv[1]) ?></p>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section bg-navy" id="nega">
  <div class="wrap">
    <div class="sec-head">
      <span class="eyebrow reveal">Nega PROMET</span>
      <h2 class="sec-title reveal"><?= e($c['why_title']) ?></h2>
    </div>
    <div class="why-grid stagger">
      <?php foreach ($c['why'] as $i => $w): ?>
        <div class="why reveal"><div class="why-ico"><?= $why_icons[$i % count($why_icons)] ?></div><div><h3><?= e($w[0]) ?></h3><p><?= e($w[1]) ?></p></div></div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section bg-navy-2" id="ishlar">
  <div class="wrap">
    <div class="sec-head">
      <span class="eyebrow reveal">Ishlarimiz</span>
      <h2 class="sec-title reveal"><?= e($c['gallery_title']) ?></h2>
    </div>
    <div class="gallery stagger">
      <?php foreach ($c['gallery'] as $g):
        $img = $g[2] ?? '';
        $has = $img && file_exists(UPLOAD_DIR . '/' . $img);
      ?>
        <div class="tile reveal <?= $has ? 'has-img' : '' ?>">
          <?php if ($has): ?><img src="<?= UPLOAD_URL . '/' . e($img) ?>" alt="<?= e($g[1]) ?>" loading="lazy"><?php endif; ?>
          <svg class="tile-ico" width="44" height="44" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M3 12 12 4l9 8"/><path d="M5 11v9h14v-9"/></svg>
          <div class="cap"><em><?= e($g[0]) ?></em><?= e($g[1]) ?></div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section bg-navy" id="aloqa">
  <div class="wrap cta-grid">
    <div class="cta-copy">
      <span class="eyebrow reveal">Bepul o'lchov</span>
      <h2 class="reveal"><?= e($c['cta_title']) ?></h2>
      <p class="sec-lead reveal"><?= e($c['cta_sub']) ?></p>
      <ul class="cta-points reveal">
        <li><?= $check ?>O'lchov va maslahat — bepul</li>
        <li><?= $check ?>Pod kalit — materialdan montajgacha</li>
        <li><?= $check ?>Yopilgan tomga 10 yil kafolat</li>
      </ul>
      <div class="contact-mini reveal">
        <a href="tel:<?= e($c['phone_tel']) ?>" data-fb="contact"><?= str_replace('width="16" height="16"','width="20" height="20"',$phone_svg) ?><?= e($c['phone_display']) ?></a>
        <a href="<?= e($c['telegram_url']) ?>" target="_blank" rel="noopener"><?= $tg_svg ?>Telegram orqali yozish</a>
        <div><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 12a10 10 0 1 0 20 0 10 10 0 0 0-20 0Z"/><path d="M2 12h20M12 2a15 15 0 0 1 0 20 15 15 0 0 1 0-20Z"/></svg><div>O'zbekiston bo'ylab xizmat<small>Barcha viloyatlarda ustalar mavjud</small></div></div>
      </div>
    </div>

    <div class="form-card reveal">
      <form id="leadForm" method="post" action="submit.php" novalidate>
        <h3>Bepul o'lchovga yozilish</h3>
        <p class="fc-sub">Ma'lumotlarni qoldiring, qolganini biz bajaramiz.</p>
        <div class="hp"><label>Saytni bo'sh qoldiring<input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
        <div class="field"><label for="name">Ismingiz</label><input type="text" id="name" name="name" placeholder="Masalan, Jasur" autocomplete="name"></div>
        <div class="field"><label for="phone">Telefon raqamingiz <span class="req">*</span></label><input type="tel" id="phone" name="phone" placeholder="+998 __ ___-__-__" autocomplete="tel" required></div>
        <div class="field"><label for="region">Viloyat</label>
          <select id="region" name="region">
            <option value="">Tanlang</option>
            <option>Toshkent shahri</option><option>Toshkent viloyati</option><option>Andijon</option><option>Buxoro</option><option>Farg'ona</option><option>Jizzax</option><option>Xorazm</option><option>Namangan</option><option>Navoiy</option><option>Qashqadaryo</option><option>Qoraqalpog'iston</option><option>Samarqand</option><option>Sirdaryo</option><option>Surxondaryo</option>
          </select>
        </div>
        <div class="field"><label for="msg">Qisqacha izoh</label><textarea id="msg" name="msg" placeholder="Yangi tommi yoki ta'mir, taxminiy maydon..."></textarea></div>
        <button type="submit" class="btn btn-primary btn-lg">So'rov yuborish</button>
        <p class="privacy">Yuborish orqali biz bilan bog'lanishga rozilik bildirasiz.</p>
      </form>
      <div class="form-success" id="formSuccess" role="status" aria-live="polite">
        <div class="ok"><svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M20 6 9 17l-5-5"/></svg></div>
        <h3>So'rovingiz qabul qilindi!</h3>
        <p>Tez orada siz bilan bog'lanamiz. Rahmat!</p>
      </div>
    </div>
  </div>
</section>
</main>

<footer class="footer">
  <div class="wrap">
    <div class="foot-grid">
      <div class="foot-brand">
        <img src="assets/logo-white.png" alt="PROMET — Tom markazi">
        <p><?= e($c['footer_about']) ?></p>
        <div class="socials">
          <a href="<?= e($c['telegram_url']) ?>" target="_blank" rel="noopener" aria-label="Telegram"><?= str_replace('width="20" height="20"','width="19" height="19"',$tg_svg) ?></a>
          <a href="<?= e($c['instagram_url']) ?>" target="_blank" rel="noopener" aria-label="Instagram"><svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/></svg></a>
          <a href="tel:<?= e($c['phone_tel']) ?>" aria-label="Telefon"><?= str_replace('width="16" height="16"','width="19" height="19"',$phone_svg) ?></a>
        </div>
      </div>
      <div class="foot-col">
        <h4>Xizmatlar</h4>
        <?php foreach (array_slice($c['services'],0,5) as $sv): ?><a href="#xizmatlar"><?= e($sv[0]) ?></a><?php endforeach; ?>
      </div>
      <div class="foot-col">
        <h4>Aloqa</h4>
        <p>Tel: <?= e($c['phone_display']) ?></p>
        <p>O'zbekiston bo'ylab</p>
        <a href="#aloqa" class="btn btn-primary" style="margin-top:12px">Bepul o'lchov</a>
      </div>
    </div>
    <div class="foot-bottom">
      <span>© <?= date('Y') ?> PROMET — Tom markazi. Barcha huquqlar himoyalangan.</span>
      <span>Tunkafon xizmati</span>
    </div>
  </div>
</footer>

<div class="callbar">
  <a href="tel:<?= e($c['phone_tel']) ?>" class="btn btn-ghost" data-fb="contact"><?= $phone_svg ?>Qo'ng'iroq</a>
  <a href="#aloqa" class="btn btn-primary">Bepul o'lchov</a>
</div>

<script>
(function(){
  "use strict";
  var nav=document.getElementById('nav');
  function onScroll(){nav.classList.toggle('scrolled',window.scrollY>20);}
  onScroll();window.addEventListener('scroll',onScroll,{passive:true});
  var toggle=document.getElementById('navToggle'),menu=document.getElementById('mobileMenu');
  toggle.addEventListener('click',function(){var o=menu.classList.toggle('open');toggle.setAttribute('aria-expanded',o?'true':'false');});
  menu.querySelectorAll('a').forEach(function(a){a.addEventListener('click',function(){menu.classList.remove('open');toggle.setAttribute('aria-expanded','false');});});

  var reduce=window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var items=document.querySelectorAll('.reveal:not(.in)');
  if(reduce||!('IntersectionObserver' in window)){items.forEach(function(el){el.classList.add('in');});}
  else{var io=new IntersectionObserver(function(en){en.forEach(function(e){if(e.isIntersecting){e.target.classList.add('in');io.unobserve(e.target);}});},{threshold:0.12,rootMargin:'0px 0px -40px 0px'});
    items.forEach(function(el){io.observe(el);});}

  document.querySelectorAll('[data-fb="contact"]').forEach(function(el){el.addEventListener('click',function(){if(window.fbq){fbq('track','Contact');}});});

  var form=document.getElementById('leadForm'),success=document.getElementById('formSuccess'),phone=document.getElementById('phone');
  form.addEventListener('submit',function(ev){
    ev.preventDefault();
    var val=phone.value.replace(/\D/g,'');
    if(val.length<7){phone.focus();phone.style.borderColor='#E0623A';return;}
    var btn=form.querySelector('button[type=submit]');btn.disabled=true;btn.textContent='Yuborilmoqda...';
    fetch('submit.php',{method:'POST',headers:{'X-Requested-With':'XMLHttpRequest'},body:new FormData(form)})
      .then(function(r){return r.json();})
      .then(function(d){
        if(d.ok){if(window.fbq){fbq('track','Lead');}form.style.display='none';success.classList.add('show');}
        else{btn.disabled=false;btn.textContent='So\'rov yuborish';alert(d.message||'Xatolik. Qayta urinib ko\'ring.');}
      })
      .catch(function(){btn.disabled=false;btn.textContent='So\'rov yuborish';alert('Tarmoq xatosi. Qayta urinib ko\'ring.');});
  });
  phone.addEventListener('input',function(){phone.style.borderColor='';});
})();
</script>
</body>
</html>
