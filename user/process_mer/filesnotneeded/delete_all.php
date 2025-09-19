<?php
session_start();
include("../../connection/connection.php");
date_default_timezone_set("Asia/Manila");

//$i = 0;
//$user = $_POST['user']; eto yun name
//$user = $_SESSION['id']; //eto yun number 


$item_nums = $_POST['myCheckboxes']; // item number
$so_num = $_POST['sonum'];
$user = $_SESSION['id']; //eto yun number

// Delete all rows of the selected item_number from the boc_mer table based on the so_number
foreach ($item_nums as $item_num) {
    $sql = "DELETE FROM boc_mer WHERE item_number = '$item_num' AND so_number = '$so_num'";
    if (mysqli_query($con, $sql)) {
        echo '1';
    } else {
        echo "Error: " . mysqli_error($con);
    }
}

// Update the is_bocUpload to 'no' for those items
foreach ($item_nums as $item_num) {
    $sql2 = "UPDATE item SET is_bocUpload = 'no' WHERE item_number = '$item_num' AND so_number = '$so_num'";
    mysqli_query($con, $sql2);
    $sql3 = "UPDATE merchandising_task SET boc_status = 'none' WHERE item_number = '$item_num' AND so_number = '$so_num' AND Department_Id = 1";
    mysqli_query($con, $sql3);
}

//var_dump($item_nums);
//var_dump($user);
//var_dump($so_num);
 ?>