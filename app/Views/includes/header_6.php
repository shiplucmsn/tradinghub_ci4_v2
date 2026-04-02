<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
 	<meta http-equiv="X-UA-Compatible" content="IE=edge">
 	<meta name="viewport" content="width=device-width,initial-scale=1">
 	<meta name="description" content="<?php
$db = \Config\Database::connect(); echo Companydata()->company_name; ?>">
 	<meta name="keywords" content="<?php echo Companydata()->company_name; ?>">
 	<meta name="author" content="<?php echo Companydata()->company_name; ?>">
 	<link rel="icon" href="<<?php echo base_url('uploads/images/company/'.Companydata()->logo);?>" type="image/x-icon">
 	<link rel="shortcut icon" href="<?php echo base_url('uploads/images/company/'.Companydata()->logo);?>" type="image/x-icon">
 	<title><?php echo Companydata()->company_name; ?></title>

    <!--Google font-->
    <link href="https://fonts.googleapis.com/css?family=Lato:300,400,700,900" rel="stylesheet">

    <!-- Icons -->
    <link rel="stylesheet" type="text/css" href="<?php echo base_url();?>multikart/assets/css/fontawesome.css">

    <!--Slick slider css-->
    <link rel="stylesheet" type="text/css" href="<?php echo base_url();?>multikart/assets/css/slick.css">
    <link rel="stylesheet" type="text/css" href="<?php echo base_url();?>multikart/assets/css/slick-theme.css">

    <!-- Animate icon -->
    <link rel="stylesheet" type="text/css" href="<?php echo base_url();?>multikart/assets/css/animate.css">

    <!-- Themify icon -->
    <link rel="stylesheet" type="text/css" href="<?php echo base_url();?>multikart/assets/css/themify-icons.css">

    <!-- Bootstrap css -->
    <link rel="stylesheet" type="text/css" href="<?php echo base_url();?>multikart/assets/css/bootstrap.css">

    <!-- Theme css -->
    <link rel="stylesheet" type="text/css" href="<?php echo base_url();?>multikart/assets/css/color14.css" media="screen" id="color">

    <link rel="stylesheet" type="text/css" href="<?php echo base_url();?>assets/css/customs.css">

