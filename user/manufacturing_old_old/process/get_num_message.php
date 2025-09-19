<?php 
session_start();
include("../../../connection/connection.php");
	$uid=$_SESSION['id'];
    $sonum=$_POST['so_num'];
    $item_number=$_POST['item_number'];

											$sql="SELECT DISTINCT(department) FROM USER WHERE department IS NOT NULL";
											$result_set = mysqli_query($con,$sql);
											if(mysqli_num_rows($result_set)>0){
												while($row = mysqli_fetch_assoc($result_set)){
													if($row['department']=='accubend1' || $row['department']=='painting' || $row['department']=='conveyor' || $row['department']=='receiving' ||
													$row['department']=='metal' || $row['department']=='welding' || $row['department']=='accubend2'){
														$department="";
													}else{
														$department=$row['department'];
													}
		
											if($department!=''){ 
	                                        echo '<li data-target="'.$department.'" class="online"><a href="#"><img alt="" src="img/demo/av2.jpg" /> <span>'.strtoupper($department).'</span></a><span
	                                                class="msg-count badge badge-important scost">';
													$qry="SELECT COUNT(msg) AS num FROM messages WHERE department ='$department' AND so_number='$sonum' AND item_number='$item_number'";
													$result_qry = mysqli_query($con,$qry);
													if(mysqli_num_rows($result_qry)>0){
														while($res = mysqli_fetch_assoc($result_qry)){
															if($res['num']==0){
																echo '';
															}else{
																echo $res['num'];
															}
														}
													}
													echo'</span></li>';
												 } } }?>
