<?php require __DIR__.'/_header.php';
if($_SERVER['REQUEST_METHOD']==='POST'){
    $id=(int)($_POST['id']??0); $act=$_POST['action']??'';
    if($act==='save'){
        $n=trim($_POST['name']); $t=trim($_POST['title']); $b=trim($_POST['bio']); $a=isset($_POST['active'])?1:0; $so=(int)$_POST['sort']; $ph=upload_image('photo');
        if($n==='') { flash('Ad gerekli.','err'); redirect('admin/staff.php'); }
        if($id){ $pdo->prepare("UPDATE staff SET name=?,title=?,bio=?,active=?,sort=? WHERE id=?")->execute([$n,$t,$b,$a,$so,$id]);
            if($ph){ $o=$pdo->prepare("SELECT photo FROM staff WHERE id=?"); $o->execute([$id]); del_file($o->fetchColumn()); $pdo->prepare("UPDATE staff SET photo=? WHERE id=?")->execute([$ph,$id]); } }
        else{ $pdo->prepare("INSERT INTO staff(name,title,bio,photo,active,sort) VALUES(?,?,?,?,?,?)")->execute([$n,$t,$b,$ph,$a,$so]); $id=(int)$pdo->lastInsertId();
            for($d=0;$d<7;$d++) $pdo->prepare("INSERT INTO staff_hours(staff_id,weekday,start_time,end_time,is_off) VALUES(?,?,?,?,?)")->execute([$id,$d,'09:30','20:00',$d==6?1:0]); }
        flash('Çalışan kaydedildi.'); redirect('admin/staff.php?edit='.$id);
    }
    if($act==='hours'){
        for($d=0;$d<7;$d++){ $s=preg_match('/^\d{2}:\d{2}$/',$_POST["s$d"]??'')?$_POST["s$d"]:'09:00'; $en=preg_match('/^\d{2}:\d{2}$/',$_POST["e$d"]??'')?$_POST["e$d"]:'18:00';
            $pdo->prepare("INSERT INTO staff_hours(staff_id,weekday,start_time,end_time,is_off) VALUES(?,?,?,?,?) ON DUPLICATE KEY UPDATE start_time=VALUES(start_time),end_time=VALUES(end_time),is_off=VALUES(is_off)")->execute([$id,$d,$s,$en,isset($_POST["off$d"])?1:0]); }
        flash('Çalışma saatleri kaydedildi.'); redirect('admin/staff.php?edit='.$id);
    }
    if($act==='leave'){
        $f=$_POST['from']??''; $t=$_POST['to']?:$f; $ok=preg_match('/^\d{4}-\d{2}-\d{2}$/',$f)&&preg_match('/^\d{4}-\d{2}-\d{2}$/',$t)&&$t>=$f;
        if($ok){ for($c=strtotime($f),$i=0;$c<=strtotime($t)&&$i<60;$c=strtotime('+1 day',$c),$i++) $pdo->prepare("INSERT IGNORE INTO staff_leaves(staff_id,leave_date,note) VALUES(?,?,?)")->execute([$id,date('Y-m-d',$c),mb_substr(trim($_POST['note']),0,190)]); flash('İzin günleri eklendi.'); } else flash('Tarih aralığı geçersiz.','err');
        redirect('admin/staff.php?edit='.$id);
    }
    if($act==='delleave'){ $pdo->prepare("DELETE FROM staff_leaves WHERE id=? AND staff_id=?")->execute([(int)$_POST['leave_id'],$id]); redirect('admin/staff.php?edit='.$id); }
    if($act==='delete'){
        try{ $o=$pdo->prepare("SELECT photo FROM staff WHERE id=?"); $o->execute([$id]); $ph=$o->fetchColumn(); $pdo->prepare("DELETE FROM staff WHERE id=?")->execute([$id]); del_file($ph); flash('Çalışan silindi.'); }
        catch(PDOException $ex){ $pdo->prepare("UPDATE staff SET active=0 WHERE id=?")->execute([$id]); flash('Randevu geçmişi olduğu için silinemedi; pasif yapıldı.','err'); }
        redirect('admin/staff.php');
    }
}
$list=$pdo->query("SELECT * FROM staff ORDER BY sort,id")->fetchAll(); $e=null;
if(isset($_GET['edit'])) foreach($list as $x) if($x['id']==(int)$_GET['edit']) $e=$x;
if(isset($_GET['new'])) $e=['id'=>0,'name'=>'','title'=>'','bio'=>'','photo'=>'','active'=>1,'sort'=>0]; ?>
<h1>Çalışanlar</h1>
<?php if($e): $hours=[]; $leaves=[]; if($e['id']){ $s=$pdo->prepare("SELECT * FROM staff_hours WHERE staff_id=?"); $s->execute([$e['id']]); foreach($s->fetchAll() as $h) $hours[$h['weekday']]=$h; $s=$pdo->prepare("SELECT * FROM staff_leaves WHERE staff_id=? AND leave_date>=CURDATE() ORDER BY leave_date"); $s->execute([$e['id']]); $leaves=$s->fetchAll(); } ?>
<form class="panel" method="post" enctype="multipart/form-data"><h3><?= $e['id']?'Çalışanı Düzenle':'Yeni Çalışan' ?></h3><?= csrf_field() ?><input type="hidden" name="action" value="save"><input type="hidden" name="id" value="<?= $e['id'] ?>">
<div class="row"><div class="fg"><label>Ad Soyad</label><input name="name" required value="<?= e($e['name']) ?>"></div><div class="fg"><label>Ünvan</label><input name="title" value="<?= e($e['title']) ?>"></div><div class="fg"><label>Sıra</label><input type="number" name="sort" value="<?= (int)$e['sort'] ?>"></div></div>
<div class="fg"><label>Hakkında</label><textarea name="bio" rows="2"><?= e($e['bio']) ?></textarea></div><div class="fg"><label>Fotoğraf</label><?php if($e['photo']) echo '<img class="thumb" src="'.e(url($e['photo'])).'" alt=""><br>'; ?><input type="file" name="photo" accept="image/jpeg,image/png,image/webp"></div>
<label class="chk"><input type="checkbox" name="active" <?= $e['active']?'checked':'' ?>> Aktif (randevu alabilir)</label><br><button class="btn btn-gold btn-sm">Kaydet</button> <a class="btn btn-sm" href="staff.php">Kapat</a></form>
<?php if($e['id']): ?><form class="panel" method="post"><h3>Haftalık Çalışma Saatleri</h3><?= csrf_field() ?><input type="hidden" name="action" value="hours"><input type="hidden" name="id" value="<?= $e['id'] ?>"><div class="table-wrap"><table><tr><th>Gün</th><th>Başlangıç</th><th>Bitiş</th><th>İzinli</th></tr>
<?php foreach(DAYS as $d=>$dn): $h=$hours[$d]??['start_time'=>'09:30','end_time'=>'20:00','is_off'=>0]; ?><tr><td><?= $dn ?></td><td><input type="time" name="s<?= $d ?>" value="<?= e(substr($h['start_time'],0,5)) ?>"></td><td><input type="time" name="e<?= $d ?>" value="<?= e(substr($h['end_time'],0,5)) ?>"></td><td><input type="checkbox" name="off<?= $d ?>" <?= $h['is_off']?'checked':'' ?>></td></tr><?php endforeach; ?></table></div><br><button class="btn btn-gold btn-sm">Saatleri Kaydet</button></form>
<div class="panel"><h3>İzin Günleri</h3><form method="post" class="row"><?= csrf_field() ?><input type="hidden" name="action" value="leave"><input type="hidden" name="id" value="<?= $e['id'] ?>"><div class="fg"><label>Başlangıç</label><input type="date" name="from" required></div><div class="fg"><label>Bitiş (opsiyonel)</label><input type="date" name="to"></div><div class="fg"><label>Not</label><input name="note"></div><div class="fg"><label>&nbsp;</label><button class="btn btn-sm">İzin Ekle</button></div></form>
<?php foreach($leaves as $l): ?><form method="post" class="actions" style="margin-top:6px"><?= csrf_field() ?><input type="hidden" name="action" value="delleave"><input type="hidden" name="id" value="<?= $e['id'] ?>"><input type="hidden" name="leave_id" value="<?= $l['id'] ?>"><?= e(tr_date($l['leave_date'])) ?> <small><?= e($l['note']) ?></small> <button class="btn btn-sm btn-danger">Kaldır</button></form><?php endforeach; ?></div><?php endif; endif; ?>
<div class="panel"><a class="btn btn-gold btn-sm" href="?new=1">+ Yeni Çalışan</a><br><br><div class="table-wrap"><table><tr><th>Ad</th><th>Ünvan</th><th>Durum</th><th></th></tr><?php foreach($list as $s): ?><tr><td><?= e($s['name']) ?></td><td><?= e($s['title']) ?></td><td><?= $s['active']?'Aktif':'Pasif' ?></td><td class="actions"><a class="btn btn-sm" href="?edit=<?= $s['id'] ?>">Düzenle / Saatler</a><form method="post" class="inline" data-confirm="Çalışan silinsin mi?"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= $s['id'] ?>"><button class="btn btn-sm btn-danger">Sil</button></form></td></tr><?php endforeach; ?></table></div></div>
<?php require __DIR__.'/_footer.php'; ?>
