<?php
session_start();
include("../../../connection/connection.php");
if (isset($_SESSION['username']) && $_SESSION['department'] == "accounting") {
	$sql1 = "SELECT COUNT(so_number) FROM item  WHERE is_dp_received = 'no' AND item_type = 'm'";
	$result1 = mysqli_query($con, $sql1);
	$row1 = mysqli_fetch_row($result1);

	$a = $row1[0];
	$sql2 = "SELECT 
				COUNT(DISTINCT mdr.so_number) AS side_num,
				mdr.*,
				i.*,
				mb.*,
				high_amount 
				FROM
				merchandising_dr mdr 
				LEFT JOIN item i 
				ON mdr.so_number = i.so_number 
				LEFT JOIN mer_billing mb 
				ON mdr.so_number = mb.so_number 
				LEFT JOIN 
				(SELECT 
					mdr.so_number,
					mdr.item_number,
					SUM(mdr.qty * i.unit_price) AS dr_total 
				FROM
					merchandising_dr AS mdr 
					JOIN item AS i 
					ON mdr.so_number = i.so_number 
					AND mdr.item_number = i.item_number 
				WHERE i.item_type = 'm' 
					AND mdr.is_delivered = 1 
					AND mdr.is_billed = 0 
				GROUP BY mdr.so_number) dr_total 
				ON mdr.so_number = dr_total.so_number 
				LEFT JOIN 
				(SELECT 
					*,
					SUM(amount) AS high_amount 
				FROM
					mer_billing 
				GROUP BY so_number) high_amount 
				ON mdr.so_number = high_amount.so_number 
				WHERE i.item_type = 'm' 
				AND i.status = 'pending' 
				AND mdr.is_delivered = 1 
				AND mdr.is_billed = 0 
				AND i.is_approve = 'yes'
				
";
//	AND i.is_approve = 'yes' 
		//		AND dr_total < COALESCE(high_amount, 999999) 
	//			OR dr_total > COALESCE(high_amount, - 999999)
	$result2 = mysqli_query($con, $sql2);
	$row2 = mysqli_fetch_row($result2);
	$b = $row2[0];
	


	$sql = "
			SELECT 
				md.`merchandising_drid` 
			FROM
				merchandising_dr md 
				LEFT JOIN item i 
				ON md.`so_number` = i.`so_number` 
				AND md.`item_number` = i.`item_number` 
				LEFT JOIN so_number s 
				ON md.`so_number` = s.`so_number` 
				LEFT JOIN 
				(SELECT 
					mt.`so_number`,
					mt.`item_number`,
					cl.`category_name` 
				FROM
					merchandising_task mt 
					LEFT JOIN category_lvl cl 
					ON mt.`Category_Id` = cl.`categoryID` 
				GROUP BY mt.`so_number`,
					mt.`item_number`) mt 
				ON md.`so_number` = mt.so_number 
				AND md.`item_number` = mt.item_number 
			WHERE md.`is_acctg_accepted` = 'no' 
				AND i.`status` = 'pending' 
				AND s.`status` = 'pending'                                          
			";
	$result = $con->query($sql);
	$count = mysqli_num_rows($result);


	$row = $a + $b + $count;
	echo $row;
}
