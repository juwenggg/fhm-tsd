<?php
  session_start();
  include("../../connection/connection.php");
  if(isset($_SESSION['username'])&&$_SESSION['department']=="accubend1"){
	  include("include/cookie.php");
	  $control_number = $_GET['control_number'];
	  function getSoNumber($con,$ctrl){
		$sql1 = "SELECT so_number from control_number WHERE ctrl_num = '$ctrl' ";
		$result1 = mysqli_query($con,$sql1);
		$data = mysqli_fetch_row($result1);
		if($result1){
			return $data[0];
		}else{
			return 'Invalid Data'	;
		}
	}
?> 
    <div class="row-fluid">
      <div class="span6">
        <div class="widget-box">
          <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
            <h5>Metal Forming</h5>
          </div>
          <div class="widget-content" id="metal_p" style="overflow-y:scroll; height:150px">
          
          	<?php
				$sql = "Select * from metal_forming WHERE control_number = '$control_number'";
				$qry = mysqli_query($con,$sql);
				$count = mysqli_num_rows($qry);
				if($count!=0){
					while($row = mysqli_fetch_assoc($qry)){
						echo '<a href="#">'.$row['barcode'].'</a>'.'<br>';
					}
				}
			
			?>
            
          </div>
        </div>
      </div>
      <div class="span6">
        <div class="widget-box">
          <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
            <h5>Welding</h5>
          </div>
          <div class="widget-content" id="welding_p" style="overflow-y:scroll; height:150px">
			<?php
                $sql1 = "Select * from welding WHERE control_number = '$control_number'";
                $qry1 = mysqli_query($con,$sql1);
                $count1 = mysqli_num_rows($qry1);
                if($count1!=0){
                    while($row1 = mysqli_fetch_assoc($qry1)){
				?>
                		<a href="#"><?php echo $row1['barcode'] ?></a><br/>		
            <?php            
                    }
                }
            ?>
          </div>
        </div>
      </div>
        <div class="row-fluid">
       <div class="span6">
        <div class="widget-box">
          <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
            <h5>Painting</h5>
          </div>
          <div id="painting_p" class="widget-content" style="overflow-y:scroll; height:150px">
			<?php
                $sql2 = "Select * from painting WHERE control_number = '$control_number'";
                $qry2 = mysqli_query($con,$sql2);
                $count2 = mysqli_num_rows($qry2);
                if($count2!=0){
                    while($row2 = mysqli_fetch_assoc($qry2)){
			?>			
            		<a href="#"><?php  echo $row2['barcode']?></a><br/>
             <?php           
                    }
                }
            
            ?> 
          </div>
        </div>
      </div>
      <div class="span6">
        <div class="widget-box">
          <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
            <h5>FH RECEIVING</h5>
          </div>
          <div id="receiving_p" class="widget-content" style="overflow-y:scroll; height:150px">
          	<?php
                $sql3 = "Select * from receiving WHERE control_number = '$control_number'";
                $qry3 = mysqli_query($con,$sql3);
                $count3 = mysqli_num_rows($qry3);
                if($count3!=0){
                    while($row3 = mysqli_fetch_assoc($qry3)){
			?>			
            		<a href="#"><?php  echo $row3['barcode']?></a><br/>
             <?php           
                    }
                }
            
            ?> 
          </div>
        </div>
      </div>
      
    
<?php  
  }
?>

