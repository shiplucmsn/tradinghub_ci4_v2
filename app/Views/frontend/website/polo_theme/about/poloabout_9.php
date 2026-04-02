 
	<!-- banner -->
	<div class="banner">
		<h2>About Us</h2>
		<p><a href="<?php echo base_url('/')?>">Home »</a> About us </p>
	</div>
	<!--//banner -->

	<!-- banner bottom -->
	<div class="welcome">
		<div class="container">
			<div class="col-md-6 welcome_left">
				<div class="layer1">
					<div class="welcome_left_info">
						<h3><?php echo $web_serviceDataDealBackground->title; ?></h3>
						<p><?php echo $web_serviceDataDealBackground->details; ?></p>
						<div class="read">
							<a href="<?php echo base_url('WebsiteTheme/services')?>">Read more »</a>
						</div>
					</div>
				</div>
			</div>
			<div class="col-md-6 welcome_right">
            <?php foreach($web_serviceData->getResult() as $value){?>
                <div class="inner_grid1">
					<div class="col-md-2 icon color1">
                    <img src="<?php echo base_url('uploads/images/website/'.$value->image);?>"
 							  alt="Popup Image" class="img-fluid" style="height:100px;width:80px;" />
					</div>
					<div class="col-md-10 grid_info">
						<h3><?php echo $value->title;?></h3>
						<p><?php echo    substr($value->details,0,50);?></p>
					</div>
					<div class="clearfix"></div>
				</div>
                <?php } ?>
			</div>
			<div class="clearfix"></div>
		</div>
	</div>
	<!-- //banner bottom -->

	<!-- Who we are -->
	<div class="who">
		<div class="layer">
			<h3 class="heading">About Us</h3>
			<div class="container">
				<div class="who_grids">
					<div class="col-md-12 who_grid_left">
						<h3>Who we are</h3>
                        <h4> <?php echo $wtitle; ?></h4>
						<h4> <?php echo $wsubtitle; ?></h4>
                            <p> <?php echo $wdetails; ?></p>
					</div>
			 
					<div class="clearfix"></div>
				</div>
			</div>
		</div>
	</div>
	<!-- //Who we are -->
 
