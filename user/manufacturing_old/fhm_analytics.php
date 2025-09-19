<?php
session_start();
include("../../connection/connection.php");
if (isset($_SESSION['username']) && ($_SESSION['department'] == "mfg" || $_SESSION['department'] == "spro" || $_SESSION['department'] == "gpro")) {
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

        <!-- Chart.js library -->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.9.1/chart.min.js"></script>

        <!--for autocomplete jquery + ui -->
        <link rel="stylesheet" href="https://code.jquery.com/ui/1.14.0/themes/base/jquery-ui.css">
        <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
        <script src="https://code.jquery.com/ui/1.14.0/jquery-ui.js"></script>

        <!---AG GRID --->
    <script src="../ag-grid/package/dist/ag-grid-community.js"></script>
    <script src="../ag-grid/package/dist/ag-grid-community.min.js"></script>
    <script src="../ag-grid/package/dist/ag-grid-community.min.noStyle.js"></script>
    <script src="../ag-grid/package/dist/ag-grid-community.noStyle.js"></script>

    <style type="text/css">
        /*** THIS DESIGN IS FOR THE LIST FOR UOM, CATEGORY AND MAYBE DESCRIPTION***/
        .ui-autocomplete {
            background-color: #f0f0f0;
            border: 1px solid #ccc;
            padding: 10px;
            font-size: 15px;
        }

        .ui-autocomplete-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        /*THIS CHECKER IF NOT OPACITY WILL SHOW 2 CHECKBOX BECAUSE OF ANOTHER CSS*/
        .checker {
            opacity: 0;
        }

        /* Chart container styling */
        #chartContainer {
            padding: 20px;
            margin-top: 20px;
            display: none;
        }
    </style>

</head>

<body>

    <!--Header-part-->
        <div id="header">
            <h1></h1>
        </div>
        <!--close-Header-part-->

        <?php
        // Fetch data from the database
        $query = "
    		SELECT DISTINCT
				so.so_number
				FROM so_number AS so
				LEFT JOIN item AS i ON so.so_number = i.so_number
				LEFT JOIN item_part_header AS iph ON i.item_id = iph.item_id
				LEFT JOIN user AS u ON iph.prepared_by = u.user_id
                LEFT JOIN item_boc_header ibh ON i.so_number = ibh.so_number
			    WHERE so.`status` IN ('pending')
				AND ibh.so_number IS NOT NULL
