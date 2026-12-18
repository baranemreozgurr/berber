<?php require __DIR__.'/includes/functions.php'; $pageTitle='Hakkımızda'; $pageDesc=mb_substr(strip_tags(setting('about_text')),0,155); include __DIR__.'/includes/header.php'; $im=setting('about_image'); ?>
<section class="sec"><div class="container split"><div><div class="eyebrow">Hikayemiz</div><h1><?= e(setting('about_title')) ?></h1><div class="muted"><?= nl2br(e(setting('about_text'))) ?></div><br><a class="btn btn-gold" href="<?= url('booking.php') ?>">Randevu Al</a></div>
<div class="pic"><?php if($im): ?><img src="<?= e(url($im)) ?>" alt="<?= e(setting('site_name')) ?>"><?php endif; ?></div></div></section>
<?php include __DIR__.'/includes/footer.php'; ?>
