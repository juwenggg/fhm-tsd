<?php
  session_start();
  include("../connection/connection.php");
  if(isset($_SESSION['username'])&&$_SESSION['department']=="cad"){
	  include("include/cookie.php");
	  include("process/functions.php");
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

?>
<!--sidebar-menu-->

<!--main-container-part-->
<div id="content">
<?php
	include("include/content-header.php");

?>
<!--breadcrumbs-->
 <?php
	if(isset($_GET['so_number'])){
		$so_number =  stripslashes($_GET['so_number']);
?>
  <div class="container-fluid">
	
	<div class="row-fluid">
	  <div class="span8">
        <div class="widget-box">
          <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
            <h5>LIST OF ITEMS</h5>
            
          </div>
         
          <div class="widget-content">
          	<h5>SO NUMBER : <?php echo $so_number  ?></h5>
            <h5>PROJECT NAME : 
            <?php
					$sql1 = "Select prject_name from so_number WHERE so_number = '$so_number'";
					$result1 = mysqli_query($con,$sql1);
					$data = mysqli_fetch_row($result1);
					echo $data[0];
			
			 ?>
            </h5>
			 <table class="table table-bordered table-striped">
              <thead>
                <tr>
                  <th></th>
                  <th>ITEM NUMBER</th>
                  <th>ITEM QUANTITY</th>
                  <th>SECTION</th>
                  <th>LCF</th>
                  <th>IUM</th>
                  <th>PANEL DESCRIPTION</th>
                  <th>PRODUCT LINE</th>
                 <th>ESTIMATED DELIVERY WEEK</th>
                </tr>
              </thead>
              <tbody>
             <?php 
					 
					 $so_number = mysqli_real_escape_string($con, $so_number);
					 $sql = "
							SELECT 
								a.* 
							FROM 
								approved_item a
							LEFT JOIN
								item i
							ON 
								a.`item_number` = i.`item_number` AND a.`so_number` = i.`so_number`
							WHERE 
								a.so_number = '$so_number' AND a.process = 'cad' AND a.cadInCharge = '$user' AND i.`status` = 'pending'
							ORDER BY 
								a.item_number*1 ASC	
					 
					 ";
					 $result = mysqli_query($con,$sql);
					  if(mysqli_num_rows($result)>0){
						 while($row = mysqli_fetch_assoc($result)){
							//if(checkDr($con,$row['item_number'],$row['so_number'])==0){
								echo  '<tr class="even gradeA">';
								//$dd = $row['delivery_date'];
								$itemdata = getItemDetails($con,$so_number,$row['item_number']);
					
					?>
								<td><input type="checkbox" name="item_number" id="item_number" value="<?php echo $row['item_number'] ?>" ></td>
					<?php
								echo    	  '<td>'.'<p class="btn btn-primary">'.  $row['item_number'].'</p></a></td>';
								echo    	  '<td>'.$itemdata['qty'].'</td>';
								echo    	  '<td>'.$itemdata['section'].'</td>';
								echo    	  '<td>'.strtoupper($itemdata['lcf']).'</td>';
								echo    	  '<td>'.strtoupper($itemdata['ium']).'</td>';
								echo    	  '<td>'.strtoupper($itemdata['panel_desc']).'</td>';
								echo    	  '<td>'.strtoupper($itemdata['prod_line']).'</td>';
								echo    	  '<td>'.$itemdata['edw'].'th Week'. '('.$itemdata['dd'].')'.'</td>';
								echo 	'</tr>';
							}			
						//}
						?>
						
                   <?php     
					}	
					?>
                 </tbody>
           	</table>
             <?php
				}
			 
			 ?>   
       
              
           
         </div>
       </div>
    </div>
    
  
     <div class="span4">
        <div class="widget-box">
          <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
            <h5>UPLOAD FILE</h5>
          </div>
          <div class="widget-content">
            <div class="error_ex">
              	   <div class="controls">
					<input type="hidden" id="so_num" value="<?php echo $so_number; ?>" >
                    <input type="text" id="ctrl_num" name="ctrl_num" placeholder="CONTROL NUMBER" autocomplete="on" />
                    <a id="ctrl_format" onClick="ctrl_format()" class="btn btn-primary"><span class="icon  icon-book"></span></a>
                    <p id="error"></p>
                  </div>
                </div>
                <div class="control-group">
                  <label class="control-label">SEND TO</label>
                  <div class="controls">
                    <span class="add-on bg_lg"></span>
                    <select name="send_to" id="send_to">
                    	<option value="accubend">ACCUBEND</option>
                        <option value="busbar">BUSBAR</option>
                  	</select>
                  </div>
                  </div>
                  <div class="control-group">
                    <label class="control-label">MFG APPROVED DRAWING</label>
                    <div class="controls">
                      <span></span><input type="file" id="mfg" name="mfg" />
                      <p id="mfgerror"></p>
                    </div>
                  </div>
                  <div class="control-group">
                  <label class="control-label">UPLOAD DRAWING</label>
                  <div class="controls">
                    <span></span><input type="file" id="project_name" name="project_name" />
                    <p id="uploaderror"></p>
                  </div>
                </div>
                 <div class="control-group">
                    <label class="control-label">UPLOAD DRAWING 2 (*optional*)</label>
                    <div class="controls">
                      <span></span><input type="file" id="dwg2" name="dwg2" />
                    </div>
                  </div>
                <div class="control-group">
                  <label class="control-label">UPLOAD DXF FILE(*.rar file only)</label>
                  <div class="controls">
                    <span></span><input type="file" id="dxf_file" name="dxf_file" />
                    <p id="dxferror"></p>
                  </div>
                </div>
                  <div class="control-group">
                  <label class="control-label">REMARKS</label>
                  <div class="controls">
                    <span></span><input type="text" id="remarks" name="remarks" placeholder="optional"  />
                    <p id="uploaderror"></p>
                  </div>
                </div>
           
                 <div class="control-group">
                  <label class="control-label">DRAWING STATUS</label>
                  <div class="controls">
                    <span class="add-on bg_lg"></span>
                    <select name="status" id="status">
                    	<option value="P">PARTIAL</option>
                        <option value="C">COMPLETE</option>
                        <option value="CP">COMPLETE OF PARTIAL</option>
                        <option value="DR">DESIGN REVISION</option>
                        <option value="MR">MFG REWORK</option>
                        <option value="MM">MFG REPLACE</option>
                        <option value="RP">REPAINT</option>
                        <option value="ME">MFG ERROR</option>
                        <option value="CE">CAD ERROR</option>
                    </select>
                  </div>
                  </div>
                 <div class="control-group">
                  <label class="control-label">DRAW BY</label>
                  <div class="controls">
                    <span class="add-on bg_lg"></span>
					<input type="text" id="draw" name="draw" value="<?php echo  ucfirst($_SESSION['username']); ?>" readonly  />
					<input type="hidden" id="user_id" name="draw" value="<?php echo $_SESSION['id']; ?>" readonly  />
                  </div>
                </div>
				<div class="control-group">
                  <label>
                  <input type="checkbox" id="rush" />
                  Rush</label>
				</div>
               <div class="form-actions">
                  <button type="button"  id="btn_submit" name="btn_submit" class="btn btn-success">SUBMIT</button>
                  <a href="tsd.php" class="btn btn-info" >Back To Home</a>
                 </div>
                 <p id="errorlogs"></p>
                 
             
                   
          </div>
        </div>
      </div>
    </div>
	<div class="row-fluid">
    	<div class="span12">
        	<div class="widget-box">
            	<div class="widget-content">
                	<div id="modalLoading" class="modal hide">
                      <div class="modal-header">
                        <button data-dismiss="modal" class="close" type="button"></button>
                        <h5 class="modal-title">Do not close</h5>
                      </div>
                      <div class="modal-body">
                         <img src="img/ajax-loader-gears.gif">
						 <p>Please do not close the browser while loading or else some data will be corrupted!...</p>
                        <div class="modal-footer">
                          
                        </div>
                      </div>
                    </div>	
                </div>
            </div>
    	</div>
  </div>

 <!---modal-->  

      
    </div>

<!--End-breadcrumbs-->
<hr/>
   
   
<!--end-main-container-part-->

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
	function ctrl_format(){
		var files = 'ctrl_format.pdf';
		window.open("view_ctrlformat.php?filename="+files);
	}
	$(document).ready(function(){
		$('#btn_submit').click(function(){
			$('#btn_submit').attr('disabled','disabled');
			var rush = 0;
			
			
			var myCheckboxes = new Array();
			$("#item_number:checked").each(function() {
				myCheckboxes.push(($(this).val()));
			});
			if ($('#rush').is(':checked')) {
				rush = 1;
			}else{
				rush = 0;
			}
			var so_num = $("#so_num").val();
			var ctrl_num = $("#ctrl_num").val();
			var item_num = $("#item_num").val();
			var project_name = $("#project_name").val();
			var dxf_file = $("#dxf_file").val();
			var status = $("#status").val();
			var draw = $("#draw").val();
			var mfg = $("#mfg").val();
			var remarks =$('#remarks').val();
			var user_id = $('#user_id').val();
			var send_to = $('#send_to').val();
			var dwg2 = $('#dwg2').val();
			var mfg_ext = $('#mfg').val().split('.').pop().toLowerCase();
			var project_name_ext = $('#project_name').val().split('.').pop().toLowerCase();
			var dwg2_ext = $('#dwg2').val().split('.').pop().toLowerCase();
			var dxf_file_ext = $('#dxf_file').val().split('.').pop().toLowerCase();
			if($.inArray(mfg_ext, ['pdf']) == -1) {
				alert('invalid file!');
				$('#btn_submit').removeAttr('disabled');
			}else if($.inArray(project_name_ext, ['pdf']) == -1){
				alert('invalid file!');
				$('#btn_submit').removeAttr('disabled');
			}else if($.inArray(dxf_file_ext, ['zip']) == -1){
				alert('invalid file!');
				$('#btn_submit').removeAttr('disabled');
			}else if(ctrl_num==0||ctrl_num==0){
				$('#error').css({'font-style':'italic','color':'red'});
				$("#error").html("Please type the control number");
				$('#btn_submit').removeAttr('disabled');
			}else if(project_name==""||project_name==0){
				$('#uploaderror').css({'font-style':'italic','color':'red'});
				$("#uploaderror").html("Please upload the file!");
				$('#btn_submit').removeAttr('disabled');
			}else if(dxf_file==""||dxf_file==0){
				$('#dxferror').css({'font-style':'italic','color':'red'});
				$("#dxferror").html("Please upload the rar file!");
				$('#btn_submit').removeAttr('disabled');
			}else if(!$('input:checkbox').is(':checked')){
						alert("Select Item");
						$('#btn_submit').removeAttr('disabled');
			}else if(mfg==""||mfg==0){
				$('#mfgerror').css({'font-style':'italic','color':'red'});
				$("#mfgerror").html("Please upload the file!");
				$('#btn_submit').removeAttr('disabled');
			}else{
				
				var file_data_mfg = $('#mfg').prop('files')[0];
				var file_data_project_name = $('#project_name').prop('files')[0];
				var file_data_dwg2 = $('#dwg2').prop('files')[0];
				var file_data_mfg_dxf_file = $('#dxf_file').prop('files')[0];
				var form_data = new FormData();                  
				
				form_data.append('so_num',so_num);
				form_data.append('user_id',user_id);
				form_data.append('ctrl_num',ctrl_num);
				form_data.append('status',status);
				form_data.append('draw',draw);
				form_data.append('remarks',remarks);
				form_data.append('send_to',send_to);
				form_data.append('rush',rush);
				form_data.append('myCheckboxes',JSON.stringify(myCheckboxes));
				form_data.append('file_data_mfg', file_data_mfg);
				form_data.append('file_data_project_name', file_data_project_name);
				form_data.append('file_data_dwg2', file_data_dwg2);
				form_data.append('file_data_mfg_dxf_file', file_data_mfg_dxf_file);
				if(dwg2!=''){
					if($.inArray(dwg2_ext, ['pdf']) == -1){
						alert('invalid file!');
						$('#btn_submit').removeAttr('disabled');
					}else{
						$('#btn_submit').attr('disabled','disabled');
						insertCtrl(form_data);
					}
				}else{
					$('#btn_submit').attr('disabled','disabled');
					insertCtrl(form_data);
				}
			}
		})
		
		function insertCtrl(form_data){
			$.ajax({
				url: 'process/insert_control.php',
				type: "POST",
				contentType:false,
				processData: false,
				cache: false,
				data: form_data,
				success:function(data){
					if(data.charAt(0)==1){
						alert("Successfully Uploaded!");
					}else{
						alert(data);
					}
					$('#modalLoading').modal('toggle');
					$('#btn_submit').removeAttr('disabled');
					$('#btn_submit').val("Loading.....")
					location.reload(true);
				},beforeSend: function(){
					$('#modalLoading').modal();
					$('#btn_submit').attr('disabled','disabled');
					$('#btn_submit').val("Loading.....")
				}
			})	
		}
		
		$('#ctrl_num').focusout(function(){
			var ctrl_num = $("#ctrl_num").val();
			$.ajax({
				type:"POST",
				url:"process/checkctrl.php",
				data:{ctrl_num:ctrl_num},
				success:function(data){
					if(ctrl_num==""||ctrl_num==0){
						$('#error').css({'font-style':'italic','color':'red'});
						$("#error").html("Please type the control number!");
						$('#btn_submit').attr('disabled','disabled');
					}
					else if(ctrl_num==data){
						$('#error').css({'font-style':'italic','color':'red'});
						$("#error").html("Control # number was already exist!");
						$('#btn_submit').attr('disabled','disabled');
					}else{
						$("#error").html("");
						$('#btn_submit').removeAttr('disabled');
					}
				}
			})
		})	
		
		function checkDr(callback,so,items){
			var isdr = false;
			$.ajax({
				type:'post',
				url:'process/checkDr.php',
				data:{so:so,items:items},
				cache: false,
				success:function(data){
					callback(isdr);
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
