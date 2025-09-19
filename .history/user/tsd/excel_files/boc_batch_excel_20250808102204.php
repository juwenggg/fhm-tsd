<?php
    
    session_start();
    include("../../../connection/connection.php");
    require '../handler/vendor/autoload.php';
    use PhpOffice\PhpSpreadsheet\Spreadsheet;
    use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
        
    ini_set('display_errors', 1);
    error_reporting(E_ALL);

    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');

    // Create a new spreadsheet 
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['generate_excel'])) {

        // Get selected item IDs from POST
        // $selectedItemIds = $_POST['selected_item_ids'] ?? [];

        $so_number = $_POST['so_number'];
        $batchNum = $_POST['batch_number'];

        // Function to convert column number to letter
        function columnLetter($n)
        {
            $result = '';
            while ($n > 0) {
                $remainder = ($n - 1) % 26;
                $result = chr(65 + $remainder) . $result;
                $n = floor(($n - 1) / 26);
            }
            return $result;
        }

        // Get the selected SO number
        // $so_number = $_POST['so_number'];

        // Create a new spreadsheet object
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Remove gridlines
        $spreadsheet->getActiveSheet()->setShowGridLines(false);

        // Set the values in specific cells
        $sheet->getStyle('E1')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->setCellValue('E1', 'FUJI-HAYA ELECTRIC CORP. PHIL.');
        $sheet->getStyle('E1')->getFont()->setSize(18);
        $sheet->getStyle('E1')->getFont()->setBold(true);

        $sheet->getStyle('E2')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->setCellValue('E2', 'Canlubang, Laguna');
        $sheet->getStyle('E2')->getFont()->setItalic(true);
        $sheet->getStyle('E2')->getFont()->setSize(12);

        $sheet->getStyle('E3')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->setCellValue('E3', 'Bill of Components');
        $sheet->getStyle('E3')->getFont()->setBold(true);
        $sheet->getStyle('E3')->getFont()->setSize(14);

        // Fetch SO details
        $stmt = $pdo->prepare("SELECT prject_name, cust_name FROM so_number WHERE so_number = :so_number");
        $stmt->execute(['so_number' => $so_number]);
        $soDetails = $stmt->fetch(PDO::FETCH_ASSOC);

        // Populate SO details
        $sheet->setCellValue('B5', $soDetails['cust_name']);
        $sheet->getStyle('B5')->getFont()->setName('Arial Narrow');
        $sheet->setCellValue('B6', $soDetails['prject_name']);
        $sheet->getStyle('B6')->getFont()->setName('Arial Narrow');
        $sheet->setCellValue('B7', $so_number);
        $sheet->getStyle('B7')->getFont()->setName('Arial Narrow');

        $sheet->setCellValue('A5', 'Customer:');
        $sheet->getStyle('A5')->getFont()->setBold(true)->setName('Century Gothic');
        $sheet->setCellValue('A6', 'Project:');
        $sheet->getStyle('A6')->getFont()->setBold(true)->setName('Century Gothic');
        $sheet->setCellValue('A7', 'S.O.:');
        $sheet->getStyle('A7')->getFont()->setBold(true)->setName('Century Gothic');
        $sheet->setCellValue('A8', 'Landed Cost:');
        $sheet->getStyle('A8')->getFont()->setBold(true)->setName('Century Gothic');
        $sheet->setCellValue('A9', 'Ref Boc:');
        $sheet->getStyle('A9')->getFont()->setBold(true)->setName('Century Gothic');
        $sheet->setCellValue('M5', 'Prepared by:');
        $sheet->getStyle('M5')->getFont()->setBold(true)->setName('Century Gothic');
        // $stmt = $pdo->prepare("SELECT prepared_by FROM item_boc_header WHERE so_number = :so_number");

/*************  ✨ Windsurf Command 🌟  *************/
        $stmt = $pdo->prepare("SELECT ibh.prepared_by, ibh.checked_by, ibh.approved_by FROM item_boc_header ibh JOIN boc_batch_history bbh ON bbh.boc_header_id = ibh.id WHERE so_number = :so_number AND bbh.batch = :batch GROUP BY bbh.batch;");

        $stmt->execute(['so_number' => $so_number, 'batch' => $batchNum]);
        // $preparedBy = $stmt->fetch(PDO::FETCH_COLUMN);
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $preparedBy = $results[0]['prepared_by'];
        $checkedBy = $results[0]['checked_by'];
        $approvedBy = $results[0]['approved_by'];
        foreach ($results as $result) {
            $preparedBy = $result['prepared_by'];
            $checkedBy = $result['checked_by'];
            $approvedBy = $result['approved_by'];
        }


        $stmt = $pdo->prepare("SELECT fullname FROM user WHERE user_id = :user_id");
        $stmt->execute(['user_id' => $preparedBy]);
        $checker = $stmt->fetch(PDO::FETCH_ASSOC);
        $sheet->setCellValue('N5', $checker['fullname']);
        $sheet->getStyle('N5')->getFont()->setName('Arial Narrow');
        $sheet->setCellValue('M6', 'Checked by:');
        $sheet->getStyle('M6')->getFont()->setBold(true)->setName('Century Gothic');
        $stmt = $pdo->prepare("SELECT checked_by FROM item_boc_header WHERE so_number = :so_number");
        $stmt->execute(['so_number' => $so_number]);
        $checkedBy = $stmt->fetch(PDO::FETCH_COLUMN);
        $stmt = $pdo->prepare("SELECT fullname FROM user WHERE user_id = :user_id");
        $stmt->execute(['user_id' => $checkedBy]);
        $checker = $stmt->fetch(PDO::FETCH_ASSOC);
        $sheet->setCellValue('N6', $checker['fullname']);
        $sheet->getStyle('N6')->getFont()->setName('Arial Narrow');
        $sheet->setCellValue('M7', 'Approved by:');
        $sheet->getStyle('M7')->getFont()->setBold(true)->setName('Century Gothic');
        $stmt = $pdo->prepare("SELECT approved_by FROM item_boc_header WHERE so_number = :so_number");
        $stmt->execute(['so_number' => $so_number]);
        $approvedBy = $stmt->fetch(PDO::FETCH_COLUMN);
        $stmt = $pdo->prepare("SELECT fullname FROM user WHERE user_id = :user_id");
        $stmt->execute(['user_id' => $approvedBy]);
        $checker = $stmt->fetch(PDO::FETCH_ASSOC);
        $sheet->setCellValue('N7', $checker['fullname']);
        $sheet->getStyle('N7')->getFont()->setName('Arial Narrow');
/*******  0e2fe809-4d94-4fb0-a7f5-ded2b03c1eac  *******/

        // Prepare table headers
        $sheet->mergeCells('A10:A12');
        // $sheet->setCellValue('A10', 'NO.');
        $sheet->getStyle('A10')->getFont()->setBold(true)->setName('Arial Narrow');
        $sheet->getStyle('A10')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A10')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

        $sheet->mergeCells('B10:B12');
        // $sheet->setCellValue('B10', 'TYPE');
        $sheet->getStyle('B10')->getFont()->setBold(true)->setName('Arial Narrow');
        $sheet->getStyle('B10')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('B10')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

        $sheet->mergeCells('C10:C12');
        // $sheet->setCellValue('C10', 'MODEL');
        $sheet->getStyle('C10')->getFont()->setBold(true)->setName('Arial Narrow');
        $sheet->getStyle('C10')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('C10')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

        $sheet->mergeCells('D10:D12');
        // $sheet->setCellValue('D10', 'DESCRIPTION');
        $sheet->getStyle('D10')->getFont()->setBold(true)->setName('Arial Narrow');
        $sheet->getStyle('D10')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('D10')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

        $sheet->mergeCells('E10:E12');
        // $sheet->setCellValue('E10', 'BRAND');
        $sheet->getStyle('E10')->getFont()->setBold(true)->setName('Arial Narrow');
        $sheet->getStyle('E10')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('E10')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

        $sheet->getStyle('F10')->getFont()->setBold(true)->setName('Arial Narrow');
        $sheet->getStyle('F10')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('F10')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

        // $sheet->setCellValue('G10', 'ITEM #');
        $sheet->getStyle('G10')->getFont()->setBold(true)->setName('Arial Narrow');
        $sheet->getStyle('G10')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        // $sheet->setCellValue('F11', 'QTY');
        $sheet->getStyle('G11')->getFont()->setBold(true)->setName('Arial Narrow');
        $sheet->getStyle('G11')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        // $sheet->setCellValue('G12', 'TOTAL');
        $sheet->getStyle('G12')->getFont()->setBold(true)->setName('Arial Narrow');
        $sheet->getStyle('G12')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('G12')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('G12')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('daeef3');

        // $sheet->setCellValue('A25', $batchNum);

        $getStmt = $pdo->prepare("
            SELECT DISTINCT 
                ibb.id AS ibb_id,
                ibb.header_id,
                ibb.boc_type,
                ibb.boc_model,
                ibb.boc_ord_code,
                ibb.boc_description,
                ibb.boc_brand,
                ibb.boc_item_qty,
                ibb.comp_partial_qty,

                bbh.id AS bbh_id,
                bbh.boc_body_id,
                bbh.batch,
                bbh.boc_remarks AS Remarks,
                bbh.prepared_by,
                bbh.date_prepared,
                bbh.checked_by,
                bbh.date_checked,
                bbh.approved_by,
                bbh.date_approved,
                bbh.boc_qty AS body_qty,

                ibh.id AS ibh_id,
                ibh.so_number,
                ibh.boc_item_no,
                ibh.boc_qty,
                ibh.boc_panel_name,

                s.so_number,
                s.prject_name,
                s.cust_name,

                u1.fullname AS prepared_by_name, 
                u2.fullname AS checked_by_name, 
                u3.fullname AS approved_by_name

            FROM boc_batch_history bbh
            JOIN item_boc_body ibb ON ibb.id = bbh.boc_body_id
            JOIN item_boc_header ibh ON ibb.header_id = ibh.id
            JOIN so_number s ON ibh.so_number = s.so_number

            LEFT JOIN user u1 ON bbh.prepared_by = u1.user_id
            LEFT JOIN user u2 ON bbh.checked_by = u2.user_id
            LEFT JOIN user u3 ON bbh.approved_by = u3.user_id

            WHERE s.so_number = :so_number
            AND bbh.batch = :batch
            GROUP BY bbh.id 
        ");
        $getStmt->execute([
            ':so_number' => $so_number,
            ':batch' => $batchNum
        ]);

        $response = $getStmt->fetchAll(PDO::FETCH_ASSOC);

        $selectedItemIds = [];
        foreach ($response as $responses) {
            $selectedItemIds[] = $responses['ibb_id'];
        }

        $selectedItemIds = array_unique($selectedItemIds);

        // $placeholders = implode(',', array_fill(0, count($selectedItemIds), '?'));

        // First, find the unique groups of items based on the selected IDs
        $stmt = $pdo->prepare("
            SELECT DISTINCT 
                h.so_number,
                b.boc_type, 
                b.boc_model, 
                b.boc_ord_code, 
                b.boc_description, 
                b.boc_brand,
                bh.boc_remarks,
                bh.checker_remarks,
                bh.approver_remarks
            FROM item_boc_body b
            JOIN item_boc_header h ON h.id = b.header_id
            LEFT JOIN boc_batch_history bh ON bh.boc_header_id = h.id
            AND bh.boc_body_id = b.id
            WHERE b.id IN (" . implode(',', array_map('intval', $selectedItemIds)) . ")
        ");
        $stmt->execute();
        $uniqueGroups = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Prepare to collect all item IDs for these groups
        $groupItemIds = [];

        // Find all item IDs that belong to these groups
        foreach ($uniqueGroups as $group) {
            $stmt = $pdo->prepare("
                SELECT b.id
                FROM item_boc_body b
                JOIN item_boc_header h ON h.id = b.header_id
                LEFT JOIN boc_batch_history bh ON bh.boc_header_id = h.id
                AND bh.boc_body_id = b.id
                WHERE h.so_number = :so_number
                AND b.boc_type = :type
                AND b.boc_model = :model
                AND b.boc_ord_code = :ord_code
                AND b.boc_description = :description
                AND b.boc_brand = :brand
                AND bh.boc_remarks = :remarks
            ");
            $stmt->execute([
                ':so_number' => $group['so_number'],
                ':type' => $group['boc_type'],
                ':model' => $group['boc_model'],
                ':ord_code' => $group['boc_ord_code'],
                ':description' => $group['boc_description'],
                ':brand' => $group['boc_brand'],
                ':remarks' => $group['boc_remarks']
            ]);
            $groupItemIds = array_merge($groupItemIds, $stmt->fetchAll(PDO::FETCH_COLUMN));
        }

        // Remove duplicates and convert to integers
        $groupItemIds = array_map('intval', array_unique($groupItemIds));


        // Get user's role from the database
        $userId = $_SESSION['id'];
        $stmt = $pdo->prepare("SELECT role_id FROM user WHERE user_id = ?");
        $stmt->execute([$userId]);
        $userRole = $stmt->fetch(PDO::FETCH_ASSOC);
        $role_id = $userRole['role_id'] ?? 0; // Default to 0 if not found

        // fetch all items for these groups
        $sql = "
            SELECT 
                h.id AS header_id,
                h.boc_item_no,
                h.boc_qty AS header_qty,
                h.boc_panel_name,
                b.id AS body_id,
                b.boc_section,
                b.boc_type,
                b.boc_model,
                b.boc_description,
                b.boc_brand,
                b.boc_ord_code,
                b.batch AS body_batch,
                bh.id AS batch_id,
                bh.boc_body_id,
                bh.batch AS batch_batch,
                bh.boc_remarks,
                bh.checker_remarks,
                bh.approver_remarks,
                bh.boc_qty AS batch_qty
            FROM item_boc_header h
            JOIN item_boc_body b ON h.id = b.header_id
            LEFT JOIN boc_batch_history bh ON bh.boc_header_id = h.id 
            AND bh.boc_body_id = b.id
            WHERE bh.boc_body_id IN (" . implode(',', $groupItemIds) . ")
            AND bh.batch = '$batchNum'
        ";

        // assignment filter only if NOT role 3
        if ($role_id != 3) {
            $sql .= " AND h.assigned_to = :user_id";
        }

        // exclusion clauses
        $sql .= "
            AND b.boc_type NOT IN (
                SELECT UPPER(TRIM(exclude_type)) 
                FROM boc_exclude_type
            )
            AND b.boc_brand NOT IN (
                SELECT UPPER(TRIM(exclude_brand)) 
                FROM boc_exclude_brand
            )
            ORDER BY b.boc_type, b.boc_description
        ";

        // Prepare and execute
        $stmt = $pdo->prepare($sql);
        $params = [];

        if ($role_id != 3) {
            $params['user_id'] = $userId;
        }

        $stmt->execute($params);
        $bocData = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if (!$bocData) {
            $bocData = [];
        }

        // $rowData = [];
        // foreach ($bocData as $row) {
        //     $rowData[] = implode("\n", array_values($row));
        // }

        // $sheet->getCell('A25')->setValue(implode("\n\n", $rowData));

        // Remove text within parentheses that contains "in lieu"
        function cleanDescription($description)
        {
            $description = preg_replace('/\s*\(.*in\s+lieu.*\)/i', '', $description);
            return trim($description);
        }

        // Organize data with corrected field references
        $matrix = [];
        $itemNumbers = [];
        $panelNames = [];
        $itemQtyMap = [];
        $panelNameMap = [];

        foreach ($bocData as $row) {
            // Create a unique key for grouping
            $key = $row['boc_type'] . '|' .
                $row['boc_model'] . '|' .
                $row['boc_ord_code'] . '|' .
                cleanDescription($row['boc_description']) . '|' .
                $row['boc_brand'] . '|' .
                $row['boc_remarks'];

            // Track unique item numbers
            if (!in_array($row['boc_item_no'], $itemNumbers)) {
                $itemNumbers[] = $row['boc_item_no'];
                $itemQtyMap[$row['boc_item_no']] = $row['header_qty'];
                $panelNameMap[$row['boc_item_no']] = $row['boc_panel_name'];
            }

            // Initialize matrix entry if not exists
            if (!isset($matrix[$key])) {
                $matrix[$key] = [
                    'type' => $row['boc_type'],
                    'model' => $row['boc_model'],
                    'ord_code' => $row['boc_ord_code'],
                    'description' => cleanDescription($row['boc_description']),
                    'brand' => $row['boc_brand'],
                    'remarks' => $row['boc_remarks'],
                    'checker_remarks' => $row['checker_remarks'],
                    'approver_remarks' => $row['approver_remarks'],
                    'items' => [],
                    'panels' => []
                ];
            }

            // Create a unique key for this item and panel combination
            $itemPanelKey = $row['boc_item_no'] . '|' . $row['boc_panel_name'];

            // Group items with same attributes and sum their quantities
            if (!isset($matrix[$key]['items'][$itemPanelKey])) {
                $matrix[$key]['items'][$itemPanelKey] = [
                    'item_no' => $row['boc_item_no'],
                    'qty' => $row['header_qty'],
                    'panel' => $row['boc_panel_name'],
                    'initial_qty' => $row['batch_qty']
                ];
            } else {
                // Add to existing initial quantity
                $matrix[$key]['items'][$itemPanelKey]['initial_qty'] += $row['batch_qty'];
            }

            // Calculate final quantity after grouping
            $calculatedQty = $matrix[$key]['items'][$itemPanelKey]['initial_qty'] *
                $matrix[$key]['items'][$itemPanelKey]['qty'];

            // Update calculated quantity
            $matrix[$key]['items'][$itemPanelKey]['calculated_qty'] = $matrix[$key]['items'][$itemPanelKey]['initial_qty'];

            // Update panel totals
            $matrix[$key]['panels'][$row['boc_panel_name']] = $matrix[$key]['items'][$itemPanelKey]['initial_qty'];
        }

        // Sort item numbers numerically
        usort($itemNumbers, function ($a, $b) {
            return intval($a) - intval($b);
        });

        // Sort item numbers based on their numeric value
        usort($itemNumbers, function ($a, $b) {
            return intval($a) - intval($b);
        });

        // Define the custom type order
        $typeOrder = ['VCB', 'ACB', 'MCCB', 'MCB'];

        // Sort matrix by type in ascending order
        usort($matrix, function ($a, $b) use ($typeOrder) {
            // Check if both types are in the custom order
            $aIndex = array_search($a['type'], $typeOrder);
            $bIndex = array_search($b['type'], $typeOrder);

            // If both types are in the custom order
            if ($aIndex !== false && $bIndex !== false) {
                return $aIndex - $bIndex;
            }

            // If only one type is in the custom order
            if ($aIndex !== false)
                return -1;
            if ($bIndex !== false)
                return 1;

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

        // Table Headers
        $sheet->setCellValue('A10', 'NO.')->mergeCells('A10:A12');
        $sheet->setCellValue('B10', 'TYPE')->mergeCells('B10:B12');
        $sheet->setCellValue('C10', 'MODEL')->mergeCells('C10:C12');
        $sheet->setCellValue('D10', 'ORDERING CODE')->mergeCells('D10:D12');
        $sheet->setCellValue('E10', 'DESCRIPTION')->mergeCells('E10:E12');
        $sheet->setCellValue('F10', 'BRAND')->mergeCells('F10:F12');
        $sheet->getStyle('F10')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('F10')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->setCellValue('G10', 'ITEM #');
        $sheet->setCellValue('G11', 'QTY');
        $sheet->setCellValue('G12', 'TOTAL')->getStyle('G12')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('daeef3');

        // Panel Name
        $colIndex3 = 8; // Start from column G12
        foreach ($panelNames as $panel) {
            $col = columnLetter($colIndex3);
            $sheet->setCellValue($col . '12', $panel);
            $sheet->getStyle($col . '12')->getAlignment()->setTextRotation(90);
            $sheet->getStyle($col . '12')->getFont()->setBold(true)->setName('Arial Narrow');
            $sheet->getStyle($col . '12')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle($col . '12')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $colIndex3++;
        }

        // Prepare Item # Horizontally
        $colIndex = 8; // Start from column G
        foreach ($itemNumbers as $itemNumber) {
            $col = columnLetter($colIndex);
            $sheet->setCellValue($col . '10', $itemNumber);
            $sheet->getStyle($col . '10')->getFont()->setBold(true)->setName('Arial Narrow');
            $sheet->getStyle($col . '10')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $colIndex++;
        }

        // Qty. Horizontally
        // Reset column index for Qty
        $colIndex = 8; // Start from column G again
        foreach ($itemNumbers as $itemNumber) {
            $col = columnLetter($colIndex);
            $qty = $itemQtyMap[$itemNumber] ?? '-';
            $sheet->setCellValue($col . '11', $qty);
            $sheet->getStyle($col . '11')->getFont()->setBold(true)->setName('Arial Narrow');
            $sheet->getStyle($col . '11')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $colIndex++;
        }

        // Remarks
        $remarksCol = columnLetter($colIndex3);
        $sheet->mergeCells($remarksCol . '10:' . $remarksCol . '12');
        $sheet->setCellValue($remarksCol . '10', 'REMARKS');
        $sheet->getStyle($remarksCol . '10')->getFont()->setBold(true)->setName('Arial Narrow');
        $sheet->getStyle($remarksCol . '10')->getAlignment()->setTextRotation(90);
        $sheet->getStyle($remarksCol . '10')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle($remarksCol . '10')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

        // Checker Remarks
        $checkerRemarksCol = columnLetter(++$colIndex3);
        $sheet->mergeCells($checkerRemarksCol . '10:' . $checkerRemarksCol . '12');
        $sheet->setCellValue($checkerRemarksCol . '10', 'CHECKER REMARKS');
        $sheet->getStyle($checkerRemarksCol . '10')->getFont()->setBold(true)->setName('Arial Narrow');
        $sheet->getStyle($checkerRemarksCol . '10')->getAlignment()->setTextRotation(90);
        $sheet->getStyle($checkerRemarksCol . '10')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle($checkerRemarksCol . '10')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle($checkerRemarksCol . '10')->getAlignment()->setWrapText(true);

        // Approver Remarks
        $approverRemarksCol = columnLetter(++$colIndex3);
        $sheet->mergeCells($approverRemarksCol . '10:' . $approverRemarksCol . '12');
        $sheet->setCellValue($approverRemarksCol . '10', 'APPROVER REMARKS');
        $sheet->getStyle($approverRemarksCol . '10')->getFont()->setBold(true)->setName('Arial Narrow');
        $sheet->getStyle($approverRemarksCol . '10')->getAlignment()->setTextRotation(90);
        $sheet->getStyle($approverRemarksCol . '10')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle($approverRemarksCol . '10')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle($approverRemarksCol . '10')->getAlignment()->setWrapText(true);



        // Fill Data value into Table
        $rowIndex = 13; // Start from row 13
        $no = 1;

        foreach ($matrix as $item) {
            $descriptions = explode('- ', $item['description']);
            $accessories = [];
            $descriptionRow = '';
            
            foreach ($descriptions as $description) {
                // Trim whitespace from description
                $description = trim($description);
                
                // Skip empty descriptions
                if (empty($description)) {
                    continue;
                }
                
                $stmt = $pdo->prepare("SELECT * FROM boc_description WHERE desc_name = ?");
                $stmt->execute([$description]);
                
                if ($stmt->fetch()) {
                    $descriptionRow .= $description . "\n";
                } else {
                    $accessories[] = $description;
                }
            }
            
            // Remove trailing newline from descriptions
            $descriptionRow = rtrim($descriptionRow, "\n");
            
            if (!empty($accessories)) {
                // Add newline before "Accessories:" if there are existing descriptions
                if (!empty($descriptionRow)) {
                    $descriptionRow .= "\n";
                }
                $descriptionRow .= 'Accessories:' . "\n" . implode("\n", $accessories);
            }
            
            // Populate Excel row
            $sheet->setCellValue('A' . $rowIndex, $no++);
            $sheet->setCellValue('B' . $rowIndex, $item['type']);
            $sheet->setCellValue('C' . $rowIndex, $item['model']);
            $sheet->setCellValue('D' . $rowIndex, $item['ord_code']);
            $sheet->setCellValue('E' . $rowIndex, $descriptionRow);
            $sheet->getStyle('E' . $rowIndex)->getAlignment()->setWrapText(true);
            // $sheet->getStyle('E' . $rowIndex)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('E' . $rowIndex)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
            
            // Make "Accessories:" bold in the cell
            if (!empty($accessories)) {
                $richText = new \PhpOffice\PhpSpreadsheet\RichText\RichText();
                
                // Split the description to find where "Accessories:" starts
                $parts = explode('Accessories:', $descriptionRow);
                if (count($parts) > 1) {
                    // Add the first part (descriptions from database)
                    if (!empty($parts[0])) {
                        $richText->createText(rtrim($parts[0], "\n") . "\n");
                    }
                    
                    // Add "Accessories:" in bold
                    $accessoriesText = $richText->createTextRun('Accessories:');
                    $accessoriesText->getFont()->setBold(true)->setName('Century Gothic');
                    
                    $accessoriesLines = explode("\n", ltrim($parts[1], "\n"));
                    foreach ($accessoriesLines as &$line) {
                        $line = '- ' . $line;
                    }
                    $accessoriesPart = $richText->createTextRun("\n" . implode("\n", $accessoriesLines));
                    $accessoriesPart->getFont()->setName('Century Gothic');
                    
                    $sheet->setCellValue('E' . $rowIndex, $richText);
                }
            }
            
            $sheet->setCellValue('F' . $rowIndex, $item['brand']);
            
            // Style adjustments
            $columns = ['A', 'B', 'C', 'D', 'F'];
            foreach ($columns as $col) {
                $sheet->getStyle($col . $rowIndex)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle($col . $rowIndex)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
            }
            
            $sheet->getColumnDimension('C')->setAutoSize(true);
            $sheet->getColumnDimension('F')->setAutoSize(true);
            
            // Calculate totals
            $rowSum = 0;
            $colIndex = 8;
            
            foreach ($panelNames as $panel) {
                $col = columnLetter($colIndex);
                $value = $item['panels'][$panel] ?? ''; // eto yung qty value
                $numericValue = is_numeric($value) ? floatval($value) : 0;
                $sheet->setCellValue($col . $rowIndex, $value);
                $sheet->getStyle($col . $rowIndex)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle($col . $rowIndex)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
                $rowSum += $numericValue;
                $colIndex++;
            }
            
            $sheet->setCellValue('G' . $rowIndex, $rowSum);
            $sheet->getStyle('G' . $rowIndex)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('G' . $rowIndex)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
            $sheet->getStyle('G' . $rowIndex)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('daeef3');
            
            $sheet->setCellValue($remarksCol . $rowIndex, $item['remarks']);
            $sheet->getStyle($remarksCol . $rowIndex)->getAlignment()->setWrapText(true);
            $sheet->getStyle($remarksCol . $rowIndex)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle($remarksCol . $rowIndex)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
            
            $sheet->setCellValue($checkerRemarksCol . $rowIndex, $item['checker_remarks']);
            $sheet->getStyle($checkerRemarksCol . $rowIndex)->getAlignment()->setWrapText(true);
            $sheet->getStyle($checkerRemarksCol . $rowIndex)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle($checkerRemarksCol . $rowIndex)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
            
            $sheet->setCellValue($approverRemarksCol . $rowIndex, $item['approver_remarks']);
            $sheet->getStyle($approverRemarksCol . $rowIndex)->getAlignment()->setWrapText(true);
            $sheet->getStyle($approverRemarksCol . $rowIndex)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle($approverRemarksCol . $rowIndex)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
            $rowIndex++;
        }


        // Set column widths
        $sheet->getColumnDimension('A')->setWidth(15);
        $sheet->getColumnDimension('B')->setWidth(15);
        $sheet->getColumnDimension('C')->setWidth(15);
        $sheet->getColumnDimension('D')->setWidth(20);
        $sheet->getColumnDimension('E')->setWidth(50);
        $sheet->getColumnDimension('F')->setWidth(15);

        $sheet->getColumnDimension('M')->setWidth(15);
        $sheet->getColumnDimension(columnLetter($colIndex))->setWidth(15);
        $sheet->getColumnDimension($remarksCol)->setWidth(20);
        $sheet->getColumnDimension($checkerRemarksCol)->setWidth(20);
        $sheet->getColumnDimension($approverRemarksCol)->setWidth(20);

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
        $lastColumn = $approverRemarksCol;
        $sheet->getStyle('A10:' . $lastColumn . ($rowIndex - 1))->applyFromArray($styleArray);
        $sheet->getStyle('A13:' . $lastColumn . ($rowIndex - 1))->getFont()->setName('Century Gothic');


        // Freeze panes for the first 12 rows
        $sheet->freezePane('G13');
        // $sheet->freezePane('G2');

        // Set the header to force download of the Excel file with dynamic filename
        $filename = $so_number . '_bill_of_components.xlsx';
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
?>