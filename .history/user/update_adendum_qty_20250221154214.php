// update_boc_item.php
<?php
require '../connection/connection.php';

try {
    $pdo = new PDO("mysql:host=$servername;dbname=$db", $username, $pw);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if (isset($_POST['boc_item_no']) && isset($_POST['so_number']) && isset($_POST['new_qty'])) {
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
        
        if ($header) {
            // Update the quantity in item_boc_body
            $updateQuery = "UPDATE item_boc_body 
                          SET boc_item_qty = :new_qty 
                          WHERE header_id = :header_id";
            
            $updateStmt = $pdo->prepare($updateQuery);
            $result = $updateStmt->execute([
                'new_qty' => $_POST['new_qty'],
                'header_id' => $header['id']
            ]);
            
            if ($result) {
                echo json_encode(['success' => true]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to update quantity']);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Header record not found']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Missing required parameters']);
    }
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
