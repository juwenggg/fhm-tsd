<?php
	session_start();
	include("../../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="ppic"){
		$po_number = $_POST['po_number'];
		$loc = '../../uploaded_po_file/';
		$sql = "DELETE from po_number WHERE po_number = '$po_number' ";
		$result = mysqli_query($con,$sql);
		if($result){
			//unlink('../../uploaded_po_file/'.getPoFile($con,$po_number));
			echo 1;
		}
	}
	function getPoFile($con,$po_number){
		
		$sql = "Select po_pdfFile from po_number where po_number = '$po_number'";
		$q = mysqli_query($con,$sql);
		$data = mysqli_fetch_row($q);
		return $data[0];
		
	}