<div class="frontend_content">
	<div class="slider-page"></div>

	<div class="col-md-12 col-xs-12 text-justify" style="margin:0;padding:0;">
		<div class="bussinessbackground">
			<div class="col-md-6 col-xs-12 bussinessfirst">
				<div class="col-xs-12 bussinessname">
					<span>Hey There, We are</span>
					<p><?php echo $businessdata->cname; ?></p>
				</div>
				<div class="col-xs-12">
					<div Class="text-right" style="margin-top:75px">
						<p style="color:white;  ">
							<span style="font-size:15px">
								<i class="fa fa-clock-o clock" aria-hidden="true"></i>
								<?php echo $businessdata->startingday; ?> To <?php echo $businessdata->closingday; ?>
								<br />
							</span>
							<span style="font-size: 12px;"> <?php echo $businessdata->startingtime; ?> To
								<?php echo $businessdata->closingtime; ?></span>
						</p>
					</div>
				</div>
			</div>
			<div class="col-md-6 col-xs-12" style="background: #100c0c80; height: 100%;">
				<!-- -------------------- start change background option ------------------->
				<?php 
					$customerid =  session()->get('id');
					if($businessdata->log_id == $customerid){
                ?>
				<p class="pull-right hovaercolor " data-toggle="modal" data-target="#myModal"><span
						class="glyphicon glyphicon-edit" aria-hidden="true"></span> Change</p>
				<style>
					.hovaercolor:hover {
						color: white;
						cursor: pointer;
					}

				</style>

				<!-- Modal -->
				<div class="modal fade" id="myModal" role="dialog" style=" margin-top: 7%; z-index: 199999;">
					<div class="modal-dialog modal-md">
						<form method="post"
							action="<?php echo base_url('backgroundimage/change/'.$businessdata->id); ?>"
							enctype="multipart/form-data" class="form-horizontal" role="form">
							<div class="modal-content">
								<div class="modal-header">
									<button type="button" class="close" data-dismiss="modal">&times;</button>
									<h4 class="modal-title">Change Background</h4>
								</div>
								<div class="modal-body">
									<div class="form-group">
										<div class="col-md-12">
											<img src="<?php echo base_url('/uploads/business/background/'.$businessdata->cbackgroundimage)?>"
												alt="<?php echo $businessdata->cbackgroundimage; ?>"
												class="img-thumbnail" style="width:100px;" />
											<input type="file" class="form-control" name="cbackgroundimage" required />

										</div>
									</div>
									<div class="form-group">
										<div class="col-md-12">
											<button type="submit" class="btn btn-primary"><span
													class="glyphicon glyphicon-edit" aria-hidden="true"></span> Change
												Background</button>
										</div>
									</div>
								</div>

							</div>
						</form>
					</div>
				</div>
				<?php } ?>
				<!-- ---------------------end  change background option ------------->

				<div class="bussinesscat">
					<br />
					<a href=""><?php echo $businessdata->category_name; ?></a>

				</div>
				<div class="bussinesmobile col-xs-12 ">
					<a href="tel:  <?php echo $businessdata->cmobile ?>"> <i class="fa fa-phone" aria-hidden="true"></i> <?php echo
                        $businessdata->cmobile; ?> </a>
				</div>
				<div class="bussinesopenlocation col-xs-12 ">
					<br />
					<br />
					<p><i class="fa fa-map-marker" aria-hidden="true"></i> <?php echo $businessdata->businesssuberb; ?>
						, <?php echo
                        $businessdata->state; ?> </p>
					<a href="<?php //echo url($businessdata->cmap) ?>" target="_blank">View map</a>
				</div>
			</div>
		</div>
	</div>
	<div class="col-md-12 col-xs-12 businesstab">
		<div class="col-md-3"></div>
		<div class="col-md-9  businesspadding">
			<ul class="nav nav-tabs">
				<li class="active"><a data-toggle="tab" href="#1_about">About</a></li>
				<li><a data-toggle="tab" href="#2_service">Services</a></li>
				<li><a data-toggle="tab" href="#3_clients">Our Clients</a></li>
				<li><a data-toggle="tab" href="#4_gallery">Gallery</a></li>
				<li><a data-toggle="tab" href="#5_expert">Our Expert</a></li>				 
				<li><a data-toggle="tab" href="#6_contact">Contact</a></li>
				<li><a target="_blank" class="btn btn-primary commoncolor" href="<?php echo base_url('WebsiteTheme/index/'.$bus_id);?>" style="color:#fff">Visit Us</a></li>
			</ul>
		</div>
		<div class="col-md-1"></div>
		<div class="col-md-10  col-xs-12">
			<div class="tab-content">			  
				<div id="1_about" class="tab-pane fade in active" style="min-height:400px">
					<?php if(!empty($aboutData)){?>
					<div class="col-md-12 col-xs-12">
						<div class="col-md-5">						
							<h4 class="w3pvt-title"><?php  echo $aboutData->title;?> </h4>
							<span class="sub-title"><?php   echo $aboutData->subtitle;?></span>
							<p><?php   echo $aboutData->details;?></p>
						</div>
						<div class="col-md-7">
							<div>
								<img src="<?php echo base_url('uploads/images/website/'.$aboutData->image); ?>"
									style="height:300px;width:100%" alt="Los Angeles">
							</div>
						</div>
					</div>
					<?php }else{?>
					<div class="col-md-12 col-xs-12">
						<div class="col-md-5">
						
							<h4 class="w3pvt-title"><?php  echo $firstShortAbout;?> </h4> 
							<p><?php   echo $firstAbout;?></p>

						</div>
						<div class="col-md-7">
							<div>
								<img src="<?php echo base_url('uploads/images/business/backgroundImage/'.$subBackgroundImage); ?>"
									style="height:300px;width:100%" alt="Los Angeles">
							</div>
						</div>
					</div>
					<?php }?>
				</div>
				<div id="2_service" class="tab-pane fade"  style="min-height:400px">
					<?php  if(!empty($serviceData)){  foreach($serviceData as $value){?>
					<div class="col-md-6">
						<div class="img-grid">
							<?php if(!empty($value->image)){?>
							<div class="Portfolio-grid1">
								<a href="#0">
									<img src="<?php echo base_url('uploads/images/website/'.$value->image); ?>"
										style="height:130px;width:30%;" alt="Promotion Service" class="img-fluid">
								</a>
							</div>
							<?php }else{?>
								<div class="Portfolio-grid1">
								<a href="#0">
									<img src="<?php echo base_url('asset/images/design/services/service.jpg');?>"
										style="height:130px;width:30%;" alt="Promotion Service" class="img-fluid">
								</a>
							</div>
							<?php }?>
							<div class="port-desc text-center">
								<h2 class="main-title-w3pvt text-justify"><?php echo $value->title;?> </h2>
								<p><?php echo $value->details;?> </p>

							</div>
						</div>
					</div>
					<?php }}else{?>
							<h1 class="text-center">No Found Services</h1>
					<?php }?>
				</div>
				<div id="3_clients" class="tab-pane fade" style="min-height:400px">
					<div class="row no-gutters clients-wrap clearfix wow fadeInUp"
						style="visibility: visible; animation-name: fadeInUp;">
						<?php if($clientData){ foreach($clientData as $value){?>
						<div class="col-lg-3 col-md-4 col-xs-6">
							<div class="client-logo">
								<img src="<?php echo base_url('uploads/images/website/'.$value->image); ?>"
									class="img-fluid" alt="<?php echo $value->title;?>"> </div>
						</div>
						<?php }}else{?>
							<div class="col-lg-6 col-md-6 col-xs-6">
								<div class="">
									<img src="<?php echo base_url('asset/images/client/1.jpg'); ?>" style="height:300px" class="img-fluid" alt="">
								</div>
							</div>
							<div class="col-lg-6 col-md-6 col-xs-6">
								<div class="">
									<img src="<?php echo base_url('asset/images/client/2.jpg'); ?>" class="img-fluid" style="height:300px" alt="">
								</div>
							</div>
						<?php }?>
					</div>
				</div>
				<div id="4_gallery" class="tab-pane fade" style="min-height:400px">
				 <?php if(!empty($galleryData)){?>
				
					<div id="carousel">
						<figure id="spinner" 	style="-webkit-transform: rotateY(45deg); -moz-transform: rotateY(45deg); transform: rotateY(45deg);">
						
						<?php  foreach($galleryData as $value){?>
							<img src="<?php echo base_url('uploads/images/website/'.$value->image); ?>" alt="" style="height:350px">
							<?php }?>							
						</figure>
					</div>				
					<span style="float:left" class="ss-icon" onclick="galleryspin('-')">&lt;</span>
					<span style="float:right" class="ss-icon" onclick="galleryspin('')">&gt;</span>
					<?php }else{?>
					  <?php  $subGallerySlice= explode(',',$subGallery); ?>
						<div id="carousel">
							<figure id="spinner" 	style="-webkit-transform: rotateY(45deg); -moz-transform: rotateY(45deg); transform: rotateY(45deg);">
							
								<?php  foreach($subGallerySlice as $value){?>
								<img src="<?php echo base_url('uploads/images/business/gallery/'.$value); ?>" alt="" style="height:350px">
								<?php }?>							
							</figure>
						</div>				
						<span style="float:left" class="ss-icon" onclick="galleryspin('-')">&lt;</span>
						<span style="float:right" class="ss-icon" onclick="galleryspin('')">&gt;</span>
					<?php }?>
				</div>
				<div id="5_expert" class="tab-pane fade" style="min-height:400px">
					<?php if(!empty($expertData)){ foreach($expertData as $value){?>
					<div class="col-md-4 col-sm-6">
						<div class="box13">
							<img src="<?php echo base_url('uploads/images/website/'.$value->image); ?>"
								style="" class="img-fluid" alt="">
							<div class="box-content">
								<h3 class="title"><?php echo $value->title;?></h3>
								<span class="post"><?php echo $value->designation;?></span>

							</div>
						</div>
					</div>
					<?php }}else{?>
						<div class="col-md-4 col-sm-6">
							<div class="box13">
								<img src="<?php echo base_url('asset/images/expert/1.jpg'); ?>"
									style="" class="img-fluid" alt="">
								<div class="box-content">
									<h3 class="title"> </h3>
									<span class="post"></span>

								</div>
							</div>
						</div> 
						<div class="col-md-4 col-sm-6">
							<div class="box13">
								<img src="<?php echo base_url('asset/images/expert/2.png'); ?>"
									style="" class="img-fluid" alt="">
								<div class="box-content">
									<h3 class="title"> </h3>
									<span class="post"></span>

								</div>
							</div>
						</div> 
					<?php }?>
				</div>
				<div id="6_contact" class="tab-pane fade" style="min-height:400px">
					<section class="contact-wthree align-w3" id="contact">
						<div class="container">
							<div class="wthree_pvt_title text-center">
								<h4 class="w3pvt-title">contact us </h4>
							</div> 
							<div class="row mt-4">
								<div class="col-lg-7">
									<h5 class="cont-form">send us a note</h5>
									<div class="contact-form-wthreelayouts">
										<form id="messageform" method="post" class="register-wthree">
										<input class="form-control" type="hidden" name="busi_id" value="<?php echo $bus_id?>">
											<div class="form-group">
												<label>
													Your Name
												</label>
												<input class="form-control" type="text" placeholder="Johnson"
													name="name" required="">
											</div>
											<div class="form-group">
												<label>
													Mobile
												</label>
												<input class="form-control" type="text" placeholder="xxxx xxxxx"
													name="mobile" required="">
											</div>
											<div class="form-group">
												<label>
													Email
												</label>
												<input class="form-control" type="email" placeholder="example@email.com"
													name="email" required="">
											</div>
											<div class="form-group">
												<label>
													Your message
												</label>
												<textarea placeholder="Type your message here" class="form-control"
													name="message"></textarea>
											</div>
											<div class="form-group mb-0">
												<button type="submit"
													class="btn btn-w3layouts btn-block  bg-theme text-wh w-100 font-weight-bold text-uppercase">Send</button>
											</div>
										</form>
									</div>
								</div>
								<?php if($contactData){?>
								<div class="col-lg-5 text-center">
									<h5 class="cont-form">get in touch</h5>
									<div class="row flex-column">
										<div class="contact-w3">
											<span class="fa fa-envelope-open  mb-3"></span>
											<div class="d-flex flex-column"> 
													<?php echo $contactData->buildingname;?> 
													<?php echo $contactData->labelunit;?>
													<?php echo $contactData->streetnumber;?>	<br>
													<?php echo $contactData->postcode;?>
													<?php echo $contactData->streetname;?>	<br>
													<?php echo $contactData->businesssuberb;?>
													<?php echo $contactData->state;?> 
													<br>
													<strong>ABN :</strong>&nbsp;<?php echo $contactData->abn;?><br>
													<strong>Phone :</strong>&nbsp;<?php echo $contactData->cmobile;?><br>
													<strong>Email:</strong>&nbsp;<?php echo $contactData->cemail;?>													 
												</p>
											</div>
										</div>
									</div>
								</div>
								<?php }?>
							</div>							
							<div class="mx-auto text-center">
								<?php if($contactData->cmap){ ?>
									 <?php echo $contactData->cmap;?> 
								<?php }else{?>
									<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3310.70947879778!2d150.9977169147803!3d-33.92287602929795!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x6b12be7dfcbeb2f1%3A0xa9d7d9c48f5388dd!2sCMSN%20Network!5e0!3m2!1sen!2sbd!4v1606018085578!5m2!1sen!2sbd" 
					  frameborder="0" style="border:0;" allowfullscreen="" aria-hidden="false" tabindex="0"></iframe>
					

								<?php }?>

							</div>
						</div>
					</section>
				</div>


			</div>
		</div>
	</div>


