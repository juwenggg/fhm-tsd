<?php
    session_start();
    include("../../connection/connection.php");
    if (isset($_SESSION['username']) && $_SESSION['department'] == "tsd") {
    date_default_timezone_set("Asia/Manila");
    $target_dir = "../bom_mer_files/";
    $checkbox = $_POST['myCheckboxes']; // also contains item numbers
    $so_number_edit = $_POST['so_number_edit']; // so number
    $i = 0;
    $item_nums = explode(',',$checkbox); // make $item_nums an array of item numbers
    while (isset($_FILES['file_edit']['name'][$i])) {
        $filename = $_FILES['file_edit']['name'][$i];
        $target_file = $target_dir . basename($filename);
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        // Check if file is a valid PDF or Excel file
        if ($imageFileType != "pdf" && $imageFileType != "xls" && $imageFileType != "xlsx") {
            echo "Sorry, only PDF and Excel files are allowed.";
            exit;
        }
        // Upload file to server
        if (move_uploaded_file($_FILES["file_edit"]["tmp_name"][$i], $target_file)) {
            $so_number = $so_number_edit;
            $bom_date_time = date('Y-m-d H:i:s');
            $user = $_SESSION['username'];
            $time_up = date('Y-m-d H:i:s');
            // Insert or update records based on the values of $checkbox and $filename
            foreach ($item_nums as $item_num) {
                $sql = "SELECT * FROM bom_mer WHERE item_number = '$item_num' AND so_number = '$so_number' AND mer_bom_file = '$filename'";
                $result = mysqli_query($con, $sql);
                $row = mysqli_fetch_assoc($result);

                //update part here //#//#//#//#//#//
                if (mysqli_num_rows($result) > 0) {
                    // If record exists, update it
                    $sql = "UPDATE bom_mer SET mer_bom_file = '$filename', mer_date_time = '$bom_date_time', mer_bom_user = '$user' WHERE item_number = '$item_num' AND so_number = '$so_number' AND mer_bom_file = '$filename'";
                    if (mysqli_query($con, $sql)) {
                        echo '1';
                    } else {
                        echo "Error: " . mysqli_error($con);
                    }
                    //base update here
                } else {
                    // If record does not exist, insert it
                    $sql = "INSERT INTO bom_mer (item_number, so_number, mer_bom_file, mer_date_time, mer_bom_user, mer_edit_DT) VALUES ('$item_num', '$so_number', '$filename', '$bom_date_time', '$user', '$time_up')";
                    if (mysqli_query($con, $sql)) {
                        echo '1';
                          echo "1 here";
                       
                    } else {
                        echo "Error: " . mysqli_error($con);
                        echo "2 here";
                    }
                }
                // end update

            }
        } else {
            echo "Error: " . mysqli_error($con);
              echo "3 here";
        }
        $i++;
    }
} else {
    echo "last";
}
?>

