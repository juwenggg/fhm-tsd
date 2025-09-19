<?php
	session_start();
	include("../../connection/connection.php");
			
			$sonum = $_POST['so'];
			$items = $_POST['items'];
			//$eic = $_POST['eic'];
			//	$sql1 = "UPDATE item SET eic = '$eic' WHERE item_number = '$items' and so_number = '$sonum'";
			//mysqli_query($con,$sql1);
			
			echo $sonum." ".$items." ";	
?>