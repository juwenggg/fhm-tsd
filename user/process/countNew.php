<?php
	session_start();
	include("../../connection/connection.php");
	$user = $_SESSION['id'];
		$sql_checkSo = "Select count(ai.approved_id) from approved_item ai LEFT JOIN item i ON ai.item_number = i.item_number and ai.so_number = i.so_number   WHERE ai.process = 'cad' and ai.cadInCharge = '$user' and ai.isUploaded = 'no' and i.status = 'pending' ";
		$result = mysqli_query($con,$sql_checkSo);
		$row = mysqli_fetch_row($result);
		echo $row[0];

