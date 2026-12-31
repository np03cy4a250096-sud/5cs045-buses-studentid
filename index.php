<?php
require __DIR__ . '/connect.php';


if($_SERVER['REQUEST_METHOD']==='POST'){
  $bus_name=$_POST['bus_name'];
  $seats=$_POST['seats'];
  $city_id=$_POST['city_id'];
    header('location:index.php');
    exit;

$stmt=$pdo->prepare(
    'SELECT bus_name, seats, city_name FROM exam_buses INNER JOIN exam_cities ON exam_buses.city_id = exam_cities.city_id'
);


$stmt->execute();
}

$stmt=$pdo->prepare(
    'SELECT bus_name, seats, city_name
     FROM exam_buses
     INNER JOIN exam_cities 
    ON exam_buses.city_id = exam_cities.city_id'
);

echo (htmlspecialchars('bus_name'));
echo(htmlspecialchars('seats'));
echo(htmlspecialchars('city_name'));



$stmt=$pdo->prepare(
'INSERT INTO exam_buses(bus_name, seats, city_id)
VALUES (:bus_name, :seats, :city_id)'
);
?>

<!DOCTYPE html>
<html>
<head>
<title>Buses</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
  <h1>Buses</h1>
<form action="add.php" method="POST">
  <label>Bus Name:</label><br>
  <input type="radio" id="1" name="kathmandu">
  <label for="kathmandu">Kathmandu</label><br>
   <input type="radio" id="2" name="pokhara">
  <label for="pokhara">Pokhara</label><br>
  <input type="radio" id="3" name="chitwan">

  <label for="chitwan">Chitwan</label><br>
  <input type="radio" id="3" name="chitwan">
  <label for="dharan">Dharan</label><br>

      <input type="radio" id="5" name="butwal">
  <label for="butwal">Butwal</label><br>


    <label>Seats:</label>
    <input type="number" name="seats" required><br>

    <label>City ID:</label>
    <input type="number" name="city_id" required><br>

    <button type="submit">Submit</button>
</body>
</html>
