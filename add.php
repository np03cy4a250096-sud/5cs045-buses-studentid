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

echo (htmlspecialchars('bus_name'));
echo(htmlspecialchars('seats'));
echo(htmlspecialchars('city_name'));

$stmt->execute();
}

?>

