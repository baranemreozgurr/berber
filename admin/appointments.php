<?php require __DIR__.'/_header.php';
if($_SERVER['REQUEST_METHOD']==='POST'){
    $act=$_POST['action']??'';
    if($act==='status'&&isset(STATUS[$_POST['status']??''])){ set_status((int)$_POST['id'],$_POST['status']); flash('Durum güncellendi.'); }
    elseif($act==='delete'){ $pdo->prepare("DELETE FROM appointments WHERE id=?")->execute([(int)$_POST['id']]); flash('Randevu silindi.'); }
    elseif($act==='create'){ try{ book((int)$_POST['staff_id'],(int)$_POST['service_id'],$_POST['appt_date']??'',trim($_POST['appt_time']??''),$_POST,null,trim($_POST['code']??''),trim($_POST['note']??''),(int)($_POST['slot_staff']??0),'confirmed'); flash('Randevu oluşturuldu.'); }catch(RuntimeException $ex){ flash($ex->getMessage(),'err'); } }
    redirect($_SERVER['REQUEST_URI']);
}
$f=['from'=>$_GET['from']??date('Y-m-d'),'to'=>$_GET['to']??date('Y-m-d',strtotime('+30 days')),'status'=>$_GET['status']??'','staff'=>(int)($_GET['staff']??0),'q'=>trim($_GET['q']??'')];
$w="a.appt_date BETWEEN ? AND ?"; $p=[$f['from'],$f['to']];
if(isset(STATUS[$f['status']])){ $w.=" AND a.status=?"; $p[]=$f['status']; } if($f['staff']){ $w.=" AND a.staff_id=?"; $p[]=$f['staff']; }
if($f['q']!==''){ $w.=" AND (a.customer_name LIKE ? OR a.customer_phone LIKE ?)"; $p[]="%{$f['q']}%"; $p[]="%{$f['q']}%"; }
$s=$pdo->prepare("SELECT a.*,s.name sn,st.name stn FROM appointments a JOIN services s ON s.id=a.service_id JOIN staff st ON st.id=a.staff_id WHERE $w ORDER BY a.appt_date,a.start_time LIMIT 500"); $s->execute($p); $list=$s->fetchAll();
$staff=$pdo->query("SELECT * FROM staff ORDER BY sort,id")->fetchAll(); $services=$pdo->query("SELECT * FROM services WHERE active=1 ORDER BY sort")->fetchAll(); ?>
<h1>Randevular</h1>
<details class="panel"><summary style="cursor:pointer;color:var(--gold)">+ Yeni Randevu Ekle (telefon / yüz yüze)</summary><form method="post" data-slots data-api="<?= url('api/slots.php') ?>" style="margin-top:14px"><?= csrf_field() ?><input type="hidden" name="action" value="create"><input type="hidden" name="slot_staff">
<div class="row"><div class="fg"><label>Hizmet</label><select name="service_id" required><option value="">Seçiniz</option><?php foreach($services as $x): ?><option value="<?= $x['id'] ?>"><?= e($x['name']) ?> (<?= (int)$x['duration'] ?> dk)</option><?php endforeach; ?></select></div>
<div class="fg"><label>Berber</label><select name="staff_id"><option value="0">Fark etmez</option><?php foreach($staff as $x) if($x['active']): ?><option value="<?= $x['id'] ?>"><?= e($x['name']) ?></option><?php endif; ?></select></div><div class="fg"><label>Tarih</label><input type="date" name="appt_date" required min="<?= date('Y-m-d') ?>"></div></div>
<div class="fg"><label>Saat</label><div class="slots"></div><input type="hidden" name="appt_time"></div>
<div class="row"><div class="fg"><label>Ad Soyad</label><input name="name" required></div><div class="fg"><label>Telefon</label><input name="phone" required></div><div class="fg"><label>E-posta</label><input name="email" type="email"></div><div class="fg"><label>Kampanya Kodu</label><input name="code"></div></div><button class="btn btn-gold btn-sm">Oluştur</button></form></details>
<form class="panel row" method="get"><div class="fg"><label>Başlangıç</label><input type="date" name="from" value="<?= e($f['from']) ?>"></div><div class="fg"><label>Bitiş</label><input type="date" name="to" value="<?= e($f['to']) ?>"></div>
<div class="fg"><label>Durum</label><select name="status"><option value="">Tümü</option><?php foreach(STATUS as $k=>$l): ?><option value="<?= $k ?>" <?= $f['status']===$k?'selected':'' ?>><?= $l ?></option><?php endforeach; ?></select></div>
<div class="fg"><label>Berber</label><select name="staff"><option value="0">Tümü</option><?php foreach($staff as $x): ?><option value="<?= $x['id'] ?>" <?= $f['staff']==$x['id']?'selected':'' ?>><?= e($x['name']) ?></option><?php endforeach; ?></select></div>
<div class="fg"><label>Ara</label><input name="q" placeholder="Ad / telefon" value="<?= e($f['q']) ?>"></div><div class="fg"><label>&nbsp;</label><button class="btn btn-sm">Filtrele</button></div></form>
<div class="panel table-wrap"><table><tr><th>Tarih</th><th>Müşteri</th><th>Hizmet / Berber</th><th>Ücret</th><th>Durum</th><th></th></tr>
<?php foreach($list as $a): ?><tr><td><?= date('d.m.Y',strtotime($a['appt_date'])) ?><br><b><?= e(substr($a['start_time'],0,5)) ?></b></td><td><?= e($a['customer_name']) ?><br><small><?= e($a['customer_phone']) ?></small></td><td><?= e($a['sn']) ?><br><small><?= e($a['stn']) ?></small></td><td><?= money($a['price']) ?></td>
<td><form method="post" class="actions"><?= csrf_field() ?><input type="hidden" name="action" value="status"><input type="hidden" name="id" value="<?= $a['id'] ?>"><select name="status" onchange="this.form.submit()" style="width:auto"><?php foreach(STATUS as $k=>$l): ?><option value="<?= $k ?>" <?= $a['status']===$k?'selected':'' ?>><?= $l ?></option><?php endforeach; ?></select></form></td>
<td class="actions"><a class="btn btn-sm" href="<?= url('appointment.php?t='.$a['token']) ?>">Düzenle</a><form method="post" class="inline" data-confirm="Silinsin mi?"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= $a['id'] ?>"><button class="btn btn-sm btn-danger">Sil</button></form></td></tr>
<?php endforeach; if(!$list) echo '<tr><td colspan="6" class="muted">Kayıt yok.</td></tr>'; ?></table></div>
<?php require __DIR__.'/_footer.php'; ?>
