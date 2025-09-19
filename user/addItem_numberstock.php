<?php
include("../connection/connection.php");

function fetchExistingItemNumbers($con, $so_number) {
    // Get the existing item numbers for a specific $so_number from the database
    $sql = "SELECT DISTINCT item_number FROM item_lead_time WHERE so_number = '$so_number'";
    $result = mysqli_query($con, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
        $existingItemNumbers = [];
        while ($row = mysqli_fetch_assoc($result)) {
            
            $existingItemNumbers[] = intval($row['item_number']);
        }
        return $existingItemNumbers;
    } else {
        return [];
    }
}
$so_number = $_GET['so_number']; //
$existingItemNumbers = fetchExistingItemNumbers($con, $so_number);

// Return the existing item numbers as a JSON response
header('Content-Type: application/json'); // Set the content type to JSON
echo json_encode($existingItemNumbers);
?>




