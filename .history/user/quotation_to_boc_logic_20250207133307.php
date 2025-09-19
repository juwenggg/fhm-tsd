/*************  ✨ Codeium Command 🌟  *************/
<?php
require 'vendor/autoload.php';
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

include("../connection/connection.php");


try {
    // Create a PDO connection
    $pdo = new PDO("mysql:host=$servername;dbname=$db", $username, $pw);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
// Create a PDO connection
$pdo = new PDO("mysql:host=$servername;dbname=$db", $username, $pw);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Could not connect to the database: " . $e->getMessage());
die("Could not connect to the database: " . $e->getMessage());
}
?>

\
/******  1de45d81-501c-418c-ac6f-fb0560dbdaf1  *******/