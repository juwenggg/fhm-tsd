<?php
	session_start();
	include("../../../connection/connection.php");
	date_default_timezone_set("Asia/Manila");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="planner"){
		$txt_from = $_POST['txt_from'];
		$txt_to = $_POST['txt_to'];
		$mdl_itemid = $_POST['mdl_itemid'];
		$today = date("Y-m-d");
		$sql = "UPDATE planning SET from_plan = '$txt_from',to_plan = '$txt_to',date_created = '$today' where item_id = '$mdl_itemid'";
		$query = mysqli_query($con,$sql);
		if($query){
			echo 1;
		}
	}