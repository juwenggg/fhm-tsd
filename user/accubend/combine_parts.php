<?php
  session_start();
  include("../../connection/connection.php");
  if(isset($_SESSION['username'])&&$_SESSION['department']=="accubend1"){
	  include("include/cookie.php");
	  if(isset($_GET['control_number'])){	
	  $control_number = $_GET['control_number'];

?>
	
		<table id="tbl_mx" class="table table-bordered table-striped">
              <thead>
                <tr>
                  <th>Main Parts</th>
                  <th>Sub Parts</th>
                </tr>
              </thead>
              <tbody>
              <?php
                $sql3 = "Select * from combine_parts WHERE 	control_number = '$control_number' GROUP BY barcode_main ";
                $result = mysqli_query($con,$sql3);
                $count = mysqli_num_rows($result);
                if($count!=0){
                    while($rows = mysqli_fetch_assoc($result)){
                
              ?>
                   <tr>
                      <td><?php echo $rows['barcode_main']; ?></td>
                      <td>
                      <?php
                        $main = $rows['barcode_main'];
                        $sqlsub_parts = "SELECT barcode_parts from combine_parts WHERE barcode_main = '$main' ";
                        $resultsub_parts = mysqli_query($con,$sqlsub_parts);
                        while($row_parts = mysqli_fetch_assoc($resultsub_parts)){
                            
                            echo $row_parts['barcode_parts'].' ,';
                        }
                        ?>
                      </td>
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