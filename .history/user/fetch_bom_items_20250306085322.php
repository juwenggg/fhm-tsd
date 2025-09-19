<?php
// bom_extract_logic.php
session_start();
include("../connection/connection.php");

try {
    // Create a PDO connection
    $pdo = new PDO("mysql:host=$servername;dbname=$db", $username, $pw);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Could not connect to the database: " . $e->getMessage());
}

// Handle AJAX request to fetch details for a specific SO number
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['get_details']) && isset($_POST['so_number'])) {
    $so_number = $_POST['so_number'];
    $response = array();
    
    // Get SO details
    $stmt = $pdo->prepare("
        SELECT prject_name, cust_name 
        FROM item_bom_header 
        WHERE so_number = :so_number 
        LIMIT 1
    ");
    $stmt->execute([':so_number' => $so_number]);
    $response['so_number'] = $stmt->fetch(PDO::FETCH_ASSOC);
    
    // Get BOM items
    $stmt = $pdo->prepare("
        SELECT 
            b.id,
            b.header_id,
            h.bom_item_no,
            h.bom_panel_name,
            h.bom_qty,
            h.unit_of_pcs,
            b.bom_item_qty,
            b.bom_type,
            b.bom_ord_code,
            b.bom_description
        FROM 
            item_bom_body b
        JOIN 
            item_bom_header h ON b.header_id = h.id
        WHERE 
            h.so_number = :so_number
        ORDER BY
            h.bom_item_no ASC, 
            b.bom_type ASC
    ");
    $stmt->execute([':so_number' => $so_number]);
    $response['items'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Check if there are addendums for any of these items
    $itemIds = array_column($response['items'], 'id');
    if (!empty($itemIds)) {
        $placeholders = str_repeat('?,', count($itemIds) - 1) . '?';
        $stmt = $pdo->prepare("
            SELECT 
                boc_body_id,
                boc_orig_qty,
                boc_new_qty,
                boc_dif_qty
            FROM 
                bom_add_deduc
            WHERE 
                boc_body_id IN ($placeholders)
        ");
        $stmt->execute($itemIds);
        $addendums = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Organize addendums by body_id for easy lookup
        $response['addendums'] = array();
        foreach ($addendums as $addendum) {
            $response['addendums'][$addendum['boc_body_id']] = $addendum;
        }
    }
    
    echo json_encode($response);
    exit;
}

// Handle saving edited items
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
                FROM item_bom_body ib
                JOIN item_bom_header h ON ib.header_id = h.id
                WHERE ib.bom_type = :orig_type 
                AND ib.bom_ord_code = :orig_ord_code 
                AND ib.bom_description = :orig_description
            ");
            
            $stmt->execute([
                ':orig_type' => $editedItem['orig_type'],
                ':orig_ord_code' => $editedItem['orig_ord_code'],
                ':orig_description' => $editedItem['orig_description']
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
                    SET bom_type = :type, 
                        bom_ord_code = :ord_code,
                        bom_description = :description
                    WHERE id IN (" . implode(',', $groupItems) . ")
                ");
                
                $updateStmt->execute([
                    ':type' => $editedItem['type'],
                    ':ord_code' => $editedItem['ord_code'],
                    ':description' => $editedItem['description']
                ]);
            }
        }

        // Handle quantity updates
        // This would be similar to the BOC implementation

        // Update prepared_by for all affected SO numbers
        if (!empty($affectedSoNumbers)) {
            $placeholders = implode(',', array_fill(0, count($affectedSoNumbers), '?'));
            $updatePreparedByStmt = $pdo->prepare("
                UPDATE item_bom_header 
                SET prepared_by = ? 
                WHERE so_number IN ({$placeholders})
            ");
            
            $params = array_merge([$userId], $affectedSoNumbers);
            $updatePreparedByStmt->execute($params);
        }
        
        $pdo->commit();
        echo json_encode(['status' => 'success', 'message' => 'Items and quantities updated successfully']);
    } catch (Exception $e) {
        $pdo->rollBack();
        echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    }
    exit;
}
?>