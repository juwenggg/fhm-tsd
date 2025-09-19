<?php
session_start();
include("../connection/connection.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get the form data
    $itemId = $_POST['id'];
    $itemNo = $_POST['item_no'];
    $qty = $_POST['qty'];
    $itemQty = $_POST['item_qty'];
    $unitOfPcs = $_POST['unit_of_pcs'];
    $panelName = $_POST['panel_name'];
    $panelDesc = $_POST['panel_name_desc'];
    $section = $_POST['section_name'];
    $type = $_POST['type'];
    $model = $_POST['model'];
    $description = $_POST['description'];
    $brand = $_POST['brand'];
    $remarks = $_POST['remarks'];

    // Prepare the update query
    $stmt = $pdo->prepare("UPDATE boc_items SET 
        qty = :qty,
        item_qty = :item_qty,
        unit_of_pcs = :unit_of_pcs,
        panel_name = :panel_name,
        panel_name_desc = :panel_name_desc,
        section_name = :section_name,
        type = :type,
        model = :model,
        description = :description,
        brand = :brand,
        remarks = :remarks
        WHERE id = :id");

    // Execute the query
    $stmt->execute([
        ':id' => $itemId,
        ':qty' => $qty,
        ':item_qty' => $itemQty,
        ':unit_of_pcs' => $unitOfPcs,
        ':panel_name' => $panelName,
        ':panel_name_desc' => $panelDesc,
        ':section_name' => $section,
        ':type' => $type,
        ':model' => $model,
        ':description' => $description,
        ':brand' => $brand,
        ':remarks' => $remarks
    ]);

    // Return success response
    echo json_encode(['success' => true]);
}

