 
    <!-- footer start -->
    <footer>
        <div class="sub-footer darker-subfooter">
            <div class="container">
                <div class="row">
                    <div class="col-xl-6 col-md-6 col-sm-12">
                        <div class="footer-end">
                        <p><i class="fa fa-copyright" aria-hidden="true"></i> All Data Reserve in <a href="http://ecommrs.com/">ecommrs.com</a></p>
                        </div>
                    </div>
                    <div class="col-xl-6 col-md-6 col-sm-12">
                        <div class="payment-card-bottom">
                            <ul>
                                <li>
                                    <a href="#"><img src="<?php echo base_url();?>multikart/assets/images/icon/visa.png" alt=""></a>
                                </li>
                                <li>
                                    <a href="#"><img src="<?php echo base_url();?>multikart/assets/images/icon/mastercard.png" alt=""></a>
                                </li>
                                <li>
                                    <a href="#"><img src="<?php echo base_url();?>multikart/assets/images/icon/paypal.png" alt=""></a>
                                </li>
                                <li>
                                    <a href="#"><img src="<?php echo base_url();?>multikart/assets/images/icon/american-express.png" alt=""></a>
                                </li>
                                <li>
                                    <a href="#"><img src="<?php echo base_url();?>multikart/assets/images/icon/discover.png" alt=""></a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>
    <!-- footer end -->


    <!--modal popup start-->
    <div class="modal fade bd-example-modal-lg theme-modal" id="exampleModal" tabindex="-1" role="dialog"
        aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-body modal1">
                    <div class="container-fluid p-0">
                        <div class="row">
                            <div class="col-12">
                                <div class="modal-bg">
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                            aria-hidden="true">&times;</span></button>
                                    <div class="offer-content"> <img src="<?php echo base_url();?>multikart/assets/images/Offer-banner.png"
                                            class="img-fluid blur-up lazyload" alt="">
                                        <h2>newsletter</h2>
                                        <form
                                            action="https://pixelstrap.us19.list-manage.com/subscribe/post?u=5a128856334b598b395f1fc9b&amp;id=082f74cbda"
                                            class="auth-form needs-validation" method="post"
                                            id="mc-embedded-subscribe-form" name="mc-embedded-subscribe-form"
                                            target="_blank">
                                            <div class="form-group mx-sm-3">
                                                <input type="text" class="form-control" name="EMAIL" id="mce-EMAIL"
                                                    placeholder="Enter your email" required="required">
                                                <button type="submit" class="btn btn-solid"
                                                    id="mc-submit">subscribe</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--modal popup end-->

 <!-- theme setting -->
 <div id="setting_box" class="setting-box">
		<a href="javascript:void(0)" class="overlay" onclick="closeSetting()"></a>
		<div class="setting_box_body">
			
			<div class="setting-body">
			 
				<div class="setting-contant">
					<ul class="color-box">
						<li>
							<input id="ColorPicker1" type="color" value="#ff4c3b" name="Background">
							<span>theme deafult color</span>
						</li>
					</ul>
				</div>
			</div>
		</div>
	</div>
	<!-- theme setting -->

    <!-- tap to top start -->
    <div class="tap-top">
        <div><i class="fa fa-angle-double-up"></i></div>
    </div>
    <!-- tap to top end -->


    <!-- latest jquery-->
    <script src="<?php echo base_url();?>multikart/assets/js/jquery-3.3.1.min.js"></script>

    <!-- menu js-->
    <script src="<?php echo base_url();?>multikart/assets/js/menu.js"></script>

    <!-- lazyload js-->
    <script src="<?php echo base_url();?>multikart/assets/js/lazysizes.min.js"></script>

    <!-- popper js-->
    <script src="<?php echo base_url();?>multikart/assets/js/popper.min.js"></script>

    <!-- slick js-->
    <script src="<?php echo base_url();?>multikart/assets/js/slick.js"></script>

    <!-- Bootstrap js-->
    <script src="<?php echo base_url();?>multikart/assets/js/bootstrap.js"></script>

    <!-- Bootstrap Notification js-->
    <script src="<?php echo base_url();?>multikart/assets/js/bootstrap-notify.min.js"></script>

    <!-- Theme js-->
    <script src="<?php echo base_url();?>multikart/assets/js/script.js"></script>

    <script>
        $(window).on('load', function () {
            $('#exampleModal').modal('show');
        });
        function openSearch() {
            document.getElementById("search-overlay").style.display = "block";
        }

        function closeSearch() {
            document.getElementById("search-overlay").style.display = "none";
        }
    </script>

</body>

</html>
