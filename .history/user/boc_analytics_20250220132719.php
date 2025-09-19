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
                <div class="span6">
                    <div class="widget-box" style="width: 100%; margin-right: 0rem;">
                        <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                            <h5>Form</h5>
                        </div>
                        
                        <!-- SELECT SO NUMBER -->
                        <div class="widget-content">
                            <div class="control-group">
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
                                            <span class="add-on bg_lg"></span><input type="text" id="prject_name" class="form-control" style="width: 97%;" name="prject_name" readonly />
                                        </div>
                                </div>
                                <div class="control-group">
                                    <label class="control-label">Customer Name</label>
                                    <div class="controls">
                                        <span class="add-on bg_lg"></span><input type="text" id="cust_name" class="form-control" style="width: 97%;" name="cust_name" readonly />
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Buttons Container -->
                <div class="span6">
                    <div class="widget-box" style="width: 100%; margin-right: 0rem;">
                        <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                            <h5>Buttons</h5>
                        </div>
                        
                        <!-- Buttons -->
                        <div class="widget-content">
                            <div class="control-group">
                            <form method="post">
                                <div class="control-group">
                                    <div class="controls" style="text-align: center; margin: 1rem;">
                                        <input type="hidden" name="so_number" id="hidden-so-number">
                                        <button type="submit" name="generate_excel" class="btn btn-primary" id="generate-excel" style="border-radius: 5px; font-size: 1rem; padding: .5rem .8rem;">Generate BOC</button>
                                        <button type="button" name="edit" class="btn btn-warning" id="edit" style="border-radius: 5px; font-size: 1rem; padding: .5rem .8rem;">Edit</button>
                                        <button type="submit" name="save" class="btn btn-success" id="save" style="border-radius: 5px; font-size: 1rem; padding: .5rem .8rem;">Save</button>
                                        <button type="button" name="add-item" class="btn btn-info" id="add-item" style="border-radius: 5px; font-size: 1rem; padding: .5rem .8rem;" disabled>Add Full</button>
                                        <!-- <button type="button" name="add-body" class="btn btn-info" id="add-body" style="border-radius: 5px; font-size: 1rem; padding: .5rem .8rem;">Add Body</button> -->
                                        <!-- <button type="button" name="analytics" class="btn btn-primary" id="analytics" style="border-radius: 5px; font-size: 1rem; padding: .5rem .8rem;">Analytics</button> -->
                                        <button type="button" name="full-screen" class="btn btn-secondary" id="full-screen" style="border-radius: 5px; font-size: 1rem; padding: .5rem .8rem;"onclick="window.dialog.showModal();" disabled>Full Screen</button>
                                    </div>
                                </div>
                            </form>
                            </div>
                        </div>

                        <!-- Full Screen Modal -->
                        <dialog id="dialog" role="dialog" aria-modal="true" aria-labelledby="dialog-title">
                            <div class="dialog-header" style="display: flex; justify-content: space-between;">
                                <p style="font-size: 2rem; color: #2a6086; font-weight: bold;" id="selected-so-number"></p>
                                <div style="display: flex; gap: .5rem;">
                                    <button id="add-row" class="btn btn-primary" style="border-radius: 5px; font-size: 1rem; padding: .5rem .8rem;">Add Row</button>
                                    <button id="save-item" class="btn btn-success" style="border-radius: 5px; font-size: 1rem; padding: .5rem .8rem;">Save Item</button>
                                    <button id="delete-item" class="btn btn-danger" style="border-radius: 5px; font-size: 1rem; padding: .5rem .8rem;">Delete Item</button>
                                    <button onclick="window.dialog.close();" aria-label="Close" class="x">❌</button>
                                </div>
                            </div>
                            

                            <div class="row-fluid">
                                <div class="span12" style="width: 100%; height: 100%;">
                                    <div class="widget-box">
                                        <div class="widget-title"> 
                                            <span class="icon"> <i class="icon-info-sign"></i> </span>
                                            <h5 id="dialog-title">BOC Items</h5>
                                        </div>
                                        <div class="widget-content">
                                            <div id="table-container">
                                                <div id="myGrid" style="height: 50rem; width: 100%;"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </dialog>




                    </div>
                </div>

                <!-- User History -->
                <!-- <div class="span3">
                    <div class="widget-box" style="width: 100%; margin-right: 0rem;">
                        <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                            <h5>History</h5>
                        </div>
                        <div class="widget-content nopadding">
                                <div>
                                    <table class="table table-bordered table-striped">
                                        <thead style="position: sticky; top: 0;">
                                            <tr>
                                                <th style="font-size: .75rem; font-weight: bold;">User</th>
                                                <th style="font-size: .75rem; font-weight: bold;">Date</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            
                                        </tbody>
                                    </table>
                                </div>
                        </div>
                    </div>
                </div> -->
            </div>


        
            <!-- List of Final Items -->
            <div class="row-fluid">
                <div class="span12">
                    <div class="widget-box">
                        <div class="widget-title"> <span class="icon"> <i class="icon-th"></i> </span>
                            <h5>BOC Items</h5>
                        </div>
                            <div class="widget-content nopadding">
                                <!-- <input type="text" id="search-final-items" class="span2" placeholder="Search for items"> -->
                                <div class="table-container">
                                    <div id="final-items-table">
                                        <!-- <div>
                                            <div style="height: 40rem; overflow-y: scroll; overflow-x: auto;"> -->
                                                <table class="table table-bordered table-striped" style="width: 100%;">
                                                    <thead style="position: sticky; top: 0;">
                                                        <tr>
                                                            <th rowspan="3" style="width: 30px; border-bottom: 5px solid #8c8c8c !important;"><input type="checkbox" id="select-all-items"></th>
                                                            <th rowspan="3" style="font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important;">No.</th>
                                                            <th rowspan="3" style="font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important;">Type</th>
                                                            <th rowspan="3" style="font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important;">Model</th>
                                                            <th rowspan="3" style="font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important;">Ordering Code</th>
                                                            <th rowspan="3" style="font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important;">Description</th>
                                                            <th rowspan="3" style="font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important;">Brand</th>
                                                            <th style="font-size: .75rem; font-weight: bold; ">Item #</th>
                                                            <!-- Dynamic columns will be added here -->
                                                        </tr>
                                                        <tr>
                                                            <th style="font-size: .75rem; font-weight: bold; ">QTY</th>
                                                            <!-- Dynamic columns will be added here -->
                                                        </tr>
                                                        <tr>
                                                            <th style="font-size: .75rem; font-weight: bold; background-color: #daeef3; border-bottom: 5px solid #8c8c8c !important;">Total</th>
                                                            <!-- Dynamic columns will be added here -->
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <!-- Items will be populated here via AJAX -->
                                                    </tbody>
                                                </table>
                                            <!-- </div>
                                        </div> -->
                                    </div>
                                </div>
                            </div>
                    </div>
                </div>
            </div>
        </div>




































        <div class="container-fluid">
            <div class="row-fluid">
                <div class="span6">
                    <div class="widget-box" style="width: 40%;">
                        <div class="widget-title">
                            <span class="icon"><i class="icon-info-sign"></i></span>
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

                <div class="span">
                    <div class="widget-box" style="width: 60%;">
                        <div>
                            <canvas id="myChart"></canvas>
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
        });
    </script>
    
</body>
</html>
