<?php
// get_batches.php
require '../connection/connection.php';
header('Content-Type: application/json');

try {
    $pdo = new PDO("mysql:host=$servername;dbname=$db", $username, $pw);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $so_number = $_POST['so_number'] ?? '';
    $staff_id = $_POST['staff_id'] ?? '';

    $stmt = $pdo->prepare("
        SELECT DISTINCT b.batch 
        FROM item_boc_body b
        JOIN item_boc_header h ON b.header_id = h.id
        WHERE h.so_number = :so_number
        AND h.assigned_to = :staff_id
        ORDER BY b.batch
    ");
    $stmt->execute([
        ':so_number' => $so_number,
        ':staff_id' => $staff_id
    ]);
    $currentBatches = $stmt->fetchAll(PDO::FETCH_COLUMN, 0);

    $resultBatches = [];
    foreach ($currentBatches as $batch) {
        $resultBatches[] = ['value' => $batch, 'text' => 'Batch ' . $batch];
        $resultBatches[] = ['value' => 'history_' . $batch, 'text' => 'Batch ' . $batch . ' (History)'];
    }

    echo json_encode(['success' => true, 'batches' => $resultBatches]);

} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>