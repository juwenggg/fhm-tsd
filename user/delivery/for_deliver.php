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
                <div id="myModal" class="modal hide">

                    <div class="modal-body">
                        <center>
                            <img src="img/ajax-loader-gears.gif">
                            <p>Please do not close the browser while loading or else some data will be corrupted!...</p>
                        </center>
                    </div>
                </div>


                <div class="widget-box">
                    <div class="widget-title bg_lg"><span class="icon"><i class="icon-signal"></i></span>
                        <h5>FOR DELIVER</h5>
                    </div>
                    <div class="row-fluid">
                        <div class="widget-content">
                            <div class="row-fluid">
                                <div class="span12">
                                    <table class="table table-bordered table-striped data-table">
                                        <thead>
                                            <tr>
                                                <th></th>
                                                <th>DR NUMBER</th>
                                                <th>DR DATE</th>
                                                <th>DR QTY</th>
                                                <th>SO NUMBER</th>
                                                <th>CUSTOMER NAME</th>
                                                <th>PROJECT NAME</th>
                                                <th>ITEM NUMBER</th>
                                                <th>ACCOUNTING STATUS</th>
                                                <th>DATE APPROVED</th>
                                                <th>APPROVED BY</th>
                                            </tr>
                                        </thead>
                                        <tbody id="results">
                                            <?php
												$sql = "
                                                        SELECT 
                                                            dr.*,
                                                            s.* 
                                                        FROM
                                                             delivery_receipt dr 
                                                        LEFT JOIN so_number AS s 
                                                            ON dr.so_number = s.so_number 
                                                        LEFT JOIN item i 
                                                            ON dr.`so_number` = i.`so_number` 
                                                            AND dr.`item_number` = i.`item_number` 
                                                        WHERE 
                                                            dr.is_approved = 'yes' 
                                                            AND dr.`is_delivered` = 'no' 
                                                            AND s.`status` = 'pending' 
                                                            AND i.`status` = 'pending' 

												";
												$result_select = mysqli_query($con,$sql);
												if(mysqli_num_rows($result_select)>0){
													while($row_select = mysqli_fetch_assoc($result_select)){
														$dr = $row_select['dr_number'];
												?>
                                            <tr>
                                                <td><input type="checkbox" name="chk" id="chk"
                                                        value="<?php echo $row_select['delivery_id']; ?>"></td>
                                                <td><?php echo $row_select['dr_number']; ?></td>
                                                <td><?php echo $row_select['dr_date']; ?></td>
                                                <td><?php echo $row_select['dr_qty']; ?></td>
                                                 <td style="background-color:#3498db;color:white">
                                                    <?php echo $row_select['so_number']; ?></td>
                                                <td style="background-color:#3498db;color:white">
                                                    <?php echo $row_select['cust_name']; ?></td>
                                                <td style="background-color:#3498db;color:white">
                                                    <?php echo $row_select['prject_name']; ?></td>
                                                <td style="background-color:#3498db;color:white">
                                                    <?php echo $row_select['item_number']; ?></td>
                                                <td><?php echo ($row_select['is_approved']=='yes')?'Approved':'For Approval'; ?>
                                                </td>
                                                <td><?php echo $row_select['date_approved']; ?></td>
                                                <td><?php echo ucfirst($row_select['approved_by']); ?></td>

                                            </tr>
                                            <?php
													}
												}
											?>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="control-group">
                                    <label class="control-label">Delivery Date</label>
                                    <div class="controls">
                                        <input type="date" class="span3" id="delivery_date" />
                                    </div>
                                </div>

                                <input type="button" name="desselectall" id="desselectall" value="Desselect All"
                                    class="btn">
                                <input type="button" name="deliver" id="deliver" value="DELIVERED"
                                    class="btn btn-primary">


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
        //$('#loading').fadeOut('fast');
        //$('#results').load('process/load_deliver.php');
        var table = $('table').dataTable();
        $('#selectall').click(function() {
            $('input:checkbox').attr('checked', 'checked');
        })
        $('#desselectall').click(function() {
            $('input:checkbox').removeAttr('checked', 'checked');
        })
        $('#deliver').click(function() {
            $('#deliver').attr('disabled', 'disabled');
            var delivery_date = $('#delivery_date').val();
            if (!table.$('input:checkbox').is(':checked')) {
                alert("Select Item!")
                $('#deliver').removeAttr('disabled');
            } else if (delivery_date == '') {
                alert("Please complete the form!");
                $('#deliver').removeAttr('disabled');
            } else {
                var conf = confirm("Are you sure on this ?");
                if (conf) {
                    
                    var qa = new Array();
                    table.$("input:checked").each(function() {
                        qa.push({
                            fpftid_chk: $(this).val(),
                            fpft_qty: $(this).closest('tr').children().eq(3).html(),
                            fpft_drnmber: $(this).closest('tr').children().eq(1).html(),
                            fpft_sonumber: $(this).closest('tr').children().eq(4)
                                .html(),
                            fpft_itemnumber: $(this).closest('tr').children().eq(7)
                                .html()
                        })
                    });
                    if (qa.length > 40) {
                        alert("40 items per transaction only!");
                        $('#deliver').removeAttr('disabled');
                    } else {
                        $.ajax({
                            type: "POST",
                            url: "process/deliverItems.php",
                            data: {
                                delivery_date: delivery_date,
                                qa
                            },
                            success: function(data) {
                                alert("Successfully Submitted!");
                                location.reload(true);
                            },
                            beforeSend: function() {
                                $('#myModal').modal();
                                $('#deliver').val("Loading...");
                                $('#deliver').attr('disabled', 'disabled');
                                $('#loading').fadeIn();
                            }
                        })
                    }
                }

            }
        })

    })
    </script>
    <?php

}else{
	  header("location:../index.php");
  }
?>

</body>

</html>