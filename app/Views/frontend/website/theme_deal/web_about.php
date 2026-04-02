 
 <?php
$db = \Config\Database::connect();   
    $uri3 = $this->uri->segment('3'); 
	$businessData =$db->query("SELECT * FROM cld_businesses where id =$uri3" )->getFirstRow();

	$subcatId=$businessData->b_s_cat_id;
	$subcatData =$db->query("SELECT * FROM cld_business_sub_category where id =$subcatId" )->getFirstRow();
	$aboutLong=$businessData->clongdetails;
	$aboutShort=$businessData->cshortdetails;
	// echo "<pre>";
	// print_r($businessData);
	if(!empty($subcatData )){
		$SubThumbnail =	$subcatData->thumbnail;
		$backgroundImage =$subcatData->backgroundImage;
		$aboutimage =$subcatData->aboutimage;
		
	}
 ?>
<?php if($busi_id){?>
<!-- business about  -->
 <!-- breadcrum -->
 <section class="w3l-deal-breadcrum">
 	<div class="breadcrum">
 		<div class="container">
 			<p><a href="<?php echo base_url('WebsiteTheme/index/'.$uri3)?>">Home</a> &nbsp; / &nbsp; About</p>
 		</div>
 	</div>
 </section>
 <!-- //breadcrum -->
 <!-- about 1 -->
 <section class="w3l-about1" id="about">
 	<div id="cwp23-block" class="py-5">
 		<div class="container py-lg-3">
 			<div class="header-section mb-3">
 				<h3>About us</h3>
 			</div>
			 <?php if(!empty($about_single)){?>
				<div class="row cwp23-content align-items-lg-center">
					<div class="cwp23-img col-lg-6 pt-md-4">
						<img  src="<?php echo base_url('uploads/images/website/'.$about_single->image);?>" style="height:300px;width:100%"  class="img-fluid img-curve" alt="" />
					</div>
					<div class="cwp23-text col-lg-6 mt-5 mt-lg-0 pl-lg-4">
						<div class="cwp23-title">
							<h3>Corporate solutions for your business</h3>
						</div>
						<div class="row cwp23-text-cols">
						<?php foreach($serviceData as $value){?>
							<div class="column col-md-6 mt-lg-5 mt-4">
								<h4><?php echo $value->title;?></h4>
								<p><?php echo $value->details;?></p>
							</div>
							<?php } ?>
						</div>
					</div>
				</div>
				 <?php }else{?>
				<div class="row cwp23-content align-items-lg-center">
					<div class="cwp23-img col-lg-6 pt-md-4">
						<img  src="<?php echo base_url('uploads/images/business/aboutimage/'.$aboutimage );?>" style="height:300px;width:100%"  class="img-fluid img-curve" alt="" />
					</div>
					<div class="cwp23-text col-lg-6 mt-5 mt-lg-0 pl-lg-4">
						<div class="cwp23-title">
							<h3>Corporate solutions for your business</h3>
						</div>
						<div class="row cwp23-text-cols">
							<p class="mt-3 text-justify"><?php echo $aboutLong; ?></p>
						</div>
					</div>
				</div>
				<?php }?>
 		</div>
 	</div>
 </section> 

<!-- //business about  -->

<!-- business workprocess  -->
 <div class="w3l-about3 py-5" id="services">
 	<div class="container py-lg-3">
	 <?php if(!empty($about_single)){?>
 		<div class="aboutgrids row">
 			<div class="col-lg-6 aboutgrid2">
 				<img src="<?php echo base_url('uploads/images/website/'.$about_single->image);?>" style="height:500px" alt="about image" class="img-fluid img-curve" />
 			</div>
 			<div class="col-lg-6 aboutgrid1 my-lg-0 my-5">
 				<h4>Work process</h4> 				 
 				<ul class="services-list mt-4">
                     <?php foreach($web_workprocess as $value){?>
 					    <li><?php echo $value->title;?></li>
                     <?php } ?>
 				</ul>

 				<a href="<?php echo base_url('WebsiteTheme/services/'.$uri3 )?>" class="btn btn-outline-secondary theme-button">Learn More</a>
 			</div>
 		</div>
		 <?php }?>
 	</div>
 </div>
 
<!-- // business workprocess  -->
 <!-- business experts  --> 
 <section class="w3l-team" id="team">
 	<div class="teams1 py-5">
 		<div class="container py-lg-3">
 			<div class="teams1-content">
 				<div class="header-section">
 					<h3 class="head">Meet our Experts </h3>
 				</div>
 				<div class="text-center">
 					<div class="row align-team-items">
                         <?php  if(!empty($web_expertData)){  foreach($web_expertData as $value){?>
 						<div class="item col-sm-6 col-md-4">
 							<div class="team-info">
 								<div class="column">
 									<a href=""><img src="<?php echo base_url('uploads/images/website/'.$value->image);?>" alt="" class="img-fluid" /></a>
 								</div>
 								<div class="team-member">
 									<h3 class="name-pos"><a href=""><?php echo $value->title;?></a></h3>
 									<p><?php echo $value->designation;?></p>
 									 
 								</div>
 							</div>
 						</div>
                         <?php }}else{ ?>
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
 				</div>
 			</div>
 		</div>
 	</div>
 </section>
 <!-- //experts -->
<?php }?>

 
