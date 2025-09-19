<?php
  session_start();
  include("../../connection/connection.php");
  if(isset($_SESSION['username'])&&$_SESSION['department']=="accubend"){
	  include("include/cookie.php");
	  include("include/functions.php");
?>


	<div class="row-fluid">
      <div class="span6">
        <div class="widget-box">
        
          <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
            <h5>List Of Sales Order</h5>
            		
          </div>
          <div class="widget-content">
			<div class="control-group">
                  <label class="control-label">SELECT SO NUMBER :</label>
                  <div class="controls">
                    <select name="so_number" id="so_number" class="span12">
                    	<option value="">----------------------------------</option>
                    
                    <?php
						$sql_getSo = "
							Select c.so_number from control_number c 
							LEFT JOIN so_number s ON c.so_number = s.so_number  
							WHERE s.status='pending' and c.rcvd_by IS NOT NULL 
							GROUP BY c.so_number"
						;
						$result = mysqli_query($con,$sql_getSo);
						if(mysqli_num_rows($result)>0){
							while($row = mysqli_fetch_assoc($result)){
								$_SESSION['so_num']=$row['so_number'];
					?>
                        	<option value="<?php echo $_SESSION['so_num']; ?>"><?php echo $row['so_number']; ?></option>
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
                    <span class="add-on bg_lg"></span><input type="text" id="project_name" name="project_name" class="span12" readonly />
                  </div>
                </div>
                 <div class="control-group">
                  <label class="control-label">CUSTOMER NAME</label>
                  <div class="controls">
                    <span class="add-on bg_lg"></span><input type="text" id="cust_name" name="cust_name" class="span12" readonly />
                  </div>
                </div>
               <div class="form-actions">
                  <button type="button"  id="btn_submit" name="btn_submit" class="btn btn-success">SUBMIT</button>
                </div>	
        </div>
      </div>
    </div> 
  </div>
 <div class="row-fluid">
	<div class="widget-box">
		<div class="widget-title bg_lg"><span class="icon"><i class="icon-signal"></i></span>
          <h5>LIST OF FILES</h5>
        </div>
        <div class="widget-content" >
          <div class="row-fluid">
            <div class="span12">
			<table class="table table-bordered ">
                  <thead>
                    <tr>
                      <th>SO NUMBER</th>
                      <th>CUSTOMER NAME</th>
                      <th>PROJECT NAME</th>
                      <th>CONTROL NUMBER</th>
                      <th>ITEM NUMBER</th>
                      <th>DRAWING</th>
                      <th>DXF FILE</th>
                      <th>DRAW BY</th>
                      <th>DRAWING STATUS</th>
                      <th>DATE UPLOADED</th>
                     </tr>
                  </thead>
                 <tbody id="result">
				</tbody>
			 <table>	
            </div>
		  </div>
        </div>
      </div>
    </div>
<script>
	$(document).ready(function(){
		function countA(){
			$.ajax({
				type:"POST",
				url:"process/countA.php",
				success:function(data){
					$('#totala').val(data)
				}
			})
		}
		$("#so_number").change(function(){
			sonum = $("#so_number").val();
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
		$('#btn_submit').click(function(){
			var sonum = $("#so_number").val();
			if(sonum==""){
				alert("Please select so number!");
			}else{
				$.ajax({	
					type:'POST',
					url:'files_list.php',
					data:{sonum:sonum},
					success:function(data){
						$('#result').html(data);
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
