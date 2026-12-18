<?php
require __DIR__.'/includes/functions.php';
$a=get_appt('token',preg_replace('/[^a-f0-9]/','',$_GET['t']??'')); if(!$a){ http_response_code(404); exit('Randevu bulunamadı.'); }
$adm=is_admin(); $ok=$adm||can_change($a);
if($_SERVER['REQUEST_METHOD']==='POST'){
    $act=$_POST['action']??'';
    if(!$ok){ flash('Bu randevu artık değiştirilemez (süre sınırı geçti veya durum uygun değil).','err'); }
    elseif($act==='cancel'){ set_status($a['id'],'cancelled'); flash('Randevunuz iptal edildi.'); }
    elseif($act==='move'){ try{ move_appt($a,$_POST['appt_date']??'',trim($_POST['appt_time']??'')); flash('Randevunuz güncellendi.'); }catch(RuntimeException $ex){ flash($ex->getMessage(),'err'); } }
    redirect('appointment.php?t='.$a['token']);
}
$pageTitle='Randevu Detayı'; include __DIR__.'/includes/header.php'; ?>
<section class="sec"><div class="container" style="max-width:700px">
<?php if(isset($_GET['new'])): ?><div class="flash ok">✔ Randevunuz oluşturuldu! Bu sayfanın bağlantısını saklayın; iptal/değişiklik için kullanabilirsiniz.</div><?php endif; ?>
<div class="card"><h2>Randevu #<?= (int)$a['id'] ?> <?= badge($a['status']) ?></h2>
<p><b><?= e($a['service_name']) ?></b> · <?= e($a['staff_name']) ?><br><?= e(tr_date($a['appt_date'])) ?> — <b><?= e(substr($a['start_time'],0,5)) ?></b><br>Ücret: <span class="price"><?= money($a['price']) ?></span><?= $a['discount']>0?' <small>(indirim: '.money($a['discount']).')</small>':'' ?></p>
<p class="muted"><?= e($a['customer_name']) ?> · <?= e($a['customer_phone']) ?></p></div>
<?php if($ok): ?><div class="card" style="margin-top:18px"><h3>Tarih / Saat Değiştir</h3>
<form method="post" data-slots data-api="<?= url('api/slots.php') ?>" data-exclude="<?= (int)$a['id'] ?>"><?= csrf_field() ?><input type="hidden" name="action" value="move"><input type="hidden" name="service_id" value="<?= (int)$a['service_id'] ?>"><input type="hidden" name="staff_id" value="<?= (int)$a['staff_id'] ?>">
<div class="fg"><label>Yeni Tarih</label><input type="date" name="appt_date" required min="<?= date('Y-m-d') ?>" max="<?= date('Y-m-d',strtotime('+90 days')) ?>"></div><div class="fg"><label>Yeni Saat</label><div class="slots"></div><input type="hidden" name="appt_time"></div><button class="btn btn-gold">Güncelle</button></form></div>
<form method="post" data-confirm="Randevuyu iptal etmek istediğinize emin misiniz?" style="margin-top:18px"><?= csrf_field() ?><input type="hidden" name="action" value="cancel"><button class="btn btn-danger">Randevuyu İptal Et</button></form>
<?php elseif(in_array($a['status'],['pending','confirmed'])): ?><p class="muted"><br>Randevuya <?= (int)setting('cancel_hours',2) ?> saatten az kaldığı için online değişiklik yapılamaz. Lütfen bizi arayın: <?= e(setting('phone')) ?></p><?php endif; ?>
</div></section>
<?php include __DIR__.'/includes/footer.php'; ?>
