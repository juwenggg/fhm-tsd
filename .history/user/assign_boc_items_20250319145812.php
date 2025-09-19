<?php
require 'vendor/autoload.php';
require 'boc_extract_logic.php';
include("../connection/connection.php");

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Check if user is logged in, has tsd department and role_id = 3 (assigner)
if (!isset($_SESSION['department']) || $_SESSION['department'] != "tsd" || !isset($_SESSION['role_id']) || $_SESSION['role_id'] != 3) {
    // Redirect to an access denied page or the dashboard
    header("Location: access_denied.php");
    exit();
}

$userId = $_SESSION['id'];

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
    <title>Assign Items</title>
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

    <!-- AG Grid --->
    <script src="https://cdn.jsdelivr.net/npm/ag-grid-community/dist/ag-grid-community.min.js"></script>


    <style>
        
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



        <div class="text-center" style="padding-top: 1rem;">
            <h1>Assign Items</h1>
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

                <div class="span6">
                    <div class="widget-box" style="width: 100%; margin-right: 0rem;">
                        <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                            <h5>Form</h5>
                        </div>
                        
                        <!-- SELECT STAFF -->
                        <div class="widget-content">
                            <div class="control-group">
                                <label class="control-label">Select Staff</label>
                                <div class="controls">
                                    <select name="staff" id="staff" class="form-control" style="width: 100%; margin: 0 auto;" onchange="this.value == 'Select Staff' ? location.reload() : ''">
                                        <option value="Select Sales Order">Select Staff</option>
                                    </select>
                                </div>
                                <br>
                                <label class="control-label">Select Item #</label>
                                <div class="controls">
                                    <select name="item_number[]" id="item_number" class="form-control" style="width: 100%; margin: 0 auto;" multiple>
                                        <option value="Select Item #">Select Item #</option>
                                    </select>
                                </div>
                                <br>
                                <br>
                                <br>
                                <button type="button" class="btn btn-primary" style="width: 100%;" onclick="assignItem()">Assign</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>




        <!-- Staff Workload -->
        <div class="container-fluid">
            <div class="row-fluid">
                <div class="span12">
                    <div class="widget-box">
                        <div class="widget-title"> <span class="icon"> <i class="icon-th"></i> </span>
                            <h5>Staff Workload</h5>
                        </div>
                        <div class="widget-content">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Staff Name</th>
                                        <th>Assigned Items</th> <!-- how many items assign in this SO Number -->
                                        <th>Assigned SO Number</th>
                                        <th>Status</th>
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


    <script>
        $(document).ready(function() {
            // Handle SO number change
            $('#so_number').change(function() {
                const soNumber = $(this).val();
                if (soNumber && soNumber !== 'Select Sales Order') {
                    $.ajax({
                        type: "POST",
                        url: "fetch_so_details.php",  
                        data: { so_number: soNumber },
                        dataType: "json",
                        success: function(response) {
                            if (response.success) {
                                $('#prject_name').val(response.project_name);
                                $('#cust_name').val(response.customer_name);
                                
                                // Load item numbers for this SO
                                loadItemNumbers(soNumber);
                            } else {
                                alert('Error: ' + response.message);
                            }
                        },
                        error: function(xhr, status, error) {
                            console.error("AJAX Error:", status, error);
                            alert('Error fetching data: ' + error);
                        }
                    });
                    
                    // Load staff list
                    loadStaffList();
                } else {
                    // Clear fields if no SO number selected
                    $('#prject_name').val('');
                    $('#cust_name').val('');
                    $('#item_number').empty().append('<option value="Select Item #">Select Item #</option>');
                }
            });
        });

        function loadItemNumbers(soNumber) {
            $.ajax({
                type: "POST",
                url: "fetch_item_numbers.php",
                data: { so_number: soNumber },
                dataType: "json",
                success: function(response) {
                    if (response.success) {
                        const itemSelect = $('#item_number');
                        itemSelect.empty();
                        
                        if (response.items.length > 0) {
                            response.items.forEach(function(item) {
                                itemSelect.append($('<option>', {
                                    value: item.boc_item_no,
                                    text: item.boc_item_no
                                }));
                            });
                        } else {
                            itemSelect.append('<option value="">No items available</option>');
                        }
                    } else {
                        alert('Error: ' + response.message);
                    }
                },
                error: function(xhr, status, error) {
                    console.error("AJAX Error:", status, error);
                    alert('Error fetching item numbers: ' + error);
                }
            });
        }

        function loadStaffList() {
            $.ajax({
                type: "POST",
                url: "fetch_staff.php",
                dataType: "json",
                success: function(response) {
                    if (response.success) {
                        const staffSelect = $('#staff');
                        staffSelect.empty();
                        staffSelect.append('<option value="Select Staff">Select Staff</option>');
                        
                        if (response.staff.length > 0) {
                            response.staff.forEach(function(staff) {
                                staffSelect.append($('<option>', {
                                    value: staff.user_id,
                                    text: staff.fullname
                                }));
                            });
                        } else {
                            staffSelect.append('<option value="">No staff available</option>');
                        }
                    } else {
                        alert('Error: ' + response.message);
                    }
                },
                error: function(xhr, status, error) {
                    console.error("AJAX Error:", status, error);
                    alert('Error fetching staff list: ' + error);
                }
            });
        }


        function assignItem() {
            const soNumber = $('#so_number').val();
            const staffId = $('#staff').val();
            const itemNumbers = $('#item_number').val(); // This will be an array for multiple selections
            
            if (soNumber === 'Select Sales Order' || staffId === 'Select Staff' || !itemNumbers || itemNumbers.length === 0) {
                Swal.fire({
                    icon: 'error',
                    title: 'Validation Error',
                    text: 'Please select a Sales Order, Staff, and at least one Item Number'
                });
                return;
            }
            
            $.ajax({
                type: "POST",
                url: "assign_items.php",
                data: { 
                    so_number: soNumber, 
                    staff_id: staffId, 
                    item_numbers: itemNumbers 
                },
                dataType: "json",
                success: function(response) {
                    if (response.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Success',
                            text: 'Items have been assigned successfully!'
                        }).then(() => {
                            // Reload the page or update the staff workload table
                            loadStaffWorkload();
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Failed to assign items: ' + response.message
                        });
                    }
                },
                error: function(xhr, status, error) {
                    console.error("AJAX Error:", status, error);
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'An error occurred while assigning items'
                    });
                }
            });
        }

        function loadStaffWorkload() {
            $.ajax({
                type: "GET",
                url: "fetch_staff_workload.php",
                dataType: "json",
                success: function(response) {
                    if (response.success) {
                        const workloadTable = $('table.table-bordered tbody');
                        workloadTable.empty();
                        
                        if (response.workload.length > 0) {
                            response.workload.forEach(function(item) {
                                workloadTable.append(`
                                    <tr>
                                        <td>${item.staff_name}</td>
                                        <td>${item.assigned_items}</td>
                                        <td>${item.so_number}</td>
                                        <td>${item.status}</td>
                                    </tr>
                                `);
                            });
                        } else {
                            workloadTable.append('<tr><td colspan="4" class="text-center">No workload data available</td></tr>');
                        }
                    } else {
                        console.error('Error fetching workload data:', response.message);
                    }
                },
                error: function(xhr, status, error) {
                    console.error("AJAX Error:", status, error);
                }
            });
        }

        // Call this when the page loads to initialize the workload table
        $(document).ready(function() {
            loadStaffWorkload();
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
