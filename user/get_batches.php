<?php
require '../connection/connection.php';
header('Content-Type: application/json');

try {
    $pdo = new PDO("mysql:host=$servername;dbname=$db", $username, $pw);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $so_number = $_POST['so_number'] ?? '';
    $staff_id = $_POST['staff_id'] ?? '';

    // Get current batch
    $currentBatchQuery = $pdo->prepare("
        SELECT MAX(b.batch) AS current_batch
        FROM item_boc_body b
        JOIN item_boc_header h ON b.header_id = h.id
        WHERE h.so_number = :so_number
        AND h.assigned_to = :staff_id
    ");
    $currentBatchQuery->execute([
        ':so_number' => $so_number,
        ':staff_id' => $staff_id
    ]);
    $currentBatchResult = $currentBatchQuery->fetch(PDO::FETCH_ASSOC);
    $currentBatch = $currentBatchResult['current_batch'] ?? 0;

    // Get history batches
    $historyBatchQuery = $pdo->prepare("
        SELECT DISTINCT bh.batch
        FROM boc_batch_history bh
        JOIN item_boc_header h ON bh.boc_header_id = h.id
        WHERE h.so_number = :so_number
        AND h.assigned_to = :staff_id
    ");
    $historyBatchQuery->execute([
        ':so_number' => $so_number,
        ':staff_id' => $staff_id
    ]);
    $historyBatches = $historyBatchQuery->fetchAll(PDO::FETCH_COLUMN, 0);

    // Combine and sort batches
    $allBatches = array_unique(array_merge([$currentBatch], $historyBatches));
    sort($allBatches);

    echo json_encode([
        'success' => true,
        'batches' => $allBatches,
        'currentBatch' => $currentBatch
    ]);

} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>