<?php
require_once __DIR__.'/config.php';
date_default_timezone_set(SITE_TIMEZONE);
if (session_status() === PHP_SESSION_NONE && PHP_SAPI !== 'cli') {
    session_set_cookie_params(['httponly'=>true,'samesite'=>'Lax','secure'=>!empty($_SERVER['HTTPS'])]);
    session_start();
}
try {
    $pdo = new PDO('mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset=utf8mb4', DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC, PDO::ATTR_EMULATE_PREPARES=>false]);
} catch (PDOException $ex) { http_response_code(500); exit('Veritabanı bağlantı hatası. includes/config.php dosyasını kontrol edin.'); }
if (PHP_SAPI !== 'cli') { header('X-Frame-Options: SAMEORIGIN'); header('X-Content-Type-Options: nosniff'); header('Referrer-Policy: strict-origin-when-cross-origin'); }

/* ---------- Genel yardımcılar ---------- */
function e($s){ return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function url($p=''){ return BASE_URL.'/'.ltrim($p,'/'); }
function abs_url($p=''){ $b = SITE_URL ?: ((!empty($_SERVER['HTTPS'])?'https':'http').'://'.($_SERVER['HTTP_HOST']??'localhost')); return $b.url($p); }
function redirect($p){ if(!preg_match('#^(https?:)?/#',$p)) $p=url($p); header('Location: '.$p); exit; }
function csrf(){ if(empty($_SESSION['csrf'])) $_SESSION['csrf']=bin2hex(random_bytes(32)); return $_SESSION['csrf']; }
function csrf_field(){ return '<input type="hidden" name="_csrf" value="'.csrf().'">'; }
function flash($m,$t='ok'){ $_SESSION['flash'][]=[$t,$m]; }
function show_flash(){ foreach($_SESSION['flash']??[] as $f) echo '<div class="flash '.e($f[0]).'">'.e($f[1]).'</div>'; unset($_SESSION['flash']); }
function money($n){ return number_format((float)$n,2,',','.').' ₺'; }
function stars($n){ $n=(int)round($n); return str_repeat('★',$n).str_repeat('☆',5-$n); }
function norm_phone($p){ $d=preg_replace('/\D/','',(string)$p); if(strlen($d)===11&&$d[0]==='0')$d='9'.$d; elseif(strlen($d)===10)$d='90'.$d; return $d; }
function tr_date($d){ $m=['','Ocak','Şubat','Mart','Nisan','Mayıs','Haziran','Temmuz','Ağustos','Eylül','Ekim','Kasım','Aralık']; $g=['','Pazartesi','Salı','Çarşamba','Perşembe','Cuma','Cumartesi','Pazar']; $t=strtotime($d); return date('j',$t).' '.$m[(int)date('n',$t)].' '.date('Y',$t).' '.$g[(int)date('N',$t)]; }
const DAYS = ['Pazartesi','Salı','Çarşamba','Perşembe','Cuma','Cumartesi','Pazar'];
const STATUS = ['pending'=>'Onay Bekliyor','confirmed'=>'Onaylandı','completed'=>'Tamamlandı','cancelled'=>'İptal','noshow'=>'Gelmedi'];
function badge($s){ return '<span class="badge b-'.e($s).'">'.e(STATUS[$s]??$s).'</span>'; }

function setting($k,$d=''){ static $c=null; global $pdo; if($c===null) $c=$pdo->query("SELECT k,v FROM settings")->fetchAll(PDO::FETCH_KEY_PAIR); return $c[$k]??$d; }
function set_setting($k,$v){ global $pdo; $pdo->prepare("INSERT INTO settings(k,v) VALUES(?,?) ON DUPLICATE KEY UPDATE v=VALUES(v)")->execute([$k,$v]); }

/* ---------- Oturum / yetki ---------- */
function user(){ static $u=false; global $pdo; if($u===false){ $u=null; if(!empty($_SESSION['uid'])){ $s=$pdo->prepare("SELECT * FROM users WHERE id=?"); $s->execute([$_SESSION['uid']]); $u=$s->fetch()?:null; if(!$u) unset($_SESSION['uid']); } } return $u; }
function is_admin(){ $u=user(); return $u && $u['role']==='admin'; }
function require_login(){ if(!user()){ $_SESSION['after']=$_SERVER['REQUEST_URI']; redirect('login.php'); } }
function require_admin(){ if(!is_admin()) redirect('login.php'); }
function login_user($id){ session_regenerate_id(true); $_SESSION['uid']=$id; }

/* ---------- CSRF: tüm POST istekleri otomatik doğrulanır ---------- */
if (PHP_SAPI !== 'cli' && $_SERVER['REQUEST_METHOD']==='POST' && (empty($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], (string)($_POST['_csrf']??'')))) {
    http_response_code(419); exit('Güvenlik doğrulaması başarısız. Sayfayı yenileyip tekrar deneyin.');
}

