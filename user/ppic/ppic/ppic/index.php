<?php
  session_start();
  include("../../connection/connection.php");
	 if(isset($_SESSION['username'])&&$_SESSION['department']=="ppic"){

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
	function getUser($con,$userid){
		$sql_checkSo = "Select username from user  WHERE user_id = '$userid'";
		$result = mysqli_query($con,$sql_checkSo);
		$row = mysqli_fetch_row($result);
		echo $row[0];
	}
	function getDeliveryWeek($con,$so,$items){
		$sql_checkSo = "Select edw,delivery_date from item  WHERE item_number ='$items' and so_number = '$so'";
		$result = mysqli_query($con,$sql_checkSo);
		$row = mysqli_fetch_row($result);
		echo $row[0].'th Week ('.$row[1].' )';
	}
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
                        <h5>LIST OF BOC UPLOADED</h5>
                    </div>
                    <div class="row-fluid">
                        <div class="span12">
                            <div class="widget-content">
                                <div class="row-fluid">
									<a class="btn btn-danger" onclick="accept(this)">Accept</a>
                                    <table id="mytable" class="table table-bordered table-striped data-table ">
                                        <thead>
                                            <tr>
                                                <th width="5%">SO NUMBER</th>
                                                <th width="15%">PROJECT NAME</th>
                                                <th width="15%">CUSTOMER NAME</th>
                                                <th width="7%">ITEM NUMBER</th>
                                                <th width="10%">ESTIMATED DELIVERY DATE</th>
                                                <th width="5%">BOC FILE</th>
                                                <th width="5%">BOC DATE</th>
                                                <th width="7%">BOC IN CHARGE</th>
                                                <th width="5%"><input type="checkbox" class="all"> Select All</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php 
												$sql = "
															SELECT 
															b.*,
															s.prject_name,
															s.cust_name ,
															i.`item_type`,
															i.`delivery_date`
															FROM
															boc b 
															LEFT JOIN so_number s 
																ON b.so_number = s.so_number 
															LEFT JOIN item i 
															ON b.`so_number` = i.`so_number` AND b.`item_number` = i.`item_number`  
															WHERE b.is_accept = 'no' 
															AND isAdd_Dec = 'no' 
															AND s.status = 'pending' 
												
												
												
													";
												$result = mysqli_query($con,$sql);
												$count = mysqli_num_rows($result);
												if($count!=0){
													while($row = mysqli_fetch_assoc($result)){
														if($row['item_type']!='m'){
												?>
                                            <tr id="tbl_data<?php echo $row['boc_id'] ?>">
                                                <td><?php echo $row['so_number'] ?></td>
                                                <td><?php echo $row['prject_name'] ?></td>
                                                <td><?php echo $row['cust_name'] ?></td>
                                                <td><?php echo $row['item_number'] ?></td>
                                                <td><?php echo $row['delivery_date']; ?>
                                                </td>
                                                <td><button id="upload<?php echo $row['so_number'].$row['item_number']; ?>"  class="btn btn-primary span11"  onClick="viewpdf('<?php echo $row['boc_file'] ?>')"><i class="icon-eye-open"></i></button></td>
                                                <td><?php echo $row['boc_date'] ?></td>
                                                <td><?php echo getUser($con,$row['boc_user']) ?></td>
                                                <td><!--<a class="btn btn-danger"
                                                        onClick="accept('<?php echo $row['so_number'] ?>','<?php echo $row['item_number']; ?>','<?php echo $row['boc_id']; ?>')">ACCEPT</a>-->
													<input class="form-check-input" type="checkbox"
                                                        value="<?=$row['boc_id']?>" name="item_checked"
                                                        id="item_checked">
												</td>
                                            </tr>
									<?php    		
													}
												}
											}
										
											?>
                                        <tbody>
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

    <script src="js/matrix.js"></script>
    <!--<script src="js/matrix.tables.js"></script>-->
    <script src="js/jquery.min.js"></script>
    <script src="js/jquery.ui.custom.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/jquery.uniform.js"></script>
    <script src="js/select2.min.js"></script>
    <script src="js/jquery.dataTables.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script>
    function viewpdf(files) {
       
        window.open("view_upload.php?filename=" + files);
    }

	var oTable = $('.data-table').DataTable({
        "bJQueryUI": true,
        "sPaginationType": "full_numbers",
        "sDom": '<""l>t<"F"fp>'
    });



    $('.all').change(function() {
        if ($(this).prop('checked')) {
            oTable.$('input[type="checkbox"]').each(function() {
                $(this).prop('checked', true);
            });
        } else {
            oTable.$('input[type="checkbox"]').each(function() {
                $(this).prop('checked', false);
            });
        }
    });
	
	
	function accept(t) {
        var item = new Array();
        oTable.$('input[name=item_checked]:checked').each(function() {
            $boc_id = $(this).val();
            $so_number = $(this).closest('tr').children().eq(0).text()
            $item_number = $(this).closest('tr').children().eq(3).text()
            item.push({
                so_number: $so_number,
                item_number: $item_number,
                boc_id: $boc_id
            });
		
        })
		
		if(item.length>0){
				$.ajax({
					type: 'post',
					url: 'process/updateBoc.php',
					data: {
						list: item,
					},
					success: function(data) {
						if (data == 1) {
							alert("Successfully Accepted!");
							oTable.$('input[name=item_checked]:checked').each(function() {
							$('#tbl_data' + $(this).val()).hide('slow');
							})
							location.reload(true);
						}
					}
				})
			}else{
				alert('Please select an so number');
			}
			
		
		
        
    }
	
    /*function accept(so, items, boc_id) {
        var so_number = so;
        var item_number = items;
        var conf = confirm("Confirm boc in so number " + so + " and item number " + items + " ?");
        if (conf) {

            $.ajax({
                type: 'post',
                url: 'process/updateBoc.php',
                data: {
                    so_number: so_number,
                    item_number: item_number
                },
                success: function(data) {
                    if (data == 1) {
                        alert("Successfully Accepted!");
                        $('#tbl_data' + boc_id).hide('slow');
                    }
                }

            })
        }


    }*/
    </script>
    <?php

}else{
	  header("location:../index.php");
  }
?>

</body>

</html>