<?php
	session_start();
	include("../../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="accubend"||$_SESSION['department']=="accubend1"){
		
		$sql = "
			SELECT 
			  r.`control_number`,
			  r.`so_number`,
			  c.items 
			FROM
			  receiving r 
			  LEFT JOIN 
				(SELECT 
				  c.`ctrl_num`,
				  c.`so_number`,
				  GROUP_CONCAT(c.`item_number`) AS items 
				FROM
				  control_number c 
				GROUP BY c.`ctrl_num`) AS c 
				ON r.`control_number` = c.ctrl_num 
			WHERE R.`receive_date` IS NULL 
			GROUP BY r.`control_number` 
		";
		
		$query = $con->query($sql);
		$count = $query->num_rows;
		$array_unreceived = array();
		if($count!=0){
			while($row = $query->fetch_assoc()){
				$data = array();
				$data[] = $row['control_number'];
				$data[] = $row['so_number'];
				$data[] = $row['items'];
				$array_unreceived[] = $data;
			}
			$json_data = array("array_unreceived" => $array_unreceived);
					
			echo json_encode($json_data);	
		}
		
	}	  
		
		
		
		
		
		