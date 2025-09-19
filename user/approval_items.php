<?php
  session_start();
  include("../connection/connection.php");
  if(isset($_SESSION['username'])&&$_SESSION['department']=="tsd"){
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
        <div id="content-header">
            <?php include("include/home.php")?>
        </div>
        <div class="container-fluid">
            <div class="row-fluid">
                <div class="span6">
                    <div class="widget-box">
                        <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                            <h5>List Of Sales Order</h5>

                        </div>
                        <div class="widget-content">
                            <form action="" method="post" class="form-horizontal">
                                <div class="control-group">
                                    <label class="control-label">SELECT SO NUMBER :</label>
                                    <div class="controls">
                                        <select name="so_number" id="so_number" class="span3">
                                            <option value="">----------------------------------</option>

                                            <?php
						$sql_getSo = "SELECT 
                                            i.*
                                        FROM
                                            item i 
                                        WHERE i.is_approve = 'no' 
                                            AND i.status = 'pending' 
                                            AND item_type IS NULL
                                        GROUP BY i.so_number ";
						$result = mysqli_query($con,$sql_getSo);
						if(mysqli_num_rows($result)>0){
							while($row = mysqli_fetch_assoc($result)){
								$_SESSION['so_num']=$row['so_number'];
					?>
                                            <option value="<?php echo $_SESSION['so_num']; ?>">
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


                                <p id="errorlogs"></p>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="span6">
                    <div class="widget-box">
                        <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                            <h5>Action</h5>

                        </div>
                        <div class="widget-content">
                            <input type="button" name="btn" id="btn" value="SELECT ALL">
                            <input type="button" name="btn_des" id="btn_des" value="DESELECT ALL">
                            <input type="date" name="date" id="date" placeholder="yyyy-mm-dd">
                            <input type="button" name="btn_sub" id="btn_sub" class="btn btn-primary" value="SUBMIT">

                        </div>
                    </div>
                </div>
            </div>
            <div class="row-fluid">
                <div class="span12">
                    <div class="widget-box">
                        <div class="widget-title"> <span class="icon"> <i class="icon-th"></i> </span>
                            <h5>LIST OF ITEMS</h5>
                        </div>
                        <div class="widget-content nopadding">
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th></th>
                                        <th>ITEM NUMBER</th>
                                        <th>QUANTITY</th>
                                        <th>SECTION</th>
                                        <th>LCF</th>
                                        <th>IUM</th>
                                        <th>PANEL DESCRIPTION</th>
                                        <th>PRODUCT LINE</th>
                                    </tr>
                                </thead>

                                <tbody id="results">
                                </tbody>

                            </table>

                        </div>

                    </div>
                    <div id="alerte" class="alert alert-error alert-block"> <a class="close" data-dismiss="alert"
                            href="#">×</a>
                        <h4 class="alert-heading">Error!</h4>
                        Please Pick a date!
                    </div>
                    <div id="alertc" class="alert alert-error alert-block"> <a class="close" data-dismiss="alert"
                            href="#">×</a>
                        <h4 class="alert-heading">Error!</h4>
                        Please Check the Checkbox!
                    </div>




                </div>
            </div>

            <!---modal-->


        </div>
    </div>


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
    <script src="js/bootstrap-datepicker.js"></script>
    <script>
    $(document).ready(function() {
        $('#alerte').hide();
        $('#alertc').hide();
        $('#btn_sub').click(function() {
            var so_number = $('#so_number').val();
            var myCheckboxes = new Array();
            var myDate = $('#date').val();



            $("input:checked").each(function() {
                myCheckboxes.push(($(this).val()));
            });

            if (myDate == '' || myDate == 0) {
                $('#alerte').show();

            } else if (myDate > getCurrentDate()) {
                alert("Invalid Date");
            } else if (!$('input:checkbox').is(':checked')) {
                $('#alertc').show();
            } else {
                $('#alerte').hide();
                $('#alertc').hide();
                $.ajax({
                    url: "process/forApproval.php",
                    data: {
                        'myCheckboxes[]': myCheckboxes,
                        'so_number': so_number,
                        myDate: myDate
                    },
                    type: 'POST',
                    success: function(data) {
                        location.reload(true);
                        $('#results').html("");

                    },
                    beforeSend: function() {
                        $('#btn_sub').attr('disabled', 'disabled');
                        $('#btn_sub').val("Loading.....")
                    }
                });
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
        $("#so_number").change(function() {
            sonum = $("#so_number").val();
            $.ajax({
                type: "POST",
                url: "process/items_forApproval.php",
                data: {
                    sonum: sonum
                },
                success: function(data) {
                    if (data) {
                        $('#results').html(data);
                    } else {
                        alert('No Pending')
                    }
                }
            })
        })
    })

    function getCurrentDate() {
        const today = new Date();
        const year = today.getFullYear();
        let month = today.getMonth() + 1;
        let day = today.getDate();

        // Add leading zeros if month or day is less than 10
        if (month < 10) {
            month = '0' + month;
        }
        if (day < 10) {
            day = '0' + day;
        }

        const formattedDate = year + '-' + month + '-' + day;
        return formattedDate;
    }
    </script>

    <?php
  }else{
	  header("location:../index.php");
  }
?>

</body>

</html>