<?php
	session_start();
	include("../../../connection/connection.php");
	include('../include/functions.php');
	date_default_timezone_set("Asia/Manila");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="accubend1"){
		$ctrl_number = $_POST['ctrl_number'];
		$today = date("y-m-d H:i:s");
		
		
		startMetal($con,$ctrl_number,$today);
		$sql1 = "UPDATE parts set isSet = 'yes' WHERE control_number = '$ctrl_number' AND isSet = 'no'";
		mysqli_query($con,$sql1);
	}
	