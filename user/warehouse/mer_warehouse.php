<?php
session_start();
include("../../connection/connection.php");
if (isset($_SESSION['username']) && $_SESSION['department'] == "warehouse") {
    include('include/functions.php');
//if issue occur find this ->data.indexOf("existing") <- date 12/11/2024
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
        <link rel="stylesheet" href="css/matrix-style.css" /><!-- an dito yun cause nan hover green sa tab -->
        <link rel="stylesheet" href="css/matrix-media.css" />
        <link href="font-awesome/css/font-awesome.css" rel="stylesheet" />
        <!-- Script working for auto filter-->
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
        <!-- some new icons -->
        <link rel="stylesheet" href="../font/bootstrap-icons.min.css">

        <!-- jQuery UI -->
        <!--<link rel="stylesheet" href="https://ajax.googleapis.com/ajax/libs/jqueryui/1.12.1/themes/smoothness/jquery-ui.css">
          <script src="https://ajax.googleapis.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js"></script>-->

          <style>
            .table tbody tr:hover td,
            .table tbody tr:hover th {
                background-color: #eeeeea;
            }

            body .modal {
                /* new custom width */
                width: 1400px;
                /* must be half of the width, minus scrollbar on the left (30px) */
                margin-left: -700px;
            }

            body #mdlOrderSheet {
                width: 800px;
                margin-left: -400px;
            }
            /*this is for the width of td in tab 1*/
            .tbl-limit1 {
                max-width: 100px;
            }
            .tbl-limit2 {
              max-width: 200px;
              word-break: break-all;
              overflow-y: auto;
          }
      </style>
      <style type="text/css">
        /* all of this is for the checkbox only :) */
        .ui-checkbox {
            --primary-color: #1677ff;
            --secondary-color: #fff;
            --primary-hover-color: #4096ff;
            /* checkbox */
            --checkbox-diameter: 20px;
            --checkbox-border-radius: 5px;
            --checkbox-border-color: #d9d9d9;
            --checkbox-border-width: 1px;
            --checkbox-border-style: solid;
            /* checkmark */
            --checkmark-size: 1.2;

        }

        .ui-checkbox,
        .ui-checkbox *,
        .ui-checkbox *::before,
        .ui-checkbox *::after {
            -webkit-box-sizing: border-box;
            box-sizing: border-box;
        }

        .ui-checkbox {
            padding: 10px;
            /*para medyo malaki yun checkbox*/
            -webkit-appearance: none;
            -moz-appearance: none;
            appearance: none;
            width: var(--checkbox-diameter);
            height: var(--checkbox-diameter);
            border-radius: var(--checkbox-border-radius);
            background: var(--secondary-color);
            border: var(--checkbox-border-width) var(--checkbox-border-style) var(--checkbox-border-color);
            -webkit-transition: all 0.3s;
            -o-transition: all 0.3s;
            transition: all 0.3s;
            cursor: pointer;
            position: relative;
        }

        .ui-checkbox::after {

            content: "";
            position: absolute;
            top: 0;
            left: 0;
            /*background: yellow;*/
            right: 0;
            bottom: 0;
            -webkit-box-shadow: 0 0 0 calc(var(--checkbox-diameter) / 2.5) var(--primary-color);
            box-shadow: 0 0 0 calc(var(--checkbox-diameter) / 2.5) var(--primary-color);
            border-radius: inherit;
            opacity: 0;
            -webkit-transition: all 0.5s cubic-bezier(0.12, 0.4, 0.29, 1.46);
            -o-transition: all 0.5s cubic-bezier(0.12, 0.4, 0.29, 1.46);
            transition: all 0.5s cubic-bezier(0.12, 0.4, 0.29, 1.46);
        }

        .ui-checkbox::before {

            top: 40%;
            left: 50%;
            content: "";
            position: absolute;
            width: 4px;
            height: 7px;
            border-right: 2px solid var(--secondary-color);
            border-bottom: 2px solid var(--secondary-color);
            -webkit-transform: translate(-50%, -50%) rotate(45deg) scale(0);
            -ms-transform: translate(-50%, -50%) rotate(45deg) scale(0);
            transform: translate(-50%, -50%) rotate(45deg) scale(0);
            opacity: 0;
            -webkit-transition: all 0.1s cubic-bezier(0.71, -0.46, 0.88, 0.6), opacity 0.1s;
            -o-transition: all 0.1s cubic-bezier(0.71, -0.46, 0.88, 0.6), opacity 0.1s;
            transition: all 0.1s cubic-bezier(0.71, -0.46, 0.88, 0.6), opacity 0.1s;
        }

        /* actions */

        .ui-checkbox:hover {

            border-color: var(--primary-color);
        }

        .ui-checkbox:checked {
            background: green;
            /*background: var(--primary-color);*/
            border-color: transparent;
        }

        .ui-checkbox:checked::before {
            opacity: 1;
            -webkit-transform: translate(-50%, -50%) rotate(45deg) scale(var(--checkmark-size));
            -ms-transform: translate(-50%, -50%) rotate(45deg) scale(var(--checkmark-size));
            transform: translate(-50%, -50%) rotate(45deg) scale(var(--checkmark-size));
            -webkit-transition: all 0.2s cubic-bezier(0.12, 0.4, 0.29, 1.46) 0.1s;
            -o-transition: all 0.2s cubic-bezier(0.12, 0.4, 0.29, 1.46) 0.1s;
            transition: all 0.2s cubic-bezier(0.12, 0.4, 0.29, 1.46) 0.1s;
        }

        .ui-checkbox:active:not(:checked)::after {
            -webkit-transition: none;
            -o-transition: none;
            -webkit-box-shadow: none;
            box-shadow: none;
            transition: none;
            opacity: 1;
        }

        /*to center the checkbox*/
        .center-checkbox {
            display: flex;
            justify-content: center;
        }

        .po-effect:hover {
            display: flex;
            justify-content: center;
            font-size: 1.5;
            border: 2px solid blue;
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

        <style>
            /*style sheet nun para sa bar nan auto fill  */
            .suggestions-container {
                position: relative;
            }

            .ui-autocomplete.ui-menu.ui-widget-content.ui-corner-all {
                position: absolute;
                top: 100%;
                left: 0;
                z-index: 999;
                list-style: none;
                padding: 0;
                margin: 0;
                border: 1px solid #ccc;
                border-top: none;
                background-color: #fff;
                max-height: 100px;
                /* Adjust this value to set the maximum height of the suggestions list */
                overflow-y: auto;
                /* Add a scroll bar when the content overflows */
            }

            .ui-autocomplete.ui-menu.ui-widget-content.ui-corner-all li {
                padding: 5px 10px;
                cursor: pointer;
            }

            .ui-autocomplete.ui-menu.ui-widget-content.ui-corner-all li:hover {
                background-color: #f0f0f0;
            }

            /* Limit the number of suggestions displayed to 3 */
        </style>
        <style>
            /*for design of po button*/
            span {
                position: relative;
                display: inline-block;
                cursor: pointer;
                outline: none;
                border: 0;
                vertical-align: middle;
                text-decoration: none;
                background: transparent;
                padding: 0;
                font-size: inherit;
                font-family: inherit;
            }

            span.learn-more {
                width: 100%;
                height: 2rem;
            }

            span.learn-more .circle {
                transition: all 0.45s cubic-bezier(0.65, 0, 0.076, 1);
                position: relative;
                display: block;
                margin: 0;
                width: 2rem;
                height: 2rem;
                background: #2E363F;
                border-radius: 1.625rem;
            }

            span.learn-more .circle .icon {
                transition: all 0.45s cubic-bezier(0.65, 0, 0.076, 1);
                position: absolute;
                top: 0;
                bottom: 0;
                margin: auto;
                background: #fff;
            }

            span.learn-more .circle .icon.arrow {
                transition: all 0.45s cubic-bezier(0.65, 0, 0.076, 1);
                left: 0.625rem;
                width: 0.725rem;
                height: 0.125rem;
                background: none;
            }

            span.learn-more .circle .icon.arrow::before {
                position: absolute;
                content: "";
                top: -0.29rem;
                right: 0.0625rem;
                width: 0.625rem;
                height: 0.625rem;
                border-top: 0.125rem solid #fff;
                border-right: 0.125rem solid #fff;
                transform: rotate(45deg);
            }

            span.learn-more .button-text {
                transition: all 0.45s cubic-bezier(0.65, 0, 0.076, 1);
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                padding: 0.75rem 0;
                margin: 0 0 0 1.85rem;
                color: #282936;
                font-weight: 700;
                line-height: 1;
                text-align: center;
                text-transform: uppercase;
            }

            span:hover .circle {
                width: 100%;
            }

            span:hover .circle .icon.arrow {
                background: #fff;
                transform: translate(1rem, 0);
            }

            span:hover .button-text {
                color: #fff;
            }

            .stat {
                display: flex;
                justify-content: center;
                align-items: center;
                gap: 10%;
                margin-bottom: none;
            }

            .partial {
                color: #b01a0c;
                margin: 0 15px;
            }

            .completed {
                color: #5bb75b;
                margin: 0 15px;
            }
            .base_tag{
                background:linear-gradient(45deg, #2E363F, #666);
                color: #ccc !important;
            }
            .btn_po_numbers{
              min-width: 200px;
              word-break: break-all;
              overflow-y: auto;
            }
        </style>

        <div class="container-fluid">
            <div class="row-fluid">
                <div class="span8">
                    <div class="widget-box">
                        <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
                            <h5>FOR MERCHANDISING</h5>
                        </div>

                        <ul class="nav nav-tabs">
                            <!--  THE COLOR IS TEMPORARY-->
                            <li style="position: relative;" class="active"><a data-toggle="tab" href="#tab1" class="base_tag" onclick="location.hash='#tab1'">PO BASED</a></li>
                            <li><a data-toggle="tab" href="#tab6" onclick="location.hash='#tab6'">LINE ITEMS</a></li>
                            <li><a data-toggle="tab" href="#tab7" onclick="location.hash='#tab7'" class="base_tag" >SO BASED</a></li>
                            <li><a data-toggle="tab" href="#tab2" onclick="location.hash='#tab2'">RR LIST</a></li>
                            <li><a data-toggle="tab" href="#tab3" onclick="location.hash='#tab3'">PO NUMBER</a></li>
                            <li><a data-toggle="tab" href="#tab4" onclick="location.hash='#tab4'">COMPLETED</a></li>
                            <li><a data-toggle="tab" href="#tab5" onclick="location.hash='#tab5'">FROM STOCK</a></li>
                        </ul>


                        <div class="widget-content tab-content">
                            <!--the first table id=tab1 -->
                            <div id="tab1" class="tab-pane active">
                                <table id="mytable" class="table table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th hidden></th>
                                            <th>PO NUMBER</th>
                                            <th>PO STATUS</th>
                                            <th>ETAC DATE</th>
                                            <th>SO/ITEM</th>
                                            <th>RR NUMBER</th>
                                            <th>SUPPLIER</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        ?>
                                        <?php
                                        $sql = "SELECT
                                        ep.ppic_id,
                                        ep.po_number,
                                        mp.etac,
                                        mp.status AS po_status,
                                        mp.supplier,
                                        GROUP_CONCAT(DISTINCT mr.rr_number SEPARATOR ', ') AS all_rr,
                                        GROUP_CONCAT(DISTINCT CONCAT(ep.so_number, ' = (', item_nums, ')') SEPARATOR ' , ') AS item_nums
                                        FROM
                                        mer_ppic ep
                                        LEFT JOIN mer_po mp ON ep.po_number = mp.po_number
                                        LEFT JOIN mer_rr mr ON ep.po_number = mr.po_number
                                        LEFT JOIN (
                                            SELECT
                                            po_number,
                                            so_number,
                                            GROUP_CONCAT(DISTINCT item_number ORDER BY LENGTH(item_number), item_number ASC SEPARATOR ',') AS item_nums
                                            FROM
                                            mer_ppic
                                            GROUP BY
                                            po_number,
                                            so_number
                                            HAVING
                                            COUNT(DISTINCT item_number) > 0
                                            ) AS nn ON ep.po_number = nn.po_number AND ep.so_number = nn.so_number
                                        WHERE ep.ppic_status ='none' AND mp.status!= 'Completed' AND ep.po_status != 'Completed'
                                        GROUP BY ep.po_number";
                                        $query = $con->query($sql);
                                        if ($query->num_rows > 0) {
                                            while ($row = $query->fetch_assoc()) {
                                                ?>
                                                <tr>
                                                    <td hidden>
                                                    </td>

                                                    <td class="btn_po_numbers">
                                                        <span class="learn-more">
                                                            <span class="circle" aria-hidden="true">
                                                                <span class="icon arrow"></span>
                                                            </span>
                                                                <span class="button-po-number button-text"><?php echo $row['po_number']; //1
                                                            ?></span>
                                                        </span>
                                                    </td>
                                                    <td><?php echo $row['po_status'];  ?></td>
                                                    <td><?php echo $row['etac']; ?></td>
                                                    <td class="tbl-limit2"><?php echo $row['item_nums']; ?></td>
                                                    <td class="tbl-limit2"><?php echo $row['all_rr']; ?></td>
                                                    <td class="tbl-limit1"><?php echo $row['supplier'] ?></td>

                                                </tr>
                                                <?php
                                            }
                                        }
                                        ?>
                                        <tbody>
                                        </table>
                                    </div>

                                    <!--table 2 checklist -->
                                    <div id="tab2" class="tab-pane">
                                        <table id="mytable2" class="table table-bordered table-striped">
                                            <thead>
                                                <tr>
                                                    <th></th>
                                                    <th>RR NUMBER</th>
                                                    <th>PO NUMBER</th>
                                                    <th>SO NUMBER</th>
                                                    <th>ITEM NUMBER</th>
                                                    <th>STATUS</th>
                                                    <th>DATE</th>
                                                    <th hidden>id</th>
                                                    <th>RR REMARKS</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $sql = "SELECT
                                                rr.rr_id,
                                                rr.rr_number,
                                                po.po_number,
                                                ep.so_number,
                                                ep.item_number,
                                                rr.status,
                                                rr.date_input,
                                                rr.remarks,
                                                ep.po_status
                                                FROM mer_rr rr
                                                LEFT JOIN mer_ppic ep ON rr.po_number = ep.po_number AND rr.so_number = ep.so_number AND rr.item_number = ep.item_number
                                                LEFT JOIN mer_po po ON rr.po_number = po.po_number
                                                LEFT JOIN item i ON rr.so_number = i.so_number AND rr.item_number = i.item_number
                                                LEFT JOIN so_number s ON rr.so_number = s.so_number
                                                WHERE rr.status = 'Partial' AND i.status = 'pending' AND s.status = 'pending' AND ep.so_number != 'NULL' AND ep.item_number != 'NULL'
                                                GROUP BY rr.rr_number,po.po_number,ep.so_number,ep.item_number";
                                                $result = $con->query($sql);
                                                $count = mysqli_num_rows($result);
                                                if ($result->num_rows > 0) {
                                                    while ($row = $result->fetch_assoc()) {
                                                        $invi = $row['po_status'];
                                                        ?>
                                                        <tr>
                                                            <?php if ($invi == 'Completed') { ?>
                                                                <td>
                                                                    <p hidden>this is sort</p><div class="center-checkbox"><i class="icon icon-lock" style="font-size: 2em;"></i></div>
                                                                </td>
                                                            <?php    } else { ?>
                                                                <td>
                                                                    <div class="center-checkbox"><input type="checkbox" class="ui-checkbox" id="mycheck" name="mycheck" value="<?php ?>">
                                                                    </div>
                                                                </td>
                                                            <?php    } ?>

                                                        <td><?php echo $row['rr_number']; //1
                                                    ?></td>
                                                        <td><?php echo $row['po_number']; //2
                                                    ?></td>
                                                        <td><?php echo $row['so_number']; //3
                                                    ?></td>
                                                        <td><?php echo $row['item_number']; //4
                                                    ?></td>
                                                        <td><?php echo $row['status']; //5
                                                    ?></td>
                                                        <td><?php echo $row['date_input']; //6
                                                    ?></td>
                                                        <td hidden=""><?php echo $row['rr_id']; //7 dont remove this
                                                    ?></td>
                                                    <td><?php echo $row['remarks'] ?></td>
                                                </tr>
                                                <?php
                                            }
                                        }
                                        ?>
                                        <tbody>
                                        </table>


                                        <button type="button" id="btn-check_2" title="CHECK ALL" data-toggle="tooltip"><span id="boot-icon" class="bi bi-check-square"></span></button>
                                        <button type="button" id="btn-uncheck_2" title="UNCHECK ALL" data-toggle="tooltip"><span class="bi bi-square"></span></button>

                                        <script>

                                            $(document).ready(function() {
                                                $('#btn-check_2').click(function() {
                                                $('#tab2 #mytable2 input[type="checkbox"]').prop('checked', true); // Target checkboxes within the specific table
                                            });

                                                $('#btn-uncheck_2').click(function() {
                                                $('#tab2 #mytable2 input[type="checkbox"]').prop('checked', false); // Target checkboxes within the specific table
                                            });
                                            });
                                        </script>
                                    </div>

                                    <div id="tab3" class="tab-pane">
                                        <table id="mytable3" class="table table-bordered table-striped">
                                            <thead>
                                                <tr>

                                                    <th>PO NUMBER</th>
                                                    <th>SO NUMBER</th>
                                                    <th>ITEM NUMBER</th>
                                                    <th>STATUS</th>
                                                    <th>OVERALL</th>
                                                    <th>SUPPLIER</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $sql = "SELECT
                                                po.po_number,
                                                po.supplier,
                                                GROUP_CONCAT(DISTINCT ep.so_number SEPARATOR ', ') so_stack,
                                                GROUP_CONCAT(DISTINCT ep.item_number SEPARATOR ', ') item_stack,
                                                IFNULL(e.c_partial, 0) AS c_partial,
                                                IFNULL(p.c_completed, 0) AS c_completed,
                                                c_overall
                                                FROM mer_po po
                                                LEFT JOIN mer_ppic ep ON po.po_number = ep.po_number
                                                LEFT JOIN(
                                                    SELECT
                                                    e.po_number,
                                                    COUNT(e.po_status) AS c_partial
                                                    FROM mer_ppic e
                                                    WHERE e.po_status = 'partial'
                                                    GROUP BY e.po_number
                                                    ) e ON po.po_number = e.po_number
                                                LEFT JOIN (
                                                    SELECT
                                                    p.po_number,
                                                    COUNT(p.po_status) AS c_completed
                                                    FROM mer_ppic p
                                                    WHERE p.po_status = 'completed'
                                                    GROUP BY p.po_number
                                                    ) p ON po.po_number = p.po_number
                                                LEFT JOIN (
                                                    SELECT
                                                    pe.po_number,
                                                    COUNT(pe.po_number) AS c_overall
                                                    FROM mer_ppic pe
                                                    GROUP BY pe.po_number
                                                    ) pe ON po.po_number = pe.po_number
                                                WHERE ep.so_number != 'NULL' AND ep.item_number != 'NULL'
                                                GROUP BY po.po_number
                                                ";
                                                $result = $con->query($sql);
                                                $count = mysqli_num_rows($result);
                                                if ($result->num_rows > 0) {
                                                    while ($row = $result->fetch_assoc()) {

                                                        ?>
                                                        <tr>
                                                            <td><?php echo $row['po_number'] ?></td>
                                                            <td><?php echo $row['so_stack'] ?></td>
                                                            <td><?php echo $row['item_stack'] ?></td>
                                                            <td class="stat">
                                                                Partial: <p class="partial"><?php echo $row['c_partial'] ?></p>
                                                                Completed: <p class="completed"><?php echo $row['c_completed'] ?></p>
                                                            </td>
                                                        <td><?php echo $row['c_overall'] //5
                                                    ?></td>
                                                        <td><?php echo $row['supplier'] //6
                                                    ?></td>
                                                </tr>
                                                <?php
                                            }
                                        }
                                        ?>
                                        <tbody>
                                        </table>
                                    </div>

                                    <div id="tab4" class="tab-pane">
                                        <table id="mytable4" class="table table-bordered table-striped">
                                            <thead>
                                                <tr>
                                                    <th>SO NUMBER</th>
                                                    <th>ITEM NUMBER</th>
                                                    <th>PROJECT NAME</th>
                                                    <th>CUSTOMER NAME</th>
                                                    <th>QTY</th>
                                                    <th>CATEGORY ITEM</th>
                                                    <th>PO NUMBER</th>
                                                    <th>RR NUMBER</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $sql = "SELECT
                                                ep.so_number,
                                                ep.item_number,
                                                s.prject_name,
                                                s.cust_name,
                                                i.qty,
                                                i.category_item,
                                                GROUP_CONCAT(DISTINCT po.po_number SEPARATOR ', ') AS po_stack,
                                                GROUP_CONCAT(DISTINCT rr.rr_number SEPARATOR ', ') AS rr_stack
                                                FROM mer_ppic ep
                                                LEFT JOIN so_number s ON ep.so_number = s.so_number
                                                LEFT JOIN item i ON ep.so_number = i.so_number AND ep.item_number = i.item_number
                                                LEFT JOIN mer_po po ON ep.po_number = po.po_number
                                                LEFT JOIN mer_rr rr ON ep.so_number = rr.so_number AND ep.item_number = rr.item_number
                                                WHERE ep.po_status = 'Completed' AND i.status = 'pending' AND s.status = 'pending'
                                                GROUP BY ep.so_number, ep.item_number";
                                                $result = $con->query($sql);
                                                $count = mysqli_num_rows($result);
                                                if ($result->num_rows > 0) {
                                                    while ($row = $result->fetch_assoc()) {
                                                        ?>
                                                        <tr>
                                                            <td><?php echo $row['so_number'] ?></td>
                                                            <td><?php echo $row['item_number'] ?></td>
                                                            <td><?php echo $row['prject_name'] ?></td>
                                                            <td><?php echo $row['cust_name'] ?></td>
                                                            <td><?php echo $row['qty'] ?></td>
                                                            <td><?php echo $row['category_item'] ?></td>
                                                            <td><?php echo $row['po_stack'] ?></td>
                                                            <td><?php echo $row['rr_stack'] ?></td>
                                                        </tr>
                                                        <?php
                                                    }
                                                }
                                                ?>
                                            </tbody>
                                        </table>
                                    </div>


                                    <div id="tab5" class="tab-pane">
                                        <table id="mytable5" class="table table-bordered table-striped">
                                            <thead>
                                                <tr>

                                                    <th>SO NUMBER</th>
                                                    <th>ITEM NUMBER</th>
                                                    <th>PROJECT NAME</th>
                                                    <th>CUSTOMER NAME</th>
                                                    <th>QTY</th>
                                                    <th>DATE</th>
                                                    <th>REMARKS</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $sql = "SELECT
                                                ep.*,
                                                i.*,
                                                s.*
                                                FROM mer_ppic ep
                                                LEFT JOIN item i ON ep.item_number = i.item_number
                                                LEFT JOIN so_number s ON ep.so_number = s.so_number
                                                WHERE ep.ppic_status = 'stock' AND i.status = 'pending' AND s.status ='pending'
                                                GROUP BY i.item_number";
                                                $result = $con->query($sql);
                                                $count = mysqli_num_rows($result);
                                                if ($result->num_rows > 0) {
                                                    while ($row = $result->fetch_assoc()) {
                                                        ?>
                                                        <tr>
                                                            <td><?php echo $row['so_number'] ?></td>
                                                            <td><?php echo $row['item_number'] ?></td>
                                                            <td><?php echo $row['prject_name'] ?></td>
                                                            <td><?php echo $row['cust_name'] ?></td>
                                                            <td><?php echo $row['qty'] ?></td>
                                                            <td><?php echo $row['date_input'] ?></td>
                                                            <td><?php echo $row['bo_remarks'] ?></td>
                                                        </tr>
                                                        <?php
                                                    }
                                                }
                                                ?>
                                                <tbody>
                                                </table>
                                            </div>


                                            <div id="tab6" class="tab-pane">
                                                <!--dito  -->
                                            </div>

                                            <div id="tab7" class="tab-pane">
                                                <table id="mytable7" class="table table-bordered table-striped">
                                                    <thead>
                                                        <tr>
                                                            <th hidden></th>
                                                            <th class="span3">SO NUMBER</th>
                                                            <th>ITEM NUMBER</th>
                                                            <th>PROJECT NAME</th>
                                                            <th>CUSTOMER NAME</th>
                                                            <th>PANEL DESCRIPTION</th>
                                                            <th>QTY</th>
                                                            <th>UNIT PRICE</th>
                                                            <th>CATEGORY ITEM</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php
                                                        ?>
                                                        <?php
                                                        $sql = "SELECT DISTINCT
                                                        mt.so_number,
                                                        mt.item_number,
                                                        mt.status,
                                                        mt.status_start_date,
                                                        mt.status_end_date,
                                                        s.prject_name,
                                                        s.cust_name,
                                                        i.panel_desc,
                                                        i.qty,
                                                        i.unit_price,
                                                        i.category_item
                                                        FROM merchandising_task mt
                                                        LEFT JOIN mer_ppic ep ON ep.so_number = mt.so_number AND ep.item_number = mt.item_number
                                                        LEFT JOIN so_number s ON s.so_number = mt.so_number
                                                        LEFT JOIN item i ON i.so_number = mt.so_number AND i.item_number = mt.item_number
                                                        LEFT JOIN mer_po po ON po.po_number = ep.po_number
                                                        LEFT JOIN mer_rr rr ON rr.po_number = ep.po_number AND rr.so_number = ep.so_number AND rr.item_number = ep.item_number
                                                        WHERE mt.department_id = 3
                                                        AND mt.status_start_date != 0000-00-00
                                                        AND mt.status_end_date = 0000-00-00
                                                        AND i.item_type = 'm'
                                                        AND i.status = 'pending'
                                                        AND s.status = 'pending'
                                                        ";
                                                        $query = $con->query($sql);
                                                        if ($query->num_rows > 0) {
                                                            while ($row = $query->fetch_assoc()) {
                                                                ?>
                                                                <tr>
                                                                    <td hidden>
                                                                    </td>

                                                                    <td class="btn_so_numbers span2">
                                                                        <span class="learn-more">
                                                                            <span class="circle" aria-hidden="true">
                                                                                <span class="icon arrow"></span>
                                                                            </span>
                                                                            <span class="button-so-number button-text" data-so-num="<?php echo $row['so_number'];?>" data-itm-num="<?php echo $row['item_number'];?>"><?php echo $row['so_number'] ?></span>
                                                                        </span>
                                                                    </td>
                                                                    <td><?php echo $row['item_number'];  ?></td>
                                                                    <td class="span3"><?php echo $row['prject_name']; ?></td>
                                                                    <td class="span3"><?php echo $row['cust_name']; ?></td>
                                                                    <td class="span3"><?php echo $row['panel_desc']; ?></td>
                                                                    <td><?php echo $row['qty'] ?></td>
                                                                    <td><?php echo number_format($row['unit_price'],2) ?></td>
                                                                    <td><?php echo $row['category_item'] ?></td>
                                                                </tr>
                                                                <?php
                                                            }
                                                        }
                                                        ?>
                                                        <tbody>
                                                        </table>

                                                    </div>

                                                    <!--to part end part -->
                                                </div>
                                            </div>

                                            <div class="widget-box">
                                            </div>
                                        </div>

                                        <div class="span4">
                                            <div class="widget-box">
                                                <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
                                                    <h5>RR DATA</h5>
                                                </div>
                                                <div class="widget-content">
                                                    <form action="#" method="get">
                                                        <div class="control-group">
                                                            <label class="control-label">RR NUMBER</label>
                                                            <div class="controls">
                                                                <input type="text" class="span12" id="rr_num" name="rr_num" onkeypress="return event.charCode !=44" />
                                                            </div>
                                                        </div>
                                                        <!--for the design of the search of auto complete do not delete-->
                                                        <div class="suggestions-container">
                                                            <ul class="ui-autocomplete ui-menu ui-widget-content ui-corner-all" role="listbox" aria-activedescendant="ui-active-menuitem" aria-labelledby="ui-id-1"></ul>
                                                        </div>
                                                        <!--for the design of the search of auto complete do not delete-->
                                                        <script type="text/javascript">
                                                            $(function() {
                                                        // Get the next RR number from the database
                                                                $.getJSON("process_mer/next_rr.php", function(data) {
                                                        // Prefill the input field with the next RR number
                                                                    $("#rr_num").val(data);
                                                        // Initialize the autocomplete functionality
                                                                    $("#rr_num").autocomplete({
                                                                        appendTo: $(".suggestions-container"),
                                                                        source: function(request, response) {
                                                                            $.ajax({
                                                                                url: "process_mer/rr_autofill.php",
                                                                                type: 'post',
                                                                                dataType: "json",
                                                                                data: {
                                                                                    search: request.term
                                                                                },
                                                                                success: function(data) {
                                                                                    response(data);
                                                                                }
                                                                            });
                                                                        },
                                                                    });
                                                                });
                                                            });
                                                        </script>


                                                        <div class="control-group">
                                                            <label class="control-label">STATUS</label>
                                                            <div class="controls">
                                                                <select id="rr_status" name="rr_status" class="span12">
                                                                    <option value=""></option>
                                                                    <option value="Partial">Partial</option>
                                                                    <!-- <option value="Completion">Completion</option>-->
                                                                    <option value="Completed">Completed</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="control-group">
                                                            <label class="control-label">DATE RECEIVED</label>
                                                            <div class="controls">
                                                                <input type="date" class="span12" id="rr_date" name="rr_date" />
                                                            </div>
                                                        </div>
                                                        <div class="control-group">
                                                            <label class="control-label">REMARKS</label>
                                                            <div class="controls">
                                                                <input type="text" class="span12" id="remarks" name="remarks" />
                                                            </div>
                                                        </div>
                                                        <div class="form-actions">
                                                            <button type="button" id="btn_save" class="btn btn-success span12">Save</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>



                                    <div id="message"></div>
                                </div>
                            </div>
                            <!--End-breadcrumbs-->

                        </div>
                    </div>
                </div>
                <!--end-main-container-part-->
                <!--Footer-part-->

                <div class="row-fluid">
                    <div id="footer" class="span12"><a href="#">Fujihaya Electric </a> </div>
                </div>

                <!--end-Footer-part-->

                <script src="js/jquery.min.js"></script>
                <script src="js/jquery.ui.custom.js"></script>
                <script src="js/bootstrap.min.js"></script>
                <script src="js/jquery.uniform.js"></script>
                <script src="js/select2.min.js"></script>
                <script src="js/jquery.dataTables.min.js"></script>
                <script src="js/matrix.js"></script>


                <!--downloaded package ni swal too dawala -->
                <link rel="stylesheet" href="../sweetalert2/sweetalert2.min.css">
                <script src="../sweetalert2/sweetalert2.all.min.js"></script>

                <!--js matrix for the search of the selection -->
                <!--<script src="js/matrix.tables.js"></script>-->
                <script type="text/javascript">
                    var hash = window.location.hash;
                    if (hash) {
                        $('a[href="' + hash + '"]').tab('show');
                    }
                </script>

                <script>
            //THIS 3 VAR IS TO CALL inside of btn_po_numbers to the mer_po_base.php
            //do not put the document ready function for this one it wont work
            //this is also for table 6 only
                    var so_load, item_load, po_status_load;
            var selectedCheckboxes = []; //for table6 only
            //table 1 to be triggered to move on tab6
            $('.btn_po_numbers').click(function() {
                var po_number = $(this).find('.button-po-number').html();
                $(".nav-tabs li").removeClass("active");
                $('.tab-pane').removeClass("active");
                $(".nav-tabs li:nth-child(2)").addClass("active");
                $("#tab6").addClass("active");

                var myCheckboxes = [];
                $('#tab6').load("process_mer/mer_po_base.php?po_number=" + po_number, function() {
                    // The code inside this function will be executed after the data has been loaded
                    $('.mycheckis_po').on('change', function() {
                        var checkboxState = $(this).is(":checked") ? "selected" : "not selected";
                        console.log("Checkbox state: " + checkboxState);
                        //galing na too sa mer_po_base
                        if ($(this).is(":checked")) {
                            var so_number = $(this).closest('tr').find('td:nth-child(2)').text();
                            var item_number = $(this).closest('tr').find('td:nth-child(3)').text();
                            var po_status = $(this).closest('tr').find('td:nth-child(4)').text();
                            //the push of table 6 is right here
                            selectedCheckboxes.push({
                                table: 'table6',
                                po_number: po_number,
                                so_number: so_number,
                                item_number: item_number,
                                po_status: po_status
                            });

                        } else {
                            // Remove the checkbox from the array when it's unchecked
                            var self = this; // target self
                            selectedCheckboxes = selectedCheckboxes.filter(function(checkbox) {
                                return checkbox.so_number !== $(self).closest('tr').find('td:nth-child(2)').text() || checkbox.item_number !== $(self).closest('tr').find('td:nth-child(3)').text() || $(self).is(':checked');
                            });
                        }
                        // Get the data of all the selected checkboxes
                        var selectedData = selectedCheckboxes.map(function(checkbox) {
                            return {
                                so_number: checkbox.so_number,
                                item_number: checkbox.item_number,
                                po_status: checkbox.po_status
                            };
                        });
                        // console.log(selectedData);
                    });
                });
            })







            //for table7 to move on tab2
            $('.btn_so_numbers').click(function() {
                //var so_number = $(this).find('.button-so-number').html();
               var so_number = $(this).find('.button-so-number').data('soNum');
               var item_number = $(this).find('.button-so-number').data('itmNum');
               $(".nav-tabs li").removeClass("active");
               $('.tab-pane').removeClass("active");
               $(".nav-tabs li:nth-child(2)").addClass("active");
               $("#tab6").addClass("active");

               var myCheckboxes = [];
               $('#tab6').load("process_mer/mer_so_base.php?so_number=" + so_number + "&item_number=" + item_number, function() {
                    // The code inside this function will be executed after the data has been loaded
                $('.mycheckis_so_base').on('change', function() {
                    var checkboxState = $(this).is(":checked") ? "selected" : "not selected";
                    console.log("Checkbox state: " + checkboxState);
                        //po number lang yata need ko dito at wala na iba
                    if ($(this).is(":checked")) {
                            var po_number = $(this).closest('tr').find('td:nth-child(2)').text();//this is correct even the td is suppose to be 1Z
                            selectedCheckboxes.push({
                                table: 'table7',
                                po_number: po_number,
                                so_number: so_number,
                                item_number: item_number
                            });

                        } else {
                            // Remove the checkbox from the array when it's unchecked
                            var self = this; // target self
                            selectedCheckboxes = selectedCheckboxes.filter(function(checkbox) {
                                return checkbox.so_number !== $(self).closest('tr').find('td:nth-child(2)').text() || checkbox.item_number !== $(self).closest('tr').find('td:nth-child(3)').text() || $(self).is(':checked');
                            });
                        }
                        // Get the data of all the selected checkboxes
                        var selectedData = selectedCheckboxes.map(function(checkbox) {
                            return {
                                po_number: checkbox.po_number
                            };
                        });

                    });
            });
           })


            $(document).ready(function() {
                var table = $('#mytable').dataTable({
                    "bJQueryUI": true,
                    "sPaginationType": "full_numbers",
                    "sDom": '<""l>t<"F"fp>'
                });

                var table2 = $('#mytable2').DataTable({
                    "bJQueryUI": true,
                    "sPaginationType": "full_numbers",
                    "sDom": '<""l>t<"F"fp>'
                });

                var table3 = $('#mytable3').DataTable({
                    "bJQueryUI": true,
                    "sPaginationType": "full_numbers",
                    "sDom": '<""l>t<"F"fp>'
                });

                var table4 = $('#mytable4').DataTable({
                    "bJQueryUI": true,
                    "sPaginationType": "full_numbers",
                    "sDom": '<""l>t<"F"fp>'
                });

                var table5 = $('#mytable5').DataTable({
                    "bJQueryUI": true,
                    "sPaginationType": "full_numbers",
                    "sDom": '<""l>t<"F"fp>'
                });

                var table6 = $('#mytable6').DataTable({
                    "bJQueryUI": true,
                    "sPaginationType": "full_numbers",
                    "sDom": '<""l>t<"F"fp>'
                });

                var table7 = $('#mytable7').DataTable({
                    "bJQueryUI": true,
                    "sPaginationType": "full_numbers",
                    "sDom": '<""l>t<"F"fp>'
                });

                $('#btn_save').click(function() {
                    var myCheckboxes = new Array();
                    var myCheckboxes = myCheckboxes.concat(selectedCheckboxes);
                    var rr_num = $('#rr_num').val();
                    var rr_date = $('#rr_date').val();
                    var rr_status = $('#rr_status').val();
                    var remarks = $('#remarks').val();

                    table.$("input:checked").each(function() {
                        myCheckboxes.push({
                            table: 'table1',
                            po_number: $(this).closest('tr').children().eq(1).html()
                        });
                    });
                    //up to this part
                    table2.$("input:checked").each(function() {
                        myCheckboxes.push({
                            //mycheck:$(this).val(),
                            table: 'table2',
                            rr_number: $(this).closest('tr').children().eq(1).html(),
                            po_number: $(this).closest('tr').children().eq(2).html(),
                            so_number: $(this).closest('tr').children().eq(3).html(), //need this
                            item_number: $(this).closest('tr').children().eq(4).text().trim(),
                            rr_id: $(this).closest('tr').children().eq(7).text() //dont remove
                        });
                    });
                    if (myCheckboxes.length <= 0) {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Empty Checkbox',
                            text: 'Please Select a Po Number!',
                        })
                    } else if (rr_num == '') {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Empty RR',
                            text: 'Please Input a RR Number',
                        })
                    } else if (rr_status == '') {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Empty Selection',
                            text: 'Please Select a Status!',
                        })
                    } else if (rr_date == '') {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Forget Date?',
                            text: 'Please Select a Date!',
                        })
                    } else if (rr_status == 'Completed') {
                        Swal.fire({
                            title: 'Are you sure you want to mark the selected POs as Completed?',
                            showDenyButton: true,
                            confirmButtonText: 'Yes',
                            denyButtonText: 'No',
                        }).then((result) => {
                            let c = result.isConfirmed;
                            if (c == true) {
                                $.ajax({
                                    type: 'post',
                                    url: 'process_mer/mere.php',
                                    data: {
                                        myCheckboxes: myCheckboxes,
                                        rr_num: rr_num,
                                        rr_date: rr_date,
                                        rr_status: rr_status,
                                        remarks: remarks
                                    },
                                    success: function(data) {
                                        if (data.indexOf("po number and item number") !== -1) {
                                            //   alert("po number and item number already existing using the same data cannot be apply");
                                            Swal.fire({
                                                icon: 'warning',
                                                title: 'Data Already Used',
                                                text: 'Po Number and Item Number already existing using the same data cannot be apply',
                                            })
                                            //   console.log("Response: " + data);
                                            //  console.log("test1");
                                        }/* else if (data.indexOf("existing") !== -1) { //the existing is keep triggering like 1/100 changes from nowhere
                                            Swal.fire({
                                                icon: 'warning',
                                                title: 'Similar Data',
                                                text: 'RR Number that will update is identical to the Po Number, So Number, Item Number, Only One RR Number can use for the same so,po and item',
                                            })
                                        }*/ else if (data.indexOf("already in the database") !== -1) {
                                            alert("Duplicate entry!!!");
                                        } else {
                                            console.log(myCheckboxes);
                                            Swal.fire({
                                                icon: 'success',
                                                title: 'Successfully',
                                                text: 'Data Save Successfully',
                                            }).then(() => {
                                                location.reload(true);
                                            });
                                        }
                                    },
                                    beforeSend: function() {
                                    }
                                });
                            } //else
                        }); //swal trigger of completed
                    }
                    //partial always trigger here
                    //this triger both at inserting and updating and most important the partial status
                    else {
                        Swal.fire({
                            title: 'Do you want to save?',
                            showDenyButton: true,
                            confirmButtonText: 'Yes',
                            denyButtonText: 'No',
                        }).then((result) => {
                            let c = result.isConfirmed;
                            if (c == true) {

                                $.ajax({
                                    type: 'post',
                                    url: 'process_mer/mere.php',
                                    data: {
                                        myCheckboxes: myCheckboxes,
                                        rr_num: rr_num,
                                        rr_date: rr_date,
                                        rr_status: rr_status,
                                        remarks: remarks
                                    },
                                    success: function(data) {
                                        if (data.indexOf("Stat of Completed has found") !== -1) {
                                            //alert("You cannot add anymore RR number because the Po number contain a Completed Status");
                                            Swal.fire({
                                                icon: 'warning',
                                                title: 'A PO Number is Completed',
                                                text: 'RR Number cannot be add anymore because the Po number contain a Completed Status',
                                            })
                                        }/* else if (data.indexOf("existing") !== -1) {
                                            Swal.fire({
                                                icon: 'warning',
                                                title: 'Data is 100% similar',
                                                text: 'RR Number that will update is so identical to the Po Number, So Number, Item Number',
                                            })
                                        }*/ else {
                                            //console.log(myCheckboxes);
                                            Swal.fire({
                                                icon: 'success',
                                                title: 'Successfully',
                                                text: 'Data Save Successfully',
                                            }).then(() => {
                                                location.reload(true);
                                            });
                                        }
                                    },
                                    beforeSend: function() {
                                    }
                                });
                            } //else bracket
                        }); //swal confirm
                    }

                });
});
</script>
<?php
} else {
    header("location:../index.php");
}
?>
</body>

</html>