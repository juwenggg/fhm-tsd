<?php
  session_start();
  include("../../connection/connection.php");
	 if(isset($_SESSION['username'])&&$_SESSION['department']=="accounting"){

?>

<!DOCTYPE html>
<html lang="en">
<head>
<title>Fujihaya</title>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<link rel="stylesheet" href="css/bootstrap.min.css" />
<link rel="stylesheet" href="css/bootstrap-responsive.min.css" />
<link rel="stylesheet" href="css/uniform.css" />
<link rel="stylesheet" href="css/select2.css" />
<link rel="stylesheet" href="css/matrix-style.css" />
<link rel="stylesheet" href="css/matrix-media.css" />
<link href="font-awesome/css/font-awesome.css" rel="stylesheet" />
<style>.table tbody tr:hover td, .table tbody tr:hover th {
    background-color: #eeeeea;
}</style>
</head>
<body>

<!--Header-part-->
<div id="header">
  <h1></h1>
</div>
<!--close-Header-part--> 


<!--top-Header-menu-->

<?php
	include("include/header.php");
	include("include/functions.php");

?>
<!--close-top-Header-menu-->

<!--sidebar-menu-->
<?php
	include("include/sidebar.php");

?>
<!--sidebar-menu-->

<!--main-container-part-->
<!--main-container-part-->
<div id="content">
<!--breadcrumbs-->
  <div id="content-header">

    <?php include("include/home.php")?>
  </div>
<!--End-breadcrumbs-->

<!--Action boxes-->
  <div class="container-fluid">
  
<!--End-Action boxes-->    

<!--Chart-box-->    
    <div class="row-fluid">
      <div class="widget-box">
        <div class="widget-title bg_lg"><span class="icon"><i class="icon-signal"></i></span>
          <h5>FOR SALES INVOICE:</h5>
        </div>
     <div class="row-fluid">
   	  <div class="widget-content" >
          <div class="row-fluid">
            <div class="span12">
				<table class="table table-bordered table-striped data-table">
                  <thead>
                    <tr>
                      <th>DR NUMBER</th>
                      <th>DR DATE</th>
                      <th>DR QTY</th>
                      <th>SO NUMBER</th>
                      <th>CUSTOMER NAME</th>
                      <th>PROJECT NAME</th>
                      <th>ITEM NUMBER</th>
                      <th>SALES INVOICE NUMBER</th>
                    </tr>
                  </thead>
                 <tbody id="results">
                 <?php
               		$sql = "
							SELECT 
								d.*,s.*,GROUP_CONCAT(d.`item_number`) AS item_list 
							FROM 
								delivery_receipt d
							LEFT JOIN 
								so_number s 
							ON 
								d.so_number = s.so_number 
							WHERE 
								d.is_approved = 'yes' AND d.`dr_number` NOT IN (SELECT dr_number FROM sales_invoice)
							GROUP BY d.dr_number
					
					";
						$result_select = mysqli_query($con,$sql);
						if(mysqli_num_rows($result_select)>0){
							while($row_select = mysqli_fetch_assoc($result_select)){
						?>
                        <tr id="trDr<?php echo $row_select['delivery_id'];?>">
                        		<td class="btn" ><a href="dr_info.php?dr_number=<?php echo $row_select['dr_number'];?>&&so=<?php echo $row_select['so_number']; ?>&&date=<?php echo $row_select['dr_date']; ?>"><?php echo $row_select['dr_number']; ?></a></td>
                                <td><?php echo $row_select['dr_date']; ?></td>
                                <td><?php echo $row_select['dr_qty']; ?></td>
                                <td><?php echo $row_select['so_number']; ?></td>
                                <td><?php echo $row_select['cust_name']; ?></td>
                                <td><?php echo $row_select['prject_name']; ?></td>
                                <td><?php echo $row_select['item_list']; ?></td>
                                <td>
                                	<input type="text" name="si_num" id="si_num<?php echo $row_select['delivery_id']; ?>" placeholder="Sales Invoice.." >
                                    <input type="hidden" id="so_num<?php echo $row_select['delivery_id']; ?>" value="<?php echo $row_select['so_number']; ?>">
                                    <input type="button" name="btn_save" id="btn_save" value="SAVE" class="btn btn-primary" onClick="salesInvoice('<?php echo $row_select['dr_number']; ?>','<?php echo $row_select['delivery_id']; ?>')">
                                </td>
                                 
                                
                        </tr>
                   <?php
							}
						}
                     ?>
					 
                 </tbody>
                </table>
                 
            </div>
      
             		 
         
          </div>
        </div>
      </div>
    </div>
<!--End-Chart-box--> 
    <hr/>
   
     
        
    </div>
 <!---modal-->  

      
    </div>
</div>

 <!--End-breadcrumbs-->
<hr/>
   
<!--end-main-container-part-->

<!--Footer-part-->

<div class="row-fluid">
  <div id="footer" class="span12"><a href="#">Fujihaya Electric  </a> </div>
</div>

<!--end-Footer-part-->

<script src="js/jquery.min.js"></script> 
<script src="js/jquery.ui.custom.js"></script> 
<script src="js/bootstrap.min.js"></script> 
<script src="js/jquery.uniform.js"></script> 
<script src="js/select2.min.js"></script> 
<script src="js/jquery.dataTables.min.js"></script> 
<script src="js/matrix.js"></script> 
<script src="js/matrix.tables.js"></script>
<script>
	function salesInvoice(drnum,dr_id){
		var si_num = $('#si_num'+dr_id).val()
		var so_num = $('#so_num'+dr_id).val()
		if(si_num==''||si_num==0){
			alert("Please type the Sales Invoice Number!");
		}else if(si_num.length<=4){
			alert("Sales Invoice Number should greater than 4 characters long!")
		}else{
			var conf = confirm("Are you sure you of this?")
			if(conf){
				$.ajax({
					type:"POST",
					url:"process/insertInvoice.php",
					data:{drnum:drnum,si_num:si_num,so_num:so_num},
					success:function(data){
						if(data){
							alert("Successfully Submitted!");
							$('#trDr'+dr_id).hide('slow');
						}
					}
				})
			}	
		}
	}
	
	
	/*function checkInvoice(callback,inv){
		$.ajax({
			type:'post',
			url:'process/getInvoice.php',
			data:{inv:inv},
			cache: false,
			success:function(data){
				callback(data);
			}	
		})
	}*/
</script>
<?php

}else{
	  header("location:../index.php");
  }
?>

</body>
</html>
