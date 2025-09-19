<?php
session_start();
include("../../connection/connection.php");
if (isset($_SESSION['username']) && $_SESSION['department'] == "admin") {
    $user_by = $_SESSION['id'];//ID of the user for the merchandising_task
if (isset($_POST['soNumber'])) {
    if (count($_POST['updatedData']) > 0) {
        $soNumber = $con->real_escape_string($_POST['soNumber']); //the result of so_number
        $HidNum = $con->real_escape_string($_POST['HidNum']);; //item number old literally the duplication
        $up_item = $con->real_escape_string($_POST['updatedData'][0]); //item number new and as update
        // Check if the item number has changed and if it's unique within the same so_number
        $up_item_checker = (int)$up_item;
        if ($up_item_checker != $HidNum) {
            $checkQuery = "SELECT COUNT(*) AS count FROM item WHERE so_number = '$soNumber' AND item_number = '$up_item_checker'";
            $result = mysqli_query($con, $checkQuery);
            $row = mysqli_fetch_assoc($result);
            $count = $row['count'];
            if ($count > 0) {
                echo 'item_number_exists';     // The new item_number already exists in other rows, so prevent the update and return an error
            } else {
                // The new item_number is unique, proceed with the update
                $up_qty = $con->real_escape_string($_POST['updatedData'][1]); //quantity
                $up_unit_price = $con->real_escape_string($_POST['updatedData'][2]); //unit price
                 $up_lcf = $_POST['updatedData'][3] ? $con->real_escape_string($_POST['updatedData'][3]) : null; //LCF  // this can be null
                $up_lead_time = $con->real_escape_string($_POST['updatedData'][4]); //Lead Time the table use is item_lead_time
                $up_panel = $con->real_escape_string($_POST['updatedData'][5]); // Panel Description
                $up_item_type = $con->real_escape_string($_POST['updatedData'][6]); //Item Type
                $up_category = $con->real_escape_string($_POST['updatedData'][7]);   //Category

                $stmt = $con->prepare("UPDATE item_lead_time SET item_number = ?, lead_time = ?  WHERE so_number = ? AND item_number = ?");
                $stmt->bind_param("ssss", $up_item, $up_lead_time, $soNumber, $HidNum);
                //kung ilan sila sa bind parameter ganun lahat n ma update: for example lfc=? tama dapat sa $up_lcf pati sa sssss
                $stmt_primary = $con->prepare("UPDATE item SET item_number = ?, lcf = ?, panel_desc = ?,qty = ?, unit_price = ?, item_type = ?, category_item = ?  WHERE so_number = ? AND item_number = ?");
                $stmt_primary->bind_param("sssssssss", $up_item, $up_lcf,  $up_panel, $up_qty, $up_unit_price,  $up_item_type, $up_category, $soNumber, $HidNum);

                if ($stmt->execute() && $stmt_primary->execute()) {
                    switch ($up_item_type) {
                        case 'mockup':
                            echo "MOCKUP FIRST";
                            $item_m = $up_item . '-m'; // lagay -m
                            $sqlUpdateMock = "UPDATE item t1 JOIN item_lead_time t2 ON (t1.so_number = t2.so_number AND t1.item_number = t2.item_number) SET t1.item_number = '$item_m', t2.item_number = '$item_m', t1.lcf = '$up_lcf', t1.panel_desc = '$up_panel', t1.qty = '$up_qty', t1.unit_price = '$up_unit_price', t1.item_type = '$up_item_type', t1.category_item = '$up_category', t2.lead_time = '$up_lead_time' WHERE t1.so_number = '$soNumber' AND t1.item_number = '$HidNum'";
                            //this one is for the another way to delete the merchanding_task
                            $sql_task = mysqli_query($con, "Delete from merchandising_task where so_number='$soNumber' and item_number = '$HidNum'");
                            if (mysqli_query($con, $sqlUpdateMock)) {
                                echo 'yes by mock 1';
                            }
                            break;
                        case 'merchandising':
                            echo "MERCHANDISING FIRST";
                            $item_w = str_replace("-m", "", $up_item); // Remove the '-m' suffix from the new item number
                            // Get the new category ID from category_lvl table based on $up_category
                            $sql_get_categoryID = "SELECT categoryID FROM category_lvl WHERE category_name = '$up_category'";
                            $result_categoryID = mysqli_query($con, $sql_get_categoryID);
                            $categoryID_row = mysqli_fetch_row($result_categoryID);
                            $newCategoryId = $categoryID_row[0];

                            // Fetch unique Department_Id values for the new category from merchandising_category_process table
                            $sql_fetch_department_ids = "SELECT DISTINCT Department_Id FROM merchandising_category_process WHERE Merchandising_Category_Id = '$newCategoryId'";
                            $departmentIdsResult = mysqli_query($con, $sql_fetch_department_ids);

                            $newDepartmentIds = array();//yun para sa bago id na gagamitin
                            while ($row = mysqli_fetch_assoc($departmentIdsResult)) {
                                $newDepartmentIds[] = $row['Department_Id'];
                            }

                            // Get the current Category_Id for the item in merchandising_task
                            $sql_get_current_department = "SELECT Department_Id FROM merchandising_task WHERE so_number = '$soNumber' AND item_number = '$HidNum'";
                            $result_current_department = mysqli_query($con, $sql_get_current_department);
                            $oldDepartmentIds = array();
                            while ($row = mysqli_fetch_assoc($result_current_department)) {
                                $oldDepartmentIds[] = $row['Department_Id'];
                            }

                            // Get the current Department_Id for the item in merchandising_task
                            $sql_get_current_department = "SELECT Department_Id FROM merchandising_task WHERE so_number = '$soNumber' AND item_number = '$HidNum'";
                            $result_current_department = mysqli_query($con, $sql_get_current_department);
                            $departmentRow = mysqli_fetch_row($result_current_department);
                            $oldDepartmentId = $departmentRow[0];

                            // Check if the old and new Category_Id are different
                            // Check if the old and new Department_Id are different
                            if (count($oldDepartmentIds) != count($newDepartmentIds)) {
                                // Remove the item from merchandising_task for the old Department_Id
                                foreach ($oldDepartmentIds as $oldDepartmentId) {
                                    $sql_remove_old_department = "DELETE FROM merchandising_task WHERE so_number = '$soNumber' AND item_number = '$HidNum' AND Department_Id = '$oldDepartmentId'";
                                    mysqli_query($con, $sql_remove_old_department);
                                }

                                // Insert the item into merchandising_task for the new Department_Id values
                                foreach ($newDepartmentIds as $newDepartmentId) {
                                    $sql_insert_new_department = "INSERT INTO merchandising_task (so_number, item_number, Category_Id, Department_Id, Status, Status_Start_Date) VALUES ('$soNumber', '$item_w', '$newCategoryId', '$newDepartmentId', 'Pending test 2', NOW())";
                                    mysqli_query($con, $sql_insert_new_department);
                                }
                            }
                            // Update item information in the item and item_lead_time tables
                            $sqlMerchandising = "UPDATE item t1
                            JOIN item_lead_time t2 ON (t1.so_number = t2.so_number AND t1.item_number = t2.item_number)
                            SET t1.item_number = '$item_w', t2.item_number = '$item_w', t1.lcf = '$up_lcf',
                                t1.panel_desc = '$up_panel', t1.qty = '$up_qty', t1.unit_price = '$up_unit_price',
                                t1.item_type = '$up_item_type', t1.category_item = '$up_category', t2.lead_time = '$up_lead_time'
                            WHERE t1.so_number = '$soNumber' AND t1.item_number = '$HidNum'";
                            if (mysqli_query($con, $sqlMerchandising)) {
                                echo 'Item updated successfully 2';
                            } else {
                                echo 'Error updating item';
                            }
                            break;

                            /*   case 'merchandising':
                            $item_w = str_replace("-m", "", $up_item);  //string replace the first one it the target in database the next one is the one that it will replace as value and the last one is the value
                            $sqlMerchandising = "UPDATE item t1 JOIN item_lead_time t2 ON (t1.so_number = t2.so_number AND t1.item_number = t2.item_number) SET t1.item_number = '$item_w', t2.item_number = '$item_w', t1.lcf = '$up_lcf', t1.panel_desc = '$up_panel', t1.qty = '$up_qty', t1.unit_price = '$up_unit_price', t1.item_type = '$up_item_type', t1.category_item = '$up_category', t2.lead_time = '$up_lead_time' WHERE t1.so_number = '$soNumber' AND t1.item_number = '$HidNum'";
                            if (mysqli_query($con, $sqlMerchandising)) {
                                echo 'yes by default';
                            }
                            break;
                    */

                     break;

                       case 'm':
                   $item_w = str_replace("-m", "", $up_item); // Remove the '-m' suffix from the new item number
                            // Get the new category ID from category_lvl table based on $up_category
                            $sql_get_categoryID = "SELECT categoryID FROM category_lvl WHERE category_name = '$up_category'";
                            $result_categoryID = mysqli_query($con, $sql_get_categoryID);
                            $categoryID_row = mysqli_fetch_row($result_categoryID);
                            $newCategoryId = $categoryID_row[0];

                            // Fetch unique Department_Id values for the new category from merchandising_category_process table
                            $sql_fetch_department_ids = "SELECT DISTINCT Department_Id FROM merchandising_category_process WHERE Merchandising_Category_Id = '$newCategoryId'";
                            $departmentIdsResult = mysqli_query($con, $sql_fetch_department_ids);

                            $newDepartmentIds = array();//yun para sa bago id na gagamitin
                            while ($row = mysqli_fetch_assoc($departmentIdsResult)) {
                                $newDepartmentIds[] = $row['Department_Id'];
                            }

                            // Get the current Category_Id for the item in merchandising_task
                            $sql_get_current_department = "SELECT Department_Id FROM merchandising_task WHERE so_number = '$soNumber' AND item_number = '$HidNum'";
                            $result_current_department = mysqli_query($con, $sql_get_current_department);
                            $oldDepartmentIds = array();
                            while ($row = mysqli_fetch_assoc($result_current_department)) {
                                $oldDepartmentIds[] = $row['Department_Id'];
                            }

                            // Get the current Department_Id for the item in merchandising_task
                            $sql_get_current_department = "SELECT Department_Id FROM merchandising_task WHERE so_number = '$soNumber' AND item_number = '$HidNum'";
                            $result_current_department = mysqli_query($con, $sql_get_current_department);
                            $departmentRow = mysqli_fetch_row($result_current_department);
                            $oldDepartmentId = $departmentRow[0];

                            // Check if the old and new Category_Id are different
                            // Check if the old and new Department_Id are different
                            if (count($oldDepartmentIds) != count($newDepartmentIds)) {
                                // Remove the item from merchandising_task for the old Department_Id
                                foreach ($oldDepartmentIds as $oldDepartmentId) {
                                    $sql_remove_old_department = "DELETE FROM merchandising_task WHERE so_number = '$soNumber' AND item_number = '$HidNum' AND Department_Id = '$oldDepartmentId'";
                                    mysqli_query($con, $sql_remove_old_department);
                                }

                                // Insert the item into merchandising_task for the new Department_Id values
                                foreach ($newDepartmentIds as $newDepartmentId) {
                                    $sql_insert_new_department = "INSERT INTO merchandising_task (so_number, item_number, Category_Id, Department_Id, Status, Status_Start_Date) VALUES ('$soNumber', '$item_w', '$newCategoryId', '$newDepartmentId', 'Pending test 2', NOW())";
                                    mysqli_query($con, $sql_insert_new_department);
                                }
                            }
                            // Update item information in the item and item_lead_time tables
                            $sqlMerchandising = "UPDATE item t1
                            JOIN item_lead_time t2 ON (t1.so_number = t2.so_number AND t1.item_number = t2.item_number)
                            SET t1.item_number = '$item_w', t2.item_number = '$item_w', t1.lcf = '$up_lcf',
                                t1.panel_desc = '$up_panel', t1.qty = '$up_qty', t1.unit_price = '$up_unit_price',
                                t1.item_type = '$up_item_type', t1.category_item = '$up_category', t2.lead_time = '$up_lead_time'
                            WHERE t1.so_number = '$soNumber' AND t1.item_number = '$HidNum'";
                            if (mysqli_query($con, $sqlMerchandising)) {
                                echo 'Item updated successfully 2';
                            } else {
                                echo 'Error updating item';
                            }

                        break;


                        default:
                            echo "DEFAULT FIRST";
                            $item_w = str_replace("-m", "", $up_item); // Remove the '-m' suffix from the new item number
                            // Get the new category ID from category_lvl table based on $up_category
                            $sql_get_categoryID = "SELECT categoryID FROM category_lvl WHERE category_name = '$up_category'";
                            $result_categoryID = mysqli_query($con, $sql_get_categoryID);
                            $categoryID_row = mysqli_fetch_row($result_categoryID);
                            $newCategoryId = $categoryID_row[0];

                            // Fetch unique Department_Id values for the new category from merchandising_category_process table
                            $sql_fetch_department_ids = "SELECT DISTINCT Department_Id FROM merchandising_category_process WHERE Merchandising_Category_Id = '$newCategoryId'";
                            $departmentIdsResult = mysqli_query($con, $sql_fetch_department_ids);
                            $newDepartmentIds = array();
                            while ($row = mysqli_fetch_assoc($departmentIdsResult)) {
                                $newDepartmentIds[] = $row['Department_Id'];
                            }

                            // Get the current Category_Id for the item in merchandising_task
                            $sql_get_current_department = "SELECT Department_Id FROM merchandising_task WHERE so_number = '$soNumber' AND item_number = '$HidNum'";
                            $result_current_department = mysqli_query($con, $sql_get_current_department);
                            $oldDepartmentIds = array();
                            while ($row = mysqli_fetch_assoc($result_current_department)) {
                                $oldDepartmentIds[] = $row['Department_Id'];
                            }

                            // Get the current Department_Id for the item in merchandising_task
                            $sql_get_current_department = "SELECT Department_Id FROM merchandising_task WHERE so_number = '$soNumber' AND item_number = '$HidNum'";
                            $result_current_department = mysqli_query($con, $sql_get_current_department);
                            $departmentRow = mysqli_fetch_row($result_current_department);
                            $oldDepartmentId = $departmentRow[0];
                            // Check if the old and new Category_Id are different
                            // Check if the old and new Department_Id are different
                            // also check sya kung nag bago si categoryid at kung nag maintain si departmentid
                            if (count($oldDepartmentIds) != count($newDepartmentIds) || count($oldDepartmentIds) === count($newDepartmentIds)) {
                                // Remove the item from merchandising_task for the old Department_Id
                                foreach ($oldDepartmentIds as $oldDepartmentId) {
                                    $sql_remove_old_department = "DELETE FROM merchandising_task WHERE so_number = '$soNumber' AND item_number = '$HidNum' AND Department_Id = '$oldDepartmentId'";
                                    mysqli_query($con, $sql_remove_old_department);
                                }
                                // Insert the item into merchandising_task for the new Department_Id values
                                /**test it here **/
                                foreach ($newDepartmentIds as $newDepartmentId) {
                                    //old version
                                   /*$sql_insert_new_department = "INSERT INTO merchandising_task (so_number, item_number, Category_Id, Department_Id, Status, Status_Start_Date) VALUES ('$soNumber', '$item_w', '$newCategoryId', '$newDepartmentId', 'Pending test 1', NOW())";
                                    mysqli_query($con, $sql_insert_new_department);
                                    */

                                    if ($newDepartmentId == 1) {
                                        $statusStartDate = "NOW()";
                                    } else {
                                        $statusStartDate = "'0000-00-00'";
                                    }
                                    $sql_ins_static = "INSERT INTO merchandising_task (so_number, item_number, Category_Id, Department_Id, Status, Status_Start_Date, Status_by)
                                                        VALUES ('$soNumber', '$item_w', '$newCategoryId', '$newDepartmentId', 'Pending test 1', $statusStartDate, '$user_by')";
                                    $res_ins_static = mysqli_query($con, $sql_ins_static);

                                }
                                //something wrong here

                                 //***to be continue ***//





                            }
                            // Update item information in the item and item_lead_time tables
                            $sqlMerchandising = "UPDATE item t1 JOIN item_lead_time t2 ON (t1.so_number = t2.so_number AND t1.item_number = t2.item_number)
                                                 SET t1.item_number = '$item_w', t2.item_number = '$item_w', t1.lcf = '$up_lcf',
                                                    t1.panel_desc = '$up_panel', t1.qty = '$up_qty', t1.unit_price = '$up_unit_price',
                                                    t1.item_type = '$up_item_type', t1.category_item = '$up_category', t2.lead_time = '$up_lead_time'
                                                 WHERE t1.so_number = '$soNumber' AND t1.item_number = '$HidNum'";
                                                if (mysqli_query($con, $sqlMerchandising)) {
                                                    echo 'Item updated successfully trigger 1';
                                                } else {
                                                    echo 'Error updating item';
                                                }
                            break;
                    }
                } else {
                    echo 'lead_time no';
                }

                $stmt_primary->close();
                $stmt->close();
            }
        } else { // else statement para kung d nag bago yun item number
            // Item number hasn't changed, so we don't need to validate, just proceed with the update
            $up_qty = $con->real_escape_string($_POST['updatedData'][1]);
            $up_unit_price = $con->real_escape_string($_POST['updatedData'][2]);
            $up_lcf = $con->real_escape_string($_POST['updatedData'][3]);
            $up_lead_time = $con->real_escape_string($_POST['updatedData'][4]);
            $up_panel = $con->real_escape_string($_POST['updatedData'][5]);
            $up_item_type = $con->real_escape_string($_POST['updatedData'][6]);
            $up_category = $con->real_escape_string($_POST['updatedData'][7]);

            // Continue with the update
            $stmt = $con->prepare("UPDATE item_lead_time SET item_number = ?, lead_time = ?  WHERE so_number = ? AND item_number = ?");
            $stmt->bind_param("ssss", $up_item, $up_lead_time, $soNumber, $HidNum);
            $stmt_primary = $con->prepare("UPDATE item SET item_number = ? WHERE so_number = ? AND item_number = ?");
            $stmt_primary->bind_param("sss", $up_item, $soNumber, $HidNum);

            if ($stmt->execute() && $stmt_primary->execute()) {
                switch ($up_item_type) {
                    case 'mockup':
                    echo "MOCK UP SECOND";
                        $item_m = $up_item . '-m';
                        $sqlUpdateMock = "UPDATE item t1 JOIN item_lead_time t2 ON (t1.so_number = t2.so_number AND t1.item_number = t2.item_number) SET t1.item_number = '$item_m', t2.item_number = '$item_m', t1.lcf = '$up_lcf', t1.panel_desc = '$up_panel', t1.qty = '$up_qty', t1.unit_price = '$up_unit_price', t1.item_type = '$up_item_type', t1.category_item = '$up_category', t2.lead_time = '$up_lead_time' WHERE t1.so_number = '$soNumber' AND t1.item_number = '$HidNum'";
                        //this one is just to delete the part for the merchandising task when the data is switch
                        $sql_task = mysqli_query($con, "Delete from merchandising_task where so_number='$soNumber' and item_number = '$HidNum'");
                        if (mysqli_query($con, $sqlUpdateMock)) {
                            echo 'yes by mock 2';
                        }
                        break;
                    case 'merchandising':
                        echo "MERCHANDISING SECOND";
                        $item_w = str_replace("-m", "", $up_item); // Remove the '-m' suffix from the new item number

                        // Get the new category ID from category_lvl table based on $up_category
                        $sql_get_categoryID = "SELECT categoryID FROM category_lvl WHERE category_name = '$up_category'";
                        $result_categoryID = mysqli_query($con, $sql_get_categoryID);
                        $categoryID_row = mysqli_fetch_row($result_categoryID);
                        $newCategoryId = $categoryID_row[0];

                        // Fetch unique Department_Id values for the new category from merchandising_category_process table
                        $sql_fetch_department_ids = "SELECT DISTINCT Department_Id FROM merchandising_category_process WHERE Merchandising_Category_Id = '$newCategoryId'";
                        $departmentIdsResult = mysqli_query($con, $sql_fetch_department_ids);
                        $newDepartmentIds = array();
                        while ($row = mysqli_fetch_assoc($departmentIdsResult)) {
                            $newDepartmentIds[] = $row['Department_Id'];
                        }
                        // Get the current Category_Id for the item in merchandising_task
                        $sql_get_current_department = "SELECT Department_Id FROM merchandising_task WHERE so_number = '$soNumber' AND item_number = '$HidNum'";
                        $result_current_department = mysqli_query($con, $sql_get_current_department);
                        $oldDepartmentIds = array();
                        while ($row = mysqli_fetch_assoc($result_current_department)) {
                            $oldDepartmentIds[] = $row['Department_Id'];
                        }

                        // Get the current Department_Id for the item in merchandising_task
                        $sql_get_current_department = "SELECT Department_Id FROM merchandising_task WHERE so_number = '$soNumber' AND item_number = '$HidNum'";
                        $result_current_department = mysqli_query($con, $sql_get_current_department);
                        $departmentRow = mysqli_fetch_row($result_current_department);
                        $oldDepartmentId = $departmentRow[0];

                        // Check if the old and new Category_Id are different
                        // Check if the old and new Department_Id are different
                        if (count($oldDepartmentIds) != count($newDepartmentIds)) {
                            // Remove the item from merchandising_task for the old Department_Id
                            foreach ($oldDepartmentIds as $oldDepartmentId) {
                                $sql_remove_old_department = "DELETE FROM merchandising_task WHERE so_number = '$soNumber' AND item_number = '$HidNum' AND Department_Id = '$oldDepartmentId'";
                                mysqli_query($con, $sql_remove_old_department);
                            }

                            // Insert the item into merchandising_task for the new Department_Id values
                            foreach ($newDepartmentIds as $newDepartmentId) {
                                $sql_insert_new_department = "INSERT INTO merchandising_task (so_number, item_number, Category_Id, Department_Id, Status, Status_Start_Date) VALUES ('$soNumber', '$item_w', '$newCategoryId', '$newDepartmentId', 'Pending test 3', NOW())";
                                mysqli_query($con, $sql_insert_new_department);
                            }
                        }
                        // Update item information in the item and item_lead_time tables
                        $sqlMerchandising = "UPDATE item t1
                            JOIN item_lead_time t2 ON (t1.so_number = t2.so_number AND t1.item_number = t2.item_number)
                            SET t1.item_number = '$item_w', t2.item_number = '$item_w', t1.lcf = '$up_lcf',
                                t1.panel_desc = '$up_panel', t1.qty = '$up_qty', t1.unit_price = '$up_unit_price',
                                t1.item_type = '$up_item_type', t1.category_item = '$up_category', t2.lead_time = '$up_lead_time'
                            WHERE t1.so_number = '$soNumber' AND t1.item_number = '$HidNum'";
                        if (mysqli_query($con, $sqlMerchandising)) {
                            echo 'Item updated successfully 3';
                        } else {
                            echo 'Error updating item';
                        }
                        break;

                    case 'm':
                    //A BUG WILL OCCUR WHEN THIS M MANAGE TO GET HERE
                        echo "M FIRST";
                        $item_w = str_replace("-m", "", $up_item); // Remove the '-m' suffix from the new item number
                     /*   echo "up_item->" . $up_item . "<br>";
                        echo "lcf->" . $up_lcf . "<br>";
                        echo "pane_desc->" . $up_panel . "<br>";
                        echo "qty->" . $up_qty . "<br>";
                        echo "unit_price->" . $up_unit_price . "<br>";
                        echo "item_type->" . $up_item_type . "<br>";
                        echo "category_item->" . $up_category . "<br>";
                        echo "soNum->" . $soNumber . "<br>";
                        echo "item_number->" . $HidNum . "<br>";
                    */
                     //can find the reason why this doesnt work -> SELECT * FROM item WHERE item_number = '$hidNum' AND so_number = '$soNumber';
                     $sql_m = "SELECT * FROM item WHERE item_number LIKE '%$HidNum%' AND so_number LIKE '%$soNumber%'";
                        $res_m = $con->query($sql_m);
                        if($res_m->num_rows>0){
                            while($rows = $res_m->fetch_assoc()){
                             $so_case = $rows['so_number'];
                             $item_case = $rows['item_number'];
                             $item_used = str_replace("-m", "", $item_case);

                        $sql_test1 = "UPDATE item SET item_number = '$item_w',  lcf = '$up_lcf', panel_desc = '$up_panel', qty = '$up_qty', unit_price = '$up_unit_price', item_type ='$up_item_type', category_item = '$up_category' WHERE so_number LIKE '%$so_case%' AND item_number LIKE '%$item_used%' ";
                        $res_test1 = $con->query($sql_test1);
                        $sql_test2 = "UPDATE item_lead_time SET item_number = '$item_w', lead_time = '$up_lead_time' WHERE so_number LIKE '%$so_case%' AND item_number LIKE '%$item_used%' ";
                        $res_test2 = $con->query($sql_test2);


                            }
                        } else {
                            echo "No results found.";
                        }




                      /* $sql_test1 = "UPDATE item SET item_number = '$item_w',  lcf = '$up_lcf', panel_desc = '$up_panel', qty = '$up_qty', unit_price = '$up_unit_price', item_type ='$up_item_type', category_item = '$up_category' WHERE so_number = '$soNumber' AND item_number = '$HidNum' ";
                        $res_test1 = $con->query($sql_test1);
                        $sql_test2 = "UPDATE item_lead_time SET item_number = '$item_w', lead_time = '$up_lead_time' WHERE so_number = '$soNumber' AND item_number = '$HidNum' ";
                        $res_test2 = $con->query($sql_test2);
                    */

                        break;



                    default:
                        echo "DEFAULT SECOND";
                        $item_w = str_replace("-m", "", $up_item); // Remove the '-m' suffix from the new item number
                        // Get the new category ID from category_lvl table based on $up_category
                        $sql_get_categoryID = "SELECT categoryID FROM category_lvl WHERE category_name = '$up_category'";
                        $result_categoryID = mysqli_query($con, $sql_get_categoryID);
                        $categoryID_row = mysqli_fetch_row($result_categoryID);
                        $newCategoryId = $categoryID_row[0];

                        // Fetch unique Department_Id values for the new category from merchandising_category_process table
                        $sql_fetch_department_ids = "SELECT DISTINCT Department_Id FROM merchandising_category_process WHERE Merchandising_Category_Id = '$newCategoryId'";
                        $departmentIdsResult = mysqli_query($con, $sql_fetch_department_ids);
                        $newDepartmentIds = array();
                        while ($row = mysqli_fetch_assoc($departmentIdsResult)) {
                            $newDepartmentIds[] = $row['Department_Id'];
                        }

                        // Get the current Category_Id for the item in merchandising_task
                        $sql_get_current_department = "SELECT Department_Id FROM merchandising_task WHERE so_number = '$soNumber' AND item_number = '$HidNum'";
                        $result_current_department = mysqli_query($con, $sql_get_current_department);
                        $oldDepartmentIds = array();
                        while ($row = mysqli_fetch_assoc($result_current_department)) {
                            $oldDepartmentIds[] = $row['Department_Id'];
                        }
                        // Get the current Department_Id for the item in merchandising_task
                        $sql_get_current_department = "SELECT Department_Id FROM merchandising_task WHERE so_number = '$soNumber' AND item_number = '$HidNum'";
                        $result_current_department = mysqli_query($con, $sql_get_current_department);
                        $departmentRow = mysqli_fetch_row($result_current_department);
                        $oldDepartmentId = $departmentRow[0];
                        // Check if the old and new Category_Id are different
                        // Check if the old and new Department_Id are different
                        // also check sya kung nag bago si categoryid at kung nag maintain si departmentid
                        if (count($oldDepartmentIds) != count($newDepartmentIds) || count($oldDepartmentIds) === count($newDepartmentIds)) {
                            // Remove the item from merchandising_task for the old Department_Id
                            foreach ($oldDepartmentIds as $oldDepartmentId) {
                                $sql_remove_old_department = "DELETE FROM merchandising_task WHERE so_number = '$soNumber' AND item_number = '$HidNum' AND Department_Id = '$oldDepartmentId'";
                                mysqli_query($con, $sql_remove_old_department);
                            }
                            // Insert the item into merchandising_task for the new Department_Id values
                           //correct ✔
                            foreach ($newDepartmentIds as $newDepartmentId) {
                                //this one is the old version
                               /* $sql_insert_new_department = "INSERT INTO merchandising_task (so_number, item_number, Category_Id, Department_Id, Status, Status_Start_Date) VALUES ('$soNumber', '$item_w', '$newCategoryId', '$newDepartmentId', 'Pending test 4', NOW())";
                                mysqli_query($con, $sql_insert_new_department);*/

                                if ($newDepartmentId == 1) {
                                    $statusStartDate = "NOW()";
                                } else {
                                    $statusStartDate = "'0000-00-00'"; // use ' ' for i dont know why but it works
                                }
                                //this query is where is mer change to mockup then change to mer without refreshing or anything
                                $sql_ins_dynamic = "INSERT INTO merchandising_task (so_number, item_number, Category_Id, Department_Id, Status, Status_Start_Date, Status_by)
                                                    VALUES ('$soNumber', '$item_w', '$newCategoryId', '$newDepartmentId', 'Pending', $statusStartDate, '$user_by')";
                                $res_ins_dynamic = mysqli_query($con, $sql_ins_dynamic);
                            }




                        }
                        // Update item information in the item and item_lead_time tables
                        $sqlMerchandising = "UPDATE item t1
                                            JOIN item_lead_time t2 ON (t1.so_number = t2.so_number AND t1.item_number = t2.item_number)
                                            SET t1.item_number = '$item_w', t2.item_number = '$item_w', t1.lcf = '$up_lcf',
                                                t1.panel_desc = '$up_panel', t1.qty = '$up_qty', t1.unit_price = '$up_unit_price',
                                                t1.item_type = '$up_item_type', t1.category_item = '$up_category', t2.lead_time = '$up_lead_time'
                                            WHERE t1.so_number = '$soNumber' AND t1.item_number = '$HidNum'";
                                            if (mysqli_query($con, $sqlMerchandising)) {
                                                echo 'Item updated successfully 4';
                                            } else {
                                                echo 'Error updating item';
                                            }
                                            break;
                }
            } else {
                echo 'lead_time no';
            }

            $stmt_primary->close();
            $stmt->close();
        }
    }
}


}//session