<?php
  session_start();
  include("../../connection/connection.php");
  if(isset($_SESSION['username']) && ($_SESSION['department'] == "mfg" || $_SESSION['department'] == "spro" || $_SESSION['department'] == "gpro")){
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
    <link rel='shortcut icon' type='image/x-icon' href="../../img/icon.png" />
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
	include("include/functions.php");
	include("include/sidebar.php");

?>

    <!--start-top-serch-->

    <!--close-top-serch-->

    <!--sidebar-menu-->

    <?php
	if(isset($_GET['so_number'])){
		$sonum = $_GET['so_number'];
?>
    <div id="content">
        <div id="content-header">
            <?php include("include/home.php")?>
        </div>
        <div class="container-fluid">
            <?php
		include("include/quick_action.php");
		?>
            <div class="row-fluid">
                <div class="span12">
                    <div class="widget-box">
                        <div class="widget-title"> <span class="icon"><i class="icon-signal"></i></span>
                            <h5>LIST OF ITEM</h5>
                        </div>
                        <div class="widget-content nopadding table-responsive">
                            <table class="table table-bordered data-table">
                                <thead>
                                    <tr>
                                        <th>SO NUMBER</th>
                                        <th>ITEM NUMBER</th>
                                        <th>PANEL DESCRIPTION</th>
                                        <th>PRODUCTION LINE</th>
                                        <th>SECTION</th>
                                        <th>LCF</th>
                                        <th>ESTIMATED DELIVERY WEEK</th>
                                        <th>ITEM QUANTITY</th>
                                        <th>ACTUAL QTY</th>
                                        <th>REMAINING QTY</th>
                                        <th>ITEM STATUS</th>
                                        <th>DATE FABRICATED</th>
                                        <th>ACTION</th>
                                    </tr>
                                </thead>
                                <tbody id="results">
                                    <?php
                                $sql_item = "
                                SELECT 
                                i.*,
                                IFNULL(m.item_done, 0) AS item_done,
                                m.date_fabricated,
                                c.ctrl_num 
                              FROM
                                approved_item a 
                                LEFT JOIN item i 
                                  ON a.`item_number` = i.`item_number` 
                                  AND a.`so_number` = i.`so_number` 
                                LEFT JOIN 
                                  (SELECT 
                                    m.`so_number`,
                                    m.`item_number`,
                                    SUM(m.`item_done`) AS item_done,
                                    m.`date_fabricated` 
                                  FROM
                                    mfg_qty_made m
                                  GROUP BY m.`so_number`,
                                  m.`item_number` 	
                                    ) m 
                                  ON m.`so_number` = a.`so_number` 
                                  AND m.`item_number` = a.`item_number` 
                                LEFT JOIN 
                                  (SELECT 
                                    c.`item_number`,
                                    c.`so_number`,
                                    c.`ctrl_num` 
                                  FROM
                                    control_number c 
                                  GROUP BY c.`so_number`,
                                    c.`item_number`) c 
                                  ON a.`item_number` = c.`item_number` 
                                  AND a.`so_number` = c.`so_number` 
                              WHERE i.`status` = 'pending' 
                                AND a.`process` = 'cad'  AND i.so_number = '$sonum'					
							";
						$result_item = mysqli_query($con,$sql_item);
						if(mysqli_num_rows($result_item)>0){
							while($row_so = mysqli_fetch_assoc($result_item)){
								//$mfgActual = (selectMfgActual($con,$row_so['item_number'],$row_so['so_number'])=='')?0:selectMfgActual($con,$row_so['item_number'],$row_so['so_number']);


								
						?>
                                    <tr>
                                        <td><?php echo $row_so['so_number']; ?></td>
                                        <td><?php echo $row_so['item_number']; ?></td>
                                        <td><?php echo strtoupper($row_so['panel_desc']); ?></td>
                                        <td><?php echo $row_so['prod_line']; ?></td>
                                        <td><?php echo $row_so['section']; ?></td>
                                        <td><?php echo $row_so['lcf']; ?></td>
                                        <td><?php echo $row_so['edw'] .'th Week'.'('.$row_so['delivery_date'].')'; ?>
                                        </td>
                                        <td><?php echo $row_so['qty']; ?></td>
                                        <td
                                            id="mfg_finished<?php echo $row_so['so_number']; ?><?php echo $row_so['item_number']; ?>">
                                            <?php echo $row_so['item_done']; ?> </td>
                                        <td
                                            id="mfg_remaining<?php echo $row_so['so_number']; ?><?php echo $row_so['item_number']; ?>">
                                            <?php echo $row_so['qty']-$row_so['item_done'];?></td>
                                        <td
                                            id="status<?php echo $row_so['so_number']; ?><?php echo $row_so['item_number']; ?>">
                                            <?php echo (($row_so['item_done']==$row_so['qty'])?'DONE':'PENDING'); ?>
                                        </td>
                                        <td><?php echo $row_so['date_fabricated'];?>
                                        </td>
                                        <td>
                                            <?php
										
										 if($row_so['item_done']!=$row_so['qty']){
										
										 ?>
                                            <input type="number" name="qty_fab"
                                                id="qty_fab<?php echo $row_so['so_number'].$row_so['item_number']; ?>"
                                                class="span10">
                                            <input type="hidden" name="itemQty"
                                                id="itemQty<?php echo $row_so['so_number'].$row_so['item_number']; ?>"
                                                value="<?php echo $row_so['qty'];?>">
                                            <br>
                                            <?php if($row_so['edw']!="" && $row_so['ctrl_num']!=''){ 
												
									
									?>
                                            <input type="button" name="fabricate"
                                                id="fabricate<?php echo $row_so['so_number'].$row_so['item_number']; ?>"
                                                value="SUBMIT" class="btn btn-danger"
                                                onClick="setFabricate('<?php echo $row_so['so_number']; ?>','<?php echo $row_so['item_number'] ?>')">
                                        </td>
                                        <?php
																			
									}
								} ?>
                                    </tr>
                                    <?php
				   			}	
						}else{
							echo 'No Pending SO';	
						}
					?>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php
	}
?>
    <!--Footer-part-->
    <div class="row-fluid">
        <div id="footer" class="span12"> 2013 &copy; Matrix Admin. Brought to you by <a
                href="http://themedesigner.in">Themedesigner.in</a> </div>
    </div>
    <!--end-Footer-part-->
    <<script src="js/jquery.min.js">
        </script>
        <script src="js/jquery.ui.custom.js"></script>
        <script src="js/bootstrap.min.js"></script>
        <script src="js/jquery.uniform.js"></script>
        <script src="js/select2.min.js"></script>
        <script src="js/jquery.dataTables.min.js"></script>
        <script src="js/matrix.js"></script>
        <script src="js/matrix.tables.js"></script>
        <script src="js/notification.js"></script>
        <script src="js/main_viewing.js"></script>
        <script>
        function setFabricate(so, items) {
            var qty = 0;
            var total = 0;
            var qty = $('#qty_fab' + so + items).val();
            var itemQty = parseInt($('#itemQty' + so + items).val());
            if (qty == 0 || qty == "") {
                alert("Please type the quantity!");
            } else if (qty <= 0) {
                alert("Invalid Input!")
            } else if (qty > itemQty) {
                alert("Your entry was too large!")
            } else {
                $.ajax({
                    type: 'post',
                    url: 'process/insertQty.php',
                    data: {
                        qty: qty,
                        items: items,
                        so: so
                    },
                    success: function(data) {
                        switch (data) {
                            case '1':
                                alert("The metal parts is not yet complete!");
                                break;
                            case '2':
                                alert("Input must be higher than the current manufacturing completed!");
                                break;
                            case '3':
                                alert("item was too large");
                                break;
                            case '4':
                                $('#mfg_finished' + so + items).html(qty);
                                $('#mfg_remaining' + so + items).html(parseInt(itemQty) - parseInt(qty));
                                var total = parseInt(itemQty) - parseInt(qty)
                                if (total == 0) {
                                    $('#fabricate' + so + items).hide('slow');
                                    $('#qty_fab' + so + items).hide('slow');
                                    $('#status' + so + items).html("DONE");
                                }
                                break;
                            case '5':
                                alert("Already done");
                                break;
                        }
                        

                        $('#status' + so + items).html("ONGOING");
                        $('#fabricate' + so + items).val('SUBMIT')
                        $('#fabricate' + so + items).removeAttr('disabled');
                    },
                    beforeSend: function() {
                        $('#fabricate' + so + items).val('LOADING...')
                        $('#fabricate' + so + items).attr('disabled', 'disabled');
                    }

                })


            }
        }

        function getLastValue(callback, so, items) {
            $.ajax({
                type: 'post',
                url: 'process/getLastValue.php',
                data: {
                    so: so,
                    items: items
                },
                cache: false,
                success: function(data) {
                    callback(data);
                }
            })
        }

        function checkPrice(callback, so, items, qty) {
            $.ajax({
                type: 'post',
                url: 'process/getAccuPrice.php',
                data: {
                    so: so,
                    items: items,
                    qty: qty
                },
                cache: false,
                success: function(data) {
                    callback(data);
                }
            })
        }

        function mfg_status(remaining) {
            var stats;

            stats = (remaining == 0 ? 'DONE' : 'ONGOING');
            return stats;
        }

        load_actionbar();

        function load_actionbar() {
            setInterval(
                function actionbar() {
                    $('#actionbar').load('include/actionbar.php');
                }, 1000
            )

        }
        </script>
</body>

</html>
<?php
  }else{
	  header("location:../index.php");
  }
?>