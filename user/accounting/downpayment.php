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
    <link rel="stylesheet" href="css/datepicker.css" />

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
        <div class="container-fluid">
            <div class="row-fluid">
                <div class="span8">
                    <div class="widget-box">
                        <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                            <h5>Select SO Number</h5>

                        </div>
                        <div class="widget-content">
                            <form action="" method="post" class="form-horizontal">
                                <div class="control-group">
                                    <label class="control-label">SELECT SO NUMBER :</label>
                                    <div class="controls">
                                        <select name="so_number" id="so_number" class="span12">
                                            <option value="">----------------------------------</option>

                                            <?php
                                                $sql_getSo = 
                                                            "
                                                            SELECT 
                                                                so_number 
                                                            FROM
                                                                item 
                                                            WHERE is_dp_received = 'no' 
                                                                AND STATUS = 'pending' 
                                                                and item_type is null 
                                                            GROUP BY so_number 


                                                            ";
                                                $result = mysqli_query($con,$sql_getSo);
                                                if(mysqli_num_rows($result)>0){
                                                    while($row = mysqli_fetch_assoc($result)){
                                            ?>
                                                                    <option value="<?php  echo $row['so_number']; ?>">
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
                                            name="cust_name" readonly class="span12" />
                                    </div>
                                </div>
                                <div class="control-group">
                                    <label class="control-label">DOWNPAYMENT DATE</label>
                                    <div class="controls">
                                        <span class="add-on bg_lg"></span><input type="text" id="dp_date"
                                            data-date-format="yyyy-mm-dd" class="span3" />
                                    </div>
                                </div>
                                <input type="button" name="btn" id="btn" value="SELECT ALL">
                                <input type="button" name="btn_des" id="btn_des" value="DESELECT ALL">
                            </form>
                        </div>
                    </div>
                </div>
                <div class="span4">
                    <div class="widget-box">
                        <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
                            <h5>CLICK FOR DOWNPAYMENT</h5>
                        </div>
                        <div class="widget-content">
                            <div class="control-group">
                                <input type="button" id="btn_dp" value="SUBMIT" class="btn btn-primary span12">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row-fluid">
                <div class="span12">
                    <div class="widget-box">
                        <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                            <h5>ITEM LIST</h5>
                        </div>
                        <div class="widget-content">
                            <div class="widget-box widget-plain">
                                <div class="center">
                                    <ul class="stat-boxes2">
                                        <li>
                                            <div class="left"><span>
                                                </span>LCF 65</div>
                                            <div class="right"> <strong><span id="lcf_65">0</span></strong></div>
                                        </li>
                                        <li>
                                            <div class="left"><span>
                                                </span>LCF 72</div>
                                            <div class="right"> <strong><span id="lcf_72">0</span></strong></div>
                                        </li>
                                        <li>
                                            <div class="left"><span>
                                                </span>LCF 70</div>
                                            <div class="right"> <strong><span id="lcf_70">0</span></strong></div>
                                        </li>
                                        <li>
                                            <div class="left"><span>
                                                </span>LCF 78</div>
                                            <div class="right"> <strong><span id="lcf_78">0</span></strong></div>
                                        </li>
                                    </ul>
                                </div>
                            </div>

                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th></th>
                                            <th>SO NUMBER</th>
                                            <th>ITEM NUMBER</th>
                                            <th>QTY</th>
                                            <th>UNIT PRICE</th>
                                            <th>TOTAL PRICE</th>
                                            <th>LCF</th>

                                        </tr>
                                    </thead>
                                    <tbody id="item_list">

                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>



        </div>

    </div>

    <!--End-breadcrumbs-->
    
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
        $('#btn').click(function() {
            $('input:checkbox').attr('checked', 'checked');
        })
        $('#btn_des').click(function() {
            $('input:checkbox').removeAttr('checked', 'checked');
        })
        $('#dp_date').datepicker();
        /*$("#so_number").change(function() {
            var so_number = $("#so_number").val();
            $('#results').html("")
            $.ajax({
                type: "POST",
                url: "item_fordp.php",
                data: {
                    so_number: so_number
                },
                success: function(data) {
                    if (data == 0) {} else {
                        $('#results').html("");
                        $('#results').append(data);
                    }

                }
            })

        })*/
        $("#so_number").change(function() {
            $('#item_list').html('');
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
            $.ajax({
                type: "POST",
                url: "process/item_list.php",
                data: {
                    sonum: sonum
                },
                success: function(data) {
                    $('#item_list').html(data);
                }
            })
            $.ajax({
                type: "POST",
                url: "process/lcf_count.php",
                data: {
                    sonum: sonum
                },
                dataType: "json",
                success: function(data) {
                    $('#lcf_65').html(data.lcf_65);
                    $('#lcf_72').html(data.lcf_72);
                    $('#lcf_70').html(data.lcf_70);
                    $('#lcf_78').html(data.lcf_78);
                }
            })

        })
        $('#btn_dp').click(function() {
            var so_number = $('#so_number').val();
            var dp_date = $('#dp_date').val();
            var myCheckboxes = new Array();
            if (so_number == "" || so_number == 0) {
                alert("Please select so number");
            } else if (!$('input:checkbox').is(':checked')) {
                alert("Please select item number!");
            } else if (dp_date == "" || dp_date == 0) {
                alert("Please select downpayment date");
            } else {
                $("input:checked").each(function() {
                    myCheckboxes.push(($(this).val()));
                });

                if (myCheckboxes.length <= 0) {
                    alert("Please select item number!");
                }else{
                    var conf = confirm("Confirm ?");
                    if (conf == true) {
                        $.ajax({
                            type: "POST",
                            url: "process/forDp.php",
                            data: {
                                so_number: so_number,
                                dp_date: dp_date,
                                myCheckboxes: myCheckboxes
                            },
                            success: function(data) {
                                /*if (data.charAt(0) == 1) {
                                    alert("Successfully Submitted!");
                                    location.reload(true);
                                }*/
                                alert(data)
                                $('#btn_dp').removeAttr('disabled');
                                $('#btn_dp').val("SUBMIT")
                            },
                            beforeSend: function() {
                                $('#btn_dp').attr('disabled', 'disabled');
                                $('#btn_dp').val("Loading....")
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