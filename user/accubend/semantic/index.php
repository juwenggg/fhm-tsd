<!DOCTYPE html>
<html lang="en" class="no-js">
	<head>
		<meta charset="UTF-8" />
		<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1"> 
		<meta name="viewport" content="width=device-width, initial-scale=1.0"> 
		<title>Sticky Table Headers Revisited | Demo 1</title>
		<meta name="description" content="Sticky Table Headers Revisited: Creating functional and flexible sticky table headers" />
		<meta name="keywords" content="Sticky Table Headers Revisited" />
		<meta name="author" content="Codrops" />
		<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.16/css/dataTables.semanticui.min.css" />
		<link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/semantic-ui/2.2.13/semantic.min.css" />
		<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/fixedheader/3.1.2/css/fixedHeader.semanticui.min.css" />
		<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/fixedcolumns/3.2.2/css/fixedColumns.semanticui.min.css" />
		<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/1.4.1/css/buttons.dataTables.min.css" />
		<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/1.4.1/css/buttons.semanticui.min.css" />
		<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.16/css/dataTables.semanticui.min.css" />
		<link rel="stylesheet" type="text/css" href="css/normalize.css" />
		<link rel="stylesheet" type="text/css" href="css/demo.css" />
		<link rel="stylesheet" type="text/css" href="css/component.css" />
		
	</head>
	<body>
	<style>
		#example td:nth-child(-n+5) {
			background-color:#80E7E5;
		}
		#example td:nth-child(13),#example td:nth-child(14){
			background-color:rgba(255,150,251,1.00);
		}
		#example td:nth-child(6),#example td:nth-child(7),#example td:nth-child(8),#example td:nth-child(9),#example td:nth-child(10),#example td:nth-child(11),#example td:nth-child(12),#example td:nth-child(15),#example td:nth-child(16),#example td:nth-child(17),#example td:nth-child(18),#example td:nth-child(19),#example td:nth-child(20),#example td:nth-child(21),#example td:nth-child(22){
			background-color:#F9EE85;
		}
		
		#example td:nth-child(23),#example td:nth-child(24) {
			background-color:#E4A15E;
		}
		
		#example td:nth-child(25),#example td:nth-child(26),#example td:nth-child(27) {
			background-color:#99E8BC;
		}
		
		#example td:nth-child(28),#example td:nth-child(29){
			background-color:#EED1F0;
		}
		
		#example td:nth-child(30),#example td:nth-child(31),#example td:nth-child(32){
			background-color:#FAB1D7;
		}
		
		#example td:nth-child(33){
			background-color:#EED1F0;
		}
		
		#example td:nth-child(34){
			background-color:rgba(193,180,180,1.00);
		}
		
		#example td:nth-child(35){
			background-color:#D9A7FA;
		}
		
		#example td:nth-child(36){
			background-color:rgba(255,150,251,1.00);
		}
		
		#example td:nth-child(37),#example td:nth-child(38){
			background-color:#D9A7FA;
		}
		
	</style>
	<div class="container">
			<!-- Top Navigation -->
			<header>
				<h1>FUJI-HAYA MANUFACTURING SYSTEM</h1>	
				<nav class="codrops-demos">
					<a href="index.html" title="Basic Usage">ONGOING TRANSACTION<b style="color:red">(1)</b></a>
					<a href="index2.html" title="Biaxial Headers">NEW SO NUMBER</a>
					<a href="index3.html" title="Wide Tables">DELIVERED SO NUMBER</a>
					<a href="index2.html" title="Biaxial Headers">ALL SO NUMBER</a>
					<a href="index3.html" title="Wide Tables">REPORT GENERATION</a>
				</nav>
			</header>
	  <!--<div style="overflow:auto;">-->	
		<table id="example">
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
				<th>DRAWING_DATE_APPROVED</th>
				<th>DOWNPAYMENT_DATE</th>
				<th>ACCOUNTING_IN_CHARGE</th>
				<th>ESTIMATED_DELIVERY_DATE</th>
				<th>DAYS_REMAINING</th>
				<th>BOC_UPLOADED</th>
				<th>BOM_UPLOADED</th>
				<th>BOC_+_-_UPLOADED</th>
				<th>BOM_+_-_UPLOADED</th>
				<th>CAD_IN_CHARGE</th>
				<th>APPROVED_DRAWING</th>
				<th>ETAC/DUE_DATE</th>
				<th>MO_NUMBER</th>	
				<th>CAD_DATE RELEASED TOACCUBEND</th>
				<th>CAD_UPLOADED DRAWINGS</th>
				<th>CONTROL_NUMBER</th>
				<th>MFG_APPROVED_DATE</th>
				<th>MFG_APPROVED_BY</th>
				<th>ACCUBEND_DATE_ACCEPTED</th>
				<th>BARCODE_DETALS</th>
				<th>ORDERSHEET</th>
				<th>MFG_FINISHED_QTY</th>	
				<th>QA_TOTAL_TESTED</th>
				<th>DR_NUMBER</th>
				<th>SALES_INVOICE_NUMBER</th>
				<th>DELIVERED_QTY</th>
				<th>DATE_DELIVERED</th>
				
            </tr>
        </thead>
        <tbody>
		<?php 
			for($i=1;$i<=100;$i++){
		?>
            <tr>
                <td>Tiger Nixon</td>
                <td>System Architect</td>
                <td>Edinburgh</td>
                <td>61</td>
                <td>2011/04/25</td>
                <td>$320,800</td>
				 <td>Tiger Nixon</td>
                <td>System Architect</td>
                <td>Edinburgh</td>
                <td>61</td>
                <td>2011/04/25</td>
                <td>$320,800</td>
				 <td>Tiger Nixon</td>
                <td>System Architect</td>
                <td>Edinburgh</td>
                <td>61</td>
                <td>2011/04/25</td>
                <td>$320,800</td>
				 <td>Tiger Nixon</td>
                <td>System Architect</td>
                <td>Edinburgh</td>
                <td>61</td>
                <td>2011/04/25</td>
                <td>$320,800</td>
				<td>Tiger Nixon</td>
                <td>System Architect</td>
                <td>Edinburgh</td>
                <td>61</td>
                <td>2011/04/25</td>
                <td>$320,800</td>
				<td>61</td>
                <td>2011/04/25</td>
                <td>$320,800</td>
				<td>Tiger Nixon</td>
                <td>System Architect</td>
                <td>Edinburgh</td>
                <td>61</td>
                <td>2011/04/25</td>
				
				 
            </tr>
			<?php } ?>  
			
        </tbody>
	 </div>
    </table>	
	 <!--<div> -->	
	</body>
	<script src="https://code.jquery.com/jquery-1.12.4.js"></script>
	<script src="https://cdn.datatables.net/1.10.16/js/jquery.dataTables.min.js"></script>
	<script src="https://cdn.datatables.net/1.10.16/js/dataTables.semanticui.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/semantic-ui/2.2.13/semantic.min.js"></script>
	<script src="https://cdn.datatables.net/fixedheader/3.1.2/js/dataTables.fixedHeader.min.js"></script>
	<script src="https://cdn.datatables.net/fixedcolumns/3.2.2/js/dataTables.fixedColumns.min.js"></script>
	<script src="https://cdn.datatables.net/1.10.16/js/jquery.dataTables.min.js"></script>
	<script src="https://cdn.datatables.net/1.10.16/js/dataTables.semanticui.min.js"></script>
	<script src="https://cdn.datatables.net/buttons/1.4.1/js/dataTables.buttons.min.js"></script>
	<script src="https://cdn.datatables.net/buttons/1.4.1/js/buttons.semanticui.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/vfs_fonts.js"></script>
	<script src="https://cdn.datatables.net/buttons/1.4.1/js/buttons.html5.min.js"></script>
	<script src="https://cdn.datatables.net/buttons/1.4.1/js/buttons.print.min.js"></script>
	<script src="https://cdn.datatables.net/buttons/1.4.1/js/buttons.colVis.min.js"></script>
	


	<script>
		$(document).ready(function() {
			
			 /*var table = $('#example').DataTable( {
					fixedHeader: true
				} );*/
				 var table = $('#example').DataTable( {
						scrollY:        "300px",
						scrollX:        true,
						scrollCollapse: true,
						paging:         false,
						fixedColumns:   {
							leftColumns: 2
						},
						lengthChange: false,
						 "sScrollY": ($(window).height() /2),
						  "bPaginate": false,
						  "bJQueryUI": true,	
						buttons: [ 'copy', 'excel', 'colvis' ]
					} );
					table.buttons().container()
						.appendTo( $('div.eight.column:eq(0)', table.table().container()) );
				/* var table = $('#example').DataTable( {
						lengthChange: false,
						buttons: [ 'copy', 'excel', 'pdf', 'colvis' ]
					} );
				 
					table.buttons().container()
						.appendTo( $('div.eight.column:eq(0)', table.table().container()) );
				
				*/
				

				
		} );
	</script>
</html>