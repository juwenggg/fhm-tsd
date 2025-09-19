<?php
  session_start();
  include("../../connection/connection.php");
	 if(isset($_SESSION['username'])&&$_SESSION['department']=="qa"){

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
<link rel="stylesheet" href="css/jquery.dataTables.min.css" />
<link href="font-awesome/css/font-awesome.css" rel="stylesheet" />


<style>
.table tbody tr:hover td, .table tbody tr:hover th {
    background-color: #eeeeea;
	
}
table td:nth-child(-n+6) {
	background-color:#80E7E5;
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

<!--Action boxes-->
  <div class="container-fluid">
  
<!--End-Action boxes-->    

<!--Chart-box-->    
    <div class="row-fluid">
      <div class="widget-box">
        <div class="widget-title bg_lg"><span class="icon"><i class="icon-signal"></i></span>
          <h5>LIST OF CONTROL NUMBER</h5>
        </div>
     <div class="row-fluid">
   	  <div class="widget-content" >
          <div class="row-fluid">
            <div class="span12">
             <p id="result"></p>
				<table class="table table-bordered">
                  <thead>
                    <tr>
					  <th>SO NUMBER</th>
					  <th>CUSTOMER</th>
                      <th>PROJECT</th>
					  <th>PROD. TYPE</th>
					  <th>ITEM NUMBER</th>
					  <th>QTY</th>
                      <th>CONTROL NUMBER</th>
                      <th>DATE RECEIVED</th>
                      <th>DATE TESTED</th>
                      <th>QTY TESTED</th>
                     <th>TESTED BY</th>
					  <th>EDIT</th>
                    </tr>
                  </thead>
                </table>
            </div>
      
             		 
         
          </div>
        </div>
      </div>
    </div>
<!--End-Chart-box--> 
    <hr/>
	<div id="myModal" class="modal hide">
        <div class="modal-header">
            <button data-dismiss="modal" class="close" type="button">×</button>
            <h3>UPDATE ITEM</h3>
        </div>
        <div class="modal-body">
            <form action="#" method="get" class="form-horizontal">
				<div class="control-group">
				  <label class="control-label">SO NUMBER</label>
				  <div class="controls">
					<input type="text" class="span11" id="sonum" readonly />
				  </div>
				</div>
				<div class="control-group">
				  <label class="control-label">ITEM NUMBER</label>
				  <div class="controls">
					<input type="number" class="span11" id="itemnum" readonly />
				  </div>
				</div>
				<div class="control-group">
				  <label class="control-label">ITEM QTY</label>
				  <div class="controls">
					<input type="number" class="span11" id="itemqty" readonly />
				  </div>
				</div>
				<div class="control-group">
				  <label class="control-label">Control Number</label>
				  <div class="controls">
					<input type="text" class="span11"  id="ctrl_num" readonly />
				 </div>
				</div>
				<div class="control-group">
				  <label class="control-label">TESTED QTY</label>
				  <div class="controls">
					<input type="text" class="span11"  id="qa_qty"   />
				  </div>
				</div>
				<div class="control-group">
				  <label class="control-label">Person In Charge</label>
				  <div class="controls">
					<input type="text"  class="span11"  id="pic"/>
				  </div>
				</div>
				<div class="form-actions">
				  <button id="btn_update" type="button" class="btn btn-primary span12">Save</button>
				</div>
          </form>

        </div>
    </div>
	<div id="myModalCtrl" class="modal hide">
        <div class="modal-header">
            <button data-dismiss="modal" class="close" type="button">×</button>
            <h3>UPDATE ITEM</h3>
        </div>
        <div class="modal-body">
            <form action="#" method="get" class="form-horizontal">
				<div class="control-group">
				  <label class="control-label">SO NUMBER</label>
				  <div class="controls">
					<input type="text" class="span11" id="myModalCtrl_sonum" readonly />
				  </div>
				</div>
				<div class="control-group">
				  <label class="control-label">ITEM NUMBER</label>
				  <div class="controls">
					<input type="number" class="span11" id="myModalCtrl_itemnum" readonly />
				  </div>
				</div>
				<div class="control-group">
				  <label class="control-label">ITEM QTY</label>
				  <div class="controls">
					<input type="number" class="span11" id="myModalCtrl_itemqty" readonly />
				  </div>
				</div>
				<div class="control-group">
				  <label class="control-label">Control Number</label>
				  <div class="controls">
					<input type="text" class="span11"  id="myModalCtrl_ctrl_num"   />
					<input type="hidden" class="span11"  id="myModalCtrl_num"   />
				  </div>
				</div>
				
				<div class="form-actions">
				  <button id="btn_updateCtrl" type="button" class="btn btn-primary span12">Save</button>
				</div>
          </form>

        </div>
    </div>

     
        
    </div>
 <!---modal-->  

      
    </div>
</div>

 <!--End-breadcrumbs-->
<hr/>
   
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
<script>
	function edit(so_number,item_number,ctrl_num){
		
		var qty = $('#btn_edit'+so_number+item_number+ctrl_num).parent().parent().children().eq(5).html()
		var qaqty = $('#btn_edit'+so_number+item_number+ctrl_num).parent().parent().children().eq(9).html()
		var pic = $('#btn_edit'+so_number+item_number+ctrl_num).parent().parent().children().eq(10).html()
		$('#itemqty').val(qty);
		$('#sonum').val(so_number);
		$('#itemnum').val(item_number);
		$('#ctrl_num').val(ctrl_num);
		$('#qa_qty').val(qaqty)
		$('#pic').val(pic)
		$('#myModal').modal();
		
	}
	function editCtrl(so_number,item_number,ctrl_number,fpft_id){
		var sonum = $('#btn_editctrl'+so_number+item_number+ctrl_number).parent().parent().children().eq(0).html();
		var itemnum = $('#btn_editctrl'+so_number+item_number+ctrl_number).parent().parent().children().eq(4).html();
		var qty = $('#btn_editctrl'+so_number+item_number+ctrl_number).parent().parent().children().eq(5).html();
		var ctrl_num = $('#btn_editctrl'+so_number+item_number+ctrl_number).parent().parent().children().eq(6).html();
		var pic = $('#btn_editctrl'+so_number+item_number+ctrl_number).parent().parent().children().eq(10).html();
		
		$('#myModalCtrl_num').val(ctrl_number);
		$('#myModalCtrl_sonum').val(sonum);
		$('#myModalCtrl_itemnum').val(itemnum);
		$('#myModalCtrl_itemqty').val(qty);
		$('#myModalCtrl_ctrl_num').val(ctrl_number);
		$('#myModalCtrl_pic').val(pic);
		
		$('#myModalCtrl').modal();
	}
	$(document).ready(function(){
		$('#btn_updateCtrl').click(function(){
			var myModalCtrl_sonum = $('#myModalCtrl_sonum').val();
			var myModalCtrl_itemnum = $('#myModalCtrl_itemnum').val();
			var myModalCtrl_itemqty = $('#myModalCtrl_itemqty').val();
			var myModalCtrl_ctrl_num = $('#myModalCtrl_ctrl_num').val();
			var ctrl_num = $('#myModalCtrl_num').val();;
			if(myModalCtrl_ctrl_num==''){
				alert("Please complete the form!");
			}else{
				getCtrl(function(data){
						if(myModalCtrl_ctrl_num==data*1){
							alert("Control Number was already exist!");
						}else{
							var conf = confirm("Are you sure want to update this?");
							if(conf){
								$.ajax({
									type:"POST",
									url:"process/editControlNumber.php",
									data:{myModalCtrl_ctrl_num:myModalCtrl_ctrl_num,ctrl_num:ctrl_num},
									success:function(data){
										if(data==1){
											alert("Successfully Updated");
											$('#myModalCtrl').modal('toggle');
											$('#btn_editctrl'+myModalCtrl_sonum+myModalCtrl_itemnum+ctrl_num).parent().parent().children().eq(6).html(myModalCtrl_ctrl_num);
										}
										$('#btn_updateCtrl').removeAttr('disabled');
									},beforeSend:function(){
										$('#btn_updateCtrl').attr('disabled','disabled');
									}
								})
							}
						}
				},myModalCtrl_ctrl_num)
			}
			
			
		})
		$('table').DataTable({
			scrollCollapse:true,
			"ajax": "process/control_number.php",
			"columns": [
				{ "data": 0 },
				{ "data": 1 },
				{ "data": 2 },
				{ "data": 3 },
				{ "data": 4 },
				{ "data": 5 },
				{ "data": 6 },
				{ "data": 7 },
				{ "data": 8 },
				{ "data": 9 },
				{ "data": 10 },
				{ "data": 11 }
			],
		});
		$('#btn_update').click(function(){
				$('#btn_update').attr('disabled','disabled');
				var itemqty = $('#itemqty').val();
				var sonum = $('#sonum').val();
				var itemnum = $('#itemnum').val();
				var ctrl_num = $('#ctrl_num').val();
				var qaqty = $('#qa_qty').val();
				var pic = $('#pic').val();
				var total_qty = 0;
			
				if(qaqty==''||ctrl_num==''||pic==''){
					alert("Please complete the form!");
					$('#btn_update').removeAttr('disabled');
				}else if(qaqty<=0){
					alert("Please complete the form!");
					$('#btn_update').removeAttr('disabled');
				}else{
					checkItemQty(function(data){
						total_qty =parseInt(qaqty)+parseInt(data);
						if(total_qty>itemqty){
							alert("Your quantity was too large!");
							$('#btn_update').removeAttr('disabled');
						}else{
							$('#btn_update').attr('disabled','disabled');
							//alert();
							$.ajax({
								type:'post',
								url:'process/updateFpftQty.php',
								data:{qaqty:qaqty,pic:pic,ctrl_num:ctrl_num},
								cache: false,
								success:function(data){
									//callback(data);
									if(data==1){
										alert("Successfully Updated");
										$('#btn_update').removeAttr('disabled');
										$('#myModal').modal('toggle');
										$('#btn_edit'+sonum+itemnum+ctrl_num).parent().parent().children().eq(9).html(qaqty);
										$('#btn_edit'+sonum+itemnum+ctrl_num).parent().parent().children().eq(10).html(pic);
									}
									
								},beforeSend:function(){
									$('#btn_update').attr('disabled','disabled');
								}									
							})
							
						}
						//alert(total_qty)
						 
					},sonum,itemnum,ctrl_num)
							
				}
			
			
		})
		function getCtrl(callback,ctrl){
			$.ajax({
				type:'post',
				url:'process/getCtrl.php',
				data:{ctrl:ctrl},
				cache: false,
				success:function(data){
					callback(data);
				}	
			})
		}
		function checkItemQty(callback,so,items,ctrl_num){
			$.ajax({
				type:'post',
				url:'process/fpftQty.php',
				data:{so:so,items:items,ctrl_num:ctrl_num},
				cache: false,
				success:function(data){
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
