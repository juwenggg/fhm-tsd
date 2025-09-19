<?php
	session_start();
	include("../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="admin"){
		if(isset($_POST['mdl_sonum'])&&isset($_POST['mdl_sonumber'])){
			$sonum =  stripslashes($_POST['mdl_sonum']);
			$mdl_sonumber = stripslashes($_POST['mdl_sonumber']);
			$sonum = mysqli_real_escape_string($con, $sonum);
			$sql_checkSo = "UPDATE so_number set so_number = '$sonum' WHERE so_number = '$mdl_sonumber' ";
			$qry = mysqli_query($con,$sql_checkSo);
			if($qry){
				echo 1;
			}
			
		}
	}		
		
	

