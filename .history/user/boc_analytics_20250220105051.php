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



/*************  ✨ Codeium Command 🌟  *************/
        <div class="container-fluid">
    <div class="widget-box" style="width: 100%;">
        <div class="widget-title">
            <span class="icon"><i class="icon-info-sign"></i></span>
            <h5>Form</h5>
        </div>
        <!-- SELECT SO NUMBER -->
        <div class="widget-content">
            <div class="control-group">
                <label class="control-label">Select SO Number</label>
                <div class="controls">
                    <select name="so_number" id="so_number" class="form-control" style="width: 100%; margin: 0 auto;" required>
                        <option value="">Select Sales Order</option>
                        <?php
                        $sql_getSo = "SELECT DISTINCT so_number FROM item WHERE is_approve = 'yes' AND status = 'pending'";
                        $result = mysqli_query($con, $sql_getSo);
                        if (mysqli_num_rows($result) > 0) {
                            while ($row = mysqli_fetch_assoc($result)) {
                                echo '<option value="' . htmlspecialchars($row['so_number']) . '">' . htmlspecialchars($row['so_number']) . '</option>';
                            }
                        } else {
                            echo '<option value="">No sales orders available</option>';
                        }
                        ?>
                    </select>
                <div class="widget-box" style="width: 100%;">
                    <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                        <h5>Form</h5>
                    </div>
                    <!-- SELECT SO NUMBER -->
                    <div class="widget-content">
                        <div class="control-group">
                            <label class="control-label">Select SO Number</label>
                            <div class="controls">
                                <select name="so_number" id="so_number" class="form-control" style="width: 100%; margin: 0 auto;" required>
                                    <option value="">Select Sales Order</option>
                                    <?php
                                    $sql_getSo = "SELECT DISTINCT so_number FROM item WHERE is_approve = 'yes' AND status = 'pending'";
                                    $result = mysqli_query($con, $sql_getSo);
                                    if (mysqli_num_rows($result) > 0) {
                                        while ($row = mysqli_fetch_assoc($result)) {
                                            echo '<option value="' . htmlspecialchars($row['so_number']) . '">' . htmlspecialchars($row['so_number']) . '</option>';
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

                <div class="widget-box" style="width: 100%;">
                    <div>
                        <canvas id="myChart"></canvas>
                    </div>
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

    <div class="widget-box" style="width: 100%;">
        <div>
            <canvas id="myChart"></canvas>
        </div>
    </div>
</div>
/******  c0107211-6ece-4cf8-8ede-31811915259d  *******/
    </div>


    <script>
        const ctx = document.getElementById('myChart');

        new Chart(ctx, {
            type: 'bar',
            data: {
            labels: ['Red', 'Blue', 'Yellow', 'Green', 'Purple', 'Orange'],
            datasets: [{
                label: '# of Votes',
                data: [12, 19, 3, 5, 2, 3],
                borderWidth: 1
            }]
            },
            options: {
            scales: {
                y: {
                beginAtZero: true
                }
            }
            }
        });
    </script>

    
</body>
</html>