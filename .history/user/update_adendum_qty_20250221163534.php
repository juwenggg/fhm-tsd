<?php
// update_adendum_qty.php
require '../connection/connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        $pdo = new PDO("mysql:host=$servername;dbname=$db", $username, $pw);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        if (!isset($_POST['boc_item_no']) || !isset($_POST['so_number']) || !isset($_POST['new_qty'])) {
            throw new Exception('Missing required parameters');
        }

        // First get the header_id
        $headerQuery = "SELECT id FROM item_boc_header 
                       WHERE boc_item_no = :boc_item_no 
                       AND so_number = :so_number";
        
        $headerStmt = $pdo->prepare($headerQuery);
        $headerStmt->execute([
            'boc_item_no' => $_POST['boc_item_no'],
            'so_number' => $_POST['so_number']
        ]);
        
        $header = $headerStmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$header) {
            throw new Exception('Header record not found');
        }

        // Update the quantity in item_boc_body
        $updateQuery = "UPDATE item_boc_body 
                       SET boc_item_qty = :new_qty 
                       WHERE header_id = :header_id";
        
        $updateStmt = $pdo->prepare($updateQuery);
        $updateStmt->execute([
            'new_qty' => $_POST['new_qty'],
            'header_id' => $header['id']
        ]);

        if ($updateStmt->rowCount() > 0) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => 'No records were updated']);
        }

    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
?>