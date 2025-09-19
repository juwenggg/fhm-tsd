<?php 

function cleanVariable($con,$data){
	$data = str_replace("/","",$data);
	$data = str_replace('""',"",$data);
	$data = str_replace('&',"",$data);
	$data = str_replace('^',"",$data);
	$data = str_replace('<',"",$data);
	$data = str_replace('>',"",$data);
	$data = str_replace(',',"",$data);
	$data = str_replace('{',"",$data);
	$data = str_replace('}',"",$data);
	$data = str_replace('`',"",$data);
	$data = str_replace('*',"",$data);
	$data = str_replace('[',"",$data);
	$data = str_replace(']',"",$data);
	$data = str_replace('{',"",$data);
	$data = str_replace('}',"",$data);
	$data =  stripslashes($data);
	$data = strip_tags($data);
	$data = trim($data);
	$data = html_entity_decode($data);
	$data = mysqli_real_escape_string($con, $data);
	$data =  htmlspecialchars($data);
	return $data;
}
