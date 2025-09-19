<?php
require 'vendor/autoload.php';
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

require 'boc_extract_logic.php';


include("../connection/connection.php");

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
if($_SESSION['department']=="tsd"){
    $userId = $_SESSION['id'];


    // Fetch the user's role ID
    $stmt = $pdo->prepare("SELECT r_id FROM role 
                           JOIN user_role ON role.r_id = user_role.role_id 
                           WHERE user_role.user_id = :user_id");
    $stmt->execute(['user_id' => $userId]);
    $userRole = $stmt->fetch(PDO::FETCH_ASSOC);

    $isApprovedVisible = ($userRole && $userRole['r_id'] == 1) ? true : false;
    $isCheckedVisible = ($userRole && $userRole['r_id'] == 2) ? true : false;

try {
    // Create a PDO connection
    $pdo = new PDO("mysql:host=$servername;dbname=$db", $username, $pw);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Could not connect to the database: " . $e->getMessage());
}



// Function to update status to "Done" if all required fields are populated
function updateStatusIfComplete($pdo, $so_number) {
    $stmt = $pdo->prepare("UPDATE item_bom_header 
                          SET status = 1 
                          WHERE so_number = :so_number 
                          AND prepared_by IS NOT NULL 
                          AND checked_by IS NOT NULL 
                          AND approved_by IS NOT NULL");
    
    $params = [
        'so_number' => $so_number
    ];
    
    $stmt->execute($params);
    $rowsAffected = $stmt->rowCount();
    
    if ($rowsAffected) {
        $stmt = $pdo->prepare("INSERT INTO material_master (so_number, material_id, source_type) 
                              SELECT :so_number, id, 'BOM' 
                              FROM item_bom_header 
                              WHERE so_number = :so_number");
        $stmt->execute($params);
    }
    
    return $rowsAffected;
}


// Handle the "Checked" form submission
if (isset($_POST['submit_checked']) && isset($_POST['checked'])) {
    $checked = $_POST['checked'];
    $so_number = $_POST['so_number'];
    $userId = $_SESSION['id'];
    
    try {
        // Begin transaction
        $pdo->beginTransaction();
        
        // Only update if 'yes' was selected and SO number is not empty
        if ($checked == 'yes' && !empty($so_number)) {
            // Update all items with the selected SO number
            $stmt = $pdo->prepare("UPDATE item_bom_header 
                            SET checked_by = :checked_by
                            WHERE so_number = :so_number");
            
            $params = [
                'checked_by' => $userId,
                'so_number' => $so_number
            ];
            
            $result = $stmt->execute($params);
            $rowsAffected = $stmt->rowCount();
            
            // Check if all required fields are filled and update status if needed
            $statusUpdated = updateStatusIfComplete($pdo, $so_number);
            
            // Commit transaction
            $pdo->commit();
            
            // Store success message in session
            $_SESSION['alert_type'] = 'success';
            $_SESSION['alert_message'] = "Success! $rowsAffected items have been updated.";
            if ($statusUpdated > 0) {
                $_SESSION['alert_message'] .= " $statusUpdated items marked as Done.";
            }
        } else {
            // If 'no' was selected or SO number is empty
            $pdo->rollBack();
            
            if (empty($so_number)) {
                $_SESSION['alert_type'] = 'error';
                $_SESSION['alert_message'] = 'SO Number is required.';
            } else {
                $_SESSION['alert_type'] = 'info';
                $_SESSION['alert_message'] = 'No changes were made to the database.';
            }
        }
    } catch (PDOException $e) {
        // Rollback transaction on error
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        
        $_SESSION['alert_type'] = 'error';
        $_SESSION['alert_message'] = 'Database error: ' . $e->getMessage();
    }
    
    // Redirect to the same page to prevent form resubmission
    header("Location: " . $_SERVER['PHP_SELF'] . (isset($_GET['tab']) ? "?tab=" . $_GET['tab'] : ""));
    exit;
}

// Display alert messages at the top of your page if they exist
if (isset($_SESSION['alert_type']) && isset($_SESSION['alert_message'])) {
    echo "<script>
        alert('" . addslashes($_SESSION['alert_message']) . "');
    </script>";
    
    // Clear the alert messages
    unset($_SESSION['alert_type']);
    unset($_SESSION['alert_message']);
}






// Handle the "Approved" form submission
if (isset($_POST['submit_approved']) && isset($_POST['approved'])) {
    $approved = $_POST['approved'];
    $so_number = $_POST['so_number'];
    $userId = $_SESSION['id'];
    
    try {
        // Begin transaction
        $pdo->beginTransaction();
        
        // Only update if 'yes' was selected and SO number is not empty
        if ($approved == 'yes' && !empty($so_number)) {
            // Update all items with the selected SO number
            $stmt = $pdo->prepare("UPDATE item_bom_header 
                            SET approved_by = :approved_by
                            WHERE so_number = :so_number");
            
            $params = [
                'approved_by' => $userId,
                'so_number' => $so_number
            ];
            
            $result = $stmt->execute($params);
            $rowsAffected = $stmt->rowCount();
            
            // Check if all required fields are filled and update status if needed
            $statusUpdated = updateStatusIfComplete($pdo, $so_number);
            
            // Commit transaction
            $pdo->commit();
            
            // Store success message in session
            $_SESSION['alert_type'] = 'success';
            $_SESSION['alert_message'] = "Success! $rowsAffected items have been updated.";
            if ($statusUpdated > 0) {
                $_SESSION['alert_message'] .= " $statusUpdated items marked as Done.";
            }
        } else {
            // If 'no' was selected or SO number is empty
            $pdo->rollBack();
            
            if (empty($so_number)) {
                $_SESSION['alert_type'] = 'error';
                $_SESSION['alert_message'] = 'SO Number is required.';
            } else {
                $_SESSION['alert_type'] = 'info';
                $_SESSION['alert_message'] = 'No changes were made to the database.';
            }
        }
    } catch (PDOException $e) {
        // Rollback transaction on error
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        
        $_SESSION['alert_type'] = 'error';
        $_SESSION['alert_message'] = 'Database error: ' . $e->getMessage();
    }
    
    // Redirect to the same page to prevent form resubmission
    header("Location: " . $_SERVER['PHP_SELF'] . (isset($_GET['tab']) ? "?tab=" . $_GET['tab'] : ""));
    exit;
}

// Display alert messages at the top of your page if they exist
if (isset($_SESSION['alert_type']) && isset($_SESSION['alert_message'])) {
    echo "<script>
        alert('" . addslashes($_SESSION['alert_message']) . "');
    </script>";
    
    // Clear the alert messages
    unset($_SESSION['alert_type']);
    unset($_SESSION['alert_message']);
}




// BOM Spreadsheet
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['generate_bom'])) {

    // Get selected item IDs from POST
    $selectedItemIds = $_POST['selected_item_ids'] ?? [];

    // Function to convert column number to letter
    function columnLetter($n) {
        $result = '';
        while ($n > 0) {
            $remainder = ($n - 1) % 26;
            $result = chr(65 + $remainder) . $result;
            $n = floor(($n - 1) / 26);
        }
        return $result;
    }

    // Get the selected SO number
    $so_number = $_POST['so_number'];


    // Find the unique groups of selected items
    $stmt = $pdo->prepare("
        SELECT DISTINCT 
            h.so_number,
            b.type,  
            b.ord_code, 
            b.description
        FROM item_bom_body b
        JOIN item_bom_header h ON h.id = b.bom_header_id
        WHERE b.id IN (" . implode(',', array_map('intval', $selectedItemIds)) . ")
    ");
    $stmt->execute();
    $uniqueGroups = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Collect all item IDs in these groups
    $groupItemIds = [];
    foreach ($uniqueGroups as $group) {
        $stmt = $pdo->prepare("
            SELECT b.id
            FROM item_bom_body b
            JOIN item_bom_header h ON h.id = b.bom_header_id
            WHERE h.so_number = :so_number
            AND b.type = :type
            AND b.ord_code = :ord_code
            AND b.description = :description
        ");
        $stmt->execute([
            ':so_number' => $group['so_number'],
            ':type' => $group['type'],
            ':ord_code' => $group['ord_code'],
            ':description' => $group['description'],
        ]);
        $groupItemIds = array_merge($groupItemIds, $stmt->fetchAll(PDO::FETCH_COLUMN));
    }

    $groupItemIds = array_map('intval', array_unique($groupItemIds));

    if (empty($groupItemIds)) {
        exit('No items selected or found in the groups.');
    }



    // Create a new spreadsheet object
    $spreadsheet = new Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();

    // Remove gridlines
    $spreadsheet->getActiveSheet()->setShowGridLines(false);

    // Set the values in specific cells
    $sheet->getStyle('E1')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
    $sheet->setCellValue('E1', 'FUJI-HAYA ELECTRIC CORP. PHILS.');
    $sheet->getStyle('E1')->getFont()->setSize(18);
    $sheet->getStyle('E1')->getFont()->setBold(true);

    $sheet->getStyle('E2')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
    $sheet->setCellValue('E2', 'Canlubang, Laguna');
    $sheet->getStyle('E2')->getFont()->setItalic(true);
    $sheet->getStyle('E2')->getFont()->setSize(12);

    $sheet->getStyle('E3')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
    $sheet->setCellValue('E3', 'Bill of Materials');
    $sheet->getStyle('E3')->getFont()->setBold(true);
    $sheet->getStyle('E3')->getFont()->setSize(14);

    // Fetch SO details
    $stmt = $pdo->prepare("SELECT prject_name, cust_name FROM so_number WHERE so_number = :so_number");
    $stmt->execute(['so_number' => $so_number]);
    $soDetails = $stmt->fetch(PDO::FETCH_ASSOC);

    // Populate SO details
    $sheet->setCellValue('B4', $soDetails['cust_name']);
    $sheet->setCellValue('B5', $soDetails['prject_name']);
    $sheet->setCellValue('B6', $so_number);
    $sheet->setCellValue('B7', date('F j, Y'));

    $sheet->setCellValue('A4', 'Customer:');
    $sheet->getStyle('A4')->getFont()->setBold(true)->setName('Arial');
    $sheet->setCellValue('A5', 'Project:');
    $sheet->getStyle('A5')->getFont()->setBold(true)->setName('Arial');
    $sheet->setCellValue('A6', 'S.O. #:');
    $sheet->getStyle('A6')->getFont()->setBold(true)->setName('Arial');
    $sheet->setCellValue('A7', 'Date:');
    $sheet->getStyle('A7')->getFont()->setBold(true)->setName('Arial');
    $sheet->setCellValue('A8', 'Landed Cost:');
    $sheet->getStyle('A8')->getFont()->setBold(true)->setName('Arial');
    $sheet->setCellValue('A9', 'Reference #:');

    $sheet->getStyle('A9')->getFont()->setBold(true)->setName('Arial');
    $sheet->setCellValue('M5', 'Prepared by:');
    $sheet->getStyle('M5')->getFont()->setBold(true)->setName('Arial');

    $stmt = $pdo->prepare("SELECT prepared_by FROM item_bom_header WHERE so_number = :so_number");
    $stmt->execute(['so_number' => $so_number]);
    $preparedBy = $stmt->fetch(PDO::FETCH_COLUMN);
    $stmt = $pdo->prepare("SELECT fullname FROM user WHERE user_id = :user_id");
    $stmt->execute(['user_id' => $preparedBy]);
    $checker = $stmt->fetch(PDO::FETCH_ASSOC);
    $sheet->setCellValue('N5', $checker['fullname']);
    $sheet->getStyle('N5')->getFont()->setName('Arial');

    $sheet->setCellValue('M6', 'Checked by:');
    $sheet->getStyle('M6')->getFont()->setBold(true)->setName('Arial');

    $stmt = $pdo->prepare("SELECT checked_by FROM item_bom_header WHERE so_number = :so_number");
    $stmt->execute(['so_number' => $so_number]);
    $checkedBy = $stmt->fetch(PDO::FETCH_COLUMN);
    $stmt = $pdo->prepare("SELECT fullname FROM user WHERE user_id = :user_id");
    $stmt->execute(['user_id' => $checkedBy]);
    $checker = $stmt->fetch(PDO::FETCH_ASSOC);
    $sheet->setCellValue('N6', $checker['fullname']);
    $sheet->getStyle('N6')->getFont()->setName('Arial');

    $sheet->setCellValue('M7', 'Approved by:');
    $sheet->getStyle('M7')->getFont()->setBold(true)->setName('Arial');

    $stmt = $pdo->prepare("SELECT approved_by FROM item_bom_header WHERE so_number = :so_number");
    $stmt->execute(['so_number' => $so_number]);
    $approvedBy = $stmt->fetch(PDO::FETCH_COLUMN);
    $stmt = $pdo->prepare("SELECT fullname FROM user WHERE user_id = :user_id");
    $stmt->execute(['user_id' => $approvedBy]);
    $checker = $stmt->fetch(PDO::FETCH_ASSOC);
    $sheet->setCellValue('N7', $checker['fullname']);
    $sheet->getStyle('N7')->getFont()->setName('Arial');

    // Prepare table headers
    $sheet->mergeCells('A10:A12');
    $sheet->setCellValue('A10', 'NO.');
    $sheet->getStyle('A10')->getFont()->setBold(true);
    $sheet->getStyle('A10')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
    $sheet->getStyle('A10')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
    
    $sheet->mergeCells('B10:B12');
    $sheet->setCellValue('B10', 'SYMBOL');
    $sheet->getStyle('B10')->getFont()->setBold(true);
    $sheet->getStyle('B10')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
    $sheet->getStyle('B10')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);

    $sheet->mergeCells('C10:C12');
    $sheet->setCellValue('C10', 'ORDERING CODE');
    $sheet->getStyle('C10')->getFont()->setBold(true);
    $sheet->getStyle('C10')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
    $sheet->getStyle('C10')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);

    $sheet->mergeCells('D10:D12');
    $sheet->setCellValue('D10', 'DESCRIPTION');
    $sheet->getStyle('D10')->getFont()->setBold(true);
    $sheet->getStyle('D10')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
    $sheet->getStyle('D10')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);

    $sheet->mergeCells('E10:E12');
    $sheet->setCellValue('E10', 'UNIT');
    $sheet->getStyle('E10')->getFont()->setBold(true);
    $sheet->getStyle('E10')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
    $sheet->getStyle('E10')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);

    $sheet->mergeCells('F10');
    $sheet->setCellValue('F10', 'ITEM #');
    $sheet->getStyle('F10')->getFont()->setBold(true);
    $sheet->getStyle('F10')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
    $sheet->getStyle('F10')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);

    $sheet->mergeCells('F11');
    $sheet->setCellValue('F11', 'QTY');
    $sheet->getStyle('F11')->getFont()->setBold(true);
    $sheet->getStyle('F11')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
    $sheet->getStyle('F11')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);

    $sheet->mergeCells('F12');
    $sheet->setCellValue('F12', 'TOTAL');
    $sheet->getStyle('F12')->getFont()->setBold(true);
    $sheet->getStyle('F12')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
    $sheet->getStyle('F12')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
    $sheet->getStyle('F12')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('daeef3');




    // fetch all items for these groups
    $stmt = $pdo->prepare("
        SELECT 
            b.*,
            h.item_number,
            h.bom_qty,
            h.panel_name,
            h.unit_of_pcs
        FROM item_bom_body b
        JOIN item_bom_header h ON h.id = b.bom_header_id
        WHERE b.id IN (" . implode(',', $groupItemIds) . ")
        ORDER BY b.type, b.description
    ");
    $stmt->execute();
    $bomData = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Remove text within parentheses that contains "in lieu"
    function cleanDescription($description) {
        $description = preg_replace('/\s*\(.*in\s+lieu.*\)/i', '', $description);
        return trim($description);
    }

    // Organize data with corrected field references
    $matrix = [];
    $itemNumbers = [];
    $panelNames = [];
    $itemQtyMap = [];
    $panelNameMap = [];

    foreach ($bomData as $row) {
        // Create a unique key for grouping
        $key = $row['type'] . '|' . 
            $row['ord_code'] . '|' .
            cleanDescription($row['description']) . '|' . 
            $row['brand'] . '|';

        // Track unique item numbers
        if (!in_array($row['item_number'], $itemNumbers)) {
            $itemNumbers[] = $row['item_number'];
            $itemQtyMap[$row['item_number']] = $row['bom_qty'];
            $panelNameMap[$row['item_number']] = $row['panel_name'];
        }

        // Initialize matrix entry if not exists
        if (!isset($matrix[$key])) {
            $matrix[$key] = [
                'type' => $row['type'],
                'ord_code' => $row['ord_code'],
                'description' => cleanDescription($row['description']),
                'brand' => $row['brand'],
                'unit_of_pcs' => $row['unit_of_pcs'],
                'items' => [],
                'panels' => []
            ];
        }

        // Create a unique key for this item and panel combination
        $itemPanelKey = $row['item_number'] . '|' . $row['panel_name'];
        
        // Group items with same attributes and sum their quantities
        if (!isset($matrix[$key]['items'][$itemPanelKey])) {
            $matrix[$key]['items'][$itemPanelKey] = [
                'item_no' => $row['item_number'],
                'qty' => $row['bom_qty'],
                'panel' => $row['panel_name'],
                'initial_qty' => $row['qty']
            ];
        } else {
            // Add to existing initial quantity
            $matrix[$key]['items'][$itemPanelKey]['initial_qty'] += $row['qty'];
        }

        // Calculate final quantity after grouping
        $calculatedQty = $matrix[$key]['items'][$itemPanelKey]['initial_qty'] * 
                        $matrix[$key]['items'][$itemPanelKey]['qty'];
        
        // Update calculated quantity
        $matrix[$key]['items'][$itemPanelKey]['calculated_qty'] = $calculatedQty;
        
        // Update panel totals
        $matrix[$key]['panels'][$row['panel_name']] = $calculatedQty;
    }

    // Sort item numbers numerically
    usort($itemNumbers, function($a, $b) {
        return intval($a) - intval($b);
    });

    // Define the custom type order
    $typeOrder = ['VCB', 'ACB', 'MCCB', 'MCB'];

    // Sort matrix by type in ascending order
    usort($matrix, function($a, $b) use ($typeOrder) {
        // Check if both types are in the custom order
        $aIndex = array_search($a['type'], $typeOrder);
        $bIndex = array_search($b['type'], $typeOrder);
    
        // If both types are in the custom order
        if ($aIndex !== false && $bIndex !== false) {
            return $aIndex - $bIndex;
        }
    
        // If only one type is in the custom order
        if ($aIndex !== false) return -1;
        if ($bIndex !== false) return 1;
    
        // If neither type is in the custom order, sort alphabetically
        return strcmp($a['type'], $b['type']);
    });


    foreach ($itemNumbers as $itemNo) {
        $finalItemNumbers[] = $itemNo;
        $finalPanelNames[] = $panelNameMap[$itemNo];
    }

    // Replace original arrays with sorted versions
    $itemNumbers = $finalItemNumbers;
    $panelNames = $finalPanelNames;



    // Item # Horizontally
    $colIndex = 7; // Start from column G10
    foreach ($itemNumbers as $itemNumber) {
        $col = columnLetter($colIndex); 
        $sheet->setCellValue($col . '10', $itemNumber);
        $sheet->getStyle($col . '10')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $colIndex++;
    }

    // Qty. Horizontally
    $colIndex = 7; // Start from column G11
    foreach ($itemNumbers as $itemNumber) {
        $col = columnLetter($colIndex); 
        $qty = $itemQtyMap[$itemNumber] ?? '-';
        $sheet->setCellValue($col . '11', $qty);
        $sheet->getStyle($col . '11')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $colIndex++;
    }

    // Panel Name Horizontally
    $colIndex3 = 7; // Start from column G12
    foreach ($panelNames as $panel) {
        $col = columnLetter($colIndex3); 
        $sheet->setCellValue($col . '12', $panel);
        $sheet->getStyle($col . '12')->getAlignment()->setTextRotation(90);
        $sheet->getStyle($col . '12')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle($col . '12')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $colIndex3++;
    }


    // Remarks
    $remarksCol = columnLetter($colIndex3); 
    $sheet->mergeCells($remarksCol . '10:' . $remarksCol . '12');
    $sheet->setCellValue($remarksCol . '10', 'REMARKS');
    $sheet->getStyle($remarksCol . '10')->getFont()->setBold(true);
    $sheet->getStyle($remarksCol . '10')->getAlignment()->setTextRotation(90);
    $sheet->getStyle($remarksCol . '10')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
    $sheet->getStyle($remarksCol . '10')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);


    // Fill Data value into Table
    $rowIndex = 13; // Start from row 13
    $no = 1;
    foreach ($matrix as $item) {
        // Set the values in the main table
        $sheet->setCellValue('A' . $rowIndex, $no++);
        $sheet->getStyle('A' . $rowIndex)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A' . $rowIndex)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->setCellValue('B' . $rowIndex, $item['type']);
        $sheet->getStyle('B' . $rowIndex)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('B' . $rowIndex)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->setCellValue('C' . $rowIndex, $item['ord_code']);
        $sheet->getStyle('C' . $rowIndex)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('C' . $rowIndex)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        // $sheet->getColumnDimension('C')->setAutoSize(true);
        $sheet->setCellValue('D' . $rowIndex, $item['description']);
        // $sheet->getStyle('D' . $rowIndex)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        // $sheet->getStyle('D' . $rowIndex)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        // $sheet->getColumnDimension('D')->setAutoSize(true);
        $sheet->setCellValue('E' . $rowIndex, $item['unit_of_pcs']);
        $sheet->getStyle('E' . $rowIndex)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('E' . $rowIndex)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        // $sheet->getColumnDimension('E')->setAutoSize(true);
        $sheet->getStyle('E' . $rowIndex)->getAlignment()->setWrapText(true);
        
        
        // hold the row sum for Total calculation
        $rowSum = 0;
    
        $colIndex = 7; // Start from column 8 (H)
        foreach ($panelNames as $panel) {
            $col = columnLetter($colIndex); // Convert column number to letter (H, I J,...)
            
            $value = $item['panels'][$panel] ?? ''; 
            
            // Ensure $value is numeric before summing it
            $numericValue = is_numeric($value) ? floatval($value) : 0;
            
            $sheet->setCellValue($col . $rowIndex, $value); 
            $sheet->getStyle($col . $rowIndex)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER); 
            $sheet->getStyle($col . $rowIndex)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER); 
            
            $rowSum += $numericValue;  // Add the numeric value to rowSum
            
            $colIndex++;
        }
        
        
        // Sum of the matrix per row
        $sheet->setCellValue('F' . $rowIndex, $rowSum); // Total column is in G
        $sheet->getStyle('F' . $rowIndex)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('F' . $rowIndex)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('F' . $rowIndex)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('daeef3');
        
        // Add empty Remarks column
        $sheet->setCellValue($remarksCol . $rowIndex, ''); // Empty remarks cell
        
        $rowIndex++;
    }



    // Set column widths
    $sheet->getColumnDimension('A')->setWidth(15);
    $sheet->getColumnDimension('B')->setWidth(15);
    $sheet->getColumnDimension('C')->setWidth(25);
    $sheet->getColumnDimension('D')->setWidth(50);
    $sheet->getColumnDimension('E')->setWidth(15);
    $sheet->getColumnDimension('F')->setWidth(15);
    $sheet->getColumnDimension('M')->setWidth(15);



    // Apply borders to the entire range
    $styleArray = [
        'borders' => [
            'allBorders' => [
                'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                'color' => ['argb' => '000000'], // Black color
            ],
        ],
    ];

    // Apply the border style to the entire range from A10 to the last column used
    $lastColumn = $remarksCol;
    $sheet->getStyle('A10:' . $lastColumn . ($rowIndex - 1))->applyFromArray($styleArray);

    

    // Freeze panes for the first 11 rows and column upto F
    $sheet->freezePane('G13');
    
    
    // Ensure no output before headers
    ob_clean();
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    $filename = $so_number . '_BOM.xlsx';
    header('Content-Disposition: attachment;filename="' . $filename . '"');
    header('Cache-Control: max-age=0');
    $writer = new Xlsx($spreadsheet);
    $writer->save('php://output');
    exit();
}











