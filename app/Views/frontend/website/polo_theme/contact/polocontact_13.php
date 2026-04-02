 
	<!-- /breadcrumbs -->
	<nav id="breadcrumbs" class="breadcrumbs">
		<div class="container page-wrapper">
			<a href="<?php echo base_url('/')?>">Home</a> » <span class="breadcrumb_last" aria-current="page">Contact Us</span>
		</div>
	</nav>
	<!-- //breadcrumbs -->
	<!-- /contact-form -->
	<section class="w3l-contact-11">
		<div class="form-41-mian py-5">
			<div class="container py-lg-5">
				<div class="title-content text-center">
					<h6 class="sub-title">Contact Us</h6>
					<h3 class="hny-title">Drop us a line</h3>
				</div>
				<div class="d-grid align-form-map mt-lg-5 mt-4">
					<div class="form-inner-cont">
						<form action="" method="post" class="signin-form">
							<div class="form-input">
								<input type="text" name="w3lName" id="w3lName" placeholder="Name" />
							</div>
							<div class="row con-two">
								<div class="col-lg-6 form-input">
									<input type="email" name="w3lSender" id="w3lSender" placeholder="Email"
										required="" />
								</div>
								<div class="col-lg-6 form-input">
									<input type="text" name="w3lSubect" placeholder="Subject" class="contact-input" />
								</div>
							</div>
							<div class="form-input">
								<textarea placeholder="Message" name="w3lMessage" id="w3lMessage"
									required=""></textarea>
							</div>
							<div class="submit-button text-lg-right">
								<button type="submit" class="btn btn-style">Submit</button>
							</div>
						</form>
					</div>

				</div>
			</div>
		</div>
		<div class="contacts-main py-5">
			<div class="contant11-top-bg py-lg-5">
				<div class="container">
					<div class="contact-info-left d-grid text-center">
						<div class="contact-info">
							<span class="fa fa-map-marker" aria-hidden="true"></span>
							<h4>Our Address</h4>
							<p>	<?php echo $web_contactData->address1; ?></p>
						</div>
						<div class="contact-info">
							<span class="fa fa-phone" aria-hidden="true"></span>
							<h4>Phone Number</h4>
							<p><a href="tel:<?php echo $cmob; ?>"><?php echo $cmob; ?></a></p>

						</div>
						<div class="contact-info">
							<span class="fa fa-clock-o" aria-hidden="true"></span>
							<h4>Email Address</h4>
							<p><a href="mailto:drifterz@example.com" class="email">drifterz@example.com</a></p>
						</div>
					</div>
				</div>
			</div>
		</div>

		<div class="map">
			<iframe
				src="<?php echo $web_contactData->maplink; ?>"
				frameborder="0" allowfullscreen=""></iframe>
		</div>
	</section>
	<!-- //contact-form -->

  
