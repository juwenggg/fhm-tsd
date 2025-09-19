<?php
// Create boc_table_data.php
require '../connection/connection.php';

try {
    $pdo = new PDO("mysql:host=$servername;dbname=$db", $username, $pw);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $so_number = isset($_POST['so_number']) ? $_POST['so_number'] : '';

    if (!empty($so_number)) {
        // get items with related SO information
/*************  ✨ Codeium Command 🌟  *************/
        $query = "
            SELECT DISTINCT 
                h.boc_item_no,
                s.sales_incharge,
                p.project_type
                s.project_type
            FROM item_boc_header h
            JOIN so_number s ON h.so_number = s.so_number
            LEFT JOIN project_type p ON s.project_type = p.pt_id
            WHERE h.so_number = :so_number
            ORDER BY CAST(NULLIF(REGEXP_REPLACE(h.boc_item_no, '[^0-9]', ''), '') AS UNSIGNED)
        ";
/******  4207ce52-364e-4bf2-8ea8-fa7a11e6b628  *******/

        $stmt = $pdo->prepare($query);
        $stmt->execute(['so_number' => $so_number]);
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

        echo json_encode(['items' => $data]);
    }
} catch (PDOException $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>