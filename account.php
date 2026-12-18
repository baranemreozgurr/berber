<?php
require __DIR__.'/includes/functions.php'; require_login(); $u=user();
if($_SERVER['REQUEST_METHOD']==='POST'){
    $act=$_POST['action']??'';
    if($act==='profile'){
        $n=trim($_POST['name']??''); $ph=norm_phone($_POST['phone']??''); $em=trim($_POST['email']??'');
        $s=$pdo->prepare("SELECT 1 FROM users WHERE email=? AND id<>?"); $s->execute([$em,$u['id']]);
        if(mb_strlen($n)<3||strlen($ph)<12||!filter_var($em,FILTER_VALIDATE_EMAIL)) flash('Bilgileri kontrol ediniz.','err');
        elseif($s->fetch()) flash('Bu e-posta başka bir hesapta kayıtlı.','err');
        else{
            $np=$_POST['new_password']??'';
            if($np!==''){ if(!password_verify($_POST['old_password']??'',$u['password_hash'])||strlen($np)<8){ flash('Mevcut şifre hatalı veya yeni şifre 8 karakterden kısa.','err'); redirect('account.php?tab=profile'); }
                $pdo->prepare("UPDATE users SET password_hash=? WHERE id=?")->execute([password_hash($np,PASSWORD_DEFAULT),$u['id']]); }
            $pdo->prepare("UPDATE users SET name=?,phone=?,email=? WHERE id=?")->execute([$n,$ph,$em,$u['id']]); flash('Profiliniz güncellendi.');
        }
        redirect('account.php?tab=profile');
    }
    if($act==='review'){
        $a=get_appt('id',(int)($_POST['appointment_id']??0)); $r=(int)($_POST['rating']??0);
        $x=$pdo->prepare("SELECT 1 FROM reviews WHERE appointment_id=?"); if($a)$x->execute([$a['id']]);
        if(!$a||$a['user_id']!=$u['id']||$a['status']!=='completed'||$r<1||$r>5||$x->fetch()) flash('Yorum eklenemedi.','err');
        else{ $pdo->prepare("INSERT INTO reviews(appointment_id,user_id,staff_id,rating,comment,approved) VALUES(?,?,?,?,?,?)")->execute([$a['id'],$u['id'],$a['staff_id'],$r,mb_substr(trim($_POST['comment']??''),0,1000),setting('review_auto_approve')==='1'?1:0]); flash('Değerlendirmeniz için teşekkürler!'); }
        redirect('account.php?tab=past');
    }
}
$tab=in_array($_GET['tab']??'',['past','profile'])?$_GET['tab']:'upcoming';
$q="SELECT a.*,s.name service_name,st.name staff_name,(SELECT 1 FROM reviews r WHERE r.appointment_id=a.id) reviewed FROM appointments a JOIN services s ON s.id=a.service_id JOIN staff st ON st.id=a.staff_id WHERE a.user_id=? AND ";
$q.= $tab==='past' ? "(a.appt_date<CURDATE() OR a.status IN ('completed','cancelled','noshow')) ORDER BY a.appt_date DESC,a.start_time DESC" : "a.appt_date>=CURDATE() AND a.status IN ('pending','confirmed') ORDER BY a.appt_date,a.start_time";
$list=[]; if($tab!=='profile'){ $s=$pdo->prepare($q); $s->execute([$u['id']]); $list=$s->fetchAll(); }
$pageTitle='Hesabım'; include __DIR__.'/includes/header.php'; ?>
<section class="sec" style="padding-top:40px"><div class="container" style="max-width:900px"><h1>Merhaba, <?= e(mb_strstr($u['name'],' ',true)?:$u['name']) ?></h1>
<div class="tabs"><a class="<?= $tab==='upcoming'?'on':'' ?>" href="?tab=upcoming">Gelecek Randevular</a><a class="<?= $tab==='past'?'on':'' ?>" href="?tab=past">Geçmiş Randevular</a><a class="<?= $tab==='profile'?'on':'' ?>" href="?tab=profile">Profilim</a><a href="<?= url('booking.php') ?>">+ Yeni Randevu</a><a href="<?= url('logout.php?t='.csrf()) ?>">Çıkış</a></div>
<?php if($tab==='profile'): ?>
<form class="card" method="post"><?= csrf_field() ?><input type="hidden" name="action" value="profile"><div class="row"><div class="fg"><label>Ad Soyad</label><input name="name" required value="<?= e($u['name']) ?>"></div><div class="fg"><label>Telefon</label><input name="phone" required value="<?= e($u['phone']) ?>"></div></div>
<div class="fg"><label>E-posta</label><input type="email" name="email" required value="<?= e($u['email']) ?>"></div><h3>Şifre Değiştir <small>(boş bırakırsanız değişmez)</small></h3><div class="row"><div class="fg"><label>Mevcut Şifre</label><input type="password" name="old_password"></div><div class="fg"><label>Yeni Şifre</label><input type="password" name="new_password"></div></div><button class="btn btn-gold">Kaydet</button></form>
<?php else: if(!$list) echo '<p class="muted">Kayıt bulunamadı.</p>'; foreach($list as $a): ?>
<div class="card" style="margin-bottom:14px"><div class="actions" style="justify-content:space-between"><div><b><?= e($a['service_name']) ?></b> · <?= e($a['staff_name']) ?><br><span class="muted"><?= e(tr_date($a['appt_date'])) ?> <?= e(substr($a['start_time'],0,5)) ?> · <?= money($a['price']) ?></span></div><div><?= badge($a['status']) ?></div></div>
<?php if(in_array($a['status'],['pending','confirmed'])): ?><p><a class="btn btn-sm" href="<?= url('appointment.php?t='.$a['token']) ?>">İptal / Değiştir</a></p><?php endif; ?>
<?php if($a['status']==='completed'&&!$a['reviewed']): ?><details><summary style="cursor:pointer;color:var(--gold)">Yorum & Puan Ver</summary><form method="post" style="margin-top:12px"><?= csrf_field() ?><input type="hidden" name="action" value="review"><input type="hidden" name="appointment_id" value="<?= (int)$a['id'] ?>">
<div class="fg"><label>Puan</label><select name="rating"><option value="5">★★★★★ Mükemmel</option><option value="4">★★★★ İyi</option><option value="3">★★★ Orta</option><option value="2">★★ Zayıf</option><option value="1">★ Kötü</option></select></div><div class="fg"><textarea name="comment" rows="3" placeholder="Deneyiminizi paylaşın" maxlength="1000"></textarea></div><button class="btn btn-sm btn-gold">Gönder</button></form></details><?php elseif($a['reviewed']): ?><small>✔ Değerlendirdiniz</small><?php endif; ?></div>
<?php endforeach; endif; ?></div></section>
<?php include __DIR__.'/includes/footer.php'; ?>
