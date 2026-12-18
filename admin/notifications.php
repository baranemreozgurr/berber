<?php require __DIR__.'/_header.php';
$fields=['email_enabled'=>['Müşteriye e-posta gönder','check'],'mail_from'=>['Gönderen e-posta','text','Alan adınıza ait bir adres (örn: info@siteniz.com) teslim oranını artırır.'],'admin_email'=>['Yönetici bildirim e-postası','text'],'notify_admin'=>['Yeni randevuda yöneticiye e-posta','check'],
'sms_enabled'=>['SMS gönderimini aç','check'],'sms_url'=>['SMS API Adresi','text','SMS sağlayıcınızın adresi. {phone} ve {message} yer tutucularını kullanın.'],'sms_post_body'=>['SMS POST gövdesi (opsiyonel)','textarea','Doluysa POST ile gönderilir; {phone} ve {message} kullanılabilir.'],
'msg_created'=>['Randevu alındı mesajı','textarea','Yer tutucular: {ad} {tarih} {saat} {hizmet} {berber} {isletme} {link}'],'msg_confirmed'=>['Randevu onaylandı mesajı','textarea'],'msg_cancelled'=>['Randevu iptal mesajı','textarea'],'msg_rescheduled'=>['Randevu değişti mesajı','textarea'],'msg_reminder'=>['Hatırlatma mesajı (cron)','textarea']];
if($_SERVER['REQUEST_METHOD']==='POST'){ fields_save($fields); flash('Bildirim ayarları kaydedildi.'); redirect('admin/notifications.php'); }
$log=$pdo->query("SELECT * FROM notification_log ORDER BY id DESC LIMIT 40")->fetchAll(); ?>
<h1>SMS & E-posta Bildirimleri</h1><form class="panel" method="post"><?= csrf_field() ?><?php fields_render($fields); ?><button class="btn btn-gold">Kaydet</button></form>
<div class="panel table-wrap"><h3>Son Gönderimler</h3><table><tr><th>Zaman</th><th>Kanal</th><th>Alıcı</th><th>Durum</th></tr><?php foreach($log as $l): ?><tr><td><?= e($l['created_at']) ?></td><td><?= e($l['channel']) ?></td><td><?= e($l['recipient']) ?></td><td><?= e($l['status']) ?></td></tr><?php endforeach; ?></table></div>
<?php require __DIR__.'/_footer.php'; ?>
