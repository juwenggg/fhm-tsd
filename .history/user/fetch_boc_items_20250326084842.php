<?php
// fetch_boc_items.php
require '../connection/connection.php';

header('Content-Type: application/json');

try {
    $pdo = new PDO("mysql:host=$servername;dbname=$db", $username, $pw);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $so_number = $_POST['so_number'] ?? '';
    
    // Fetch distinct BOC items that are not assigned
    $stmt = $pdo->prepare("
        SELECT DISTINCT boc_item_no 
        FROM item_boc_header 
        WHERE so_number = :so_number 
        AND assigned_to IS NULL  -- Exclude assigned items
        ORDER BY boc_item_no
    ");
    $stmt->execute(['so_number' => $so_number]);
    $items = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        'success' => true,
        'items' => $items
    ]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>