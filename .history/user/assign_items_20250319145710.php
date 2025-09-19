<?php
// assign_items.php
require '../connection/connection.php';
session_start();

header('Content-Type: application/json');

if (!isset($_POST['so_number']) || !isset($_POST['staff_id']) || !isset($_POST['item_numbers'])) {
    echo json_encode(['success' => false, 'message' => 'Missing required parameters']);
    exit;
}

$soNumber = $_POST['so_number'];
$staffId = $_POST['staff_id'];
$itemNumbers = $_POST['item_numbers']; // This will be an array

try {
    $pdo = new PDO("mysql:host=$servername;dbname=$db", $username, $pw);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Begin transaction
    $pdo->beginTransaction();
    
    // For each item number, insert into assignments table
    foreach ($itemNumbers as $itemNumber) {
        $stmt = $pdo->prepare("
            INSERT INTO item_assignments (so_number, boc_item_no, staff_id, assigned_by, assigned_date, status)
            VALUES (:so_number, :item_number, :staff_id, :assigned_by, NOW(), 'Pending')
        ");
        
        $stmt->execute([
            'so_number' => $soNumber,
            'item_number' => $itemNumber,
            'staff_id' => $staffId,
            'assigned_by' => $_SESSION['id']
        ]);
    }
    
    // Commit transaction
    $pdo->commit();
    
    echo json_encode(['success' => true]);
} catch (Exception $e) {
    // Rollback transaction on error
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>