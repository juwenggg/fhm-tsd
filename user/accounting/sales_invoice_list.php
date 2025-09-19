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
                        <h5>LIST OF SALES INVOICE</h5>
                    </div>
                    <div class="row-fluid">
                        <div class="widget-content">
                            <div class="row-fluid">
                                <div class="span12">
									<button class="btn btn" onclick="excel()">Excel</button>
                                    <table class="table table-bordered table-striped data-table">
                                        <thead>
                                            <tr>

                                                <th>SO NUMBER</th>
                                                <th>SO DATE</th>
                                                <th>CUSTOMER NAME</th>
                                                <th>PROJECT NAME</th>
                                                <th>ITEM NUMBER</th>
                                                <th>UNIT PRCE</th>
                                                <th>DR QTY</th>
                                                <th>DR NUMBER</th>
                                                <th>DR DATE</th>
                                                <th>SALES INVOICE NUMBER</th>
                                                <th>INVOICED BY</th>
                                                <th>EDIT</th>
                                                <th>DELETE</th>


                                            </tr>
                                        </thead>
                                        <tbody id="results">
                                            <?php	
											$sql = "
														SELECT 
															si.*,
															dr.*,
															so.*,
															i.`unit_price`
															
														FROM
															sales_invoice si 
															LEFT JOIN delivery_receipt dr 
															ON si.`dr_number` = dr.`dr_number` 
															LEFT JOIN so_number so 
															ON si.`so_number` = so.`so_number` 
															LEFT JOIN item i 
															ON dr.`so_number` = i.`so_number` AND dr.`item_number` = i.`item_number`  
														GROUP BY dr.`dr_number` 
												";
						$result_select = mysqli_query($con,$sql);
						if(mysqli_num_rows($result_select)>0){
							while($row_select = mysqli_fetch_assoc($result_select)){
						?>
                                            <tr id="tr_si<?php echo $row_select['si_id']; ?>">
                                                <td><?php echo $row_select['so_number']; ?></td>
                                                <td><?php echo $row_select['so_date']; ?></td>
                                                <td><?php echo $row_select['cust_name']; ?></td>
                                                <td><?php echo $row_select['prject_name']; ?></td>
                                                <td><?php echo $row_select['item_number']; ?></td>
                                                <td><?php echo $row_select['unit_price']; ?></td>
                                                <td><?php echo $row_select['dr_qty']; ?></td>
                                                <td><?php echo $row_select['dr_number']; ?></td>
                                                <td><?php echo $row_select['dr_date']; ?></td>
                                                <td><?php echo $row_select['si_number']; ?></td>
                                                <td><?php echo $row_select['accountant']; ?></td>
                                                <td>
                                                    <button class="btn btn-mini btn-primary"
                                                        onclick="ediSalesInvoice('<?php echo $row_select['si_number']; ?>','<?php echo $row_select['si_id']; ?>')"><span
                                                            class="icon icon-pencil"></span></button>

                                                </td>
                                                <td>
                                                    <button class="btn btn-mini btn-danger"
                                                        onclick="deleteSalesInvoice('<?php echo $row_select['si_id']; ?>')"><span
                                                            class="icon icon-trash"></span></button>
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
                    <div id="myModal" class="modal hide">
                        <div class="modal-header">
                            <button data-dismiss="modal" class="close" type="button">×</button>
                            <h3>Update Sales Invoice</h3>
                        </div>
                        <div class="modal-body">
                            <form action="#" method="get" class="form-horizontal">
                                <div class="control-group">
                                    <label class="control-label">Sales Invoice</label>
                                    <div class="controls">
                                        <input type="text" class="span11" id="mdl_sinum" />
                                        <input type="hidden" class="span11" id="mdl_salesid" />
                                    </div>
                                </div>

                                <div class="form-actions">
                                    <button type="button" class="btn btn-success span12" id='btn_save'>Save</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <!--End-Chart-box-->
                <hr />



            </div>
            <!---modal-->


        </div>
    </div>

   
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
    function ediSalesInvoice(si_number, si_id) {
        $('#mdl_sinum').val(si_number);
        $('#mdl_salesid').val(si_id);
        $('#myModal').modal();
    }

    function deleteSalesInvoice(si_id) {
        var conf = confirm("Are you sure you want to delete this?");
        if (conf) {
            $.ajax({
                type: 'post',
                url: 'process/deleteInvoiceNumber.php',
                data: {
                    si_id: si_id
                },
                success: function(data) {
                    if (data == 1) {
                        alert("Successfully Deleted!");
                        $('#tr_si' + si_id).hide('slow');
                    }
                }
            })

        }
    }
	function excel(){
		window.open("export.php");
	}
    $(document).ready(function() {


       


        $('#btn_save').click(function() {

            var mdl_sinum = $('#mdl_sinum').val();
            var mdl_salesid = $('#mdl_salesid').val();
            $('btn_save').attr('disabled', 'disabled');
            if (mdl_sinum == '' || mdl_sinum == 0) {
                alert('Please complete the form!');
                $('btn_save').removeAttr('disabled');
            } else {
                var conf = confirm("Are you sure you want to update this?")
                if (conf) {
                    //$('#td_si'+mdl_salesid).html(mdl_sinum)
                    $.ajax({
                        type: 'post',
                        url: 'process/updateInvoiceNumber.php',
                        data: {
                            mdl_sinum: mdl_sinum,
                            mdl_salesid: mdl_salesid
                        },
                        success: function(data) {
                            if (data == 1) {
                                alert("Successfully Updated!");
                                $('#td_si' + mdl_salesid).html(mdl_sinum);
                                $('#myModal').modal('toggle');
                            }
                        },
                        beforeSend: function() {
                            $('btn_save').attr('disabled', 'disabled');
                        }
                    })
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