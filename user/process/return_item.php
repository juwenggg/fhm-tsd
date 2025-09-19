<?php
	session_start();
	include("../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="admin"){
			if(isset($_POST['item_id'])&&isset($_POST['so_number'])){
				$item_id = $_POST['item_id'];
				$so_number = $_POST['so_number'];	
				$sql = "UPDATE item SET status = 'pending'  WHERE item_id = '$item_id'";
				
				
				$sql_return_so = "UPDATE so_number SET status = 'pending'  WHERE item_id = '$item_id'";
				
				$sql_so = "UPDATE so_number set status = 'pending' WHERE so_number = '$so_number'";
				mysqli_query($con,$sql_so);
				if(mysqli_query($con,$sql)){
					$sql_del = "DELETE FROM cancelled_item WHERE item_id = '$item_id'";
					if(mysqli_query($con,$sql_del)){
						echo 1;
					}
				}
			}
	}
		