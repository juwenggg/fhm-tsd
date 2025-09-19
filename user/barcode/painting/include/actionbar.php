<?php
include("../../../connection/connection.php");
?>
<div class="quick-actions_homepage">
      <ul class="quick-actions">
        <li class="bg_lb"> <a href="accept_ctrlnumber.php"> <i class=" icon-bookmark"></i> <span class="label label-important">
        <?php 
        	 $sql_select_new = "SELECT new_ctrl FROM control_number WHERE  new_ctrl='yes' and is_approved='yes' GROUP BY ctrl_num";
		 	 $result = mysqli_query($con, $sql_select_new);
				$total = 0;
		 	 if(mysqli_num_rows($result)>0){
				
				while($row = mysqli_fetch_assoc($result)){
					 $total+=count($row['new_ctrl']);
				}
			 }else{
				 echo '';	
			}
			
			echo $total;
        ?>
        </span> New Control Number </a> </li>
        <!--<li class="bg_lg span3"> <a href="#"> <i class="icon-signal"></i> List Of SO Number</a> </li>-->	
 


      </ul>
    </div>	