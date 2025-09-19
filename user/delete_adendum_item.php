<?php

require '../connection/connection.php';

try {
    $pdo = new PDO("mysql:host=$servername;dbname=$db", $username, $pw);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if (isset($_POST['boc_item_no']) && isset($_POST['so_number'])) {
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
            // Delete the record from item_boc_body
            $deleteQuery = "DELETE FROM item_boc_body 
                          WHERE header_id = :header_id";
            
            $deleteStmt = $pdo->prepare($deleteQuery);
            $result = $deleteStmt->execute([
                'header_id' => $header['id']
            ]);
            
            if ($result) {
                echo json_encode(['success' => true]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to delete item']);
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