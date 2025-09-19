<?php
require 'vendor/autoload.php';


require 'boc_extract_logic.php';


include("../connection/connection.php");

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
if($_SESSION['department']=="tsd"){
    $userId = $_SESSION['id'];

    try {
        // Create a PDO connection
        $pdo = new PDO("mysql:host=$servername;dbname=$db", $username, $pw);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    } catch (PDOException $e) {
        die("Could not connect to the database: " . $e->getMessage());
    }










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
        h1 {
            font-size: 2.5rem;
            padding-bottom: 1rem;
            color: #2a6086;
        }

        .widget-title h5 {
            font-size: .9rem;
            color: #2a6086;
        }
        
        #item_number {
            height: 120px;
            padding: 5px;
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
                                    <select name="item_number" id="item_number" class="form-control" 
                                            style="width: 100%; margin: 0 auto;" multiple>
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
                            <table id="workload-table" class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Staff Name</th>
                                        <th>Assigned Item #</th> <!-- how many items assign in this SO Number -->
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

    <!-- modal structure for assigned items -->
    <div class="modal fade" id="itemsModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title">Assigned Items</h4>
                </div>
                <div class="modal-body">
                    <ul id="itemsList"></ul>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>


    <script>
/*************  ✨ Codeium Command 🌟  *************/
        $(document).ready(function() {
            // Handle SO number change
            $('#so_number').change(function() {
                const soNumber = $(this).val();
                if (soNumber && soNumber !== 'Select Sales Order') {
                    $.ajax({
                        type: "POST",
                        url: "fetch_bom_items.php",
                        data: { so_number: soNumber, get_details: true },
                        dataType: "json",
                        success: function(response) {
                            if (response.success && response.so_number) {
                                $('#prject_name').val(response.so_number.prject_name);
                                $('#cust_name').val(response.so_number.cust_name);

                                // Fetch Item # for the selected SO number
                                $.ajax({
                                    type: "POST",
                                    url: "fetch_boc_items.php",
                                    data: { so_number: soNumber },
                                    success: function(response) {
                                        const itemSelect = $('#item_number');
                                        itemSelect.empty();
                                        
                                        if (response.items && response.items.length > 0) {
                                            // Sort item numbers numerically
                                            response.items.sort(function(a, b) {
                                                return parseInt(a.boc_item_no) - parseInt(b.boc_item_no);
                                            });
                                            
                                            response.items.forEach(function(item) {
                                                itemSelect.append($('<option>', {
                                                    value: item.boc_item_no,
                                                    text: `Item # ${item.boc_item_no}`
                                                }));
                                            });
                                        } else {
                                            itemSelect.append('<option value="">No items found</option>');
                                        }
                                    },
                                    error: function(xhr, status, error) {
                                        console.error("Items AJAX Error:", status, error);
                                    }
                                });
                            }
                            // Load Staff Workload after other data is loaded
                            loadStaffWorkload(soNumber);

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
                    // Clear workload table
                    $('#workload-table tbody').empty();
                }
            });


            // Function to load staff list  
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

            function loadStaffWorkload(soNumber) {
                $.ajax({
                    type: "POST",
                    url: "fetch_staff_workload.php",
                    data: { so_number: soNumber },
                    dataType: "json",
                    success: function(response) {
                        const tbody = $('#workload-table tbody');
                        tbody.empty();
                        
                        if (response.success && response.workloads.length > 0) {
                            response.workloads.forEach(function(workload) {
                                const row = `
                                    <tr>
                                        <td>${workload.staff_name}</td>
                                        <td class="clickable-item" 
                                            style="cursor: pointer; color: blue; text-decoration: underline"
                                            data-items="${workload.assigned_items}">
                                            ${workload.item_count}
                                        </td>
                                        <td>${workload.assigned_so}</td>
                                        <td></td>
                                    </tr>
                                `;
                                tbody.append(row);
                            });
                        }
                    }
                });
            }
        });

        // click handler for items
        $(document).on('click', '.clickable-item', function() {
            const items = $(this).data('items').split(',');
            const sortedItems = items.sort((a, b) => {
                const aNum = parseInt(a.match(/\d+/)[0]);
                const bNum = parseInt(b.match(/\d+/)[0]);
                return aNum - bNum;
            });
            const listItems = sortedItems.map(item => `<li>Item # ${item}</li>`).join('');
            $('#itemsList').html(listItems);
            $('#itemsModal').modal('show');
        });




        function assignItem() {
            const soNumber = $('#so_number').val();
            const staffId = $('#staff').val();
            const itemNumbers = $('#item_number').val();

            // Validation
            if (soNumber === 'Select Sales Order' || staffId === 'Select Staff' || !itemNumbers || itemNumbers.length === 0) {
                Swal.fire('Error', 'Please select SO Number, Staff, and at least one Item #', 'error');
                return;
            }

            // Confirmation dialog
            Swal.fire({
                title: 'Confirm Assignment',
                text: 'Are you sure you want to assign the selected items?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Yes',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        type: 'POST',
                        url: 'assign_items.php',
                        data: {
                            so_number: soNumber,
                            staff_id: staffId,
                            item_numbers: itemNumbers
                        },
                        dataType: 'json',
                        success: function(response) {
                            if (response.success) {
                                Swal.fire('Success', response.message, 'success').then(() => {
                                    loadStaffWorkload(soNumber); // Refresh workload table
                                    // Reload staff list and items after successful assignment
                                    loadStaffList();
                                    $('#item_number').empty();
                                    // Clear selected items
                                    $('#item_number').val([]);
                                });
                            }
                        },
                        error: function(xhr) {
                            Swal.fire('Error', 'Error: ' + xhr.responseText, 'error');
                        }
                    });
                }
            });
        }
    </script>
/******  03490675-423f-46b9-a8c2-ef5e0381d36e  *******/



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
