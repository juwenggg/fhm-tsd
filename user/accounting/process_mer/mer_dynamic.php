<?php
session_start();
include("../../../connection/connection.php");
if (isset($_SESSION['username']) && $_SESSION['department'] == "accounting") {
	if (isset($_GET['item_number']) && isset($_GET['so_number'])) {
	$so_number = $_GET['so_number'];
	$item_number = $_GET['item_number'];
	//	$item_number = $_SESSION['item_number'];
?>

	<h2>SO NUMBER :<?php echo $so_number ?></h2>
	<h2>ITEM NUMBER :<?php echo $item_number ?></h2>
		<table id="mytable" class="table table-bordered table-striped">
				<thead>
				<tr>
					<th></th>
					<th hidden>SO NUMBER</th>
					<th hidden>ITEM NUMBER</th>
					<th>DR NUMBER</th>
					<th>DR DATE CREATED</th>
					<th>QTY DELIVERED</th>
					<th>DATE DELIVERED</th>
					<th>FOR BILLING</th>
					<th>BILLED</th>
					<th>FINAL BILLED</th>
					<th>PROFORMA BILLED</th>



				</tr>
			</thead>
			<tbody>
				<?php
/*
SELECT 
							md.`so_number`,
							md.`item_number`,
							md.`dr_number`,
							s.`prject_name`,
							s.`cust_name`,
							SUM(md.`qty`) AS qty_delivered,
							i.`qty`,
							i.`unit_price`,
							i.`qty`*i.`unit_price` AS total_price,
							i.`panel_desc`,
							i.`prod_line`,
							mt.category_name ,
							SUM(md.`qty` * i.unit_price) AS for_billing,
							IFNULL(b.total_billed, 0) AS total_billed,
							IFNULL(b.final_billed, 0) AS final_billed,
							IFNULL(b.proforma_billed, 0) AS proforma_billed
						FROM
						merchandising_dr md 
						LEFT JOIN item i 
							ON md.`so_number` = i.`so_number` 
							AND md.`item_number` = i.`item_number` 
						LEFT JOIN so_number s 
							ON md.`so_number` = s.`so_number` 
						LEFT JOIN 
							(SELECT 
							mt.`so_number`,
							mt.`item_number`,
							cl.`category_name` 
							FROM
							merchandising_task mt 
							LEFT JOIN category_lvl cl 
								ON mt.`Category_Id` = cl.`categoryID` 
							GROUP BY mt.`so_number`,
							mt.`item_number`) mt 
							ON md.`so_number` = mt.so_number 
							AND md.`item_number` = mt.item_number
						LEFT JOIN 
							(SELECT 
							mb.`so_number`,
							mb.`item_number`,
							SUM(IF(mb.`billing_type` = 'final', mb.`amount`,0)) AS final_billed,
							SUM(IF(mb.`billing_type` = 'proforma', mb.`amount`,0)) AS proforma_billed,
							SUM(mb.`amount`) AS total_billed
							FROM
							mer_billing mb 
							
							GROUP BY mb.`so_number`, mb.`item_number`, mb.`dr_number`) AS b 
							ON md.`so_number` = b.so_number AND md.`item_number` = b.item_number 
						WHERE md.`is_delivered` = 1 
						AND i.`status` = 'pending' 
						AND s.`status` = 'pending' 
						AND md.`so_number` = '$so_number'
						AND md.`item_number` = '$item_number'
						GROUP BY md.`dr_number`
*/

				$sql = "
						SELECT 
							md.`so_number`,
							md.`item_number`,
							md.`dr_number`,
							md.`date_delivered`,
							md.`transaction_date`,
							s.`prject_name`,
							s.`cust_name`,
							SUM(md.`qty`) AS qty_delivered,
							i.`qty`,
							i.`unit_price`,
							i.`qty`*i.`unit_price` AS total_price,
							i.`panel_desc`,
							i.`prod_line`,
							mt.category_name ,
							SUM(md.`qty` * i.unit_price) AS for_billing,
							IFNULL(b.total_billed, 0) AS total_billed,
							IFNULL(b.final_billed, 0) AS final_billed,
							IFNULL(b.proforma_billed, 0) AS proforma_billed
						FROM
						merchandising_dr md 
						LEFT JOIN item i 
							ON md.`so_number` = i.`so_number` 
							AND md.`item_number` = i.`item_number` 
						LEFT JOIN so_number s 
							ON md.`so_number` = s.`so_number` 
						LEFT JOIN 
							(SELECT 
							mt.`so_number`,
							mt.`item_number`,
							cl.`category_name` 
							FROM
							merchandising_task mt 
							LEFT JOIN category_lvl cl 
								ON mt.`Category_Id` = cl.`categoryID` 
							GROUP BY mt.`so_number`,
							mt.`item_number`) mt 
							ON md.`so_number` = mt.so_number 
							AND md.`item_number` = mt.item_number
						LEFT JOIN 
							(SELECT
						    dr.dr_number,
						    dr.so_number,
						    dr.item_number,
						    SUM(IF(mb.billing_type = 'final', mb.amount,0)) AS final_billed,
						    SUM(IF(mb.billing_type = 'proforma', mb.amount,0)) AS proforma_billed,
						    SUM(mb.amount) AS total_billed
						FROM
						    merchandising_dr dr
						LEFT JOIN   
						    mer_billing mb ON dr.so_number = mb.so_number AND dr.item_number = mb.item_number AND dr.dr_number = mb.dr_number
						WHERE
						    dr.so_number = '$so_number' AND dr.item_number = '$item_number'
						GROUP BY
						    dr.dr_number, dr.so_number, dr.item_number) AS b 
							ON md.`so_number` = b.so_number AND md.`item_number` = b.item_number AND md.`dr_number` = b.dr_number
						WHERE md.`is_delivered` = 1 
						AND i.`status` = 'pending' 
						AND s.`status` = 'pending' 
						AND md.`so_number` = '$so_number'
						AND md.`item_number` = '$item_number'
						GROUP BY md.`dr_number`
						";
				$result = $con->query($sql);
				if ($result->num_rows > 0) {
						while ($row = $result->fetch_assoc()) {
							$for_bil = number_format($row['for_billing'], 2);
							$bil = number_format($row['total_billed'], 2) ;
					?>
						<tr id="trans<?php echo $i; ?>">
							<?php if($for_bil == $bil)  {?>
								<td></td>
							<?php }else{  ?>
						   <td>
							    <div class="controls">
							        <label>
							            <input type="radio" name="radio_dy" id="radiody" value="<?php echo $row['so_number']. "|". $row['item_number']. "|". $row['dr_number'];?>" />
							        </label>
							    </div>
							</td>
						<?php } ?>
						    <td hidden><?php echo $row['so_number']//1 ?></td>
						    <td hidden><?php echo $row['item_number']//2 ?></td>
						    <td><?php echo $row['dr_number']//3 ?></td>
							<td><?php echo $row['transaction_date'] ?></td>
							<td><?php echo $row['qty_delivered']//4 ?></td>
							<td><?php echo $row['date_delivered'] ?> </td>
							<td><?php echo number_format($row['for_billing'], 2) ?></td>
							<td><?php echo number_format($row['total_billed'], 2) ?></td>
							<td><?php echo number_format($row['final_billed'], 2) ?></td>
							<td><?php echo number_format($row['proforma_billed'], 2) ?></td>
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

<script type="text/javascript">
	$(document).ready(function() {
		//only for pagination
		var table = $('#mytable').dataTable({
			"bJQueryUI": true,
			"sPaginationType": "full_numbers",
			"sDom": '<""l>t<"F"fp>'
		});
	});
</script>