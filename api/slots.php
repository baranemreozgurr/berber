<?php
require __DIR__.'/../includes/functions.php';
header('Content-Type: application/json; charset=utf-8');
$svc=(int)($_GET['service_id']??0); $sid=(int)($_GET['staff_id']??0); $date=$_GET['date']??''; $ex=(int)($_GET['exclude']??0); $out=[];
if($svc && preg_match('/^\d{4}-\d{2}-\d{2}$/',$date) && $date>=date('Y-m-d') && $date<=date('Y-m-d',strtotime('+90 days'))){
    if($sid){ foreach(available_slots($sid,$svc,$date,$ex) as $t) $out[]=['time'=>$t,'staff'=>$sid]; }
    else foreach(available_slots_any($svc,$date) as $t=>$s) $out[]=['time'=>$t,'staff'=>$s];
}
echo json_encode(['slots'=>$out]);
