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
        <h1><a href="index.php">Dashbaord</a></h1>
    </div>
    <!--close-Header-part-->


    <!--top-Header-menu-->

    <?php
	include("include/header.php");
	include("include/functions.php")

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

            <?php
   		include('include/home.php');
   
    ?>
        </div>



        <div class="container-fluid">
            <div class="row-fluid">
                <div class="span8">
                    <div class="widget-box">
                        <div class="widget-content " style="overflow-x:auto; margin-right:15px">
                            <ul class="nav nav-tabs" role="tablist">
                                <li class="nav-item active">
                                    <a class="nav-link active" data-toggle="tab" href="#home" role="tab"><span
                                            class="hidden-sm-up"></span>
                                        <span class="hidden-xs-down">Create Schedule</span></a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" data-toggle="tab" href="#profile" role="tab"><span
                                            class="hidden-sm-up"></span>
                                        <span class="hidden-xs-down">Schedule List</span></a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" data-toggle="tab" href="#messages" role="tab"><span
                                            class="hidden-sm-up"></span>
                                        <span class="hidden-xs-down">Tab3</span></a>
                                </li>
                            </ul>
                            <!-- Tab panes -->
                            <div class="tab-content tabcontent-border">
                                <div class="tab-pane active" id="home" role="tabpanel">
                                    <form action="" method="post" class="form-horizontal">
                                        <div class="control-group">
                                            <label class="control-label">SELECT SO NUMBER :</label>
                                            <div class="controls">
                                                <select name="so_number" id="so_number" class="span12">
                                                    <option value="">----------------------------------</option>

                                                    <?php
                                                $sql = "
                                                SELECT 
                                                    i.`so_number` 
                                                FROM
                                                    item i 
                                                WHERE i.`status` = 'pending' 
                                                    AND i.`item_type` IS NULL 
                                                GROUP BY i.`so_number`   
                                                            ";
                                                $query =$con->query($sql);
                                                if($query->num_rows>0){
                                                    while($row = $query->fetch_assoc()){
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
                                    </form>

                                    <table id="mytable" class="table table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th></th>
                                                <th>SO NUMBER</th>
                                                <th>ITEM NUMBER</th>
                                                <th>PANEL DESC</th>
                                                <th>PRODUCT LINE</th>
                                                <th>SECTION</th>
                                                <th>QTY</th>
                                                <th style="background-color:#2ecc71;color:white">QTY SCHEDULED</th>
                                                <th style="background-color:#2ecc71;color:white"> DELIVERY DATE</th>
                                                <th>QTY</th>
                                                <th>REMARKS</th>
                                            </tr>
                                        </thead>
                                        <tbody class="table_schedule">

                                        <tbody>
                                    </table>
                                </div>
                                <div class="tab-pane p-20" id="profile" role="tabpanel">
                                    <table class="table table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th>SO NUMBER</th>
                                                <th>ITEM NUMBER</th>
                                                <th>PANEL DESC</th>
                                                <th>PRODUCT LINE</th>
                                                <th>SECTION</th>
                                                <th>QTY</th>
                                                <th style="background-color:#2ecc71;color:white">QTY SCHEDULED</th>
                                                <th style="background-color:#2ecc71;color:white">TARGET DELIVERY DATE
                                                </th>
                                                <th>REMARKS</th>
                                                <th>ACTION</th>
                                            </tr>
                                        </thead>
                                        <tbody class="sched_table">

                                        <tbody>
                                    </table>
                                </div>
                                <div class="tab-pane p-20" id="messages" role="tabpanel">

                                </div>
                            </div>
                        </div>
                    </div>

                </div>
                <div class="span4">
                    <div class="widget-box">
                        <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
                            <h5>SET SCHEDULE</h5>
                        </div>
                        <div class="widget-content">
                            <form id="dr_form">
                                <div class="control-group">
                                    <label class="control-label">Delivery Date</label>
                                    <div class="controls">
                                        <input type="date" name="ddate" id="ddate" class="span12">
                                    </div>
                                </div>

                                <input type="button" name="selectall" id="selectall" value="Select All" class="btn">
                                <input type="button" name="desselectall" id="desselectall" value="Desselect All"
                                    class="btn">
                                <div class="form-actions">
                                    <button type="button" id="btn_save" class="btn btn-success">Confirm</button>
                                </div>
                            </form>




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
    <script src="js/jquery.dataTables.min.js"></script>
    <script src="js/matrix.js"></script>

    <script>
    function deleteSched(item_no) {
        var c = confirm("Confirm?");
        if (c) {
            $.ajax({
                type: "POST",
                url: "process/delete_schedule.php",
                data: {
                    item_no: item_no
                },
                dataType: "json",
                success: function(data) {
                    alert("Successfully deleted!");
                    location.reload(true)
                }
            })

        }

    }

    
    $(document).ready(function() {
        /*var table = $('#mytable').dataTable({
            "bJQueryUI": true,
            "sPaginationType": "full_numbers",
            "sDom": '<""l>t<"F"fp>'
        });*/



        $('#so_number').change(function() {
            $.ajax({
                type: "POST",
                url: "process/selectProject.php",
                data: {
                    sonum: $(this).val()
                },
                dataType: "json",
                success: function(data) {
                    $('#project_name').val(data.project);
                    $('#cust_name').val(data.customer);
                }
            })

            $.ajax({
                type: "POST",
                url: "process/item_schedule.php",
                data: {
                    sonum: $(this).val()
                },
                success: function(data) {
                    $('.table_schedule').html(data);
                }
            })

            $.ajax({
                type: "POST",
                url: "process/schedule.php",
                data: {
                    sonum: $(this).val()
                },
                success: function(data) {
                    $('.sched_table').html(data);
                }
            })

        })


        $('#btn_save').click(function() {
            var myCheckboxes = new Array();
            $('input[name=check]:checked').each(function() {
                //alert($(this).val());
                var qty = $(this).closest('tr').children().eq(6).html();
                var qtysched = $(this).closest('tr').children().eq(7).html();
                var del_qty = $(this).closest('tr').children().eq(9).find('input').val();
                var remarks = $(this).closest('tr').children().eq(10).find('textarea').val();
                var totalqty = parseInt(qtysched) + parseInt(del_qty);

                if (totalqty > qty) {
                    alert("The target quantity is greater than item quantity!");
                    $(this).closest('tr').children().css({
                        "background-color": "red",
                        "color": "white"
                    });
                } else if (del_qty == "" || del_qty == 0) {
                    alert("Please complete the form!");
                    $(this).closest('tr').children().css({
                        "background-color": "red",
                        "color": "white"
                    });
                } else {
                    $(this).closest('tr').children().css({
                        "background-color": "",
                        "color": "black"
                    });
                    myCheckboxes.push({
                        item_no: $(this).val(),
                        item_qty: del_qty,
                        remarks: remarks
                    });

                }


            })

            if (myCheckboxes.length <= 0) {
                alert("Please select an item!");
            } else if ($('#ddate').val() == "") {
                alert("Please add delivery date!");
            } else {
                $.ajax({
                    url: "process/create_schedule.php",
                    method: "POST",
                    data: {
                        myCheckboxes: myCheckboxes,
                        del_date: $('#ddate').val()
                    },
                    success: function(result) {
                        alert("Successfully Submitted!");
                        $('#so_number').change()
                    }
                })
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