<?php
	session_start();
	include("../../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="planner"){
		$item_id = $_POST['item_id'];
		$sql1 = "
				UPDATE approved_item ai
				LEFT JOIN item i ON ai.`item_number` = i.`item_number` AND ai.`so_number` = i.`so_number`
				SET ai.`is_plan_created` = 0
				WHERE i.`item_id` = '$item_id'
		";
		$query = mysqli_query($con,$sql1);
		if($query){
			echo 1;
		}
		$sql = "DELETE from planning where item_id = '$item_id'";
		mysqli_query($con,$sql);
		
		
		
	}