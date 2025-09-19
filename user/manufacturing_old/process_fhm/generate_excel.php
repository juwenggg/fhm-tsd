<?php
session_start();
date_default_timezone_set('Asia/Manila');
include("../../../connection/connection.php");

require '../../vendor/autoload.php'; // Load PhpSpreadsheet library

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

if (isset($_GET['so_number']) && isset($_GET['item_number'])) {
    $so_number = $_GET['so_number'];
    $item_number = $_GET['item_number'];

    $spreadsheet = new Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();

    // Get item ID and summary data
    $itemQuery = "SELECT item_id, qty FROM item WHERE so_number = ? AND item_number = ?";
    $stmt_item = $con->prepare($itemQuery);
    $stmt_item->bind_param("ss", $so_number, $item_number);
    $stmt_item->execute();
    $item_result = $stmt_item->get_result();
    $item_data = $item_result->fetch_assoc();
    $item_id = $item_data['item_id'];
    $overall_quantity = $item_data['qty'];

    // Get completed quantity
    $completedQuery = "SELECT SUM(qty_completed) as completed_qty FROM item_part_header WHERE item_id = ?";
    $stmt_completed = $con->prepare($completedQuery);
    $stmt_completed->bind_param("i", $item_id);
    $stmt_completed->execute();
    $completed_result = $stmt_completed->get_result();
    $completed_data = $completed_result->fetch_assoc();
    $quantity_completed = $completed_data['completed_qty'] ?? 0;

    // Calculate remaining quantity
    $remaining_quantity = $overall_quantity - $quantity_completed;

    // Enclosure calculation
    $encl_query = "
        SELECT 
            iph.id,
            iph.enc_type,
            iph.qty_completed,
            (SELECT COUNT(*) 
             FROM item_part_header 
             WHERE item_id = iph.item_id 
             AND id = iph.id 
             AND enc_type IS NOT NULL 
             AND enc_type != '') as header_encl_count
        FROM item_part_header iph
        WHERE iph.item_id = ?
        AND iph.enc_type IS NOT NULL 
        AND iph.enc_type != ''
    ";

    $stmt_encl = $con->prepare($encl_query);
    $stmt_encl->bind_param("i", $item_id);
    $stmt_encl->execute();
    $encl_result = $stmt_encl->get_result();

    $total_encl = 0;
    $encl_details = [];

    while ($encl_row = $encl_result->fetch_assoc()) {
        $current_encl = 0;
        if ($encl_row['qty_completed'] > 0) {
            $current_encl = $encl_row['qty_completed'] * $encl_row['header_encl_count'];
        } else {
            $current_encl = $encl_row['header_encl_count'];
        }
        $total_encl += $current_encl;

        $encl_details[] = [
            'enc_type' => $encl_row['enc_type'],
            'qty_completed' => $encl_row['qty_completed'],
            'encl_count' => $encl_row['header_encl_count'],
            'total' => $current_encl
        ];
    }

    // Add summary header
    $remaining_enclosures = $overall_quantity - $total_encl;

    // Change the header merge from A1:F1 to A1:G1
    $sheet->setCellValue('A1', 'MATERIAL LIST');
    $sheet->mergeCells('A1:G1');

    // Add the new column G2 for remaining enclosures
    $sheet->setCellValue('A2', "SO: $so_number");
    $sheet->setCellValue('B2', "Item No: $item_number");
    $sheet->setCellValue('C2', "Overall Quantity: $overall_quantity");
    $sheet->setCellValue('D2', "Sets Completed: $quantity_completed");
    $sheet->setCellValue('E2', "Remaining Quantity: $remaining_quantity");
    $sheet->setCellValue('F2', "Enclosure Created: $total_encl");
    $sheet->setCellValue('G2', "Remaining Enclosure: $remaining_enclosures");

    // Update the styles to include column G
    $titleStyle = [
        'font' => ['bold' => true, 'size' => 14],
        'alignment' => [
            'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
        ],
        'fill' => [
            'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
            'startColor' => ['rgb' => 'DDDDDD'],
        ],
    ];
    $sheet->getStyle('A1:G1')->applyFromArray($titleStyle);

    $summaryStyle = [
        'font' => ['bold' => true],
        'borders' => [
            'allBorders' => [
                'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
            ],
        ],
    ];
    $sheet->getStyle('A2:G2')->applyFromArray($summaryStyle);

    // Add empty row for spacing
    $sheet->setCellValue('A3', '');

    // Set table headers
    $sheet->setCellValue('A4', 'Category');
    $sheet->setCellValue('B4', 'Description');
    $sheet->setCellValue('C4', 'QTY Requirements');
    $sheet->setCellValue('D4', 'Total Requirements');
    $sheet->setCellValue('E4', 'Requirements Completed');
    $sheet->setCellValue('F4', 'Remaining');

    // Using prepared statements for security
    $query = "
        WITH CombinedRequirements AS (
            SELECT 
                ibb.boc_section AS category,
                ibb.boc_description AS description,
                SUM(ibb.boc_item_qty) AS combined_qty_requirements
            FROM 
                item_boc_header ibh
                JOIN item_boc_body ibb ON ibh.id = ibb.header_id
            WHERE 
                ibh.so_number = ? 
                AND ibh.boc_item_no = ?
                AND ibb.boc_type != 'ENCL'
                AND ibb.boc_brand NOT LIKE 'NEMA%'
            GROUP BY 
                ibb.boc_section,
                ibb.boc_description
        ),
        CompletedQuantities AS (
            SELECT 
                c.category,
                ipb.description,
                SUM(ipb.qty) as total_completed_qty,
                iph.qty_completed as set_qty
            FROM 
                item_part_body ipb
                JOIN item_part_header iph ON ipb.iph_id = iph.id
                JOIN item i ON iph.item_id = i.item_id
                JOIN item_category c ON ipb.category_id = c.id
            WHERE 
                i.so_number = ?
                AND i.item_number = ?
            GROUP BY 
                c.category,
                ipb.description
        )
        SELECT 
            cr.category,
            cr.description,
            cr.combined_qty_requirements AS qty_requirements,
            i.qty AS item_qty,
            COALESCE(cq.total_completed_qty, 0) AS comp_qty,
            (SELECT SUM(CASE WHEN iph.isEnclOnly != 0 THEN iph.qty_completed ELSE 0 END) 
             FROM item_part_header iph 
             WHERE iph.item_id = i.item_id) AS total_qty_completed,
            i.qty - (SELECT SUM(CASE WHEN iph.isEnclOnly != 0 THEN iph.qty_completed ELSE 0 END) 
                     FROM item_part_header iph 
                     WHERE iph.item_id = i.item_id) AS remaining_qty
        FROM 
            CombinedRequirements cr
            JOIN item i ON i.so_number = ? AND i.item_number = ?
            LEFT JOIN CompletedQuantities cq ON cr.category = cq.category AND cr.description = cq.description
        GROUP BY 
            cr.category,
            cr.description
        ORDER BY 
            cr.category,
            cr.description
    ";

    // Prepare and bind parameters
    $stmt = $con->prepare($query);
    $stmt->bind_param("ssssss", $so_number, $item_number, $so_number, $item_number, $so_number, $item_number);
    $stmt->execute();
    $result = $stmt->get_result();

    $rowNum = 5; // Start writing data from row 5 (after the header and summary)
    while ($row = $result->fetch_assoc()) {
        $total_requirements = $row['qty_requirements'] * $row['item_qty'];
        $remaining = $total_requirements - $row['comp_qty'];

        $sheet->getColumnDimension('A')->setWidth(13);
        $sheet->setCellValue('A' . $rowNum, $row['category']);
        $sheet->getColumnDimension('B')->setWidth(27.14);
        $sheet->setCellValue('B' . $rowNum, $row['description']);
        $sheet->setCellValue('C' . $rowNum, $row['qty_requirements']);
        $sheet->setCellValue('D' . $rowNum, $total_requirements);
        $sheet->setCellValue('E' . $rowNum, $row['comp_qty']);
        $sheet->setCellValue('F' . $rowNum, $remaining);
        $rowNum++;
    }

    // Apply formatting to table header row
    $headerStyle = [
        'font' => ['bold' => true],
        'fill' => [
            'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
            'startColor' => ['rgb' => 'CCCCCC'],
        ],
        'borders' => [
            'allBorders' => [
                'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
            ],
        ],
        'alignment' => [
            'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
        ],
    ];
    $sheet->getStyle('A4:F4')->applyFromArray($headerStyle);

    // Apply borders to all data cells
    $bordersStyle = [
        'borders' => [
            'allBorders' => [
                'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
            ],
        ],
    ];
    $sheet->getStyle('A4:F' . ($rowNum - 1))->applyFromArray($bordersStyle);

    foreach (range('A', 'G') as $col) {
        $sheet->getColumnDimension($col)->setAutoSize(true);
    }

    // Set filename
    $filename = "Material_List_SO_{$so_number}_Item_{$item_number}.xlsx";

    // Set headers for download
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    header('Cache-Control: max-age=0');

    $writer = new Xlsx($spreadsheet);
    $writer->save('php://output');
    exit;
}
?>