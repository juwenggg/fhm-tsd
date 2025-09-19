<?php
	session_start();
	include("../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="admin"){
		if(isset($_POST['edit_sonum'])&&isset($_POST['edit_sodate'])&&isset($_POST['select_cust'])&&isset($_POST['select_proj'])){
			$edit_sonum =  stripslashes($_POST['edit_sonum']);
			$edit_sodate = stripslashes($_POST['edit_sodate']);
			$select_cust = stripslashes($_POST['select_cust']);
			$select_proj = stripslashes($_POST['select_proj']);
			$sql_checkSo = "UPDATE so_number set prject_name = '$select_proj', cust_name = '$select_cust', so_date = '$edit_sodate' WHERE so_number = '$edit_sonum' ";
			$qry = mysqli_query($con,$sql_checkSo);
			if($qry){
				echo 1;
			}
			
		}
	}		
		
	

