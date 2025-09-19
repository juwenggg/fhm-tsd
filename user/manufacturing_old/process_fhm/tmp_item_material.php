<?php
session_start();
include("../../../connection/connection.php");

// SQL query to retrieve UOM values
$sql = "SELECT * FROM item_material";
$res = $con->query($sql);

// Check if query was successful
if ($res->num_rows > 0) {
    // Initialize an empty array to store UOM values
    $desc_values = array();

    // Loop through each row in the result set
    while($row = $res->fetch_assoc()) {
        // Assuming the UOM value is stored in a column named "uom"
        $desc_values[] = array("label" => $row["description"], "value" => $row["description"]);
    }

    // Output the data in JSON format
    echo json_encode($desc_values);
} else {
    echo "No desc values found";
}

