 <footer id="footer-section" class="footer-section ow-background">
 	<div class="fotter-bottom-area">
 		<div class="container">
 			<div class="row">
 				<div class="col-md-8 col-sm-8 col-xs-7">
 					<div class="fotter-text">
 						<div class="footer-bottom">
 							<p>
 								Copyright © 2019 All Rights Reserved by Need It Done.
 								Developed and Australia Business Hub
 								<a target="_blank" href="http://ausbusinesshub.com.au/">
 									ausbusinesshub
 								</a>
 							</p>
 						</div>
 					</div>
 				</div>
 				<div class="col-md-4 col-sm-4 col-xs-5">
 					<div class="fotter-sochel">
 						<ul>
 							<li><a href="#"><i class="fa fa-facebook" aria-hidden="true"></i></a></li>
 							<li><a href="#"><i class="fa fa-twitter" aria-hidden="true"></i></a></li>
 							<li><a href="#"><i class="fa fa-pinterest-p" aria-hidden="true"></i></a></li>
 						</ul>
 					</div>
 				</div>
 			</div>
 		</div>
 	</div>
 	<!-- container /- -->
 </footer>

 <script>
 	//Use the id of the form instead of #change
 	$('#change').change(function () {
 		//this is just getting the value that is selected
 		var title = $(this).val();
 		$('.modal-title').html(title);
 		$('.modal').modal('show');
 	});

 </script>
 <script src="<?php echo base_url('asset_aus_hub/');?>js/bootstrap-datepicker.min.js"></script>
 <script src="<?php echo base_url('asset_aus_hub/');?>js/plugins.js"></script>
 <script src="<?php echo base_url('asset_aus_hub/');?>js/main.js"></script>

 <link rel="stylesheet" href="<?php echo base_url('asset_aus_hub/');?>css/bootstrap-datepicker.min.css">
 </body>

 </html>
