<?php
	session_start();
	include("../../../connection/connection.php");
	$sql1 = "UPDATE assign_ctrl SET isView = 'yes' WHERE is_finished = 'yes' and isView = 'no'";
	mysqli_query($con,$sql1);