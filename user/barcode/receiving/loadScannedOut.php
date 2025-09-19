<?php
  session_start();
  include("../../../connection/connection.php");
  if(isset($_SESSION['username'])&&$_SESSION['department']=="welding"){
	  include("include/cookie.php");

?>
		<table class="table table-bordered table-striped">
                <thead>
                  <tr>
                    <th>BARCODE</th>
                    <th>DATE OUT</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                      $sql5 = "SELECT * FROM welding WHERE end_date IS NOT NULL ORDER BY end_date DESC";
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

<?php

  }
  ?>