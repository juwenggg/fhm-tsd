/*************  ✨ Codeium Command 🌟  *************/
<?php
require '../connection/connection.php';
header('Content-Type: application/json');

session_start();
if ($_SESSION['department'] == "tsd") {
    try {
        $pdo = new PDO("mysql:host=$servername;dbname=$db", $username, $pw);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $so_number = $_POST['so_number'] ?? '';
        if (empty($so_number)) {
            throw new Exception('SO number is required');
        }

        $stmt = $pdo->prepare("
            SELECT bad.* 
            FROM bom_add_deduc bad
            INNER JOIN (
                SELECT bom_body_id, MAX(id) as max_id
                FROM bom_add_deduc
                GROUP BY bom_body_id
            ) latest ON bad.id = latest.max_id
            WHERE bad.bom_header_id IN (
                SELECT id FROM item_bom_header WHERE so_number = :so_number
            )
            SELECT 
                a.id,
                a.bom_orig_qty,
                a.bom_new_qty,
                a.bom_dif_qty,
                a.additive,
                a.deductive,
                b.type,
                b.ord_code,
                b.description,
                b.brand,
                h.unit_of_pcs,
                h.item_number,
                h.panel_name
            FROM bom_add_deduc a
            JOIN item_bom_body b ON a.bom_body_id = b.id
            JOIN item_bom_header h ON a.bom_header_id = h.id
            WHERE h.so_number = ?
            ORDER BY a.created_at DESC
        ");
        $stmt->execute([$so_number]);
        $items = $stmt->fetchAll(PDO::FETCH_ASSOC);

        echo json_encode([
            'success' => true,
            'items' => $items
        ]);

    } catch (Exception $e) {
        echo json_encode([
            'success' => false,
            'message' => $e->getMessage()
        ]);
    }
}
/******  a4172270-b4a8-4d47-ac65-9ab3c7d8b8b8  *******/