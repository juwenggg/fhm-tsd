<?php
	session_start();
	include("../../connection/connection.php");
		$project_name =  stripslashes($_POST['project_name']);
		$project_name = mysqli_real_escape_string($con, $project_name);

		$project = strtoupper($project_name);
		$sql_insertso = "INSERT INTO project(project_name) VALUES ('$project')";
		if(mysqli_query($con,$sql_insertso)){
			 header("location:../index.php");
		}
	


?>
