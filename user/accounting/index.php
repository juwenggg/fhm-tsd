<?php
  session_start();
  include("../../connection/connection.php");
	 if(isset($_SESSION['username'])&&$_SESSION['department']=="accounting"){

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
                        <h5>LIST OF DELIVERY RECEIPT FOR APPROVAL:</h5>
                    </div>
                    <div class="row-fluid">
                        <div class="widget-content">
                            <div class="row-fluid">
                                <div class="span12 table-responsive">
                                    <table class="table table-bordered table-striped data-table">
                                        <thead>
                                            <tr>
                                                <th></th>
                                                <th style="background-color:#C5EFF7">DR NUMBER</th>
                                                <th style="background-color:#C5EFF7">DR DATE</th>
                                                <th style="background-color:#C5EFF7">DR QTY</th>
                                                <th>SO NUMBER</th>
                                                <th>ITEM NUMBER</th>
                                                <th>CUSTOMER NAME</th>
                                                <th>PROJECT NAME</th>
                                            </tr>
                                        </thead>
                                        <tbody id="results">
                                               <?php
                                               	$sql = "
                                                   SELECT 
                                                       d.*,s.* 
                                                   FROM 
                                                       delivery_receipt d 
                                                   LEFT JOIN 
                                                       so_number s 
                                                   ON 
                                                       d.so_number = s.so_number AND d.is_approved = 'no' 
                                                   LEFT JOIN 
                                                       item i
                                                   ON
                                                       d.`so_number` = i.`so_number` AND d.`item_number` = i.`item_number`
                                                   WHERE 
                                                       d.is_approved = 'no' AND s.`status` = 'pending' AND i.`status` = 'pending'
                                               ";
                                               $result_select = mysqli_query($con,$sql);
                                               if(mysqli_num_rows($result_select)>0){
                                                   while($row_select = mysqli_fetch_assoc($result_select)){
                                                       $so_number = $row_select['so_number'];
                                               ?>
                                               <tr id="drlist<?php echo $row_select['delivery_id']  ?>">
                                                       <td><input type="checkbox" name="chk" id="chk" value="<?php echo $row_select['delivery_id']  ?>"></td>
                                                       <td style="background-color:#C5EFF7"><?php echo $row_select['dr_number']; ?></td>
                                                       <td style="background-color:#C5EFF7"><?php echo $row_select['dr_date']; ?></td>
                                                       <td style="background-color:#C5EFF7"><?php echo $row_select['dr_qty']; ?></td>
                                                       <td><?php echo $row_select['so_number']; ?></td>
                                                       <td><?php echo $row_select['item_number']; ?></td>
                                                       <td><?php echo $row_select['cust_name']; ?></td>
                                                       <td><?php echo $row_select['prject_name']; ?></td>
                                                  </tr>
                                          <?php
                                                      }
                                               }
                                            ?> 
                                        </tbody>
                                    </table>
                                    <input type="button" name="selectall" id="selectall" value="Select All" class="btn">
                                    <input type="button" name="desselectall" id="desselectall" value="Desselect All"
                                        class="btn">
                                    <input type="button" name="approve" id="approve" value="Approved"
                                        class="btn btn-primary">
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
        var table =  $('table').dataTable();
        //$('#results').load('process/load_dr.php');

		$('#selectall').click(function() {
            table.$('input:checkbox').attr('checked', 'checked');
        })
        $('#desselectall').click(function() {
            table.$('input:checkbox').removeAttr('checked', 'checked');
        })
        $('#approve').click(function() {
            $('#approve').attr('disabled', 'disabled');
            if (!table.$('input:checkbox').is(':checked')) {
                alert("Select Delivery Receipt!")
                $('#approve').removeAttr('disabled');
            } else {
                var conf = confirm("Are you sure you want to approve the selected items?")
                if (conf) {
                    var myCheckboxes = new Array();
                    table.$("input:checked").each(function() {
                        myCheckboxes.push(($(this).val()));
                    });
                    $.ajax({
                        type: "POST",
                        url: "process/approvedDr.php",
                        data: {
                            myCheckboxes: myCheckboxes
                        },
                        success: function(data) {
                            if (data) {
                                alert("Successfully Submitted!");
                                location.reload(true);
                            }
                        },
                        beforeSend: function() {
                            $('#approve').attr('disabled', 'disabled');
                        }
                    })
                } else {
                    $('#approve').removeAttr('disabled');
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