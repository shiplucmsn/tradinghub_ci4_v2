       <!-- SECTION IMAGE FULLSCREEN -->

       <section class="halfscreen"
       	data-bg-parallax="<?php echo base_url('uploads/images/website/').$bannerbackground->image;?>">
       	<div class="bg-overlay"></div>
       	<div class="container container-fullscreen text-light">
       		<div class="text-middle text-center">
       			<h1 class="text-uppercase text-medium"><?php echo $bannerbackground->title;?></h1>
       			<p class="lead"><?php echo $bannerbackground->details;?></p>

       		</div>
       	</div>
       </section>
       <!-- end: SECTION IMAGE FULLSCREEN -->


       <!-- WHY CHOOSE US -->
       <section>
       	<div class="container">

       		<div class="row">
       			<div class="col-lg-12">
       				<h2>WHAT CHOOSE US</h2>
       				<div class="accordion toggle fancy clean accordion-transparent">
       					 
       					<div class="ac-item ac-active">
       						<h5 class="ac-title"> About COMPANY</h5>
       						<div class="ac-content"> <?php echo $web_aboutData->details;?></div>
       					</div>
       				 

       				</div>
       			</div>       	 
       		</div>
       	</div>

       </section>
       <!-- WHY CHOOSE US -->
  
       <!-- PARALLAX -->
       <section class="text-center text-light p-t-150 p-b-150" style="height:470px;" data-bg-parallax="<?php echo base_url('uploads/images/website/').$centeroffer->image;?>">
       	<div class="bg-overlay"></div>
       	<div class="container">
       		<div class="heading-text heading-section text-center m-b-40">
       			<h2><?php echo $web_serviceDataDealBackground->title;?></h2>
       			 
       		</div>
       		<p class="lead"> <?php echo $web_serviceDataDealBackground->title;?>
       		</p>

       	 
       	</div>
       </section>
       <!-- end: PARALLAX -->

       <!-- SERVICES -->
       <section>
       	<div class="container">
       		<div class="heading-text heading-section text-center">
       			<h2>SERVICES</h2>
       		 
       		</div>

       		<div class="row">
       		<?php foreach($web_serviceData->getResult() as $key=>$value){ ?>
			   <div class="col-lg-4" data-animate="animate__fadeInUp" data-animate-delay="0">
       				<div class="icon-box effect medium border small">
       					 
       					<h3><?php echo $value->title;?></h3>
       					<p> <?php echo $value->details;?>
       					</p>
       				</div>
       			</div>
				   <?php }?> 
       		</div>
       	</div>

       </section>
       <!-- end: SERVICES -->

       <!-- COUNTERS -->
       <section class="text-light p-t-150 p-b-150" data-bg-parallax="images/parallax/5.jpg">
       	<div class="bg-overlay"></div>
       	<div class="container">
       		<div class="row">
       			<div class="col-lg-3">

       				<div class="text-center">
       					<div class="icon"><i class="fa fa-3x fa-code"></i></div>
       					<div class="counter"> <span data-speed="3000" data-refresh-interval="50" data-to="12416"
       							data-from="600" data-seperator="true"></span> </div>
       					<div class="seperator seperator-small"></div>
       					<p>LINES OF CODE</p>
       				</div>
       			</div>

       			<div class="col-lg-3">

       				<div class="text-center">
       					<div class="icon"><i class="fa fa-3x fa-coffee"></i></div>
       					<div class="counter"> <span data-speed="4500" data-refresh-interval="23" data-to="365"
       							data-from="100" data-seperator="true"></span> </div>
       					<div class="seperator seperator-small"></div>
       					<p>CUPS OF COFFEE</p>
       				</div>
       			</div>

       			<div class="col-lg-3">

       				<div class="text-center">
       					<div class="icon"><i class="fa fa-3x fa-rocket"></i></div>
       					<div class="counter"> <span data-speed="3000" data-refresh-interval="12" data-to="114"
       							data-from="50" data-seperator="true"></span> </div>
       					<div class="seperator seperator-small"></div>
       					<p>FINISHED PROJECTS</p>
       				</div>
       			</div>

       			<div class="col-lg-3">

       				<div class="text-center">
       					<div class="icon"><i class="fa fa-3x fa-smile-o"></i></div>
       					<div class="counter"> <span data-speed="4550" data-refresh-interval="50" data-to="14825"
       							data-from="48" data-seperator="true"></span> </div>
       					<div class="seperator seperator-small"></div>
       					<p>SATISFIED CLIENTS</p>
       				</div>
       			</div>
       		</div>
       	</div>
       </section>
       <!-- end: COUNTERS -->

    


       <!-- Client logo -->
       <!-- CLIENTS -->
	   <section>
      	<div class="container">
      		<div class="heading-text heading-section text-center">
      			<h2>OUR CLIENTS</h2>      		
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
      <!-- CLIENTS -->

       <!-- end: Client logo -->

       <!-- TEAM -->
       <section id="section4">
       	<div class="container">
       		<div class="heading">
       			<h2>MEET OUR TEAM</h2>
       		 
       		</div>
       		<div class="row team-members">
			   <?php foreach($web_expertData->getResult() as $value){?>
       			<div class="col-lg-3">
       				<div class="team-member">
       					<div class="team-image">
       						<img src="<?php echo base_url('uploads/images/website/'.$value->image);?>">
       					</div>
       					<div class="team-desc">
       						<h3><?php echo $value->title;?></h3>
       						<span><?php echo $value->designation;?></span>
       						<p><?php echo    substr($value->details,0,40);?> </p>
       					 
       					</div>
       				</div>
       			</div>
				   <?php } ?>

       		</div>
       	</div>
       </section>
       <!-- end: TEAM -->
