<?php
require __DIR__.'/includes/functions.php';
$services=$pdo->query("SELECT * FROM services WHERE active=1 ORDER BY sort,name LIMIT 6")->fetchAll();
$staff=$pdo->query("SELECT * FROM staff WHERE active=1 ORDER BY sort,id")->fetchAll();
$camps=$pdo->query("SELECT * FROM campaigns WHERE active=1 AND (start_date IS NULL OR start_date<=CURDATE()) AND (end_date IS NULL OR end_date>=CURDATE())")->fetchAll();
$revs=$pdo->query("SELECT r.*,u.name uname FROM reviews r JOIN users u ON u.id=r.user_id WHERE r.approved=1 ORDER BY r.id DESC LIMIT 6")->fetchAll();
include __DIR__.'/includes/header.php'; $hi=setting('hero_image'); ?>
<section class="hero <?= $hi?'has-img':'' ?>" <?= $hi?'style="background-image:url('.e(url($hi)).')"':'' ?>><div class="container">
<div class="eyebrow"><?= e(setting('tagline')) ?></div><h1><?= e(setting('hero_title')) ?></h1><p><?= e(setting('hero_text')) ?></p>
<div class="cta"><a class="btn btn-gold" href="<?= url('booking.php') ?>">Hemen Randevu Al</a><a class="btn" href="<?= url('prices.php') ?>">Fiyat Listesi</a></div></div></section>
<section class="sec"><div class="container"><div class="grid g3">
<div class="card feature"><div class="ico">⏱</div><h3>Online Randevu</h3><p class="muted">7/24 randevu alın, sıra beklemeyin. Anında onay ve hatırlatma.</p></div>
<div class="card feature"><div class="ico">✂</div><h3>Usta Eller</h3><p class="muted">Alanında uzman berberlerle kişiye özel kesim ve bakım.</p></div>
<div class="card feature"><div class="ico">★</div><h3>Premium Hizmet</h3><p class="muted">Hijyenik ortam, kaliteli ürünler ve ikram eşliğinde keyifli deneyim.</p></div></div></div></section>
<?php if($camps): ?><section class="sec" style="padding-top:0"><div class="container"><?php foreach($camps as $c): ?>
<div class="banner"><div><h3 style="margin:0">🎁 <?= e($c['title']) ?></h3><span class="muted"><?= e($c['description']) ?></span></div><a class="btn btn-gold btn-sm" href="<?= url('booking.php') ?>">Fırsatı Yakala</a></div><?php endforeach; ?></div></section><?php endif; ?>
<section class="sec alt"><div class="container"><div class="sec-head"><div class="eyebrow">Hizmetlerimiz</div><h2>Size Özel Bakım</h2></div><div class="grid g3">
<?php foreach($services as $s): ?><div class="card"><h3><?= e($s['name']) ?></h3><p class="muted"><?= e($s['description']) ?></p><span class="price"><?= money($s['price']) ?></span> <span class="dur">· <?= (int)$s['duration'] ?> dk</span><br><br><a class="btn btn-sm" href="<?= url('booking.php?service='.$s['id']) ?>">Randevu Al</a></div><?php endforeach; ?></div></div></section>
<section class="sec"><div class="container"><div class="sec-head"><div class="eyebrow">Ekibimiz</div><h2>Ustalarla Tanışın</h2></div><div class="grid g4">
<?php foreach($staff as $p): ?><div class="card person"><div class="ph"><?= $p['photo']?'<img loading="lazy" alt="'.e($p['name']).'" src="'.e(url($p['photo'])).'">':e(mb_substr($p['name'],0,1)) ?></div><div class="in"><h3><?= e($p['name']) ?></h3><small><?= e($p['title']) ?></small></div></div><?php endforeach; ?></div></div></section>
<?php if($revs): ?><section class="sec alt"><div class="container"><div class="sec-head"><div class="eyebrow">Yorumlar</div><h2>Müşterilerimiz Ne Diyor?</h2></div><div class="grid g3">
<?php foreach($revs as $r): ?><div class="card rev"><div class="stars"><?= stars($r['rating']) ?></div><p><?= e($r['comment']) ?></p><b><?= e(mb_strstr($r['uname'],' ',true)?:$r['uname']) ?></b></div><?php endforeach; ?></div></div></section><?php endif; ?>
<section class="sec center"><div class="container"><h2>Yeni Bir Görünüme Hazır mısınız?</h2><p class="muted">Dakikalar içinde randevunuzu oluşturun.</p><a class="btn btn-gold" href="<?= url('booking.php') ?>">Randevu Al</a></div></section>
<?php include __DIR__.'/includes/footer.php'; ?>
