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
    $po_number = $_GET['po_number'];//an dito yun po_number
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
                          <th></th>
                          <th>PO NUMBER</th>
                          <th>SO NUMBER</th>
                          <th>ITEM NUMBER</th>
                          <th>PROJECT NAME</th>
                          <th>CUSTOMER NAME</th>
                          <th>ITEM TYPE</th>
                          <th>QTY</th>
                          <th>RR</th>
                          <th>ETAC DATE</th>
                          <th>REMARKS</th>
                          <th>STATUS</th>
                          <th>SUPPLIER</th>
                          <th>REMAINING DAYS</th>
                        </tr>
                      </thead>
                      <tbody style="overflow: auto; width: 100%; height: 0px; ">
                        <?php
                    $sql = "SELECT 
                    mpp.ppic_id,
                    mpp.po_number,
                    mpp.so_number,
                    mpp.item_number, 
                    GROUP_CONCAT(rr.rr_number SEPARATOR ', ') AS rr_number,
                    s.prject_name, 
                    s.cust_name,
                    i.category_item,
                    i.qty,
                    mpp.bo_remarks,
                    op.etac,
                    op.supplier,
                    op.status AS po_stat
                    FROM mer_ppic mpp
                    LEFT JOIN item i ON mpp.so_number = i.so_number AND mpp.item_number = i.item_number 
                    LEFT JOIN so_number s ON mpp.so_number = s.so_number 
                    LEFT JOIN merchandising_task mt ON mpp.so_number = mt.so_number AND mpp.item_number = mt.item_number 
                    INNER JOIN mer_po op ON mpp.po_number = op.po_number
                    LEFT JOIN mer_rr rr ON mpp.po_number = rr.po_number AND mpp.so_number = rr.so_number AND mpp.item_number = rr.item_number
                    WHERE mpp.po_number = '$po_number' AND i.item_type = 'm' AND i.status = 'pending' AND Department_Id = 3 AND mpp.po_number IS NOT NULL
                    GROUP BY i.so_number, mpp.po_number, mpp.item_number";
                    $result = $con->query($sql);
                    $count = mysqli_num_rows($result);
                    if ($result->num_rows > 0) {
                      while ($row = $result->fetch_assoc()) {
                        $stat_lock = $row['po_stat'];
                    ?>
                        <tr>
                          <td></td>
                          <td><?php echo $po_number; ?></td>
                          <td><?php echo $row['so_number'] ?></td>
                          <td><?php echo $row['item_number'] ?></td>
                          <td><?php echo $row['prject_name'] ?></td>
                          <td><?php echo $row['cust_name'] ?></td>
                          <td><?php echo $row['category_item'] ?></td>
                          <td><?php echo $row['qty']?></td>
                          <td><?php echo $row['rr_number']?></td>
                          <td><?php echo $row['etac'] ?></td>
                          <td>remarks for later</td>
                       
                          <td><?php echo $row['po_stat'] ?></td>
                             <td><?php echo $row['supplier'] ?></td>
                          <td>
                            <center><?php echo getDaysRemaining($today, $due_date)  ?></center>
                          </td>
                        </tr>
                      <?php 
                    }
                  }
                   ?>
                      </tbody>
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