<?php
  session_start();
  include("../connection/connection.php");
  if(isset($_SESSION['username'])&&$_SESSION['department']=="admin"){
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
    <link href="font-awesome/css/font-awesome.css" rel="stylesheet" />
</head>

<body>

    <!--Header-part-->
    <div id="header">
        <h1><a href="index.php">Dashbaord</a></h1>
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
        <div class="container-fluid">
            <div class="row-fluid">
                <div class="span12">
                    <div class="widget-box">
                        <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                            <h5>Sales Order</h5>
                        </div>
                        <div class="widget-content">
                            <form action="" method="post" class="form-horizontal">
                                <div class="control-group">
                                    <label class="control-label">SELECT SO NUMBER :</label>
                                    <div class="controls">
                                        <select name="so_number" id="so_number" class="span3">
                                            <option value="">----------------------------------</option>
                                            <?php
						$sql_getSo = "Select * from so_number where status = 'pending'";
						$result = mysqli_query($con,$sql_getSo);
						if(mysqli_num_rows($result)>0){
							while($row = mysqli_fetch_assoc($result)){
					?>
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
                                            name="project_name" readonly />
                                    </div>
                                </div>
                                <div class="control-group">
                                    <label class="control-label">CUSTOMER NAME</label>
                                    <div class="controls">
                                        <span class="add-on bg_lg"></span><input type="text" id="cust_name"
                                            name="cust_name" readonly />
                                    </div>
                                </div>

                                <div class="form-actions">
                                    <button type="button" id="btn_submit" name="btn_submit" class="btn btn-success"
                                        disabled>SUBMIT</button>
                                </div>
                                <p id="errorlogs"></p>
                            </form>
                        </div>
                    </div>
                </div>

            </div>
            <div class="row-fluid">
                <div class="widget-box">
                    <div class="widget-title">
                        <ul class="nav nav-tabs">
                            <li class="active"><a data-toggle="tab" href="#tab1">CREATE ADDENDUM</a></li>
                            <li><a data-toggle="tab" href="#tab2" id='update_tab'>UPDATE ITEM</a></li>
                        </ul>
                    </div>
                    <div class="widget-content tab-content">
                        <div id="tab1" class="tab-pane active">
                            <form method="post" class="form-horizontal">
                                <div class="control-group">
                                    <label class="control-label">SO NUMBER</label>
                                    <div class="controls">
                                        <span class="add-on bg_lg"></span><input type="text" id="so_addendum"
                                            name="so_addendum" />
                                    </div>
                                </div>
                                <div class="control-group">
                                    <label class="control-label">CUSTOMER NAME</label>
                                    <div class="controls">
                                        <span class="add-on bg_lg"></span><input type="text" id="cust_addendum"
                                            name="cust_addendum" readonly />
                                    </div>
                                </div>
                                <div class="control-group">
                                    <label class="control-label">PROJECT NAME</label>
                                    <div class="controls">
                                        <span class="add-on bg_lg"></span><input type="text" id="proj_addendum"
                                            name="proj_addendum" readonly />
                                    </div>
                                </div>
                                <div class="control-group">
                                    <label class="control-label">REMARKS</label>
                                    <div class="controls">
                                        <textarea class="span6" id="addendum_remarks"></textarea>
                                    </div>
                                </div>

                                <button type="button" id="btn_create" name="btn_create" class="btn btn-primary"
                                    disabled>CREATE</button>
                            </form>
                        </div>
                        <div id="tab2" class="tab-pane">

                        </div>

                    </div>
                </div>

            </div>
            <div id="myModal" class="modal hide modal-lg">
                <div class="modal-header">
                    <button data-dismiss="modal" class="close" type="button">×</button>
                    <h3>UPDATE ITEM</h3>
                </div>
                <div class="modal-body">
                    <form id="update_form" method="post" class="form-horizontal">
                        <div class="control-group">
                            <label class="control-label">SO NUMBER : </label>
                            <div class="controls">
                                <input type="text" class="span3" id="mdl_sonum" readonly />
                                <input type="hidden" class="span3" id="mdl_itemid" readonly />
                            </div>
                        </div>
                        <div class="control-group">
                            <label class="control-label">ITEM NUMBER :</label>
                            <div class="controls">
                                <input type="text" class="span3" id="mdl_itemnum" readonly />
                            </div>
                        </div>
                        <div class="control-group">
                            <label class="control-label">QUANTITY</label>
                            <div class="controls">
                                <input type="number" class="span3" id="mdl_qty" />
                            </div>
                        </div>
                        <div class="control-group">
                            <label class="control-label">UNIT PRICE</label>
                            <div class="controls">
                                <input type="text" class="span3" id="mdl_unitprice" />
                            </div>
                        </div>
                        <div class="control-group">
                            <label class="control-label">PANEL DESCRIPTION:</label>
                            <div class="controls">
                                <input type="text" class="span3" id="mdl_paneldesc" />
                            </div>

                            <div class="form-actions">
                                <button type="button" class="btn btn-success span5" id="mdl_update">UPDATE</button>
                            </div>
                    </form>

                </div>
            </div>

        </div>
    </div>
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
    function updateItem(item_id) {
       
        $.ajax({
            type: "POST",
            url: "process/item_details.php",
            data: {
                item_id: item_id
            },
            dataType: "json",
            success: function(data) {
                $('#mdl_sonum').val(data.so_number);
				$('#mdl_itemid').val(item_id);
				$('#mdl_itemnum').val(data.item_number);
				$('#mdl_qty').val(data.qty);
				$('#mdl_unitprice').val(data.unit_price);
				$('#mdl_paneldesc').val(data.panel_desc);
				$('#myModal').modal();

            }
        })
     
    }
    $(document).ready(function() {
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
        $('#btn_submit').click(function() {
            sonum = $("#so_number").val();
            var project_name = $('#project_name').val();
            var cust_name = $('#cust_name').val();
            $('#btn_create').removeAttr('disabled', 'disabled');

            $("#so_addendum").val(sonum);
            $("#so_num1").val(sonum);
            $("#cust_addendum").val(cust_name);
            $("#proj_addendum").val(project_name);


        })
        $('#btn_create').click(function() {

            var sonum = $("#so_number").val();
            var so_addendum = $("#so_addendum").val();
            var addendum_remarks = $('#addendum_remarks').val();
            $('#btn_create').attr('disabled', 'disabled');
            if (sonum == '' || so_addendum == '' || addendum_remarks == '') {
                alert("Please complete the form!");
                $('#btn_create').removeAttr('disabled');
            } else if (sonum == so_addendum) {
                alert("Invalid Entry!");
                $('#btn_create').removeAttr('disabled');
            } else {
                var conf = confirm("Are you sure want to addendum this Sales Order?");
                if (conf) {
                    $.ajax({
                        type: "POST",
                        url: "process/createAddendum.php",
                        data: {
                            sonum: sonum,
                            so_addendum: so_addendum,
                            addendum_remarks: addendum_remarks
                        },
                        success: function(data) {
                            if (data == 1) {
                                alert("Successfully Created!");
                                $('#btn_create').removeAttr('disabled');
                            } else {
                                alert(data);
                            }

                        },
                        beforeSend: function() {
                            $('#btn_create').attr('disabled', 'disabled');
                        }
                    })
                }
            }
        })
        $('#update_tab').click(function() {
            var so_addendum = $('#so_addendum').val();
            if (so_addendum != '') {
                $.ajax({
                    type: "POST",
                    url: "process/itemaddendum_list.php",
                    data: {
                        so_addendum: so_addendum
                    },
                    success: function(data) {
                        $('#tab2').html(data);
                        //$('#project_name').val(data.project);
                        //$('#cust_name').val(data.customer);
                    }
                })
            }
        })
        $('#mdl_update').click(function() {
            $('#mdl_update').attr('disabled', 'disabled');
            var isinput = false;
            var mdl_sonum = $('#mdl_sonum').val();
            var mdl_itemid = $('#mdl_itemid').val();
            var mdl_itemnum = $('#mdl_itemnum').val();
            var mdl_qty = $('#mdl_qty').val();
            var mdl_unitprice = $('#mdl_unitprice').val();
            var mdl_paneldesc = $('#mdl_paneldesc').val();
            $('#update_form input').each(function() {
                if ($(this).val() == '') {
                    isinput = true;
                }
            })
            if (isinput) {
                alert("Please complete the form!");
                $('#mdl_update').removeAttr('disabled');
            } else if (mdl_qty <= 0) {
                alert("Invalid Input!");
                $('#mdl_update').removeAttr('disabled');
            } else {
                var conf = confirm("Are you sure you want to update this item?");
                if (conf) {
                    $.ajax({
                        type: "POST",
                        url: "process/update_itemaddendum.php",
                        data: {
                            mdl_sonum: mdl_sonum,
                            mdl_itemid: mdl_itemid,
                            mdl_qty: mdl_qty,
                            mdl_unitprice: mdl_unitprice,
                            mdl_paneldesc: mdl_paneldesc
                        },
                        success: function(data) {
                            if (data == 1) {
                                alert("Successfully Updated!");
                                $('#myModal').modal('toggle');
                                $('#mdl_update').removeAttr('disabled');
                                $('#tr_update' + mdl_itemid).children().eq(2).html(mdl_qty)
                                $('#tr_update' + mdl_itemid).children().eq(3).html(
                                    mdl_unitprice)
                                $('#tr_update' + mdl_itemid).children().eq(7).html(
                                    mdl_paneldesc)
                            }
                        },
                        beforeSend: function() {
                            $('#mdl_update').attr('disabled', 'disabled');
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