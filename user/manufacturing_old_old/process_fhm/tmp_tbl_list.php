<?php
session_start();
date_default_timezone_set('Asia/Manila');
include("../../../connection/connection.php");
if(isset($_SESSION['username'])&&$_SESSION['department']=="mfg"){

$sql = "SELECT * FROM item ";//where is_fpft_created = 'yes'
$result = $con->query($sql);

$tableData = array();
if($result->num_rows > 0){
    while ($row = $result->fetch_assoc()) {
        $tableData[] = array(
            "col1" => $row["so_number"],
            "col2" => $row["item_number"],
            "col3" => $row["qty"],
            "col4" => $row["panel_desc"]
        );
        /*

        */
    }
}

// Return the table data in JSON format
echo json_encode($tableData);
// Return the table data and headers in JSON format
//echo json_encode(array( "data" => $tableData));
// Get the table headers (th)
//"headers" => $headers,
/*$headers = array();
if($result->num_rows > 0){
    $headers = array_keys($tableData[0]);
}
*/
}