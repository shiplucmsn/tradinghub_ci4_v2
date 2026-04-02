 

	<!-- Contact-form -->
	<div class="contact py-5" id="contact">
		<div class="container  py-md-3">
			<div class="w3-head-all mb-3 w3-head-col">
				<h3>Contact us</h3>
			</div>
			<div class="address-below">
				<div class="contact-icons text-center row">
					<div class="col-md-4 col-sm-4 col-xs-4 footer_grid_left">
						<div class="icon_grid_left">
							<span class="fas fa-map-marker" aria-hidden="true"></span>
						</div>
						<div class="address-gried">
							<p><?php echo $web_contactData->address1; ?></p>
						</div>
						<div class="clearfix"> </div>
					</div>
					<div class="col-md-4 col-sm-4 col-xs-4 footer_grid_left">
						<div class="icon_grid_left">
							<span class="fas fa-phone" aria-hidden="true"></span>
						</div>
						<div class="address-gried">
							<p><?php echo $cmob; ?></p>
						</div>
						<div class="clearfix"> </div>
					</div>
					<div class="col-md-4 col-sm-4 col-xs-4 footer_grid_left">
						<div class="icon_grid_left">
							<span class="fas fa-envelope-open" aria-hidden="true"></span>
						</div>
						<div class="address-gried">
							<p><a href="mailto:<?php echo $cem; ?>"><?php echo $cem; ?></a>
								 
							</p>
						</div>
					</div>
					<div class="clearfix"> </div>
				</div>
			</div>
			<div class="w3layouts_mail_grid_right">
				<form action="#" method="post">
					<div class="row contact-grids">
						<div class="col-md-6 col-xs-6 wthree_contact_left_grid">
							<input type="text" name="Name" placeholder="Name" required="">
						</div>
						<div class="col-md-6 col-xs-6 wthree_contact_left_grid">
							<input type="email" name="Email" placeholder="Email" required="">
						</div>
						<div class="col-md-6 col-xs-6 wthree_contact_left_grid">
							<input type="text" name="Telephone" placeholder="Telephone" required="">
						</div>
						<div class="col-md-6 col-xs-6 wthree_contact_left_grid">
							<input type="text" name="Subject" placeholder="Subject" required="">
						</div>
						<div class="clearfix"> </div>
						<textarea name="Message" placeholder="Message..." required=""></textarea>
						<input type="submit" value="Submit">
						<input type="reset" value="Clear">
					</div>
				</form>
			</div>
		</div>
	</div>
	<!--map-->
	<div class="map">
		<iframe 	src="<?php echo $web_contactData->maplink; ?>"></iframe>
	</div>
	<!-- //map-->
 
  
