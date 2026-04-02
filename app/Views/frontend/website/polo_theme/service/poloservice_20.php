 
 <!--/breadcrumb-bg-->
 <div class="breadcrumb-bg w3l-inner-page-breadcrumb py-5">
 	<div class="container pt-lg-5 pt-md-3 p-lg-4 pb-md-3 my-lg-3">
 		<h2 class="title pt-5">Departments</h2>
 		<ul class="breadcrumbs-custom-path mt-3 text-center">
 			<li><a href="<?php echo base_url('/')?>">Home</a></li>
 			<li class="active"><span class="fa fa-arrow-right mx-2" aria-hidden="true"></span> Departments </li>
 		</ul>
 	</div>
 </div>
 <!--//breadcrumb-bg-->
 <!-- banner bottom shape -->
 <div class="position-relative">
 	<div class="shape overflow-hidden">
 		<svg viewBox="0 0 2880 48" fill="none" xmlns="http://www.w3.org/2000/svg">
 			<path d="M0 48H1437.5H2880V0H2160C1442.5 52 720 0 720 0H0V48Z" fill="currentColor"></path>
 		</svg>
 	</div>
 </div>
 <!-- banner bottom shape -->
 <!--/serices-6-->
 <section class="w3l-serices-6 py-5" id="services1">
 	<div class="container py-lg-5 py-md-4 py-2">
 		<div class="title-content text-center">
 			<h6 class="title-subhny text-center">
 				Services
 			</h6>
 		 
 		</div>
 		<div class="grids-area-hny text-center row mt-lg-4">
		 	<?php foreach($web_serviceData->getResult() as  $value){ ?>
				<div class="col-lg-4 col-md-6 grids-feature">
					<div class="area-box icon-blue">
						<a href="<?php echo base_url('WebsiteTheme/servicesdetails/'.$value->id)?>"> <img style="height:250px;" src="<?php echo base_url('uploads/images/website/'.$value->image);?>" alt=""
								class="img-fluid radius-image"></a>
						<h4><a href="<?php echo base_url('WebsiteTheme/servicesdetails/'.$value->id)?>" class="title-head"><?php echo $value->title;?></a></h4>
						<!--/des-->
						<div class="w3doctor-box-bottom">
							<div class="doctor-phone">
								 
							</div>
							<div class="social-icons-dr">
								<a href="<?php echo base_url('WebsiteTheme/servicesdetails/'.$value->id)?>" >Read
										More<i class="fas fa-angle-right"></i></a>
							 
							</div>
						</div>
						<!--//des-->
					</div>
				</div>
 		 
				<?php } ?>
 		</div>
 	</div>
 </section>
 <!--//services-6-->

 
