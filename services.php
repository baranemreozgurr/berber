<?php require __DIR__.'/includes/functions.php'; $pageTitle='Hizmetlerimiz'; $pageDesc='Saç kesimi, sakal tıraşı, cilt bakımı ve damat tıraşı hizmetlerimizi inceleyin.';
$services=$pdo->query("SELECT * FROM services WHERE active=1 ORDER BY sort,name")->fetchAll(); include __DIR__.'/includes/header.php'; ?>
<div class="page-title"><div class="eyebrow">Neler Yapıyoruz</div><h1>Hizmetlerimiz</h1></div>
<section class="sec" style="padding-top:30px"><div class="container"><div class="grid g3">
<?php foreach($services as $s): ?><div class="card"><h3><?= e($s['name']) ?></h3><p class="muted"><?= e($s['description']) ?></p><span class="price"><?= money($s['price']) ?></span> <span class="dur">· <?= (int)$s['duration'] ?> dk</span><br><br><a class="btn btn-sm" href="<?= url('booking.php?service='.$s['id']) ?>">Randevu Al</a></div><?php endforeach; ?></div></div></section>
<?php include __DIR__.'/includes/footer.php'; ?>
