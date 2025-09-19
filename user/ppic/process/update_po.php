<?php
	/*session_start();
	include("../../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="ppic"){
		if(isset($_POST['mdl_ponumber'])&&isset($_POST['mdl_ponum'])&&isset($_POST['mdl_etac'])){
			$mdl_ponumber = $_POST['mdl_ponumber'];
			$mdl_ponum = $_POST['mdl_ponum'];
			$stats = $_POST['stats'];
			$mdl_remarks = $_POST['mdl_remarks'];
			$mdl_etac = $_POST['mdl_etac'];
			$sql = "update po_number set po_number = '$mdl_ponum',po_dueDate = '$mdl_etac',remarks = '$mdl_remarks',status = '$stats' WHERE po_number = '$mdl_ponumber'";
			$result = mysqli_query($con,$sql);
			if($result){
				echo 1;
			}
		}
	}*/
	
	
	session_start();
	include("../../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="ppic"){
		if(isset($_POST['item'])){
			$list=$_POST['item'];
			foreach($list as $row){
				$mdl_ponumber = $row['mdl_ponumber'];
				$mdl_ponum = $row['mdl_ponum'];
				$stats = $row['stats'];
				$mdl_remarks = $row['mdl_remarks'];
				$mdl_etac = $row['mdl_etac'];
				$sql = "update po_number set po_number = '$mdl_ponum',po_dueDate = '$mdl_etac',remarks = '$mdl_remarks',status = '$stats' WHERE po_number = '$mdl_ponumber'";
				$result = mysqli_query($con,$sql);
			}
			if($result){
				echo 1;
			}
		}
	}

