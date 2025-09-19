<?php 
date_default_timezone_set('Asia/Manila');
session_start();
$date_insert=date('Y-m-d H:i:s');
$user_id=$_SESSION['id'];
$list = $_POST['list'];
$so_num=$_POST['so_number'];
$date_passed=$_POST['myDate'];
$reason=$_POST['reason'];

	include("../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="tsd"){
        if(count($list)>0){  
            foreach($list as $row){
                
                $sql=mysqli_query($con,"Insert into dca_history (so_number,item_number,date_resubmit,reason,date_input,input_by) values('$so_num','$row','$date_passed','$reason','$date_insert','$user_id')");
            }
        }

    }
?>