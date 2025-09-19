<?php
require '../connection/connection.php';
header('Content-Type: application/json');

try {
    $pdo = new PDO("mysql:host=$servername;dbname=$db", $username, $pw);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Get parameters
    $item_id = $_POST['item_id'] ?? '';
    $so_number = $_POST['so_number'] ?? '';
    
    if (empty($item_id)) throw new Exception('Item ID is required');
    if (empty($so_number)) throw new Exception('SO number is required');

    // Start transaction
    $pdo->beginTransaction();
    
    // Get the item details to find all similar items
    $stmt = $pdo->prepare("
        SELECT type, ord_code, description, brand
        FROM item_bom_body
        WHERE id = ?
    ");
    $stmt->execute([$item_id]);
    $item = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$item) {
        throw new Exception('Item not found');
    }
    
    // Find all items with the same characteristics in this SO
    $stmt = $pdo->prepare("
        SELECT ib.id, ib.bom_header_id
        FROM item_bom_body ib
        JOIN item_bom_header h ON ib.bom_header_id = h.id
        WHERE ib.type = :type
        AND ib.ord_code = :ord_code
        AND ib.description = :description
        AND ib.brand = :brand
        AND h.so_number = :so_number
    ");
    
    $stmt->execute([
        ':type' => $item['type'],
        ':ord_code' => $item['ord_code'],
        ':description' => $item['description'],
        ':brand' => $item['brand'],
        ':so_number' => $so_number
    ]);
    
    $itemsToDelete = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (empty($itemsToDelete)) {
        throw new Exception('No matching items found for deletion');
    }
    
    // Extract the IDs and header IDs
    $bodyIds = array_map(function($item) {
        return $item['id'];
    }, $itemsToDelete);
    
    $headerIds = array_unique(array_map(function($item) {
        return $item['bom_header_id'];
    }, $itemsToDelete));
    
    // Delete the items from item_bom_body
    $bodyPlaceholders = implode(',', array_fill(0, count($bodyIds), '?'));
    $deleteBodyStmt = $pdo->prepare("
        DELETE FROM item_bom_body 
        WHERE id IN ($bodyPlaceholders)
    ");
    $deleteBodyStmt->execute($bodyIds);
    $deletedItems = $deleteBodyStmt->rowCount();
    
    // For the headers, we need to check if there are any remaining items
    $deletedHeaders = 0;
    foreach ($headerIds as $headerId) {
        // Check if header has any remaining body items
        $checkStmt = $pdo->prepare("
            SELECT COUNT(*) as count
            FROM item_bom_body
            WHERE bom_header_id = ?
        ");
        $checkStmt->execute([$headerId]);
        $result = $checkStmt->fetch(PDO::FETCH_ASSOC);
        
        // If no items remain, delete the header
        if ($result['count'] == 0) {
            $deleteHeaderStmt = $pdo->prepare("
                DELETE FROM item_bom_header
                WHERE id = ?
            ");
            $deleteHeaderStmt->execute([$headerId]);
            $deletedHeaders += $deleteHeaderStmt->rowCount();
        }
    }
    
    // Commit the transaction
    $pdo->commit();
    
    echo json_encode([
        'success' => true,
        'message' => "Successfully deleted {$deletedItems} items and {$deletedHeaders} headers.",
        'deleted_body_count' => $deletedItems,
        'deleted_header_count' => $deletedHeaders
    ]);
    
} catch (Exception $e) {
    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    
    echo json_encode([
        'success' => false,
        'message' => 'Error: ' . $e->getMessage()
    ]);
}
?>