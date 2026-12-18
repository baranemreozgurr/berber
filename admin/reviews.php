<?php require __DIR__.'/_header.php';
if($_SERVER['REQUEST_METHOD']==='POST'){ $id=(int)$_POST['id'];
    if(($_POST['action']??'')==='toggle') $pdo->prepare("UPDATE reviews SET approved=1-approved WHERE id=?")->execute([$id]); else $pdo->prepare("DELETE FROM reviews WHERE id=?")->execute([$id]);
    redirect('admin/reviews.php'); }
$list=$pdo->query("SELECT r.*,u.name un,s.name sn FROM reviews r JOIN users u ON u.id=r.user_id JOIN staff s ON s.id=r.staff_id ORDER BY r.id DESC LIMIT 200")->fetchAll(); ?>
<h1>Yorumlar</h1><div class="panel table-wrap"><table><tr><th>Müşteri</th><th>Berber</th><th>Puan</th><th>Yorum</th><th>Yayın</th><th></th></tr>
<?php foreach($list as $r): ?><tr><td><?= e($r['un']) ?></td><td><?= e($r['sn']) ?></td><td style="color:var(--gold)"><?= stars($r['rating']) ?></td><td><?= e($r['comment']) ?></td><td><?= $r['approved']?'Yayında':'Gizli' ?></td><td class="actions">
<form method="post" class="inline"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $r['id'] ?>"><input type="hidden" name="action" value="toggle"><button class="btn btn-sm"><?= $r['approved']?'Gizle':'Yayınla' ?></button></form>
<form method="post" class="inline" data-confirm="Silinsin mi?"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $r['id'] ?>"><input type="hidden" name="action" value="delete"><button class="btn btn-sm btn-danger">Sil</button></form></td></tr><?php endforeach; if(!$list) echo '<tr><td colspan="6" class="muted">Henüz yorum yok.</td></tr>'; ?></table></div>
<?php require __DIR__.'/_footer.php'; ?>
