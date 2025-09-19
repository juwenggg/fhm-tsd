<?php
	session_start();
	include("../../connection/connection.php");


	 $sonum =  stripslashes($_POST['sonum']);
	 $sonum = mysqli_real_escape_string($con, $sonum);
	 $sql = "
          SELECT 
            dh.*,
            i.* 
          FROM
            dca_history dh 
            LEFT JOIN item i 
              ON dh.`so_number` = i.`so_number`
              AND dh.item_number = i.item_number 
          WHERE i.`so_number` = '$sonum' 
        ";
		 $result = mysqli_query($con,$sql);
		 if(mysqli_num_rows($result)>0){
		 	while($row = mysqli_fetch_assoc($result)){
				echo  '<tr class="even gradeA">';
?>
							<td><input type="checkbox" name="check" id="check_dca" value="<?php echo $row['dca_id'] ?>">
                            </td>
							<td><?php echo $row['so_number'] ?></td>
                            <td><?php echo $row['item_number'] ?></td>
                            <td><?php echo $row['section'] ?></td>
                            <td><?php echo $row['panel_desc'] ?></td>
                            <td><?php echo $row['prod_line'] ?></td>
                            <td><?php echo $row['qty'] ?></td>
                            <td><?php echo $row['eic'] ?></td>
                            <td><?php echo $row['date_resubmit'] ?></td>
                            <td><?php echo $row['reason'] ?></td>
<?php				
				echo 	'</tr>';
				

			
		 	}
		}else{
            echo  '<tr class="even gradeA">';
            
?>
<td colspan="10"><center>No Record Found</center></td>
            <?php 
        }

	
?>

