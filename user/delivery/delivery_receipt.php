<?php
  session_start();
  include("../../connection/connection.php");
	 if(isset($_SESSION['username'])&&$_SESSION['department']=="delivery"){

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

            <?php include("include/home.php")?>
        </div>
        <!--End-breadcrumbs-->

        <!--Action boxes-->
        <div class="container-fluid">

            <!--End-Action boxes-->

            <!--Chart-box-->
            <div class="row-fluid">
                <div class="widget-box">
                    <div class="widget-title bg_lg"><span class="icon"><i class="icon-signal"></i></span>
                        <h5>LIST OF SALES ORDER</h5>
                    </div>
                    <div class="row-fluid">
                        <div class="widget-content">
                            <div class="row-fluid">
                                <div class="span12">
                                    <table class="table table-bordered table-striped data-table">
                                        <thead>
                                            <tr>
                                                <th>SO NUMBER</th>
                                                <th>PROJECT NAME</th>
                                                <th>CUSTOMER NAME</th>
                                                <th>STATUS</th>
                                                <th>FPFT DATE</th>
                                                <th>VIEW</th>
                                            </tr>
                                        </thead>
                                        <tbody id="results">
                                            <?php
                                              $sql = "
                                                    SELECT 
                                                    f.so_number,
                                                    s.*,
                                                    (SELECT 
                                                      DATE 
                                                    FROM
                                                      fpft 
                                                    WHERE so_number = f.`so_number` 
                                                    ORDER BY DATE DESC 
                                                    LIMIT 1) AS fpft_date,
                                                    COUNT(f.`ctrl_num`) AS totali 
                                                  FROM
                                                    fpft f 
                                                    LEFT JOIN so_number s 
                                                      ON f.so_number = s.so_number 
                                                    LEFT JOIN item i 
                                                      ON f.`so_number` = i.`so_number` 
                                                      AND f.`item_number` = i.`item_number` 
                                                  WHERE s.status = 'pending' 
                                                    AND i.`status` = 'pending' 
                                                    AND f.is_dr = 'no' 
                                                  GROUP BY f.so_number 

                                              ";
                                              $result_select = mysqli_query($con,$sql);
                                              if(mysqli_num_rows($result_select)>0){
                                                while($row_select = mysqli_fetch_assoc($result_select)){
                                                  $so_number = $row_select['so_number'];
                                              ?>
                                            <tr>
                                                <td><?php echo $row_select['so_number']; ?></td>
                                                <td><?php echo $row_select['prject_name']; ?></td>
                                                <td><?php echo $row_select['cust_name']; ?></td>
                                                <td><?php echo ucfirst($row_select['status']); ?></td>
                                                <td style="background-color:#1abc9c;color:white">
                                                    <?php echo $row_select['fpft_date']; ?></td>
                                                <td>
                                                    <center>
                                                        <a href="for_dr.php?so_number=<?php echo $so_number; ?>"
                                                            class="btn btn-info ">View Item
                                                            <span id="total" class="label label-important">
                                                                <?php echo $row_select['totali'] ?>
                                                            </span>
                                                        </a>
                                                    </center>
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
                <!--End-Chart-box-->
                <hr />



            </div>
            <!---modal-->


        </div>
    </div>

    <!--End-breadcrumbs-->
    <hr />

    <!--end-main-container-part-->

    <!--Footer-part-->

    <div class="row-fluid">
        <div id="footer" class="span12"><a href="#">Fujihaya Electric </a> </div>
    </div>

    <!--end-Footer-part-->

    <script src="js/jquery.min.js"></script>
    <script src="js/jquery.ui.custom.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/jquery.uniform.js"></script>
    <script src="js/select2.min.js"></script>
    <script src="js/jquery.dataTables.min.js"></script>
    <script src="js/matrix.js"></script>
    <script src="js/matrix.tables.js"></script>
    <script>
    $(document).ready(function() {
        $('#example').DataTable({
            "order": [
                [3, "desc"]
            ]
        });
    })
    </script>

    <?php

}else{
	  header("location:../index.php");
  }
?>

</body>

</html>