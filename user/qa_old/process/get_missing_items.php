<?php
session_start();
include("../../../connection/connection.php");

// Get the SO number and item number from the POST request
$so_number = $_POST['so_number'];
$item_number = $_POST['item_number'];

// Query for table data
$query = "
SELECT 
    qa_header.so_number,
    item.item_number,
    item_category.category,
    mm.description,
    mm.qty,
    mm.remarks,
    IF(u.department = 'GPRO', 
       CONCAT('G-', item_part_header.fpft_number), 
       CONCAT('S-', item_part_header.fpft_number)) AS fpft_number,
    qa_header.report_to,
    qa_header.id,
    item_part_header.fpft_number AS ctrl_num
FROM 
    missing_materials AS mm
LEFT JOIN 
    item ON mm.item_id = item.item_id
LEFT JOIN 
    item_category ON mm.category_id = item_category.id
LEFT JOIN 
    qa_header ON mm.qa_header_id = qa_header.id
LEFT JOIN 
    item_part_header ON qa_header.fpft_id = item_part_header.id
LEFT JOIN 
    user AS u ON item_part_header.prepared_by = u.user_id
    WHERE 
        qa_header.status = 'FOR_CHECKING'
        AND qa_header.so_number = '$so_number'
        AND item.item_number = '$item_number'
        AND qa_header.report_to = ''
        AND mm.qa_header_id IN (
            SELECT id FROM qa_header WHERE fpft_id IN (
                SELECT id FROM item_part_header
                )
        )
    ORDER BY 
        mm.id DESC;
";

$result = mysqli_query($con, $query);

if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $so_number = $row['so_number'];
        $item_number = $row['item_number'];
        $category = $row['category'];
        $description = $row['description'];
        $qty = $row['qty'];
        $remarks = $row['remarks'];
        $ctrl_num = $row['ctrl_num'];

        echo "<tr class='data-row' data-so-number='{$so_number}'>";
        echo "<td style='text-align: center;'><input type='checkbox' id='selected-missing' name='selected-missing'/></td>";
        echo "<td style='text-align: center;'>{$so_number}</td>";
        echo "<td style='text-align: center;'>{$item_number}</td>";
        echo "<td style='text-align: center;'>{$row['fpft_number']}</td>";
        echo "<td>{$category}</td>";
        echo "<td>{$description}</td>";
        echo "<td style='color:green; text-align: center;'>{$qty}</td>";
        echo "<td>{$remarks}</td>";
        echo "<td style='display:none;'>{$ctrl_num}</td>";
        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='8' style='text-align:center;'>No missing items found for this SO and item number</td></tr>";
}
?>