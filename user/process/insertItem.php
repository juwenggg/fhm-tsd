<?php
/* session_start();
include("../../connection/connection.php");
date_default_timezone_set('Asia/Manila');

if (isset($_SESSION['username']) && $_SESSION['department'] == "admin") {
    if (isset($_POST['data'])) {
        $data = json_decode($_POST['data'], true);

        foreach ($data as $record) {
            // Clean and sanitize data
            $sonum = cleanVariable1($con, $record['sonum']);
            $item_num = cleanVariable1($con, $record['item_num']);
            $lcf = cleanVariable1($con, $record['lcf']);
            $desc = cleanVariable1($con, $record['desc']);
            $item_qty = cleanVariable1($con, $record['item_qty']);
            $unit_price = cleanVariable1($con, $record['unit_price']);
            $lt = cleanVariable1($con, $record['lt']);
            $today = date('Y-m-d H:i:s');

            // Check if the item already exists
            if (checkSoItem($con, $sonum, $item_num) == 0) {
                $sql = "INSERT INTO item_lead_time(so_number,item_number,lead_time) VALUES ('$sonum','$item_num','$lt')";
                mysqli_query($con, $sql);

                $sql_insertitem = "INSERT INTO item(item_number, lcf, panel_desc, so_number, qty, unit_price,item_dateinput) VALUES ('$item_num','$lcf', '$desc', '$sonum', '$item_qty', '$unit_price','$today')";
                if (mysqli_query($con, $sql_insertitem)) {
                    // Insertion successful
                }
            }
        }

        echo "Data inserted successfully";
    } else {
        echo "No data received";
    }
}

function cleanVariable1($con, $data) {
    $data = str_replace("/", "", $data);
    $data = str_replace('""', "", $data);
    $data = str_replace('&', "", $data);
    $data = str_replace('^', "", $data);
    $data = str_replace('<', "", $data);
    $data = str_replace('>', "", $data);
    $data = str_replace(',', "", $data);
    $data = str_replace('{', "", $data);
    $data = str_replace('}', "", $data);
    $data = str_replace('`', "", $data);
    $data = str_replace('*', "", $data);
    $data = str_replace('[', "", $data);
    $data = str_replace(']', "", $data);
    $data = str_replace('{', "", $data);
    $data = str_replace('}', "", $data);
    $data = str_replace("'", '', $data);
    $data = str_replace(".", '-', $data);
    $data = stripslashes($data);
    $data = strip_tags($data);
    $data = trim($data);
    $data = html_entity_decode($data);
    $data = mysqli_real_escape_string($con, $data);
    $data = htmlspecialchars($data);
    return $data;
}

function checkSoItem($con, $so_number, $item_number) {
    $sql = "SELECT * FROM item WHERE item_number = '$item_number' AND so_number = '$so_number'";
    $query = mysqli_query($con, $sql);
    $count = mysqli_num_rows($query);
    return $count;
} */
?>
<?php
session_start();
include("../../connection/connection.php");
date_default_timezone_set('Asia/Manila');

if (isset($_SESSION['username']) && $_SESSION['department'] == "admin") {
    if (isset($_POST['data'])) {
        $data = json_decode($_POST['data'], true);

        $successCount = 0; // Initialize a counter for successful insertions

        foreach ($data as $record) {
            // Clean and sanitize data
            $sonum = cleanVariable1($con, $record['sonum']);
            $item_num = cleanVariable1($con, $record['item_num']);
            $lcf = cleanVariable1($con, $record['lcf']);
            $description =$con, $record['desc'];
            $item_qty = cleanVariable1($con, $record['item_qty']);
            $unit_price = cleanVariable1($con, $record['unit_price']);
            $lt = cleanVariable1($con, $record['lt']);
            $today = date('Y-m-d H:i:s');
          // $desc = str_replace('"\n"', ' ', $description);
            //$desc = str_replace(PHP_EOL, ' ', $description);\
       //     $desc = str_replace("\n", ' ', $description);
          //   $desc=str_replace("\r\n","", $description);
            //$desc = trim(preg_replace('/\s\s+/', ' ', $description));
            // Check if the item already exists
            if (checkSoItem($con, $sonum, $item_num) == 0) {
                $stmt = mysqli_prepare($con, "INSERT INTO item_lead_time(so_number, item_number, lead_time) VALUES (?, ?, ?)");
                mysqli_stmt_bind_param($stmt, 'sss', $sonum, $item_num, $lt);
                mysqli_stmt_execute($stmt);

                $stmt_insertitem = mysqli_prepare($con, "INSERT INTO item(item_number, lcf, panel_desc, so_number, qty, unit_price, item_dateinput) VALUES (?, ?, ?, ?, ?, ?, ?)");
                mysqli_stmt_bind_param($stmt_insertitem, 'sssssss', $item_num, $lcf, "$desc", $sonum, $item_qty, $unit_price, $today);
                if (mysqli_stmt_execute($stmt_insertitem)) {
                    // Insertion successful
                    $successCount++;
                }
            }
        }

        // Check if any records were successfully inserted
        if ($successCount > 0) {
            echo "Successfully inserted $successCount records.";
        } else {
            echo "No new data inserted.";
        }
    } else {
        echo "No data received";
    }
}

function cleanVariable1($con, $data) {
    // You can remove the extensive string replacements here.
    // Instead, rely on prepared statements for secure SQL queries.
    $data = trim($data);
    $data = htmlspecialchars($data);
    return $data;
}

function checkSoItem($con, $so_number, $item_number) {
    $sql = "SELECT * FROM item WHERE item_number = '$item_number' AND so_number = '$so_number'";
    $query = mysqli_query($con, $sql);
    $count = mysqli_num_rows($query);
    return $count;
}
?>
