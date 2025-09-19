<?php
  session_start();
  include("../../../connection/connection.php");
  if(isset($_SESSION['username'])&&$_SESSION['department']=="metal"){
	  include("include/cookie.php");

?>
		<link rel="stylesheet" href="css/matrix-style.css" />
		<table id="out_parts" class="table table-bordered table-striped data-table">
                <thead>
                  <tr>
                    <th>BARCODE</th>
                    <th>DATE OUT</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                      $sql5 = "
						SELECT m.barcode , m.end_date 
						FROM metal_forming m 
						LEFT JOIN so_number s ON m.so_number = s.so_number 
						WHERE m.end_date IS NOT NULL AND s.status = 'pending' AND m.end_date > CURDATE()  
						ORDER BY m.end_date DESC
						";
                      $result5 = mysqli_query($con,$sql5);
                      $countItemParts = mysqli_num_rows($result5);
                      if($countItemParts!=0){
                          while($row5 = mysqli_fetch_assoc($result5)){
                      ?>
                                  <tr>
                                      <td><?php echo $row5['barcode']; ?></td>
                                      <td><?php echo $row5['end_date'] ?></td>
                                  </tr>
                  <?php    		
                          }
                      }
                  ?>
                
               </tbody>
             </table>
			 
			<script>
				$('.data-table').dataTable({
					"bJQueryUI": true,
					"sPaginationType": "full_numbers",
					"sDom": '<""l>t<"F"fp>'
				})
			</script>
<?php

  }
  ?>
