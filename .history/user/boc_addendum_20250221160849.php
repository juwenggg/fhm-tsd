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
            // Handle SO number change for project and customer details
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

            // Handle SO number change for table data
            $('#so_number').change(function() {
                const soNumber = $(this).val();
                if (soNumber && soNumber !== 'Select Sales Order') {
                    loadTableData(soNumber);
                } else {
                    $('#analysis-items-table tbody').empty();
                }
            });
        });

        // Function to load table data
        function loadTableData(soNumber) {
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
                            tableBody.append(createMainRow(item, soNumber));
                        });
                        
                        // Add click handler for the chevron icons
                        attachToggleHandlers();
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
        }

        // Function to create main row HTML
        function createMainRow(item, soNumber) {
            return `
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
            `;
        }

        // Function to attach toggle handlers
        function attachToggleHandlers() {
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
                        loadItemDetails(itemNo, soNumber, detailRow, loadingSpinner, detailsContainer);
                    }
                }
            });
        }

        // Function to load item details
        function loadItemDetails(itemNo, soNumber, detailRow, loadingSpinner, detailsContainer) {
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
                        detailsContainer.html(createDetailsTable(response.details, soNumber));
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

        // Function to create details table
        function createDetailsTable(details, soNumber) {
            let detailsHTML = `
                <table class="table table-bordered table-striped" style="margin: 10px;">
                    <thead>
                        <tr>
                            <th>COMPONENTS QUANTITY</th>
                            <th>CATEGORY</th>
                            <th>TYPE</th>
                            <th>MODEL</th>
                            <th>DESCRIPTION</th>
                            <th>BRAND</th>
                            <th>REMARKS</th>
                            <th>ORDERING CODE</th>
                        </tr>
                    </thead>
                    <tbody>
            `;

            details.forEach(detail => {
                detailsHTML += `
                    <tr>
                        <td style="width: 15%;">
                            <input type="number" 
                                class="form-control" 
                                value="${detail.boc_item_qty || ''}" 
                                min="0"
                                style="width: 50px; display: inline-block;">
                            <button class="btn btn-primary btn-xs update-qty" 
                                style="margin-left: 5px; border-radius: 5px;" 
                                data-item-no="${detail.boc_item_no}" 
                                data-so-number="${soNumber}" 
                                onclick="updateBocItemQty(this)">
                                Update
                            </button>
                            <button class="btn btn-danger btn-xs" 
                                style="margin-left: 5px; border-radius: 5px;" 
                                data-item-no="${detail.boc_item_no}" 
                                data-so-number="${soNumber}" 
                                onclick="deleteBocItem(this)">
                                Delete
                            </button>
                        </td>
                        <td>${detail.boc_section || 'N/A'}</td>
                        <td>${detail.boc_type || 'N/A'}</td>
                        <td>${detail.boc_model || 'N/A'}</td>
                        <td>${detail.boc_description || 'N/A'}</td>
                        <td>${detail.boc_brand || 'N/A'}</td>
                        <td>${detail.boc_remarks || 'N/A'}</td>
                        <td>${detail.boc_ord_code || 'N/A'}</td>
                    </tr>
                `;
            });

            detailsHTML += '</tbody></table>';
            return detailsHTML;
        }

        // Function to update BOC item quantity
        function updateBocItemQty(button) {
            const row = $(button).closest('tr');
            const quantityInput = row.find('input[type="number"]');
            const itemNo = $(button).data('item-no');
            const soNumber = $(button).data('so-number');
            const newQty = quantityInput.val();

            if (!newQty || isNaN(newQty) || newQty < 0) {
                Swal.fire({
                    icon: 'error',
                    title: 'Invalid Input',
                    text: 'Please enter a valid quantity'
                });
                return;
            }

            // Show loading state
            $(button).prop('disabled', true);
            $(button).html('<i class="fas fa-spinner fa-spin"></i>');

            // Log the data being sent (for debugging)
            console.log('Sending update request:', {
                boc_item_no: itemNo,
                so_number: soNumber,
                new_qty: newQty
            });

            $.ajax({
                type: "POST",
                url: "update_adendum_qty.php",
                data: {
                    boc_item_no: itemNo,
                    so_number: soNumber,
                    new_qty: newQty
                },
                dataType: "json",
                success: function(response) {
                    console.log('Server response:', response); // For debugging
                    
                    if (response.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Success',
                            text: 'Quantity updated successfully',
                            timer: 2000,
                            showConfirmButton: false
                        });
                        
                        // Update the quantity in the main table row if it exists
                        const mainRow = row.closest('.detail-row').prev('.main-row');
                        if (mainRow.length) {
                            mainRow.find('td:eq(1)').text(newQty);
                        }
                        
                        quantityInput.val(newQty);
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Failed to update quantity: ' + (response.message || 'Unknown error'),
                            footer: response.debug ? `Debug info: ${JSON.stringify(response.debug)}` : ''
                        });
                    }
                },
                error: function(xhr, status, error) {
                    console.error('AJAX error:', {xhr, status, error}); // For debugging
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Error updating quantity: ' + error
                    });
                },
                complete: function() {
                    // Reset button state
                    $(button).prop('disabled', false);
                    $(button).text('Update');
                }
            });
        }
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
