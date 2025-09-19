<?php
session_start();
include("../../../connection/connection.php");

if (isset($_POST['so_number']) && isset($_POST['item_number'])) {
    $so_number = mysqli_real_escape_string($con, $_POST['so_number']);
    $item_number = mysqli_real_escape_string($con, $_POST['item_number']);

    // SQL query to get FPFT control numbers based on SO number and item number
    $sql = "SELECT fpft_number FROM item_part_header 
            WHERE item_id IN (SELECT item_id FROM item WHERE so_number = '$so_number' AND item_number = '$item_number') AND qa_status IN ('for checking')";

    $result = mysqli_query($con, $sql);

    $data = array();
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $data[] = array(
                'fpft_number' => $row['fpft_number']
            );
        }
    }

    // Return data as JSON
    echo json_encode($data);
} else {
    echo json_encode(array());
}
?>