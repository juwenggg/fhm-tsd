<?php
	session_start();
	include("../../../connection/connection.php");
	if(isset($_POST['fpft_id'])){
		$fpft_id = $_POST['fpft_id'];
		
		$sql = "DELETE FROM fpft WHERE fpft_id = '$fpft_id'";
		if(mysqli_query($con,$sql)){
			echo '1';
		}
	}
	