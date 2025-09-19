<?php
// update_bom.php with debugging
require '../connection/connection.php';

// Set error reporting for debugging
ini_set('display_errors', 1);
error_reporting(E_ALL);

header('Content-Type: application/json');

try {
    // Log the raw input
    $inputJSON = file_get_contents('php://input');
    error_log("Received data: " . $inputJSON);
    
    // Check if we received any data
    if (empty($inputJSON)) {
        throw new Exception('No data received from client.');
    }
    
    // Attempt to decode and log the result
    $updatedData = json_decode($inputJSON, true);
    error_log("Decoded data: " . print_r($updatedData, true));
    
    if ($updatedData === null) {
        throw new Exception('JSON decode error: ' . json_last_error_msg());
    }
    
    if (!is_array($updatedData)) {
        throw new Exception('Decoded data is not an array.');
    }
    
    $pdo = new PDO("mysql:host=$servername;dbname=$db", $username, $pw);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Start transaction
    $pdo->beginTransaction();
    
    // Process each item individually for simplicity
    foreach ($updatedData as $item) {
        if (!isset($item['id'])) {
            error_log("Skipping item without ID: " . print_r($item, true));
            continue;
        }
        
        // Update the item
        $stmt = $pdo->prepare("
            UPDATE item_bom_body
            SET type = :type,
                ord_code = :ord_code,
                description = :description,
                brand = :brand
            WHERE id = :id
        ");
        
        $stmt->execute([
            ':type' => $item['type'],
            ':ord_code' => $item['ord_code'],
            ':description' => $item['description'],
            ':brand' => $item['brand'],
            ':id' => $item['id']
        ]);
        
        // Also update any unit_of_pcs in the header table if needed
        if (isset($item['unit_of_pcs'])) {
            // Get header ID first
            $stmt = $pdo->prepare("SELECT bom_header_id FROM item_bom_body WHERE id = :id");
            $stmt->execute([':id' => $item['id']]);
            $headerInfo = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($headerInfo) {
                $stmt = $pdo->prepare("
                    UPDATE item_bom_header
                    SET unit_of_pcs = :unit_of_pcs
                    WHERE id = :id
                ");
                $stmt->execute([
                    ':unit_of_pcs' => $item['unit_of_pcs'],
                    ':id' => $headerInfo['bom_header_id']
                ]);
            }
        }
    }
    
    $pdo->commit();
    echo json_encode(['success' => true, 'message' => 'Items updated successfully.']);
    
} catch (Exception $e) {
    error_log("Error in update_bom.php: " . $e->getMessage());
    if (isset($pdo)) {
        $pdo->rollBack();
    }
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>