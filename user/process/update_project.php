<?php
	session_start();
	include("../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="admin"){
		$update_project = strtoupper($_POST['update_project']);
		$project_id = $_POST['project_id'];
		
		$sql = "UPDATE project SET project_name = '$update_project' WHERE project_id = '$project_id'";
		$query = mysqli_query($con,$sql);
		if($query){
			echo 1;
		}
	}
		
	
		
		
	
		
?>
