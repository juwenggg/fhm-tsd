<?php
	session_start();
	include("../../../connection/connection.php");
	if(isset($_SESSION['id'])){
		if($_POST['remarks']!=''){
			$remarks = $_POST['remarks'];
			$ctrl = $_POST['control_number'];
			$user = $_SESSION['id'];
			$date = date('y-m-d');
			
			
			$sql = "UPDATE control_number SET
					is_approved = 'no',
					mfg_approved = NULL,
					mfg_remarks = NULL,
					mfg_approvedBY = NULL,
					mfg_dateapproved = NULL,
					mfg_remarks = '$remarks',
					is_Disapprove = 'yes',
					date_Disapprove = '$date',
					disapproved_By='$user' 
					WHERE ctrl_num = '$ctrl' ";
			if(mysqli_query($con,$sql)){
				echo '1';
			}
		}
	}
	