<?php
session_start();
include("../../../connection/connection.php");
if (isset($_SESSION['username']) && $_SESSION['department'] == "accounting") {


  if (isset($_POST['h_id']) && isset($_POST['billdate']) && isset($_POST['amount']) && isset($_POST['invoice_number'])  && isset($_POST['billing_type']) && isset($_POST['so_number'])) {
    date_default_timezone_set("Asia/Manila");
    $id = $_POST['h_id'];//id or mer billing do not delete to prevent confuse in same item_number and dr_number
    $datebill = $_POST['billdate'];
    $amount = $_POST['amount'];
    $invo = $_POST['invoice_number'];
    $billing_type = $_POST['billing_type'];
    $so_number = $_POST['so_number'];
   // $dr_number = $_POST['dr_number'];
   // $item_number = $_POST['item_number'];
    $user_by = $_SESSION['id'];
    $date = date('Y-m-d');


  $sql_full = "SELECT * FROM mer_billing WHERE id = '$id'";
  $res_full = $con->query($sql_full);
  if($res_full->num_rows>0){
    while ($row = $res_full->fetch_assoc()) {
      $dr_number = $row['dr_number'];
      $item_number = $row['item_number'];
    }
 
   $sql_val = "SELECT 
    mb.`id`,
    mb.`dr_number`,
    mb.`so_number`,
    mb.`item_number`,
    other_amount,
    billed
    FROM
    mer_billing mb
    LEFT JOIN  
    merchandising_dr dr ON mb.dr_number = dr.dr_number AND mb.so_number = dr.so_number AND mb.item_number = dr.item_number
    LEFT JOIN (
    SELECT 
    dr.`so_number`,
    dr.`item_number`,
    dr.`dr_number`,
    SUM(dr.`qty` * i.`unit_price`) AS billed
    FROM  
    item i
    LEFT JOIN merchandising_dr dr ON i.so_number = dr.so_number AND i.item_number = dr.item_number
    WHERE dr.so_number = '$so_number' AND dr.item_number = '$item_number' AND dr.dr_number = '$dr_number'
    GROUP BY dr.dr_number,dr.so_number,dr.item_number
    ) dl ON mb.so_number = dl.so_number AND mb.item_number = dl.item_number
    LEFT JOIN (
    SELECT 
    mb.`id`,
    mb.`dr_number`,
    mb.`so_number`,
    mb.`item_number`,
    SUM(mb.`amount`) AS other_amount
    FROM
    mer_billing mb
    LEFT JOIN  
    merchandising_dr dr ON mb.dr_number = dr.dr_number AND mb.so_number = dr.so_number AND mb.item_number = dr.item_number
    WHERE mb.so_number = '$so_number' AND mb.item_number = '$item_number'
    AND mb.id != '$id' AND mb.dr_number = '$dr_number'
    GROUP BY mb.dr_number) 
    ot ON mb.so_number = ot.so_number AND mb.item_number = ot.item_number
    WHERE mb.so_number = '$so_number' AND mb.item_number = '$item_number' AND mb.dr_number = '$dr_number'
    GROUP BY mb.dr_number";
    $res_val = $con->query($sql_val);
    if ($res_val->num_rows > 0) {
      $row = $res_val->fetch_assoc();
      $total = ((float)$amount  + $row['other_amount'] );
     
      if ($total > $row['billed']) {
        echo 2;
       } else {

        $sql = "UPDATE mer_billing SET invoice_number = '$invo', date_billed = '$datebill', amount = '$amount', billing_type= '$billing_type' where id = '$id'";
        $result = $con->query($sql);

        //check if the merchandising total price is equal to total final billed, if the data will matched, update all the merchandising item status  to ok

          $sql_bill_check = "SELECT 
              i.`so_number`,
              i.`item_number`,
              SUM(i.`qty` * i.unit_price) AS total_price,
              IFNULL(mb.billed, 0) AS billed
              FROM
              item i 
              LEFT JOIN 
              (SELECT 
                mb.`so_number`,
                mb.`item_number`,
                SUM(mb.`amount`) AS billed 
              FROM
                mer_billing mb 
                WHERE mb.`billing_type` = 'final'
                AND mb.`so_number` = '$so_number' AND mb.`item_number` = '$item_number'
              GROUP BY mb.`so_number`,mb.`item_number`
              ) mb 
              ON i.`so_number` = mb.so_number 
            
            WHERE i.`item_type` = 'm' 
              AND i.`status` = 'pending' 
              AND i.`so_number` = '$so_number'
              AND i.`item_number` = '$item_number'";
        $query_bill_check = $con->query($sql_bill_check);
        if ($query_bill_check->num_rows > 0) {
          $row_check = $query_bill_check->fetch_assoc();

          if ($row_check['total_price'] == $row_check['billed']) {

            $sql_update_item =  "UPDATE item SET status = 'ok' WHERE item_type = 'm' AND so_number  = '$so_number' AND item_number  = '$item_number'";
            $con->query($sql_update_item);


            $sql_update_dr = "UPDATE merchandising_dr SET is_billed = 1 WHERE so_number  = '$so_number' AND item_number = '$item_number'";
            $con->query($sql_update_dr);

            $sql_update_task = "UPDATE merchandising_task SET Status= 'Completed', Status_End_Date = '$date' WHERE  so_number = '$so_number' AND item_number = '$item_number' AND Department_Id = 7";
            $con->query($sql_update_task);


            //check all the item status , if all item status is ok, update the so status to ok

            $sql_so = "
            SELECT 
              count(i.`item_id`) total_item,
              sum(if(i.`status` = 'ok', 1, 0)) total_ok 
            FROM
              item i 
              
              where i.`so_number` = '$so_number'
               ";
            $query_so = $con->query($sql_so);
            if ($query_so->num_rows > 0) {
              $row_so = $query_so->fetch_assoc();

              if ($row_so['total_item'] == $row_so['total_ok']) {
                $sql_update_so = "UPDATE so_number SET status = 'ok' WHERE so_number = '$so_number' ";
                $con->query($sql_update_so);
              }
            }
          }
        }
       


        echo 1;
          }//sql_full
      }
    }
  }
}
