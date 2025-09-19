/*************  ✨ Codeium Command 🌟  *************/
<?php
require '../connection/connection.php';

header('Content-Type: application/json');

try {
    $pdo = new PDO("mysql:host=$servername;dbname=$db", $username, $pw);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $so_number = $_POST['so_number'] ?? '';
    if (empty($so_number)) throw new Exception('SO number is required');

    $editedItems = json_decode($_POST['edited_items'], true);
    $quantityUpdates = json_decode($_POST['quantity_updates'], true);

    $affectedSoNumbers = [];

    // Update main items
    foreach ($editedItems as $item) {
        $stmt = $pdo->prepare("
            UPDATE item_bom_body 
            SET type = ?, model = ?, brand = ?, description = ?, remarks = ?, ord_code = ?
            WHERE bom_header_id = ? 
            AND type = ? 
            AND model = ? 
            AND brand = ? 
            AND description = ? 
            AND remarks = ? 
            AND ord_code = ?
            SELECT ib.id
            FROM item_bom_body ib
            JOIN item_bom_header h ON ib.bom_header_id = h.id
            WHERE ib.type = :orig_type 
            AND ib.ord_code = :orig_ord_code
            AND ib.description = :orig_description
            AND ib.brand = :orig_brand
        ");
        
        $stmt->execute([
            $item['type'],
            $item['model'],
            $item['brand'],
            $item['description'],
            $item['remarks'],
            $item['ord_code'],
            $item['bom_header_id'],
            $item['orig_type'],
            $item['orig_model'],
            $item['orig_brand'],
            $item['orig_description'],
            $item['orig_remarks'],
            $item['orig_ord_code']
            ':orig_type' => $item['orig_type'],
            ':orig_ord_code' => $item['orig_ord_code'],
            ':orig_description' => $item['orig_description'],
            ':orig_brand' => $item['orig_brand']
        ]);
    
        $groupItems = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
        if (!empty($groupItems)) {
            $pdo->prepare("
                UPDATE item_bom_body 
                SET type = ?, ord_code = ?, description = ?, brand = ?, unit_of_pcs = ?
                WHERE id IN (" . implode(',', array_fill(0, count($groupItems), '?')) . ")
            ")->execute(array_merge(
                [$item['type'], $item['ord_code'], $item['description'], $item['brand'], $item['unit_of_pcs']],
                $groupItems
            ));
        }
    }

    echo json_encode(['success' => true, 'message' => 'Updated successfully']);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>
/******  dbebea5b-b3fb-445a-b0d2-f9cf7f8a7817  *******/