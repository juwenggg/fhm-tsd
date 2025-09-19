<?php

require '../connection/connection.php';

try {
    $pdo = new PDO("mysql:host=$servername;dbname=$db", $username, $pw);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $so_number = isset($_POST['so_number']) ? $_POST['so_number'] : '';

    if (!empty($so_number)) {
        // get items with related SO information
        $query = "
/*************  ✨ Codeium Command 🌟  *************/
            SELECT DISTINCT 
                h.boc_item_no,
                h.boc_qty,
                h.boc_unit_of_pcs,
                h.boc_panel_name,
                h.boc_panel_name_desc,
                CONCAT(se.firstname, ' ', se.lastname) as sales_incharge,
                p.project_type
            FROM item_boc_header h
            JOIN so_number s ON h.so_number = s.so_number
            JOIN item_boc_body b ON h.id = b.header_id
            LEFT JOIN sales_engineer se ON s.sales_incharge = se.id
            LEFT JOIN project_type p ON s.project_type = p.pt_id
            WHERE h.so_number = :so_number
            AND b.boc_type NOT IN (
                SELECT UPPER(TRIM(exclude_type)) 
                FROM boc_exclude_type
            )
            AND b.boc_brand NOT IN (
                SELECT UPPER(TRIM(exclude_brand)) 
                FROM boc_exclude_brand
            )
            ORDER BY CAST(NULLIF(REGEXP_REPLACE(h.boc_item_no, '[^0-9]', ''), '') AS UNSIGNED)
        ";
/******  1848e9cd-4786-4262-ac28-962020791bd5  *******/

        $stmt = $pdo->prepare($query);
        $stmt->execute(['so_number' => $so_number]);
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

        echo json_encode(['items' => $data]);
    }
} catch (PDOException $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>
