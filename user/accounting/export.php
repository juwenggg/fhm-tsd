<?php
// Connection 

$conn=mysql_connect('localhost','root','@dm1n1str@tor');
$db=mysql_select_db('fhe_db',$conn);

$filename = "billed.xls"; // File Name
// Download file
header("Content-Disposition: attachment; filename=\"$filename\"");
header("Content-Type: application/vnd.ms-excel");
$user_query = mysql_query("SELECT 
/*si.*,
dr.*,
so.*,
i.`unit_price`
*/

so.`so_number` AS 'SALES ORDER NUMBER',
so.`so_date` AS 'SALES ORDER DATE',
so.`cust_name` AS 'CUSTOMER NAME',
so.`prject_name` AS 'PROJECT NAME',
i.`item_number` AS 'ITEM NUMBER',
i.`unit_price` AS 'UNIT PRICE',
dr.`dr_qty` AS 'DR Quantity',
dr.`dr_number` AS 'DR NUMBER',
dr.`dr_date` AS 'DR DATE'  ,
si.`si_number` AS 'INVOICE NUMBER'

FROM
sales_invoice si 
LEFT JOIN delivery_receipt dr 
  ON si.`dr_number` = dr.`dr_number` 
LEFT JOIN so_number so 
  ON si.`so_number` = so.`so_number` 
LEFT JOIN item i 
ON dr.`so_number` = i.`so_number` AND dr.`item_number` = i.`item_number`  
GROUP BY dr.`dr_number` ");
// Write data to file
$flag = false;
while ($row = mysql_fetch_assoc($user_query)) {
    if (!$flag) {
        // display field/column names as first row
        echo implode("\t", array_keys($row)) . "\r\n";
        $flag = true;
    }
    echo implode("\t", array_values($row)) . "\r\n";
}
?>