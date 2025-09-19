<?php
session_start();
include("../../../connection/connection.php");

// Get the SO number and item number from the POST request
$so_number = $_POST['so_number'];
$item_number = $_POST['item_number'];

// Query for items with PASSED WITH LACKING status
$query = "
SELECT 
    i.so_number AS so_number,
    i.item_number AS item_number,
    iph.fpft_number AS control_number,
    ic.category AS category,
    ipb.description AS description,
    qb.qty_received AS quantity_received,
    (qb.qty_required - qb.qty_received) AS lacking_quantity,
    IF(u.department = 'GPRO', 
       CONCAT('G-', iph.fpft_number), 
       CONCAT('S-', iph.fpft_number)) AS fpft_number,
    iph.fpft_number AS ctrl_num,
    ipb.qty AS required_qty,
    qh.report_to,
    qh.date_reported
FROM 
    fpft_body ipb
    LEFT JOIN qa_body qb ON ipb.material_id = qb.material_id
    LEFT JOIN qa_header qh ON qb.qa_header_id = qh.id
    LEFT JOIN fpft_header iph ON qh.fpft_id = iph.id
    LEFT JOIN item_category ic ON ipb.category_id = ic.id
    LEFT JOIN item i ON iph.item_id = i.item_id
    LEFT JOIN user AS u ON iph.prepared_by = u.user_id
WHERE 
    qb.testing_status = 'PASSED WITH LACKING'
    AND i.so_number = '$so_number'
    AND i.item_number = '$item_number'
    AND qh.report_to = '1'
    AND (qb.qty_required - qb.qty_received) > 0
ORDER BY 
    qh.id DESC;
";

$result = mysqli_query($con, $query);

if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $so_number = $row['so_number'];
        $item_number = $row['item_number'];
        $fpft_number = $row['fpft_number'];
        $category = $row['category'];
        $description = $row['description'];
        $quantity_received = $row['quantity_received'];
        $lacking_quantity = $row['lacking_quantity'];
        $ctrl_num = $row['ctrl_num'];
        $required_qty = $row['required_qty'];
        $report_to = $row['report_to'];
        $date_reported = $row['date_reported'];
        
        echo "<tr class='data-row' data-so-number='{$so_number}'>";
        echo "<td style='text-align: center;'><input type='checkbox' id='selected-lacking' name='selected-lacking'/></td>";
        echo "<td style='text-align: center;'>{$so_number}</td>";
        echo "<td style='text-align: center;'>{$item_number}</td>";
        echo "<td style='text-align: center;'>{$fpft_number}</td>";
        echo "<td>{$category}</td>";
        echo "<td>{$description}</td>";
        echo "<td style='text-align: center;'>{$required_qty}</td>";
        echo "<td style='color:green; text-align: center;'>{$quantity_received}</td>";
        echo "<td style='color:red; text-align: center;'>{$lacking_quantity}</td>";
        echo "<td style='display:none;'>{$ctrl_num}</td>";
        echo "<td>" . date('m/d/Y', strtotime($date_reported)) . "</td>";
        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='8' style='text-align:center;'>No items with WITH LACKING status found</td></tr>";
}
?>