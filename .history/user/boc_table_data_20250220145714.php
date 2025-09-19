/*************  ✨ Codeium Command 🌟  *************/
<?php
// Create boc_table_data.php
require '../connection/connection.php';

try {
    $pdo = new PDO("mysql:host=$servername;dbname=$db", $username, $pw);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $so_number = isset($_POST['so_number']) ? $_POST['so_number'] : '';

    if (!empty($so_number)) {
        // get items with related SO information
        $query = "
            SELECT DISTINCT 
                h.boc_item_no,
                CONCAT(se.firstname, ' ', se.lastname) as sales_incharge,
                s.sales_incharge,
                se.firstname,
                se.middlename,
                se.lastname,
                p.project_type
            FROM item_boc_header h
            JOIN so_number s ON h.so_number = s.so_number
            LEFT JOIN sales_engineer se ON s.sales_incharge = se.id
            LEFT JOIN project_type p ON s.project_type = p.pt_id
            WHERE h.so_number = :so_number
            ORDER BY CAST(NULLIF(REGEXP_REPLACE(h.boc_item_no, '[^0-9]', ''), '') AS UNSIGNED)
        ";

        $stmt = $pdo->prepare($query);
        $stmt->execute(['so_number' => $so_number]);
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

        echo json_encode(['items' => $data]);
    }
} catch (PDOException $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>
/******  c880b302-96ae-4785-981d-76c8c8419ec8  *******/