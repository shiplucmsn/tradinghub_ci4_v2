 

	<!-- inner page banner -->
	<section class="innerpage_banner py-5">
		<div class="dot1">

		</div>
	</section>
	<!-- //inner page banner -->

	<section class="contact_form py-5">
		<div class="container">
			<div class="heading">
				<h1 class="heading text-capitalize mb-5 pb-3"><span>Contact</span> Us</h1>
				<h4 class="position cont">CONTACT</h4>
			</div>
			<form action="#" method="post">
				<div class="input-w3ls w3ls-left">
					<input type="text" class="name" name="First Name" placeholder="First Name" required="">
				</div>
				<div class="input-w3ls w3ls-rght">
					<input type="text" class="name" name="Last Name" placeholder="Last Name" required="">
				</div>
				<div class="input-w3ls w3ls-left">
					<input type="email" class="name" name="Email" placeholder="Email" required="">
				</div>
				<div class="input-w3ls w3ls-rght">
					<input type="text" class="name" name="Subject" placeholder="Subject" required="">
				</div>
				<div class="input-w3ls">
					<textarea placeholder="Your Message" required=""></textarea>
				</div>
				<div class="input-w3ls">
					<input type="submit" value="Send Message">
				</div>
			</form>
		</div>
	</section>
	<!-- contact -->
	<section class="contact">
		<iframe
			src="<?php echo $web_contactData->maplink; ?>"
			class="map"></iframe>
		<div class="container-fluid">
			<div class="row contact_info">
				<div class="col-md-4 col-sm-6 contact-grid1">
					<div class="row contact_inner_grid1 my-3">
						<div class="col-2 p-0">
							<span class="fas fa-home"></span>
						</div>
						<div class="col-10">
							<h3 class="mb-3">Address One</h3>
							<?php echo $web_contactData->address1; ?>
						</div>
					</div>
				</div>
				 
				<div class="col-md-4 col-sm-6 contact-grid1">
					<div class="row contact_inner_grid1 my-3">
						<div class="col-2 p-0">
							<span class="fas fa-share-square"></span>
						</div>
						<div class="col-10">
							<h3 class="mb-3">Social </h3>
							<a href="#"><span class="fab fa-facebook-square"></span>Facebook</a>
							<a href="#"><span class="fab fa-twitter-square"></span>Twitter</a>
							<a href="#"><span class="fab fa-linkedin"></span>Linked-in</a>
						</div>
					</div>
				</div>
				<div class="col-md-4 col-sm-6 contact-grid1">
					<div class="row contact_inner_grid1 my-3">
						<div class="col-2 p-0">
							<span class="fas fa-users"></span>
						</div>
						<div class="col-10">
							<h3 class="mb-3">Careers </h3>
							<a href="#">Sales executive</a>
							<a href="#">Marketing manager</a>
							<a href="#">Senior executive</a>
						</div>
					</div>
				</div>
				<div class="col-md-4 col-sm-6 contact-grid1">
					<div class="row contact_inner_grid1 my-3">
						<div class="col-2 p-0">
							<span class="fas fa-phone"></span>
						</div>
						<div class="col-10">
							<h3 class="mb-3">Contact numbers </h3>
							<p><?php echo $cmob; ?></p>
 
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
	<!-- contact -->

 
 
