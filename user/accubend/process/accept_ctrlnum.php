<?php
	session_start();
	include("../../../connection/connection.php");
	include("../include/functions.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="accubend"){
		/*if(isset($_POST['e_control_number'])&&isset($_POST['edate'])){
			if(!empty($_POST['e_control_number'])&&!empty($_POST['edate'])){
				if(checkControlIfExist($con,$_POST['e_control_number'])==0){
					$ctrl_number = stripslashes($_POST['e_control_number']);
					$edate = $_POST['edate'];
					$user = $_SESSION['username'];
					$date = date("Y-m-d");
					$data = "no";
					$sql = "UPDATE control_number SET rcvd_by='$user',new_ctrl='$data',date_accepted='$date', isBarcode_Created = '1' WHERE ctrl_num='$ctrl_number'";
					if(mysqli_query($con,$sql)){
						$sql_estimated = "INSERT INTO accubend_estimated_date_finished (control_number, estimated_date) 
											VALUES (?,?)";
						$query_estimated = $con->prepare($sql_estimated);
						$query_estimated->bind_param('ss',$ctrl_number,$edate);
						if($query_estimated->execute()){
							echo 1;
						}
					 }
				}else{
					echo 2;
				}
				 
			}
			
		}*/
		if(isset($_POST['control'])){
			$ctrl_number = stripslashes($_POST['control']);
			$user = $_SESSION['username'];
			$date = date("Y-m-d");
			$data = "no";
			$sql = "UPDATE control_number SET rcvd_by='$user',new_ctrl='$data',date_accepted='$date', isBarcode_Created = '1' WHERE ctrl_num='$ctrl_number'";
			if(mysqli_query($con,$sql)){
				echo 1;
			 }
			
		}
	}
?>

