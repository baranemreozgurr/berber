<?php require __DIR__.'/_header.php';
if($_SERVER['REQUEST_METHOD']==='POST'){
    if(($_POST['action']??'')==='upload'){ $n=0; $cap=trim($_POST['caption']??'');
        foreach(($_FILES['images']['name']??[]) as $i=>$_){ $_FILES['one']=['name'=>$_FILES['images']['name'][$i],'type'=>$_FILES['images']['type'][$i],'tmp_name'=>$_FILES['images']['tmp_name'][$i],'error'=>$_FILES['images']['error'][$i],'size'=>$_FILES['images']['size'][$i]];
            if($p=upload_image('one')){ $pdo->prepare("INSERT INTO gallery(image,caption) VALUES(?,?)")->execute([$p,$cap]); $n++; } }
        flash($n?"$n fotoğraf yüklendi.":'Yüklenemedi (jpg/png/webp, en fazla 5 MB).',$n?'ok':'err'); }
    else{ $o=$pdo->prepare("SELECT image FROM gallery WHERE id=?"); $o->execute([(int)$_POST['id']]); del_file($o->fetchColumn()); $pdo->prepare("DELETE FROM gallery WHERE id=?")->execute([(int)$_POST['id']]); flash('Silindi.'); }
    redirect('admin/gallery.php'); }
$list=$pdo->query("SELECT * FROM gallery ORDER BY sort,id DESC")->fetchAll(); ?>
<h1>Fotoğraf Galerisi</h1><form class="panel" method="post" enctype="multipart/form-data"><?= csrf_field() ?><input type="hidden" name="action" value="upload"><div class="row"><div class="fg"><label>Fotoğraflar (çoklu seçilebilir)</label><input type="file" name="images[]" multiple required accept="image/jpeg,image/png,image/webp"></div><div class="fg"><label>Açıklama (opsiyonel)</label><input name="caption"></div></div><button class="btn btn-gold btn-sm">Yükle</button></form>
<div class="grid g4"><?php foreach($list as $g): ?><div class="card" style="padding:12px"><img src="<?= e(url($g['image'])) ?>" alt="" style="border-radius:8px;aspect-ratio:1;object-fit:cover;width:100%"><small><?= e($g['caption']) ?></small><form method="post" data-confirm="Silinsin mi?"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $g['id'] ?>"><button class="btn btn-sm btn-danger">Sil</button></form></div><?php endforeach; ?></div>
<?php require __DIR__.'/_footer.php'; ?>
