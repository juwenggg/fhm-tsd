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
?>