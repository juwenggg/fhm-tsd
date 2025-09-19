<?php
	session_start();
	include("../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="admin"){
		if(isset($_POST['so_addendum'])){
			 $so_addendum =  stripslashes($_POST['so_addendum']);
			 $so_addendum = mysqli_real_escape_string($con, $so_addendum);
	?>
<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>SO NUMBER</th>
            <th>ITEM NUMBER</th>
            <th>QTY</th>
            <th>UNIT PRICE</th>
            <th>SECTION</th>
            <th>LCF</th>
            <th>IUM</th>
            <th>PANEL DESCRIPTION</th>
            <th>PRODUCT LINE</th>
            <th>UPDATE</th>

        </tr>
    </thead>
    <tbody>

        <?php	
			 $sql = "
						SELECT 
							*
						FROM
							item
						WHERE 
							so_number  = '$so_addendum';	
					";
				 $result = mysqli_query($con,$sql);
				 if(mysqli_num_rows($result)>0){
					while($row = mysqli_fetch_assoc($result)){
		?>
        <tr id="tr_update<?php echo $row['item_id'];  ?>">
            <td><?php echo $row['so_number'] ?></td>
            <td><?php echo $row['item_number'] ?></td>
            <td><?php echo $row['qty'] ?></td>
            <td><?php echo $row['unit_price'] ?></td>
            <td><?php echo $row['section'] ?></td>
            <td><?php echo $row['lcf'] ?></td>
            <td><?php echo $row['ium'] ?></td>
            <td><?php echo $row['panel_desc'] ?></td>
            <td><?php echo $row['prod_line'] ?></td>
            <td><button class="btn btn-mini btn-primary"
                    onclick="updateItem('<?php echo $row['item_id'];  ?>')">UPDATE
                    ITEM</button></td>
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