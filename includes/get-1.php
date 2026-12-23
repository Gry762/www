<?php
$UStates = [
	'Alabama' => '5 193 088',
	'Wyoming' => '588 753',
	'Idaho' => '2 029 733',

];

$state = $_GET['state'] ?? '';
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
