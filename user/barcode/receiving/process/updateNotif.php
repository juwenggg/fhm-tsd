<?php
	session_start();
	include("../../../../connection/connection.php");
	$sql1 = "UPDATE notification SET ifView = 'yes' WHERE notifTo = 'receiving' and ifView = 'no'";
	mysqli_query($con,$sql1);