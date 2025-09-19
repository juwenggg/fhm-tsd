<?php
  session_start();
  include("../../connection/connection.php");
	 if(isset($_SESSION['username']) && ($_SESSION['department'] == "mfg" || $_SESSION['department'] == "spro" || $_SESSION['department'] == "gpro")){
		 include('include/functions.php')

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
            <?php
		include("include/quick_action.php");
		?>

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
                                    <table class="table table-bordered table-striped data-table" id="myTable">
                                        <thead>
                                            <tr>
                                                <th>SO NUMBER</th>
                                                <th>PROJECT NAME</th>
                                                <th>CUSTOMER NAME</th>
                                                <th>PERCENT COMPLETION</th>
                                                <th>VIEW</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
						$sql = "SELECT s.* FROM so_number s LEFT JOIN receiving r ON r.`so_number` = s.`so_number` WHERE s.status = 'pending' AND r.`receive_date`!='' GROUP BY r.`so_number`";
						$query = mysqli_query($con,$sql);
						while($row = mysqli_fetch_assoc($query)){
						?>
                                            <tr>
                                                <td><?php echo $row['so_number'] ?></td>
                                                <td><?php echo $row['prject_name'] ?></td>
                                                <td><?php echo $row['cust_name'] ?></td>
                                                <td>
                                                    <?php
										$ave =  countItemComplete($con,$row['so_number'])/countAllItem($con,$row['so_number']);
										$percent =  number_format($ave*100,0);
										echo $percent
									?>
                                                    %
                                                    <span class="pull-right strong">100%</span>
                                                    <div class="progress progress-striped active">
                                                        <div style="width: <?php echo $percent; ?>%;" class="bar"></div>
                                                    </div>

                                                </td>
                                                <td><a href="fabrication.php?so_number=<?php echo $row['so_number'] ?>"
                                                        class="btn btn-info ">View Item&nbsp;<span id="total"
                                                            class="label label-important"><?php echo countPendingItem($con,$row['so_number']) ?></span></a>
                                                </td>
                                            </tr>
                                            <?php    	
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
    <script src="js/notification.js"></script>
    <script src="js/main_viewing.js"></script>
    <script>
    $(document).ready(function() {

        function sonum() {
            $('td:first-child').each(function() {
                alert($(this).text());
            });
        }
    })
    </script>


    <?php

}else{
	  header("location:../index.php");
  }
?>

</body>

</html>