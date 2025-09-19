<?php
	function getDept($con,$id){
		$sql = "Select department from user WHERE user_id = '$id'";
		$qry = mysqli_query($con,$sql);
		$rs = mysqli_fetch_row($qry);
		return $rs[0];
	}
	function getUsername($con,$id){
		$sql = "Select username from user WHERE user_id = '$id'";
		$qry = mysqli_query($con,$sql);
		$rs = mysqli_fetch_row($qry);
		return $rs[0];
	}
	function checkIfIsset($con,$barcode){
		$sql = "Select isSet from parts WHERE barcode = '$barcode'";
		$qry = mysqli_query($con,$sql);
		$rs = mysqli_fetch_row($qry);
		return $rs[0];
	}
	function getMssage($con,$id){
		$sql = "Select notif_message from notification_message WHERE notif_id = '$id'";
		$qry = mysqli_query($con,$sql);
		$rs = mysqli_fetch_row($qry);
		return $rs[0];
	}
	function notif($con,$from,$to,$messageId,$barcode,$notifdate){
		$sql1 = "INSERT INTO notification (notifFrom,notifTo,messageId,barcode,notifdate) VALUES ('$from','$to','$messageId','$barcode','$notifdate')";
		$queryInsert = mysqli_query($con,$sql1);
	}
	function updateisSet($con,$type,$barcode){
		$sql2 = "UPDATE parts set isSet = '$type' WHERE barcode = '$barcode'";
		mysqli_query($con,$sql2);
	}
	function deleteReport($con,$barcode){
		$sql = "Delete from reject_report WHERE barcode = '$barcode'";
		$queryDel = mysqli_query($con,$sql);
	}
	function insertReject($con,$barcode,$remarks,$date,$user,$department,$reportedBy,$reportedDept){
		$sql = "INSERT INTO reject_history (barcode,remarks,reject_date,reject_by,department,reported_by,reported_dpt) VALUES ('$barcode','$remarks','$date','$user','$department','$reportedBy','$reportedDept')";
		mysqli_query($con,$sql);
	}