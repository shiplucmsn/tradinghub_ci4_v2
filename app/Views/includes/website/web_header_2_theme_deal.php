  
<!doctype html>
<html lang="en">
<?php
$db = \Config\Database::connect();  
    $uri3 = $this->uri->segment('3'); 
    $businessData =$db->query("SELECT * FROM cld_businesses where id =$uri3" )->getFirstRow(); 
 
    $subcatId=$businessData->b_s_cat_id;
    $subcatData =$db->query("SELECT * FROM cld_business_sub_category where id =$subcatId" )->getFirstRow();
    if(!empty($subcatData )){
      $SubThumbnail =	$subcatData->thumbnail; 
    }
      // echo "<pre>";
      // print_r( $subcatData);
   ?>
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <title><?php if(!empty($uri3)){ echo $businessData->cname;}?></title>

    <!-- google fonts -->
    <link href="//fonts.googleapis.com/css?family=Work+Sans:100,200,300,400,500,600,700,800,900&display=swap" rel="stylesheet">

    <!-- Template CSS -->
    <link rel="stylesheet" href="<?php echo base_url()?>web_asset/theme_deal/css/style-starter.css">

           
    <link href="<?php echo base_url(); ?>asset/toastr/toastr.min.css" rel="stylesheet"/>  
    <script src="<?php echo base_url(); ?>web_asset/common/jquery.min.js"></script>
    <script src="<?php echo base_url(); ?>web_asset/common/popper.min.js"></script>
    <script src="<?php echo base_url(); ?>web_asset/common/bootstrap.min.js"></script>
    <script src="<?php echo base_url(); ?>asset/js/axios.min.js"></script>	
	<script src="<?php echo base_url(); ?>asset/toastr/toastr.min.js"></script>	
  </head>
  <style>
  body{
    font-family: sans-serif;
  }
  </style>
  <body>
<!--header-->
<div class="w3l-top-header">
  <header id="site-header" class="fixed-top">
    <div class="container">
      <nav class="navbar navbar-expand-lg navbar-dark stroke">
      
      <?php if(!empty($businessData->cthumbnail)){?>
        <a class="navbar-brand" href="<?php echo base_url('WebsiteTheme/index/'.$uri3)?>">
             <img  style="width:138px; height:34px;"  class="admin-logo" src="<?php echo base_url('uploads/images/business/'.$businessData->cthumbnail);?>" alt="<?php echo $businessData->cname; ?>">
        </a>
     <?php }else{?>
      <a class="navbar-brand" href="<?php echo base_url('WebsiteTheme/index/'.$uri3)?>">
             <img  style="width:138px; height:34px;"  class="admin-logo" src="<?php echo base_url('uploads/images/business/thumbnail/'.$SubThumbnail);?>" alt="<?php echo $businessData->cname; ?>">
        </a>
      <?php }?>
 
        <button class="navbar-toggler  collapsed bg-gradient" type="button" data-toggle="collapse" data-target="#navbarTogglerDemo02"
          aria-controls="navbarTogglerDemo02" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon fa icon-expand fa-bars"></span>
          <span class="navbar-toggler-icon fa icon-close fa-times"></span>
          </span>
        </button>

        <div class="collapse navbar-collapse" id="navbarTogglerDemo02">
          <ul class="navbar-nav mx-auto">
            <li class="nav-item active">
              <a class="nav-link" href="<?php echo base_url('WebsiteTheme/index/'.$uri3)?>">Home <span class="sr-only">(current)</span></a>
            </li>
            <li class="nav-item @@about-active">
              <a class="nav-link effect-3" href="<?php echo base_url('WebsiteTheme/about/'.$uri3)?>">About</a>
            </li>
            <li class="nav-item @@services-active">
              <a class="nav-link effect-3" href="<?php echo base_url('WebsiteTheme/services/'.$uri3)?>">Services</a>
            </li>
            <li class="nav-item @@services-active">
              <a class="nav-link effect-3" href="<?php echo base_url('WebsiteTheme/ourclients/'.$uri3)?>">Our Client</a>
            </li>
            <li class="nav-item @@services-active">
              <a class="nav-link effect-3" href="<?php echo base_url('WebsiteTheme/gallery/'.$uri3)?>">Gallery</a>
            </li>
            <!-- <li class="nav-item @@services-active">
              <a class="nav-link effect-3" href="<?php echo base_url('WebsiteTheme/blog')?>">Blog</a>
            </li> -->
            
            <!-- <li class="nav-item @@services-active">
              <a class="nav-link effect-3"   href="<?php echo base_url('/')?>" target="_blank">Online Shop</a>
            </li> -->
             
            <li class="nav-item @@contact-active">
              <a class="nav-link effect-3" href="<?php echo base_url('WebsiteTheme/contact/'.$uri3)?>">Contact</a>
            </li>
          </ul>
          <div class="phone">
            <a href="tel: <?php if(!empty($uri3)){ echo $businessData->cmobile;}?>"><span class="fa fa-phone" aria-hidden="true"></span> <?php if(!empty($uri3)){ echo $businessData->cmobile;}?></a>
          </div>
        </div>
      </nav>
    </div>
  </header>
</div>
<!--/header-->