// BOM Addendum Spreadsheet
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['generate_bom_addendum'])) {

    // Get selected item IDs from POST
    $selectedItemIds = $_POST['selected_item_ids'] ?? [];

    // Function to convert column number to letter
    function columnLetter($n) {
        $result = '';
        while ($n > 0) {
            $remainder = ($n - 1) % 26;
            $result = chr(65 + $remainder) . $result;
            $n = floor(($n - 1) / 26);
        }
        return $result;
    }

    // Get the selected SO number
    $so_number = $_POST['so_number'];


    // Find the unique groups of selected items
    $stmt = $pdo->prepare("
        SELECT DISTINCT 
            h.so_number,
            b.type,  
            b.ord_code, 
            b.description
        FROM item_bom_body b
        JOIN item_bom_header h ON h.id = b.bom_header_id
        WHERE b.id IN (" . implode(',', array_map('intval', $selectedItemIds)) . ")
    ");
    $stmt->execute();
    $uniqueGroups = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Collect all item IDs in these groups
    $groupItemIds = [];
    foreach ($uniqueGroups as $group) {
        $stmt = $pdo->prepare("
            SELECT b.id
            FROM item_bom_body b
            JOIN item_bom_header h ON h.id = b.bom_header_id
            WHERE h.so_number = :so_number
            AND b.type = :type
            AND b.ord_code = :ord_code
            AND b.description = :description
        ");
        $stmt->execute([
            ':so_number' => $group['so_number'],
            ':type' => $group['type'],
            ':ord_code' => $group['ord_code'],
            ':description' => $group['description'],
        ]);
        $groupItemIds = array_merge($groupItemIds, $stmt->fetchAll(PDO::FETCH_COLUMN));
    }

    $groupItemIds = array_map('intval', array_unique($groupItemIds));

    if (empty($groupItemIds)) {
        exit('No items selected or found in the groups.');
    }

    // Create a new spreadsheet object
    $spreadsheet = new Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();

    // Remove gridlines
    $spreadsheet->getActiveSheet()->setShowGridLines(false);

    // Set the values in specific cells
    $sheet->getStyle('E1')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
    $sheet->setCellValue('E1', 'FUJI-HAYA ELECTRIC CORP. PHILS.');
    $sheet->getStyle('E1')->getFont()->setSize(18);
    $sheet->getStyle('E1')->getFont()->setBold(true);

    $sheet->getStyle('E2')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
    $sheet->setCellValue('E2', 'Canlubang, Laguna');
    $sheet->getStyle('E2')->getFont()->setItalic(true);
    $sheet->getStyle('E2')->getFont()->setSize(12);

    $sheet->getStyle('E3')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
    $sheet->setCellValue('E3', 'Bill of Materials');
    $sheet->getStyle('E3')->getFont()->setBold(true);
    $sheet->getStyle('E3')->getFont()->setSize(14);

    // Fetch SO details
    $stmt = $pdo->prepare("SELECT prject_name, cust_name FROM so_number WHERE so_number = :so_number");
    $stmt->execute(['so_number' => $so_number]);
    $soDetails = $stmt->fetch(PDO::FETCH_ASSOC);

    // Populate SO details
    $sheet->setCellValue('B4', $soDetails['cust_name']);
    $sheet->setCellValue('B5', $soDetails['prject_name']);
    $sheet->setCellValue('B6', $so_number);
    $sheet->setCellValue('B7', date('F j, Y'));

    $sheet->setCellValue('A4', 'Customer:');
    $sheet->getStyle('A4')->getFont()->setBold(true)->setName('Arial');
    $sheet->setCellValue('A5', 'Project:');
    $sheet->getStyle('A5')->getFont()->setBold(true)->setName('Arial');
    $sheet->setCellValue('A6', 'S.O. #');
    $sheet->getStyle('A6')->getFont()->setBold(true)->setName('Arial');
    $sheet->setCellValue('A7', 'Date:');
    $sheet->getStyle('A7')->getFont()->setBold(true)->setName('Arial');
    $sheet->setCellValue('A8', 'Landed Cost:');
    $sheet->getStyle('A8')->getFont()->setBold(true)->setName('Arial');
    $sheet->setCellValue('A9', 'Reference #:');
    $sheet->getStyle('A9')->getFont()->setBold(true)->setName('Arial');
    $sheet->setCellValue('M5', 'Prepared by:');
    $sheet->getStyle('M5')->getFont()->setBold(true)->setName('Arial');
    $stmt = $pdo->prepare("SELECT prepared_by FROM item_boc_header WHERE so_number = :so_number");
    $stmt->execute(['so_number' => $so_number]);
    $preparedBy = $stmt->fetch(PDO::FETCH_COLUMN);
    $stmt = $pdo->prepare("SELECT fullname FROM user WHERE user_id = :user_id");
    $stmt->execute(['user_id' => $preparedBy]);
    $checker = $stmt->fetch(PDO::FETCH_ASSOC);
    $sheet->setCellValue('N5', $checker['fullname']);
    $sheet->getStyle('N5')->getFont()->setName('Arial');

    $sheet->setCellValue('M6', 'Checked by:');
    $sheet->getStyle('M6')->getFont()->setBold(true)->setName('Arial');
    $stmt = $pdo->prepare("SELECT checked_by FROM item_boc_header WHERE so_number = :so_number");
    $stmt->execute(['so_number' => $so_number]);
    $checkedBy = $stmt->fetch(PDO::FETCH_COLUMN);
    $stmt = $pdo->prepare("SELECT fullname FROM user WHERE user_id = :user_id");
    $stmt->execute(['user_id' => $checkedBy]);
    $checker = $stmt->fetch(PDO::FETCH_ASSOC);
    $sheet->setCellValue('N6', $checker['fullname']);
    $sheet->getStyle('N6')->getFont()->setName('Arial');
    
    $sheet->setCellValue('M7', 'Approved by:');
    $sheet->getStyle('M7')->getFont()->setBold(true)->setName('Arial');
    $stmt = $pdo->prepare("SELECT approved_by FROM item_boc_header WHERE so_number = :so_number");
    $stmt->execute(['so_number' => $so_number]);
    $approvedBy = $stmt->fetch(PDO::FETCH_COLUMN);
    $stmt = $pdo->prepare("SELECT fullname FROM user WHERE user_id = :user_id");
    $stmt->execute(['user_id' => $approvedBy]);
    $checker = $stmt->fetch(PDO::FETCH_ASSOC);
    $sheet->setCellValue('N7', $checker['fullname']);
    $sheet->getStyle('N7')->getFont()->setName('Arial');

    // Prepare table headers
    $sheet->mergeCells('A10:A12');
    $sheet->setCellValue('A10', 'NO.');
    $sheet->getStyle('A10')->getFont()->setBold(true);
    $sheet->getStyle('A10')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
    $sheet->getStyle('A10')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);

    $sheet->mergeCells('B10:B12');
    $sheet->setCellValue('B10', 'SYMBOL');
    $sheet->getStyle('B10')->getFont()->setBold(true);
    $sheet->getStyle('B10')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
    $sheet->getStyle('B10')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);

    $sheet->mergeCells('C10:C12');
    $sheet->setCellValue('C10', 'ORDERING CODE');
    $sheet->getStyle('C10')->getFont()->setBold(true);
    $sheet->getStyle('C10')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
    $sheet->getStyle('C10')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);

    $sheet->mergeCells('D10:D12');
    $sheet->setCellValue('D10', 'DESCRIPTION');
    $sheet->getStyle('D10')->getFont()->setBold(true);
    $sheet->getStyle('D10')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
    $sheet->getStyle('D10')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);

    $sheet->mergeCells('E10:E12');
    $sheet->setCellValue('E10', 'ORDERING UNIT');
    $sheet->getStyle('E10')->getFont()->setBold(true);
    $sheet->getStyle('E10')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
    $sheet->getStyle('E10')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);

    $sheet->mergeCells('F10:F12');
    $sheet->setCellValue('F10', 'ADDITIVE/DEDUCTIVE');
    $sheet->getStyle('F10')->getFont()->setBold(true);
    $sheet->getStyle('F10')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
    $sheet->getStyle('F10')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);

    $sheet->mergeCells('G10:G12');
    $sheet->setCellValue('G10', 'TOTAL (NEW)');
    $sheet->getStyle('G10')->getFont()->setBold(true);
    $sheet->getStyle('G10')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
    $sheet->getStyle('G10')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);

    $sheet->mergeCells('H10');
    $sheet->setCellValue('H10', 'ITEM #');
    $sheet->getStyle('H10')->getFont()->setBold(true);
    $sheet->getStyle('H10')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
    $sheet->getStyle('H10')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);

    $sheet->mergeCells('H11');
    $sheet->setCellValue('H11', 'QTY');
    $sheet->getStyle('H11')->getFont()->setBold(true);
    $sheet->getStyle('H11')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
    $sheet->getStyle('H11')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);

    $sheet->mergeCells('H12');
    $sheet->setCellValue('H12', 'TOTAL (OLD)');
    $sheet->getStyle('H12')->getFont()->setBold(true);
    $sheet->getStyle('H12')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
    $sheet->getStyle('H12')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
    $sheet->getStyle('H12')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('daeef3');

    // Get data for the addendum items
    $query = "
        SELECT 
            b.*,
            h.item_number,
            h.bom_qty,
            h.panel_name,
            h.unit_of_pcs,
            b.qty AS calculated_qty  
        FROM item_bom_body b
        JOIN item_bom_header h ON h.id = b.bom_header_id
        WHERE b.id IN (" . implode(',', $groupItemIds) . ")
        ORDER BY b.type, b.description
    ";
        
    $stmt = $pdo->prepare($query);
    $stmt->execute();
    $allItems = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Get the latest addendum records
    $addendumQuery = "
        SELECT bad.*
        FROM bom_add_deduc bad
        INNER JOIN (
            SELECT bom_body_id, MAX(id) as max_id
            FROM bom_add_deduc
            GROUP BY bom_body_id
        ) latest ON bad.id = latest.max_id
        WHERE bad.bom_header_id IN (
            SELECT id FROM item_bom_header WHERE so_number = :so_number
        )
        AND bad.bom_body_id IN (" . implode(',', $groupItemIds) . ")
    ";
    $stmt = $pdo->prepare($addendumQuery);
    $stmt->execute(['so_number' => $so_number]);
    $latestAddendums = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Map the addendum data by body_id for easy access
    $addendumMap = [];
    foreach ($latestAddendums as $addendum) {
        $addendumMap[$addendum['bom_body_id']] = $addendum;
    }

    // Organize data similar to the client-side rendering
    $matrix = [];
    $itemsWithValues = []; // Track items that have values

    foreach ($allItems as $item) {
        if ($item['calculated_qty'] > 0) {
            $itemsWithValues[] = $item['item_number'];
        }
    }
    $itemsWithValues = array_unique($itemsWithValues);

    // Sort item numbers and generate columns
    usort($itemsWithValues, function($a, $b) {
        return intval($a) - intval($b);
    });
    
    foreach ($allItems as $item) {
        $key = $item['type'] . '|' . 
               $item['model'] . '|' . 
               $item['ord_code'] . '|' .
               $item['description'] . '|' . 
               $item['brand'];
        
        if (!isset($matrix[$key])) {
            $matrix[$key] = [
                'id' => $item['id'],
                'type' => $item['type'],
                'model' => $item['model'],
                'ord_code' => $item['ord_code'],
                'description' => $item['description'],
                'brand' => $item['brand'],
                'unit_of_pcs' => $item['unit_of_pcs'],
                'items' => [],
                'panels' => []
            ];
        }

        $itemPanelKey = $item['item_number'] . '|' . $item['panel_name'];
        
        if (!isset($matrix[$key]['items'][$itemPanelKey])) {
            $matrix[$key]['items'][$itemPanelKey] = [
                'item_no' => $item['item_number'],
                'qty' => $item['bom_qty'],
                'panel' => $item['panel_name'],
                'initial_qty' => $item['qty'], // Changed from calculated_qty / bom_qty
                'calculated_qty' => $item['qty'] * $item['bom_qty'], // Multiply qty by bom_qty
                'grouped_items' => [$item]
            ];
            
            // Store the original quantity from latest addendum if available
            if (isset($addendumMap[$item['id']])) {
                $matrix[$key]['items'][$itemPanelKey]['orig_qty'] = $addendumMap[$item['id']]['bom_orig_qty'];
                $matrix[$key]['items'][$itemPanelKey]['diff_qty'] = $addendumMap[$item['id']]['bom_dif_qty'];
            } else {
                $matrix[$key]['items'][$itemPanelKey]['orig_qty'] = $item['qty']; // Use the direct qty
                $matrix[$key]['items'][$itemPanelKey]['diff_qty'] = 0;
            }
            
            // If this item has a quantity, add it to our tracking array
            if ($item['qty'] > 0) {
                if (!in_array($item['item_number'], $itemsWithValues)) {
                    $itemsWithValues[] = $item['item_number'];
                }
            }
        } else {
            $matrix[$key]['items'][$itemPanelKey]['initial_qty'] += $item['qty']; // Direct qty
            $matrix[$key]['items'][$itemPanelKey]['calculated_qty'] += $item['qty'] * $item['bom_qty']; // Multiply
            $matrix[$key]['items'][$itemPanelKey]['grouped_items'][] = $item;
            
            if (isset($addendumMap[$item['id']])) {
                $matrix[$key]['items'][$itemPanelKey]['orig_qty'] = 
                    ($matrix[$key]['items'][$itemPanelKey]['orig_qty'] ?? 0) + $addendumMap[$item['id']]['bom_orig_qty'];
                $matrix[$key]['items'][$itemPanelKey]['diff_qty'] = 
                    ($matrix[$key]['items'][$itemPanelKey]['diff_qty'] ?? 0) + $addendumMap[$item['id']]['bom_dif_qty'];
            } else {
                $matrix[$key]['items'][$itemPanelKey]['orig_qty'] = 
                    ($matrix[$key]['items'][$itemPanelKey]['orig_qty'] ?? 0) + $item['qty']; // Direct qty
            }
            
            // If this item has a quantity, add it to our tracking array
            if ($item['qty'] > 0) {
                if (!in_array($item['item_number'], $itemsWithValues)) {
                    $itemsWithValues[] = $item['item_number'];
                }
            }
        }
        
        $matrix[$key]['panels'][$item['panel_name']] = 
            $matrix[$key]['items'][$itemPanelKey]['calculated_qty'];
    }

    // Sort the items with values to maintain original order
    $itemNumbersWithQty = [];
    $panelNames = [];
    
    // Get all item numbers and panel names for those with values
    foreach ($allItems as $item) {
        if (in_array($item['item_number'], $itemsWithValues)) {
            if (!in_array($item['item_number'], $itemNumbersWithQty)) {
                $itemNumbersWithQty[] = $item['item_number'];
            }
            if (!in_array($item['panel_name'], $panelNames) && !empty($item['panel_name'])) {
                $panelNames[] = $item['panel_name'];
            }
        }
    }

    // Sort item numbers numerically
    usort($itemNumbersWithQty, function($a, $b) {
        // Extract numeric parts from item numbers
        preg_match('/(\d+)/', $a, $aMatches);
        preg_match('/(\d+)/', $b, $bMatches);
        
        // If both have numeric parts, compare them as integers
        if (!empty($aMatches) && !empty($bMatches)) {
            return intval($aMatches[0]) - intval($bMatches[0]);
        }
        
        // If only one has a numeric part or no numeric parts found, use string comparison
        return strcmp($a, $b);
    });

    // Add item number headers (dynamic columns) - only for items with values
    $colIndex = 9; // Start from column I (after the fixed columns)
    $itemColMap = []; // Map item numbers to column letters
    
    foreach ($itemNumbersWithQty as $itemNo) {
        $colLetter = columnLetter($colIndex);
        $itemColMap[$itemNo] = $colLetter;
        
        // Set item number
        $sheet->setCellValue($colLetter . '10', $itemNo);
        $sheet->getStyle($colLetter . '10')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle($colLetter . '10')->getFont()->setBold(true);
        
        // Get item quantity
        $stmt = $pdo->prepare("
            SELECT DISTINCT bom_qty 
            FROM item_bom_header 
            WHERE so_number = :so_number AND item_number = :item_no
        ");
        $stmt->execute(['so_number' => $so_number, 'item_no' => $itemNo]);
        $qtyResult = $stmt->fetch(PDO::FETCH_ASSOC);
        $qty = $qtyResult ? $qtyResult['bom_qty'] : '-';
        
        // Set quantity
        $sheet->setCellValue($colLetter . '11', $qty);
        $sheet->getStyle($colLetter . '11')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle($colLetter . '11')->getFont()->setBold(true);
        
        // Find panel name for this item
        $stmt = $pdo->prepare("
            SELECT DISTINCT panel_name 
            FROM item_bom_body b
            JOIN item_bom_header h ON b.bom_header_id = h.id
            WHERE h.so_number = :so_number AND h.item_number = :item_no
        ");
        $stmt->execute(['so_number' => $so_number, 'item_no' => $itemNo]);
        $panelResult = $stmt->fetch(PDO::FETCH_ASSOC);
        $panelName = $panelResult ? $panelResult['panel_name'] : '';
        
        // Set panel name
        $sheet->setCellValue($colLetter . '12', $panelName);
        $sheet->getStyle($colLetter . '12')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle($colLetter . '12')->getFont()->setBold(true);
        $sheet->getStyle($colLetter . '12')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID);
        $sheet->getStyle($colLetter . '12')->getAlignment()->setTextRotation(90);
        
        $colIndex++;
    }

    // Sort rows by type (like in the table)
    $sortedMatrix = $matrix;
    uasort($sortedMatrix, function($a, $b) {
        $typeOrder = ['VCB', 'ACB', 'MCCB', 'MCB'];
        $aIndex = array_search($a['type'], $typeOrder);
        $bIndex = array_search($b['type'], $typeOrder);
        
        if ($aIndex !== false && $bIndex !== false) return $aIndex - $bIndex;
        if ($aIndex !== false) return -1;
        if ($bIndex !== false) return 1;
        return strcmp($a['type'], $b['type']);
    });

    // Populate the spreadsheet with data
    $rowNum = 13; // Start row for data
    $rowCount = 1; // Counter for NO. column

    foreach ($sortedMatrix as $item) {
        // Calculate row totals
        $rowTotal = array_reduce(array_values($item['items']), function($sum, $itemData) {
            return $sum + $itemData['calculated_qty'];
        }, 0);
        
        // Calculate OLD TOTAL from orig_qty multiplied by item quantity in header
        $oldTotal = array_reduce(array_values($item['items']), function($sum, $itemData) use ($itemColMap) {
            // Find the corresponding header item quantity for this item
            $itemNo = $itemData['item_no'];
            $headerQty = $itemData['qty'];
            
            // Calculate the old total by multiplying the original quantity by header quantity
            return $sum + ($itemData['orig_qty'] * $headerQty);
        }, 0);
        
        // Calculate total difference for ADDITIVE/DEDUCTIVE column
        $totalDiff = array_reduce(array_values($item['items']), function($sum, $itemData) {
            $headerQty = $itemData['qty']; // Get the header's bom_qty
            return $sum + ($itemData['diff_qty'] ?? 0) * $headerQty;
        }, 0);

        // Cells A-H are fixed columns
        $sheet->setCellValue('A' . $rowNum, $rowCount);
        $sheet->getStyle('A' . $rowNum)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
        $sheet->setCellValue('B' . $rowNum, $item['type']); // SYMBOL
        $sheet->getStyle('B' . $rowNum)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
        $sheet->setCellValue('C' . $rowNum, $item['ord_code']); // ORDERING CODE
        $sheet->getStyle('C' . $rowNum)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
        
        // DESCRIPTION - Combine model and description
        $description = $item['type'] . "\n" . "TYPE " . $item['model'] . ', ' . $item['description'];
        $sheet->setCellValue('D' . $rowNum, $description);
        $sheet->getStyle('D' . $rowNum)->getAlignment()->setWrapText(true);
        
        $sheet->setCellValue('E' . $rowNum, $item['unit_of_pcs']); // ORDERING UNIT
        $sheet->getStyle('E' . $rowNum)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
        
        // ADDITIVE/DEDUCTIVE
        if ($totalDiff > 0) {
            $sheet->setCellValue('F' . $rowNum, '+' . $totalDiff);
            $sheet->getStyle('F' . $rowNum)->getFont()->getColor()->setRGB('008000'); // Green for positive
            $sheet->getStyle('F' . $rowNum)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
        } elseif ($totalDiff < 0) {
            $sheet->setCellValue('F' . $rowNum, $totalDiff);
            $sheet->getStyle('F' . $rowNum)->getFont()->getColor()->setRGB('FF0000'); // Red for negative
            $sheet->getStyle('F' . $rowNum)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
        } else {
            $sheet->setCellValue('F' . $rowNum, '0');
        }
        
        // TOTAL (NEW)
        $sheet->setCellValue('G' . $rowNum, $rowTotal);
        $sheet->getStyle('G' . $rowNum)->getFont()->setBold(true);
        $sheet->getStyle('G' . $rowNum)->getFont()->getColor()->setRGB('014206'); // Dark green
        $sheet->getStyle('G' . $rowNum)->getFont()->setUnderline(true);
        $sheet->getStyle('G' . $rowNum)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
        
        // TOTAL (OLD)
        $sheet->setCellValue('H' . $rowNum, $oldTotal);
        $sheet->getStyle('H' . $rowNum)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('daeef3');
        $sheet->getStyle('H' . $rowNum)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);

        // Add data for each item number (dynamic columns) - only for items with values
        foreach ($itemNumbersWithQty as $itemNo) {
            $colLetter = $itemColMap[$itemNo];
            $columnValue = 0;
            
            // Sum calculated quantities for this item number across all panels
            foreach ($item['items'] as $itemData) {
                if ($itemData['item_no'] === $itemNo) {
                    $columnValue += floatval($itemData['calculated_qty']);
                }
            }
            
            if ($columnValue > 0) {
                $sheet->setCellValue($colLetter . $rowNum, $columnValue);
                $sheet->getStyle($colLetter . $rowNum)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle($colLetter . $rowNum)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
            }
        }

        $rowNum++;
        $rowCount++;
    }

    // Set column widths
    $sheet->getColumnDimension('A')->setWidth(15);
    $sheet->getColumnDimension('B')->setWidth(15);
    $sheet->getColumnDimension('C')->setWidth(35);
    $sheet->getColumnDimension('D')->setWidth(50);
    $sheet->getColumnDimension('E')->setWidth(15);
    $sheet->getColumnDimension('F')->setWidth(20);
    $sheet->getColumnDimension('G')->setWidth(15);
    $sheet->getColumnDimension('H')->setWidth(15);
    $sheet->getColumnDimension('M')->setWidth(15);
    
    // Set dynamic column widths
    foreach ($itemColMap as $itemNo => $colLetter) {
        $sheet->getColumnDimension($colLetter)->setWidth(10);
    }

    // Apply borders to the table
    $borderStyle = [
        'borders' => [
            'allBorders' => [
                'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
            ],
        ],
    ];
    
    $lastCol = columnLetter(8 + count($itemNumbersWithQty));
    $lastRow = $rowNum - 1;
    
    $sheet->getStyle('A10:' . $lastCol . $lastRow)->applyFromArray($borderStyle);

    // Apply center alignment to specific columns
    for ($row = 13; $row < $rowNum; $row++) {
        $sheet->getStyle('A' . $row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER); // NO.
        $sheet->getStyle('B' . $row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER); // SYMBOL
        $sheet->getStyle('C' . $row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER); // ORDERING CODE
        $sheet->getStyle('E' . $row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER); // ORDERING UNIT
        $sheet->getStyle('F' . $row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER); // ADDITIVE/DEDUCTIVE
        $sheet->getStyle('G' . $row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER); // TOTAL (NEW)
        $sheet->getStyle('H' . $row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER); // TOTAL (OLD)
    }

    // Generate a suffix for the filename based on the existing pattern
    $stmt = $pdo->prepare("
        SELECT MAX(addendum_file_name) as last_file
        FROM bom_add_deduc
        WHERE addendum_file_name LIKE CONCAT('%_', ?, '_%')
    ");
    $stmt->execute([$so_number]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    
    $suffix = 'A';
    if ($result && $result['last_file']) {
        // Extract the suffix from the last file name
        $lastFile = $result['last_file'];
        // Pattern to extract suffix - looks for the last underscore and gets what follows
        if (preg_match('/_([A-Z]\d*|\d+)\.xlsx$/', $lastFile, $matches)) {
            $lastSuffix = $matches[1];
            
            // Determine the next suffix
            if ($lastSuffix === 'R') {
                $suffix = 'R1';
            } elseif (preg_match('/^R(\d+)$/', $lastSuffix, $numMatches)) {
                $num = (int)$numMatches[1];
                $suffix = 'R' . ($num + 1);
            } else {
                // Handle A-Q suffixes
                $suffix = chr(ord($lastSuffix) + 1);
            }
        }
    }

    // Set the header to force download of the Excel file with dynamic filename
    $bocFileName = '';
    $stmt = $pdo->prepare("SELECT bom_file_name FROM item_bom_header WHERE so_number = :so_number LIMIT 1");
    $stmt->execute(['so_number' => $so_number]);
    $fileNameResult = $stmt->fetch(PDO::FETCH_ASSOC);

    // Freeze panes for the first 12 rows and column upto H
    $sheet->freezePane('I13');
    
    if ($fileNameResult && $fileNameResult['bom_file_name']) {
        $bocFileName = pathinfo($fileNameResult['bom_file_name'], PATHINFO_FILENAME);
    }
    
    $filename = $bocFileName ? "{$bocFileName}_{$so_number}_{$suffix}.xlsx" : "{$so_number}_addendum_{$suffix}.xlsx";
    
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment;filename="' . $filename . '"');
    header('Cache-Control: max-age=0');
    header('Cache-Control: max-age=1'); 

    ob_clean();
    flush();

    // Write the Excel file to the output stream
    $writer = new Xlsx($spreadsheet);
    $writer->save('php://output');
    exit(); 
}









}













