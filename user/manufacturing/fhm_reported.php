<?php
session_start();
include("../../connection/connection.php");
if (isset($_SESSION['username']) && $_SESSION['department'] == "mfg" || $_SESSION['department'] == "spro" || $_SESSION['department'] == "gpro") {
    include('include/functions.php');

    ?>

    <!DOCTYPE html>
    <html lang="en">

    <head>
        <title>Fujihaya</title>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <link rel="stylesheet" href="css/bootstrap.min.css" />
        <link rel="stylesheet" href="css/bootstrap-responsive.min.css" />

        <link rel="stylesheet" href="css/uniform.css" />
        <link rel="stylesheet" href="css/select2.css" />
        <link rel="stylesheet" href="css/matrix-style.css" />
        <link rel="stylesheet" href="css/matrix-media.css" />
        <link href="font-awesome/css/font-awesome.css" rel="stylesheet" />
        <!--downloaded package ni swal alerts -->
        <link rel="stylesheet" href="../sweetalert2/sweetalert2.min.css">
        <script src="../sweetalert2/sweetalert2.all.min.js"></script>



        <!--for autocomplete jquery + ui -->
        <link rel="stylesheet" href="https://code.jquery.com/ui/1.14.0/themes/base/jquery-ui.css">
        <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
        <script src="https://code.jquery.com/ui/1.14.0/jquery-ui.js"></script>

        <!---AG GRID --->
    <script src="https://unpkg.com/ag-grid-community/dist/ag-grid-community.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/ag-grid-community/dist/ag-grid-community.min.js"></script>
    <!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/ag-grid/32.2.2/ag-grid-community.js" ></script>-->
        <!--this is for the tabulator-->
        <!--		<script src="https://cdn.jsdelivr.net/npm/tabulator-tables@4.9.3/dist/js/tabulator.min.js"></script>
        <link href="https://cdn.jsdelivr.net/npm/tabulator-tables@4.9.3/dist/css/bulma/tabulator_bulma.min.css" rel="stylesheet">
-->
        <!---->
        <style type="text/css">
            #table-form {
                height: 400px;
                width: 100%;
            }

            /** AG GRID FOR THE PART OF AUTOCOMPLETE **/
            .ag-input {
                width: 100%;
                height: 130% !important;
                /* not exactly sure here */
            }

            /* THIS CHECKER IF NOT OPACITY WILL SHOW 2 CHECKBOX BECAUSE OF ANOTHER CSS */
            #table-form .checker {
                opacity: 0;
            }

            .checker {
                opacity: 1;
            }

            .ag-range-selection-border-style {
                background: green !important;
            }

            #selected-so,
            #partial-radio {
                margin: 1%;
            }

            #form1 {
                margin: 3px;
                margin-left: 46%;
                width: 400px;
            }
        </style>

    </head>

    <body>

        <!--Header-part-->
        <div id="header">
            <h1></h1>
        </div>
        <!--close-Header-part-->


        <!--top-Header-menu-->

        <?php
        include("include/header.php");

        ?>
        <!--close-top-Header-menu-->

        <!--sidebar-menu-->
        <?php
        include("include/sidebar.php");

        ?>
        <!--sidebar-menu-->

        <!--main-container-part-->
        <!--main-container-part-->
        <div id="content">
            <!--breadcrumbs-->
            <div id="content-header">
                <?php include("include/home.php") ?>
            </div>

            <!--End-breadcrumbs-->

            <!--Container for both tables-->
            <div class="container-fluid">
                <div class="row-fluid">
                    <div class="widget-box">
                        <div class="widget-title">
                            <span class="icon"><i class="icon-th"></i></span>
                            <h5>Missing Materials</h5>
                        </div>
                        <div class="widget-content nopadding">
                            <table class="table table-bordered data-table">
                                <thead>
                                    <tr>
                                        <th style="text-align: center;">SO Number</th>
                                        <th style="text-align: center;">Item Number</th>
                                        <th style="text-align: center;">FPFT Number</th>
                                        <th>Category</th>
                                        <th>Description</th>
                                        <th style="text-align: center;">Quantity</th>
                                        <th>Remarks</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    // Query for table data
                                    $query = "
                                    SELECT 
                                        qa_header.so_number,
                                        item.item_number,
                                        item_category.category,
                                        mm.description,
                                        mm.qty,
                                        mm.remarks,
                                        IF(u.department = 'GPRO', 
                                        CONCAT('G-', fpft_header.fpft_number), 
                                        CONCAT('S-', fpft_header.fpft_number)) AS fpft_number,
                                        qa_header.report_to,
                                        qa_header.id,
                                        fpft_header.fpft_number AS ctrl_num
                                    FROM 
                                        missing_materials AS mm
                                    LEFT JOIN 
                                        item ON mm.item_id = item.item_id
                                    LEFT JOIN 
                                        item_category ON mm.category_id = item_category.id
                                    LEFT JOIN 
                                        qa_header ON mm.qa_header_id = qa_header.id
                                    LEFT JOIN 
                                        fpft_header ON qa_header.fpft_id = fpft_header.id
                                    LEFT JOIN 
                                        user AS u ON fpft_header.prepared_by = u.user_id
                                        WHERE 
                                            qa_header.status = 'FOR_CHECKING'
                                            AND qa_header.report_to = '1'
                                            AND mm.qa_header_id IN (
                                                SELECT id FROM qa_header WHERE fpft_id IN (
                                                    SELECT id FROM fpft_header
                                                    )
                                            )
                                        ORDER BY 
                                            mm.id DESC;
                                    ";

                                    $result = mysqli_query($con, $query);

                                    if (mysqli_num_rows($result) > 0) {
                                        while ($row = mysqli_fetch_assoc($result)) {
                                            $so_number = $row['so_number'];
                                            $item_number = $row['item_number'];
                                            $category = $row['category'];
                                            $description = $row['description'];
                                            $qty = $row['qty'];
                                            $remarks = $row['remarks'];

                                            echo "<tr class='data-row' data-so-number='{$so_number}'>";
                                            echo "<td style='text-align: center;'>{$so_number}</td>";
                                            echo "<td style='text-align: center;'>{$item_number}</td>";
                                            echo "<td style='text-align: center;'>{$row['fpft_number']}</td>";
                                            echo "<td>{$category}</td>";
                                            echo "<td>{$description}</td>";
                                            echo "<td style='color:red; text-align: center;'>{$qty}</td>";
                                            echo "<td>{$remarks}</td>";
                                            echo "</tr>";
                                        }
                                    } else {
                                        echo "<tr><td colspan='8' style='text-align:center;'>No missing items found for this SO and item number</td></tr>";
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="row-fluid">
                    <div class="widget-box">
                        <div class="widget-title">
                            <span class="icon"><i class="icon-th"></i></span>
                            <h5>Lacking Materials</h5>
                        </div>
                        <div class="widget-content nopadding">
                            <table class="table table-bordered data-table">
                                <thead>
                                    <tr>
                                        <th style="text-align: center;">SO Number</th>
                                        <th style="text-align: center;">Item Number</th>
                                        <th style="text-align: center;">FPFT Number</th>
                                        <th>Category</th>
                                        <th>Description</th>
                                        <th style="text-align: center;">Quantity Required</th>
                                        <th style="text-align: center;">Quantity Received</th>
                                        <th style="text-align: center;">Lacking Quantity</th>
                                        <th style="text-align: center;">Date Reported</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    // Query for items with PASSED WITH LACKING status
                                    $query = "
                                        SELECT 
                                            i.so_number AS so_number,
                                            i.item_number AS item_number,
                                            iph.fpft_number AS control_number,
                                            ic.category AS category,
                                            ipb.description AS description,
                                            qb.qty_received AS quantity_received,
                                            (qb.qty_required - qb.qty_received) AS lacking_quantity,
                                            IF(u.department = 'GPRO', 
                                            CONCAT('G-', iph.fpft_number), 
                                            CONCAT('S-', iph.fpft_number)) AS fpft_number,
                                            ipb.qty AS quantity_required,
                                            qh.date_reported
                                        FROM 
                                            fpft_body ipb
                                            LEFT JOIN qa_body qb ON ipb.material_id = qb.material_id
                                            JOIN qa_header qh ON qb.qa_header_id = qh.id
                                            JOIN fpft_header iph ON qh.fpft_id = iph.id
                                            LEFT JOIN item_category ic ON ipb.category_id = ic.id
                                            JOIN item i ON iph.item_id = i.item_id
                                            LEFT JOIN user AS u ON iph.prepared_by = u.user_id
                                        WHERE 
                                            qb.testing_status = 'PASSED WITH LACKING'
                                            AND qh.report_to = '1'
                                            AND (qb.qty_required - qb.qty_received) != 0
                                        ORDER BY 
                                            qh.id DESC;
                                        ";

                                    $result = mysqli_query($con, $query);

                                    if (mysqli_num_rows($result) > 0) {
                                        while ($row = mysqli_fetch_assoc($result)) {
                                            $so_number = $row['so_number'];
                                            $item_number = $row['item_number'];
                                            $fpft_number = $row['fpft_number'];
                                            $category = $row['category'];
                                            $description = $row['description'];
                                            $quantity_received = $row['quantity_received'];
                                            $lacking_quantity = $row['lacking_quantity'];
                                            $quantity_required = $row['quantity_required'];

                                            echo "<tr class='data-row' data-so-number='{$so_number}'>";
                                            echo "<td style='text-align: center;'>{$so_number}</td>";
                                            echo "<td style='text-align: center;'>{$item_number}</td>";
                                            echo "<td style='text-align: center;'>{$fpft_number}</td>";
                                            echo "<td>{$category}</td>";
                                            echo "<td>{$description}</td>";
                                            echo "<td style='text-align: center; color:green;'>{$quantity_required}</td>";
                                            echo "<td style='color:orange; text-align: center;'>{$quantity_received}</td>";
                                            echo "<td style='color:red; text-align: center;'>{$lacking_quantity}</td>";
                                            echo "<td style='text-align: center;'>".date('m/d/Y', strtotime($row['date_reported']))."</td>";
                                            echo "</tr>";
                                        }
                                    } else {
                                        echo "<tr><td colspan='8' style='text-align:center;'>No items with WITH LACKING status found</td></tr>";
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!--end-main-container-part-->

        <!--Footer-part-->

        <div class="row-fluid">
            <div id="footer" class="span12"><a href="#">Fujihaya Electric </a> </div>
        </div>
        

        <!--end-Footer-part-->
        <script src="js/jquery.uniform.js"></script>
        <script src="js/jquery.min.js"></script> <!-- -->
        <script src="js/jquery.ui.custom.js"></script>
        <script src="js/bootstrap.min.js"></script>
        <script src="js/jquery.uniform.js"></script>
        <script src="js/select2.min.js"></script>
        <script src="js/jquery.dataTables.min.js"></script>
        <script src="js/matrix.js"></script>
        <script src="js/matrix.tables.js"></script>
        <script src="js/notification.js"></script>
        <script src="js/main_viewing.js"></script>

        <?php

} else {
    header("location:../index.php");
}
?>

</body>

</html>