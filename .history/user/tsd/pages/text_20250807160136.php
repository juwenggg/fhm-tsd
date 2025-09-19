<?php

            if (!empty($partialItems)) {
                foreach ($partialItems as $partialItem) {
                    $soNumber = $_POST['so_number'];

                    $stmt = $pdo->prepare("
                        SELECT ib.id, ib.boc_item_qty, ib.comp_partial_qty, h.id as header_id, h.boc_item_no
                        FROM item_boc_body ib
                        JOIN item_boc_header h ON ib.header_id = h.id
                        WHERE h.so_number = :so_number
                        AND h.boc_item_no = :itemNo
                        AND h.boc_qty = :qty
                        AND ib.boc_type = :orig_type 
                        AND ib.boc_model = :orig_model 
                        AND ib.boc_ord_code = :orig_ord_code
                        AND ib.boc_description = :orig_description 
                        AND ib.boc_brand = :orig_brand
                        AND h.assigned_to = :userId
                    ");

                    $stmt->execute([
                        ':so_number' => $soNumber,
                        ':itemNo' => $partialItem['item_no'],
                        ':qty' => $partialItem['qty'],
                        ':orig_type' => $partialItem['orig_type'],
                        ':orig_model' => $partialItem['orig_model'],
                        ':orig_ord_code' => $partialItem['orig_ord_code'],
                        ':orig_description' => $partialItem['orig_description'],
                        ':orig_brand' => $partialItem['orig_brand'],
                        ':userId' => $userId
                    ]);

                    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
                    $groupItems = array_column($results, 'id');

                    if (!empty($groupItems)) {
                        $placeholders = implode(',', array_fill(0, count($groupItems), '?'));
                        $firstItem = current($results);
                        
                        if ($firstItem['comp_partial_qty'] != 0) {
                            $partialQty = $firstItem['comp_partial_qty'] + $partialItem['new_value'];

                            $updateStmt = $pdo->prepare("
                                UPDATE item_boc_body
                                SET comp_partial_qty = ?,
                                    batch = COALESCE(batch, 0) + 1,
                                    current_status = 4,
                                    general_remarks_draft_title = ?,
                                    date_time_drafted = DATE_FORMAT(NOW(), '%Y-%m-%d %H:%i:%s')
                                WHERE id IN ($placeholders)
                            ");

                            // FIXED: Use positional parameters consistently
                            $params = [$partialQty, $draftTitle];
                            $params = array_merge($params, $groupItems);
                            $updateStmt->execute($params);
                        } else {
                            $updateStmt = $pdo->prepare("
                                UPDATE item_boc_body
                                SET comp_partial_qty = ?,
                                    batch = COALESCE(batch, 0) + 1,
                                    current_status = 4,
                                    general_remarks_draft_title = ?,
                                    date_time_drafted = DATE_FORMAT(NOW(), '%Y-%m-%d %H:%i:%s')
                                WHERE id IN ($placeholders)
                            ");

                            // FIXED: Use positional parameters consistently
                            $params = [$partialItem['new_value'], $draftTitle];
                            $params = array_merge($params, $groupItems);
                            $updateStmt->execute($params);
                        }
                    }

                    // Save data to boc_batch_history after updating
                    if (!empty($groupItems)) {
                        $placeholders = implode(',', array_fill(0, count($groupItems), '?'));
                        
                        $stmt = $pdo->prepare("
                            SELECT 
                                b.id AS boc_body_id,
                                b.header_id AS boc_header_id,
                                b.batch,
                                h.prepared_by,
                                b.comp_partial_qty AS boc_qty
                            FROM item_boc_body b
                            JOIN item_boc_header h ON b.header_id = h.id
                            WHERE b.id IN ($placeholders)
                        ");
                        
                        $stmt->execute($groupItems);
                        $currentBatchData = $stmt->fetchAll(PDO::FETCH_ASSOC);
                        
                        // Insert the current data into batch history
                        foreach ($currentBatchData as $data) {
                            $insertStmt = $pdo->prepare("
                                INSERT INTO boc_batch_history (
                                    boc_body_id,
                                    boc_header_id,
                                    batch,
                                    boc_remarks,
                                    prepared_by,
                                    date_prepared,
                                    boc_qty,
                                    status,
                                    general_remarks,
                                    date_time_drafted
                                ) VALUES (
                                    ?, ?, ?, ?, ?, NOW(), ?, ?, ?, DATE_FORMAT(NOW(), '%Y-%m-%d %H:%i:%s')
                                )
                            ");

                            // FIXED: Use positional parameters consistently
                            $insertStmt->execute([
                                $data['boc_body_id'],
                                $data['boc_header_id'],
                                $data['batch'],
                                $partialItem['remarks'],
                                $data['prepared_by'],
                                $data['boc_qty'],
                                3, // current_status
                                $draftTitle, // general_remarks
                            ]);
                        }
                    }
                }
            }

?>