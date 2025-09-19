<?php
session_start();
include("../../connection/connection.php");
$id = $_POST['id'];
$item_num = $_POST['itemNumber'];
$so_number = $_POST['soContain'];

var_dump($so_number);
// Delete the record from the database
$sql = "DELETE FROM boc_mer WHERE mer_boc_id = ?";
$stmt = $con->prepare($sql);
if ($stmt) {
    $stmt->bind_param("i", $id);
    $result = $stmt->execute();
    if ($result) {
        // Check if there are any other records with the same item_number if its the last number go to update to set it no
        $sql = "SELECT COUNT(*) as count FROM boc_mer WHERE item_number = ? AND id = ?";
        $stmt = $con->prepare($sql);
        if ($stmt) {
            $stmt->bind_param("is", $item_num , $id);
            $stmt->execute();
            $result = $stmt->get_result();
            $row = $result->fetch_assoc();
            $count = $row['count'];

            // If there are other records with the same item_number 
            if ($count > 0) {
              //  $new_item_num = $item_num + 1;
            $sql = "UPDATE item SET is_bocUpload = 'no' WHERE item_number = ?";
                $stmt = $con->prepare($sql);
                if ($stmt) {
                    $stmt->bind_param("i", $item_num);
                    $result = $stmt->execute();
                    if ($result) {
                        echo "Record deleted and is_bocUpload updated to 'no'.";
                    } else {
                        echo "Error: " . $con->error;
                    }
                    $stmt->close();
                } else {
                    echo "Error: " . $con->error;
                }
            } else {
                echo "Record deleted successfully.";
            }

            $stmt->close();
        } else {
            echo "Error: " . $con->error;
        }
    } else {
        echo "Error: " . $con->error;
    }
    $stmt->close();
} else {
    echo "Error: " . $con->error;
}
var_dump($so_number);
$con->close();
?>