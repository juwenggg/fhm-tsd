/*************  ✨ Codeium Command 🌟  *************/
<?php

require 'boc_extract_logic.php';

include("../connection/connection.php");

try {
    // Create a PDO connection
    $pdo = new PDO("mysql:host=$servername;dbname=$db", $username, $pw);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
// Create a PDO connection
$pdo = new PDO("mysql:host=$servername;dbname=$db", $username, $pw);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Could not connect to the database: " . $e->getMessage());
die("Could not connect to the database: " . $e->getMessage());
}


// Check if an AJAX request is made
if (isset($_POST['so_number'])) { 
    $so_number = $_POST['so_number']; 

    // Check if request is for getting sales order details
    if (isset($_POST['get_details'])) {
        // Prepare and execute the query to fetch sales order details
        $stmt = $pdo->prepare("SELECT prject_name, cust_name FROM so_number WHERE so_number = :so_number");
        $stmt->execute(['so_number' => $so_number]);
        $salesOrderDetails = $stmt->fetch(PDO::FETCH_ASSOC);

        // Prepare and execute the query to fetch items
        $stmt = $pdo->prepare("SELECT * FROM item WHERE so_number = :so_number AND is_approve = 'yes'");
        $stmt->execute(['so_number' => $so_number]);
        $itemsData = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Fetch recent items by SO Number
        $recentItemsData = [];
        if (isset($_POST['get_recent_items'])) {
            $recentItemsData = fetchRecentItemsBySO($pdo, $so_number);
        }

        // Return combined data as JSON
        echo json_encode([
            'so_number' => $salesOrderDetails,
            'items' => $itemsData,
            'recent_items' => $recentItemsData
        ]);
        exit;
    }

    // Existing code for fetching items
    $stmt = $pdo->prepare("SELECT * FROM item WHERE so_number = :so_number AND is_approve = 'yes'"); 
    $stmt->execute(['so_number' => $so_number]);
    $itemsData = $stmt->fetchAll(PDO::FETCH_ASSOC); 

    // Return data as JSON and exit 
    echo json_encode($itemsData); 
    exit; // Stop further execution 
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
    </div>


    <script>
        $(document).ready(function() {
            $('#so_number').change(function() {
                const soNumber = $(this).val();
                if (soNumber) {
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
                } else {
                    $('#prject_name').val('');
                    $('#cust_name').val('');
                }
            });
        });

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
/******  03d1b5bf-a023-429f-8657-4ea431f916d1  *******/