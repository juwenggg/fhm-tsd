<?php
	session_start();
	include("../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="admin"){		
		if(isset($_POST['cust_name'])){
			$cname = $_POST['cust_name'];
			$sql1 = "SELECT cust_name from customer  WHERE cust_name<> '$cname'";
			$result1 = mysqli_query($con,$sql1);
			while($row = mysqli_fetch_assoc($result1)){
				echo '<option>'.$row['cust_name'].'</option>';
			}
		}
	}
	?>