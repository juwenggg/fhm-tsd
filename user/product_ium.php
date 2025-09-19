<?php
  session_start();
  include("../connection/connection.php");
  if(isset($_SESSION['username'])&&$_SESSION['department']=="tsd"){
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
<div id="content">
  <div id="content-header">
    <div id="breadcrumb"> <a href="#" title="Go to Home" class="tip-bottom"><i class="icon-home"></i> Home</a> <a href="#" class="current">Set Product Line And IUM</a> </div>
  </div>
  <div class="container-fluid">
    <hr>
   
    <div class="row-fluid">
      <div class="span8">
        <div class="widget-box">
          <div class="widget-title"> <span class="icon"> <i class="icon-plus-sign"></i> </span>
            <h5>SET PRODUCT LINE AND IUM </h5>
          </div>
          <div class="widget-content">
            <form action="" method="post" class="form-horizontal" >
                  <div class="control-group">
                  <label class="control-label">SELECT SO NUMBER :</label>
                      <div class="controls">
                            <select name="so_number" id="so_number" class="span2">
                                <option value="">----------------------------------</option>
                            
                            <?php
                                $sql_getSo = "SELECT i.so_number FROM item i LEFT JOIN so_number s ON i.so_number = s.so_number  WHERE i.prod_line IS NULL AND s.status = 'pending' AND i.`status` = 'pending' GROUP BY i.so_number";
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
            <br>
             	<table class="table table-bordered table-striped">
                <thead>
                  <tr>
					<th></th>
                    <th>SO NUMBER</th>
                    <th>ITEM NUMBER</th>
                    <th>QUANTITY</th>
                    <th>SECTION</th>
                    <th>LCF</th>
                    <th>PANEL DESCRIPTION</th>
                    <th>ENGINEER IN CHARGE</th>
                    <th>IUM</th>
                    <th>PRODUCT LINE</th>
                  </tr>
                </thead>
               
                 <tbody id="results">
                        
                 </tbody>
				<input type="button" name="selectall" id="selectall" value="Select All" class="btn" >
				<input type="button" name="desselectall" id="desselectall" value="Desselect All" class="btn" >
            
            </table>
          </div>
        </div>
      </div>
      <div class="span4">
        <div class="widget-box">
          <div class="widget-title"> <span class="icon"> <i class="icon-plus-sign"></i> </span>
            <h5>Add Product Line</h5>
          </div>
          <div class="widget-content">         
          	    <div class="control-group">
                  <label class="control-label">Product Line :</label>
                  <div class="controls">
                    <input type="text"  name="prod_line" id="prod_line" class="span11" />
                  </div>
                </div>
                <div class="form-actions">
                  <button type="button" class="btn btn-success" id="btn_addProd" name="btn_addProd">Save</button>
                 </div>
          </div>
      </div>
	   <div class="widget-box">
          <div class="widget-title"> <span class="icon"> <i class="icon-plus-sign"></i> </span>
            <h5>SELECT PRODUCT LINE / IUM</h5>
          </div>
          <div class="widget-content">         
							 <div class="control-group">
                              	<div class="controls">
                                	<select id="sel_prod_line"  class="span11">
                                    	<option value="0">-------------------------</option>
									   <?php
                                          $sql_getProject = "Select * from production_line ORDER BY prod_id * 1 DESC";
                                          $result1 = mysqli_query($con,$sql_getProject);
                                          if(mysqli_num_rows($result)>0){
                                              while($row1 = mysqli_fetch_assoc($result1)){
                                      ?>
                                          <option value="<?php echo $row1['prod_line'] ?>"><?php echo $row1['prod_line'] ?></option>
                                       <?php
                                              }
                                          }
                                       ?>  
                                         
                                  </select>
                                </div>
                                <div class="controls">
                                	<input type="text" id="ium" class="span11" placeholder="IUM.." />
                                </div>
                                 <button type="button" class="btn btn-success" id="btn_details">Save Details</button>
                              </div>
          </div>
      </div>
	  <div class="widget-box">
          <div class="widget-title"> <span class="icon"> <i class="icon-plus-sign"></i> </span>
            <h5>EDIT PRODUCT LIME / IUM</h5>
          </div>
          <div class="widget-content">         
			<div class="control-group">
                  <label class="control-label">SELECT SO NUMBER :</label>
                      <div class="controls">
                            <select id="so_number_edit" class="span12">
                                <option value="">----------------------------------</option>
                            
                            <?php
                                $sql_getSo = "
											SELECT 
											  i.so_number 
											FROM
											  item i 
											  LEFT JOIN so_number s 
												ON i.so_number = s.so_number 
											WHERE i.prod_line <> '' 
											  AND s.status = 'pending' AND i.`status` = 'pending'
											GROUP BY i.so_number 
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
                    <span class="add-on bg_lg"></span><input type="text" id="project_name_edit" name="project_name" readonly />
                  </div>
                </div>
                 <div class="control-group">
                  <label class="control-label">CUSTOMER NAME</label>
                  <div class="controls">
                    <span class="add-on bg_lg"></span><input type="text" id="cust_name_edit" name="cust_name_edit" readonly />
                  </div>
                </div>
							<div class="control-group">
                              	<div class="controls">
                                	<select id="sel_prod_line_edit"  class="span11">
                                    	<option value="0">-------------------------</option>
									   <?php
                                          $sql_getProject = "Select * from production_line ORDER BY prod_id * 1 DESC";
                                          $result1 = mysqli_query($con,$sql_getProject);
                                          if(mysqli_num_rows($result)>0){
                                              while($row1 = mysqli_fetch_assoc($result1)){
                                      ?>
                                          <option value="<?php echo $row1['prod_line'] ?>"><?php echo $row1['prod_line'] ?></option>
                                       <?php
                                              }
                                          }
                                       ?>  
                                         
                                  </select>
                                </div>
                                <div class="controls">
                                	<input type="text" id="ium_edit" class="span11" placeholder="IUM.." />
                                </div>
                                 <button type="button" class="btn btn-info" id="btn_update_details">Update Details</button>
                              </div>
          </div>
      </div>
    </div>
  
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
<script src="js/matrix.js"></script> 
<script src="js/matrix.tables.js"></script>
<script>
	$(document).ready(function(){
		$('#selectall').click(function(){
			$('input:checkbox').attr('checked','checked');
		})
		$('#desselectall').click(function(){
			$('input:checkbox').removeAttr('checked','checked');
		})
		function checkProd(callback,prod_line){
			$.ajax({
			  type:'post',
			  url:'process/checkProd.php',
			  data:{prod_line:prod_line},
			  cache: false,
			  success:function(data){
				  callback(data);
			  }	
		  })
		}
		$('#btn_details').click(function(e){
			var prod_line = $('#sel_prod_line').val();
			var ium = $('#ium').val();
			var myCheckboxes = new Array();
		
			$("input:checked").each(function() {
					myCheckboxes.push(($(this).val()));
			});
			if(prod_line==0){
				alert("Please select product line!");
			}else if(ium==""){
				alert("Please input the ium");
			}else if(!$('input:checkbox').is(':checked')){
				alert("Please select item!");
			}else{
				var c = confirm("Confirm ?")
				if(c==true){
					$.ajax({
						type:"POST",
						url:"process/update_details.php",
						data:{prod_line:prod_line,ium:ium,myCheckboxes:myCheckboxes},
						success:function(data){
							if(data.charAt(0)==1){
								$('#btn_details').removeAttr('disabled');
								$('#btn_details').val("Save Details")
								alert("Successfully Updated!");
								$('#so_number').change();
							}else{
								alert(data)
							}
							$("input:checked").closest('tr').remove();
						},
						beforeSend:function(){
							$('#btn_details').attr('disabled','disabled');
							$('#btn_details').val("UPDATING....")
						}
						
					})
				}
			}
		})
		$('#btn_addProd').click(function(){
			var prod_line = $('#prod_line').val();
			if(prod_line==""||prod_line==0){
				alert('Please type the Production Line');
			}else{
				checkProd(function(data){
					if(prod_line.toUpperCase()==data){
						alert("Already Exist!")
					}else{
						$.ajax({
							type:"POST",
							url:"process/insert_production.php",
							data:{prod_line:prod_line},
							success:function(data){
								if(data){
									alert("Successfully Submitted");
									$('#prod_line').val("");
								}
							}
						})
						
					}
				},prod_line)
				
			}
		})
		
		$("#so_number").change(function(){
			var so_number = $("#so_number").val();
			$('#btn_details').removeAttr('disabled','disabled');
			$('#btn_update_details').attr('disabled','disabled');
			$('#results').html("")
			$.ajax({
				type:"POST",
				url:"setProdIum.php",
				data:{so_number:so_number},
				success:function(data){
					if(data==0){
						$('#error500').show();
					}else{
						$('#results').html("");
						$('#results').append(data);
						$('#error500').hide();
					}
				
				}
			})
			
		})
		$("#so_number").change(function(){
			sonum = $("#so_number").val();
			$('#btn_details').removeAttr('disabled','disabled');
			$('#btn_update_details').attr('disabled','disabled');
			$('#btn_submit').removeAttr('disabled','disabled');
			$('#results').html("");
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
			
		})
		$("#so_number_edit").change(function(){
			sonum = $("#so_number_edit").val();
			$('#btn_details').attr('disabled','disabled');
			$('#btn_update_details').removeAttr('disabled','disabled');
			$.ajax({
				type:"POST",
				url:"process/selectProject.php",
				data:{sonum:sonum},
				dataType:"json",
				success:function(data){
					$('#project_name_edit').val(data.project);
					$('#cust_name_edit').val(data.customer);
				}
			})
		})
		$("#so_number_edit").change(function(){
			var so_number = $("#so_number_edit").val();
			$('#btn_details').attr('disabled','disabled');
			$('#btn_update_details').removeAttr('disabled','disabled');
			$('#results').html("")
			$.ajax({
				type:"POST",
				url:"getDetails.php",
				data:{so_number:so_number},
				success:function(data){
					if(data==0){
					}else{
						$('#results').html("");
						$('#results').append(data);
					}
				
				}
			})
			
		})
		$('#btn_update_details').click(function(e){
			var prod_line = $('#sel_prod_line_edit').val();
			var ium = $('#ium_edit').val();
			var myCheckboxes = new Array();
		
			$("input:checked").each(function() {
					myCheckboxes.push(($(this).val()));
			});
			if(prod_line==0){
				alert("Please select product line!");
			}else if(ium==""){
				alert("Please input the ium");
			}else if(!$('input:checkbox').is(':checked')){
				alert("Please select item!");
			}else{
				var c = confirm("Confirm ?")
				if(c==true){
					$.ajax({
						type:"POST",
						url:"process/edit_details.php",
						data:{prod_line:prod_line,ium:ium,myCheckboxes:myCheckboxes},
						success:function(data){
							if(data.charAt(0)==1){
								$('#btn_details').removeAttr('disabled');
								$('#btn_details').val("Update Details")
								alert("Successfully Updated!");
								$('#so_number_edit').change();
							}else{
								alert(data)
							}
							$("input:checked").closest('tr').remove();
						},
						beforeSend:function(){
							$('#btn_details').attr('disabled','disabled');
							$('#btn_details').val("UPDATING....")
						}
						
					})
				}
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
