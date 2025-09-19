<?php
	session_start();
	include("../../connection/connection.php");
			
			$sonum = $_POST['so'];
			$items = $_POST['items'];
			$ium = $_POST['ium'];
			$prod_line = $_POST['prod_line'];
			$sql1 = "UPDATE item SET ium = '$ium', prod_line = '$prod_line' WHERE item_number = '$items' and so_number = '$sonum'";
			mysqli_query($con,$sql1);
				
?>