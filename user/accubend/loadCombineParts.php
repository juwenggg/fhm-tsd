<?php
  session_start();
  include("../../connection/connection.php");
  if(isset($_SESSION['username'])&&$_SESSION['department']=="accubend1"){
	  include("include/cookie.php");
	  $control_number = $_GET['control_number'];
?>	  
    <h5>Select parts to combine </h5>
    <?php
        $sql = "SELECT w.barcode  FROM welding w 
                LEFT JOIN parts p ON w.barcode = p.barcode
                WHERE w.control_number = '$control_number' AND p.isCombine = 'no'";
        $qry = mysqli_query($con,$sql);
        $counter = mysqli_num_rows($qry);
        if($counter!=0){
            while($row = mysqli_fetch_assoc($qry)){
    ?>
                <input type="checkbox" id="barcode_parts" value="<?php echo $row['barcode'];  ?>">
                <a href="#"><?php echo $row['barcode'] ?></a></br> 
    <?php			
            }
        }else{
            echo 'No Data';
        }
    
    ?>
    </br>
    <h5>Select Main Parts</h5>
    <select id="main_barcode" name="main_barcode">
        <?php
            $sql1 = "Select barcode from parts WHERE control_number = '$control_number' and isCombine = 'no' and isMain = 'no'";
            $main_qry = mysqli_query($con,$sql1);
            $count_main = mysqli_num_rows($main_qry);
            if($count_main!=0){
                while($row = mysqli_fetch_assoc($main_qry)){
            ?>
                <option value="<?php echo $row['barcode']; ?>"><?php echo $row['barcode']; ?></option>
        <?php    		
                }
            }
        ?>
        
    </select>
    <button class="btn btn-primary" id="submit">COMBINED</button>
<?php

}
?>
<script>
	$(document).ready(function(){
		$('#submit').click(function(e){
			e.preventDefault();
			var ctrl = $('#ctrl').val();
			var so_number = $('#so_number').val();
			main_barcode = $('#main_barcode').val();
			var subparts = new Array();
			$('#barcode_parts:checked').each(function(){
				subparts.push($(this).val());
			})
			if(!$('#barcode_parts:checked').is(':checked')){
				alert('Please select parts to combine!')
			}else{
				var c = confirm('Your main part is :'+main_barcode+'\n'+' and sub parts are :'+subparts);
				if(c==true){
					$.ajax({
						type:'POST',
						url:'process/combine_parts.php',
						data:{'subparts[]':subparts,main_barcode:main_barcode,ctrl:ctrl,so_number:so_number},
						success:function(data){
							  alert('Successfully Combined!');
							  location.reload(true)
						}
					})
				}
			}
		})
	})
</script>

