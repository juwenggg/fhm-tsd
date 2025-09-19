/*************  ✨ Codeium Command 🌟  *************/
<?php
// get_item_details.php
require '../connection/connection.php';

$so_number = $_GET['so_number'] ?? '';
$item_number = $_GET['item_number'] ?? '';

try {
    $pdo = new PDO("mysql:host=$servername;dbname=$db", $username, $pw);
    $stmt = $pdo->prepare("SELECT bom_qty, unit_of_pcs, panel_name FROM item_bom_header WHERE so_number = ? AND item_number = ?");
    $stmt->execute([$so_number, $item_number]);
    echo json_encode($stmt->fetch(PDO::FETCH_ASSOC));
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if (isset($_POST['boc_item_no']) && isset($_POST['so_number'])) {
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
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>
/******  1417cb1e-9ee2-44e2-ae62-bfbd9bcfe71f  *******/