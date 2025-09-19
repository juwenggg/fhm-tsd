<?php
	session_start();
	include("../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="tsd"){
		$i=0;
			while(isset($_POST['myCheckboxes'][$i])){
				$item_id = $_POST['myCheckboxes'][$i];	
				$ium = $_POST['ium'];
				$prod_line = $_POST['prod_line'];
				
				$sql = "UPDATE item SET ium = '$ium',prod_line='$prod_line'  WHERE item_id = '$item_id'";
				if(mysqli_query($con,$sql)){
					echo 1;
				}
				
				$i++;
			}
	}
		