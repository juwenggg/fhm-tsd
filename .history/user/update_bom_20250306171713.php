<?php
// update_bom.php
require '../connection/connection.php';

header('Content-Type: application/json');
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['save_edited_items'])) {
    $editedItems = json_decode($_POST['edited_items'], true);
    $quantityUpdates = json_decode($_POST['quantity_updates'], true);
    $userId = $_SESSION['id'];

    try {
        $pdo->beginTransaction();

        // Track affected SO numbers to update prepared_by field later
        $affectedSoNumbers = array();

        // Handle edited items
        foreach ($editedItems as $editedItem) {
            $stmt = $pdo->prepare("