?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BOM Creation</title>
    <link rel="stylesheet" href="css/bootstrap.min.css" />
    <link rel="stylesheet" href="css/bootstrap-responsive.min.css" />
    <link rel="stylesheet" href="css/uniform.css" />
    <link rel="stylesheet" href="css/select2.css" />
    <link rel="stylesheet" href="css/matrix-style.css" />
    <link rel="stylesheet" href="css/matrix-media.css" />
    <link rel="stylesheet" href="css/datepicker.css" />
    <link href="font-awesome/css/font-awesome.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <!--for swal -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.18/dist/sweetalert2.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.18/dist/sweetalert2.all.min.js"></script>

    <!-- ChartJS -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- AG Grid --->
    <script src="https://cdn.jsdelivr.net/npm/ag-grid-community/dist/ag-grid-community.min.js"></script>


    <style>
        .loading-spinner {
            text-align: center;
            padding: 20px;
        }

        .detail-row {
            background-color:rgb(255, 255, 255);
        }

        .item-details table {
            margin-bottom: 0;
        }


        .editable-input {
            width: 100%;
            border: none;
            background: transparent;
            padding: 0;
            margin: 0;
            height: 100%;
            box-sizing: border-box;
        }


        h1 {
            font-size: 2.5rem;
            padding-bottom: 1rem;
            color: #2a6086;
        }

        .widget-title h5 {
            font-size: .9rem;
            color: #2a6086;
        }


        #tab2 .table thead {
            min-width: 8rem; 
            max-width: 8rem; 
            position: sticky !important;
            top: 0;
            background-color: #fff;
            z-index: 9; /* Ensures header stays on top */
        }

        #tab2 .table th,
        #tab2 .table td {
            min-width: 8rem; 
            max-width: 8rem; 
        }

        /* Checkbox */
        #tab2 .table thead tr:nth-child(1) th:nth-child(1),
        #tab2 .table td:nth-child(1) {
            position: sticky;
            left: 0;
            background-color: #fff;
            z-index: 8;
        }

        /* No */
        #tab2 .table thead tr:nth-child(1) th:nth-child(2),
        #tab2 .table td:nth-child(2) {
            position: sticky;
            left: 150px; 
            background-color: #fff;
            z-index: 7;
        }

        /* SYMBOL */
        #tab2 .table thead tr:nth-child(1) th:nth-child(3),
        #tab2 .table td:nth-child(3) {
            position: sticky;
            left: 300px; 
            background-color: #fff;
            z-index: 6;
        }

        /* ORDERING CODE */
        #tab2 .table thead tr:nth-child(1) th:nth-child(4),
        #tab2 .table td:nth-child(4) {
            position: sticky;
            left: 450px; 
            background-color: #fff;
            z-index: 5;
        }

        /* DESCRIPTION */
        #tab2 .table thead tr:nth-child(1) th:nth-child(5),
        #tab2 .table td:nth-child(5) {
            position: sticky;
            left: 600px; 
            background-color: #fff;
            z-index: 4;
        }

        /* BRAND */
        #tab2 .table thead tr:nth-child(1) th:nth-child(6),
        #tab2 .table td:nth-child(6) {
            position: sticky;
            left: 750px; 
            background-color: #fff;
            z-index: 3;
        }

        /* ORDERING UNIT */
        #tab2 .table thead tr:nth-child(1) th:nth-child(7),
        #tab2 .table td:nth-child(7) {
            position: sticky;
            left: 900px; 
            background-color: #fff;
            z-index: 2;
        }

        /* Item # */
        #tab2 .table thead tr:nth-child(1) th:nth-child(8),
        #tab2 .table td:nth-child(8) {
            position: sticky;
            left: 1050px; 
            background-color: #fff;
            z-index: 1;
            border-right: 5px solid #8c8c8c !important;
        }

        /* QTY */
        #tab2 #bom-items-table thead tr:nth-child(2) th:nth-child(1) {
            position: sticky;
            left: 1050px;
            background-color: #fff;
            z-index: 1;
            border-right: 5px solid #8c8c8c !important;
        }

        /* Total */
        #tab2 #bom-items-table thead tr:nth-child(3) th:nth-child(1) {
            position: sticky;
            left: 1050px;
            background-color: #fff;
            z-index: 1;
            border-right: 5px solid #8c8c8c !important;
        }









        #tab3 .table thead {
            min-width: 8rem; 
            max-width: 8rem; 
            position: sticky !important;
            top: 0;
            background-color: #fff;
            z-index: 10; /* Ensures header stays on top */
        }

        #tab3 .table th,
        #tab3 .table td {
            min-width: 8rem; 
            max-width: 8rem; 
        }

        /* Checkbox */
        #tab3 .table thead tr:nth-child(1) th:nth-child(1),
        #tab3 .table td:nth-child(1) {
            position: sticky;
            left: 0;
            background-color: #fff;
            z-index: 8;
        }

        /* No */
        #tab3 .table thead tr:nth-child(1) th:nth-child(2),
        #tab3 .table td:nth-child(2) {
            position: sticky;
            left: 150px; 
            background-color: #fff;
            z-index: 7;
        }

        /* SYMBOL */
        #tab3 .table thead tr:nth-child(1) th:nth-child(3),
        #tab3 .table td:nth-child(3) {
            position: sticky;
            left: 300px; 
            background-color: #fff;
            z-index: 6;
        }

        /* ORDERING CODE */
        #tab3 .table thead tr:nth-child(1) th:nth-child(4),
        #tab3 .table td:nth-child(4) {
            position: sticky;
            left: 450px; 
            background-color: #fff;
            z-index: 5;
        }

        /* DESCRIPTION */
        #tab3 .table thead tr:nth-child(1) th:nth-child(5),
        #tab3 .table td:nth-child(5) {
            position: sticky;
            left: 600px; 
            background-color: #fff;
            z-index: 4;
        }

        /* ORDERING UNIT */
        #tab3 .table thead tr:nth-child(1) th:nth-child(6),
        #tab3 .table td:nth-child(6) {
            position: sticky;
            left: 750px; 
            background-color: #fff;
            z-index: 3;
        }

        /* ADDITIVE/DEDUCTIVE */
        #tab3 .table thead tr:nth-child(1) th:nth-child(7),
        #tab3 .table td:nth-child(7) {
            position: sticky;
            left: 900px; 
            background-color: #fff;
            z-index: 2;
        }

        /* TOTAL (NEW) */
        #tab3 .table thead tr:nth-child(1) th:nth-child(8),
        #tab3 .table td:nth-child(8) {
            position: sticky;
            left: 1050px; 
            background-color: #fff;
            z-index: 2;
        }

        /* Item # */
        #tab3 .table thead tr:nth-child(1) th:nth-child(9),
        #tab3 .table td:nth-child(9) {
            position: sticky;
            left: 1200px; 
            background-color: #fff;
            z-index: 1;
            border-right: 5px solid #8c8c8c !important;
        }

        /* QTY */
        #tab3 #bom-addendum-items-table thead tr:nth-child(2) th:nth-child(1) {
            position: sticky;
            left: 1200px;
            background-color: #fff;
            z-index: 1;
            border-right: 5px solid #8c8c8c !important;
        }

        /* Total */
        #tab3 #bom-addendum-items-table thead tr:nth-child(3) th:nth-child(1) {
            position: sticky;
            left: 1200px;
            background-color: #fff;
            z-index: 1;
            border-right: 5px solid #8c8c8c !important;
        }
    </style>

