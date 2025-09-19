<?php
require 'vendor/autoload.php';
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

include("../connection/connection.php");


try {
    // Create a PDO connection
    $pdo = new PDO("mysql:host=$servername;dbname=$db", $username, $pw);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Could not connect to the database: " . $e->getMessage());
}



/*************  ✨ Codeium Command ⭐  *************/
function getBocDetails() {
    // Check if an AJAX request is made
    if (isset($_POST['so_number'])) {
        $so_number = $_POST['so_number'];

        // Check if request is for getting sales order details
        if (isset($_POST['get_details'])) {
            // Prepare and execute the query to fetch sales order details
            $stmt = $pdo->prepare("SELECT prject_name, cust_name FROM so_number WHERE so_number = :so_number");
            $stmt->execute(['so_number' => $so_number]);
            $salesOrderDetails = $stmt->fetch(PDO::FETCH_ASSOC);

            // Modify the query to exclude types from boc_exclude_type
            $stmt = $pdo->prepare("
                SELECT h.*, b.* 
                FROM item_boc_header h
                JOIN item_boc_body b ON h.id = b.header_id
                WHERE h.so_number = :so_number
                AND b.boc_type NOT IN (
                    SELECT UPPER(TRIM(exclude_type)) 
                    FROM boc_exclude_type
                )
                AND b.boc_brand NOT IN (
                    SELECT UPPER(TRIM(exclude_brand)) 
                    FROM boc_exclude_brand
                )
                ORDER BY b.boc_type, b.boc_description
            ");
            $stmt->execute(['so_number' => $so_number]);
            $itemData = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // Return combined data as JSON
            echo json_encode([
                'so_number' => $salesOrderDetails,
                'items' => $itemData
            ]);
            exit;
        }
    }
}
/******  aaa400cd-d736-4376-ae3e-eb5ca53e7f69  *******/

?>
