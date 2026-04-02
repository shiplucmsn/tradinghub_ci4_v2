<p style="color:red"><?php   $sesiondata= session()->get('AdminAccessName');?></p>
<!-- inner banner -->
 <div class=" d-flex flex-column justify-content-center align-items-center">
     <div class="page-banner-wrapper">
         <img src="<?php echo base_url('uploads/images/website/'.$wbackgroundimage);?>" alt="Los Angeles">
     </div>
 </div>
 <!-- //inner banner -->
 <!-- breadcrumbs -->
 <div class="breadcumb-menu-wrap">
		<ul class="breadcumb-menu">
			<li>
				<a href="<?php echo base_url();?>">Home</a>
			</li>
			<li>ourclients</li>
		</ul>
	</div>
 
    <section class="partners py-5" id="partners">
	<div class="container py-md-3">
		<h3 class="heading mb-5">Our Marketing Partners</h3>
		<div class="inner-sec-w3ls">
			<div class="sponsers-icon text-center">
				<ul class="list-unstyled partners-icon row">
					<?php foreach($web_clientData->getResult() as $key=>$value){ ?>
					<li class="col-md-2 col-4">
					<img src="<?php echo base_url('uploads/images/website/'.$value->image)?>"  alt="portfolio image"
						class="img-fluid">
					</li>
					<?php }?> 
				</ul>
			</div>
		</div>
	</div>
</section>

 

 
