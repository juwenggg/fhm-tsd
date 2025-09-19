<?php

	session_start();
	include("../../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="delivery"){
		if(isset($_POST['mdl_drid'])){
			$mdl_drid  = cleanVariable($con,$_POST['mdl_drid']);
			$mdl_drnum  = cleanVariable($con,$_POST['mdl_drnum']);
			$mdl_drdate  = cleanVariable($con,$_POST['mdl_drdate']);
			$sql1 = "UPDATE delivery_receipt SET dr_number = '$mdl_drnum',dr_date = '$mdl_drdate' WHERE delivery_id = '$mdl_drid' ";
			$qry = mysqli_query($con,$sql1);
			if($qry){
				echo 1;
			}
			
		}
	}		
	


	function cleanVariable($con,$data){
		$data = str_replace("/","",$data);
		$data = str_replace('""',"",$data);
		$data = str_replace('&',"",$data);
		$data = str_replace('^',"",$data);
		$data = str_replace('<',"",$data);
		$data = str_replace('>',"",$data);
		$data = str_replace(',',"",$data);
		$data = str_replace('{',"",$data);
		$data = str_replace('}',"",$data);
		$data = str_replace('`',"",$data);
		$data = str_replace('*',"",$data);
		$data = str_replace('[',"",$data);
		$data = str_replace(']',"",$data);
		$data = str_replace('{',"",$data);
		$data = str_replace('}',"",$data);
		$data =  stripslashes($data);
		$data = strip_tags($data);
		$data = trim($data);
		$data = html_entity_decode($data);
		$data = mysqli_real_escape_string($con, $data);
		$data =  htmlspecialchars($data);
		return $data;
	}
?>