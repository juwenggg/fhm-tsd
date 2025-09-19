<?php
/*	session_start();
	include("../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="admin"){
		 $sonum =  stripslashes($_POST['sonum']);
		 $item_num =  stripslashes($_POST['item_num']);
		 $sonum = mysqli_real_escape_string($con, $sonum);
		 $item_num = mysqli_real_escape_string($con, $item_num);
		 $sql_checkSo = "SELECT * FROM item WHERE (item_number='$item_num' and so_number = '$sonum')";
		$result = mysqli_query($con,$sql_checkSo);
		if(mysqli_num_rows($result)>0){
		while($row = mysqli_fetch_assoc($result)){
			echo $row['item_number'];
			}
		
		}
	} */			
?>

<?php
session_start();
include("../../connection/connection.php");

if (isset($_SESSION['username']) && $_SESSION['department'] == "admin") {
    // Get the posted item numbers and SO numbers as arrays
    $sonum = $_POST['sonum'];
    $item_nums = $_POST['item_num'];

    // Initialize an array to store validation results for each item
    $validation_results = array();

    // Loop through each item number and validate
    foreach ($item_nums as $item_num) {
        $item_num = mysqli_real_escape_string($con, $item_num);

        // Check if the item_num already exists in the database
        $sql_checkItemNum = "SELECT * FROM item WHERE item_number='$item_num' AND so_number = '$sonum'";
        $result = mysqli_query($con, $sql_checkItemNum);

        if (mysqli_num_rows($result) > 0) {
            // Item number already exists
            $validation_results[] = "Item number '$item_num' already exists!";
        } else {
            // Item number is valid
            $validation_results[] = "Item number '$item_num' is valid.";
        }
    }

    // Send back the validation results as JSON
    echo json_encode($validation_results);
}
?>

