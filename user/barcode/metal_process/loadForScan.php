<?php
  session_start();
  include("../../../connection/connection.php");
  if(isset($_SESSION['username'])&&$_SESSION['department']=="metal"){
	  include("include/cookie.php");

?>
		<table class="table table-bordered table-striped">
                <thead>
                  <tr>
                    <th>BARCODE</th>
                    <th>DATE CREATED</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                      $sql5 = "SELECT m.barcode,p.date_created FROM parts p LEFT JOIN metal_forming m ON p.`barcode` = m.`barcode` WHERE p.`barcode` = m.`barcode` AND m.`start_date` IS NULL and p.isSet = 'yes'";
                      $result5 = mysqli_query($con,$sql5);
                      $countItemParts = mysqli_num_rows($result5);
                      if($countItemParts!=0){
                          while($row5 = mysqli_fetch_assoc($result5)){
                      ?>
                                  <tr>
                                      <td><?php echo $row5['barcode']; ?></td>
                                      <td><?php echo $row5['date_created'] ?></td>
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