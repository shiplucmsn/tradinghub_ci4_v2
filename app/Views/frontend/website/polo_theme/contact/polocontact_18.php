 

<!-- about breadcrumb -->
<section class="w3l-about-breadcrumb text-center">
	<div class="breadcrumb-bg breadcrumb-bg-about py-sm-5 py-4">
		<div class="container">
			<h2 class="title">Contact</h2>
			<ul class="breadcrumbs-custom-path mt-2">
				<li><a href="<?php echo base_url('/')?>">Home</a></li>
				<li class="active"><span class="fa fa-arrow-right mx-2" aria-hidden="true"></span> Contact </li>
			</ul>
		</div>
	</div>
</section>
<!-- //about breadcrumb -->
<!--/contact-->
<section class="w3l-contact-11 py-5">
	<div class="contacts-main py-lg-5 py-md-4">
		<div class="title-content text-center">
			<h6 class="sub-titlehny">Contact</h6>
			<h3 class="hny-title">Get in touch with us</h3>
		</div>
		<div class="form-41-mian section-gap mt-5">
			<div class="container">
				<div class="d-grid align-form-map">
					<div class="form-inner-cont">
						<form action="" method="post" class="signin-form">
							<div class="form-input">
								<label for="w3lName">Name</label>
								<input type="text" name="w3lName" id="w3lName" placeholder="" />
							</div>
							<div class="form-input">
								<label for="w3lSender">Email(Required)*</label>
								<input type="email" name="w3lSender" id="w3lSender" placeholder="" required="" />
							</div>
							<div class="form-input">
								<label for="w3lMessage">Message(Required)*</label>
								<textarea placeholder="" name="w3lMessage" id="w3lMessage" required=""></textarea>
							</div>
							<div class="form-submit text-right">
								<button type="submit" class="btn btn-style btn-primary">Submit Message</button>
							</div>
						</form>
					</div>
					<div class="map">
						<iframe 	src="<?php echo $web_contactData->maplink; ?>" frameborder="0" allowfullscreen=""></iframe>
					</div>
				</div>
			</div>
		</div>
		<div class="contant11-top-bg mt-lg-5 mt-4">
			<div class="container">
				<div class="d-grid contact pt-lg-4">
					<div class="contact-info-left d-grid text-left">
						<div class="contact-info mt-4">
							<h4>Address One</h4>
							<?php echo $web_contactData->address1; ?>
						</div>
						<div class="contact-info mt-4">
							<h4>Address Two</h4>
							<?php echo $web_contactData->address2; ?>
						</div>
						 
					</div>
				</div>
			</div>
		</div>
</section>
<!--//contact-->
 
