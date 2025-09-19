<?php
  session_start();
  include("../../../connection/connection.php");
  if(isset($_SESSION['username'])&&$_SESSION['department']=="conveyor"){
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
						SELECT c.barcode,c.end_date FROM conveyor c 
						LEFT JOIN so_number s ON c.so_number = s.so_number 
						WHERE c.end_date IS NOT NULL AND s.status = 'pending'  AND 
						c.end_date > CURDATE()
						ORDER BY c.end_date DESC
					  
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
		<script src="js/jquery.dataTables.min.js"></script>
		<script src="js/matrix.tables.js"></script>	
<?php

  }
  ?>