<?php
	session_start();
	include("../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="tsd"){
		$i=0;
		while(isset($_POST['myCheckboxes'][$i])){
			$so = $_POST['sonum'];
			$item_number = $_POST['myCheckboxes'][$i];
			$date = date('y-m-d');
			$status = 'yes';
			$user = $_SESSION['id'] ;
			$sql = "INSERT INTO bom (bom_date,bom_user,item_number,so_number,isAdd_Dec) VALUES ('$date','$user','$item_number','$so','$status'); ";
			if(mysqli_query($con,$sql)){
				echo '1';
			}
			$i++;	
		}
	}
	
			
	?>
