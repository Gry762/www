<?php
$UStates = [
	'Alabama' => '5 193 088',
	'Wyoming' => '588 753',
	'Idaho' => '2 029 733',

];

$state = $_GET['state'] ?? '';
$valid = array_key_exists($state, $UStates);

error_log(var_export(['debug'=>$valid],true),3,'/home/Gry762/Dev/www/log/debug.log');

if (!$valid) {
	http_response_code(404);
	require_once '/home/Gry762/Dev/www/error_page/404.php';
	//exit;
}

if ($state){
	$population = $UStates[$state];
}
else{
	$population ='Choose state';
}
?>


<?php foreach ($UStates as $key => $value) { ?>

	<a href="/includes/get-1.php?state=<?= $key ?>"><?= $key ?></a>
	<?php } ?>
	<h1> State <?= $state ?></h1>
	<p>Population: <?= $population ?></p>
