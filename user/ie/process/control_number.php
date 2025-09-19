<?php
session_start();
date_default_timezone_set("Asia/Manila");
if(isset($_SESSION['username'])&&$_SESSION['department']=="ie"){
	include("../../../connection/connection.php");
	include("../include/function.php");
	function __autoload($class_name){
		include '../../class/class.'.$class_name.'.php';
			
	}
	$today = date("Y-m-d H:i:s");
	$process = cleanVariable($con,$_POST['process']);
	$user = cleanVariable($con,$_SESSION['id']);
	switch($process){
		case 1:
			if(isset($_POST['dateneeded'])){
				$dateneeded = cleanVariable($con,$_POST['dateneeded']);
				$ctrl_number = $_POST['ctrl_number'];
				
				foreach($ctrl_number as $ctrl){
					$sql = "UPDATE control_number  set date_needed = '$dateneeded' WHERE ctrl_num = '$ctrl'";
					if($con->query($sql)){
						echo 1;
					}
						
				}
			}
			
		break;
		case 2:
			if(isset($_POST['mdl_ctrlnum'])&&isset($_POST['mdl_date'])){
				$mdl_ctrlnum = cleanVariable($con,$_POST['mdl_ctrlnum']);
				$mdl_date = cleanVariable($con,$_POST['mdl_date']);
				
				$sql = "UPDATE control_number  set date_needed = '$mdl_date' WHERE ctrl_num = '$mdl_ctrlnum'";
				if($con->query($sql)){
					echo 1;
				}
				
			}
		break;
		
	}
}
?>