</head>
<body>

    <!--Header-part-->
    <div id="header">
        <h1><a href="index.php">Dashboard</a></h1>
    </div>
    <!--close-Header-part-->
    
    <?php include("include/header.php"); ?>
    <?php include("include/sidebar.php"); ?>

    <!--main-container-part-->
    <div id="content">
        <div id="content-header">
            <?php include("include/home.php")?>
        </div>



        <div class="text-center" style="padding-top: 1rem;">
            <h1>Create BOM</h1>
        </div>


        <div class="container-fluid">
            <div class="row-fluid">
                <div class="span12">
                    <div class="widget-box" style="width: 100%; margin-right: 0rem;">
                        <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                            <h5>Form</h5>
                        </div>
                        
                        <!-- SELECT SO NUMBER -->
                        <div class="widget-content">
                            <div class="control-group">
                                <label class="control-label">Select SO Number</label>
                                <div class="controls">
                                    <select name="so_number" id="so_number" class="form-control" style="width: 100%; margin: 0 auto;" onchange="this.value == 'Select Sales Order' ? location.reload() : ''">
                                        <option value="Select Sales Order">Select Sales Order</option>
                                            <?php
                                                $sql_getSo = "SELECT Distinct so_number FROM item_boc_header";
                                                $result = mysqli_query($con, $sql_getSo);
                                                if (mysqli_num_rows($result) > 0) {
                                                    while ($row = mysqli_fetch_assoc($result)) {
                                                    ?>
                                                    <option value="<?php echo htmlspecialchars($row['so_number']); ?>">
                                                        <?php echo htmlspecialchars($row['so_number']); ?>
                                                    </option>
                                                        <?php
                                                            }
                                                    } else {
                                                    echo '<option value="">No sales orders available</option>';
                                                }
                                            ?>
                                    </select>
                                </div>
                                <br>
                                <div class="control-group">
                                    <label class="control-label">Project Name</label>
                                    <div class="controls">
                                        <input type="text" id="prject_name" class="form-control" style="width: 97%;" name="prject_name" readonly />
                                    </div>
                                </div>
                                <div class="control-group">
                                    <label class="control-label">Customer Name</label>
                                    <div class="controls">
                                        <input type="text" id="cust_name" class="form-control" style="width: 97%;" name="cust_name" readonly />
                                    </div>
                                </div>
                                <!-- IS CHECKED? -->
                                <div class="control-group" <?php echo $isCheckedVisible ? '' : 'style="display:none;"'; ?>>
                                    <form method="POST">
                                        <label class="control-label">Checked?</label>
                                        <div class="controls">
                                            <label class="radio inline">
                                                <input type="radio" name="checked" value="yes" onclick="toggleCheckedReason(false)" />Yes
                                            </label>
                                            <label class="radio inline">
                                                <input type="radio" name="checked" value="no" onclick="toggleCheckedReason(true)" />No
                                            </label>
                                        </div>
                                        <br>
                                        <div id="checked-reason" style="display:none;">
                                            <label class="control-label">Reason:</label>
                                            <input type="text" name="checked_reason" class="form-control" style="width: 97%;" />
                                        </div>
                                        <!-- Hidden field to capture the selected SO number -->
                                        <input type="hidden" name="so_number" value="<?php echo isset($_POST['so_number']) ? htmlspecialchars($_POST['so_number']) : ''; ?>" />
                                        <button type="submit" name="submit_checked" class="btn btn-primary">Submit</button>
                                    </form>
                                </div>

                                <!-- IS APPROVED? -->
                                <div class="control-group" <?php echo $isApprovedVisible ? '' : 'style="display:none;"'; ?>>
                                    <form method="POST">
                                        <label class="control-label">Approved?</label>
                                        <div class="controls">
                                            <label class="radio inline">
                                                <input type="radio" name="approved" value="yes" onclick="toggleApprovedReason(false)" />Yes
                                            </label>
                                            <label class="radio inline">
                                                <input type="radio" name="approved" value="no" onclick="toggleApprovedReason(true)" />No
                                            </label>
                                        </div>
                                        <br>
                                        <div id="approved-reason" style="display:none;">
                                            <label class="control-label">Reason:</label>
                                            <input type="text" name="approved_reason" class="form-control" style="width: 97%;" />
                                        </div>
                                        <!-- Hidden field to capture the selected SO number -->
                                        <input type="hidden" name="so_number" value="<?php echo isset($_POST['so_number']) ? htmlspecialchars($_POST['so_number']) : ''; ?>" />
                                        <button type="submit" name="submit_approved" class="btn btn-primary">Submit</button>
                                    </form>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <div class="container-fluid">
            <div class="tab-content">
                <ul class="nav nav-tabs">
                    <li class="active"><a data-toggle="tab" href="#tab1">Add Items</a></li>
                    <li><a data-toggle="tab" href="#tab2">Edit Items</a></li>
                    <li><a data-toggle="tab" href="#tab3">Addendum Items</a></li>
                </ul>
                <div id="tab1" class="tab-pane fade in active">
                    <div class="row-fluid">
                        <div class="span12">
                            <div class="widget-box">
                                <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                                    <h5>Form</h5>
                                </div>
                                <div class="widget-content" style="overflow-x:scroll;">
                                    <table class="table table-bordered" id="itemsTable" style="resize:none !important;">
                                        <thead>
                                            <tr>
                                                <th class="span1">Item #</th>
                                                <th class="span1">Item QTY</th>
                                                <th class="span1">Unit of PCS</th>
                                                <th class="span1">Panel Name</th>
                                                <th class="span1">QTY</th>
                                                <th class="span1">Type</th>
                                                <th class="span1">Model</th>
                                                <th class="span1">Brand</th>
                                                <th class="span2">Description</th>
                                                <th class="span1">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>
                                                    <select class="span12 item-number-select" name="item_number[]" required>
                                                        <option value="">Select Item #</option>
                                                    </select>
                                                </td>
                                                <td><input type="number" class="span12 item-qty" name="item_qty[]" min=0 step=1 readonly/></td>
                                                <td><input type="text" class="span12 unit-of-pcs" name="unit_of_pcs[]" readonly/></td>
                                                <td><input type="text" class="span12 panel-name" name="panel_name[]" readonly/></td>
                                                <td><input type="number" class="span12" name="components_qty[]" min=0 step=0.01 required/></td>
                                                <td><input type="text" class="span12" name="type[]" required/></td>
                                                <td><input type="text" class="span12" name="model[]" required/></td>
                                                <td><input type="text" class="span12" name="brand[]" required/></td>
                                                <td><input type="text" class="span12" name="description[]" required/></td>
                                                <td><button type="button" class="btn btn-danger remove-row"><i class="icon icon-trash"></i></button></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                    <button type="button" id="add-row" class="btn btn-primary"><span class="icon icon-plus"></span> Add Row</button>
                                    <button type="button" id="save-all" class="btn btn-success"> <span class="icon icon-save"></span> Save All</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div id="tab2" class="tab-pane fade">
                    <div class="row-fluid">
                        <div class="span12">
                            <div class="widget-box">
                                <div class="widget-title" style="display: flex; justify-content: space-between; align-items: center;">
                                    <h5 style="margin: 0;">Form</h5>
                                    <div style="display: flex; justify-content: flex-end;">
                                        <button type="submit" id="edit-bom" class="btn btn-warning" style="margin-right: 5px;">
                                            <span class="icon icon-edit"></span> Edit
                                        </button>
                                        <button type="submit" id="update-all" class="btn btn-success" style="margin-right: 5px;">
                                            <span class="icon icon-save"></span> Update All
                                        </button>
                                        <button type="submit" name= "generate_bom" id="generate-bom" class="btn btn-info" style="margin-right: 5px;">
                                            <span class="icon icon-download"></span> Generate BOM
                                        </button>
                                    </div>
                                </div>
                                <div class="widget-content" style="overflow-x:scroll;">
                                    <div class="table-container">
                                        <div id="bom-items-table">
                                            <table class="table table-bordered table-striped" style="width: 100%;">
                                                <thead style="position: sticky; top: 0;">
                                                    <tr>
                                                        <th rowspan="3" style="width: 30px; border-bottom: 5px solid #8c8c8c !important;">
                                                            <input type="checkbox" id="select-all-addendum-items">
                                                        </th>
                                                        <th rowspan="3" style="font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important;">NO.</th>
                                                        <th rowspan="3" style="font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important;">SYMBOL</th>
                                                        <th rowspan="3" style="font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important;">ORDERING CODE</th>
                                                        <th rowspan="3" style="font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important;">DESCRIPTION</th>
                                                        <th rowspan="3" style="font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important;">BRAND</th>
                                                        <!-- Modified column header -->
                                                        <th rowspan="3" style="font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important;">ORDERING UNIT</th>
                                                        <th style="font-size: .75rem; font-weight: bold;">ITEM #</th>
                                                    </tr>
                                                    <tr>
                                                        <th style="font-size: .75rem; font-weight: bold;">QTY</th>
                                                    </tr>
                                                    <tr>
                                                        <th style="font-size: .75rem; font-weight: bold; background-color: #daeef3; border-bottom: 5px solid #8c8c8c !important;">TOTAL</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <!-- Rows will be added via AJAX -->
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div id="tab3" class="tab-pane fade">
                    <div class="row-fluid">
                        <div class="span12">
                            <div class="widget-box">
                                <div class="widget-title" style="display: flex; justify-content: space-between; align-items: center;">
                                    <h5 style="margin: 0;">Form</h5>
                                    <div style="display: flex; justify-content: flex-end;">
                                        <button type="submit" name= "generate_bom_addendum" id="generate-bom-addendum" class="btn btn-info" style="margin-right: 5px;">
                                            <span class="icon icon-download"></span> Generate BOM Addendum
                                        </button>
                                    </div>
                                </div>
                                <div class="widget-content" style="overflow-x:scroll;">
                                    <div class="table-container">
                                        <div id="bom-addendum-items-table">
                                            <table class="table table-bordered table-striped" style="width: 100%;">
                                                <thead style="position: sticky; top: 0;">
                                                    <tr>
                                                        <th rowspan="3" style="width: 30px; border-bottom: 5px solid #8c8c8c !important;">
                                                            <input type="checkbox" id="select-all-bom-addendum-items">
                                                        </th>
                                                        <th rowspan="3" style="font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important;">NO.</th>
                                                        <th rowspan="3" style="font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important;">SYMBOL</th>
                                                        <th rowspan="3" style="font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important;">ORDERING CODE</th>
                                                        <th rowspan="3" style="font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important;">DESCRIPTION</th>
                                                        <th rowspan="3" style="font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important;">ORDERING UNIT</th>
                                                        <th rowspan="3" style="font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important;">ADDITIVE/DEDUCTIVE</th>
                                                        <th rowspan="3" style="font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important;">TOTAL (NEW)</th>
                                                        <!-- Modified column header -->
                                                        <th style="font-size: .75rem; font-weight: bold;">ITEM #</th>
                                                    </tr>
                                                    <tr>
                                                        <th style="font-size: .75rem; font-weight: bold;">QTY</th>
                                                    </tr>
                                                    <tr>
                                                        <th style="font-size: .75rem; font-weight: bold; background-color: #daeef3; border-bottom: 5px solid #8c8c8c !important;">TOTAL (OLD)</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <!-- Rows will be added via AJAX -->
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>


    </div>


    <script>


        // for checked by
        function toggleCheckedReason(show) {
            document.getElementById('checked-reason').style.display = show ? 'block' : 'none';
        }

        function toggleApprovedReason(show) {
            document.getElementById('approved-reason').style.display = show ? 'block' : 'none';
        }
        
        $(document).ready(function() {

            // for checked by and approved by
            var so_number = $('#so_number').val();
            $('input[name="so_number"]').val(so_number);
            
            // Update the hidden field when the dropdown changes
            $('#so_number').change(function() {
                var so_number = $(this).val();
                $('input[name="so_number"]').val(so_number);
            });





            // Helper function to format description
            function formatDescription(description) {
                return description ? description : '';
            }

            // Handle SO number change
            $('#so_number').change(function() {
                const soNumber = $(this).val();
                if (soNumber && soNumber !== 'Select Sales Order') {
                    // Clear Add Items table
                    $('#itemsTable tbody').html(`
                        <tr>
                            <td>
                                <select class="span12 item-number-select" name="item_number[]" required>
                                    <option value="">Select Item #</option>
                                </select>
                            </td>
                            <td><input type="number" class="span12 item-qty" name="item_qty[]" min=0 step=1 readonly/></td>
                            <td><input type="text" class="span12 unit-of-pcs" name="unit_of_pcs[]" readonly/></td>
                            <td><input type="text" class="span12 panel-name" name="panel_name[]" readonly/></td>
                            <td><input type="number" class="span12" name="components_qty[]" min=0 step=0.01 required/></td>
                            <td><input type="text" class="span12" name="type[]" required/></td>
                            <td><input type="text" class="span12" name="model[]" required/></td>
                            <td><input type="text" class="span12" name="brand[]" required/></td>
                            <td><input type="text" class="span12" name="description[]" required/></td>
                            <td><button type="button" class="btn btn-danger remove-row"><i class="icon icon-trash"></i></button></td>
                        </tr>
                    `);
                    // Get project and customer details
                    $.ajax({
                        type: "POST",
                        url: "fetch_bom_items.php",
                        data: { so_number: soNumber, get_details: true },
                        dataType: "json",
                        success: function(response) {
                            if (response.success && response.so_number) {
                                $('#prject_name').val(response.so_number.prject_name);
                                $('#cust_name').val(response.so_number.cust_name);
                            }

                            var tbody = $('#bom-items-table tbody');
                            tbody.empty(); 

                            // Process Addendum Items (tab3)
                            var addendumTbody = $('#tab3 tbody');
                            addendumTbody.empty();

                            // Process items only if available
                            if (response.items && response.items.length > 0) {
                                var panelNames = [];
                                var itemNumbers = [];
                                var itemPanelMap = {};
                                var matrix = {};
                                var addendumData = response.addendums || {};

                                // First pass: collect and organize data
                                response.items.forEach(function(item) {
                                    var key = item.type + '|' + 
                                            item.model + '|' + 
                                            item.ord_code + '|' +
                                            item.description + '|' + 
                                            item.brand;
                                    
                                    // Initialize matrix entry if not exists
                                    if (!matrix[key]) {
                                        matrix[key] = {
                                            id: item.id,
                                            type: item.type,
                                            model: item.model,
                                            ord_code: item.ord_code,
                                            description: item.description,
                                            brand: item.brand,
                                            unit_of_pcs: item.unit_of_pcs,
                                            items: {},
                                            panels: {}
                                        };
                                    }

                                    // Track unique item numbers and panel names
                                    if (!itemNumbers.includes(item.item_number)) {
                                        itemNumbers.push(item.item_number);
                                        itemPanelMap[item.item_number] = item.panel_name;
                                    }
                                    if (!panelNames.includes(item.panel_name)) {
                                        panelNames.push(item.panel_name);
                                    }

                                    // Create a unique key for this item and panel combination
                                    var itemPanelKey = item.item_number + '|' + item.panel_name;
                                    
                                    // Sum up initial quantities for same items in same panel before multiplication
                                    if (!matrix[key].items[itemPanelKey]) {
                                        matrix[key].items[itemPanelKey] = {
                                            item_no: item.item_number,
                                            qty: item.bom_qty,
                                            panel: item.panel_name,
                                            initial_qty: item.qty,
                                            grouped_items: [item]
                                        };
                                        
                                        // Store the original quantity from latest addendum if available
                                        if (addendumData[item.id]) {
                                            matrix[key].items[itemPanelKey].orig_qty = addendumData[item.id].bom_orig_qty;
                                            matrix[key].items[itemPanelKey].diff_qty = addendumData[item.id].bom_dif_qty;
                                        } else {
                                            // If no addendum exists, current quantity is the original
                                            matrix[key].items[itemPanelKey].orig_qty = item.qty;
                                            matrix[key].items[itemPanelKey].diff_qty = 0;
                                        }
                                    } else {
                                        // Add to existing initial quantity
                                        matrix[key].items[itemPanelKey].initial_qty += item.qty;
                                        matrix[key].items[itemPanelKey].grouped_items.push(item);
                                        
                                        // Update with addendum data if available
                                        if (addendumData[item.id]) {
                                            matrix[key].items[itemPanelKey].orig_qty = 
                                                (matrix[key].items[itemPanelKey].orig_qty || 0) + addendumData[item.id].bom_orig_qty;
                                            matrix[key].items[itemPanelKey].diff_qty = 
                                                (matrix[key].items[itemPanelKey].diff_qty || 0) + addendumData[item.id].bom_dif_qty;
                                        } else {
                                            matrix[key].items[itemPanelKey].orig_qty = 
                                                (matrix[key].items[itemPanelKey].orig_qty || 0) + item.qty;
                                        }
                                    }
                                    
                                    // Calculate final quantity after grouping
                                    matrix[key].items[itemPanelKey].calculated_qty = 
                                        matrix[key].items[itemPanelKey].initial_qty * 
                                        matrix[key].items[itemPanelKey].qty;

                                    // Update panel totals with new calculated quantity
                                    matrix[key].panels[item.panel_name] = 
                                        matrix[key].items[itemPanelKey].calculated_qty;
                                });

                                // Sort item numbers numerically
                                itemNumbers.sort(function(a, b) {
                                    return parseInt(a) - parseInt(b);
                                });

                                // Sort matrix items by type
                                var sortedMatrix = Object.values(matrix).sort(function(a, b) {
                                    const typeOrder = ['VCB', 'ACB', 'MCCB', 'MCB'];
                                    const aIndex = typeOrder.indexOf(a.type);
                                    const bIndex = typeOrder.indexOf(b.type);
                                    if (aIndex !== -1 && bIndex !== -1) return aIndex - bIndex;
                                    if (aIndex !== -1) return -1;
                                    if (bIndex !== -1) return 1;
                                    return a.type.localeCompare(b.type);
                                });

                                // Sort panel names based on the sorted item numbers
                                panelNames = itemNumbers.map(function(itemNo) {
                                    return itemPanelMap[itemNo];
                                });

                                // Remove duplicates while preserving order
                                panelNames = [...new Set(panelNames)];

                                // Render the table
                                var rowNum = 1;
                                sortedMatrix.forEach(function(item) {
                                    // Calculate row total
                                    var rowTotal = Object.values(item.items).reduce((sum, itemData) => 
                                        sum + (itemData.calculated_qty || 0), 0);

                                    // Create row HTML
                                    var rowHtml = `<tr 
                                        data-id="${item.id}"
                                        data-orig-type="${item.type}"
                                        data-orig-ord-code="${item.ord_code}"
                                        data-orig-description="${item.description}"
                                        data-orig-brand="${item.brand}">
                                        <td style="width: 30px; text-align: center;">
                                            <input type="checkbox" class="item-checkbox" data-item-id="${item.id}">
                                        </td>
                                        <td style="text-align: center;">${rowNum++}</td>
                                        <td style="text-align: center;">${item.type || ''}</td>
                                        <td style="text-align: center;">${item.ord_code || ''}</td>  
                                        <td style="text-align: center;">${formatDescription(item.description)}</td>
                                        <td style="text-align: center;">${item.brand || ''}</td>
                                        <td style="text-align: center;">${item.unit_of_pcs || ''}</td>
                                        <td style="font-size: .75rem; font-weight: bold; background-color: #daeef3; text-align: center;">${rowTotal.toFixed(1)}</td>`;

                                    // Add columns for each item number
                                    itemNumbers.forEach(function(itemNo) {
                                        // Find the calculated qty for this item number
                                        var columnValue = '';
                                        Object.values(item.items).forEach(function(itemData) {
                                            if (itemData.item_no === itemNo) {
                                                columnValue = itemData.calculated_qty || '';
                                            }
                                        });
                                        rowHtml += `<td style="text-align: center;">${columnValue}</td>`;
                                    });

                                    rowHtml += '</tr>';
                                    tbody.append(rowHtml);
                                });



                                // Addendum
                                var addendumRowNum = 1;
                                sortedMatrix.forEach(function(item) {
                                    // Calculate total for TOTAL NEW
                                    var rowTotal = Object.values(item.items).reduce((sum, itemData) => sum + itemData.calculated_qty, 0);
                                    
                                    // Calculate OLD TOTAL from orig_qty multiplied by dynamic header quantity
                                    var oldTotal = Object.values(item.items).reduce((sum, itemData) => {
                                        // Find the quantity for this item from the dynamic headers
                                        var headerQty = 1;
                                        itemNumbers.forEach(function(itemNo) {
                                            if (itemData.item_no === itemNo) {
                                                headerQty = itemData.qty;
                                            }
                                        });
                                        
                                        // Multiply orig_qty by the header quantity
                                        return sum + (itemData.orig_qty * headerQty);
                                    }, 0);
                                    
                                    // Calculate total difference for ADDITIVE/DEDUCTIVE column
                                    var totalDiff = Object.values(item.items).reduce((sum, itemData) => {
                                        // Find the quantity for this item from the dynamic headers
                                        var headerQty = 1;
                                        itemNumbers.forEach(function(itemNo) {
                                            if (itemData.item_no === itemNo) {
                                                headerQty = itemData.qty;
                                            }
                                        });
                                        
                                        // Multiply diff_qty by the header quantity
                                        return sum + ((itemData.diff_qty || 0) * headerQty);
                                    }, 0);

                                    // Build DESCRIPTION
                                    var descriptionLine2 = [item.model, item.description].filter(Boolean).join(', ');
                                    var descriptionHtml = `<b>${item.type}</b><br>${descriptionLine2}`;

                                    // Build the row HTML
                                    var rowHtml = `<tr>
                                        <td style="width: 30px; text-align: center;">
                                            <input type="checkbox" class="addendum-checkbox" data-item-id="${item.id}">
                                        </td>
                                        <td style="text-align: center;">${addendumRowNum++}</td>
                                        <td style="text-align: center;">${item.type}</td>
                                        <td style="text-align: center;">${item.ord_code}</td>
                                        <td style="text-align: center;">${descriptionHtml}</td>
                                        <td style="text-align: center;">${item.unit_of_pcs}</td>
                                        <td style="text-align: center;">`;
                                        
                                    // Display additive/deductive based on the diff_qty
                                    if (totalDiff > 0) {
                                        rowHtml += `<span style="color:green">+${totalDiff}</span>`;
                                    } else if (totalDiff < 0) {
                                        rowHtml += `<span style="color:red">${totalDiff}</span>`;
                                    } else {
                                        rowHtml += `0`;
                                    }
                                    
                                    rowHtml += `</td>
                                        <td style="text-align: center; color:rgb(1, 66, 6); font-weight: bold; text-decoration: underline;">${rowTotal}</td> 
                                        <td style="text-align: center; background-color: #daeef3;">${oldTotal}</td>`;

                                    // Add dynamic columns (TOTAL per item)
                                    itemNumbers.forEach(function(itemNo) {
                                        var columnValue = '';
                                        Object.values(item.items).forEach(function(itemData) {
                                            if (itemData.item_no === itemNo) {
                                                columnValue = itemData.calculated_qty;
                                                if (itemData.diff_qty > 0) {
                                                    columnValue = `<span style="color:green; font-weight: bold">${columnValue}</span>`;
                                                } else if (itemData.diff_qty < 0) {
                                                    columnValue = `<span style="color:red; font-weight: bold">${columnValue}</span>`;
                                                }
                                            }
                                        });
                                        rowHtml += `<td style="text-align: center;">${columnValue}</td>`;
                                    });

                                    rowHtml += '</tr>';
                                    addendumTbody.append(rowHtml);
                                });




                                // Update header rows dynamically
                                var $thead = $('#bom-items-table thead');
                                var $itemNoRow = $thead.find('tr:nth-child(1)');
                                var $qtyRow = $thead.find('tr:nth-child(2)');
                                var $totalRow = $thead.find('tr:nth-child(3)');


                                // Update headers for Addendum Items (tab3)
                                var $tab3Thead = $('#tab3 thead');
                                var $tab3ItemNoRow = $tab3Thead.find('tr:nth-child(1)');
                                var $tab3QtyRow = $tab3Thead.find('tr:nth-child(2)');
                                var $tab3TotalRow = $tab3Thead.find('tr:nth-child(3)');



                                // Clear existing dynamic columns by class
                                $itemNoRow.find('.dynamic-header').remove();
                                $qtyRow.find('.dynamic-header').remove();
                                $totalRow.find('.dynamic-header').remove();


                                // Clear existing dynamic headers
                                $tab3ItemNoRow.find('.dynamic-header').remove();
                                $tab3QtyRow.find('.dynamic-header').remove();
                                $tab3TotalRow.find('.dynamic-header').remove();
                                

                                // Add item numbers to the first row with a class
                                itemNumbers.forEach(function(itemNo) {
                                    $itemNoRow.append($('<th>', {
                                        class: 'dynamic-header',
                                        style: 'font-size: .75rem; font-weight: bold; min-width: 150px; max-width: 220px;',
                                        text: itemNo
                                    }));
                                });


                                // Populate headers for tab3 Addendum
                                itemNumbers.forEach(function(itemNo) {
                                    $tab3ItemNoRow.append($('<th>', {
                                        class: 'dynamic-header',
                                        style: 'font-size: .75rem; font-weight: bold; min-width: 150px; max-width: 220px;',
                                        text: itemNo
                                    }));
                                });

                                // Add qty values to the second row with a class
                                itemNumbers.forEach(function(itemNo) {
                                    var qtyValue = '-';
                                    sortedMatrix.forEach(function(item) {
                                        Object.values(item.items).forEach(function(itemData) {
                                            if (itemData.item_no === itemNo) {
                                                qtyValue = itemData.qty;
                                                return;
                                            }
                                        });
                                    });
                                    $qtyRow.append($('<th>', {
                                        class: 'dynamic-header',
                                        style: 'font-size: .75rem; font-weight: bold; min-width: 150px; max-width: 220px;',
                                        text: qtyValue
                                    }));
                                });


                                // Populate headers for tab3 Addendum
                                itemNumbers.forEach(function(itemNo) {
                                    var qtyValue = '-';
                                    sortedMatrix.forEach(function(item) {
                                        Object.values(item.items).forEach(function(itemData) {
                                            if (itemData.item_no === itemNo) {
                                                qtyValue = itemData.qty;
                                                return;
                                            }
                                        });
                                    });
                                    $tab3QtyRow.append($('<th>', {
                                        class: 'dynamic-header',
                                        style: 'font-size: .75rem; font-weight: bold; min-width: 150px; max-width: 220px;',
                                        text: qtyValue
                                    }));
                                });

                                // Add panel names to the third row with a class
                                panelNames.forEach(function(panel) {
                                    $totalRow.append($('<th>', {
                                        class: 'dynamic-header',
                                        style: 'font-size: .75rem; font-weight: bold; min-width: 150px; max-width: 220px;',
                                        text: panel
                                    }));
                                });


                                // Add panel names for tab2 Addendum
                                panelNames.forEach(function(panel) {
                                    $tab3TotalRow.append($('<th>', {
                                        class: 'dynamic-header',
                                        style: 'font-size: .75rem; font-weight: bold; min-width: 150px; max-width: 220px;',
                                        text: panel
                                    }));
                                });
                            } else {
                                // No items found
                                tbody.append('<tr><td colspan="20" class="text-center">No items found for this sales order.</td></tr>');
                            }
                        },
                        error: function(xhr, status, error) {
                            console.error("AJAX Error:", status, error);
                            alert('Error fetching data: ' + error);
                        }
                    });
                    // Fetch item numbers for the selected SO
                    fetchItemNumbers(soNumber);
                } else {
                    // Clear fields if no SO number selected
                    $('#prject_name').val('');
                    $('#cust_name').val('');
                    $('#bom-items-table tbody').empty();
                    // Clear item number dropdown
                    $('.item-number-select').empty().append('<option value="">Select Item #</option>');
                }
            });



            // Function to fetch item numbers for a given SO number
            function fetchItemNumbers(soNumber) {
                $.ajax({
                    type: 'POST',
                    url: 'fetch_item_numbers.php',
                    data: { so_number: soNumber },
                    success: function(response) {
                        if (response.success) {
                            $('.item-number-select').empty().append('<option value="">Select Item #</option>');
                            $.each(response.items, function(i, item) {
                                $('.item-number-select').append(
                                    $('<option>', {
                                        value: item.item_number,
                                        text: item.item_number,
                                        'data-qty': item.bom_qty,
                                        'data-unit': item.unit_of_pcs,
                                        'data-panel': item.panel_name
                                    })
                                );
                            });
                        }
                    }
                });
            }

            // Handle item number selection change - populate readonly fields
            $(document).on('change', '.item-number-select', function() {
                const $row = $(this).closest('tr');
                const $option = $(this).find('option:selected');
                
                // Set the values from data attributes
                $row.find('.item-qty').val($option.data('qty'));
                $row.find('.unit-of-pcs').val($option.data('unit'));
                $row.find('.panel-name').val($option.data('panel'));
            });

            // for "Add Row" button
            $('#add-row').click(function() {
                const $lastRow = $('#itemsTable tbody tr:last');
                const $newRow = $lastRow.clone();
                
                // Reset input values but keep item number options
                $newRow.find('input').val('');
                $newRow.find('select').val(''); // Reset selection
                
                $('#itemsTable tbody').append($newRow);
            });

            // Remove row button handler
            $(document).on('click', '.remove-row', function() {
                // Don't remove if it's the only row
                if ($('#itemsTable tbody tr').length > 1) {
                    $(this).closest('tr').remove();
                } else {
                    Swal.fire('Info', 'Cannot remove the last row', 'info');
                }
            });

            // for "Save All" button in tab1
            $('#save-all').click(function() {
                const so_number = $('#so_number').val();
                if (!so_number || so_number === 'Select Sales Order') {
                    Swal.fire('Error', 'Please select a valid Sales Order number.', 'error');
                    return;
                }

                const rows = $('#itemsTable tbody tr');
                const data = {
                    so_number: so_number,
                    item_numbers: [],
                    item_qty: [],
                    unit_of_pcs: [],
                    panel_name: [],
                    components_qty: [],
                    types: [],
                    models: [],
                    brands: [],
                    descriptions: []
                };
                
                let isValid = true;
                let emptyFields = [];

                rows.each(function(index) {
                    const $row = $(this);
                    const item_number = $row.find('.item-number-select').val();
                    
                    // Validate required fields
                    if (!item_number) {
                        isValid = false;
                        emptyFields.push(`Item # in row ${index + 1}`);
                    }
                    
                    const $inputs = $row.find('input, select');
                    
                    // Add required field validation for fillable fields
                    ['components_qty', 'type', 'model', 'brand', 'description'].forEach((field, idx) => {
                        const fieldIdx = field === 'components_qty' ? 4 : 5 + (idx - 1);
                        const value = $inputs.eq(fieldIdx).val();
                        if (!value) {
                            isValid = false;
                            emptyFields.push(`${field} in row ${index + 1}`);
                        }
                    });
                    
                    // Only add to data object if item number is selected
                    if (item_number) {
                        data.item_numbers.push(item_number);
                        data.item_qty.push($row.find('.item-qty').val());
                        data.unit_of_pcs.push($row.find('.unit-of-pcs').val());
                        data.panel_name.push($row.find('.panel-name').val());
                        data.components_qty.push($row.find('input[name="components_qty[]"]').val());
                        data.types.push($row.find('input[name="type[]"]').val());
                        data.models.push($row.find('input[name="model[]"]').val());
                        data.brands.push($row.find('input[name="brand[]"]').val());
                        data.descriptions.push($row.find('input[name="description[]"]').val());
                    }
                });
                
                if (!isValid) {
                    Swal.fire('Error', 'Please fill in all required fields: ' + emptyFields.join(', '), 'error');
                    return;
                }
                
                if (data.item_numbers.length === 0) {
                    Swal.fire('Error', 'No valid items to save', 'error');
                    return;
                }

                $.ajax({
                    type: 'POST',
                    url: 'save_bom.php',
                    data: data,
                    success: function(response) {
                        if (response.success) {
                            Swal.fire('Success', response.message, 'success').then(() => {
                                location.reload(); // Reload the page
                            });
                        } else {
                            Swal.fire('Error', response.message, 'error');
                        }
                    },
                    error: function(xhr) {
                        Swal.fire('Error', 'An error occurred while saving data.', 'error');
                        console.error(xhr.responseText);
                    }
                });
            });






            // for "Edit" button
            let isEditMode = false;

            // Edit/Cancel Edit Button Handler
            $('#edit-bom').click(function() {
                const $button = $(this);
                isEditMode = !isEditMode;

                if (isEditMode) {
                    // Change button text/state
                    $button.html('<span class="icon icon-ban-circle"></span> Cancel Edit');
                    $button.removeClass('btn-warning').addClass('btn-danger');
                    
                    // Make cells editable
                    $('#bom-items-table tbody tr').each(function() {
                        const $row = $(this);
                        const itemId = $row.data('id');
            
                        // Add delete button before the row number (NO. column)
                        const $numberCell = $row.find('td:nth-child(2)');
                        $numberCell.prepend(`<button type="button" class="delete-item-btn btn btn-danger btn-mini" data-item-id="${itemId}" style="margin-right: 5px;"><i class="fas fa-trash"></i></button>`);
                        
                        // Make cells editable (existing code)
                        const $typeCell = $row.find('td:nth-child(3)');
                        const typeText = $typeCell.text().trim();
                        $typeCell.html(`<input type="text" class="editable-input" value="${typeText}" data-original="${typeText}">`);
                        
                        
                        // Make the ordering code cell editable
                        const $codeCell = $row.find('td:nth-child(4)');
                        const codeText = $codeCell.text().trim();
                        $codeCell.html(`<input type="text" class="editable-input" value="${codeText}" data-original="${codeText}">`);
                        
                        // Make the description cell editable
                        const $descCell = $row.find('td:nth-child(5)');
                        const descText = $descCell.text().trim();
                        $descCell.html(`<input type="text" class="editable-input" value="${descText}" data-original="${descText}">`);
                        
                        // Make the brand cell editable
                        const $brandCell = $row.find('td:nth-child(6)');
                        const brandText = $brandCell.text().trim();
                        $brandCell.html(`<input type="text" class="editable-input" value="${brandText}" data-original="${brandText}">`);
                        
                        // Make the ordering unit cell editable
                        const $unitCell = $row.find('td:nth-child(7)');
                        const unitText = $unitCell.text().trim();
                        $unitCell.html(`<input type="text" class="editable-input" value="${unitText}" data-original="${unitText}">`);
                        
                        // Make all quantity cells editable (columns 9 and beyond)
                        $row.find('td:nth-child(n+9)').each(function() {
                            const $cell = $(this);
                            const qtyText = $cell.text().trim();
                            if (qtyText) {
                                $cell.html(`<input type="number" step="0.1" min="0" class="editable-input quantity-input" value="${qtyText}" data-original="${qtyText}">`);
                            } else {
                                $cell.html(`<input type="number" step="0.1" min="0" class="editable-input quantity-input" value="" data-original="">`);
                            }
                        });
                    });
                    
                    // Enable the update button
                    $('#update-all').prop('disabled', false);
                } else {
                    // Revert button text/state
                    $button.html('<span class="icon icon-edit"></span> Edit');
                    $button.removeClass('btn-danger').addClass('btn-warning');
                    
                    // Remove delete buttons
                    $('.delete-item-btn').remove();
                    
                    // Convert inputs back to text (existing code)
                    $('#bom-items-table tbody td:not(:first-child):not(:nth-child(2)):not(:nth-child(8))').each(function() {
                        const $cell = $(this);
                        const $input = $cell.find('.editable-input');
                        if ($input.length) {
                            $cell.text($input.val() || '');
                        }
                    });
                    
                    // Disable the update button
                    $('#update-all').prop('disabled', true);
                }
            });


            // tab2 update all
            $('#update-all').click(function() {
                var editedItems = [];
                var quantityUpdates = [];
                var so_number = $('#so_number').val();

                if (!so_number || so_number === 'Select Sales Order') {
                    Swal.fire('Error', 'Please select a valid Sales Order number.', 'error');
                    return;
                }

                $('#bom-items-table tbody tr').each(function() {
                    var $row = $(this);
                    var itemId = $row.data('id');

                    // Get current values from inputs
                    var typeInput = $row.find('td:nth-child(3) input.editable-input');
                    var ordCodeInput = $row.find('td:nth-child(4) input.editable-input');
                    var descInput = $row.find('td:nth-child(5) input.editable-input');
                    var brandInput = $row.find('td:nth-child(6) input.editable-input');
                    var unitInput = $row.find('td:nth-child(7) input.editable-input');

                    // Get current and original values
                    var type = typeInput.val();
                    var origType = typeInput.data('original');
                    var ordCode = ordCodeInput.val();
                    var origOrdCode = ordCodeInput.data('original');
                    var description = descInput.val();
                    var origDescription = descInput.data('original');
                    var brand = brandInput.val();
                    var origBrand = brandInput.data('original');
                    var unitOfPcs = unitInput.val();
                    var origUnitOfPcs = unitInput.data('original');

                    // Check if any of the main fields changed
                    if (type !== origType || 
                        ordCode !== origOrdCode || 
                        description !== origDescription || 
                        brand !== origBrand || 
                        unitOfPcs !== origUnitOfPcs) {
                        
                        editedItems.push({
                            id: itemId,
                            orig_type: origType,
                            orig_ord_code: origOrdCode,
                            orig_description: origDescription,
                            orig_brand: origBrand,
                            orig_unit_of_pcs: origUnitOfPcs,
                            type: type,
                            ord_code: ordCode,
                            description: description,
                            brand: brand,
                            unit_of_pcs: unitOfPcs
                        });
                    }

                    // Check quantity changes
                    $row.find('td:nth-child(n+9) input.quantity-input').each(function() {
                        var $input = $(this);
                        var newValue = parseFloat($input.val()) || 0;
                        var originalValue = parseFloat($input.data('original')) || 0;
                        
                        // Only record changes (requirement e)
                        if (newValue !== originalValue) {
                            var colIndex = $input.closest('td').index();
                            
                            // Get the item_no from the header (top row)
                            var headerIndex = colIndex;
                            var itemNo = $('#bom-items-table thead tr:first-child th').eq(headerIndex).text().trim();
                            
                            quantityUpdates.push({
                                item_id: itemId,
                                item_no: itemNo,
                                original_value: originalValue,
                                new_value: newValue
                            });
                        }
                    });
                });

                // Only proceed if there are changes
                if (editedItems.length === 0 && quantityUpdates.length === 0) {
                    Swal.fire('Info', 'No changes detected.', 'info');
                    return;
                }

                // Confirm before updating
                Swal.fire({
                    title: 'Confirm Update',
                    text: `Update ${editedItems.length} items and ${quantityUpdates.length} quantities?`,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Yes, update them!',
                    cancelButtonText: 'Cancel'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // AJAX request
                        $.ajax({
                            url: 'update_bom.php',
                            type: 'POST',
                            data: {
                                so_number: so_number,
                                edited_items: JSON.stringify(editedItems),
                                quantity_updates: JSON.stringify(quantityUpdates)
                            },
                            dataType: 'json',
                            success: function(response) {
                                if (response.success) {
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Success',
                                        text: response.message
                                    }).then(() => {
                                        // Reload data
                                        $('#so_number').trigger('change');
                                    });
                                } else {
                                    Swal.fire({
                                        icon: 'error',
                                        title: 'Error',
                                        text: response.message || 'Failed to update items'
                                    });
                                }
                            },
                            error: function(xhr, status, error) {
                                console.error('AJAX Error:', xhr.responseText);
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: 'An error occurred while updating data: ' + error
                                });
                            }
                        });
                    }
                });
            });




            // Handle delete button clicks
            $(document).on('click', '.delete-item-btn', function(e) {
                e.stopPropagation();
                
                const itemId = $(this).data('item-id');
                const so_number = $('#so_number').val();
                const $row = $(this).closest('tr');
                
                // Get item details for confirmation message
                const type = $row.find('td:nth-child(3)').text().trim() || $row.find('td:nth-child(3) input').val();
                const ordCode = $row.find('td:nth-child(4)').text().trim() || $row.find('td:nth-child(4) input').val();
                const brand = $row.find('td:nth-child(6)').text().trim() || $row.find('td:nth-child(6) input').val();
                
                Swal.fire({
                    title: 'Confirm Deletion',
                    html: `Are you sure you want to delete this item?<br><br>
                        <strong>Type:</strong> ${type}<br>
                        <strong>Ordering Code:</strong> ${ordCode}<br>
                        <strong>Brand:</strong> ${brand}<br><br>
                        This will delete all related records for this item.`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Yes, delete it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // AJAX request to delete the item
                        $.ajax({
                            url: 'delete_bom_item.php',
                            type: 'POST',
                            data: {
                                item_id: itemId,
                                so_number: so_number
                            },
                            dataType: 'json',
                            success: function(response) {
                                if (response.success) {
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Deleted!',
                                        text: response.message
                                    }).then(() => {
                                        // Refresh the data
                                        $('#so_number').trigger('change');
                                    });
                                } else {
                                    Swal.fire({
                                        icon: 'error',
                                        title: 'Error',
                                        text: response.message || 'Failed to delete the item'
                                    });
                                }
                            },
                            error: function(xhr, status, error) {
                                console.error('AJAX Error:', xhr.responseText);
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: 'An error occurred while deleting the item: ' + error
                                });
                            }
                        });
                    }
                });
            });







            // generate bom button click handler
            $('#generate-bom').click(function(e) {
                // Prevent default form submission
                e.preventDefault();

                // Get selected item IDs, specifically from the bom tab
                var selectedItemIds = [];
                $('#tab2 .item-checkbox:checked').each(function() {
                    selectedItemIds.push($(this).data('item-id'));
                });

                // Check if any items are selected
                if (selectedItemIds.length === 0) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'No Items Selected',
                        text: 'Please select at least one item from the tab 2 to generate the BOM.'
                    });
                    return;
                }

                // Create a form dynamically to submit selected items
                var $form = $('<form>', {
                    'action': '',
                    'method': 'POST'
                });

                // Add hidden inputs
                $('<input>')
                    .attr('type', 'hidden')
                    .attr('name', 'generate_bom')
                    .val('true')
                    .appendTo($form);

                // Add selected item IDs
                selectedItemIds.forEach(function(itemId) {
                    $('<input>')
                        .attr('type', 'hidden')
                        .attr('name', 'selected_item_ids[]')
                        .val(itemId)
                        .appendTo($form);
                });

                // Add SO number
                $('<input>')
                    .attr('type', 'hidden')
                    .attr('name', 'so_number')
                    .val($('#so_number').val())
                    .appendTo($form);

                // Append form to body and submit
                $form.appendTo('body').submit();
            });




            // generate bom addendum button click handler
            $('#generate-bom-addendum').click(function(e) {
                // Prevent default form submission
                e.preventDefault();

                // Get selected item IDs, specifically from the bom tab
                var selectedItemIds = [];
                $('#tab3 .addendum-checkbox:checked').each(function() {
                    selectedItemIds.push($(this).data('item-id'));
                });

                // Check if any items are selected
                if (selectedItemIds.length === 0) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'No Items Selected',
                        text: 'Please select at least one item from the tab 3 to generate the BOM Addendum.'
                    });
                    return;
                }

                // Create a form dynamically to submit selected items
                var $form = $('<form>', {
                    'action': '',
                    'method': 'POST'
                });

                // Add hidden inputs
                $('<input>')
                    .attr('type', 'hidden')
                    .attr('name', 'generate_bom_addendum')
                    .val('true')
                    .appendTo($form);

                // Add selected item IDs
                selectedItemIds.forEach(function(itemId) {
                    $('<input>')
                        .attr('type', 'hidden')
                        .attr('name', 'selected_item_ids[]')
                        .val(itemId)
                        .appendTo($form);
                });

                // Add SO number
                $('<input>')
                    .attr('type', 'hidden')
                    .attr('name', 'so_number')
                    .val($('#so_number').val())
                    .appendTo($form);

                // Append form to body and submit
                $form.appendTo('body').submit();
            });



            // Select/Deselect all checkboxes
            $(document).on('change', '#select-all-addendum-items', function() {
                $('.item-checkbox').prop('checked', $(this).prop('checked'));
            });

            // Prevent select-all checkbox from being checked when manually unchecking items
            $(document).on('change', '.item-checkbox', function() {
                var allChecked = $('.item-checkbox').length === $('.item-checkbox:checked').length;
                $('#select-all-addendum-items').prop('checked', allChecked);
            });


            $(document).on('change', '#select-all-bom-addendum-items', function() {
                $('.addendum-checkbox').prop('checked', $(this).prop('checked'));
            });

            // Prevent select-all checkbox from being checked when manually unchecking items
            $(document).on('change', '.addendum-checkbox', function() {
                var allChecked = $('.addendum-checkbox').length === $('.addendum-checkbox:checked').length;
                $('#select-all-bom-addendum-items').prop('checked', allChecked);
            });





            // Update select-all checkbox functionality
            $('#select-all-addendum-items').change(function() {
                const isChecked = $(this).prop('checked');
                $('.item-checkbox').prop('checked', isChecked);
            });
            $('#select-all-bom-addendum-items').change(function() {
                const isChecked = $(this).prop('checked');
                $('.addendum-checkbox').prop('checked', isChecked);
            });
        });
       
    </script>


    <script src="js/jquery.min.js"></script> 
    <script src="js/jquery.ui.custom.js"></script> 
    <script src="js/bootstrap.min.js"></script> 
    <script src="js/jquery.uniform.js"></script> 
    <script src="js/select2.min.js"></script> 
    <script src="js/jquery.dataTables.min.js"></script> 
    <script src="js/matrix.js"></script> 
    <script src="js/matrix.tables.js"></script>
    
</body>
</html>
