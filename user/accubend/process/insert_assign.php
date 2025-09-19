<?php
	session_start();
	include("../../../connection/connection.php");
	include("../include/functions.php");
	date_default_timezone_set("Asia/Manila");
	 if(isset($_SESSION['username'])&&$_SESSION['department']=="accubend"){
		if(isset($_POST['ctrl_num'])&&isset($_POST['so_num'])&&isset($_POST['person'])&&isset($_POST['machine'])&&isset($_POST['edate'])){
			$ctrl_num = cleanVariable($con,$_POST['ctrl_num']);
			$so_num = cleanVariable($con,$_POST['so_num']);
			$person = cleanVariable($con,$_POST['person']);
			$machine = cleanVariable($con,$_POST['machine']);
			$edate = cleanVariable($con,$_POST['edate']);
			$sheet = cleanVariable($con,$_POST['sheet']);
			$date = date("Y-m-d");
			if(checkControlIfExist($con,$ctrl_num)==0){
				 $sql = "UPDATE control_number SET is_assign = '1' WHERE ctrl_num = '$ctrl_num' and so_number = '$so_num'";
				 if(mysqli_query($con,$sql)){
					$sql_insertitem = "	INSERT INTO assign_ctrl (assign_to, assign_date, ctrl_number, so_number, machine,totalsheet) VALUES ('$person', '$date', '$ctrl_num', '$so_num', '$machine','$sheet')";
					if(mysqli_query($con,$sql_insertitem)){
						$sql_estimated = "INSERT INTO accubend_estimated_date_finished (control_number, estimated_date) 
											VALUES (?,?)";
						$query_estimated = $con->prepare($sql_estimated);
						$query_estimated->bind_param('ss',$ctrl_num,$edate);
						if($query_estimated->execute()){
							echo 1;
						}
					}
				 }
			}else{
				echo "Control number was already exist!";
			}
		}
		
	}
		?>
        