/*************  ✨ Codeium Command 🌟  *************/
<?php
// save_bom.php
require '../connection/connection.php';

header('Content-Type: application/json');

session_start();
if($_SESSION['department']=="tsd"){
    $userId = $_SESSION['id'];

    try {
        $pdo = new PDO("mysql:host=$servername;dbname=$db", $username, $pw);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $so_number = $_POST['so_number'] ?? '';
        if (empty($so_number) || $so_number === 'Select Sales Order') {
            throw new Exception('Please select a valid Sales Order number.');
        }

        // Validate all arrays
        $fields = ['item_numbers', 'item_qty', 'unit_of_pcs', 'panel_name', 'components_qty', 'types', 'models', 'brands', 'descriptions'];
        $rowCount = count($_POST['item_numbers']);
        foreach ($fields as $field) {
            if (count($_POST[$field]) !== $rowCount) {
                throw new Exception('Mismatch in data rows.');
            }
        }

        $pdo->beginTransaction();

        for ($i = 0; $i < $rowCount; $i++) {
            $item_number = $_POST['item_numbers'][$i];
            $bom_qty = $_POST['item_qty'][$i];
            $unit_of_pcs = $_POST['unit_of_pcs'][$i];
            $panel_name = $_POST['panel_name'][$i];

            // Check if item_bom_header already exists for the given so_number and item_number
            $stmtCheck = $pdo->prepare("
                SELECT id FROM item_bom_header 
                WHERE so_number = ? AND item_number = ?
            ");
            $stmtCheck->execute([$so_number, $item_number]);
            $existingBom = $stmtCheck->fetch(PDO::FETCH_ASSOC);

            if ($existingBom) {
                // Use existing bom_header_id
                $bom_header_id = $existingBom['id'];
            } else {
                // Insert new entry into item_bom_header
                $stmtHeader = $pdo->prepare("
                    INSERT INTO item_bom_header 
                    (so_number, item_number, bom_qty, unit_of_pcs, panel_name, created_by, created_at, status, bom_file_name) 
                    VALUES (?, ?, ?, ?, ?, ?, NOW(), 0, ?)
                    (so_number, item_number, bom_qty, unit_of_pcs, panel_name, created_by, created_at, status) 
                    VALUES (?, ?, ?, ?, ?, ?, NOW(), 0)
                ");
                $stmtHeader->execute([
                    $so_number,
                    $item_number,
                    $bom_qty,
                    $unit_of_pcs,
                    $panel_name,
                    $userId,  // Set created_by to the logged-in user's ID
                    $so_number // Set bom_file_name to the value of so_number
                    $userId  // Set created_by to the logged-in user's ID
                ]);
                $bom_header_id = $pdo->lastInsertId();
            }

            // Insert into item_bom_body using the retrieved or newly created bom_header_id
            $stmtBody = $pdo->prepare("
                INSERT INTO item_bom_body 
                (bom_header_id, qty, type, model, brand, description, remarks, ord_code) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)
            ");
            $stmtBody->execute([
                $bom_header_id,
                number_format((float)$_POST['components_qty'][$i], 2, '.', ''),
                $_POST['types'][$i],
                $_POST['models'][$i],
                $_POST['brands'][$i],
                $_POST['descriptions'][$i],
                '', // Default empty remarks
                ''  // Default empty ord_code
            ]);
        }

        $pdo->commit();

        echo json_encode(['success' => true, 'message' => 'Data saved successfully.']);
    } catch (Exception $e) {
        $pdo->rollBack();
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
}
?>


/******  0ceacba8-bcb6-42f7-984e-2cde7f73e2ce  *******/