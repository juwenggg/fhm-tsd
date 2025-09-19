<?php
  session_start();
  include("../../../connection/connection.php");

  if(isset($_SESSION['username'])&&$_SESSION['department']=="receiving"){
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

    $sql5 = "SELECT * FROM receiving WHERE receive_date IS NULL";
    $result5 = mysqli_query($con,$sql5);
    $countItemParts = mysqli_num_rows($result5);
    if($countItemParts!=0){

        $i=0;
        while($row5 = mysqli_fetch_assoc($result5)){
            $barcode = $row5['barcode'];

            $sql = "Select * from barcode_destination WHERE barcode = '$barcode'";
            $qry = mysqli_query($con,$sql);
            $rs = mysqli_fetch_row($qry);
            $metal_process = $rs[2];
            $metal_scan = $rs[3];
            $welding_process = $rs[4];
            $welding_scan = $rs[5];
            $painting_process = $rs[6];
            $painting_scan	= $rs[7];
            $conveyor_process = $rs[8];
            $conveyor_scan = $rs[9];

            if($metal_process=='yes'&&$welding_process=='yes'&&$painting_process=='yes'&&$conveyor_process=='yes'){
                if($metal_scan=='yes'&&$welding_scan=='yes'&&$painting_scan=='yes'&&$conveyor_scan=='yes'){
                    //scan
                    $objPHPExcel->getActiveSheet()->setCellValue('A'.$i, $barcode);
                    $i++;
                }
            }else if($metal_process=='no'&&$welding_process=='yes'&&$painting_process=='yes'&&$conveyor_process=='yes'){
                if($metal_scan=='no'&&$welding_scan=='yes'&&$painting_scan=='yes'&&$conveyor_scan=='yes'){
                    //scan
                    $objPHPExcel->getActiveSheet()->setCellValue('A'.$i, $barcode);
                    $i++;
                }
            }else if($metal_process=='no'&&$welding_process=='no'&&$painting_process=='yes'&&$conveyor_process=='yes'){
                if($metal_scan=='no'&&$welding_scan=='no'&&$painting_scan=='yes'&&$conveyor_scan=='yes'){
                    //scan 
                    $objPHPExcel->getActiveSheet()->setCellValue('A'.$i, $barcode);
                    $i++;
                }
            }else if($metal_process=='no'&&$welding_process=='no'&&$painting_process=='yes'&&$conveyor_process=='no'){
                if($metal_scan=='no'&&$welding_scan=='no'&&$painting_scan=='yes'&&$conveyor_scan=='no'){
                    //scan 
                    $objPHPExcel->getActiveSheet()->setCellValue('A'.$i, $barcode);
                    $i++;
                }
            }else if($metal_process=='no'&&$welding_process=='yes'&&$painting_process=='yes'&&$conveyor_process=='no'){
                if($metal_scan=='no'&&$welding_scan=='yes'&&$painting_scan=='yes'&&$conveyor_scan=='no'){
                    //scan 
                    $objPHPExcel->getActiveSheet()->setCellValue('A'.$i, $barcode);
                    $i++;
                }
            }else if($metal_process=='yes'&&$welding_process=='yes'&&$painting_process=='yes'&&$conveyor_process=='no'){
                if($metal_scan=='yes'&&$welding_scan=='yes'&&$painting_scan=='yes'&&$conveyor_scan=='no'){
                    //scan 
                    $objPHPExcel->getActiveSheet()->setCellValue('A'.$i, $barcode);
                    $i++;
                }
            }else if($metal_process=='yes'&&$welding_process=='yes'&&$painting_process=='no'&&$conveyor_process=='no'){
                if($metal_scan=='yes'&&$welding_scan=='yes'&&$painting_scan=='no'&&$conveyor_scan=='no'){
                    //scan 
                    $objPHPExcel->getActiveSheet()->setCellValue('A'.$i, $barcode);
                    $i++;
                }
            }else if($metal_process=='yes'&&$welding_process=='no'&&$painting_process=='no'&&$conveyor_process=='no'){
                if($metal_scan=='yes'&&$welding_scan=='no'&&$painting_scan=='no'&&$conveyor_scan=='no'){
                    //scan 
                    $objPHPExcel->getActiveSheet()->setCellValue('A'.$i, $barcode);
                    $i++;
                }
            }else if($metal_process=='yes'&&$welding_process=='no'&&$painting_process=='yes'&&$conveyor_process=='yes'){
                if($metal_scan=='yes'&&$welding_scan=='no'&&$painting_scan=='yes'&&$conveyor_scan=='yes'){
                    //scan 
                    $objPHPExcel->getActiveSheet()->setCellValue('A'.$i, $barcode);
                    $i++;
                }
            }else if($metal_process=='no'&&$welding_process=='yes'&&$painting_process=='no'&&$conveyor_process=='no'){
                if($metal_scan=='no'&&$welding_scan=='yes'&&$painting_scan=='no'&&$conveyor_scan=='no'){
                    //scan 
                    $objPHPExcel->getActiveSheet()->setCellValue('A'.$i, $barcode);
                    $i++;
                }
            }else if($metal_process=='no'&&$welding_process=='no'&&$painting_process=='yes'&&$conveyor_process=='no'){
                if($metal_scan=='no'&&$welding_scan=='no'&&$painting_scan=='yes'&&$conveyor_scan=='no'){
                    //scan 
                    $objPHPExcel->getActiveSheet()->setCellValue('A'.$i, $barcode);
                    $i++;
                }
            }else if($metal_process=='yes'&&$welding_process=='no'&&$painting_process=='yes'&&$conveyor_process=='no'){
                if($metal_scan=='yes'&&$welding_scan=='no'&&$painting_scan=='yes'&&$conveyor_scan=='no'){
                    //scan 
                    $objPHPExcel->getActiveSheet()->setCellValue('A'.$i, $barcode);
                    $i++;
                }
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
?>
