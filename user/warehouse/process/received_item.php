<?php
	session_start();
	include("../../../connection/connection.php");
	date_default_timezone_set('Asia/Manila');
	if(isset($_SESSION['username'])&&$_SESSION['department']=="warehouse"){
		if(isset($_POST['item_id'])&&isset($_POST['qty_r'])&&isset($_POST['date_r'])){
			$item_id = $_POST['item_id'];
			$qty_r = $_POST['qty_r'];
			$date_r = $_POST['date_r'];
			$today = date("Y-m-d H:i:s");
			$user = $_SESSION['id'];
			$item_qty = $_POST['item_qty'];
			$total_item = getQtyReceived($con,$item_id)+$qty_r;
			if($total_item>$item_qty){
				echo 'Invalid Entry!';
			}else{
				$sql = "INSERT INTO merchandising(item_id,qty,date_received,date_input,updated_by) VALUES('$item_id','$qty_r','$date_r','$today','$user') ";
				if(mysqli_query($con,$sql)){
					echo 1;
				}
			}
				
			
			
			
		}
	}
	
	function getQtyReceived($con,$item_id){
		$sql = "SELECT IFNULL(SUM(m.qty),0) FROM merchandising m WHERE m.item_id = '$item_id'";
		$query = mysqli_query($con,$sql);
		$row = mysqli_fetch_row($query);
		
		return $row[0];
	}
				
?>