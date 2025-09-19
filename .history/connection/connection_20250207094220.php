<?php
	try{
	$servername = "localhost";
	$username = "root";
	$pw = "";
	$db = "fhe_mer";
	
	try {
		// Create a PDO connection
		$pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
		$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
		} catch (PDOException $e) {
		die("Could not connect to the database: " . $e->getMessage());
		}
	
	
		
?>