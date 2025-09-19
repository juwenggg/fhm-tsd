<?php

require 'boc_extract_logic.php';
// require 'boc_extract_page.php';

include("../connection/connection.php");
$host = "localhost";
$username = "root";
$password = "";
$dbname = "fhe_mer";

try {
// Create a PDO connection
$pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
die("Could not connect to the database: " . $e->getMessage());
}


$stmt = $pdo->query("SELECT a.*, u.fullname 
                     FROM boc_archived_files a
                     JOIN user u ON a.archived_by = u.user_id
                     ORDER BY a.date_archived DESC");
$archivedFiles = $stmt->fetchAll(PDO::FETCH_ASSOC);



if (isset($_SESSION['upload_warning'])) {
    echo '<div id="archiveWarningModal" class="modal" tabindex="-1" role="dialog" style="display:block; position: fixed; top: 50%; left: 65%; transform: translate(-50%, -50%);">';
    echo '<div class="modal-dialog" role="document">';
    echo '<div class="modal-content">';
    echo '<div class="modal-header">';
    echo '<h5 style="font-size: 2rem; color: #2a6086; class="modal-title">File Exists</h5>';
    echo '</div>';
    echo '<div class="modal-body">';
    echo '<p style="font-size: 1rem; text-align: center;">' . htmlspecialchars($_SESSION['upload_warning']) . '</p>';
    echo '</div>';
    echo '<div class="modal-footer">';
    echo '<button type="button" class="btn btn-secondary btn-lg btn-block" style="border-radius: 5px" id="cancelArchive">No</button>';
    echo '<button type="button" class="btn btn-primary btn-lg btn-block" style="border-radius: 5px" id="confirmArchive">Yes</button>';
    echo '</div>';
    echo '</div>';
    echo '</div>';
    echo '</div>';
    echo '<div class="modal-backdrop" style="opacity:0.5;"></div>';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BOC Data Extraction</title>
    <link rel="stylesheet" href="css/bootstrap.min.css" />
    <link rel="stylesheet" href="css/bootstrap-responsive.min.css" />
    <link rel="stylesheet" href="css/uniform.css" />
    <link rel="stylesheet" href="css/select2.css" />
    <link rel="stylesheet" href="css/matrix-style.css" />
    <link rel="stylesheet" href="css/matrix-media.css" />
    <link rel="stylesheet" href="css/datepicker.css" />
    <link href="font-awesome/css/font-awesome.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">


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

        <?php
            if (isset($_SESSION['upload_error'])) {
                echo '<div class="alert alert-danger" style="text-align: center;">' . 
                    htmlspecialchars($_SESSION['upload_error']) . 
                    '</div>';
                // Clear the error message
                unset($_SESSION['upload_error']);
            }

            if (isset($_SESSION['upload_success'])) {
                echo '<div class="alert alert-success" style="text-align: center;">' . 
                    htmlspecialchars($_SESSION['upload_success']) . 
                    '</div>';
                // Clear the success message
                unset($_SESSION['upload_success']);
            }

        ?>



        <div class="text-center">
            <h1>BOC Data Archived</h1>
        </div>

    <div class="container-fluid">
        <div class="widget-box" style="width: 50%; margin-right: 0rem;">
                    <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                        <h5>Form</h5>
                    </div>
                            
                    <!-- SELECT SO NUMBER -->
                    <div class="widget-content">
                        <div class="control-group">
                            <!-- <div class="controls">
                                <select name="so_number" id="so_number" class="form-control" style="width: 100%; margin: 0 auto;">
                                    <option value="Select Sales Order">Select Sales Order</option>    
                                </select>
                            </div> -->
                            <br>
                            <!-- <div class="control-group">
                                <label class="control-label">Project Name</label>
                                    <div class="controls">
                                        <span class="add-on bg_lg"></span><input type="text" id="prject_name" class="form-control" style="width: 97%;" name="prject_name" readonly />
                                    </div>
                            </div> -->
                            <!-- <div class="control-group">
                                <label class="control-label">Customer Name</label>
                                <div class="controls">
                                    <span class="add-on bg_lg"></span><input type="text" id="cust_name" class="form-control" style="width: 97%;" name="cust_name" readonly />
                                </div>
                            </div> -->
                            <div class="control-group">
                                    <!-- <label class="control-label">Upload Form :</label> -->
                                    
                                    <div class="controls">
                                    <div class="submit">
                                        <form style="padding: 1rem;" class="upload-form" action="" method="POST" enctype="multipart/form-data">
                                            <input style="cursor: pointer;" type="file" name="file" accept=".xlsx,.xls" required>
                                            <div class="control-group" style="text-align: center;">
                                                <button style="border-radius: 5px; width: 5rem; height: 2rem; font-size: 1rem;" type="submit" class="btn btn-primary">Upload</button>
                                            </div>
                                        </form>
                                    </div>
                                    </div>
                                </div>
                        </div>
                                    
                    </div>
                </div>
        
        <div class="row-fluid">
            <div class="span12">
                <div class="widget-box">
                    <div class="widget-title"> <span class="icon"> <i class="icon-th"></i> </span>
                        <h5>List of Archived Items</h5>
                    </div>
                        <div class="widget-content nopadding">
                            <table class="table table-bordered table-striped data-table htable">
                                <thead>
                                    <tr>
                                        <th style="font-size: .75rem; font-weight: bold;">File Name</th>
                                        <th style="font-size: .75rem; font-weight: bold;">Archieved By</th>
                                        <th style="font-size: .75rem; font-weight: bold;">Version</th>
                                        <th style="font-size: .75rem; font-weight: bold;">Date Archived</th>
                                        <th style="font-size: .75rem; font-weight: bold;">Download</th>
                                    </tr>
                                </thead>

                                <tbody id="results">
                                    <?php foreach ($archivedFiles as $file): ?>
                                    <tr>
                                        <td style="text-align: center;"><?= htmlspecialchars($file['file_name']) ?></td>
                                        <td style="text-align: center;"><?= htmlspecialchars($file['fullname']) ?></td>
                                        <td style="text-align: center;"><?= htmlspecialchars($file['version']) ?></td>
                                        <td style="text-align: center;"> <?= htmlspecialchars($file['date_archived']) ?></td>
                                        <td style="text-align: center;">
                                                        <a href="<?= htmlspecialchars($file['file_location']) ?>" download>
                                                            <i style="font-size: 1rem; color: #555;" class="fa fa-download" aria-hidden="true" onmouseover="this.style.color='#007bff'" onmouseout="this.style.color='#555'"></i> 
                                                        </a>
                                                    </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        
                        
                        </div>
                </div>
            
            </div>
        </div>
    </div>
       



    <script>
        $(document).ready(function() {
            // Handle archive confirmation
            $('#confirmArchive').click(function() {
                $.ajax({
                    url: '', // Same page
                    type: 'POST',
                    data: {
                        action: 'confirm_archive',
                        file_name: '<?php echo $_SESSION['duplicate_file_name']; ?>'
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            // Reload the page to continue with file upload
                            location.reload();
                        } else {
                            alert('Error archiving file');
                        }
                    },
                    error: function() {
                        alert('Error sending data to server');
                    }
                });
            });

            // Handle cancel
            $('#cancelArchive').click(function() {
                // Close the modal and clear the session
                $('#archiveWarningModal, .modal-backdrop').remove();
                <?php 
                unset($_SESSION['upload_warning']);
                unset($_SESSION['duplicate_file_name']);
                ?>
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


