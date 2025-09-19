<?php
	session_start();
	include("../../connection/connection.php");
    if(isset($_POST['item_id'])){
        $item_id =  stripslashes($_POST['item_id']);
        $item_id = mysqli_real_escape_string($con, $item_id);
        $sql = "SELECT * FROM item WHERE item_id = '$item_id'";
        $result = mysqli_query($con,$sql);
        if(mysqli_num_rows($result)>0){
        while($row = mysqli_fetch_assoc($result)){
           $item_number =  $row['item_number'];
           $so_number =  $row['so_number'];
           $qty =  $row['qty'];
           $unit_price =  $row['unit_price'];
           $panel_desc =  $row['panel_desc'];
           
           $data = array('item_number' => $item_number,'so_number'=> $so_number, 'qty'=>$qty,'unit_price'=>$unit_price,'panel_desc'=>$panel_desc);
           echo json_encode($data);
           }
        }
    }
	
	?>