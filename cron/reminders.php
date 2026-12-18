<?php
// cPanel > Cron Jobs (her saat başı):  0 * * * * /usr/local/bin/php /home/KULLANICI/public_html/cron/reminders.php
if (PHP_SAPI !== 'cli') { http_response_code(403); exit; }
require __DIR__.'/../includes/functions.php';
$s = $pdo->prepare("SELECT id FROM appointments WHERE status IN ('pending','confirmed') AND reminded=0 AND TIMESTAMP(appt_date,start_time) BETWEEN NOW() AND DATE_ADD(NOW(), INTERVAL 24 HOUR)");
$s->execute();
foreach ($s->fetchAll(PDO::FETCH_COLUMN) as $id) { notify_appt($id, 'reminder'); $pdo->prepare("UPDATE appointments SET reminded=1 WHERE id=?")->execute([$id]); }
echo "Tamam\n";