</div>
<div style="clear:both"></div>
<script>
	// ********************************************************
	// *                      messageform                     *
	// ********************************************************
	$("#messageform").submit(function (event) {
	 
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

 
<style>
 
	.nav-tabs>li>a:hover {
		border-color: #3d9ea0;
	}
	.nav>li>a:focus, .nav>li>a:hover {
		text-decoration: none;
		background-color: #3d9ea0;
		color:#fff;
	}
	.bussinessbackground {
		<?php if(!empty($businessdata->cbackgroundimage)){?>
			background-image: url("<?php echo base_url('uploads/images/business/'.$businessdata->cbackgroundimage); ?>");
		<?php }else{?>
			background-image: url("<?php echo base_url('uploads/images/business/backgroundImage/'.$subBackgroundImage); ?>");
		<?php }?>
		background-color: #cccccc;
		height: 380px;
		width: 100%;
		padding: 0;
		margin: 0;
		background-position: center;
		background-repeat: no-repeat;
		background-size: cover;
		position: relative;
	}

	.thumbnail {
		min-height: 435px;
	}

	.w3pvt-title {
		color: #0083ff;
		text-transform: capitalize;
		font-size: 2.3em;
		font-weight: 600;
		text-shadow: 1px 1px 1px #969696;
	}

	.sub-title {
		text-transform: capitalize;
		font-size: 1em;
		color: #333;
	}

	.clients-wrap {
		border-top: 1px solid #d6eaff;
		border-left: 1px solid #d6eaff;
		margin-bottom: 30px;
	}

	.client-logo {
		padding: 38px;
		display: -webkit-box;
		display: -webkit-flex;
		display: -ms-flexbox;
		display: flex;
		-webkit-box-pack: center;
		-webkit-justify-content: center;
		-ms-flex-pack: center;
		justify-content: center;
		-webkit-box-align: center;
		-webkit-align-items: center;
		-ms-flex-align: center;
		align-items: center;
		border-right: 1px solid #d6eaff;
		border-bottom: 1px solid #d6eaff;
		overflow: hidden;
		background: #fff;
		height: 160px;
	}

	#contact iframe {
		width: 100%;
		border: 3px solid #0083ff;
		padding: 1vw;
		min-height: 500px;
	}

	.contact-w3 {
		background: #eee;
		padding: 2em 1em;
	}

	.contact-w3 span {
		color: #00f2aa;
		font-size: 1.2em;
		display: inline-block;
		vertical-align: middle;
		background: #fff;
		width: 50px;
		height: 50px;
		line-height: 50px;
		-webkit-box-shadow: 5px 10px 10px 0px rgba(216, 216, 216, 0.78);
		-moz-box-shadow: 5px 10px 10px 0px rgba(216, 216, 216, 0.78);
		box-shadow: 5px 10px 10px 0px rgba(216, 216, 216, 0.78);
		/* border-radius: 8% 37% 5% 26%; */
		/* border: 1px solid #fff; */
		text-align: center;
	}

	.font-weight-bold {
		font-weight: 700 !important;
	}

	.bg-theme {
		background: #00f2aa;
		color: #fff;
	}

	form.register-wthree .form-control {
		padding: 15px 20px;
		border: 1px solid #dbdde2;
		border-radius: 0;
		-webkit-box-shadow: 2px 8px 10px 0px rgba(50, 46, 46, 0.23);
		-moz-box-shadow: 2px 8px 10px 0px rgba(50, 46, 46, 0.23);
		box-shadow: 2px 8px 10px 0px rgba(50, 46, 46, 0.23);
		letter-spacing: 1px;
	}

	.contact-form-wthreelayouts {
		padding: 2em;
		border: 20px solid #eee;
		border-radius: 20px;
	}

	h5.cont-form {
		margin: 1em 0;
		text-align: center;
		text-transform: capitalize;
		font-size: 1.7em;
		font-family: 'Lato', sans-serif;
		color: #0083ff;
		font-weight: 600;
	}

	h4.w3pvt-title {
		color: #0083ff;
		text-transform: capitalize;
		font-size: 2.3em;
		font-weight: 600;
		text-shadow: 1px 1px 1px #969696;
	}

	div#carousel {
		perspective: 1200px;
		background: #100000;
		padding: 10%;
		font-size: 0;
		margin-bottom: 3rem;
		overflow: hidden;
	}

	figure#spinner {
		transform-style: preserve-3d;
		height: 300px;
		transform-origin: 50% 50% -500px;
		transition: 1s;
	}

	figure#spinner img {
		width: 40%;
		max-width: 425px;
		position: absolute;
		left: 30%;
		transform-origin: 50% 50% -500px;
		outline: 1px solid transparent;
	}

	figure#spinner img:nth-child(1) {
		transform: rotateY(0deg);
	}

	figure#spinner img:nth-child(2) {
		transform: rotateY(-45deg);
	}

	figure#spinner img:nth-child(3) {
		transform: rotateY(-90deg);
	}

	figure#spinner img:nth-child(4) {
		transform: rotateY(-135deg);
	}

	figure#spinner img:nth-child(5) {
		transform: rotateY(-180deg);
	}

	figure#spinner img:nth-child(6) {
		transform: rotateY(-225deg);
	}

	figure#spinner img:nth-child(7) {
		transform: rotateY(-270deg);
	}

	figure#spinner img:nth-child(8) {
		transform: rotateY(-315deg);
	}

	div#carousel~span {
		color: #fff;
		margin: 5%;
		display: inline-block;
		text-decoration: none;
		font-size: 2rem;
		transition: 0.6s color;
		position: relative;
		margin-top: -6rem;
		border-bottom: none;
		line-height: 0;
	}

	div#carousel~span:hover {
		color: #888;
		cursor: pointer;
	}

	.card {
		position: relative;
		display: -webkit-box;
		display: -ms-flexbox;
		display: flex;
		-webkit-box-orient: vertical;
		-webkit-box-direction: normal;
		-ms-flex-direction: column;
		flex-direction: column;
		min-width: 0;
		word-wrap: break-word;
		background-color: #fff;
		background-clip: border-box;
		border: 1px solid rgba(0, 0, 0, 0.125);
		border-radius: 0.25rem;
	}

	.card-header {
		padding: 0.75rem 1.25rem;
		margin-bottom: 0;
		background-color: rgba(0, 0, 0, 0.03);
		border-bottom: 1px solid rgba(0, 0, 0, 0.125);
	}

	.card-img-bottom {
		width: 100%;
		border-bottom-right-radius: calc(0.25rem - 1px);
		border-bottom-left-radius: calc(0.25rem - 1px);
	}

	.card-body {
		background: #eae9ea;
	}

	.font-weight-bold {
		font-weight: 700 !important;
	}

	.card-title {
		margin-bottom: 0.75rem;
	}

	h5.blog-title a {
		font-size: 0.9em;
		text-transform: capitalize;
		color: #333;
		font-weight: 600;
		display: block;
	}

	a.blog_link {
		display: inline-block;
		color: #0083ff;
		margin-top: 1em;
		font-weight: 600;
		background: #fff;
		padding: 4px 18px;
	}
	.box13{
		height:300px;
	}

</style>

<script>
	var angle = 0;

	function galleryspin(sign) {
		spinner = document.querySelector("#spinner");
		if (!sign) {
			angle = angle + 45;
		} else {
			angle = angle - 45;
		}
		spinner.setAttribute("style", "-webkit-transform: rotateY(" + angle + "deg); -moz-transform: rotateY(" + angle +
			"deg); transform: rotateY(" + angle + "deg);");
	}



</script>
