<?php
session_start();
include("../../../connection/connection.php");
date_default_timezone_set("Asia/Manila");

if (isset($_SESSION['username']) && $_SESSION['department'] == "ppic") {

$user_by = $_SESSION['id'];//the id of the user 
$del_id = trim($_POST['del_id']);//the id from the modal of the tb2_data.php

$sql = "SELECT * FROM mer_ppic WHERE ppic_id = '$del_id'";
$res = $con->query($sql);
if($res->num_rows>0){
 while($row = $res->fetch_assoc()){
 echo   $so = $row['so_number'];
  echo  $item = $row['item_number'];
  echo  $po = $row['po_number'];
         $sql_chk1 = "SELECT
            COUNT(po_number) AS po_counter
            FROM mer_ppic
            WHERE so_number = '$so' AND item_number = '$item'";
            $result_chk1 = $con->query($sql_chk1);
            if($result_chk1->num_rows>0){
                while ($row = $result_chk1->fetch_assoc()) {
                      $po_meter = $row['po_counter'];
                     echo "po_meter" . $po_meter;
                     //this will never hit zero if its zero it mean the delete trigger first then the update will never occur and if this zero there is no id or any data to get with compare to the old file for this one
                     if($po_meter <= 1){
                      $sql_cha1 = "UPDATE merchandising_task SET po_status = 'emoved', bom_status = 'none', boc_status = 'none' WHERE Department_Id = 2 AND so_number = '$so' AND item_number = '$item'";
                            $res_cha1 = $con->query($sql_cha1);

                            $sql_rev1 = "UPDATE merchandising_task SET Status = 'Pending', Status_End_Date = '0000-00-00', Status_By = '$user_by' WHERE Department_Id = 2 AND item_number = '$item' AND so_number = '$so'";
                            $res_rev1 = $con->query($sql_rev1);

                            $sql_rev2 = "UPDATE merchandising_task SET Status = 'Pending', Status_Start_Date = '0000-00-00' WHERE Department_Id = 3 AND item_number = '$item' AND so_number = '$so'";
                            $res_rev2 = $con->query($sql_rev2);

                            if ($res_cha1 && $res_rev1 && $res_rev2) {
                                $sql_del1 = "DELETE FROM mer_ppic WHERE ppic_id = '$del_id'";
                                $res_del1 = $con->query($sql_del1);
                            } else {
                                echo "Error updating merchandising_task table";
                            }
                    }else{
                       //just delete it normaly
                         $sql_del1 = "DELETE FROM mer_ppic WHERE ppic_id = '$del_id'";
                        $res_del1 = $con->query($sql_del1);
                    }
            }
        }
   // $sql_del1 = "DELETE FROM mer_ppic WHERE ppic_id = '$del_id'";
   // $res_del1 = $con->query($sql_del1);

        //change later na tatamaan pa  din yun sa none nan table bom_status at boc_status
       // $sql_cha1 = "UPDATE merchandising_task SET bom_status = 'none', boc_status = 'none' WHERE Department_Id = 2 AND so_number = '$so' AND item_number = '$item'";

      //  $sql_rev1 = "UPDATE merchandising_task SET Status = 'Pending', Status_End_Date = '0000-00-00', Status_By = '$user_by' WHERE Department_Id = 2 AND item_number = '$item' AND so_number = '$so'";
      //  $res_rev1 = $con->query($sql_rev1);
       // $sql_rev2 = "UPDATE merchandising_task SET Status = 'Pending', Status_Start_Date = '0000-00-00' WHERE Department_Id = 3 AND item_number = '$item' AND so_number = '$so'";
      //  $res_rev2 = $con->query($sql_rev2);

    }
}

/*
old used
$user_by = $_SESSION['id'];//the id of the user
$del_id = trim($_POST['del_id']);//the id from the modal of the tb2_data.php

$sql_del1 = "DELETE FROM mer_ppic WHERE ppic_id = '$del_id'";
$res_del1 = $con->query($sql_del1);

*/




}
?>