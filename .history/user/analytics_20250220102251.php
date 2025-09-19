<?php

require 'boc_extract_logic.php';

include("../connection/connection.php");
// $host = "localhost";
// $username = "root";
// $password = "";
// $dbname = "fhe_mer";

try {
// Create a PDO connection
$pdo = new PDO("mysql:host=$servername;dbname=$db", $username, $pw);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
die("Could not connect to the database: " . $e->getMessage());
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BOC Analytics</title>
</head>
<body>
    
</body>
</html>