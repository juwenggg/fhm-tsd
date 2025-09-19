	<?php
  session_start();
  include("../connection/connection.php");
  if(isset($_SESSION['username'])&&$_SESSION['department']=="admin"){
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
	if(isset($_GET['so_number'])){
		$_SESSION['so_number'] = $_GET['so_number'];
		
	}
?>
<!--sidebar-menu-->

<!--main-container-part-->
<div id="content">
  <div id="content-header">
	<?php include("include/home.php")?>
  </div>
<!--breadcrumbs-->
  <div class="container-fluid">
    <div class="row-fluid">
      <div class="span8">
        <div class="widget-box">
          <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
            <h5>Add Item on Sales Order</h5>
          </div>
			<div class="widget-content">
            	 <form action="#" method="post" class="form-horizontal" >
                <div class="control-group">
                  <label class="control-label">SO NUMBER:</label>
                  <div class="controls">
                    <input type="text" id="sonum" name="sonum" class="span3" value="<?php echo $_SESSION['so_number'];
			   ?>" readonly/>
                    <p id="error"></p>
                  </div>
                </div>
                <div class="control-group">
					  
					   <div class="controls">
						<label>
						  <input type="radio" name="radios" value="mockup"  class="span4 m-wrap"/>
						 Mockup</label>
						<label>
						  <!--<input type="radio" name="radios" value="fs" class="span4 m-wrap" />
						  Field Service</label>-->
						<label>
						  <input type="radio" name="radios" value="merchandising" class="span4 m-wrap" />
						  Merchandising</label>
					  </div>
                </div>
              
                <div class="control-group">
                  <label class="control-label">ITEM NUMBER</label>
                  <div class="controls">
                    	<input type="text" id="item_num" name="item_num" class="span3"  />
                        <p id="error1"></p>
                  </div>
                </div>
                <div class="control-group">
                  <label class="control-label">LCF</label>
                  <div class="controls">
                    <select name="lcf" id="lcf" class="span3">
					<?php
					$sql = "Select * from lcf_table";
					$result_set = mysqli_query($con,$sql);
					if(mysqli_num_rows($result_set)>0){
						while($row = mysqli_fetch_assoc($result_set)){
							
					?>
					<option value="<?=$row['lcf']?>"><?=$row['lcf']?></option>
					<?php }} ?>
                     </select>
                  </div>
                </div>

				<div class="control-group">
                  <label class="control-label">Lead Time</label>
                  <div class="controls">
                    <select name="lt" id="lt" class="span3">
					<?php
					$sql = "Select * from lcf_lead_time";
					$result_set = mysqli_query($con,$sql);
					if(mysqli_num_rows($result_set)>0){
						while($row = mysqli_fetch_assoc($result_set)){
							
					?>
					<option value="<?=$row['lead_time']?>"><?=$row['lead_time']?> weeks</option>
					<?php }} ?>
                     </select>
                  </div>
                </div>
                
               <div class="control-group">
                  <label class="control-label">PANEL DESCRIPTION</label>
                  <div class="controls">
                  	<input type="text" id="desc" name="desc" class="span3"  />
                  </div>
                </div>
                <div class="control-group">
                  <label class="control-label">QUANTITY</label>
                  <div class="controls">
                    	<input type="number" id="item_qty" name="item_qty" class="span3"  />
                  </div>
                </div>
           		<div class="control-group">
                  <label class="control-label">UNIT PRICE</label>
                  <div class="controls">
                    	<input type="number" id="unit_price" name="unit_price" class="span3"  />
                  </div>
                </div>
               <div class="form-actions">
                  <button type="button"  id="save" name="save"class="btn btn-success">Save</button>
				</div>
                 <p id="errorlogs"></p>
              </form>
             <?php
			 	if(isset($_GET['added'])){
					echo '<center><p>Item was successfully added!</p></center>';
				}
			 
			 ?>
              
        </div>
      </div>
    </div>
    <div class="span4">
        <div class="widget-box">
			<div class="widget-title"> <span class="icon"> <i class="icon-upload-alt"></i> </span>
				<h5>UPLOAD FILE</h5>
			</div>
			<div class="widget-content">
            	<div class="control-group">
        		  <input type="file" id="item_file" name="item_file">
				</div>
				<div class="control-group">
					<button type="button"  id="upload_file" class="btn btn-info">UPLOAD FILE</button>
				</div>
			</div>
		</div>
		<div class="widget-box">
          <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
            <h5>Item Details</code></h5>
          </div>
          <div class="widget-content"> 
			  <ul class="site-stats">
                <li class="bg_lh">
					<i class="icon-reorder"></i> 
					<strong>
						<?php
							$so = $_GET['so_number'];
							$sql_data = "SELECT sum(qty*unit_price),count(item_id) from item where so_number = '$so'";
							$query_data = mysqli_query($con,$sql_data);
							$item_data = mysqli_fetch_row($query_data);
							$amount = $item_data[0];
							echo $item_data[1];
						?>		
					</strong> 
					<small>Total Items</small>
				</li>
                <li class="bg_lh"><i class="icon-shopping-cart"></i> <strong><?php echo number_format($amount,2); ?></strong> <small>Total Amount</small></li>
              </ul>
          </div>
        </div>
    </div>
  
  </div>

   <div class="row-fluid">
      <div class="span12">
        <div class="widget-box">
          <div class="widget-title"> <span class="icon"> <i class=" icon-list-ul"></i> </span>
            <h5>List of Items</h5>
          </div>
          <div class="widget-content" style="overflow-x:auto;">
              
             <table class="table table-bordered data-table">
              <thead>
                <tr>
                  <th>SO NUMBER</th>
                  <th>ITEM NUMBER</th>
                  <th>QUANTITY</th>
                  <th>UNIT PRICE</th>
                  <th>TOTAL PRICE</th>
                  <th>SECTION</th>
                  <th>LCF</th>
                  <th>IUM</th>
                  <th>PANEL DESCRIPTION</th>
                  <th>PRODUCTION LINE</th>
                  <th>ENGINEER IN CHARGE</th>
				  <th>ITEM TYPE</th>
                  <th>STATUS</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
              <?php
			  		$so_num = $_SESSION['so_number'];
			  		$sql = "Select * from item WHERE so_number = '$so_num' ORDER BY item_number * 1 ASC";
					$result_set = mysqli_query($con,$sql);
					if(mysqli_num_rows($result_set)>0){
						while($row = mysqli_fetch_assoc($result_set)){
							$total = ($row['qty']*$row['unit_price']);
					?>
	
                <tr id="items<?php echo $row['item_id']; ?>">
                  <td><?php echo $row['so_number'] ?></td>
                  <td><?php echo $row['item_number'] ?></td>
                  <td><?php echo $row['qty'] ?></td>
                  <td><?php echo number_format($row['unit_price'], 2, '.', ',') ?> </td>
                  <td><?php echo number_format($total, 2, '.', ',') ?></td>
                  <td><?php echo $row['section'] ?></td>
                  <td><?php echo $row['lcf'] ?></td>
                  <td><?php echo $row['ium'] ?></td>
                  <td><?php echo $row['panel_desc'] ?></td>
                  <td><?php echo $row['prod_line'] ?></td>
                  <td><?php echo strtoupper($row['eic']); ?></td>
				  <td>
					<?php
						//echo ((($row['item_type'])=='m'?'Merchandising':(($row['item_type'])=='fs'?'Field Service')));
						if($row['item_type']=='m'){
							echo 'Merchandising';
						}/*else if($row['item_type']=='fs'){
							echo 'Field Service';
						}*/	
						
					?>
				  </td>
                  <td>
                  	<?php if($row['is_approve']=='yes'){ 
				  			echo 'Ongoing Process..';
						  }else{
							echo 'Pending';  
						  }
					?>	  
                  </td>
                  <td>
                  	<?php if($row['is_approve']=='no'){  ?>
                  		<a class="btn btn-danger" onclick="deleteItem('<?php echo $row['item_id']; ?>')">
							<span class="icon icon-trash"></span>
						</a>
						<a href="#" class="btn btn-info" onclick="editItem('<?php echo $row['so_number'] ?>','<?php echo $row['item_number'] ?>','<?php echo $row['qty'] ?>','<?php echo $row['unit_price'] ?>','<?php echo $row['panel_desc'] ?>','<?php echo $row['lcf'] ?>')">
							<span class="icon icon-pencil"></span>
						</a>
                  	<?php }else if($row['item_type']=='m'&&$row['dr_input']==''){
					?>
							<a class="btn btn-danger" onclick="deleteItem('<?php echo $row['item_id']; ?>')">
								<span class="icon icon-trash"></span>
							</a> 
					<?php
						  }
					?>      
                  </td>
                </tr>
                
                
               <?php
						}
					}
			   ?>
             </tbody>
            </table>
              
        </div>
      </div>
		<div id="updateModal" class="modal hide">
            <div class="modal-header">
                <h3>UPDATE ITEM</h3>
            </div>
            <div class="modal-body">
                <form action="#" method="post" class="form-horizontal updateform" >
					<div class="control-group">
					  <label class="control-label">SO NUMBER:</label>
					  <div class="controls">
						<input type="text" id="mdl_sonum" name="mdl_sonum" class="span3"  readonly/>
						</div>
					</div>
					<div class="control-group">
						<label class="control-label">ITEM NUMBER</label>
						<div class="controls">
							<input type="text" id="mdl_item_num" name="mdl_item_num" class="span3" readonly />
							<p id="error1"></p>
						</div>
					</div>
				    <div class="control-group">
						<label class="control-label">LCF</label>
						<div class="controls">
						<label>
							  <input type="radio" name="mdl_lcf" id="mdl_lcf" value="65"  class="span4 m-wrap"/>
							 65(8-12weeks)</label>
							<label>
							  <input type="radio" name="mdl_lcf" id="mdl_lcf" value="72" class="span4 m-wrap" />
							  72(4-6weeks)</label>
							<label>
							  <input type="radio" name="mdl_lcf" id="mdl_lcf" value="70" class="span4 m-wrap" />
							  70(8-12weeks)</label>
							<label>
							  <input type="radio" name="mdl_lcf" id="mdl_lcf" value="75" class="span4 m-wrap" />
							  75(16-18weeks)</label>  
							<label>
							  <input type="radio" name="mdl_lcf" id="mdl_lcf" value="78" class="span4 m-wrap" />
							  78(4-6weeks)</label>
							<label>
							  <input type="radio" name="mdl_lcf" id="mdl_lcf" value="79" class="span4 m-wrap" />
							  79(16-18weeks)</label>
							  <label>
							  <input type="radio" name="mdl_lcf" id="mdl_lcf" value="80" class="span4 m-wrap" />
							  80(12 weeks)</label>
							  <label>
							  <input type="radio" name="mdl_lcf" id="mdl_lcf" value="81" class="span4 m-wrap" />
							  81(14-16)</label>
							<label>
							  <input type="radio" name="mdl_lcf" id="mdl_lcf" value="85" class="span4 m-wrap" />
							  85(4-6weeks)</label>	
							  <label>
							<input type="radio" name="mdl_lcf" id="mdl_lcf" value="92" class="span4 m-wrap" />
								92(4-6weeks)</label> 
							<input type="radio" name="mdl_lcf" id="mdl_lcf" value="95" class="span4 m-wrap" />
								95(2-3weeks)</label> 		
					  </div>
					</div>
              
					
					<div class="control-group">
					  <label class="control-label">PANEL DESCRIPTION</label>
					  <div class="controls">
						<input type="text" id="mdl_desc" name="mdl_desc" class="span12"  />
					  </div>
					</div>
					<div class="control-group">
					  <label class="control-label">QUANTITY</label>
					  <div class="controls">
							<input type="number" id="mdl_qty" name="mdl_qty" class="span4"  />
					  </div>
					</div>
					<div class="control-group"> 
					  <label class="control-label">UNIT PRICE</label>
					  <div class="controls">
							<input type="number" id="mdl_price" name="mdl_price" class="span4"  />
					  </div>
					</div>
				   
				</form>
            </div>
            <div class="modal-footer"> <a class="btn btn-primary" href="#" id="btn_update">Update</a> <a data-dismiss="modal" id="cancel" class="btn" href="#">Cancel</a> </div>
        </div>
		<div id="myModal" class="modal hide">
            <div class="modal-header">
                <h3>Confirmation</h3>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete this item?</p>
				<input type="hidden" id="itemid" />
            </div>
            <div class="modal-footer"> <a data-dismiss="modal" class="btn btn-primary" href="#" id="confirm">Confirm</a> <a data-dismiss="modal" id="cancel" class="btn" href="#">Cancel</a> </div>
        </div>

   
  </div>

                  
                  

      
    </div>
  </div>
</div>

   


<!--Footer-part-->

<div class="row-fluid">
  <div id="footer" class="span12"><a href="#">Fujihaya Electric  </a> </div>
</div>

<!--end-Footer-part-->

<script src="js/matrix.js"></script> 
<script src="js/matrix.tables.js"></script>
<script src="js/jquery.min.js"></script> 
<script src="js/jquery.ui.custom.js"></script> 
<script src="js/bootstrap.min.js"></script> 
<script src="js/jquery.uniform.js"></script> 
<script src="js/select2.min.js"></script> 
<script src="js/jquery.dataTables.min.js"></script> 
<script src="js/bootstrap.min.js"></script> 

<script>
	function deleteItem(item_id){
		//$('#items'+item_id).hide('slow');
		//var conf = confirm()
		$('#myModal').show();
		$('#itemid').val(item_id);
	}
	function editItem(so_number,itemnumber,qty,unit_price,panel_desc,lcf){
		$('#mdl_sonum').val(so_number);
		$('#mdl_item_num').val(itemnumber);
		$('#mdl_desc').val(panel_desc);
		$('#mdl_qty').val(qty);
		$('#mdl_price').val(unit_price);
		$("input[type=radio]").prop('checked', false).uniform('refresh');;
		$("input[name=mdl_lcf][value=" + lcf + "]").prop('checked', true).uniform('refresh');
		$('#updateModal').modal()
	}
	$(document).ready(function(){
		
			autonum(function(data){
			item_num = $('#item_num').val((data*1)+1);
			//alert(data*1)
		},$('#sonum').val());
		$('#cancel').click(function(){
			$('#myModal').hide();
		})
		$('#confirm').click(function(){
			var itemid = $('#itemid').val();
			$.ajax({
				type:'post',
				url:'process/delete_item.php',
				data:{itemid:itemid},
				success:function(data){
					if(data==1){
						//location.reload(true);
						$('#items'+itemid).hide('slow');
						$('#myModal').hide();
					}
				}
			})
			
		})
		$('#upload_file').click(function(){
			var sonum = $('#sonum').val();
			var item_file = $('#item_file').val().split('.').pop().toLowerCase();
			var csv_file = $('#item_file').val();
			if($.inArray(item_file, ['csv']) == -1) {
				alert('invalid file!');
			}else{
				var file_data = $('#item_file').prop('files')[0];
				var form_data = new FormData();                  
				form_data.append('file_data', file_data);
				form_data.append('sonum', sonum);
				$.ajax({
						type:'post',
						url:'process/readCsv.php',
						contentType:false,
						processData: false,
						cache: false,
						data:form_data,
						success:function(data){
							if(data.charAt(0)==1){
								alert("Successfully Added!");
								location.reload(true);
							}else if(data==2){
								alert("Invalid so number in files!");
								$('#upload_file').removeAttr("disabled","disabled");
								$('#upload_file').html("UPLOAD FILE");
							}else if(data.charAt(0)==3){
								alert("Existing item number!");
								$('#upload_file').removeAttr("disabled","disabled");
								$('#upload_file').html("UPLOAD FILE");
							}
						},
						beforeSend:function(){
							$('#upload_file').attr("disabled","disabled");
							$('#upload_file').html("Reading....");
						}
					})
			}
		})
		$('#save').click(function(){
			var sonum = $('#sonum').val();
			var item_num = $('#item_num').val();
			var desc = $('#desc').val();
			var item_qty = $('#item_qty').val();
			var unit_price = $('#unit_price').val();
			var lcf = $('#lcf').val();
			var lt = $('#lt').val();
			if(item_num==""||item_num==0||desc==""||desc==0||item_qty==""||item_qty==0||unit_price==""||unit_price==0){
				$('#errorlogs').css({'font-style':'italic','color':'red'});
				$('#errorlogs').html("Please complete the form!");
			}else if(item_num=="NaN"){
				alert("Invalid Input!");
			}else{
				//alert($('input[name="radios"]:checked').val());
				$('#save').html("Loading");
				$('#save').attr('disabled','disabled');
				if($('input[name="radios"]').is(':checked')){
					var item_type = $('input[name="radios"]:checked').val();
					$.ajax({
						type:'post',
						url:'process/insertMockUp.php',
						data:{sonum:sonum,item_num:item_num,desc:desc,item_qty:item_qty,unit_price:unit_price,unit_price:unit_price,lcf:lcf,item_type:item_type,lt:lt},
						success:function(data){
							if(data==1){
								location.reload(true);
							}else{
								alert(data);
							}
						}
							
					})
				}else{
					checkItemEntry(function(data){
						if(data==1){
							alert("Item number was already exist!");
						}else{
							$.ajax({
								type:'post',
								url:'process/insertItem.php',
								data:{sonum:sonum,item_num:item_num,desc:desc,item_qty:item_qty,unit_price:unit_price,unit_price:unit_price,lcf:lcf},
								success:function(data){
									if(data==1){
										location.reload(true);
									}
								}
							})
						}
						
					},sonum,item_num)
					
				}
				
				
			}
			
		})
	
		$('#item_num').focusout(function(){
			var sonum = $('#sonum').val();
			var item_num = $('#item_num').val();
			$.ajax({
				type:"POST",
				url:"process/checkItem.php",
				data:{sonum:sonum,item_num:item_num},
				success:function(data){
					if(item_num==""||item_num==0||desc==""||desc==0||item_qty==""||item_qty==0||unit_price==""||unit_price==0){
						$('#errorlogs').css({'font-style':'italic','color':'red'});
						$('#errorlogs').html("Please complete the form!");
					}
					else if(item_num==data){
						if($('#mockup').is(':checked')){
							$("#error1").html("");
							$('#save').removeAttr('disabled');
						}else{
							$('#error1').css({'font-style':'italic','color':'red'});
							$("#error1").html("Item # number was already exist!");
							$('#save').attr('disabled','disabled');
						}
					}else{
						$("#error1").html("");
						$('#save').removeAttr('disabled');
					}
				}
			})
		})
		
		
		function autonum(callback,so){
			$.ajax({
				type:'post',
				url:'process/getLastItem.php',
				data:{so:so},
				success:function(data){
					callback(data)
				}
			})
		}
		function checkItemEntry(callback,sonum,item_number){
			$.ajax({
					type:"POST",
					url:"process/check_item.php",
					data:{sonum:sonum,item_number:item_number},
					success:function(data){
						callback(data);
					}
				})	
		}
		
		$('#btn_update').click(function(){
			$.ajax({
				  type:"POST",
				  url:"process/itemEdited.php",
				  data:$('.updateform').serializeArray(),
				  success:function(data){
					  if(data*1==1){
						  alert("Successfully Updated");
						  $('#updateModal').modal('toggle');
					  }else{
						  alert("Please complete the form");
					  }
				  }
			})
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
