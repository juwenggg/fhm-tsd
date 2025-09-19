<?php
//temporary dont use this file
session_start();
include("../../../connection/connection.php");
$sql_ic = "SELECT * FROM item_category ORDER BY category ASC";
$res_ic = $con->query($sql_ic);

$data = array();
if ($res_ic->num_rows > 0) {
  while ($row = $res_ic->fetch_assoc()) {
    $data[] = array("category" => $row['category']);
  }
}

echo json_encode($data);
?>