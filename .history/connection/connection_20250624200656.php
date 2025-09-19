<?php
try {
	$servername = "localhost";
	$username = "root";
	$pw = "";
	$db = "fhe_mer_ver2";
	global $con; // <- This is important

	$con = mysqli_connect($servername, $username, $pw, $db);
	if (!$con) {
		die("Unable to connect!" . mysqli_error);
	}
} catch (Exception $e) {
	echo $e->getMessage();
}


try {
    // Create a PDO connection
    $pdo = new PDO("mysql:host=$servername;dbname=$db", $username, $pw);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Could not connect to the database: " . $e->getMessage());
}

?>