/* ---------- Dosya yükleme ---------- */
function upload_image($field){
    if(empty($_FILES[$field])||$_FILES[$field]['error']!==UPLOAD_ERR_OK||$_FILES[$field]['size']>5*1024*1024) return null;
    $mime=(new finfo(FILEINFO_MIME_TYPE))->file($_FILES[$field]['tmp_name']);
    $ext=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'][$mime]??null; if(!$ext) return null;
    $name=bin2hex(random_bytes(10)).'.'.$ext;
    return move_uploaded_file($_FILES[$field]['tmp_name'], dirname(__DIR__).'/uploads/'.$name) ? 'uploads/'.$name : null;
}
function del_file($p){ if($p && preg_match('#^uploads/[a-f0-9]+\.(jpg|png|webp)$#',$p)) @unlink(dirname(__DIR__).'/'.$p); }

/* ---------- Müsaitlik hesaplama ---------- */
function t2m($t){ [$h,$m]=explode(':',$t); return $h*60+$m; }
function m2t($m){ return sprintf('%02d:%02d',intdiv($m,60),$m%60); }
function staff_day($sid,$date){
    global $pdo;
    $s=$pdo->prepare("SELECT 1 FROM staff_leaves WHERE staff_id=? AND leave_date=?"); $s->execute([$sid,$date]); if($s->fetch()) return null;
    $s=$pdo->prepare("SELECT start_time,end_time,is_off FROM staff_hours WHERE staff_id=? AND weekday=?"); $s->execute([$sid,(int)date('N',strtotime($date))-1]); $h=$s->fetch();
    return (!$h||$h['is_off']) ? null : [substr($h['start_time'],0,5),substr($h['end_time'],0,5)];
}
function available_slots($sid,$svcId,$date,$exclude=0){
    global $pdo;
    $s=$pdo->prepare("SELECT duration FROM services WHERE id=? AND active=1"); $s->execute([$svcId]); $dur=(int)$s->fetchColumn(); if(!$dur) return [];
    $day=staff_day($sid,$date); if(!$day) return [];
    $s=$pdo->prepare("SELECT start_time,end_time FROM appointments WHERE staff_id=? AND appt_date=? AND status IN ('pending','confirmed','completed') AND id<>?");
    $s->execute([$sid,$date,$exclude]); $busy=[]; foreach($s->fetchAll() as $r) $busy[]=[t2m($r['start_time']),t2m($r['end_time'])];
    $step=max(5,(int)setting('slot_interval',30)); $limit=time()+(int)setting('min_notice_hours',1)*3600; $out=[];
    for($t=t2m($day[0]); $t+$dur<=t2m($day[1]); $t+=$step){
        if(strtotime($date.' '.m2t($t))<$limit) continue;
        $ok=true; foreach($busy as $b){ if($t<$b[1] && $t+$dur>$b[0]){ $ok=false; break; } }
        if($ok) $out[]=m2t($t);
    }
    return $out;
}
function available_slots_any($svcId,$date){ // [saat => ilk müsait berber]
    global $pdo; $map=[];
    foreach($pdo->query("SELECT id FROM staff WHERE active=1 ORDER BY sort,id")->fetchAll(PDO::FETCH_COLUMN) as $sid)
        foreach(available_slots($sid,$svcId,$date) as $t) if(!isset($map[$t])) $map[$t]=$sid;
    ksort($map); return $map;
}

