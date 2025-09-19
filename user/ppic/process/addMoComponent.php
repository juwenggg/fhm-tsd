<?php
	session_start();
	include("../../../connection/connection.php");
		$mo_num = $_POST['mo_num'];
		$component = $_POST['component'];
		$compdesc = $_POST['compdesc'];
		$qty = $_POST['qty'];
		$pr = $_POST['pr'];
		$po = $_POST['po'];
		$remarks = $_POST['remarks'];
		$status = $_POST['status'];
		$sql_checkSo = "INSERT INTO mo_component (mo_number, component_code, component_desc,comp_status, qty_req, pr_number, po_number, remarks) VALUES ('$mo_num', '$component', '$compdesc', '$status', '$qty', '$pr', '$po', '$remarks')";
		$result = mysqli_query($con,$sql_checkSo);
		if($result){
			echo 1;
		}

