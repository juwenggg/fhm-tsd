<?php
require '../connection/connection.php';
header('Content-Type: application/json');

try {
    $pdo = new PDO("mysql:host=$servername;dbname=$db", $username, $pw);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    $so_number = $_POST['so_number'] ?? '';
    
    if ($so_number) {
        $stmt = $pdo->prepare("SELECT item_number, item_qty, unit_of_pcs, panel_name FROM item_bom_header WHERE so_number = :so_number 
              ORDER BY item_number";");
        $stmt->execute([$so_number]);
        $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode($items);
    } else {
        echo json_encode([]);
    }
} catch (PDOException $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>
