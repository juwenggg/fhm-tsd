<?php
  session_start();
  include("../../connection/connection.php");
  if(isset($_SESSION['username'])&&$_SESSION['department']=="mfg"){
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
        <div class="container-fluid">
            <hr>
            <div class="row-fluid">
                <div class="span12">
                    <div class="widget-box">
                        <div class="widget-content nopadding">
                            <div class="widget-title"> <span class="icon"><i class="icon-signal"></i></span>
                                <h5>STOCKED METAL PARTS</h5>
                            </div>
                            <div class="widget-content nopadding">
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

                                            <th>DATE FABRICATED</th>
                                            <th>ACTION</th>
                                        </tr>
                                    </thead>
                                    <tbody id="results">
                                        <?php
						//$sql_item = "SELECT i.* FROM item  i LEFT JOIN so_number s ON i.so_number = s.so_number WHERE s.status = 'pending' and i.so_number = '$sonum' ORDER BY i.item_number * 1 ASC  ";
						$sql_item = "
									SELECT 
									  a.*,
									  i.* ,
									  m.`item_done`,
									  m.date_fabricated
									FROM
									  approved_item a 
									  LEFT JOIN item i 
										ON a.`so_number` = i.so_number 
										AND a.`item_number` = i.`item_number` 
									  LEFT JOIN mfg_qty_made m
									   ON 
									   i.`so_number` = m.`so_number` AND i.`item_number` = m.`item_number`  
									WHERE a.so_number = '$sonum' 
									  AND a.process = 'mfg' 
									  AND a.isSet = 'yes' 
									  AND a.isMfgComplete = 'no' 
									ORDER BY a.item_number * 1 ASC 
						";
						$result_item = mysqli_query($con,$sql_item);
						if(mysqli_num_rows($result_item)>0){
							while($row_so = mysqli_fetch_assoc($result_item)){
								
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
                                            <td id="mfg_qty<?php echo $row_so['item_id']; ?>">
                                                <?php echo $row_so['qty']; ?></td>
                                            <td id="mfg_finished<?php echo $row_so['item_id']; ?>">
                                                <?php echo  $row_so['item_done'] ?></td>
                                            <td id="mfg_remaining<?php echo $row_so['item_id']; ?>">
                                                <?php echo  $remaining = $row_so['qty']-$row_so['item_done'];?></td>
                                            <td><?php echo $row_so['date_fabricated'] ?></td>
                                            <td><?php if($remaining!=0){?>
                                                <input type="number" name="qty_fab"
                                                    id="qty_fab<?php echo $row_so['item_id'] ?>" class="span10">
                                                <input type="hidden" name="itemQty"
                                                    id="itemQty<?php echo $row_so['item_id']; ?>"
                                                    value="<?php echo $row_so['qty'];?>">
                                                <br>
                                                <?php if($row_so['edw']!=""){ ?>
                                                <input type="button" name="fabricate"
                                                    id="fabricate<?php echo $row_so['item_id']; ?>" value="FINISHED"
                                                    class="btn btn-danger"
                                                    onClick="setFabricate('<?php echo $row_so['item_id']; ?>')">
                                            </td>
                                            <?php }} ?>
                                        </tr>
                                        <?php
				   			}	
						}
					?>
                                </table>
                            </div>
                        </div>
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
        <script src="js/matrix.tables.js"></script>>
        <script>
        function setFabricate(items) {
            var qty = $('#qty_fab' + items).val();
            var itemQty = $('#itemQty' + items).val();


			if (qty == 0 || qty == "") {
                alert("Please type the quantity!");
            } else if (qty <= 0) {
                alert("Invalid Input!")
            } else {
                $.ajax({
                    type: 'post',
                    url: 'process/stockedmfg.php',
                    data: {
                        qty: qty,
                        items: items
                    },
                    success: function(data) {
                        switch (data) {
                            case '2':
                                alert("Input must be higher than the current manufacturing completed!");
                                break;
                            case '3':
                                alert("item was too large");
                                break;
                            case '4':
                                $('#mfg_finished' +items).html(qty);
                                $('#mfg_remaining' +items).html(parseInt(itemQty) - parseInt(qty));
                                var total = parseInt(itemQty) - parseInt(qty)
                                if (total == 0) {
                                    $('#fabricate' +items).hide('slow');
                                    $('#qty_fab' +items).hide('slow');
                                    $('#status' +items).html("DONE");
                                }
                                break;
                            case '5':
                                alert("Already done");
                            case '6':
                                alert("Qty must be higher in last input");
                                break;
                        }
						$('#status' + items).html("ONGOING");
                        $('#fabricate' + items).val('SUBMIT')
                        $('#fabricate' + items).removeAttr('disabled');
                    },
                    beforeSend: function() {
                        $('#fabricate' + items).val('LOADING...')
                        $('#fabricate' + items).attr('disabled', 'disabled');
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