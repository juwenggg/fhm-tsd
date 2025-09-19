<?php
require '../connection/connection.php';

header('Content-Type: application/json');

try {
    $pdo = new PDO("mysql:host=$servername;dbname=$db", $username, $pw);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $so_number = $_POST['so_number'] ?? '';
    
    // Fetch BOM header details
    $stmt = $pdo->prepare("SELECT prject_name, cust_name FROM so_number WHERE so_number = :so_number");
    $stmt->execute(['so_number' => $so_number]);
    $salesOrderDetails = $stmt->fetch(PDO::FETCH_ASSOC);

    // Fetch BOM items
    $stmt = $pdo->prepare("
        SELECT h.id as header_id, h.*, b.*,
        h.bom_qty as header_bom_qty, 
        b.qty as body_qty,
        b.id as body_id, 
        FROM item_bom_header h
        JOIN item_bom_body b ON h.id = b.bom_header_id
        WHERE h.so_number = :so_number
        ORDER BY b.type, b.description
    ");
    $stmt->execute(['so_number' => $so_number]);
    $items = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Fetch latest addendum records
    $stmt = $pdo->prepare("
        SELECT bad.* 
        FROM bom_add_deduc bad
        INNER JOIN (
            SELECT bom_body_id, MAX(id) as max_id 
            FROM bom_add_deduc 
            GROUP BY bom_body_id
        ) latest ON bad.id = latest.max_id
        WHERE bad.bom_header_id IN (
            SELECT id FROM item_bom_header WHERE so_number = :so_number
        )
    ");
    $stmt->execute(['so_number' => $so_number]);
    $latestAddendums = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $addendumMap = [];
    foreach ($latestAddendums as $addendum) {
        $addendumMap[$addendum['bom_body_id']] = $addendum;
    }

    echo json_encode([
        'success' => true,
        'so_number' => $salesOrderDetails,
        'items' => $items,
        'addendums' => $addendumMap
    ]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>