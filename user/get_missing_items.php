<?php
session_start();
include("../connection/connection.php");
if ($_SESSION['department'] == "tsd") {
    $userId = $_SESSION['id'];
    
    // Check if this is an AJAX request for the count only
    if(isset($_GET['count_only']) && $_GET['count_only'] == 1) {
        $count_query = "
        SELECT 
            COUNT(DISTINCT mm.id) as total_count
        FROM 
            missing_materials AS mm
        LEFT JOIN 
            qa_header ON mm.qa_header_id = qa_header.id
        LEFT JOIN 
            item_boc_header ON qa_header.so_number = item_boc_header.so_number
        WHERE 
            mm.report_to = '1'
            AND item_boc_header.assigned_to = $userId
        ";
        $count_result = mysqli_query($con, $count_query);
        $count_row = mysqli_fetch_assoc($count_result);
        echo $count_row['total_count'];
        exit;
    }
    
    // Get count per user ID
    $user_count_query = "
    SELECT 
        item_boc_header.assigned_to as user_id,
        COUNT(DISTINCT mm.id) as user_count
    FROM 
        missing_materials AS mm
    LEFT JOIN 
        qa_header ON mm.qa_header_id = qa_header.id
    LEFT JOIN 
        item_boc_header ON qa_header.so_number = item_boc_header.so_number
    WHERE 
        mm.report_to = '1'
    GROUP BY 
        item_boc_header.assigned_to
    ";
    $user_count_result = mysqli_query($con, $user_count_query);
    $user_counts = array();
    while ($count_row = mysqli_fetch_assoc($user_count_result)) {
        $user_counts[$count_row['user_id']] = $count_row['user_count'];
    }
    
    // Original query for table data
    $query = "
    SELECT 
        qa_header.so_number,
        item.item_number,
        item_category.category,
        mm.description,
        mm.qty,
        mm.remarks,
        IF(u.department = 'GPRO', 
           CONCAT('G-', fpft_header.fpft_number), 
           CONCAT('S-', fpft_header.fpft_number)) AS fpft_number,
        qa_header.report_to,
        qa_header.id,
        fpft_header.fpft_number AS ctrl_num,
        mm.date_reported,
        fpft_header.fpft_number
    FROM 
        missing_materials AS mm
    LEFT JOIN 
        item ON mm.item_id = item.item_id
    LEFT JOIN 
        item_category ON mm.category_id = item_category.id
    LEFT JOIN 
        qa_header ON mm.qa_header_id = qa_header.id
    LEFT JOIN 
        fpft_header ON qa_header.fpft_id = fpft_header.id
    LEFT JOIN 
        user AS u ON fpft_header.prepared_by = u.user_id
    LEFT JOIN 
        item_boc_header ON qa_header.so_number = item_boc_header.so_number
    WHERE 
        mm.report_to = '1'
        AND item_boc_header.assigned_to = $userId
    GROUP BY
        mm.id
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
            $date_reported = $row['date_reported'];
            $fpft_number = $row['fpft_number'];
            
            echo "<tr class='data-row' data-so-number='{$so_number}'>";
            echo "<td style='text-align: center;'>{$so_number}</td>";
            echo "<td style='text-align: center;'>{$item_number}</td>";
            echo "<td>{$category}</td>";
            echo "<td>{$description}</td>";
            echo "<td style='color:green; text-align: center;'>{$qty}</td>";
            echo "<td>{$remarks}</td>";
            echo "<td>" . date('m/d/Y', strtotime($date_reported)) . "</td>";
            echo "<td style='display:none;'>{$ctrl_num}</td>";
            echo "<td style='text-align:center;'><button type='button' class='btn btn-success completed-btn'>Completed</button></td>";
            echo "<td style='display:none;'>{$fpft_number}</td>";
            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='8' style='text-align:center;'>No missing items found</td></tr>";
    }
    
    // Make user counts available to JavaScript if needed
    echo "<script>var userMissingCounts = " . json_encode($user_counts) . ";</script>";
}
?>