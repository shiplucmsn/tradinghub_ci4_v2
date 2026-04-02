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
    <link rel="stylesheet" type="text/css" href="<?php echo base_url();?>multikart/assets/css/color1.css" media="screen" id="color">
    <link rel="stylesheet" type="text/css" href="<?php echo base_url();?>assets/css/customs.css">

</head>
<?php
		//get category
		$query_cat = $db->query("select * from category where status=1 order by cat_name asc ");	 
	?>
<body class="tools-bg">


    <!-- loader start -->
    <div class="loader_skeleton">
        <header class="header-tools">
            <div class="top-header d-none d-sm-block">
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
                                <li><a style="color:#ffffff" href="<?php echo base_url('Customer/profile/'); ?>" data-lng="en">
                                        <i class="fa fa-user" aria-hidden="true"></i>
                                        <?php echo session()->get('customername');?></a></li>
                                <li><a href="<?php echo base_url('login/logout'); ?>" style="color:#ffffff"
                                        data-lng="es">Logout</a></li>
                                <?php else : ?>
                                <li><a style="color:#ffffff" href="<?php echo base_url('login')?>" data-lng="en"> <i
                                            class="fa fa-user" aria-hidden="true"></i> Login</a></li>
                                <li><a href="<?php echo base_url('registration'); ?>" style="color:#ffffff" data-lng="es">Create
                                        a Account</a></li>
                                <?php endif; ?>

				        	</ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="logo-menu-part">
                <div class="container">
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="main-menu">
                                <div class="menu-left">
                                    <div class="navbar">
                                        <a href="javascript:void(0)" onclick="openNav()">
                                            <div class="bar-style"> <i class="fa fa-bars sidebar-bar"
                                                    aria-hidden="true"></i>
                                            </div>
                                        </a>
                                    </div>
                                    <div class="brand-logo">
                                        <a href="<?php echo base_url()?>"><img style="height:60px;width:120px;" src="<?php echo base_url('uploads/images/company/'.Companydata()->logo);?>"
                                        class="img-fluid blur-up lazyload" alt=""></a>
                                    </div>
                                </div>
                                <div class="menu-right pull-right">
                                    <div>
                                        <nav>
                                            <div class="toggle-nav">
                                                <i class="fa fa-bars sidebar-bar"></i>
                                            </div>
                                            <!-- Horizontal menu -->
                                            <ul class="sm pixelstrap sm-horizontal">
                                                <li>
                                                    <div class="mobile-back text-right">Back<i
                                                            class="fa fa-angle-right pl-2" aria-hidden="true"></i></div>
                                                </li>
                                                <li>
                                                    <a href="<?php echo base_url('/');?>">Home</a>
                                                </li>
                                                <li>
                                                    <a href="#">shop</a>
                                                </li>
                                                 
                                            </ul>
                                        </nav>
                                    </div>
                                    <div>
                                        <div class="icon-nav d-none d-sm-block">
                                            <ul>
                                                <li class="onhover-div mobile-search">
                                                    <div><img src="<?php echo base_url();?>multikart/assets/images/icon/search.png"
                                                            onclick="openSearch()" class="img-fluid blur-up lazyload"
                                                            alt="">
                                                        <i class="ti-search" onclick="openSearch()"></i></div>
                                                </li>
                                                
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </header>
        
    </div>
    <!-- loader end -->


    <!-- header start -->
    <header class="header-tools">
        <div class="mobile-fix-option"></div>
        <div class="top-header">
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
                            <li><a style="color:#ffffff" href="<?php echo base_url('Customer/profile/'); ?>" data-lng="en">
                                    <i class="fa fa-user" aria-hidden="true"></i>
                                    <?php echo session()->get('customername');?></a></li>
                            <li><a href="<?php echo base_url('login/logout'); ?>" style="color:#ffffff"
                                    data-lng="es">Logout</a></li>
                            <?php else : ?>
                            <li><a style="color:#ffffff" href="<?php echo base_url('login')?>" data-lng="en"> <i
                                        class="fa fa-user" aria-hidden="true"></i> Login</a></li>
                            <li><a href="<?php echo base_url('registration'); ?>" style="color:#ffffff" data-lng="es">Create
                                    a Account</a></li>
                            <?php endif; ?>

                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <div class="logo-menu-part">
            <div class="container">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="main-menu">
                            <div class="menu-left">
                                <div class="navbar">
                                    <a href="javascript:void(0)" onclick="openNav()">
                                        <div class="bar-style"> <i class="fa fa-bars sidebar-bar"
                                                aria-hidden="true"></i></div>
                                    </a>
                                    <div id="mySidenav" class="sidenav">
                                        <a href="javascript:void(0)" class="sidebar-overlay" onclick="closeNav()"></a>
                                        <nav>
                                            <div onclick="closeNav()">
                                                <div class="sidebar-back text-left">
                                                    <i class="fa fa-angle-left pr-2" aria-hidden="true"></i> Back
                                                </div>
                                            </div>
                                            <!-- Vertical Menu -->
                                            <ul id="sub-menu" class="sm pixelstrap sm-vertical">
                                                <?php
                                                    foreach ($query_cat->getResult() as $row_cat) { 
                                                    $cid =  $row_cat->cid; 
                                                    $cat_id = $row_cat->caegory_title;
                                                    $cat_name = $row_cat->cat_name; 
                                                    $sub_cat = $db->query("select * from sub_category where status=1 && cat_id= '{$cat_id}' order by sub_cat_name asc ");
                                                    $countdata = count($sub_cat->getResult());
                                                    if ($countdata > 0) {
                                                ?>
                                                <li><a href="<?php echo base_url('/products/gallery/' . $row_cat->caegory_title); ?>"><?php echo $cat_name ?></a>
                                                    <ul>
                                                        <?php foreach ($sub_cat->getResult() as $key => $value) { ?>
                                                        <li><a
                                                                href="<?php echo base_url('products/gallery/' . $value->cat_id . '/' . $value->sub_cat_title); ?>"><?php echo $value->sub_cat_name; ?></a>
                                                        </li>
                                                        <?php }?>
                                                    </ul>

                                                </li>
                                                <?php } else{ ?>
                                                <li><a href="<?php echo base_url('/products/gallery/' . $row_cat->caegory_title); ?>"><?php echo $cat_name ?></a>
                                                </li>
                                                <?php } }?>
                                            </ul>
                                        </nav>
                                    </div>
                                </div>
                                <div class="brand-logo">
                                <a href="<?php echo base_url()?>"><img style="height:60px;width:120px;" src="<?php echo base_url('uploads/images/company/'.Companydata()->logo);?>"
									class="img-fluid blur-up lazyload" alt=""></a>
                                </div>
                            </div>
                            <div class="menu-right pull-right">
                                <div>
                                    <nav id="main-nav">
                                        <div class="toggle-nav">
                                            <i class="fa fa-bars sidebar-bar"></i>
                                        </div>
                                        <!-- Horizontal menu -->
                                        <ul id="main-menu" class="sm pixelstrap sm-horizontal">
                                            <li>
                                                <div class="mobile-back text-right">Back<i class="fa fa-angle-right pl-2"
                                                        aria-hidden="true"></i></div>
                                            </li>
                                            <li>
                                                <a href="<?php echo base_url('/');?>">Home</a>

                                            </li>
                                            <li>
                                                <a href="#">shop</a>
                                                <ul>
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
                                            </li>

                                        </ul>
                                    </nav>
                                </div>
                                <div>
                                    <div class="icon-nav">
                                        <ul>
                                            <li class="onhover-div mobile-search">
                                                <div><img src="<?php echo base_url();?>multikart/assets/images/icon/search.png" onclick="openSearch()"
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
            </div>
        </div>
    </header>
    <!-- header end -->
