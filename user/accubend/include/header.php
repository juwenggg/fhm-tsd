
<div id="user-nav" class="navbar navbar-inverse">
  <ul class="nav">
    <li  class="dropdown" id="profile-messages" ><a title="" href="#" data-toggle="dropdown" data-target="#profile-messages" class="dropdown-toggle"><i class="icon icon-user"></i>  <span class="text">Welcome <?php echo ucfirst($_SESSION['username']); ?></span><b class="caret"></b></a>
		<ul class="dropdown-menu">
			<li class="divider"></li>
			<li><a href="./../logout.php"><i class="icon-key"></i> Log Out</a></li>
		</ul>
    </li>
	<?php  if($_SESSION['department']=="accubend"){ ?>
     <li class="accubend-settings"><a title="" href="#"><i class="icon icon-cog"></i> <span class="text">Settings</span></a></li>
     <?php }?>
     <?php  if($_SESSION['department']=="accubend1"){ ?>
     <li class="dropdown" id="menu-messages"><a onclick="updateNotif()"  href="#" data-toggle="dropdown" data-target="#menu-messages" class="dropdown-toggle"><i class="icon icon-envelope"></i> <span class="text">Notification</span><span id="notif" class="label label-important"></span> <b class="caret"></b></a>
        <ul class="dropdown-menu">
         	<li class="divider"></li>
             <?php
                $sql = "Select * from assign_ctrl WHERE is_finished = 'yes' and isView = 'no'";
                $result = mysqli_query($con,$sql);
                $count = mysqli_num_rows($result);
                if($count!=0){
                    while($row = mysqli_fetch_assoc($result)){
            ?>
                    <li><a class="sInbox" title="" href="#"><i class="icon-envelope"></i>Conctrol number <?php echo  $row['ctrl_number'] ?> has been finished</a></li>
                    <li class="divider"></li>
          <?php  			
                    }
                }else if($count>=10){
					?>
                    <li class="divider"><a>See More..</a></li>
           <?php         
				}
          
          ?>
         </ul>	
       </li>   
      		<li id="accubend1-settings" class=""><a title="" href="#"><i class="icon icon-cog"></i> <span class="text">Settings</span></a></li>
     <?php }?>
    
     <li class=""><a title="" href="./../logout.php"><i class="icon icon-share-alt"></i> <span class="text">Logout</span></a></li>
  </ul>
</div>

