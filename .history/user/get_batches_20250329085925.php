<?php
// get_batches.php
require '../connection/connection.php';
header('Content-Type: application/json');

try {
    $pdo = new PDO("mysql:host=$servername;dbname=$db", $username, $pw);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $so_number = $_POST['so_number'] ?? '';
    $staff_id = $_POST['staff_id'] ?? '';

    // Fetch current and historical batches
    $stmt = $pdo->prepare("
        SELECT batch, 0 AS is_history
        FROM item_boc_body b
        JOIN item_boc_header h ON b.header_id = h.id
        WHERE h.so_number = :so_number
        AND h.assigned_to = :staff_id
        UNION ALL
        SELECT batch, 1 AS is_history
        FROM boc_batch_history bh
        JOIN item_boc_header h ON bh.boc_header_id = h.id
        WHERE h.so_number = :so_number
        AND h.assigned_to = :staff_id
        ORDER BY batch
    ");
    
    $stmt->execute([
        ':so_number' => $so_number,
        ':staff_id' => $staff_id
    ]);
    
    $batches = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode(['success' => true, 'batches' => $batches]);

} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>