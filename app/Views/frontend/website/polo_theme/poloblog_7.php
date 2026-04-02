<p style="color:red"><?php   $sesiondata= session()->get('AdminAccessName');?></p>
 
 <!-- Template CSS Style link -->
 <link rel="stylesheet" href="<?php echo base_url()?>web_asset/7/assets/css/style-starter.css">

 <!-- inner banner -->
 <div class="inner-banner">
 	<div class="w3l-breadcrumb">
 		<div class="container">
 			<h4 class="inner-text-title font-weight-bold">Latest News</h4>
 			<ul class="breadcrumbs-custom-path">
 				<li><a href="<?php  echo base_url('/')?>">Home</a></li>
 				<li class="active"><i class="fas fa-angle-right mx-2"></i>Blog</li>
 			</ul>
 		</div>
 	</div>
 </div>
 <!-- //inner banner -->



  	
	<!-- Start Blog -->
	<section class="w3_stats py-5" id="stats">
		<h1 class='section-title' style="color: black;">Latest News</h1>
		<div class='border'></div>
		<div class="container-fluid">
			<div class="row">
				<?php foreach($web_blogData->getResult() as $key=>$value){         
				if($key<4)                    
				{
				?>
				<div class="col-6">
					<div class="blog-card">
					<?php if($sesiondata) {?>
                            <div class="edit-icon-wrapper" id="blogCard">
                                <a href="#portfolio" id="blog-custom"
                                    onclick="blogDataEditFunc(<?php echo $value->id?>);openBlogNav();"><i
                                        class="fa fa-pencil"></i></a>

                            </div>
                            <?php } ?>
						<div class="meta">
						<div class="post-feature">
										<a href="<?php echo base_url('WebsiteTheme/blogdetails/'.$value->id);?>"
                                 class="d-block zoom"><img src="<?php echo base_url('uploads/images/website/'.$value->image);?>"
                                     style="height:268px;width:100%;" alt="" class="img-fluid news-image" /></a>
										</div>
							<!-- <div class="photo" style="background-image: url(<?php echo base_url('uploads/images/website/'.$value->image);?>)"></div> -->
							<ul class="details">
								<!-- <li class="author"><a href="#">John Doe</a></li> -->
								<li class="date" style="color:white;"><?php echo $value->date;?></li>
								<!-- <li class="tags">
								<ul>
									<li><a href="#">Learn</a></li>
									<li><a href="#">Code</a></li>
									<li><a href="#">HTML</a></li>
									<li><a href="#">CSS</a></li>
								</ul>
								</li> -->
							</ul>
						</div>
						<div class="description">
							<h1><?php echo $value->title;?></h1>
							<p><?php echo $value->details;?></p>
							<p class="read-more">
								<a href="<?php echo base_url('WebsiteTheme/blogdetails/'.$value->id)?>">Read More</a>
							</p>
						</div>
					</div>
				</div>
				<?php
				}}?>
			</div>
		</div>	
		</div>
	</section>
	<!-- End Blog -->
