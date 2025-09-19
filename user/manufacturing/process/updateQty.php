<?php
	session_start();
	include("../../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="mfg"){
		include("../include/functions.php");
		$items = $_POST['items'];
		$so = $_POST['so'];
		$qty = ($_POST['qty'])*1;
		$remaining = $_POST['remaining'];
		$date = date('y-m-d');
		$item_qty = getItemDetails($con,$so,$items);
		if($qty<=$item_qty['qty']*1){
			$sql = "UPDATE 	mfg_qty_made SET item_done ='$qty', item_remaining = '$remaining',date_fabricated = '$date' WHERE item_number = '$items' and so_number = '$so' ";
			if(mysqli_query($con,$sql)){
				echo '1';
			}
		}else{
			echo 'Invalid';
		}
	}
	