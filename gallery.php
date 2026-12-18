<?php require __DIR__.'/includes/functions.php'; $pageTitle='Fotoğraf Galerisi'; $pageDesc='Salonumuzdan ve çalışmalarımızdan kareler.';
$imgs=$pdo->query("SELECT * FROM gallery ORDER BY sort,id DESC")->fetchAll(); include __DIR__.'/includes/header.php'; ?>
<div class="page-title"><div class="eyebrow">Çalışmalarımız</div><h1>Fotoğraf Galerisi</h1></div>
<section class="sec" style="padding-top:30px"><div class="container"><?php if(!$imgs): ?><p class="center muted">Henüz fotoğraf eklenmedi.</p><?php endif; ?><div class="gal">
<?php foreach($imgs as $g): ?><a href="<?= e(url($g['image'])) ?>" target="_blank"><img loading="lazy" src="<?= e(url($g['image'])) ?>" alt="<?= e($g['caption']?:setting('site_name')) ?>"></a><?php endforeach; ?></div></div></section>
<?php include __DIR__.'/includes/footer.php'; ?>