";

        $result = $con->query($query);

        if (!$result) {
            die("Error fetching data: " . $con->error);
        }

        // Prepare an array to hold the result data
        $rows = [];
        while ($row = $result->fetch_assoc()) {
            $rows[] = [
                'so_number' => $row['so_number']
            ];
        }

        $con->close();

        // Convert the PHP array to JSON for use in JavaScript
        $dataJson = json_encode($rows);
        ?>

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

            <div class="row-fluid" style="display: flex; justify-content: center;">
                <div class="widget-box" style="width: 95%;">
                    <div class="widget-title">
                        <span class="icon"> <i class="icon-info-sign"></i> </span>
                        <h5>FPFT Analytics</h5>
                    </div>
                    <div class="widget-content">
                        <form id="fpftForm" class="form-horizontal">
                            <div class="control-group">
                                <label class="control-label">SELECT SO NUMBER :</label>
                                <div class="controls">
                                    <select name="so_number" id="so_number" class="span10">
                                        <option value="">----------------------------------</option>
                                        <?php
                                        foreach ($rows as $row) {
                                            echo "<option value='{$row['so_number']}'>{$row['so_number']}</option>";
                                        }
                                        ?>
                                    </select><span style="color: red; font-size: 25px;">*</span>
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label">PROJECT NAME</label>
                                <div class="controls">
                                    <span class="add-on bg_lg"></span><input type="text" id="project_name" class="span10"
                                        name="project_name" readonly />
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label">CUSTOMER NAME</label>
                                <div class="controls">
                                    <span class="add-on bg_lg"></span><input type="text" id="cust_name" class="span10"
                                        name="cust_name" readonly />
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label">ITEM NUMBER</label>
                                <div class="controls">
                                    <select name="item_number" id="item_number" class="span10" multiple>
                                        <option value="">----------------------------------</option>
                                    </select><span style="color: red; font-size: 25px;">*</span>
                                </div>
                            </div>
                            <div class="control-group" style="display: none;">
                                <label class="control-label">ITEM QTY</label>
                                <div class="controls">
                                    <span class="add-on bg_lg"></span><input type="text" id="item_qty" class="span10"
                                        name="item_qty" readonly />
                                </div>
                            </div>
                            <div class="form-actions">
                                <button type="submit"
                                    style="width: 100px; height: 30px; background-color: #4CAF50; color: white; border-radius: 5px; cursor: pointer;">Submit</button>
                            </div>
                            <p id="errorlogs"></p>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Chart Container -->
            <div class="row-fluid" style="display: flex; justify-content: center;">
                <div class="widget-box" style="width: 95%;" id="chartContainer">
                    <div class="widget-title">
                        <span class="icon"> <i class="icon-signal"></i> </span>
                        <h5>FPFT Analytics Chart</h5>
                    </div>
                    <div class="widget-content">
                        <canvas id="analyticsChart" width="400" height="100"></canvas>
                    </div>
                </div>
            </div>

        </div><!--for content -->

        <script>
            $(document).ready(function () {
                let analyticsChart;

                // Fetch SO details when SO number changes
                $("#so_number").change(function () {
                    var so_number = $(this).val();
                    if (so_number !== "") {
                        // Fetch SO details
                        $.ajax({
                            url: "process_fhm/fetch_so_details.php",
                            type: "GET",
                            data: { so_number: so_number },
                            dataType: "json",
                            success: function (data) {
                                $("#project_name").val(data.prject_name);
                                $("#cust_name").val(data.cust_name);
                            },
                            error: function () {
                                console.error("Error fetching SO details.");
                            }
                        });

                        // Fetch item numbers for this SO
                        $.ajax({
                            url: "process_fhm/fetch_item_numbers.php",
                            type: "GET",
                            data: { so_number: so_number },
                            dataType: "json",
                            success: function (data) {
                                let itemSelect = $("#item_number");
                                itemSelect.empty();
                                itemSelect.append('<option value="">----------------------------------</option>');

                                data.forEach(function (item) {
                                    itemSelect.append(`<option value="${item.item_number}">${item.item_number}</option>`);
                                });
                            },
                            error: function () {
                                console.error("Error fetching item numbers.");
                            }
                        });
                    } else {
                        $("#project_name").val("");
                        $("#cust_name").val("");
                        $("#item_number").empty().append('<option value="">----------------------------------</option>');
                    }
                });

                // Update the AJAX call in form submission to handle multiple items
                $("#fpftForm").submit(function (e) {
                    e.preventDefault();

                    const so_number = $("#so_number").val();
                    const item_numbers = $("#item_number").val(); // This will be an array when multiple items are selected

                    if (!so_number || !item_numbers || item_numbers.length === 0) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Validation Error',
                            text: 'Please select both SO Number and at least one Item Number'
                        });
                        return;
                    }

                    // Show loading indicator
                    Swal.fire({
                        title: 'Loading...',
                        text: 'Fetching analytics data',
                        allowOutsideClick: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });

                    // Fetch analytics data
                    $.ajax({
                        url: "process_fhm/fetch_analytics.php",
                        type: "POST",
                        data: {
                            so_number: so_number,
                            item_number: item_numbers
                        },
                        dataType: "json",
                        success: function (data) {
                            Swal.close();
                            if (data.length > 0) {
                                // Store all item quantities
                                const itemQtys = [];
                                const itemNumbers = [];

                                // Extract unique item numbers and their quantities
                                data.forEach(item => {
                                    if (item.item_number && item.item_qty && !itemNumbers.includes(item.item_number)) {
                                        itemNumbers.push(item.item_number);
                                        itemQtys.push(item.item_qty);
                                    }
                                });

                                // Join item quantities for display
                                $("#item_qty").val(itemQtys.join(', '));

                                renderMultiItemChart(data);
                            } else {
                                $("#item_qty").val("");
                                Swal.fire({
                                    icon: 'info',
                                    title: 'No Data',
                                    text: 'No analytics data found for the selected items.'
                                });
                            }
                        },
                        error: function (xhr, status, error) {
                            Swal.close();
                            console.error("Error fetching analytics data:", error);
                            console.log(xhr.responseText);
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: 'Failed to fetch analytics data. Please try again.'
                            });
                        }
                    });
                });

                // New function to render chart for multiple items
                function renderMultiItemChart(data) {
                    // Destroy existing chart if it exists
                    if (analyticsChart) {
                        analyticsChart.destroy();
                    }

                    // Group data by item number
                    const groupedData = {};
                    data.forEach(item => {
                        if (!groupedData[item.item_number]) {
                            groupedData[item.item_number] = [];
                        }
                        groupedData[item.item_number].push(item);
                    });

                    // Prepare datasets for chart
                    const datasets = [];
                    const allLabels = new Set();
                    let colorIndex = 0;
                    const colorPairs = [
                        { bg: 'rgba(54, 162, 235, 0.7)', border: 'rgba(54, 162, 235, 1)' },
                        { bg: 'rgba(255, 99, 132, 0.7)', border: 'rgba(255, 99, 132, 1)' },
                        { bg: 'rgba(75, 192, 192, 0.7)', border: 'rgba(75, 192, 192, 1)' },
                        { bg: 'rgba(255, 206, 86, 0.7)', border: 'rgba(255, 206, 86, 1)' },
                        { bg: 'rgba(153, 102, 255, 0.7)', border: 'rgba(153, 102, 255, 1)' },
                        { bg: 'rgba(255, 159, 64, 0.7)', border: 'rgba(255, 159, 64, 1)' }
                    ];

                    // For each item, create two datasets (requirements and completed)
                    Object.keys(groupedData).forEach(itemNumber => {
                        const itemData = groupedData[itemNumber];

                        // Collect all unique labels
                        itemData.forEach(row => {
                            allLabels.add(row.description);
                        });

                        // Get colors for this item (cycling through available colors)
                        const reqColor = colorPairs[colorIndex % colorPairs.length];
                        const compColor = colorPairs[(colorIndex + 1) % colorPairs.length];
                        colorIndex += 2;

                        // Create datasets for requirements
                        const reqDataset = {
                            label: `${itemNumber} - Requirements`,
                            data: [],
                            backgroundColor: reqColor.bg,
                            borderColor: reqColor.border,
                            borderWidth: 1,
                            itemNumber: itemNumber
                        };

                        // Create datasets for completed
                        const compDataset = {
                            label: `${itemNumber} - Manufactured`,
                            data: [],
                            backgroundColor: compColor.bg,
                            borderColor: compColor.border,
                            borderWidth: 1,
                            itemNumber: itemNumber
                        };

                        datasets.push(reqDataset);
                        datasets.push(compDataset);
                    });

                    // Convert labels set to array and sort
                    const sortedLabels = Array.from(allLabels).sort();

                    // Fill datasets with data
                    datasets.forEach(dataset => {
                        const itemData = groupedData[dataset.itemNumber];

                        sortedLabels.forEach(label => {
                            // Find matching data point
                            const matchingRow = itemData.find(row => row.description === label);

                            if (matchingRow) {
                                if (dataset.label.includes('Requirements')) {
                                    dataset.data.push(parseInt(matchingRow.total_requirements));
                                } else {
                                    dataset.data.push(parseInt(matchingRow.fpft_qty_completed));
                                }
                            } else {
                                dataset.data.push(0);
                            }
                        });
                    });

                    // Show chart container
                    $("#chartContainer").show();

                    // Get the canvas context
                    const ctx = document.getElementById('analyticsChart').getContext('2d');

                    // Create the chart
                    analyticsChart = new Chart(ctx, {
                        type: 'bar',
                        data: {
                            labels: sortedLabels,
                            datasets: datasets
                        },
                        options: {
                            responsive: true,
                            plugins: {
                                legend: {
                                    position: 'top',
                                },
                                title: {
                                    display: true,
                                    text: `FPFT Analysis for ${$("#so_number").val()}`
                                },
                                tooltip: {
                                    callbacks: {
                                        title: function (tooltipItems) {
                                            return tooltipItems[0].label;
                                        },
                                        label: function (context) {
                                            const label = context.dataset.label || '';
                                            const value = context.parsed.y || 0;
                                            return `${label}: ${value}`;
                                        }
                                    }
                                }
                            },
                            scales: {
                                y: {
                                    beginAtZero: true,
                                    title: {
                                        display: true,
                                        text: 'Quantity'
                                    },
                                    ticks: {
                                        stepSize: 20
                                    }
                                },
                                x: {
                                    title: {
                                        display: true,
                                        text: 'Item Description'
                                    }
                                }
                            }
                        }
                    });
                }
            });
        </script>

        <!--End-breadcrumbs-->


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