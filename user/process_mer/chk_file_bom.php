<?php
session_start();
include("../../connection/connection.php");

// Get the filename from the AJAX request
    $filename = $_GET['filename'];
    $so_number = $_GET['so_number_edit'];
    $item_number = $_GET['myCheckboxes'][0];
// Check if the filename exists in the database
    $sql = "SELECT * FROM bom_mer WHERE mer_bom_file = ?  AND so_number = ? AND item_number = ?";
    $stmt = $con->prepare($sql);
    $stmt->bind_param('sss', $filename, $so_number, $item_number);
    $stmt->execute();
    $result = $stmt->get_result();

    $response = $result->num_rows > 0 ? "file exists" : "file does not exist";

    // Close the database connection
    $stmt->close();
    $con->close();

    echo $response;
?>