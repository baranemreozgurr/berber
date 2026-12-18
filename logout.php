<?php require __DIR__.'/includes/functions.php';
if(hash_equals(csrf(),$_GET['t']??'')){ $_SESSION=[]; session_destroy(); }
redirect('index.php');
