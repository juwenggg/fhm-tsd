<?php
	session_start();
	include("../../../connection/connection.php");
	$so_number = $_GET['cellText'];	
	$sql = "SELECT COUNT(c.ctrl_num) FROM control_number c LEFT JOIN assign_ctrl a ON C.ctrl_num = a.ctrl_number WHERE c.so_number = '$so_number' and  c.is_assign = '1' AND  c.ctrl_status = 'pending' AND a.is_finished = 'yes'  ";
	$result =  mysqli_query($con,$sql);
	$row = mysqli_fetch_row($result);
	echo $row[0];
	
		
		