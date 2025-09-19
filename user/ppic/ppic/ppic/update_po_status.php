<?php
session_start();
date_default_timezone_set('Asia/Manila');
include("../../connection/connection.php");
if (isset($_SESSION['username']) && $_SESSION['department'] == "ppic") {
  $today = date("y-m-d");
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
    <style>
      .table tbody tr:hover td,
      .table tbody tr:hover th {
        background-color: #eeeeea;
      }
    </style>
  </head>

  <body>

    <!--Header-part-->
    <div id="header">
      <h1></h1>
    </div>
    <!--close-Header-part-->


    <!--top-Header-menu-->

    <?php
    include("include/header.php");
    include("include/functions.php");
    $po_number = $_GET['po_number'];
    $due_date = $_GET['due_date'];

    ?>
    <!--close-top-Header-menu-->

    <!--sidebar-menu-->
    <?php
    include("include/sidebar.php");
    ?>

    <div id="content">
      <!--breadcrumbs-->
      <div id="content-header">

        <?php include("include/home.php") ?>


      </div>
      <!--End-breadcrumbs-->

      <!--Action boxes-->
      <div class="container-fluid">

        <!--End-Action boxes-->

        <!--Chart-box-->
        <div class="row-fluid">
          <div class="span8">
            <div class="widget-box">
              <div class="widget-title bg_lg"><span class="icon"><i class="icon-signal"></i></span>
                <h5>NOTIFICATION</h5>
              </div>
              <div class="row-fluid">

                <div class="widget-content">
                  <div class="row-fluid">

                    <table id="mytable" class="table table-bordered table-striped data-table">
                      <thead>
                        <tr>
                          <th>PO NUMBER</th>
                          <th>MO NUMBER</th>
                          <th>REMAINING DAYS</th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr>
                          <td><?php echo $po_number; ?></td>
                          <td>
                            <?php
                            $sql = "Select mo_number from mo_po where po_number = '$po_number'";
                            $query = mysqli_query($con, $sql);
                            $count = mysqli_num_rows($query);
                            if ($count != 0) {
                              while ($row = mysqli_fetch_assoc($query)) {
                            ?>
                                <a href="mo.php?mo_number=<?php echo $row['mo_number']; ?>" class="btn btn-block"><?php echo $row['mo_number'] ?></a>
                            <?php
                              }
                            }

                            ?>
                          </td>
                          <td>
                            <center><?php echo getDaysRemaining($today, $due_date)  ?></center>
                          </td>
                        </tr>
                      <tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="span4">
            <div class="widget-box">
              <div class="widget-title bg_lg"><span class="icon"><i class="icon-signal"></i></span>
                <h5>UPDATE PO</h5>
              </div>
              <div class="row-fluid">

                <div class="widget-content">
                  <div class="row-fluid">


                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <!---modal-->


      </div>
    </div>


    <!--Footer-part-->

    <div class="row-fluid">
      <div id="footer" class="span12"><a href="#">Fujihaya Electric </a> </div>
    </div>

    <!--end-Footer-part-->

    <script src="js/matrix.js"></script>
    <script src="js/matrix.tables.js"></script>
    <script src="js/jquery.min.js"></script>
    <script src="js/jquery.ui.custom.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/jquery.uniform.js"></script>
    <script src="js/select2.min.js"></script>
    <script src="js/jquery.dataTables.min.js"></script>
    <script src="js/bootstrap.min.js"></script>

  <?php

} else {
  header("location:../index.php");
}
  ?>

  </body>

  </html>