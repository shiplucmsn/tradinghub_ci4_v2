
<div class="col-md-12" style="background:#FFF;z-index:1; position:relative; width:100%; float:left">

	<div class="col-md-12" style="margin:20px auto;">
	
	<!---------------------- Second Column ----------------------->
	<?php 					
		/*demo version */
		$paypalURL = 'https://www.sandbox.paypal.com/cgi-bin/webscr'; //Test PayPal API URL
		$paypalID = 'haidarcse2017-facilitator@gmail.com'; //Business Email
			/* Real Version */
			// $paypalURL = 'https://www.paypal.com/cgi-bin/webscr'; //Test PayPal API URL
			// $paypalID = 'sumonmiah2003@technodesk.com.au'; //Business Email
		?>
		
		<form class="paypal" id="paypalpaybutton"  action="<?php echo $paypalURL; ?>" method="post">	
		<div class="col-md-6">
		<div class="row register-form">
		
			<h4 class="register-heading">Customer Info</h4>
					<div class="row register-form">
					<div class="col-md-6 col-sm-6 col-lg-6">
						<div class="form-group">
						  <input type="hidden" name="cmd" value="_xclick">
						  <input type="hidden" name="business" value="<?php echo $paypalID; ?>">
						  <input type="hidden" name="currency_code" value="USD">
<div class="col-md-12" style="margin:20px auto;">

<!---------------------- Second Column ----------------------->
<?php 					
	/*demo version */
	$paypalURL = 'https://www.sandbox.paypal.com/cgi-bin/webscr'; //Test PayPal API URL
	$paypalID = 'haidarcse2017-facilitator@gmail.com'; //Business Email
		/* Real Version */
		// $paypalURL = 'https://www.paypal.com/cgi-bin/webscr'; //Test PayPal API URL
		// $paypalID = 'sumonmiah2003@technodesk.com.au'; //Business Email
	?>
	
	<form class="paypal" id="paypalpaybutton"  action="<?php echo $paypalURL; ?>" method="post">	
	<div class="col-md-6">
	<div class="row register-form">
	
		<h4 class="register-heading">Customer Info</h4>
				<div class="row register-form">
				<div class="col-md-6 col-sm-6 col-lg-6">
					<div class="form-group">
					  <input type="hidden" name="cmd" value="_xclick">
					  <input type="hidden" name="business" value="<?php echo $paypalID; ?>">
					  <input type="hidden" name="currency_code" value="USD">

					  <input type="text" class="form-control input-lg" id="fname"  required name="fname" placeholder="First Name " value="" />
					</div>
				</div>
				<div class="col-md-6 col-sm-6 col-lg-6">
					<div class="form-group">
						<input type="text" class="form-control input-lg" id="lname" required name="lname" placeholder="Last Name" value="" />
					</div>
				</div>
				</div>
				<div class="form-group">
					<input type="text" class="form-control input-lg" id="company" name="company" placeholder="Company (Optional)"/>
				</div>
				<div class="form-group">
					<input type="text" class="form-control input-lg"  id="streetaddress" name="streetaddress" placeholder="StreetAddress (Optional)" value="" />
				</div>

				<div class="row register-form">
				<div class="col-md-6 col-sm-6 col-lg-6">
					<div class="form-group">
<<<<<<< HEAD
						<input type="email" class="form-control input-lg" required  id="emailaddress" name="emailaddress" placeholder="Email Address" required value="" />
					</div>
					<div class="form-group">
						<input type="password" class="form-control input-lg" required  id="password" min="6" max="18" name="password" placeholder="Password" required value="" />
					</div>					
			</div>								
		</div>
  <!---------------------- Third Column ----------------------->
  <div class="col-md-6">		
		<h3 class="productblock-title col-sm-5 col-xs-12 pull-left">PayPal/credit card</h3>  	
			<h4>All transactions are secure and encrypted.</h4>				
			<div class="col-md-12">	
			<div class="panel panel-default" id="myForm">
				<!-- <div class="panel-heading"><input checked type="radio" class="payment" name="payment" value="1"> Credit Card</div>
				
				<div class="panel-body" id="creditcard" >
					<div class="form-group">
						<input type="text" class="form-control input-lg cardvalid"  name="card_number" placeholder="Card number" value="" />
