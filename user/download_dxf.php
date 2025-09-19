<?php 
if(isset($_GET['filename'])){
  $pdf_file = $_GET['filename'];
  $loc = 'dxf_file/';
	$file=$loc.$pdf_file;
	header('Content-Disposition: attachment; filename='.$file.'');
	header('content-type:application/octent-strem');
	header('content-length='.filesize($file));
	@readfile($file);
}
?>
