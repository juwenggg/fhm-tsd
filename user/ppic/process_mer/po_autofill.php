<?php
session_start();
include("../../../connection/connection.php");
date_default_timezone_set("Asia/Manila");

if (isset($_SESSION['username']) && $_SESSION['department'] == "ppic") {

    if (isset($_POST['search'])) {
        $search = mysqli_real_escape_string($con, $_POST['search']);

        $query = "SELECT * FROM mer_po WHERE po_number LIKE '%{$search}%' AND status !='Completed'";
        $result = mysqli_query($con, $query);

        $response = array();
        while ($row = mysqli_fetch_array($result)) {
            $response[] = array("value" => $row['po_number'], "label" => $row['po_number']);
        }

        echo json_encode($response);
    }
    exit;
}
