<?php
$db = \Config\Database::connect();  
    $uri3 = $this->uri->segment('3'); 
    $businessData =$db->query("SELECT * FROM cld_businesses where id =$uri3" )->getFirstRow(); 
 
    $subcatId=$businessData->b_s_cat_id;
    $subcatData =$db->query("SELECT * FROM cld_business_sub_category where id =$subcatId" )->getFirstRow();
    if(!empty($subcatData )){
      $SubThumbnail =	$subcatData->thumbnail; 
    }
   ?>
<footer>

	<!-- footer -->
	<section class="w3l-footer">
		<div class="w3l-footer-16-main py-5">
			<div class="container">
				<div class="row">
					<div class="col-lg-6 column">
						<div class="row">
							<div class="col-md-8 column">
								<h3>Contact</h3>
								<div class="ad-text-inf">
									<?php if(!empty($businessData->cthumbnail)){?>
									<a class="navbar-brand" href="<?php echo base_url('WebsiteTheme/index/'.$uri3)?>">
										<img style="width:138px; height:34px;" class="admin-logo"
											src="<?php echo base_url('uploads/images/business/'.$businessData->cthumbnail);?>"
											alt="<?php echo $businessData->cname; ?>">
									</a>
									<?php }else{?>
									<a class="navbar-brand" href="<?php echo base_url('WebsiteTheme/index/'.$uri3)?>">
										<img style="width:138px; height:34px;" class="admin-logo"
											src="<?php echo base_url('uploads/images/business/thumbnail/'.$SubThumbnail);?>"
											alt="<?php echo $businessData->cname; ?>">
									</a>
									<?php }?>

									<p> <span class="color-ubd">Address :</span>
										<?php if(!empty($uri3)){?>
										<?php echo $businessData->buildingname;?> 
										<?php echo $businessData->labelunit;?>
										<?php echo $businessData->streetnumber;?> <br>									
										<?php echo $businessData->streetname;?><br>									
										<?php echo $businessData->businesssuberb;?>									
										<?php echo $businessData->state;?>
										<?php echo $businessData->postcode;?>
										<br>
										<strong>ABN :</strong>&nbsp;<?php echo $businessData->abn;?><br>
										<strong>Phone :</strong>&nbsp;<?php echo $businessData->cmobile;?><br>
										<strong>Email:</strong>&nbsp;<?php echo $businessData->cemail;?>

										<?php }?>
									</p>
								</div>

							</div>
							<div class="col-md-4 column mt-md-0 mt-4">
								<h3>Company</h3>
								<ul class="footer-gd-16">
									<li><a href="<?php echo base_url('WebsiteTheme/index/'.$uri3)?>">Home</a></li>
									<li><a href="<?php echo base_url('WebsiteTheme/about/'.$uri3)?>">About Us</a></li>
									<li><a href="<?php echo base_url('WebsiteTheme/services/'.$uri3)?>">Services</a>
									</li>
									<!-- <li><a href="<?php echo base_url('WebsiteTheme/blog')?>">Blog</a></li> -->
									<li><a href="<?php echo base_url('WebsiteTheme/contact/'.$uri3)?>">Contact Us</a>
									</li>
								</ul>
							</div>
						</div>
					</div>
					<div class="col-lg-6 col-md-6 column column3 mt-lg-0 mt-5">
						<form class="form-horizontal Footermessageform" method="post">
							<div class="col-md-12">
								<div class="form-group">
									<label for="Name">Name</label>
									<input type="text" class="form-control" id="name" placeholder="Enter your Name">
								</div>
								<div class="form-group">
									<label for="Email">Email</label>
									<input type="email" class="form-control" id="email" placeholder="name@example.com">
								</div>
								<div class="form-group">
									<label for="Message">Message</label>
									<textarea class="form-control" id="message" rows="3"></textarea>
								</div>
								<button type="submit" class="btn btn-primary">Submit</button>
							</div>
						</form>
					</div>

				</div>

			</div>
		</div>

		<!-- move top -->
		<button onclick="topFunction()" id="movetop" title="Go to top">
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
		<script>
			$(function () {
				$('.navbar-toggler').click(function () {
					$('body').toggleClass('noscroll');
				})
			});
		</script>
	</section>
	<!-- //footer -->
</footer>


