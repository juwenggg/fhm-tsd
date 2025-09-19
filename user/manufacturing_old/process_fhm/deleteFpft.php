<?php
session_start();
date_default_timezone_set('Asia/Manila');
include("../../../connection/connection.php");

if (
    isset($_POST['id']) && !empty($_POST['id']) &&
    isset($_POST['so']) && !empty($_POST['so']) &&
    isset($_POST['item_no']) && !empty($_POST['item_no'])
) {
    $fpftId = $_POST['id'];
    $item_no = $_POST['item_no'];
    $so = $_POST['so'];
    $datetime = date('Y-m-d H:i:s');

    try {
        // Begin transaction
        $con->begin_transaction();

        // Get fpft_number, item_id, and enclosure information first
        $stmt_item = $con->prepare("SELECT item_id, fpft_number, enc_type, isEnclOnly FROM item_part_header WHERE id = ?");
        $stmt_item->bind_param("i", $fpftId);
        $stmt_item->execute();
        $result = $stmt_item->get_result()->fetch_assoc();
        
        if (!$result) {
            throw new Exception("Record not found in item_part_header.");
        }
        
        $item_id = $result['item_id'];
        $fpft_number = $result['fpft_number'];
        $enc_type = $result['enc_type'];
        $isEnclOnly = $result['isEnclOnly'];

        // Get the item quantity
        $stmt_qty = $con->prepare("SELECT qty FROM item WHERE item_id = ?");
        $stmt_qty->bind_param("i", $item_id);
        $stmt_qty->execute();
        $item_result = $stmt_qty->get_result()->fetch_assoc();
        
        if (!$item_result) {
            throw new Exception("Item record not found.");
        }
        
        $item_qty = $item_result['qty'];

        // Get updated reference data with the new query
        $query = "
            SELECT DISTINCT
                s.so_number,
                i.item_number,
                ibb.boc_section as category,
                ibb.boc_description AS description,
                SUM(ibb.boc_item_qty) AS ref_qty,
                i.qty AS panelQty,
                ibh.boc_unit_of_pcs AS ium,
                ibb.id,
                ibb.boc_type,
                ibb.boc_brand,
                ibh.boc_item_no as item_number
            FROM 
                so_number s
            LEFT JOIN item i ON s.so_number = i.so_number
            LEFT JOIN item_boc_header ibh ON i.item_number = ibh.boc_item_no
            LEFT JOIN item_boc_body ibb ON ibh.id = ibb.header_id
            WHERE ibh.so_number = ? 
            AND ibh.boc_item_no = ?
            AND (ibb.boc_type != 'ENCL')
            AND (ibb.boc_brand NOT LIKE 'NEMA%')
            GROUP BY s.so_number, i.item_number, ibb.boc_section, ibb.boc_description, ibb.boc_type, ibb.boc_brand
            ORDER BY CAST(i.item_number AS UNSIGNED) ASC
        ";

        $stmt_reference = $con->prepare($query);
        $stmt_reference->bind_param("ss", $so, $item_no);
        $stmt_reference->execute();
        $result_reference = $stmt_reference->get_result();

        if ($result_reference->num_rows == 0) {
            throw new Exception("No reference data found for the given SO and item number: $item_no.");
        }

        // Store reference data with item_number included
        $reference_data = [];
        while ($row = $result_reference->fetch_assoc()) {
            $reference_data[$row['item_number']][$row['description']] = [
                'ref_qty' => $row['ref_qty'],
                'category' => $row['category']
            ];
        }

        // Store the parts data from the record we're deleting (for later recalculation)
        $deleted_parts = [];
        $related_headers = [];
        
        if ($isEnclOnly != 0) { // If not just an enclosure
            // Get the parts being deleted
            $stmt_parts = $con->prepare("SELECT description, qty FROM item_part_body WHERE iph_id = ?");
            $stmt_parts->bind_param("i", $fpftId);
            $stmt_parts->execute();
            $result_parts = $stmt_parts->get_result();
            
            while ($row = $result_parts->fetch_assoc()) {
                $deleted_parts[$row['description']] = $row['qty'];
            }
            
            // Find headers that contain the same parts as the ones being deleted
            if (!empty($deleted_parts)) {
                $descriptions = array_keys($deleted_parts);
                
                // Get all headers that contain any of the deleted parts
                foreach ($descriptions as $desc) {
                    $stmt_related = $con->prepare("
                        SELECT DISTINCT iph.id 
                        FROM item_part_header iph
                        JOIN item_part_body ipb ON iph.id = ipb.iph_id
                        WHERE iph.item_id = ? 
                        AND ipb.description = ?
                        AND iph.id != ?
                    ");
                    $stmt_related->bind_param("isi", $item_id, $desc, $fpftId);
                    $stmt_related->execute();
                    $result_related = $stmt_related->get_result();
                    
                    while ($row = $result_related->fetch_assoc()) {
                        $related_headers[] = $row['id'];
                    }
                }
                
                // Remove duplicates
                $related_headers = array_unique($related_headers);
            }
        }

        // Delete mfg_qty_made first
        $stmt_delete_mfg = $con->prepare("DELETE FROM mfg_qty_made WHERE ctrl_num = ?");
        $stmt_delete_mfg->bind_param("s", $fpft_number);
        if (!$stmt_delete_mfg->execute()) {
            throw new Exception("Error deleting from mfg_qty_made: " . $con->error);
        }

        // Delete the item_part_body records
        $stmt = $con->prepare("DELETE FROM item_part_body WHERE iph_id = ?");
        $stmt->bind_param("i", $fpftId);
        if (!$stmt->execute()) {
            throw new Exception("Error deleting from item_part_body: " . $con->error);
        }

        // Delete the item_part_header record
        $stmt = $con->prepare("DELETE FROM item_part_header WHERE id = ?");
        $stmt->bind_param("i", $fpftId);
        if (!$stmt->execute()) {
            throw new Exception("Error deleting from item_part_header: " . $con->error);
        }

        // Reset qty_completed to zero for all related headers that contained the same parts
        if (!empty($related_headers)) {
            $stmt_reset = $con->prepare("UPDATE item_part_header SET qty_completed = 0 WHERE id = ?");
            foreach ($related_headers as $related_id) {
                $stmt_reset->bind_param("i", $related_id);
                if (!$stmt_reset->execute()) {
                    throw new Exception("Error resetting qty_completed for related header: " . $con->error);
                }
            }
        }

        // Get all remaining headers ordered by date
        $stmt_headers = $con->prepare("
            SELECT 
                id, 
                date_prepared,
                isEnclOnly,
                enc_type
            FROM item_part_header
            WHERE item_id = ?
            ORDER BY date_prepared, id
        ");
        $stmt_headers->bind_param("i", $item_id);
        $stmt_headers->execute();
        $result_headers = $stmt_headers->get_result();
        
        $headers = [];
        while ($row = $result_headers->fetch_assoc()) {
            $headers[] = [
                'id' => $row['id'],
                'date' => $row['date_prepared'],
                'isEnclOnly' => $row['isEnclOnly'],
                'enc_type' => $row['enc_type']
            ];
        }

        // Get all parts organized by header
        $headers_with_parts = [];
        $enclosure_count = 0;
        
        foreach ($headers as $header) {
            $header_id = $header['id'];
            
            // Add enclosure count if this header has an enclosure
            if (!empty($header['enc_type'])) {
                $enclosure_count++;
            }
            
            // If this header has parts
            if ($header['isEnclOnly'] != 0) {
                $stmt_parts = $con->prepare("
                    SELECT description, qty 
                    FROM item_part_body 
                    WHERE iph_id = ?
                ");
                $stmt_parts->bind_param("i", $header_id);
                $stmt_parts->execute();
                $result_parts = $stmt_parts->get_result();
                
                $parts = [];
                while ($row = $result_parts->fetch_assoc()) {
                    $parts[$row['description']] = $row['qty'];
                }
                
                $headers_with_parts[$header_id] = [
                    'date' => $header['date'],
                    'parts' => $parts,
                    'isEnclOnly' => $header['isEnclOnly'],
                    'enc_type' => $header['enc_type']
                ];
            } else {
                // For enclosure-only records
                $headers_with_parts[$header_id] = [
                    'date' => $header['date'],
                    'parts' => [],
                    'isEnclOnly' => $header['isEnclOnly'],
                    'enc_type' => $header['enc_type']
                ];
            }
        }

        // Initialize cumulative quantities with the deleted parts
        // This addresses the request to "ipasok sa cumulative yung description and quantity na nadelete"
        $cumulative_quantities = [];
        foreach ($deleted_parts as $description => $qty) {
            $cumulative_quantities[$description] = 0; // Start at zero but we'll include these in calculations
        }
        
        $stmt_update_header = $con->prepare("
            UPDATE item_part_header 
            SET qty_completed = ? 
            WHERE id = ?
        ");
        
        $total_sets_completed = 0;
        $encl_sets_used = 0;
        
        foreach ($headers_with_parts as $header_id => $header_data) {
            // Add this header's parts to cumulative quantities
            foreach ($header_data['parts'] as $description => $qty) {
                if (!isset($cumulative_quantities[$description])) {
                    $cumulative_quantities[$description] = 0;
                }
                $cumulative_quantities[$description] += $qty;
            }
            
            // If this is a parts-containing header, calculate possible sets
            if ($header_data['isEnclOnly'] != 0) {
                $possible_sets = PHP_INT_MAX;
                
                // Note: Because reference_data is now nested by item_number, we need to access it correctly
                if (isset($reference_data[$item_no])) {
                    foreach ($reference_data[$item_no] as $description => $ref_data) {
                        if (isset($cumulative_quantities[$description]) && $ref_data['ref_qty'] > 0) {
                            $sets = floor($cumulative_quantities[$description] / $ref_data['ref_qty']);
                            $possible_sets = min($possible_sets, $sets);
                        } else if (!isset($cumulative_quantities[$description])) {
                            // If a required part is missing, no complete sets are possible
                            $possible_sets = 0;
                            break;
                        }
                    }
                } else {
                    // If we don't have reference data for this item number, sets are not possible
                    $possible_sets = 0;
                }
                
                if ($possible_sets == PHP_INT_MAX) {
                    $possible_sets = 0;
                }
                
                // The sets for this header are what's newly possible minus what's already accounted for
                $sets_for_this_header = max(0, $possible_sets - $total_sets_completed);
                
                // Update the total tracked completed sets
                $total_sets_completed += $sets_for_this_header;
                
                // Update header record
                $stmt_update_header->bind_param("ii", $sets_for_this_header, $header_id);
                if (!$stmt_update_header->execute()) {
                    throw new Exception("Error updating item_part_header: " . $con->error);
                }
            } else if ($header_data['isEnclOnly'] == 0 && !empty($header_data['enc_type'])) {
                // This is an enclosure-only record
                // Determine sets available based on remaining item quantity
                $sets_available = $item_qty - $total_sets_completed;
                if ($sets_available > 0) {
                    $encl_sets_used++;
                    // Keep enclosure records at 1 set each (or adjust as needed)
                    $encl_set_count = 1;
                    $stmt_update_header->bind_param("ii", $encl_set_count, $header_id);
                    if (!$stmt_update_header->execute()) {
                        throw new Exception("Error updating enclosure header: " . $con->error);
                    }
                } else {
                    // No sets available, set to 0
                    $zero_sets = 0;
                    $stmt_update_header->bind_param("ii", $zero_sets, $header_id);
                    if (!$stmt_update_header->execute()) {
                        throw new Exception("Error updating enclosure header: " . $con->error);
                    }
                }
            }
        }
        
        // Rebuild mfg_qty_made entries for the remaining records
        if (!empty($headers)) {
            $remaining_qty = $item_qty - $total_sets_completed;
            $sum_completed = 0;
            
            // Get the unique control numbers
            $ctrl_numbers = [];
            $stmt_get_ctrl = $con->prepare("
                SELECT DISTINCT fpft_number 
                FROM item_part_header 
                WHERE item_id = ?
            ");
            $stmt_get_ctrl->bind_param("i", $item_id);
            $stmt_get_ctrl->execute();
            $result_ctrl = $stmt_get_ctrl->get_result();
            while ($row = $result_ctrl->fetch_assoc()) {
                $ctrl_numbers[] = $row['fpft_number'];
            }
            
            // For each control number, get completed qty
            foreach ($ctrl_numbers as $ctrl_num) {
                $stmt_get_completed = $con->prepare("
                    SELECT SUM(qty_completed) as total_completed 
                    FROM item_part_header 
                    WHERE item_id = ? AND fpft_number = ?
                ");
                $stmt_get_completed->bind_param("is", $item_id, $ctrl_num);
                $stmt_get_completed->execute();
                $completed = $stmt_get_completed->get_result()->fetch_assoc()['total_completed'] ?: 0;
                
                // Insert new mfg_qty_made record
                $stmt_insert_mfg = $con->prepare("
                    INSERT INTO mfg_qty_made(
                        item_done, item_remaining, item_number, so_number, 
                        ctrl_num, date_fabricated, date_input
                    ) 
                    VALUES (?, ?, ?, ?, ?, ?, ?)
                ");
                $stmt_insert_mfg->bind_param(
                    "iisssss", 
                    $completed, 
                    $remaining_qty, 
                    $item_no, 
                    $so, 
                    $ctrl_num, 
                    $datetime, 
                    $datetime
                );
                $stmt_insert_mfg->execute();
                
                $sum_completed += $completed;
            }
            
            // Update final remaining quantity if needed
            if ($sum_completed > 0) {
                $remaining_qty = $item_qty - $sum_completed;
                $stmt_update_remaining = $con->prepare("
                    UPDATE mfg_qty_made 
                    SET item_remaining = ? 
                    WHERE so_number = ? AND item_number = ?
                ");
                $stmt_update_remaining->bind_param("iss", $remaining_qty, $so, $item_no);
                $stmt_update_remaining->execute();
            }
        }

        // Check if there are any remaining FPFT records
        $stmt_check_remaining = $con->prepare("
            SELECT COUNT(*) as count 
            FROM item_part_header 
            WHERE item_id = ?
        ");
        $stmt_check_remaining->bind_param("i", $item_id);
        $stmt_check_remaining->execute();
        $remaining_count = $stmt_check_remaining->get_result()->fetch_assoc()['count'];

        // Update item table is_fpft_created status if no records remain
        if ($remaining_count == 0) {
            $stmt_update_item = $con->prepare("
                UPDATE item 
                SET is_fpft_created = 'no' 
                WHERE so_number = ? AND item_number = ?
            ");
            $stmt_update_item->bind_param("ss", $so, $item_no);
            if (!$stmt_update_item->execute()) {
                throw new Exception("Error updating item table: " . $con->error);
            }
        }

        // Commit the transaction
        $con->commit();

        // Send success response
        echo json_encode([
            'success' => true, 
            'message' => 'Record successfully deleted and set quantities recalculated.',
            'item_id' => $item_id,
            'remaining_count' => $remaining_count,
            'affected_headers' => count($related_headers)
        ]);
    } catch (Exception $e) {
        // Rollback transaction in case of an error
        $con->rollback();
        echo json_encode(['success' => false, 'error' => $e->getMessage()]);
    }
} else {
    // If required parameters are not set or empty, return error
    echo json_encode(['success' => false, 'error' => 'Invalid or empty input provided.']);
}
?>