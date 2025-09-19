<?php
session_start();
include("../../../connection/connection.php");
if (isset($_SESSION['username']) && $_SESSION['department'] == "accounting") {
    if (isset($_GET['so_number'])) {

        $so_number = $_GET['so_number'];

?>


        <link rel="stylesheet" href="css/bootstrap.min.css" />
        <link rel="stylesheet" href="css/bootstrap-responsive.min.css" />

        <link rel="stylesheet" href="css/matrix-style.css" />
        <link rel="stylesheet" href="css/matrix-media.css" />
        <link href="font-awesome/css/font-awesome.css" rel="stylesheet" />

        <h2>SO NUMBER: <?php echo $so_number ?></h2>
        <table id="trans" class="table table-bordered">
        <thead>
                <tr>
                    <th>ITEM NUMBER</th>
                    <th>PROJECT NAME</th>
                    <th>CUSTOMER NAME</th>
                    <th>QTY</th>
                    <th>UNIT PRICE</th>
                    <th>TOTAL PRICE</th>
                    <th style="background-color:#87d37c">QTY DELIVERED</th>
                    <th style="background-color:#87d37c">FOR BILLING</th>
                    <th style="background-color:#87d37c">BILLED</th>
                    <th style="background-color:#87d37c">FINAL BILLED</th>
                    <th style="background-color:#87d37c">PROFORMA BILLED</th>
                    <th style="background-color:#87d37c;">DR NUMBERS</th>
                    <th style="background-color:#87d37c;">VIEW BILLING</th>
                </tr>
            </thead>
            <tbody>
                <?php
                /*  SELECT 
                            md.`so_number`,
                            md.`item_number`,
                            md.`dr_number`,
                            s.`prject_name`,
                            s.`cust_name`,
                            SUM(md.`qty`) AS qty_delivered,
                            i.`qty`,
                            i.`unit_price`,
                            i.`qty`*i.`unit_price` AS total_price,
                            i.`panel_desc`,
                            i.`prod_line`,
                            mt.category_name ,
                            SUM(md.`qty` * i.unit_price) AS for_billing,
                            IFNULL(b.total_billed, 0) AS total_billed,
                            IFNULL(b.final_billed, 0) AS final_billed,
                            IFNULL(b.proforma_billed, 0) AS proforma_billed
                        FROM
                        merchandising_dr md 
                        LEFT JOIN item i 
                            ON md.`so_number` = i.`so_number` 
                            AND md.`item_number` = i.`item_number` 
                        LEFT JOIN so_number s 
                            ON md.`so_number` = s.`so_number` 
                        LEFT JOIN 
                            (SELECT 
                            mt.`so_number`,
                            mt.`item_number`,
                            cl.`category_name` 
                            FROM
                            merchandising_task mt 
                            LEFT JOIN category_lvl cl 
                                ON mt.`Category_Id` = cl.`categoryID` 
                            GROUP BY mt.`so_number`,
                            mt.`item_number`) mt 
                            ON md.`so_number` = mt.so_number 
                            AND md.`item_number` = mt.item_number
                        LEFT JOIN 
                                        (SELECT 
                            mb.`so_number`,
                            mb.`item_number`,
                            mb.`dr_number`,
                            SUM(IF(mb.`billing_type` = 'final', mb.`amount`,0)) AS final_billed,
                            SUM(IF(mb.`billing_type` = 'proforma', mb.`amount`,0)) AS proforma_billed,
                            SUM(mb.`amount`) AS total_billed
                            FROM
                            mer_billing mb 
                            GROUP BY mb.`so_number`, mb.`item_number`, mb.`dr_number`) AS b 
                            ON  md.`item_number` = b.item_number AND md.`dr_number` = b.dr_number
                        WHERE md.`is_delivered` = 1 
                        AND i.`status` = 'pending' 
                        AND s.`status` = 'pending' 
                        AND md.`so_number` = '$so_number' 
                        GROUP BY md.`so_number`,
                        md.`item_number`  */
                $sql = "
                            SELECT 
                            md.`so_number`,
                            md.`item_number`,
                            md.`dr_number`,
                            s.`prject_name`,
                            s.`cust_name`,
                            SUM(md.`qty`) AS qty_delivered,
                            i.`qty`,
                            i.`unit_price`,
                            i.`qty`*i.`unit_price` AS total_price,
                            i.`panel_desc`,
                            i.`prod_line`,
                            mt.category_name ,
                            SUM(md.`qty` * i.unit_price) AS for_billing,
                            IFNULL(b.total_billed, 0) AS total_billed,
                            IFNULL(b.final_billed, 0) AS final_billed,
                            IFNULL(b.proforma_billed, 0) AS proforma_billed
                        FROM
                        merchandising_dr md 
                        LEFT JOIN item i 
                            ON md.`so_number` = i.`so_number` 
                            AND md.`item_number` = i.`item_number` 
                        LEFT JOIN so_number s 
                            ON md.`so_number` = s.`so_number` 
                        LEFT JOIN 
                            (SELECT 
                            mt.`so_number`,
                            mt.`item_number`,
                            cl.`category_name` 
                            FROM
                            merchandising_task mt 
                            LEFT JOIN category_lvl cl 
                                ON mt.`Category_Id` = cl.`categoryID` 
                            GROUP BY mt.`so_number`,
                            mt.`item_number`) mt 
                            ON md.`so_number` = mt.so_number 
                            AND md.`item_number` = mt.item_number
                        LEFT JOIN 
                            (SELECT 
                            dr.so_number,
                            dr.item_number,
                            dr.dr_number,
                            SUM(IF(mb.`billing_type` = 'final', mb.`amount`,0)) AS final_billed,
                            SUM(IF(mb.`billing_type` = 'proforma', mb.`amount`,0)) AS proforma_billed,
                            SUM(mb.`amount`) AS total_billed
                            FROM merchandising_dr dr
                            LEFT JOIN mer_billing mb ON dr.so_number = mb.so_number AND dr.item_number = mb.item_number AND dr.item_number = mb.item_number
                            GROUP BY dr.item_number, dr.dr_number) AS b 
                            ON  md.`item_number` = b.item_number AND md.`dr_number` = b.dr_number
                        WHERE md.`is_delivered` = 1 
                        AND i.`status` = 'pending' 
                        AND s.`status` = 'pending' 
                        AND md.`so_number` = '$so_number'
                        GROUP BY md.`so_number`,
                        md.`item_number` 
                        ";
                $result = $con->query($sql);
                if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            $item_number = $row['item_number'];
                          //  $_SESSION['item_number'] = $item_number;
                    ?>
                        <tr id="trans<?php echo $i; ?>">
                            <td><?php echo $row['item_number']//2 ?></td>
                            <td><?php echo $row['cust_name']//4 ?></td>
                            <td><?php echo $row['prject_name']//5 ?></td>
                            <td><?php echo $row['qty']//6 ?></td>
                            <td><?php echo number_format($row['unit_price'], 2)//7 ?></td>
                            <td><?php echo number_format($row['total_price'], 2)//8 ?></td>
                            <td style="background-color:#87d37c"><?php echo $row['qty_delivered']//9 ?></td>
                            <td style="background-color:#87d37c"><?php echo number_format($row['for_billing'], 2) ?></td>
                            <td style="background-color:#87d37c"><?php echo number_format($row['total_billed'], 2) ?></td>
                            <td style="background-color:#87d37c"><?php echo number_format($row['final_billed'], 2) ?></td>
                            <td style="background-color:#87d37c"><?php echo number_format($row['proforma_billed'], 2) ?></td>
                            <td class="amount">
                                <?php // if($amount_paid>0){ 
                                ?>
                                <button onclick="viewTransaction('<?php echo $item_number;?>', '<?php echo $so_number;?>')" class="btn"><span class="icon icon-eye-open"></span>
                                    <?php // } 
                                    ?></button>
                            </td>
                            <td class="amount">
                                <button onclick="viewTrans('<?php echo $item_number;?>', '<?php echo $so_number;?>')" class="btn"><span class="icon icon-eye-open"></span>
                                    <?php // } 
                                    ?></button>
                            </td>
                            </tr>
                    <?php
                        }
                    }
                    ?>
                </tbody>
            </table>


        <!--end-Footer-part-->

        <script src="js/jquery.min.js"></script>
        <script src="js/jquery.ui.custom.js"></script>
        <script src="js/bootstrap.min.js"></script>
       <script src="js/jquery.dataTables.min.js"></script>
       <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
            $(document).ready(function() {
                var trans = $('#trans').dataTable({
                    "bJQueryUI": true,
                    "sPaginationType": "full_numbers",
                    "sDom": '<""l>t<"F"fp>'
                });

            
            })
        </script>
<?php

    } else {
        header("location:../index.php");
    }
}
?>