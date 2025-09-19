<?php
	session_start();
	include("../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="admin"){
		/*$sonum = stripslashes($_POST['sonum']);
		$item_num = stripslashes($_POST['item_num']);
		$lcf = stripslashes($_POST['lcf']);
		$desc = stripslashes($_POST['desc']);
		$item_qty = stripslashes($_POST['item_qty']);
		$unit_price = stripslashes($_POST['unit_price']);
		*/
		
		/*$sql = "UPDATE item SET lcf='$lcf',panel_desc='$desc',qty='$item_qty', unit_price='$unit_price' WHERE item_number = '$item_num' and so_number='$sonum'";
		if(mysqli_query($con,$sql)){
			echo '1';
		 }
		 */
		if(isset($_POST['mdl_sonum'])&&isset($_POST['mdl_item_num'])&&isset($_POST['mdl_desc'])&&isset($_POST['mdl_qty'])&&isset($_POST['mdl_price'])&&isset($_POST['mdl_lcf'])){ 
			$mdl_sonum = $_POST['mdl_sonum'];
			$mdl_item_num = $_POST['mdl_item_num'];
			$mdl_desc = $_POST['mdl_desc'];
			$mdl_qty = $_POST['mdl_qty'];
			$mdl_lcf = $_POST['mdl_lcf'];
			$mdl_price = $_POST['mdl_price'];
			$sql = "UPDATE item SET lcf='$mdl_lcf',panel_desc='$mdl_desc',qty='$mdl_qty', unit_price='$mdl_price' WHERE item_number = '$mdl_item_num' and so_number='$mdl_sonum'";
			if(mysqli_query($con,$sql)){
				echo 1;
			}
		}else{
			echo 2;
		}
	}
		
		
?>

