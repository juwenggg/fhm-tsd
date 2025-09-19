<?php

require 'boc_extract_logic.php';


include("../connection/connection.php");

try {
    // Create a PDO connection
    $pdo = new PDO("mysql:host=$servername;dbname=$db", $username, $pw);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Could not connect to the database: " . $e->getMessage());
}


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BOC Analytics</title>
    <link rel="stylesheet" href="css/bootstrap.min.css" />
    <link rel="stylesheet" href="css/bootstrap-responsive.min.css" />
    <link rel="stylesheet" href="css/uniform.css" />
    <link rel="stylesheet" href="css/select2.css" />
    <link rel="stylesheet" href="css/matrix-style.css" />
    <link rel="stylesheet" href="css/matrix-media.css" />
    <link rel="stylesheet" href="css/datepicker.css" />
    <link href="font-awesome/css/font-awesome.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <!--for swal -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.18/dist/sweetalert2.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.18/dist/sweetalert2.all.min.js"></script>

    <!-- ChartJS -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>


    <style>
        .loading-spinner {
            text-align: center;
            padding: 20px;
        }

        .detail-row {
            background-color:rgb(255, 255, 255);
        }

        .item-details table {
            margin-bottom: 0;
        }
    </style>

</head>
<body>

    <!--Header-part-->
    <div id="header">
        <h1><a href="index.php">Dashboard</a></h1>
    </div>
    <!--close-Header-part-->
    
    <?php include("include/header.php"); ?>
    <?php include("include/sidebar.php"); ?>

    <!--main-container-part-->
    <div id="content">
        <div id="content-header">
            <?php include("include/home.php")?>
        </div>





        <div class="container-fluid">
            <div class="row-fluid">
                <div class="span12">
                    <div class="widget-box" style="width: 100%; margin-right: 0rem;">
                        <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                            <h5>Form</h5>
                        </div>
                        
                        <!-- SELECT SO NUMBER -->
                        <div class="widget-content">
                            <div class="control-group">
                                <label class="control-label">Select SO Number</label>
                                <div class="controls">
                                    <select name="so_number" id="so_number" class="form-control" style="width: 100%; margin: 0 auto;" onchange="this.value == 'Select Sales Order' ? location.reload() : ''">
                                        <option value="Select Sales Order">Select Sales Order</option>
                                            <?php
                                                $sql_getSo = "SELECT Distinct so_number FROM item_boc_header";
                                                $result = mysqli_query($con, $sql_getSo);
                                                if (mysqli_num_rows($result) > 0) {
                                                    while ($row = mysqli_fetch_assoc($result)) {
                                                    ?>
                                                    <option value="<?php echo htmlspecialchars($row['so_number']); ?>">
                                                        <?php echo htmlspecialchars($row['so_number']); ?>
                                                    </option>
                                                        <?php
                                                            }
                                                    } else {
                                                    echo '<option value="">No sales orders available</option>';
                                                }
                                            ?>
                                    </select>
                                </div>
                                <br>
                                <div class="control-group">
                                    <label class="control-label">Project Name</label>
                                    <div class="controls">
                                        <input type="text" id="prject_name" class="form-control" style="width: 97%;" name="prject_name" readonly />
                                    </div>
                                </div>
                                <div class="control-group">
                                    <label class="control-label">Customer Name</label>
                                    <div class="controls">
                                        <input type="text" id="cust_name" class="form-control" style="width: 97%;" name="cust_name" readonly />
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>




        <!-- Buttons Container -->
        <div class="container-fluid">
            <div class="row-fluid">
                <div class="span12">
                    <div class="widget-box">
                        <div class="widget-title"> <span class="icon"> <i class="icon-th"></i> </span>
                            <h5>Items</h5>
                        </div>
                        <div class="widget-content">
                            <div class="table-container" style="height: 35rem; overflow-y: auto;">
                                <div id="analysis-items-table">
                                    <table class="table table-bordered table-striped" style="width: 100%;">
                                        <thead style="position: sticky; top: 0; background-color: #fff;">
                                            <tr>
                                                <th>ITEM NUMBER</th>
                                                <th>ITEM QUANTITY</th>
                                                <th>UNIT OF PCS</th>
                                                <th>PANEL NAME</th>
                                                <th>PANEL NAME DESCRIPTION</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <script>
        

        $(document).ready(function() {
            $('#so_number').change(function() {
                const soNumber = $(this).val();
                if (soNumber) {
                    // Get project and customer details
                    $.ajax({
                        type: "POST",
                        url: "boc_extract_page.php",
                        data: { so_number: soNumber, get_details: true },
                        dataType: "json",
                        success: function(response) {
                            $('#prject_name').val(response.so_number.prject_name);
                            $('#cust_name').val(response.so_number.cust_name);
                        }
                    });
                } 
            });


            // Table data
            $('#so_number').change(function() {
                const soNumber = $(this).val();
                if (soNumber && soNumber !== 'Select Sales Order') {
                    $.ajax({
                        type: "POST",
                        url: "boc_table_data.php",
                        data: { so_number: soNumber },
                        dataType: "json",
                        success: function(response) {
                            const tableBody = $('#analysis-items-table tbody');
                            tableBody.empty();

                            if (response.items && response.items.length > 0) {
                                response.items.forEach(item => {
                                    tableBody.append(`
                                        <tr class="main-row">
                                            <td>
                                                <i class="fas fa-chevron-down toggle-details" 
                                                data-item-no="${item.boc_item_no}"
                                                data-so-number="${soNumber}"
                                                style="cursor: pointer;"></i>
                                                ${item.boc_item_no || 'N/A'}
                                            </td>
                                            <td>${item.boc_qty || 'N/A'}</td>
                                            <td>${item.boc_unit_of_pcs || 'N/A'}</td>
                                            <td>${item.boc_panel_name || 'N/A'}</td>
                                            <td>${item.boc_panel_name_desc || 'N/A'}</td>
                                        </tr>
                                        <tr class="detail-row" style="display: none;">
                                            <td colspan="7">
                                                <div class="loading-spinner" style="display: none;">Loading...</div>
                                                <div class="item-details"></div>
                                            </td>
                                        </tr>
                                    `);
                                });

                                // Add click handler for the chevron icons
                                $('.toggle-details').click(function() {
                                    const icon = $(this);
                                    const mainRow = icon.closest('tr');
                                    const detailRow = mainRow.next('.detail-row');
                                    const itemNo = icon.data('item-no');
                                    const soNumber = icon.data('so-number');
                                    const loadingSpinner = detailRow.find('.loading-spinner');
                                    const detailsContainer = detailRow.find('.item-details');

                                    // Toggle icon
                                    icon.toggleClass('fa-chevron-down fa-chevron-up');

                                    if (detailRow.is(':visible')) {
                                        detailRow.hide();
                                    } else {
                                        detailRow.show();
                                        loadingSpinner.show();
                                        
                                        // Fetch details if not already loaded
                                        if (detailsContainer.is(':empty')) {
                                            $.ajax({
                                                type: "POST",
                                                url: "get_item_details.php",
                                                data: { 
                                                    boc_item_no: itemNo,
                                                    so_number: soNumber
                                                },
                                                dataType: "json",
                                                success: function(response) {
                                                    loadingSpinner.hide();
                                                    if (response.success && response.details.length > 0) {
                                                        let detailsHTML = '<table class="table table-bordered table-striped" style="margin: 10px;">';
                                                        detailsHTML += '<thead><tr>';
                                                        detailsHTML += '<th>COMPONENTS QUANTITY</th>';
                                                        detailsHTML += '<th>CATEGORY</th>';
                                                        detailsHTML += '<th>TYPE</th>';
                                                        detailsHTML += '<th>MODEL</th>';
                                                        detailsHTML += '<th>DESCRIPTION</th>';
                                                        detailsHTML += '<th>BRAND</th>';
                                                        detailsHTML += '<th>REMARKS</th>';
                                                        detailsHTML += '<th>ORDERING CODE</th>';
                                                        detailsHTML += '</tr></thead><tbody>';

                                                        response.details.forEach(detail => {
                                                            detailsHTML += `<tr>
                                                                <td style="width: 15%;">
                                                                    <input type="number" class="form-control" value="${detail.boc_item_qty || ''}" data-item-no="${detail.boc_item_no}" data-so-number="${soNumber}" style="width: 50px; display: inline-block;">
                                                                    <button class="btn btn-primary btn-xs" style="margin-left: 5px;" data-item-no="${detail.boc_item_no}" data-so-number="${soNumber}" onclick="updateBocItemQty(this)">Update</button>
                                                                    <button class="btn btn-danger btn-xs" style="margin-left: 5px;" data-item-no="${detail.boc_item_no}" data-so-number="${soNumber}" onclick="deleteBocItem(this)">Delete</button>
                                                                </td>
                                                                <td>${detail.boc_section || 'N/A'}</td>
                                                                <td>${detail.boc_type || 'N/A'}</td>
                                                                <td>${detail.boc_model || 'N/A'}</td>
                                                                <td>${detail.boc_description || 'N/A'}</td>
                                                                <td>${detail.boc_brand || 'N/A'}</td>
                                                                <td>${detail.boc_remarks || 'N/A'}</td>
                                                                <td>${detail.boc_ord_code || 'N/A'}</td>
                                                            </tr>`;
                                                        });

                                                        detailsHTML += '</tbody></table>';
                                                        detailsContainer.html(detailsHTML);

                                                        // Add event listener to the quantity input fields
                                                        detailsContainer.find('input').change(function() {
                                                            const itemNo = $(this).data('item-no');
                                                            const soNumber = $(this).data('so-number');
                                                            const newQty = $(this).val();




                                                            function updateBocItemQty(button) {
                                                                const itemNo = $(button).data('item-no');
                                                                const soNumber = $(button).data('so-number');
                                                                const newQty = $(button).closest('td').find('input').val();

                                                                Swal.fire({
                                                                    title: 'Confirm Update',
                                                                    text: 'Are you sure you want to update this item quantity?',
                                                                    icon: 'warning',
                                                                    showCancelButton: true,
                                                                    confirmButtonText: 'Yes, update it!',
                                                                    cancelButtonText: 'No, cancel'
                                                                }).then((result) => {
                                                                    if (result.isConfirmed) {
                                                                        $.ajax({
                                                                            type: "POST",
                                                                            url: "update_adendum_item.php",
                                                                            data: {
                                                                                boc_item_no: itemNo,
                                                                                so_number: soNumber,
                                                                                new_qty: newQty
                                                                            },
                                                                            dataType: "json",
                                                                            success: function(response) {
                                                                                if (response.success) {
                                                                                    Swal.fire({
                                                                                        title: 'Success!',
                                                                                        text: 'Item quantity has been updated.',
                                                                                        icon: 'success'
                                                                                    }).then(() => {
                                                                                        // Refresh the table data
                                                                                        $('#so_number').trigger('change');
                                                                                    });
                                                                                } else {
                                                                                    Swal.fire({
                                                                                        title: 'Error',
                                                                                        text: response.message || 'Failed to update item quantity',
                                                                                        icon: 'error'
                                                                                    });
                                                                                }
                                                                            },
                                                                            error: function(xhr, status, error) {
                                                                                Swal.fire({
                                                                                    title: 'Error',
                                                                                    text: 'An error occurred while updating the item quantity',
                                                                                    icon: 'error'
                                                                                });
                                                                            }
                                                                        });
                                                                    }
                                                                });
                                                            }

                                                            function deleteBocItem(button) {
                                                                const itemNo = $(button).data('item-no');
                                                                const soNumber = $(button).data('so-number');

                                                                Swal.fire({
                                                                    title: 'Confirm Deletion',
                                                                    text: 'Are you sure you want to delete this item? This action cannot be undone.',
                                                                    icon: 'warning',
                                                                    showCancelButton: true,
                                                                    confirmButtonText: 'Yes, delete it!',
                                                                    cancelButtonText: 'No, cancel',
                                                                    confirmButtonColor: '#d33'
                                                                }).then((result) => {
                                                                    if (result.isConfirmed) {
                                                                        $.ajax({
                                                                            type: "POST",
                                                                            url: "delete_adendum_item.php",
                                                                            data: {
                                                                                boc_item_no: itemNo,
                                                                                so_number: soNumber
                                                                            },
                                                                            dataType: "json",
                                                                            success: function(response) {
                                                                                if (response.success) {
                                                                                    Swal.fire({
                                                                                        title: 'Deleted!',
                                                                                        text: 'The item has been deleted.',
                                                                                        icon: 'success'
                                                                                    }).then(() => {
                                                                                        // Refresh the table data
                                                                                        $('#so_number').trigger('change');
                                                                                    });
                                                                                } else {
                                                                                    Swal.fire({
                                                                                        title: 'Error',
                                                                                        text: response.message || 'Failed to delete item',
                                                                                        icon: 'error'
                                                                                    });
                                                                                }
                                                                            },
                                                                            error: function(xhr, status, error) {
                                                                                Swal.fire({
                                                                                    title: 'Error',
                                                                                    text: 'An error occurred while deleting the item',
                                                                                    icon: 'error'
                                                                                });
                                                                            }
                                                                        });
                                                                    }
                                                                });
                                                            }

                                                           
                                                        });
                                                    } else {
                                                        detailsContainer.html('<p class="text-center">No details found for this item.</p>');
                                                    }
                                                },
                                                error: function() {
                                                    loadingSpinner.hide();
                                                    detailsContainer.html('<p class="text-center text-error">Error loading item details.</p>');
                                                }
                                            });
                                        }
                                    }
                                });
                            } else {
                                tableBody.append(`
                                    <tr>
                                        <td colspan="7" class="text-center">No items found for this SO number</td>
                                    </tr>
                                `);
                            }
                        },
                        error: function(xhr, status, error) {
                            console.error("Error fetching table data:", error);
                            $('#analysis-items-table tbody').html(`
                                <tr>
                                    <td colspan="7" class="text-center">Error loading data</td>
                                </tr>
                            `);
                        }
                    });
                } else {
                    $('#analysis-items-table tbody').empty();
                }
            });
















            



        });
    </script>


    <script src="js/jquery.min.js"></script> 
    <script src="js/jquery.ui.custom.js"></script> 
    <script src="js/bootstrap.min.js"></script> 
    <script src="js/jquery.uniform.js"></script> 
    <script src="js/select2.min.js"></script> 
    <script src="js/jquery.dataTables.min.js"></script> 
    <script src="js/matrix.js"></script> 
    <script src="js/matrix.tables.js"></script>
    
</body>
</html>
