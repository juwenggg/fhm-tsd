<?php 

 include("../connection/connection.php");

	function getAccubendQty($con,$so,$item){
		$sql1 = "SELECT item_qty from item_balance WHERE so_num = '$so' and item_number = '$item'";
		$result1 = mysqli_query($con,$sql1);
		$data = mysqli_fetch_row($result1);
		return $data[0];
	}
	function getMfgQty($con,$so,$item){
		$sql1 = "SELECT item_done from mfg_qty_made WHERE item_number = '$item' and so_number = '$so'" ;
		$result1 = mysqli_query($con,$sql1);
		$data = mysqli_fetch_row($result1);
		return $data[0];
	}
	function getFpft($con,$so,$item){
		$sql1 = "SELECT sum(fpft_actual) from fpft WHERE item_number = '$item' and so_number = '$so'";
		$result1 = mysqli_query($con,$sql1);
		$data = mysqli_fetch_row($result1);
		return $data[0];
	}
	function getDeliveredQty($con,$so,$item){
		$sql1 = "SELECT sum(qty) from delivery WHERE so_number = '$so' and item_number = '$item'";
		$result1 = mysqli_query($con,$sql1);
		$data = mysqli_fetch_row($result1);
		return $data[0];
	}




?>


  <table class="responstable" id>
        <thead>
       		<th class="info">SO NUMBER</th>
            <th>CUSTOMER NAME</th>
            <th>PROJECT NAME</th>
            <th>ITEM NUMBER</th>
            <th>QTY</th>
            <th>SECTION</th>
            <th>PANEL DESCRIPTION</th>
            <th>PRODUCT LINE</th>
            <th>LCF</th>
            <th>ESTIMATED DELIVERY DATE</th>
            <th>DRAWING STATUS</th>
            <th>DRAWING DATE APPROVED</th>
            <th>ENGINEER IN CHARGE</th>
            <th>ACCUBEND FINISHED QTY</th>
            <th>MFG FINISHED QTY</th>
            <th>QA TOTAL TESTED</th>
            <th>DELIVERED QTY</th>
         </thead>
         <tbody>
         	<?php 
				$sql = "SELECT s.*,i.* from so_number AS s LEFT JOIN item AS i ON s.so_number = i.so_number WHERE s.so_number = i.so_number  order BY s.so_number";
				$result = mysqli_query($con,$sql);
				while($row = mysqli_fetch_assoc($result)){
			?>
            	<tr>
                	<td><?php echo $row['so_number'] ?></td>
                    <td><?php echo $row['cust_name'] ?></td>
                    <td><?php echo $row['prject_name'] ?></td>
                    <td><?php echo $row['item_number'] ?></td>
                    <td><?php echo $row['qty'] ?></td>
                    <td><?php echo $row['section'] ?></td>
                    <td><?php echo $row['panel_desc'] ?></td>
                    <td><?php echo $row['prod_line'] ?></td>
                    <td><?php echo $row['lcf'] ?></td>
                    <td><?php echo ($row['edw']=="")?'':$row['edw'].'th Week'.' ('.$row['delivery_date'].')' ?></td>
                    <td><?php echo  $status = ($row['cust_approve']=='no')?'For Approval':'Approved' ?></td>
                    <td><?php echo $row['date_approve'];  ?></td>
                    <td><?php echo strtoupper($row['eic']); ?></td>
                    <td><?php echo getAccubendQty($con,$row['so_number'],$row['item_number']) ?></td>
                    <td><?php echo getMfgQty($con,$row['so_number'],$row['item_number']); ?></td>
                    <td><?php echo getFpft($con,$row['so_number'],$row['item_number']) ?></td>
                    <td><?php echo getDeliveredQty($con,$row['so_number'],$row['item_number']) ?></td>
                </tr>
            <?php		
					
				}
				
			?>
         </tbody>
        </table>
        
        