<?php
require 'vendor/autoload.php';
include("../connection/connection.php");

$so_number = $_GET['so_number'] ?? '';

if (!$so_number) {
    echo "<script>alert('No Sales Order selected. Returning to previous page.'); window.location.href='quotation_to_boc.php';</script>";
    exit;
}

try {
    $pdo = new PDO("mysql:host=localhost;dbname=fhe_mer", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $stmt = $pdo->prepare("SELECT * FROM item_boc_body WHERE header_id IN (SELECT id FROM item_boc_header WHERE so_number = :so_number)");
    $stmt->execute([':so_number' => $so_number]);
    $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Full Screen Edit</title>
    <script src="https://cdn.jsdelivr.net/npm/ag-grid-community/dist/ag-grid-community.min.js"></script>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <style>
        #myGrid {
            height: 80vh;
            width: 100%;
        }
    </style>
</head>
<body>
    <div class="container mt-3">
        <h2>Full Screen Edit - Sales Order: <?= htmlspecialchars($so_number) ?></h2>
        <button class="btn btn-primary" onclick="saveEditedItems()">Save Changes</button>
        <button class="btn btn-danger" onclick="window.location.href='quotation_to_boc.php';">Return</button>
        <div id="myGrid"></div>
    </div>

    <script>
        const columnDefs = [
            { headerName: "Type", field: "boc_type", editable: true },
            { headerName: "Model", field: "boc_model", editable: true },
            { headerName: "Ordering Code", field: "boc_ord_code", editable: true },
            { headerName: "Description", field: "boc_description", editable: true },
            { headerName: "Brand", field: "boc_brand", editable: true }
        ];

        const rowData = <?= json_encode($items) ?>;

        const gridOptions = {
            columnDefs: columnDefs,
            rowData: rowData,
            defaultColDef: { flex: 1, resizable: true }
        };

        document.addEventListener("DOMContentLoaded", function() {
            new agGrid.Grid(document.getElementById('myGrid'), gridOptions);
        });

        function saveEditedItems() {
            const editedItems = gridOptions.api.getDataAsCsv();
            fetch("save_edited_items.php", {
                method: "POST",
                body: JSON.stringify({ editedItems }),
                headers: { "Content-Type": "application/json" }
            })
            .then(response => response.json())
            .then(data => alert(data.message))
            .catch(error => console.error("Error saving data:", error));
        }
    </script>
</body>
</html>
