<?php
	session_start();
	include("../../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="qa"){
		if(isset($_POST['myModalCtrl_ctrl_num'])){
			$myModalCtrl_ctrl_num = $_POST['myModalCtrl_ctrl_num'];
			$ctrl_num = $_POST['ctrl_num'];
			$date = date('y-m-d');
				
			$sql = "UPDATE fpft SET ctrl_num = '$myModalCtrl_ctrl_num' WHERE ctrl_num = '$ctrl_num'";
			if(mysqli_query($con,$sql)){
				echo '1';
			}
		}
	}
	