<?php
	session_start();
	include("../../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="qa"){
		$sql = "
					Select 
						c.*,s.*,i.* 
					from 
						fpft AS c 
					LEFT JOIN 
						so_number AS s ON  c.so_number = s.so_number
					left join 
						item AS i 
					ON 
						c.item_number = i.item_number and c.so_number = i.so_number
						
		
				";
				$result = mysqli_query($con,$sql);
				$count = mysqli_num_rows($result);
				$totalFilter = $count; 
				$data = array();
				while($row = mysqli_fetch_assoc($result)){
					$subdata = array(); 
					$subdata[] = $row['so_number'];
					$subdata[] = $row['cust_name'];
					$subdata[] = $row['prject_name'];
					$subdata[] = $row['prod_line'];
					$subdata[] = $row['item_number'];
					$subdata[] = $row['qty'];
					$subdata[] = $row['ctrl_num'].(($row['is_dr']=='no')?'<button id="btn_editctrl'.$row['so_number'].$row['item_number'].$row['ctrl_num'].'" class="btn btn-primary btn-mini pull-right" onclick="editCtrl('."'".$row['so_number']."'".','."'".$row['item_number']."'".','."'".$row['ctrl_num']."'".','."'".$row['fpft_id']."'".')">'.'Edit'.'</button>':'');
					$subdata[] = $row['date_received'];
					$subdata[] = $row['date'];
					
					
					$subdata[] = $row['fpft_actual'];
					
					
					$subdata[] = ucfirst($row['pic']);
					$subdata[] = (($row['is_dr']=='no')?'<button id="btn_edit'.$row['so_number'].$row['item_number'].$row['ctrl_num'].'" class="btn btn-primary btn-mini" onclick="edit('."'".$row['so_number']."'".','."'".$row['item_number']."'".','."'".$row['ctrl_num']."'".')">'.'Edit'.'</button>':'');
				
					$data[] = $subdata;
				}
				$json_data = array("data" => $data);
					
				echo json_encode($json_data);	
					
	}
	
	