/* ---------- Kampanya ---------- */
function find_campaign($code,$price){
    global $pdo; $today=date('Y-m-d');
    $s=$pdo->prepare("SELECT * FROM campaigns WHERE active=1 AND (start_date IS NULL OR start_date<=?) AND (end_date IS NULL OR end_date>=?) AND (code IS NULL OR code='' OR code=?)");
    $s->execute([$today,$today,$code]); $best=null; $bd=0;
    foreach($s->fetchAll() as $c){ $d=$c['discount_type']==='percent' ? $price*$c['discount_value']/100 : min($price,$c['discount_value']); if($d>$bd){$bd=$d;$best=$c;} }
    return [$best,round($bd,2)];
}

/* ---------- Randevu işlemleri ---------- */
function book($staffId,$svcId,$date,$time,$c,$userId=null,$code='',$note='',$prefStaff=0,$status=null){
    global $pdo;
    $name=trim($c['name']??''); $phone=norm_phone($c['phone']??''); $email=trim($c['email']??'');
    if(mb_strlen($name)<3) throw new RuntimeException('Lütfen ad soyad giriniz.');
    if(strlen($phone)<12) throw new RuntimeException('Lütfen geçerli bir telefon numarası giriniz.');
    if($email!=='' && !filter_var($email,FILTER_VALIDATE_EMAIL)) throw new RuntimeException('E-posta adresi geçersiz.');
    if(!preg_match('/^\d{4}-\d{2}-\d{2}$/',$date)||!preg_match('/^\d{2}:\d{2}$/',$time)||$date<date('Y-m-d')||$date>date('Y-m-d',strtotime('+90 days'))) throw new RuntimeException('Geçerli bir tarih ve saat seçiniz.');
    $s=$pdo->prepare("SELECT * FROM services WHERE id=? AND active=1"); $s->execute([$svcId]); $sv=$s->fetch();
    if(!$sv) throw new RuntimeException('Lütfen bir hizmet seçiniz.');
    if($code!==''){ $q=$pdo->prepare("SELECT COUNT(*) FROM campaigns WHERE active=1 AND code=? AND (start_date IS NULL OR start_date<=CURDATE()) AND (end_date IS NULL OR end_date>=CURDATE())"); $q->execute([$code]); if(!$q->fetchColumn()) throw new RuntimeException('Kampanya kodu geçersiz veya süresi dolmuş.'); }
    $price=(float)$sv['price']; [$camp,$disc]=find_campaign($code,$price);
    $end=date('H:i',strtotime("$date $time +{$sv['duration']} minutes"));
    $cands=$staffId ? [$staffId] : $pdo->query("SELECT id FROM staff WHERE active=1 ORDER BY id=".(int)$prefStaff." DESC, sort, id")->fetchAll(PDO::FETCH_COLUMN);
    $status=$status ?: (setting('auto_confirm')==='1'?'confirmed':'pending'); $token=bin2hex(random_bytes(16));
    foreach($cands as $sid){
        $pdo->beginTransaction();
        try{
            $l=$pdo->prepare("SELECT id FROM staff WHERE id=? AND active=1 FOR UPDATE"); $l->execute([$sid]);
            if(!$l->fetch() || !in_array($time,available_slots($sid,$svcId,$date),true)){ $pdo->rollBack(); continue; }
            $pdo->prepare("INSERT INTO appointments(user_id,customer_name,customer_phone,customer_email,staff_id,service_id,campaign_id,appt_date,start_time,end_time,price,discount,status,note,token) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)")
                ->execute([$userId,$name,$phone,$email?:null,$sid,$svcId,$camp['id']??null,$date,$time,$end,$price-$disc,$disc,$status,mb_substr($note,0,500)?:null,$token]);
            $id=(int)$pdo->lastInsertId(); $pdo->commit();
            notify_appt($id,'created'); return [$id,$token];
        }catch(PDOException $ex){ if($pdo->inTransaction()) $pdo->rollBack(); if($ex->getCode()==='23000') continue; throw $ex; }
    }
    throw new RuntimeException('Seçtiğiniz saat artık müsait değil. Lütfen başka bir saat seçiniz.');
}
function get_appt($by,$val){
    global $pdo; $col=$by==='token'?'a.token':'a.id';
    $s=$pdo->prepare("SELECT a.*,s.name service_name,s.duration,st.name staff_name FROM appointments a JOIN services s ON s.id=a.service_id JOIN staff st ON st.id=a.staff_id WHERE $col=?"); $s->execute([$val]); return $s->fetch()?:null;
}
function can_change($a){ return in_array($a['status'],['pending','confirmed'],true) && strtotime($a['appt_date'].' '.$a['start_time'])-time() >= (int)setting('cancel_hours',2)*3600; }
function set_status($id,$status){ global $pdo; $pdo->prepare("UPDATE appointments SET status=? WHERE id=?")->execute([$status,$id]); if(in_array($status,['confirmed','cancelled'],true)) notify_appt($id,$status); }
function move_appt($a,$date,$time){
    global $pdo;
    if(!preg_match('/^\d{4}-\d{2}-\d{2}$/',$date)||!preg_match('/^\d{2}:\d{2}$/',$time)||$date<date('Y-m-d')) throw new RuntimeException('Geçerli bir tarih ve saat seçiniz.');
    $end=date('H:i',strtotime("$date $time +{$a['duration']} minutes"));
    $pdo->beginTransaction();
    try{
        $pdo->prepare("SELECT id FROM staff WHERE id=? FOR UPDATE")->execute([$a['staff_id']]);
        if(!in_array($time,available_slots($a['staff_id'],$a['service_id'],$date,$a['id']),true)){ $pdo->rollBack(); throw new RuntimeException('Seçtiğiniz saat müsait değil.'); }
        $pdo->prepare("UPDATE appointments SET appt_date=?,start_time=?,end_time=?,reminded=0 WHERE id=?")->execute([$date,$time,$end,$a['id']]); $pdo->commit();
    }catch(PDOException $ex){ if($pdo->inTransaction()) $pdo->rollBack(); throw new RuntimeException('Seçtiğiniz saat müsait değil.'); }
    notify_appt($a['id'],'rescheduled');
}

