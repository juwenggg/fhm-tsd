<?php
session_start();
require '../phpspreadsheet/autoload.php'; //vendor/autoload.php the library for getting the files data
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\IOFactory;

include("../../connection/connection.php");  
if (isset($_FILES['file_data'])) {
    $spreadsheet = IOFactory::load($_FILES['file_data']['tmp_name']);
    $sheet = $spreadsheet->getActiveSheet();

    // Get the range of cells with data
    $highestDataRow = $sheet->getHighestDataRow();
    $highestDataColumn = $sheet->getHighestDataColumn();
    $range = $sheet->rangeToArray('A16:' . $highestDataColumn . $highestDataRow);
    //declare the table_html para magpaghiwalay sina table at pang insert
   $table_html = "<div class='excel-container'>";
   $table_html.= "<table>";
    foreach ($range as $row) {
    $table_html.= "<tr>";
    foreach ($row as $cell) {
        $table_html.= "<td>". $cell. "</td>";
    }
    $table_html.= "</tr>";
    }
$table_html.= "</table>";
$table_html.= "</div>";

$item_number = $sheet->rangeToArray('G16:'. $highestDataColumn. '16');
$item_nums_excel = [];
foreach ($item_number as $item_num) {
    foreach ($item_num as $itm_num) {
        $item_nums_excel[] = $itm_num;
    }
}

//convert them to array to be use in the ajaxs
$response = array(
    'table_html' => $table_html,
    'item_nums_excel' => $item_nums_excel
);
echo json_encode($response);
exit; // Ensure no other output is sent





//item numbers
  /*$item_number = $sheet->rangeToArray('G16:' . $highestDataColumn . '16');
    foreach($item_number as $item_num){
            foreach($item_num as $itm_num){
                echo $itm_num;
        }
    }
    */


    // in your PHP script (boc_pls_preview.php)
/*$item_number = $sheet->rangeToArray('G16:' . $highestDataColumn . '16');
$item_nums = [];
foreach($item_number as $item_num){
    foreach($item_num as $itm_num){
        $item_nums[] = $itm_num;
    }
}
echo json_encode(['item_nums' => $item_nums]);
*/
/*
echo "Response: "; var_dump($response); 
echo json_encode($response);
*/
}//file data

?>