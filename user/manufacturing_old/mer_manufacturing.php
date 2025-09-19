<?php
  session_start();
  include("../../connection/connection.php");
	 if(isset($_SESSION['username'])&&$_SESSION['department']=="mfg"){
		 include('include/functions.php');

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
<style>.table tbody tr:hover td, .table tbody tr:hover th {
    background-color: #eeeeea;
}
body .modal {
    /* new custom width */
    width: 1400px;
    /* must be half of the width, minus scrollbar on the left (30px) */
    margin-left: -700px;
	}
body #mdlOrderSheet{
	width:800px;
	margin-left:-400px;
}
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
<!--End-breadcrumbs-->


      <div class="container-fluid">
        <div class="row-fluid">
          <div class="span12">
            <div class="widget-box">
              <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
                <h5>FOR MERCHANDISING</h5>
              </div>

              <ul class="nav nav-tabs">
                <li class="active"><a data-toggle="tab" href="#tab1">ITEM LIST</a></li>
                <li><a data-toggle="tab" href="#tab2">COMPLETED LIST</a></li>
                 <li><a data-toggle="tab" href="#tab3">PO-STATUS</a></li>
              </ul>


              <div class="widget-content tab-content">
                <!-- boc table or the first table id=tab1 -->
                <div id="tab1" class="tab-pane active">
                  <table id="mytable" class="table table-bordered table-striped">
                 <thead>
                      <tr>
                        <th>SO NUMBER</th>
                        <th>ITEM NUMBER</th>
                       <!--<th>RR NUMBER</th>-->
                        <!--<th>PO NUMBER</th>-->
                        <th>PANEL DESCRIPTION</th>
                        <th>PROJECT NAME</th>
                        <th>CUSTOMER NAME</th>
                        <th>ACTUAL QTY</th>
                        <th>MAX QTY</th>
                        <th>QUANTITY FINISH</th>
                        <th>REMAINING QTY</th>
                        <!--<th>PERCENTAGE</th>-->
                        <!--<th>RR NUMBER</th>-->
                        <th>PO STATUS</th>
                         <th>DATE FABRICATED</th>
                         <th>ACTION</th>
                      </tr>
                    </thead>
                      <tbody>
                      <?php
                      /*   $sql = "SELECT mpp.*,   mt.*,  mws.*,  i.*,   s.*,  GROUP_CONCAT(DISTINCT mpp.item_number
                      ORDER BY 
                      mpp.so_number, 
                      mws.so_number, 
                      mws.item_number, 
                      i.item_number, 
                      mt.item_number 
                      DESC SEPARATOR ', ') AS item_numbers, mpp.po_number 
                      FROM mer_ppic mpp 
                      LEFT JOIN item i ON mpp.so_number = i.so_number AND mpp.item_number = i.item_number 
                      LEFT JOIN so_number s ON mpp.so_number = s.so_number 
                      LEFT JOIN mer_ware_status mws ON mpp.so_number = mws.so_number AND mpp.item_number = mws.item_number AND mpp.po_number = mws.po_number
                      LEFT JOIN merchandising_task mt ON mpp.so_number = mt.so_number 
                      WHERE i.item_type = 'm' AND Department_Id = 3 AND mws.rr IS NOT NULL AND mpp.po_number IS NOT NULL  AND  mws.po_status = 'Partial' OR mws.po_status = 'Completion' OR mws.po_status = 'Completed'
                      GROUP BY i.so_number, mpp.po_number, mpp.so_number, mws.po_status ";*/
                      $sql = "SELECT mpp.*,   mt.*,  mws.*,  i.*,   s.* 
                      FROM mer_ppic mpp 
                      LEFT JOIN item i ON mpp.so_number = i.so_number AND mpp.item_number = i.item_number 
                      LEFT JOIN so_number s ON mpp.so_number = s.so_number 
                      LEFT JOIN mer_ware_status mws ON mpp.so_number = mws.so_number AND mpp.item_number = mws.item_number AND mpp.po_number = mws.po_number
                      LEFT JOIN merchandising_task mt ON mpp.so_number = mt.so_number 
                      WHERE i.item_type = 'm' AND Department_Id = 3 AND mws.rr IS NOT NULL AND mpp.po_number IS NOT NULL  AND  mws.po_status = 'Partial' OR mws.po_status = 'Completion'  
                      GROUP BY i.so_number, mpp.po_number, mpp.so_number, mws.po_status ";

                      //ORDER BY item_numbers ASC
                      // AND mpp.bo_type = 'boc' AND mpp.bo_type = 'bom'
                      $result = $con->query($sql);
                      $count = mysqli_num_rows($result);
                      if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                      ?>
                          <tr>
                          
                            <td><?php echo $row['so_number'] ?></td>
                            <td><?php echo $row['item_number'] ?></td>
                            <td><?php echo $row['panel_desc'] ?></td>
                            <!--<td><?php //echo $row['rr'] ?></td>-->
                            <!--<td><?php //echo $row['po_number'] ?></td>-->
                            <td><?php echo $row['prject_name'] ?></td>
                            <td><?php echo $row['cust_name'] ?></td>
                               <td><?php echo $row['qty'] //6 ?></td>
                            <td>
                            <?php
                              $qty = $row['qty']; // get the quantity from the database
                              $percentage = 0; // initialize the percentage variable
                              if ($row['po_status'] == "Partial") {
                                $percentage = 30;
                              } elseif ($row['po_status'] == "Completion") {
                                $percentage = 70; 
                              } elseif ($row['po_status'] == "Completed") {
                                $percentage = 100;
                              }
                              // calculate the maximum quantity based on the percentage
                              $max_qty = ($qty * $percentage) / 100;
                              // round off the maximum quantity to the nearest whole number .5 i think
                              $max_qty = round($max_qty);
                              echo $max_qty;
                            ?>
                          </td>     
                          <td><?php echo 0 ?></td>
                          <td><?php echo 0 ?></td>              
                          <td> <div class="circle per-0">
                            <?php if($row['po_status'] == "Partial"){
                                echo "<div class='inner'>30%</div>";
                              } else if($row['po_status'] == "Completion"){
                                echo "<div class='inner' style='color:orange;'>70%</div>";
                              } else if($row['po_status'] == "Completed"){ // corrected
                                echo "<div class='inner' style='color:green ;'>100%</div>";
                              } else {
                                echo "unconfirmed";
                              } ?></div>
                            <!--<div class="circle per-0">
                                    <div class='inner'>30%</div>
                                  </div>-->
                                </td>
                            <td><?php echo $row['po_status'] ?></td>
                            <td></td>
                            <td><input type="number"><br>
                              <input type="submit" value="submit">
                            </td>
                            <!--<td><? php // echo $row['bo_type'] 
                                ?></td>-->
                          </tr>
                      <?php
                        }
                      }
                      ?>
                    </tbody>
                  </table>
                </div>
                <style type="text/css">
                /* future purposes */
                /*** <--- CIRCLE STYLES ---> ***/
                /*.wrap-circles {
                  display: flex;
                  min-height: 30vh;
                  flex-wrap: wrap;
                  justify-content: center;
                  align-items: center;
                  padding: 2rem 1rem;
                  background: #000;
                }
                
                .circle {
                  position: relative;
                  width: 30px;
                  height: 30px;
                  margin: 0.2rem;
                  border-radius: 40%;
                  background: green;
                  overflow: hidden;
                }
                .circle.per-25 {
                  background-image: conic-gradient(#B5838D 25%, #FFCDB2 0);
                }
                .circle.per-50 {
                  background-image: conic-gradient(#B5838D 50%, #FFCDB2 0);
                }
                .circle.per-75 {
                  background-image: conic-gradient(#B5838D 75%, #FFCDB2 0);
                }
                .circle.per-100 {
                  background-image: conic-gradient(#B5838D 100%, #FFCDB2 0);
                }
                .circle .inner {
                  display: flex;
                  justify-content: center;
                  align-items: center;
                  position: absolute;
                  top: 50%;
                  left: 50%;
                  transform: translate(-50%, -50%);
                  width: 30px;
                  height: 30px;
                  background: #000;
                  border-radius: 50%;
                  font-size: 1.2em;
                  font-weight: 300;
                  color: rgba(255, 255, 255, 0.75);
                } */
                </style>


                <!--table 2 checklist -->
                <div id="tab2" class="tab-pane">
                  <table id="mytable2" class="table table-bordered table-striped">
                    <thead>
                      <tr>
                        <th></th>
                        <th>RR NUMBER</th>
                        <th>PO NUMBER</th>
                        <th>SO NUMBER</th>
                        <th>ITEM NUMBER</th>
                        <th>PROJECT NAME</th>
                        <th>CUSTOMER NAME</th>                        
                        <th>STATUS</th>
                      </tr>
                    </thead>
                      <tbody>
                  
                    </tbody>
                  </table>
                </div>

                <div id="tab3" class="tab-pane">
                  <table id="mytable3" class="table table-bordered table-striped">
                    <thead>
                      <tr>
                        <!--<th></th>-->
                          <th>SO NUMBER</th>
                        <th>ITEM</th>
                        <th>QTY</th>
                        <th>QTY MAX</th>
                        <th>QTY FINISH</th>
                        <th>DATE FINISH</th>
                        <th>PO STATUS</th>
                      </tr>
                    </thead>
                    <tbody><!-- example only -->
                      <tr>
                    <td><?php echo "000-1" ?></td>
                      <td><?php echo "1" ?></td>
                      <td><?php echo "10" ?></td>
                       <td><?php echo "3" ?></td>
                      <td><?php echo "2" ?></td>
                      <td><?php echo "00/00/0000" ?></td>
                      <td><?php echo "Partial" ?></td>
                    </tr>
                        <tr>
                    <td><?php echo "000-1" ?></td>
                      <td><?php echo "2" ?></td>
                      <td><?php echo "20" ?></td>
                      <td><?php echo "7" ?></td>
                      <td><?php echo "7" ?></td>
                      <td><?php echo "04/02/2024" ?></td>
                      <td><?php echo "Partial" ?></td>
                    </tr>
                    </tbody>
                  </table>
                </div>


                      <div id="tab4" class="tab-pane">
                  <table id="mytable4" class="table table-bordered table-striped">
                    <thead>
                      <tr>
                        <!--<th></th>-->
                        
                        <th>SO NUMBER</th>
                        <th>ITEM NUMBER</th>
                        <th>PROJECT NAME</th>
                        <th>CUSTOMER NAME</th>
                        <th>RR NUMBER</th>
                        <th>QTY</th>
                        <th>PROCESS ORDER</th>
                      </tr>
                    </thead>
                    <tbody>
                    </tbody>
                  </table>
                </div>



                <!--to part end part -->
              </div>
            </div>




            <div class="widget-box">
              <!--<div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
        <h5>ASSIGNED PO </h5>
      </div>


      <div class="widget-content" style="overflow-x:auto;">
        <table id="mytable" class="table table-bordered table-striped" >
          <thead>
            <tr>
              <th>PO NUMBER</th>  
              <th>ETAC DATE</th>
              <th>REMARKS</th>
            </tr>
          </thead>
          <tbody id="assignedpo">
          <tbody>
        </table>    
      </div>-->
            </div>
          </div>

         <!-- <div class="span4">
            <div class="widget-box">
              <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
                <h5>RR DATA</h5>
              </div>
              <div class="widget-content">
                <form action="#" method="get" class="form-horizontal">



                  <div class="control-group">
                    <label class="control-label">RR NUMBER</label>
                    <div class="controls">
                      <input type="text" class="span11" id="rr_num" name="rr_num" />
                    </div>
                  </div> -->
              <!--for the design of the search of auto complete do not delete-->
          <!--   <div class="suggestions-container">
                  <ul class="ui-autocomplete ui-menu ui-widget-content ui-corner-all" role="listbox" aria-activedescendant="ui-active-menuitem" aria-labelledby="ui-id-1"></ul>
              </div> -->
              <!--for the design of the search of auto complete do not delete-->





