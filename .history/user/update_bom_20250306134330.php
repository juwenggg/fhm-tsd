<?php
require '../connection/connection.php';

header('Content-Type: application/json');

try {
    $pdo = new PDO("mysql:host=$servername;dbname=$db", $username, $pw);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $data = json_decode(file_get_contents('php://input'), true);

    $pdo->beginTransaction();

    // Process grouped column updates
    $processedGroups = [];
    foreach ($data as $item) {
        $groupKey = serialize($item['original']);
        if (!in_array($groupKey, $processedGroups)) {
            $stmt = $pdo->prepare("
                UPDATE item_bom_body 
                SET 
                    type = :new_type,
                    ord_code = :new_ord_code,
                    description = :new_description,
                    brand = :new_brand,
                    unit_of_pcs = :new_unit_of_pcs
                WHERE 
                    type = :orig_type AND
                    ord_code = :orig_ord_code AND
                    description = :orig_description AND
                    brand = :orig_brand AND
                    unit_of_pcs = :orig_unit_of_pcs
            ");
            $stmt->execute([
                ':new_type' => $item['new']['type'],
                ':new_ord_code' => $item['new']['ord_code'],
                ':new_description' => $item['new']['description'],
                ':new_brand' => $item['new']['brand'],
                ':new_unit_of_pcs' => $item['new']['unit_of_pcs'],
                ':orig_type' => $item['original']['type'],
                ':orig_ord_code' => $item['original']['ord_code'],
                ':orig_description' => $item['original']['description'],
                ':orig_brand' => $item['original']['brand'],
                ':orig_unit_of_pcs' => $item['original']['unit_of_pcs']
            ]);
            $processedGroups[] = $groupKey;
        }
    }

    // Process quantity updates
    foreach ($data as $item) {
        $stmt = $pdo->prepare("
            UPDATE item_bom_body 
            SET 
                qty = :qty
            WHERE 
                id = :id
        ");
        // Assuming each quantity corresponds to a single value per row
        $qty = isset($item['quantities'][0]) ? $item['quantities'][0] : 0;
        $stmt->execute([
            ':qty' => $qty,
            ':id' => $item['id']
        ]);
    }

    $pdo->commit();
    echo json_encode(['success' => true, 'message' => 'Items updated successfully.']);
} catch (Exception $e) {
    $pdo->rollBack();
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>