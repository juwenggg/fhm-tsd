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
  	<?php include("include/home.php")?>
  </div>
 <div class="container-fluid">
    <div class="row-fluid">
      <div class="span8">
        <div class="widget-box">
        
          <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
            <h5>Set Section</h5>
            		
          </div>
          <div class="widget-content">
				<form action="" method="post" class="form-horizontal" >
                <div class="control-group">
                  <label class="control-label">SELECT SO NUMBER :</label>
                  <div class="controls">
                    <select name="so_number" id="so_number" class="span2">
                    	<option value="">----------------------------------</option>
                    
                    <?php
						$sql_getSo = "SELECT i.so_number FROM item i LEFT JOIN so_number s ON i.so_number = s.so_number WHERE i.section is null and s.status = 'pending' and i.status = 'pending' group by i.so_number";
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
                </form>
			</div>
      
        <div class="widget-box">
          <div class="widget-title"> <span class="icon"> <i class="icon-th"></i> </span>
            <h5>LIST OF ITEMS</h5>
          </div>
          <div class="widget-content nopadding">
           	<table class="table table-bordered table-striped">
              <thead>
                <tr>
				  <th></th>
                  <th>SO NUMBER</th>
                  <th>ITEM NUMBER</th>
                  <th>QUANTITY</th>
                  <th>SECTION</th>
                  <th>LCF</th>
                  <th>IUM</th>
                  <th>PANEL DESCRIPTION</th>
                  <th>PRODUCTION LINE</th>
                  <th>ENGINEER IN CHARGE</th>
                  </tr>
              </thead>
             
               <tbody id="results">
                      
               </tbody>
			   
			   <input type="button" name="selectall" id="selectall" value="Select All" class="btn" >
			   <input type="button" name="desselectall" id="desselectall" value="Desselect All" class="btn" >
            
            </table>
           
      </div>
   
    </div>

	<!---modal-->  

      
    </div>
  </div>
</div>
	<div class="span4">
		<div class="widget-box">
          <div class="widget-title"> <span class="icon"> <i class="icon-plus-sign"></i> </span>
            <h5>SET SECTION</h5>
          </div>
          <div class="widget-content">         
				<div class="control-group">
                  <label class="control-label">Select Section :</label>
                  <div class="controls">
                   <select id="sel_section" class="span11">
                           <option value="">Select</option>
                           <option value="S-PRO">S PRO</option>
                           <option value="G-PRO">G PRO</option>
						   <option value="FIELD SERVICE">FIELD SERVICE</option>
						   <option value="MERCHANDISING">MERCHANDISING</option>
                      </select>
                  </div>
                </div>
                <div class="form-actions">
                  <input type="button" id="save" value="SET SECTION" class="btn btn-primary">
                 </div>	
           </div>
      </div>
	  <div class="widget-box">
          <div class="widget-title"> <span class="icon"> <i class="icon-plus-sign"></i> </span>
            <h5>EDIT SECTION</h5>
          </div>
          <div class="widget-content"> 
				<div class="control-group">
                  <label class="control-label">SELECT SO NUMBER :</label>
                  <div class="controls">
                    <select name="so_number" id="so_number_edit" class="span12">
                    	<option value="">----------------------------------</option>
                    
                    <?php
						$sql_getSo = "Select i.so_number from item i LEFT JOIN so_number s ON i.so_number = s.so_number WHERE  i.section <> '' and s.status = 'pending' GROUP BY i.so_number";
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
                    <span class="add-on bg_lg"></span><input type="text" id="project_name_edit"  readonly />
                  </div>
                </div>
                 <div class="control-group">
                  <label class="control-label">CUSTOMER NAME</label>
                  <div class="controls">
                    <span class="add-on bg_lg"></span><input type="text" id="cust_name_edit" readonly />
                  </div>
                </div>
               <div class="control-group">
                  <label class="control-label">Select Section :</label>
                  <div class="controls">
                   <select id="sel_section_edit" class="span11">
                           <option value="">Select</option>
                           <option value="S-PRO">S PRO</option>
                           <option value="G-PRO">G PRO</option>
                      </select>
                  </div>
                </div>
                <div class="form-actions">
                  <input type="button" id="update_section" value="UPDATE SECTION" class="btn btn-success">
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
		$('#error500').hide();
		$('#selectall').click(function(){
			$('input:checkbox').attr('checked','checked');
		})
		$('#desselectall').click(function(){
			$('input:checkbox').removeAttr('checked','checked');
		})
		$("#so_number").change(function(){
			var so_number = $("#so_number").val();
			$('#results').html("")
			$.ajax({
				type:"POST",
				url:"setSection.php",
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
		$('#save').click(function(e){
			var section = $('#sel_section').val();
			var myCheckboxes = new Array();
		
			$("input:checked").each(function() {
					myCheckboxes.push(($(this).val()));
			});
			if(section==""){
				alert("Please select section!");
			}else if(!$('input:checkbox').is(':checked')){
				alert("Please select item!");
			}else{
				var c = confirm("Confirm ?")
				if(c==true){
					$.ajax({
						type:"POST",
						url:"process/updateSection.php",
						data:{section:section,myCheckboxes:myCheckboxes},
						success:function(data){
							if(data.charAt(0)==1){
								$('#save').removeAttr('disabled');
								$('#save').val("SET SECTION")
								alert("Successfully Updated!");
								$('#so_number').change();
							}else{
								alert(data)
							}
							$("input:checked").closest('tr').remove();
						},
						beforeSend:function(){
							$('#save').attr('disabled','disabled');
							$('#save').val("UPDATING....")
						}
						
					})
				}
			}
		})
		$("#so_number_edit").change(function(){
			sonum = $("#so_number_edit").val();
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
			$('#results').html("")
			$.ajax({
				type:"POST",
				url:"getSection.php",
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
		$('#update_section').click(function(){
			var sel_section_edit = $('#sel_section_edit').val();
			var myCheckboxes = new Array();
		
			$("input:checked").each(function() {
					myCheckboxes.push(($(this).val()));
			});
			if(sel_section_edit==0){
				alert("Please select section!");
			}else if(!$('input:checkbox').is(':checked')){
				alert("Please select item!");
			}else{
				var c = confirm("Confirm ?")
				if(c==true){
					$.ajax({
						type:"POST",
						url:"process/edit_section.php",
						data:{sel_section_edit:sel_section_edit,myCheckboxes:myCheckboxes},
						success:function(data){
							if(data.charAt(0)==1){
								$('#update_section').removeAttr('disabled');
								$('#update_section').val("UPDATE SECTION")
								alert("Successfully Updated!");
								$('#so_number_edit').change();
							}else{
								alert(data)
							}
							$("input:checked").closest('tr').remove();
						},
						beforeSend:function(){
							$('#update_section').attr('disabled','disabled');
							$('#update_section').val("UPDATING....")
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
