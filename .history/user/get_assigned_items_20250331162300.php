<?php
// get_assigned_items.php
require '../connection/connection.php';
header('Content-Type: application/json');

session_start();

try {
    $pdo = new PDO("mysql:host=$servername;dbname=$db", $username, $pw);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $userId = $_SESSION['id'];
    $so_number = $_POST['so_number'] ?? '';
    $staff_id = $_POST['staff_id'] ?? '';
    $batch = $_POST['batch'] ?? '';

    // Get user's role
    $stmt = $pdo->prepare("SELECT r_id FROM role 
    JOIN user_role ON role.r_id = user_role.role_id 
    WHERE user_role.user_id = :user_id");
    $stmt->execute(['user_id' => $userId]);
    $userRole = $stmt->fetch(PDO::FETCH_ASSOC);
    $isChecker = ($userRole && $userRole['r_id'] == 2);  // Check if user is Checker
    $isApprover = ($userRole && $userRole['r_id'] == 1); // Check if user is Approver

    // Determine current batch
    $currentBatchQuery = $pdo->prepare("
        SELECT MAX(b.batch) AS current_batch
        FROM item_boc_body b
        JOIN item_boc_header h ON b.header_id = h.id
        WHERE h.so_number = :so_number
        AND h.assigned_to = :staff_id
    ");
    $currentBatchQuery->execute([
        ':so_number' => $so_number,
        ':staff_id' => $staff_id
    ]);
    $currentBatchResult = $currentBatchQuery->fetch(PDO::FETCH_ASSOC);
    $currentBatch = $currentBatchResult['current_batch'] ?? 0;

    // Determine data source
    if ($batch == $currentBatch) {
        // Current batch - fetch from item_boc_body
        $stmt = $pdo->prepare("
            SELECT 
                h.so_number,
                h.boc_item_no,
                h.boc_qty,
                h.boc_unit_of_pcs,
                h.boc_panel_name,
                b.boc_section,
                b.boc_ord_code,
                b.boc_item_qty,
                b.comp_partial_qty,
                b.boc_type,
                b.boc_model,
                b.boc_description,
                b.boc_brand,
                b.current_status
            FROM item_boc_header h
            JOIN item_boc_body b ON h.id = b.header_id
            WHERE h.so_number = :so_number
            AND h.assigned_to = :staff_id
            AND b.batch = :batch
            ORDER BY h.boc_item_no
        ");
    } else {
        // Historical batch - fetch from boc_batch_history
        $stmt = $pdo->prepare("
            SELECT 
                h.so_number,
                h.boc_item_no,
                bh.boc_qty,
                bh.boc_unit_of_pcs,
                bh.boc_panel_name,
                bh.boc_section,
                bh.boc_ord_code,
                bh.boc_item_qty,
                bh.boc_type,
                bh.boc_model,
                bh.boc_description,
                bh.boc_brand,
                NULL AS current_status
            FROM boc_batch_history bh
            JOIN item_boc_header h ON bh.boc_header_id = h.id
            WHERE h.so_number = :so_number
            AND h.assigned_to = :staff_id
            AND bh.batch = :batch
            ORDER BY h.boc_item_no
        ");
    }

    $stmt->execute([
        ':so_number' => $so_number,
        ':staff_id' => $staff_id,
        ':batch' => (int)$batch  // Cast to integer
    ]);
    
    $items = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Check for current_status = 2 if user is Checker
    $showApprovalNotification = false;
    if ($isChecker) {
        $stmt = $pdo->prepare("
            SELECT COUNT(*) 
            FROM item_boc_body b
            JOIN item_boc_header h ON b.header_id = h.id
            WHERE h.so_number = :so_number
            AND h.assigned_to = :staff_id
            AND b.batch = :batch
            AND b.current_status = 2
        ");
        $stmt->execute([
            ':so_number' => $so_number,
            ':staff_id' => $staff_id,
            ':batch' => (int)$batch  // Cast to integer
        ]);
        $approvalCount = $stmt->fetchColumn();
        $showApprovalNotification = $approvalCount > 0;
    }

    // Check for current_status = 3 (Done) if user is Approver
    $showApproveCount = false;
    if ($isApprover || $isChecker) {
        $stmt = $pdo->prepare("
            SELECT COUNT(*) 
            FROM item_boc_body b
            JOIN item_boc_header h ON b.header_id = h.id
            WHERE h.so_number = :so_number
            AND h.assigned_to = :staff_id
            AND b.batch = :batch
            AND b.current_status = 3
        ");
        $stmt->execute([
            ':so_number' => $so_number,
            ':staff_id' => $staff_id,
            ':batch' => (int)$batch  // Cast to integer
        ]);
        $doneCount = $stmt->fetchColumn();
        $showApproveCount = $doneCount > 0;
    }

    echo json_encode([
        'success' => true,
        'items' => $items,
        'show_approval_notification' => $showApprovalNotification,
        'show_approve_count' => $showApproveCount
    ]);

} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>