<?php
  session_start();
  include("../../../connection/connection.php");
  include("include/functions.php");
  if(isset($_SESSION['username'])&&$_SESSION['department']=="receiving"){
	  include("include/cookie.php");

?>
		<table class="table table-bordered table-striped">
                <thead>
                  <tr>
                    <th>BARCODE</th>
                    <th>REMARKS</th>
                    <th>REJECTED DATE</th>
                    <th>REJECTED BY</th>
                    <th>REQUESTED TO</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                      $sql5 = "SELECT * FROM reject_report WHERE department = 'receiving' ORDER BY reject_date DESC";
                      $result5 = mysqli_query($con,$sql5);
                      $countItemParts = mysqli_num_rows($result5);
                      if($countItemParts!=0){
                          while($row5 = mysqli_fetch_assoc($result5)){
                      ?>
                                  <tr>
                                      <td><?php echo $row5['barcode']; ?></td>
                                      <td><?php echo $row5['remarks'] ?></td>
                                      <td><?php echo $row5['reject_date'] ?></td>
                                      <td><?php echo strtoupper(getUsername($con,$row5['reject_by'])) ?></td>
                                      <td><?php echo strtoupper($row5['submitTo'])  ?></td>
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