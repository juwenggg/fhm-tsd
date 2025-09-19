<?php
	session_start();
	include("../../../connection/connection.php");
		$sql_checkSo = "Select * from assign_ctrl WHERE is_finished = 'yes' and isView = 'no'";
		$result = mysqli_query($con,$sql_checkSo);
		$row = mysqli_num_rows($result);
		echo $row;

