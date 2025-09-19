<?php
	session_start();
	include("../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="admin"){		
		if(isset($_POST['se_id'])){
			$se_id = $_POST['se_id'];
			$sql1 = "SELECT * from sales_engineer WHERE id<> '$se_id'";
			$result1 = mysqli_query($con,$sql1);
			while($row = mysqli_fetch_assoc($result1)){
				echo '<option value="'.$row['id'].'">'.$row['firstname']." ".$row['lastname'].'</option>';
			}
		}
	}
	?>