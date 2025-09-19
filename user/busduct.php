<?php
  session_start();
  include("../connection/connection.php");
  if(isset($_SESSION['username'])&&$_SESSION['department']=="admin"){
	  include("include/cookie.php");
	  function __autoload($class_name){
		include 'class.'.$class_name.'.php';
			
	  }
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
<div id="content">

	<div id="content-header">
		<?php include("include/home.php")?>
    </div>
	<div class="container-fluid">
		 <div class="row-fluid">
		  <div class="span6">
			<div class="widget-box">
			  <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
				<h5>Add Busduct</h5>
			  </div>
			  <div class="widget-content">
				<form action="#" class="busduct-form">
					<div class="control-group">
					  <label class="control-label">SO NUMBER :</label>
					  <div class="controls">
					    <input type="hidden" name="so_id"  id="so_id" class="span11" />
						<input type="text" name="so_number"  id="so_number" class="span11" />
					  </div>
					</div>
					<div class="control-group">
					  <label class="control-label">Customer Name</label>
					  <div class="controls">
						<select name="customer" id="customer">
					   <?php
							$sql_getProject = "Select * from customer ORDER BY cust_id *1 DESC ";
							$result = mysqli_query($con,$sql_getProject);
							if(mysqli_num_rows($result)>0){
								while($row = mysqli_fetch_assoc($result)){
						?>
							<option value="<?php echo $row['cust_id'] ?>"><?php echo $row['cust_name'] ?></option>
						   <?php
								}
							}
						   ?> 
						</select>
					  </div>
					</div>
					<div class="control-group">
					  <label class="control-label">Project Name</label>
					  <div class="controls">
					  
						<select name="project" id="project" >
						<?php
							$sql_getProject = "Select * from project order by project_id *1 DESC ";
							$result = mysqli_query($con,$sql_getProject);
							if(mysqli_num_rows($result)>0){
								while($row = mysqli_fetch_assoc($result)){
						?>
								<option value="<?php echo $row['project_id']; ?>"><?php echo $row['project_name']; ?></option>
						<?php
									
								}
								
							}
					  ?>
						</select>
					  </div>
					</div>
					<div class="control-group">
					  <label class="control-label">SO DATE</label>
					  <div class="controls">
						<input type="date" name="so_date" id="so_date" />
					  </div>
					</div>
					
					<div class="form-actions">
					  <button type="button" id="btnsave" class="btn btn-success">Save</button>
					  <button type="button" id="btnupdate" class="btn btn-info" disabled>Update</button>
					</div>
				  </form>

			  </div>
			</div>
		  </div>
		  <div class="span6">
			<div class="widget-box">
			  <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
				<h5>View/Delete Amount</h5>
			  </div>
			  <div class="widget-content" id="dlt_amt">
				
			  </div>
			</div>
		  </div>
		</div>
		
		<div class="row-fluid">
		  <div class="span12">
			<div class="widget-box">
			  <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
				<h5>NEW</h5>
			  </div>
			  <div class="widget-content">
				<form action="#" class="ordered_form">
					<div class="control-group">
					  <div class="controls">
					    <input type="text" name="po_number" id="po_number" placeholder="PO NUMBER"  class="tip-top span4 " data-original-title="PO NUMBER">
						<input type="date" name="etd" id="etd" placeholder="Estimated delivery date" class="tip-top span4 " data-original-title="Estimated delivery date">
						<input class="tip-top span4" name="date_ordered" id="date_ordered" type="date" id="date_ordered" name="date_ordered" data-original-title="Date Ordered">
					
					  </div>
					</div>	
					
					<div class="form-actions">
						  <input type="button" id="btn_ordered" name="btn_ordered" class="btn btn-info span3" value="ORDERED">
					</div>
				</form>
				<div id="new_b" style="margin:20px 0 0 0;">
				</div>
					

			  </div>
			</div>
		  </div>
		</div>
		
		<div class="row-fluid">
		  <div class="span12">
			<div class="widget-box">
			  <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
				<h5>ORDERED LIST</h5>
			  </div>
			  <div class="widget-content">
				<div id="ordered_list">
				</div>
			  </div>
			</div>
		  </div>
		</div>
		
		<div id="myModal" class="modal hide">
			<div class="modal-header">
                <button data-dismiss="modal" class="close" type="button">×</button>
                <h3>Add Amount</h3>
              </div>
              <div class="modal-body">
					<form action="#" class="busduct_itemamount">
					<div class="control-group">
					  <label class="control-label">AMOUNT</label>
					  <div class="controls">
						<input type="hidden" name="b_id"  id="b_id"  />
						<input type="text" name="b_amount"  id="b_amount"  />
					  </div>
					</div>
					<div class="control-group">
					  <label class="control-label">TESTING AND COMMISIONING</label>
					  <div class="controls">
						<input type="text" name="b_tac" id="b_tac" />
					  </div>
					</div>
					<div class="control-group">
					  <label class="control-label">BONDS / OTHERS</label>
					  <div class="controls">
						<input type="text" name="b_others" id="b_others" />
					  </div>
					</div>
					
					<div class="form-actions">
					  <button type="button" id="btadditem" class="btn btn-success">ADD ITEM</button>
					</div>
				  </form>
              </div>
       </div>
	   <div id="modal-editorder" class="modal hide">
			<div class="modal-header">
                <button data-dismiss="modal" class="close" type="button">×</button>
                <h3>Add Amount</h3>
              </div>
              <div class="modal-body">
					<form action="#" class="form_updateorder">
					<div class="control-group">
					  <label class="control-label">PO NUMBER</label>
					  <div class="controls">
						<input type="hidden" name="order_id"  id="order_id"  />
						<input type="text" name="o_ponum"  id="o_ponum"  />
					  </div>
					</div>
					<div class="control-group">
					  <label class="control-label">ESITMATED DELIVERY DATE</label>
					  <div class="controls">
						<input type="date" name="o_etd" id="o_etd" />
					  </div>
					</div>
					<div class="control-group">
					  <label class="control-label">DATE ORDERED</label>
					  <div class="controls">
						<input type="date" name="o_do" id="o_do" />
					  </div>
					</div>
					
					<div class="form-actions">
					  <button type="button" id="btn_updateordered" class="btn btn-success">UPDATE ORDERED</button>
					</div>
				  </form>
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
<script>
function addAmount(busductid){
	$('#b_id').val(busductid);
	$('#myModal').modal('show');
}
function editSoDetails(busduct_id,so_number,cust_id,project_id,so_date){
	$('#so_number').attr('readonly','readonly');
	$('#so_id').val(busduct_id);
	$('#so_number').val(so_number);
	$('#customer').select2('data', {id: cust_id}).change();
	$('#project').select2('data', {id: project_id}).change();
	$('#so_date').val(so_date)
	 $("html, body").animate({
        scrollTop: 0
    }, 1000); 
	$('#btnupdate').removeAttr('disabled');
	$('#btnsave').attr('disabled','disabled');
}
function deleteBusduct(bid){
	var conf = confirm("Are you sure you want to delete this busduct?");
	if(conf){
		$.ajax({
			type:'post',
			url:'process/busduct.php',
			data:{process:4,bid:bid},
			success:function(data){
				if(data==1){
					alert("Successfully Deleted!");
					$('#bdnew'+bid).hide();
				}
			} 
		})
		
	}
	
}
function viewAmount(bid){
	
	$("html, body").animate({
        scrollTop: 0
    }, 1000); 
	$('#dlt_amt').load('busduct_list.php?bid_id=' +bid);
	
	
}
function deleteItem(bitm){
	var conf = confirm("Are you sure you want to delete this item?");
	if(conf){
		$.ajax({
			type:'post',
			url:'process/busduct.php',
			data:{bitm:bitm,process:6},
			success:function(data){
				if(data==1){
					$('#new_b').load('new_busduct.php');
					alert("Successfully Deleted!");
					$('#trdeletion'+bitm).hide();
				}
				
			} 
		})
		
	}
}
function backToNew(bid){
	var conf = confirm("Are you sure you want to back to new status?");
	if(conf){
		
		$.ajax({
			type:'post',
			url:'process/busduct.php',
			data:{bid:bid,process:9},
			success:function(data){
				if(data==1){
					alert("Successfully Updated!");
					$('#new_b').html('');
					$('#new_b').load('new_busduct.php');
					$('#trordered'+bid).hide();
				}else{
					alert('Something went wrong!');
				}
				
			
			} 
		})
	}
}
function editOrdered(bid){
	$('#order_id').val(bid);
	$('#o_ponum').val($('#trordered'+bid).children().eq(5).html());
	$('#o_do').val($('#trordered'+bid).children().eq(6).html());
	$('#o_etd').val($('#trordered'+bid).children().eq(7).html());
	$('#modal-editorder').modal('show');
}	
/*
function backToOrdered(bid){
	var conf = confirm("Are you sure you want to back to ordered status?");
	if(conf){
		$.ajax({
			type:'post',
			url:'process/busduct.php',
			data:{bid:bid,process:7},
			success:function(data){
				if(data==1){
					alert("Successfully Updated!");
					$('#trdelivered'+bid).hide();
				}
			} 
		})
	}
}

*/
$(document).ready(function(){
	
	
	$('#ordered_list').load('b_orderedlist.php');
	$('#new_b').load('new_busduct.php');
	
	
	$('#btnsave').click(function(){
		if($('#so_number').val()==""){
			alert("Please complete the form!");
		}else if($('#so_date').val()==""){
			alert("Please complete the form!");
		}else{
			$.ajax({
				type:'post',
				url:'process/busduct.php',
				data: $(".busduct-form").serialize()+'&process=' +1,
				success:function(data){
					if(data==1){
						alert("Successfully Added!");
						$('#new_b').html('');
						$('#new_b').load('new_busduct.php');	
					}else{
						alert("Invalid Data!");
					}
				} 
			})
		}
	})
	
	$('#btnupdate').click(function(){
		if($('#so_number').val()==""){
			alert("Please complete the form!");
		}else if($('#so_date').val()==""){
			alert("Please complete the form!");
		}else{
			$.ajax({
				type:'post',
				url:'process/busduct.php',
				data: $(".busduct-form").serialize()+'&process=' +3,
				success:function(data){
					if(data==1){
						alert("Successfully Updated!");
						$('#new_b').html('');
						$('#new_b').load('new_busduct.php');
						$('#btnsave').removeAttr('disabled');
						$('#so_number').removeAttr('readonly');
						$('#btnupdate').attr('disabled','disabled');								
					}else{
						alert("Invalid Data!");
					}
				} 
			})
		}
		
	})
	$('#btadditem').click(function(){
		var amount = $('#bdnew'+$('#b_id').val()).children().eq(5).html().replace(',','')*1;
		var tac = $('#bdnew'+$('#b_id').val()).children().eq(6).html().replace(',','')*1;
		var others = $('#bdnew'+$('#b_id').val()).children().eq(7).html().replace(',','')*1;
		if($('#b_id').val()==''||$('#b_amount').val()==''){
			alert("Please add the amount");
		}else if(isNaN($('#b_amount').val())||isNaN($('#b_tac').val())||isNaN($('#b_others').val())){
			alert("Invalid Amount!");
		}else{
			$.ajax({
				type:'post',
				url:'process/busduct.php',
				data: $(".busduct_itemamount").serialize()+'&process=' +5,
				success:function(data){
					if(data==1){
						$('#myModal').modal('toggle');
						alert("Successfully Added!");
						$('#new_b').load('new_busduct.php');
						$('#bdnew'+$('#b_id').val()).children().eq(5).html(+amount+ +$('#b_amount').val())
						$('#bdnew'+$('#b_id').val()).children().eq(6).html(+tac+ +$('#b_tac').val())
						$('#bdnew'+$('#b_id').val()).children().eq(7).html(+others+ +$('#b_others').val())
					}else{
						alert("Invalid Data!");
					}
					
				} 
			})
			
		}
		
		
	})
	$('#btn_ordered').click(function(){
			var isnull = false;
			$('.ordered_form input').each(function(){
				if($(this).val()==''){
					isnull = true;
				}
			})
			var po_number = $('#po_number').val();
			var etd = $('#etd').val();
			var date_ordered = $('#date_ordered').val();
			var myCheckboxes = new Array();
			$("#check:checked").each(function() {
					myCheckboxes.push(($(this).val()));
			});
			  if(myCheckboxes.length<1){
				alert("Please select item!");
			  }else if(isnull){
				  alert("Please complete the form");
			  }else{
				 $.ajax({
					type:'post',
					url:'process/busduct.php',
					data:{myCheckboxes:myCheckboxes,po_number:po_number,etd:etd,date_ordered:date_ordered,process:7},
					success:function(data){
						if(data.charAt(0)==1){
							alert("Successfully Ordered!");
							$('#new_b').html('');
							$('#new_b').load('new_busduct.php');
							$('#ordered_list').load('b_orderedlist.php');
						}else{
							alert("Already Exist!");
						}
					} 
				})
			 }
	})
	$('#btn_updateordered').click(function(){
		var isempty = false;
		$('.form_updateorder input').each(function(){
			if($(this).val()==''){
				isempty = true;
			}
		})
		
		if(isempty){
			alert("Please complete the form!");
		}else{
			$.ajax({
				type:'post',
				url:'process/busduct.php',
				data: $(".form_updateorder").serialize()+'&process=' +8,
				success:function(data){
					if(data==1){
						$('#modal-editorder').modal('toggle');
						alert("Successfully Updated!");
						$('#trordered'+$('#order_id').val()).children().eq(5).html($('#o_ponum').val())
						$('#trordered'+$('#order_id').val()).children().eq(6).html($('#o_etd').val())
						$('#trordered'+$('#order_id').val()).children().eq(7).html($('#o_do').val())
					}else{
						alert("Invalid Data!");
					}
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
