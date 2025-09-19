<?php
include("../../../connection/connection.php");
$sql_select_new = 
				"
					SELECT 
					  c.ctrl_num 
					FROM
					  control_number c
					LEFT JOIN item i ON 
					  c.`so_number` = i.`so_number` AND c.`item_number` = i.`item_number`
					WHERE c.is_approved = 'no' 
					  AND c.is_Disapprove = 'no' 
					  AND c.is_rush = '0' 
					  AND c.date_needed != '' 
					  AND i.`status` = 'pending'
					GROUP BY c.ctrl_num  



				";
$result = mysqli_query($con, $sql_select_new);
$counter = mysqli_num_rows($result);
echo $counter;
       