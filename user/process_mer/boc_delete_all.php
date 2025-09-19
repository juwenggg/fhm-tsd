<?php
session_start();
include("../../connection/connection.php");
date_default_timezone_set("Asia/Manila");

//$i = 0;
//$user = $_POST['user']; eto yun name
//$user = $_SESSION['id']; //eto yun number 

$item_nums = $_POST['myCheckboxes']; // item number
$so_num = $_POST['sonum'];
//$user = $_SESSION['id']; //eto yun number
$username =$_SESSION['username'];//eto nalang cguro gamitin
$delete_time = date('Y-m-d H:i:s');
$reason = $_POST['reason'];//from swal
// Delete all rows of the selected item_number from the boc_mer based on the so_number
foreach ($item_nums as $item_num) {
    // Select the rows that are about to be deleted
    $sql = "SELECT * FROM boc_mer WHERE item_number = '$item_num' AND so_number = '$so_num'";
    $result = mysqli_query($con, $sql);

    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $filename = $row['mer_boc_file'];
            $filepath = "../boc_mer_files/$filename";//this $filename is like the indicator
            $date = $row['mer_date_time'];

            // Insert the data from the selected row into the boc_archive table
            $sqlIns = "INSERT INTO boc_archive (arc_so_number, arc_item_number, boc_arc_name, boc_arc_date_time, boc_delete_time, boc_arc_reason, boc_arc_user) VALUES ('$so_num', '$item_num', '$filename', '$date', '$delete_time', '$reason', '$username')";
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
        $sqlDel = "DELETE FROM boc_mer WHERE item_number = '$item_num' AND so_number = '$so_num'";
        if (mysqli_query($con, $sqlDel)) {
            echo '1';
        } else {
            echo "Error: " . mysqli_error($con);
        }
    }
    //
}

// Update the is_bocUpload to 'no' for those items
foreach ($item_nums as $item_num) {
    $sql2 = "UPDATE item SET is_bocUpload = 'no' WHERE item_number = '$item_num' AND so_number = '$so_num'";
    mysqli_query($con, $sql2);
    $sql3 = "UPDATE merchandising_task SET boc_status = 'none' WHERE item_number = '$item_num' AND so_number = '$so_num' AND Department_Id = 1";
    mysqli_query($con, $sql3);
}
/*foreach ($item_nums as $item_num) {
    $sql = "DELETE FROM boc_mer WHERE item_number = '$item_num' AND so_number = '$so_num'";
    if (mysqli_query($con, $sql)) {
        echo '1';
    } else {
        echo "Error: " . mysqli_error($con);
    }
}*/


 ?>