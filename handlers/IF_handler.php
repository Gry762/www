<?php
$usr_name=$_POST['user_name'] ?? '';
$usr_name=trim($usr_name);
if(!empty($usr_name)){
 
 $safeUsername=htmlspecialchars($usr_name, ENT_QUOTES,'UTF-8');

   
}

?>
	<h1><?= $usr_name ?></h1>


