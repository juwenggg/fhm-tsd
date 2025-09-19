<?php
session_start();
date_default_timezone_set("Asia/Manila");
if(isset($_SESSION['username'])&&$_SESSION['department']=="cad"){
	include("../../../connection/connection.php");
	include("../include/function.php");
	function __autoload($class_name){
		include '../../class/class.'.$class_name.'.php';
			
	}
	$today = date("Y-m-d H:i:s");
	$process = cleanVariable($con,$_POST['process']);
	$user = cleanVariable($con,$_SESSION['id']);
	switch($process){
		case 1:
			if(isset($_POST['sonum'])){
				$sonum = cleanVariable($con,$_POST['sonum']);
				$sql = "SELECT * FROM so_number WHERE so_number = '$sonum'";
				$result = $con->query($sql);
				if($result->num_rows>0){
					while($row = $result->fetch_assoc()){
						$project =  $row['prject_name'];
						$cust_name =  $row['cust_name'];
						
						$data = array('project' => $project,'customer'=> $cust_name);
						echo json_encode($data);
					}
				}
			}
		break;
		case 2:
			if(isset($_POST['sonum'])){
				$sonum = cleanVariable($con,$_POST['sonum']);
				$item = CadItem::__cadAssingedItem($con,$user,$sonum);
				if($item->num_rows>0){
					while($row = $item->fetch_assoc()){
						$itemid = $row['item_id'];
						$itemnumber = $row['item_number'];
						//$data = array('itemid' => $itemid,'itemnumber'=> $itemnumber);
						//echo json_encode($data);
						echo '<tr>';
						echo '<td>'.'<input type="checkbox"  name="itemid" id="itemid" value='.$itemid.'>'.'</td>';
						echo '<td>'.'<button class="btn btn-primary">'.$itemnumber.'</button>'.'</td>';
						echo '<td>'.$row['qty'].'</td>';
						echo '<td>'.ucfirst($row['section']).'</td>';
						echo '<td>'.ucfirst($row['lcf']).'</td>';
						echo '<td>'.ucfirst($row['ium']).'</td>';
						echo '<td>'.ucfirst($row['panel_desc']).'</td>';
						echo '<td>'.ucfirst($row['prod_line']).'</td>';
						echo '<td>'.$row['edw'].'th Week'. '('.$row['delivery_date'].')'.'</td>';
						echo '</tr>';
					}
					
					
				}
				
					
				
			}
		break;
		case 3:
			if(isset($_POST['sonum'])&&isset($_POST['controlnum'])){
				$sonum = cleanVariable($con,$_POST['sonum']);
				$controlnum = cleanVariable($con,$_POST['controlnum']);
				$items = ControlNumber::__cadItemSelected($con,$user,$controlnum,$sonum);
				if($items->num_rows>0){
					while($row = $items->fetch_assoc()){
						$itemid = $row['item_id'];
						$itemnumber = $row['item_number'];
						//$data = array('itemid' => $itemid,'itemnumber'=> $itemnumber);
						//echo json_encode($data);
						echo '<tr id="sm'.$itemid.'">';
					?>
						<td>
							<?php if($row['control_number']==''){ ?>
									<input type="checkbox"  name="itemid" id="itemid" value="<?php echo $itemid  ?>" />
							<?php } ?>
						</td>
					<?php
						
						echo '<td>'.'<button class="btn btn-primary">'.$itemnumber.'</button>'.'</td>';
						echo '<td>'.$row['qty'].'</td>';
						echo '<td>'.ucfirst($row['section']).'</td>';
						echo '<td>'.ucfirst($row['lcf']).'</td>';
						echo '<td>'.ucfirst($row['ium']).'</td>';
						echo '<td>'.ucfirst($row['panel_desc']).'</td>';
						echo '<td>'.ucfirst($row['prod_line']).'</td>';
						echo '<td>'.$row['edw'].'th Week'. '('.$row['delivery_date'].')'.'</td>';
						?>
						<td>
						<?php if($row['control_number']!=''){ ?>
								<button class="btn btn-danger" onclick="deleteItem('<?php echo $itemid ?>','<?php echo $controlnum ?>','<?php echo $row['control_id'] ?>')"><i class="icon icon-trash"></i></button>
						<?php }
						echo '</td>';
						echo '</tr>';
						
					}
					
					
				}
				
				
			}
		break;
		case 4:
			if(isset($_POST['itemid'])&&isset($_POST['controlnum'])&&isset($_POST['controlid'])){
				
				$itemid = cleanVariable($con,$_POST['itemid']);
				$controlnum = cleanVariable($con,$_POST['controlnum']);
				$controlid = cleanVariable($con,$_POST['controlid']);
				
				
				if(ControlNumber::deleteItemInCtrl($con,$controlnum,$itemid)==1){
					
					$ctrl = new ControlNumber($con,$controlid);
					if($ctrl->totalitem()<=0){
						ControlNumber::__deleteControl($con,$controlid,$controlnum);
						echo 2;
					}else{
						echo 1;
					}
				}
				
			}
		break;
		case 5:
			$data = CadItem::__cadAssignedSo($con,$user,"no");
			echo $data->num_rows;
		break;
	}
}
?>