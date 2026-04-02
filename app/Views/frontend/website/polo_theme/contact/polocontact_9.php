 

 <!-- banner -->
 <div class="banner">
 	<h2>Contact Us</h2>
 	<p><a href="">Home »</a> Contact us </p>
 </div>
 <!--//banner -->


 <!-- contact -->
 <section class="contact" id="contact">
 	<div class="container">
 		<div class="contact-heading">
 			<h3 class="heading">Contact us</h3>
 		</div>
 		<div class="contact-grids">
 			<div class=" col-md-5 contact-form">
 				<h4 class="heading">Get In Touch</h4>
 				<form  id="messageform" method="post">
 					<input type="text"  name="name" id="name" placeholder="Full Name" required="" />
 					<input type="email" name="email" id="email" placeholder="Your Mail" required="" />
 				 
 					<textarea placeholder="Message" name="message" id="message" required=""></textarea>
 					<div class="submit1">
 						<input type="submit" value="sent">
 					</div>
 				</form>
 			</div>
 			<div class=" col-md-7 map">
 				<iframe
 					src="<?php echo $web_contactData->maplink; ?>"></iframe>
 				<div class="col-md-4 contact-grid1">
 					<i class="fa fa-map-marker" aria-hidden="true"></i>
 					<div class="contact-right">
 						<p>Address</p>
						 <?php echo $web_contactData->address1; ?>
 					</div>
 				</div>
 				<div class="col-md-4 contact-grid1">
 					<i class="fa fa-phone" aria-hidden="true"></i>
 					<div class="contact-right">
 						<p>Address</p>
						 <?php echo $web_contactData->address2; ?>
 					</div>
 				</div>
 				<div class="col-md-4 contact-grid1">
 				 
 				</div>
 				<div class="clearfix"></div>
 			</div>
 		</div>
 	</div>
 </section>
 <!-- //contact -->


 
