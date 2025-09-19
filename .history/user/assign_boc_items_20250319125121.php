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
