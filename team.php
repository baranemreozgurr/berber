<?php require __DIR__.'/includes/functions.php'; $pageTitle='Çalışanlarımız'; $pageDesc='Deneyimli berber ve stilistlerimizle tanışın.';
$staff=$pdo->query("SELECT s.*,(SELECT ROUND(AVG(rating),1) FROM reviews r WHERE r.staff_id=s.id AND r.approved=1) avg_r FROM staff s WHERE active=1 ORDER BY sort,id")->fetchAll(); include __DIR__.'/includes/header.php'; ?>
<div class="page-title"><div class="eyebrow">Ekibimiz</div><h1>Çalışanlarımız</h1></div>
<section class="sec" style="padding-top:30px"><div class="container"><div class="grid g4">
<?php foreach($staff as $p): ?><div class="card person"><div class="ph"><?= $p['photo']?'<img loading="lazy" alt="'.e($p['name']).'" src="'.e(url($p['photo'])).'">':e(mb_substr($p['name'],0,1)) ?></div>
<div class="in"><h3><?= e($p['name']) ?></h3><small><?= e($p['title']) ?></small><p class="muted"><?= e($p['bio']) ?></p><?php if($p['avg_r']): ?><div class="rev"><span class="stars" style="color:var(--gold)"><?= stars($p['avg_r']) ?></span> <?= e($p['avg_r']) ?></div><?php endif; ?>
<a class="btn btn-sm" href="<?= url('booking.php?staff='.$p['id']) ?>">Randevu Al</a></div></div><?php endforeach; ?></div></div></section>
<?php include __DIR__.'/includes/footer.php'; ?>
