<?php
session_start();
include("../connection/connection.php");
if (isset($_SESSION['username']) && $_SESSION['department'] == "admin") {
    include("include/cookie.php");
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
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.2/css/all.min.css" />

        <!--both is for the bootstrap-->
        <!-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
         <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
-->
        <!--downloaded package ni swal too dawala -->
        <link rel="stylesheet" href="sweetalert2/sweetalert2.min.css">
        <script src="sweetalert2/sweetalert2.all.min.js"></script>


        <!-- for disable and unable; wait for this script have conflict-->
        <!--<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>-->

        <style type="text/css">
            /*to balance the table size */
            .edit-input {
                width: 100%;
                position: relative;
                margin-left: -10%;
            }

            .p-core {
                background: #e60000;
            }

            .p-combo {
                color: #fff;
                height: 100%;
                font-size: 20px;
                font-family: consolas;
            }
        </style>
        <style type="text/css">
            /*thid design is for the script in the dynamic table */
            .dyn-tr {
                width: 100% !important;
                resize: none;
            }

            .dyn-txtarea {
                width: 200px !important;
                height: 10vh;
                resize: none;
            }

            .dyn-input {
                width: 90% !important;
                resize: none;
            }

            .dyn-td {
                resize: none;
                width: 100%;
            }

            .dyn-select {
                resize: none;
                width: 200px !important;
            }

            .itm-num {
                width: 100% !important;
            }

            .dyn-lcf {
                width: 70px !important;
            }

            .dyn-lead {
                width: 120px !important;
            }

            .dyn-qty {
                width: 80px !important;
            }

            .dyn-pri {
                width: 150px !important;
            }
        </style>
        <style type="text/css">
            .btn-info {
                background: linear-gradient(45deg, #009900 70%, #5cd65c);
                color: #ebfaeb;
                border-radius: 5px;
            }

            .btn-info:hover {
                background: linear-gradient(45deg, #009900 20%, #5cd65c);
                color: #ebfaeb;
                border-radius: 5px;
            }

            #save-all {
                background: linear-gradient(45deg, #009900 20%, #5cd65c);
                color: #ebfaeb;
                border-radius: 5px;
                font-size: 1.3em;
                font-weight: 600;
            }

            #add-row {
                background: linear-gradient(45deg, #0000cc 20%, #4d4dff);
                color: #ebfaeb;
                border-radius: 5px;
                font-size: 1.3em;
                font-weight: 600;
            }

            .btn-danger {
                background: linear-gradient(45deg, #b32400 20%, #ff5c33);
                color: #ebfaeb;
                border-radius: 5px;
            }
        </style>
    </head>

    <body>

        <!--Header-part-->
        <div id="header">
            <h1><a href="index.php">Dashboard</a></h1>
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
        if (isset($_GET['so_number'])) {
            $_SESSION['so_number'] = $_GET['so_number'];
        }
        ?>
        <!--sidebar-menu-->
        <!--main-container-part-->
        <div id="content">
            <div id="content-header">
                <?php include("include/home.php") ?>
            </div>
            <!--breadcrumbs-->
            <div class="container-fluid">
                <div class="row-fluid">
                    <div class="span9">
                        <div class="widget-box">
                            <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                                <h5>Add Item on Sales Order</h5>
                            </div>
                            <!--eto pang border -->
                            <div class="container-fluid" style="border-bottom: 1px solid #cccccc;">
                                <div class="row-fluid">
                                    <!-- Existing table -->
                                    <div class="span8">
                                    </div>
                                    <!--the first container of the dynamic -->
                                    <div class="span13" style="margin-left: -1%; margin-top: -3%;">
                                        <div class="widget-box">
                                            <div class="widget-content" style="overflow-x:scroll;">
                                                <table class="table table-bordered" style="resize:none !important;">
                                                    <thead> <label class="control-label">SO NUMBER:</label>
                                                        <input type="text" id="sonum" name="sonum" class="span2" value="<?php echo $_SESSION['so_number']; ?>" readonly />
                                                        <p id="error"></p>
                                                        <tr>
                                                            <th colspan="1" class="span2">Type Selection</th>
                                                            <th colspan="1" class="span3">Category</th>
                                                            <th colspan="1" class="span2">Item Number</th>
                                                            <th colspan="1" class="span2">LCF</th>
                                                            <th colspan="1" class="span2">Lead Time</th>
                                                            <th colspan="1" class="span2">Panel Description</th>
                                                            <th colspan="1" class="span2">Quantity</th>
                                                            <th colspan="1" class="span2">Unit Price</th>
                                                            <th colspan="1" class="span1">Delete</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="additional-items">
                                                        <!-- dito papupunta yun sa dynamic scripting -->
                                                    </tbody>
                                                </table>
                                                <button type="button" id="add-row" class="btn btn-primary"><span class="icon icon-plus"></span> Add Row</button>
                                                <button type="button" id="save-all" class="btn btn-success"> <span class="icon icon-save"></span> Save All</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!--the second container of the upload -->
                        </div>
                    </div>
                    <div class="span3">
                        <div class="widget-box upload-design">
                            <div class="widget-title"> <span class="icon"> <i class="icon-upload-alt"></i> </span>
                                <h5>UPLOAD FILE</h5>
                            </div>
                            <div class="widget-content">
                                <div class="control-group">
                                    <input type="file" id="item_file" name="item_file">
                                </div>
                                <div class="control-group">
                                    <button type="button" id="upload_file" class="btn btn-info">UPLOAD FILE</button>
                                </div>
                            </div>
                        </div>
                        <div class="widget-box item-design">
                            <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
                                <h5>Item Details</code></h5>
                            </div>
                            <div class="widget-content">
                                <ul class="site-stats">
                                    <li class="bg_lh">
                                        <i class="icon-reorder"></i>
                                        <strong>
                                            <?php
                                            $so = $_GET['so_number'];
                                            $sql_data = "SELECT sum(qty*unit_price),count(item_id) from item where so_number = '$so'";
                                            $query_data = mysqli_query($con, $sql_data);
                                            $item_data = mysqli_fetch_row($query_data);
                                            $amount = $item_data[0];
                                            echo $item_data[1];
                                            ?>
                                        </strong>
                                        <small>Total Items</small>
                                    </li>
                                    <li class="bg_lh"><i class="icon-shopping-cart"></i>
                                        <strong><?php echo number_format($amount, 2); ?></strong> <small>Total
                                            Amount</small>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <!--third container is for the update-->
                <div class="row-fluid">
                    <div class="span12">
                        <div class="widget-box">
                            <div class="widget-title"> <span class="icon"> <i class=" icon-list-ul"></i> </span>
                                <h5>List of Items</h5>
                            </div>
                            <div class="widget-content" style="overflow-x:auto;">
                                <table class="table table-bordered data-table" id="so_table">
                                    <thead>
                                        <tr>
                                            <th>SO NUMBER</th>
                                            <th>ITEM NUMBER</th>
                                            <th>QUANTITY</th>
                                            <th class="span2">UNIT PRICE</th>
                                            <th>TOTAL PRICE</th>
                                            <th>SECTION</th>
                                            <th class="span2">LCF</th>
                                            <th class="span2">LEAD TIME</th>
                                            <th>IUM</th>
                                            <th>PANEL DESCRIPTION</th>
                                            <th>PRODUCTION LINE</th>
                                            <th>ENGINEER IN CHARGE</th>
                                            <th class="span2">ITEM TYPE</th>
                                            <th class="span3">CATEGORY</th>
                                            <th>STATUS</th>
                                            <th>COMMENT</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>

                                    <script type="text/javascript">
                                        //Temporary for the comma issue
                                        function validatePrice(inputElement) {
                                            let inputValue = inputElement.value;
                                            // Remove leading zeros
                                            //  inputValue = inputValue.replace(/^0+/, '');
                                            const regex = /^[0-9\s\_]+$/;
                                            if (!regex.test(inputValue)) {
                                                // If the input contains disallowed characters, clear them
                                                // yun nasa regex lng ang pwede i input
                                                inputElement.value = inputValue.replace(new RegExp(`[^0-9\\s\\.,]+`, 'g'), '');
                                            }
                                        }
                                    </script>
                                    <tbody>
                                        <?php
                                        $so_num = $_SESSION['so_number'];
                                        //this is left join table for item_lead_time withn columnm
                                        /* */
                                        /*Select i.*,ilt.lead_time from item i
                                                    LEFT JOIN item_lead_time ilt
                                                    on i.so_number = ilt.so_number AND i.item_number = ilt.item_number
                                                    WHERE i.so_number = '$so_num' ORDER BY i.item_number * 1 ASC*/
                                        $sql = "
                                            SELECT
                                            i.*,
                                            ilt.lead_time,
                                            mt.status AS lock_stat,
                                            mt.department_id
                                            FROM item i
                                            LEFT JOIN item_lead_time ilt
                                            ON i.so_number = ilt.so_number AND i.item_number = ilt.item_number
                                            LEFT JOIN merchandising_task mt
                                            ON i.so_number = mt.so_number AND i.item_number = mt.item_number
                                            WHERE i.so_number = '$so_num'
                                            GROUP BY i.item_number
                                            ORDER BY i.item_number * 1 ASC
                                            ";
                                        //remove this -> AND mt.department_id = 5 so the mock up and switchgear or manufacturing show up in the table
                                        //mt.department_id = 5 mean QA department once it reach the statys of completed it will dissapear the icon of delete and edit
                                        //$sql1 = "Select lead_time from item_lead_time WHERE so_number = '$so_num' ORDER BY item_number";
                                        $result_set = mysqli_query($con, $sql);
                                        if (mysqli_num_rows($result_set) > 0) {
                                            while ($row = mysqli_fetch_assoc($result_set)) {
                                                $total = ($row['qty'] * $row['unit_price']);
                                                $lock = $row['lock_stat'];
                                        ?>
                                                <tr id="items<?php echo $row['item_id']; ?>">
                                                    <td><?php echo $row['so_number'] ?></td>
                                                    <!--############################# For Item Number #########################-->
                                                    <td class="item-number-td custom-edit">
                                                        <span class="editable">
                                                            <?php echo $row['item_number']; ?>
                                                        </span>
                                                        <input type="hidden" id="up_item_hidden" name="up_item_hidden" class="up_item_hidden" value="<?php echo $row['item_number']; ?>">
                                                        <input type="text" id="up_item" name="up_item" oninput="validateInput(this);" class="edit-input" style="display: none;">
                                                    </td>
                                                    <!--###################################### For Quantity ########################-->
                                                    <td class="qty-td custom-edit">
                                                        <span class="editable">
                                                            <?php echo $row['qty']; ?>
                                                        </span>
                                                        <input type="number" id="up_qty" name="up_qty" class="edit-input" min=0 oninput="validity.valid||(value='');" style="display: none;">
                                                    </td>
                                                    <!--########################### For Unit Price ################################-->
                                                    <td class="unit-price-td custom-edit">
                                                        <span class="editable">
                                                            <?php // echo $row['unit_price'];
                                                            ?>
                                                            <?php
                                                            //     $price_comma = $row['unit_price'];
                                                            //  echo rtrim(rtrim(number_format($price_comma, 2), '.'), ',');
                                                            // echo number_format($row['unit_price'], 2, '.', ',');
                                                            // $formatted_price = number_format((float)$row['unit_price'],2,".",",");
                                                            //echo $formatted_price;
                                                            echo number_format($row["unit_price"], 2, ".", ",");
                                                            //   echo $unit_price =  $row["unit_price"];
                                                            //    echo number_format($unit_price,2,".",",");

                                                            ?>
                                                        </span><!--try ko too balikan sa future yun type=text to input oninput="validateInput(this);"-->
                                                        <input type="text" id="up_unit_price" name="up_unit_price" min="0.01" oninput="validatePrice(this);" step="0.01" oninput="validity.valid||(value='');" class="edit-input" style="display: none;">
                                                    </td>
                                                    <td><?php echo number_format($total, 2, '.', ','); ?></td>
                                                    <td><?php echo $row['section'] ?></td>
                                                    <!--########################### For LCF ###########################-->
                                                    <!-- tip the $lcfRow is use if its $row is use an error-->
                                                    <td class="lcf-td custom-edit">
                                                        <span class="editable">
                                                            <?php echo $row['lcf']; ?>
                                                        </span>
                                                        <div class="edit-select" style="display: none;">
                                                            <select id="up_lcf" name="lcf[]" class="span20 select2">

                                                                <!-- Add a blank option at the beginning -->
                                                                <option value="">none</option>
                                                                <!-- Change the value of the first option to be the current value -->
                                                                <option value="<?= $row['lcf'] ?>" selected><?= $row['lcf'] ?></option>
                                                                <?php
                                                                // Get all LCF options from the database
                                                                $sql = "SELECT lcf FROM lcf_table";
                                                                $lcf_result_set = mysqli_query($con, $sql);
                                                                if (mysqli_num_rows($lcf_result_set) > 0) {
                                                                    while ($lcfRow = $lcf_result_set->fetch_assoc()) {
                                                                        echo '<option value="' . $lcfRow['lcf'] . '">' . $lcfRow['lcf'] . '</option>';
                                                                    }
                                                                }
                                                                ?>

                                                            </select>
                                                        </div>
                                                    </td>
                                                    <!--########################## For Lead Time #####################################-->
                                                    <td class="lead-time-td custom-edit" data-lt="<?php echo $row['lead_time']; ?>">
                                                        <span class="editable">
                                                            <?php if ($row['lead_time'] == 1) {
                                                                echo $row['lead_time'] . ' Week';
                                                            } elseif ($row['lead_time'] == "") {
                                                                echo $row['lead_time'];
                                                            } else {
                                                                echo $row['lead_time'] . ' Weeks';
                                                            }
                                                            ?>
                                                        </span>
                                                        <div class="edit-select" style="display: none;">
                                                            <select id="up_lead_time" name="additional_lt[]" class="span20 select2 edit-select">
                                                                <option value="">none</option>
                                                                <?php
                                                                // $sql = "SELECT lead_time FROM lcf_lead_time ORDER BY lead_time ASC"; former use
                                                                $sql = "SELECT lead_time FROM lcf_lead_time ORDER BY lead_time";
                                                                $lead_time_result_set = mysqli_query($con, $sql);
                                                                if (mysqli_num_rows($lead_time_result_set) > 0) {
                                                                    while ($leadrow = $lead_time_result_set->fetch_assoc()) {
                                                                        $selected2 = ($leadrow['lead_time'] == $row['lead_time']) ? "selected" : ''; //use this to get the current result
                                                                        echo '<option class="edit-select" ' . $selected2 . '  value="' . $leadrow['lead_time'] . '">' . $leadrow['lead_time'] . ' weeks</option>';
                                                                    }
                                                                }
                                                                ?>
                                                            </select>
                                                        </div>
                                                    </td>
                                                    <!-- ############################ IUM  #######################-->
                                                    <td><?php echo $row['ium'] ?></td>
                                                    <!--##################### For Panel Description #####################-->
                                                    <td class="panel-desc-td custom-edit">
                                                        <span class="editable">
                                                            <?php echo $row['panel_desc']; ?>
                                                        </span>
                                                        <textarea id="up_panel" name="up_panel" class="edit-textarea" style="display: none;"></textarea>
                                                    </td>
                                                    <!-- ############################ PROD LINE  #######################-->
                                                    <td><?php echo $row['prod_line'] ?></td>
                                                    <!-- ############################ EIC ########################-->
                                                    <td><?php echo strtoupper($row['eic']); ?></td>
                                                    <!--##################################### For Item Type ##########################-->
                                                    <td class="item-type-td custom-edit">
                                                        <span class="editable">
                                                            <?php if ($row['item_type'] == 'm') {
                                                                echo 'Merchandising';
                                                            } else if ($row['item_type'] == 'mockup') {
                                                                echo 'Mockup';
                                                            } else {
                                                                echo $row['item_type'];
                                                            }
                                                            ?>
                                                        </span>
                                                        <div id="up_item_type" class="edit-select" style="display: none;">
                                                            <select id="up_item_type" name="item_type[]" class="span20 select2 edit-select" onchange="confirmSelectChange(this)">
                                                                <?php
                                                                $sql = "SELECT DISTINCT item_type FROM item GROUP BY item_type";
                                                                $item_type_set = mysqli_query($con, $sql);
                                                                if (mysqli_num_rows($item_type_set) > 0) {
                                                                    while ($item_typeRow = $item_type_set->fetch_assoc()) {
                                                                        //this on the bottom is not getting the update to save
                                                                        $selected = ($item_typeRow['item_type'] == $row['item_type']) ? 'selected' : '';
                                                                        // Set display value based on item type
                                                                        if ($item_typeRow['item_type'] == 'm') {
                                                                            $display_value = 'Merchandise';
                                                                        } else if ($item_typeRow['item_type'] == 'mockup') {
                                                                            $display_value = 'Mockup';
                                                                        } else if ($item_typeRow['item_type'] === null && $item_typeRow['item_type'] == '') {
                                                                            $display_value = 'Switchgear';
                                                                        } else {
                                                                            $display_value = '';
                                                                        }
                                                                        echo '<option  class="edit-select" ' . $selected . ' value="' . $item_typeRow['item_type'] . '">' . $display_value . '</option>';
                                                                    }
                                                                }
                                                                ?>
                                                            </select>
                                                            <!--################# For Category Item ####################-->
                                                    <td class="category-item-td custom-edit">
                                                        <?php if ($row['category_item'] == NULL) { ?>
                                                            <span class="editable">
                                                            </span>
                                                            <div id="up_category" class="edit-select" style="display: none;">
                                                                <select id="up_category" name="up_category" class="span20 select2 edit-select">
                                                                    <option value=""></option>
                                                                    <?php
                                                                    $sql = "SELECT DISTINCT categoryID, category_name FROM category_lvl ORDER BY categoryID ASC";
                                                                    $cat_result_set = mysqli_query($con, $sql);
                                                                    if (mysqli_num_rows($cat_result_set) > 0) {
                                                                        while ($catRow = $cat_result_set->fetch_assoc()) {
                                                                            $selected = ($catRow['category_name'] == $row['category_item']) ? 'selected' : ''; //use this to get the current result
                                                                            echo '<option  class="edit-select" ' . $selected . ' value="' . $catRow['category_name'] . '">' . $catRow['category_name'] . '</option>';
                                                                        }
                                                                    }
                                                                    ?>
                                                                </select>
                                                            </div>
                                                        <?php } else {  ?>
                                                            <span class="editable">
                                                                <?php echo $row['category_item']; ?>
                                                            </span>
                                                            <div id="up_category" class="edit-select" style="display: none;">
                                                                <select id="up_category" name="up_category" class="span20 select2 edit-select">
                                                                    <option value=""></option>
                                                                    <?php
                                                                    $sql = "SELECT DISTINCT categoryID, category_name FROM category_lvl ORDER BY categoryID ASC";
                                                                    $cat_result_set = mysqli_query($con, $sql);
                                                                    if (mysqli_num_rows($cat_result_set) > 0) {
                                                                        while ($catRow = $cat_result_set->fetch_assoc()) {
                                                                            $selected = ($catRow['category_name'] == $row['category_item']) ? 'selected' : ''; //use this to get the current result
                                                                            echo '<option  class="edit-select" ' . $selected . ' value="' . $catRow['category_name'] . '">' . $catRow['category_name'] . '</option>';
                                                                        }
                                                                    }
                                                                    ?>
                                                                </select>
                                                            </div>
                                                        <?php  } ?>

                                                    </td>
                                                    <!--################ Process ##################### -->
                                                    <td>
                                                        <?php if ($row['is_approve'] == 'yes') {
                                                            echo 'Ongoing Process..';
                                                        } else {
                                                            echo 'Pending';
                                                        } ?>
                                                    </td>
                                                    <td><button class="btn f-icon" onclick="btn_comment('<?= $row['so_number'] ?>','<?= $row['item_number'] ?>',this)"><i class="fas fa-comment-dots"></i></button>
                                                    </td>
                                                    <!--######################### Instead of "Edit" and "Delete" buttons, show input fields for editing ##########################-->

                                                    <td>
                                                        <?php if ($row['item_type'] == 'm') {
                                                                if ($lock == "Completed"  && $row['is_approve'] == 'yes') { ?>
                                                                    <a class="btn" style="background: #2E363F; color:white;"> <span class="icon icon-lock"></span></a>
                                                                <?php } else { ?>
                                                                    <a class="btn btn-danger" onclick="deleteItem('<?php echo $row['item_id']; ?>','<?php echo $row['so_number']; ?>','<?php echo $row['item_number']; ?>')">
                                                                        <span class="icon icon-trash"></span>
                                                                    </a>
                                                                    <!-- Edit Button (View Mode) -->
                                                                    <a href="javascript:void(0)" onclick=" holdfunc = function () {return false}" class="btn btn-info edit-button">
                                                                        <span class="icon icon-pencil"></span>
                                                                    </a>
                                                            <?php }
                                                            }else{
                                                                if($row['date_approve']==""){ ?>
                                                                     <a class="btn btn-danger" onclick="deleteItem('<?php echo $row['item_id']; ?>','<?php echo $row['so_number']; ?>','<?php echo $row['item_number']; ?>')">
                                                                        <span class="icon icon-trash"></span>
                                                                    </a>
                                                                    <a href="javascript:void(0)" onclick=" holdfunc = function () {return false}" class="btn btn-info edit-button">
                                                                        <span class="icon icon-pencil"></span>
                                                                    </a>
                                                                    <!-- Edit Button (View Mode) -->

                                                            <?php
                                                                }else{
                                                                    echo ' <a class="btn" style="background: #2E363F; color:white;"> <span class="icon icon-lock"></span></a>';
                                                                } ?>

                                                            <?php
                                                            }
                                                            ?>
                                                    </td>

                                                </tr>
                                        <?php }
                                        } ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <script type="text/javascript">
                            function confirmSelectChange(selectElement) {
                                const newValue = selectElement.value;
                                const currentItemType = selectElement.dataset.currentValue;
                                const currentText = selectElement.dataset.currentText;

                                if (currentItemType === undefined) {
                                    selectElement.dataset.currentValue = newValue;
                                    selectElement.dataset.currentText = selectElement.options[selectElement.selectedIndex].text;
                                } else if (currentItemType !== newValue) {
                                    if (currentItemType === "m") {
                                        const userConfirmed = confirm("Are you sure you want to change the item type to " + selectElement.options[selectElement.selectedIndex].text + "?");
                                        if (!userConfirmed) {
                                            // If the user cancels, revert both the value and the displayed text to the previous value
                                            selectElement.value = currentItemType;
                                            selectElement.options[selectElement.selectedIndex].text = currentText;
                                        }
                                    } else {
                                        // If the option is not "Merchandise," no confirmation is required
                                        selectElement.dataset.currentValue = newValue;
                                        selectElement.dataset.currentText = selectElement.options[selectElement.selectedIndex].text;
                                    }
                                }
                            }
                        </script>
                        <script type="text/javascript">
                            // Scripting logic for dynamic opening and closing ✔
                            // bug the closing part is not working yet
                            $(document).ready(function() {
                                $(document).on('change', 'select[name="item_type[]"]', function() {
                                    var itemTypeSelectUp = $(this);
                                    var UpselectedValue = itemTypeSelectUp.val();
                                    var categorySelectup = itemTypeSelectUp.closest('tr').find('select[name="up_category"]');
                                    if (UpselectedValue === 'm') {
                                        if (!categorySelectup.hasClass('select2-hidden-accessible')) {
                                            categorySelectup.prop('disabled', false);
                                            categorySelectup.select2(); // Initialize Select2 when enabling
                                        }
                                    } else {
                                        categorySelectup.prop('disabled', false);
                                        categorySelectup.val('').trigger(
                                            'change'); // Clear selection and trigger change event for Select2
                                    }
                                    //reverse logic for this one
                                    if (UpselectedValue === 'mockup' || UpselectedValue === '') {
                                        if (!categorySelectup.hasClass('select2-hidden-accessible')) {
                                            categorySelectup.prop('disabled', true);
                                            categorySelectup.select2(); // Initialize Select2 when enabling
                                        }
                                    } else {
                                        categorySelectup.prop('disabled', false); //false so the m will start open
                                        // categorySelectup.val('').trigger(
                                        //   'change'); // Clear selection and trigger change event for Select2
                                    } /* */
                                });
                                $('select[name="up_category"]').select2();
                                $('select[name="item_type[]"]').change();
                            });
                        </script>
                        <script type="text/javascript">
                            // Attach event listeners to all edit buttons
                            const editButtons = document.querySelectorAll('.edit-button');
                            editButtons.forEach(button => {
                                button.addEventListener('click', function() {
                                    toggleEdit(this);
                                });
                            });
                            //dyanmic affect para sa edit to save and save to edit
                            function toggleEdit(button) {
                                const iconElement = button.querySelector('.icon');
                                const row = button.closest('tr');
                                // Target the custom-edit class for specific <td> elements
                                const tds = row.querySelectorAll('.custom-edit');
                                //first validation try
                                //  const qtyValidation = document.getElementById('up_qty')
                                //  const qtyTRIG = parseFloat(qtyValidation.value);
                                var updatedData = [];

                                if (iconElement.classList.contains('icon-pencil')) {
                                    // Switch to edit mode
                                    iconElement.classList.remove('icon-pencil');
                                    iconElement.classList.add('icon-save'); //ang parte na too ang kumukuha nun sa may save
                                    iconElement.style.backgroundColor = 'green';
                                    // Loop through all custom-edit <td> elements and show the input fields or select elements
                                    tds.forEach(td => {

                                        const editableContent = td.querySelector('.custom-edit .editable'); //8
                                        const editInput = td.querySelector('.custom-edit .edit-input'); //3
                                        const editSelect = td.querySelector('.custom-edit .edit-select'); //4
                                        const editTextarea = td.querySelector('.custom-edit .edit-textarea') //1
                                        //editSelect.querySelector('select').val($(this).data('lt'));

                                        if (editInput) {
                                            // This is an input field
                                            editableContent.style.display = 'none';
                                            editInput.style.display = 'inline-block';
                                            editInput.value = editableContent.textContent.trim();
                                        } else if (editSelect) {
                                            // This is a select element
                                            editableContent.style.display = 'none';
                                            editSelect.style.display = 'block';
                                            editSelect.querySelector('select').value //= editableContent.textContent
                                                .trim();
                                        } else if (editTextarea) {
                                            // This is a textarea element
                                            editableContent.style.display = 'none';
                                            editTextarea.style.display = 'block';
                                            editTextarea.value = editableContent.textContent.trim();
                                        }
                                        // Store the original content in a data attribute for later comparison
                                        td.dataset.originalContent = editableContent.textContent.trim();
                                    });
                                } else {
                                    //it working not also use inner join  left at the table to work
                                    const uniqueNum = row.querySelector('td:nth-child(2) input:nth-child(3)').value;
                                    // Switch back to view mode (Save icon clicked)
                                    iconElement.classList.remove('icon-save');
                                    iconElement.classList.add('icon-pencil');
                                    iconElement.style.backgroundColor = '';

                                    // Handle dropdown selection
                                    const selectElement = row.querySelector('.edit-select select');
                                    const selectedValue = selectElement.value;

                                    // Loop through all <option> elements to find and set the selected attribute
                                    for (const option of selectElement.options) {
                                        if (option.value === selectedValue) {
                                            option.selected = true;
                                        } else {
                                            option.selected = false; // Deselect other options
                                        }
                                    }
                                    // Validate for quantity, unit price
                                    const upQtyInput = row.querySelector('#up_qty'); // for quantity
                                    const qtyValue = parseInt(upQtyInput.value, 10); // Parse the value as an integer

                                    const upUnitInput = row.querySelector('#up_unit_price'); // for unit price
                                    const unitValue = parseFloat(upUnitInput.value);


                                    if (isNaN(qtyValue) || qtyValue === 0) {
                                        // alert('Quantity cannot be Zero or empty.');
                                        Swal.fire({
                                            icon: 'warning',
                                            title: 'Wrong Input',
                                            text: 'Quantity cannot be Zero or empty.',
                                        })
                                        upQtyInput.value = '1'; // Reset to 1 kung zero
                                        return;
                                    }

                                    if (isNaN(unitValue) || unitValue < 0.01) {
                                        // alert('Unit Price cannot be less than 0.01');
                                        Swal.fire({
                                            icon: 'warning',
                                            title: 'Wrong Input',
                                            text: 'The price must not be empty or zero but 0.01 cent is valid',
                                        })
                                        upUnitInput.value = '1'; // Reset to 1 if less than 0.01
                                        return;
                                    }
                                    // Loop through all custom-edit <td> elements and save the edited values
                                    const hasEdits = Array.from(tds).some(td => {
                                        const editableContent = td.querySelector('.editable');
                                        const editInput = td.querySelector('.edit-input');
                                        const editSelect = td.querySelector('.edit-select');
                                        const editTextarea = td.querySelector('.edit-textarea');

                                        if (editInput) {
                                            return editInput.value !== editableContent.textContent.trim();
                                        } else if (editSelect) {
                                            return editSelect.querySelector('select').value !== editableContent.textContent.trim();
                                        } else if (editTextarea) {
                                            return editTextarea.value !== editableContent.textContent.trim();
                                        }
                                        return false;
                                    });
                                    tds.forEach(td => {
                                        const editableContent = td.querySelector('.editable'); //8
                                        const editInput = td.querySelector('.edit-input'); //3
                                        const editSelect = td.querySelector('.edit-select'); //4
                                        const editTextarea = td.querySelector('.edit-textarea'); //1
                                        if (editInput) {
                                            editableContent.style.display = 'inline-block';
                                            editInput.style.display = 'none';
                                            editableContent.textContent = editInput.value;
                                        } else if (editSelect) {
                                            editableContent.style.display = 'inline-block';
                                            editSelect.style.display = 'none';
                                            editableContent.textContent = editSelect.querySelector('select').value;
                                            //console.log(editSelect.querySelector('select').value)
                                        } else if (editTextarea) {
                                            // This is a textarea element
                                            editableContent.style.display = 'inline-block';
                                            editTextarea.style.display = 'none';
                                            editableContent.textContent = editTextarea.value;
                                        } else if (editSelect == null) {
                                            editableContent.textContent = editTextarea.value;
                                        }
                                        updatedData.push(editableContent.textContent.trim());
                                    });
                                    if (Object.keys(updatedData).length > 0) {
                                        const soNumber = row.querySelector('td:first-child').textContent;
                                        var HidNum = row.querySelector('td:nth-child(2) input:nth-child(2)').value;
                                        sendUpdatedDataToServer(updatedData, soNumber, HidNum);
                                    }
                                }
                            }
                            // Function to send updated data to the server using AJAX
                            function sendUpdatedDataToServer(updatedData, soNumber, HidNum) {
                                //console.log('Sending data to server:', updatedData, soNumber, HidNum);
                                // "switchgear"  "mockup"
                                var lcf = updatedData[3];
                                var lead_time = updatedData[4];
                                var category_base = updatedData[6];
                                var category_pick = updatedData[7];
                                if(category_base === "m" && category_pick === ""){
                                   Swal.fire({
                                        icon: 'error',
                                        title: 'Category is Empty',
                                        text: 'Merchandising Category must not be blank or empty'
                                   });
                                return;
                                }else if((category_base === "" || category_base === null || category_base === "mockup" || category_base === "switchgear") && (lcf === "" || lcf === null) && (lead_time === "" || lead_time === null)){
                                    Swal.fire({
                                        icon: 'error',
                                        title: 'LCF or Lead Time are Empty',
                                        text: 'Lcf and lead time is required for switchgear or mockup'
                                   });
                                }
                                else{
                                  // console.log(updatedData); //tama naman ??
                                $.ajax({
                                    url: 'process/itemEdited.php',
                                    type: 'POST',
                                    data: {
                                        updatedData: updatedData,
                                        soNumber: soNumber,
                                        HidNum: HidNum

                                    }, // Send updatedData object directly one word calling
                                    //might need to re-code this at the future 26/10/2023
                                    success: function(response) {
                                        console.log(response);
                                        if (response === 'item_number_exists') {
                                            Swal.fire({
                                                icon: 'error',
                                                title: 'Item Number Currently Existing',
                                                text: 'The item number is existing also 01-09 is counted as 1-9'
                                            })
                                            // alert('Item number already exists. Please choose a unique item number.');
                                        } else if (response === '1') {
                                            alert('Data updated successfully.');
                                        } else {
                                            Swal.fire({
                                                icon: 'success',
                                                title: 'Updated',
                                                text: 'You can refresh to see the changes',
                                            }).then((result) => {
                                                if (result.isConfirmed) {
                                                    location.reload();
                                                }
                                            });
                                            setTimeout(function() {
                                                location.reload();
                                            }, 3000); // 3000 milliseconds = 3 seconds

                                        }
                                    },
                                    error: function() {
                                        alert('An error occurred while updating data.');
                                    }
                                });

                            }//else of category_base === "m" && category_pick === ""
                                console.log('AJAX request sent');
                            }
                        </script>
                    </div>
                    <div id="myModal" class="modal hide">
                        <div class="modal-header">
                            <h3>Confirmation</h3>
                        </div>
                        <div class="modal-body p-core">
                            <p class="p-combo">⚠ Are you sure you want to delete this item?</p>
                            <input type="hidden" id="itemid" />
                            <input type="hidden" id="sonum" />
                            <input type="hidden" id="itemnum" />
                        </div>
                        <div class="modal-footer"> <a data-dismiss="modal" class="btn btn-primary" href="#" id="confirm">Confirm</a> <a data-dismiss="modal" id="cancel" class="btn" href="#">Cancel</a>
                        </div>
                    </div>
                </div>
                <div id="chat_modal" class="modal hide">
                    <div class="modal-header">
                        <h3>Remarks</h3>
                    </div>
                    <div class="modal-body">
                        <div class="span3">
                            <div class="chat-users panel-right2">
                                <div class="panel-title">
                                    <h5>Department List</h5>
                                </div>
                                <div class="panel-content nopadding">
                                    <ul class="contact-list">
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="span9">
                            <div class="wrapper1">
                                <section class="chat_area">
                                    <header>
                                        Chat to
                                        <div class="details">
                                            <span class="to_department"></span>
                                            <p></p>
                                        </div>
                                    </header>
                                    <div class="chat-box">
                                    </div>
                                    <form action="#" class="typing-area">
                                        <input type="hidden" name="dpmnt" id="dpmnt">
                                        <input type="hidden" name="outgoing_id" id="outgoing_id">
                                        <input type="hidden" name="incoming_id" id="incoming_id">
                                        <input type="text" name="message" class="input-field" placeholder="Type a message here">
                                        <button><i class="fab fa-telegram-plane"></i></button>
                                    </form>
                                </section>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer"><a data-dismiss="modal" id="close_modal" class="btn" href="#">Cancel</a>
                    </div>
                </div>
            </div>
        </div>
        </div>
        <!--Footer-part-->
        <div class="row-fluid">
            <div id="footer" class="span12"><a href="#">Fujihaya Electric </a> </div>
        </div>
        <!--end-Footer-part-->
        <script src="js/matrix.js"></script>
        <script src="js/matrix.tables.js"></script>
        <script src="js/jquery.min.js"></script>
        <script src="js/jquery.ui.custom.js"></script>
        <script src="js/bootstrap.min.js"></script>
        <script src="js/jquery.uniform.js"></script>
        <script src="js/select2.min.js"></script><!--dami neto minsan natatamaan -->
        <script src="js/jquery.dataTables.min.js"></script>
        <script type="text/javascript" src="javascript/chat.js"></script>
        <!--eto yun dalawa link sa baba ay for swal -->
        <!-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.18/dist/sweetalert2.min.css">
         <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.18/dist/sweetalert2.all.min.js"></script>-->
        <script>
            function btn_comment(so_num, item_number, t) {
                $('#chat_modal').show();
                $('#outgoing_id').val(so_num);
                $('#incoming_id').val(item_number);

                $.ajax({
                    type: 'post',
                    url: 'process/get_num_message.php',
                    data: {
                        so_num: so_num,
                        item_number: item_number
                    },
                    success: function(data) {
                        $('.contact-list').html(data);
                        $('.contact-list li').click(function(e) {
                            e.preventDefault();
                            $dept = $(this).attr("data-target");
                            $('.to_department').html($dept);
                            $('#dpmnt').val($dept);
                            $('.active').removeClass("active");
                            $(this).parent('li').addClass('active');
                        })

                    }
                });
            }
            //check delete
            function deleteItem(item_id, sonum, itemnum) {
                //$('#items'+item_id).hide('slow');
                //var conf = confirm()
                $('#myModal').show();
                $('#itemid').val(item_id);
                $('#sonum').val(sonum);
                $('#itemnum').val(itemnum);
            }
            $(document).ready(function() {
                $('#close_modal').click(function(e) {
                    e.preventDefault();
                    $('#chat_modal').hide();
                })
                autonum(function(data) {
                    item_num = $('#item_num').val((data * 1) + 1);
                    //alert(data*1)
                }, $('#sonum').val());
                $('#cancel').click(function() {
                    $('#myModal').hide();
                })
                $('#confirm').click(function() {
                    var itemid = $('#itemid').val();
                    var sonum = $('#sonum').val();
                    var itemnum = $('#itemnum').val();
                    $.ajax({
                        type: 'post',
                        url: 'process/delete_item.php',
                        data: {
                            itemid: itemid,
                            sonum: sonum,
                            itemnum: itemnum
                        },
                        success: function(data) {
                            if (data == 1) {
                                //location.reload(true);
                                $('#items' + itemid).hide('slow');
                                $('#myModal').hide();
                            }
                        }
                    })
                })
                $('#upload_file').click(function() {
                    var sonum = $('#sonum').val();
                    var item_file = $('#item_file').val().split('.').pop().toLowerCase();
                    var csv_file = $('#item_file').val();
                    if ($.inArray(item_file, ['csv']) == -1) {
                        alert('invalid file!');
                    } else {
                        var file_data = $('#item_file').prop('files')[0];
                        var form_data = new FormData();
                        form_data.append('file_data', file_data);
                        form_data.append('sonum', sonum);
                        $.ajax({
                            type: 'post',
                            url: 'process/readCsv.php',
                            contentType: false,
                            processData: false,
                            cache: false,
                            data: form_data,
                            success: function(data) {
                                /*if (data.charAt(0) == 1) {
                                    alert("Successfully Added!");
                                    location.reload(true);
                                } else if (data == 2) {
                                    alert("Invalid so number in files!");
                                    $('#upload_file').removeAttr("disabled", "disabled");
                                    $('#upload_file').html("UPLOAD FILE");
                                } else if (data.charAt(0) == 3) {
                                    alert("Existing item number!");
                                    $('#upload_file').removeAttr("disabled", "disabled");
                                    $('#upload_file').html("UPLOAD FILE");
                                }*/
                                console.log(data);
                            },
                            beforeSend: function() {
                                $('#upload_file').attr("disabled", "disabled");
                                $('#upload_file').html("Reading....");
                            }
                        })
                    }
                })

                // Save All Data (previously #save button)
                $('#save-all').click(function() {
                    var sonum = $('#sonum').val();
                    var item_num = $('#item_num').val();
                    var desc = $('#desc').val();
                    var item_qty = $('#item_qty').val();
                    var unit_price = $('#unit_price').val();
                    var selectedCategory = $('#Category').val();
                    var lcf = $('#lcf').val();
                    var lt = $('#lt').val();
                    var item_type = $('#item_type').val();
                    var isDescriptionEmpty, isQuantityEmpty, isPriceEmpty, isAdditional_lcf, isAdditional_lt;
                    // Set button state to "Loading"
                    $('#save-all').html("Loading");
                    $('#save-all').attr('disabled', 'disabled');

                    if (
                        item_num == "" ||
                        item_num == 0 ||
                        desc == "" ||
                        desc == 0 ||
                        item_qty == "" ||
                        item_qty == 0 ||
                        unit_price == "" ||
                        unit_price == 0 ||
                        lt == "" ||
                        lt == 0 ||
                        lcf == "" ||
                        lcf == 0
                    ) {
                        $('#errorlogs').css({
                            'font-style': 'italic',
                            'color': 'red'
                        });
                        $('#errorlogs').html("Please complete the form!"); //currently hindi to na labas ❌
                        // Reset button state
                        $('#save-all').html("Save All");
                        $('#save-all').removeAttr('disabled');
                    } else if (item_num == "NaN") // hindi na too nagana ❌
                    {
                        alert("Invalid Input!");
                        // Reset button state
                        $('#save-all').html("Save All");
                        $('#save-all').removeAttr('disabled');
                    } else {

                        var isDescriptionEmpty = false;
                        var isQuantityEmpty = false;
                        var isPriceEmpty = false;
                        var isAdditional_lcf = false;
                        var isAdditional_lt = false;

                        $('#additional-items tr').each(function() {
                            var $row = $(this);

                            var item_type = $row.find('select[name="item_type"]').val();

                            var isDescEmpty = false;
                            var isQtyEmpty = false;
                            var isPriceEmpty = false;
                            var isAdditional_lcf_empty = false;
                            var isAdditional_lt_empty = false;

                            // Get the values for each field in the row
                            //var item_num = $row.find('input[name="item_num"]').val();
                            var desc = $row.find('textarea[name="additional_desc[]"]').val().replace(/\n/g, ' ');
                            var item_qty = $row.find('input[name="additional_quantityy[]"]').val();
                            var unit_price = $row.find('input[name="additional_unit_price[]"]').val();
                            var lt = $row.find('select[name="additional_lt[]"]').val();
                            var lcf = $row.find('select[name="additional_lcf[]"]').val();

                            // Apply your validation conditions for each field in the row
                            isDescEmpty = desc.trim() === "";
                            isQtyEmpty = item_qty.trim() === "";
                            isPriceEmpty = unit_price.trim() === "";
                            isAdditional_lcf_empty = (lcf.trim() === "" && item_type !== 'merchandising');
                            isAdditional_lt_empty = (lt.trim() === "" && item_type !== 'merchandising');

                            // Additional validation for switchgear and mockup items
                            if (item_type === "switchgear" || item_type === "mockup") {
                                var isAdditionalDescEmpty = $row.find('textarea[name="additional_desc[]"]').filter(function() {
                                    return $(this).val().trim() === "";
                                }).length > 0;

                                var isAdditionalQuantityEmpty = $row.find('input[name="additional_quantityy[]"]').filter(function() {
                                    return $(this).val().trim() === "";
                                }).length > 0;

                                var isAdditionalPriceEmpty = $row.find('input[name="additional_unit_price[]"]').filter(function() {
                                    return $(this).val().trim() === "0" || $(this).val().trim() === "";
                                }).length > 0;

                                isDescEmpty = isDescEmpty || isAdditionalDescEmpty;
                                isQtyEmpty = isQtyEmpty || isAdditionalQuantityEmpty;
                                isPriceEmpty = isPriceEmpty || isAdditionalPriceEmpty;
                            }

                            isDescriptionEmpty = isDescriptionEmpty || isDescEmpty;
                            isQuantityEmpty = isQuantityEmpty || isQtyEmpty;
                            isPriceEmpty = isPriceEmpty || isPriceEmpty;
                            isAdditional_lcf = isAdditional_lcf || isAdditional_lcf_empty;
                            isAdditional_lt = isAdditional_lt || isAdditional_lt_empty;
                        });




                        var isCategoryEmpty = false;
                        // Check each row individually for merchandising and empty category ✔
                        $('#additional-items tr').each(function() {
                            const $row = $(this);
                            var category = $row.find('select[name="category"]').val();
                            var item_type = $row.find('select[name="item_type"]').val();
                            var selectedCategory = $row.find('select[name="Category"]').val();


                            if (item_type === 'merchandising' && selectedCategory.trim() === '') {
                                isCategoryEmpty = true;
                                return false; // Exit the loop early ✔
                            }

                        });

                        if (isDescriptionEmpty || isQuantityEmpty || isPriceEmpty || isAdditional_lcf || isAdditional_lt) {
                            Swal.fire({
                                icon: 'warning',
                                title: 'Fill Up',
                                html: 'Please fill in all required fields for Panel:<br> LCF<small style="color: green;">(optional in merchandising)</small>,<br> Lead Time<small style="color: green;">(optional in merchandising)</small>,<br> Description,<br> Quantity,<br> and Unit Price<small style="color: red;">(cannot be zero)</small',
                            });


                            // Reset button state
                            $('#save-all').html('Save All');
                            $('#save-all').removeAttr('disabled');
                        } else if (isCategoryEmpty) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: 'Please pick  (☞ﾟヮﾟ)☞ a category if you choose merchandising the category cannot be empty',
                            });
                            // Reset button state
                            $('#save-all').html('Save All');
                            $('#save-all').removeAttr('disabled');

                        } else {
                            // AJAX Request 1 - Insert multiple rows ✔
                            var rowsData = [];
                            const ajaxPromises = [];
                            $('#additional-items tr').each(function() {
                                const $row = $(this);
                                var item_num = $row.find('input[name="additional_item[]"]').val();
                                var desc = $row.find('textarea[name="additional_desc[]"]').val();
                                var item_qty = $row.find('input[name="additional_quantityy[]"]').val();
                                var unit_price = $row.find('input[name="additional_unit_price[]"]').val();
                                var lcf = $row.find('select[name="additional_lcf[]"]').val();
                                var lt = $row.find('select[name="additional_lt[]"]').val();
                                var item_type = $row.find('select[name="item_type"]').val() || '';
                                var selectedCategory = $row.find('select[name="Category"]').val(); // Set selectedCategory here
                                // Create an object to represent the row's data
                                var rowData = {
                                    sonum: sonum,
                                    item_num: item_num,
                                    desc: desc,
                                    item_qty: item_qty,
                                    unit_price: unit_price,
                                    lcf: lcf,
                                    item_type: item_type,
                                    lt: lt,
                                    category: selectedCategory // Use selectedCategory
                                };
                                rowsData.push(rowData);
                            });
                            // Continue with your code for AJAX request
                        }
                        if (rowsData.length === 0) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: 'No Rows to Save',
                            });
                            //alert("No rows to save.");
                            $('#save-all').html("Save All");
                            $('#save-all').removeAttr('disabled');
                            return;
                        }
                        $.ajax({
                            type: 'post',
                            url: 'process/insertMockUp.php',
                            data: {
                                rowsData: JSON.stringify(rowsData),
                                item_type: item_type
                            },
                            success: function(data) {
                                // Count successful insertions
                                var successfulInsertions = 0;
                                // Check each row's result
                                for (var i = 0; i < data.length; i++) {
                                    if (data[i] == 1) {
                                        successfulInsertions++;
                                    }
                                }
                                // Show an alert based on the results  ✔
                                // Inside the success function of your AJAX request
                                //may deleay after affect dito
                                if (successfulInsertions == rowsData.length) {
                                    // All rows were successfully inserted
                                    // alert("Save successful!");
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Save Successfully',
                                        text: 'Click Ok to continue or wait 3 seconds',
                                    });
                                    setTimeout(function() {
                                        location.reload(true)
                                    }, 3000); //3000 means 3 seconds of delay
                                     location.reload(true); // Reload the page
                                } else if (successfulInsertions > 0) {
                                    // Some rows were inserted, but not all
                                    Swal.fire({
                                        icon: 'warning',
                                        title: 'Some rows save, other did not',
                                        text: 'Some rows were not inserted successfully check the item number might duplicated in add row.',
                                    })
                                    //alert("Some rows were not inserted successfully.");
                                    // Iterate through the rows and remove the successfully inserted ones
                                    $('#additional-items tr').each(function(index, row) {
                                        if (data[index] == 1) {
                                            $(row).remove(); // Remove the row
                                        }
                                    });
                                } else {
                                    // No rows were inserted successfully
                                    Swal.fire({
                                        icon: 'error',
                                        title: 'Check Item Number',
                                        text: 'Save failed. Please check the Item Number it might already be in use also the first  ༼ つ ◕_◕ ༽つ 1-9 is counted as 01-09',
                                    })
                                    //    alert(
                                    //      "Save failed. Please check the Item Number it might already be in use also the first  ༼ つ ◕_◕ ༽つ 1-9 is counted as 01-09"
                                    // );
                                }
                                // Reset button state
                                $('#save-all').html("Save All");
                                $('#save-all').removeAttr('disabled');
                            },
                            error: function(jqXHR, textStatus, errorThrown) {
                                console.error("AJAX Error:", textStatus, errorThrown);
                                // Reset button state on error
                                $('#save-all').html("Save All");
                                $('#save-all').removeAttr('disabled');
                            }
                        })
                        // AJAX  2 ✔
                        $('#additional-items tr').each(function() {
                            var $row = $(this);
                            var sonum = $('#sonum').val();
                            var item_num = $row.find('input[name="additional_item[]"]').val();
                            var desc = $row.find('textarea[name="additional_desc[]"]').val().replace(/\n/g, ' ');
                            var item_qty = $row.find('input[name="additional_quantityy[]"]').val();
                            var unit_price = $row.find('input[name="additional_unit_price[]"]')
                                .val();
                            var lcf = $row.find('select[name="additional_lcf[]"]').val();
                            var lt = $row.find('select[name="additional_lt[]"]').val();
                            checkItemEntry(function(data) {
                                if (data == 1) {
                                    alert("Item number was already exist! first alert");
                                } else {
                                    $.ajax({
                                        type: 'post',
                                        url: 'process/insertItem.php',
                                        data: {
                                            sonum: sonum,
                                            item_num: item_num,
                                            desc: desc,
                                            item_qty: item_qty,
                                            unit_price: unit_price,
                                            lt: lt,
                                            lcf: lcf
                                        },
                                        success: function(data) {
                                            if (data == 1) {
                                                location.reload(true);
                                            } else {
                                                alert(
                                                    "Item number is already exist! second alert"
                                                );
                                            }
                                        }
                                    })
                                }
                            })
                        }, sonum, item_num);
                    }
                })

                //Ajax 3 i think this part is currently not working since update 29/09/2023 ❌
                $('#item_num').focusout(function() {
                    var sonum = $('#sonum').val();
                    var item_num = $(this).val();
                    var desc = $('#desc').val();
                    var item_qty = $('#item_qty').val();
                    var unit_price = $('#unit_price').val();
                    $.ajax({
                        type: "POST",
                        url: "process/checkItem.php",
                        data: {
                            sonum: sonum,
                            item_num: item_num
                        },
                        success: function(data) {
                            if (
                                item_num == "" ||
                                item_num == 0 ||
                                desc == "" ||
                                desc == 0 ||
                                item_qty == "" ||
                                item_qty == 0 ||
                                unit_price == "" ||
                                unit_price == 0
                            ) {
                                $('#errorlogs').css({
                                    'font-style': 'italic',
                                    'color': 'red'
                                });
                                $('#errorlogs').html("Please complete the form!");
                            } else if (item_num == data) {
                                if ($('#mockup').is(':checked')) {
                                    $("#error1").html("");
                                    $('#save-all').removeAttr('disabled');
                                } else {
                                    $('#error1').css({
                                        'font-style': 'italic',
                                        'color': 'red'
                                    });
                                    $("#error1").html("Item # number was already exist!");
                                    $('#save-all').attr('disabled', 'disabled');
                                }
                            } else {
                                $("#error1").html("");
                                $('#save-all').removeAttr('disabled');
                            }
                        }
                    })
                })
                //AJAX 4 the updates ✔
                function autonum(callback, so) {
                    $.ajax({
                        type: 'post',
                        url: 'process/getLastItem.php',
                        data: {
                            so: so
                        },
                        success: function(data) {
                            callback(data)
                        }
                    })
                }

                function checkItemEntry(callback, sonum, item_number) {
                    $.ajax({
                        type: "POST",
                        url: "process/check_item.php",
                        data: {
                            sonum: sonum,
                            item_number: item_number
                        },
                        success: function(data) {
                            callback(data);
                        }
                    })
                }
            })
        </script>
        <script type="text/javascript">
            // Scripting logic for dynamic opening and closing ✔
            // bug the closing part is not working yet
            $(document).ready(function() {
                $(document).on('change', 'select[name="item_type"]', function() {
                    var itemTypeSelect = $(this);
                    var selectedValue = itemTypeSelect.val();
                    var categorySelect = itemTypeSelect.closest('tr').find('select[name="Category"]');

                    if (selectedValue === 'merchandising') {
                        if (!categorySelect.hasClass('select2-hidden-accessible')) {
                            categorySelect.prop('disabled', false);
                            categorySelect.select2(); // Initialize Select2 when enabling
                        }
                    } else {
                        categorySelect.prop('disabled', true);
                        categorySelect.val('').trigger(
                            'change'); // Clear selection and trigger change event for Select2
                    }

                    //this two below is just the same but in reverse true and false
                    if (selectedValue === 'mockup') {
                        if (!categorySelect.hasClass('select2-hidden-accessible')) {
                            categorySelect.prop('disabled', true);
                            categorySelect.select2(); // Initialize Select2 when enabling
                        }
                    } else if (selectedValue === 'switchgear') {
                        if (!categorySelect.hasClass('select2-hidden-accessible')) {
                            categorySelect.prop('disabled', true);
                            categorySelect.select2(); // Initialize Select2 when enabling
                        }
                    } else {
                        categorySelect.prop('disabled', false);
                        categorySelect.val('').trigger(
                            'change'); // Clear selection and trigger change event for Select2
                    }

                    //something wrong  here and not quite sure yet
                    /*  if (selectedValue === 'switchgear') {
                           if (!categorySelect.hasClass('select2-hidden-accessible')) {
                               categorySelect.prop('disabled', true);
                               categorySelect.select2(); // Initialize Select2 when enabling
                           }
                       } else {
                           categorySelect.prop('disabled', false);
                           categorySelect.val('').trigger(
                               'change'); // Clear selection and trigger change event for Select2
                       } */

                });
                $('select[name="Category"]').select2();
                $('select[name="item_type"]').change();
            });
        </script>
        <script>
            // Eto ay para sa valdiation nan qty at price kung wala too makaka pasok ang mga letters duon ✔
            document.addEventListener("input", function(event) {
                if (
                    event.target.classList.contains("span10") &&
                    (event.target.name === "additional_quantityy[]" || event.target.name ===
                        "additional_unit_price[]")
                ) {
                    // Prevent non-numeric input in number fields
                    event.target.addEventListener("keydown", function(e) {
                        if (!/[\d.]/.test(e.key) && e.key !== "Backspace" && e.key !== "Delete") {
                            e.preventDefault();
                        }
                    });
                }
            });
        </script>
        <script>
            function validateInput(inputElement) {
                let inputValue = inputElement.value;

                // Remove leading zeros
                inputValue = inputValue.replace(/^0+/, '');
                ///^[a-zA-Z0-9\s\-_]+$/;
                const regex = /^[a-zA-Z0-9\s\-]+$/;

                if (!regex.test(inputValue)) {
                    // If the input contains disallowed characters, clear them
                    // yun nasa regex lng ang pwede i input
                    inputElement.value = inputValue.replace(new RegExp(`[^a-zA-Z0-9\\s\\-.]+`, 'g'), '');
                }
            }


            var selectedCategory = $('#Category').val();
            //para to sa sequence nan 1,2,3,4,5,6,7,8,9 ✔
            let existingItemNumbers = [];
            let so_number; // Define a variable to store the so_number
            // Get the SO NUMBER value from the input field
            var soNumber = $('#sonum').val();

            function fetchNumFromDatabase() {
                $.ajax({
                    type: 'get',
                    url: 'addItem_numberstock.php',
                    dataType: 'json',
                    data: {
                        so_number: soNumber
                    }, // Pass the SO NUMBER as a parameter
                    success: function(data) {
                        // console.log("Response from server:", data);
                        existingItemNumbers = data;
                        // console.log("existingItemNumbers:", existingItemNumbers);
                        addRow();
                    },
                    error: function(jqXHR, textStatus, errorThrown) {
                        console.error("AJAX Error:", textStatus, errorThrown);
                    }
                });
            }
            fetchNumFromDatabase();
            let currentSequenceNumber = 0;

            function getNextSequenceNumber() {
                currentSequenceNumber++;
                while (existingItemNumbers.includes(currentSequenceNumber)) {
                    currentSequenceNumber++;
                }
                return currentSequenceNumber;
            }

            function addRow() {
                const newRowNumber = getNextSequenceNumber();
                const newRow = `
            <tr class="dyn-tr">
                <td class="span2 dyn-td">
                    <select name="item_type" id="item_type" class="span8 m-wrap" style="width:100%;">
                        <option value="switchgear" selected>Manufacturing</option>
                        <option value="mockup">Mockup</option>
                        <option value="merchandising">Merchandising</option>
                    </select>
                </td>
                <td class="span2 dyn-td">
                    <select name="Category" id="Category" class="span12 select2 dyn-select" disabled>
                    <option value=""></option>
                     <?php
                        $sql = "SELECT categoryID, category_name FROM category_lvl ORDER BY categoryID ASC";
                        $result_set = mysqli_query($con, $sql);
                        if (mysqli_num_rows($result_set) > 0) {
                            while ($row = mysqli_fetch_assoc($result_set)) {
                                echo '<option value="' . $row['category_name'] . '" title="' . $row['category_name'] . '">' . $row['category_name'] . '</option>';
                            }
                        }
                        ?>
                    </select>
                </td>
            <td class="span2 dyn-td">
            <input type="text" class="span12 itm-num" name="additional_item[]" placeholder="Item" data-temp-id="${newRowNumber}" value="${newRowNumber}" oninput="validateInput(this)" />
            </td>

            <td class="span2 dyn-td">
            <select name="additional_lcf[]" class="span12 select2 dyn-lcf">
              <option value=""> </option>
                   <?php
                    $sql = "SELECT * from lcf_table";
                    $result_set = mysqli_query($con, $sql);
                    if (mysqli_num_rows($result_set) > 0) {
                        while ($row = mysqli_fetch_assoc($result_set)) {
                    ?>
                           <option value="<?= $row['lcf'] ?>"><?= $row['lcf'] ?></option>
                   <?php
                        }
                    }
                    ?>
            </select>
            </td>


           <td dyn-td>
            <select name="additional_lt[]" class="span20 select2 dyn-lead">
                <option value=""> </option>
                <?php
                $sql = "SELECT * from lcf_lead_time order by lead_time ASC";
                $result_set = mysqli_query($con, $sql);
                if (mysqli_num_rows($result_set) > 0) {
                    while ($row = mysqli_fetch_assoc($result_set)) {
                ?>
                        <option value="<?= $row['lead_time'] ?>"><?= $row['lead_time'] ?> weeks</option>
                <?php
                    }
                }
                ?>
                 $('.select2').select2();
            </select>
            </td>
                    <td class="span3 dyn-td"><textarea class="span20 dyn-txtarea " name="additional_desc[]" placeholder="Panel Description"></textarea></td>
                    <td class="span2 dyn-td"><input type="number" class="span10 dyn-input dyn-qty" name="additional_quantityy[]" min=0 step=1 oninput="validateInput(this);" onkeypress="return event.charCode >= 48 && event.charCode <= 57" placeholder="Qty" /></td>
                    <td class="span2 dyn-td"><input type="number" class="span10 dyn-input dyn-pri" name="additional_unit_price[]" min=0 step=0.01 oninput="validity.valid||(value='');" placeholder="Price" /></td>
                   <td dyn-td><button type="button" class="btn btn-danger delete-row-modal-trigger"><span class="icon icon-trash"></span></button></td>
                </tr>`;
                //Para sa pag add nan row
                const newRowElement = document.createElement("tr");
                newRowElement.innerHTML = newRow;
                // Para sa pag delete nan isang row
                const deleteRowButton = newRowElement.querySelector(".delete-row-modal-trigger");
                deleteRowButton.addEventListener("click", function() {
                    const panelDesc = newRowElement.querySelector('textarea[name="additional_desc[]"]').value;
                    const qty = newRowElement.querySelector('input[name="additional_quantityy[]"]').value;
                    const price = newRowElement.querySelector('input[name="additional_unit_price[]"]').value;
                    // Check if any of the fields (panelDesc, qty, price) have values
                    if (panelDesc || qty || price) {
                        $('#deleteModal').modal('show');
                        $('#confirmDelete').on('click', function() {
                            newRowElement.remove();
                            $('#deleteModal').modal('hide');
                        });
                    } else {
                        newRowElement.remove();
                    }
                });
                document.getElementById("additional-items").appendChild(newRowElement);
                $('select').select2();
            }
            // Event listener for the "Add Row" button
            document.getElementById("add-row").addEventListener("click", function() {
                fetchNumFromDatabase(); // Call fetchNumFromDatabase to get maxFromDatabase
            });
            document.addEventListener("change", function(event) {
                const item_typeSelect = event.target;
                // Check if the changed element is the "item_type" select element
                if (item_typeSelect.id === "item_type") {
                    const categorySelect = item_typeSelect.closest("tr").querySelector("#Category");
                    if (categorySelect) {
                        const selectedValue = item_typeSelect.value;
                        categorySelect.disabled = selectedValue === "mockup";
                    }
                }
            });
        </script>

        <!-- Delete Confirmation Modal -->
        <!-- eto yun delete kung meron laman ang row -->
        <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="deleteModalLabel">Confirm Deletion</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        This row contain some data are you sure to delete this row 😅?
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="button" class="btn btn-danger" id="confirmDelete">Delete</button>
                    </div>
                </div>
            </div>
        </div>
    <?php
} else {
    header("location:../index.php");
}
    ?>
    </body>

    </html>