    <?php
    // Establish database connection
    try {
        $servername = "localhost";
        $username = "root";
        $pw = "";
        $db = "fhe_mer";

        $con = mysqli_connect($servername, $username, $pw, $db);
        if (!$con) {
            die("Unable to connect! " . mysqli_connect_error());
        }
    } catch (Exception $e) {
        echo $e->getMessage();
    }

    // Check if the request is POST and contains necessary data
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // Check for all required parameters
        if (isset($_POST['so_number'], $_POST['item_number'], $_POST['iph_id'])) {
            $so_number = mysqli_real_escape_string($con, $_POST['so_number']);
            $item_number = mysqli_real_escape_string($con, $_POST['item_number']);
            $iph_id = mysqli_real_escape_string($con, $_POST['iph_id']); // Expecting iph_id, not id

            // SQL query
            $query = "
                SELECT 
                    iph.qty_completed, iph.remarks, iph.fpft_number, COUNT(iph.id)
                FROM 
                    item_part_header iph
                LEFT JOIN 
                    item i ON iph.item_id = i.item_id
                LEFT JOIN 
                    so_number so ON i.so_number = so.so_number
                WHERE 
                    so.so_number = '$so_number' 
                    AND i.item_number = '$item_number' 
                    AND iph.id = '$iph_id'
            ";

            $result = mysqli_query($con, $query);

            // Check if the query was successful
            if ($result && $row = mysqli_fetch_assoc($result)) {
                // Return the data as JSON
                echo json_encode([
                    'success' => true,
                    'qty_completed' => $row['qty_completed'],
                    'remarks' => $row['remarks'],
                    'fpft_number' => $row['fpft_number'],
                    'count' => $row['COUNT(iph.id)']
                ]);
            } else {
                echo json_encode(['success' => false, 'message' => 'No matching data found']);
            }
        } else {
            // Missing required parameters
            echo json_encode(['success' => false, 'message' => 'Missing required parameters']);
        }
    }
    ?>