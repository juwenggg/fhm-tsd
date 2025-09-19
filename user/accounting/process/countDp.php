<?php
	session_start();
	include("../../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="accounting"){

		$sql_checkSo = "Select 
							* 
						from
							item 
						WHERE is_dp_received = 'no' 
							AND STATUS = 'pending' 
							and item_type is null 
						GROUP BY so_number ";
		$result = mysqli_query($con,$sql_checkSo);
		$row = mysqli_num_rows($result);
		echo $row;
	}
