<?php
require 'vendor/autoload.php';
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

require 'boc_extract_logic.php';
// require 'boc_extract_page.php';

include("../connection/connection.php");
$host = "localhost";
$username = "root";
$password = "";
$dbname = "fhe_mer";

try {
// Create a PDO connection
$pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
die("Could not connect to the database: " . $e->getMessage());
}


$stmt = $pdo->query("SELECT a.*, u.fullname 
                     FROM boc_archived_files a
                     JOIN user u ON a.archived_by = u.user_id
                     ORDER BY a.date_archived DESC");
$archivedFiles = $stmt->fetchAll(PDO::FETCH_ASSOC);



// Check if an AJAX request is made
if (isset($_POST['so_number'])) {   
    $so_number = $_POST['so_number']; 

    // Check if request is for getting sales order details
    if (isset($_POST['get_details'])) {
        // Prepare and execute the query to fetch sales order details
        $stmt = $pdo->prepare("SELECT prject_name, cust_name FROM so_number WHERE so_number = :so_number");
        $stmt->execute(['so_number' => $so_number]);
        $salesOrderDetails = $stmt->fetch(PDO::FETCH_ASSOC);

        // Modify the query to exclude types from boc_exclude_type
        $stmt = $pdo->prepare("
            SELECT h.*, b.* 
            FROM item_boc_header h
            JOIN item_boc_body b ON h.id = b.header_id
            WHERE h.so_number = :so_number
            AND b.boc_type NOT IN (
                SELECT UPPER(TRIM(exclude_type)) 
                FROM boc_exclude_type
            )
            AND b.boc_brand NOT IN (
                SELECT UPPER(TRIM(exclude_brand)) 
                FROM boc_exclude_brand
            )
            ORDER BY b.boc_type, b.boc_description
        ");
        $stmt->execute(['so_number' => $so_number]);
        $itemData = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Return combined data as JSON
        echo json_encode([
            'so_number' => $salesOrderDetails,
            'items' => $itemData
        ]);
        exit;
    }
}

// 
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['save_edited_items'])) {
    // Receive the edited items via AJAX
    $editedItems = json_decode($_POST['edited_items'], true);
    
    try {
        // Start a database transaction
        $pdo->beginTransaction();
        
        foreach ($editedItems as $editedItem) {
            // Find all existing items with the same original group
            $stmt = $pdo->prepare("
                SELECT id FROM item_boc_body 
                WHERE boc_type = :orig_type 
                AND boc_model = :orig_model 
                AND boc_ord_code = :orig_ord_code 
                AND boc_description = :orig_description 
                AND boc_brand = :orig_brand
            ");
            
            $stmt->execute([
                ':orig_type' => $editedItem['orig_type'],
                ':orig_model' => $editedItem['orig_model'],
                ':orig_ord_code' => $editedItem['orig_ord_code'],
                ':orig_description' => $editedItem['orig_description'],
                ':orig_brand' => $editedItem['orig_brand']
            ]);
            
            $groupItems = $stmt->fetchAll(PDO::FETCH_COLUMN);
            
            // If no items found, skip this iteration
            if (empty($groupItems)) continue;
            
            // Update all items in this group
            $updateStmt = $pdo->prepare("
                UPDATE item_boc_body 
                SET boc_type = :type, 
                    boc_model = :model, 
                    boc_ord_code = :ord_code,
                    boc_description = :description, 
                    boc_brand = :brand 
                WHERE id IN (" . implode(',', $groupItems) . ")
            ");
            
            $updateStmt->execute([
                ':type' => $editedItem['type'],
                ':model' => $editedItem['model'],
                ':ord_code' => $editedItem['ord_code'],
                ':description' => $editedItem['description'],
                ':brand' => $editedItem['brand']
            ]);
        }
        
        // Commit the transaction
        $pdo->commit();
        
        echo json_encode(['status' => 'success', 'message' => 'Items updated successfully']);
    } catch (Exception $e) {
        // Rollback the transaction in case of error
        $pdo->rollBack();
        echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    }
    exit;
}



if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['delete_item'])) {
    try {
        // Start a transaction
        $pdo->beginTransaction();

        // Get the item ID to delete
        $itemId = $_POST['item_id'];

        // First, find the details of the item to be deleted
        $stmt = $pdo->prepare("
            SELECT h.so_number, b.boc_type, b.boc_model, b.boc_ord_code, b.boc_description, b.boc_brand, b.header_id
            FROM item_boc_body b
            JOIN item_boc_header h ON b.header_id = h.id
            WHERE b.id = :id
        ");
        $stmt->execute(['id' => $itemId]);
        $itemDetails = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($itemDetails) {
            // Find and delete all items in the same group
            $deleteGroupStmt = $pdo->prepare("
                DELETE b FROM item_boc_body b
                JOIN item_boc_header h ON b.header_id = h.id
                WHERE h.so_number = :so_number
                AND b.boc_type = :type
                AND b.boc_model = :model
                AND b.boc_ord_code = :ord_code
                AND b.boc_description = :description
                AND b.boc_brand = :brand
            ");
            $deleteGroupStmt->execute([
                'so_number' => $itemDetails['so_number'],
                'type' => $itemDetails['boc_type'],
                'model' => $itemDetails['boc_model'],
                'ord_code' => $itemDetails['boc_ord_code'],
                'description' => $itemDetails['boc_description'],
                'brand' => $itemDetails['boc_brand']
            ]);

            // Check remaining items for this header_id
            $remainingItemsStmt = $pdo->prepare("
                SELECT COUNT(*) as remaining_items
                FROM item_boc_body
                WHERE header_id = :header_id
            ");
            $remainingItemsStmt->execute(['header_id' => $itemDetails['header_id']]);
            $remainingItemsCount = $remainingItemsStmt->fetch(PDO::FETCH_ASSOC)['remaining_items'];

            // If no items remain, delete the header and set is_bocUpload to 'no'
            if ($remainingItemsCount == 0) {
                // Delete the header
                $deleteHeaderStmt = $pdo->prepare("DELETE FROM item_boc_header WHERE id = :header_id");
                $deleteHeaderStmt->execute(['header_id' => $itemDetails['header_id']]);

                // Update is_bocUpload status in item table for the specific SO number
                $updateItemStmt = $pdo->prepare("UPDATE item SET is_bocUpload = 'no' WHERE so_number = :so_number");
                $updateItemStmt->execute(['so_number' => $itemDetails['so_number']]);
            }

            // Commit the transaction
            $pdo->commit();

            // Return success response
            echo json_encode(['status' => 'success']);
        } else {
            // Item not found
            throw new Exception("Item not found");
        }
    } catch (Exception $e) {
        // Rollback the transaction
        $pdo->rollBack();

        // Return error response
        echo json_encode([
            'status' => 'error',
            'message' => 'Failed to delete item: ' . $e->getMessage()
        ]);
    }
    exit;
}


// Get unique data for recommendation
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] === 'get_recomm') {
    try {
        // Fetch data from database
        $brands = $pdo->query("SELECT brand_name FROM boc_brand ORDER BY brand_name")->fetchAll(PDO::FETCH_ASSOC);
        $types = $pdo->query("SELECT type_name FROM boc_type ORDER BY type_name")->fetchAll(PDO::FETCH_ASSOC);
        $models = $pdo->query("SELECT model_name FROM boc_model ORDER BY model_name")->fetchAll(PDO::FETCH_ASSOC);
        $descriptions = $pdo->query("SELECT desc_name FROM boc_description ORDER BY desc_name")->fetchAll(PDO::FETCH_ASSOC);
        $sections = $pdo->query("SELECT section_name FROM boc_sections ORDER BY section_name")->fetchAll(PDO::FETCH_ASSOC);

        // Combine data into a response
        $response = [
            'brands' => $brands,
            'types' => $types,
            'models' => $models,
            'descriptions' => $descriptions,
            'sections' => $sections
        ];

        // Send JSON response
        header('Content-Type: application/json');
        echo json_encode($response);
        exit;
    } catch (Exception $e) {
        // Send error response
        header('Content-Type: application/json');
        echo json_encode([
            'error' => $e->getMessage()
        ]);
        exit;
    }
}





// Handler for saving first stage item details
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['save_first_stage_item'])) {
    try {
        // Start a transaction
        $pdo->beginTransaction();

        // Get data from POST
        $so_number = $_POST['so_number'];
        $item_number = $_POST['item_number'];
        $item_quantity = $_POST['item_quantity'];
        $panel_name = $_POST['panel_name'];
        $boc_unit_of_pcs = $_POST['boc_unit_of_pcs'] ?? null;
        $boc_panel_name_desc = $_POST['boc_panel_name_desc'] ?? null;

        // First, check if the Item # already exists for this SO Number
        $stmt = $pdo->prepare("
            SELECT id FROM item_boc_header 
            WHERE so_number = :so_number 
            AND boc_item_no = :item_number
        ");
        $stmt->execute([
            ':so_number' => $so_number,
            ':item_number' => $item_number
        ]);
        $existingHeader = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($existingHeader) {
            // Update existing header
            $stmt = $pdo->prepare("
                UPDATE item_boc_header 
                SET boc_qty = :item_quantity, 
                    boc_panel_name = :panel_name,
                    boc_unit_of_pcs = :boc_unit_of_pcs,
                    boc_panel_name_desc = :boc_panel_name_desc
                WHERE so_number = :so_number 
                AND boc_item_no = :item_number
            ");
            $result = $stmt->execute([
                ':item_quantity' => $item_quantity,
                ':panel_name' => $panel_name,
                ':boc_unit_of_pcs' => $boc_unit_of_pcs,
                ':boc_panel_name_desc' => $boc_panel_name_desc,
                ':so_number' => $so_number,
                ':item_number' => $item_number
            ]);
        } else {
            // Insert new header if not exists
            $stmt = $pdo->prepare("
                INSERT INTO item_boc_header 
                (so_number, boc_item_no, boc_qty, boc_panel_name, boc_unit_of_pcs, boc_panel_name_desc) 
                VALUES (:so_number, :item_number, :item_quantity, :panel_name, :boc_unit_of_pcs, :boc_panel_name_desc)
            ");
            $result = $stmt->execute([
                ':so_number' => $so_number,
                ':item_number' => $item_number,
                ':item_quantity' => $item_quantity,
                ':panel_name' => $panel_name,
                ':boc_unit_of_pcs' => $boc_unit_of_pcs,
                ':boc_panel_name_desc' => $boc_panel_name_desc
            ]);
        }

        // Commit the transaction
        $pdo->commit();

        // Return success response
        echo json_encode([
            'status' => 'success',
            'message' => $existingHeader ? 'Header item details updated successfully.' : 'Header item details saved successfully.'
        ]);
    } catch (Exception $e) {
        // Rollback the transaction
        $pdo->rollBack();

        // Return error response
        echo json_encode([
            'status' => 'error',
            'message' => 'Error saving header item: ' . $e->getMessage()
        ]);
    }
    exit;
}

// Handler for saving complete item details
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['save_complete_item'])) {
    try {
        // Start a transaction
        $pdo->beginTransaction();

        // Get data from POST
        $so_number = $_POST['so_number'];
        $item_number = $_POST['item_number'];
        $item_quantity = $_POST['item_quantity'];
        $panel_name = $_POST['panel_name'];
        $type = $_POST['type'];
        $model = $_POST['model'];
        $ordering_code = $_POST['ordering_code'];
        $description = $_POST['description'];
        $brand = $_POST['brand'];
        
        // New fields
        $boc_unit_of_pcs = $_POST['boc_unit_of_pcs'] ?? null;
        $boc_panel_name_desc = $_POST['boc_panel_name_desc'] ?? null;
        $boc_section = $_POST['boc_section'] ?? null;
        $boc_remarks = $_POST['boc_remarks'] ?? null;
        $boc_item_qty = $_POST['boc_item_qty'] ?? null; // Direct user input for item qty

        // First, find or create the header
        $stmt = $pdo->prepare("
            SELECT id, boc_qty FROM item_boc_header 
            WHERE so_number = :so_number 
            AND boc_item_no = :item_number 
            AND boc_panel_name = :panel_name
        ");
        $stmt->execute([
            ':so_number' => $so_number,
            ':item_number' => $item_number,
            ':panel_name' => $panel_name
        ]);
        $header = $stmt->fetch(PDO::FETCH_ASSOC);

        // If no header exists, create one
        if (!$header) {
            $stmt = $pdo->prepare("
                INSERT INTO item_boc_header 
                (so_number, boc_item_no, boc_qty, boc_panel_name, boc_unit_of_pcs, boc_panel_name_desc) 
                VALUES (:so_number, :item_number, :item_quantity, :panel_name, :boc_unit_of_pcs, :boc_panel_name_desc)
            ");
            $stmt->execute([
                ':so_number' => $so_number,
                ':item_number' => $item_number,
                ':item_quantity' => $item_quantity,
                ':panel_name' => $panel_name,
                ':boc_unit_of_pcs' => $boc_unit_of_pcs,
                ':boc_panel_name_desc' => $boc_panel_name_desc
            ]);
            $header_id = $pdo->lastInsertId();
            $header_qty = $item_quantity;
        } else {
            $header_id = $header['id'];
            $header_qty = $header['boc_qty'];
        }

        // Insert or update body details
        $stmt = $pdo->prepare("
            INSERT INTO item_boc_body 
            (header_id, boc_type, boc_model, boc_ord_code, 
             boc_description, boc_brand, boc_item_qty, 
             boc_section, boc_remarks) 
            VALUES (:header_id, :type, :model, :ordering_code, 
                    :description, :brand, :boc_item_qty, 
                    :boc_section, :boc_remarks)
        ");
        $stmt->execute([
            ':header_id' => $header_id,
            ':type' => $type,
            ':model' => $model,
            ':ordering_code' => $ordering_code,
            ':description' => $description,
            ':brand' => $brand,
            ':boc_item_qty' => $boc_item_qty, // Direct user input
            ':boc_section' => $boc_section,
            ':boc_remarks' => $boc_remarks
        ]);

        // Update is_bocUpload status in item table
        $stmt = $pdo->prepare("
            UPDATE item 
            SET is_bocUpload = 'yes' 
            WHERE so_number = :so_number
        ");
        $stmt->execute([':so_number' => $so_number]);

        // Commit the transaction
        $pdo->commit();

        // Return success response
        echo json_encode([
            'status' => 'success',
            'message' => 'Item details saved successfully'
        ]);
    } catch (Exception $e) {
        // Rollback the transaction
        $pdo->rollBack();

        // Return error response
        echo json_encode([
            'status' => 'error',
            'message' => 'Error saving complete item: ' . $e->getMessage()
        ]);
    }
    exit;
}




// Handler to get existing Item # for a specific SO Number
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['get_existing_item_numbers'])) {
    try {
        $so_number = $_POST['so_number'];

        // Fetch existing Item # for the SO Number
        $stmt = $pdo->prepare("
            SELECT DISTINCT boc_item_no, boc_qty, boc_panel_name, boc_unit_of_pcs, boc_panel_name_desc
            FROM item_boc_header
            WHERE so_number = :so_number
        ");
        $stmt->execute([':so_number' => $so_number]);
        $existingItems = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Return the existing items
        echo json_encode([
            'status' => 'success',
            'items' => $existingItems
        ]);
    } catch (Exception $e) {
        echo json_encode([
            'status' => 'error',
            'message' => $e->getMessage()
        ]);
    }
    exit;
}

// Handler to get specific Item # details
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['get_item_details'])) {
    try {
        $so_number = $_POST['so_number'];
        $item_number = $_POST['item_number'];

        // Fetch specific Item # details
        $stmt = $pdo->prepare("
            SELECT boc_qty, boc_panel_name, boc_unit_of_pcs, boc_panel_name_desc
            FROM item_boc_header
            WHERE so_number = :so_number AND boc_item_no = :item_number
        ");
        $stmt->execute([
            ':so_number' => $so_number,
            ':item_number' => $item_number
        ]);
        $itemDetails = $stmt->fetch(PDO::FETCH_ASSOC);

        // Return the item details
        echo json_encode([
            'status' => 'success',
            'details' => $itemDetails
        ]);
    } catch (Exception $e) {
        echo json_encode([
            'status' => 'error',
            'message' => $e->getMessage()
        ]);
    }
    exit;
}




// Handler for saving new body items
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['save_new_body_items'])) {
    try {
        // Start a database transaction
        $pdo->beginTransaction();

        // Get the SO number and items from POST data
        $so_number = $_POST['so_number'];
        $newItems = json_decode($_POST['items'], true);

        // First, find or create the header
        $stmt = $pdo->prepare("
            SELECT id FROM item_boc_header 
            WHERE so_number = :so_number 
            AND boc_item_no = :item_number
        ");

        // Prepare insert statement for body
        $insertBodyStmt = $pdo->prepare("
            INSERT INTO item_boc_body 
            (header_id, boc_type, boc_model, boc_ord_code, 
             boc_description, boc_brand, boc_item_qty, 
             boc_section, boc_remarks) 
            VALUES (:header_id, :type, :model, :ord_code, 
                    :description, :brand, :boc_item_qty, 
                    :section, :remarks)
        ");

        // Process each new item
        foreach ($newItems as $item) {
            // Check if header exists for this item number
            $stmt->execute([
                ':so_number' => $so_number,
                ':item_number' => $item['boc_item_no']
            ]);
            $header = $stmt->fetch(PDO::FETCH_ASSOC);

            // If no header exists, create one
            if (!$header) {
                $createHeaderStmt = $pdo->prepare("
                    INSERT INTO item_boc_header 
                    (so_number, boc_item_no, boc_qty, boc_panel_name) 
                    VALUES (:so_number, :item_number, :qty, :panel_name)
                ");
                $createHeaderStmt->execute([
                    ':so_number' => $so_number,
                    ':item_number' => $item['boc_item_no'],
                    ':qty' => $item['boc_qty'],
                    ':panel_name' => $item['boc_panel_name']
                ]);
                $header_id = $pdo->lastInsertId();
            } else {
                $header_id = $header['id'];
            }

            // Insert body item
            $insertBodyStmt->execute([
                ':header_id' => $header_id,
                ':type' => $item['boc_type'] ?? null,
                ':model' => $item['boc_model'] ?? null,
                ':ord_code' => $item['boc_ord_code'] ?? null,
                ':description' => $item['boc_description'] ?? null,
                ':brand' => $item['boc_brand'] ?? null,
                ':boc_item_qty' => $item['boc_item_qty'] ?? null,
                ':section' => $item['boc_section'] ?? null,
                ':remarks' => $item['boc_remarks'] ?? null
            ]);
        }

        // Update is_bocUpload status
        $updateStatusStmt = $pdo->prepare("
            UPDATE item 
            SET is_bocUpload = 'yes' 
            WHERE so_number = :so_number
        ");
        $updateStatusStmt->execute([':so_number' => $so_number]);

        // Commit the transaction
        $pdo->commit();

        // Return success response
        echo json_encode([
            'status' => 'success',
            'message' => 'Items saved successfully'
        ]);
    } catch (Exception $e) {
        // Rollback the transaction
        $pdo->rollBack();

        // Return error response
        echo json_encode([
            'status' => 'error',
            'message' => 'Error saving items: ' . $e->getMessage()
        ]);
    }
    exit;
}

?>