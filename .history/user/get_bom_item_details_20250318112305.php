<?php
// get_bom_item_details.php
require '../connection/connection.php';
header('Content-Type: application/json');

try {
    $pdo = new PDO("mysql:host=$servername;dbname=$db", $username, $pw);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if (isset($_POST['item_number']) && isset($_POST['so_number'])) {
        $query = "SELECT bom_qty, unit_of_pcs, panel_name 
                  FROM item_bom_header 
                  WHERE item_number = :item_number 
                  AND so_number = :so_number";

        $stmt = $pdo->prepare($query);
        $stmt->execute([
            'item_number' => $_POST['item_number'],
            'so_number' => $_POST['so_number']
        ]);
        
        $details = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($details) {
            echo json_encode(['success' => true, 'details' => $details]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Item not found']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Missing required parameters']);
    }
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>