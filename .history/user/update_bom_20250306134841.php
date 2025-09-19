<?php
// update_bom.php
require '../connection/connection.php';

header('Content-Type: application/json');

try {
    // Receive the JSON data
    $inputJSON = file_get_contents('php://input');
    $updatedData = json_decode($inputJSON, true);
    
    if (!$updatedData || !is_array($updatedData)) {
        throw new Exception('Invalid data format received.');
    }
    
    $pdo = new PDO("mysql:host=$servername;dbname=$db", $username, $pw);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Start transaction
    $pdo->beginTransaction();
    
    // First collect all unique combinations that need updating
    $typeDescMap = [];
    
    // Gather all keys that will be updated in groups
    foreach ($updatedData as $item) {
        if (!isset($item['id'])) continue;
        
        // Create key based on original data to group items with same values
        $stmt = $pdo->prepare("SELECT type, ord_code, description, brand FROM item_bom_body WHERE id = ?");
        $stmt->execute([$item['id']]);
        $originalData = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($originalData) {
            $key = $originalData['type'] . '|' . $originalData['ord_code'] . '|' . 
                   $originalData['description'] . '|' . $originalData['brand'];
                   
            if (!isset($typeDescMap[$key])) {
                $typeDescMap[$key] = [
                    'original' => $originalData,
                    'new' => [
                        'type' => $item['type'],
                        'ord_code' => $item['ord_code'],
                        'description' => $item['description'],
                        'brand' => $item['brand'],
                        'unit_of_pcs' => $item['unit_of_pcs']
                    ]
                ];
            }
        }
    }
    
    // Update all items with the same original values in bulk
    foreach ($typeDescMap as $key => $data) {
        $stmt = $pdo->prepare("
            UPDATE item_bom_body
            SET type = ?, ord_code = ?, description = ?, brand = ?
            WHERE type = ? AND ord_code = ? AND description = ? AND brand = ?
        ");
        
        $stmt->execute([
            $data['new']['type'],
            $data['new']['ord_code'],
            $data['new']['description'], 
            $data['new']['brand'],
            $data['original']['type'],
            $data['original']['ord_code'],
            $data['original']['description'],
            $data['original']['brand']
        ]);
    }
    
    // Update unit_of_pcs in the item_bom_header table
    foreach ($updatedData as $item) {
        if (!isset($item['id'])) continue;
        
        // First, get the bom_header_id for this item
        $stmt = $pdo->prepare("
            SELECT bom_header_id 
            FROM item_bom_body 
            WHERE id = ?
        ");
        $stmt->execute([$item['id']]);
        $headerInfo = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($headerInfo) {
            $stmt = $pdo->prepare("
                UPDATE item_bom_header
                SET unit_of_pcs = ?
                WHERE id = ?
            ");
            $stmt->execute([
                $item['unit_of_pcs'],
                $headerInfo['bom_header_id']
            ]);
        }
    }
    
    // Update quantities (assuming these are in a different table or need individual updates)
    // This depends on how your database structure is set up
    // If the quantities need to be updated individually, we would handle that here
    
    $pdo->commit();
    echo json_encode(['success' => true, 'message' => 'Items updated successfully.']);
    
} catch (Exception $e) {
    if (isset($pdo)) {
        $pdo->rollBack();
    }
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>