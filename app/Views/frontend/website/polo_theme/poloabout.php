     <!-- Page title -->
     <section id="page-title" data-bg-parallax="<?php echo base_url('uploads/images/website/'.$wbackgroundimage->image);?>">
     	<div class="bg-overlay"></div>
     	<div class="container">
     		<div class="page-title">
     			<h1 class="text-uppercase text-medium">ABOUT US</h1>
     			<span><?php echo $title; ?></span>
     		</div>
     	</div>
     </section>

	 
     <!-- end: Page title -->
     <section class="p-b-10">
     	<div class="container">
     		<div class="row">
     			<div class="col-lg-12">
     				<div class="heading-text heading-section">
     					<h2>THE COMPANY</h2>
     					<span class="lead"><?php echo $wdetails; ?></span>
     				</div>
     			</div>
     			 
     		</div>
     	</div>
     </section>

     <section class="background-grey">
     	<div class="container">
     		<div class="heading-text heading-section text-center">
     			<h2>OUR TEAM</h2>
     			<span class="lead">Create amaThe most happiest time of the day!.</span>
     		</div>
     		<div class="row team-members team-members-shadow m-b-40">
			 <?php foreach($web_expertData->getResult() as $value){?>
     			<div class="col-lg-3">
     				<div class="team-member">
     					<div class="team-image">
     						<img src="<?php echo base_url('uploads/images/website/'.$value->image);?>"  style="height:200px;width:100%;" >
     					</div>
     					<div class="team-desc">
     						<h3><?php echo $value->title;?></h3>
     						<span><?php echo $value->designation;?></span>
     						<p><?php echo    substr($value->details,0,40);?></p>
     						 
     					</div>
     				</div>
     			</div>
				 <?php } ?>
     		</div>
     	</div>
     </section>

     <section>
     	<div class="container">
     		<div class="heading-text heading-section text-center">
     			<h2>WHAT WE DO</h2>
     			 
     		</div>
     		<div class="row">
			 <?php foreach($web_workprocess->getResult() as $value){?>
     			<div class="col-lg-4">
     				<div>
     					<h4><?php echo $value->title;?></h4>
     					<p><?php echo substr($value->details,10);?></p>
     				</div>
     			</div>
				 <?php } ?>
     		</div>
     	</div>
     </section>
     <div class="seperator"><i class="fa fa-chevron-down"></i>
     </div>
     <section>
     	<div class="container">
     		<div class="row">
     			<div class="col-md-12 text-center">
     				<p class="lead">Our awesome clients we've had the pleasure to work with!</p>
     			</div>
     		</div>
     		<ul class="grid grid-5-columns">
			 <?php foreach($web_clientData->getResult() as $value){?>
     			<li>
     				<a href="#"><img   src="<?php echo base_url('uploads/images/website/'.$value->image);?>" style="height:80px"  alt="">
     				</a>
     			</li>
				 <?php } ?>
     		</ul>
     	</div>
     </section>
