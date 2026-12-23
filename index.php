<?php
require __DIR__ .'/connect.php';

$stmt=$pdo->prepare(
  "INSERT INTO exam_snacks(snackID, snacksName, price)
  VALUES ('6', 'Potato', 5.00 )"
);

$exam_snacks=$stmt->execute();
$stmt->fetch();


// $snacks= 'Pizza', 'Noodles', 'MOMO';
// $where='';
// $params='';
// db2_bind_param(stmt, 1, snacks);

?>

 <!DOCTYPE html>
<html>
<body>
<link rel="stylesheet" type="style.css">
<head>
<h1>Snacks</h1>
<form action="/connect.php">
  <label for="Pizza">Snacksname:</label><br>
  <input type="text" id="Snacksname" name="Snacksname" value="Pizza"><br>
  <label for="MOMO">Snacksname:</label><br>
  <input type="text" id="Snacksname" name="Snacksname" value="MOMO"><br>
  <label for="Price">SnacksPrice:</label><br>
  <input type="decimal" id="SnacksPrice" name="Snacksname" value="0.01"><br><br>
  <input type="submit" value="Snacksname">
</form> 

<div class="card"
	$exam_snacks={Pizza, Noodles, MOMO};
	foreach($exam_snacks as $card){
		echo= htmlspecialchars $card br>;
	}

</div>
</body>
</head>
</html>