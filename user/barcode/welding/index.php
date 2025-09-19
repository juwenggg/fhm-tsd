<?php
  session_start();
  include("../../../connection/connection.php");
  if(isset($_SESSION['username'])&&$_SESSION['department']=="welding"){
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
    <style>
    .table tbody tr:hover td,
    .table tbody tr:hover th {
        background-color: #eeeeea;
    }
    </style>
</head>

<body>

    <!--Header-part-->
    <div id="header">
        <h1></h1>
    </div>


    <?php
	include("include/header.php");

?>

    <?php
	include("include/sidebar.php");

?>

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
                            <h5>Barcode </h5><input type="text" name="barcode" id="barcode" class="span12" />
                            <h5>Type</h5>
                            <select id="bTransaction" class="span4">
                                <option value="in">IN</option>
                                <option value="out">OUT</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="span2">
                    <div class="widget-box">
                        <div class="widget-title"> <span class="icon"> <i class="icon-upload-alt"></i> </span>
                            <h5>Upload CSV File</h5>
                        </div>
                        <div class="widget-content" style="height:300px;">
                            <div class="control-group">
                                <h5>Select File</h5>
                                <input type="file" class="span12" id="item_file" name="item_file">
                            </div>
                            <div class="control-group">
                                <h5>Type</h5>
                                <select id="transaction_type" class="span12">
                                    <option value="in">IN</option>
                                    <option value="out">OUT</option>
                                </select>
                                </br></br>
                            </div>
                            <div class="control-group">
                                <button type="button" id="upload_file" class="btn btn-info btn-mini span12">UPLOAD
                                    FILE</button>

                            </div>
                            <div class="control-group">
                                <button type="button" onclick="downloadTemplate()"
                                    class="btn btn-primary btn-mini span12">DOWNLOAD TEMPLATE</button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="span6">
                    <div class="widget-box">
                        <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
                            <h5>EXPORT DATA</h5>
                        </div>
                        <div class="widget-content" style="height:300px; overflow-y:scroll" id="loadparts">
                            <button type="button" id="b_fscan" class="btn btn">For Scanning</button>
                            <button type="button" id="b_sin" class="btn btn">Barcodes that have been scanned in</button>
                            <button type="button" id="b_sout" class="btn btn">Barcodes that have been scanned out</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row-fluid">
                <div class="span6">
                    <div class="widget-box">
                        <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
                            <h5>Scanned Data IN</h5>
                        </div>
                        <div class="widget-content" style="height:800px; overflow-y:scroll">
                            <table id="in_parts" class="table table-bordered table-striped ">
                                <thead>
                                    <tr>
                                        <th>BARCODE</th>
                                        <th>DATE IN</th>
                                    </tr>
                                </thead>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="span6">
                    <div class="widget-box">
                        <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
                            <h5>Scanned Data OUT</h5>
                        </div>
                        <div class="widget-content" style="height:800px; overflow-y:scroll">
                             <table id="out_parts" class="table table-bordered table-striped data-table">
                                <thead>
                                    <tr>
                                        <th>BARCODE</th>
                                        <th>DATE OUT</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <hr />


    <!--end-main-container-part-->

    <!--Footer-part-->

    <div class="row-fluid">
        <div id="footer" class="span12"><a href="#">Fujihaya Electric </a> </div>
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
    function downloadTemplate() {
        window.open("download_template.php")
    }
    $(document).ready(function() {

        $('#b_fscan').click(function(){
            window.open('loadForScan.php');
        })
        $('#b_sin').click(function(){
            window.open('loadScannedParts.php');
        })
        $('#b_sout').click(function(){
            window.open('loadScannedOut.php');
        })
        
        //$('#loadparts').load(' window.open('loadScannedParts.php'); window.open('loadScannedParts.php');');
        // $('#scannedData').load('loadScannedParts.php');
        // $('#scannedDataOut').load('loadScannedOut.php');
		/*$.ajax({
			'url': "loadScannedParts.php",
			'method': "POST",
			'contentType': 'application/json'
		}).done( function(data) {
			$('#in_parts').dataTable( {
				"bJQueryUI": true,
				"sPaginationType": "full_numbers",
				"sDom": '<""l>t<"F"fp>',
				"aaData": data,
				
			})
		})*/


        
        $(document).keydown(function(event) {
            if (event.ctrlKey == true && (event.which == '67')) {
                alert('thou. shall. not. copy!');
                event.preventDefault();
            }
        });
        $(document).bind("contextmenu", function(e) {
            return false;
        });
        $("#barcode").keypress(function(e) {
            var barcode = $("#barcode").val();
            var currentdate = new Date();
            var datetime = currentdate.getFullYear() + "-" +
                (currentdate.getMonth() + 1) + "-" +
                currentdate.getDate() + " " +
                currentdate.getHours() + ":" +
                currentdate.getMinutes() + ":" +
                currentdate.getSeconds();
            var bTransaction = $('#bTransaction').val();
            var pressed = false;
            if (e.which === 13) {
                e.preventDefault();
                if (bTransaction == 'in') {
                    if (barcode != '' || barcode != 0) {
                        $.ajax({
                            type: 'POST',
                            url: 'process/scanInBarcode.php',
                            data: {
                                barcode: barcode
                            },
                            success: function(data) {
                                switch (data) {
                                    case '0':
                                        alert('Barcode is not exist in database!')
                                        break
                                    case '1':
                                        $('tr:contains(' + barcode + ')').children().hide();
                                        var td_data = '<tr><td>' + barcode + '</td>'
                                        td_data += '<td>' + datetime + '</td></tr>'
                                        $('#in_parts tbody').prepend(td_data);
                                        break;
                                    case '2':
                                        alert('Data was already in!')
                                        break;
                                    case '3':
                                        alert(
                                            'The item is not yet finish in metal forming'
                                        );
                                        break;
                                    case '4':
                                        alert('The item is not yet released!');
                                        break;

                                }

                            }
                        })
                    }
                    pressed = true;
                    if (pressed) {
                        $("#barcode").val('')
                        pressed = false;
                    } else {
                        alert("No input!")
                    }

                } else {
                    if (barcode != '' || barcode != 0) {
                        $.ajax({
                            type: 'POST',
                            url: 'process/scanOutBarcode.php',
                            data: {
                                barcode: barcode
                            },
                            success: function(data) {
                                switch (data) {
                                    case '0':
                                        alert('Barcode is not exist in database!')
                                        break
                                    case '1':
                                        alert('Invalid Barcode!')
                                        break;
                                    case '2':
                                        alert('Data was already scanned!')
                                        break;
                                    case '3':
                                        alert('Incomplete parts!')
                                        break;
                                    case '4':
                                        alert('Barcode is Already Out!')
                                        break;
                                    case '5':
                                        alert('Barcode is not yet start!')
                                        break;
                                    case '6':
                                        alert('Not Exist!')
                                        break;
                                    case '7':
                                        $('tr:contains(' + barcode + ')').children().hide();
                                        $('tr:contains(' + barcode + ')').children().hide();
                                        var td_data = '<tr><td>' + barcode + '</td>'
                                        td_data += '<td>' + datetime + '</td></tr>'
                                        $('#out_parts tbody').prepend(td_data);
                                }

                            }
                        })
                    }
                    pressed = true;
                    if (pressed) {
                        $("#barcode").val('')
                        pressed = false;
                    } else {
                        alert("No input!")
                    }

                }

            }
        });
        $('#upload_file').click(function() {
            var transaction_type = $('#transaction_type').val();
            var item_file = $('#item_file').val().split('.').pop().toLowerCase();
            var csv_file = $('#item_file').val();
            if ($.inArray(item_file, ['csv']) == -1) {
                alert('invalid file!');
            } else {
                var file_data = $('#item_file').prop('files')[0];
                var form_data = new FormData();
                form_data.append('file_data', file_data);
                form_data.append('transaction_type', transaction_type);
                $.ajax({
                    type: 'post',
                    url: 'process/read_barcode.php',
                    contentType: false,
                    processData: false,
                    cache: false,
                    data: form_data,
                    success: function(data) {
                        if (data.charAt(0) == 1) {
                            var myWindow = window.open("", "MsgWindow",
                                "width=420,height=500");
                            myWindow.document.write(data);
                        }
                        //$('#loadparts').load('loadForScan.php');
                       // $('#scannedData').load('loadScannedParts.php');
                       // $('#scannedDataOut').load('loadScannedOut.php')
                        $('#upload_file').removeAttr("disabled", "disabled");
                        $('#upload_file').html("UPLOAD FILE");
                    },
                    beforeSend: function() {
                        $('#upload_file').attr("disabled", "disabled");
                        $('#upload_file').html("Reading....");
                    }
                })
            }
        })
    })
    </script>

    <?php
  }else{
	  header("location:../../index.php");
  }
?>

</body>

</html>