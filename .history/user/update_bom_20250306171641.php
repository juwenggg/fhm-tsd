<?php
// update_bom.php
require '../connection/connection.php';

header('Content-Type: application/json');

try {
    $pdo = new PDO("mysql:host=$servername;dbname=$db", $username, $pw);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $so_number = $_POST['so_number'] ?? '';
    if (empty($so_number) || $so_number === 'Select Sales Order') {
        throw new Exception('Please select a valid Sales Order number.');
    }

    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['save_edited_items'])) {
        $editedItems = json_decode($_POST['edited_items'], true);
        $quantityUpdates = json_decode($_POST['quantity_updates'], true);
        $userId = $_SESSION['id']; 
        
        try {
            $pdo->beginTransaction();
            
            // Track affected SO numbers to update prepared_by field later
            $affectedSoNumbers = array();
            
            // Handle edited items
            foreach ($editedItems as $editedItem) {
                $stmt = $pdo->prepare("
                    SELECT ib.id, h.so_number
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
    
            // Collect all items and headers first
            $allItems = [];
            $uniqueSoNumbers = [];
            
            // Modified quantity updates handling
            foreach ($quantityUpdates as $update) {
                $originalFields = [
                    ':boc_type' => $update['orig_type'],
                    ':boc_model' => $update['orig_model'],
                    ':boc_ord_code' => $update['orig_ord_code'],
                    ':boc_description' => $update['orig_description'],
                    ':boc_brand' => $update['orig_brand']
                ];
    
                // Find all items in the group
                $stmt = $pdo->prepare("
                    SELECT 
                        b.id as body_id, 
                        b.header_id, 
                        (b.boc_item_qty * h.boc_qty) as orig_qty,
                        h.boc_qty,
                        h.boc_file_name, 
                        h.so_number
                    FROM item_boc_body b
                    JOIN item_boc_header h ON b.header_id = h.id
                    WHERE b.boc_type = :boc_type 
                    AND b.boc_model = :boc_model 
                    AND b.boc_ord_code = :boc_ord_code 
                    AND b.boc_description = :boc_description 
                    AND b.boc_brand = :boc_brand
                    AND h.boc_item_no = :boc_item_no
                ");
                
                $stmt->execute(array_merge($originalFields, [
                    ':boc_item_no' => $update['boc_item_no']
                ]));
                
                $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
                foreach ($items as $item) {
                    $item['new_qty'] = $update['new_value'];
                    $allItems[] = $item;
                    // Track unique SO numbers in this transaction
                    if (!in_array($item['so_number'], $uniqueSoNumbers)) {
                        $uniqueSoNumbers[] = $item['so_number'];
                    }
                    // Also add to affected SO numbers
                    if (!in_array($item['so_number'], $affectedSoNumbers)) {
                        $affectedSoNumbers[] = $item['so_number'];
                    }
                }
            }
            
    

    


    
    echo json_encode(['success' => true, 'message' => 'Items updated successfully.']);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>
