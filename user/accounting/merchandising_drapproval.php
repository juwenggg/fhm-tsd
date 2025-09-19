<?php
session_start();
include("../../connection/connection.php");
if (isset($_SESSION['username']) && $_SESSION['department'] == "accounting") {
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
        <style>
            .table tbody tr:hover td,
            .table tbody tr:hover th {
                background-color: #eeeeea;
            }
        </style>
    </head>

    <body>

        <!--Header-part-->
        <div id="header">
            <h1><a href="index.php">Dashbaord</a></h1>
        </div>
        <!--close-Header-part-->


        <!--top-Header-menu-->

        <?php
        include("include/header.php");
        include("include/functions.php")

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

                <?php
                include('include/home.php');

                ?>
            </div>



            <div class="container-fluid">
                <div class="row-fluid">
                    <div class="span6">
                        <div class="widget-box">
                            <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
                                <h5>DR APPROVAL</h5>
                            </div>
                            <div class="widget-content">
                                <form id="dr_form">

                                    <div class="form-actions">
                                        <button type="button" id="btn_save" class="btn btn-success">Approve</button>
                                        <button type="button" name="selectall" id="selectall" class="btn">Select All</button>
                                        <button type="button" name="desselectall" id="desselectall" class="btn">Deselect All</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row-fluid">
                    <div class="span12">
                        <div class="widget-box">
                            <div class="widget-title">
                                <ul class="nav nav-tabs">
                                    <li class="active"><a data-toggle="tab" href="#tab1">SO LIST</a></li>
                                    <li><a data-toggle="tab" href="#tab2">FOR DELIVERY</a></li>
                                </ul>
                            </div>
                            <div class="widget-content tab-content" style="overflow-x:auto; margin-right:15px">
                                <div id="tab1" class="tab-pane active">
                                    <div class="table-responsive">
                                        <table id="mytable" class="table table-bordered table-striped">
                                            <thead>
                                                <tr>
                                                    <th></th>
                                                    <th>SO NUMBER</th>
                                                    <th>ITEM NUMBER</th>
                                                    <th>ITEM TYPE</th>
                                                    <th>CUSTOMER NAME</th>
                                                    <th>PROJECT NAME</th>
                                                    <th>PANEL DESCRIPTION</th>
                                                    <th>PRODUCT LINE</th>
                                                    <th style="background-color:#2ecc71;color:white">DR NUMBER </th>
                                                    <th style="background-color:#2ecc71;color:white">DR QTY</th>
                                                    <th style="background-color:#2ecc71;color:white">DELIVERY DATE</th>

                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $sql = "
                                                        SELECT 
                                                             md.`merchandising_drid`,
                                                            md.`so_number`,
                                                            md.`item_number`,
                                                            md.`dr_number`,
                                                            md.`delivery_date`,
                                                            md.`qty`,
                                                            i.`panel_desc`,
                                                            i.`prod_line`,
                                                            s.`cust_name`,
                                                            s.`prject_name`,
                                                            mt.category_name 
                                                        FROM
                                                            merchandising_dr md 
                                                            LEFT JOIN item i 
                                                            on md.`so_number` = i.`so_number` 
                                                            and md.`item_number` = i.`item_number` 
                                                            left join so_number s 
                                                            on md.`so_number` = s.`so_number` 
                                                            LEFT JOIN 
                                                            (select 
                                                                mt.`so_number`,
                                                                mt.`item_number`,
                                                                cl.`category_name` 
                                                            from
                                                                merchandising_task mt 
                                                                left join category_lvl cl 
                                                                on mt.`Category_Id` = cl.`categoryID` 
                                                            group by mt.`so_number`,
                                                                mt.`item_number`) mt 
                                                            on md.`so_number` = mt.so_number 
                                                            and md.`item_number` = mt.item_number 
                                                        where md.`is_acctg_accepted` = 'no' 
                                                            and i.`status` = 'pending' 
                                                            and s.`status` = 'pending' 
										            ";
                                                $result = $con->query($sql);
                                                $count = mysqli_num_rows($result);
                                                if ($result->num_rows > 0) {
                                                    while ($row = $result->fetch_assoc()) {
                                                ?>
                                                        <tr>
                                                            <td><input type="checkbox" value="<?php echo $row['merchandising_drid']; ?>"></td>
                                                            <td><?php echo $row['so_number'] ?></td>
                                                            <td><?php echo $row['item_number'] ?></td>
                                                            <td><?php echo $row['category_name'] ?></td>
                                                            <td><?php echo $row['cust_name'] ?></td>
                                                            <td><?php echo $row['prject_name'] ?></td>
                                                            <td><?php echo $row['panel_desc'] ?></td>
                                                            <td><?php echo $row['prod_line'] ?></td>
                                                            <td style="background-color:#2ecc71;color:white"><?php echo $row['dr_number']; ?></td>
                                                            <td style="background-color:#2ecc71;color:white"><?php echo $row['qty']; ?></td>
                                                            <td style="background-color:#2ecc71;color:white"><?php echo $row['delivery_date']; ?></td>
                                                        </tr>
                                                <?php
                                                    }
                                                }



                                                ?>
                                            <tbody>
                                        </table>
                                    </div>
                                </div>
                                <div id="tab2" class="tab-pane">
                                    <button type="button" id="btn_back" class="btn btn-success">Back to DR Approval</button>
                                    <hr />
                                    <div class="table-responsive">
                                        <table id="table_approved" class="table table-bordered table-striped">
                                            <thead>
                                                <tr>
                                                    <th></th>
                                                    <th>SO NUMBER</th>
                                                    <th>ITEM NUMBER</th>
                                                    <th>ITEM TYPE</th>
                                                    <th>CUSTOMER NAME</th>
                                                    <th>PROJECT NAME</th>
                                                    <th>PANEL DESCRIPTION</th>
                                                    <th>PRODUCT LINE</th>
                                                    <th style="background-color:#2ecc71;color:white">DR NUMBER </th>
                                                    <th style="background-color:#2ecc71;color:white">DR QTY</th>
                                                    <th style="background-color:#2ecc71;color:white">DELIVERY DATE</th>

                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $sql = "
                                                        SELECT 
                                                             md.`merchandising_drid`,
                                                            md.`so_number`,
                                                            md.`item_number`,
                                                            md.`dr_number`,
                                                            md.`delivery_date`,
                                                            md.`qty`,
                                                            i.`panel_desc`,
                                                            i.`prod_line`,
                                                            s.`cust_name`,
                                                            s.`prject_name`,
                                                            mt.category_name 
                                                        FROM
                                                            merchandising_dr md 
                                                            LEFT JOIN item i 
                                                            on md.`so_number` = i.`so_number` 
                                                            and md.`item_number` = i.`item_number` 
                                                            left join so_number s 
                                                            on md.`so_number` = s.`so_number` 
                                                            LEFT JOIN 
                                                            (select 
                                                                mt.`so_number`,
                                                                mt.`item_number`,
                                                                cl.`category_name` 
                                                            from
                                                                merchandising_task mt 
                                                                left join category_lvl cl 
                                                                on mt.`Category_Id` = cl.`categoryID` 
                                                            group by mt.`so_number`,
                                                                mt.`item_number`) mt 
                                                            on md.`so_number` = mt.so_number 
                                                            and md.`item_number` = mt.item_number 
                                                        where md.`is_acctg_accepted` = 'yes' 
                                                            and md.`is_delivered` = 0
                                                            and i.`status` = 'pending' 
                                                            and s.`status` = 'pending' 
										            ";
                                                $result = $con->query($sql);
                                                $count = mysqli_num_rows($result);
                                                if ($result->num_rows > 0) {
                                                    while ($row = $result->fetch_assoc()) {
                                                ?>
                                                        <tr>
                                                            <td><input type="checkbox" value="<?php echo $row['merchandising_drid']; ?>"></td>
                                                            <td><?php echo $row['so_number'] ?></td>
                                                            <td><?php echo $row['item_number'] ?></td>
                                                            <td><?php echo $row['category_name'] ?></td>
                                                            <td><?php echo $row['cust_name'] ?></td>
                                                            <td><?php echo $row['prject_name'] ?></td>
                                                            <td><?php echo $row['panel_desc'] ?></td>
                                                            <td><?php echo $row['prod_line'] ?></td>
                                                            <td style="background-color:#2ecc71;color:white"><?php echo $row['dr_number']; ?></td>
                                                            <td style="background-color:#2ecc71;color:white"><?php echo $row['qty']; ?></td>
                                                            <td style="background-color:#2ecc71;color:white"><?php echo $row['delivery_date']; ?></td>
                                                        </tr>
                                                <?php
                                                    }
                                                }



                                                ?>
                                            <tbody>
                                        </table>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
        <!--End-breadcrumbs-->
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
        <script src="js/matrix.tables.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
            function transaction(sonumber, itemnumber) {
                $.ajax({
                    type: 'post',
                    url: 'process/merchandising.php',
                    data: {
                        sonumber: sonumber,
                        itemnumber: itemnumber,
                        process: 2
                    },
                    success: function(data) {
                        $('#tlist').html(data);
                    },
                    beforeSend: function() {
                        $('#tlist').html("Loading...");
                    }
                })
            }

            function deleteT(id) {
                var conf = confirm("Are you sure you want to delete this?");
                if (conf) {
                    $.ajax({
                        type: 'post',
                        url: 'process/merchandising.php',
                        data: {
                            id: id,
                            process: 3
                        },
                        success: function(data) {
                            alert("Successfully Deleted");
                            location.reload(true);
                        }

                    })
                }
            }
            $(document).ready(function() {
                var table = $('#mytable').dataTable({
                    "bJQueryUI": true,
                    "sPaginationType": "full_numbers",
                    "sDom": '<""l>t<"F"fp>'
                });

                var table_approved = $('#table_approved').dataTable({
                    "bJQueryUI": true,
                    "sPaginationType": "full_numbers",
                    "sDom": '<""l>t<"F"fp>'
                });

                $('#selectall').click(function() {
                    //table.$('input:checkbox').attr('checked','checked');
                    table.$('input:checkbox').prop('checked', true);
                    $.uniform.update();
                })
                $('#desselectall').click(function() {
                    table.$('input:checkbox').prop('checked', false);
                    $.uniform.update();
                })

                $('#btn_back').click(function() {
                    var myCheckboxes = new Array();
                    table_approved.$("input:checked").each(function() {
                        myCheckboxes.push($(this).val())
                    });
                    if (myCheckboxes.length <= 0) {
                        Swal.fire({
                            icon: "error",
                            title: "Error",
                            text: "Please select an item!",
                        });
                    } else {
                        Swal.fire({
                            title: "Are you sure?",
                            text: "You won't be able to revert this!",
                            icon: "warning",
                            showCancelButton: true,
                            confirmButtonColor: "#3085d6",
                            cancelButtonColor: "#d33",
                            confirmButtonText: "Yes, confirm!"
                        }).then((result) => {
                            if (result.isConfirmed) {
                                $.ajax({
                                    type: 'post',
                                    url: 'process/merchandising.php',

                                    data: {
                                        myCheckboxes: myCheckboxes,
                                        process: 2
                                    },
                                    cache: false,
                                    success: function(data) {
                                        switch (data.charAt(0)) {
                                            case '1':
                                                Swal.fire({
                                                    title: "Success!",
                                                    text: "Successfully Submitted.",
                                                    icon: "success"
                                                });
                                                location.reload(true)
                                                break;
                                            case '2':
                                                Swal.fire({
                                                    icon: "error",
                                                    title: "Error",
                                                    text: "Please select an item!",
                                                });
                                                break;
                                            default:
                                                Swal.fire({
                                                    title: "Error!",
                                                    text: data,
                                                    icon: "error"
                                                });

                                        }



                                        $('#btn_save').html('Approve');
                                        $('#btn_save').removeAttr('disabled');
                                    },
                                    beforeSend: function() {
                                        $('#btn_save').attr('disabled', 'disabled');
                                        $('#btn_save').html('Loading......');
                                    }
                                })
                            }

                        });

                    }
                })


                $('#btn_save').click(function() {


                    var myCheckboxes = new Array();
                    var allFilled = false;
                    var hasError = false;
                    var errors = "";


                    table.$("input:checked").each(function() {

                        myCheckboxes.push($(this).val())



                    });
                    if (myCheckboxes.length <= 0) {
                        Swal.fire({
                            icon: "error",
                            title: "Error",
                            text: "Please select an item!",
                        });
                    } else {


                        Swal.fire({
                            title: "Are you sure?",
                            text: "You won't be able to revert this!",
                            icon: "warning",
                            showCancelButton: true,
                            confirmButtonColor: "#3085d6",
                            cancelButtonColor: "#d33",
                            confirmButtonText: "Yes, confirm!"
                        }).then((result) => {
                            if (result.isConfirmed) {
                                $.ajax({
                                    type: 'post',
                                    url: 'process/merchandising.php',

                                    data: {
                                        myCheckboxes: myCheckboxes,
                                        process: 1
                                    },
                                    cache: false,
                                    success: function(data) {
                                        switch (data.charAt(0)) {
                                            case '1':
                                                Swal.fire({
                                                    title: "Success!",
                                                    text: "Successfully Submitted.",
                                                    icon: "success"
                                                });
                                                location.reload(true)
                                                break;
                                            case '2':
                                                Swal.fire({
                                                    icon: "error",
                                                    title: "Error",
                                                    text: "Please select an item!",
                                                });
                                                break;
                                            default:
                                                Swal.fire({
                                                    title: "Error!",
                                                    text: data,
                                                    icon: "error"
                                                });

                                        }



                                        $('#btn_save').html('Approve');
                                        $('#btn_save').removeAttr('disabled');
                                    },
                                    beforeSend: function() {
                                        $('#btn_save').attr('disabled', 'disabled');
                                        $('#btn_save').html('Loading......');
                                    }
                                })
                            }

                        });
                    }

                })
            })
        </script>

    <?php
} else {
    header("location:../index.php");
}
    ?>

    </body>

    </html>