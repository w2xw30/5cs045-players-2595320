<?php
	require 'connect.php';

	//fetching data to display
	$sql = "select p.player_name, p.age, c.city_name from exam_players as p join exam_cities as c on p.city_id=c.city_id";
	$stmt = $pdo->prepare($sql);
	$stmt->execute();
	$data = $stmt->fetchAll(PDO::FETCH_ASSOC);

	$error = '';

	//form submission handling to add new data
	if($_SERVER['REQUEST_METHOD']==="POST"){
		$player_name = trim($_POST['player_name']??'');
		$age = trim($_POST['age']??'');
		$city_name = trim($_POST['city_name']);

		if($player_name === ''){
			$error = "invalid name";
		}elseif(!is_numeric($age)){
			$error = "invalid age";
		}elseif($city_name=== ""){
			$error = "invalid city";
		}

		if($error === ""){
				$sql = "insert into exam_players(player_name, age, city_id) values (?,?,?)";
				$stmt = $pdo->prepare($sql);
				$stmt->execute([$player_name,$age,$city_name]);
				header("Location: index.php");
				exit;
		}
	}

?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Index</title>
	<link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
	<h1>Players</h1>
	<form method="post">
			<label for="player_name">player_name:</label>
			<input type="text" name="player_name" id="name"><br>
			<label for="age">age:</label>
			<input type="number" name="age" id="age"><br>
			<label for="city_name">city_id:</label>
			<input type="text" name="city_name" id="city_name"><br>
			<input type="submit" value="Submit">
	</form>

	<h2>Existing data</h2>
		<table>
		<tr>	
			<th>Player Name</th>
			<th>Age</th>
			<th>City Name</th>
		</tr>
		<?php foreach($data as $d): ?>
		<tr>
			<td> <?= htmlspecialchars($d['player_name']) ?> </td>
			<td> <?= htmlspecialchars($d['age']) ?> </td>
			<td> <?= htmlspecialchars($d['city_name']) ?> </td>
		</tr>
		<?php endforeach; ?>
	</table>
</body>
</html>