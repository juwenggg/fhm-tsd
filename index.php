<?php
	session_start();
    include("connection/connection.php");


	
	
?>

<!DOCTYPE html>
<html lang="en">
    
<head>
        <title>Fujihaya Electric</title><meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
		<link rel="stylesheet" href="css/bootstrap.min.css" />
		<link rel="stylesheet" href="css/bootstrap-responsive.min.css" />
        <link rel="stylesheet" href="css/matrix-login.css" />
        <link href="font-awesome/css/font-awesome.css" rel="stylesheet" />
		<link rel='shortcut icon' type='image/x-icon' href="img/icon.png" />


    </head>
    <body>
		<center>
			<a class="btn  btn-danger" href="../ongoing/"><span class="icon icon-group"></span> Transaction</a>
			<a class="btn  btn" href="../backlog/"><span class="icon icon-file"></span> Backlogs</a>
			<a class="btn  btn-info" href="../charts/index.php"><span class="icon icon-bar-chart"></span> Charts</a>
			<a class="btn  btn-warning" href="../etac/"><span class="icon icon-calendar"></span> Etac Calendar</a>
			<a class="btn  btn-primary" href="../delivery_calendar/"><span class="icon icon-truck"></span> Estimated Delivery Calendar</a>
			<a class="btn  btn" href="../summary/"><span class="icon icon-book"></span> SO ONGOING SUMMARY</a>
			<?php if(isset($_SESSION['username'])){ ?>
				<a class="btn  btn" href="logout.php"><span class="icon icon-signout"></span> LOGOUT</a>
			<?php } ?>
		</center>	 
    <div id="loginbox">  
        <?php
			if(isset($_SESSION['username'])){
				if($_SESSION['department']=="admin"){
    				header("location:user/index.php");
				}else if($_SESSION['department']=="tsd"){
					header("location:user/eic.php");
				}else if($_SESSION['department']=="cad"){
					header("location:user/tsd.php");
				}else if($_SESSION['department']=="accubend"){
					header("location:user/accubend/index2.php");
				}else if($_SESSION['department']=="accubend1"){
					header("location:user/accubend/");
				}else if($_SESSION['department']=="mfg" || $_SESSION['department']=="spro" || $_SESSION['department']=="gpro"){
					header("location:user/manufacturing/index.php");
				}else if($_SESSION['department']=="qa"){
					header("location:user/qa/index.php");
				}else if($_SESSION['department']=="delivery"){
					header("location:user/delivery/index.php");
				}else if($_SESSION['department']=="accounting"){
					header("location:user/accounting/index.php");
				}else if($_SESSION['department']=="ppic"){
					header("location:user/ppic/index.php");
				}else if($_SESSION['department']=="metal"){
					header("location:user/barcode/metal_process/index.php");
				}else if($_SESSION['department']=="welding"){
					header("location:user/barcode/welding/index.php");
				}else if($_SESSION['department']=="painting"){
					header("location:user/barcode/painting/index.php");
				}else if($_SESSION['department']=="conveyor"){
					header("location:user/barcode/conveyor/index.php");
				}else if($_SESSION['department']=="receiving"){
					header("location:user/barcode/receiving/index.php");
				}else if($_SESSION['department']=="planner"){
					header("location:user/planner/index.php");
				}else if($_SESSION['department']=="warehouse"){
					header("location:user/warehouse/index.php");
				}else if($_SESSION['department']=="ie"){
					header("location:user/ie/index.php");
				}else if($_SESSION['department']=="billing"){
					header("location:../../"."charts");
				}
			}else{






				
		
		?>       
<hr>		
            <form id="loginform" class="form-vertical" method="post">
				 <div class="control-group normal_text"> <h3>Fuji - Haya Manufacturing System</h3></div>
                    <div class="control-group">
                        <div class="controls">
                            <div class="main_input_box">
                                <span class="add-on bg_lg"><i class="icon-user"> </i></span><input type="text" placeholder="Username" id="username" name="username" />
                                 <p id="erruser"></p>
                            </div>
                        </div>
                    </div>
                    <div class="control-group">
                        <div class="controls">
                            <div class="main_input_box">
                                <span class="add-on bg_ly"><i class="icon-lock"></i></span><input type="password" placeholder="Password" id="pwd" name="pwd" />
                                  <p id="errpw"></p>
                            </div>
                        </div>
                    </div>
                    <div class="form-actions">
                        <span class="pull-right"><input type="button" value ="Log in"  class="btn btn-success" id="btn_sub" name="btn_sub"  /></span>
                    </div>
			 </form>
             <hr>
             
 <?php
			}
 	
 ?>
            <center>
                <h5 id="error" style="color:#D56567">
                </h5>
            </center>
        </div>
        
        
    </body>

<script src="js/jquery-3.2.1.min.js"></script>
<script src="js/jquery.min.js"></script>  
<script src="js/matrix.login.js"></script> 

 		 <script>
                $(document).ready(function(){
                    $("#btn_sub").click(function(){
                        var username = $('#username').val();
                     	var pwd = $('#pwd').val();
                        if(username==""||username==0){
							$('#erruser').css({'font-style':'italic','color':'red'})
                            $('#erruser').html("Username shoud be fill up")
                            return false;
                        }else{
					      	$('#erruser').html("")
						}
                        if(pwd==""){
							$('#errpw').css({'font-style':'italic','color':'red'})
                            $('#errpw').html("Password shoud be fill up")
                            return false;
                        }else{
							$.ajax({
								type:'post',
								url:"authentication/checklogin.php",
								data:{username:username,pwd:pwd},
								success: function(data){
									if(data==1){
										location.reload(true);
									}else{
										$('#error').html(data);
									}
									$("#btn_sub").removeAttr('disabled');
									$("#btn_sub").val('Log in')
								},
								beforeSend:function(){
									$("#btn_sub").attr('disabled','disabled');
									$("#btn_sub").val("Loading.....")
								}
								
							})
						}
                       
                    })
                })
        </script>
</html>
