<?php
session_start();
include("../../connection/connection.php");
date_default_timezone_set("Asia/Manila");
$target_dir = "../boc_mer_files/";
$user_by = $_SESSION['id'];//id for the user 
$i = 0;
$item_nums = $_POST['myCheckboxes'];
while (isset($_FILES['pdf_files']['name'][$i])) {
    $filename = $_FILES['pdf_files']['name'][$i];
    $target_file = $target_dir . basename($filename);
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

  // Check if file is a valid PDF or Excel file
if ($imageFileType != "pdf" && $imageFileType != "xls" && $imageFileType != "xlsx") {
    echo "Sorry, only PDF and Excel files are allowed.";
    exit;
}
    // Upload file to server
    if (move_uploaded_file($_FILES["pdf_files"]["tmp_name"][$i], $target_file)) {
        $so_number = $_POST['sonum'];
   		$boc_date_time = date('Y-m-d H:i:s');
		$user = $_SESSION['id'];
		$date_only = date('Y-m-d');
foreach ($item_nums as $item_num) {
    $sql = "INSERT INTO boc_mer (mer_boc_file, mer_date_time, mer_boc_user, item_number, so_number) VALUES ('$filename' ,'$boc_date_time', '$user', '$item_num', '$so_number')";
    if (mysqli_query($con, $sql)) {
        echo '1';
    }
            $sql2 = "UPDATE item SET is_bocUpload = 'yes' WHERE item_number = '$item_num' and so_number = '$so_number'";
            mysqli_query($con, $sql2);

            //Status_End_date //add new Status_By
      	 	$sql3 = "UPDATE merchandising_task SET boc_status = 'okay', Status = 'Completed', Status_End_Date = '$date_only', Status_By = '$user_by' WHERE item_number = '$item_num' and so_number = '$so_number' AND Department_Id = 1";
		mysqli_query($con, $sql3);

			 $sql4 = "UPDATE merchandising_task SET  Status_Start_Date = '$date_only' WHERE item_number = '$item_num' and so_number = '$so_number' AND Department_Id = 2";
			mysqli_query($con, $sql4);

        }

    }

    $i++;
}
?>


<?php /* 	
	session_start();
	include("../../connection/connection.php");

	// Set the timezone to Asia/Manila
	date_default_timezone_set('Asia/Manila');

	$i = 0;
	while (isset($_POST['myCheckboxes'][$i])) {
	    $item_num = $_POST['myCheckboxes'][$i];
	    $so_number = $_POST['sonum'];
	    $boc_date_time = date('Y-m-d H:i:s');
	    $user = $_SESSION['id'];
	    
	    $sql = "INSERT INTO boc_mer (mer_date_time,mer_boc_user,item_number,so_number) VALUES ('$boc_date_time','$user','$item_num','$so_number')";
	    if (mysqli_query($con, $sql)) {
	        echo 'upload_boc';
	    }
	    $sql2 = "UPDATE item SET is_bocUpload = 'yes' WHERE item_number = '$item_num' and so_number = '$so_number'";
	    mysqli_query($con, $sql2);
	    $i++;
	}
	 */ ?>