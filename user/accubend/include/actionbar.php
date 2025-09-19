<?php
include("../../../connection/connection.php");
$sql_select_new = "
					SELECT 
					  c.* 
					FROM
					  control_number c 
					  LEFT JOIN so_number s 
						ON c.so_number = s.so_number 
					  LEFT JOIN item i ON 
					  c.`item_number` = i.`item_number` AND c.`so_number` = i.`so_number`  
					WHERE (c.rcvd_by = '' 
						OR c.rcvd_by IS NULL) 
					  AND c.is_approved = 'yes' 
					  AND s.status = 'pending' 
					  AND i.`status` = 'pending'
					  AND is_rush = 0 
					GROUP BY c.ctrl_num 


				  ";
$result = mysqli_query($con, $sql_select_new);
$count = mysqli_num_rows($result);
echo $count;			
     