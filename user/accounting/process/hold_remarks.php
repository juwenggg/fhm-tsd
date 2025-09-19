<?php
	session_start();
	include("../../../connection/connection.php");
	date_default_timezone_set("Asia/Manila");
    include("../include/functions.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="accounting"){
        $user = cleanVariable($con,$_SESSION['id']);
		$item_number = cleanVariable($con,$_POST['item_number']);

        if($item_number!=null){
            $sql = "
                SELECT 
                    ih.*,
                    u.`fullname` 
                FROM
                    item_hold ih 
                    LEFT JOIN USER u 
                    ON ih.`hold_by` = u.`user_id` 
                WHERE ih.`item_id` = '$item_number' 
				";
            $query = $con->query($sql);
            if($query->num_rows>0){
                while($row = $query->fetch_assoc()){ ?>
                    <p>
                        <span class="msg-block"><img <?php echo ($row['hold_by']!=$user?'src="img/demo/av1.jpg"':'src="img/demo/av2.jpg"'); ?>   alt="" /><strong><?php echo $row['fullname'] ?></strong> 
                            <span class="time"><?php echo $row['date_hold']; ?></span>
                            <span class="msg">
                                <?php echo $row['remarks']; ?>
                            </span>
                        </span>
                    </p>        
        <?php  }
            }
        }else{
            echo "Item is required!";
        }
	}
?>
