	<p style="color:red"><?php   $sesiondata= session()->get('AdminAccessName');?></p>
	<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" integrity="sha384-wvfXpqpZZVQGK6TAh5PVlGOfQNHSoD2xbE+QkPxCAFlNEevoEH3Sl0sibVcOQVnN" crossorigin="anonymous">

	<!-- Template CSS Style link -->
	<link rel="stylesheet" href="<?php echo base_url()?>web_asset/7/assets/css/style-starter.css">

	<!-- inner banner -->
	<div class="inner-banner">
		<div class="w3l-breadcrumb">
			<div class="container">
				<h4 class="inner-text-title font-weight-bold">Our Clients</h4>
				<ul class="breadcrumbs-custom-path">
					<li><a href="<?php  echo base_url('/')?>">Home</a></li>
					<li class="active"><i class="fas fa-angle-right mx-2"></i>Clients</li>
				</ul>
			</div>
		</div>
	</div>
	<!-- //inner banner -->
 
	

	<!-- Clients -->
	<section class="sec-process">
		<div class="container">
			<h1 class='section-title' style="color: black; margin-top: 35px;">Our Partners</h1>
			<div class='border'></div>
			<div class="process-rows flex">
			<?php foreach($web_clientData->getResult() as $value)
			{?>
				<div class="col-md-3 research">
					<?php if($sesiondata) {?>
						<div class="edit-icon-Client">
							<a href="#clientssection" id="clients-custom"
								onclick="clientsDataEditFunc(<?php echo $value->id?>);openNavClients();"><i
									class="fa fa-pencil"></i></a>
						</div>
					<?php }?>	
					<div class="process-box-inner">
						<div class="p-img"><img src="<?php echo base_url('uploads/images/website/'.$value->image);?>" alt=""></div>
					</div>
				</div>	
				<?php 
			}?> 
			</div>
			
			
			<!-- <div class="view-process-btn"><a href="<?php echo base_url('WebsiteTheme/ourclients')?>" class="btn-blue">VIEW PROCESS <svg width="11" height="8" viewBox="0 0 11 8" fill="none" xmlns="http://www.w3.org/2000/svg"> <path d="M10.8953 4.22932C11.0349 4.11877 11.0349 3.88135 10.8953 3.77081L6.84048 0.562436C6.7533 0.49331 6.63484 0.480476 6.53492 0.529477C6.435 0.578478 6.37186 0.679979 6.37186 0.791689L6.37186 3.41672L0.28963 3.41672C0.129754 3.41672 -1.33206e-07 3.54739 -1.40243e-07 3.70839L-1.65742e-07 4.29173C-1.7278e-07 4.45274 0.129754 4.5834 0.28963 4.5834L6.37186 4.5834L6.37186 7.20844C6.37186 7.32015 6.43529 7.42194 6.53492 7.47065C6.63455 7.51936 6.7533 7.50682 6.84048 7.43769L10.8953 4.22932Z" fill="white"></path> </svg></a></div> -->
		</div>
	</section>
					
	<!-- //Clients -->
