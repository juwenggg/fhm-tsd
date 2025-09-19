<?php
	session_start();
	include("../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="tsd"){
		if(isset($_POST['egr_name'])&&isset($_POST['cat'])){
			$egr_name =  stripslashes($_POST['egr_name']);
			$egr_name = mysqli_real_escape_string($con, $egr_name);
			$egr_name = strip_tags($egr_name);
			$egr_name = strtoupper($egr_name);
			$egr_name = trim($egr_name);
			$egr_name = html_entity_decode($egr_name);
			$egr_name = preg_replace('/[^A-Za-z0-9]/', ' ', $egr_name);
			$cat = $_POST['cat'];
			$sql = "INSERT INTO engineers(engineer,customer_category) VALUES ('$egr_name','$cat')";
			if(mysqli_query($con,$sql)){
				 echo 1;
			}
		}
	}
?>
