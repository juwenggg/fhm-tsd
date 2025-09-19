<?php 
if(isset($_GET['filename'])){
  $pdf_file = $_GET['filename'];
  $loc = '../user/upload_mfg_approved_dwg/';
	$file=$loc.$pdf_file;
	header('Content-type: application/pdf');
	header('Content-Disposition: inline; filename="the.pdf"');
	@readfile($file);
}
?>