=======
						<input type="text" class="form-control input-lg" id="postcode"  name="postcode" placeholder="Post Code (Optional)" value="" />
>>>>>>> 9e4867368c98e2bdf670954b8bb7545af4677a0b
					</div>
				</div>
				<div class="col-md-6 col-sm-6 col-lg-6">
					<div class="form-group">
						<input type="text" class="form-control input-lg" id="state" name="state" placeholder="State (Optional)" value="" />
					</div>
				</div>
				</div>
				<div class="form-group">
					<input type="hidden" name="amount" value="<?php echo $_GET['price']; ?>">
					<input type="hidden" name="item_name" value="<?php echo $_GET['package']; ?>">
					<input type="hidden" name="item_number" value="<?php echo $_GET['type']; ?>">
					<input type="text" class="form-control input-lg" required id="mobilenumber" name="mobilenumber" placeholder="Phone/Mobile" value="" />
				</div>

				<div class="form-group">
					<input type="email" class="form-control input-lg" required  id="emailaddress" name="emailaddress" placeholder="Email Address" required value="" />
				</div>
				<div class="form-group">
					<input type="password" class="form-control input-lg" required  id="password" min="6" max="18" name="password" placeholder="Password" required value="" />
				</div>					
		</div>								
	</div>
<!---------------------- Third Column ----------------------->
<div class="col-md-6">		
	<h3 class="productblock-title col-sm-5 col-xs-12 pull-left">PayPal/credit card</h3>  	
		<h4>All transactions are secure and encrypted.</h4>				
		<div class="col-md-12">	
		<div class="panel panel-default" id="myForm">
			<!-- <div class="panel-heading"><input checked type="radio" class="payment" name="payment" value="1"> Credit Card</div>
			
			<div class="panel-body" id="creditcard" >
				<div class="form-group">
					<input type="text" class="form-control input-lg cardvalid"  name="card_number" placeholder="Card number" value="" />
				</div>
				<div class="form-group">
					<input type="text" class="form-control input-lg cardvalid"  name="card_number" placeholder="Name on card" value="" />
				</div>
				<div class="form-group">
					<input type="text" class="form-control input-lg cardvalid"  name="card_number" placeholder="Expiration date (MM / YY)" value="" />
				</div>			
				<div class="form-group">
					<input type="text" class="form-control input-lg cardvalid"  name="card_number" placeholder="Security code" value="" />
				</div>			
			</div> -->
			 
		
		
		
			<div class="panel-heading"> <input checked  type="radio" class="payment" name="payment" value="2"> <img height="30px" src="<?php echo base_url();?>asset/images/paypal3.png"/></div>
			<div class="panel-body" id="paypal">
				 <h3>After clicking “Pay Now”, you will be redirected to PayPal to complete your purchase securely.</h3>
			
			</div>					
		<!---------------- Paypal Form ----------------->			
			<input type="hidden" name="cmd" value="_cart">
			<input type="hidden" name="upload" value="1">
			<input type="hidden" name="gst" value="15" />
			
<<<<<<< HEAD
				<div class="panel-heading"> <input checked  type="radio" class="payment" name="payment" value="2"> <img height="30px" src="<?php echo base_url();?>asset/images/paypal3.png"/></div>
				<div class="panel-body" id="paypal">
			     	<h3>After clicking “Pay Now”, you will be redirected to PayPal to complete your purchase securely.</h3>
				
				</div>					
			<!---------------- Paypal Form ----------------->			
				<input type="hidden" name="cmd" value="_cart">
				<input type="hidden" name="upload" value="1">
				<input type="hidden" name="gst" value="15" />
				
=======
>>>>>>> 9e4867368c98e2bdf670954b8bb7545af4677a0b

				<input type="hidden" name="currency_code" value="AUD" />

				<input type='hidden' name='notify_url' value='https://www.technodesk.com.au/Payment/ipn'>
				<!-- Specify URLs -->
				<input type='hidden' name='cancel_return' value='https://www.technodesk.com.au/Payment/cancel'>
				<input type='hidden' name='return' value='https://www.technodesk.com.au/Payment/success'>

		</div>

		<div style="clear:both">
		<button type="submit" id="paybuttonshow" class="btn btn-success"> Pay Now</button>
			
		</div>								
		</div>
		</form>	
		
</div>	



	
	
</div>
</div>
</div>
</div>
