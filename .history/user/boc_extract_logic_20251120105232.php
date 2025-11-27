<?php
use PhpOffice\PhpSpreadsheet\IOFactory;
  session_start();
  include("../connection/connection.php");
  if($_SESSION['department']=="tsd"){

    $userId = $_SESSION['id']; 

// include("../connection/connection.php");
// Autoload the PHPSpreadsheet library
require 'vendor/autoload.php';

try {
// Create a PDO connection
$pdo = new PDO("mysql:host=$servername;dbname=$db", $username, $pw);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
die("Could not connect to the database: " . $e->getMessage());
}

function allowedFile($filename) {
$allowedExtensions = ['xls', 'xlsx'];
$fileExtension = pathinfo($filename, PATHINFO_EXTENSION);
return in_array(strtolower($fileExtension), $allowedExtensions);
}

// Extract Item of the Metadata
function extractItemMetadata($sheet, $startIdx) {
$rawItemNo = $sheet->getCell("A{$startIdx}")->getValue();

$itemNo = preg_replace('/[^\d]/', '', $rawItemNo); // remove everything except digits in Item No.

return [
    'ITEM NO.' => $itemNo,
    'QTY' => $sheet->getCell("B{$startIdx}")->getValue(),
    'Unit of pcs' => $sheet->getCell("C{$startIdx}")->getValue(),
    'Panel Name' => $sheet->getCell("D{$startIdx}")->getValue(),
    'Panel Name Description' => $sheet->getCell("D" . ($startIdx + 1))->getValue(),
];
}

function extractSectionData($sheet, $startIdx, &$sections) {
$sectionData = array_fill_keys($sections, []);
$sectionData['Null'] = [];
$currentSection = null;

// Get the highest row number in the sheet
$highestRow = $sheet->getHighestRow();

// Loop through the rows starting from startIdx and stopping when we reach a row with no section
for ($idx = $startIdx + 2; $idx <= $highestRow; $idx++) {
    $row = $sheet->rangeToArray("A$idx:H$idx", NULL, TRUE, FALSE)[0];

    // Check if the row contains a section header
    $isSectionHeader = false;
    foreach ($sections as $section) {
        if (strpos($row[3] ?? '', $section) !== false) {  // Check for section in Column D
            $currentSection = $section;
            $isSectionHeader = true;
            break;
        }
    }

    // If no existing section is found, check for new sections
    if (!$isSectionHeader) {
        foreach ($row as $cellValue) {
            if (is_string($cellValue) && preg_match('/^[A-Za-z\s]+:$/', $cellValue)) {
                $newSection = trim($cellValue);
                if (!in_array($newSection, $sections)) {
                    $sections[] = $newSection;
                    $sectionData[$newSection] = [];
                    $currentSection = $newSection;
                    $isSectionHeader = true;
                    break;
                }
            }
        }
    }

    // Skip the section header row and continue to the next row
    if ($isSectionHeader) {
        continue;
    }

    // Now collect actual section data rows
    if ($currentSection) {
        // Check if the row contains data
        if (!empty(array_filter(array_slice($row, 3)))) { // Only consider rows with data from column D onwards
            $itemInfo = array_fill(0, 6, '');  // Initialize array with 6 empty values
            $itemInfo[1] = $row[4] ?? '';  // Type 
            $itemInfo[2] = $row[5] ?? '';  // Model 
            $itemInfo[3] = $row[6] ?? '';  // Description
            $itemInfo[4] = $row[7] ?? '';   // Brand 
            $itemInfo[0] = $row[3] ?? '';  // Item QTY

            // Initialize remarks variable
            $remarks = '';

            // Check if the next row has only remarks
            while (true) {
                if ($idx + 1 > $highestRow) {
                    break; // Exit the loop if the next row is out of bounds
                }
                $nextRow = $sheet->rangeToArray("A" . ($idx + 1) . ":H" . ($idx + 1), NULL, TRUE, FALSE)[0];
                // Check if the next row contains only remarks
                if (empty(trim($nextRow[3])) && empty(trim($nextRow[4])) && empty(trim($nextRow[5])) && empty(trim($nextRow[7]))) {
                    // link the remarks
                    $remarks .= trim($nextRow[6]) . ' '; // Add the remarks and a space for separation
                    $idx++; // Skip the next row since it's remarks
                } else {
                    break; // Exit the loop if the next row does not contain only remarks
                }
            }

            // Assign the linked remarks to the itemInfo array
            $itemInfo[5] = trim($remarks);

            // Avoid storing rows with the `Null` section
            if ($currentSection === 'Null' && empty($row[3])) {
                continue;  // Skip empty rows in the `Null` section
            }

            $sectionData[$currentSection][] = $itemInfo;
        }
    }

    // Handle the case where there is no section header but valid item data exists
    if (!$currentSection && !empty(array_filter(array_slice($row, 3)))) {
        $itemInfo = array_fill(0, 6, '');  // Initialize array with 6 empty values
        $itemInfo[1] = $row[4] ?? '';  // Type 
        $itemInfo[2] = $row[5] ?? '';  // Model 
        $itemInfo[3] = $row[6] ?? '';  // Description
        $itemInfo[4] = $row[7] ?? '';   // Brand 
        $itemInfo[0] = $row[3] ?? '';  // Item QTY 

        // Initialize remarks variable
        $remarks = '';

        // Check if the next row has only remarks
        while (true) {
            if ($idx + 1 > $highestRow) {
                break; // Exit the loop if the next row is out of bounds
            }
            $nextRow = $sheet->rangeToArray("A" . ($idx + 1) . ":H" . ($idx + 1), NULL, TRUE, FALSE)[0];
            if (empty(trim($nextRow[3])) && empty(trim($nextRow[4])) && empty(trim($nextRow[5])) && empty(trim($nextRow[7]))) {
                // Concatenate the remarks
                $remarks .= trim($nextRow[6]) . ' '; // Add the remarks and a space for separation
                $idx++; // Skip the next row since it's remarks
            } else {
                break; // Exit the loop if the next row does not contain only remarks
            }
        }

        // Assign the concatenated remarks to the itemInfo array
        $itemInfo[5] = trim($remarks); // Assign the concatenated remarks

        // Add the item to the sectionData under 'No Section'
        $sectionData['Null'][] = $itemInfo;
    }

    // End of section check (based on item number format)
    if (isset($row[0]) && is_string($row[0]) && ctype_digit($row[0][0])) {
        // If an item number is found (indicating the end of the section), stop processing further rows
        break;
    }
}

return $sectionData;
}

function extractItemNumbers($sheet) {
$itemNumbers = [];
foreach ($sheet->getRowIterator() as $row) {
    $cell = $sheet->getCell("A" . $row->getRowIndex())->getValue();
    if (is_string($cell) && ctype_digit($cell[0])) {
        $itemNumbers[] = $row->getRowIndex();
    }
}
return $itemNumbers;
}

function getSectionId($pdo, $sectionName) {
// Check if the section already exists
$stmt = $pdo->prepare("SELECT id FROM boc_sections WHERE section_name = :section_name");
$stmt->execute([':section_name' => $sectionName]);
$section = $stmt->fetch(PDO::FETCH_ASSOC);

if ($section) {
    return $section['id']; // Return existing section ID
} else {
    // Insert new section
    $stmt = $pdo->prepare("INSERT INTO boc_sections (section_name) VALUES (:section_name)");
    $stmt->execute([':section_name' => $sectionName]);
    return $pdo->lastInsertId(); // Return the new section ID
}
}

// fetch all items
function fetchAllItems($pdo) {
    $stmt = $pdo->query("SELECT 
        b.*, 
        s.section_name 
    FROM 
        boc_items b 
    LEFT JOIN 
        boc_sections s ON b.section_id = s.id");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// fetch data for history
function fetchUploadedData($pdo) {
    $stmt = $pdo->query("SELECT DISTINCT u.fullname, b.created_at, b.file_name, b.file_location 
                            FROM boc_items b 
                            JOIN user u ON b.user_id = u.user_id 
                            ORDER BY b.created_at DESC");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// fetch SO Data
function fetchSOData($pdo) { 
    $stmt = $pdo->query("SELECT so_number, item_number, qty, panel_desc FROM item ORDER BY item_number ASC");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Modify the existing function or create a new one
function fetchRecentItemsBySO($pdo, $soNumber) {
    $stmt = $pdo->prepare("SELECT DISTINCT 
        b.so_number,
        b.item_no, 
        b.qty
    FROM 
        boc_items  b
        LEFT JOIN item i
        ON b.`so_number` = i.`so_number`
        AND b.`item_no` = i.`item_number`
    WHERE 
        b.so_number = :so_number AND 
        b.created_at = (
            SELECT MAX(created_at) 
            FROM boc_items 
            WHERE so_number = :so_number
        )
        AND 
        i.`engineer_id` = :engineer_id
    ORDER BY 
        b.item_no");
    $stmt->execute([':so_number' => $soNumber,':engineer_id'=>$_SESSION['id']]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// fetch items by recent timestamp
function fetchMostRecentTimestamp($pdo) {
    $stmt = $pdo->query("SELECT MAX(created_at) as latest_created_at FROM boc_items");
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    return $result['latest_created_at'];
}


function cleanAndConvertToNumber($value) {
    // Remove any non-numeric characters except decimal point and minus sign
    $cleanValue = preg_replace('/[^0-9.-]/', '', $value);
    
    // Convert to float first
    $numValue = floatval($cleanValue);
    
    // Return the floor of the number
    return floor($numValue);
}

// jowee
// process items for BOC to head and body items
function processItemsForBOC($pdo, $items, $userId) {
    try {
        // Start a database transaction
        $pdo->beginTransaction();

        // Group items by SO number, item number, and quantity
        $groupedItems = [];
        foreach ($items as $item) {
            $key = $item['so_number'] . '_' . $item['item_no'] . '_' . $item['qty'];
            if (!isset($groupedItems[$key])) {
                $groupedItems[$key] = [];
            }
            $groupedItems[$key][] = $item;
        }

        // Process each group
        foreach ($groupedItems as $group) {
            // Use the first item in the group for header information
            $headerItem = $group[0];

            // Check if the header item already exists
            $checkHeaderStmt = $pdo->prepare("SELECT id FROM item_boc_header 
                WHERE so_number = :so_number 
                AND boc_item_no = :boc_item_no 
                AND boc_qty = :boc_qty");
            
            $checkHeaderStmt->execute([
                ':so_number' => $headerItem['so_number'],
                ':boc_item_no' => $headerItem['item_no'],
                ':boc_qty' => $headerItem['qty']
            ]);

            $existingHeader = $checkHeaderStmt->fetch(PDO::FETCH_ASSOC);

            if ($existingHeader) {
                // Update existing header record
                $updateHeaderStmt = $pdo->prepare("UPDATE item_boc_header SET 
                    boc_unit_of_pcs = :boc_unit_of_pcs, 
                    boc_panel_name = :boc_panel_name, 
                    boc_panel_name_desc = :boc_panel_name_desc, 
                    boc_created_at = NOW(), 
                    boc_file_name = :boc_file_name, 
                    boc_file_location = :boc_file_location
                WHERE id = :header_id");

                $updateHeaderStmt->execute([
                    ':boc_unit_of_pcs' => $headerItem['unit_of_pcs'],
                    ':boc_panel_name' => $headerItem['panel_name'],
                    ':boc_panel_name_desc' => $headerItem['panel_name_desc'],
                    ':boc_file_name' => $headerItem['file_name'],
                    ':boc_file_location' => $headerItem['file_location'],
                    ':header_id' => $existingHeader['id']
                ]);

                $headerId = $existingHeader['id'];

                // Delete existing body records for this header
                $deleteBodyStmt = $pdo->prepare("DELETE FROM item_boc_body WHERE header_id = :header_id");
                $deleteBodyStmt->execute([':header_id' => $headerId]);
            } else {
                // Insert new header record
                $insertHeaderStmt = $pdo->prepare("INSERT INTO item_boc_header (
                    so_number, 
                    boc_item_no, 
                    boc_qty, 
                    boc_unit_of_pcs, 
                    boc_panel_name, 
                    boc_panel_name_desc, 
                    boc_created_at, 
                    boc_file_name, 
                    boc_file_location,
                    prepared_by,
                    assigned_to
                ) VALUES (
                    :so_number, 
                    :boc_item_no, 
                    :boc_qty, 
                    :boc_unit_of_pcs, 
                    :boc_panel_name, 
                    :boc_panel_name_desc, 
                    NOW(), 
                    :boc_file_name, 
                    :boc_file_location,
                    :prepared_by,
                    :assigned_to
                )");

                $insertHeaderStmt->execute([
                    ':so_number' => $headerItem['so_number'],
                    ':boc_item_no' => $headerItem['item_no'],
                    ':boc_qty' => $headerItem['qty'],
                    ':boc_unit_of_pcs' => $headerItem['unit_of_pcs'],
                    ':boc_panel_name' => $headerItem['panel_name'],
                    ':boc_panel_name_desc' => $headerItem['panel_name_desc'],
                    ':boc_file_name' => $headerItem['file_name'],
                    ':boc_file_location' => $headerItem['file_location'],
                    ':prepared_by' => $userId,
                    ':assigned_to' => $userId
                ]);

                $headerId = $pdo->lastInsertId();
            }

            // Insert body records for this group
            foreach ($group as $item) {
                $insertBodyStmt = $pdo->prepare("INSERT INTO item_boc_body (
                    header_id, 
                    boc_item_qty, 
                    boc_section, 
                    boc_type, 
                    boc_model, 
                    boc_description, 
                    boc_brand, 
                    boc_remarks
                ) VALUES (  
                    :header_id, 
                    :boc_item_qty, 
                    :boc_section,     
                    :boc_type, 
                    :boc_model, 
                    :boc_description, 
                    :boc_brand, 
                    :boc_remarks
                )");

                $insertBodyStmt->execute([
                    ':header_id' => $headerId,
                    ':boc_item_qty' => $item['item_qty'],
                    ':boc_section' => $item['section'] ?? null,
                    ':boc_type' => $item['type'],
                    ':boc_model' => $item['model'],
                    ':boc_description' => $item['description'],
                    ':boc_brand' => $item['brand'],
                    ':boc_remarks' => $item['remarks']
                ]);
            }
        }

        // Commit the transaction
        $pdo->commit();

        return true;
    } catch (PDOException $e) {
        // Rollback the transaction in case of error
        $pdo->rollBack();
        error_log("BOC Item Processing Error: " . $e->getMessage());
        return false;
    }
}


// Retrieve all items for BOC in head and body
function retrieveAllItemsForBOC($pdo) {
    $stmt = $pdo->query("SELECT h.so_number, h.boc_item_no, h.boc_qty, h.boc_unit_of_pcs, h.boc_panel_name, h.boc_panel_name_desc, h.boc_created_at, h.boc_file_name, h.boc_file_location, b.boc_item_qty, b.boc_section, b.boc_type, b.boc_model, b.boc_description, b.boc_brand, b.boc_remarks
        FROM item_boc_header h
        LEFT JOIN item_boc_body b ON h.id = b.header_id");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}


// Archive existing file and update file_location in boc_items table
function archiveExistingFile($pdo, $fileName, $userId) {
    try {
        // Start a transaction
        $pdo->beginTransaction();

        // Fetch the existing file details including SO number
        $stmt = $pdo->prepare("SELECT DISTINCT so_number, file_location FROM boc_items WHERE file_name = :file_name LIMIT 1");
        $stmt->execute([':file_name' => $fileName]);
        $existingFile = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$existingFile) {
            return false; // No existing file found
        }

        // Create archive directory if it doesn't exist
        $archiveDir = 'boc_excel_files/';
        if (!is_dir($archiveDir)) {
            mkdir($archiveDir, 0777, true);
        }

        // Generate a unique archive filename with timestamp
        $timestamp = date('Y-m-d-His');
        $archiveFileName = $timestamp . '_' . $fileName;
        $archiveFilePath = $archiveDir . $archiveFileName;

        // Copy the file to archive location
        if (file_exists($existingFile['file_location'])) {
            copy($existingFile['file_location'], $archiveFilePath);
        }

        // Insert into archived files table with SO number
        $stmt = $pdo->prepare("INSERT INTO boc_archived_files 
            (file_name, archived_by, version, file_location, so_number) 
            VALUES (:file_name, :archived_by, :version, :file_location, :so_number)");
        $stmt->execute([
            ':file_name' => $fileName,
            ':archived_by' => $userId,
            ':version' => $timestamp,
            ':file_location' => $archiveFilePath,
            ':so_number' => $existingFile['so_number']
        ]);

        // Delete the old records from boc_items
        $stmt = $pdo->prepare("DELETE FROM boc_items WHERE file_name = :file_name");
        $stmt->execute([':file_name' => $fileName]);

        // Delete the old physical file
        if (file_exists($existingFile['file_location'])) {
            unlink($existingFile['file_location']);
        }

        // Commit the transaction
        $pdo->commit();

        return true;
    } catch (PDOException $e) {
        // Rollback the transaction in case of error
        $pdo->rollBack();
        error_log("File Archive Error: " . $e->getMessage());
        return false;
    }
}



// Fetch project name and customer name



// New handler to get full item details
if (isset($_POST['action']) && $_POST['action'] === 'get_full_item_details') {
    $itemNo = $_POST['item_no'];
    $qty = $_POST['qty'];
    
    // Fetch full item details from boc_items
    $stmt = $pdo->prepare("SELECT 
        item_no, 
        qty, 
        unit_of_pcs, 
        panel_name, 
        panel_name_desc, 
        item_qty, 
        s.section_name as section,
        (SELECT id FROM item_category WHERE category = s.section_name) AS category_id,
        type, 
        model, 
        brand, 
        remarks,
        file_name,
        file_location
    FROM boc_items b
    LEFT JOIN boc_sections s ON b.section_id = s.id
    WHERE item_no = :item_no AND qty = :qty
    LIMIT 1");
    
    $stmt->execute([
        ':item_no' => $itemNo,
        ':qty' => $qty
    ]);
    
    $itemDetails = $stmt->fetch(PDO::FETCH_ASSOC);
    
    // Send JSON response
    header('Content-Type: application/json');
    echo json_encode($itemDetails);
    exit;
}









// Get exclusion lists (excluded types and brands)
if (isset($_POST['action']) && $_POST['action'] === 'get_exclusions') {
    try {
        // Get excluded types
        $typesStmt = $pdo->prepare("SELECT exclude_type FROM boc_exclude_type");
        $typesStmt->execute();
        $excludedTypes = $typesStmt->fetchAll(PDO::FETCH_COLUMN);

        // Get excluded brands
        $brandsStmt = $pdo->prepare("SELECT exclude_brand FROM boc_exclude_brand");
        $brandsStmt->execute();
        $excludedBrands = $brandsStmt->fetchAll(PDO::FETCH_COLUMN);

        // Send JSON response
        header('Content-Type: application/json');
        echo json_encode([
            'success' => true,
            'excludedTypes' => $excludedTypes,
            'excludedBrands' => $excludedBrands
        ]);
        exit;
    } catch (Exception $e) {
        // Send error response
        header('Content-Type: application/json');
        echo json_encode([
            'success' => false,
            'message' => 'Error: ' . $e->getMessage()
        ]);
        exit;
    }
}

// Get details for selected items
if (isset($_POST['action']) && $_POST['action'] === 'get_items_details') {
    try {
        // Decode the matched items
        $matchedItems = json_decode($_POST['matched_items'], true);

        // Validate input
        if (empty($matchedItems)) {
            throw new Exception("No items to process");
        }

        $allItems = [];

        // Loop through matched items and get their details
        foreach ($matchedItems as $matchedItem) {
            // Fetch item details from boc_items
            $stmt = $pdo->prepare("SELECT 
                b.so_number, 
                b.item_no, 
                b.qty, 
                b.type, 
                b.brand,
                s.section_name as section,
                (SELECT id FROM item_category WHERE category = s.section_name) AS category_id
            FROM boc_items b
            LEFT JOIN boc_sections s ON b.section_id = s.id
            WHERE 
                so_number = :so_number 
                AND item_no = :item_no 
                AND qty = :qty
            LIMIT 1");
            
            $stmt->execute([
                ':so_number' => $matchedItem['soNumber'],
                ':item_no' => $matchedItem['itemNo'],
                ':qty' => $matchedItem['qty']
            ]);
            
            $item = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($item) {
                $allItems[] = $item;
            }
        }

        // Send JSON response
        header('Content-Type: application/json');
        echo json_encode([
            'success' => true,
            'items' => $allItems
        ]);
        exit;
    } catch (Exception $e) {
        // Send error response
        header('Content-Type: application/json');
        echo json_encode([
            'success' => false,
            'message' => 'Error: ' . $e->getMessage()
        ]);
        exit;
    }
}





// Process items for BOM to head and body items
function processItemsForBOM($pdo, $items, $userId) {
    try {
        // Start a database transaction
        $pdo->beginTransaction();

        // Group items by SO number, item number, and quantity
        $groupedItems = [];
        foreach ($items as $item) {
            $key = $item['so_number'] . '_' . $item['item_no'] . '_' . $item['qty'];
            if (!isset($groupedItems[$key])) {
                $groupedItems[$key] = [];
            }
            $groupedItems[$key][] = $item;
        }

        // Process each group
        foreach ($groupedItems as $group) {
            // Use the first item in the group for header information
            $headerItem = $group[0];

            // Check if the header item already exists
            $checkHeaderStmt = $pdo->prepare("SELECT id FROM item_bom_header
                WHERE so_number = :so_number
                AND item_number = :item_number
                AND bom_qty = :bom_qty");
            
            $checkHeaderStmt->execute([
                ':so_number' => $headerItem['so_number'],
                ':item_number' => $headerItem['item_no'],
                ':bom_qty' => $headerItem['qty']
            ]);

            $existingHeader = $checkHeaderStmt->fetch(PDO::FETCH_ASSOC);

            if ($existingHeader) {
                // Update existing header record
                $updateHeaderStmt = $pdo->prepare("UPDATE item_bom_header SET 
                    -- unit_of_pcs = :unit_of_pcs, 
                    panel_name = :panel_name, 
                    bom_file_name = :bom_file_name,
                    created_at = NOW(),
                    created_by = :created_by,
                    status = 0
                WHERE id = :header_id");

                $updateHeaderStmt->execute([
                    // ':unit_of_pcs' => $headerItem['unit_of_pcs'],
                    ':panel_name' => $headerItem['panel_name'],
                    ':bom_file_name' => 'BOM_' . $headerItem['so_number'],
                    ':created_by' => $userId,
                    ':header_id' => $existingHeader['id']
                ]);

                $headerId = $existingHeader['id'];

                // Delete existing body records for this header
                $deleteBodyStmt = $pdo->prepare("DELETE FROM item_bom_body WHERE bom_header_id = :header_id");
                $deleteBodyStmt->execute([':header_id' => $headerId]);
            } else {
                // Insert new header record
                $insertHeaderStmt = $pdo->prepare("INSERT INTO item_bom_header (
                    so_number, 
                    item_number, 
                    -- unit_of_pcs, 
                    panel_name, 
                    bom_qty, 
                    bom_file_name, 
                    prepared_by,
                    created_by, 
                    created_at,
                    status
                ) VALUES (
                    :so_number, 
                    :item_number, 
                    -- :unit_of_pcs, 
                    :panel_name, 
                    :bom_qty, 
                    :bom_file_name,
                    :prepared_by, 
                    :created_by, 
                    NOW(),
                    0
                )");

                $insertHeaderStmt->execute([
                    ':so_number' => $headerItem['so_number'],
                    ':item_number' => $headerItem['item_no'],
                    // ':unit_of_pcs' => $headerItem['unit_of_pcs'],
                    ':panel_name' => $headerItem['panel_name'],
                    ':bom_qty' => $headerItem['qty'],
                    ':bom_file_name' => 'BOM_' . $headerItem['so_number'],
                    ':prepared_by' => $userId,
                    ':created_by' => $userId
                ]);

                $headerId = $pdo->lastInsertId();
            }

            // Insert body records for this group
            foreach ($group as $item) {
                $insertBodyStmt = $pdo->prepare("INSERT INTO item_bom_body (
                    bom_header_id, 
                    qty, 
                    ordering_unit,
                    type, 
                    model, 
                    brand, 
                    category_id,
                    description, 
                    remarks,
                    ord_code,
                    bom_symbol,
                    lugs,
                    ampacity_id
                ) VALUES (
                    :bom_header_id, 
                    :qty, 
                    :ordering_unit,
                    :type, 
                    :model, 
                    :brand, 
                    :category_id,
                    :description, 
                    :remarks,
                    :ord_code,
                    'N/A',
                    'N/A',
                    :ampacity_id
                )");

                $insertBodyStmt->execute([
                    ':bom_header_id' => $headerId,
                    ':qty' => $item['item_qty'],
                    ':ordering_unit' => $headerItem['unit_of_pcs'],
                    ':type' => $item['type'],
                    ':model' => $item['model'],
                    ':brand' => $item['brand'],
                    ':category_id' => $item['category_id'],
                    ':description' => $item['description'],
                    ':remarks' => $item['remarks'],
                    ':ord_code' => isset($item['ord_code']) ? $item['ord_code'] : '',
                    ':ampacity_id' => 32
                ]);
            }
        }

        // Commit the transaction
        $pdo->commit();

        return true;
    } catch (PDOException $e) {
        // Rollback the transaction in case of error
        $pdo->rollBack();
        error_log("BOM Item Processing Error: " . $e->getMessage());
        return false;
    }
}

function insertEmptyOrdCode($pdo) {
    $stmt = $pdo->prepare("INSERT INTO item_bom_body (ord_code) VALUES ('')");
    $stmt->execute();
}

    // Update selected items
    if (isset($_POST['action']) && $_POST['action'] === 'update_selected_items') {
        $updatedItems = json_decode($_POST['updated_items'], true);

        if (!$updatedItems) {
            echo json_encode(['success' => false, 'message' => 'No items to update']);
            exit;
        }

        try {
            $pdo->beginTransaction();

            // First, collect all sections to handle empty section logic
            $sectionsMap = [];
            $lastKnownSection = null;

            foreach ($updatedItems as $index => $item) {
                $sectionName = trim($item['section_name']);

                // If section is empty or N/A, use the last known section
                if (empty($sectionName) || $sectionName === 'N/A') {
                    $sectionsMap[$index] = $lastKnownSection;
                } else {
                    $lastKnownSection = $sectionName;
                    $sectionsMap[$index] = $sectionName;
                }
            }

            // Now update each item
            foreach ($updatedItems as $index => $item) {
                $itemId = $item['id'];
                $sectionName = $sectionsMap[$index];

                // Get or create section_id
                $sectionId = null;
                if (!empty($sectionName) && $sectionName !== 'N/A') {
                    // Check if section exists
                    $sectionStmt = $pdo->prepare("SELECT id FROM boc_sections WHERE section_name = :section_name");
                    $sectionStmt->execute([':section_name' => $sectionName]);
                    $sectionResult = $sectionStmt->fetch(PDO::FETCH_ASSOC);

                    if ($sectionResult) {
                        $sectionId = $sectionResult['id'];
                    } else {
                        // Create new section
                        $insertSectionStmt = $pdo->prepare("INSERT INTO boc_sections (section_name) VALUES (:section_name)");
                        $insertSectionStmt->execute([':section_name' => $sectionName]);
                        $sectionId = $pdo->lastInsertId();
                    }
                }

                // Update the boc_items record
                $updateStmt = $pdo->prepare("
                UPDATE boc_items 
                SET 
                    item_qty = :item_qty,
                    unit_of_pcs = :unit_of_pcs,
                    panel_name = :panel_name,
                    panel_name_desc = :panel_name_desc,
                    section_id = :section_id,
                    type = :type,
                    model = :model,
                    description = :description,
                    brand = :brand,
                    remarks = :remarks
                WHERE id = :id
            ");

                $updateStmt->execute([
                    ':item_qty' => $item['item_qty'],
                    ':unit_of_pcs' => $item['unit_of_pcs'],
                    ':panel_name' => $item['panel_name'],
                    ':panel_name_desc' => $item['panel_name_desc'],
                    ':section_id' => $sectionId,
                    ':type' => $item['type'],
                    ':model' => $item['model'],
                    ':description' => $item['description'],
                    ':brand' => $item['brand'],
                    ':remarks' => $item['remarks'],
                    ':id' => $itemId
                ]);
            }

            $pdo->commit();

            echo json_encode([
                'success' => true,
                'message' => 'Items updated successfully',
                'updated_count' => count($updatedItems)
            ]);

        } catch (Exception $e) {
            $pdo->rollBack();
            echo json_encode([
                'success' => false,
                'message' => 'Error updating items: ' . $e->getMessage()
            ]);
        }

        exit;
    }

// process_boc_items handler
if (isset($_POST['action']) && $_POST['action'] === 'process_boc_items') {
    try {
        // Decode the matched items
        $matchedItems = json_decode($_POST['matched_items'], true);

        // Validate input
        if (empty($matchedItems)) {
            throw new Exception("No items to process");
        }

        $soNumber = $matchedItems[0]['soNumber'];

        // Prepare to collect all items to process
        $itemsToProcess = [];

        // Loop through matched items
        foreach ($matchedItems as $matchedItem) {
            // Fetch ALL matching items from boc_items based on SO number, item_no, and qty
            $stmt = $pdo->prepare("SELECT 
                b.so_number,
                b.item_no,
                b.qty, 
                b.unit_of_pcs, 
                b.panel_name, 
                b.panel_name_desc, 
                s.section_name as section,
                (SELECT id FROM item_category WHERE category = s.section_name) AS category_id,
                b.type, 
                b.model, 
                b.description, 
                b.brand, 
                b.item_qty, 
                b.remarks,
                b.file_name,
                b.file_location
            FROM boc_items b
            LEFT JOIN boc_sections s ON b.section_id = s.id
            WHERE 
                b.so_number = :so_number 
                AND b.item_no = :item_no 
                AND b.qty = :qty");
            
            $stmt->execute([
                ':so_number' => $matchedItem['soNumber'],
                ':item_no' => $matchedItem['itemNo'],
                ':qty' => $matchedItem['qty']
            ]);
            
            // Fetch all matching rows
            $matchingItems = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            // Validate that matching items exist
            if (empty($matchingItems)) {
                throw new Exception("No matching items found for SO Number: {$matchedItem['soNumber']}, Item No: {$matchedItem['itemNo']}, Qty: {$matchedItem['qty']}");
            }
            
            // Merge with existing items to process
            $itemsToProcess = array_merge($itemsToProcess, $matchingItems);
        }

        // process and insert brands
        $brandResult = processBrands($pdo, $itemsToProcess);
        if (!$brandResult) {
            throw new Exception("Failed to process brands");
        }

        // process and insert types
        $typeResult = processTypes($pdo, $itemsToProcess);
        if (!$typeResult) {
            throw new Exception("Failed to process types");
        }

        // process and insert models
        $modelResult = processModels($pdo, $itemsToProcess);
        if (!$modelResult) {
            throw new Exception("Failed to process models");
        }

        // process and insert descriptions
        $descriptionResult = processDescriptions($pdo, $itemsToProcess);
        if (!$descriptionResult) {
            throw new Exception("Failed to process descriptions");
        }

        // Split items into BOC and BOM based on exclusion criteria
        $bocItems = [];
        $bomItems = [];

        // Get excluded types and brands from the database
        $excludedTypesStmt = $pdo->prepare("SELECT exclude_type FROM boc_exclude_type");
        $excludedTypesStmt->execute();
        $excludedTypes = $excludedTypesStmt->fetchAll(PDO::FETCH_COLUMN);

        $excludedBrandsStmt = $pdo->prepare("SELECT exclude_brand FROM boc_exclude_brand");
        $excludedBrandsStmt->execute();
        $excludedBrands = $excludedBrandsStmt->fetchAll(PDO::FETCH_COLUMN);

        // Sort items into BOC and BOM categories
        foreach ($itemsToProcess as $item) {
            $isExcluded = false;
            
            // Check if the item's type is in the excluded types list
            if (in_array($item['type'], $excludedTypes)) {
                $isExcluded = true;
            }
            
            // Check if the item's brand is in the excluded brands list
            if (in_array($item['brand'], $excludedBrands)) {
                $isExcluded = true;
            }
            
            // Add to appropriate array based on exclusion
            if ($isExcluded) {
                $bomItems[] = $item;
            } else {
                $bocItems[] = $item;
            }
        }

        // Process BOC items if any
        $bocResult = true;
        if (!empty($bocItems)) {
            $bocResult = processItemsForBOC($pdo, $bocItems, $userId);
        }

        // Process BOM items if any
        $bomResult = true;
        if (!empty($bomItems)) {
            $bomResult = processItemsForBOM($pdo, $bomItems, $userId);
        }

        // JOWEE UPDATE FOR LUGS (10-15-2025)
        $stmt = $pdo->prepare("SELECT project_type FROM so_number WHERE so_number = :so_number");
        $stmt->execute([':so_number' => $soNumber]);
        $so = $stmt->fetch(PDO::FETCH_ASSOC);

        $stmt = $pdo->prepare("SELECT item_number, prod_line FROM item WHERE so_number = :so_number");
        $stmt->execute([':so_number' => $soNumber]);
        $prod = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Fetch lugs from boc_items table
        // $stmt = $pdo->prepare("
        //     SELECT DISTINCT 
        //         b.description,
        //         SUBSTRING_INDEX(SUBSTRING_INDEX(b.description, 'AT', 1), '/', -1) AS Ampacity,
        //         TRIM(TRAILING 'P' FROM SUBSTRING_INDEX(SUBSTRING_INDEX(b.description, ', ', 2), ', ', -1)) AS Poles,
        //         b.item_no,
        //         b.qty,
        //         b.type,
        //         b.model,
        //         b.brand,
        //         b.section_id AS boc_section,
        //         (SELECT id FROM item_category WHERE category = (SELECT section_name FROM boc_sections WHERE id = b.section_id)) AS category_id,
        //         b.so_number,
        //         b.item_qty,
        //         a.id AS amp_id,
        //         a.ampacity,
        //         a.wire_size,
        //         a.wire_size_multiplier,
        //         a.ground,
        //         i.prod_line,
        //         CASE 
        //             WHEN a.wire_size >= 125 THEN
        //                 CASE 
        //                     WHEN i.prod_line = 'LVSG' OR i.prod_line LIKE '%LVSG%' THEN 
        //                         COALESCE(NULLIF(a.crimping_lugs_commercial_LVSG, ''), a.crimmping_lugs_commercial)
        //                     WHEN i.prod_line IN ('LP', 'DP', 'ECB', 'METER CENTER') OR i.prod_line LIKE '%LP%' OR i.prod_line LIKE '%DP%' OR i.prod_line LIKE '%ECB%' OR i.prod_line LIKE '%METER CENTER%' THEN 
        //                         a.crimmping_lugs_commercial
        //                     ELSE 
        //                         IF(:projType = 1, a.crimmping_lugs_japanese, a.crimmping_lugs_commercial)
        //                 END
        //             ELSE
        //                 IF(:projType = 1, a.crimmping_lugs_japanese, a.crimmping_lugs_commercial)
        //         END AS crimping_lugs,
        //         a.crimping_lugs_commercial_multiplier,
        //         a.crimping_lugs_japanese_multiplier,
        //         a.mechanical_lugs,
        //         a.mechanical_lugs_multiplier,
        //         CASE 
        //             WHEN TRIM(TRAILING 'P' FROM SUBSTRING_INDEX(SUBSTRING_INDEX(b.description, ', ', 2), ', ', -1)) IN ('3', '4') 
        //             THEN m.4p_3p_multiplier
        //             WHEN TRIM(TRAILING 'P' FROM SUBSTRING_INDEX(SUBSTRING_INDEX(b.description, ', ', 2), ', ', -1)) IN ('1', '2') 
        //             THEN m.2p_1p_multiplier
        //             ELSE NULL
        //         END AS pole_multiplier,
        //         m.ground_multiplier AS grounds_multiplier
        //     FROM boc_items b
        //     LEFT JOIN bom_ampacity a ON a.id = (
        //         SELECT ba.id
        //         FROM bom_ampacity ba
        //         WHERE ba.ampacity > 0
        //         ORDER BY ABS(ba.ampacity - CAST(SUBSTRING_INDEX(SUBSTRING_INDEX(b.description, 'AT', 1), '/', -1) AS DECIMAL(10,2)))
        //         LIMIT 1
        //     )
        //     LEFT JOIN item i ON i.item_number = b.item_no
        //     LEFT JOIN bom_lugs_multiplier m ON m.product_line = (
        //         CASE 
        //             WHEN i.prod_line LIKE '%LVSG%' THEN 'LVSG'
        //             WHEN i.prod_line LIKE '%METER CENTER%' THEN 'METER CENTER'
        //             WHEN i.prod_line LIKE '%ECB%' THEN 'ECB'
        //             WHEN i.prod_line LIKE '%DP%' THEN 'DP'
        //             WHEN i.prod_line LIKE '%LP%' THEN 'LP'
        //             ELSE i.prod_line
        //         END
        //     )
        //     WHERE b.so_number = :so_number
        //     AND b.description LIKE '%AT%'
        //     AND b.description LIKE '%P%'
        //     AND b.description REGEXP '^[0-9]'
        // ");

        $stmt = $pdo->prepare("
            SELECT DISTINCT 
                b.description,
                SUBSTRING_INDEX(SUBSTRING_INDEX(b.description, 'AT', 1), '/', -1) AS Ampacity,
                TRIM(TRAILING 'P' FROM SUBSTRING_INDEX(SUBSTRING_INDEX(b.description, ', ', 2), ', ', -1)) AS Poles,
                b.item_no,
                b.qty,
                b.type,
                b.model,
                b.brand,
                b.section_id AS boc_section,
                (SELECT id FROM item_category WHERE category = (SELECT section_name FROM boc_sections WHERE id = b.section_id)) AS category_id,
                b.so_number,
                b.item_qty,
                a.id AS amp_id,
                a.ampacity,
                a.wire_size,
                a.wire_size_multiplier,
                a.ground,
                i.prod_line,
                CASE 
                    WHEN a.wire_size >= 125 THEN
                        CASE 
                            WHEN i.prod_line = 'LVSG' OR i.prod_line LIKE '%LVSG%' THEN 
                                COALESCE(NULLIF(a.crimping_lugs_commercial_LVSG, ''), a.crimmping_lugs_commercial)
                            WHEN i.prod_line IN ('LP', 'DP', 'ECB', 'METER CENTER') OR i.prod_line LIKE '%LP%' OR i.prod_line LIKE '%DP%' OR i.prod_line LIKE '%ECB%' OR i.prod_line LIKE '%METER CENTER%' THEN 
                                COALESCE(NULLIF(a.crimmping_lugs_commercial, ''), a.crimping_lugs_commercial_LVSG)
                            ELSE 
                                IF(:projType = 1, a.crimmping_lugs_japanese, a.crimmping_lugs_commercial)
                        END
                    ELSE
                        IF(:projType = 1, a.crimmping_lugs_japanese, a.crimmping_lugs_commercial)
                END AS crimping_lugs,
                a.crimping_lugs_commercial_multiplier,
                a.crimping_lugs_japanese_multiplier,
                a.mechanical_lugs,
                a.mechanical_lugs_multiplier,
                CASE 
                    WHEN TRIM(TRAILING 'P' FROM SUBSTRING_INDEX(SUBSTRING_INDEX(b.description, ', ', 2), ', ', -1)) IN ('3', '4') 
                    THEN m.4p_3p_multiplier
                    WHEN TRIM(TRAILING 'P' FROM SUBSTRING_INDEX(SUBSTRING_INDEX(b.description, ', ', 2), ', ', -1)) IN ('1', '2') 
                    THEN m.2p_1p_multiplier
                    ELSE NULL
                END AS pole_multiplier,
                m.ground_multiplier AS grounds_multiplier
            FROM boc_items b
            LEFT JOIN bom_ampacity a ON a.id = (
                SELECT ba.id
                FROM bom_ampacity ba
                WHERE ba.ampacity > 0
                ORDER BY ABS(ba.ampacity - CAST(SUBSTRING_INDEX(SUBSTRING_INDEX(b.description, 'AT', 1), '/', -1) AS DECIMAL(10,2)))
                LIMIT 1
            )
            LEFT JOIN item i ON i.item_number = b.item_no AND i.so_number = b.so_number
            LEFT JOIN bom_lugs_multiplier m ON m.product_line = (
                CASE 
                    WHEN i.prod_line LIKE '%LVSG%' THEN 'LVSG'
                    WHEN i.prod_line LIKE '%METER CENTER%' THEN 'METER CENTER'
                    WHEN i.prod_line LIKE '%ECB%' THEN 'ECB'
                    WHEN i.prod_line LIKE '%DP%' THEN 'DP'
                    WHEN i.prod_line LIKE '%LP%' THEN 'LP'
                    ELSE i.prod_line
                END
            )
            WHERE b.so_number = :so_number
            AND b.description LIKE '%AT%'
            AND b.description LIKE '%P%'
            AND b.description REGEXP '^[0-9]'
        ");
        $stmt->execute(['so_number' => $soNumber, 'projType' => $so['project_type']]);
        $lugs = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // $groundLugs = [];
        // foreach ($lugs as $lug) {
        //     if (!empty($lug['ground'])) {  // Add validation
        //         $groundLugs[] = $lug['ground'];
        //     }
        // }

        $groundLugs = [];
        foreach ($lugs as $lug) {
            $groundLugs[] = $lug;  // Store entire lug array
        }

        foreach ($lugs as $lug) {
            $stmt = $pdo->prepare("
                INSERT INTO item_bom_body (
                    qty,
                    comp_partial_qty,
                    ordering_unit,
                    type,
                    model,
                    brand,
                    category_id,
                    description,
                    bom_symbol,
                    ampacity_id,
                    lugs,
                    lugs_type,
                    w_multiplier,
                    temp_id,
                    pole_multiplier,
                    ground_multiplier,
                    ord_code
                )
                VALUES (
                    :bom_item_qty,
                    :comp_partial_qty,
                    :ordering_unit,
                    :type,
                    :model,
                    :brand,
                    :category_id,
                    :description,
                    :bom_symbol,
                    :amp_id,
                    :crimping_lugs,
                    :lugs_type,
                    :w_multiplier,
                    :header_id,
                    :pole_multiplier,
                    :ground_multiplier,
                    :ord_code
                )
            ");
            
            $stmt->execute([
                'header_id' => $lug['item_no'],
                'bom_item_qty' => $lug['item_qty'],
                'ordering_unit' => "pcs",
                'comp_partial_qty' => $lug['qty'],
                'type' => $lug['type'],
                'w_multiplier' => $lug['wire_size_multiplier'],
                'model' => $lug['model'],
                'brand' => $lug['brand'],
                'category_id' => $lug['category_id'],
                'description' => $lug['description'],
                'bom_symbol' => "CL",
                'amp_id' => $lug['amp_id'],
                'crimping_lugs' => $lug['crimping_lugs'],
                'lugs_type' => "CL",
                'pole_multiplier' => $lug['pole_multiplier'],
                'ground_multiplier' => $lug['grounds_multiplier'],
                'ord_code' => ""
            ]);
        }

        foreach ($prod as $prodline) {
            $stmt = $pdo->prepare("UPDATE item_bom_header
                SET prod_line = :prod_line
                WHERE item_number = :item_number
            ");
            $stmt->execute([
                'prod_line' => $prodline['prod_line'],
                'item_number' => $prodline['item_number']
            ]);
        }

        // if (!empty($groundLugs)) {
        //     // Remove duplicates
        //     $groundLugs = array_unique($groundLugs);
            
        //     // Create placeholders for prepared statement
        //     $placeholders = implode(',', array_fill(0, count($groundLugs), '?'));
            
        //     $stmt = $pdo->prepare("
        //         SELECT DISTINCT 
        //             b.description,
        //             SUBSTRING_INDEX(SUBSTRING_INDEX(b.description, 'AT', 1), '/', -1) AS Ampacity,
        //             TRIM(TRAILING 'P' FROM SUBSTRING_INDEX(SUBSTRING_INDEX(b.description, ', ', 2), ', ', -1)) AS Poles,
        //             b.item_no,
        //             b.qty,
        //             b.type,
        //             b.model,
        //             b.brand,
        //             b.section_id AS boc_section,
        //             (SELECT id FROM item_category WHERE category = (SELECT section_name FROM boc_sections WHERE id = b.section_id)) AS category_id,
        //             b.so_number,
        //             b.item_qty,
        //             a.id AS amp_id,
        //             a.ampacity,
        //             a.wire_size,
        //             a.wire_size_multiplier,
        //             a.crimmping_lugs_commercial,
        //             a.crimping_lugs_commercial_LVSG,
        //             a.crimping_lugs_commercial_multiplier,
        //             a.crimmping_lugs_japanese,
        //             a.crimping_lugs_japanese_multiplier,
        //             a.mechanical_lugs,
        //             a.mechanical_lugs_multiplier,
        //             a.ground,
        //             CASE
        //                 WHEN i.prod_line = 'ECB' THEN a.mechanical_lugs
        //                 ELSE IF(? = 1, a.crimmping_lugs_japanese, a.crimmping_lugs_commercial)
        //             END AS crimping_lugs,
        //             CASE 
        //                 WHEN TRIM(TRAILING 'P' FROM SUBSTRING_INDEX(SUBSTRING_INDEX(b.description, ', ', 2), ', ', -1)) IN ('3', '4') 
        //                 THEN m.4p_3p_multiplier
        //                 WHEN TRIM(TRAILING 'P' FROM SUBSTRING_INDEX(SUBSTRING_INDEX(b.description, ', ', 2), ', ', -1)) IN ('1', '2') 
        //                 THEN m.2p_1p_multiplier
        //                 ELSE NULL
        //             END AS pole_multiplier,
        //             m.ground_multiplier AS grounds_multiplier
        //         FROM boc_items b
        //         LEFT JOIN bom_ampacity orig_amp ON orig_amp.ampacity = SUBSTRING_INDEX(SUBSTRING_INDEX(b.description, 'AT', 1), '/', -1)
        //         LEFT JOIN bom_ampacity a ON a.id = (
        //             SELECT ba.id
        //             FROM bom_ampacity ba
        //             WHERE ba.wire_size = CASE 
        //                 WHEN orig_amp.ground = 50 THEN 38
        //                 ELSE orig_amp.ground
        //             END
        //             AND orig_amp.ground IN ($placeholders)
        //             ORDER BY ba.id
        //             LIMIT 1
        //         )
        //         LEFT JOIN item i ON i.item_number = b.item_no
        //         LEFT JOIN bom_lugs_multiplier m ON m.product_line = (
        //             CASE 
        //                 WHEN i.prod_line LIKE '%LVSG%' THEN 'LVSG'
        //                 WHEN i.prod_line LIKE '%METER CENTER%' THEN 'METER CENTER'
        //                 WHEN i.prod_line LIKE '%ECB%' THEN 'ECB'
        //                 WHEN i.prod_line LIKE '%DP%' THEN 'DP'
        //                 WHEN i.prod_line LIKE '%LP%' THEN 'LP'
        //                 ELSE i.prod_line
        //             END
        //         )
        //         WHERE b.so_number = ?
        //         AND b.description LIKE '%AT%'
        //         AND b.description LIKE '%P%'
        //         AND b.description REGEXP '^[0-9]'
        //         AND a.wire_size IS NOT NULL
        //     ");
            
        //     // Merge parameters: projType, ground lugs, then so_number
        //     $params = array_merge(
        //         [$so['project_type']], 
        //         $groundLugs,
        //         [$soNumber]
        //     );
            
        //     $stmt->execute($params);
        //     $ground = $stmt->fetchAll(PDO::FETCH_ASSOC);
        // } else {
        //     $ground = [];
        // }

        // // Create a mapping of wire_size to GL counter
        // $wireSizeMap = [];
        // $ground_counter = 1;

        // foreach ($ground as $groundLug) {
        //     $wireSize = $groundLug['wire_size'];
            
        //     // If this wire_size hasn't been seen before, assign it a new counter
        //     if (!isset($wireSizeMap[$wireSize])) {
        //         $wireSizeMap[$wireSize] = $ground_counter++;
        //     }
            
        //     // Use the mapped counter for this wire_size
        //     $glDescription = "GL-" . $wireSizeMap[$wireSize];
            
        //     $stmt = $pdo->prepare("
        //         INSERT INTO item_bom_body (
        //             qty,
        //             comp_partial_qty,
        //             ordering_unit,
        //             type,
        //             model,
        //             brand,
        //             category_id,
        //             description,
        //             bom_symbol,
        //             ampacity_id,
        //             lugs,
        //             lugs_type,
        //             temp_id,
        //             pole_multiplier,
        //             ground_multiplier,
        //             ord_code
        //         )
        //         VALUES (
        //             :boc_item_qty,
        //             :comp_partial_qty,
        //             :ordering_unit,
        //             :type,
        //             :model,
        //             :brand,
        //             :category_id,
        //             :description,
        //             :bom_symbol,
        //             :amp_id,
        //             :crimping_lugs,
        //             :lugs_type,
        //             :header_id,
        //             :pole_multiplier,
        //             :ground_multiplier,
        //             :ord_code
        //         )
        //     ");
            
        //     $stmt->execute([
        //         'header_id' => $groundLug['item_no'],      
        //         'boc_item_qty' => $groundLug['item_qty'],  
        //         'comp_partial_qty' => $groundLug['qty'],   
        //         'ordering_unit' => "pcs",
        //         'type' => $groundLug['type'],              
        //         'model' => $groundLug['model'],            
        //         'brand' => $groundLug['brand'],  
        //         'category_id' => $groundLug['category_id'],          
        //         'description' => $groundLug['description'] . " | Grounds",
        //         'bom_symbol' => strpos($groundLug['crimping_lugs'], 'A-') === 0 ? 'ML' : 'CL',
        //         'amp_id' => $groundLug['amp_id'],          
        //         'crimping_lugs' => $groundLug['crimping_lugs'], 
        //         'lugs_type' => "GL",
        //         'pole_multiplier' => $groundLug['pole_multiplier'],
        //         'ground_multiplier' => $groundLug['grounds_multiplier'],
        //         'ord_code' => ""
        //     ]);
        // }

        // foreach ($groundLugs as $groundLug) {
        //     // Always process all lugs, regardless of whether they have ground value or not
        //     $groundAmpacity = null;
            
        //     if (!empty($groundLug['ground'])) {
        //         $stmt = $pdo->prepare("
        //             SELECT 
        //                 a.id AS amp_id,
        //                 a.ampacity,
        //                 a.wire_size,
        //                 a.wire_size_multiplier,
        //                 a.crimmping_lugs_commercial,
        //                 a.crimping_lugs_commercial_LVSG,
        //                 a.crimping_lugs_commercial_multiplier,
        //                 a.crimmping_lugs_japanese,
        //                 a.crimping_lugs_japanese_multiplier,
        //                 a.mechanical_lugs,
        //                 a.mechanical_lugs_multiplier,
        //                 a.ground
        //             FROM bom_ampacity a
        //             WHERE a.ampacity > 0
        //             ORDER BY 
        //                 CASE 
        //                     WHEN :ground_value = 50 AND a.wire_size = 38 THEN 0
        //                     ELSE ABS(a.wire_size - :ground_value)
        //                 END,
        //                 a.id
        //             LIMIT 1
        //         ");
                
        //         $stmt->execute(['ground_value' => $groundLug['ground']]);
        //         $groundAmpacity = $stmt->fetch(PDO::FETCH_ASSOC);
        //     }
            
        //     // Determine which crimping lug to use based on prod_line and project type
        //     $groundCrimpingLug = '';
        //     $groundAmpId = null;
            
        //     if ($groundAmpacity) {
        //         $groundAmpId = $groundAmpacity['amp_id'];
                
        //         if ($groundAmpacity['wire_size'] >= 125) {
        //             if ($groundLug['prod_line'] == 'LVSG' || strpos($groundLug['prod_line'], 'LVSG') !== false) {
        //                 $groundCrimpingLug = !empty($groundAmpacity['crimping_lugs_commercial_LVSG']) 
        //                     ? $groundAmpacity['crimping_lugs_commercial_LVSG'] 
        //                     : $groundAmpacity['crimmping_lugs_commercial'];
        //             } elseif (in_array($groundLug['prod_line'], ['LP', 'DP', 'ECB', 'METER CENTER']) || 
        //                       strpos($groundLug['prod_line'], 'LP') !== false ||
        //                       strpos($groundLug['prod_line'], 'DP') !== false ||
        //                       strpos($groundLug['prod_line'], 'ECB') !== false ||
        //                       strpos($groundLug['prod_line'], 'METER CENTER') !== false) {
        //                 $groundCrimpingLug = $groundAmpacity['crimmping_lugs_commercial'];
        //             } else {
        //                 $groundCrimpingLug = ($so['project_type'] == 1) 
        //                     ? $groundAmpacity['crimmping_lugs_japanese'] 
        //                     : $groundAmpacity['crimmping_lugs_commercial'];
        //             }
        //         } else {
        //             $groundCrimpingLug = ($so['project_type'] == 1) 
        //                 ? $groundAmpacity['crimmping_lugs_japanese'] 
        //                 : $groundAmpacity['crimmping_lugs_commercial'];
        //         }
        //     }
            
        //     // Insert ground lug into item_bom_body - ALWAYS insert, even if no match found
        //     $stmt = $pdo->prepare("
        //         INSERT INTO item_bom_body (
        //             qty,
        //             comp_partial_qty,
        //             ordering_unit,
        //             type,
        //             model,
        //             brand,
        //             category_id,
        //             description,
        //             bom_symbol,
        //             ampacity_id,
        //             lugs,
        //             lugs_type,
        //             temp_id,
        //             pole_multiplier,
        //             ground_multiplier,
        //             ord_code
        //         )
        //         VALUES (
        //             :boc_item_qty,
        //             :comp_partial_qty,
        //             :ordering_unit,
        //             :type,
        //             :model,
        //             :brand,
        //             :category_id,
        //             :description,
        //             :bom_symbol,
        //             :amp_id,
        //             :crimping_lugs,
        //             :lugs_type,
        //             :header_id,
        //             :pole_multiplier,
        //             :ground_multiplier,
        //             :ord_code
        //         )
        //     ");
            
        //     $stmt->execute([
        //         'header_id' => $groundLug['item_no'],
        //         'boc_item_qty' => $groundLug['item_qty'],
        //         'ordering_unit' => "pcs",
        //         'comp_partial_qty' => $groundLug['qty'],
        //         'type' => $groundLug['type'],
        //         'model' => $groundLug['model'],
        //         'brand' => $groundLug['brand'],
        //         'category_id' => $groundLug['category_id'],
        //         'description' => $groundLug['description'],
        //         // 'description' => $groundLug['description'] . " | Grounds",
        //         'bom_symbol' => "CL",
        //         'amp_id' => $groundAmpId,
        //         'crimping_lugs' => $groundCrimpingLug,
        //         'lugs_type' => "GL",
        //         'pole_multiplier' => $groundLug['pole_multiplier'],
        //         'ground_multiplier' => $groundLug['grounds_multiplier'],
        //         'ord_code' => ""
        //     ]);
        // }

        foreach ($groundLugs as $groundLug) {
            // Always process all lugs, regardless of whether they have ground value or not
            $groundAmpacity = null;
            
            if (!empty($groundLug['ground'])) {
                $stmt = $pdo->prepare("
                    SELECT 
                        a.id AS amp_id,
                        a.ampacity,
                        a.wire_size,
                        a.wire_size_multiplier,
                        a.crimmping_lugs_commercial,
                        a.crimping_lugs_commercial_LVSG,
                        a.crimping_lugs_commercial_multiplier,
                        a.crimmping_lugs_japanese,
                        a.crimping_lugs_japanese_multiplier,
                        a.mechanical_lugs,
                        a.mechanical_lugs_multiplier,
                        a.ground
                    FROM bom_ampacity a
                    WHERE a.ampacity > 0
                    ORDER BY 
                        CASE 
                            WHEN :ground_value = 50 AND a.wire_size = 38 THEN 0
                            ELSE ABS(a.wire_size - :ground_value)
                        END,
                        a.id
                    LIMIT 1
                ");
                
                $stmt->execute(['ground_value' => $groundLug['ground']]);
                $groundAmpacity = $stmt->fetch(PDO::FETCH_ASSOC);
            }
            
            // Determine which crimping lug to use based on prod_line and project type
            $groundCrimpingLug = '';
            $groundAmpId = null;
            
            if ($groundAmpacity) {
                $groundAmpId = $groundAmpacity['amp_id'];
                
                // Check if prod_line is ECB first
                if ($groundLug['prod_line'] == 'ECB' || strpos($groundLug['prod_line'], 'ECB') !== false) {
                    // For ECB, use mechanical_lugs
                    $groundCrimpingLug = $groundAmpacity['mechanical_lugs'];
                } elseif ($groundAmpacity['wire_size'] >= 125) {
                    if ($groundLug['prod_line'] == 'LVSG' || strpos($groundLug['prod_line'], 'LVSG') !== false) {
                        $groundCrimpingLug = !empty($groundAmpacity['crimping_lugs_commercial_LVSG']) 
                            ? $groundAmpacity['crimping_lugs_commercial_LVSG'] 
                            : $groundAmpacity['crimmping_lugs_commercial'];
                    } elseif (in_array($groundLug['prod_line'], ['LP', 'DP', 'METER CENTER']) || 
                            strpos($groundLug['prod_line'], 'LP') !== false ||
                            strpos($groundLug['prod_line'], 'DP') !== false ||
                            strpos($groundLug['prod_line'], 'METER CENTER') !== false) {
                        $groundCrimpingLug = $groundAmpacity['crimmping_lugs_commercial'];
                    } else {
                        $groundCrimpingLug = ($so['project_type'] == 1) 
                            ? $groundAmpacity['crimmping_lugs_japanese'] 
                            : $groundAmpacity['crimmping_lugs_commercial'];
                    }
                } else {
                    $groundCrimpingLug = ($so['project_type'] == 1) 
                        ? $groundAmpacity['crimmping_lugs_japanese'] 
                        : $groundAmpacity['crimmping_lugs_commercial'];
                }
            }
            
            // Insert ground lug into item_bom_body - ALWAYS insert, even if no match found
            $stmt = $pdo->prepare("
                INSERT INTO item_bom_body (
                    qty,
                    comp_partial_qty,
                    ordering_unit,
                    type,
                    model,
                    brand,
                    category_id,
                    description,
                    bom_symbol,
                    ampacity_id,
                    lugs,
                    lugs_type,
                    w_multiplier,
                    temp_id,
                    pole_multiplier,
                    ground_multiplier,
                    ord_code
                )
                VALUES (
                    :boc_item_qty,
                    :comp_partial_qty,
                    :ordering_unit,
                    :type,
                    :model,
                    :brand,
                    :category_id,
                    :description,
                    :bom_symbol,
                    :amp_id,
                    :crimping_lugs,
                    :lugs_type,
                    :w_multiplier,
                    :header_id,
                    :pole_multiplier,
                    :ground_multiplier,
                    :ord_code
                )
            ");
            
            $stmt->execute([
                'header_id' => $groundLug['item_no'],
                'boc_item_qty' => $groundLug['item_qty'],
                'ordering_unit' => "pcs",
                'comp_partial_qty' => $groundLug['qty'],
                'type' => $groundLug['type'],
                'model' => $groundLug['model'],
                'brand' => $groundLug['brand'],
                'category_id' => $groundLug['category_id'],
                'description' => $groundLug['description'],
                // 'description' => $groundLug['description'] . " | Grounds",
                'bom_symbol' => (strpos($groundCrimpingLug, 'A-') === 0) ? 'ML' : 'CL',
                'amp_id' => $groundAmpId,
                'crimping_lugs' => $groundCrimpingLug,
                'lugs_type' => "GL",
                'w_multiplier' => $groundLug['wire_size_multiplier'],
                'pole_multiplier' => $groundLug['pole_multiplier'],
                'ground_multiplier' => $groundLug['grounds_multiplier'],
                'ord_code' => ""
            ]);
        }

        // END OF JOWEE UPDATE FOR LUGS

        // Update is_bocUpload to 'yes' for the SO Number
        if (($bocResult || $bomResult) && !empty($itemsToProcess)) {
            $soNumber = $itemsToProcess[0]['so_number'];
            $updateStmt = $pdo->prepare("UPDATE item SET is_bocUpload = 'yes' WHERE so_number = :so_number");
            $updateStmt->execute([':so_number' => $soNumber]);
        }

        // Send JSON response
        header('Content-Type: application/json');
        echo json_encode([
            'success' => ($bocResult && $bomResult),
            'message' => ($bocResult && $bomResult) ? 'Items processed successfully' : 'Error processing items',
            'processed_boc_count' => count($bocItems),
            'processed_bom_count' => count($bomItems) + count($lugs) + count($groundLugs),
            'total_processed' => count($itemsToProcess),
            'processed_lugs_count' => count($lugs),
            'processed_gl_count' => count($groundLugs),
            'total_ground_lugs' => $groundLugs,
            'total_lugs' => $lugs
            // 'total_lugs_count' => $hihi
        ]);
        exit;
    } catch (Exception $e) {
        // Send error response
        header('Content-Type: application/json');
        echo json_encode([
            'success' => false,
            'message' => 'Error: ' . $e->getMessage()
        ]);
        exit;
    }
}

if (isset($_POST['action']) && $_POST['action'] === 'process_boc_items') {
    try {
        // Decode the matched items
        $matchedItems = json_decode($_POST['matched_items'], true);

        // Validate input
        if (empty($matchedItems)) {
            throw new Exception("No items to process");
        }

        $soNumber = $matchedItems[0]['soNumber'];

        // Prepare to collect all items to process
        $itemsToProcess = [];

        // Loop through matched items
        foreach ($matchedItems as $matchedItem) {
            // Fetch ALL matching items from boc_items based on SO number, item_no, and qty
            $stmt = $pdo->prepare("SELECT 
                b.so_number,
                b.item_no,
                b.qty, 
                b.unit_of_pcs, 
                b.panel_name, 
                b.panel_name_desc, 
                s.section_name as section,
                (SELECT id FROM item_category WHERE category = s.section_name) AS category_id,
                b.type, 
                b.model, 
                b.description, 
                b.brand, 
                b.item_qty, 
                b.remarks,
                b.file_name,
                b.file_location
            FROM boc_items b
            LEFT JOIN boc_sections s ON b.section_id = s.id
            WHERE 
                b.so_number = :so_number 
                AND b.item_no = :item_no 
                AND b.qty = :qty");
            
            $stmt->execute([
                ':so_number' => $matchedItem['soNumber'],
                ':item_no' => $matchedItem['itemNo'],
                ':qty' => $matchedItem['qty']
            ]);
            
            // Fetch all matching rows
            $matchingItems = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            // Validate that matching items exist
            if (empty($matchingItems)) {
                throw new Exception("No matching items found for SO Number: {$matchedItem['soNumber']}, Item No: {$matchedItem['itemNo']}, Qty: {$matchedItem['qty']}");
            }
            
            // Merge with existing items to process
            $itemsToProcess = array_merge($itemsToProcess, $matchingItems);
        }

        // process and insert brands
        $brandResult = processBrands($pdo, $itemsToProcess);
        if (!$brandResult) {
            throw new Exception("Failed to process brands");
        }

        // process and insert types
        $typeResult = processTypes($pdo, $itemsToProcess);
        if (!$typeResult) {
            throw new Exception("Failed to process types");
        }

        // process and insert models
        $modelResult = processModels($pdo, $itemsToProcess);
        if (!$modelResult) {
            throw new Exception("Failed to process models");
        }

        // process and insert descriptions
        $descriptionResult = processDescriptions($pdo, $itemsToProcess);
        if (!$descriptionResult) {
            throw new Exception("Failed to process descriptions");
        }

        // Split items into BOC and BOM based on exclusion criteria
        $bocItems = [];
        $bomItems = [];

        // Get excluded types and brands from the database
        $excludedTypesStmt = $pdo->prepare("SELECT exclude_type FROM boc_exclude_type");
        $excludedTypesStmt->execute();
        $excludedTypes = $excludedTypesStmt->fetchAll(PDO::FETCH_COLUMN);

        $excludedBrandsStmt = $pdo->prepare("SELECT exclude_brand FROM boc_exclude_brand");
        $excludedBrandsStmt->execute();
        $excludedBrands = $excludedBrandsStmt->fetchAll(PDO::FETCH_COLUMN);

        // Sort items into BOC and BOM categories
        foreach ($itemsToProcess as $item) {
            $isExcluded = false;
            
            // Check if the item's type is in the excluded types list
            if (in_array($item['type'], $excludedTypes)) {
                $isExcluded = true;
            }
            
            // Check if the item's brand is in the excluded brands list
            if (in_array($item['brand'], $excludedBrands)) {
                $isExcluded = true;
            }
            
            // Add to appropriate array based on exclusion
            if ($isExcluded) {
                $bomItems[] = $item;
            } else {
                $bocItems[] = $item;
            }
        }

        // Process BOC items if any
        $bocResult = true;
        if (!empty($bocItems)) {
            $bocResult = processItemsForBOC($pdo, $bocItems, $userId);
        }

        // Process BOM items if any
        $bomResult = true;
        if (!empty($bomItems)) {
            $bomResult = processItemsForBOM($pdo, $bomItems, $userId);
        }

        // JOWEE UPDATE FOR LUGS (10-15-2025)
        $stmt = $pdo->prepare("SELECT project_type FROM so_number WHERE so_number = :so_number");
        $stmt->execute([':so_number' => $soNumber]);
        $so = $stmt->fetch(PDO::FETCH_ASSOC);

        $stmt = $pdo->prepare("SELECT item_number, prod_line FROM item WHERE so_number = :so_number");
        $stmt->execute([':so_number' => $soNumber]);
        $prod = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Fetch lugs from boc_items table
        // $stmt = $pdo->prepare("
        //     SELECT DISTINCT 
        //         b.description,
        //         SUBSTRING_INDEX(SUBSTRING_INDEX(b.description, 'AT', 1), '/', -1) AS Ampacity,
        //         TRIM(TRAILING 'P' FROM SUBSTRING_INDEX(SUBSTRING_INDEX(b.description, ', ', 2), ', ', -1)) AS Poles,
        //         b.item_no,
        //         b.qty,
        //         b.type,
        //         b.model,
        //         b.brand,
        //         b.section_id AS boc_section,
        //         (SELECT id FROM item_category WHERE category = (SELECT section_name FROM boc_sections WHERE id = b.section_id)) AS category_id,
        //         b.so_number,
        //         b.item_qty,
        //         a.id AS amp_id,
        //         a.ampacity,
        //         a.wire_size,
        //         a.wire_size_multiplier,
        //         a.ground,
        //         i.prod_line,
        //         CASE 
        //             WHEN a.wire_size >= 125 THEN
        //                 CASE 
        //                     WHEN i.prod_line = 'LVSG' OR i.prod_line LIKE '%LVSG%' THEN 
        //                         COALESCE(NULLIF(a.crimping_lugs_commercial_LVSG, ''), a.crimmping_lugs_commercial)
        //                     WHEN i.prod_line IN ('LP', 'DP', 'ECB', 'METER CENTER') OR i.prod_line LIKE '%LP%' OR i.prod_line LIKE '%DP%' OR i.prod_line LIKE '%ECB%' OR i.prod_line LIKE '%METER CENTER%' THEN 
        //                         a.crimmping_lugs_commercial
        //                     ELSE 
        //                         IF(:projType = 1, a.crimmping_lugs_japanese, a.crimmping_lugs_commercial)
        //                 END
        //             ELSE
        //                 IF(:projType = 1, a.crimmping_lugs_japanese, a.crimmping_lugs_commercial)
        //         END AS crimping_lugs,
        //         a.crimping_lugs_commercial_multiplier,
        //         a.crimping_lugs_japanese_multiplier,
        //         a.mechanical_lugs,
        //         a.mechanical_lugs_multiplier,
        //         CASE 
        //             WHEN TRIM(TRAILING 'P' FROM SUBSTRING_INDEX(SUBSTRING_INDEX(b.description, ', ', 2), ', ', -1)) IN ('3', '4') 
        //             THEN m.4p_3p_multiplier
        //             WHEN TRIM(TRAILING 'P' FROM SUBSTRING_INDEX(SUBSTRING_INDEX(b.description, ', ', 2), ', ', -1)) IN ('1', '2') 
        //             THEN m.2p_1p_multiplier
        //             ELSE NULL
        //         END AS pole_multiplier,
        //         m.ground_multiplier AS grounds_multiplier
        //     FROM boc_items b
        //     LEFT JOIN bom_ampacity a ON a.id = (
        //         SELECT ba.id
        //         FROM bom_ampacity ba
        //         WHERE ba.ampacity > 0
        //         ORDER BY ABS(ba.ampacity - CAST(SUBSTRING_INDEX(SUBSTRING_INDEX(b.description, 'AT', 1), '/', -1) AS DECIMAL(10,2)))
        //         LIMIT 1
        //     )
        //     LEFT JOIN item i ON i.item_number = b.item_no
        //     LEFT JOIN bom_lugs_multiplier m ON m.product_line = (
        //         CASE 
        //             WHEN i.prod_line LIKE '%LVSG%' THEN 'LVSG'
        //             WHEN i.prod_line LIKE '%METER CENTER%' THEN 'METER CENTER'
        //             WHEN i.prod_line LIKE '%ECB%' THEN 'ECB'
        //             WHEN i.prod_line LIKE '%DP%' THEN 'DP'
        //             WHEN i.prod_line LIKE '%LP%' THEN 'LP'
        //             ELSE i.prod_line
        //         END
        //     )
        //     WHERE b.so_number = :so_number
        //     AND b.description LIKE '%AT%'
        //     AND b.description LIKE '%P%'
        //     AND b.description REGEXP '^[0-9]'
        // ");

        $stmt = $pdo->prepare("
            SELECT DISTINCT 
                b.description,
                SUBSTRING_INDEX(SUBSTRING_INDEX(b.description, 'AT', 1), '/', -1) AS Ampacity,
                TRIM(TRAILING 'P' FROM SUBSTRING_INDEX(SUBSTRING_INDEX(b.description, ', ', 2), ', ', -1)) AS Poles,
                b.item_no,
                b.qty,
                b.type,
                b.model,
                b.brand,
                b.section_id AS boc_section,
                (SELECT id FROM item_category WHERE category = (SELECT section_name FROM boc_sections WHERE id = b.section_id)) AS category_id,
                b.so_number,
                b.item_qty,
                a.id AS amp_id,
                a.ampacity,
                a.wire_size,
                a.wire_size_multiplier,
                a.ground,
                i.prod_line,
                CASE 
                    WHEN a.wire_size >= 125 THEN
                        CASE 
                            WHEN i.prod_line = 'LVSG' OR i.prod_line LIKE '%LVSG%' THEN 
                                COALESCE(NULLIF(a.crimping_lugs_commercial_LVSG, ''), a.crimmping_lugs_commercial)
                            WHEN i.prod_line IN ('LP', 'DP', 'ECB', 'METER CENTER') OR i.prod_line LIKE '%LP%' OR i.prod_line LIKE '%DP%' OR i.prod_line LIKE '%ECB%' OR i.prod_line LIKE '%METER CENTER%' THEN 
                                COALESCE(NULLIF(a.crimmping_lugs_commercial, ''), a.crimping_lugs_commercial_LVSG)
                            ELSE 
                                IF(:projType = 1, a.crimmping_lugs_japanese, a.crimmping_lugs_commercial)
                        END
                    ELSE
                        IF(:projType = 1, a.crimmping_lugs_japanese, a.crimmping_lugs_commercial)
                END AS crimping_lugs,
                a.crimping_lugs_commercial_multiplier,
                a.crimping_lugs_japanese_multiplier,
                a.mechanical_lugs,
                a.mechanical_lugs_multiplier,
                CASE 
                    WHEN TRIM(TRAILING 'P' FROM SUBSTRING_INDEX(SUBSTRING_INDEX(b.description, ', ', 2), ', ', -1)) IN ('3', '4') 
                    THEN m.4p_3p_multiplier
                    WHEN TRIM(TRAILING 'P' FROM SUBSTRING_INDEX(SUBSTRING_INDEX(b.description, ', ', 2), ', ', -1)) IN ('1', '2') 
                    THEN m.2p_1p_multiplier
                    ELSE NULL
                END AS pole_multiplier,
                m.ground_multiplier AS grounds_multiplier
            FROM boc_items b
            LEFT JOIN bom_ampacity a ON a.id = (
                SELECT ba.id
                FROM bom_ampacity ba
                WHERE ba.ampacity > 0
                ORDER BY ABS(ba.ampacity - CAST(SUBSTRING_INDEX(SUBSTRING_INDEX(b.description, 'AT', 1), '/', -1) AS DECIMAL(10,2)))
                LIMIT 1
            )
            LEFT JOIN item i ON i.item_number = b.item_no AND i.so_number = b.so_number
            LEFT JOIN bom_lugs_multiplier m ON m.product_line = (
                CASE 
                    WHEN i.prod_line LIKE '%LVSG%' THEN 'LVSG'
                    WHEN i.prod_line LIKE '%METER CENTER%' THEN 'METER CENTER'
                    WHEN i.prod_line LIKE '%ECB%' THEN 'ECB'
                    WHEN i.prod_line LIKE '%DP%' THEN 'DP'
                    WHEN i.prod_line LIKE '%LP%' THEN 'LP'
                    ELSE i.prod_line
                END
            )
            WHERE b.so_number = :so_number
            AND b.description LIKE '%AT%'
            AND b.description LIKE '%P%'
            AND b.description REGEXP '^[0-9]'
        ");
        $stmt->execute(['so_number' => $soNumber, 'projType' => $so['project_type']]);
        $lugs = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // $groundLugs = [];
        // foreach ($lugs as $lug) {
        //     if (!empty($lug['ground'])) {  // Add validation
        //         $groundLugs[] = $lug['ground'];
        //     }
        // }

        $groundLugs = [];
        foreach ($lugs as $lug) {
            $groundLugs[] = $lug;  // Store entire lug array
        }

        foreach ($lugs as $lug) {
            $stmt = $pdo->prepare("
                INSERT INTO item_bom_body (
                    qty,
                    comp_partial_qty,
                    ordering_unit,
                    type,
                    model,
                    brand,
                    category_id,
                    description,
                    bom_symbol,
                    ampacity_id,
                    lugs,
                    lugs_type,
                    w_multiplier,
                    temp_id,
                    pole_multiplier,
                    ground_multiplier,
                    ord_code
                )
                VALUES (
                    :bom_item_qty,
                    :comp_partial_qty,
                    :ordering_unit,
                    :type,
                    :model,
                    :brand,
                    :category_id,
                    :description,
                    :bom_symbol,
                    :amp_id,
                    :crimping_lugs,
                    :lugs_type,
                    :w_multiplier,
                    :header_id,
                    :pole_multiplier,
                    :ground_multiplier,
                    :ord_code
                )
            ");
            
            $stmt->execute([
                'header_id' => $lug['item_no'],
                'bom_item_qty' => $lug['item_qty'],
                'ordering_unit' => "pcs",
                'comp_partial_qty' => $lug['qty'],
                'type' => $lug['type'],
                'w_multiplier' => $lug['wire_size_multiplier'],
                'model' => $lug['model'],
                'brand' => $lug['brand'],
                'category_id' => $lug['category_id'],
                'description' => $lug['description'],
                'bom_symbol' => "CL",
                'amp_id' => $lug['amp_id'],
                'crimping_lugs' => $lug['crimping_lugs'],
                'lugs_type' => "CL",
                'pole_multiplier' => $lug['pole_multiplier'],
                'ground_multiplier' => $lug['grounds_multiplier'],
                'ord_code' => ""
            ]);
        }

        foreach ($prod as $prodline) {
            $stmt = $pdo->prepare("UPDATE item_bom_header
                SET prod_line = :prod_line
                WHERE item_number = :item_number
            ");
            $stmt->execute([
                'prod_line' => $prodline['prod_line'],
                'item_number' => $prodline['item_number']
            ]);
        }

        // if (!empty($groundLugs)) {
        //     // Remove duplicates
        //     $groundLugs = array_unique($groundLugs);
            
        //     // Create placeholders for prepared statement
        //     $placeholders = implode(',', array_fill(0, count($groundLugs), '?'));
            
        //     $stmt = $pdo->prepare("
        //         SELECT DISTINCT 
        //             b.description,
        //             SUBSTRING_INDEX(SUBSTRING_INDEX(b.description, 'AT', 1), '/', -1) AS Ampacity,
        //             TRIM(TRAILING 'P' FROM SUBSTRING_INDEX(SUBSTRING_INDEX(b.description, ', ', 2), ', ', -1)) AS Poles,
        //             b.item_no,
        //             b.qty,
        //             b.type,
        //             b.model,
        //             b.brand,
        //             b.section_id AS boc_section,
        //             (SELECT id FROM item_category WHERE category = (SELECT section_name FROM boc_sections WHERE id = b.section_id)) AS category_id,
        //             b.so_number,
        //             b.item_qty,
        //             a.id AS amp_id,
        //             a.ampacity,
        //             a.wire_size,
        //             a.wire_size_multiplier,
        //             a.crimmping_lugs_commercial,
        //             a.crimping_lugs_commercial_LVSG,
        //             a.crimping_lugs_commercial_multiplier,
        //             a.crimmping_lugs_japanese,
        //             a.crimping_lugs_japanese_multiplier,
        //             a.mechanical_lugs,
        //             a.mechanical_lugs_multiplier,
        //             a.ground,
        //             CASE
        //                 WHEN i.prod_line = 'ECB' THEN a.mechanical_lugs
        //                 ELSE IF(? = 1, a.crimmping_lugs_japanese, a.crimmping_lugs_commercial)
        //             END AS crimping_lugs,
        //             CASE 
        //                 WHEN TRIM(TRAILING 'P' FROM SUBSTRING_INDEX(SUBSTRING_INDEX(b.description, ', ', 2), ', ', -1)) IN ('3', '4') 
        //                 THEN m.4p_3p_multiplier
        //                 WHEN TRIM(TRAILING 'P' FROM SUBSTRING_INDEX(SUBSTRING_INDEX(b.description, ', ', 2), ', ', -1)) IN ('1', '2') 
        //                 THEN m.2p_1p_multiplier
        //                 ELSE NULL
        //             END AS pole_multiplier,
        //             m.ground_multiplier AS grounds_multiplier
        //         FROM boc_items b
        //         LEFT JOIN bom_ampacity orig_amp ON orig_amp.ampacity = SUBSTRING_INDEX(SUBSTRING_INDEX(b.description, 'AT', 1), '/', -1)
        //         LEFT JOIN bom_ampacity a ON a.id = (
        //             SELECT ba.id
        //             FROM bom_ampacity ba
        //             WHERE ba.wire_size = CASE 
        //                 WHEN orig_amp.ground = 50 THEN 38
        //                 ELSE orig_amp.ground
        //             END
        //             AND orig_amp.ground IN ($placeholders)
        //             ORDER BY ba.id
        //             LIMIT 1
        //         )
        //         LEFT JOIN item i ON i.item_number = b.item_no
        //         LEFT JOIN bom_lugs_multiplier m ON m.product_line = (
        //             CASE 
        //                 WHEN i.prod_line LIKE '%LVSG%' THEN 'LVSG'
        //                 WHEN i.prod_line LIKE '%METER CENTER%' THEN 'METER CENTER'
        //                 WHEN i.prod_line LIKE '%ECB%' THEN 'ECB'
        //                 WHEN i.prod_line LIKE '%DP%' THEN 'DP'
        //                 WHEN i.prod_line LIKE '%LP%' THEN 'LP'
        //                 ELSE i.prod_line
        //             END
        //         )
        //         WHERE b.so_number = ?
        //         AND b.description LIKE '%AT%'
        //         AND b.description LIKE '%P%'
        //         AND b.description REGEXP '^[0-9]'
        //         AND a.wire_size IS NOT NULL
        //     ");
            
        //     // Merge parameters: projType, ground lugs, then so_number
        //     $params = array_merge(
        //         [$so['project_type']], 
        //         $groundLugs,
        //         [$soNumber]
        //     );
            
        //     $stmt->execute($params);
        //     $ground = $stmt->fetchAll(PDO::FETCH_ASSOC);
        // } else {
        //     $ground = [];
        // }

        // // Create a mapping of wire_size to GL counter
        // $wireSizeMap = [];
        // $ground_counter = 1;

        // foreach ($ground as $groundLug) {
        //     $wireSize = $groundLug['wire_size'];
            
        //     // If this wire_size hasn't been seen before, assign it a new counter
        //     if (!isset($wireSizeMap[$wireSize])) {
        //         $wireSizeMap[$wireSize] = $ground_counter++;
        //     }
            
        //     // Use the mapped counter for this wire_size
        //     $glDescription = "GL-" . $wireSizeMap[$wireSize];
            
        //     $stmt = $pdo->prepare("
        //         INSERT INTO item_bom_body (
        //             qty,
        //             comp_partial_qty,
        //             ordering_unit,
        //             type,
        //             model,
        //             brand,
        //             category_id,
        //             description,
        //             bom_symbol,
        //             ampacity_id,
        //             lugs,
        //             lugs_type,
        //             temp_id,
        //             pole_multiplier,
        //             ground_multiplier,
        //             ord_code
        //         )
        //         VALUES (
        //             :boc_item_qty,
        //             :comp_partial_qty,
        //             :ordering_unit,
        //             :type,
        //             :model,
        //             :brand,
        //             :category_id,
        //             :description,
        //             :bom_symbol,
        //             :amp_id,
        //             :crimping_lugs,
        //             :lugs_type,
        //             :header_id,
        //             :pole_multiplier,
        //             :ground_multiplier,
        //             :ord_code
        //         )
        //     ");
            
        //     $stmt->execute([
        //         'header_id' => $groundLug['item_no'],      
        //         'boc_item_qty' => $groundLug['item_qty'],  
        //         'comp_partial_qty' => $groundLug['qty'],   
        //         'ordering_unit' => "pcs",
        //         'type' => $groundLug['type'],              
        //         'model' => $groundLug['model'],            
        //         'brand' => $groundLug['brand'],  
        //         'category_id' => $groundLug['category_id'],          
        //         'description' => $groundLug['description'] . " | Grounds",
        //         'bom_symbol' => strpos($groundLug['crimping_lugs'], 'A-') === 0 ? 'ML' : 'CL',
        //         'amp_id' => $groundLug['amp_id'],          
        //         'crimping_lugs' => $groundLug['crimping_lugs'], 
        //         'lugs_type' => "GL",
        //         'pole_multiplier' => $groundLug['pole_multiplier'],
        //         'ground_multiplier' => $groundLug['grounds_multiplier'],
        //         'ord_code' => ""
        //     ]);
        // }

        // foreach ($groundLugs as $groundLug) {
        //     // Always process all lugs, regardless of whether they have ground value or not
        //     $groundAmpacity = null;
            
        //     if (!empty($groundLug['ground'])) {
        //         $stmt = $pdo->prepare("
        //             SELECT 
        //                 a.id AS amp_id,
        //                 a.ampacity,
        //                 a.wire_size,
        //                 a.wire_size_multiplier,
        //                 a.crimmping_lugs_commercial,
        //                 a.crimping_lugs_commercial_LVSG,
        //                 a.crimping_lugs_commercial_multiplier,
        //                 a.crimmping_lugs_japanese,
        //                 a.crimping_lugs_japanese_multiplier,
        //                 a.mechanical_lugs,
        //                 a.mechanical_lugs_multiplier,
        //                 a.ground
        //             FROM bom_ampacity a
        //             WHERE a.ampacity > 0
        //             ORDER BY 
        //                 CASE 
        //                     WHEN :ground_value = 50 AND a.wire_size = 38 THEN 0
        //                     ELSE ABS(a.wire_size - :ground_value)
        //                 END,
        //                 a.id
        //             LIMIT 1
        //         ");
                
        //         $stmt->execute(['ground_value' => $groundLug['ground']]);
        //         $groundAmpacity = $stmt->fetch(PDO::FETCH_ASSOC);
        //     }
            
        //     // Determine which crimping lug to use based on prod_line and project type
        //     $groundCrimpingLug = '';
        //     $groundAmpId = null;
            
        //     if ($groundAmpacity) {
        //         $groundAmpId = $groundAmpacity['amp_id'];
                
        //         if ($groundAmpacity['wire_size'] >= 125) {
        //             if ($groundLug['prod_line'] == 'LVSG' || strpos($groundLug['prod_line'], 'LVSG') !== false) {
        //                 $groundCrimpingLug = !empty($groundAmpacity['crimping_lugs_commercial_LVSG']) 
        //                     ? $groundAmpacity['crimping_lugs_commercial_LVSG'] 
        //                     : $groundAmpacity['crimmping_lugs_commercial'];
        //             } elseif (in_array($groundLug['prod_line'], ['LP', 'DP', 'ECB', 'METER CENTER']) || 
        //                       strpos($groundLug['prod_line'], 'LP') !== false ||
        //                       strpos($groundLug['prod_line'], 'DP') !== false ||
        //                       strpos($groundLug['prod_line'], 'ECB') !== false ||
        //                       strpos($groundLug['prod_line'], 'METER CENTER') !== false) {
        //                 $groundCrimpingLug = $groundAmpacity['crimmping_lugs_commercial'];
        //             } else {
        //                 $groundCrimpingLug = ($so['project_type'] == 1) 
        //                     ? $groundAmpacity['crimmping_lugs_japanese'] 
        //                     : $groundAmpacity['crimmping_lugs_commercial'];
        //             }
        //         } else {
        //             $groundCrimpingLug = ($so['project_type'] == 1) 
        //                 ? $groundAmpacity['crimmping_lugs_japanese'] 
        //                 : $groundAmpacity['crimmping_lugs_commercial'];
        //         }
        //     }
            
        //     // Insert ground lug into item_bom_body - ALWAYS insert, even if no match found
        //     $stmt = $pdo->prepare("
        //         INSERT INTO item_bom_body (
        //             qty,
        //             comp_partial_qty,
        //             ordering_unit,
        //             type,
        //             model,
        //             brand,
        //             category_id,
        //             description,
        //             bom_symbol,
        //             ampacity_id,
        //             lugs,
        //             lugs_type,
        //             temp_id,
        //             pole_multiplier,
        //             ground_multiplier,
        //             ord_code
        //         )
        //         VALUES (
        //             :boc_item_qty,
        //             :comp_partial_qty,
        //             :ordering_unit,
        //             :type,
        //             :model,
        //             :brand,
        //             :category_id,
        //             :description,
        //             :bom_symbol,
        //             :amp_id,
        //             :crimping_lugs,
        //             :lugs_type,
        //             :header_id,
        //             :pole_multiplier,
        //             :ground_multiplier,
        //             :ord_code
        //         )
        //     ");
            
        //     $stmt->execute([
        //         'header_id' => $groundLug['item_no'],
        //         'boc_item_qty' => $groundLug['item_qty'],
        //         'ordering_unit' => "pcs",
        //         'comp_partial_qty' => $groundLug['qty'],
        //         'type' => $groundLug['type'],
        //         'model' => $groundLug['model'],
        //         'brand' => $groundLug['brand'],
        //         'category_id' => $groundLug['category_id'],
        //         'description' => $groundLug['description'],
        //         // 'description' => $groundLug['description'] . " | Grounds",
        //         'bom_symbol' => "CL",
        //         'amp_id' => $groundAmpId,
        //         'crimping_lugs' => $groundCrimpingLug,
        //         'lugs_type' => "GL",
        //         'pole_multiplier' => $groundLug['pole_multiplier'],
        //         'ground_multiplier' => $groundLug['grounds_multiplier'],
        //         'ord_code' => ""
        //     ]);
        // }

        foreach ($groundLugs as $groundLug) {
            // Always process all lugs, regardless of whether they have ground value or not
            $groundAmpacity = null;
            
            if (!empty($groundLug['ground'])) {
                $stmt = $pdo->prepare("
                    SELECT 
                        a.id AS amp_id,
                        a.ampacity,
                        a.wire_size,
                        a.wire_size_multiplier,
                        a.crimmping_lugs_commercial,
                        a.crimping_lugs_commercial_LVSG,
                        a.crimping_lugs_commercial_multiplier,
                        a.crimmping_lugs_japanese,
                        a.crimping_lugs_japanese_multiplier,
                        a.mechanical_lugs,
                        a.mechanical_lugs_multiplier,
                        a.ground
                    FROM bom_ampacity a
                    WHERE a.ampacity > 0
                    ORDER BY 
                        CASE 
                            WHEN :ground_value = 50 AND a.wire_size = 38 THEN 0
                            ELSE ABS(a.wire_size - :ground_value)
                        END,
                        a.id
                    LIMIT 1
                ");
                
                $stmt->execute(['ground_value' => $groundLug['ground']]);
                $groundAmpacity = $stmt->fetch(PDO::FETCH_ASSOC);
            }
            
            // Determine which crimping lug to use based on prod_line and project type
            $groundCrimpingLug = '';
            $groundAmpId = null;
            
            if ($groundAmpacity) {
                $groundAmpId = $groundAmpacity['amp_id'];
                
                // Check if prod_line is ECB first
                if ($groundLug['prod_line'] == 'ECB' || strpos($groundLug['prod_line'], 'ECB') !== false) {
                    // For ECB, use mechanical_lugs
                    $groundCrimpingLug = $groundAmpacity['mechanical_lugs'];
                } elseif ($groundAmpacity['wire_size'] >= 125) {
                    if ($groundLug['prod_line'] == 'LVSG' || strpos($groundLug['prod_line'], 'LVSG') !== false) {
                        $groundCrimpingLug = !empty($groundAmpacity['crimping_lugs_commercial_LVSG']) 
                            ? $groundAmpacity['crimping_lugs_commercial_LVSG'] 
                            : $groundAmpacity['crimmping_lugs_commercial'];
                    } elseif (in_array($groundLug['prod_line'], ['LP', 'DP', 'METER CENTER']) || 
                            strpos($groundLug['prod_line'], 'LP') !== false ||
                            strpos($groundLug['prod_line'], 'DP') !== false ||
                            strpos($groundLug['prod_line'], 'METER CENTER') !== false) {
                        $groundCrimpingLug = $groundAmpacity['crimmping_lugs_commercial'];
                    } else {
                        $groundCrimpingLug = ($so['project_type'] == 1) 
                            ? $groundAmpacity['crimmping_lugs_japanese'] 
                            : $groundAmpacity['crimmping_lugs_commercial'];
                    }
                } else {
                    $groundCrimpingLug = ($so['project_type'] == 1) 
                        ? $groundAmpacity['crimmping_lugs_japanese'] 
                        : $groundAmpacity['crimmping_lugs_commercial'];
                }
            }
            
            // Insert ground lug into item_bom_body - ALWAYS insert, even if no match found
            $stmt = $pdo->prepare("
                INSERT INTO item_bom_body (
                    qty,
                    comp_partial_qty,
                    ordering_unit,
                    type,
                    model,
                    brand,
                    category_id,
                    description,
                    bom_symbol,
                    ampacity_id,
                    lugs,
                    lugs_type,
                    w_multiplier,
                    temp_id,
                    pole_multiplier,
                    ground_multiplier,
                    ord_code
                )
                VALUES (
                    :boc_item_qty,
                    :comp_partial_qty,
                    :ordering_unit,
                    :type,
                    :model,
                    :brand,
                    :category_id,
                    :description,
                    :bom_symbol,
                    :amp_id,
                    :crimping_lugs,
                    :lugs_type,
                    :w_multiplier,
                    :header_id,
                    :pole_multiplier,
                    :ground_multiplier,
                    :ord_code
                )
            ");
            
            $stmt->execute([
                'header_id' => $groundLug['item_no'],
                'boc_item_qty' => $groundLug['item_qty'],
                'ordering_unit' => "pcs",
                'comp_partial_qty' => $groundLug['qty'],
                'type' => $groundLug['type'],
                'model' => $groundLug['model'],
                'brand' => $groundLug['brand'],
                'category_id' => $groundLug['category_id'],
                'description' => $groundLug['description'],
                // 'description' => $groundLug['description'] . " | Grounds",
                'bom_symbol' => (strpos($groundCrimpingLug, 'A-') === 0) ? 'ML' : 'CL',
                'amp_id' => $groundAmpId,
                'crimping_lugs' => $groundCrimpingLug,
                'lugs_type' => "GL",
                'w_multiplier' => $groundLug['wire_size_multiplier'],
                'pole_multiplier' => $groundLug['pole_multiplier'],
                'ground_multiplier' => $groundLug['grounds_multiplier'],
                'ord_code' => ""
            ]);
        }

        // END OF JOWEE UPDATE FOR LUGS

        // Update is_bocUpload to 'yes' for the SO Number
        if (($bocResult || $bomResult) && !empty($itemsToProcess)) {
            $soNumber = $itemsToProcess[0]['so_number'];
            $updateStmt = $pdo->prepare("UPDATE item SET is_bocUpload = 'yes' WHERE so_number = :so_number");
            $updateStmt->execute([':so_number' => $soNumber]);
        }

        // Send JSON response
        header('Content-Type: application/json');
        echo json_encode([
            'success' => ($bocResult && $bomResult),
            'message' => ($bocResult && $bomResult) ? 'Items processed successfully' : 'Error processing items',
            'processed_boc_count' => count($bocItems),
            'processed_bom_count' => count($bomItems) + count($lugs) + count($groundLugs),
            'total_processed' => count($itemsToProcess),
            'processed_lugs_count' => count($lugs),
            'processed_gl_count' => count($groundLugs),
            'total_ground_lugs' => $groundLugs,
            'total_lugs' => $lugs
            // 'total_lugs_count' => $hihi
        ]);
        exit;
    } catch (Exception $e) {
        // Send error response
        header('Content-Type: application/json');
        echo json_encode([
            'success' => false,
            'message' => 'Error: ' . $e->getMessage()
        ]);
        exit;
    }
}



// get selected items by SO Number
if (isset($_POST['action']) && $_POST['action'] === 'get_selected_items') {
    $soNumber = $_POST['so_number'];
    
    // Fetch selected items from boc_items with section name
    $stmt = $pdo->prepare("SELECT 
        b.so_number, 
        b.item_no, 
        b.qty, 
        b.item_qty, 
        b.unit_of_pcs, 
        b.panel_name, 
        b.panel_name_desc, 
        s.section_name, 
        b.type, 
        b.model, 
        b.description, 
        b.brand, 
        b.remarks
    FROM boc_items b
    LEFT JOIN boc_sections s ON b.section_id = s.id
    WHERE b.so_number = :so_number
    ORDER BY b.item_no");
    
    $stmt->execute([':so_number' => $soNumber]);
    
    $selectedItems = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Send JSON response
    header('Content-Type: application/json');
    echo json_encode($selectedItems);
    exit;
}

// Archive existing file
if (isset($_POST['action']) && $_POST['action'] === 'confirm_archive') {
    $fileName = $_POST['file_name'];
    
    // Call the archive function
    $result = archiveExistingFile($pdo, $fileName, $userId);

    // Send JSON response
    header('Content-Type: application/json');
    echo json_encode([
        'success' => $result,
        'message' => $result ? 'File archived successfully' : 'Error archiving file'
    ]);
    exit;
}


$bocItems = retrieveAllItemsForBOC($pdo);

$mostRecentTimestamp = fetchMostRecentTimestamp($pdo);

$SOData = fetchSOData($pdo);
$allItemDatas = fetchAllItems($pdo);
$uploadedData = fetchUploadedData($pdo); // Fetch uploaded data

$allItemData = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['file']) && $_FILES['file']['error'] == UPLOAD_ERR_OK) {
    $fileTmpPath = $_FILES['file']['tmp_name'];
    $fileName = $_FILES['file']['name'];
    $fileNameWithoutExt = pathinfo($fileName, PATHINFO_FILENAME);
    $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
    $selectedSoNumber = $_POST['selected_so_number'] ?? '';
    $userId = $_SESSION['user_id'] ?? null; 

    // Validate inputs
    if (empty($selectedSoNumber)) {
        header('Content-Type: application/json');
        echo json_encode([
            'success' => false,
            'message' => "SO Number is required when extracting data from uploaded file."
        ]);
        exit;
    }

    if (!allowedFile($fileName)) {
        header('Content-Type: application/json');
        echo json_encode([
            'success' => false,
            'message' => "Invalid file type. Please upload an Excel file (.xls, .xlsx)."
        ]);
        exit;
    }

    // Upload directory
    $uploadDir = 'boc_excel_uploads/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    // Check for duplicate files for the same SO Number
    $stmt = $pdo->prepare("SELECT id, file_name FROM boc_items WHERE so_number = :so_number LIMIT 1");
    $stmt->execute([':so_number' => $selectedSoNumber]);
    $existingFile = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($existingFile) {
        // If a file already exists for this SO Number, return a special response
        header('Content-Type: application/json');
        echo json_encode([
            'success' => false,
            'duplicate' => true,
            'message' => "A file already exists for SO Number {$selectedSoNumber}. Do you want to archive the existing file?",
            'existing_file_name' => $existingFile['file_name']
        ]);
        exit;
    }

    // Process upload
    $uploadPath = $uploadDir . $fileName;
    if (!move_uploaded_file($fileTmpPath, $uploadPath)) {
        $_SESSION['upload_error'] = "Failed to upload file.";
        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    }

    try {
        $pdo->beginTransaction();

        $spreadsheet = IOFactory::load($uploadPath);
        $sheet = $spreadsheet->getActiveSheet();
        $sections = ['ATS:', 'ATS-Main Protection:', 'Branches:', 'Branch Metering:', 'Main:'];

        $itemIndices = extractItemNumbers($sheet);
        if (empty($itemIndices)) {
            throw new Exception("No valid item indices found in the file.");
        }

        // Modify the existing extraction loop
        foreach ($itemIndices as $itemIdx) {
            $itemMetadata = extractItemMetadata($sheet, $itemIdx);
            
            // Skip processing if qty is 0 or empty
            if (empty($itemMetadata['QTY']) || cleanAndConvertToNumber($itemMetadata['QTY']) == 0) {
                continue; // Skip this entire item set
            }

            $sectionData = extractSectionData($sheet, $itemIdx, $sections);

            foreach ($sectionData as $section => $rows) {
                $sectionId = getSectionId($pdo, $section);
                foreach ($rows as $row) {
                    $type = $row[1] ?? '';
                    $model = $row[2] ?? '';
                    $description = $row[3] ?? '';
                    $brand = $row[4] ?? '';
                
                    // Skip rows with no meaningful data
                    if (empty($type) && empty($model) && empty($description) && empty($brand)) {
                        continue;
                    }
                
                    // Additional check to skip rows with 0 or empty item qty
                    $itemQty = cleanAndConvertToNumber($row[0]);
                    if ($itemQty == 0) {
                        continue;
                    }
                
                    $stmt = $pdo->prepare("INSERT INTO boc_items
                        (so_number, item_no, qty, unit_of_pcs, panel_name, panel_name_desc, section_id, type, model, description, brand, item_qty, remarks, created_at, user_id, file_name, file_location)
                        VALUES
                        (:so_number, :item_no, :qty, :unit_of_pcs, :panel_name, :panel_name_desc, :section_id, :type, :model, :description, :brand, :item_qty, :remarks, NOW(), :user_id, :file_name, :file_location)");
                    $stmt->execute([
                        ':so_number' => $selectedSoNumber,
                        ':item_no' => $itemMetadata['ITEM NO.'],
                        ':qty' => cleanAndConvertToNumber($itemMetadata['QTY']),
                        ':unit_of_pcs' => $itemMetadata['Unit of pcs'],
                        ':panel_name' => $itemMetadata['Panel Name'],
                        ':panel_name_desc' => $itemMetadata['Panel Name Description'],
                        ':section_id' => $sectionId,
                        ':type' => $type,
                        ':model' => $model,
                        ':description' => $description,
                        ':brand' => $brand,
                        ':item_qty' => $itemQty,
                        ':remarks' => $row[5] ?? '',
                        ':user_id' => $userId,
                        ':file_name' => $fileName,
                        ':file_location' => $uploadPath,
                    ]);
                }
            }
        }

        $pdo->commit();
        
        // Return JSON success response
        header('Content-Type: application/json');
        echo json_encode([
            'success' => true,
            'message' => "File '{$fileName}' uploaded and processed successfully.",
            'so_number' => $selectedSoNumber
        ]);
        exit;
    } catch (Exception $e) {
        $pdo->rollBack();
        
        // Return JSON error response
        header('Content-Type: application/json');
        echo json_encode([
            'success' => false,
            'message' => "Error processing file: " . $e->getMessage()
        ]);
        exit;
    }
}

// Fetch archived files for a specific SO Number
if (isset($_POST['action']) && $_POST['action'] === 'get_archived_files') {
    $soNumber = $_POST['so_number'];
    
    // Fetch archived files for the specific SO Number
    $stmt = $pdo->prepare("SELECT a.*, u.fullname 
                            FROM boc_archived_files a
                            JOIN user u ON a.archived_by = u.user_id
                            WHERE a.so_number = :so_number
                            ORDER BY a.date_archived DESC");
    $stmt->execute([':so_number' => $soNumber]);
    $archivedFiles = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Send JSON response
    header('Content-Type: application/json');
    echo json_encode($archivedFiles);
    exit;
}



// Handle confirm archive action
if (isset($_POST['action']) && $_POST['action'] === 'confirm_archive') {
    $fileName = $_POST['file_name'];
    $soNumber = $_POST['so_number'] ?? null;
    
    try {
        // Start a database transaction
        $pdo->beginTransaction();

        // Check if file exists in the database for the specific SO Number
        $stmt = $pdo->prepare("SELECT 
            id, 
            file_name, 
            file_location, 
            so_number,
            created_at 
        FROM boc_items 
        WHERE file_name = :file_name AND so_number = :so_number
        LIMIT 1");
        $stmt->execute([
            ':file_name' => $fileName,
            ':so_number' => $soNumber
        ]);
        $existingFile = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($existingFile) {
            // Create archive directory if it doesn't exist
            $archiveDir = 'boc_excel_files/';
            if (!is_dir($archiveDir)) {
                mkdir($archiveDir, 0777, true);
            }

            // Generate a unique archive filename with timestamp
            $timestamp = date('Y-m-d-His');
            $archiveFileName = $timestamp . '_' . $fileName;
            $archiveFilePath = $archiveDir . $archiveFileName;

            // Copy the existing file to archive location
            if (file_exists($existingFile['file_location'])) {
                copy($existingFile['file_location'], $archiveFilePath);
            }

            // Insert into boc_archived_files
            $archiveStmt = $pdo->prepare("INSERT INTO boc_archived_files (
                file_name, 
                archived_by, 
                version, 
                file_location,
                so_number
            ) VALUES (
                :file_name, 
                :archived_by, 
                :version, 
                :file_location,
                :so_number
            )");
            $archiveStmt->execute([
                ':file_name' => $fileName,
                ':archived_by' => $userId, 
                ':version' => $timestamp,
                ':file_location' => $archiveFilePath,
                ':so_number' => $soNumber
            ]);

            // Remove existing items from boc_items for this SO Number
            $deleteStmt = $pdo->prepare("DELETE FROM boc_items WHERE file_name = :file_name AND so_number = :so_number");
            $deleteStmt->execute([
                ':file_name' => $fileName,
                ':so_number' => $soNumber
            ]);

            // Commit the transaction
            $pdo->commit();

            // Return success response
            header('Content-Type: application/json');
            echo json_encode([
                'success' => true,
                'message' => "Existing file archived successfully."
            ]);
            exit;
        } else {
            // Rollback transaction if file not found
            $pdo->rollBack();
            header('Content-Type: application/json');
            echo json_encode([
                'success' => false,
                'message' => "No existing file found to archive."
            ]);
            exit;
        }
    } catch (Exception $e) {
        // Rollback transaction on error
        $pdo->rollBack();
        header('Content-Type: application/json');
        echo json_encode([
            'success' => false,
            'message' => "An error occurred: " . $e->getMessage()
        ]);
        exit;
    }
}


}else{
    header("location:../index.php");
}


// Function to process unique brands
function processBrands($pdo, $items) {
    try {
        // Start a transaction
        $pdo->beginTransaction();

        // Collect unique brands
        $uniqueBrands = [];
        foreach ($items as $item) {
            // Trim and convert to uppercase to avoid duplicates
            $brandName = trim(strtoupper($item['brand']));
            
            // Only add if not already in the array
            if (!in_array($brandName, $uniqueBrands)) {
                $uniqueBrands[] = $brandName;
            }
        }

        // Process each unique brand
        foreach ($uniqueBrands as $brandName) {
            // Check if brand already exists
            $checkStmt = $pdo->prepare("SELECT brand_id FROM boc_brand WHERE UPPER(brand_name) = :brand_name");
            $checkStmt->execute([':brand_name' => $brandName]);
            $existingBrand = $checkStmt->fetch(PDO::FETCH_ASSOC);

            // Insert brand only if it doesn't exist
            if (!$existingBrand) {
                $insertStmt = $pdo->prepare("INSERT INTO boc_brand (brand_name) VALUES (:brand_name)");
                $insertStmt->execute([':brand_name' => $brandName]);
            }
        }

        // Commit the transaction
        $pdo->commit();

        return true;
    } catch (Exception $e) {
        // Rollback the transaction
        $pdo->rollBack();
        error_log("Brand Processing Error: " . $e->getMessage());
        return false;
    }
}


// Function to process unique types
function processTypes($pdo, $items) {
    try {
        // Start a transaction
        $pdo->beginTransaction();

        // Collect unique types
        $uniqueTypes = [];
        foreach ($items as $item) {
            // Trim and convert to uppercase to avoid duplicates
            $typeName = trim(strtoupper($item['type']));
            
            // Only add if not already in the array
            if (!in_array($typeName, $uniqueTypes)) {
                $uniqueTypes[] = $typeName;
            }
        }

        // Process each unique type
        foreach ($uniqueTypes as $typeName) {
            // Check if type already exists
            $checkStmt = $pdo->prepare("SELECT type_id FROM boc_type WHERE UPPER(type_name) = :type_name");
            $checkStmt->execute([':type_name' => $typeName]);
            $existingType = $checkStmt->fetch(PDO::FETCH_ASSOC);

            // Insert type only if it doesn't exist
            if (!$existingType) {
                $insertStmt = $pdo->prepare("INSERT INTO boc_type (type_name) VALUES (:type_name)");
                $insertStmt->execute([':type_name' => $typeName]);
            }
        }

        // Commit the transaction
        $pdo->commit();

        return true;
    } catch (Exception $e) {
        // Rollback the transaction
        $pdo->rollBack();
        error_log("Type Processing Error: " . $e->getMessage());
        return false;
    }
}



// Function to process unique models
function processModels($pdo, $items) {
    try {
        // Start a transaction
        $pdo->beginTransaction();

        // Collect unique types
        $uniqueModels = [];
        foreach ($items as $item) {
            // Trim and convert to uppercase to avoid duplicates
            $modelName = trim(strtoupper($item['model']));
            
            // Only add if not already in the array
            if (!in_array($modelName, $uniqueModels)) {
                $uniqueModels[] = $modelName;
            }
        }

        // Process each unique type
        foreach ($uniqueModels as $modelName) {
            // Check if type already exists
            $checkStmt = $pdo->prepare("SELECT model_id FROM boc_model WHERE UPPER(model_name) = :model_name");
            $checkStmt->execute([':model_name' => $modelName]);
            $existingModel = $checkStmt->fetch(PDO::FETCH_ASSOC);

            // Insert type only if it doesn't exist
            if (!$existingModel) {
                $insertStmt = $pdo->prepare("INSERT INTO boc_model (model_name) VALUES (:model_name)");
                $insertStmt->execute([':model_name' => $modelName]);
            }
        }

        // Commit the transaction
        $pdo->commit();

        return true;
    } catch (Exception $e) {
        // Rollback the transaction
        $pdo->rollBack();
        error_log("Type Processing Error: " . $e->getMessage());
        return false;
    }
}



// Function to process unique descriptions
function processDescriptions($pdo, $items) {
    try {
        // Start a transaction
        $pdo->beginTransaction();

        // Collect unique types
        $uniqueDescriptions = [];
        foreach ($items as $item) {
            // Trim and convert to uppercase to avoid duplicates
            $descriptionName = trim(strtoupper($item['description']));
            
            // Only add if not already in the array
            if (!in_array($descriptionName, $uniqueDescriptions)) {
                $uniqueDescriptions[] = $descriptionName;
            }
        }

        // Process each unique type
        foreach ($uniqueDescriptions as $descriptionName) {
            // Check if type already exists
            $checkStmt = $pdo->prepare("SELECT desc_id FROM boc_description WHERE UPPER(desc_name) = :desc_name");
            $checkStmt->execute([':desc_name' => $descriptionName]);
            $existingDescription = $checkStmt->fetch(PDO::FETCH_ASSOC);

            // Insert type only if it doesn't exist
            if (!$existingDescription) {
                $insertStmt = $pdo->prepare("INSERT INTO boc_description (desc_name) VALUES (:desc_name)");
                $insertStmt->execute([':desc_name' => $descriptionName]);
            }
        }

        // Commit the transaction
        $pdo->commit();

        return true;
    } catch (Exception $e) {
        // Rollback the transaction
        $pdo->rollBack();
        error_log("Type Processing Error: " . $e->getMessage());
        return false;
    }
}

// handler to check if an item has been processed
if (isset($_POST['action']) && $_POST['action'] === 'check_item_processed') {
    $soNumber = $_POST['so_number'];
    $itemNo = $_POST['item_no'];
    $qty = $_POST['qty'];
    
    // Check if the item exists in item_boc_header
    $stmt = $pdo->prepare("SELECT COUNT(*) as count 
        FROM item_boc_header 
        WHERE so_number = :so_number 
        AND boc_item_no = :item_no 
        AND boc_qty = :qty");
    $stmt->execute([
        ':so_number' => $soNumber,
        ':item_no' => $itemNo,
        ':qty' => $qty
    ]);
    
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    
    // Send JSON response
    header('Content-Type: application/json');
    echo json_encode([
        'processed' => $result['count'] > 0
    ]);
    exit;
}

// handler for partial BOC item processing
if (isset($_POST['action']) && $_POST['action'] === 'process_partial_boc_items') {
    try {
        // Decode the partial items
        $partialItems = json_decode($_POST['partial_items'], true);
        
        foreach ($partialItems as $item) {
            // Insert into item_boc_header
            $stmt = $pdo->prepare("INSERT INTO item_boc_header (so_number, boc_item_no, boc_qty) VALUES (:so_number, :item_no, :qty)");
            $stmt->execute([
                ':so_number' => $item->soNumber,
                ':item_no' => $item->itemNo,
                ':qty' => $item->qty
            ]);
            
            // Insert into item_boc_body
            $stmt = $pdo->prepare("INSERT INTO item_boc_body (so_number, boc_item_no, boc_qty) VALUES (:so_number, :item_no, :qty)");
            $stmt->execute([
                ':so_number' => $item->soNumber,
                ':item_no' => $item->itemNo,
                ':qty' => $item->qty
            ]);
        }
        
        // Send success response
        echo json_encode(['success' => true, 'message' => 'Items inserted successfully.']);
    } catch (Exception $e) {
        // Handle error
        echo json_encode(['success' => false, 'message' => 'Error inserting items: ' . $e->getMessage()]);
    }
    exit;
}

?>

