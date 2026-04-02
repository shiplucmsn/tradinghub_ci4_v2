<div style="clear:both"></div>
<!-- business search  start  -->
<div class="col-md-12 searchmargin">
	<!-- The form -->
	<div class="col-md-8 col-md-offset-2 col-xs-12">
		<form class="example" action="">
			<input type="text" placeholder="What are you looking for ?" name="search">
			<button type="submit"><i class="fa fa-search"></i></button>
		</form>
	</div>
</div>
<div style="clear:both"></div>
<!-- business search  end  -->
<div class="container">
	<?php if (!empty($businessdata)) {
		$db = \Config\Database::connect();
		foreach ($businessdata as $view):
			$b_s_cat_id = $view->b_s_cat_id;

			$subcatData = $db->query("SELECT * FROM cld_business_sub_category where id =$b_s_cat_id")->getRow();
			//   echo "<pre>";
			//   print_r($view); 
			if (!empty($subcatData)) {
				$SubThumbnail = $subcatData->thumbnail;
			}
			?>
			<div class="col-md-12 well">
				<div class="col-md-7">
					<div class="businesslistcat">
						<a
							href="<?php echo base_url('business/businessdetails/') . $view->id; ?>"><?php echo $subcatData->sub_category_name; ?></a>
					</div>
					<div class="businesslistname">
						<a class="text-justify"
							href="<?php echo base_url('business/businessdetails/') . $view->id; ?>"><?php echo $view->cname; ?>
						</a>
					</div>
					<div class="businesslistlocation text-justify">
						<p> <i class="fa fa-map-marker" aria-hidden="true"></i> <?php echo $view->state ?></p>
					</div>
					<div class="col-md-4 businesslistimage">
						<?php if (!empty($view->cthumbnail)) { ?>
							<div class="businessthumbnail">
								<img class="thumnailimg" src="<?php echo base_url('uploads/images/business/' . $view->cthumbnail) ?>">
							</div>
						<?php } else { ?>
							<div class="businessthumbnail">
								<img class="thumnailimg"
									src="<?php echo base_url('uploads/images/business/thumbnail/' . $SubThumbnail) ?>">
							</div>
						<?php } ?>
					</div>
					<div class="col-md-8  businesslistdetails">
						<p class="text-justify" style="min-height: 70px;">
							<?php echo word_limiter(strip_tags($view->cshortdetails), 25) ?>

						</p>
						<div class="col-md-6 col-xs-12">
							<a class="btn btn-block  customMobile" href="tel:<?php echo $view->cmobile ?>"> <i
									class="fa fa-phone" aria-hidden="true"></i> <?php echo $view->cmobile ?> </a>
						</div>
						<div class="col-md-6 col-xs-12">
							<a class="btn  btn-block customMobile" target="_blank"
								href="<?php echo base_url('WebsiteTheme/index/' . $view->id) ?>"> <i class="fa fa-paper-plane"
									aria-hidden="true"></i> Visit Us </a>
						</div>
					</div>
				</div>
				<div class="col-md-4 text-justify">
					<?php if (!empty($view->cmap)) { ?>
						<?php echo $view->cmap; ?>


					<?php } else { ?>
						<iframe
							src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3310.70947879778!2d150.9977169147803!3d-33.92287602929795!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x6b12be7dfcbeb2f1%3A0xa9d7d9c48f5388dd!2sCMSN%20Network!5e0!3m2!1sen!2sbd!4v1606018085578!5m2!1sen!2sbd"
							frameborder="0" style="border:0;" allowfullscreen="" aria-hidden="false" tabindex="0"></iframe>

					<?php } ?>
				</div>
				<style>
					iframe {
						height: 200px !important;
						border: none !important;
						width: 100% !important;
					}
				</style>
				<div class="col-md-1" style="padding:0;">
					<div class="view">
						<div class="viewdetails">
							<br> <br> <br>
							<a href="<?php echo base_url('business/businessdetails/') . $view->id; ?>">View</a>
						</div>
					</div>
					<div class="mobileview">
						<a class="btn btn-primary btn-block btnview"
							href="<?php echo base_url('business/businessdetails/') . $view->id; ?>">View</a>
					</div>
				</div>

			</div>

		<?php endforeach;
	} ?>
	<div style="clear:both"></div>
	<div class="row pull-right">

		<?php echo $links ?>
	</div>
</div>




<style>
	.viewdetails {
		/* margin-top: 100px; */
		text-align: center;

	}

	.thumnailimg {
		height: 100px !important;
		width: 100% !important;
	}

	.view {
		background: #3d9ea0;
		min-height: 200px;
		cursor: pointer;

	}

	.view a {
		color: #fff;
	}

	.businesslistcat>a {
		font-family: NationalBold, 'Helvetica Neue', Helvetica, Arial, sans-serif;
		font-size: 14px;
		line-height: 24px;
		color: #807e80;
		text-transform: uppercase;
		margin-bottom: 12px;
	}

	form.example input[type=text] {
		padding: 22px;
		font-size: 17px;
		border-top: none;
		border-left: none;
		border-bottom: 1px solid #3d9ea0;
		float: left;
		width: 80%;
		background: #f1f1f1;
	}


	input[type=text] {
		background-color: yellow;
	}


	form.example button {
		float: left;
		width: 20%;
		padding: 22px;
		background: #3D9EA0;
		color: white;
		font-size: 17px;
		border: 1px solid grey;
		border-left: none;
		cursor: pointer;
	}

	form.example button:hover {
		background: #e72732;
	}

	form.example::after {
		content: "";
		clear: both;
		display: table;
	}

	::placeholder {
		color: #3D9EA0;
		opacity: 1;
		/* Firefox */
	}

	.btnview {
		background-color: #3d9ea0;
		border-color: #2e6da4;
		color: #fff !important;
		border: 1px solid;
	}

	@media screen and (max-width: 768px) {
		.view {
			display: none;
		}

		.btnview {
			display: block;
		}

		.thumnailimg {
			height: 100px !important;
			width: 200px !important;
		}


	}

	@media screen and (min-width: 768px) {

		.btnview {
			display: none;
		}

	}


	.businesslistname>a {
		font-family: NationalBold, 'Helvetica Neue', Helvetica, Arial, sans-serif;
		font-weight: 700;
		color: #3d9ea0;
		overflow: visible;
		font-size: 28px;
		line-height: 21px;
	}

	.searchmargin {
		padding-top: 100px;
		margin-bottom: 100px;
	}

	.customMobile {
		color: #3d9ea0 !important;
		background-color: #ffffff;
		border-color: #3d9ea0;
		text-align: center;
		font-size: 15px;
		font-weight: 600;
	}

	.customMobile:hover {
		color: #3d9ea0 !important;
		background-color: #ffffff;
		border-color: #3d9ea0;
		text-align: center;
		font-size: 15px;
		font-weight: 600;
	}

	.customMobile:hover {
		color: #ffffff !important;
		background-color: #3d9ea0;
		border-color: #3d9ea0;
		text-align: center;
		font-size: 13px;
		font-weight: 600;
	}
</style>