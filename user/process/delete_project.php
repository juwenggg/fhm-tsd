<?php
	session_start();
	include("../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="admin"){
		 $project_id =  stripslashes($_POST['project_id']);
		 $sql = "DELETE FROM  project WHERE project_id = '$project_id'";
		 $result = mysqli_query($con,$sql);
		 if($result){
			 echo 1;
		 }
	}
		
		 
		
?>
