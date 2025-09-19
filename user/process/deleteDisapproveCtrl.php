<?php
	session_start();
	include("../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="cad"){
		 $ctrl_id =  $_POST['ctrl'];
		 $sql = "Select * from control_number where ctrl_num = '$ctrl_id'";
		 $query  = mysqli_query($con,$sql);
		 $count = mysqli_num_rows($query);
		 if($count!=0){
			$row = mysqli_fetch_row($query);
			unlink("../upload/".$row[3]);
			unlink("../upload_mfg_approved_dwg/".$row[4]);
			if($row[5]!=''){
				unlink("../upload1/".$row[5]);
			}
			unlink("../dxf_file/".$row[6]);
		 }
		 countCtrl($con,$ctrl_id);
		 $sql1= "DELETE FROM control_number WHERE ctrl_num='$ctrl_id'";
		 $query1 = mysqli_query($con,$sql1);
		 if($query1){
			 echo 1;
		 }
	}
	function countCtrl($con,$ctrl_num){
		$sql = "SELECT 
					c.`item_number`,c.`so_number`,
					(SELECT COUNT(c1.ctrl_num) FROM control_number c1 where c1.item_number = c.`item_number` and c1.so_number = c.`so_number` ) as total_ctrl
				FROM
					control_number c
					
				WHERE 
					c.`ctrl_num` = '$ctrl_num'
				";
		$query = mysqli_query($con,$sql);		
		$count = mysqli_num_rows($query);
		if($count!=0){
			while($row = mysqli_fetch_assoc($query)){
				if($row['total_ctrl']<=1){
					$so = $row['so_number'];
					$item = $row['item_number'];
					
					$sql1 = "UPDATE approved_item set isUploaded = 'no' WHERE so_number = '$so' AND item_number = '$item'";
					mysqli_query($con,$sql1);
				}
			}
		}
		
	}	
?>