<script>
	// ********************************************************
	// *                      messageform                     *
	// ********************************************************
	$(".Footermessageform").submit(function (event) {

		axios({
				method: 'post',
				url: "<?php echo base_url('WebsiteTheme/messageformInsert'); ?>",
				data: new FormData(this),
			})
			.then(function (response) {
				// console.log(response); 

				toastr.success('Message Send successfully', {
					timeOut: 10000
				});
				// $("#example").ajax.reload();
				setTimeout(() => {
					location.reload();
				}, 1000);
				$("#messageform")[0].reset();




			});

		event.preventDefault();
	});
</script>

<!-- stats number counter-->
<script src="<?php echo base_url()?>web_asset/theme_deal/js/jquery.waypoints.min.js"></script>
<script src="<?php echo base_url()?>web_asset/theme_deal/js/jquery.countup.js"></script>
<script>
	$('.counter').countUp();
</script>
<!-- //stats number counter -->

<script src="<?php echo base_url()?>web_asset/theme_deal/js/jquery.magnific-popup.min.js"></script>
<script>
	$(document).ready(function () {
		$('.popup-with-zoom-anim').magnificPopup({
			type: 'inline',

			fixedContentPos: false,
			fixedBgPos: true,

			overflowY: 'auto',

			closeBtnInside: true,
			preloader: false,

			midClick: true,
			removalDelay: 300,
			mainClass: 'my-mfp-zoom-in'
		});

		$('.popup-with-move-anim').magnificPopup({
			type: 'inline',

			fixedContentPos: false,
			fixedBgPos: true,

			overflowY: 'auto',

			closeBtnInside: true,
			preloader: false,

			midClick: true,
			removalDelay: 300,
			mainClass: 'my-mfp-slide-bottom'
		});
	});
</script>

<script src="<?php echo base_url()?>web_asset/theme_deal/js/owl.carousel.js"></script>

<!-- testimonials for owlcarousel -->
<script>
	$(document).ready(function () {
		$('.owl-one').owlCarousel({
			loop: true,
			margin: 0,
			nav: false,
			responsiveClass: true,
			autoplay: false,
			autoplayTimeout: 5000,
			autoplaySpeed: 1000,
			autoplayHoverPause: false,
			responsive: {
				0: {
					items: 1,
					nav: false
				},
				480: {
					items: 1,
					nav: false
				},
				667: {
					items: 1,
					nav: false
				},
				1000: {
					items: 1,
					nav: false
				}
			}
		})
	})
</script>
<!-- //testimonials script for owlcarousel -->

<!-- for blog carousel slider -->
<script>
	$(document).ready(function () {
		$('.owl-two').owlCarousel({
			stagePadding: 20,
			margin: 15,
			nav: false,
			loop: false,
			responsive: {
				0: {
					items: 1
				},
				600: {
					items: 2
				},
				1000: {
					items: 3
				}
			}
		})
	})
</script>
<!-- //for blog carousel slider -->

<script>
	var lFollowX = 0,
		lFollowY = 0,
		x = 0,
		y = 0,
		friction = 1 / 30;

	function animate() {
		x += (lFollowX - x) * friction;
		y += (lFollowY - y) * friction;

		translate = 'translate(' + x + 'px, ' + y + 'px) scale(1.1)';

		$('.banner-image').css({
			'-webit-transform': translate,
			'-moz-transform': translate,
			'transform': translate
		});

		window.requestAnimationFrame(animate);
	}

	$(window).on('mousemove click', function (e) {

		var lMouseX = Math.max(-100, Math.min(100, $(window).width() / 2 - e.clientX));
		var lMouseY = Math.max(-100, Math.min(100, $(window).height() / 2 - e.clientY));
		lFollowX = (20 * lMouseX) / 100; // 100 : 12 = lMouxeX : lFollow
		lFollowY = (10 * lMouseY) / 100;

	});

	animate();
</script>

<!-- disable body scroll which navbar is in active -->
<script>
	$(function () {
		$('.navbar-toggler').click(function () {
			$('body').toggleClass('noscroll');
		})
	});
</script>
<!--/MENU-JS-->
<script>
	$(window).on("scroll", function () {
		var scroll = $(window).scrollTop();

		if (scroll >= 80) {
			$("#site-header").addClass("nav-fixed");
		} else {
			$("#site-header").removeClass("nav-fixed");
		}
	});

	//Main navigation Active Class Add Remove
	$(".navbar-toggler").on("click", function () {
		$("header").toggleClass("active");
	});
	$(document).on("ready", function () {
		if ($(window).width() > 991) {
			$("header").removeClass("active");
		}
		$(window).on("resize", function () {
			if ($(window).width() > 991) {
				$("header").removeClass("active");
			}
		});
	});
</script>
<!--//MENU-JS-->


</body>

</html>
