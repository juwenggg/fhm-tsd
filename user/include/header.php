<div id="user-nav" class="navbar navbar-inverse">
  <ul class="nav">
    <li  class="dropdown" id="profile-messages" ><a title="" href="#" data-toggle="dropdown" data-target="#profile-messages" ><i class="icon icon-user"></i>  <span class="text">Welcome <?php echo ucfirst($_SESSION['username']); ?></span><b class="caret"></b></a>
	<ul class="dropdown-menu">
        <li class="divider"></li>
        <li><a href="../user/logout.php"><i class="icon-key"></i> Log Out</a></li>
      </ul>
    </li>
    <?php  if($_SESSION['department']=="cad"){
		$user = $_SESSION['id']; 
	?>
   <li class="dropdown" id="menu-messages"><a href="#" onclick="updateNotif()" data-toggle="dropdown" data-target="#menu-messages" class="dropdown-toggle"><i class="icon icon-envelope"></i> <span class="text">Notification</span><span id="notif" class="label label-important"></span> <b class="caret"></b></a>
      <ul class="dropdown-menu" style="height:500px; overflow-y: auto">
      <?php
	  		$sql = "
				SELECT 
					ai.* 
				FROM 
					approved_item ai
				LEFT JOIN	
					item i
				ON
					ai.item_number = i.`item_number` AND ai.so_number = i.`so_number`	
				WHERE cadInCharge = '$user' AND isUploaded = 'no' AND i.`status` = 'pending'
	
			
			";
			$result = mysqli_query($con,$sql);
			$count = mysqli_num_rows($result);
			if($count!=0){
				while($row = mysqli_fetch_assoc($result)){
		?>
        		<li><a class="sInbox" title="" href="select_item.php?so_number=<?php echo $row['so_number'] ?>"><i class="icon-envelope"></i>New Approved item on so number : <?php echo $row['so_number'] ?> ,item number : <?php echo $row['item_number'] ?></a></li>
       			<li class="divider"></li>
      <?php  			
				}
			}
	  
	  ?>
     	
      </ul>
    </li>
     <?php }?>
    <?php  if($_SESSION['department']=="admin"){ ?>
    <li class=""><a title="" href="../user/admin-settings.php"><i class="icon icon-cog"></i> <span class="text">Settings</span></a></li>
    <?php }?>
    <?php  if($_SESSION['department']=="tsd"){ ?>
    <li class=""><a title="" href="../user/tsd-settings.php"><i class="icon icon-cog"></i> <span class="text">Settings</span></a></li>
    <?php }?>
    <?php  if($_SESSION['department']=="cad"){ ?>
    <li class=""><a title="" href="../user/cad-settings.php"><i class="icon icon-cog"></i> <span class="text">Settings</span></a></li>
    <?php }?>
    <!--<li class=""><a title="" href=""><i class="icon icon-cog"></i> <span class="text">Settings</span></a></li>-->
    <li class=""><a title="" href="../user/logout.php"><i class="icon icon-share-alt"></i> <span class="text">Logout</span></a></li>
  </ul>
</div>

<script>
	load_notif();
	function load_notif(){
			//setInterval(
			function loadpage(){
				$.ajax({
					type:'post',
					url:'process/countNew.php',
					success:function(data){
						if(data!=0){
							$('#notif').html(data);
						}else{
							$('#notif').html('')
						}
					}
				})			
			}
		//,2000)
	}

</script>