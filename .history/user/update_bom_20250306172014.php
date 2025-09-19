/*************  ✨ Codeium Command 🌟  *************/
<?php
// update_bom.php
require '../connection/connection.php';

header('Content-Type: application/json');

$editedItems = json_decode($_POST['edited_items'], true);
$quantityUpdates = json_decode($_POST['quantity_updates'], true);

try {
    $pdo = new PDO("mysql:host=$servername;dbname=$db", $username, $pw);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $so_number = $_POST['so_number'] ?? '';
    if (empty($so_number) || $so_number === 'Select Sales Order') {
        throw new Exception('Please select a valid Sales Order number.');
    }

    // Handle edited items
    foreach ($editedItems as $editedItem) {
        $stmt = $pdo->prepare("
            SELECT ib.id, h.so_number
            FROM item_bom_body ib
            JOIN item_bom_header h ON ib.bom_header_id = h.id
            WHERE ib.type = :orig_type 
            AND ib.model = :orig_model 
            AND ib.ord_code = :orig_ord_code 
            AND ib.description = :orig_description 
            AND ib.brand = :orig_brand
            FROM item_boc_body ib
            JOIN item_boc_header h ON ib.header_id = h.id
            WHERE ib.boc_type = :orig_type 
            AND ib.boc_model = :orig_model 
            AND ib.boc_ord_code = :orig_ord_code 
            AND ib.boc_description = :orig_description 
            AND ib.boc_brand = :orig_brand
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
                UPDATE item_boc_body 
                SET boc_type = :type, 
                    boc_model = :model, 
                    boc_ord_code = :ord_code,
                    boc_description = :description, 
                    boc_brand = :brand 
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

    echo json_encode(['success' => true, 'message' => 'Items updated successfully.']);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>


/******  b27a38c6-56d3-4fc4-8b1c-07e96c083c77  *******/