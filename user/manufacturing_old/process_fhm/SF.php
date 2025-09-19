<?php
session_start();
date_default_timezone_set('Asia/Manila');
include("../../../connection/connection.php");

if (isset($_SESSION['username']) && $_SESSION['department'] == "mfg" || $_SESSION['department'] == "spro" || $_SESSION['department'] == "gpro") {

    $user_id = $_SESSION['id']; // the id of the user
    $datetime = date('Y-m-d H:i:s');
    // Retrieve all input data
    $category_base_data = json_decode($_POST['cat_data'], true); // with categories
    $slice_data = json_decode($_POST['cat_none'], true); // data cut by categories and no categories
    $outer_data = json_decode($_POST['cat_out'], true); // higher than categories or no categories
    $name_data = json_decode($_POST['name_data'], true); // string ❌ not needed
    $desc_data = json_decode($_POST['desc_data'], true); // string ❌ not needed
    $type_data = json_decode($_POST['type_data'], true); // this string
    $so = json_decode($_POST['sonum'], true); // this string
    $itm = json_decode($_POST['itm'], true); // this string
    $encl_data = json_decode($_POST['encl_move'], true); // this string
    $gen_data = json_decode($_POST['gen_move'], true); // string
    $control_number = json_decode($_POST['control_num'], true); // string
    $partial = json_decode($_POST['partial_quantity'], true); // string
    $hed_id = json_decode($_POST['header_id'], true); // string

    // Function to process each input data and insert into the database
    function processItemData($itm, $so, $category_base_data, $slice_data, $outer_data, $user_id, $datetime, $control_number, $gen_data, $encl_data, $partial) {
        global $con;

        // DELETE statements before inserting new data
        $sql_del1 = "DELETE FROM item_part_body WHERE item_id = (SELECT item_id FROM item WHERE so_number = '$so' AND item_number = '$itm')";
        $con->query($sql_del1);

        $sql_del2 = "DELETE FROM item_part_header WHERE item_id = (SELECT item_id FROM item WHERE so_number = '$so' AND item_number = '$itm')";
        $con->query($sql_del2);


        // Insert or update logic for category_base_data
        foreach ($category_base_data as $category_base) {
            $cb_name = $category_base['category'];
            $sql_find = "SELECT item_id FROM item WHERE so_number = '$so' AND item_number = '$itm'";
            $res_find = $con->query(query: $sql_find);
            $itm_id = '';
            if ($res_find->num_rows > 0) {
                while ($row = $res_find->fetch_assoc()) {
                    $itm_id = $row['item_id'];
                }
            }

            // Check if category exists before inserting
            $sql_sel1 = "SELECT category FROM item_category WHERE category = '$cb_name'";
            $res_sel1 = $con->query($sql_sel1);
            if ($res_sel1->num_rows == 0) {
                $sql_ins1 = "INSERT INTO item_category (category) VALUES ('$cb_name')";
                $con->query($sql_ins1);
            }

            // Get the category id
            $sql_sel2 = "SELECT id FROM item_category WHERE category = '$cb_name'";
            $res_sel2 = $con->query($sql_sel2);
            $cat_id = '';
            if ($res_sel2->num_rows > 0) {
                while ($row = $res_sel2->fetch_assoc()) {
                    $cat_id = $row['id'];
                }
            }

            $itm_mat_id = $cat_id;
            $cb_data = $category_base['data'];
            foreach ($cb_data as $key => $value) {
                $col3 = $value[1];
                $col4 = $value[2];
                $col5 = $value[3];
                $col6 = $value[4];
                $col8 = $value[6]; // row number

                // Check if item_material already exists
                $sql_sel3 = "SELECT * FROM item_material WHERE description = '$col3' AND category_id = '$itm_mat_id'";
                $res_sel3 = $con->query($sql_sel3);
                if ($res_sel3->num_rows == 0) {
                    $sql_ins2 = "INSERT INTO item_material(description, category_id) VALUES ('$col3', '$itm_mat_id')";
                    $con->query($sql_ins2);
                }

                // Insert into item_part_body if not found
                $sql_sel4 = "SELECT * FROM item_part_body WHERE item_id = '$itm_id' AND category_id = '$itm_mat_id' AND description = '$col3'";
                $res_sel4 = $con->query($sql_sel4);
                if ($res_sel4->num_rows == 0) {
                    $sql_ins3 = "INSERT INTO item_part_body(item_id, category_id, description, qty, uom, remarks, row_number) VALUES ('$itm_id', '$itm_mat_id', '$col3', '$col4', '$col5', '$col6', '$col8')";
                    $con->query($sql_ins3);
                }

                // Insert into item_part_header if not found
                $sql_sel5 = "SELECT * FROM item_part_header WHERE item_id = '$itm_id' AND fpft_number = '$control_number'";
                $res_sel5 = $con->query($sql_sel5);
                if ($res_sel5->num_rows == 0) {
                    $sql_ins4 = "INSERT INTO item_part_header(prepared_by, date_prepared, fpft_number, item_id, remarks, enc_type, qty_completed) VALUES ('$user_id', '$datetime', '$control_number', '$itm_id', '$gen_data', '$encl_data', '$partial')";
                    $con->query($sql_ins4);
                }

                // Update the item table
                $sql_up1 = "UPDATE item SET is_fpft_created = 'yes' WHERE so_number = '$so' AND item_number = '$itm'";
                $con->query($sql_up1);
            }
        }

        // Function to process slice_data (no categories)
        foreach ($slice_data as $sd_data) {
            $sd_name = $sd_data['category']; // will result as none
            $sql_find = "SELECT item_id FROM item WHERE so_number = '$so' AND item_number = '$itm'";
            $res_find = $con->query($sql_find);
            $itm_id = '';
            if ($res_find->num_rows > 0) {
                while ($row = $res_find->fetch_assoc()) {
                    $itm_id = $row['item_id'];
                }
            }

            $sd = $sd_data['data'];
            foreach ($sd as $key => $value) {
                $col3 = $value[1];
                $col4 = $value[2];
                $col5 = $value[3];
                $col6 = $value[4];
                $col8 = $value[6]; // row number

                // Check if item_material exists before inserting
                $sql_sel6 = "SELECT * FROM item_material WHERE description = '$col3' AND category_id = '0'";
                $res_sel6 = $con->query($sql_sel6);
                if ($res_sel6->num_rows == 0) {
                    $sql_ins5 = "INSERT INTO item_material(description, category_id) VALUES ('$col3', '0')";
                    $con->query($sql_ins5);
                }

                // Check if item_part_body exists
                $sql_sel7 = "SELECT * FROM item_part_body WHERE item_id = '$itm_id' AND category_id = '0' AND description = '$col3'";
                $res_sel7 = $con->query($sql_sel7);
                if ($res_sel7->num_rows == 0) {
                    $sql_ins6 = "INSERT INTO item_part_body(item_id, category_id, description, qty, uom, remarks, row_number) VALUES ('$itm_id', '0', '$col3', '$col4', '$col5', '$col6', '$col8')";
                    $con->query($sql_ins6);
                }

                // Insert into item_part_header if not found
                $sql_sel8 = "SELECT * FROM item_part_header WHERE item_id = '$itm_id' AND fpft_number = '$control_number'";
                $res_sel8 = $con->query($sql_sel8);
                if ($res_sel8->num_rows == 0) {
                    $sql_ins7 = "INSERT INTO item_part_header(prepared_by, date_prepared, fpft_number, item_id, remarks, enc_type, qty_completed) VALUES ('$user_id', '$datetime', '$control_number', '$itm_id', '$gen_data', '$encl_data', '$partial')";
                    $con->query($sql_ins7);
                }

                // Update the item table
                $sql_up2 = "UPDATE item SET is_fpft_created = 'yes' WHERE so_number = '$so' AND item_number = '$itm'";
                $con->query($sql_up2);
            }
        }

        // Function to process outer_data (no category)
        foreach ($outer_data as $od_data) {
            $od_name = $od_data['category']; // will result as none
            $sql_find = "SELECT item_id FROM item WHERE so_number = '$so' AND item_number = '$itm'";
            $res_find = $con->query($sql_find);
            $itm_id = '';
            if ($res_find->num_rows > 0) {
                while ($row = $res_find->fetch_assoc()) {
                    $itm_id = $row['item_id'];
                }
            }

            $od = $od_data['data'];
            foreach ($od as $key => $value) {
                $col3 = $value[1];
                $col4 = $value[2];
                $col5 = $value[3];
                $col6 = $value[4];
                $col8 = $value[6]; // row number

                // Check if item_material exists before inserting
                $sql_sel9 = "SELECT * FROM item_material WHERE description = '$col3' AND category_id = '0'";
                $res_sel9 = $con->query($sql_sel9);
                if ($res_sel9->num_rows == 0) {
                    $sql_ins8 = "INSERT INTO item_material(description, category_id) VALUES ('$col3', '0')";
                    $con->query($sql_ins8);
                }

                // Check if item_part_body exists
                $sql_sel10 = "SELECT * FROM item_part_body WHERE item_id = '$itm_id' AND category_id = '0' AND description = '$col3'";
                $res_sel10 = $con->query($sql_sel10);
                if ($res_sel10->num_rows == 0) {
                    $sql_ins9 = "INSERT INTO item_part_body(item_id, category_id, description, qty, uom, remarks, row_number) VALUES ('$itm_id', '0', '$col3', '$col4', '$col5', '$col6', '$col8')";
                    $con->query($sql_ins9);
                }

                // Insert into item_part_header if not found
                $sql_sel11 = "SELECT * FROM item_part_header WHERE item_id = '$itm_id' AND fpft_number = '$control_number'";
                $res_sel11 = $con->query($sql_sel11);
                if ($res_sel11->num_rows == 0) {
                    $sql_ins10 = "INSERT INTO item_part_header(prepared_by, date_prepared, fpft_number, item_id, remarks, enc_type, qty_completed) VALUES ('$user_id', '$datetime', '$control_number', '$itm_id', '$gen_data', '$encl_data', '$partial')";
                    $con->query($sql_ins10);
                }

                // Update the item table
                $sql_up3 = "UPDATE item SET is_fpft_created = 'yes' WHERE so_number = '$so' AND item_number = '$itm'";
                $con->query($sql_up3);
            }
        }
    }

    // Call the function to process and insert data
    processItemData($itm, $so, $category_base_data, $slice_data, $outer_data, $user_id, $datetime, $control_number, $gen_data, $encl_data, $partial);

}
?>
