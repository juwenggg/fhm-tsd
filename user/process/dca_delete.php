<?php 
date_default_timezone_set('Asia/Manila');
session_start();
include("../../connection/connection.php");
if(isset($_SESSION['username'])&&$_SESSION['department']=="tsd"){
	$date_insert=date('Y-m-d H:i:s');
	$user_id=$_SESSION['id'];
	$list = $_POST['list'];
	$so_num=$_POST['so_number'];
	if(count($list)>0){  
         foreach($list as $row){
            $sql=mysqli_query($con,"DELETE FROM dca_history where dca_id = '$row'");
        }
      
      
    }

}
?>