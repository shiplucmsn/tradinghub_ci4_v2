 
 
 
	<!-- inner banner -->
	<section class="inner-banner py-lg-4 pt-lg-0 pt-5">
		<div class="w3l-breadcrumb py-5 mt-lg-0 mt-3">
			<div class="container py-xl-5 py-md-4">
				<h4 class="inner-text-title font-weight-bold mb-md-2 mb-1">Contact Us</h4>
				<ul class="breadcrumbs-custom-path">
					<li><a href="<?php echo base_url('/')?>">Home</a></li>
					<li class="active"><span class="fa fa-chevron-right mx-2" aria-hidden="true"></span>Contact Us</li>
				</ul>
			</div>
		</div>
	</section>
	<!-- //inner banner -->

	<!-- contact -->
	<section class="w3l-contact pb-5" id="contact">
		<div class="container pb-md-5 pb-4">
			<div class="row contact-block">
				<div class="col-lg-5 mt-lg-0 mt-sm-5 mt-4 pr-xl-5 pr-lg-4 order-lg-first order-last">
					<div class="map-iframe">
						<iframe
							src="<?php echo $web_contactData->maplink; ?>"
							width="100%" height="400" frameborder="0" allowfullscreen=""></iframe>
					</div>
				</div>
				<div class="col-lg-7 contact-right pt-5 mt-lg-4 order-lg-last order-first">
					<div class="title-main text-center mx-auto mb-md-5 mb-4" style="max-width:600px;">
						<p class="">Get In Touch</p>
						<h3 class="title-style">Contact <span>Us</span>
						</h3>
					</div>
					<form action="#" method="post" class="signin-form">
						<div class="input-grids">
							<input type="text" name="w3lName" id="w3lName" placeholder="Your Name*"
								class="contact-input" required="" />
							<input type="email" name="w3lSender" id="w3lSender" placeholder="Your Email*"
								class="contact-input" required="" />
							<input type="text" name="w3lSubect" id="w3lSubect" placeholder="Subject*"
								class="contact-input" required="" />
						</div>
						<div class="form-input">
							<textarea name="w3lMessage" id="w3lMessage" placeholder="Type your message here*"
								required=""></textarea>
						</div>
						<button class="btn btn-style mt-sm-3">Send Message</button>
					</form>
					<div class="contact-left mt-5 pt-lg-4">
						<div class="row cont-details">
							<div class="col-sm-6">
								<div class="d-flex contact-grid">
									<div class="cont-left text-center mr-3">
										<span class="fas fa-globe"></span>
									</div>
									<div class="cont-right">
										<h6>Company Address</h6>
										<?php echo $web_contactData->address1; ?>
									</div>
								</div>
								<div class="d-flex contact-grid mt-4 pt-lg-2">
									<div class="cont-left text-center mr-3">
										<span class="fas fa-phone-alt"></span>
									</div>
									<div class="cont-right">
										<h6>Call Us</h6>
										<p><a href="tel::<?php echo $cmob; ?>">:<?php echo $cmob; ?></a></p>
									</div>
								</div>
							</div>
							<div class="col-sm-6 mt-sm-0 mt-4">
								<div class="d-flex contact-grid">
									<div class="cont-left text-center mr-3">
										<span class="fas fa-envelope-open-text"></span>
									</div>
									<div class="cont-right">
										<h6>Email Us</h6>
										<p><a href="mailto:<?php echo $cem; ?>" class="mail"><?php echo $cem; ?></a></p>
									</div>
								</div>
								 
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
	<!-- //contact -->

  
