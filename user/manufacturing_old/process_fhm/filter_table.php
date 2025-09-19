<?php
session_start();
include '../../../connection/connection.php';

if (isset($_POST['so_number'])) {
    // Get the selected SO number from the POST request
    $so_number = mysqli_real_escape_string($con, $_POST['so_number']);

    // Query to fetch filtered data based on the selected SO number
    $query = "
        SELECT 
            so.so_number, 
            item.item_number, 
            iph.fpft_number AS control_number, 
            iph.qty_completed,
            item.qty AS overall_quantity,
            u.fullname AS prepared_by,
            iph.date_prepared,
            iph.id AS iph_id
        FROM 
            so_number AS so
        LEFT JOIN 
            item ON so.so_number = item.so_number
        LEFT JOIN 
            item_part_header AS iph ON item.item_id = iph.item_id
        LEFT JOIN 
            user AS u ON iph.prepared_by = u.user_id
        WHERE 
            so.so_number = '$so_number' 
            AND item.is_fpft_created = 'yes'
        ORDER BY 
            item.item_number ASC, iph.fpft_number ASC";

    $result = mysqli_query($con, $query);

    // Check if any records are found
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            // Fetch data for each record
            $item_number = $row['item_number'];
            $control_number = $row['control_number'];
            $overall_quantity = $row['overall_quantity'];
            $qty_completed = $row['qty_completed'];
            $prepared_by = $row['prepared_by'];
            $date_prepared = $row['date_prepared'];
            $iph_id = $row['iph_id'];

            // Display the row
            echo "<tr>";
            echo "<td style='text-align: center;'>
                    <input type='radio' id='partial-radio' class='check-item' name='selected-so' 
                    data-so='{$row['so_number']}' data-item='{$item_number}' data-control='{$control_number}' 
                    data-qty='{$overall_quantity}' data-completed='{$qty_completed}' 
                    onchange=\"populateInsert(); 
                              document.getElementById('tbl_save').disabled = true; 
                              document.getElementById('tbl_update').disabled = true; 
                              document.getElementById('encl').readOnly = true;
                              document.getElementById('so_number').disabled = true;
                              document.getElementById('item_number').disabled = true;\" />
                  </td>";
            echo "<td>{$row['so_number']}</td>";
            echo "<td>{$item_number}</td>";
            echo "<td>{$control_number}</td>";
            echo "<td style='color:green;'>{$overall_quantity}</td>";
            echo "<td style='color:orange;'>{$qty_completed}</td>";
            echo "<td>{$prepared_by}</td>";
            echo "<td>" . date('m/d/Y', strtotime($date_prepared)) . "</td>";
            echo "<td><a href='javascript:void(0)' onclick=\"viewPDF('{$control_number}');\">VIEW PDF</a></td>";
            echo "<td style='display:none;' id='partial_id'>{$iph_id}</td>";
            echo "</tr>";
        }
    } else {
        // Display a message if no records are found
        echo "<tr><td colspan='10' style='text-align: center;'>No records found for the selected SO number.</td></tr>";
    }
} else {
    echo "<tr><td colspan='10' style='text-align: center;'>Invalid request.</td></tr>";
}
?>
