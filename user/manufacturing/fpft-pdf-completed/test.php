<?php
session_start();
date_default_timezone_set('Asia/Manila');
include("../../../connection/connection.php");
include("fpdf.php");

$so_number = $_GET['so_number'];
$item_num = $_GET['item_number'];
$idNum = $_GET['id'];  // Change here to 'id' instead of 'idNum'
$fpft_id = $_GET['fpft_id'];

$query = "
SELECT DISTINCT
    s.so_number, i.item_number, c.category, 
    ipb.description AS ipb_description, ipb.qty AS desc_qty, ipb.uom, 
    ipb.remarks, u.fullname, fpft_number, iph.enc_type, i.prod_line,
    i.panel_desc, i.qty, i.ium, iph.qty_completed, iph.id AS idNum, iph.date_prepared, 
    ipb.fpft_header_id, iph.remarks AS gen_remarks, ipb.comp_status
FROM so_number s
LEFT JOIN item i ON s.so_number = i.so_number
LEFT JOIN fpft_header iph ON i.item_id = iph.item_id
LEFT JOIN fpft_body ipb ON iph.item_id = ipb.item_id
LEFT JOIN item_category c ON ipb.category_id = c.id 
LEFT JOIN USER u ON iph.prepared_by = u.user_id 
WHERE s.so_number = '$so_number' AND i.item_number = '$item_num' AND iph.id = '$idNum' AND ipb.fpft_header_id = '$idNum' AND ipb.fpft_id = '$fpft_id'
ORDER BY ipb.id ASC;
";

$result = mysqli_query($con, $query);
if ($result && mysqli_num_rows($result) > 0) {
    $image = "Logo/FUJI-HAYA LOGO [2.5k pix] (1).png";
    $pdf = new FPDF('P', 'mm', 'A4');
    $pdf->AddPage();
    $pdf->AliasNbPages();

    $firstRow = true;
    $row_count = 0;
    $lastCategory = '';  // Track the last printed category

    while ($data = mysqli_fetch_assoc($result)) {
        $idNum = $data['idNum'];
        $headerIdFromBody = $data['fpft_header_id'];
        $item_number = $data['item_number'];
        $category = $data['category'] ?: '';  // If category is null or empty, set it to an empty string
        $description_ipb = $data['ipb_description'];
        $control_number = $data['fpft_number'];
        $user = $data['fullname'];
        $enc_type = $data['enc_type'];
        $pnlQty = $data['qty_completed'];
        $ium = $data['ium'];
        $pnlName = $data['prod_line'];
        $pnlDesc = $data['panel_desc'];
        $qty = $data['desc_qty'] ? ($data['desc_qty'] / $data['qty_completed']) : '';
        $uom = $data['uom'] ? $data['uom'] : '';
        $remarks = $data['remarks'] ? $data['remarks'] : '';
        $gen_remarks = $data['gen_remarks'] ? $data['gen_remarks'] : '';
        $job_number = $so_number . '-' . $item_number;
        $date_prepared = $data['date_prepared'] ? date('m.d.Y', strtotime($data['date_prepared'])) : '';
        $comp_status = $data['comp_status'] ? $data['comp_status'] : '';

        // Check if we need to add a page before printing a new category
        $pageNo = $pdf->PageNo();
        $limit = ($pageNo == 1 && !empty($gen_remarks)) ? 17 : 26;
        $remaining_rows = $limit - $row_count;

        // Assume category header + 1 description needs at least 2 rows
        $rows_needed_for_category = 2;

        if ($category !== $lastCategory) {
            if ($remaining_rows < $rows_needed_for_category) {
                $pdf->AddPage();
                $row_count = 0;
            }

            // Print category header
            $pdf->SetFont("Arial", "B", 10);
            $pdf->Cell(26, 5, '', 1, 0, 'C');
            $pdf->Cell(100, 5, strtoupper($category ?: ''), 1, 0, 'C');
            $pdf->Cell(25, 5, '', 1, 0, 'L');
            $pdf->Cell(35, 5, '', 1, 0, 'L');
            $pdf->SetFont("Arial", "", 10);
            $pdf->Ln(5);

            $lastCategory = $category;
            $row_count += 1;
        }

        // Handle word wrap for ipb_description
        $description_lines = [];
        $max_description_length = 50;  // Set the max length to 50 characters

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
        foreach ($description_lines as $desc_index => $desc_line) {
            foreach ($remarks_lines as $remarks_index => $remark_line) {
                if ($row_count >= $limit) {
                    $pdf->AddPage();
                    $row_count = 0;
                }

                // Print the description and remarks
                if ($desc_index == 0 && $remarks_index == 0) {
                    $pdf->Cell(26, 5, '', 1, 0, 'C');
                    $pdf->Cell(100, 5, strtoupper($desc_line), 1, 0, 'L'); // ipb_description wrapped
                    $pdf->Cell(25, 5, $qty . ' ' . $uom, 1, 0, 'C');
                    $pdf->Cell(35, 5, $remark_line, 1, 0, 'C'); // First line of remarks
                    if ($comp_status == 'completed') {
                        $x = $pdf->GetX();
                        $y = $pdf->GetY();
                        $pdf->Image('Logo/checkmark.png', $x + 5, $y, 5);
                    } else {
                        $pdf->Cell(15, 5, $comp_status, 0, 0, 'C');
                    }
                } else {
                    $pdf->Cell(26, 5, '', 1, 0, 'C');
                    $pdf->Cell(100, 5, $desc_index > 0 ? strtoupper($desc_line) : '', 1, 0, 'L');
                    $pdf->Cell(25, 5, '', 1, 0, 'C');
                    $pdf->Cell(35, 5, $remarks_index > 0 ? $remark_line : '', 1, 0, 'C');
                    if ($comp_status == 'completed') {
                        $x = $pdf->GetX();
                        $y = $pdf->GetY();
                        $pdf->Image('Logo/checkmark.png', $x + 5, $y, 5);
                    } else {
                        $pdf->Cell(15, 5, $comp_status, 0, 0, 'C');
                    }
                }

                $pdf->Ln(5);
                $row_count += 1;
            }
        }
    }
    $pdf->Output('I', $date_prepared . '-' . $control_number);
}
?>