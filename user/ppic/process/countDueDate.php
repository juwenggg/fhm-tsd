<?php
	session_start();
	include("../../../connection/connection.php");
	include("../include/functions.php");
	date_default_timezone_set("Asia/Manila");
	$today = date('y-m-d');
	$counter = 0;
		$sql_checkSo = "Select po_dueDate from po_number WHERE status = 'ordered' or status = 'pd'";
		$result = mysqli_query($con,$sql_checkSo);
		$count = mysqli_num_rows($result);
		if($count!=0){
			while($row = mysqli_fetch_assoc($result)){
				if(getDaysRemaining($today,$row['po_dueDate'])<=3){
					$counter++;
				}
				
			}
		}
		
		echo $counter;
		