</head>
<?php $query_cat = $db->query("select * from category where status=1 order by cat_name asc "); ?>
<body>

    <!-- loader start -->
    <div class="loader_skeleton">
        <header class="header-2 green-gradient">
            <div class="top-header top-header-dark d-none d-sm-block">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="header-contact">
                            <ul>
							<li>Welcome to Our store <?php echo Companydata()->company_name; ?></li>
							<li><i class="fa fa-phone" aria-hidden="true"></i>Call Us:
								<?php echo Companydata()->contact;?></li>
						</ul>
                            </div>
                        </div>
                        <div class="col-lg-6 text-right">
                            <ul class="header-contact">
                                <?php  if (session()->get('userAccessId')) : ?>
                                <li><a style="color:#fff" href="<?php echo base_url('Customer/profile/'); ?>" data-lng="en">
                                        <i class="fa fa-user" aria-hidden="true"></i>
                                        <?php echo session()->get('customername');?></a></li>
                                <li><a href="<?php echo base_url('login/logout'); ?>" style="color:#fff"
                                        data-lng="es">Logout</a></li>
                                <?php else : ?>
                                <li><a style="color:#fff" href="<?php echo base_url('login')?>" data-lng="en"> <i
                                            class="fa fa-user" aria-hidden="true"></i> Login</a></li>
                                <li><a href="<?php echo base_url('registration'); ?>" style="color:#fff" data-lng="es">Create
                                        a Account</a></li>
                                <?php endif; ?>

                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="container">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="main-menu border-section border-top-0">
                            <div class="menu-left">
                                <div class="navbar">
                                    <a href="javascript:void(0)" onclick="openNav()">
                                        <i class="fa fa-bars sidebar-bar" aria-hidden="true"></i>
                                    </a>
                                </div>
                            </div>
                            <div class="brand-logo layout2-logo">
                            <a href="<?php echo base_url('/')?>"><img style="height:60px;width:120px;" src="<?php echo base_url('uploads/images/company/'.Companydata()->logo);?>"
									class="img-fluid blur-up lazyload" alt=""></a>
                            </div>
                            <div class="menu-right pull-right">
                                <div class="icon-nav d-none d-sm-block">
                                    <ul>
                                        <li class="onhover-div mobile-search">
                                            <div><img src="<?php echo base_url();?>multikart/assets/images/icon/search.png " onclick="openSearch()"
                                                    class="img-fluid blur-up lazyload" alt="">
                                                <i class="ti-search" onclick="openSearch()"></i></div>
                                        </li>
                                        
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="container">
                <div class="row ">
                    <div class="col-lg-12">
                        <div class="main-nav-center">
                            <nav>
                                <div class="toggle-nav">
                                    <i class="fa fa-bars sidebar-bar"></i>
                                </div>
                                <!-- Sample menu definition -->
                                <ul class="sm pixelstrap sm-horizontal">
                                    <li>
                                        <div class="mobile-back text-right">Back<i class="fa fa-angle-right pl-2"
                                                aria-hidden="true"></i></div>
                                    </li>
                                    <?php
                                        foreach ($query_cat->getResult() as $row_cat) { 
                                        $cid =  $row_cat->cid; 
                                        $cat_id = $row_cat->caegory_title;
                                        $cat_name = $row_cat->cat_name; 

                                        $sub_cat = $db->query("select * from sub_category where status=1 && cat_id= '{$cat_id}' order by sub_cat_name asc ");
                                        // echo "<pre>";
                                        // print_r($sub_cat->getResult());
                                        $countdata = count($sub_cat->getResult());
                                        if ($countdata > 0) {
                                    ?>
                                    <li>
                                        <a
                                            href="<?php echo base_url('/products/gallery/' . $row_cat->caegory_title); ?>"><?php echo $cat_name ?></a>
                                        <ul>
                                            <?php foreach ($sub_cat->getResult() as $key => $value) { ?>
                                            <li><a
                                                    href="<?php echo base_url('products/gallery/' . $value->cat_id . '/' . $value->sub_cat_title); ?>"><?php echo $value->sub_cat_name; ?></a>
                                            </li>
                                            <?php }?>
                                        </ul>
                                    </li>
                                    <?php } else{ ?>
                                    <li><a
                                            href="<?php echo base_url('/products/gallery/' . $row_cat->caegory_title); ?>"><?php echo $cat_name ?></a>
                                    </li>
                                    <?php } }?>
                                     
                                </ul>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </header>
        <section class="p-0 service_slide">
            <div class="home-slider">
                <div class="home"></div>
            </div>
            <div class="service-home">
                <div class="container">
                    <section class="service small-section pb-0">
                        <div class="row partition4 ">
                            <div class="col-lg-2 offset-lg-2 col-6 service-block1">
                                <svg></svg>
                                <h4></h4>
                                <p></p>
                            </div>
                            <div class="col-lg-2 col-6 service-block1">
                                <svg></svg>
                                <h4></h4>
                                <p></p>
                            </div>
                            <div class="col-lg-2 col-6 service-block1">
                                <svg></svg>
                                <h4></h4>
                                <p></p>
                            </div>
                            <div class="col-lg-2 col-6 service-block1">
                                <svg></svg>
                                <h4></h4>
                                <p></p>
                            </div>
                        </div>
                    </section>
                </div>
            </div>
        </section>
        <section class="collection-banner">
            <div class="container">
                <div class="row">
                    <div class="col-lg-6 offset-lg-3">
                        <div class="product-para">
                            <p class="first"></p>
                            <p class="second"></p>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="ldr-bg">
                            <div class="contain-banner">
                                <div>
                                    <h4></h4>
                                    <h2></h2>
                                    <h6></h6>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="ldr-bg">
                            <div class="contain-banner">
                                <div>
                                    <h4></h4>
                                    <h2></h2>
                                    <h6></h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <div class="container section-b-space">
            <div class="row section-t-space">
                <div class="col-lg-6 offset-lg-3">
                    <div class="product-para">
                        <p class="first"></p>
                        <p class="second"></p>
                    </div>
                </div>
                <div class="col-12">
                    <div class="no-slider five-product row">
                        <div class="product-box">
                            <div class="img-wrapper"></div>
                            <div class="product-detail">
                                <h4></h4>
                                <h5></h5>
                                <h5 class="second"></h5>
                                <h6></h6>
                            </div>
                        </div>
                        <div class="product-box">
                            <div class="img-wrapper"></div>
                            <div class="product-detail">
                                <h4></h4>
                                <h5></h5>
                                <h5 class="second"></h5>
                                <h6></h6>
                            </div>
                        </div>
                        <div class="product-box">
                            <div class="img-wrapper"></div>
                            <div class="product-detail">
                                <h4></h4>
                                <h5></h5>
                                <h5 class="second"></h5>
                                <h6></h6>
                            </div>
                        </div>
                        <div class="product-box">
                            <div class="img-wrapper"></div>
                            <div class="product-detail">
                                <h4></h4>
                                <h5></h5>
                                <h5 class="second"></h5>
                                <h6></h6>
                            </div>
                        </div>
                        <div class="product-box">
                            <div class="img-wrapper"></div>
                            <div class="product-detail">
                                <h4></h4>
                                <h5></h5>
                                <h5 class="second"></h5>
                                <h6></h6>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- loader end -->


    <!-- header start -->
    <header class="header-2 green-gradient">
        <div class="mobile-fix-option"></div>
        <div class="top-header top-header-dark">
            <div class="container">
                <div class="row">
                    <div class="col-lg-6">
                        <div class="header-contact">
                        <ul>
							<li>Welcome to Our store <?php echo Companydata()->company_name; ?></li>
							<li><i class="fa fa-phone" aria-hidden="true"></i>Call Us:
								<?php echo Companydata()->contact;?></li>
						</ul>
                        </div>
                    </div>
                    <div class="col-lg-6 text-right">
                        <ul class="header-contact">
                            <?php  if (session()->get('userAccessId')) : ?>
                            <li><a style="color:#fff" href="<?php echo base_url('Customer/profile/'); ?>" data-lng="en">
                                    <i class="fa fa-user" aria-hidden="true"></i>
                                    <?php echo session()->get('customername');?></a></li>
                            <li><a href="<?php echo base_url('login/logout'); ?>" style="color:#fff"
                                    data-lng="es">Logout</a></li>
                            <?php else : ?>
                            <li><a style="color:#fff" href="<?php echo base_url('login')?>" data-lng="en"> <i
                                        class="fa fa-user" aria-hidden="true"></i> Login</a></li>
                            <li><a href="<?php echo base_url('registration'); ?>" style="color:#fff" data-lng="es">Create
                                    a Account</a></li>
                            <?php endif; ?>

                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <div class="container">
            <div class="row">
                <div class="col-sm-12">
                    <div class="main-menu border-section border-top-0">
                        <div class="menu-left">
                            <div class="navbar">
                                <a href="javascript:void(0)" onclick="openNav()">
                                    <i class="fa fa-bars sidebar-bar" aria-hidden="true"></i>
                                </a>
                                <div id="mySidenav" class="sidenav">
                                    <a href="javascript:void(0)" class="sidebar-overlay" onclick="closeNav()"></a>
                                    <nav>
                                        <a href="javascript:void(0)" onclick="closeNav()">
                                            <div class="sidebar-back text-left">
                                                <i class="fa fa-angle-left pr-2" aria-hidden="true"></i> Back
                                            </div>
                                        </a>
                                        <!-- Vertical Menu -->
                                        <ul id="sub-menu" class="sm pixelstrap sm-vertical ">
                                            <?php
												foreach ($query_cat->getResult() as $row_cat) { 
												$cid =  $row_cat->cid; 
												$cat_id = $row_cat->caegory_title;
												$cat_name = $row_cat->cat_name; 

												$sub_cat = $db->query("select * from sub_category where status=1 && cat_id= '{$cat_id}' order by sub_cat_name asc ");
												// echo "<pre>";
												// print_r($sub_cat->getResult());
												$countdata = count($sub_cat->getResult());
												if ($countdata > 0) {
											?>
											<li>
												<a
													href="<?php echo base_url('/products/gallery/' . $row_cat->caegory_title); ?>"><?php echo $cat_name ?></a>
												<ul>
													<?php foreach ($sub_cat->getResult() as $key => $value) { ?>
													<li><a
															href="<?php echo base_url('products/gallery/' . $value->cat_id . '/' . $value->sub_cat_title); ?>"><?php echo $value->sub_cat_name; ?></a>
													</li>
													<?php }?>
												</ul>
											</li>
											<?php } else{ ?>
											<li><a
													href="<?php echo base_url('/products/gallery/' . $row_cat->caegory_title); ?>"><?php echo $cat_name ?></a>
											</li>
											<?php } }?>
                                        </ul>
                                    </nav>
                                </div>
                            </div>
                        </div>
                        <div class="brand-logo layout2-logo">
                        <a href="<?php echo base_url('/')?>"><img style="height:60px;width:120px;" src="<?php echo base_url('uploads/images/company/'.Companydata()->logo);?>"
									class="img-fluid blur-up lazyload" alt=""></a>
                        </div>
                        <div class="menu-right pull-right">
                            <div class="icon-nav">
                                <ul>
                                    <li class="onhover-div mobile-search">
                                        <div><img src="<?php echo base_url();?>multikart/assets/images/icon/search.png " onclick="openSearch()"
                                                class="img-fluid blur-up lazyload" alt="">
                                            <i class="ti-search" onclick="openSearch()"></i></div>
                                        <div id="search-overlay" class="search-overlay">
                                            <div>
                                                <span class="closebtn" onclick="closeSearch()"
                                                    title="Close Overlay">×</span>
                                                <div class="overlay-content">
                                                    <div class="container">
                                                        <div class="row">
                                                            <div class="col-xl-12">
                                                                 <form action="<?php echo base_url('index/search_data');?>" method="post" accept-charset="utf-8">					 
                                                                    <div class="form-group">
                                                                        <input type="text" name="keyword"  class="form-control" id="keyword" placeholder="Search a Product">
                                                                    </div>
                                                                    <button type="submit" class="btn btn-solid"><img src="<?php echo base_url();?>multikart/assets/images/icon/search.png"> </button>
                                                                </form>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </li>
                                  
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="container">
            <div class="row ">
                <div class="col-lg-12">
                    <div class="main-nav-center">
                        <nav id="main-nav">
                            <div class="toggle-nav">
                                <i class="fa fa-bars sidebar-bar"></i>
                            </div>
                            <!-- Sample menu definition -->
                            <ul id="main-menu" class="sm pixelstrap sm-horizontal">
                                <li>
                                    <div class="mobile-back text-right">Back<i class="fa fa-angle-right pl-2"
                                            aria-hidden="true"></i></div>
                                </li>
                                    <?php
                                        foreach ($query_cat->getResult() as $row_cat) { 
                                        $cid =  $row_cat->cid; 
                                        $cat_id = $row_cat->caegory_title;
                                        $cat_name = $row_cat->cat_name; 

                                        $sub_cat = $db->query("select * from sub_category where status=1 && cat_id= '{$cat_id}' order by sub_cat_name asc ");
                                        // echo "<pre>";
                                        // print_r($sub_cat->getResult());
                                        $countdata = count($sub_cat->getResult());
                                        if ($countdata > 0) {
                                    ?>
                                    <li>
                                        <a
                                            href="<?php echo base_url('/products/gallery/' . $row_cat->caegory_title); ?>"><?php echo $cat_name ?></a>
                                        <ul>
                                            <?php foreach ($sub_cat->getResult() as $key => $value) { ?>
                                            <li><a
                                                    href="<?php echo base_url('products/gallery/' . $value->cat_id . '/' . $value->sub_cat_title); ?>"><?php echo $value->sub_cat_name; ?></a>
                                            </li>
                                            <?php }?>
                                        </ul>
                                    </li>
                                    <?php } else{ ?>
                                    <li><a
                                            href="<?php echo base_url('/products/gallery/' . $row_cat->caegory_title); ?>"><?php echo $cat_name ?></a>
                                    </li>
                                    <?php } }?>
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </header>
    <!-- header end -->
