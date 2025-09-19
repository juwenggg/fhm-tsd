<?php
session_start();
include("../../connection/connection.php");

$id = $_POST['id'];
$item_num = $_POST['itemNumber'];
$so_number = $_POST['soContain'];
$username =$_SESSION['username'];
$fileanme = $_POST['file'];
$reason = $_POST['reason'];
$delete_time = date('Y-m-d H:i:s');

// Delete the record from the database
$sql = "DELETE FROM boc_mer WHERE mer_boc_id = ?";
$stmt = $con->prepare($sql);



//x//x//x
   $sql = "SELECT * FROM boc_mer WHERE item_number = '$item_num' AND so_number = '$so_number'";
    $result = mysqli_query($con, $sql);
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $filename = $row['mer_boc_file'];
            $filepath = "../boc_mer_files/$filename";//this $filename is like the indicator
            $date = $row['mer_date_time'];
            // Insert the data from the selected row into the boc_archive table
            $sqlIns = "INSERT INTO boc_archive (arc_so_number, arc_item_number, boc_arc_name, boc_arc_date_time, boc_delete_time, boc_arc_reason, boc_arc_user) VALUES ('$so_number', '$item_num', '$filename', '$date', '$delete_time', '$reason', '$username')";
            if (mysqli_query($con, $sqlIns)) {
                echo '1';
            } else {
                echo "Error: " . mysqli_error($con);
            }
            // Copy the file to the archive directory if its the same it probably be just ignore
            $archive_filepath = "../arc_file/arc_boc/$filename";
            if (copy($filepath, $archive_filepath)) {
                echo '2';
            } else {
                echo "Error: Could not copy file $filename";
            }
        }

        // Delete the rows from the boc_mer table
        $sqlDel = "DELETE FROM boc_mer WHERE item_number = '$item_num' AND so_number = '$so_number' AND mer_boc_id = '$id' ";
        if (mysqli_query($con, $sqlDel)) {
            echo '1';
        } else {
            echo "Error: " . mysqli_error($con);
        }
    }
//x//x//






if ($stmt) {
    $stmt->bind_param("i", $id);
    $result = $stmt->execute();

    if ($result) {
        // Check if the deleted record was the last one with the same item_number base on so_number
        $sql = "SELECT COUNT(*) as count FROM boc_mer WHERE item_number = ? AND so_number = ?";
        $stmt = $con->prepare($sql);

        if ($stmt) {
            $stmt->bind_param("is", $item_num, $so_number);
            $stmt->execute();
            $result = $stmt->get_result();
            $row = $result->fetch_assoc();
            $count = $row['count'];

            // If the deleted record was the last one with the same item_number
            if ($count === 0) {
                $sql = "UPDATE item SET is_bocUpload = 'no' WHERE item_number = ? AND so_number = ?";
                $stmt = $con->prepare($sql);

                if ($stmt) {
                    $stmt->bind_param("is", $item_num, $so_number);
                    $result = $stmt->execute();

                    if ($result) {
                        echo "Record deleted and is_bocUpload updated to 'no'.";
                    } else {
                        echo "Error: " . $con->error;
                    }
                } else {
                    echo "Error: " . $con->error;
                }
            } else {
                echo "Record deleted successfully.";
            }
        } else {
            echo "Error: " . $con->error;
        }
    } else {
        echo "Error: " . $con->error;
    }
} else {
    echo "Error: " . $con->error;
}

var_dump($so_number);

// Close the database connection
$con->close();
?>