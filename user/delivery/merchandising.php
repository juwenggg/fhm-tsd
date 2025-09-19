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
<style>.table tbody tr:hover td, .table tbody tr:hover th {
    background-color: #eeeeea;
}</style>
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
          <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
            <h5>SELECT SALES ORDER</h5>
          </div>
          <div class="widget-content">
			<form action="" method="post" class="form-horizontal" >
                <div class="control-group">
                  <label class="control-label">SELECT SO NUMBER :</label>
                  <div class="controls">
                    <select name="so_number" id="so_number" class="span4">
                    	<option value="">----------------------------------</option>
                    
                    <?php
						$sql_getSo = "
										SELECT
											i.`so_number`
										FROM
											merchandising m
										LEFT JOIN
											item i 
										ON
											m.`item_id` = i.`item_id`
										WHERE 
											m.`is_dr` = 'no'
										GROUP BY	
											i.so_number
							";
						$result = mysqli_query($con,$sql_getSo);
						if(mysqli_num_rows($result)>0){
							while($row = mysqli_fetch_assoc($result)){
					?>
                        	<option value="<?php  echo $row['so_number']; ?>"><?php echo $row['so_number']; ?></option>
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
                    <span class="add-on bg_lg"></span><input type="text" id="project_name" name="project_name" readonly />
                  </div>
                </div>
                 <div class="control-group">
                  <label class="control-label">CUSTOMER NAME</label>
                  <div class="controls">
                    <span class="add-on bg_lg"></span><input type="text" id="cust_name" name="cust_name" readonly />
                  </div>
                </div>
            </form>
		  </div>
        </div>
        <div class="widget-box">
          <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
            <h5>ITEM LIST</h5>
          </div>
          <div class="widget-content">
			<table class="table table-bordered table-striped">
                  <thead>
                    <tr>
                      <th></th>
                      <th>SO NUMBER</th>
					  <th>ITEM NUMBER</th>
					  <th>CUSTOMER NAME</th>
					  <th>PROJECT NAME</th>
					  <th>ITEM QUANTITY</th>
					  <th style="background-color:#87D37C;color:white">QTY RECEIVED</th>
					 </tr>
                  </thead>
                   <tbody id="dr_result">
								
                   </tbody>
                 </table>
		  
		  </div>
        </div>
      </div>
      <div class="span4 ">
        <div class="widget-box">
          <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
            <h5>DELIVERY RECEIPT</h5>
          </div>
          <div class="widget-content">
		    <form id="dr_form">
			<div class="control-group">
              <label class="control-label">DR NUMBER</label>
              <div class="controls">
                <input type="text" name="dr_num" id="dr_num"  class="span12">
              </div>
            </div>
            <div class="control-group">
              <label class="control-label">DR DATE</label>
              <div class="controls">
                <input type="date" id="dr_date">
              </div>
            </div>
			<input type="button" name="selectall" id="selectall" value="Select All" class="btn" >
            <input type="button" name="desselectall" id="desselectall" value="Desselect All" class="btn" >
            <div class="form-actions">
              <button type="button" id="btn_save" class="btn btn-success" >Confirm</button>
            </div>
			</form>

		  
		  
		  
		  </div>
        </div>
      </div>
    </div>
	<div id="myAlert" class="modal hide">
        <div class="modal-header">
            <button data-dismiss="modal" class="close" type="button">×</button>
            <h3>Confirmation</h3>
        </div>
        <div class="modal-body">
            <h5><strong>DR NUMBER : </strong><span id="dr_txt"></span></h5>
			<table id="selected_item" class="table table-bordered table-striped">
                  <thead>
                    <tr>
					  <th>TRANSACTION ID</th>
                      <th>SO NUMBER</th>
					  <th>ITEM NUMBER</th>
					  <th>TOTAL RECEIVED</th>
					 </tr>
                  </thead>
                   <tbody id="item_selected">
				   </tbody>
			</table>
			<table class="table table-bordered table-striped">
                  <thead>
                    <tr>
                      <th><h5><strong>TOTAL :</strong></h5></th>
					  <th><strong><h5 id="sum_items"></h5></strong></th>
					 </tr>
                  </thead>
            </table>
        </div>
        <div class="modal-footer"> 
			<a data-dismiss="modal" class="btn btn-primary" id="btn_submit" href="#">Submit</a> 
			<a data-dismiss="modal" class="btn close" href="#">Cancel</a> 
		</div>
    </div>
       

  </div>
  
</div>
<!--End-breadcrumbs-->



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
	$(document).ready(function(){
		$("#so_number").change(function(){
			var sonum = $("#so_number").val();
			$.ajax({
				type:"POST",
				url:"process/selectProject.php",
				data:{sonum:sonum},
				dataType:"json",
				success:function(data){
					$('#project_name').val(data.project);
					$('#cust_name').val(data.customer);
				}
			})
			$.ajax({
				type:"POST",
				url:"process/merchandising_item.php",
				data:{sonum:sonum},
				success:function(data){
					$('#dr_result').html(data);
				}
			})
			
		})
		var so = $('#so_number').val();
		var total_selected = 0;
		$('.close').click(function(){
			$('#myAlert').hide();
			$('#btn_save').removeAttr("disabled");
		})
		//$('#dr_result').load('load_forDr.php')
		$('#selectall').click(function(){
			$('input:checkbox').prop('checked',true);
		})
		
		$('#desselectall').click(function(){
			$('input:checkbox').removeAttr('checked','checked');
		})
		
		$('#btn_save').click(function(){
			$(this).attr("disabled","disabled");
			var isinput = false;
			var total = 0;
			var dr_num = $('#dr_num').val();
			$('#item_selected').html("");
			$('#dr_form input').each(function(){
				if($(this).val()==''){
					isinput = true;
				}
			})
			if(isinput){
				alert("Please complete the form!");
				$(this).removeAttr("disabled");
			}else if(!$('input:checkbox').is(':checked')){
				alert("Please select item!");
				$(this).removeAttr("disabled");
			}else{
				getDr(function(data){
						if(dr_num==data*1){
							alert("DR number was already exist!");
							$('#btn_save').removeAttr("disabled");
						}else{
							$('#myAlert').show();
							$('#itemid:checked').each(function(){
								
								var td_data = '<tr>'+
										'<td>'+$(this).val()+'</td>'+
										'<td>'+$(this).parent().parent().children().eq(1).html()+'</td>'+
										'<td>'+$(this).parent().parent().children().eq(2).html()+'</td>'+
										'<td>'+$(this).parent().parent().children().eq(6).html()+'</td>'+
										'</tr>';
								$('#item_selected').append(td_data);
							})
							$('#selected_item tr td:nth-child(3)').each(function(){
								
								total +=parseFloat($(this).html().replace(",",""));
								
							})
							$('#dr_txt').html(dr_num);
							$('#sum_items').html(total);
						}
				},dr_num)
				
				
			}
		})
		$('#btn_submit').click(function(){
			$(this).attr("disabled","disable");
			var item_number = new Array();
			var qty = new Array();
			var so_number = new Array();
			var trans_id = new Array();
			var dr_number = $('#dr_txt').html() ;
			var today = $('#dr_date').val();
			$('#selected_item tr td:nth-child(1)').each(function(){
				trans_id.push($(this).html());
			})			
			$('#selected_item tr td:nth-child(2)').each(function(){
				so_number.push($(this).html());
			})
			$('#selected_item tr td:nth-child(3)').each(function(){
				item_number.push($(this).html());
			})
			$('#selected_item tr td:nth-child(4)').each(function(){
				qty.push($(this).html());
			})
			
			$.ajax({
				type:'post',
				url:'process/dr_merchandising.php',
				data:{'trans_id[]':trans_id,'item_number[]':item_number,'so_number[]':so_number,'qty[]':qty,dr_number:dr_number,today:today},
				success:function(data){
					if(data.charAt(0)==1){
						alert("Successfully Submitted!");
						$('#myAlert').hide();
						$('#btn_save').removeAttr('disabled');
						$('#itemid:checked').each(function(){
							$(this).parent().parent().children().hide();
						})
					}
				},beforeSend:function(){
					$(this).html("Submitting..");
				}					
			})
			
		})
		
		function getDr(callback,drnum){
			$.ajax({
				type:'post',
				url:'process/getDr.php',
				data:{drnum:drnum},
				cache: false,
				success:function(data){
					callback(data);
				}	
			})
		}
		function addCommas(nStr){
			nStr += '';
			x = nStr.split('.');
			x1 = x[0];
			x2 = x.length > 1 ? '.' + x[1] : '';
			var rgx = /(\d+)(\d{3})/;
			while (rgx.test(x1)) {
				x1 = x1.replace(rgx, '$1' + ',' + '$2');
			}
			return x1 + x2;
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
