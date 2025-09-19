<?php
	session_start();
	include("../../connection/connection.php");
		 $sonum =  stripslashes($_POST['sonum']);
		 $sonum = mysqli_real_escape_string($con, $sonum);
		 $sql = "SELECT * FROM item WHERE so_number = '$sonum'";
		 $result = mysqli_query($con,$sql);
		 if(mysqli_num_rows($result)>0){
		 while($row = mysqli_fetch_assoc($result)){
			echo  '<tr class="even gradeA">';
?>
<?php
			echo    	  '<td>'.$row['so_number'].'</td>';
			echo    	  '<td>'.'<a href="addCtrl.php?item_number='.$row['item_number'].'&&so_number='.$row['so_number'].'&&project_type='.$row['project_type'].'">'.'<p class="btn btn-primary">'.  $row['item_number'].'</p></a></td>';
			echo    	  '<td>'.$row['item_desc'].'</td>';
			echo    	  '<td>'.$row['item_qty'].'</td>';
			echo    	  '<td>'.$row['item_unitamnt'].'</td>';
			echo    	  '<td>'.$row['item_total'].'</td>';
			echo    	  '<td>'.ucfirst($row['status']).'</td>';
            echo 	'</tr>';
						
			}	
		?>
        	<tr>
            	<td>
           </td>
           </tr>     
               
           
 <?php
		}
	?>