<script type="text/javascript">
   /* $(function() {
        $("#rr_num").autocomplete({
            appendTo: $(".suggestions-container"),
            source: function(request, response) {
                $.ajax({
                    url: "process_mer/rr_autofill.php",
                    type: 'post',
                    dataType: "json",
                    data: {
                        search: request.term
                    },
                    success: function(data) {
                        response(data);
                    }
                });
            },
        });
    }); */
</script>

<style>
  /*     .suggestions-container {
        position: relative;
    }
    .ui-autocomplete.ui-menu.ui-widget-content.ui-corner-all {
        position: absolute;
        top: 100%;
        left: 0;
        z-index: 999;
        list-style: none;
        padding: 0;
        margin: 0;
        border: 1px solid #ccc;
        border-top: none;
        background-color: #fff;
        max-height: 100px;
        overflow-y: auto;
    }
    .ui-autocomplete.ui-menu.ui-widget-content.ui-corner-all li {
        padding: 5px 10px;
        cursor: pointer;
    }
    .ui-autocomplete.ui-menu.ui-widget-content.ui-corner-all li:hover {
        background-color: #f0f0f0;
    }
   */
</style>



             <!--     <div class="control-group">
                    <label class="control-label">STATUS</label>
                    <div class="controls">
                      <select id="rr_status" name="rr_status">
                        <option value=""></option>
                        <option value="Partial">Partial</option>
                        <option value="Completion">Completion</option>
                        <option value="Completed">Completed</option>
                      </select>
                    </div>
                  </div>


                  <div class="control-group">
                    <label class="control-label">DATE RECEIVED</label>
                    <div class="controls">
                      <input type="date" class="span11" id="rr_date" name="rr_date" />
                    </div>
                  </div>
                  <div class="control-group">
                    <label class="control-label">REMARKS</label>
                    <div class="controls">
                      <input type="text" class="span11" id="remarks" name="remarks" />
                    </div>
                  </div>
                  <div class="form-actions">
                    <button type="button" id="btn_save" class="btn btn-success span12">Save</button>
                  </div>
                </form>
              </div>
            </div>
 -->

            <!--<div class="widget-box"> 
      <div class="widget-title"> <span class="icon"> <i class="icon-track"></i> </span>
        <h5>TRANSACTION LIST</h5>
      </div>
      <div class="widget-content" style="overflow-x:auto;">
        <table id="mytable" class="table table-bordered table-striped" >
          <thead>
            <tr>
              <th>RR NUMBER</th>  
              <th>TRANSACTION DATE</th>
              <th>QTY</th>
              <th>ACTION</th>
            </tr>
          </thead>
          <tbody id="tlist">
          <tbody>
        </table>    
      </div>
    </div>
    -->
          </div>
        </div>






      </div>
    </div>
<!--end-main-container-part-->

<!--Footer-part-->

<div class="row-fluid">
  <div id="footer" class="span12"><a href="#">Fujihaya Electric  </a> </div>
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
<script src="js/notification.js"></script>
<script src="js/main_viewing.js"></script>	
<script>
	function viewDetails(control_number,so_number){
		$('#myModal').modal();
		$('#loadBarcodeData').load('loadBArcodeDetails.php?control_number='+control_number+'&&so_number='+so_number);
	}
	function viewOrder(control_number,so_number){
		$('#mdlOrderSheet').modal();
		$('#loadOrder').load('loadOrderSheet.php?control_number='+control_number+'&&so_number='+so_number)
	}
	
</script>
<?php

}else{
	  header("location:../index.php");
  }
?>

</body>
</html>
