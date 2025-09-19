 <div class="quick-actions_homepage">
      <ul class="quick-actions">
        <li class="bg_lb"> <a href="accept_ctrlnumber.php"> <i class=" icon-bookmark"></i> <span class="label label-important">
        <?php 
        	 $sql_select_new = "SELECT new_ctrl FROM control_number WHERE new_ctrl='yes' and is_approved='yes'";
		 	 $result = mysqli_query($con, $sql_select_new);
			 $counter = mysqli_num_rows($result);
			 echo $counter;
        ?>
        </span> New Control Number </a> </li>
		</ul>
    </div>	