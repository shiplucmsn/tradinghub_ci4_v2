<!DOCTYPE html>
<html lang="en" id="fullscreen">
<head >
	<title>POS Clark Login</title>
	<meta charset='utf-8'>
	<meta name="viewport"  content="width=device-width, initial-scale=1.0">
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
	<script src="<?php echo base_url(); ?>assets/javascript/jquery-3.4.1.min.js" type="text/javascript"></script>
	<link href="<?php echo base_url(); ?>assets/bootstrap/css/bootstrap.min.css" rel="stylesheet" media="screen" />
	<link href="<?php echo base_url(); ?>assets/css/stylesheet.css" rel="stylesheet">
	<link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/pos.css" />
	<link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/font-awesome.min.css">
	<script>
		// ********************************************************
		// *                    full screen                       * 
		// ********************************************************
		function goFullscreen() {
			var element = document.getElementById("fullscreen");
			if (element.mozRequestFullScreen) {
				element.mozRequestFullScreen();
			} else if (element.webkitRequestFullScreen) {
				element.webkitRequestFullScreen();
			}
		}

	</script>

<body class="posleanergradian">
	<div style="margin-top:5%">
		<div class="col-md-6 col-sm-6 col-lg-6">
			<div class="col-md-10 col-sm-11 col-lg-10 col-md-offset-1 col-lg-offset-1" style="margin-top:6%">
				<div class="posloginleftside">Good
				<?php
					/* This sets the $time variable to the current hour in the 24 hour clock format */
					$time = date("H");
					/* If the time is less than 1200 hours, show good morning */
					if ($time < "12") {
						echo "Morning";
					} else
					/* If the time is grater than or equal to 1200 hours, but less than 1700 hours, so good afternoon */
					if ($time >= "12" && $time < "17") {
						echo "Afternoon";
					} else
					/* Should the time be between or equal to 1700 and 1900 hours, show good evening */
					if ($time >= "17" && $time < "19") {
						echo "Evening";
					} else
					/* Finally, show good night if the time is greater than or equal to 1900 hours */
					if ($time >= "19") {
						echo "Night";
					}
					?>
				 </div>
				<br/> 
				<div class="posloginleftsidetext">WELCOME TO  <b><?php echo $cname; ?></b> </div> 
				 

				<!-- <div style="margin-top:40%">
					<img class="logo img-responsive" src="<?php echo base_url('uploads/images/company/').$clogo;?>" style="width:50%" alt="logo">
				</div>
				<div class="posloginleftsidetextf">www.cmsnnetwork.com </div> -->
			</div>
			 <div style="clear:both"></div> <br> <br>
		</div>
		
		<div class="col-md-5 col-sm-5 col-lg-5">
		<?php echo form_open('poslogin/clarkLogin'); ?>
		<div style="width:48%;float:left; color:white;">
	       <label>Employee/Terminal ID</label>
			<input type="text" name="posdigitinput" autocomplete="off"   class="posdigitinput" id="posdigitinput">
		</div>
		<div style="width:48%;float:left; margin-left:2%; color:white;">
			<label>Employee Password</label>
			<input type="password" name="terminalnumber" autocomplete="off"  class="posdigitinput" id="terminalnumber">
		</div>
			<input type="hidden" value="1" id="changevalue"/>		
			<div style="width:70%;float:left;">			   
				<input type="button" class="posdigit" value="7" onclick="logininput(7);">
				<input type="button" class="posdigit" value="8" onclick="logininput(8);">
				<input type="button" class="posdigit" value="9" onclick="logininput(9);">
				<br>
				<input type="button" class="posdigit" value="4" onclick="logininput(4);">
				<input type="button" class="posdigit" value="5" onclick="logininput(5);">
				<input type="button" class="posdigit" value="6" onclick="logininput(6);">
				<br>
				<input type="button" class="posdigit" value="1" onclick="logininput(1);">
				<input type="button" class="posdigit" value="2" onclick="logininput(2);">
				<input type="button" class="posdigit" value="3" onclick="logininput(3);">
				<br>
				<input type="button" class="posdigitzero" value="0" onclick="logininput(0);">
				<input type="button" class="posdigit" value="C" onclick="clearinputvalue('C')">
				<br>
				<div style="color:white">
					<h5>Employee ID : 11</h5>
					<h5>Location Number : 11</h5>
				</div>
			</div>
			
			<script>
			$(document).ready(function(){
				$( ".posdigitinput" ).focus(function() {
				 var nameinput = $(this).attr('name');
				 if(nameinput == 'terminalnumber'){
					$("#changevalue").attr('value',2)
				 }else{
					$("#changevalue").attr('value',1)
				 }
				});
			 });
			function logininput(id){
				var changevalue = $("#changevalue").val();
				if(changevalue == 2){
					var prevv = $('#terminalnumber').val();
					$('#terminalnumber').val(prevv +''+ id);
				}else{
					var prev = $('#posdigitinput').val();
					$('#posdigitinput').val(prev +''+ id);
				}				
			}

			function clearinputvalue(id){
				var changevalue = $("#changevalue").val();
				if(id == 'C'){				
				    if(changevalue == 2){
						$('#terminalnumber').val('');
					}else{
						$('#posdigitinput').val('');
					}
				}
			}
			
			</script>
			<div>
				<a href="#" class="posgo" onclick="loginsubmitValue()">
					<div class="posgotext">
						Go <i class="fa fa-angle-double-right" aria-hidden="true"></i>
					</div>
					
					
				</a>
			</div>
		</form>
		<script>
		function loginsubmitValue(){
			var inputvalue = $('#posdigitinput').val();
			var password = $('#terminalnumber').val();
			// alert(4);
			if(inputvalue){			  
			  $.post("<?php echo base_url("poslogin/clarkauthcheckValue")?>",{"inputvalue":inputvalue,"password":password},function(res){
				//console.log(123);
				resparse = JSON.parse(res);
				if(resparse.data == 'success'){				
					window.location.href = "<?php echo base_url("poslogin/clarkLogin")?>";
				}
				if(resparse.data == 'failed'){
					alert("password Does not match.");
				}
		
				//console.log(resparse.data);
			  });
			}else{
				alert("Invalid ID Number.");
			}
		}
		</script>
		</div>
	</div>
</html>
