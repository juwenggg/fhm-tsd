<?php
	session_start();
	include("../../connection/connection.php");
    if (isset($_SESSION['username']) && $_SESSION['department'] == "tsd") {
    $user_by = $_SESSION['id'];
    date_default_timezone_set("Asia/Manila");
    $target_dir = "../boc_mer_files/";
    $checkbox = $_POST['myCheckboxes']; // also contains item numbers
   
    $so_number = $_POST['so_number_edit']; // so number
    //var_dump($checkbox);
    $i = 0;
    $item_nums = explode(',',$checkbox); // make $item_nums an array of item numbers
//var_dump($item_nums);
   for ($i = 0; $i < count($_FILES['file_edit']['name']); $i++) {
    $filename = $_FILES['file_edit']['name'][$i];
    $target_file = $target_dir. basename($filename);
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    if ($imageFileType!= "pdf" && $imageFileType!= "xls" && $imageFileType!= "xlsx") {
        echo "Sorry, only PDF and Excel files are allowed.";
        exit;
    }

    if (move_uploaded_file($_FILES["file_edit"]["tmp_name"][$i], $target_file)) {
        $boc_date_time = date('Y-m-d H:i:s');
        $user = $_SESSION['username'];
        $time_up = date('Y-m-d H:i:s');

        foreach ($item_nums as $item_num) {
            $sql = "SELECT * FROM boc_mer WHERE item_number = '$item_num' AND so_number = '$so_number' AND mer_boc_file = '$filename'";
            $result = mysqli_query($con, $sql);
            $row = mysqli_fetch_assoc($result);

            if (mysqli_num_rows($result) > 0) {
                // If record exists, update it
                $sql = "UPDATE boc_mer SET mer_boc_file = '$filename', mer_date_time = '$boc_date_time', mer_boc_user = '$user_by' WHERE item_number = '$item_num' AND so_number = '$so_number' AND mer_boc_file = '$filename'";
                if (mysqli_query($con, $sql)) {
                    //place later the file replacement here
                    echo '1';
                } else {
                    echo "Error: ". mysqli_error($con);
                }
            } else {
                // If record does not exist, insert it
                $values[] = "('$item_num', '$so_number', '$filename', '$boc_date_time', '$user_by', '$time_up')";
            }
        }//foreach

        if (!empty($values)) {
            $sql = "INSERT INTO boc_mer (item_number, so_number, mer_boc_file, mer_date_time, mer_boc_user, mer_edit_DT) VALUES ". implode(',', $values);
            if (mysqli_query($con, $sql)) {
                echo '1';
            } else {
                echo "Error: ". mysqli_error($con);
            }
        }
    } else {
        echo "Sorry, there was an error uploading your file.";
    }
}


} 
?>



<?php /*
    session_start();
    include("../../connection/connection.php");
if (isset($_SESSION['username']) && $_SESSION['department'] == "tsd") {
    $i = 0;
    while (isset($_POST['myCheckboxes'][$i])) {
        $name = $_SESSION['username'];
        $checkbox_numbers = explode(",", $_POST['myCheckboxes'][$i]);
        $so_number_edit = $_POST['so_number_edit'][$i];
        $target_num = $_POST['myCheckboxes'][$i];
        $item_num = explode(',', $checkbox_numbers[0]);
        $filenames = $_FILES['file_edit']['name'];
        $base_box = $_POST['myCheckboxes'];
        $real_number = explode(',', $base_box);
        $values = array();
        $update_date_time = date('Y-m-d H:i:s');//to update the time and date
        $test = "test";

     
     $sql = "SELECT * FROM boc_mer WHERE item_number = ? AND so_number = ?";
            $stmt = mysqli_prepare($con, $sql);
            mysqli_stmt_bind_param($stmt, "is", $check_num,  $so_number_edit);//main issue here
            //why its only 5
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);

        foreach ($real_number as $check_num) {
            $filenames = $_FILES['file_edit']['name'];
            $filename = $filenames[$i];
            $new_so = $_POST['so_number_edit'];
          //an dito sa baba yun mga pinag babasihan


            if (mysqli_num_rows($result) > 0) {
                // Record exists, update the mer_boc_file column
                $sql = "UPDATE boc_mer SET mer_boc_file = ? WHERE item_number = ? AND so_number = ?";
                $stmt = mysqli_prepare($con, $sql);
                mysqli_stmt_bind_param($stmt, "sis", $filename, $check_num, $new_so);
                mysqli_stmt_execute($stmt);

                if (mysqli_affected_rows($con) > 0) {
                    echo "success<br>";
                } else {
                    echo "Error: " . $sql . "<br>" . mysqli_error($con);
                }
            } else {
                $values[] = "('$check_num', '$new_so', '$filename')";
               // var_dump($values);
            }
        }

        if (!empty($values)) {
            $sql = "INSERT INTO boc_mer (item_number, so_number, mer_boc_file) VALUES " . implode(',', $values);
            if (mysqli_query($con, $sql)) {
                echo "success<br>";
            } else {
                echo "Error: " . $sql . "<br>" . mysqli_error($con);

            }
        }

        $i++;
    }
}
*/ ?>



<?php

/*
	session_start();
	include("../../connection/connection.php");
if (isset($_SESSION['username']) && $_SESSION['department'] == "tsd"){
    $i = 0;
    while (isset($_POST['myCheckboxes'][$i])){
        $item_number = $_POST['myCheckboxes'][$i];
        $so_number_edit = $_POST['so_number_edit'];
        $file2 = $_FILES['pdf_file_edit']['name'][$i];
       // $filename = $_FILES['file_edit']['name'];
        $sql = "UPDATE boc_mer SET mer_boc_file = '$file2' WHERE item_number= '$item_number' AND so_number = '$so_number_edit' ";
        if (mysqli_query($con, $sql)){

        	var_dump($item_number);
        	var_dump($so_number_edit);
        	var_dump($file2);
        	//var_dump($filename);
        }
        $i++;
    }
}
 
*/ 

 ?>