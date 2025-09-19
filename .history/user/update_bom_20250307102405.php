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
            SELECT ib.id, h.unit_of_pcs
            SELECT ib.id
            FROM item_bom_body ib
            JOIN item_bom_header h ON ib.bom_header_id = h.id
            WHERE ib.type = :orig_type 
            AND ib.ord_code = :orig_ord_code
            AND ib.description = :orig_description
            AND ib.brand = :orig_brand
        ");
        
        $stmt->execute([
            ':orig_type' => $item['orig_type'],
            ':orig_ord_code' => $item['orig_ord_code'],
            ':orig_description' => $item['orig_description'],
            ':orig_brand' => $item['orig_brand']
        ]);
    
        $groupItems = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $groupItems = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
        if (!empty($groupItems)) {
            foreach ($groupItems as $groupItem) {
                $pdo->prepare("
                    UPDATE item_bom_body 
                    SET type = ?, ord_code = ?, description = ?, brand = ?, unit_of_pcs = ?
                    WHERE id = ?
                ")->execute([
                    $item['type'], $item['ord_code'], $item['description'], $item['brand'], $groupItem['unit_of_pcs'], $groupItem['id']
                ]);
            }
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
/******  c3f876f9-1a53-4f0d-b93b-e67334a5adce  *******/