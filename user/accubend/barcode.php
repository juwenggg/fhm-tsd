<?php
  session_start();
  include("../../connection/connection.php");
  if(isset($_SESSION['username'])&&$_SESSION['department']=="accubend1"){
	  include("include/cookie.php");
	  include("include/functions.php");
	  $control_number = $_GET['control_number'];
	   /***LNKS***/
	 

?>

  <div class="container-fluid">
    <hr>
    <div class="row-fluid">
      <div class="span12">
        <div class="widget-box">
          <div class="widget-title"> <span class="icon"> <i class=""icon-barcode""></i> </span>
            <h5>CREATE BAROCDE</h5>
          </div>
          <div class="widget-content">
          	  <h4>CONTROL NUMBER : <?php  echo $_GET['control_number']; ?></h4>
              <h5>SO NUMBER : <?php echo getSoNumber($con,$_GET['control_number']) ?></h5>
              <input type="hidden" id="ctrl" value="<?php echo $_GET['control_number']; ?>">
              <input type="hidden" id="so_number" value="<?php echo getSoNumber($con,$_GET['control_number']) ?>">
              So number :
              <input type="text" id="so_number" value="<?php echo getSoNumber($con,$_GET['control_number']) ?>" readonly/>
              CONTROL #
              <input type="text" id="control_number" />
              PART CODE            
              <input type="text" id="part_code" />
              TOTAL            
              <input type="number" id="total"  />
              QUANTITY
              <input type="number" id="qty" />
              PART NUMBER FILE NAME
              <input type="text" id="filename" />
              <input class="btn btn-success" type="button" id="generate" value="GENERATE" />
              <br />
               <label>
                <input type="checkbox" name="metal_forming" id="metal_forming" value="metal_forming" />
                Metal Forming</label>
              <label>
                <input type="checkbox" name="welding" id="welding" value="welding" />
                Welding</label>
              <label>
                <input type="checkbox" name="painting" id="painting" value="painting" />
                Painting</label>
              <label>
                <input type="checkbox" name="receiving" id="receiving" value="receiving" />FH Receiving
              </label>
          </div>
        </div>
      </div>
    </div>
    <div class="row-fluid">
      <div class="span6">
        <div class="widget-box">
          <div class="widget-title"> <span class="icon"> <i class="icon-barcode"></i> </span>
            <h5>BAROCDE ROUTE</h5>
          </div>
          <div class="widget-content">
          	<h4>CONTROL NUMBER : <?php  echo $_GET['control_number']; ?></h4>
            <h5>SO NUMBER : <?php echo getSoNumber($con,$_GET['control_number']) ?></h5>
              <div class="row-fluid">
                <div class="span12" id="code_list" >
                </div>
              </div>
          </div>
        </div>
      </div>
      <div class="span6">
        <div class="widget-box">
          <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
            <h5>COMBINING OF PARTS</h5>
          </div>
          <div class="widget-content" style="height:590px; overflow-y:scroll">
			<button class="btn btn-primary" id="submit">COMBINED</button>
			<div id="combining">
				
			</div>
			
          </div>
        </div>
      </div>
   </div>
   <div class="row-fluid">
      <div class="span6">
        <div class="widget-box">
          <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
            <h5>All Parts</h5>
          </div>
          <input type="button" id="btnDeleteParts" class="btn btn-danger btn-large"  value="DELETE PARTS"/>
          <div class="widget-content" style="overflow-y:scroll; height:355px">
          	<div id="delete_parts">
			</div>
          </div>
        </div>
      </div>
	  <div class="span6">
       <div class="widget-box">
        <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
          <h5>COMBINED PARTS</h5>
        </div>
        <div class="widget-content" style="height:400px; overflow-y:scroll">
         <div id="combi_parts">
		 </div>
        </div>
      </div>
     </div>
	</div>
    <div class="row-fluid">
    	<div class="span12">
        	<div class="widget-box">
            	<div class="widget-content">
                	<div id="modalPo" class="modal hide" >
                     <div class="modal-body">
                     	<center>
                        	<div class="loader"></div>
                            <p>Loading...Please Wait or Else Data Will be corrupted!</p>
                        </center>    
                       </div>
                      </div>
                    </div>	
                </div>
            </div>
    	</div>
      </div>
  </div>


<hr/>

<script>
	$(document).ready(function(){
		var ctrl = $('#ctrl').val();
		loadControl();
		loadCombination();
		loadCombiningParts();
		deleteParts()
		$('#deleteItemParts').click(function(e){
			e.preventDefault();
			var itemParts = new Array();
			$('#itemParts:checked').each(function(){
				itemParts.push($(this).val());
			})
			if(!$('#itemParts:checked').val()){
				alert('You must select item that you want to delete!');
			}else{
				var conf = confirm("Are you sure you want to delete part "+itemParts+' ?');
				if(conf==true){
					$.ajax({
						  type:'POST',
						  url:'process/deleteItemParts.php',
						  data:{'itemParts[]':itemParts},
						  success:function(data){
							  alert('Successfully Deleted!')
							  location.reload(true);
						  },
						  beforeSend: function() {
								$('#deleteItemParts').val('Loading....')
								
							}
					  })
						
				}
			}
				
		})
		$('#setItemParts').click(function(e){
			e.preventDefault();
			var ctrl = $('#ctrl').val();
			var so_number = $('#so_number').val();
			var items = $('#items:checked').val();
			var setNumber = $('#setNumber').val();
			var item_parts = new Array();
			$('#allparts:checked').each(function(){
				item_parts.push($(this).val());
			})
			if(!items){
				alert('Please select item!')
			}else if(setNumber==''||setNumber==0){
				alert('Please type the quantity!')
			}else if(isNaN(setNumber)){
				alert('Invalid input!')
			}else if(!$('#allparts:checked').val()){
				alert('Please select parts!');
			}else{
				var c = confirm('ITEM NUMBER :'+items+'\n'+'QTY :'+setNumber+'\n'+'-----Parts-------'+'\n'+item_parts);
				if(c){
					$.ajax({
						type:'POST',
						url:'process/setItemParts.php',
						data:{'item_parts[]':item_parts,items:items,ctrl:ctrl,so_number:so_number,setNumber:setNumber},
						success:function(data){
							alert('Successfully Combined!')
							location.reload(true);
						}
					})	
				}
				
			}
		})
		$('#submit').click(function(e){
			e.preventDefault();
			
			var ctrl = $('#ctrl').val();
			var so_number = $('#so_number').val();
			main_barcode = $('#main_barcode').val();
			var subparts = new Array();
			$('#barcode_parts:checked').each(function(){
				subparts.push($(this).val());
			})
			if(!$('#barcode_parts:checked').is(':checked')){
				alert('Please select parts to combine!')
			}else if(main_barcode==subparts){
				alert('Invalid Barcode!');
			}else{
				var c = confirm('Your main part is :'+main_barcode+'\n'+' and sub parts are :'+subparts);
				if(c==true){
					$.ajax({
						type:'POST',
						url:'process/combine_parts.php',
						data:{'subparts[]':subparts,main_barcode:main_barcode,ctrl:ctrl,so_number:so_number},
						success:function(data){
							  alert('Successfully Combined!');
								 $('#main_barcode option[value=' + main_barcode + ']:selected').remove();
								for(var i =0; i<=subparts.length;i++){
									$('#tbl_comb tr:contains('+subparts[i]+')').children().remove();
								}
								
								var tbl_body1 ='<tr>';
								tbl_body1+= '<td>'+main_barcode+'</td>';	
								tbl_body1+='<td>'+subparts+'</td>';
								tbl_body1+= '</tr>';
								$('#tbl_mx tbody').prepend(tbl_body1);
							}
						})
				}
			}
		})
		
		$('#generate').click(function(e){
			e.preventDefault();
			var ctrl = $('#ctrl').val();
			var so_number = $('#so_number').val();
			var control_number = $('#control_number').val();
			var part_code = $('#part_code').val();
			var total = $('#total').val();
			var qty = $('#qty').val();
			var filename = $('#filename').val();
			var metal_forming = $('#metal_forming').val();
			var welding = $('#welding').val();
			var painting = $('#painting').val();
			var metal_forming = $('#metal_forming').val();
			var process = new Array();
			var part_code = $('#part_code').val();
			$('input[type=checkbox]:checked').each(function(){
				process.push($(this).val());
			});
			
			if(so_number==''){
				alert('Invalid!');
			}else if(control_number==''||control_number==0){
				alert('Please type the control number')
			}else if(part_code==''||part_code==0){
				alert('Please type the part code')
			}else if(total==0||total==''){
				alert('total should be empty!');
			}else if(isNaN(total)){
				alert('Invalid!')
			}else if(qty==''||qty==0){
				alert('Invalid!');
			}else if(isNaN(qty)){
				alert('Invalid!');
			}else if(parseInt(qty)>parseInt(total)){
				alert('Invalid Input!');
			}else if(!$('input:checkbox').is(':checked')){
				alert('Please Select process!');
			}else if(filename==""){
				alert("Please type the file name of the parts")
			}
			else{
				var barcode1 = so_number+'-'+control_number+'-'+part_code.toUpperCase()+'-'+total+'-'+qty+'-'+qty+'/'+total;
				checkBarcode(function(data){
					if(data==1){
						alert("Barcode was already exist!");
					}else{
						var c = confirm('confirm :'+so_number+'-'+control_number+'-'+part_code.toUpperCase()+'-'+total);
						if(c==true){
							$.ajax({
							  type:'POST',
							  url:'process/insertBarcode.php',
							  data:{'process[]':process,so_number:so_number,ctrl:ctrl,control_number:control_number,qty:qty,total:total,part_code:part_code,filename:filename},
							  success:function(data){
								 		var output = total/qty;
										var times = Math.floor(output)*qty;
										var diff = total-times;
										var multipy = Math.floor(output)*Math.floor(output);
										var iterate = Math.ceil(output);
										var difference = total-multipy;
										for(var i=1 ;i<=iterate;i++){
											barcode = (so_number+"-"+control_number+'-'+part_code.toUpperCase()+'-'+total+'-'+((i!=iterate)?qty:(diff==0)?qty:diff)+'-'+i+'/'+iterate)
											
											if($('#metal_forming').is(":checked")){
												$('#metal_p').prepend(barcode+'</br>');
											}
											if($('#welding').is(":checked")){
												$('#welding_p').prepend(barcode+'</br>');
													var chkbox1 = '<input type="checkbox" id="barcode_parts" value="'+barcode+'"'+'/>';
													var tbl_body1 ='<tr>';
														tbl_body1+= '<td>'+chkbox1+'</td>';	
														tbl_body1+='<td>'+barcode+'</td>';
														tbl_body1+= '</tr>';

													$('#tbl_comb tbody').prepend(tbl_body1);
											}
											if($('#painting').is(":checked")){
												$('#painting_p').prepend(barcode+'</br>');
											}
											if($('#receiving').is(":checked")){
												$('#receiving_p').prepend(barcode+'</br>');
											}
											var chkbox = '<input type="checkbox" id="allparts" value="'+barcode+'"'+'/>	';
											var tbl_body ='<tr>';
												tbl_body+= '<td>'+chkbox+barcode+'</td>';	
												tbl_body+='<td></td>';
												tbl_body+= '</tr>';
											$('#tbl_parts tbody').prepend(tbl_body);
											var opt_p = '<option value="'+barcode+'"'+'>'+barcode+'</option>'
											$('#main_barcode').append(opt_p)
										}	
									  $('#modalPo').modal('toggle');
									  $('#generate').val("GENERATE");
									  $('#generate').removeAttr('disabled','disabled');
								},
							  beforeSend:function(){
								  $('#modalPo').modal();
								  $('#generate').val("GENERATING....")
								  $('#generate').attr('disabled','disabled');
							  }
						  })
						}
					}
				},barcode1)
				
			}
		})
		$('#btnDeleteParts').click(function(e){
			e.preventDefault();
			var parts = new Array();
			$('#allparts:checked').each(function(){
				parts.push($(this).val());
			})
			if(!$('#allparts:checked').is(':checked')){
				alert('You must select item that you want to delete!');
			}else{
				var conf = confirm('Are you sure you want to delete this '+parts+' ?');
				if(conf){
					$.ajax({
						type:'POST',
						url:'process/deleteParts.php',
						data:{'parts[]':parts},
						success:function(data){
							alert('Successfully Deleted!')
							  loadControl();
							  loadCombination();
							  loadCombiningParts();
							  deleteParts();
							$('#btnDeleteParts').val('DELETE PARTS')
						},
						beforeSend: function() {
							$('#btnDeleteParts').val('Loading....')
						}
					})
				}
		  }
		})
		function loadCombination(){
			var control_number = $('#ctrl').val();
			$('#combi_parts').load('combine_parts.php?control_number='+control_number);
		}
		function loadCombiningParts(){
			var control_number = $('#ctrl').val();
			$('#combining').load('combining_parts.php?control_number='+control_number);
		}
		function deleteParts(){
			var control_number = $('#ctrl').val();
			$('#delete_parts').load('deleting_parts.php?control_number='+control_number);
		}
		function loadControl(){
			var ctrl = $('#ctrl').val();
			$('#code_list').load('load_barcode.php?control_number='+ctrl);
		}
		function checkBarcode(callback,barcode){
			$.ajax({
				type:'post',
				url:'process/get_barcode.php',
				data:{barcode:barcode},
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
	  header("location:../../index.php");
  }
?>
