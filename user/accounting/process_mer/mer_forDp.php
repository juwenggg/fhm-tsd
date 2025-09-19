<?php
session_start();
include("../../../connection/connection.php");
date_default_timezone_set("Asia/Manila");

if (isset($_SESSION['username']) && $_SESSION['department'] == "accounting") {
	//$table_type = $_POST['myCheckboxes'][0];
    $dp_date = $_POST['dp_date'];
    $remark = $_POST['remark'];
    $myCheckboxes = $_POST['myCheckboxes']; // get the myCheckboxes array
    $myCheckboxesJson = json_encode($myCheckboxes); // convert the array to a JSON string
    $user = $_SESSION['id'];
    $today = date("Y-m-d H:i:s");
    $numUpdated = 0; // initialize a counter for updated records
    if (is_array($myCheckboxes) && count($myCheckboxes) > 0) {
        $i = 0;
        while (isset($myCheckboxes[$i])) {
        	$table_type = $myCheckboxes[$i]['table'];//from the table1 or table2 also tab1 and tab2
            $itemid = $myCheckboxes[$i]['item_id'];
            $so_number = $myCheckboxes[$i]['so_number'];
          switch ($table_type) {
          	case 'table1':
          		$sql = "UPDATE item SET is_dp_received = 'yes', dp_user = '$user', dp_date = '$dp_date', dp_date_input = '$today' WHERE item_id = '$itemid' AND is_dp_received = 'no' AND so_number = '$so_number'";
          		break;
          	case 'table2':
          		$sql = "UPDATE item SET is_dp_received = 'yes', dp_user = '$user', dp_date = '$dp_date', dp_date_input = '$today' WHERE is_dp_received = 'yes' AND item_type = 'm' AND item_id = '$itemid' AND so_number = '$so_number'";
          		break;
          	default:
          		echo "you cannot trigger the table1 and table2 at the same time";
          		break;
          }
            if (mysqli_query($con, $sql)) {
                $numUpdated++; // increment the counter
            } else {
                echo "Error updating record: " . mysqli_error($con);
                break; // exit the loop if there's an error
            }
            $i++;
        }
        if ($numUpdated > 0) {
            echo 1; // echo "1" only after all records have been updated
        }
    }
    mysqli_close($con);
}





















/*
   //for table1
            //$sql = "UPDATE item SET is_dp_received = 'yes', dp_user = '$user', dp_date = '$dp_date', dp_date_input = '$today', so_number = '$so_number' WHERE item_id = '$itemid' and is_dp_received = 'no'";
            //for table 2
           // $sql = "UPDATE item SET is_dp_received = 'yes', dp_user = '$user', dp_date = '$dp_date', dp_date_input = '$today' WHERE is_dp_received = 'yes' AND item_type = 'm' AND item_id = '$itemid' AND so_number = '$so_number'";

 */


/*
if (isset($_SESSION['username']) && $_SESSION['department'] == "accounting") {
    $dp_date = $_POST['dp_date'];
    $remark = $_POST['remark'];
    $myCheckboxes = $_POST['myCheckboxes']; // get the myCheckboxes array
    $myCheckboxesJson = json_encode($myCheckboxes); // convert the array to a JSON string
    $user = $_SESSION['id'];
    $today = date("Y-m-d H:i:s");
    $numUpdated = 0; // initialize a counter for updated records

    if (is_array($myCheckboxes) && count($myCheckboxes) > 0) {
        $i = 0;
        while (isset($myCheckboxes[$i])) {
            $itemid = $myCheckboxes[$i]['item_id'];
            $so_number = $myCheckboxes[$i]['so_number'];

            $sql = "UPDATE item SET is_dp_received = 'yes', dp_user = '$user', dp_date = '$dp_date', dp_date_input = '$today' WHERE is_dp_received = 'yes' AND item_type = 'm' AND item_id = '$itemid' AND so_number = '$so_number'";
            if (mysqli_query($con, $sql)) {
                $numUpdated++; // increment the counter
            } else {
                echo "Error updating record: " . mysqli_error($con);
                break; // exit the loop if there's an error
            }
            $i++;
        }
        if ($numUpdated > 0) {
            echo 1; // echo "1" only after all records have been updated
        }
    }
    mysqli_close($con);
}
 */