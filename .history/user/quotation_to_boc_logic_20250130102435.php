<?php
require 'vendor/autoload.php';
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

require 'boc_extract_logic.php';
// require 'boc_extract_page.php';

include("../connection/connection.php");
$host = "localhost";
$username = "root";
$password = "";
$dbname = "fhe_mer";

try {
// Create a PDO connection
$pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
die("Could not connect to the database: " . $e->getMessage());
}


$stmt = $pdo->query("SELECT a.*, u.fullname 
                     FROM boc_archived_files a
                     JOIN user u ON a.archived_by = u.user_id
                     ORDER BY a.date_archived DESC");
$archivedFiles = $stmt->fetchAll(PDO::FETCH_ASSOC);





?>