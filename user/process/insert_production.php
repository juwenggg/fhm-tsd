<?php
	session_start();
	include("../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="tsd"){
		$prod_line =  stripslashes($_POST['prod_line']);
		$prod_line = mysqli_real_escape_string($con, $prod_line);
		$prod = strtoupper($prod_line);
		$sql_insertso = "INSERT INTO production_line(prod_line) VALUES ('$prod')";
		if(mysqli_query($con,$sql_insertso)){
			 echo '1';
		}
	}
?>
