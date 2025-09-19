<?php
	session_start();
	include("../../../connection/connection.php");
	 include("../include/functions.php");
	//if(isset($_POST['ctype'])){
		$ctype = $_GET['ctype'];
		
	
		switch($ctype){
			case 1:
				$sql1 = "
						SELECT 
						  c.ctrl_num 
						FROM
						  control_number c
						LEFT JOIN item i 
						ON c.`item_number` = i.`item_number` AND c.`so_number` = i.`so_number`  
						WHERE c.new_ctrl = 'no' 
						  AND c.is_assign = 0 
						  AND i.`status` = 'pending'
						GROUP BY c.ctrl_num 	
					";
				$result1 = mysqli_query($con,$sql1);
				$count1  = mysqli_num_rows($result1);
				echo $count1;
				break;
			case 2:
				$sql2 = "Select is_finished from assign_ctrl WHERE is_finished='no'";
				$result2 = mysqli_query($con,$sql2);
				$count2  = mysqli_num_rows($result2);
				echo $count2;
				break;
			case 3:
				$count3 = 0;
				$sql3 = "SELECT 
						  c.`ctrl_num`,
						  ae.*,
						  s.`so_number`,
						  s.`cust_name`,
						  s.`prject_name`,
						  GROUP_CONCAT(c.item_number) AS item_number,
						  r.total_barcode,
						  r.total_receive 
						FROM
						  accubend_estimated_date_finished ae 
						  LEFT JOIN control_number c 
							ON ae.`control_number` = c.`ctrl_num` 
						  LEFT JOIN so_number s 
							ON c.`so_number` = s.`so_number` 
						  LEFT JOIN 
							(SELECT 
							  r.`control_number`,
							  COUNT(r.`barcode`) AS total_barcode,
							  SUM(IF(r.`receive_date` != '', 1, 0)) AS total_receive 
							FROM
							  receiving r 
							GROUP BY r.`control_number`) r 
							ON c.`ctrl_num` = r.control_number 
						WHERE s.`status` = 'pending' 
						GROUP BY c.`ctrl_num` 
						 ";
				$result_ctrlnum3 = mysqli_query($con,$sql3);
				if(mysqli_num_rows($result_ctrlnum3)>0){
					while($row_so3 = mysqli_fetch_assoc($result_ctrlnum3)){
						$percentage3 = ($row_so3['total_barcode']<1?0:($row_so3['total_receive']/$row_so3['total_barcode'])*100);
						if($percentage3<100){
							if(getDaysRemaining($row_so3['estimated_date'],$percentage3)<=7){
								$count3+=1;
							}
						}
					}
				}
				echo $count3;
				break;
			case 4:
				$sql_checkSo4 = "SELECT c.ctrl_num FROM control_number c LEFT JOIN so_number s ON c.so_number = s.so_number WHERE c.isBarcode_Created = '1' and c.ctrl_num!='' and s.status = 'pending'  GROUP BY c.ctrl_num ";
				$result4 = mysqli_query($con,$sql_checkSo4);
				$row4 = mysqli_num_rows($result4);
				echo $row4;
				break;
			case 5:
				$sql_checkSo5 = "SELECT reject_id FROM reject_history ";
				$result5 = mysqli_query($con,$sql_checkSo5);
				$row5 = mysqli_num_rows($result5);
				echo $row5;
				break;
				
		}
	//}
		 
?>
        