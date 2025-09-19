<?php
	session_start();
	include("../../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="ppic"){
							$sql = "
									SELECT 
											  b.*,
											  s.prject_name,
											  s.cust_name,
											  i.`item_type`,
											  i.`delivery_date`,
											  u.`username` 
											FROM
											  boc b 
											  LEFT JOIN so_number s 
												ON b.so_number = s.so_number 
											  LEFT JOIN item i 
												ON b.`so_number` = i.`so_number` 
												AND b.`item_number` = i.`item_number` 
											  LEFT JOIN USER u 
												ON b.`boc_user` = u.`user_id` 
											WHERE b.is_accept = 'yes' 
											  AND isAdd_Dec = 'no' 
											  AND s.status = 'pending' and  b.`is_moCreated` = 'no'
								";
							$result = $con->query($sql);
							$count = mysqli_num_rows($result);
							$i=0;
							if($result->num_rows>0){
								
								while($row = $result->fetch_assoc()){
									if($row['item_type']=='m'){
										$i++;
									}
								}
								
								
							}
							$sql = "
											SELECT 
											  b.*,
											  s.prject_name,
											  s.cust_name,
											  i.`item_type`,
											  i.`delivery_date`,
											  u.`username` 
											FROM
											  bom b 
											  LEFT JOIN so_number s 
												ON b.so_number = s.so_number 
											  LEFT JOIN item i 
												ON b.`so_number` = i.`so_number` 
												AND b.`item_number` = i.`item_number` 
											  LEFT JOIN USER u 
												ON b.`bom_user` = u.`user_id` 
											WHERE b.is_accept = 'yes' 
											  AND isAdd_Dec = 'no' 
											  AND s.status = 'pending'  and  b.`is_moCreated` = 'no'
								";
							$result = $con->query($sql);
							$count = mysqli_num_rows($result);
							$j=0;
							if($result->num_rows>0){
								
								while($row = $result->fetch_assoc()){
									if($row['item_type']=='m'){
										$j++;
									}
								}
								
							}
							
							
							
							echo $i+$j;
	}
