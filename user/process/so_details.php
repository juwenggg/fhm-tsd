<?php
	session_start();
	include("../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="admin"){
		date_default_timezone_set('Asia/Manila');
		if(isset($_POST['sonum'])){
			$sonum = cleanVariable($con,$_POST['sonum']);
			
		
			$sql= "
					SELECT s.* FROM so_number s WHERE s.`so_number` = '$sonum'		
				";
			$query=$con->query($sql);
			$data = $query->fetch_assoc();
			
			echo json_encode($data);	
		}
	}

?>
