  <!doctype html>
  <html lang="en">

  <head>

  	<!-- Required meta tags -->
  	<meta charset="utf-8">
  	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  	<title><?php echo $title; ?></title>
  	<link href="https://fonts.googleapis.com/css?family=Poppins:300,400&display=swap" rel="stylesheet">

  	<!-- Template CSS -->
	  <link rel="stylesheet" href="<?php echo base_url()?>web_asset/theme_capative/css/style-starter.css">
	  
	    
    <link href="<?php echo base_url(); ?>asset/toastr/toastr.min.css" rel="stylesheet"/>  
    <script src="<?php echo base_url(); ?>web_asset/common/jquery.min.js"></script>
    <script src="<?php echo base_url(); ?>web_asset/common/popper.min.js"></script>
    <script src="<?php echo base_url(); ?>web_asset/common/bootstrap.min.js"></script>
    <script src="<?php echo base_url(); ?>asset/js/axios.min.js"></script>	
	<script src="<?php echo base_url(); ?>asset/toastr/toastr.min.js"></script>	

  </head>

  <body>
  	<!-- site header -->
  	<header id="site-header" class="fixed-top">
  		<nav class="navbar navbar-expand-lg navbar-dark">
  			<a class="navbar-brand" href="<?php echo base_url('WebsiteTheme/')?>">
                 <img width="138" style="width:138px; height:34px;" height="34" class="admin-logo"
 						src="<?php echo base_url('uploads/images/website/'.$wlogo);?>" alt="<?php echo $title;?>">
  			</a>
  			<button class="navbar-toggler bg-gradient" type="button" data-toggle="collapse" data-target="#navbarNav"
  				aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
  				<span class="navbar-toggler-icon"></span>
  			</button>

  			<div class="collapse navbar-collapse" id="navbarNav">
  				<ul class="navbar-nav m-auto">
  					<li class="nav-item active">
  						<a class="nav-link" href="<?php echo base_url('WebsiteTheme/')?>">Home <span class="sr-only">(current)</span></a>
  					</li>
  					<li class="nav-item">
  						<a class="nav-link" href="<?php echo base_url('WebsiteTheme/about')?>">About</a>
  					</li>
  					<li class="nav-item">
  						<a class="nav-link" href="<?php echo base_url('WebsiteTheme/services')?>">Services</a>
                      </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo base_url('WebsiteTheme/ourclients')?>">Our Client</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo base_url('WebsiteTheme/gallery')?>">Gallery</a>
                    </li>
                    <!-- <li class="nav-item">
                        <a class="nav-link" href="<?php echo base_url('WebsiteTheme/testimonial')?>">Testimonial</a>
                    </li> -->
                    
                    <li class="nav-item">
                         <a class="nav-link" href="<?php echo base_url('WebsiteTheme/blog')?>">Blog</a>
                     </li>
  					<li class="nav-item">
  						<a class="nav-link" href="<?php echo base_url('WebsiteTheme/contact')?>">Contact</a>
  					</li>
  				</ul>
  				<ul class="navbar-nav">
  					<li class="nav-item">
  						<a href="<?php echo base_url('/')?>" class="btn btn-primary btn-style btn-sm">Online Shop</a>
  					</li>
  				</ul>
  			</div>
  		</nav>
  	</header>
  	<!-- //site header -->
