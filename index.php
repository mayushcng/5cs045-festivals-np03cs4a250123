<?php
require 'connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $festival = $_POST['festival_name'];
  $days = $_POST['days'];
  $city = $_POST['city_id'];
  
   $sql = "INSERT INTO exam_festivals (festival_name, days, city_id) VALUES (?, ?, ?)";
  $stmt = $pdo->prepare($sql);
  $stmt->execute([$festival, $days, $city]);

  header("Location: index.php");
  exit;

}

$sql = "SELECT exam_festivals.festival_name, exam_festivals.days, exam_cities.city_name
		FROM exam_festivals
		INNER JOIN exam_cities
	    ON exam_festivals.city_id=exam_cities.city_id;";

        

$stmt = $pdo->query($sql);
$values = $stmt->fetchAll();


?>

<!DOCTYPE html>
<html>
<head>
    <title>Festivals</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Festivals</h1>

<form method="post">
    Festival: <input type="text" name="festival_name" required>

    Days: <input type="number" name="days" min="1" required>

    City ID: <input type="number" name="city_id" min="1" required>

    <button type="Submit">Submit</button>
</form>
<table>

<tr>
    <th>festival_name</th>
    <th>Days</th>
    <th>city_name</th>
  </tr>

<?php foreach ($values as $value): ?>

    <tr>
        <td><?= htmlspecialchars($value['festival_name']) ?></td>
        <td><?= htmlspecialchars($value['days']) ?></td>
        <td><?= htmlspecialchars($value['city_name']) ?></td>
    </tr>


    <?php endforeach; ?>

</table>

</body>
</html>