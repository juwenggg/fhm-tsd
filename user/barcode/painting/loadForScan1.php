<?php
  session_start();
  include("../../../connection/connection.php");

if(isset($_SESSION['username'])&&$_SESSION['department']=="painting"){
	include("include/cookie.php");
	include_once('../PHPExcel/Classes/PHPExcel.php');
	include_once('../PHPExcel/Classes/PHPExcel/IOFactory.php');


    $filename = "FOR RECEIVE BARCODE.xlsx";
    $objPHPExcel = new PHPExcel();

    
    $objPHPExcel->getProperties()
    ->setCreator("MIS")
    ->setLastModifiedBy("MIS")
    ->setTitle("FOR RECEIVE BARCODE")
    ->setSubject("Template excel")
    ->setKeywords("Template excel");
     $objPHPExcel->setActiveSheetIndex(0);
    

     $styleArray = array(
        'borders' => array(
          'allborders' => array(
            'style' => PHPExcel_Style_Border::BORDER_THIN
          )
        )
      );


    $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setAutoSize(false);
	$objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth("15");

    
    $sql5 = "SELECT p.* FROM painting p LEFT JOIN parts pt ON p.barcode = pt.barcode  WHERE p.start_date IS NULL AND pt.isSet = 'yes' ORDER BY p.start_date DESC";
    $result5 = mysqli_query($con,$sql5);
    $countItemParts = mysqli_num_rows($result5);
    if($countItemParts!=0){
        $i=0;
        while($row5 = mysqli_fetch_assoc($result5)){
            $barcode = $row5['barcode'];

            $sql = "Select metal_process, metal_scan,welding_process,welding_scan from barcode_destination WHERE barcode = '$barcode'";
            $qry = mysqli_query($con,$sql);
            $rs = mysqli_fetch_row($qry);


            $metal_process = $rs[0];
			$metal_scan = $rs[1];
			$welding_process = $rs[2];
			$welding_scan = $rs[3];


            //echo $metal_process." ".$metal_scan." ".$welding_process." ".$welding_scan." <br/>";
			if($metal_process=='yes'&&$welding_process=='yes'){
			    if($metal_scan=='yes'&&$welding_scan=='yes'){
                    $objPHPExcel->getActiveSheet()->setCellValue('A'.$i, $barcode);
                    $i++;
                }
			}else if($metal_process=='no'&&$welding_process=='yes'){
			    if($welding_scan=='yes'){
                    $objPHPExcel->getActiveSheet()->setCellValue('A'.$i, $barcode);
                    $i++;
				}
			}else if($metal_process=='yes'&&$welding_process=='no'){
				if($metal_scan=='yes'){
                    $objPHPExcel->getActiveSheet()->setCellValue('A'.$i, $barcode);
                    $i++;
				}
		    }else if($metal_process=='no'&&$welding_process=='no'){
                $objPHPExcel->getActiveSheet()->setCellValue('A'.$i, $barcode);
                $i++;
			}

        }


        $objPHPExcel->getActiveSheet()
        ->getStyle('A1:A'.$i)
        ->getProtection()->setLocked(
            PHPExcel_Style_Protection::PROTECTION_UNPROTECTED
        );
        $objPHPExcel->getActiveSheet()->getProtection()->setSelectLockedCells(false);
        $objPHPExcel->getActiveSheet()->getProtection()->setSelectUnlockedCells(false);
        $objPHPExcel->getActiveSheet()->getProtection()->setFormatCells(true);
        $objPHPExcel->getActiveSheet()->getProtection()->setFormatRows(true);
        $objPHPExcel->getActiveSheet()->getProtection()->setInsertColumns(true);
        $objPHPExcel->getActiveSheet()->getProtection()->setInsertRows(true);
        $objPHPExcel->getActiveSheet()->getProtection()->setInsertHyperlinks(true);
        $objPHPExcel->getActiveSheet()->getProtection()->setDeleteColumns(true);
        $objPHPExcel->getActiveSheet()->getProtection()->setDeleteRows(true);
        $objPHPExcel->getActiveSheet()->getProtection()->setSort(true);
        $objPHPExcel->getActiveSheet()->getProtection()->setAutofilter(true);
        $objPHPExcel->getActiveSheet()->getProtection()->setObjects(true);
        $objPHPExcel->getActiveSheet()->getProtection()->setScenarios(true);
        $objPHPExcel->getActiveSheet()->getProtection()->setSheet(true);
        $objPHPExcel->getActiveSheet()->getStyle('A1:A'.$i)->applyFromArray($styleArray);
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'); // header for .xlxs file
        header('Content-Disposition: attachment;filename='.$filename); // specify the download file name
        header('Cache-Control: max-age=0');

        // Creates a writer to output the $objPHPExcel's content
        $writer = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
        $writer->save('php://output');
        exit;
    } 
}
  


