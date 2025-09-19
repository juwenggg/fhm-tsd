<?php
session_start();
date_default_timezone_set("Asia/Manila");
if(isset($_SESSION['username'])&&$_SESSION['department']=="ie"){
	include("../../../connection/connection.php");
	include("../include/function.php");
	function __autoload($class_name){
		include '../../class/class.'.$class_name.'.php';
			
	}
	$today = date("Y-m-d H:i:s");
	$process = cleanVariable($con,$_POST['process']);
	$user = cleanVariable($con,$_SESSION['id']);
	switch($process){
		case 1:
			$sql = "
					SELECT 
					  c.ctrl_num 
					FROM
					  control_number c
					LEFT JOIN item i
					  On c.`so_number` = i.`so_number` and c.`item_number` = i.`item_number`
					WHERE c.is_approved = 'no' 
					  AND c.is_Disapprove = 'no' 
					  AND c.date_needed IS NULL 
					  and i.`status` = 'pending'
					GROUP BY c.ctrl_num 
					";	
			$query = $con->query($sql);
			echo $query->num_rows;
		break;
		case 2:
			$sql = "
					SELECT 
					  c.ctrl_num 
					FROM
					  control_number c
					LEFT JOIN item i
					  On c.`so_number` = i.`so_number` and c.`item_number` = i.`item_number`
					WHERE c.is_approved = 'no' 
					  AND c.is_Disapprove = 'no' 
					  AND c.date_needed IS NULL 
					  AND is_rush = '0' 
					  and i.`status` = 'pending'
					GROUP BY c.ctrl_num 
					";	
			$query = $con->query($sql);
			echo $query->num_rows;
		break;
		case 3:
			$sql = "
					SELECT 
					  c.ctrl_num 
					FROM
					  control_number c
					LEFT JOIN item i
					  On c.`so_number` = i.`so_number` and c.`item_number` = i.`item_number`
					WHERE c.is_approved = 'no' 
					  AND c.is_Disapprove = 'no' 
					  AND c.date_needed IS NULL 
					  AND is_rush = '1' 
					  and i.`status` = 'pending'
					GROUP BY c.ctrl_num 
					";	
			$query = $con->query($sql);
			echo $query->num_rows;
		break;
	}
}
?>