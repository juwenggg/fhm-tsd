<?php
  session_start();
  date_default_timezone_set('Asia/Manila');
  include("../../connection/connection.php");
	 if(isset($_SESSION['username'])&&$_SESSION['department']=="ppic"){
		 $today = date("y-m-d");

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

</style>
</head>
<body>
<!--Header-part-->
<div id="header">
  <h1></h1>
</div>
<?php
	include("include/header.php");
	include("include/sidebar.php");
	include("include/functions.php");
	$mo_number = $_GET['mo_number'];
?>
<div id="content">

  <div id="content-header">
    <div id="breadcrumb"> <a href="#" title="Go to Home" class="tip-bottom"><i class="icon-home"></i> Home</a> <a href="#" class="current">MO TO PO</a> </div>
    <h1>ADD PO TO MO</h1>
	<h1>MO NUMBER : <strong><?php echo $mo_number ?></strong></h1>
  </div>
  <div class="container-fluid">
    <hr>
   <div class="row-fluid">
      <div class="span6">
        <div class="widget-box">
          <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
            <h5>MO</h5>
          </div>
          <div class="widget-content">
          	<center><a style="background-color:#D4D34E;" href="#" id="poBtn" class="btn btn-mini" >UPDATE PO NUMBER</a> | <a style="background-color:#8FDDE1" href="#" id="btnSctPo" class="btn btn-mini" >SELECT PO NUMBER</a></center><br>
            
                  <div id="po_file"> 
                   <div class="alert alert-info">
                      <strong>SELECT PO NUMBER</strong> 
                   </div> 
                    <div class="control-group">
                      <label class="control-label">PO NUMBER</label>
                      <div class="controls">
                        <select id="po_number" name="po_number">
                          <option value="">------------</option>
                          <?php 
                              $sqlPo = "Select m.po_number from mo_po m LEFT JOIN po_number p ON m.po_number = p.po_number WHERE m.mo_number = '$mo_number' and (p.status = 'ordered' or p.status = 'pd')";
                              $query = mysqli_query($con,$sqlPo);
                              $countPo = mysqli_num_rows($query);
                              if($countPo!=0){
                                  while($row = mysqli_fetch_assoc($query)){
                          ?>	
                          			<option value="<?php echo  $row['po_number'] ?>"><?php echo $row['po_number'] ?></option>
                          <?php
                                  }
                              }
                          ?>   
                          <option value="addPo">ADD NEW PO</option>
                        </select>
                      </div>
                    </div>
                    <div class="control-group">
                      <label class="control-label">REMARKS</label>
                      <div class="controls">
                        <input type="text" id="updateRemarks" />
                      </div>
                    </div>
                   <div class="control-group">
                      <label class="control-label">STATUS</label>
                      <div class="controls">
                        <select id="po_status" class="span span5">
                          <option value="fd">Fully Delivered</option>
                          <option value="pd">Partial Delivered</option>
                        </select>
                      </div>
                    </div>
                   <div class="form-actions">
                     <button type="button" id="btnUpdatePo" class="btn btn-success span span11">UPDATE</button>
                    </div>
                  </div>
                  <div id="poList">
                  	<div class="control-group">
                     <label class="control-label">PO NUMBER</label>
                      <div class="controls">
                        <select id="poNumberList">
                        	<option value=""></option>
                        <?php
                            $sql3 = "Select po_number from po_number WHERE status = 'ordered' or status = 'pd' ORDER BY po_number*1 ASC";
                            $query3 = mysqli_query($con,$sql3);
                            $counter3 = mysqli_num_rows($query3);
                            if($counter3!=0){
                                while($row3 = mysqli_fetch_assoc($query3)){
									if(ifPoExistInMo($con,$mo_number,$row3['po_number'])==""){
                        ?>
                          <option value="<?php echo $row3['po_number'] ?>"><?php echo $row3['po_number'] ?></option>
                        <?php
									}
                                }
                            }
                        ?>  
                        </select>
                       </div>
                      </div>
                     <div class="control-group">
                        <label class="control-label">DUE DATE</label>
                        <div class="controls">
                          <input type="text" id="poListDueDate" readonly />
                        </div>
                      </div>
                      <div class="control-group">
                        <label class="control-label">REMARKS</label>
                        <div class="controls">
                          <input type="text" id="poListRemarks" readonly />
						  <input type="hidden" id="mo_num" value="<?php echo $mo_number ?>" /> 
                        </div>
                      </div>
                      <div class="form-actions">
                       <button type="button" id="btnAddPo" class="btn btn-success span span11">ADD PO</button>
                      </div>		
                   </div>
            
          </div>
        </div>
      </div>
      
      <div class="span6">
        <div class="widget-box">
          <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
            <h5>BOC / BOM</h5>
          </div>
          <div class="widget-content">
          	 <center><a id="btn_boc" class="btn btn-inverse btn-mini" href="#"> BOC</a> | <a id="btn_bom" class="btn btn-info btn-mini" href="#">BOM</a></center> 
             <?php $getSoItem = getSoItem($con,$mo_number);
          ?>
          <input type="hidden" id="so_number" value="<?php echo $getSoItem['0'] ?>">
          <input type="hidden" id="item_number" value="<?php echo $getSoItem['1'] ?>">
           <table id="bomdata" class="table table-bordered table-striped">
            <thead>
              <tr>
                <th>PDF FILE</th>
                <th>DATE UPLOADED</th>
                <th>ADDITIVE / DEDUCTIVE ?</th>
                </tr>
            </thead>
           <tbody id="datas">
           </tbody>
           </table>
        </div>
      </div>
    </div>
    </div>
	<div class="row-fluid">
      <div class="span12">
        <div class="widget-box">
          <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
            <h5>LIST OF PO NUMBER</h5>
          </div>
          <div class="widget-content">
          	<table class="table table-bordered table-striped ">
				<thead>
                    <tr>
                      <th>PO NUMBER</th>
                      <th>ETAC DATE</th>
					  <th>REMAINING DAYS</th>
                      <th style="background-color:#8FDDE1; color:#FFFFFF">STATUS</th>
					  <th>PDF FILE</th>
					  <th>UPDATED BY</th>
                      <th></th>
                    </tr>
                  </thead>
                   <tbody>
					<?php
						$sqlGetPO = "Select m.*, p.* from mo_po m LEFT JOIN po_number p ON m.po_number = p.po_number
						where m.mo_number = '$mo_number'";
						$queryPo = mysqli_query($con,$sqlGetPO);
						$counter = mysqli_num_rows($queryPo);
						if($counter!=0){
							while($rowPo = mysqli_fetch_assoc($queryPo)){
								$status = $rowPo['status'];
					?>
					<tr>
						<td><?php echo $rowPo['po_number'] ?></td>
						<td><?php echo $rowPo['po_dueDate'] ?></td>
						<td><?php
								if($status=='ordered'||$status=='pd'){ 
									echo getDaysRemaining($today,$rowPo['po_dueDate'])." Days";
								}
							?>
                        </td>
                        <td><?php
								if($status=='pd'){
									echo 'Partially Delivered';
								}else if($status=='fd'){
									echo 'Fully Delivered';
								}else{
									echo strtoupper($status);
								}
								
                       		?>
                        </td>
						<td><?php echo $rowPo['remarks'] ?></td>
						<td><?php echo strtoupper(getUser($con,$rowPo['addedBy'])); ?></td>
                        <td>
                        	<?php
								if($status=='ordered'){
								?>
                                	<a onClick="deletePo('<?php echo $rowPo['po_number'] ?>','<?php echo $mo_number; ?>')" id="del_po" href="#" class="btn btn-danger icon icon-trash" ></a> 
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
      </div>
    </div>
	<div class="row-fluid">
    	<div class="span12">
        	<div class="widget-box">
            	<div class="widget-content">
                	<div id="modalPo" class="modal hide">
                      <div class="modal-header">
                        <button data-dismiss="modal" class="close" type="button">×</button>
                        <h5 class="modal-title">MO NUMBER : <?php echo $mo_number; ?></h5>
                      </div>
                      <div class="modal-body">
                         <p>PO NUMBER :</p>
                          <input type="text" id="mdl_po_num" value="" class="span5"/>
                         <p>REMARKS :</p>
                          <input type="text" id="mdl_remarks" value="" class="span5"/>
                         <p>DUE DATE :</p>
                          <input type="date" id="mdl_duedate" value="" class="span5"/>
                         <input type="button" id="btnEnter" value="ENTER" class="btn btn-primary span11"> 
                        </div>
                        <div class="modal-footer">
                          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                        </div>
                      </div>
                    </div>	
                </div>
            </div>
    	</div>
    </div>  
    
    
    
     
   </div>
</div>

<!--Footer-part-->
<div class="row-fluid">
  <div id="footer" class="span12"></div>
</div>

<script src="js/matrix.js"></script> 
<script src="js/matrix.tables.js"></script>
<script src="js/jquery.min.js"></script> 
<script src="js/jquery.ui.custom.js"></script> 
<script src="js/bootstrap.min.js"></script> 
<script src="js/jquery.uniform.js"></script> 
<script src="js/select2.min.js"></script> 
<script src="js/jquery.dataTables.min.js"></script> 
<script src="js/bootstrap.min.js"></script>
<script src="script/side-bar.js"></script>
<script src="script/header.js"></script>  
<script>
function delStat(id_val){
	var del_status =$('#del_status]'+id_val+':checked').val();
	var a = confirm("Are you sure?");
	if(a==true){
		$.ajax({
			type:'post',
			url:'process/updateDelStatus.php',
			data:{id_val:id_val,del_status:del_status},
			success:function(data){
				if(data==1){
					alert("Successfully Submitted!");
					location.reload(true);
				}
			}
		})
	}
	 //alert($('input[name=del_status]:checked').val());
}
function deletePo(po_number,mo_number){
	var c = confirm("Are you sure you want to remove po number "+po_number+" ?");
	if(c==true){
		$.ajax({
			type:'post',
			url:'process/deletePotoMo.php',
			data:{mo_number:mo_number,po_number:po_number},
			success:function(data){
				if(data==1){
					alert("Successfully Deleted!");
					$('tr:contains('+po_number+')').children().hide();
				}else{
					alert(data);
				}
			},
			
		})
		
	}
}

$(document).ready(function(){
	
	hideFile(3);
	hideFile(4);
	var so_number = $('#so_number').val();
	var mo_num = $('#mo_num').val();
	var item_number = $('#item_number').val();
	$('#btnSctPo').click(function(){
		showFile(3);
		hideFile(1);
		
	})
	$('#poNumberList').change(function(){
		var poNum = $(this).val();
		$.ajax({
			  type:'POST',
			  url:'process/getPo.php',
			  data:{poNum:poNum},
			  dataType:"json",
			  success:function(data){
				  showFile(4);
				  $('#poListDueDate').val(data.po_dueDate);
				  $('#poListRemarks').val(data.po_remarks);
			  }
		  })
	})
	$('#btnAddPo').click(function(){
		var poNumberList = $('#poNumberList').val();
		if($('#poNumberList').val()==""){
			alert("Select PO Number!");
		}else{
			$.ajax({
			  type:'POST',
			  url:'process/addMOpO.php',
			  data:{poNumberList:poNumberList,mo_num:mo_num},
			  success:function(data){
				  if(data==1){
					  alert("Successfully Added!")
					  location.reload(true);
				  }else{
					  alert("Invalid!");
				  }
			  }
		  })
		}
	})
	$('#poPdfFile').click(function(){
		var po_files = $(this).html(); 
		window.open("viewPo_pdf.php?filename="+po_files);
	})
	
	$('#btnUpdatePo').click(function(e){
		e.preventDefault();
		var po_number = $('#po_number').val();
		var po_status = $('#po_status').val();
		var remarks = $('#updateRemarks').val();
		if(po_number==""){
			errormsg();
		}else{
			var conf = confirm('Confirm Update ?');
			if(conf==true){
					$.ajax({
					  type:'POST',
					  url:'process/updatePoStatus.php',
					  data:{po_number:po_number,po_status:po_status,remarks:remarks},
					  dataType:"json",
					  success:function(data){
						 if(data==1){
							 alert("Successfully Updated!");
							 location.reload(true);
						 }
					  }
				  })
			}
		}
	})
	$('#btnEnter').click(function(e){
		e.preventDefault();
		var po_number = $('#mdl_po_num').val();
		var remarks = $('#mdl_remarks').val();
		var duedate = $('#mdl_duedate').val();
		
		if(po_number==""){
			errormsg();
		}else if(duedate==""){
			errormsg();
		}else if($('#uploadPoPdf').val()==""){
			errormsg();
		}else{
			checkPoNumber(function(data){
				if(data==po_number){
					alert("Po number was already exist!")
				}else{
					$.ajax({
						type:"post",
						url:'process/addNewPo.php',
						data: {mo_num:mo_num,po_number:po_number,remarks:remarks,duedate:duedate},
						success:function(data){
							if(data==1){
								alert("Successfully added!");
								var conf = confirm("Add another?");
								if(conf==false){
									location.reload(true);
								}else{
									$('#mdl_po_num').val("");
									$('#mdl_remarks').val("");
									$('#mdl_duedate').val("")
								}
							}else if(data==0){
								alert("File is not pdf!")
							}
							$('#btnEnter').val("ENTER")
							$('#btnEnter').removeAttr('disabled');
							
						},
						beforeSend:function(){
							$('#btnEnter').val("Entering.....")
							$('#btnEnter').attr('disabled','disabled');
						}
					})
				}
			},po_number)
		}
	})
	$('#datas').load('load_boc.php?so_number='+so_number+'&&item_number='+item_number);
	
	$('#btn_boc').click(function(){
		$('#datas').load('load_boc.php?so_number='+so_number+'&&item_number='+item_number);
	})
	$('#btn_bom').click(function(){
		$('#datas').load('load_bom.php?so_number='+so_number+'&&item_number='+item_number);
	})
	$('#poBtn').click(function(e){
		e.preventDefault();

		hideFile(3);
		showFile(1);
	})
	
	$('#po_number').change(function(){
		var po_num = $(this).val();
		$('#updateRemarks').val("");
		if($(this).val()=="addPo"){
			$('#modalPo').modal();
		}else if($(this).val()!=''){
			$.ajax({
			  type:'POST',
			  url:'process/displayPo.php',
			  data:{po_num:po_num},
			  dataType:"json",
			  success:function(data){
				  $('#updateRemarks').val(data.remarks)
			  }
		  })
		} 
	})

	function errormsg(){
		alert("Fill up the form!");
	}
	function checkMoNumber(callback,mo_number){
		  $.ajax({
			  type:'post',
			  url:'process/checkMo.php',
			  data:{mo_number:mo_number},
			  cache: false,
			  success:function(data){
				  callback(data);
			  }	
		  })
	  }
	  function checkPoNumber(callback,po_number){
		  $.ajax({
			  type:'post',
			  url:'process/checkPoNumber.php',
			  data:{po_number:po_number},
			  cache: false,
			  success:function(data){
				  callback(data);
			  }	
		  })
	  }
	  function hideFile(number){
		  switch(number){
		  	case 1:
		  		$('#po_file').hide();
				break;
		  	
			case 3:
				$("#poList").hide();
				break;
			case 4:
				$('.pdfFile').hide();
				break;		
		  }
	  }
	  function showFile(number){
		  switch(number){
		  	case 1:
		  		$('#po_file').show();
				break;
		  
			case 3:
				$('#poList').show();
				break;
			case 4:
				$('.pdfFile').show();
				break;	
			}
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
