/*************  ✨ Codeium Command 🌟  *************/
<?php
require '../connection/connection.php';

header('Content-Type: application/json');

try {
    $pdo = new PDO("mysql:host=$servername;dbname=$db", $username, $pw);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $so_number = $_POST['so_number'] ?? '';
    if (empty($so_number) || $so_number === 'Select Sales Order') {
        throw new Exception('Please select a valid Sales Order number.');
    }

    $affectedSoNumbers = array();
    $editedItems = json_decode($_POST['edited_items'], true);
    $quantityUpdates = json_decode($_POST['quantity_updates'], true);

    // Handle edited items
    foreach ($editedItems as $editedItem) {
        $stmt = $pdo->prepare("
            SELECT ib.id, ib.bom_header_id, h.so_number
            FROM item_bom_body ib
            JOIN item_bom_header h ON ib.bom_header_id = h.id
            WHERE ib.type = :orig_type 
            AND ib.model = :orig_model 
            AND ib.ord_code = :orig_ord_code 
            AND ib.description = :orig_description 
            AND ib.brand = :orig_brand
        ");
        
        $stmt->execute([
            ':orig_type' => $editedItem['orig_type'],
            ':orig_model' => $editedItem['orig_model'],
            ':orig_ord_code' => $editedItem['orig_ord_code'],
            ':orig_description' => $editedItem['orig_description'],
            ':orig_brand' => $editedItem['orig_brand']
        ]);
        
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $groupItems = array();
        
        foreach ($results as $result) {
            $groupItems[] = $result['id'];
            if (!in_array($result['so_number'], $affectedSoNumbers)) {
                $affectedSoNumbers[] = $result['so_number'];
            }
        }
        
        if (!empty($groupItems)) {
            $updateStmt = $pdo->prepare("
                UPDATE item_bom_body 
                SET type = :type, 
                    model = :model, 
                    ord_code = :ord_code,
                    description = :description, 
                    brand = :brand 
                WHERE id IN (" . implode(',', $groupItems) . ")
            ");
            
            $updateStmt->execute([
                ':type' => $editedItem['type'],
                ':model' => $editedItem['model'],
                ':ord_code' => $editedItem['ord_code'],
                ':description' => $editedItem['description'],
                ':brand' => $editedItem['brand']
            ]);
        }
    }

    // Handle quantity updates
    foreach ($quantityUpdates as $componentKey => $itemQuantities) {
        $stmt = $pdo->prepare("
            SELECT 
                b.id as body_id, 
                b.header_id, 
                (b.bom_item_qty * h.bom_qty) as orig_qty,
                h.bom_qty,
                h.bom_file_name, 
                h.so_number
            FROM item_bom_body b
            JOIN item_bom_header h ON b.header_id = h.id
            WHERE b.type = :type 
            AND b.model = :model 
            AND b.ord_code = :ord_code 
            AND b.description = :description 
            AND b.brand = :brand
        ");
        
        $stmt->execute([
            ':type' => explode('|', $componentKey)[0],
            ':model' => explode('|', $componentKey)[1],
            ':ord_code' => explode('|', $componentKey)[2],
            ':description' => explode('|', $componentKey)[3],
            ':brand' => explode('|', $componentKey)[4]
        ]);
        
        $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        foreach ($items as $item) {
            $newQty = $itemQuantities[$item['so_number']] ?? 0;
            if ($newQty !== $item['orig_qty']) {
                $updateStmt = $pdo->prepare("
                    UPDATE item_bom_body 
                    SET bom_item_qty = :new_qty 
                    WHERE id = :body_id
                ");
                
                $updateStmt->execute([
                    ':new_qty' => $newQty,
                    ':body_id' => $item['body_id']
                ]);
            }
        }
    }
    



    echo json_encode(['success' => true, 'message' => 'Items updated successfully.']);
} catch (Exception $e) {
    $pdo->rollBack();
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>

/******  f5814f1d-4c99-4f35-a933-21ba5bd06ccb  *******/