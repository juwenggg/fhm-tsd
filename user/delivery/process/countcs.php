<?php
session_start();
if (isset($_SESSION['username']) && $_SESSION['department'] == "delivery") {
	include("../../../connection/connection.php");
	$sql = "
			SELECT 
				mt.*
			FROM
				merchandising_task mt 
				left join department d 
				on mt.`Department_Id` = d.`Dept_id` 
				LEFT JOIN so_number s 
				ON mt.`so_number` = s.`so_number` 
				LEFT JOIN item i 
				ON mt.`so_number` = i.`so_number` 
				AND mt.`item_number` = i.`item_number` 
				LEFT JOIN category_lvl cl 
				ON mt.`Category_Id` = cl.`categoryID` 
				left join 
				(SELECT 
					mq.`so_number`,
					mq.`item_number`,
					sum(mq.`qty`) as total_qa ,
					MIN(mq.`qa_date`) as qa_date
				FROM
					mer_qa mq 
				GROUP BY mq.`so_number`,
					mq.`item_number`) mq 
				on mt.`so_number` = mq.so_number 
				and mt.`item_number` = mq.item_number 
				LEFT JOIN 
				(SELECT 
					md.`so_number`,
					md.`item_number`,
					sum(md.`qty`) as total_dr 
				FROM
					merchandising_dr md 
				group by md.`so_number`,
					md.`item_number`) mdr 
				on mt.`so_number` = mdr.so_number 
				and mt.`item_number` = mdr.item_number 
			where mt.`Department_Id` = 6 
				and mt.`Status_Start_Date` != '0000-00-00' 
				and mt.`Status` != 'Completed' 
								";
	$result = $con->query($sql);
	$count = mysqli_num_rows($result);
	$i = 0;
	if ($result->num_rows > 0) {
		while ($row = $result->fetch_assoc()) {
			if ($row['total_qa'] != $row['total_dr']) {
				$i++;
			}
		}
	}
	echo $i;
}
