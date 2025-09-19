/*************  ✨ Codeium Command 🌟  *************/
<?php
// get_item_details.php
require '../connection/connection.php';

function updateBocItemQty($pdo, $boc_item_no, $so_number, $new_qty) {
    $updateQuery = "
        UPDATE item_boc_body 
        SET boc_item_qty = :new_qty 
        WHERE header_id = (
            SELECT id FROM item_boc_header 
            WHERE boc_item_no = :boc_item_no 
            AND so_number = :so_number
        )
    ";
    $stmt = $pdo->prepare($updateQuery);
    return $stmt->execute([
        'new_qty' => $new_qty,
        'boc_item_no' => $boc_item_no,
        'so_number' => $so_number
    ]);
}

try {
    $pdo = new PDO("mysql:host=$servername;dbname=$db", $username, $pw);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if (isset($_POST['boc_item_no']) && isset($_POST['so_number'])) {
        if (isset($_POST['new_qty'])) {
            $success = updateBocItemQty($pdo, $_POST['boc_item_no'], $_POST['so_number'], $_POST['new_qty']);
            echo json_encode(['success' => $success]);
            exit;
        }

        $query = "
            SELECT b.*
            FROM item_boc_header h
            JOIN item_boc_body b ON h.id = b.header_id
            WHERE h.boc_item_no = :boc_item_no 
            AND h.so_number = :so_number
        ";

        $stmt = $pdo->prepare($query);
        $stmt->execute([
            'boc_item_no' => $_POST['boc_item_no'],
            'so_number' => $_POST['so_number']
        ]);

        
        $details = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode(['success' => true, 'details' => $details]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Missing required parameters']);
    }
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>
/******  55319c72-89eb-423d-93db-3454f4f9c2b8  *******/