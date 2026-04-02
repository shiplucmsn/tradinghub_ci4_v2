 
	<!-- inner banner -->
	<div class="inner-banner">
		<section class="w3l-breadcrumb">
			<div class="container">
				<h4 class="inner-text-title font-weight-bold mb-sm-3 mb-2">Contact Us</h4>
				<ul class="breadcrumbs-custom-path">
					<li><a href="<?php echo base_url('/')?>">Home</a></li>
					<li class="active"><span class="fa fa-chevron-right mx-2" aria-hidden="true"></span> Contact Us</li>
				</ul>
			</div>
		</section>
	</div>
	<!-- //inner banner -->
	<!-- contact -->
	<section class="w3l-contact-info-main" id="contact">
		<div class="contact-sec py-5">
			<div class="container py-md-4 py-3">
				<div class="contact-w3pvt-form">
					<h3 class="title-big mb-5">Get In Touch</h3>
					<form method="post" class="w3layouts-contact-fm" action="#">
						<div class="row main-cont-sec">
							<div class="col-md-6 left-cont-contact">
								<div class="form-group">
									<label for="w3lName">First Name</label>
									<input class="form-control" type="text" name="w3lName" id="w3lName" placeholder=""
										required="">
								</div>
								<div class="form-group">
									<label for="w3lName">Last Name</label>
									<input class="form-control" type="text" name="w3lName" id="w3lName" placeholder=""
										required="">
								</div>
								<div class="form-group">
									<label for="w3lSender">Email</label>
									<input class="form-control" type="email" name="w3lSender" id="w3lSender"
										placeholder="" required="">
								</div>
							</div>
							<div class="col-md-6 right-cont-contact mt-md-0 mt-1">
								<div class="form-group">
									<label for="w3lSubject">Write Message</label>
									<textarea class="form-control" name="w3lMessage" id="w3lMessage" placeholder=""
										required=""></textarea>
								</div>
							</div>
						</div>
						<div class="form-group-2 mt-4">
							<button type="submit" class="btn button-style d-flex ml-auto">Send Now</button>
						</div>
					</form>
					<iframe class="map-w3layouts"
						src="<?php echo $web_contactData->maplink; ?>"
						allowfullscreen></iframe>
				</div>
			</div>
		</div>
	</section>
	<!-- //contact -->
	<!-- section divide border style -->
	<div class="border-sec">

	</div>
	<!-- //section divide border style -->
 
 
