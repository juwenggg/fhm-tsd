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
	function getMo($con,$so,$items){
		$sql_checkSo = "Select mo_number from mo_number  WHERE so_number ='$so' and item_number = '$items'";
		$result = mysqli_query($con,$sql_checkSo);
		$row = mysqli_fetch_row($result);
		return $row[0];
	}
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
                    <h4>
                        <center><a id="boc" href="create_mo.php">BOC UPLOADED </a> <a id="bocdata"
                                style="color:#D00"></a> | <a id="bom" href="bom_forMo.php">BOM UPLOADED </a><a
                                id="bomdata" style="color:#D00"></a></center>
                    </h4>
                    <div class="widget-title bg_lg"><span class="icon"><i class="icon-signal"></i></span>
                        <h5>LIST OF BOC UPLOADED</h5>
                    </div>
                    <div class="row-fluid">
                        <div class="span12">
                            <div class="widget-content">
                                <div class="row-fluid">
                                    <button class="btn btn-danger" onclick="createMo(this)">CREATE M.O</button>
                                    <table id="mytable"
                                        class="table table-responsive table-bordered table-striped data-table">
                                        <thead>
                                            <tr>
                                                <th>SO NUMBER</th>
                                                <th>PROJECT NAME</th>
                                                <th>CUSTOMER NAME</th>
                                                <th>ITEM NUMBER</th>
                                                <th>ESTIMATED DELIVERY DATE</th>
                                                <th>BOC FILE</th>
                                                <th>BOC DATE</th>
                                                <th>BOC IN CHARGE</th>
                                                <th>DATE ACCEPTED</th>
                                                <th>MO NUMBER</th>
                                                <th><input type="checkbox" class="all"> SELECT ALL</th>
                                            </tr>
                                        </thead>
                                        <tbody id='list'>
                                            <?php 
						$sql = "
								SELECT 
								  b.*,
								  s.prject_name,
								  s.cust_name ,
								  i.`item_type`
								FROM
								  boc b 
								  LEFT JOIN so_number s 
									ON b.so_number = s.so_number 
								  LEFT JOIN item i 
									ON b.`so_number` = i.`so_number` 
									AND b.`item_number` = i.`item_number` 
								WHERE b.is_accept = 'yes' 
								  AND b.is_moCreated = 'no' 
								  AND s.status = 'pending' 
								  AND i.status = 'pending'
								  and i.`item_type` IS NULL 

							";
						$result = mysqli_query($con,$sql);
						$count = mysqli_num_rows($result);
						if($count!=0){
							while($row = mysqli_fetch_assoc($result)){
								$item_number = $row['item_number'];
								$so_number = $row['so_number'];
								if(getMo($con,$so_number,$item_number)==''){
									if($row['item_type']!='m'){
									
						?>
                                            <tr id="rowdata<?php echo $row['so_number'].$row['item_number']; ?>">
                                                <td><?php echo $row['so_number'] ?></td>
                                                <td><?php echo $row['prject_name'] ?></td>
                                                <td><?php echo $row['cust_name'] ?></td>
                                                <td><?php echo $row['item_number'] ?></td>
                                                <td><?php echo getDeliveryWeek($con,$row['so_number'],$row['item_number']); ?>
                                                </td>
                                                <td><button
                                                        id="upload<?php echo $row['so_number'].$row['item_number']; ?>"
                                                        onClick="viewpdf('<?php echo $row['so_number'] ?>','<?php echo $row['item_number']; ?>')"
                                                        class="btn btn-primary span11"><i
                                                            class="icon-eye-open"></i></button></td>
                                                <td><?php echo $row['boc_date'] ?></td>
                                                <td><?php echo getUser($con,$row['boc_user']) ?></td>
                                                <td><?php echo $row['date_accepted'] ?></td>
                                                <td>
                                                    <div class="control-group">
                                                        <div class="controls">
                                                            <input type="text"
                                                                id="txtmo<?php echo $row['so_number'].$row['item_number']; ?>"
                                                                class="span11" placeholder="MO NUMBER..">
                                                        </div>
                                                    </div>
                                                </td>
                                                <td><input class="form-check-input" type="checkbox"
                                                        value="<?=$row['so_number'].$row['item_number']?>"
                                                        name="item_checked" id="item_checked"></td>
                                            </tr>
                                            <?php
									}					 
								}else{
									$sql_checkSo = "UPDATE boc SET is_moCreated='yes' WHERE item_number = '$item_number' AND so_number = '$so_number' ";
									mysqli_query($con,$sql_checkSo);
								}
							}
						}
						$sql1 = "Select b.*,s.prject_name,s.cust_name from bom b
									left join so_number s ON b.so_number = s.so_number 
									WHERE b.is_accept = 'yes' and b.is_moCreated = 'no' and s.status='pending'";
									
							$result1 = mysqli_query($con,$sql1);
							$count1 = mysqli_num_rows($result1);
							if($count1!=0){
								while($row1 = mysqli_fetch_assoc($result1)){
									$item_number1 = $row1['item_number'];
									$so_number1 = $row1['so_number'];
									
									if(getMo($con,$so_number1,$item_number1)!=''){
										$sql_checkSo = "UPDATE bom SET is_moCreated='yes' WHERE item_number = '$item_number1' AND so_number = '$so_number1' ";
										mysqli_query($con,$sql_checkSo);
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
    <script src="js/jquery.min.js"></script>
    <script src="js/jquery.ui.custom.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/jquery.uniform.js"></script>
    <script src="js/select2.min.js"></script>
    <script src="js/jquery.dataTables.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script>
    load_boc();
    load_bom();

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

    function viewpdf(so, items) {
        var files = $('#upload' + so + items).html();
        window.open("view_upload.php?filename=" + files);
        //alert(files);
    }
    /*function createMo(so,items){
    		var so_number = so;
    		var item_number = items;
    		var type = "boc";
    		var mo_number = $('#txtmo'+so+items).val();
    		if(mo_number==''){
    			alert("Please fill up the form!");
    		}else{
    			var a = confirm("Confirm "+mo_number + '?')
    				if(a==true){
    					
    					checkMoNumber(function(data){
    						if(data!=mo_number){
    							$.ajax({
    								type:'post',
    								url:'process/addMo.php',
    								data:{so_number:so_number,item_number:item_number,mo_number:mo_number,type:type},
    								success:function(data){
    										window.open('mo.php?mo_number='+mo_number);
    										$('#rowdata'+so+items).hide('slow');
    								}
    							})
    							
    						}else{
    							alert("Mo number was already exist!");
    						}
    					},mo_number);
    				}
    		}
    	}*/

    function createMo(t) {
        var item = new Array();
        var contents = {},
            duplicates = false;
        $mo_number = '';
        oTable.$('input[name=item_checked]:checked').each(function() {
            $boc_id = $(this).val();
            $so_number = $(this).closest('tr').children().eq(0).text();
            $item_number = $(this).closest('tr').children().eq(3).text();
            $mo_number = $(this).closest('tr').children().eq(9).find('input').val();
            $type = 'boc';
            if ($mo_number != '') {
                item.push({
                    so_number: $so_number,
                    item_number: $item_number,
                    boc_id: $boc_id,
                    mo_number: $mo_number,
                    type: $type
                });
            }

            if (contents[$mo_number]) {
                duplicates = true;
                $(this).css("background-color", "red");
                return false;
            }
            contents[$mo_number] = true;
        })


        if (duplicates) {
            alert('Mo number duplicates detected')
        } else {

            console.log(item);
            if (item.length == 0 || $mo_number == '') {
                alert('Please select an SO and enter your mo number');
            } else {
                oTable.$('input[name=item_checked]:checked').each(function() {
                    $mo_number = $(this).closest('tr').children().eq(9).find('input').val();
                    if ($mo_number !== '') {
                        checkMoNumber(function(data) {
                            if (data != $mo_number) {
                                $.ajax({
                                    type: 'post',
                                    url: 'process/addMo.php',
                                    data: {
                                        item: item
                                    },
                                    success: function(data) {
                                        oTable.$('input[name=item_checked]:checked').each(
                                            function() {
                                                $('#rowdata' + $(this).val()).hide(
                                                    'slow');
                                            });
                                        //window.open('mo.php?mo_number='+$mo_number);
                                    }
                                })

                            } else {
                                alert("Mo number was already exist!");
                            }
                        }, $mo_number);
                    }
                })
            }
        }
    }


    function checkMoNumber(callback, mo_number) {
        $.ajax({
            type: 'post',
            url: 'process/checkMo.php',
            data: {
                mo_number: mo_number
            },
            cache: false,
            success: function(data) {
                callback(data);
            }
        })
    }

    function load_boc() {
        setInterval(
            function loadBoc() {
                $.ajax({
                    type: 'post',
                    url: 'process/countBocMo.php',
                    success: function(data) {
                        if (data * 1 != 0) {
                            $('#bocdata').html('(' + data + ')');
                        } else {
                            $('#bocdata').html('')
                        }
                    }
                })
            }, 2000)
    }

    function load_bom() {
        setInterval(
            function loadBom() {
                $.ajax({
                    type: 'post',
                    url: 'process/countBomMo.php',
                    success: function(data) {
                        if (data * 1 != 0) {
                            $('#bomdata').html('(' + data + ')');
                        } else {
                            $('#bomdata').html('')
                        }
                    }
                })
            }, 2000)
    }
    </script>
    <?php

}else{
	  header("location:../index.php");
  }
?>

</body>

</html>