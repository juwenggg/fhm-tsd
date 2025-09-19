<?php
    $fileNames = explode('<br/>', $row['merged_boc_files']);
    foreach ($fileNames as $fileName) {
        list($itemNumber, $file) = explode(':', $fileName);
        echo "<tr><td><a class=\"btn btn-mini btn-info\" id=\"boc_file\" onclick=\"viewBoc('{$row['mer_boc_id']}', '{$file}')\">{$file}</a></td><td></td></tr>";
    }
?>
