<?php
	session_start();
	include("../../../connection/connection.php");
	include("../include/functions.php");
	date_default_timezone_set("Asia/Manila");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="accubend"){
		if(isset($_POST['ctrl_num'])&&isset($_POST['so_num'])&&isset($_POST['person'])&&isset($_POST['machine'])&&isset($_POST['edate'])&&isset($_POST['reason'])){
			if(!empty($_POST['ctrl_num'])&&!empty($_POST['so_num'])&&!empty($_POST['person'])&&!empty($_POST['machine'])&&!empty($_POST['edate'])&&!empty($_POST['reason'])){
			
			
				$ctrl_num =  cleanVariable($con,$_POST['ctrl_num']);
				$so_num =  cleanVariable($con,$_POST['so_num']);
				$person =  cleanVariable($con,$_POST['person']);
				$machine =  cleanVariable($con,$_POST['machine']);
				$edate =  cleanVariable($con,$_POST['edate']);
				$reason = cleanVariable($con,$_POST['reason']);
				$sheet = cleanVariable($con,$_POST['sheet']);
				$date = date("Y-m-d");
				
				
				$sql = "UPDATE assign_ctrl set assign_to = '$person',date_reassign = '$date', machine = '$machine' , remarks = '$reason',totalsheet = '$sheet' WHERE ctrl_number = '$ctrl_num'";
				if(mysqli_query($con,$sql)){
					if(checkControlIfExist($con,$ctrl_num)==0){
						$sql_estimated = "INSERT INTO accubend_estimated_date_finished (control_number, estimated_date) 
											VALUES (?,?)";
						$query_estimated = $con->prepare($sql_estimated);
						$query_estimated->bind_param('ss',$ctrl_num,$edate);
						if($query_estimated->execute()){
							echo 1;
						}
					}else{
						$sql_update_e = "UPDATE accubend_estimated_date_finished SET estimated_date = ? WHERE control_number = ?";
						$query_update_e = $con->prepare($sql_update_e);
						$query_update_e->bind_param('ss',$edate,$ctrl_num);
						if($query_update_e->execute()){
							echo 1;
						}
					}
				}
			}
		}
	}
	
		
?>

