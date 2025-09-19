<?php
// assign_items.php
session_start();
require '../connection/connection.php';

header('Content-Type: application/json');

// Check if user is logged in
if (!isset($_SESSION['id'])) {
    echo json_encode(['success' => false, 'message' => 'User not authenticated']);
    exit;
}

$assignedBy = $_SESSION['id']; // Current user
$soNumber = $_POST['so_number'] ?? '';
$staffId = $_POST['staff_id'] ?? '';
$itemNumbers = $_POST['item_numbers'] ?? [];

// Validate input
if (empty($soNumber) || empty($staffId) || empty($itemNumbers)) {
    echo json_encode(['success' => false, 'message' => 'Missing required fields']);
    exit;
}

try {
    $pdo = new PDO("mysql:host=$servername;dbname=$db", $username, $pw);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->beginTransaction();

    // Prepare update statement
    $stmt = $pdo->prepare("
        UPDATE item_boc_header 
        SET assigned_to = :staff_id, 
            assigned_by = :assigned_by,
            date_assigned = NOW()  -- Add this line
        WHERE so_number = :so_number 
        AND boc_item_no = :item_no
    ");
    
    foreach ($itemNumbers as $itemNo) {
        $stmt->execute([
            ':staff_id' => $staffId,
            ':assigned_by' => $assignedBy,
            ':so_number' => $soNumber,
            ':item_no' => $itemNo
        ]);
    }

    $pdo->commit();
    echo json_encode(['success' => true, 'message' => 'Items assigned successfully']);

} catch (PDOException $e) {
    $pdo->rollBack();
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
}