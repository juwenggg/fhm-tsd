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
        <!--End-breadcrumbs-->

        <!--Action boxes-->
        <div class="container-fluid">
            <!--End-Action boxes-->

            <!--Chart-box-->
            <?php
	if(isset($_GET['so_number'])){
		$sonum = $_GET['so_number'];
	?>
            <input type="hidden" name="so_number" id="so_number" value="<?php echo $sonum; ?>">

            <div class="row-fluid">
                <div class="widget-box">
                    <div class="widget-title bg_lg"><span class="icon"><i class="icon-signal"></i></span>
                        <h5>LIST OF ITEM</h5>
                    </div>
                    <div class="widget-content">
                        <div class="row-fluid">
                            <div class="span12">
                                <table class="table table-bordered table-striped table-responsive data-table">
                                    <thead>
                                        <tr>
                                            <th></th>
                                            <th>SO NUMBER</th>
                                            <th>ITEM NUMBER</th>
                                            <th style="background-color:#DCC6E0">ITEM QUANTITY</th>
                                            <th>PANEL DESCRIPTION</th>
                                            <th>PRODUCTION LINE</th>
                                            <th>SECTION</th>
                                            <th>LCF</th>
                                            <th>ESTIMATED DELIVERY WEEK</th>
                                            <th style="background-color:#C5EFF7">CTRL NUMBER</th>
                                            <th style="background-color:#C5EFF7">QA FINISHED QTY</th>
                                            <th style="background-color:#C5EFF7">QA DATE FINISHED</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php    
                                    $sql_item = "
                                                SELECT 
                                                    i.*,
                                                    m.* 
                                                FROM
                                                    item AS i 
                                                    LEFT JOIN fpft AS m 
                                                    ON i.item_number = m.item_number 
                                                    AND i.so_number = m.so_number 
                                                    LEFT JOIN so_number s 
                                                    ON i.`so_number` = s.`so_number` 
                                                WHERE m.so_number = '$sonum' 
                                                    AND i.status = 'pending' 
                                                    AND s.`status` = 'pending' 
                                                    AND m.is_dr = 'no' 
                                                ORDER BY i.item_number * 1 
                                            ";
                                $result_item = mysqli_query($con,$sql_item);
                                if(mysqli_num_rows($result_item)>0){
                                    while($row_so = mysqli_fetch_assoc($result_item)){
                                ?>
                                        <tr>
                                            <td><input type="checkbox" id="chk<?php echo $row_so['fpft_id']; ?>"
                                                    name="chk" value="<?php echo $row_so['fpft_id']; ?>"></td>
                                            <td><?php echo $row_so['so_number']; ?></td>
                                            <td><?php echo $row_so['item_number']; ?></td>
                                            <td style="background-color:#DCC6E0"><?php echo $row_so['qty']; ?></td>
                                            <td><?php echo strtoupper($row_so['panel_desc']); ?></td>
                                            <td><?php echo $row_so['prod_line']; ?></td>
                                            <td><?php echo $row_so['section']; ?></td>
                                            <td><?php echo $row_so['lcf']; ?></td>
                                            <td><?php echo $row_so['edw'].'th Week'." (".$row_so['delivery_date']." )"; ?>
                                            </td>
                                            <td style="background-color:#C5EFF7"><?php echo $row_so['ctrl_num']; ?></td>
                                            <td style="background-color:#C5EFF7"><?php echo $row_so['fpft_actual'] ?>
                                            </td>
                                            <td style="background-color:#C5EFF7"><?php echo $row_so['date'];?></td>
                                        </tr>
                                        <?php 
                                    }
                                }
                                    ?>
                                    </tbody>
                                </table>
                            </div>
                            <p>DR NUMBER :<input type="text" name="dr_num" id="dr_num" class="span2"></p>
                            <p>DR DATE : <input type="date" id="dr_date" class="span2"></p>
                            <input type="button" name="selectall" id="selectall" value="Select All" class="btn">
                            <input type="button" name="desselectall" id="desselectall" value="Desselect All"
                                class="btn">
                            <input type="button" name="btn_save" id="btn_save" value="SAVE" class="btn btn-danger">


                        </div>
                    </div>
                </div>
            </div>
            <!--End-Chart-box-->
            <hr />



        </div>
    </div>
    </div>
    </div>
    <!---modal-->


    </div>
    </div>
    </div>
    <?php
	}else{
		echo 'Please select SO';
	}
?>
    <!--End-breadcrumbs-->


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
        var so = $('#so_number').val();
        //$('#results').load('process/load_forDr.php?sonum=' + so);
        var table = $('table').dataTable();
        $('#selectall').click(function() {
            table.$('input:checkbox').attr('checked', 'checked');
        })
        $('#desselectall').click(function() {
            table.$('input:checkbox').removeAttr('checked', 'checked');
        })

        $('#btn_save').click(function() {
            $('#btn_save').attr('disabled', 'disabled');
            var dr_num = $('#dr_num').val();
            var dr_date = $('#dr_date').val();
            if (dr_num == "" || dr_num == 0) {
                alert("Please Complete the form!");
                $('#btn_save').removeAttr('disabled');
            } else if (dr_num.length <= 4) {
                alert("Invalid Input!");
                $('#btn_save').removeAttr('disabled');
            } else if (dr_num <= 0) {
                alert("Invalid Input!");
                $('#btn_save').removeAttr('disabled');
            } else if (dr_date == '') {
                alert("Invalid Input!");
                $('#btn_save').removeAttr('disabled');
            } else if (!table.$('input:checkbox').is(':checked')) {
                alert("Select Item!")
                $('#btn_save').removeAttr('disabled');
            } else {
                getDr(function(data) {
                    if (dr_num == data * 1) {
                        alert("Control Number was already exist!");
                        $('#btn_save').removeAttr('disabled');
                    } else {

                        var fpft_id = new Array()

                        table.$("input:checked").each(function() {
                            fpft_id.push({
                                fpft: $(this).val(),
                                so_number: $(this).closest('tr').children().eq(
                                    1).html(),
                                item_num: $(this).closest('tr').children().eq(2)
                                    .html(),
                                qa_date: $(this).closest('tr').children().eq(11)
                                    .html(),
                                fpft_actual: $(this).closest('tr').children()
                                    .eq(10).html(),
                                ctrl_num: $(this).closest('tr').children().eq(9)
                                    .html()
                            })
                        });
                        $.ajax({
                            type: "POST",
                            url: "process/insertDr.php",
                            data: {
                                fpft_id: fpft_id,
                                dr_num: dr_num,
                                dr_date: dr_date
                            },
                            success: function(data) {
                                if (data * 1 == 1) {
                                    alert("Successfully Submitted!");
                                    location.reload(true);
                                } else {
                                    alert(data);
                                }
                               // alert("Successfully Submitted!");
                                location.reload(true);
                                $('#btn_save').removeAttr('disabled');
                            },
                            beforeSend: function() {
                                $('#btn_save').attr('disabled', 'disabled');
                            }
                        })
                    }
                }, dr_num)

            }
        })


        function getDr(callback, drnum) {
            $.ajax({
                type: 'post',
                url: 'process/getDr.php',
                data: {
                    drnum: drnum
                },
                cache: false,
                success: function(data) {
                    callback(data);
                }
            })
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