<?php
// simplified update_bom.php
require '../connection/connection.php';

header('Content-Type: application/json');

try {
    // Get POST data directly
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $inputJSON = file_get_contents('php://input');
        
        // If JSON is empty, check if we have regular POST data
        if (empty($inputJSON) || $inputJSON === "null") {
            // Try to use regular POST data
            $updatedData = $_POST;
            if (empty($updatedData)) {
                throw new Exception('No data received from client.');
            }
        } else {
            // Parse JSON data
            $updatedData = json_decode($inputJSON, true);
            if ($updatedData === null && json_last_error() !== JSON_ERROR_NONE) {
                throw new Exception('JSON parsing error: ' . json_last_error_msg());
            }
        }
    } else {
        throw new Exception('Invalid request method.');
    }
    
    // Initialize database connection
    $pdo = new PDO("mysql:host=$servername;dbname=$db", $username, $pw);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Start transaction
    $pdo->beginTransaction();
    
    // Update each item
    if (is_array($updatedData)) {
        foreach ($updatedData as $item) {
            // Skip if no ID
            if (!isset($item['id'])) continue;
            
            // Update BOM body
            $stmt = $pdo->prepare("
                UPDATE item_bom_body 
                SET 
                    type = :type,
                    ord_code = :ord_code,
                    description = :description,
                    brand = :brand
                WHERE id = :id
            ");
            
            $stmt->execute([
                ':id' => $item['id'],
                ':type' => $item['type'] ?? '',
                ':ord_code' => $item['ord_code'] ?? '',
                ':description' => $item['description'] ?? '',
                ':brand' => $item['brand'] ?? ''
            ]);
            
            // Update unit_of_pcs in header if available
            if (isset($item['unit_of_pcs'])) {
                // Get bom_header_id first
                $stmt = $pdo->prepare("SELECT bom_header_id FROM item_bom_body WHERE id = :id");
                $stmt->execute([':id' => $item['id']]);
                $result = $stmt->fetch(PDO::FETCH_ASSOC);
                
                if ($result && isset($result['bom_header_id'])) {
                    $stmt = $pdo->prepare("
                        UPDATE item_bom_header 
                        SET unit_of_pcs = :unit_of_pcs 
                        WHERE id = :id
                    ");
                    $stmt->execute([
                        ':unit_of_pcs' => $item['unit_of_pcs'],
                        ':id' => $result['bom_header_id']
                    ]);
                }
            }
        }
    } else {
        throw new Exception('Invalid data format: expected array.');
    }
    
    // Commit transaction
    $pdo->commit();
    
    echo json_encode(['success' => true, 'message' => 'Items updated successfully.']);
    
} catch (Exception $e) {
    if (isset($pdo)) {
        $pdo->rollBack();
    }
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>