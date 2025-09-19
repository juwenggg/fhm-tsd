<?php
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
    $isHistory = strpos($batch, 'history_') === 0;

    // Determine if fetching history
    if ($isHistory) {
        $actualBatch = substr($batch, strlen('history_'));
        $stmt = $pdo->prepare("
            SELECT 
                h.so_number,
                h.boc_item_no,
                h.boc_qty,
                h.boc_unit_of_pcs,
                h.boc_panel_name,
                bh.boc_section,
                bh.boc_ord_code,
                bh.boc_item_qty,
                bh.boc_type,
                bh.boc_model,
                bh.boc_description,
                bh.boc_brand,
                bh.date_archieved AS date_assigned,
                bh.general_remarks
            FROM boc_batch_history bh
            JOIN item_boc_header h ON bh.boc_header_id = h.id
            WHERE h.so_number = :so_number
            AND h.assigned_to = :staff_id
            AND bh.batch = :batch
            ORDER BY h.boc_item_no
        ");
        $stmt->execute([
            ':so_number' => $so_number,
            ':staff_id' => $staff_id,
            ':batch' => $actualBatch
        ]);
        $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $showApprovalNotification = false;
        $showApproveCount = false;
    } else {
        // Original query for current batches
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
        $stmt->execute([
            ':so_number' => $so_number,
            ':staff_id' => $staff_id,
            ':batch' => $batch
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
                ':batch' => $batch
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
                ':batch' => $batch
            ]);
            $doneCount = $stmt->fetchColumn();
            $showApproveCount = $doneCount > 0;
        }
    }

    echo json_encode([
        'success' => true,
        'items' => $items,
        'is_history' => $isHistory,
        'show_approval_notification' => $showApprovalNotification,
        'show_approve_count' => $showApproveCount
    ]);

} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>