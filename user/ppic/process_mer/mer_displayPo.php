<?php
	session_start();
	include("../../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="ppic"){
		$po_num = $_POST['po_num'];
		$sql = "Select po_pdfFile,remarks from po_number WHERE po_number = '$po_num'";
		$result1 = mysqli_query($con,$sql);
		$data = mysqli_fetch_row($result1);
		$po_pdf = $data[0];
		$remarks = $data[1];
		$po_value = array('po_pdf' => $po_pdf,'remarks'=> $remarks);
		echo json_encode($po_value);
	}
	
	
	