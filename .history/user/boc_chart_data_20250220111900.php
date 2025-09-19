<?php
// Create boc_chart_data.php
require '../connection/connection.php';

try {
    $pdo = new PDO("mysql:host=$servername;dbname=$db", $username, $pw);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Get the SO number from POST request
    $so_number = isset($_POST['so_number']) ? $_POST['so_number'] : '';

    if (!empty($so_number)) {
        // Query to get items and quantities
        $query = "
            SELECT h.boc_item_no, 
                   SUM(b.boc_item_qty) as total_qty
            FROM item_boc_header h
            JOIN item_boc_body b ON h.id = b.header_id
            WHERE h.so_number = :so_number
            GROUP BY h.boc_item_no
            ORDER BY h.boc_item_no
        ";

        $stmt = $pdo->prepare($query);
        $stmt->execute(['so_number' => $so_number]);
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Format data for Chart.js
        $labels = [];
        $quantities = [];
        $lineData = [];
        $runningTotal = 0;

        foreach ($data as $row) {
            $labels[] = $row['boc_item_no'];
            $quantities[] = (int)$row['total_qty'];
            $runningTotal += (int)$row['total_qty'];
            $lineData[] = $runningTotal;
        }

        echo json_encode([
            'labels' => $labels,
            'quantities' => $quantities,
            'runningTotal' => $lineData
        ]);
    }
} catch (PDOException $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>