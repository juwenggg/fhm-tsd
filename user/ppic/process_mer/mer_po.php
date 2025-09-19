<?php
session_start();
include("../../../connection/connection.php");
date_default_timezone_set("Asia/Manila");
//$remark= $_POST['updateRemarks']
//$ava = $_POST['availability'];
// Find the record in the other table based on so_number and item_number
//to show up only the contain data in merchandising_task if its boc or bom
//also its not gonna show hat po

if (isset($_SESSION['username']) && $_SESSION['department'] == "ppic") {

    $user_by = $_SESSION['id'];
    $myCheckboxes = $_POST['myCheckboxes'];
    $table = $myCheckboxes[0]['table']; //table type if its table1,table2,table3 or table4
    $by = $_SESSION['id'];
    $date = date('Y-m-d');
    $stock = $_POST['stock']; //base here two way
    $po_num = $_POST['po_number']; //also base here DO NOT COMMENT THIS
    $user = $_SESSION['username'];


switch ($table) {
/**THIS IS TABLE 1**/
    case 'table1':
        $sql_com = "SELECT * FROM mer_po WHERE po_number = '$po_num'";
        $res_com = $con->query($sql_com);
        if ($res_com->num_rows > 0) {
            while ($row = $res_com->fetch_assoc()) {
                $po_val = $row['po_number'];
                $stat_val = $row['status'];
                if ($stat_val == 'Completed') {
                    echo "Po Number have a Completed";
                    exit();
                    //mag error sa console log or data kapag status ay Pending
                } else {
                    //just do nothing here the function is normal
                }
            }
        }

        if (isset($stock)) { // check if $stock is defined
            switch ($stock) {
                case "stock":
                    foreach ($myCheckboxes as $checkbox) {
                        $item_num = $checkbox['item_num'];
                        $so = $checkbox['so_number'];
                        $bo = $checkbox['bo_type'];
                        $remark = $checkbox['updateRemarks'];
                        $etac = $checkbox['etac_date'];

                        $sql = "INSERT INTO mer_ppic(item_number, so_number, bo_type, ppic_status, date_input, input_by, bo_remarks, po_status)
                                VALUES ('$item_num','$so','$bo', '$stock', '$date', '$by','$remark', 'Completed')";
                        $result = $con->query($sql);

                        //is stock done just update it
                        $sql_match = "SELECT * FROM merchandising_task WHERE so_number = ? AND item_number = ?";
                        $stmt_match = $con->prepare($sql_match);
                        $stmt_match->bind_param("ss", $so, $item_num);
                        $stmt_match->execute();
                        $result_match = $stmt_match->get_result();

                        //initiate double completed for the ppic and warehouse
                        if ($result_match && $result_match->num_rows > 0) {
                            $sql_update = "UPDATE merchandising_task SET Status = 'Completed', po_status = 'stock', Status_By = ? , Status_End_Date = ? WHERE so_number = ? AND item_number = ? AND Department_Id = 2";
                            //ppic
                            $stmt_update = $con->prepare($sql_update);
                            $stmt_update->bind_param("ssss", $user_by, $date, $so, $item_num);

                            $sql_2 = "UPDATE merchandising_task SET Status = 'Completed', po_status = 'stock', Status_Start_Date = ?, Status_End_Date = ? WHERE so_number = ? AND item_number = ? AND Department_Id = 3";
                            //war
                            $stmt_2 = $con->prepare($sql_2);
                            $stmt_2->bind_param("ssss", $date, $date,  $so, $item_num);

                            $sql_3 = "UPDATE merchandising_task SET Status = 'Ongoing', po_status = 'stock', Status_Start_Date = ? WHERE so_number = ? AND item_number = ? AND Department_Id = 4";
                            //manu
                            $stmt_3 = $con->prepare($sql_3);
                            $stmt_3->bind_param("sss", $date, $so, $item_num);

                            $stmt_update->execute();
                            $stmt_2->execute();
                            $stmt_3->execute();

                            $stmt_3->close();
                            $stmt_2->close();
                            $stmt_update->close();
                        }
                    } //for each bracket
                    break;
                case "none":
                    if (isset($_POST['po_number'])) {
                        $po_number =  trim($_POST['po_number']);
                        $supplier =  trim($_POST['supplier']);
                        $stmt_supplier = $con->prepare("SELECT * FROM supplier where supplier =?");
                        $stmt_supplier->bind_param("s", $supplier);
                        $stmt_supplier->execute();
                        $stmt_supplier->store_result();

                        if ($stmt_supplier->num_rows < 1) {
                            $stmt_sales = $con->prepare("INSERT INTO supplier (supplier) VALUES (?)");
                            $stmt_sales->bind_param("s", $supplier);
                            $stmt_sales->execute();
                        }

                        $po_status =  'Pending';
                        //umuulit ang pasok dito
                        foreach ($myCheckboxes as $checkbox) {
                            $item_num = $checkbox['item_num'];
                            $so = $checkbox['so_number'];
                            $bo = $checkbox['bo_type'];
                            $remark = $checkbox['updateRemarks'];
                            $etac = $checkbox['etac_date'];
                            //  echo " " . $item_num . " " . $so . " ";
                            $anti_dup = "SELECT * FROM mer_ppic WHERE so_number = '$so' AND item_number = '$item_num' AND po_number = '$po_number'";
                            $anti_res = $con->query($anti_dup);
                            if ($anti_res->num_rows > 0) {
                                //found similar data
                                exit();
                            } else {
                                $sql = "INSERT INTO mer_ppic(so_number, item_number, bo_type, ppic_status, po_number, date_input, input_by, bo_remarks)
                                      VALUES ('$so','$item_num','$bo', '$stock', '$po_number' , '$date', '$by','$remark')";
                                $result = $con->query($sql);
                                //adding status by
                                if ($bo == 'boc') {
                                    $sql = "UPDATE merchandising_task SET Status_End_Date = '$date', Status_By = '$user_by', boc_status = 'okay', Status = 'Ongoing' WHERE so_number = '$so' AND item_number = '$item_num' AND Department_Id = 2";
                                } elseif ($bo == 'bom') {
                                    $sql = "UPDATE merchandising_task SET Status_End_Date = '$date', Status_By = '$user_by', bom_status = 'okay', Status = 'Ongoing' WHERE so_number = '$so' AND item_number = '$item_num' AND Department_Id = 2";
                                } elseif ($bo == 'both') {
                                    $sql = "UPDATE merchandising_task SET Status_End_Date = '$date', Status_By = '$user_by', bom_status = 'okay', boc_status = 'okay', Status = 'Ongoing' WHERE so_number = '$so' AND item_number = '$item_num' AND Department_Id = 2";
                                } else {
                                    $sql = "UPDATE merchandising_task SET Status_End_Date = '$date', Status_By = '$user_by',  bom_status = 'okay', boc_status = 'okay', Status = 'Ongoing' WHERE so_number = '$so' AND item_number = '$item_num' AND Department_Id = 2"; // fixed syntax error
                                }
                                $result = $con->query($sql);
                            } //else of check duplicate


                            //warhouse start date will trigger even the status is Ongoing aslong it is trigger the end date even its not completed
                            if ($bo == 'boc') {
                                $sql_war = "UPDATE merchandising_task SET Status_Start_Date = '$date', Status = 'Ongoing' WHERE so_number = '$so' AND item_number = '$item_num' AND Department_Id = 3";
                            } elseif ($bo == 'bom') {
                                $sql_war = "UPDATE merchandising_task SET Status_Start_Date = '$date', Status = 'Ongoing' WHERE so_number = '$so' AND item_number = '$item_num' AND Department_Id = 3";
                            } elseif ($bo == 'both') {
                                $sql_war = "UPDATE merchandising_task SET Status_Start_Date = '$date', Status = 'Ongoing' WHERE so_number = '$so' AND item_number = '$item_num' AND Department_Id = 3";
                            } else {
                                $sql_war = "UPDATE merchandising_task SET Status_Start_Date = '$date', Status = 'Ongoing' WHERE so_number = '$so' AND item_number = '$item_num' AND Department_Id = 3";
                            }
                            $result_war = $con->query($sql_war);
                        } //foreach of mycheckboxes as checko
                        $sql_ref = "INSERT INTO mer_po(po_number, status, etac, status_by, status_date,supplier) VALUES (?,?, ?, ?, ?,?)";
                        $stmt_ref = $con->prepare($sql_ref);
                        $stmt_ref->bind_param("ssssss", $po_number, $po_status, $etac, $user_by, $date, $supplier);
                        $stmt_ref->execute();
                        $stmt_ref->close();
                    } else {
                        echo "Please add PO Number";
                    }
                    break;
            }
        } else {
            // query to match the so_ number to the item_number even it's not completed yet
            $sql_match = "SELECT * FROM merchandising_task WHERE so_number = ? AND item_number = ?";
            $stmt_match = $con->prepare($sql_match);
            $stmt_match->bind_param("ss", $so, $item_num);
            $stmt_match->execute();
            $result_match = $stmt_match->get_result();
            //add status by
            if ($result_match && $result_match->num_rows > 0) {
                $sql_update = "UPDATE merchandising_task SET Status = 'Ongoing', Status_By = ? , po_number = ?, po_status = 'stock' WHERE so_number = ? AND item_number = ? AND Department_Id = 2";
                $stmt_update = $con->prepare($sql_update);
                $stmt_update->bind_param("ssss", $user_by, $po_num, $so, $item_num);
                $stmt_update->execute();
                $stmt_update->close();
            }
        }


        break;
/**THIS IS TABLE 2**/
     case 'table2':
        $availabilty = $_POST['availabilty']; //base here two way
        $po_new = trim($_POST['po_number']); // eto yun bago po number para mag sama wag i delete
        $sup_new =  trim($_POST['supplier']);
        foreach ($myCheckboxes as $checkbox) {
            $item_num = $checkbox['item_num'];
            $po = $checkbox['po_number'];
            $so = $checkbox['so_number'];
            $bo = $checkbox['bo_type'];
            $remark = $checkbox['updateRemarks'];
            $etac = $checkbox['etac_date'];
            $date = date('Y-m-d');

            //first validate if the po number is completed
            $sql_com = "SELECT * FROM mer_po WHERE po_number = '$po_num'";
            $res_com = $con->query($sql_com);
            if ($res_com->num_rows > 0) {
                while ($row = $res_com->fetch_assoc()) {
                    $po_val = $row['po_number'];
                    $stat_val = $row['status'];
                    if ($stat_val == 'Completed') {
                        echo "Po Number have a Completed";
                        exit();
                        //mag error sa console log or data kapag status ay Pending
                    } else {
                        //just do nothing here the function is normal
                        //echo 1;
                    }
                }
            }



            //starting point of the po validation
            if (isset($_POST['po_number'])) {
                $po_number = $_POST['po_number'];
                $exists_in_checkboxes = true;
                $po_exists_in_database = false;
                foreach ($myCheckboxes as $checkbox) {
                    if ($checkbox['po_number'] == $po_new) {
                        $exists_in_checkboxes;
                        break;
                    }
                }
                if ($exists_in_checkboxes) { //this one if for the validation of po_number that already
                    $sql = "SELECT * FROM mer_po WHERE po_number = ?";
                    $stmt = $con->prepare($sql);
                    if ($stmt) {
                        $stmt->bind_param("s", $po_number);
                        $stmt->execute();
                        $result = $stmt->get_result();

                        if ($result->num_rows > 0 && in_array($po_number, explode(', ', $checkbox['po_number']))) {
                            $po_exists_in_database = true;
                            echo "already existing";
                        } else {

                            if ($stock == 'none') {
                                foreach ($myCheckboxes as $checkbox) {
                                    $item_num = $checkbox['item_num'];
                                    $so = $checkbox['so_number'];
                                    $bo = $checkbox['bo_type'];
                                    $remark = $checkbox['updateRemarks'];
                                    $etac = $checkbox['etac_date'];


                                    //start here
                                    $sql_block = "SELECT * FROM mer_ppic WHERE so_number = '$so' AND item_number = '$item_num' AND po_number = '$po_num'";
                                    $res_block = $con->query($sql_block);
                                    if ($res_block->num_rows > 0) {
                                        //do nothing //it will prevent any duplication entry
                                        exit();
                                    } else {
                                        $sql = "INSERT INTO mer_ppic(po_number, item_number, so_number, bo_type, ppic_status, date_input, input_by, bo_remarks)
                                                VALUES ('$po_new','$item_num','$so','$bo', '$stock', '$date', '$by','$remark')";
                                        $result = $con->query($sql);
                                    }
                                }
                                $sql_ref = "INSERT INTO mer_po(po_number, status, etac, status_by, status_date, supplier) VALUES (?, 'Pending', ?, ?, ?,?)";
                                $stmt_ref = $con->prepare($sql_ref);
                                $stmt_ref->bind_param("sssss", $po_num, $etac, $user_by, $date, $sup_new);
                                $stmt_ref->execute();
                                // query to match the so_ number to the item_number even it's not completed yet
                                $sql_match = "SELECT * FROM merchandising_task WHERE so_number = ? AND item_number = ?";
                                $stmt_match = $con->prepare($sql_match);
                                $stmt_match->bind_param("ss", $so, $item_num);
                                $stmt_match->execute();
                                $result_match = $stmt_match->get_result();

                                if ($result_match && $result_match->num_rows > 0) {
                                    //  $sql_update = "UPDATE merchandising_task SET Status = 'Completed', po_number = ?, po_status = 'activated' WHERE so_number = ? AND item_number = ? AND Department_Id = 2";
                                    $sql_update = "UPDATE merchandising_task SET Status_By = ?, po_number = ?, po_status = 'activated' WHERE so_number = ? AND item_number = ? AND Department_Id = 2";
                                    $stmt_update = $con->prepare($sql_update);
                                    $stmt_update->bind_param("ssss", $user_by, $po_num, $so, $item_num);
                                    $stmt_update->execute();
                                }
                            } //bracket of existing validation
                            //bracket of table2 the if($table)
                        }
                        //this part is still for the table2
                        //   $stmt->close();
                    }
                    //$con->close();
                }
                //this part is for the po validation
            } else if ($stock == 'stock') {
                foreach ($myCheckboxes as $checkbox) {
                    $item_num = $checkbox['item_num'];
                    $so = $checkbox['so_number'];
                    $bo = $checkbox['bo_type'];
                    $remark = $checkbox['updateRemarks'];
                    $etac = $checkbox['etac_date'];


                    //dito yun validation na completed n po nya tapos gusto pa i stock

                    //id string to array id to use foreach
                    $ppic_id = $checkbox['ppic_ids'];
                    $pur_array = array();
                    $pur_value = explode(', ', $ppic_id);
                    foreach ($pur_value as $p_value) {
                        $p_id = (int) filter_var($p_value, FILTER_SANITIZE_NUMBER_INT);
                        $pur_array[$p_id] = $p_value;
                    }
                    //$po string convert to arrays
                    $po = $checkbox['po_number'];
                    $po_array = array();
                    $po_values = explode(', ', $po);
                    foreach ($po_values as $value) {
                        $po_number = (int) filter_var($value, FILTER_SANITIZE_NUMBER_INT);
                        $po_array[$po_number] = $value;
                        //for array purpose
                    }

                    $v1_check = "SELECT * FROM mer_ppic WHERE ppic_id = '$ppic_id'";
                    $v1_res = $con->query($v1_check);
                    if($v1_res->num_rows>0){
                        while($row = $v1_res->fetch_assoc()){
                            $v_so = $row['so_number'];
                            $v_itm = $row['item_number'];
                            $v2_check = "SELECT
                                            i.`so_number`,
                                            i.`item_number`,
                                            i.`qty`,
                                             IFNULL(SUM(ft.`qty`),0) AS total
                                        FROM
                                            mer_fpft ft
                                        LEFT JOIN
                                            item i ON ft.`so_number` = i.`so_number` AND ft.`item_number` = i.`item_number`
                                        WHERE
                                            ft.`so_number`  = '$v_so'
                                            AND ft.`item_number` = '$v_itm'
                                        GROUP BY
                                            ft.`so_number`,
                                            ft.`item_number`";
                            $v2_res = $con->query($v2_check);
                            if($v2_res->num_rows>0){
                                while($row = $v2_res->fetch_assoc){
                                      $qty2 = $row['qty'];
                                       $total2 = $row['total'];
                                       if($qty2 === $total2){
                                        exit();//end here once found
                                       }
                                }
                            }
                        }
                    }



                    // foreach ($pur_array as $ids) {
                    foreach ($po_array as $po) {
                        //test val here

                        //first target deleting will
                        $sql_chk1 = "
                                        SELECT
                                        COUNT(mp.po_status) AS po_counter,
                                        mp.ppic_id
                                        FROM mer_ppic mp
                                        WHERE mp.po_number = '$po'
                                        AND mp.po_status != 'Completed'
                                        ";
                        $res_chk1 = $con->query($sql_chk1);
                        if ($res_chk1->num_rows > 0) {
                            $max_id = max(array_keys($pur_array)); // get the maximum ppic_id !important
                            // delete all rows except the one with the maximum ppic_id
                            $sql_del1 = "DELETE FROM mer_ppic WHERE ppic_id <> '$max_id' AND po_number = '$po' AND so_number = '$so' AND item_number = '$item_num' ";
                            $res_del1 = $con->query($sql_del1);
                            $sql_up1 = "UPDATE mer_ppic SET ppic_status = 'stock', po_number = '', po_status = 'Completed' WHERE ppic_id = '$max_id'";
                            $res_up1 = $con->query($sql_up1);
                            if (($res_up1) == TRUE) {
                                //1st events trigger
                                $sql_chk2 = "SELECT
                                        COUNT(po_number) AS po_counter
                                        FROM mer_ppic
                                        WHERE po_status != 'Completed' AND po_number = '$po'";
                                $res_chk2 = $con->query($sql_chk2);
                                if ($res_chk2->num_rows > 0) {
                                    while ($row = $res_chk2->fetch_assoc()) {
                                        $po_counter = $row['po_counter'];
                                        //if po counter is 0 or 1 but not 2 or more
                                        if ($po_counter == 0) {
                                            //changes here
                                            /* $sql_up2 = "UPDATE mer_po SET status = 'Completed' WHERE po_number = '$po'";
                                            $res_up2 = $con->query($sql_up2);
                                            if (($res_up2) == TRUE) { */
                                            $sql_up3 = "UPDATE mer_ppic SET po_status = 'Completed' WHERE po_number = '$po'";
                                            $res_up3 = $con->query($sql_up3);
                                            //}
                                        }
                                    } //while $res_chk2
                                } //if $res_chk2



                                //2nd events trigger
                                $sql_chk3 = "SELECT * FROM mer_ppic WHERE ppic_id = '$max_id'";
                                $res_chk3 = $con->query($sql_chk3);
                                if ($res_chk3->num_rows > 0) {
                                    while ($row = $res_chk3->fetch_assoc()) {
                                        $so_up = $row['so_number'];
                                        $item_up = $row['item_number'];
                                        $sql_up4 = "UPDATE merchandising_task SET Status = 'Completed', po_status = 'stock', Status_By ='$user_by', Status_End_Date = '$date' WHERE so_number = '$so_up' AND item_number = '$item_up' AND Department_Id = 2";
                                        $res_up4 = $con->query($sql_up4);
                                        $sql_up5 = "UPDATE merchandising_task SET Status = 'Completed', po_status = 'stock', Status_Start_Date = '$date', Status_End_Date = '$date' WHERE so_number = '$so_up' AND item_number = '$item_up' AND Department_Id = 3";
                                        $res_up5 = $con->query($sql_up5);
                                        $sql_up6 = "UPDATE merchandising_task SET Status = 'Ongoing', po_status = 'stock', Status_Start_Date = '$date' WHERE so_number = '$so_up' AND item_number = '$item_up' AND Department_Id = 4";
                                        $res_up6 = $con->query($sql_up6);
                                    }
                                }
                            } //if $res_up1
                        } //while
                        // }//foreach id_arry to ids
                    } //foreach po_array to po

                }
            }
        } //bracket of existing validation
        break;

/**THIS IS TABLE 3**/
     case 'table3':
        $new_po = $_POST['po_number'];//po in form
        if (empty($new_po)) {
            exit;
        }

        //for validation of existing po in new po
                $sql_com3 = "SELECT * FROM mer_po WHERE po_number = '$new_po'";
                $res_com3 = $con->query($sql_com3);
                if ($res_com3->num_rows > 0) {
                    while ($row = $res_com3->fetch_assoc()) {
                        $stat_chk3 = $row['status'];
                        if ($stat_chk3 == 'Completed') {
                            echo "Po Number have a Completed";
                            exit();
                        } else {
                                //just do nothing here the function is normal
                        }
                    }
                }


        $supplier =  trim($_POST['supplier_form3']);
        $stmt_supplier = $con->prepare("SELECT * FROM supplier where supplier =?");
        $stmt_supplier->bind_param("s", $supplier);
        $stmt_supplier->execute();
        $stmt_supplier->store_result();

        if ($stmt_supplier->num_rows < 1) {
            $stmt_sales = $con->prepare("INSERT INTO supplier (supplier) VALUES (?)");
            $stmt_sales->bind_param("s", $supplier);
            $stmt_sales->execute();
        }

         foreach ($myCheckboxes as $checkbox) {
            $tb_id =  $checkbox['ppic_id'];
            $item_num = $checkbox['item_num'];
            $so = $checkbox['so_number'];
            $po = $checkbox['po_number'];//po in td
            $remark_target = $checkbox['remark_code'];
            $etac_target = $checkbox['etac_code'];
            $remark_new = $checkbox['updateRemarks'];
            $etac_new = $checkbox['etac_date'];


            //validation here
            //example po:DK-1 and ER-1 both have the same so: of s-0001 and item: 2 if ER-1 became DK-1 this will trigger
            $val1 = "SELECT * FROM mer_ppic WHERE po_number = '$new_po' AND so_number = '$so' AND item_number = '$item_num' AND ppic_id != '$tb_id'";
            $v2 = $con->query($val1);
            if ($v2->num_rows > 0) {
                echo "Already Used";
                exit();
            }

            /*first is to undentified the po_number in mer_po if its existing or not
              using both po and new_po   */
            /*use the po as old base to the new_po from the form*/
            $sql_find = "SELECT * FROM mer_po WHERE po_number = '$po'";
            $res_find = $con->query($sql_find);
            if($res_find->num_rows>0){
                $chk1 = "SELECT
                        COUNT(ep.po_number) AS po_used
                        FROM mer_ppic ep
                        WHERE ep.po_number = '$new_po'";
                $chk_res1 = $con->query($chk1);
                if ($chk_res1->num_rows > 0) {
                    while ($row = $chk_res1->fetch_assoc()) {
                    $used = $row['po_used'];//represent the numbers of po in the mer_ppic
                    }

                    //kapag 0 means wala sa mer_ppic ang po pati sa mer_po
                        if($used === 0){
                                //get the last status used if its partial or completed
                               $chk2 = "SELECT * FROM mer_po WHERE po_number = '$po'";
                                $res2 = $con->query($chk2);
                                if ($res2->num_rows > 0) {
                                    while ($row = $res2->fetch_assoc()) {
                                        $l_status = $row['status']; //last used
                                        $po_ready = $row['po_number'];
                                    }
                                    //this part is for if the mer_po remain with the same of new_po it will either insert or update
                                        $chk3 = "SELECT * FROM mer_po WHERE po_number = '$new_po'";
                                                $res3 = $con->query($chk3);
                                                if ($res3->num_rows > 0) {
                                                    // Update the existing record
                                                    $put1 = "UPDATE mer_po SET status = '$l_status', etac = '$etac_new', status_by = '$by', status_date = '$date', supplier = '$supplier'
                                                              WHERE po_number = '$new_po'";
                                                } else {
                                                    $put1 = "INSERT INTO mer_po(po_number,status,etac,status_by,status_date,supplier) VALUES ('$new_po','$l_status','$etac_new','$by','$date','$supplier')";
                                                }
                                                $res3 = $con->query($put1);

                                        $rr3 = "UPDATE mer_rr SET po_number = '$new_po' WHERE po_number = '$po' ";
                                        $rr4 = $con->query($rr3);
                                        //need this to make sure the update to complete
                                        $special_up2 = "UPDATE merchandising_task SET po_number = '$new_po' WHERE so_number = '$so' AND item_number = '$item_num' AND Department_Id = 2";
                                        $result_special = $con->query($special_up2);

                                        $up1 = "UPDATE mer_ppic SET po_number = '$new_po', bo_remarks = '$remark_new' WHERE ppic_id = '$tb_id'";
                                        $res4 = $con->query($up1);
                                        /*if ($res4 === TRUE) {
                                            $chk_5 = "SELECT COUNT(ep.po_number) AS remaining_po FROM mer_ppic ep WHERE ep.po_number = '$po'";
                                            $re5 = $con->query($chk_5);
                                            if ($re5->num_rows > 0) {
                                                while ($row = $re5->fetch_assoc()) {
                                                    $remain = $row['remaining_po'];
                                                }
                                                if ($remain == 0) {
                                                    $del_2 = "DELETE FROM mer_po WHERE po_number = '$po'";
                                                    $rd_2 = $con->query($del_2);
                                                }else{
                                                    echo "first part else trigger";
                                                }
                                            }
                                        } */      //end of if $res4 === true
                                }//end of $res2->
                        //kapag meron or more then 1 onward an nag mamatach
                        }else{
                            //old data issue that does not have any so and item will be ignore
                            $rr5 = "UPDATE mer_rr SET po_number = '$new_po' WHERE po_number = '$po' AND so_number = '$so' AND item_number = '$item_num' ";//change
                            $rr6 = $con->query($rr5);

                            $sql_force = "UPDATE mer_po SET etac = '$etac_new', status_by = '$by', status_date = '$date',supplier = '$supplier' WHERE po_number = '$new_po' ";
                            $res_force = $con->query($sql_force);


                            $sql_up = "UPDATE mer_ppic SET  po_number = '$new_po' , bo_remarks = '$remark_new' WHERE  po_number = '$po' AND ppic_id = '$tb_id' ";
                            if (!$result_up = $con->query($sql_up)) {
                                echo "Error updating mer_ppic table: " . $con->error;
                            }

                                 /*if ($result_up === TRUE) {
                                    $chk_6 = "SELECT COUNT(ep.po_number) AS remain FROM mer_ppic ep WHERE ep.po_number = '$po'";
                                    $re6 = $con->query($chk_6);
                                    if ($re6->num_rows > 0) {
                                        while ($row = $re6->fetch_assoc()) {
                                            $remain1 = $row['remain'];
                                        }
                                        if ($remain1 == 0) {
                                            $del_3 = "DELETE FROM mer_po WHERE po_number = '$po'";
                                            $rd_3 = $con->query($del_3);
                                        }
                                    }
                                }*/  //end of result_up
                        }//end of else

                }
            }
         }//foreach






        break;
/**THIS IS TABLE 4**/
     case 'table4':
/**100% done no changes need**/
       $default_date = '0000-00-00';
        // $default_stat = 'Pending';
        switch ($stock) {
            case "stock":
                //do nothing here there arealdy a validation in the script
                break;
            case "none":

                $po_number =  trim($_POST['po_number']);
                $sup4 = trim($_POST['supplier']);
                $po_status =  'Pending';
                //for validation
                $sql_com4 = "SELECT * FROM mer_po WHERE po_number = '$po_number'";
                $res_com4 = $con->query($sql_com4);
                if ($res_com4->num_rows > 0) {
                    while ($row = $res_com4->fetch_assoc()) {
                        $stat_chk4 = $row['status'];
                        if ($stat_chk4 == 'Completed') {
                            echo "Po Number have a Completed";
                            exit();
                        } else {
                                //just do nothing here the function is normal
                        }
                    }
                }

                foreach ($myCheckboxes as $checkbox) {
                    $item_num = $checkbox['item_num'];
                    $so = $checkbox['so_number'];
                    $bo = $checkbox['bo_type'];
                    $remark = $checkbox['updateRemarks'];
                    $etac = $checkbox['etac_date'];

                    if ($bo == 'boc') {
                        $sql = "UPDATE merchandising_task SET Status_End_Date = '$date', boc_status = 'okay', Status = 'Ongoing' WHERE so_number = '$so' AND item_number = '$item_num' AND Department_Id = 2";
                    } elseif ($bo == 'bom') {
                        $sql = "UPDATE merchandising_task SET Status_End_Date = '$date', bom_status = 'okay', Status = 'Ongoing' WHERE so_number = '$so' AND item_number = '$item_num' AND Department_Id = 2";
                    } elseif ($bo == 'both') {
                        $sql = "UPDATE merchandising_task SET Status_End_Date = '$date', bom_status = 'okay', boc_status = 'okay', Status = 'Ongoing' WHERE so_number = '$so' AND item_number = '$item_num' AND Department_Id = 2";
                    } else {
                        $sql = "UPDATE merchandising_task SET Status_End_Date = '$date', bom_status = 'okay', boc_status = 'okay', Status = 'Ongoing' WHERE so_number = '$so' AND item_number = '$item_num' AND Department_Id = 2"; // fixed syntax error
                    }

                    $result = $con->query($sql);

                    $sql_move = "UPDATE mer_ppic SET po_number = '$po_number' , bo_type = '$bo', ppic_status = 'none', date_input = '$date', input_by = '$by', bo_remarks = '$remark', po_status = 'Pending' WHERE item_number = '$item_num' AND so_number = '$so' ";
                    $result_move = $con->query($sql_move);

                    $sql_match = "SELECT * FROM merchandising_task WHERE so_number = ? AND item_number = ?";
                    $stmt_match = $con->prepare($sql_match);
                    $stmt_match->bind_param("ss", $so, $item_num);
                    $stmt_match->execute();
                    $result_match = $stmt_match->get_result();

                    //initiate double completed for the ppic and warehouse
                    if ($result_match && $result_match->num_rows > 0) {
                        $sql_update = "UPDATE merchandising_task SET Status = 'Ongoing', po_status = 'none', Status_By = ? , Status_End_Date = ? WHERE so_number = ? AND item_number = ? AND Department_Id = 2"; //ppic
                        $stmt_update = $con->prepare($sql_update);
                        $stmt_update->bind_param("ssss", $user_by, $date, $so, $item_num);

                        $sql_2 = "UPDATE merchandising_task SET Status = 'Ongoing', po_status = 'none', Status_End_Date = ? WHERE so_number = ? AND item_number = ? AND Department_Id = 3"; //war
                        $stmt_2 = $con->prepare($sql_2);
                        $stmt_2->bind_param("sss", $default_date, $so, $item_num);

                        $sql_3 = "UPDATE merchandising_task SET Status = 'Pending', po_status = 'none',Status_Start_Date = ? WHERE so_number = ? AND item_number = ? AND Department_Id = 4"; //manu or fpft
                        $stmt_3 = $con->prepare($sql_3);
                        $stmt_3->bind_param("sss", $default_date, $so, $item_num);

                        $sql_4 = "UPDATE merchandising_task SET Status = 'Pending', po_status = 'none', Status_Start_Date = ? WHERE so_number = ? AND item_number = ? AND Department_Id = 5";//QA incase of a release item
                        $stmt_4 = $con->prepare($sql_4);
                        $stmt_4->bind_param("sss", $default_date, $so, $item_num);

                        $stmt_update->execute();
                        $stmt_2->execute();
                        $stmt_3->execute();
                        $stmt_4->execute();

                        $stmt_2->close();
                        $stmt_3->close();
                        $stmt_4->close();
                        $stmt_update->close();
                    }

                    $sql_chk = "SELECT * FROM mer_po WHERE po_number = '$po_number'";
                    $res_chk = $con->query($sql_chk);

                    if ($res_chk->num_rows > 0) {
                        $up = "UPDATE mer_po SET status = 'Pending' WHERE po_number = '$po_number'";
                        $res_up = $con->query($up);
                    } else {
                        $sql_ref = "INSERT INTO mer_po(po_number, status, etac, status_by, status_date, supplier) VALUES (?,?, ?, ?, ?, ?)";
                        $stmt_ref = $con->prepare($sql_ref);
                        $stmt_ref->bind_param("ssssss", $po_number, $po_status, $etac, $user_by, $date, $sup4);
                        $stmt_ref->execute();
                        $stmt_ref->close();
                    }

                        $sql_remove = "SELECT * FROM mer_fpft WHERE so_number = ? AND item_number = ?";
                        $stmt_remove = $con->prepare($sql_remove);
                        $stmt_remove->bind_param("ss", $so, $item_num);
                        $stmt_remove->execute();
                        $result_remove = $stmt_remove->get_result();

                        //initiate double completed for the ppic and warehouse
                        if ($result_remove && $result_remove->num_rows > 0) {
                             $sql_up1 = "UPDATE mer_fpft SET is_exist = 0 WHERE so_number = ? AND item_number = ?";//for soft delete only not permenant delete
                             $stmt_up1 = $con->prepare($sql_up1);
                             $stmt_up1->bind_param("ss", $so, $item_num);
                             $stmt_up1->execute();
                             $stmt_up1->close();
                        }

                } // this bracket is foreach loop
                //bug dito
                break;
          }
        break;
/**THIS IS TABLE 5**/
     case 'table5':
      
        break;

    default:
      
        break;
}



 










//table 3 - new









    //table 3 - old 
    /*
if ($table == 'table3') {
        $new_po = $_POST['po_number']; //po_number from the form
        $supplier =  trim($_POST['supplier_form3']);
        $stmt_supplier = $con->prepare("SELECT * FROM supplier where supplier =?");
        $stmt_supplier->bind_param("s", $supplier);
        $stmt_supplier->execute();
        $stmt_supplier->store_result();
        if ($stmt_supplier->num_rows < 1) {
            $stmt_sales = $con->prepare("INSERT INTO supplier (supplier) VALUES (?)");
            $stmt_sales->bind_param("s", $supplier);
            $stmt_sales->execute();
        }
        foreach ($myCheckboxes as $checkbox) {
            $tb_id =  $checkbox['ppic_id'];
            $item_num = $checkbox['item_num'];
            $so = $checkbox['so_number'];
            $po = $checkbox['po_number'];
            $remark_target = $checkbox['remark_code'];
            $etac_target = $checkbox['etac_code'];
            $remark_new = $checkbox['updateRemarks'];
            $etac_new = $checkbox['etac_date'];


            //first search the po_number in mer_po
            $sql_match = "SELECT * FROM mer_po WHERE po_number = '$po'";
            $result_match = $con->query($sql_match);
            if ($result_match->num_rows > 0) {

                //find the new po if it existing or not
                $chk1 = "SELECT 
                        COUNT(ep.po_number) AS po_used
                        FROM mer_ppic ep
                        WHERE ep.po_number = '$new_po'";
                $chk_res1 = $con->query($chk1);
                if ($chk_res1->num_rows > 0) {
                    while ($row = $chk_res1->fetch_assoc()) {
                        $used = $row['po_used'];
                    }
                    //an dito naman yun trigger nun kapag nag 0 zero yun used
                    if ($used == 0) {
                        echo "used == 0 is trigger";
                        //this query will get the other data 
                        $chk2 = "SELECT * FROM mer_po WHERE po_number = '$po'";
                        $res2 = $con->query($chk2);
                        if ($res2->num_rows > 0) {
                            while ($row = $res2->fetch_assoc()) {
                                $l_status = $row['status']; //last used 
                            }
                            //check first is the po is existing just in case the bug trigger from the old code
                            $exist1 = "SELECT * FROM mer_po WHERE po_number = '$new_po'";
                            $rx1 = $con->query($exist1);
                            //if existing update it 
                            if ($rx1->num_rows > 0) {
                                $rr1 = "UPDATE mer_rr SET po_number = '$new_po' WHERE po_number = '$po' ";
                                $rr2 = $con->query($rr1);
                                //need this to make sure the update to complete 
                                $special_up1 = "UPDATE merchandising_task SET po_number = '$new_po' WHERE so_number = '$so' AND item_number = '$item_num' AND Department_Id = 2";
                                $result_special = $con->query($special_up1);

                                $up1 = "UPDATE mer_ppic SET po_number = '$new_po', bo_remarks = '$remark_new' WHERE ppic_id = '$tb_id'";
                                $res4 = $con->query($up1);
                                //if done by update check if its the last po number in mer_ppic and then delete it
                                if ($res4 === TRUE) {
                                    $chk_5 = "SELECT COUNT(ep.po_number) AS remaining_po FROM mer_ppic ep WHERE ep.po_number = '$po'";
                                    $re5 = $con->query($chk_5);
                                    if ($re5->num_rows > 0) {
                                        while ($row = $re5->fetch_assoc()) {
                                            $remain = $row['remaining_po'];
                                        }
                                        if ($remain == 0) {
                                            $del_2 = "DELETE FROM mer_po WHERE po_number = '$po'";
                                            $rd_2 = $con->query($del_2);
                                        }
                                    }
                                }
                            } else {
                                //if not existing here
                                $put1 = "INSERT INTO mer_po(po_number,status,etac,status_by,status_date,supplier) VALUES ('$new_po','$l_status','$etac_new','$by','$date','$supplier')";
                                $res3 = $con->query($put1);

                                $rr3 = "UPDATE mer_rr SET po_number = '$new_po' WHERE po_number = '$po' ";
                                $rr4 = $con->query($rr3);
                                //need this to make sure the update to complete 
                                $special_up2 = "UPDATE merchandising_task SET po_number = '$new_po' WHERE so_number = '$so' AND item_number = '$item_num' AND Department_Id = 2";
                                $result_special = $con->query($special_up2);

                                //do later the mer_rr 
                                $up1 = "UPDATE mer_ppic SET po_number = '$new_po', bo_remarks = '$remark_new' WHERE ppic_id = '$tb_id'";
                                $res4 = $con->query($up1);
                                //if done by update check if its the last po number in mer_ppic and then delete it
                                if ($res4 === TRUE) {
                                    $chk_5 = "SELECT COUNT(ep.po_number) AS remaining_po FROM mer_ppic ep WHERE ep.po_number = '$po'";
                                    $re5 = $con->query($chk_5);
                                    if ($re5->num_rows > 0) {
                                        while ($row = $re5->fetch_assoc()) {
                                            $remain = $row['remaining_po'];
                                        }
                                        if ($remain == 0) {
                                            $del_2 = "DELETE FROM mer_po WHERE po_number = '$po'";
                                            $rd_2 = $con->query($del_2);
                                        }
                                    }
                                }
                            } //end of else of the counter bug
                        } //res2 from line 456
                    } else { // this is if the used is more then 0 -> line 432
                        $rr5 = "UPDATE mer_rr SET po_number = '$new_po' WHERE po_number = '$po' ";
                        $rr6 = $con->query($rr5);


                        $sql = "UPDATE mer_po SET etac = '$etac_new', status_by = '$by', status_date = '$date',supplier = '$supplier' WHERE po_number = '$po' ";
                        if (!$res = $con->query($sql)) {
                            echo "Error updating mer_po table: " . $con->error;
                        }

                        $sql_up = "UPDATE mer_ppic SET  po_number = '$new_po' , bo_remarks = '$remark_new' WHERE  po_number = '$po' AND ppic_id = '$tb_id' ";
                        if (!$result_up = $con->query($sql_up)) {
                            echo "Error updating mer_ppic table: " . $con->error;
                        }

                        if ($result_up === TRUE) {
                            $chk_6 = "SELECT COUNT(ep.po_number) AS remain FROM mer_ppic ep WHERE ep.po_number = '$po'";
                            $re6 = $con->query($chk_6);
                            if ($re6->num_rows > 0) {
                                while ($row = $re6->fetch_assoc()) {
                                    $remain1 = $row['remain'];
                                }
                                if ($remain1 == 0) {
                                    $del_3 = "DELETE FROM mer_po WHERE po_number = '$po'";
                                    $rd_3 = $con->query($del_3);
                                }
                            }
                        }
                    } //else part of not zero
                } //chk_res1
            } //if $result
        } // end foreach
    } //tabe 3 end



*/





















    //base on the username and dep
}
