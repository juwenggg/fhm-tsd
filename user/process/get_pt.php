<?php
	session_start();
	include("../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="admin"){		
		if(isset($_POST['pt_id'])){
			$pt_id = $_POST['pt_id'];
			$sql1 = "SELECT * from project_type WHERE pt_id<> '$pt_id'";
			$result1 = mysqli_query($con,$sql1);
			while($row = mysqli_fetch_assoc($result1)){
				echo '<option value="'.$row['pt_id'].'">'.$row['project_type'].'</option>';
			}
		}
	}
	?>