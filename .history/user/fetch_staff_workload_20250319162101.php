<?php
require '../connection/connection.php';

header('Content-Type: application/json');

$soNumber = $_POST['so_number'] ?? '';

try {
    $pdo = new PDO("mysql:host=$servername;dbname=$db", $username, $pw);
    $stmt = $pdo->prepare("
        SELECT 
            u.fullname AS staff_name,
            COUNT(ibh.id) AS assigned_items,
            ibh.so_number AS assigned_so,
            ibh.status
        FROM item_boc_header ibh
        JOIN user u ON ibh.assigned_to = u.user_id
        WHERE ibh.so_number = :so_number
        GROUP BY ibh.assigned_to
    ");
    $stmt->execute([':so_number' => $soNumber]);
    $workloads = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode(['success' => true, 'data' => $workloads]);

} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}