/* ---------- E-posta / SMS bildirimleri ---------- */
function log_notice($ch,$to,$sub,$msg,$st){ global $pdo; $pdo->prepare("INSERT INTO notification_log(channel,recipient,subject,message,status) VALUES(?,?,?,?,?)")->execute([$ch,$to,$sub,$msg,$st]); }
function send_mail($to,$subject,$body,$replyTo=''){
    $host=preg_replace('/^www\./','',parse_url(SITE_URL?:('http://'.($_SERVER['HTTP_HOST']??'localhost')),PHP_URL_HOST)?:'localhost');
    $from=setting('mail_from')?:'noreply@'.$host; $from=str_replace(["\r","\n"],'',$from); $replyTo=str_replace(["\r","\n"],'',$replyTo);
    $h="MIME-Version: 1.0\r\nContent-Type: text/plain; charset=UTF-8\r\nFrom: ".mb_encode_mimeheader(setting('site_name'),'UTF-8')." <$from>\r\n".($replyTo?"Reply-To: $replyTo\r\n":'');
    $ok=@mail($to,mb_encode_mimeheader(str_replace(["\r","\n"],' ',$subject),'UTF-8'),$body,$h); log_notice('email',$to,$subject,$body,$ok?'gonderildi':'hata'); return $ok;
}
function send_sms($phone,$msg){
    $tpl=setting('sms_url'); if(!$tpl||!function_exists('curl_init')){ log_notice('sms',$phone,null,$msg,'ayar eksik'); return false; }
    $rep=['{phone}'=>urlencode($phone),'{message}'=>urlencode($msg)]; $post=setting('sms_post_body');
    $ch=curl_init(strtr($tpl,$rep)); curl_setopt_array($ch,[CURLOPT_RETURNTRANSFER=>true,CURLOPT_TIMEOUT=>8]);
    if($post!==''){ curl_setopt($ch,CURLOPT_POST,true); curl_setopt($ch,CURLOPT_POSTFIELDS,strtr($post,$rep)); }
    $r=curl_exec($ch); $code=curl_getinfo($ch,CURLINFO_HTTP_CODE); curl_close($ch);
    log_notice('sms',$phone,null,$msg,$r===false?'hata':'HTTP '.$code.' '.mb_substr(trim((string)$r),0,80)); return $r!==false && $code<400;
}
function notify_appt($id,$event){
    $a=get_appt('id',$id); if(!$a) return; $tpl=setting('msg_'.$event,''); if(!$tpl) return;
    $msg=strtr($tpl,['{ad}'=>$a['customer_name'],'{tarih}'=>date('d.m.Y',strtotime($a['appt_date'])),'{saat}'=>substr($a['start_time'],0,5),'{hizmet}'=>$a['service_name'],'{berber}'=>$a['staff_name'],'{isletme}'=>setting('site_name'),'{link}'=>abs_url('appointment.php?t='.$a['token'])]);
    if(setting('email_enabled')==='1' && $a['customer_email']) send_mail($a['customer_email'],setting('site_name').' - Randevu Bilgilendirme',$msg);
    if(setting('sms_enabled')==='1' && $a['customer_phone']) send_sms($a['customer_phone'],$msg);
    if(setting('notify_admin')==='1' && setting('admin_email') && $event!=='reminder')
        send_mail(setting('admin_email'),"Randevu ($event): {$a['customer_name']}","Müşteri: {$a['customer_name']} ({$a['customer_phone']})\nHizmet: {$a['service_name']}\nBerber: {$a['staff_name']}\nZaman: ".tr_date($a['appt_date']).' '.substr($a['start_time'],0,5));
}

