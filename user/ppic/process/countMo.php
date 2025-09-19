	<?php
	session_start();
	include("../../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="ppic"){
		$sql_checkSo = "SELECT 
						  i.item_type
						FROM
						  boc b 
						  LEFT JOIN so_number s 
							ON b.so_number = s.so_number 
						  LEFT JOIN item i  
						   ON b.`item_number` = i.`item_number` AND b.`so_number` = i.`so_number`
						WHERE b.is_accept = 'yes' 
						  AND b.isAdd_Dec = 'no' 
						  AND b.is_moCreated = 'no' 
						  AND s.status = 'pending'
						  AND i.status = 'pending'
						and i.`item_type` IS NULL  
						   ";
		$result = $con->query($sql_checkSo);
		//$row = mysqli_fetch_row($result);
		$i = 0;
		while($row = $result->fetch_assoc()){
			if($row['item_type']!='m'){
				$i++;
			}
		}
		
		$boc = $i;
		
		
		
		
		$sql_checkSo1 = "
						SELECT 
						  i.`item_type` 
						FROM
						  bom b 
						  LEFT JOIN so_number s 
							ON b.so_number = s.so_number 
						  LEFT JOIN item i 
							ON b.`item_number` = i.`item_number` 
							AND b.`so_number` = i.`so_number` 
						WHERE b.is_accept = 'yes' 
						  AND b.isAdd_Dec = 'no' 
						  AND b.is_moCreated = 'no' 
						  AND s.status = 'pending' 
						  AND i.status = 'pending'
						  and i.`item_type` IS NULL 
		
		
						";
		$result1 = $con->query($sql_checkSo1);
		//$row1 = mysqli_fetch_row($result1);
		$j = 0;
		while($row1 = $result->fetch_assoc()){
			if($row1['item_type']!='m'){
				$j++;
			}
		}
		$bom = $j;

		if($boc!=0){
			echo $boc;
		}else{
			if($bom!=0){
				echo $bom;
			}else{
				echo 0;
			}
		}
	}
		
		