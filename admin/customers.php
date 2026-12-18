<?php require __DIR__.'/_header.php';
if($_SERVER['REQUEST_METHOD']==='POST'){
    $id=(int)($_POST['id']??0); $act=$_POST['action']??'';
    if($act==='save'){
        $n=trim($_POST['name']); $em=trim($_POST['email']); $ph=norm_phone($_POST['phone']); $x=$pdo->prepare("SELECT 1 FROM users WHERE email=? AND id<>?"); $x->execute([$em,$id]);
        if(mb_strlen($n)<3||!filter_var($em,FILTER_VALIDATE_EMAIL)) flash('Bilgileri kontrol edin.','err'); elseif($x->fetch()) flash('E-posta başka bir kullanıcıda kayıtlı.','err');
        else{ $pdo->prepare("UPDATE users SET name=?,email=?,phone=? WHERE id=? AND role='customer'")->execute([$n,$em,$ph,$id]);
            if(($pw=$_POST['password']??'')!==''&&strlen($pw)>=8) $pdo->prepare("UPDATE users SET password_hash=? WHERE id=? AND role='customer'")->execute([password_hash($pw,PASSWORD_DEFAULT),$id]); flash('Müşteri güncellendi.'); }
    } elseif($act==='delete'){ $pdo->prepare("DELETE FROM users WHERE id=? AND role='customer'")->execute([$id]); flash('Müşteri silindi (randevu geçmişi misafir olarak korunur).'); }
    redirect('admin/customers.php');
}
$q=trim($_GET['q']??''); $s=$pdo->prepare("SELECT u.*,(SELECT COUNT(*) FROM appointments a WHERE a.user_id=u.id) cnt FROM users u WHERE role='customer' AND (name LIKE ? OR email LIKE ? OR phone LIKE ?) ORDER BY id DESC LIMIT 300"); $s->execute(["%$q%","%$q%","%$q%"]); $list=$s->fetchAll();
$edit=null; if(isset($_GET['edit'])){ $x=$pdo->prepare("SELECT * FROM users WHERE id=? AND role='customer'"); $x->execute([(int)$_GET['edit']]); $edit=$x->fetch(); } ?>
<h1>Müşteriler</h1>
<?php if($edit): ?><form class="panel" method="post"><h3>Müşteriyi Düzenle</h3><?= csrf_field() ?><input type="hidden" name="action" value="save"><input type="hidden" name="id" value="<?= $edit['id'] ?>"><div class="row"><div class="fg"><label>Ad Soyad</label><input name="name" value="<?= e($edit['name']) ?>"></div><div class="fg"><label>E-posta</label><input name="email" value="<?= e($edit['email']) ?>"></div><div class="fg"><label>Telefon</label><input name="phone" value="<?= e($edit['phone']) ?>"></div><div class="fg"><label>Yeni Şifre (opsiyonel)</label><input type="password" name="password"></div></div><button class="btn btn-gold btn-sm">Kaydet</button> <a class="btn btn-sm" href="customers.php">Vazgeç</a></form><?php endif; ?>
<form class="panel actions" method="get"><input name="q" placeholder="Ad, e-posta veya telefon" value="<?= e($q) ?>" style="max-width:320px"><button class="btn btn-sm">Ara</button></form>
<div class="panel table-wrap"><table><tr><th>Ad</th><th>E-posta</th><th>Telefon</th><th>Randevu</th><th>Kayıt</th><th></th></tr>
<?php foreach($list as $c): ?><tr><td><?= e($c['name']) ?></td><td><?= e($c['email']) ?></td><td><?= e($c['phone']) ?></td><td><?= (int)$c['cnt'] ?></td><td><?= date('d.m.Y',strtotime($c['created_at'])) ?></td><td class="actions"><a class="btn btn-sm" href="?edit=<?= $c['id'] ?>">Düzenle</a><form method="post" class="inline" data-confirm="Müşteri silinsin mi?"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= $c['id'] ?>"><button class="btn btn-sm btn-danger">Sil</button></form></td></tr><?php endforeach; ?></table></div>
<?php require __DIR__.'/_footer.php'; ?>
