<?php
    
    session_start();
    include("../../../connection/connection.php");
    require '../handler/vendor/autoload.php';
    use PhpOffice\PhpSpreadsheet\Spreadsheet;
    use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
        
    ini_set('display_errors', 1);
    error_reporting(E_ALL);

    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');

    // Addendum Spreadsheet
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['generate_addendum'])) {

        // Get selected item IDs from POST
        $selectedItemIds = $_POST['selected_item_ids'] ?? [];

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
        $so_number = $_POST['so_number'];

        // Find the unique groups of selected items
        $stmt = $pdo->prepare("
            SELECT DISTINCT 
                h.so_number,
                b.boc_type, 
                b.boc_model, 
                b.boc_ord_code, 
                b.boc_description, 
                b.boc_brand
            FROM item_boc_body b
            JOIN item_boc_header h ON h.id = b.header_id
            WHERE b.id IN (" . implode(',', array_map('intval', $selectedItemIds)) . ")
        ");
        $stmt->execute();
        $uniqueGroups = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Collect all item IDs in these groups
        $groupItemIds = [];
        foreach ($uniqueGroups as $group) {
            $stmt = $pdo->prepare("
                SELECT b.id
                FROM item_boc_body b
                JOIN item_boc_header h ON h.id = b.header_id
                WHERE h.so_number = :so_number
                AND b.boc_type = :type
                AND b.boc_model = :model
                AND b.boc_ord_code = :ord_code
                AND b.boc_description = :description
                AND b.boc_brand = :brand
            ");
            $stmt->execute([
                ':so_number' => $group['so_number'],
                ':type' => $group['boc_type'],
                ':model' => $group['boc_model'],
                ':ord_code' => $group['boc_ord_code'],
                ':description' => $group['boc_description'],
                ':brand' => $group['boc_brand']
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
        $sheet->setCellValue('E3', 'Bill of Components');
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
        $sheet->setCellValue('A6', 'S.O.:');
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
        $sheet->setCellValue('E10', 'BRAND');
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



        // Get user's role from the database
        $userId = $_SESSION['id'];
        $stmt = $pdo->prepare("SELECT role_id FROM user WHERE user_id = ?");
        $stmt->execute([$userId]);
        $userRole = $stmt->fetch(PDO::FETCH_ASSOC);
        $role_id = $userRole['role_id'] ?? 0; // Default to 0 if not found


        // Get data for the addendum items
        $sql = "
            SELECT h.*, b.*,
            (b.boc_item_qty * h.boc_qty) as calculated_qty
            FROM item_boc_header h
            JOIN item_boc_body b ON h.id = b.header_id
            WHERE b.id IN (" . implode(',', $groupItemIds) . ")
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
        $allItems = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if (!$allItems) {
            $allItems = [];
        }

        // Get the latest addendum records
        $addendumQuery = "
            SELECT bad.*
            FROM boc_add_deduc bad
            INNER JOIN (
                SELECT boc_body_id, MAX(id) as max_id
                FROM boc_add_deduc
                GROUP BY boc_body_id
            ) latest ON bad.id = latest.max_id
            WHERE bad.boc_header_id IN (
                SELECT id FROM item_boc_header WHERE so_number = :so_number
            )
            AND bad.boc_body_id IN (" . implode(',', $groupItemIds) . ")
        ";
        $stmt = $pdo->prepare($addendumQuery);
        $stmt->execute(['so_number' => $so_number]);
        $latestAddendums = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Map the addendum data by body_id for easy access
        $addendumMap = [];
        foreach ($latestAddendums as $addendum) {
            $addendumMap[$addendum['boc_body_id']] = $addendum;
        }

        // Organize data similar to the client-side rendering
        $matrix = [];
        $itemsWithValues = []; // Track items that have values

        foreach ($allItems as $item) {
            if ($item['calculated_qty'] > 0) {
                $itemsWithValues[] = $item['boc_item_no'];
            }
        }
        $itemsWithValues = array_unique($itemsWithValues);

        // Sort item numbers and generate columns
        usort($itemsWithValues, function ($a, $b) {
            return intval($a) - intval($b);
        });

        foreach ($allItems as $item) {
            $key = $item['boc_type'] . '|' .
                $item['boc_model'] . '|' .
                $item['boc_ord_code'] . '|' .
                $item['boc_description'] . '|' .
                $item['boc_brand'];

            if (!isset($matrix[$key])) {
                $matrix[$key] = [
                    'id' => $item['id'],
                    'type' => $item['boc_type'],
                    'model' => $item['boc_model'],
                    'ord_code' => $item['boc_ord_code'],
                    'description' => $item['boc_description'],
                    'brand' => $item['boc_brand'],
                    'items' => [],
                    'panels' => []
                ];
            }

            $itemPanelKey = $item['boc_item_no'] . '|' . $item['boc_panel_name'];

            if (!isset($matrix[$key]['items'][$itemPanelKey])) {
                $matrix[$key]['items'][$itemPanelKey] = [
                    'item_no' => $item['boc_item_no'],
                    'qty' => $item['boc_qty'],
                    'panel' => $item['boc_panel_name'],
                    'initial_qty' => $item['calculated_qty'] / $item['boc_qty'],
                    'calculated_qty' => $item['calculated_qty'],
                    'grouped_items' => [$item]
                ];

                // Store the original quantity from latest addendum if available
                if (isset($addendumMap[$item['id']])) {
                    $matrix[$key]['items'][$itemPanelKey]['orig_qty'] = $addendumMap[$item['id']]['boc_orig_qty'];
                    $matrix[$key]['items'][$itemPanelKey]['diff_qty'] = $addendumMap[$item['id']]['boc_dif_qty'];
                } else {
                    $matrix[$key]['items'][$itemPanelKey]['orig_qty'] = $item['calculated_qty'] / $item['boc_qty'];
                    $matrix[$key]['items'][$itemPanelKey]['diff_qty'] = 0;
                }

                // If this item has a calculated quantity, add it to our tracking array
                if ($item['calculated_qty'] > 0) {
                    if (!in_array($item['boc_item_no'], $itemsWithValues)) {
                        $itemsWithValues[] = $item['boc_item_no'];
                    }
                }
            } else {
                $matrix[$key]['items'][$itemPanelKey]['initial_qty'] += $item['calculated_qty'] / $item['boc_qty'];
                $matrix[$key]['items'][$itemPanelKey]['calculated_qty'] += $item['calculated_qty'];
                $matrix[$key]['items'][$itemPanelKey]['grouped_items'][] = $item;

                if (isset($addendumMap[$item['id']])) {
                    $matrix[$key]['items'][$itemPanelKey]['orig_qty'] =
                        ($matrix[$key]['items'][$itemPanelKey]['orig_qty'] ?? 0) + $addendumMap[$item['id']]['boc_orig_qty'];
                    $matrix[$key]['items'][$itemPanelKey]['diff_qty'] =
                        ($matrix[$key]['items'][$itemPanelKey]['diff_qty'] ?? 0) + $addendumMap[$item['id']]['boc_dif_qty'];
                } else {
                    $matrix[$key]['items'][$itemPanelKey]['orig_qty'] =
                        ($matrix[$key]['items'][$itemPanelKey]['orig_qty'] ?? 0) + $item['calculated_qty'] / $item['boc_qty'];
                }

                // If this item has a calculated quantity, add it to our tracking array
                if ($item['calculated_qty'] > 0) {
                    if (!in_array($item['boc_item_no'], $itemsWithValues)) {
                        $itemsWithValues[] = $item['boc_item_no'];
                    }
                }
            }

            $matrix[$key]['panels'][$item['boc_panel_name']] =
                $matrix[$key]['items'][$itemPanelKey]['calculated_qty'];
        }

        // Sort the items with values to maintain original order
        $itemNumbersWithQty = [];
        $panelNames = [];

        // Get all item numbers and panel names for those with values
        foreach ($allItems as $item) {
            if (in_array($item['boc_item_no'], $itemsWithValues)) {
                if (!in_array($item['boc_item_no'], $itemNumbersWithQty)) {
                    $itemNumbersWithQty[] = $item['boc_item_no'];
                }
                if (!in_array($item['boc_panel_name'], $panelNames) && !empty($item['boc_panel_name'])) {
                    $panelNames[] = $item['boc_panel_name'];
                }
            }
        }

        // Sort item numbers numerically
        usort($itemNumbersWithQty, function ($a, $b) {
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
                SELECT DISTINCT boc_qty 
                FROM item_boc_header 
                WHERE so_number = :so_number AND boc_item_no = :item_no
            ");
            $stmt->execute(['so_number' => $so_number, 'item_no' => $itemNo]);
            $qtyResult = $stmt->fetch(PDO::FETCH_ASSOC);
            $qty = $qtyResult ? $qtyResult['boc_qty'] : '-';

            // Set quantity
            $sheet->setCellValue($colLetter . '11', $qty);
            $sheet->getStyle($colLetter . '11')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle($colLetter . '11')->getFont()->setBold(true);

            // Find panel name for this item
            $stmt = $pdo->prepare("
                SELECT DISTINCT boc_panel_name 
                FROM item_boc_body b
                JOIN item_boc_header h ON b.header_id = h.id
                WHERE h.so_number = :so_number AND h.boc_item_no = :item_no
            ");
            $stmt->execute(['so_number' => $so_number, 'item_no' => $itemNo]);
            $panelResult = $stmt->fetch(PDO::FETCH_ASSOC);
            $panelName = $panelResult ? $panelResult['boc_panel_name'] : '';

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
        uasort($sortedMatrix, function ($a, $b) {
            $typeOrder = ['VCB', 'ACB', 'MCCB', 'MCB'];
            $aIndex = array_search($a['type'], $typeOrder);
            $bIndex = array_search($b['type'], $typeOrder);

            if ($aIndex !== false && $bIndex !== false)
                return $aIndex - $bIndex;
            if ($aIndex !== false)
                return -1;
            if ($bIndex !== false)
                return 1;
            return strcmp($a['type'], $b['type']);
        });

        // Populate the spreadsheet with data
        $rowNum = 13; // Start row for data
        $rowCount = 1; // Counter for NO. column

        foreach ($sortedMatrix as $item) {
            // Calculate row totals
            $rowTotal = array_reduce(array_values($item['items']), function ($sum, $itemData) {
                return $sum + $itemData['calculated_qty'];
            }, 0);

            // Calculate OLD TOTAL from orig_qty multiplied by item quantity in header
            $oldTotal = array_reduce(array_values($item['items']), function ($sum, $itemData) use ($itemColMap) {
                // Find the corresponding header item quantity for this item
                $itemNo = $itemData['item_no'];
                $headerQty = $itemData['qty'];

                // Calculate the old total by multiplying the original quantity by header quantity
                return $sum + ($itemData['orig_qty'] * $headerQty);
            }, 0);

            // Calculate total difference for ADDITIVE/DEDUCTIVE column
            $totalDiff = array_reduce(array_values($item['items']), function ($sum, $itemData) {
                return $sum + ($itemData['diff_qty'] ?? 0);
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

            $sheet->setCellValue('E' . $rowNum, $item['brand']); // BRAND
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
                $columnValue = '';

                // Find the calculated quantity for this item number
                foreach ($item['items'] as $itemData) {
                    if ($itemData['item_no'] === $itemNo) {
                        $columnValue = $itemData['calculated_qty'];
                        break;
                    }
                }

                $sheet->setCellValue($colLetter . $rowNum, $columnValue);
                $sheet->getStyle($colLetter . $rowNum)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle($colLetter . $rowNum)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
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
        $sheet->getColumnDimension('M')->setWidth(20);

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
            $sheet->getStyle('E' . $row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER); // BRAND
            $sheet->getStyle('F' . $row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER); // ADDITIVE/DEDUCTIVE
            $sheet->getStyle('G' . $row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER); // TOTAL (NEW)
            $sheet->getStyle('H' . $row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER); // TOTAL (OLD)
        }

        // Generate a suffix for the filename based on the existing pattern
        $stmt = $pdo->prepare("
            SELECT MAX(addendum_file_name) as last_file
            FROM boc_add_deduc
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
                    $num = (int) $numMatches[1];
                    $suffix = 'R' . ($num + 1);
                } else {
                    // Handle A-Q suffixes
                    $suffix = chr(ord($lastSuffix) + 1);
                }
            }
        }

        // Set the header to force download of the Excel file with dynamic filename
        $bocFileName = '';
        $stmt = $pdo->prepare("SELECT boc_file_name FROM item_boc_header WHERE so_number = :so_number LIMIT 1");
        $stmt->execute(['so_number' => $so_number]);
        $fileNameResult = $stmt->fetch(PDO::FETCH_ASSOC);

        // Freeze panes for the first 12 rows and column upto H
        $sheet->freezePane('I13');

        if ($fileNameResult && $fileNameResult['boc_file_name']) {
            $bocFileName = pathinfo($fileNameResult['boc_file_name'], PATHINFO_FILENAME);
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

?>