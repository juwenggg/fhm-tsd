<?php

require '../connection/connection.php';

try {
    $pdo = new PDO("mysql:host=$servername;dbname=$db", $username, $pw);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $so_number = isset($_POST['so_number']) ? $_POST['so_number'] : '';

    if (!empty($so_number)) {
        // Query to get SO details including sales in charge and project type names
        $query = "
            SELECT s.boc_item_no,
                   u.username as sales_in_charge,
                   pt.project_type_name
            FROM so_number s
            LEFT JOIN users u ON s.sales_incharge = u.id
            LEFT JOIN project_type pt ON i.project_type = pt.id
            WHERE s.so_number = :so_number
            ORDER BY CAST(NULLIF(REGEXP_REPLACE(i.boc_item_no, '[^0-9]', ''), '') AS UNSIGNED)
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