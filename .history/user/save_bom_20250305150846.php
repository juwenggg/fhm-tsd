<?php
require '../connection/connection.php';

// Check if the request is a POST request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get the POST data
    $soNumber = $_POST['so_number'] ?? '';
    $projectName = $_POST['project_name'] ?? '';
    $customerName = $_POST['customer_name'] ?? '';
    $bomData = $_POST['bom_data'] ?? [];

    // Validate input
    if (empty($soNumber) || empty($bomData)) {
        echo json_encode([
            'status' => 'error', 
            'message' => 'Missing required data'
        ]);
        exit;
    }

    try {
        // Start a database transaction
        $con->begin_transaction();

        // Insert into item_bom_header table
        $stmt_header = $con->prepare("INSERT INTO item_bom_header (
            so_number, 
            prject_name, 
            cust_name, 
            item_number, 
            bom_qty, 
            reference_number, 
            unit_of_pcs
        ) VALUES (?, ?, ?, ?, ?, ?, ?)");

        // Insert into item_bom_body table
        $stmt_body = $con->prepare("INSERT INTO item_bom_body (
            so_number, 
            qty, 
            type, 
            model, 
            brand, 
            description, 
            remarks
        ) VALUES (?, ?, ?, ?, ?, ?, ?)");

        // Process each row of BOM data
        foreach ($bomData as $row) {
            // Insert into header table
            $stmt_header->bind_param(
                "sssssss", 
                $soNumber, 
                $projectName, 
                $customerName, 
                $row['item_number'], 
                $row['item_qty'], 
                $row['ref_no'], 
                $row['unit_of_pcs']
            );
            $stmt_header->execute();

            // Insert into body table
            $stmt_body->bind_param(
                "sssssss", 
                $soNumber, 
                $row['components_qty'], 
                $row['type'], 
                $row['model'], 
                $row['brand'], 
                $row['description'], 
                $row['remarks']
            );
            $stmt_body->execute();
        }

        // Commit the transaction
        $con->commit();

        // Return success response
        echo json_encode([
            'status' => 'success', 
            'message' => 'BOM saved successfully'
        ]);

    } catch (Exception $e) {
        // Rollback the transaction in case of error
        $con->rollback();

        // Return error response
        echo json_encode([
            'status' => 'error', 
            'message' => 'Database error: ' . $e->getMessage()
        ]);
    } finally {
        // Close statements
        if (isset($stmt_header)) $stmt_header->close();
        if (isset($stmt_body)) $stmt_body->close();
    }
} else {
    // Invalid request method
    echo json_encode([
        'status' => 'error', 
        'message' => 'Invalid request method'
    ]);
}
?>