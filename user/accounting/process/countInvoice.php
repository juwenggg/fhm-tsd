<?php
	session_start();
	include("../../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="accounting"){
		$sql_checkSo = "
			SELECT 
				d.*,s.* 
			FROM 
				delivery_receipt d
			LEFT JOIN 
				so_number s 
			ON 
				d.so_number = s.so_number 
			WHERE 
				d.is_approved = 'yes' AND d.`dr_number` NOT IN (SELECT dr_number FROM sales_invoice)
			GROUP BY d.dr_number
				
		";
		$result = mysqli_query($con,$sql_checkSo);
		$row = mysqli_num_rows($result);
		echo $row;
	}

