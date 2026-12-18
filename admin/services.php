<?php require __DIR__.'/_header.php';
if($_SERVER['REQUEST_METHOD']==='POST'){
    $id=(int)($_POST['id']??0); $act=$_POST['action']??'';
    if($act==='save'){
        $n=trim($_POST['name']); $d=trim($_POST['description']); $p=max(0,(float)str_replace(',','.',$_POST['price'])); $t=max(5,(int)$_POST['duration']); $a=isset($_POST['active'])?1:0; $so=(int)$_POST['sort'];
        if($n==='') flash('Hizmet adı gerekli.','err');
        elseif($id){ $pdo->prepare("UPDATE services SET name=?,description=?,price=?,duration=?,active=?,sort=? WHERE id=?")->execute([$n,$d,$p,$t,$a,$so,$id]); flash('Hizmet güncellendi.'); }
        else{ $pdo->prepare("INSERT INTO services(name,description,price,duration,active,sort) VALUES(?,?,?,?,?,?)")->execute([$n,$d,$p,$t,$a,$so]); flash('Hizmet eklendi.'); }
    } elseif($act==='delete'){
        try{ $pdo->prepare("DELETE FROM services WHERE id=?")->execute([$id]); flash('Hizmet silindi.'); }
        catch(PDOException $ex){ $pdo->prepare("UPDATE services SET active=0 WHERE id=?")->execute([$id]); flash('Bu hizmete ait randevular olduğu için silinemedi; pasif yapıldı.','err'); }
    }
    redirect('admin/services.php');
}
$list=$pdo->query("SELECT * FROM services ORDER BY sort,name")->fetchAll(); $e=['id'=>0,'name'=>'','description'=>'','price'=>'','duration'=>30,'active'=>1,'sort'=>0];
if(isset($_GET['edit'])) foreach($list as $x) if($x['id']==(int)$_GET['edit']) $e=$x; ?>
<h1>Hizmetler</h1>
<form class="panel" method="post"><h3><?= $e['id']?'Hizmeti Düzenle':'Yeni Hizmet' ?></h3><?= csrf_field() ?><input type="hidden" name="action" value="save"><input type="hidden" name="id" value="<?= $e['id'] ?>">
<div class="row"><div class="fg"><label>Ad</label><input name="name" required value="<?= e($e['name']) ?>"></div><div class="fg"><label>Fiyat (₺)</label><input name="price" required value="<?= e($e['price']) ?>"></div><div class="fg"><label>Süre (dk)</label><input type="number" name="duration" min="5" step="5" value="<?= (int)$e['duration'] ?>"></div><div class="fg"><label>Sıra</label><input type="number" name="sort" value="<?= (int)$e['sort'] ?>"></div></div>
<div class="fg"><label>Açıklama</label><textarea name="description" rows="2"><?= e($e['description']) ?></textarea></div><label class="chk"><input type="checkbox" name="active" <?= $e['active']?'checked':'' ?>> Aktif</label><br><button class="btn btn-gold btn-sm">Kaydet</button> <?php if($e['id']): ?><a class="btn btn-sm" href="services.php">Vazgeç</a><?php endif; ?></form>
<div class="panel table-wrap"><table><tr><th>Ad</th><th>Fiyat</th><th>Süre</th><th>Durum</th><th></th></tr><?php foreach($list as $s): ?><tr><td><?= e($s['name']) ?></td><td><?= money($s['price']) ?></td><td><?= (int)$s['duration'] ?> dk</td><td><?= $s['active']?'Aktif':'Pasif' ?></td><td class="actions"><a class="btn btn-sm" href="?edit=<?= $s['id'] ?>">Düzenle</a><form method="post" class="inline" data-confirm="Silinsin mi?"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= $s['id'] ?>"><button class="btn btn-sm btn-danger">Sil</button></form></td></tr><?php endforeach; ?></table></div>
<?php require __DIR__.'/_footer.php'; ?>
