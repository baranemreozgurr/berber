<?php require __DIR__.'/includes/functions.php';
if($_SERVER['REQUEST_METHOD']==='POST'){
    $n=trim($_POST['name']??''); $m=trim($_POST['email']??''); $t=trim($_POST['message']??'');
    if(!empty($_POST['website'])) redirect('contact.php');           // honeypot
    if(time()-($_SESSION['last_contact']??0)<30) flash('Lütfen biraz bekleyip tekrar deneyin.','err');
    elseif(mb_strlen($n)<3||!filter_var($m,FILTER_VALIDATE_EMAIL)||mb_strlen($t)<10) flash('Lütfen tüm alanları doğru doldurun.','err');
    else { $_SESSION['last_contact']=time(); $to=setting('admin_email')?:setting('email');
        send_mail($to,'İletişim Formu: '.mb_substr($n,0,60),"Ad: $n\nE-posta: $m\n\n".mb_substr($t,0,3000),$m); flash('Mesajınız iletildi, teşekkür ederiz.'); }
    redirect('contact.php');
}
$pageTitle='İletişim'; $pageDesc='Adres, telefon, WhatsApp ve harita bilgileri.'; include __DIR__.'/includes/header.php';
$map=setting('maps_embed_url')?:'https://www.google.com/maps?q='.urlencode(setting('address')).'&output=embed'; ?>
<div class="page-title"><div class="eyebrow">Bize Ulaşın</div><h1>İletişim</h1></div>
<section class="sec" style="padding-top:30px"><div class="container"><div class="grid g3" style="grid-template-columns:repeat(auto-fit,minmax(300px,1fr))">
<div class="card"><h3>Bilgiler</h3><p>📍 <?= e(setting('address')) ?></p><p>📞 <a href="tel:<?= e(preg_replace('/[^\d+]/','',setting('phone'))) ?>"><?= e(setting('phone')) ?></a></p><p>✉ <?= e(setting('email')) ?></p><p>🕒 <?= e(setting('work_hours_text')) ?></p>
<div class="actions"><?php if(setting('whatsapp')): ?><a class="btn btn-sm" target="_blank" rel="noopener" href="https://wa.me/<?= e(preg_replace('/\D/','',setting('whatsapp'))) ?>">WhatsApp</a><?php endif; ?><?php if(setting('instagram')): ?><a class="btn btn-sm" target="_blank" rel="noopener" href="<?= e(setting('instagram')) ?>">Instagram</a><?php endif; ?><?php if(setting('maps_link')): ?><a class="btn btn-sm" target="_blank" rel="noopener" href="<?= e(setting('maps_link')) ?>">Yol Tarifi</a><?php endif; ?></div></div>
<form class="card" method="post"><h3>Bize Yazın</h3><?= csrf_field() ?><input type="text" name="website" style="display:none" tabindex="-1" autocomplete="off">
<div class="fg"><label>Ad Soyad</label><input name="name" required></div><div class="fg"><label>E-posta</label><input type="email" name="email" required></div><div class="fg"><label>Mesajınız</label><textarea name="message" rows="4" required></textarea></div><button class="btn btn-gold">Gönder</button></form></div>
<br><iframe class="map" loading="lazy" src="<?= e($map) ?>" title="Harita" referrerpolicy="no-referrer-when-downgrade"></iframe></div></section>
<?php include __DIR__.'/includes/footer.php'; ?>
