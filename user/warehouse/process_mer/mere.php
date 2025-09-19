<?php
session_start();
include("../../../connection/connection.php");
date_default_timezone_set('Asia/Manila');
//if issue occur again find this ->$uniqueCombo <- date: 12/11/2024

if (isset($_SESSION['username']) && $_SESSION['department'] == "warehouse") {
    if (isset($_POST['rr_num']) && isset($_POST['rr_date']) && isset($_POST['rr_status']) && isset($_POST['myCheckboxes'])) {

        $user_by = $_SESSION['id']; //id session

        if (count($_POST['myCheckboxes']) > 0) {

            $myCheckboxes = $_POST['myCheckboxes']; //result of the selected checkbox
            $table = $myCheckboxes[0]['table']; //table if table 1 or table 
            $rr_num = $_POST['rr_num']; // 
            $date_input = $_POST['rr_date']; //date from the form use for tabl1 as date_received
            $stat = $_POST['rr_status']; // this status is from the form
            $remark = $_POST['remarks'];
            $date = date('Y-m-d'); //its just the current data
            // Get the item numbers for the selected checkboxes

            switch ($table) {
                case 'table1':
                if ($stat == 'Completed') {
                    echo "this is from table 1 completed";
                    foreach ($_POST['myCheckboxes'] as $po) {
                        $po_number =  $po['po_number'];
                        //first part trigger 1/5
                        //Check if the RR is already exist in the PO Number
                        //maybe change this
                        $sql_rr_po = "SELECT * FROM mer_rr WHERE rr_number ='$rr_num' AND po_number = '$po_number'";
                        $query_rr_po = $con->query($sql_rr_po);
                        if ($query_rr_po->num_rows > 0) {
                            echo "po number and item number";
                        } else {
                            //second part trigger 2/5
                            //get the po_number in $sql_d2
                            $sql_d2 = "SELECT
                            ep.*,
                            po.*
                            FROM mer_ppic ep
                            RIGHT JOIN mer_po po ON ep.po_number = po.po_number
                            WHERE ep.po_number = '$po_number'
                            GROUP BY ep.item_number";
                            $res_d2 = $con->query($sql_d2);
                            if ($res_d2->num_rows > 0) {
                                $row = $res_d2->fetch_assoc();
                                $po2 = $row['po_number'];
                                //third part trigger 3/5
                                //another part in which this take to find the all related to the po-number to get some item number and so number
                                $sql_d3 = "SELECT
                                ep.*,
                                po.*
                                FROM mer_ppic ep
                                RIGHT JOIN mer_po po ON ep.po_number = po.po_number
                                WHERE ep.po_number = '$po2' ";
                                $res3 = $con->query($sql_d3);
                                if ($res3->num_rows > 0) {
                                    while ($row = $res3->fetch_assoc()) {
                                        $po_chk = $row['po_number'];
                                        $itm_chk = $row['item_number'];
                                        $so_chk = $row['so_number'];
                                        //third part trigger 3/5
                                        //$sql_d3 called the so_number and item number to be use in sql_d4
                                        $sql_d4 = "SELECT
                                        mp.so_number,
                                        mp.item_number,
                                        COUNT(mp.po_number) AS match_po,
                                        SUM(IF(merp.status = 'Completed',1,0) ) AS completed_po
                                        FROM mer_ppic mp
                                        LEFT JOIN mer_po  merp
                                        ON
                                        mp.po_number = merp.po_number
                                        WHERE mp.po_number = '$po_chk'
                                        GROUP BY
                                        mp.so_number, mp.item_number";
                                        //fourth part trigger 4/5
                                        //$sql4 for
                                        $res4 = $con->query($sql_d4);
                                        if ($res4->num_rows > 0) {
                                            while ($row = $res4->fetch_assoc()) {
                                                $completed_po = $row['completed_po']; //this is for counting of the status so i can know how many pending or partial it is
                                                $match_po = $row['match_po'];
                                            }
                                            //insert and update here ↓
                                            $sql_ref = "INSERT INTO mer_rr (rr_number, po_number, status, remarks, user_received, date_input, date_received )
                                            VALUES ('$rr_num', '$po_number', '$stat' , '$remark', '$user_by' ,'$date', '$date_input' )";
                                            //replace $who -> $user_by for id instead of name
                                            $result_ref = $con->query($sql_ref);
                                            $sql_update_po = "UPDATE mer_po SET status = '$stat' WHERE po_number = '$po_number'";
                                            $res_up5 = $con->query($sql_update_po);
                                            //last trigger part 5/5
                                            if (($res_up5) == TRUE) {
                                                $sql_com = " SELECT
                                                mp.so_number,
                                                mp.item_number,
                                                COUNT(mp.po_number) AS last_match_po,
                                                SUM(IF(merp.status = 'Completed',1,0) ) AS last_completed_po
                                                FROM
                                                mer_ppic mp
                                                LEFT JOIN mer_po  merp
                                                ON
                                                mp.po_number = merp.po_number
                                                WHERE mp.so_number = '$so_chk' AND mp.item_number = '$itm_chk'
                                                GROUP BY
                                                mp.so_number, mp.item_number";
                                                $res_com6 = $con->query($sql_com);
                                                if ($res_com6->num_rows > 0) {
                                                    while ($row = $res_com6->fetch_assoc()) {
                                                        $lmp =  $row['last_match_po'];
                                                        $lcp = $row['last_completed_po'];
                                                    }
                                                    //this part is already recieve the update from res4
                                                    //here trigger the match of two sum and count
                                                    if ($lmp == $lcp) {
                                                        $sql_ep = "SELECT * FROM mer_ppic WHERE po_number = '$po_chk'";
                                                        $res_ep = $con->query($sql_ep);
                                                        if ($res_ep->num_rows > 0) {
                                                            while ($row = $res_ep->fetch_assoc()) {
                                                                $so_mer = $row['so_number']; //both need for the merchandising task
                                                                $item_mer = $row['item_number'];

                                                                $sql_match = "SELECT * FROM merchandising_task WHERE so_number = ? AND item_number = ?";
                                                                $stmt_match = $con->prepare($sql_match);
                                                                $stmt_match->bind_param("ss",  $so_chk, $itm_chk);
                                                                $stmt_match->execute();
                                                                $result_match = $stmt_match->get_result();

                                                                //initiate double completed for the ppic and warehouse
                                                                if ($result_match && $result_match->num_rows > 0) {
                                                                    $sql_update = "UPDATE merchandising_task SET Status = 'Completed', Status_By = ?, Status_End_Date = ? WHERE so_number = ? AND item_number = ? AND Department_Id = 3";
                                                                    $stmt_update = $con->prepare($sql_update); //warehouse
                                                                    $stmt_update->bind_param("ssss", $user_by, $date,  $so_chk, $itm_chk);

                                                                    $sql_2 = "UPDATE merchandising_task SET Status = 'Completed', Status_End_Date = ? WHERE so_number = ? AND item_number = ? AND Department_Id = 2";
                                                                    $stmt_2 = $con->prepare($sql_2); //ppic
                                                                    $stmt_2->bind_param("sss", $date,  $so_chk, $itm_chk);

                                                                    $sql_3 = "UPDATE merchandising_task SET Status = 'Ongoing', Status_Start_Date = ? WHERE so_number = ? AND item_number = ? AND Department_Id = 4";
                                                                    $stmt_3 = $con->prepare($sql_3); //manu
                                                                    $stmt_3->bind_param("sss", $date,  $so_chk, $itm_chk);
                                                                    $stmt_update->execute();
                                                                    $stmt_2->execute();
                                                                    $stmt_3->execute();
                                                                    $stmt_3->close();
                                                                    $stmt_2->close();
                                                                    $stmt_update->close();
                                                                }
                                                            } //while
                                                        } //if $res_ep
                                                        //  echo "(" . $lmp . " == " . $lcp . ")";
                                                        //     echo "if";
                                                    } else {
                                                        //literally do nothing here
                                                    }
                                                }
                                            } else { //this else is for the $res_5 when the == TRUE became FALSE
                                                echo "nothing happen";
                                            }
                                        } //if of res 4
                                    } //res3 while
                                } //res3 if
                            }
                        } //else part
                    } //foreach as po
                } // for completed

                //for partial only
                if ($stat == 'Partial') {
                    foreach ($_POST['myCheckboxes'] as $check) {
                        $po_find = $check['po_number'];
                        $sql_rr_ch = "SELECT * FROM mer_po WHERE po_number = '$po_find'"; //using only po number it will find the rest of the data
                        $res_rr_ch = $con->query($sql_rr_ch);
                        if ($res_rr_ch->num_rows > 0) {
                            while ($row = $res_rr_ch->fetch_assoc()) {
                                $stat_find = $row['status']; //status found it will use the status with the po number
                                //there is something weird at this part get back later
                                $sql_val = "SELECT * FROM mer_po WHERE po_number = '$po_find' AND  status LIKE '%Completed%'";
                                $res_val = $con->query($sql_val);
                                if ($res_val->num_rows < 1) { // < 1 to find it not > 0
                                    //echo "no data match";
                                    $sql_limit = "SELECT * FROM mer_rr WHERE po_number = '$po_find' AND status = '$stat' AND rr_number = '$rr_num' ";
                                    $res_limit = $con->query($sql_limit);
                                    if ($res_limit->num_rows) {
                                        echo "already in the database"; //this will prevent any duplication
                                    } else {
                                        $sql_ref = "INSERT INTO mer_rr (rr_number, po_number, status, remarks, user_received, date_input, date_received )
                                        VALUES ('$rr_num', '$po_find', '$stat' , '$remark', '$user_by' ,'$date', '$date_input' )";
                                        $result_ref = $con->query($sql_ref);
                                        $sql_up = "UPDATE mer_po SET Status = '$stat' WHERE po_number = '$po_find'";
                                        $res_up = $con->query($sql_up);
                                    }
                                } else {
                                    echo "Stat of Completed has found";
                                }
                            }  //while
                        } //if res_rr_ch
                    } //foreach
                }
                break;


                case 'table2':
                 echo "this is from table 2 only";
                $com_2 = "Completed";
                $ong_2 = "Ongoing";
                //ang nag bago dito ay yun $rr_id dati sa update naging $ids_str
                //dont remove yet not sure why i add
             /*   $uniqueCombo = array();//for array that will check the combination
                foreach ($_POST['myCheckboxes'] as $checkt2) {
                    $po_find2 = $checkt2['po_number'];
                    $so_find2 = $checkt2['so_number'];
                    $itm_find2 = $checkt2['item_number'];
                    //match the so,item and po to update and if not
                    echo $matching_data = "$po_find2-$so_find2-$itm_find2";//do not delete this
                    if (!isset($uniqueCombo[$matching_data])) {
                        $uniqueCombo[$matching_data] = 1;
                    } else {
                        $uniqueCombo[$matching_data]++;
                    }
                }

                foreach ($uniqueCombo as $matching_data => $count) {
                    if ($count >= 2) {
                        echo "existing";
                            exit(); // or return an error message
                        }
                    }
                */

                    foreach ($_POST['myCheckboxes'] as $checkt2) {
                    //all of them is string
                        $rr_id =  $checkt2['rr_id'];
                        $rr_find2 = $checkt2['rr_number'];
                        $po_find2 = $checkt2['po_number'];
                        $so_find2 = $checkt2['so_number'];
                        $itm_find2 = $checkt2['item_number'];
                        if ($stat == "Partial") {
                            $sql_p1 = "UPDATE mer_rr SET rr_number = '$rr_num', remarks = '$remark', user_received = '$user_by' WHERE rr_id = '$rr_id'";
                            $res_p1 = $con->query($sql_p1);
                        } else if ($stat == "Completed") {
                            $sql_c1 = "UPDATE mer_rr SET rr_number = '$rr_num', status = '$stat', remarks = '$remark', user_received = '$user_by' WHERE rr_id = '$rr_id'";
                            $res_c1 = $con->query($sql_c1);
                            $sql_c2 = "UPDATE mer_ppic SET date_input = '$date', input_by = '$user_by', bo_remarks = '$remark', po_status = '$com_2'
                            WHERE so_number = '$so_find2' AND item_number = '$itm_find2' AND po_number = '$po_find2' ";
                            $res_c2 = $con->query($sql_c2);
                            if(($res_c2) === TRUE){
                             $sql_c3 = "SELECT
                             ep.so_number,
                             ep.item_number,
                             zero_remain_c
                             FROM mer_ppic ep
                             LEFT JOIN(
                                SELECT
                                mp.so_number,
                                mp.item_number,
                                SUM(IF(mp.po_status != 'Completed',1,0) ) AS zero_remain_c
                                FROM
                                mer_ppic mp
                                WHERE mp.so_number = '$so_find2' AND mp.item_number = '$itm_find2'
                                GROUP BY
                                mp.so_number, mp.item_number
                                ) pp ON ep.so_number = pp.so_number AND ep.item_number = pp.item_number
                             WHERE ep.so_number = '$so_find2' AND ep.item_number = '$itm_find2'
                             GROUP BY ep.so_number";
                             $res_c3 = $con->query($sql_c3);
                             if($res_c3->num_rows>0){
                                while($row = $res_c3->fetch_assoc()){
                                    $remain_c = $row['zero_remain_c'];
                                    if($remain_c == 0){
                                      $sql_c4 = "UPDATE merchandising_task SET Status = '$com_2' WHERE so_number = '$so_find2' AND item_number = '$itm_find2' AND Department_Id = 2 ";
                                      $res_c4 = $con->query($sql_c4);

                                      $sql_c5 = "UPDATE merchandising_task SET Status = '$com_2', Status_By = '$user_by',  Status_End_Date = '$date' WHERE so_number = '$so_find2' AND item_number = '$itm_find2' AND Department_Id = 3 ";
                                      $res_c5 = $con->query($sql_c5);

                                      $sql_c6 = "UPDATE merchandising_task SET Status = '$ong_2', Status_Start_Date = '$date' WHERE so_number = '$so_find2' AND item_number = '$itm_find2' AND Department_Id = 4";
                                      $res_c6 = $con->query($sql_c6);
                                    }//$remainc_c
                                }//while rec_
                            }
                        }//res_C2 true

                        if (($res_c2) === TRUE) {
                            $sql_c7 = "SELECT
                            po.po_number,
                            po_com_two,
                            po_cur_two
                            FROM
                            mer_po po
                            LEFT JOIN (
                                SELECT
                                po.po_number,
                                COALESCE(COUNT(po.po_number), 0) AS po_com_two
                                FROM
                                mer_po po
                                LEFT JOIN mer_ppic ep ON po.po_number = ep.po_number
                                WHERE po.po_number = '$po_find2'
                                GROUP BY po.po_number
                                ) com ON po.po_number = com.po_number
                            LEFT JOIN (
                                SELECT
                                rr.po_number,
                                COALESCE(COUNT(rr.po_number), 0) AS po_cur_two
                                FROM
                                mer_rr rr
                                LEFT JOIN mer_ppic ep ON rr.po_number = ep.po_number  AND rr.so_number = ep.so_number AND rr.item_number = ep.item_number
                                WHERE rr.po_number = '$po_find2' AND rr.status = 'Completed'
                                GROUP BY rr.po_number
                                ) cur ON po.po_number = cur.po_number
                            WHERE po.po_number = '$po_find2'
                            GROUP BY po.po_number";
                            $res_c7 = $con->query($sql_c7);
                            if ($res_c7->num_rows > 0) {
                                while ($row = $res_c7->fetch_assoc()) {
                                    $po_com_c = $row['po_com_two'];
                                    $po_cur_c = $row['po_cur_two'];
                                    if ($po_com_c == $po_cur_c) { //if both hit the same number of initial
                                        $sql_c8 = "UPDATE mer_po SET status = '$com_2' WHERE po_number = '$po_find2' ";
                                        $res_c8 = $con->query($sql_c8);
                                        if(($res_c8) === TRUE){
                                           $sql_c9 = "SELECT
                                           ep.so_number,
                                           ep.item_number,
                                           zero_remain_x
                                           FROM mer_ppic ep
                                           LEFT JOIN(
                                            SELECT
                                            mp.so_number,
                                            mp.item_number,
                                            SUM(IF(mp.po_status != 'Completed',1,0) ) AS zero_remain_x
                                            FROM
                                            mer_ppic mp
                                            WHERE mp.so_number = '$so_find2' AND mp.item_number = '$itm_find2'
                                            GROUP BY
                                            mp.so_number, mp.item_number
                                            ) pp ON ep.so_number = pp.so_number AND ep.item_number = pp.item_number
                                           WHERE ep.so_number = '$so_find2' AND ep.item_number = '$itm_find2'
                                           GROUP BY ep.so_number";
                                           $res_c9 = $con->query($sql_c9);
                                           if($res_c9->num_rows>0){
                                            while($row = $res_c9->fetch_assoc()){
                                                $remain_x = $row['zero_remain_x'];
                                                if($remain_x == 0){
                                                    $sql_c10 = "UPDATE merchandising_task SET Status = '$com_2' WHERE so_number = '$so_find2' AND item_number = '$itm_find2' AND Department_Id = 2 ";
                                                    $res_c10 = $con->query($sql_c10);

                                                    $sql_c11 = "UPDATE merchandising_task SET Status = '$com_2', Status_By = '$user_by',  Status_End_Date = '$date' WHERE so_number = '$so_find2' AND item_number = '$itm_find2' AND Department_Id = 3 ";
                                                    $res_c11 = $con->query($sql_c11);

                                                    $sql_c12 = "UPDATE merchandising_task SET Status = '$ong_2', Status_Start_Date = '$date' WHERE so_number = '$so_find2' AND item_number = '$itm_find2' AND Department_Id = 4";
                                                    $res_c12 = $con->query($sql_c12);
                                                                }//$remainc_c
                                                            }//while rec_
                                                        }
                                                    }
                                        } //po com and po cur end
                                    } //while $res_v8 end
                                } //$res_v8 end
                            } //last $res_v3
                    } //stat == "Completed"
                } //foreach
                break;

                case 'table6':
                echo "this is from table 6";
                $com = "Completed";
                $ong = "Ongoing";

                //for completed part only
                if ($stat == 'Completed') {
                     echo "this is from table 6 completed";
                    foreach ($_POST['myCheckboxes'] as $data_c6) {
                        $po_c1 = $data_c6['po_number'];
                        $so_c1 = $data_c6['so_number'];
                        $item_c1 = $data_c6['item_number'];

                        $sql_v1 = "SELECT * FROM mer_rr WHERE po_number = '$po_c1' AND rr_number = '$rr_num' AND so_number = '$so_c1' AND item_number = '$item_c1' ";
                        $res_v1 = $con->query($sql_v1);
                        if ($res_v1->num_rows > 0) {
                            echo "rr_existing";
                        } else {
                            $sql_v2 = "INSERT INTO mer_rr (rr_number, po_number, status, remarks, user_received, date_input, date_received, so_number, item_number) VALUES ('$rr_num', '$po_c1', '$stat', '$remark', '$user_by', '$date', '$date_input', '$so_c1', '$item_c1')";
                            $res_v2 = $con->query($sql_v2);
                        }

                        $sql_v3 = "UPDATE mer_ppic SET po_status = '$stat' WHERE so_number = '$so_c1' AND item_number = '$item_c1' AND po_number = '$po_c1'";
                        $res_v3 = $con->query($sql_v3);
                        //first check it  the po_number that contain so_number and item_number is the last po_number that use and hit 0
                        if (($res_v3) === TRUE) {
                            $sql_v4 = "SELECT
                            ep.so_number,
                            ep.item_number,
                            zero_remain
                            FROM mer_ppic ep
                            LEFT JOIN(
                                SELECT
                                mp.so_number,
                                mp.item_number,
                                SUM(IF(mp.po_status != 'Completed',1,0) ) AS zero_remain
                                FROM
                                mer_ppic mp
                                WHERE mp.so_number = '$so_c1' AND mp.item_number = '$item_c1'
                                GROUP BY
                                mp.so_number, mp.item_number
                                ) pp ON ep.so_number = pp.so_number AND ep.item_number = pp.item_number
                            WHERE ep.so_number = '$so_c1' AND ep.item_number = '$item_c1'
                            GROUP BY ep.so_number";
                            $res_v4 = $con->query($sql_v4);
                            if ($res_v4->num_rows > 0) {
                                while ($row = $res_v4->fetch_assoc()) {
                                    //if there all partial and pending is gone for the so and item it will become 0 then update the status
                                    $remain = $row['zero_remain'];
                                    if ($remain == 0) {
                                        $sql_v5 = "UPDATE merchandising_task SET Status = '$com' WHERE so_number = '$so_c1' AND item_number = '$item_c1' AND Department_Id = 2 ";
                                        $res_v5 = $con->query($sql_v5);

                                        $sql_v6 = "UPDATE merchandising_task SET Status = '$com', Status_By = '$user_by',  Status_End_Date = '$date' WHERE so_number = '$so_c1' AND item_number = '$item_c1' AND Department_Id = 3 ";
                                        $res_v6 = $con->query($sql_v6);

                                        $sql_v7 = "UPDATE merchandising_task SET Status = '$ong', Status_Start_Date = '$date' WHERE so_number = '$so_c1' AND item_number = '$item_c1' AND Department_Id = 4";
                                        $res_v7 = $con->query($sql_v7);
                                    } //end of if $needed == $required
                                } //end of while res_v4
                            } //
                        } //first $res_v3

                        if (($res_v3) === TRUE) {
                            $sql_v8 = "SELECT
                            po.po_number,
                            po_com,
                            po_cur
                            FROM
                            mer_po po
                            LEFT JOIN (
                                SELECT
                                po.po_number,
                                COALESCE(COUNT(po.po_number), 0) AS po_com
                                FROM
                                mer_po po
                                LEFT JOIN mer_ppic ep ON po.po_number = ep.po_number
                                WHERE po.po_number = '$po_c1'
                                GROUP BY po.po_number
                                ) com ON po.po_number = com.po_number
                            LEFT JOIN (
                                SELECT
                                rr.po_number,
                                COALESCE(COUNT(rr.po_number), 0) AS po_cur
                                FROM
                                mer_rr rr
                                LEFT JOIN mer_ppic ep ON rr.po_number = ep.po_number  AND rr.so_number = ep.so_number AND rr.item_number = ep.item_number
                                WHERE rr.po_number = '$po_c1' AND rr.status = 'Completed'
                                GROUP BY rr.po_number
                                ) cur ON po.po_number = cur.po_number
                            WHERE po.po_number = '$po_c1'
                            GROUP BY po.po_number";
                            $res_v8 = $con->query($sql_v8);
                            if ($res_v8->num_rows > 0) {
                                while ($row = $res_v8->fetch_assoc()) {
                                    $po_completed = $row['po_com'];
                                    $po_current = $row['po_cur'];

                                    if ($po_completed == $po_current) { //if both hit the same number of initial
                                        $sql_v9 = "UPDATE mer_po SET status = '$com' WHERE po_number = '$po_c1' ";
                                        $res_v9 = $con->query($sql_v9);
                                    } //po com and po cur end
                                } //while $res_v8 end
                            } //$res_v8 end
                        } //last $res_v3
                    } //foreach
                } //end of if completed

                if ($stat == 'Partial') {
                    foreach ($_POST['myCheckboxes'] as $data_p6) {
                        $po_new = $data_p6['po_number'];
                        $so_new = $data_p6['so_number'];
                        $item_new = $data_p6['item_number'];
                        $sql_new1 = "UPDATE mer_ppic SET po_status = '$stat' WHERE so_number = '$so_new' AND item_number = '$item_new' AND po_number = '$po_new' ";
                        $res_new1 = $con->query($sql_new1);
                        $sql_ck1 = "SELECT * FROM mer_rr WHERE po_number = '$po_new' AND rr_number = '$rr_num' AND so_number = '$so_new' AND item_number = '$item_new' ";
                        $res_ck1 = $con->query($sql_ck1);
                        if ($res_ck1->num_rows > 0) {
                            echo "rr_existing";
                        } else {
                            $sql_new2 = "INSERT INTO mer_rr (rr_number, po_number, status, remarks, user_received, date_input, date_received, so_number, item_number) VALUES ('$rr_num', '$po_new', '$stat', '$remark', '$user_by', '$date', '$date_input', '$so_new', '$item_new')";
                            $res_new2 = $con->query($sql_new2);
                        }
                    } //foreach
                } //end of of partial
                break;

                case 'table7':
                 echo "this is from table 7 ";
                $com = "Completed";
                $ong = "Ongoing";
                foreach ($_POST['myCheckboxes'] as $data_tbl7) {
                    $po7 = $data_tbl7['po_number'];
                    $so7 = $data_tbl7['so_number'];
                    $itm7 = $data_tbl7['item_number'];


                    if($stat == 'Completed'){
                         echo "this is from table 7 completed";
                    //for completed only
                        $sql_v1 = "SELECT * FROM mer_rr WHERE po_number = '$po7' AND rr_number = '$rr_num' AND so_number = '$so7' AND item_number = '$itm7' ";
                        $res_v1 = $con->query($sql_v1);
                        if ($res_v1->num_rows > 0) {
                            //do nothing here why
                        } else {
                            $sql_v2 = "INSERT INTO mer_rr (rr_number, po_number, status, remarks, user_received, date_input, date_received, so_number, item_number) VALUES ('$rr_num', '$po7', '$stat', '$remark', '$user_by', '$date', '$date_input', '$so7', '$itm7')";
                            $res_v2 = $con->query($sql_v2);
                        }

                        $sql_v3 = "UPDATE mer_ppic SET po_status = '$stat' WHERE so_number = '$so7' AND item_number = '$itm7' AND po_number = '$po7'";
                        $res_v3 = $con->query($sql_v3);
                        //first check it  the po_number that contain so_number and item_number is the last po_number that use and hit 0
                        if (($res_v3) === TRUE) {
                            $sql_v4 = "SELECT
                            ep.so_number,
                            ep.item_number,
                            zero_remain
                            FROM mer_ppic ep
                            LEFT JOIN(
                                SELECT
                                mp.so_number,
                                mp.item_number,
                                SUM(IF(mp.po_status != 'Completed',1,0) ) AS zero_remain
                                FROM
                                mer_ppic mp
                                WHERE mp.so_number = '$so7' AND mp.item_number = '$itm7'
                                GROUP BY
                                mp.so_number, mp.item_number
                                ) pp ON ep.so_number = pp.so_number AND ep.item_number = pp.item_number
                            WHERE ep.so_number = '$so7' AND ep.item_number = '$itm7'
                            GROUP BY ep.so_number";
                            $res_v4 = $con->query($sql_v4);
                            if ($res_v4->num_rows > 0) {
                                while ($row = $res_v4->fetch_assoc()) {
                                    //if there all partial and pending is gone for the so and item it will become 0 then update the status
                                    $remain = $row['zero_remain'];
                                    if ($remain == 0) {
                                        $sql_v5 = "UPDATE merchandising_task SET Status = '$com' WHERE so_number = '$so7' AND item_number = '$itm7' AND Department_Id = 2 ";
                                        $res_v5 = $con->query($sql_v5);
                                        $sql_v6 = "UPDATE merchandising_task SET Status = '$com', Status_By = '$user_by',  Status_End_Date = '$date' WHERE so_number = '$so7' AND item_number = '$itm7' AND Department_Id = 3 ";
                                        $res_v6 = $con->query($sql_v6);
                                        $sql_v7 = "UPDATE merchandising_task SET Status = '$ong', Status_Start_Date = '$date' WHERE so_number = '$so7' AND item_number = '$itm7' AND Department_Id = 4";
                                        $res_v7 = $con->query($sql_v7);
                                    } //end of if $needed == $required
                                } //end of while res_v4
                            } //
                        } //first $res_v3

                        if (($res_v3) === TRUE) {
                            $sql_v8 = "SELECT
                            po.po_number,
                            po_com,
                            po_cur
                            FROM
                            mer_po po
                            LEFT JOIN (
                                SELECT
                                po.po_number,
                                COALESCE(COUNT(po.po_number), 0) AS po_com
                                FROM
                                mer_po po
                                LEFT JOIN mer_ppic ep ON po.po_number = ep.po_number
                                WHERE po.po_number = '$po7'
                                GROUP BY po.po_number
                                ) com ON po.po_number = com.po_number
                            LEFT JOIN (
                                SELECT
                                rr.po_number,
                                COALESCE(COUNT(rr.po_number), 0) AS po_cur
                                FROM
                                mer_rr rr
                                LEFT JOIN mer_ppic ep ON rr.po_number = ep.po_number  AND rr.so_number = ep.so_number AND rr.item_number = ep.item_number
                                WHERE rr.po_number = '$po7' AND rr.status = 'Completed'
                                GROUP BY rr.po_number
                                ) cur ON po.po_number = cur.po_number
                            WHERE po.po_number = '$po7'
                            GROUP BY po.po_number";
                            $res_v8 = $con->query($sql_v8);
                            if ($res_v8->num_rows > 0) {
                                while ($row = $res_v8->fetch_assoc()) {
                                    $po_completed = $row['po_com'];
                                    $po_current = $row['po_cur'];
                                    if ($po_completed == $po_current) { //if both hit the same number of initial
                                        $sql_v9 = "UPDATE mer_po SET status = '$com' WHERE po_number = '$po7' ";
                                        $res_v9 = $con->query($sql_v9);
                                    } //po com and po cur end
                                } //while $res_v8 end
                            } //$res_v8 end
                        } //last $res_v3
                    }

                    //for partial only
                    if($stat == 'Partial'){
                     $sql_new1 = "UPDATE mer_ppic SET po_status = '$stat' WHERE so_number = '$so7' AND item_number = '$itm7' AND po_number = '$po7' ";
                     $res_new1 = $con->query($sql_new1);
                     $sql_ck1 = "SELECT * FROM mer_rr WHERE po_number = '$po7' AND rr_number = '$rr_num' AND so_number = '$so7' AND item_number = '$itm7' ";
                     $res_ck1 = $con->query($sql_ck1);
                     if ($res_ck1->num_rows > 0) {
                         //do nothing here its already existing
                     } else {
                        $sql_new2 = "INSERT INTO mer_rr (rr_number, po_number, status, remarks, user_received, date_input, date_received, so_number, item_number) VALUES ('$rr_num', '$po7', '$stat', '$remark', '$user_by', '$date', '$date_input', '$so7', '$itm7')";
                        $res_new2 = $con->query($sql_new2);
                    }
                }
                }//foreach as $data_tbl7
                break;

                /*case '':
                break;*/

                default:
                // code...
                echo "ERROR IN THE DATAS";
                break;
            }



            /** this 3 is the last part for the session of warehouse and id **/
        }
    }
}