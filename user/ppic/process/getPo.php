<?php
	session_start();
	include("../../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="ppic"){
		$po_num = $_POST['poNum'];
		$sql = "Select * from po_number WHERE po_number = '$po_num'";
		$result1 = mysqli_query($con,$sql);
		$data = mysqli_fetch_row($result1);
		$po_number = $data[0];
		$po_dueDate = $data[1];
		$po_pdfFile = $data[2];
		$po_remarks = $data[3];
		$po_value = array('po_number' => $po_number,'po_dueDate'=> $po_dueDate,'po_pdfFile'=> $po_pdfFile,'po_remarks'=> $po_remarks);
		echo json_encode($po_value);
	}
	
	