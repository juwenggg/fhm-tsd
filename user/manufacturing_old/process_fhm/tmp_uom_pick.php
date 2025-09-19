<?php
session_start();
include("../../../connection/connection.php");

// SQL query to retrieve UOM values
$sql = "SELECT * FROM UOM";
$res = $con->query($sql);

// Check if query was successful
if ($res->num_rows > 0) {
    // Initialize an empty array to store UOM values
    $uom_values = array();

    // Loop through each row in the result set
    while($row = $res->fetch_assoc()) {
        // Assuming the UOM value is stored in a column named "uom"
        $uom_values[] = $row["uom"];
    }

    // Output the data in JSON format
    echo json_encode($uom_values);
} else {
    echo "No UOM values found";
}


