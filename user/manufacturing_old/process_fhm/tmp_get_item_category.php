<?php
session_start();
include("../../../connection/connection.php");

// SQL query to retrieve UOM values
$sql = "SELECT * FROM item_category";
$res = $con->query($sql);

// Check if query was successful
if ($res->num_rows > 0) {
    // Initialize an empty array to store UOM values
    $cat = array();

    // Loop through each row in the result set
    while($row = $res->fetch_assoc()) {
        // Assuming the UOM value is stored in a column named "uom"
        $cat[] = $row["category"];
    }

    // Output the data in JSON format
    echo json_encode($cat);
} else {
    echo "No UOM values found";
}


