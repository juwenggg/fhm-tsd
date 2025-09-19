<?php
  session_start();
  include("../../connection/connection.php");
  if(isset($_SESSION['username'])&&$_SESSION['department']=="accubend1"){
	  include("include/cookie.php");
	  if(isset($_GET['control_number'])){	
	  $control_number = $_GET['control_number'];

?>

			<h5>Select Main Parts</h5>
				<select id="main_barcode" name="main_barcode" class="span12">
                  <?php
                      $sql1 = "Select barcode from parts WHERE control_number = '$control_number' and isCombine = 'no' and isMain = 'no'";
                      $main_qry = mysqli_query($con,$sql1);
                      $count_main = mysqli_num_rows($main_qry);
                      if($count_main!=0){
                          while($row = mysqli_fetch_assoc($main_qry)){
                      ?>
                          <option value="<?php echo $row['barcode']; ?>"><?php echo $row['barcode']; ?></option>
                  <?php    		
                          }
                      }
                  ?>
					
              </select>
				
				<table id="tbl_comb" class="table table-bordered table-striped" >
					<thead>
						<tr>
							<td></td>
							<td></td>
						</tr>
					</thead>
			  
					<tbody>
					<?php
						  $sql = "SELECT w.barcode  FROM welding w 
								  LEFT JOIN parts p ON w.barcode = p.barcode
								  WHERE w.control_number = '$control_number' AND p.isCombine = 'no'";
						  $qry = mysqli_query($con,$sql);
						  $counter = mysqli_num_rows($qry);
						  if($counter!=0){
							  while($row = mysqli_fetch_assoc($qry)){
					  ?>
						<tr>
							<td><input type="checkbox" id="barcode_parts" value="<?php echo $row['barcode'];  ?>"></td>
							<td><a href="#"><?php echo $row['barcode'] ?></a></td>
						</tr> 
					<?php			
						  }
					  }
				  
				  ?>						
					</tbody>
            </table>

<?php
	  }
  }
?> 



