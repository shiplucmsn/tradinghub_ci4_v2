 
    <!--footer-->
    <footer class="footer-light pet-layout-footer">
        <div class="white-layout">
            <div class="container">
                <section class="small-section">
                    <div class="row footer-theme2">
                        <div class="col">
                            <div class="footer-link link-white">
                                <div class="footer-brand-logo">
                                    <a href="#">
                                    <img  style="height:60px;"	src="<?php  echo base_url('uploads/images/company/'.Companydata()->logo);?>" alt="<?php echo Companydata()->company_name; ?>">
                                    </a>
                                </div>
                                <div class="social-white">
                                    <ul>
                                        <li>
                                            <a href="#"><i class="fa fa-facebook" aria-hidden="true"></i></a>
                                        </li>
                                        <li>
                                            <a href="#"><i class="fa fa-google-plus" aria-hidden="true"></i></a>
                                        </li>
                                        <li>
                                            <a href="#"><i class="fa fa-twitter" aria-hidden="true"></i></a>
                                        </li>
                                        <li>
                                            <a href="#"><i class="fa fa-instagram" aria-hidden="true"></i></a>
                                        </li>
                                        <li>
                                            <a href="#"><i class="fa fa-rss" aria-hidden="true"></i></a>
                                        </li>
                                    </ul>
                                </div>
                                <div class="footer-title footer-mobile-title">
                                    <h4>my account</h4>
                                </div>
                                <div class="footer-contant">
                                    <ul>
                                        <li><a href="#">mens</a></li>
                                        <li><a href="#">womens</a></li>
                                        <li><a href="#">clothing</a></li>
                                        <li><a href="#">accessories</a></li>
                                        <li><a href="#">featured</a></li>
                                        <li><a href="#">service</a></li>
                                        <li><a href="#">cart</a></li>
                                        <li><a href="#">my order</a></li>
                                        <li><a href="#">FAQ</a></li>
                                        <li><a href="#">new product</a></li>
                                        <li><a href="#">featured product</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </div>
        <div class="sub-footer black-subfooter ">
            <div class="container">
                <div class="row ">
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
       

        function openSearch() {
            document.getElementById("search-overlay").style.display = "block";
        }

        function closeSearch() {
            document.getElementById("search-overlay").style.display = "none";
        }
    </script>
</body>

</html>
 
