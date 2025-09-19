<?php
	session_start();
	include("../../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="accubend"){
		if(isset($_POST['so_number'])&&isset($_POST['control_number'])){
			$so_num = $_POST['so_number'];
			$ctrl_number = $_POST['control_number'];
			$date = date('Y-m-d');
			
			$sql = "UPDATE assign_ctrl SET is_finished = 'yes', date_finished = '$date' WHERE so_number = '$so_num' and ctrl_number = '$ctrl_number'";
			
			
			$sql_item = "Select c.item_number from control_number AS C WHERE ctrl_num = '$ctrl_number'";
			$result = mysqli_query($con,$sql_item);
			while($row1 = mysqli_fetch_assoc($result)){
			  $item =  $row1['item_number'];
			  $qty = selectQty($con,$so_num,$item);
			  $sql1 = "INSERT INTO item_balance (item_qty, actual_qty, remaining_qty, so_num, item_number,ctrl_number) VALUES ('$qty', '0', '0', '$so_num', '$item','$ctrl_number')";
			  mysqli_query($con,$sql1);
			}
			if(mysqli_query($con,$sql)){
				echo 1;	
			}
		}
	}
		
		function selectQty($con,$so,$item){
			$sql1 = "SELECT qty from item WHERE item_number = '$item' and so_number = '$so'";
			$result1 = mysqli_query($con,$sql1);
			$data = mysqli_fetch_row($result1);
			 return $data[0];
		}

?>
