<?php 
session_start();
include("../../../connection/connection.php");
date_default_timezone_set('Asia/Manila');

if(isset($_SESSION['username'])&&$_SESSION['department']=="warehouse"){ 
$myCheckboxes = $_GET['myCheckboxes'];

// Prepare an array to store any error messages
$error_messages = [];

// Loop through the PO numbers
foreach ($myCheckboxes as $checklist) {
    $po_check =  $checklist['po_number'];

    // Prepare the query to search for the PO number with a status of 'Completed'
    $sql = "SELECT * FROM mer_po WHERE po_number = '$po_check' AND status = 'Completed'";
    $result = $con->query($sql);
    if ($result->num_rows > 0) {
    	$check_stat = $row['status'];
        $response[] = $check_stat;
    }
    $stmt->close();
}

// Close the database connection
$con->close();

// Return the error messages as JSON
echo json_encode($response);
}