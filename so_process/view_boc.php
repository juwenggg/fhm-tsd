<?php 
if(isset($_GET['filename'])){
  $pdf_file = $_GET['filename'];
  $loc = '../user/boc_pdf/';
	$file=$loc.$pdf_file;
	header('Content-type: application/pdf');
	header('Content-Disposition: inline; filename="the.pdf"');
	@readfile($file);
}
?>
