<?php
    session_start();
    include("../../../connection/connection.php");
        $sql = "
SELECT 
    COUNT(DISTINCT i.item_number, i.so_number) AS item_count,
    (SELECT COUNT(*) FROM merchandising_defectivelogs) AS total_logs,
    COUNT(DISTINCT i.item_number, i.so_number) + (SELECT COUNT(*) FROM merchandising_defectivelogs) AS total
FROM merchandising_task mt
LEFT JOIN item i ON mt.so_number = i.so_number AND mt.item_number = i.item_number
LEFT JOIN so_number s ON mt.so_number = s.so_number
LEFT JOIN (
    SELECT mp.so_number, mp.item_number, IFNULL(COUNT(mp.po_number), 0) AS total_po
    FROM mer_ppic mp
    GROUP BY mp.so_number, mp.item_number
) mp ON mt.so_number = mp.so_number AND mt.item_number = mp.item_number
WHERE i.item_type = 'm' AND Department_Id = 2 AND (
    (i.is_bocUpload = 'yes' AND mt.boc_status = 'none') OR
    (i.is_bomUpload = 'yes' AND mt.bom_status = 'none')
) AND i.status = 'pending' AND s.status = 'pending'
AND mp.total_po IS NULL;
";
        $result = mysqli_query($con,$sql);
        $row = mysqli_fetch_row($result);
        echo $row[2];//2 for total



        /* old data 

        SELECT 
COUNT(i.item_number AND i.so_number) AS item_count,
i.*,
s.*,
mt.*
FROM merchandising_task mt
LEFT JOIN item i ON mt.so_number = i.so_number AND mt.item_number = i.item_number
LEFT JOIN so_number s ON mt.so_number = s.so_number
 WHERE i.item_type = 'm' AND Department_Id = 2 AND (
            (i.is_bocUpload = 'yes' AND mt.boc_status = 'none') OR
            (i.is_bomUpload = 'yes' AND mt.bom_status = 'none')
        ) */