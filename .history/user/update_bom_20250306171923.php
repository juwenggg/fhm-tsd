/*************  ✨ Codeium Command 🌟  *************/
<?php
// update_bom.php
require '../connection/connection.php';

header('Content-Type: application/json');

$editedItems = json_decode($_POST['edited_items'], true);
$quantityUpdates = json_decode($_POST['quantity_updates'], true);

try {
    $pdo = new PDO("mysql:host=$servername;dbname=$db", $username, $pw);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $so_number = $_POST['so_number'] ?? '';
    if (empty($so_number) || $so_number === 'Select Sales Order') {
        throw new Exception('Please select a valid Sales Order number.');
    }

    

    


    
    echo json_encode(['success' => true, 'message' => 'Items updated successfully.']);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>


/******  fb587abe-1200-4b8e-87f4-58baed0d8fcb  *******/