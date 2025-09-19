<?php
session_start();
include("../../../connection/connection.php");

if (isset($_GET['so_number'])) {
    $so_number = mysqli_real_escape_string($con, $_GET['so_number']);

    // Make sure column names are correct
    $query = "SELECT prject_name, cust_name FROM so_number WHERE so_number = '$so_number' LIMIT 1";
    $result = mysqli_query($con, $query);

    if ($row = mysqli_fetch_assoc($result)) {
        echo json_encode($row);
    } else {
        echo json_encode(["prject_name" => "", "cust_name" => ""]);
    }
}
?>
