<?php
	session_start();
	include("../../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="planner"){
		$i=0;
		while(isset($_POST['item_list'][$i])){
			$item_list = $_POST['item_list'][$i];	
			$txt_from = $_POST['txt_from'];
			$txt_to = $_POST['txt_to'];
			$userid = $_SESSION['id'];
			$date_created = date("Y-m-d");
			
			$sql_update = "
				UPDATE approved_item ai
				LEFT JOIN item i ON ai.`item_number` = i.`item_number` AND ai.`so_number` = i.`so_number`
				SET ai.`is_plan_created` = 1
				WHERE i.`item_id` = '$item_list'	
			";
			mysqli_query($con,$sql_update);
			$sql_plan = "INSERT INTO planning (item_id, from_plan, to_plan, date_created, created_by) VALUES ('$item_list', '$txt_from', '$txt_to','$date_created', '$userid')";
			$query = mysqli_query($con,$sql_plan);
			if($query){
				echo 1;
			}
			
			$i++;
		}
	}
		
		
		
		
	
	