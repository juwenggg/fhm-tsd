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

        // Validate all arrays have the same length
        $fields = ['item_numbers', 'components_qty', 'types', 'models', 'brands', 'descriptions'];
        $rowCount = count($_POST['item_numbers']);
        
        foreach ($fields as $field) {
            if (!isset($_POST[$field]) || !is_array($_POST[$field]) || count($_POST[$field]) !== $rowCount) {
                throw new Exception('Invalid data format or missing fields.');
            }
        }

        $pdo->beginTransaction();

        $successCount = 0;
        for ($i = 0; $i < $rowCount; $i++) {
            $item_number = $_POST['item_numbers'][$i];
            
            // Skip empty rows
            if (empty($item_number)) {
                continue;
            }

            // Verify item exists and get details
            $stmtCheck = $pdo->prepare("SELECT id FROM item_bom_header 
                                      WHERE so_number = ? AND item_number = ?");
            $stmtCheck->execute([$so_number, $item_number]);
            $existingBom = $stmtCheck->fetch(PDO::FETCH_ASSOC);

            if (!$existingBom) {
                throw new Exception("Invalid item number: $item_number");
            }

            // Use the header ID from the database
            $bom_header_id = $existingBom['id'];

            // Insert into item_bom_body
            $stmtBody = $pdo->prepare("
                INSERT INTO item_bom_body 
                (bom_header_id, qty, type, model, brand, description, remarks, ord_code) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)
            ");
            
            $qty = number_format((float)$_POST['components_qty'][$i], 2, '.', '');
            $type = $_POST['types'][$i];
            $model = $_POST['models'][$i];
            $brand = $_POST['brands'][$i];
            $description = $_POST['descriptions'][$i];
            
            $stmtBody->execute([
                $bom_header_id,
                $qty,
                $type,
                $model,
                $brand,
                $description,
                '', // Default empty remarks
                ''  // Default empty ord_code
            ]);
            
            $successCount++;
        }

        if ($successCount === 0) {
            throw new Exception('No valid items to save.');
        }

        $pdo->commit();
        
        $itemText = $successCount === 1 ? 'item' : 'items';
        echo json_encode([
            'success' => true, 
            'message' => "Successfully saved $successCount $itemText."
        ]);
        
    } catch (Exception $e) {
        if (isset($pdo) && $pdo->inTransaction()) {
            $pdo->rollBack();
        }
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
}
?>