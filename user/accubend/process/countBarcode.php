<?php
	session_start();
	include("../../../connection/connection.php");
		$sql_checkSo = "SELECT c.ctrl_num FROM control_number c LEFT JOIN so_number s ON c.so_number = s.so_number WHERE c.isBarcode_Created = '1' and c.ctrl_num!='' and s.status = 'pending'  GROUP BY c.ctrl_num ";
		$result = mysqli_query($con,$sql_checkSo);
		$row = mysqli_num_rows($result);
		echo $row;

