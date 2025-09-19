<?php
	session_start();
	include("../../../connection/connection.php");
	date_default_timezone_set("Asia/Manila");
	//$remark= $_POST['updateRemarks']
	//$ava = $_POST['availability'];
if (isset($_SESSION['username']) && $_SESSION['department'] == "ppic") {

    $user_by = $_SESSION['id'];
    $myCheckboxes = $_POST['myCheckboxes'];
    $table = $myCheckboxes[0]['table']; //table type if its table1,table2,table3 or table4
    $date = date('Y-m-d');

    foreach ($myCheckboxes as $checkbox) {
  echo  $def_id = $checkbox['logsid'];
  echo  $po_number = $checkbox['po_number'];
  echo  $so_number = $checkbox['so_number'];
  echo  $item_number = $checkbox['item_number'];

        $sql = "UPDATE merchandising_defectivelogs SET pur_status = 'Completed' WHERE logsid = '$def_id' ";
        $res = $con->query($sql);
    }

}
?>