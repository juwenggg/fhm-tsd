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

    // Validate all arrays
    $fields = ['bom_header_ids', 'item_numbers', 'item_qty', 'ref_no', 'unit_of_pcs', 'components_qty', 'types', 'models', 'brands', 'descriptions', 'remarks'];
    $rowCount = count($_POST['bom_header_ids']);
    foreach ($fields as $field) {
        if (count($_POST[$field]) !== $rowCount) {
            throw new Exception('Mismatch in data rows.');
        }
    }

    $pdo->beginTransaction();

    for ($i = 0; $i < $rowCount; $i++) {
        // Update item_bom_header
        $stmtHeader = $pdo->prepare("
            UPDATE item_bom_header 
            SET 
                item_number = ?, 
                bom_qty = ?, 
                reference_number = ?, 
                unit_of_pcs = ?, 
                updated_at = NOW()
            WHERE id = ?
        ");
        $stmtHeader->execute([
            $_POST['item_numbers'][$i],
            $_POST['item_qty'][$i],
            $_POST['ref_no'][$i],
            $_POST['unit_of_pcs'][$i],
            $_POST['bom_header_ids'][$i]
        ]);

        // Update item_bom_body
        $stmtBody = $pdo->prepare("
            UPDATE item_bom_body 
            SET 
                qty = ?, 
                type = ?, 
                model = ?, 
                brand = ?, 
                description = ?, 
                remarks = ?
            WHERE bom_header_id = ?
        ");
        $stmtBody->execute([
            $_POST['components_qty'][$i],
            $_POST['types'][$i],
            $_POST['models'][$i],
            $_POST['brands'][$i],
            $_POST['descriptions'][$i],
            $_POST['remarks'][$i],
            $_POST['bom_header_ids'][$i]
        ]);
    }

    $pdo->commit();

    echo json_encode(['success' => true, 'message' => 'Items updated successfully.']);
} catch (Exception $e) {
    $pdo->rollBack();
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>