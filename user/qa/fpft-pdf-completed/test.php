<?php
session_start();
date_default_timezone_set('Asia/Manila');
include("../../../connection/connection.php");
include("fpdf.php");

$so_number = $_GET['so_number'];
$item_num = $_GET['item_number'];
$idNum = $_GET['id'];  // Change here to 'id' instead of 'idNum'
$fpft_id = $_GET['fpft_id'];

// First, get the FPFT number to use for all queries
$fpft_query = "
SELECT fpft_number 
FROM fpft_header 
WHERE id = '$idNum' 
LIMIT 1";

$fpft_result = mysqli_query($con, $fpft_query);
if ($fpft_result && mysqli_num_rows($fpft_result) > 0) {
    $fpft_data = mysqli_fetch_assoc($fpft_result);
    $control_number = $fpft_data['fpft_number'];

    // Create PDF
    $pdf = new FPDF('P', 'mm', 'A4');
    $pdf->AddPage();
    $pdf->AliasNbPages();

    // Store header data for all items
    $all_header_data = array();

    // Get all items associated with this SO and FPFT number
    $items_query = "
    SELECT DISTINCT i.item_number, i.item_id
    FROM so_number s
    JOIN item i ON s.so_number = i.so_number
    LEFT JOIN fpft_header iph ON i.item_id = iph.item_id
    WHERE s.so_number = '$so_number' AND fpft_number = '$control_number'
    ORDER BY CAST(i.item_number AS UNSIGNED) ASC
    ";

    $items_result = mysqli_query($con, $items_query);
    $row_count = 0;
    $MAX_ROWS_PER_PAGE = 30;
    $has_output = false;

    // Process each item
    while ($item = mysqli_fetch_assoc($items_result)) {
        $item_number = $item['item_number'];
        $item_id = $item['item_id'];

        // Check if this item has data in fpft_body
        $data_query = "
        SELECT COUNT(*) as data_count
        FROM fpft_header iph
        JOIN fpft_body ipb ON iph.id = ipb.fpft_header_id
        WHERE iph.item_id = '$item_id' AND iph.fpft_number = '$control_number'
        ";

        $data_result = mysqli_query($con, $data_query);
        $data_row = mysqli_fetch_assoc($data_result);
        $has_data = $data_row['data_count'] > 0;

        if ($has_data) {
            // This item has body data - use the query for items with data
            $query = "
            SELECT 
                s.so_number, i.item_number, c.category, qh.gen_remarks,
                CASE
                    WHEN ibb.boc_description IS NOT NULL THEN ibb.boc_description
                    ELSE ipb.description
                END AS ipb_description,
                CASE
                    WHEN ibb.boc_description IS NOT NULL THEN CONCAT(COALESCE(ibb.boc_item_qty, ''), ' ', COALESCE(ipb.uom, ''))
                    ELSE CONCAT(COALESCE(ipb.qty, ''), ' ', COALESCE(ipb.uom, ''))
                END AS desc_qty,
                ipb.uom AS uom, ipb.remarks, u.fullname, fpft_number, iph.enc_type, i.prod_line,
                i.panel_desc, i.qty, i.ium, iph.qty_completed, iph.id AS idNum, iph.date_prepared, 
                ipb.fpft_header_id, iph.isEnclOnly,
                qb.testing_status, qb.qty_received, qb.qty_required, fpft.fpft_actual
            FROM so_number s
            JOIN item i ON s.so_number = i.so_number
            JOIN fpft_header iph ON i.item_id = iph.item_id
            JOIN fpft_body ipb ON iph.id = ipb.fpft_header_id
            LEFT JOIN item_category c ON ipb.category_id = c.id 
            LEFT JOIN USER u ON iph.prepared_by = u.user_id 
            LEFT JOIN qa_header qh ON iph.id = qh.fpft_id
            LEFT JOIN qa_body qb ON qh.id = qb.qa_header_id AND ipb.material_id = qb.material_id
            LEFT JOIN (
                SELECT ibh.boc_item_no, ibb.boc_description, ibb.boc_section, ibb.boc_item_qty, ibb.header_id
                FROM item_boc_header ibh
                JOIN item_boc_body ibb ON ibh.id = ibb.header_id
            ) ibb ON i.item_number = ibb.boc_item_no 
                AND (ibb.boc_description = ipb.description OR ibb.boc_description IS NULL)
                AND (ibb.boc_section = c.category OR ibb.boc_section = 'Null' OR ibb.boc_section IS NULL)
            LEFT JOIN fpft ON iph.fpft_number = fpft.ctrl_num
            WHERE s.so_number = '$so_number' 
                AND i.item_number = '$item_number'
                AND fpft_number = '$control_number'
            GROUP BY s.so_number, i.item_number, ipb.description, ipb.id
            ORDER BY CAST(i.item_number AS UNSIGNED) ASC, ipb.id ASC
            ";

            $result = mysqli_query($con, $query);

            if ($result && mysqli_num_rows($result) > 0) {
                $has_output = true;
                $firstRow = true;
                $lastCategory = '';

                while ($data = mysqli_fetch_assoc($result)) {
                    // Process item with data
                    $idNum = $data['idNum'];
                    $headerIdFromBody = $data['fpft_header_id'];
                    $category = $data['category'] ?: '';
                    $description_ipb = $data['ipb_description'];
                    $control_number = $data['fpft_number'];
                    $user = $data['fullname'];
                    $enc_type = $data['enc_type'];
                    $pnlQty = $data['qty_completed'];
                    $ium = $data['ium'];
                    $pnlName = $data['prod_line'];
                    $pnlDesc = $data['panel_desc'];
                    $qty = $data['desc_qty'] ? ($data['desc_qty']) : '';
                    $itemQty = $data['qty'];
                    $uom = $data['uom'] ? $data['uom'] : '';
                    $remarks = $data['remarks'] ? $data['remarks'] : '';
                    $testing_status = $data['testing_status'] ? $data['testing_status'] : '';
                    $qty_received = $data['qty_received'] ? $data['qty_received'] : 0;
                    $qty = $data['desc_qty'] ? (float) ($data['desc_qty']) : 0;
                    $qty_received = $data['qty_received'] ? (float) ($data['qty_received']) : 0;
                    $qty_required = $data['qty_required'] ? (float) ($data['qty_required']) : 0;
                    $lacking = $qty_required - $qty_received;
                    $fpft_actual = $data['fpft_actual'] ? $data['fpft_actual'] : '';

                    // Modify gen_remarks with ENCLOSURE ONLY or ELEMENTS ONLY based on isEnclOnly
                    $gen_remarks = $data['gen_remarks'] ? $data['gen_remarks'] : '';
                    $isEnclOnly = $data['isEnclOnly'];

                    if ($isEnclOnly === '0') {
                        $gen_remarks = 'ENCLOSURE ONLY' . ($gen_remarks ? "\n" . $gen_remarks : '');
                    } elseif ($isEnclOnly === '1') {
                        $gen_remarks = 'ELEMENTS ONLY' . ($gen_remarks ? "\n" . $gen_remarks : '');
                    }

                    $job_number = $so_number . '-' . $item_number;
                    $date_prepared = $data['date_prepared'] ? date('m.d.Y', strtotime($data['date_prepared'])) : '';

                    // Store header data for this item
                    $header_data = array(
                        'job_number' => $job_number,
                        'pnlName' => $pnlName,
                        'pnlDesc' => $pnlDesc,
                        'itemQty' => $itemQty,
                        'ium' => $ium,
                        'gen_remarks' => $gen_remarks,
                        'enc_type' => $enc_type,
                        'pnlQty' => $pnlQty,
                        'fpft_actual' => $fpft_actual
                    );

                    // Function to print header - will be called on every page
                    static $printHeaderInvoked = false;
                    if (!$printHeaderInvoked) {
                        $printHeaderInvoked = true;
                        function printHeader($pdf, $header_data)
                        {
                            $pdf->SetFont("Arial", "B", 8);

                            // Split general_remarks if it exceeds 20 characters
                            $remarks_lines = wordwrap($header_data['gen_remarks'], 20, "\n", true);
                            $remarks_lines = explode("\n", $remarks_lines);

                            // Split enc_type if it exceeds 50 characters
                            $enc_type_lines = wordwrap($header_data['enc_type'], 50, "\n", true);
                            $enc_type_lines = explode("\n", $enc_type_lines);

                            // Print the header data
                            $pdf->Cell(26, 5, '', 1, 0, 'C');
                            $pdf->Cell(100, 5, '', 1, 0, 'C');
                            $pdf->Cell(25, 5, '', 1, 0, 'L');
                            $pdf->Cell(35, 5, '', 1, 0, 'L');
                            $pdf->Ln(5);

                            $pdf->SetFont("Arial", "B", 8);
                            $pdf->Cell(26, 5, $header_data['job_number'], 1, 0, 'C');
                            $pdf->Cell(100, 5, 'PANEL NAME: ' . $header_data['pnlName'], 1, 0, 'L');
                            $pdf->SetFont("Arial", "B", 9);
                            $pdf->Cell(25, 5, (empty($header_data['pnlQty']) ? '0' : $header_data['pnlQty']) . ' ' . $header_data['ium'] . ' out of ', 1, 0, 'C');

                            $first_line = array_shift($remarks_lines);
                            $pdf->Cell(35, 5, $first_line, 1, 0, 'C');
                            $pdf->Ln(5);

                            $pdf->SetFont("Arial", "B", 8);
                            $pdf->Cell(26, 5, '', 1, 0, 'L');
                            $pdf->Cell(100, 5, 'PANEL DESC: ' . $header_data['pnlDesc'], 1, 0, 'L');

                            if (!empty($remarks_lines)) {
                                $pdf->SetFont("Arial", "B", 9);
                                $pdf->Cell(25, 5, $header_data['itemQty'] . ' ' . $header_data['ium'], 1, 0, 'C');
                                $pdf->Cell(35, 5, array_shift($remarks_lines), 1, 0, 'C');
                            } else {
                                $pdf->SetFont("Arial", "B", 9);
                                $pdf->Cell(25, 5, $header_data['itemQty'] . ' ' . $header_data['ium'], 1, 0, 'C');
                                $pdf->Cell(35, 5, '', 1, 0, 'L');
                            }
                            $pdf->Ln(5);

                            $first_enc_line = array_shift($enc_type_lines);
                            $pdf->Cell(26, 5, '', 1, 0, 'L');
                            $pdf->Cell(100, 5, 'ENCL. TYPE: ' . $first_enc_line, 1, 0, 'L');

                            if (!empty($remarks_lines)) {
                                $pdf->Cell(25, 5, '', 1, 0, 'L');
                                $pdf->Cell(35, 5, array_shift($remarks_lines), 1, 1, 'C');
                            } else {
                                $pdf->Cell(25, 5, '', 1, 0, 'L');
                                $pdf->Cell(35, 5, '', 1, 1, 'L');
                            }

                            $pdf->Cell(26, 5, '', 1, 0, 'C');
                            $pdf->Cell(100, 5, '', 1, 0, 'C');
                            $pdf->Cell(25, 5, '', 1, 0, 'L');
                            $pdf->Cell(35, 5, '', 1, 0, 'L');
                            $pdf->Ln(5);

                            // Additional rows for remaining remarks or enc_type lines
                            while (!empty($remarks_lines) || !empty($enc_type_lines)) {
                                $pdf->Cell(26, 5, '', 1, 0, 'L');
                                $pdf->Cell(100, 5, !empty($enc_type_lines) ? array_shift($enc_type_lines) : '', 1, 0, 'L');
                                $pdf->Cell(25, 5, '', 1, 0, 'L');
                                $pdf->Cell(35, 5, !empty($remarks_lines) ? array_shift($remarks_lines) : '', 1, 0, 'C');
                                $pdf->Ln(5);
                            }

                            return 5 + max(count($remarks_lines), count($enc_type_lines)); // Return number of rows used
                        }
                    }

                    // Print the header data
                    if ($firstRow) {
                        // Calculate required rows for header
                        $header_rows = printHeader($pdf, $header_data);
                        $row_count += $header_rows;
                        $firstRow = false;
                    }

                    // Check if we need to add a page before printing a new category
                    if ($category !== $lastCategory) {
                        if ($row_count + 2 > $MAX_ROWS_PER_PAGE) {
                            $pdf->AddPage();
                            $row_count = 0;
                            // Print header again on new page
                            $header_rows = printHeader($pdf, $header_data);
                            $row_count += $header_rows;
                        }

                        // Print category header
                        $pdf->SetFont("Arial", "B", 10);
                        $pdf->Cell(26, 5, '', 1, 0, 'C');
                        $pdf->Cell(100, 5, strtoupper($category ?: ''), 1, 0, 'C');
                        $pdf->Cell(25, 5, '', 1, 0, 'L');
                        $pdf->Cell(35, 5, '', 1, 0, 'L');
                        $pdf->SetFont("Arial", "", 10);
                        $pdf->Ln(5);
                        $row_count++;

                        $lastCategory = $category;
                    } else {
                        $pdf->SetFont("Arial", "", 10);
                    }

                    // Check if we need a new page before printing item details
                    if ($row_count >= $MAX_ROWS_PER_PAGE) {
                        $pdf->AddPage();
                        $row_count = 0;
                        // Print header again on new page
                        $header_rows = printHeader($pdf, $header_data);
                        $row_count += $header_rows;

                        // Re-print category header if needed
                        if ($category !== '') {
                            $pdf->SetFont("Arial", "B", 10);
                            $pdf->Cell(26, 5, '', 1, 0, 'C');
                            $pdf->Cell(100, 5, strtoupper($category ?: ''), 1, 0, 'C');
                            $pdf->Cell(25, 5, '', 1, 0, 'L');
                            $pdf->Cell(35, 5, '', 1, 0, 'L');
                            $pdf->SetFont("Arial", "", 10);
                            $pdf->Ln(5);
                            $row_count++;
                        }
                    }

                    // Handle word wrap for ipb_description
                    $description_lines = [];
                    $max_description_length = 50;

                    if (strlen($description_ipb) > $max_description_length) {
                        $description_lines = explode("\n", wordwrap($description_ipb, $max_description_length, "\n", true));
                    } else {
                        $description_lines[] = $description_ipb;
                    }

                    // Handle word wrap for remarks
                    $remarks_lines = [];
                    $max_remark_length = 20;

                    if (strlen($remarks) > $max_remark_length) {
                        $remarks_lines = explode("\n", wordwrap($remarks, $max_remark_length, "\n", true));
                    } else {
                        $remarks_lines[] = $remarks;
                    }

                    // Print the item details for each line of description and remarks
                    $max_lines = max(count($description_lines), count($remarks_lines));
                    for ($i = 0; $i < $max_lines; $i++) {
                        // Check if we need a new page
                        if ($row_count >= $MAX_ROWS_PER_PAGE) {
                            $pdf->AddPage();
                            $row_count = 0;
                            // Print header again on new page
                            $header_rows = printHeader($pdf, $header_data);
                            $row_count += $header_rows;

                            // Re-print category header if needed
                            if ($category !== '') {
                                $pdf->SetFont("Arial", "B", 10);
                                $pdf->Cell(26, 5, '', 1, 0, 'C');
                                $pdf->Cell(100, 5, strtoupper($category ?: ''), 1, 0, 'C');
                                $pdf->Cell(25, 5, '', 1, 0, 'L');
                                $pdf->Cell(35, 5, '', 1, 0, 'L');
                                $pdf->SetFont("Arial", "", 10);
                                $pdf->Ln(5);
                                $row_count++;
                            }
                        }

                        $pdf->Cell(26, 5, '', 1, 0, 'C');
                        $pdf->Cell(100, 5, isset($description_lines[$i]) ? strtoupper($description_lines[$i]) : '', 1, 0, 'L');
                        $pdf->Cell(25, 5, $i == 0 ? $qty . ' ' . $uom : '', 1, 0, 'C');
                        $pdf->Cell(35, 5, isset($remarks_lines[$i]) ? $remarks_lines[$i] : '', 1, 0, 'C');

                        // Add testing status and lacking info
                        if ($i == 0 && $testing_status == 'PASSED') {
                            $x = $pdf->GetX();
                            $y = $pdf->GetY();
                            $pdf->Image('Logo/checkmark.png', $x + 4, $y - 0.5, 5);
                        } else if ($i == 0 && $lacking > 0) {
                            $pdf->Cell(15, 5, $lacking, 0, 0, 'C');
                        }

                        $pdf->Ln(5);
                        $row_count++;
                    }
                }
            }
        } else {
            function printHeader($pdf, $header_data)
            {
                $pdf->SetFont("Arial", "B", 8);

                // Split general_remarks if it exceeds 20 characters
                $remarks_lines = wordwrap($header_data['gen_remarks'], 20, "\n", true);
                $remarks_lines = explode("\n", $remarks_lines);

                // Split enc_type if it exceeds 50 characters
                $enc_type_lines = wordwrap($header_data['enc_type'], 50, "\n", true);
                $enc_type_lines = explode("\n", $enc_type_lines);

                // Print the header data
                $pdf->Cell(26, 5, '', 1, 0, 'C');
                $pdf->Cell(100, 5, '', 1, 0, 'C');
                $pdf->Cell(25, 5, '', 1, 0, 'L');
                $pdf->Cell(35, 5, '', 1, 0, 'L');
                $pdf->Ln(5);

                $pdf->SetFont("Arial", "B", 8);
                $pdf->Cell(26, 5, $header_data['job_number'], 1, 0, 'C');
                $pdf->Cell(100, 5, 'PANEL NAME: ' . $header_data['pnlName'], 1, 0, 'L');
                $pdf->SetFont("Arial", "B", 9);
                $pdf->Cell(25, 5, $header_data['pnlQty'] . ' ' . $header_data['ium'] . ' out of ', 1, 0, 'C');

                $first_line = array_shift($remarks_lines);
                $pdf->Cell(35, 5, $first_line, 1, 0, 'C');
                $pdf->Ln(5);

                $pdf->SetFont("Arial", "B", 8);
                $pdf->Cell(26, 5, '', 1, 0, 'L');
                $pdf->Cell(100, 5, 'PANEL DESC: ' . $header_data['pnlDesc'], 1, 0, 'L');

                if (!empty($remarks_lines)) {
                    $pdf->SetFont("Arial", "B", 9);
                    $pdf->Cell(25, 5, $header_data['itemQty'] . ' ' . $header_data['ium'], 1, 0, 'C');
                    $pdf->Cell(35, 5, array_shift($remarks_lines), 1, 0, 'C');
                } else {
                    $pdf->SetFont("Arial", "B", 9);
                    $pdf->Cell(25, 5, $header_data['itemQty'] . ' ' . $header_data['ium'], 1, 0, 'C');
                    $pdf->Cell(35, 5, '', 1, 0, 'L');
                }
                $pdf->Ln(5);

                $first_enc_line = array_shift($enc_type_lines);
                $pdf->Cell(26, 5, '', 1, 0, 'L');
                $pdf->Cell(100, 5, 'ENCL. TYPE: ' . $first_enc_line, 1, 0, 'L');

                if (!empty($remarks_lines)) {
                    $pdf->Cell(25, 5, '', 1, 0, 'L');
                    $pdf->Cell(35, 5, array_shift($remarks_lines), 1, 1, 'C');
                } else {
                    $pdf->Cell(25, 5, '', 1, 0, 'L');
                    $pdf->Cell(35, 5, '', 1, 1, 'L');
                }

                $pdf->Cell(26, 5, '', 1, 0, 'C');
                $pdf->Cell(100, 5, '', 1, 0, 'C');
                $pdf->Cell(25, 5, '', 1, 0, 'L');
                $pdf->Cell(35, 5, '', 1, 0, 'L');
                $pdf->Ln(5);

                // Additional rows for remaining remarks or enc_type lines
                while (!empty($remarks_lines) || !empty($enc_type_lines)) {
                    $pdf->Cell(26, 5, '', 1, 0, 'L');
                    $pdf->Cell(100, 5, !empty($enc_type_lines) ? array_shift($enc_type_lines) : '', 1, 0, 'L');
                    $pdf->Cell(25, 5, '', 1, 0, 'L');
                    $pdf->Cell(35, 5, !empty($remarks_lines) ? array_shift($remarks_lines) : '', 1, 0, 'C');
                    $pdf->Ln(5);
                }

                return 5 + max(count($remarks_lines), count($enc_type_lines)); // Return number of rows used
            }

            // This item doesn't have body data - print only the header information
            $header_query = "
            SELECT DISTINCT
                s.so_number, i.item_number, 
                i.prod_line, i.panel_desc, i.qty, i.ium, 
                iph.qty_completed, iph.id AS idNum, iph.date_prepared, 
                iph.fpft_number, iph.enc_type, qh.gen_remarks, iph.isEnclOnly
            FROM so_number s
            JOIN item i ON s.so_number = i.so_number
            LEFT JOIN fpft_header iph ON i.item_id = iph.item_id
            LEFT JOIN qa_header qh ON iph.id = qh.fpft_id
            WHERE s.so_number = '$so_number' 
                AND i.item_number = '$item_number'
                AND iph.fpft_number = '$control_number'
            LIMIT 1
            ";

            $header_result = mysqli_query($con, $header_query);

            if ($header_result && mysqli_num_rows($header_result) > 0) {
                $has_output = true;
                $header_data = mysqli_fetch_assoc($header_result);

                // Check if we need a new page
                if ($row_count + 7 > $MAX_ROWS_PER_PAGE) {
                    $pdf->AddPage();
                    $row_count = 0;
                }

                $job_number = $so_number . '-' . $header_data['item_number'];
                $pnlName = $header_data['prod_line'];
                $pnlDesc = $header_data['panel_desc'];
                $itemQty = $header_data['qty'];
                $ium = $header_data['ium'];

                // Modify gen_remarks with ENCLOSURE ONLY or ELEMENTS ONLY based on isEnclOnly
                $gen_remarks = $header_data['gen_remarks'] ? $header_data['gen_remarks'] : '';
                $isEnclOnly = $header_data['isEnclOnly'];

                if ($isEnclOnly === '0') {
                    $gen_remarks = 'ENCLOSURE ONLY ' . ($gen_remarks ? "\n" . $gen_remarks : '');
                } elseif ($isEnclOnly === '1') {
                    $gen_remarks = 'ELEMENTS ONLY ' . ($gen_remarks ? "\n" . $gen_remarks : '');
                }

                $enc_type = $header_data['enc_type'];
                $date_prepared = $header_data['date_prepared'] ? date('m.d.Y', strtotime($header_data['date_prepared'])) : '';
                $control_number = $header_data['fpft_number'];
                $pnlQty = $header_data['qty_completed'];

                // Store header data for this item
                $header_data = array(
                    'job_number' => $job_number,
                    'pnlName' => $pnlName,
                    'pnlDesc' => $pnlDesc,
                    'itemQty' => $itemQty,
                    'ium' => $ium,
                    'gen_remarks' => $gen_remarks,
                    'enc_type' => $enc_type,
                    'pnlQty' => $pnlQty
                );

                // Print header using our function
                $header_rows = printHeader($pdf, $header_data);
                $row_count += $header_rows;

                // Add a blank row after header
                $pdf->Cell(26, 5, '', 1, 0, 'C');
                $pdf->Cell(100, 5, '', 1, 0, 'C');
                $pdf->Cell(25, 5, '', 1, 0, 'L');
                $pdf->Cell(35, 5, '', 1, 0, 'L');
                $pdf->SetFont("Arial", "", 10);
                $pdf->Ln(5);
                $row_count++;

                // Add a message indicating no data for this item (optional)
                $pdf->SetFont("Arial", "I", 8);
                $pdf->Cell(26, 5, '', 1, 0, 'C');
                $pdf->Cell(100, 5, '', 1, 0, 'C');
                $pdf->Cell(25, 5, '', 1, 0, 'C');
                $pdf->Cell(35, 5, '', 1, 0, 'C');
                $pdf->Ln(5);
                $row_count++;
                $pdf->SetFont("Arial", "", 10);
            }
        }
    }

    // If no data was found at all
    if (!$has_output) {
        $pdf->SetFont("Arial", "I", 10);
        $pdf->Cell(0, 10, 'No data found for SO Number: ' . $so_number . ' and Control Number: ' . $control_number, 0, 1, 'C');
    }

    // Output the PDF
    $pdf->Output('I', $date_prepared . '-' . $control_number . '.pdf');
} else {
    echo "Could not retrieve FPFT number for the given ID.";
}
?>