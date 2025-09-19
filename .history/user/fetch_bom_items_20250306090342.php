<?php
require 'db_connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['so_number'])) {
    $soNumber = $_POST['so_number'];
    
    try {
        $stmt = $pdo->prepare("
            SELECT 
                h.item_number,
                h.panel_name,
                h.bom_qty,
                b.type,
                b.model,
                b.ord_code,
                b.description,
                b.brand,
                b.qty
            FROM item_bom_header h
            JOIN item_bom_body b ON h.id = b.bom_header_id
            WHERE h.so_number = ?
        ");
        
        $stmt->execute([$soNumber]);
        $items = $stmt->fetchAll(PDO::FETCH_ASSOC);

        header('Content-Type: application/json');
        echo json_encode([
            'status' => 'success',
            'items' => $items
        ]);
    } catch (PDOException $e) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Database error: ' . $e->getMessage()
        ]);
    }
} else {
    echo json_encode([
        'status' => 'error',
        'message' => 'Invalid request'
    ]);
}
?>