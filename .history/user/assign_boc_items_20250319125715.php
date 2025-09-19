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
                                <!-- IS CHECKED? -->
                                <div class="control-group" <?php echo $isCheckedVisible ? '' : 'style="display:none;"'; ?>>
                                    <form method="POST">
                                        <label class="control-label">Checked?</label>
                                        <div class="controls">
                                            <label class="radio inline">
                                                <input type="radio" name="checked" value="yes" onclick="toggleCheckedReason(false)" />Yes
                                            </label>
                                            <label class="radio inline">
                                                <input type="radio" name="checked" value="no" onclick="toggleCheckedReason(true)" />No
                                            </label>
                                        </div>
                                        <br>
                                        <div id="checked-reason" style="display:none;">
                                            <label class="control-label">Reason:</label>
                                            <input type="text" name="checked_reason" class="form-control" style="width: 97%;" />
                                        </div>
                                        <!-- Hidden field to capture the selected SO number -->
                                        <input type="hidden" name="so_number" value="<?php echo isset($_POST['so_number']) ? htmlspecialchars($_POST['so_number']) : ''; ?>" />
                                        <button type="submit" name="submit_checked" class="btn btn-primary">Submit</button>
                                    </form>
                                </div>

                                <!-- IS APPROVED? -->
                                <div class="control-group" <?php echo $isApprovedVisible ? '' : 'style="display:none;"'; ?>>
                                    <form method="POST">
                                        <label class="control-label">Approved?</label>
                                        <div class="controls">
                                            <label class="radio inline">
                                                <input type="radio" name="approved" value="yes" onclick="toggleApprovedReason(false)" />Yes
                                            </label>
                                            <label class="radio inline">
                                                <input type="radio" name="approved" value="no" onclick="toggleApprovedReason(true)" />No
                                            </label>
                                        </div>
                                        <br>
                                        <div id="approved-reason" style="display:none;">
                                            <label class="control-label">Reason:</label>
                                            <input type="text" name="approved_reason" class="form-control" style="width: 97%;" />
                                        </div>
                                        <!-- Hidden field to capture the selected SO number -->
                                        <input type="hidden" name="so_number" value="<?php echo isset($_POST['so_number']) ? htmlspecialchars($_POST['so_number']) : ''; ?>" />
                                        <button type="submit" name="submit_approved" class="btn btn-primary">Submit</button>
                                    </form>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        


        


    </div>


    <script>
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
