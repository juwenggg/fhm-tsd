<?php
  session_start();
  include("../connection/connection.php");
  if(isset($_SESSION['username'])){
	   include("include/cookie.php");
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
    <link rel="stylesheet" href="css/datepicker.css" />
    <link href="font-awesome/css/font-awesome.css" rel="stylesheet" />

</head>
</head>

<body>



    <!--Header-part-->
    <div id="header">
        <h1><a href="index.php">Dashboard</a></h1>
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
        <div id="content-header">
            <?php include("include/home.php")?>
        </div>
        <!--breadcrumbs-->
        <div class="container-fluid">
            <div class="row-fluid">
                <div class="span7">
                    <div class="widget-box">
                        <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                            <h5>Select Sales Order</h5>
                        </div>
                        <div class="widget-content">
                            <form action="" method="post" class="form-horizontal">
                                <div class="control-group">
                                    <label class="control-label">SELECT SO NUMBER :</label>
                                    <div class="controls">
                                        <select name="so_number" id="so_number" class="span12">
                                            <option value="">----------------------------------</option>
                                            <?php
                                            $sql_getSo = "
                                                        SELECT 
                                                            i.`so_number` 
                                                        FROM
                                                            so_number i 
                                                        where i.`status` = 'pending' 
                                                        
                                                            ";
                                            $result = mysqli_query($con,$sql_getSo);
                                            if(mysqli_num_rows($result)>0){
                                                while($row = mysqli_fetch_assoc($result)){ ?>
                                            <option value="<?php echo $row['so_number']; ?>">
                                                <?php echo $row['so_number']; ?></option>
                                            <?php
                                                    }
                                                }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="control-group">
                                    <label class="control-label">PROJECT NAME</label>
                                    <div class="controls">
                                        <span class="add-on bg_lg"></span><input type="text" id="project_name"
                                            name="project_name" class="span12" readonly />
                                    </div>
                                </div>
                                <div class="control-group">
                                    <label class="control-label">CUSTOMER NAME</label>
                                    <div class="controls">
                                        <span class="add-on bg_lg"></span><input type="text" id="cust_name"
                                            name="cust_name" class="span12" readonly />
                                    </div>
                                </div>
                                <input type="button" name="btn" id="btn" value="SELECT ALL">
                                <input type="button" name="btn_des" id="btn_des" value="DESELECT ALL">
                            </form>


                        </div>
                    </div>
                </div>
                <div class="span5">
                    <div class="widget-box">
                        <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                            <h5>HOLD ITEM</h5>
                        </div>
                        <div class="widget-content">
                            <form id="hold_form" action="" method="post" class="form-horizontal">
                                <div class="control-group">
                                    <label class="control-label">Remarks</label>
                                    <div class="controls">
                                        <textarea id="remarks" name="remarks" class="span12"></textarea>
                                    </div>
                                    <button type="button" class="btn btn-info pull-right" name="btn_submit"
                                    id="btn_submit">Submit</button>
                                </div>
                               

                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row-fluid">
                <div class="span7">
                    <div class="widget-box">
                        <div class="widget-title"> <span class="icon"> <i class="icon-th"></i> </span>
                            <h5>LIST OF ITEMS</h5>
                        </div>
                        <div class="widget-content nopadding table-responsive">

                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th></th>
                                        <th>SO NUMBER</th>
                                        <th>ITEM NUMBER</th>
                                        <th>QUANTITY</th>
                                        <th>SECTION</th>
                                        <th>LCF</th>
										<th>LEAD TIME</th>
                                        <th>PANEL DESCRIPTION</th>
                                        <th>IUM</th>
                                        <th>PRODUCT LINE</th>
                                    </tr>
                                </thead>
                                <tbody class="itemtbody">
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="span5">
                    <div class="widget-box">
                        <div class="widget-title"> <span class="icon"> <i class="icon-th"></i> </span>
                            <h5>LIST OF HOLD ITEMS</h5>
                        </div>
                        <div class="widget-content nopadding table-responsive">
                            <div style="margin:20px;">
                                <button type="button" class="btn " name="btn_hlist" id="btn_hlist">UNHOLD</button>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped data-table htable">
                                    <thead>
                                        <tr>
                                            <th></th>
                                            <th>SO NUMBER</th>
                                            <th>ITEM #</th>
                                            <th>QTY</th>
                                            <th>SECTION</th>
                                            <th>LCF</th>
											<th>LEAD TIME</th>
                                            <th>PANEL DESCRIPTION</th>
                                            <th>PRODUCT LINE</th>
                                            <th>Remarks</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php 
                                            $sql_item = "
                                                SELECT 
                                                    s.*,
                                                    i.* 
                                                FROM
                                                    item i 
                                                    LEFT JOIN so_number s 
                                                    on i.`so_number` = s.`so_number` 
                                                where i.`status` = 'hold' 
                                                ";


                                            $result_item = mysqli_query($con,$sql_item);
                                            if(mysqli_num_rows($result_item)>0){
                                                while($row = mysqli_fetch_assoc($result_item)){ ?>

                                        <tr>
                                            <td><input type="checkbox" name="hitem" id="hitem" class="chitem"
                                                    value="<?php echo $row['item_id'] ?>"></td>
                                            <td><?php echo $row['so_number']  ?></td>
                                            <td><?php echo $row['item_number']  ?></td>
                                            <td><?php echo $row['qty']  ?></td>
                                            <td><?php echo $row['section']  ?></td>
                                            <td><?php echo $row['lcf']  ?></td>
											<td><?php
												$item_num=$row['item_number'];
												$sonum=$row['so_number'];
												$qry="Select lead_time from item_lead_time where so_number='$sonum' and item_number='$item_num'";
												$res = mysqli_query($con,$qry);
												if(mysqli_num_rows($res)>0){
													while($row1 = mysqli_fetch_assoc($res)){
														if($row1['lead_time']==1){
															echo $row1['lead_time'].' WEEK';
														}else{
															echo $row1['lead_time'].' WEEKS';
														}
													}
												}
												?></td>
                                            <td><?php echo $row['panel_desc']  ?></td>
                                            <td><?php echo strtoupper($row['prod_line']);  ?></td>
                                            <td><button class="btn"
                                                    onclick="viewRemarks('<?php echo $row['item_id'] ?>')"><span
                                                        class="icon icon-eye-open"></span></button></td>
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

            <div class="row-fluid">
                <div class="span12">

                </div>
            </div>

            <!---modal-->



        </div>
    </div>
    <div class="modal fade" id="myModal" role="dialog">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h5 class="modal-title">Remarks for</h5>
                </div>
                <div class="modal-body">
                    <div class="chat-messages" id="chat-messages">
                        <div id="chat-messages-inner">

                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    <!--End-breadcrumbs-->

    <!--end-main-container-part-->

    <!--Footer-part-->

    <div class="row-fluid">
        <div id="footer" class="span12"><a href="#">Fujihaya Electric </a> </div>
    </div>

    <script src="js/jquery.min.js"></script>
    <script src="js/jquery.ui.custom.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/jquery.uniform.js"></script>
    <script src="js/select2.min.js"></script>
    <script src="js/jquery.dataTables.min.js"></script>
    <script src="js/matrix.js"></script>
    <script src="js/matrix.tables.js"></script>
    <script src="js/bootstrap-datepicker.js"></script>
    <script>
    function viewRemarks(i) {
        $.ajax({
            url: "process/hold_remarks.php",
            data: {
                'item_number': i
            },
            type: 'POST',
            success: function(data) {
                $('#chat-messages-inner').html(data)
                $('#myModal').modal();
            },
            beforeSend: function() {
                $('#chat-messages-inner').html("Loading.....")
            }
        });


    }
    $(document).ready(function() {

        // $('select').select2();
        $table = $('.htable').DataTable();
        $('#btn_hlist').click(function() {
            var myCheckboxes = new Array();
            if (!$table.$('.chitem').is(':checked')) {
                alert("Please select item number!");
            } else {
                $table.$(".chitem:checked").each(function() {
                    myCheckboxes.push(($(this).val()));
                });


                if (myCheckboxes.length <= 0) {
                    alert("Please select item number!");
                } else {
                    $.ajax({
                        url: "process/uhold_item.php",
                        data: {
                            myCheckboxes: myCheckboxes
                        },
                        type: 'POST',
                        success: function(data) {

                            switch (data * 1) {
                                case 1:
                                    alert("Successfully Submitted!");
                                    location.reload(true);
                                    break;
                                default:
                                    alert(data);
                                    break;
                            }


                            $('#btn_hlist').removeAttr('disabled');
                            $('#btn_hlist').val("UNHOLD")
                        },
                        beforeSend: function() {
                            $('#btn_hlist').attr('disabled', 'disabled');
                            $('#btn_hlist').val("Loading.....")
                        }
                    });
                }


            }
        })


        $('#btn_submit').click(function() {
            var myCheckboxes = new Array();
            if ($('#remarks').val() == '') {
                alert("Please add remarks!");
            } else if (!$('input:checkbox').is(':checked')) {
                alert("Please select item number!");
            } else {
                $("input:checked").each(function() {
                    myCheckboxes.push(($(this).val()));
                });

                if (myCheckboxes.length <= 0) {
                    alert("Please select item number!");
                } else {
                    $.ajax({
                        url: "process/hold_item.php",
                        data: {
                            myCheckboxes: myCheckboxes,
                            'remarks': $('#remarks').val()
                        },
                        type: 'POST',
                        success: function(data) {

                            switch (data * 1) {
                                case 1:
                                    alert("Successfully Submitted!");
                                    location.reload(true);
                                    break;
                                default:
                                    alert(data);
                                    break;
                            }
                           
                            $('#btn_submit').removeAttr('disabled');
                            $('#btn_submit').val("Submit")
                        },
                        beforeSend: function() {
                            $('#btn_submit').attr('disabled', 'disabled');
                            $('#btn_submit').val("Loading.....")
                        }
                    });
                }
            }
        })


        $('#btn').click(function() {
            $('input:checkbox').attr('checked', 'checked');
        })
        $('#btn_des').click(function() {
            $('input:checkbox').removeAttr('checked', 'checked');
        })
        $("#so_number").change(function() {
            sonum = $("#so_number").val();
            $('#btn_submit').removeAttr('disabled', 'disabled');
            $('#results').html("");
            $.ajax({
                type: "POST",
                url: "process/selectProject.php",
                data: {
                    sonum: sonum
                },
                dataType: "json",
                success: function(data) {
                    $('#project_name').val(data.project);
                    $('#cust_name').val(data.customer);
                }
            })

        })
        $('#so_number').click(function() {
            sonum = $("#so_number").val();
            $.ajax({
                type: "POST",
                url: "process/soitem.php",
                data: {
                    sonum: sonum
                },
                success: function(data) {
                    $('.itemtbody').html("");
                    $('.itemtbody').append(data);
                }

            })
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