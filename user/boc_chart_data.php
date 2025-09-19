<?php
// Create boc_chart_data.php
require '../connection/connection.php';

try {
    $pdo = new PDO("mysql:host=$servername;dbname=$db", $username, $pw);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $so_number = isset($_POST['so_number']) ? $_POST['so_number'] : '';

    if (!empty($so_number)) {
        // Modified query to handle numeric sorting
        $query = "
            SELECT h.boc_item_no, 
                   SUM(b.boc_item_qty) as total_qty
            FROM item_boc_header h
            JOIN item_boc_body b ON h.id = b.header_id
            WHERE h.so_number = :so_number
            GROUP BY h.boc_item_no
            ORDER BY CAST(NULLIF(REGEXP_REPLACE(h.boc_item_no, '[^0-9]', ''), '') AS UNSIGNED)
        ";

        $stmt = $pdo->prepare($query);
        $stmt->execute(['so_number' => $so_number]);
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $labels = [];
        $quantities = [];

        foreach ($data as $row) {
            $labels[] = $row['boc_item_no'];
            $quantities[] = (int)$row['total_qty'];
        }

        echo json_encode([
            'labels' => $labels,
            'quantities' => $quantities
        ]);
    }
} catch (PDOException $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>