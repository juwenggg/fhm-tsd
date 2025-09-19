<?php
require '../connection/connection.php';

try {
    $pdo = new PDO("mysql:host=$servername;dbname=$db", $username, $pw);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if (isset($_POST['boc_item_no']) && isset($_POST['so_number']) && isset($_POST['new_qty'])) {
        // Start transaction
        $pdo->beginTransaction();

        try {
            // Get the header record ID
            $headerQuery = "SELECT id FROM item_boc_header 
                          WHERE boc_item_no = :boc_item_no 
                          AND so_number = :so_number
                          LIMIT 1";
            
            $headerStmt = $pdo->prepare($headerQuery);
            $headerStmt->execute([
                'boc_item_no' => $_POST['boc_item_no'],
                'so_number' => $_POST['so_number']
            ]);
            
            $header = $headerStmt->fetch(PDO::FETCH_ASSOC);
            
            if ($header) {
                // Update the quantity in both header and body tables
                // Update header table
                $updateHeaderQuery = "UPDATE item_boc_header 
                                    SET boc_qty = :new_qty 
                                    WHERE id = :header_id";
                
                $updateHeaderStmt = $pdo->prepare($updateHeaderQuery);
                $updateHeaderStmt->execute([
                    'new_qty' => $_POST['new_qty'],
                    'header_id' => $header['id']
                ]);

                // Update body table
                $updateBodyQuery = "UPDATE item_boc_body 
                                  SET boc_item_qty = :new_qty 
                                  WHERE header_id = :header_id";
                
                $updateBodyStmt = $pdo->prepare($updateBodyQuery);
                $updateBodyStmt->execute([
                    'new_qty' => $_POST['new_qty'],
                    'header_id' => $header['id']
                ]);

                // Commit the transaction
                $pdo->commit();
                
                echo json_encode(['success' => true]);
            } else {
                // For debugging, let's include more information in the error message
                echo json_encode([
                    'success' => false, 
                    'message' => 'Header record not found',
                    'debug' => [
                        'boc_item_no' => $_POST['boc_item_no'],
                        'so_number' => $_POST['so_number']
                    ]
                ]);
            }
        } catch (Exception $e) {
            // Roll back the transaction if something failed
            $pdo->rollBack();
            throw $e;
        }
    } else {
        echo json_encode([
            'success' => false, 
            'message' => 'Missing required parameters',
            'debug' => $_POST
        ]);
    }
} catch (PDOException $e) {
    echo json_encode([
        'success' => false, 
        'message' => $e->getMessage(),
        'debug' => [
            'error_code' => $e->getCode(),
            'error_file' => $e->getFile(),
            'error_line' => $e->getLine()
        ]
    ]);
}
?>