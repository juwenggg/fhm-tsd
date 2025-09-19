<?php
session_start();
date_default_timezone_set('Asia/Manila');
include("../../../connection/connection.php");
if(isset($_SESSION['username'])&&$_SESSION['department']=="qa"){

$sql = "SELECT 
				so.so_number, 
				item.item_number, 
				iph.fpft_number, 
				iph.qty_completed,
				item.qty,
				u.user_id,
				u.fullname,
				iph.date_prepared,
				item.panel_desc,
				iph.id
				FROM 
					so_number AS so
				LEFT JOIN 
					item ON so.so_number = item.so_number
				LEFT JOIN 
					item_part_header AS iph ON item.item_id = iph.item_id
				LEFT JOIN 
					user AS u ON iph.prepared_by = u.user_id 
                WHERE is_fpft_created = 'yes'
                ORDER BY fpft_number ASC";
$result = $con->query($sql);

$tableData = array();
if($result->num_rows > 0){
    while ($row = $result->fetch_assoc()) {

          $tableData[] = array(
            "col1" => $row["so_number"],
            "col2" => $row["item_number"],
            "col3" => $row["fpft_number"],
            "col4" => $row["qty"],
            "col5" => $row["qty_completed"],
            "col6" => $row["fullname"],
            "col7" => date('m/d/Y', strtotime($row["date_prepared"])),
			"col8" => $row["id"],
        );

    }
}
header('Content-Type: application/json');//new addeed
// Return the table data in JSON format
echo json_encode($tableData);

}