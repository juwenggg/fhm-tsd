<div id="user-nav" class="navbar navbar-inverse">
  <ul class="nav">
    <li  class="dropdown" id="profile-messages" ><a title="" href="#" data-toggle="dropdown" data-target="#profile-messages" class="dropdown-toggle"><i class="icon icon-user"></i>  <span class="text">Welcome <?php echo ucfirst($_SESSION['username']); ?></span><b class="caret"></b></a>
	<ul class="dropdown-menu">
        <li class="divider"></li>
        <li><a href="./../logout.php"><i class="icon-key"></i> Log Out</a></li>
      </ul>
    </li>

    </li>
    <li class=""><a title="" href="delivery-settings.php"><i class="icon icon-cog"></i> <span class="text">Settings</span></a></li>
    <li class=""><a title="" href="./../logout.php"><i class="icon icon-share-alt"></i> <span class="text">Logout</span></a></li>
  </ul>
</div>