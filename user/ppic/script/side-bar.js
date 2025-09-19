// JavaScript Document
load_Boc();
		load_bom()
		load_mo();
		load_addDec();
		load_bomAddDeduct()
		function load_Boc(){
			setInterval(
			function loadB(){
				$.ajax({
					type:'post',
					url:'process/countBoc.php',
					success:function(data){
						if(data*1!=0){
							$('#boc').html(data);
						}else{
							$('#boc').html('')
						}
					}
				})			
			}
		,2000)
		}
		function load_mo(){
			setInterval(
			function loadM(){
				$.ajax({
					type:'post',
					url:'process/countMo.php',
					success:function(data){
						if(data*1!=0){
							$('#mo').html(data);
						}else{
							$('#mo').html('')
						}
					}
				})			
			}
		,2000)
		}
		function load_addDec(){
			setInterval(
			function loadAD(){
				$.ajax({
					type:'post',
					url:'process/countAddDec.php',
					success:function(data){
						if(data*1!=0){
							$('#addDec').html(data);
						}else{
							$('#addDec').html('')
						}
					}
				})			
			}
		,2000)
		}
		function load_bom(){
			setInterval(
			function loadBom(){
				$.ajax({
					type:'post',
					url:'process/countBom.php',
					success:function(data){
						if(data*1!=0){
							$('#bom').html(data);
						}else{
							$('#bom').html('')
						}
					}
				})			
			}
		,2000)
		}
		function load_bomAddDeduct(){
			setInterval(
			function loadBomAddDeduct(){
				$.ajax({
					type:'post',
					url:'process/countBomAddDec.php',
					success:function(data){
						if(data*1!=0){
							$('#BomaddDec').html(data);
						}else{
							$('#BomaddDec').html('')
						}
					}
				})			
			}
		,2000)
		}