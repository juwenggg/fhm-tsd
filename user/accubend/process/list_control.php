<?php
	session_start();
	include("../../../connection/connection.php");
		 $ctrl_num =  stripslashes($_POST['ctrl_num']);
		 $ctrl_num = mysqli_real_escape_string($con, $ctrl_num);
		 $sql = "SELECT * FROM control_number WHERE ctrl_num = '$ctrl_num'";
		 $result = mysqli_query($con,$sql);
		 if(mysqli_num_rows($result)>0){
?>
<?php
	 while($row = mysqli_fetch_assoc($result)){
			echo  '<tr class="even gradeA">';
?>
			<form name="assign" id="assign" action="">
							<td><input type="checkbox" name="check[]" id="check[]" value="<?php echo $row['item_number'] ?>" /></td>
<?php

			echo    	  '<td>'.$row['item_number'].'</td>';
			echo    	  '<td>'.$row['so_number'].'</td>';
			echo    	  '<td>'.$row['project_type'].'</td>';
?>
						   <td><a  class="btn btn-success" href="../view_upload.php?filename=<?php echo $row['dwg']; ?>"><?php echo $row['dwg'] ; ?></a></td>
                           <td><a  class="btn btn-info"href="../download_dxf.php?filename=<?php echo $row['dxf_file']; ?>">download</a></td>
<?php
			echo    	  '<td>'.$row['project_type'].'</td>';
			echo    	  '<td>'.$row['date'].'</td>';
?>
<?php
			 echo 	'</tr>';		
			}
				
		?> <tr>
        			<td><input type="submit" name="btn_sub" id="btn_sub" value="ASSIGNED" /></td>
            </tr>
        </form> 
 <?php
		}
	?>
