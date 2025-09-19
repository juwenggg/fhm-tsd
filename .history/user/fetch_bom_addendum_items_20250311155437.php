<?php
require '../connection/connection.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['so_number'])) {
    try {
        $pdo = new PDO("mysql:host=$servername;dbname=$db", $username, $pw);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $stmt = $pdo->prepare("
            SELECT 
                a.id, a.additive, a.deductive, a.bom_new_qty,
                b.type, b.ord_code, b.description, b.brand,
                h.unit_of_pcs
            FROM bom_add_deduc a
            JOIN item_bom_body b ON a.bom_body_id = b.id
            JOIN item_bom_header h ON a.bom_header_id = h.id
            WHERE h.so_number = ?
            ORDER BY a.created_at DESC
        ");
        $stmt->execute([$_POST['so_number']]);
        $items = $stmt->fetchAll(PDO::FETCH_ASSOC);

        echo json_encode(['success' => true, 'items' => $items]);
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
}
?>