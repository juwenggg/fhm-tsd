<?php
include("../../../connection/connection.php");
$sql_rush = "
			SELECT 
			  c.ctrl_num 
			FROM
			  control_number c
			LEFT JOIN item i ON 
			  c.`so_number` = i.`so_number` AND c.`item_number` = i.`item_number`
			WHERE c.is_approved = 'no' 
			  AND c.is_Disapprove = 'no' 
			  AND c.is_rush = '1' 
			  AND c.date_needed != '' 
			  AND i.`status` = 'pending'
			GROUP BY c.ctrl_num   ";
$result = mysqli_query($con, $sql_rush);
$count = mysqli_num_rows($result);
echo $count;
       