 <!-- site footer -->
 <footer id="site-footer">
 	<div class="top-footer">
 		<div class="container my-md-5 my-4">
 			<div class="row">
 				<div class="col-lg-8">
 					<div class="footer-logo mb-3">
 						<a href="<?php echo base_url('/')?>">
							<img width="138" style="width:138px; height:34px;" height="34" class="admin-logo"
							src="<?php echo base_url('uploads/images/website/'.$wlogo);?>" alt="<?php echo $title;?>">
 						</a>
 					</div>
 					<div>
 						<p class=""><?php echo $wdetails;?></p>
 					</div>
 				</div>
 				<!-- Quick Links -->
 				<div class="col-lg-4 col-md-4 mt-lg-0 mt-5">
 					<h4 class="footer-title">Quick Links</h4>
 					<ul class="footer-list">
 						<li><a href="<?php echo base_url('WebsiteTheme/about')?>"> About company</a></li>
 						<li><a href="<?php echo base_url('WebsiteTheme/services')?>"> Explore services</a></li>
 						<li><a href="<?php echo base_url('WebsiteTheme/services')?>"> How does we Work?</a></li>
 						<li><a href="<?php echo base_url('WebsiteTheme/project')?>"> View projects</a></li>
 					</ul>
 				</div>
 				 
 			</div>
 		</div>
 	</div>
 	<div class="bottom-footer">
 		<div class="container">
 			<div class="row">
 				<div class="col-lg-8 text-lg-left text-center mb-lg-0 mb-3">
					<p class="copyright">© <?php echo date('Y')?> Ecommrs. All rights reserved | Design by
						<a href="https://ecommrs.com/" target="_blank">Ecommrs </a>
					</p>
				 </div>
				 
 				<div class="col-lg-4 align-center text-lg-right text-center">
 					<a href="<?php echo $fbook;?>" class="social-item"><span class="fa fa-facebook-f"></span></a>
 					<a href="<?php echo $twtr;?>" class="social-item"><span class="fa fa-twitter"></span></a>
 					<a href="<?php echo $linked;?>" class="social-item"><span class="fa fa-linkedin"></span></a>
 				</div>
 			</div>
 		</div>
 	</div>
 </footer>
 <!-- //site footer -->

 <!-- move top -->
 <button onclick="topFunction()" id="movetop" class="bg-primary" title="Go to top">
 	<span class="fa fa-angle-up"></span>
 </button>

 <script>
 	// When the user scrolls down 20px from the top of the document, show the button
 	window.onscroll = function () {
 		scrollFunction()
 	};

 	function scrollFunction() {
 		if (document.body.scrollTop > 20 || document.documentElement.scrollTop > 20) {
 			document.getElementById("movetop").style.display = "block";
 		} else {
 			document.getElementById("movetop").style.display = "none";
 		}
 	}
 	// When the user clicks on the button, scroll to the top of the document
 	function topFunction() {
 		document.body.scrollTop = 0;
 		document.documentElement.scrollTop = 0;
 	}

 </script>
 <!-- //move top --> 

 <!-- libhtbox -->
 <script src="<?php echo base_url()?>web_asset/theme_capative/js/lightbox-plus-jquery.min.js"></script>

 <!-- particles -->
 <script src='<?php echo base_url()?>web_asset/theme_capative/js/particles.min.js'></script>
 <script src="<?php echo base_url()?>web_asset/theme_capative/js/script.js"></script>
 <!-- //particles -->

 <!-- owl carousel -->
 <script src="<?php echo base_url()?>web_asset/theme_capative/js/owl.carousel.js"></script>
 <script>
 	$(document).ready(function () {
 		var owl = $('.owl-carousel');
 		owl.owlCarousel({
 			margin: 10,
 			nav: true,
 			loop: false,
 			responsive: {
 				0: {
 					items: 1
 				},
 				767: {
 					items: 2
 				},
 				1000: {
 					items: 3
 				}
 			}
 		})
 	})

 </script>

 <!-- disable body scroll which navbar is in active -->
 <script>
 	$(function () {
 		$('.navbar-toggler').click(function () {
 			$('body').toggleClass('noscroll');
 		})
 	});

 </script>
 <!-- disable body scroll which navbar is in active -->
 

 </body>

 </html>
