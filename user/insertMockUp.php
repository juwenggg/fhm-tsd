<?php
session_start();
include("../../connection/connection.php");
if (isset($_SESSION['username']) && $_SESSION['department'] == "admin") {
    // Get the JSON array of rows and decode it
    $rowsData = json_decode($_POST['rowsData'], true);
    $errorOccured = false; // Initialize a flag to track if an error occurred
    $uniqueItemNumbers = []; //para sa storing nan rows dahil madami dami
    foreach ($rowsData as $rowData) {
        // Access data for each row
        $sonum = mysqli_real_escape_string($con, $rowData['sonum']);
        $item_num = mysqli_real_escape_string($con, $rowData['item_num']);
        $lcf = mysqli_real_escape_string($con, $rowData['lcf']);
        $desc = mysqli_real_escape_string($con, $rowData['desc']);
        $item_qty = mysqli_real_escape_string($con, $rowData['item_qty']);
        $unit_price = mysqli_real_escape_string($con, $rowData['unit_price']);
        $lt = mysqli_real_escape_string($con, $rowData['lt']);
        //$category = mysqli_real_escape_string($con, $rowData['category']);
        $category = isset($con, $rowData['category']) ? $rowData['category'] : ''; // new addition
        $item_type = isset($rowData['item_type']) ? $rowData['item_type'] : '';

        if (!in_array($item_num, $uniqueItemNumbers)) {
            $uniqueItemNumbers[] = $item_num; // Add item number to the unique array
            $sonum = mysqli_real_escape_string($con, $sonum);
            $item_num = mysqli_real_escape_string($con, $item_num);
            $lcf = mysqli_real_escape_string($con, $lcf);
            //$ium = mysqli_real_escape_string($con, $ium);
            $desc = mysqli_real_escape_string($con, $desc);
            //$prod_line = mysqli_real_escape_string($con, $prod_line);
            $item_qty = mysqli_real_escape_string($con, $item_qty);
            $unit_price = mysqli_real_escape_string($con, $unit_price);
            // $item_type = $_POST['item_type'];  

          /*  switch ($item_type) {
                case 'mockup':
                    // Check if the merchandise version exists
                    $merchandise_item_number = $item_num; // Keep the original item number
                    $mockup_item_number = $item_num . '-m'; // Add '-m' suffix for mockup version
                    $sql_check_merchandise = "SELECT * FROM item_lead_time WHERE so_number ='$sonum' AND item_number ='$merchandise_item_number'";
                    $result_set_merchandise = mysqli_query($con, $sql_check_merchandise);
                    //see if the item number is already existing
                    if (mysqli_num_rows($result_set_merchandise) > 0) {
                        echo "Ooooppssss the corresponding merchandise item already exists.";
                    } else {
                        // Continue with inserting the mockup item
                        $sql_check_mockup = "SELECT * FROM item_lead_time WHERE so_number ='$sonum' AND item_number ='$mockup_item_number'";
                        $result_set_mockup = mysqli_query($con, $sql_check_mockup);

                        if (mysqli_num_rows($result_set_mockup) > 0) {
                            echo "Ooooppssss this item is existing already.";
                        } else {
                            // Insert the mockup item with the '-m' suffix
                            $sql = "INSERT INTO item_lead_time(so_number,item_number,lead_time) VALUES ('$sonum','$mockup_item_number','$lt')";
                            mysqli_query($con, $sql);
                            $isMockup = 'yes';
                            //add item_type for insert to use mockup purposes in value 10/10/2023
                            $sql_insertitem1 = "INSERT INTO item(item_number, lcf, panel_desc, so_number, qty, unit_price, is_mockup, item_type, category_item) VALUES ('$mockup_item_number', '$lcf', '$desc', '$sonum', '$item_qty', '$unit_price', '$isMockup', 'mockup','$category')";
                            if (mysqli_query($con, $sql_insertitem1)) {
                                echo 1;
                            }
                        }
                    }
                    break; */

            switch ($item_type) {
                case 'mockup':
                    // Check if the merchandise version exists or the number 
                  $mockup_item_number_origin = $item_num; // Keep the original item number I use capital letters
                  $mockup_item_number = $item_num . '-m'; // Add '-m' suffix for mockup version
                  
                  // Convert the item numbers to integers to ignore leading zeros
                  // lahat nan 01,02,03,04,05,06,07,08,09 basta ganto d makakapasok
                  $mockup_origin_numeric = (int)$mockup_item_number_origin;
                  $mockup_item_number_numeric = (int)$mockup_item_number;
                  
                  // Check if the item numbers without leading zeros exist
                  $sql_check_mockup = "SELECT * FROM item_lead_time WHERE so_number ='$sonum' AND item_number = '$mockup_origin_numeric'";
                  $result_set_MOCKUP = mysqli_query($con, $sql_check_mockup);
                  
                if (mysqli_num_rows($result_set_MOCKUP) > 0) {
                    echo "Ooooppssss the corresponding merchandise item already exists.";
                } else {
                    // Continue with inserting the mockup item
                    $sql_check_mockup = "SELECT * FROM item_lead_time WHERE so_number ='$sonum' AND item_number = '$mockup_item_number_numeric'";
                    $result_set_mockup = mysqli_query($con, $sql_check_mockup);
                
                    if (mysqli_num_rows($result_set_mockup) > 0) {
                        echo "Ooooppssss this item is existing already.";
                    } else {
                        // Insert the mockup item with the '-m' suffix
                        $sql = "INSERT INTO item_lead_time(so_number,item_number,lead_time) VALUES ('$sonum','$mockup_item_number_numeric','$lt')";
                        mysqli_query($con, $sql);
                        $isMockup = 'yes';
                        //add item_type for insert to use mockup purposes in value 10/10/2023
                        $sql_insertitem1 = "INSERT INTO item(item_number, lcf, panel_desc, so_number, qty, unit_price, is_mockup, item_type, category_item) VALUES ('$mockup_item_number_numeric', '$lcf', '$desc', '$sonum', '$item_qty', '$unit_price', '$isMockup', 'mockup','$category')";
                        if (mysqli_query($con, $sql_insertitem1)) {
                            echo 1;
                        }
                    }
                }
                    break;

                case 'merchandising':
                    switch ($category) {
                        case $category:
                            // Check if the mockup version exists
                            $merchandiseORG_item_number = $item_num . '-m';
                            //this (int) is the one that checking for -> 01 to 1 up to 09 -> 9 making them the same number and validating
                            $merchandiseORG_item_number_numeric = (int)$merchandiseORG_item_number;
    
                            $sql_check_merchandise_lead_time = "SELECT * FROM item_lead_time WHERE so_number ='$sonum' AND item_number ='$merchandiseORG_item_number_numeric'";
                            $result_set_merchan_lead = mysqli_query($con, $sql_check_merchandise_lead_time);

                            if (mysqli_num_rows($result_set_merchan_lead) > 0) {
                                echo "Ooooppssss the corresponding merchandise item already exists.";
                            } else {
                                // Continue with inserting the merchandise item
                                $sql_check_merchandise = "SELECT * FROM item_lead_time WHERE so_number ='$sonum' AND item_number ='$item_num'";
                                $result_set_merchandise = mysqli_query($con, $sql_check_merchandise);
                                if (mysqli_num_rows($result_set_merchandise) > 0) {
                                    echo "Ooooppssss this item is existing already.";
                                } else {

                                    $stat = 'pending';
                                    $dateupdate =  date("Y-m-d H:i:s");
                                    $sql = "INSERT INTO item_lead_time(so_number,item_number,lead_time) VALUES ('$sonum','$item_num','$lt')";
                                    mysqli_query($con, $sql);



                                    $sql_get_categoryID = "SELECT categoryID FROM category_lvl WHERE category_name ='$category'"; //eto yun connection base nan table 
                                    $result_categoryID = mysqli_query($con, $sql_get_categoryID);
                                    $categoryID_row = mysqli_fetch_row($result_categoryID); // fetch para ma kuha ang result
                                    $categoryID = $categoryID_row[0]; // Get the categoryID from the first column of the result

                                    $merchandisingCategoryIds = array(); // An array to store unique Merchandising_Category_Id values
                                    $departmentIds = array(); // An array to store unique Department_Id values

                                    // Fetch unique Merchandising_Category_Id and Department_Id values from the merchandising_category_process table
                                    $sql_fetch_category_and_department_id = "SELECT DISTINCT Merchandising_Category_Id, Department_Id FROM merchandising_category_process WHERE Merchandising_Category_Id ='$categoryID'";
                                    $categoryAndDepartmentIdsResult = mysqli_query($con, $sql_fetch_category_and_department_id);

                                    while ($row = mysqli_fetch_assoc($categoryAndDepartmentIdsResult)) {
                                        $merchandisingCategoryId = $row['Merchandising_Category_Id']; //naka depende too sa database table nan Merchandise_Category_Process
                                        $departmentId = $row['Department_Id']; //naka depende too sa database table nan Merchandise_Category_Process

                                        $sql1 = "INSERT INTO merchandising_task (so_number, item_number, Category_Id, Department_Id, Status, Status_Start_Date)
                                        VALUES ('$sonum', '$item_num', '$merchandisingCategoryId', '$departmentId', '$stat', '$dateupdate')";
                                        mysqli_query($con, $sql1);
                                    }


                                    //foreach ($merchandisingCategoryIds as $index => $categoryId) {
                                    //    $departmentId = $departmentIds[$index]; // Assign the Department_Id based on the current index
                                    //
                                    //    $sql1 = "INSERT INTO merchandising_task (so_number, item_number, Category_Id, Department_Id, Status, Status_Start_Date)
                                    //    VALUES ('$sonum', '$item_num', '$categoryId', '$departmentId', '$stat', '$dateupdate')";
                                    //
                                    //    mysqli_query($con, $sql1);
                                    //}
                                    
                                    $sql_merchandising = "INSERT INTO item (item_number, lcf, panel_desc, so_number, qty, unit_price,is_approve,cust_approve,item_type, category_item) VALUES('$item_num','$lcf','$desc' , '$sonum', '$item_qty','$unit_price','yes','yes','m','$category')";
                                    mysqli_query($con, $sql_merchandising);
                                    

                                /*    $sql_approved_merchandising = "INSERT INTO approved_item(so_number,item_number,isSet) VALUES('$sonum','$item_num','yes')";
                                    if (mysqli_query($con, $sql_approved_merchandising)) {
                                        echo 1;
                                    } */
                                }
                            }
                            break;
                    }
                    break;
                    //third case of blank 
                case 'switchgear':
                    // date_default_timezone_set("Asia/Manila");
                    //$dateupdate = date("h:i:sa");
                    // print_r($dateupdate);


                     
                $switchgear_item_number_origin = $item_num; // Keep the original item number I use capital letters
             
                  // Convert the item numbers to integers to ignore leading zeros
                  // lahat nan 01,02,03,04,05,06,07,08,09 basta ganto d makakapasok
                  $switchgear_origin_numeric = (int)$switchgear_item_number_origin;

                    //see if the item number is already existing
                    $sql_check = "SELECT * FROM item_lead_time WHERE so_number ='$sonum' AND item_number ='$switchgear_origin_numeric" . '' . "'";
                    $result_set = mysqli_query($con, $sql_check);
                    if (mysqli_num_rows($result_set) > 0) {
                        echo "Ooooppssss this item is existing already.";
                    } else {
                        $sql = "INSERT INTO item_lead_time(so_number,item_number,lead_time) VALUES ('$sonum','$item_num" . '' . "','$lt')";
                        mysqli_query($con, $sql);
                        $isMockup = 'yes';
                        $sql_insertitem1 = "INSERT INTO item(item_number, lcf, panel_desc, so_number, qty, unit_price, is_mockup) VALUES ('$item_num" . '' . "', '$lcf', '$desc', '$sonum', '$item_qty', '$unit_price', '$isMockup')";
                        if (mysqli_query($con, $sql_insertitem1)) {
                            echo 1;
                        }
                    }
                    break;
            }
        }
        /*switch ($category) {
    case 'NORMAL ITEMS':
         $sql = "INSERT INTO merchandising_category_process(Merchandising_Category_Id,Department_Id) VALUES ('$MC_Id','$Dep_Id')";
                    mysqli_query($con, $sql);
                    $stat = 'pending';
                    $sql_normy = "INSERT INTO  merchandising_task(Task_Id, so_number, item_number, Category_Id, Department_Id, Status, Status_Start_Date, Status_End_Date, Status_By) VALUES ('$task_id',$sonum','$item_num ' '$category_id', '$dept_id', '$stat','$stat_start','$stat_end','$stat_by')";
                     if (mysqli_query($con, $sql_normy)) {
                        echo 1;
                    }
        break;
    default:
        // code...
        break;
} */
    }
}
?>
