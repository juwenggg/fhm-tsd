<?php
	session_start();
	include("../../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="ppic"){


		$sql_checkSo = "
						SELECT 
						  b.*,
						  s.prject_name,
						  s.cust_name ,
						  i.`item_type`
						FROM
						  boc b 
						  LEFT JOIN so_number s 
							ON b.so_number = s.so_number 
						  LEFT JOIN item i 
						   ON b.`so_number` = i.`so_number` AND b.`item_number` = i.`item_number`  
						WHERE b.is_accept = 'no' 
						  AND isAdd_Dec = 'no' 
						  AND s.status = 'pending' 
								
		
		
						";
		$result = mysqli_query($con,$sql_checkSo);
		if($result->num_rows>0){
			$i =0 ;
			while($row = $result->fetch_assoc()){
				if($row['item_type']!='m'){
					$i++;
				}
			}
			echo $i;
		}else{
			echo 0;
		}
	}

