<?php
	session_start();
	include("../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="cad"){
		 $ctrl_num =  stripslashes($_POST['control_number']);
		 $sql_select_item = "SELECT * FROM control_number WHERE ctrl_num='$ctrl_num'";
		 $result = mysqli_query($con,$sql_select_item);
		 $row = mysqli_fetch_assoc($result);
		 $cad_dwg = $row['dwg'];
		 $dxf_file = $row['dxf_file'];
		 $mfg_dwg = $row['dwg1'];
		 $mfg_dwg_optional = $row['dwg2'];
		 unlink("../upload/".$cad_dwg);
		 unlink("../dxf_file/".$dxf_file);
		 unlink("../upload_mfg_approved_dwg/".$mfg_dwg);
		 if($mfg_dwg_optional!=""||$mfg_dwg_optional!=NULL){
			unlink("../upload1/".$mfg_dwg_optional);
		 }
		 countCtrl($con,$ctrl_num);
		 $sql_deleteItem = "DELETE FROM control_number WHERE ctrl_num='$ctrl_num' ";
		 if(mysqli_query($con,$sql_deleteItem)){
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