/* ---------- Admin ayar formu yardımcıları ---------- */
function fields_render($fields){
    foreach($fields as $k=>$f){ $v=setting($k); $n='s_'.e($k);
        echo '<div class="fg"><label>'.e($f[0]).'</label>';
        if($f[1]==='textarea') echo '<textarea name="'.$n.'" rows="5">'.e($v).'</textarea>';
        elseif($f[1]==='check') echo '<label class="chk"><input type="checkbox" name="'.$n.'" value="1" '.($v==='1'?'checked':'').'> Aktif</label>';
        elseif($f[1]==='image'){ if($v) echo '<img class="thumb" src="'.e(url($v)).'" alt=""><br>'; echo '<input type="file" name="'.$n.'" accept="image/jpeg,image/png,image/webp">'; }
        else echo '<input type="'.($f[1]==='number'?'number':'text').'" name="'.$n.'" value="'.e($v).'">';
        if(!empty($f[2])) echo '<small>'.e($f[2]).'</small>'; echo '</div>'; }
}
function fields_save($fields){
    foreach($fields as $k=>$f){
        if($f[1]==='image'){ if($p=upload_image('s_'.$k)){ del_file(setting($k)); set_setting($k,$p); } continue; }
        if($f[1]==='check'){ set_setting($k,isset($_POST['s_'.$k])?'1':'0'); continue; }
        set_setting($k,trim($_POST['s_'.$k]??''));
    }
}
