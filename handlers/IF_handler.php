<?php
declare(strict_types=1);
$name = '';
$email = '';
$nick = '';
$age = '';	
$bio = '';
$msg = '';

function is_number ($number, int $min = 18,int $max = 100 ):bool
{
return ($number >= $min and $number <= $max);

}
if ($_SERVER['REQUEST_METHOD'] == 'POST'){
	$age = $_POST['user_age'];
	$valid = is_number($age, 18,80);
	if ($valid){
		header('Location: succsess.php',true,303);
		echo $age;
		exit; 
	}
	else
	{
		$msg = 'Age is invalid!';
		echo $msg;
	}
}
?>


