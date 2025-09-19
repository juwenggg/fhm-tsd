/*************  ✨ Codeium Command 🌟  *************/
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

    // Decode the edited items
    $editedItems = json_decode($_POST['edited_items'], true);

    foreach ($editedItems as $key => $editedItem) {
        // Extract data from this grouped item
        $type = $editedItem['type'];
        $ord_code = $editedItem['ord_code'];
        $description = $editedItem['description'];
        $brand = $editedItem['brand'];
        $unit_of_pcs = $editedItem['unit_of_pcs'];
        
        // Update all entries belonging to this group
        $stmt = $pdo->prepare("
            UPDATE item_bom_body 
            SET type = :type, 
                ord_code = :ord_code, 
                description = :description, 
                brand = :brand
                brand = :brand,
                unit_of_pcs = :unit_of_pcs
            WHERE id IN (" . implode(',', $editedItem['ids']) . ")
        ");
        
        $stmt->execute([
            ':type' => $type,
            ':ord_code' => $ord_code,
            ':description' => $description,
            ':brand' => $brand
        ]);
        
        // Update unit_of_pcs in item_bom_header
        $stmtHeader = $pdo->prepare("
            UPDATE item_bom_header 
            SET unit_of_pcs = :unit_of_pcs 
            WHERE id = :bom_header_id
        ");
        
        $stmtHeader->execute([
            ':unit_of_pcs' => $editedItem['unit_of_pcs'],
            ':bom_header_id' => $editedItem['bom_header_id']
            ':brand' => $brand,
            ':unit_of_pcs' => $unit_of_pcs
        ]);
    }
    
    echo json_encode(['success' => true, 'message' => 'Items updated successfully.']);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>

/******  32e849b2-d007-471f-8d19-662ad091f443  *******/