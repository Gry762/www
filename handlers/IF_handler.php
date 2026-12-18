<?php
$usr_name=$_POST['user_name'] ?? '';
$usr_name=trim($usr_name);
if($usr_name===''){
    http_response_code(400);
    exit('Некорректные данные!');
    
}

$safeUsername=htmlspecialchars($usr_name, ENT_QUOTES,'UTF-8');

?>
<dialog id="moMsg">
<h3><?= $usr_name ?></h3>
<button type="button" onclick="document.getElementById('moMsg').close()">Close</button>

</dialog>

