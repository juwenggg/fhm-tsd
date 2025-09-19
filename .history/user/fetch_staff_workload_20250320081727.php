<?php
// fetch_staff_workload.php
require '../connection/connection.php';
header('Content-Type: application/json');

try {
    $pdo = new PDO("mysql:host=$servername;dbname=$db", $username, $pw);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $so_number = $_POST['so_number'] ?? '';
    
    // fetch_staff_workload.php
    $stmt = $pdo->prepare("
    SELECT 
        u.fullname AS staff_name,
        COUNT(ibh.boc_item_no) AS item_count,
        GROUP_CONCAT(ibh.boc_item_no) AS assigned_items,
        ibh.so_number AS assigned_so
    FROM item_boc_header ibh
    JOIN user u ON ibh.assigned_to = u.user_id
    WHERE ibh.so_number = :so_number
    GROUP BY ibh.assigned_to
    ");
    $stmt->execute([':so_number' => $so_number]);
    $workloads = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode(['success' => true, 'workloads' => $workloads]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>