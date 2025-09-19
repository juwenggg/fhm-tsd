<?php
session_start();
include("../../../connection/connection.php");
if (isset($_SESSION['username']) && $_SESSION['department'] == "accounting") {
	$sql_checkSo = "SELECT
						COUNT(DISTINCT mdr.so_number) AS side_num,
						mdr.*,
						i.*,
						mb.*,
						high_amount
					FROM merchandising_dr mdr	
					LEFT JOIN item i ON mdr.so_number = i.so_number
					LEFT JOIN mer_billing mb ON mdr.so_number = mb.so_number
					LEFT JOIN (
						SELECT 
						mdr.so_number,
						mdr.item_number, 
						SUM(mdr.qty * i.unit_price) AS dr_total
						FROM merchandising_dr AS mdr
						JOIN item AS i ON mdr.so_number = i.so_number AND mdr.item_number = i.item_number
						WHERE i.item_type = 'm' AND mdr.is_delivered = 1 AND mdr.is_billed = 0
						GROUP BY mdr.so_number
						) dr_total ON mdr.so_number = dr_total.so_number 
					LEFT JOIN (
					SELECT *,
					SUM(amount) AS high_amount
					FROM
					mer_billing 
					GROUP BY so_number
					) high_amount ON mdr.so_number = high_amount.so_number
					WHERE i.item_type = 'm' AND i.status = 'pending' AND mdr.is_delivered = 1 AND mdr.is_billed = 0 AND i.is_approve = 'yes'

					";
					//AND i.is_approve = 'yes'
					//AND  dr_total < COALESCE(high_amount, 999999) OR dr_total > COALESCE(high_amount, -999999)
					//
					//
	$result = mysqli_query($con, $sql_checkSo);
	$row = mysqli_fetch_row($result);
	echo $row[0];
}
