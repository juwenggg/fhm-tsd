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

    // Validate all arrays
    $fields = ['item_numbers', 'item_qty', 'ref_no', 'unit_of_pcs', 'components_qty', 'types', 'models', 'brands', 'descriptions', 'remarks'];
    $rowCount = count($_POST['item_numbers']);
    foreach ($fields as $field) {
        if (count($_POST[$field]) !== $rowCount) {
            throw new Exception('Mismatch in data rows.');
        }
    }

    $pdo->beginTransaction();

    for ($i = 0; $i < $rowCount; $i++) {
        // Insert into item_bom_header
        $stmtHeader = $pdo->prepare("
            INSERT INTO item_bom_header 
            (so_number, item_number, bom_qty, reference_number, unit_of_pcs, created_at) 
            VALUES (?, ?, ?, ?, ?, NOW())
            (so_number, item_number, bom_qty, reference_number, unit_of_pcs) 
            VALUES (?, ?, ?, ?, ?)
        ");
        $stmtHeader->execute([
            $so_number,
            $_POST['item_numbers'][$i],
            $_POST['item_qty'][$i],
            $_POST['ref_no'][$i],
            $_POST['unit_of_pcs'][$i]
        ]);
        $bom_header_id = $pdo->lastInsertId();

        // Insert into item_bom_body
        $stmtBody = $pdo->prepare("
            INSERT INTO item_bom_body 
            (bom_header_id, qty, type, model, brand, description, remarks) 
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");
        $stmtBody->execute([
            $bom_header_id,
            $_POST['components_qty'][$i],
            $_POST['types'][$i],
            $_POST['models'][$i],
            $_POST['brands'][$i],
            $_POST['descriptions'][$i],
            $_POST['remarks'][$i]
        ]);
    }

    $pdo->commit();

    echo json_encode(['success' => true, 'message' => 'Data saved successfully.']);
} catch (Exception $e) {
    $pdo->rollBack();
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>
/******  55a780bf-af85-444e-a2a6-8e84f29a9662  *******/