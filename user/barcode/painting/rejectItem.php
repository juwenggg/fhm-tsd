<?php
  session_start();
  include("../../../connection/connection.php");
  if(isset($_SESSION['username'])&&$_SESSION['department']=="painting"){
	  include("include/cookie.php");

?>
<!DOCTYPE html>
<html lang="en">
<head>
<title>Fujihaya</title>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<link rel="stylesheet" href="css/bootstrap.min.css" />
<link rel="stylesheet" href="css/bootstrap-responsive.min.css" />
<link rel="stylesheet" href="css/uniform.css" />
<link rel="stylesheet" href="css/select2.css" />
<link rel="stylesheet" href="css/matrix-style.css" />
<link rel="stylesheet" href="css/matrix-media.css" />
<link href="font-awesome/css/font-awesome.css" rel="stylesheet" />
<style>.table tbody tr:hover td, .table tbody tr:hover th {
    background-color: #eeeeea;
}</style>
</head>
<body>

<!--Header-part-->
<div id="header">
	<h1></h1>
</div>
<!--close-Header-part--> 


<!--top-Header-menu-->

<?php
	include("include/header.php");

?>
<!--close-top-Header-menu-->

<!--sidebar-menu-->
<?php
	include("include/sidebar.php");

?>
<!--sidebar-menu-->

<!--main-container-part-->
<!--main-container-part-->
<div id="content">
 <div id="content-header">
	<?php include("include/home.php")?>
 </div>
 <div class="container-fluid">
    <hr>
    <div class="row-fluid">
      <div class="span4">
        <div class="widget-box">
          <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
            <h5>Scan Barcode</h5>
          </div>
          <div class="widget-content" style="height:300px;">
          	<h5>BARCODE </h5><input type="text" name="barcode" id="barcode" class="span12" />
            <h5>REMARKS </h5><input type="text" id="remarks" class="span12" />
            <label><input type="radio" name="process" value="metal_forming">METAL FORMING</label>
            <label><input type="radio" name="process" value="welding">WELDING</label>
           </div>
        </div>
      </div>
      <div class="span8">
        <div class="widget-box">
          <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
            <h5>REJECTED ITEMS</h5>
          </div>
          <div class="widget-content" style="height:700px; overflow-y:scroll" id="loadRejected">
          	
          </div>
        </div>
      </div>
    </div>
 
</div>

<hr/>

   
<!--end-main-container-part-->

<!--Footer-part-->

<div class="row-fluid">
  <div id="footer" class="span12"><a href="#">Fujihaya Electric  </a> </div>
</div>

<!--end-Footer-part-->

<script src="js/jquery.min.js"></script> 
<script src="js/jquery.ui.custom.js"></script> 
<script src="js/bootstrap.min.js"></script> 
<script src="js/jquery.uniform.js"></script> 
<script src="js/select2.min.js"></script> 
<script src="js/jquery.dataTables.min.js"></script> 
<script src="js/matrix.js"></script> 
<script src="js/matrix.tables.js"></script>
<script>
	$(document).ready(function(){
		
		$(document).keydown(function(event) {
			if (event.ctrlKey==true && (event.which == '67')) {
				alert('thou. shall. not. copy!');
				event.preventDefault();
			}
		});
		 $(document).bind("contextmenu",function(e){
			return false;
		  }); 
		$('#loadRejected').load('loadRejected.php');
		$("#barcode").keypress(function(e){
			var barcode = $("#barcode").val();
			var remarks = $('#remarks').val();
			var pressed = false;
			var process = $('input[name=process]:checked').val(); 	
			if ( e.which === 13 ) {
				e.preventDefault();
				//alert()
				if(barcode==''){
					alert("Error : all fields are required");
				}else if(remarks==""){
					alert("Error : all fields are required");
				}else if(!$('input[name=process]').is(':checked')){
					alert("Error : select process");
				}else{
					$.ajax({
						type:'POST',
						url:'process/rejectItem.php',
						data:{barcode:barcode,remarks:remarks,process:process},
						success:function(data){
								switch(data){
									case '0':	alert('Barcode is not exist in database!')
												break
									case '1':	$('#loadRejected').load('loadRejected.php');
												break;
									case '2':	alert('Barcode should be scan in, before you reject this!')
												break;
									case '3':	alert('Barcode was already reported!');
												break;
									case '4':	alert('Error : Barcode cannot reject');
												break;								
											
								}
						}
					})
				}
				pressed = true;
				if(pressed){
					$("#barcode").val('')
					pressed = false;
				}else{
					alert("No input!")
				}
				
			}
		});
	})
</script>

<?php
  }else{
	  header("location:../../../index.php");
  }
?>

</body>
</html>
