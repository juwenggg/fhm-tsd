<?php
	session_start();
	date_default_timezone_set("Asia/Manila");
	include("../../../connection/connection.php");
	include("../../include/function.php");
	function myAutoloader($class_name){
		include '../../class/class.'.$class_name.'.php';
			
	 }
	if(isset($_SESSION['username'])&&$_SESSION['department']=="warehouse"){
		$user = cleanVariable($con,$_SESSION['id']);
		$today = date("Y-m-d H:i:s");
		$isvalid = 0;
		$process = cleanVariable($con,$_POST['process']);
		switch($process){
			case 1:	
				$sql = "
						SELECT 
							s.`so_number`,
							s.`so_date`,
							s.`cust_name`,
							s.`prject_name`,
							mt.`item_number`,
							mt.`Status_Start_Date`,
							i.`qty`,
							i.`prod_line`,
							i.`panel_desc`,
							cl.`category_name` 
						FROM
							merchandising_task mt 
							LEFT JOIN department d 
							ON mt.department_id = d.`Dept_id` 
							LEFT JOIN so_number s 
							ON mt.`so_number` = s.`so_number` 
							LEFT JOIN item i 
							ON mt.`so_number` = i.`so_number` 
							AND mt.`item_number` = i.`item_number` 
							LEFT JOIN category_lvl cl 
							ON mt.`Category_Id` = cl.`categoryID` 
						WHERE mt.`Department_Id` = 4 
							AND mt.`Status` != 'completed' 
							AND mt.`Status_Start_Date` != '0000-00-00' 
							AND s.`status` = 'pending' 
							AND i.`status` = 'pending' 
							   ";
						$query = mysqli_query($con,$sql);
						$count = mysqli_num_rows($query);
						$i = 0;
						if($count!=0){	
							while($row = mysqli_fetch_assoc($query)){
									$i++;
							}
						}
						echo $i;
			break;	
			case 2:	
				$sql = "
								SELECT 
								  mr.`so_number`,
								  s.`cust_name`,
								  s.`prject_name`,
								  mr.`item_number`,
								  i.`prod_line`,
								  i.`panel_desc`,
								  IFNULL(SUM(mr.`qty_released`), 0) AS qty_released ,
								  IFNULL(mqa.qty_allocated,0) AS qty_allocated
								FROM
								  merchandising_released mr 
								  LEFT JOIN so_number s 
									ON mr.`so_number` = s.`so_number` 
								  LEFT JOIN item i 
									ON mr.`item_number` = i.`item_number` 
									AND mr.`so_number` = i.`so_number` 
								  LEFT JOIN 
									(SELECT 
									  mqa.`so_number`,
									  mqa.`item_number`,
									  IFNULL(SUM(mqa.`qty`), 0) AS qty_allocated 
									FROM
									  merchandising_qty_allocation mqa 
									GROUP BY mqa.`item_number`,
									  mqa.`so_number`) mqa
									  ON mr.`so_number` = mqa.so_number AND mr.`item_number` = mqa.item_number
								WHERE s.`status` = 'pending' 
								  AND i.`status` = 'pending' 
								GROUP BY mr.`so_number`,
								  mr.`item_number` 
								
							   ";
						$query = mysqli_query($con,$sql);
						$count = mysqli_num_rows($query);
						$i = 0;
						if($count!=0){	
							while($row = mysqli_fetch_assoc($query)){
								if($row['qty_released']!=$row['qty_allocated']){
									$i++;
								}
							}
						}
						echo $i;
			break;	
			
			
			
		}
		
		
		
	
		
		
		
		
		
		
	}

?>
