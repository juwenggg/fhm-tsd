<?php
	session_start();
	include("../../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="ppic"){
							$sql = "
									SELECT 
									  m.*,
									  s.*,
									  i.* ,
									  IFNULL(mr.mr_qty,0) as mr_qty
									FROM
									  mo_number m 
									  LEFT JOIN so_number s 
										ON m.`so_number` = s.`so_number` 
									  LEFT JOIN item i 
										ON m.`item_number` = i.item_number 
										AND m.`so_number` = i.`so_number` 
									  LEFT JOIN 
										(SELECT 
										  mr.`so_number`,
										  mr.`item_number`,
										  SUM(mr.`qty`) AS mr_qty 
										FROM
										  merchandising_rr mr 
										GROUP BY mr.`so_number`,
										  mr.`item_number`) mr 
										ON m.`so_number` = mr.so_number 
										AND m.`item_number` = mr.item_number 
									WHERE s.`status` = 'pending' 
									  AND m.`has_stock` = 'no' 
								";
							$result = $con->query($sql);
							$count = mysqli_num_rows($result);
							$i=0;
							if($result->num_rows>0){
								
								while($row = $result->fetch_assoc()){
									if($row['item_type']=='m'){
										if($row['qty']!=$row['mr_qty']){	
											$i++;
										}
									}
								}
								
							}
							echo $i;
	}
