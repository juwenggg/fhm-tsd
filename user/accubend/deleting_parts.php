<?php
  session_start();
  include("../../connection/connection.php");
  if(isset($_SESSION['username'])&&$_SESSION['department']=="accubend1"){
	  include("include/cookie.php");
	  if(isset($_GET['control_number'])){	
	  $control_number = $_GET['control_number'];

?>
			
			<table id="tbl_parts" class="table table-bordered table-striped">
                	<thead>
                    	<th>Barcode</th>
                        <th>Status</th>
                    </thead>
                    <tbody>
          	 <?php
                $sql4 = "Select * from parts WHERE control_number = '$control_number'";
                $qry4 = mysqli_query($con,$sql4);
                $count4 = mysqli_num_rows($qry4);
                if($count4!=0){
                    while($row4 = mysqli_fetch_assoc($qry4)){
				?>
                		<tr>
                            <td>
                            	<input type="checkbox" id="allparts" value="<?php echo $row4['barcode'] ?>" />
                            	<a href="#"><?php echo $row4['barcode'] ?></a><br/>
                            </td>
                            <td>
                            	<?php echo $row4['status'] ?>
                            </td>	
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



