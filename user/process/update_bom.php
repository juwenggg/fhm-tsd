<?php
	session_start();
	include("../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="tsd"){
		$i=0;
			while(isset($_POST['myCheckboxes'][$i])){
				$item_number = $_POST['myCheckboxes'][$i];	
				$so_number_edit = $_POST['so_number_edit'];
				
				$sql = "UPDATE bom SET bom_file = 'for_edit' WHERE item_number = '$item_number' and so_number = '$so_number_edit'";
				if(mysqli_query($con,$sql)){
					echo 1;
				}
				
				$i++;
			}
	}
		