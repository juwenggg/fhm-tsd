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
            if (!isset($_POST[$field]) || count($_POST[$field]) !== $rowCount) {
                throw new Exception('Mismatch in data rows or missing fields.');
            }
        }

        $pdo->beginTransaction();

        for ($i = 0; $i < $rowCount; $i++) {
            $item_number = $_POST['item_numbers'][$i];
            
            // No need to insert or check for item_bom_header anymore
            // since we're only selecting existing items
            
            // Check if item_bom_header already exists for the given so_number and item_number
            $stmtCheck = $pdo->prepare("
                SELECT id FROM item_bom_header 
                WHERE so_number = ? AND item_number = ?
            ");
            $stmtCheck->execute([$so_number, $item_number]);
            $existingBom = $stmtCheck->fetch(PDO::FETCH_ASSOC);

            if (!$existingBom) {
                throw new Exception('Item #' . $item_number . ' does not exist for this Sales Order.');
            }
            
            // Use existing bom_header_id
            $bom_header_id = $existingBom['id'];

            // Insert into item_bom_body using the retrieved bom_header_id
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

        echo json_encode(['success' => true, 'message' => 'Items added successfully.']);
    } catch (Exception $e) {
        if (isset($pdo)) {
            $pdo->rollBack();
        }
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
}
?>