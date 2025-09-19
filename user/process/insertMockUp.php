<?php
    session_start();
    include("../../connection/connection.php");
    include("../include/function.php");
    if (isset($_SESSION['username']) && $_SESSION['department'] == "admin") {
        // Get the JSON array of rows and decode it
        $status_by_person = $_SESSION['username'];
        $user_by = $_SESSION['id'];//ID of the user for the merchandising_task
        $rowsData = json_decode($_POST['rowsData'], true);
        $errorOccured = false; // Initialize a flag to track if an error occurred
        $uniqueItemNumbers = []; //para sa storing nan rows dahil madami dami
        foreach ($rowsData as $rowData) {
            // Access data for each row
            $sonum = cleanVariable($con, $rowData['sonum']);
            $item_num = cleanVariable($con, $rowData['item_num']);
            $lcf = cleanVariable($con, $rowData['lcf']);
            $desc = cleanVariable($con, $rowData['desc']);
            $item_qty = cleanVariable($con, $rowData['item_qty']);
            $unit_price = cleanVariable($con, $rowData['unit_price']);
            $lt = cleanVariable($con, $rowData['lt']);
            //$category = cleanVariable($con, $rowData['category']);
            $category = isset($con, $rowData['category']) ? $rowData['category'] : ''; // new addition
            $item_type = isset($rowData['item_type']) ? $rowData['item_type'] : '';
            $default_status = "none";
            // Normalize the item number by removing leading zeros
            $normalized_item_num = ltrim($item_num, '0');
            $original_item_num = $item_num; // Keep the original item number

            // Check if the normalized item number already exists in the database
            $sql_check_item_number = "SELECT * FROM item_lead_time WHERE so_number ='$sonum' AND (item_number = '$normalized_item_num' OR item_number = '$original_item_num')";
            $result_set_item_number = mysqli_query($con, $sql_check_item_number);

            if (mysqli_num_rows($result_set_item_number) > 0) {
                echo "Ooooppssss this item number is already in use.";
            } else {
                // Continue with your database insertion logic here, using $normalized_item_num
                if (!in_array($normalized_item_num, $uniqueItemNumbers)) {
                    $uniqueItemNumbers[] = $normalized_item_num; // Add normalized item number to the unique array
                    $sonum = mysqli_real_escape_string($con, $sonum);
                    $item_num = mysqli_real_escape_string($con, $normalized_item_num); // Use the normalized item number
                    $lcf = mysqli_real_escape_string($con, $lcf);
                    //$ium = mysqli_real_escape_string($con, $ium);
                    $desc = mysqli_real_escape_string($con, $desc);
                    //$prod_line = mysqli_real_escape_string($con, $prod_line);
                    $item_qty = mysqli_real_escape_string($con, $item_qty);
                    $unit_price = mysqli_real_escape_string($con, $unit_price);
                    // $item_type = $_POST['item_type'];  

                    switch ($item_type) {
                        case 'mockup':
                            // Check if the merchandise version exists
                            $merchandise_item_number = $item_num; // Keep the original item number
                            $mockup_item_number = $normalized_item_num . '-m'; // Add '-m' suffix for mockup version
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
                                    // temporary disable because of not sure it this needed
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
                            break;


                        case 'merchandising':
                            switch ($category) {
                                case $category:
                                    // Check if the mockup version exists
                                    $mockup_item_number = $normalized_item_num . '-m';
                                    $sql_check_mockup = "SELECT * FROM item_lead_time WHERE so_number ='$sonum' AND item_number ='$mockup_item_number'";
                                    $result_set_mockup = mysqli_query($con, $sql_check_mockup);

                                    if (mysqli_num_rows($result_set_mockup) > 0) {
                                        echo "Ooooppssss the corresponding mockup item already exists.";
                                    } else {
                                        // Continue with inserting the merchandise item
                                        $sql_check_merchandise = "SELECT * FROM item_lead_time WHERE so_number ='$sonum' AND item_number ='$item_num'";
                                        $result_set_merchandise = mysqli_query($con, $sql_check_merchandise);
                                        if (mysqli_num_rows($result_set_merchandise) > 0) {
                                            echo "Ooooppssss this item is existing already.";
                                        } else {

                                            $stat = 'Pending';
                                           // $empty_stat = 'waiting';  
                                            $dateupdate =  date("Y-m-d H:i:s");
                                            $sql = "INSERT INTO item_lead_time(so_number,item_number,lead_time) VALUES ('$sonum','$item_num','$lt')";
                                            mysqli_query($con, $sql);

                                            $sql_get_categoryID = "SELECT categoryID FROM category_lvl WHERE category_name ='$category'"; //eto yun connection base nan table 
                                            $result_categoryID = mysqli_query($con, $sql_get_categoryID);
                                            $categoryID_row = mysqli_fetch_row($result_categoryID); // fetch para ma kuha ang result
                                            $categoryID = $categoryID_row[0]; // Get the categoryID from the first column of the result

                                            $merchandisingCategoryIds = array(); // An array to store unique Merchandising_Category_Id values
                                            $departmentIds = array(); // An array to store unique Department_Id values


                                            $sql_fetch_category_and_department_id = "SELECT DISTINCT Merchandising_Category_Id, Department_Id FROM merchandising_category_process WHERE Merchandising_Category_Id ='$categoryID'";
                                            $categoryAndDepartmentIdsResult = mysqli_query($con, $sql_fetch_category_and_department_id);

                                         while ($row = mysqli_fetch_assoc($categoryAndDepartmentIdsResult)) {
                                            $merchandisingCategoryId = $row['Merchandising_Category_Id'];
                                            $departmentId = $row['Department_Id'];
                                            //add nan $default_status na none
                                            //add new Status_by
                                            $sql1 = "INSERT INTO merchandising_task (so_number, item_number, Category_Id, Department_Id, Status, Status_By,boc_status, bom_status)
                                            VALUES ('$sonum', '$item_num', '$merchandisingCategoryId', '$departmentId', '$stat', '$user_by' ,'none', 'none')";
                                            mysqli_query($con, $sql1);
                                        }
                                        



                                        //move the UPDATE statement outside of the while loop at use the WHERE = 1 dept so only 1  change
                                        $sql_spefic_date = "UPDATE merchandising_task  SET Status_Start_Date = '$dateupdate', Status = '$stat'  WHERE Department_Id = 1 AND so_number = '$sonum' AND item_number = '$item_num' ";
                                        mysqli_query($con, $sql_spefic_date);




                                        ///
                                            //$status_by_person
                                            $sql_merchandising = "INSERT INTO item (item_number, lcf, panel_desc, so_number, qty, unit_price,is_approve,cust_approve,item_type, category_item) VALUES('$item_num','$lcf','$desc' , '$sonum', '$item_qty','$unit_price','yes','yes','m','$category')";
                                            //mysqli_query($con, $sql_merchandising);
                                             if ( mysqli_query($con, $sql_merchandising)) {
                                                echo 1;
                                            }
                                       /*     $sql_approved_merchandising = "INSERT INTO approved_item(so_number,item_number,isSet) VALUES('$sonum','$item_num','yes')";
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
                            //see if the item number is already existing
                            $sql_check = "SELECT * FROM item_lead_time WHERE so_number ='$sonum' AND item_number ='$item_num" . '' . "'";
                            $result_set = mysqli_query($con, $sql_check);
                            if (mysqli_num_rows($result_set) > 0) {
                                echo "Ooooppssss this item is existing already.";
                            } else {

                                $sql = "INSERT INTO item_lead_time(so_number,item_number,lead_time) VALUES ('$sonum','$item_num" . '' . "','$lt')";
                                mysqli_query($con, $sql);
                            
                               $sql_insertitem1 = "INSERT INTO item(item_number, lcf, panel_desc, so_number, qty, unit_price) VALUES ('$item_num" . '' . "', '$lcf', '$desc', '$sonum', '$item_qty', '$unit_price')";
                                if (mysqli_query($con, $sql_insertitem1)) {
                                    echo 1;
                                }
                            }
                            break;
                    }
                }
            }
        }
    }
