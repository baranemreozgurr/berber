<?php require __DIR__.'/includes/functions.php'; $pageTitle='Fiyat Listesi'; $pageDesc='Güncel berber fiyat listesi ve işlem süreleri.';
$services=$pdo->query("SELECT * FROM services WHERE active=1 ORDER BY sort,name")->fetchAll(); include __DIR__.'/includes/header.php'; ?>
<div class="page-title"><div class="eyebrow">Şeffaf Fiyatlandırma</div><h1>Fiyat Listesi</h1></div>
<section class="sec" style="padding-top:30px"><div class="container"><div class="card table-wrap"><table class="ptable"><thead><tr><th>Hizmet</th><th>Süre</th><th>Fiyat</th></tr></thead><tbody>
<?php foreach($services as $s): ?><tr><td><b><?= e($s['name']) ?></b><br><small><?= e($s['description']) ?></small></td><td><?= (int)$s['duration'] ?> dk</td><td class="price"><?= money($s['price']) ?></td></tr><?php endforeach; ?></tbody></table></div>
<p class="center"><br><a class="btn btn-gold" href="<?= url('booking.php') ?>">Randevu Al</a></p></div></section>
<?php include __DIR__.'/includes/footer.php'; ?>
