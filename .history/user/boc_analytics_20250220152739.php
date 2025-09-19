<?php

require 'boc_extract_logic.php';


include("../connection/connection.php");

try {
    $pdo = new PDO("mysql:host=$servername;dbname=$db", $username, $pw);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if (isset($_POST['boc_item_no']) && isset($_POST['so_number'])) {
        $query = "
            SELECT b.*
            FROM item_boc_header h
            JOIN item_boc_body b ON h.id = b.header_id
            WHERE h.boc_item_no = :boc_item_no 
            AND h.so_number = :so_number
        ";

        $stmt = $pdo->prepare($query);
        $stmt->execute([
            'boc_item_no' => $_POST['boc_item_no'],
            'so_number' => $_POST['so_number']
        ]);
        
        $details = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode(['success' => true, 'details' => $details]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Missing required parameters']);
    }
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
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
            background-color: #f9f9f9;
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
                <div class="span5">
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
                
                <div class="span7">
                    <div class="widget-box" style="width: 100%; margin-right: 0rem;">
                        <div class="widget-content"> 
                            <canvas id="myChart"></canvas>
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
                                                <th>SALES ENGINEER</th>
                                                <th>PROJECT TYPE</th>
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
        
        let myChart = null;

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

                    // Get chart data
                    $.ajax({
                        type: "POST",
                        url: "boc_chart_data.php",
                        data: { so_number: soNumber },
                        dataType: "json",
                        success: function(data) {
                            // Sort the data numerically
                            const sortedIndices = data.labels
                                .map((label, index) => ({ label, index }))
                                .sort((a, b) => {
                                    const aNum = parseInt(a.label.replace(/[^0-9]/g, '')) || 0;
                                    const bNum = parseInt(b.label.replace(/[^0-9]/g, '')) || 0;
                                    return aNum - bNum;
                                })
                                .map(item => item.index);

                            const sortedLabels = sortedIndices.map(i => data.labels[i]);
                            const sortedQuantities = sortedIndices.map(i => data.quantities[i]);

                            if (myChart) {
                                myChart.destroy();
                            }

                            const ctx = document.getElementById('myChart');
                            myChart = new Chart(ctx, {
                                data: {
                                    labels: sortedLabels,
                                    datasets: [
                                        {
                                            type: 'bar',
                                            label: 'Item Quantity',
                                            data: sortedQuantities,
                                            backgroundColor: 'rgba(54, 162, 235, 0.5)',
                                            borderColor: 'rgba(54, 162, 235, 1)',
                                            borderWidth: 1,
                                            order: 2
                                        },
                                        {
                                            type: 'line',
                                            label: 'Total Item Quantity',
                                            data: sortedQuantities,
                                            borderColor: 'rgba(255, 99, 132, 1)',
                                            borderWidth: 2,
                                            fill: false,
                                            tension: 0.4,
                                            pointRadius: 6,
                                            pointBackgroundColor: 'rgba(255, 99, 132, 1)',
                                            order: 1
                                        }
                                    ]
                                },
                                options: {
                                    responsive: true,
                                    scales: {
                                        y: {
                                            beginAtZero: true,
                                            title: {
                                                display: true,
                                                text: 'Quantity'
                                            }
                                        },
                                        x: {
                                            title: {
                                                display: true,
                                                text: 'Item Number'
                                            }
                                        }
                                    },
                                    plugins: {
                                        title: {
                                            display: true,
                                            text: 'BOC Items Analysis'
                                        },
                                        legend: {
                                            display: true,
                                            position: 'top'
                                        }
                                    }
                                }
                            });

                            myChart.canvas.parentNode.style.height = '25%';
                        },
                        error: function(xhr, status, error) {
                            console.error("Error fetching chart data:", error);
                        }
                    });
                } else {
                    if (myChart) {
                        myChart.destroy();
                        myChart = null;
                    }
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
                                            <td>${item.sales_incharge || 'N/A'}</td>
                                            <td>${item.project_type || 'N/A'}</td>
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
                                                        detailsHTML += '<th>Item Quantity</th>';
                                                        detailsHTML += '<th>Section</th>';
                                                        detailsHTML += '<th>Type</th>';
                                                        detailsHTML += '<th>Model</th>';
                                                        detailsHTML += '<th>Description</th>';
                                                        detailsHTML += '<th>Brand</th>';
                                                        detailsHTML += '<th>Remarks</th>';
                                                        detailsHTML += '<th>Order Code</th>';
                                                        detailsHTML += '</tr></thead><tbody>';

                                                        response.details.forEach(detail => {
                                                            detailsHTML += `<tr>
                                                                <td>${detail.boc_item_qty || 'N/A'}</td>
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
    
</body>
</html>
