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
        SELECT DISTINCT batch, 'current' as type 
        FROM item_boc_body
        WHERE header_id IN (
            SELECT id FROM item_boc_header 
            WHERE so_number = :so_number AND assigned_to = :staff_id
        )
        UNION
        SELECT DISTINCT batch, 'history' as type 
        FROM boc_batch_history
        WHERE boc_header_id IN (
            SELECT id FROM item_boc_header 
            WHERE so_number = :so_number AND assigned_to = :staff_id
        )
        ORDER BY batch
    ");
    
    $stmt->execute([
        ':so_number' => $so_number,
        ':staff_id' => $staff_id
    ]);
    
    $batches = $stmt->fetchAll(PDO::FETCH_COLUMN, 0);
    
    echo json_encode(['success' => true, 'batches' => $batches]);

} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>