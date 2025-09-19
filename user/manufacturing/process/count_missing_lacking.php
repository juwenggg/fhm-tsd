<?php
session_start();
include("../../../connection/connection.php");

// Count for missing materials
$query1 = "SELECT COUNT(*) as count1 FROM missing_materials mm 
           LEFT JOIN qa_header qa ON mm.qa_header_id = qa.id 
           WHERE qa.status = 'FOR_CHECKING' 
           AND qa.report_to = '1' 
           AND qa.fpft_id IS NOT NULL";
$result1 = mysqli_query($con, $query1);
$row1 = mysqli_fetch_assoc($result1);
$count1 = $row1['count1'];

// Count for items passed with lacking quantity
$query2 = "SELECT COUNT(*) as count2 FROM qa_body qb 
           JOIN qa_header qh ON qb.qa_header_id = qh.id 
           WHERE qb.testing_status = 'PASSED WITH LACKING' 
           AND qh.report_to = '1'
           AND (qb.qty_required - qb.qty_received) != 0";
$result2 = mysqli_query($con, $query2);
$row2 = mysqli_fetch_assoc($result2);
$count2 = $row2['count2'];

// Calculate total notifications
$total_notifications = $count1 + $count2;

// Return the total count
echo $total_notifications;
?>