<?php
require __DIR__.'/includes/functions.php';
$services=$pdo->query("SELECT * FROM services WHERE active=1 ORDER BY sort,name")->fetchAll();
$staff=$pdo->query("SELECT * FROM staff WHERE active=1 ORDER BY sort,id")->fetchAll();
$u=user(); $err=null;
$in=['service_id'=>(int)($_GET['service']??0),'staff_id'=>(int)($_GET['staff']??0),'appt_date'=>'','name'=>$u['name']??'','phone'=>$u['phone']??'','email'=>$u['email']??'','code'=>'','note'=>''];
if($_SERVER['REQUEST_METHOD']==='POST'){
    foreach($in as $k=>$_) if(isset($_POST[$k])) $in[$k]=trim($_POST[$k]);
    $in['service_id']=(int)$in['service_id']; $in['staff_id']=(int)$in['staff_id'];
    try{
        [$id,$token]=book($in['staff_id'],$in['service_id'],$in['appt_date'],trim($_POST['appt_time']??''),$in,$u['id']??null,$in['code'],$in['note'],(int)($_POST['slot_staff']??0));
        redirect('appointment.php?t='.$token.'&new=1');
    }catch(RuntimeException $ex){ $err=$ex->getMessage(); }
}
$pageTitle='Online Randevu'; $pageDesc='Hizmet, berber, tarih ve saat seçerek saniyeler içinde online randevu alın.'; include __DIR__.'/includes/header.php'; ?>
<div class="page-title"><div class="eyebrow">Kolay & Hızlı</div><h1>Online Randevu</h1><?php if(!$u): ?><p class="muted">Misafir olarak devam edebilir veya <a href="<?= url('login.php') ?>">giriş yapabilirsiniz</a>.</p><?php endif; ?></div>
<section class="sec" style="padding-top:20px"><div class="container" style="max-width:820px">
<?php if($err): ?><div class="flash err"><?= e($err) ?></div><?php endif; ?>
<form class="card" method="post" data-slots data-api="<?= url('api/slots.php') ?>"><?= csrf_field() ?>
<div class="row"><div class="fg"><label>1. Hizmet</label><select name="service_id" required><option value="">Seçiniz</option>
<?php foreach($services as $s): ?><option value="<?= $s['id'] ?>" <?= $in['service_id']==$s['id']?'selected':'' ?>><?= e($s['name']) ?> — <?= money($s['price']) ?> (<?= (int)$s['duration'] ?> dk)</option><?php endforeach; ?></select></div>
<div class="fg"><label>2. Berber</label><select name="staff_id"><option value="0">Fark etmez (ilk müsait)</option>
<?php foreach($staff as $p): ?><option value="<?= $p['id'] ?>" <?= $in['staff_id']==$p['id']?'selected':'' ?>><?= e($p['name']) ?></option><?php endforeach; ?></select></div></div>
<div class="fg"><label>3. Tarih</label><input type="date" name="appt_date" required min="<?= date('Y-m-d') ?>" max="<?= date('Y-m-d',strtotime('+90 days')) ?>" value="<?= e($in['appt_date']) ?>"></div>
<div class="fg"><label>4. Saat</label><div class="slots"></div><input type="hidden" name="appt_time"><input type="hidden" name="slot_staff"></div>
<hr style="border:0;border-top:1px solid var(--line);margin:22px 0">
<div class="row"><div class="fg"><label>Ad Soyad</label><input name="name" required value="<?= e($in['name']) ?>"></div><div class="fg"><label>Telefon</label><input name="phone" type="tel" required placeholder="05xx xxx xx xx" value="<?= e($in['phone']) ?>"></div></div>
<div class="row"><div class="fg"><label>E-posta (bilgilendirme için)</label><input name="email" type="email" value="<?= e($in['email']) ?>"></div><div class="fg"><label>Kampanya Kodu (varsa)</label><input name="code" value="<?= e($in['code']) ?>"></div></div>
<div class="fg"><label>Notunuz</label><textarea name="note" rows="2" maxlength="500"><?= e($in['note']) ?></textarea></div>
<button class="btn btn-gold">Randevuyu Onayla</button></form></div></section>
<?php include __DIR__.'/includes/footer.php'; ?>
