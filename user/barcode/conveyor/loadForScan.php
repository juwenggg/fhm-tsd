<?php
  session_start();
  include("../../../connection/connection.php");
  if(isset($_SESSION['username'])&&$_SESSION['department']=="conveyor"){
	  include("include/cookie.php");

?>
		<table class="table table-bordered table-striped">
                <thead>
                  <tr>
                    <th>BARCODE</th>
                   </tr>
                </thead>
                <tbody>
                  <?php
                      $sql5 = "SELECT c.* FROM conveyor c LEFT JOIN parts p ON c.barcode = p.barcode  WHERE c.start_date IS NULL AND p.`isSet`='yes'  ORDER BY c.start_date DESC";
                      $result5 = mysqli_query($con,$sql5);
                      $countItemParts = mysqli_num_rows($result5);
                      if($countItemParts!=0){
                          while($row5 = mysqli_fetch_assoc($result5)){
							  $barcode = $row5['barcode'];;
                      ?>
                                  <tr>
                                  	<td><?php echo $barcode ?></td> 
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