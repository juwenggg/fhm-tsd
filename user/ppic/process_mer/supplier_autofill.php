<?php
session_start();
include("../../../connection/connection.php");
date_default_timezone_set("Asia/Manila");

if (isset($_SESSION['username']) && $_SESSION['department'] == "ppic") {

    if (isset($_POST['search'])) {
        $search = mysqli_real_escape_string($con, $_POST['search']);

        $query = "SELECT * FROM supplier WHERE supplier LIKE '%{$search}%' ";
        $result = mysqli_query($con, $query);

        $response = array();
        while ($row = mysqli_fetch_array($result)) {
            $response[] = array("value" => $row['supplier'], "label" => $row['supplier']);
        }

        echo json_encode($response);


      
    } 

    
}
