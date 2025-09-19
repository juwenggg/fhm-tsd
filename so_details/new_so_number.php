<?php  
  include("../connection/connection.php");
  include("../include/functions.php");
  date_default_timezone_set("Asia/Manila");
 ?> 
<center><h5>NEW SO NUMBER / ITEM NUMBER </h5></center>			
<table id="example"  class="table" cellspacing="0" width="100%" border="1">
        <thead>
            <tr>
				<th>SO_NUMBER</th>
				<th>ITEM_NUMBER</th>
				<th>CUSTOMER_NAME</th>
				<th>PROJECT_NAME</th>
				<th>QTY</th>
				<th>SECTION</th>
				<th>PANEL_DESCRIPTION</th>
				<th>PRODUCT_LINE</th>
				<th>ENGINEER_IN_CHARGE</th>
				<th>DCA_DATE_SUBMITTED</th>
				<th>DRAWING_STATUS</th>
			  </tr>	
        </thead>
		<tfoot>
            <tr>
				<th>SO_NUMBER</th>
				<th>ITEM_NUMBER</th>
				<th>CUSTOMER_NAME</th>
				<th>PROJECT_NAME</th>
				<th>QTY</th>
				<th>SECTION</th>
				<th>PANEL_DESCRIPTION</th>
				<th>PRODUCT_LINE</th>
				<th>ENGINEER_IN_CHARGE</th>
				<th>DCA_DATE_SUBMITTED</th>
				<th>DRAWING_STATUS</th>
			  </tr>	
        </tfoot>
        <tbody>
			<?php 
				$sql = "SELECT s.*,i.* FROM so_number AS s LEFT JOIN item AS i ON s.so_number = i.so_number WHERE s.status = 'pending' AND i.`item_id` IS NOT NULL AND  i.send_date IS NULL ";
				$result = mysqli_query($con,$sql);
				while($row = mysqli_fetch_assoc($result)){
					$item_number = $row['item_number'];
					$so_number = $row['so_number'];
			?>
            	<tr>
                	<td><?php echo $row['so_number'] ?></td>
					 <td><?php echo $row['item_number'] ?></td>
                    <td><?php echo $row['cust_name'] ?></td>
                    <td><?php echo $row['prject_name'] ?></td>
					<td><?php echo $row['qty'] ?></td>
                    <td><?php echo $row['section'] ?></td>
                    <td><?php echo $row['panel_desc'] ?></td>
                    <td><?php echo $row['prod_line'] ?></td>
                    <td><?php echo strtoupper($row['eic']); ?></td>
                    <td><?php echo $row['send_date']; ?></td>
                     <td><?php
								if($row['send_date']==''){
									echo 'For Drawing';
								}else if($row['edw']!=''){
									echo 'Approved';
								}
								else if($row['send_date']!=''&&$row['date_approve']==''){
									echo 'For Approval';
								}
					?>
                    </td>
                    
               </tr>
            <?php		
					
				}
				
			?>
        </tbody>
	</table>
	<script>
		$(document).ready(function() {
			
			$('#example tfoot th').each( function (i) {
				var title = $('#example thead th').eq( $(this).index() ).text();
				$(this).html( '<input type="text" placeholder="Search '+title+'" data-index="'+i+'" />' );
			} );
		  
			// DataTable
			var table = $('#example').DataTable( {
				scrollY:        "300px",
				"sScrollY": ($(window).height() - 200),	
				scrollX:        true,
				scrollCollapse: true,
				paging:         true,
				order: [[ 10, "asc" ]],
				fixedColumns:   true,
				fixedColumns:{
						leftColumns: 2
				},
				"lengthMenu": [[10, 25, 50], [10, 25, 50]],
				dom: 'lBfrtip',
				buttons: [
					'excelHtml5',
				]
			} );
		 
			// Filter event handler
			$( table.table().container() ).on( 'keyup', 'tfoot input', function () {
				table
					.column( $(this).data('index') )
					.search( this.value )
					.draw();
			} );
					
				/*	 var table = $('#example').DataTable( {
						lengthChange: false,
						buttons: [ 'excel', 'colvis' ]
					} );
				 
					table.buttons().container()
						.appendTo( $('div.eight.column:eq(0)', table.table().container()) );
				
				*/
		} );
	</script>	