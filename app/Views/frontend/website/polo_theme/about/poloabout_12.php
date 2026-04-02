 

 <!-- about breadcrumb -->
 <section class="w3l-about-breadcrumb text-left">
 	<div class="breadcrumb-bg breadcrumb-bg-about py-sm-5 py-4">
 		<div class="container grid-breadcrumb py-2">
 			<h2 class="title-big">About Us</h2>
 			<ul class="breadcrumbs-custom-path mt-md-2">
 				<li><a href="<?php  echo base_url('/')?>">Home</a></li>
 				<li class="active"><span class="fa fa-arrow-right mx-2" aria-hidden="true"></span> About Us </li>
 			</ul>
 		</div>
 	</div>
 </section>
 <!-- //about breadcrumb -->
 <!-- /content-6-->
 <section class="w3l-content-6" id="about">
 	<!-- /content-6-main-->
 	<div class="content-6-mian py-5">
 		<div class="container py-lg-5 py-md-4">
 			<div class="content-info-in row">
 				<div class="content-gd col-lg-6 pr-lg-4">
 					<div class="title-content text-left mb-sm-4 mb-3">
 						<h3 class="title-small">Who We Are</h3>
 						<h3 class="title-big "><?php echo $wtitle; ?></h3>
 					</div>
 					<h4 class="mb-sm-4 mb-3"><?php echo $wsubtitle; ?></h4>
 					<p> <?php echo $wdetails; ?></p>
 				</div>
 				<div class="content-gd col-lg-6 pl-lg-4 pl-lg-5 mt-lg-0 mt-md-5 mt-4">
 					<img src="<?php echo base_url('uploads/images/website/'.$wimage);?>" alt="about"
 						class="radius-image img-fluid">
 				</div>
 			</div>
 		</div>
 </section>
 <!-- //content-6-->
 <section class="w3l-specification-6 py-5">
 	<!-- /specification-6-->
 	<div class="specification-6-mian py-lg-5 py-md-4">
 		<div class="container">
 			<div class="align-counter-6-inf-cols row">
 				<div class="counter-6-inf-left col-lg-6">
 					<h3 class="title-big"><?php echo $web_serviceDataDealBackground->title?></h3>
 				</div>
 				<div class="counter-6-inf-right col-lg-6">

 					<?php foreach($web_serviceData->getResult() as $value){?>
 					<div class="specification">
 						<div class="specification-icon">

 						</div>
 						<div class="specification-info">
 							<h6><a href="blog-single.html"><?php echo $value->title;?></a></h6>
 							<p><?php echo $value->details;?></p>
 						</div>

 					</div>
 					<?php } ?>
 				</div>
 			</div>
 		</div>
 	</div>
 </section>
 <!-- //specification-6-->



 <!-- middle -->
 <div class="w3l-middle py-5">
 	<div class="container py-lg-5 py-md-4">
 		<div class="welcome-left">
 			<h3 class="title-small"><?php echo $bannerbackground->title;?></h3>

 			<p class="pr-lg-5"> <?php echo $bannerbackground->details;?></p>

 		</div>
 	</div>
 </div>
 <!-- //middle -->
 <!--/team-sec-->
 <section class="w3l-team-main" id="team">
 	<div class="team py-5">
 		<div class="container py-lg-5">
 			<h3 class="title-big text-center"> Skilled Team </h3>
 			<div class="row team-row mt-md-5 mt-4">
 				<?php foreach($web_expertData->getResult() as  $value){ ?>
 				<div class="col-lg-3 col-6 team-wrap">
 					<div class="team-member text-center">
 						<div class="team-img">
 							<img src="<?php echo base_url('uploads/images/website/'.$value->image);?>" alt=""
 								class="radius-image">
 							<div class="overlay-team">
 								<div class="team-details text-center">
 									<div class="socials mt-20">
 										<a href="#url">
 											<span class="fa fa-facebook-f"></span>
 										</a>
 										<a href="#url">
 											<span class="fa fa-twitter"></span>
 										</a>
 										<a href="#url">
 											<span class="fa fa-instagram"></span>
 										</a>
 									</div>
 								</div>
 							</div>
 						</div>
 						<a href="#url" class="team-title"><?php echo $value->title;?></a>
 						<p><?php echo $value->designation;?></p>
 					</div>
 				</div>
 				<!-- end team member -->
 				<?php } ?>


 			</div>
 		</div>
 </section>
 <!--//team-sec-->
 
