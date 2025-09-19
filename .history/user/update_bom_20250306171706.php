<?php
// update_bom.php
require '../connection/connection.php';

header('Content-Type: application/json');
/*************  ✨ Codeium Command 🌟  *************/
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['save_edited_items'])) {
    $editedItems = json_decode($_POST['edited_items'], true);
    $quantityUpdates = json_decode($_POST['quantity_updates'], true);
    $userId = $_SESSION['id'];

    try {
        $pdo->beginTransaction();
try {
    $pdo = new PDO("mysql:host=$servername;dbname=$db", $username, $pw);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Track affected SO numbers to update prepared_by field later
        $affectedSoNumbers = array();
    $so_number = $_POST['so_number'] ?? '';
    if (empty($so_number) || $so_number === 'Select Sales Order') {
        throw new Exception('Please select a valid Sales Order number.');
    }

        // Handle edited items
        foreach ($editedItems as $editedItem) {
            $stmt = $pdo->prepare("
    

    


    
    echo json_encode(['success' => true, 'message' => 'Items updated successfully.']);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>

/******  400f9581-4e14-4771-8ccc-0b9329552f09  *******/