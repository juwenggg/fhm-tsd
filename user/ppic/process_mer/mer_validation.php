<?php
session_start();
include("../../../connection/connection.php");
date_default_timezone_set("Asia/Manila");
if (isset($_SESSION['username']) && $_SESSION['department'] == "ppic") {
    $user_by = $_SESSION['id'];
    $myCheckboxes = $_POST['myCheckboxes'];
    $table = $myCheckboxes[0]['table']; //table type if its table1,table2,table3 or table4
    $by = $_SESSION['id'];
    $date = date('Y-m-d');
    $stock = $_POST['stock']; //need this for val
    switch ($table) {
/****************************** BREAK LINE ******************************/
/**THIS IS TABLE 2**/
case 'table2':
    $val_msg2 = []; // Initialize an array to hold validation messages
    foreach ($myCheckboxes as $checkbox) {
        $item_num = $checkbox['item_num'];
        $po = $checkbox['po_number'];
        $so = $checkbox['so_number'];
        $bo = $checkbox['bo_type'];
        $remark = $checkbox['updateRemarks'];
        $etac = $checkbox['etac_date'];

        // Your existing SQL query logic here
        if ($stock === 'stock') {
            //with stock
            $sql_val1 = "SELECT
                            mp.`so_number`,
                            mp.`item_number`,
                            mp.`ppic_status` AS po_stat,
                            mp.`po_status` AS po_com,
                            IFNULL(mt.dept_stat, 'good') AS dept_stat,
                            GROUP_CONCAT( CASE WHEN mp.`po_status` = 'Completed' THEN mp.`po_number` END ORDER BY mp.`po_number` SEPARATOR ',') AS po_base
                        FROM
                            mer_ppic mp
                        LEFT JOIN
                            mer_po po ON mp.po_number = po.po_number
                        LEFT JOIN(
                            SELECT
                            mt.`so_number`,
                            mt.`item_number`,
                            mt.`status` AS dept_stat
                            FROM merchandising_task mt
                             WHERE
                            mt.`so_number`  = '$so'
                        AND mt.`item_number` = '$item_num'
                        AND mt.`Department_id` = 4
                        AND mt.`status` = 'Completed'
                        AND mt.`status_start_Date` != '0000-00-00'
                        AND mt.`status_end_date` != '0000-00-00'
                        GROUP BY
                            mt.`so_number`,
                            mt.`item_number`
            ) mt ON mp.so_number = mt.so_number AND mp.item_number = mt.item_number
                        WHERE
                            mp.`so_number`  = '$so'
                        AND mp.`item_number` = '$item_num'
                        AND po.`status` = 'Completed'
                        GROUP BY
                            mp.`so_number`,
                            mp.`item_number`
                            ";
                $res_val1 = $con->query($sql_val1);
                $val_msg2 = []; // Initialize an empty array to hold messages
                $completed_flag = false; // Flag to indicate if any item is completed
                if ($res_val1->num_rows > 0) {
                    while ($row = $res_val1->fetch_assoc()) {
                       $po_base = $row['po_base'];
                       $dept_stat = $row['dept_stat'];
                       $po_com = $row['po_com'];
                       if ($dept_stat === 'Completed') {
                        $completed_flag = true; // Set the flag and prepare the warning message
                        $val_msg2[] = [
                            'message' => 'Just Updated',
                        ];
                        break; // Exit the loop since we don't need to check further
                        }else if($po_com === 'Completed'){
                             $val_msg2[] = [
                                'item_num' => $item_num,
                                'po_num' => $po_base,
                                'message' => 'some po is completed',
                                'so_number' => $so
                            ];
                            //maybe another query here for the fpft
                           // $sql_qa = ""


                        break;
                        } else {
                        // Collect messages for items that are not completed
                            $val_msg2[] = [
                                'item_num' => $item_num,
                                'message' => $po_base,
                                'so_number' => $so
                            ];
                        }
                    }
                }


        }else{// else here for no stock or without stock
            $sql_val2 = "SELECT
                            i.`so_number`,
                            i.`item_number`,
                            i.`qty`,
                             IFNULL(SUM(ft.`qty`),0) AS total
                        FROM
                            mer_fpft ft
                        LEFT JOIN
                            item i ON ft.`so_number` = i.`so_number` AND ft.`item_number` = i.`item_number`
                        WHERE
                            ft.`so_number`  = '$so'
                            AND ft.`item_number` = '$item_num'
                        GROUP BY
                            ft.`so_number`,
                            ft.`item_number`
                          ";
                        $res_val2 = $con->query($sql_val2);
                        if ($res_val2->num_rows > 0) {
                            while ($row = $res_val2->fetch_assoc()) {
                                $qty2 = $row['qty'];
                                $total2 = $row['total'];
                                if($qty2 === $total2){
                                    $val_msg2[] = [
                                          'message' =>  'This line item was release just a moment ago no more changes can be happen'
                                    ];
                                }
                            }
                        }

         }


    }//foreach checkbox

    // Check if there are any validation messages
    if (!empty($val_msg2)) {
        echo json_encode([
            'status' => 'validation2',
            'messages' => $val_msg2, // Return the array of messages
        ]);
    }else {
        echo json_encode([
            'status' => 'success',
            'message' => 'No existing PO',
        ]);
    }
break;
/****************************** BREAK LINE ******************************/

/****************************** BREAK LINE ******************************/
/**THIS IS TABLE 3**/
case 'table3':
               $val_msg3 = [];
               foreach ($myCheckboxes as $checkbox) {
                        $tb_id =  $checkbox['ppic_id'];
                        $item_num = $checkbox['item_num'];
                        $so = $checkbox['so_number'];
                        $po = $checkbox['po_number'];//po in td
                        //val for completed po
                        $sql_val3 = "SELECT * FROM mer_po WHERE po_number = '$po' AND status = 'Completed' ";
                        $res_val3 = $con->query($sql_val3);
                        if($res_val3->num_rows>0){
                           $val_msg3[] = [
                                      'message' =>  'The inputed PO Number has a Status of Completed'
                            ];
                        }

                        //val for fpft release
                        $sql_val33 = "SELECT
                                    i.`so_number`,
                                    i.`item_number`,
                                    i.`qty`,
                                    IFNULL(SUM(ft.`qty`),0) AS total
                                    FROM
                                    mer_fpft ft
                                    LEFT JOIN
                                    item i ON ft.`so_number` = i.`so_number` AND ft.`item_number` = i.`item_number`
                                    WHERE
                                    ft.`so_number`  = '$so'
                                    AND ft.`item_number` = '$item_num'
                                    GROUP BY
                                    ft.`so_number`,
                                    ft.`item_number`
                                    ";
                        $res_val33 = $con->query($sql_val33);
                            if ($res_val33->num_rows > 0) {
                                while ($row = $res_val33->fetch_assoc()) {
                                    $qty3 = $row['qty'];
                                    $total3 = $row['total'];
                                    if($qty3 === $total3){
                                        $val_msg3[] = [
                                          'message' =>  'This line item was release just a moment ago no more changes can be happen'
                                      ];
                                  }

                              }
                          }





                }//foreach checkbox
                if (!empty($val_msg3)) {
                    echo json_encode([
                        'status' => 'validation3',
                    'messages' => $val_msg3, // Return the array of messages
                ]);
                } else {
                    echo json_encode([
                        'status' => 'success'
                    ]);
                }

break;


/****************************** BREAK LINE ******************************/


/****************************** BREAK LINE ******************************/
/** THIS IS TABLE 4**/
       case 'table4':
            $val_msg4 = [];//tmp store the message
            foreach ($myCheckboxes as $checkbox) {
                    $item_num = $checkbox['item_num'];
                    $so = $checkbox['so_number'];
                    $bo = $checkbox['bo_type'];
                    $remark = $checkbox['updateRemarks'];
                    $etac = $checkbox['etac_date'];

                    $sql_chk = "SELECT
                                    i.`so_number`,
                                    i.`item_number`,
                                    i.`qty`,
                                    (IFNULL(sp.`sp_lock`, 'goods')) AS sp_lock,
                                     IFNULL(SUM(ft.`qty`),0) AS total
                                FROM
                                    mer_fpft ft
                                LEFT JOIN (
                                    SELECT
                                        sp.`status` AS sp_lock, sp.`so_number`,
                                        sp.`item_number`
                                    FROM
                                        merchandising_task sp
                                    WHERE
                                        sp.`Department_Id` = 4
                                    AND sp.`Status` != 'Pending'
                                    AND sp.`Status_Start_Date` != '0000-00-00') sp ON ft.`so_number` = sp.`so_number` AND ft.`item_number` = sp.`item_number`
                                LEFT JOIN
                                    item i ON ft.`so_number` = i.`so_number` AND ft.`item_number` = i.`item_number`
                                WHERE
                                    ft.`so_number` = '$so'
                                AND ft.`item_number` = '$item_num' ";
                    $res_chk = $con->query($sql_chk);
                    if($res_chk->num_rows>0){
                        while($row = $res_chk->fetch_assoc()){
                                $qty4 = $row['qty'];
                                $total4 = $row['total'];
                           if($qty4 === $total4){
                             $val_msg4[] = [
                                'message' =>  'This line item just release a moment ago' //this is the data i remove the 'This line item is already labeled as completed based on this PO Number:'
                            ];
                           }
                        }//while
                    }
            }//foreach checkbox
            if (!empty($val_msg4)) {
                echo json_encode([
                    'status' => 'validation4',
                    'messages' => $val_msg4, // Return the array of messages
        ]);
            } else {
                echo json_encode([
                    'status' => 'success'
                ]);
            }


       break;
/****************************** BREAK LINE ******************************/
       case 'table1': //just put the success to prevent error for table1 there are no current validation input here
           echo json_encode([
                    'status' => 'success'
                ]);
       break;

       //for future used
       case '':
       break;

       default:
       break;
   }



}



 //echo "not stock";
                    // if a status that has a po completed and want to add a new po that will became pending trigger that validaition to return from fpft to warehouse
                /*    $sql_val2 = "SELECT
                    so_number,
                    item_number,
                    IFNULL(COUNT(CASE WHEN po_status = 'Completed' THEN 1 END), NULL) AS com,
                    IFNULL(COUNT(CASE WHEN po_status != 'Completed' THEN 1 END), NULL) AS pen
                    FROM  mer_ppic WHERE so_number =
                    GROUP BY so_number,item_number";
                    $res_val2 = $con->query($sql_val2);
                    if($res_val2->num_rows>0){
                        while($row = $res_val->fetch_assoc()){
                            $com = $row['com'];
                            $pen = $row['pen'];
                        }
                            if($com !== 0){
                                echo json_encode([
                                    'status' => 'po com'
                                ])
                            }else{

                            }



                    }
*/
                      /*echo json_encode([
                        'status' => 'success',
                        'message' => 'No existing PO',
                    ]);
                    */