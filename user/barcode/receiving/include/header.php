<?php include("include/functions.php") ?>
<div id="user-nav" class="navbar navbar-inverse">
    <ul class="nav">
        <li class="dropdown" id="profile-messages"><a title="" href="#" data-toggle="dropdown"
                data-target="#profile-messages" class="dropdown-toggle"><i class="icon icon-user"></i> <span
                    class="text">Welcome <?php echo ucfirst($_SESSION['username']); ?></span><b class="caret"></b></a>
            <ul class="dropdown-menu">
                <li class="divider"></li>
                <li><a href="../../logout.php"><i class="icon-key"></i> Log Out</a></li>
            </ul>
        </li>
        </li>
        <li class="dropdown" id="menu-messages"><a onclick="updateNotif()" href="#" data-toggle="dropdown"
                data-target="#menu-messages" class="dropdown-toggle"><i class="icon icon-envelope"></i> <span
                    class="text">Notification</span><span id="notif" class="label label-important"></span> <b
                    class="caret"></b></a>
            <ul class="dropdown-menu">
                <li class="divider"></li>
                <?php
                $sql = "Select * from notification WHERE notifTo = 'receiving' and ifView = 'no'";
                $result = mysqli_query($con,$sql);
                $count = mysqli_num_rows($result);
                if($count!=0){
                    while($row = mysqli_fetch_assoc($result)){
            ?>
                <li><a class="sInbox" title="" href="#"><i
                            class="icon-envelope"></i><?php echo $row['barcode']." ".getMssage($con,$row['messageId'])." on  ".$row['notifdate']; ?></a>
                </li>
                <li class="divider"></li>
                <?php  			
                    }
                }
          
          ?>
            </ul>
        </li>
        <li class=""><a title="" href="#"><i class="icon icon-cog"></i> <span class="text">Settings</span></a></li>
        <li class=""><a title="" href="../../logout.php"><i class="icon icon-share-alt"></i> <span
                    class="text">Logout</span></a></li>
    </ul>
</div>
<script>
load_notif();

function load_notif() {
    //setInterval(
    function loadpage() {
        $.ajax({
            type: 'post',
            url: 'process/countNew.php',
            success: function(data) {
                if (data != 0) {
                    $('#notif').html(data);
                } else {
                    $('#notif').html('')
                }
            }
        })
    }
    //,2000)
}

function updateNotif() {
    $.ajax({
        type: 'post',
        url: 'process/updateNotif.php',
        success: function(data) {}
    })

}
</script>