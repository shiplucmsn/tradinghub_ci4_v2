 
 
	<!--/breadcrumb-bg-->
	<div class="breadcrumb-bg py-5  w3l-inner-page-breadcrumb">
		<div class="container pt-lg-5 pt-md-3 p-lg-4 pb-md-3 my-lg-3">
			<h2 class="title pt-5">Contact Us</h2>
			<ul class="breadcrumbs-custom-path mt-3 text-center">
				<li><a href="<?php echo base_url('/')?>">Home</a></li>
				<li class="active"><span class="fa fa-arrow-right mx-2" aria-hidden="true"></span> Contact </li>
			</ul>
		</div>
	</div>

	<!--//breadcrumb-bg-->
	<!-- banner bottom shape -->
	<div class="position-relative">
		<div class="shape overflow-hidden">
			<svg viewBox="0 0 2880 48" fill="none" xmlns="http://www.w3.org/2000/svg">
				<path d="M0 48H1437.5H2880V0H2160C1442.5 52 720 0 720 0H0V48Z" fill="currentColor"></path>
			</svg>
		</div>
	</div>
	<!-- banner bottom shape -->
	<!--/contact-->
	<section class="w3l-contact-2 py-5" id="contact">
		<div class="container py-lg-5 py-md-4 py-2">
			<div class="contact-grids d-grid">
				<div class="contact-left">
					<h6 class="title-subhny mb-1">Get in Touch</h6>
					<h3 class="title-w3l mb-2">Contact Us</h3>
					<p>We have a dedicated support center for all of your support needs.  </p>
					<div class="cont-details">
						<div class="cont-top margin-up">
							<div class="cont-left text-center">
								<span class="fa fa-map-marker"></span>
							</div>
							<div class="cont-right">
								<h6>Our Address</h6>
								<p>	<?php echo $web_contactData->address1; ?></p>
							</div>
						</div>
						<div class="cont-top margin-up">
							<div class="cont-left text-center">
								<span class="fa fa-phone"></span>
							</div>
							<div class="cont-right">
								<h6>Call Us</h6>
								<p><a href="tel:<?php echo $cmob; ?>">	<?php echo $cmob; ?></a></p>
							</div>
						</div>
						<div class="cont-top margin-up">
							<div class="cont-left text-center">
								<span class="fa fa-envelope-o"></span>
							</div>
							<div class="cont-right">
								<h6>Email Us</h6>
								<p><a href="mailto:<?php echo $cem; ?>" class="mail"><?php echo $cem; ?></a></p>
							</div>
						</div>
						 
					</div>
				</div>
				<div class="contact-right">
					<form action="#" method="post" class="signin-form">
						<div class="input-grids">
							<input type="text" name="w3lName" id="w3lName" placeholder="Your Name*"
								class="contact-input" required="" />
							<input type="email" name="w3lSender" id="w3lSender" placeholder="Your Email*"
								class="contact-input" required="" />
							<input type="text" name="w3lSubect" id="w3lSubect" placeholder="Subject*"
								class="contact-input" required="" />
							<input type="text" name="w3lWebsite" id="w3lWebsite" placeholder="Website URL*"
								class="contact-input" required="" />
						</div>
						<div class="form-input">
							<textarea name="w3lMessage" id="w3lMessage" placeholder="Type your message here*"
								required=""></textarea>
						</div>
						<div class="w3l-submit text-lg-right">
							<button class="btn btn-style btn-primary">Send Message</button>
						</div>
					</form>
				</div>
			</div>
	</section>
	<!-- /map-->
	<div class="map-iframe">
		<iframe src="<?php echo $web_contactData->maplink; ?>"
			width="100%" height="400" frameborder="0" style="border: 0px;" allowfullscreen=""></iframe>
	</div>
	<!-- //map-->
	 
