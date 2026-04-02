<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
 	<meta http-equiv="X-UA-Compatible" content="IE=edge">
 	<meta name="viewport" content="width=device-width,initial-scale=1">
 	<meta name="description" content="<?php echo Companydata()->company_name; ?>">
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
    <link rel="stylesheet" type="text/css" href="<?php echo base_url();?>multikart/assets/css/color6.css" media="screen" id="color">

</head>

<body>


    <!-- header start -->
    <header class="full-scroll-menu">
        <div class="mobile-fix-option"></div>
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-12">
                    <div class="main-menu">
                        <div class="menu-left">
                            <div class="navbar">
                                <a href="javascript:void(0)" onclick="openNav()">
                                    <div class="bar-style"><i class="fa fa-bars sidebar-bar" aria-hidden="true"></i>
                                    </div>
                                </a>
                                <div id="mySidenav" class="sidenav">
                                    <a href="javascript:void(0)" class="sidebar-overlay" onclick="closeNav()"></a>
                                    <nav>
                                        <div onclick="closeNav()">
                                            <div class="sidebar-back text-left"><i class="fa fa-angle-left pr-2"
                                                    aria-hidden="true"></i> Back</div>
                                        </div>
                                        <!-- Vertical Menu -->
                                        <ul id="sub-menu" class="sm pixelstrap sm-vertical">
                                            <li><a href="#">mega menu</a>
                                                <ul class="mega-menu clothing-menu">
                                                    <li>
                                                        <div class="row m-0">
                                                            <div class="col-xl-4">
                                                                <div class="link-section">
                                                                    <h5>women's fashion</h5>
                                                                    <ul>
                                                                        <li><a href="#">dresses</a></li>
                                                                        <li><a href="#">skirts</a></li>
                                                                        <li><a href="#">westarn wear</a></li>
                                                                        <li><a href="#">ethic wear</a></li>
                                                                        <li><a href="#">sport wear</a></li>
                                                                    </ul>
                                                                    <h5>men's fashion</h5>
                                                                    <ul>
                                                                        <li><a href="#">sports wear</a></li>
                                                                        <li><a href="#">western wear</a></li>
                                                                        <li><a href="#">ethic wear</a></li>
                                                                    </ul>
                                                                </div>
                                                            </div>
                                                            <div class="col-xl-4">
                                                                <div class="link-section">
                                                                    <h5>accessories</h5>
                                                                    <ul>
                                                                        <li><a href="#">fashion jewellery</a></li>
                                                                        <li><a href="#">caps and hats</a></li>
                                                                        <li><a href="#">precious jewellery</a></li>
                                                                        <li><a href="#">necklaces</a></li>
                                                                        <li><a href="#">earrings</a></li>
                                                                        <li><a href="#">wrist wear</a></li>
                                                                        <li><a href="#">ties</a></li>
                                                                        <li><a href="#">cufflinks</a></li>
                                                                        <li><a href="#">pockets squares</a></li>
                                                                    </ul>
                                                                </div>
                                                            </div>
                                                            <div class="col-xl-4">
                                                                <a href="#" class="mega-menu-banner"><img
                                                                        src="<?php echo base_url();?>multikart/assets/images/mega-menu/vegetable-fruits/1.jpg"
                                                                        alt="" class="img-fluid blur-up lazyload"></a>
                                                            </div>
                                                        </div>
                                                    </li>
                                                </ul>
                                            </li>
                                            <li>
                                                <a href="#">Home</a>
                                                <ul>
                                                    <li>
                                                        <a href="#">new demos <span class="new-tag">new</span></a>
                                                        <ul>
                                                            <li><a target="_blank" href="tools.html">tools</a></li>
                                                            <li><a target="_blank"
                                                                    href="marketplace-demo.html">marketplace</a></li>
                                                            <li><a target="_blank" href="game.html">game</a></li>
                                                            <li><a target="_blank" href="gym-product.html">gym</a></li>
                                                            <li><a target="_blank" href="marijuana.html">marijuana</a>
                                                            </li>
                                                            <li><a target="_blank" href="left_sidebar-demo.html">left
                                                                    sidebar</a></li>
                                                            <li><a target="_blank" href="jewellery.html">jewellery</a>
                                                            </li>
                                                            <li><a target="_blank" href="pets.html">pets</a></li>
                                                            <li><a target="_blank" href="metro.html">metro</a></li>
                                                            <li><a target="_blank" href="video-slider.html">video
                                                                    slider</a></li>
                                                        </ul>
                                                    </li>
                                                    <li>
                                                        <a href="#">clothing</a>
                                                        <ul>
                                                            <li><a target="_blank" href="index.html">fashion 1</a></li>
                                                            <li><a target="_blank" href="fashion-2.html">fashion 2</a>
                                                            </li>
                                                            <li><a target="_blank" href="fashion-3.html">fashion 3</a>
                                                            </li>
                                                            <li><a target="_blank" href="kids.html">kids</a></li>
                                                        </ul>
                                                    </li>
                                                    <li><a target="_blank" href="watch.html">watch</a></li>
                                                    <li><a target="_blank" href="shoes.html">shoes</a></li>
                                                    <li>
                                                        <a href="#">electronics</a>
                                                        <ul>
                                                            <li><a target="_blank" href="electronic-1.html">electronic
                                                                    1</a></li>
                                                            <li><a target="_blank" href="electronic-2.html">electronic
                                                                    2</a></li>
                                                        </ul>
                                                    </li>
                                                    <li><a target="_blank" href="bags.html">bags</a></li>
                                                    <li><a target="_blank" href="nursery.html">nursery</a></li>
                                                    <li><a target="_blank" href="flower.html">flower</a></li>
                                                    <li><a target="_blank" href="vegetables.html">vegetable</a></li>
                                                    <li><a target="_blank" href="beauty.html">beauty</a></li>
                                                    <li><a target="_blank" href="light.html">light</a></li>
                                                    <li><a target="_blank" href="furniture.html">furniture</a></li>
                                                    <li><a target="_blank" href="goggles.html">googles</a></li>
                                                    <li>
                                                        <a href="#">basics</a>
                                                        <ul>
                                                            <li><a target="_blank"
                                                                    href="lookbook-demo.html">lookbook</a></li>
                                                            <li><a target="_blank"
                                                                    href="instagram-shop.html">instagram</a></li>
                                                            <li><a target="_blank" href="video.html">video</a></li>
                                                            <li><a target="_blank" href="parallax.html">parallax</a>
                                                            </li>
                                                            <li><a target="_blank" href="full-page.html">full page</a>
                                                            </li>
                                                        </ul>
                                                    </li>
                                                </ul>
                                            </li>
                                            <li>
                                                <a href="#">shop</a>
                                                <ul>
                                                    <li><a href="category-page.html">left sidebar</a></li>
                                                    <li><a href="category-page(right).html">right sidebar</a></li>
                                                    <li><a href="category-page(no-sidebar).html">no sidebar</a></li>
                                                    <li><a href="category-page(sidebar-popup).html">sidebar popup</a>
                                                    </li>
                                                    <li><a href="category-page(metro).html">metro <span
                                                                class="new-tag">new</span></a></li>
                                                    <li><a href="category-page(full-width).html">full width <span
                                                                class="new-tag">new</span></a></li>
                                                    <li><a href="category-page(infinite-scroll).html">infinite
                                                            scroll</a></li>
                                                    <li><a href=category-page(3-grid).html>three grid</a></li>
                                                    <li><a href="category-page(6-grid).html">six grid</a></li>
                                                    <li><a href="category-page(list-view).html">list view</a></li>
                                                </ul>
                                            </li>
                                            <li>
                                                <a href="#">product</a>
                                                <ul>
                                                    <li>
                                                        <a href="#">sidebar</a>
                                                        <ul>
                                                            <li><a href="product-page.html">left sidebar</a></li>
                                                            <li><a href="product-page(right-sidebar).html">right
                                                                    sidebar</a></li>
                                                            <li><a href="product-page(no-sidebar).html">no sidebar</a>
                                                            </li>
                                                        </ul>
                                                    </li>
                                                    <li>
                                                        <a href="#">thumbnail image</a>
                                                        <ul>
                                                            <li><a href="product-page(left-image).html">left image</a>
                                                            </li>
                                                            <li><a href="product-page(right-image).html">right image</a>
                                                            </li>
                                                            <li><a href="product-page(image-outside).html">image outside
                                                                    <span class="new-tag">new</span></a></li>
                                                        </ul>
                                                    </li>
                                                    <li>
                                                        <a href="#">three column</a>
                                                        <ul>
                                                            <li><a href="product-page(3-col-left).html">thumbnail
                                                                    left</a></li>
                                                            <li><a href="product-page(3-col-right).html">thumbnail
                                                                    right</a></li>
                                                            <li><a href="product-page(3-column).html">thubnail
                                                                    bottom</a></li>
                                                        </ul>
                                                    </li>
                                                    <li><a href="product-page(4-image).html">four image <span
                                                                class="new-tag">new</span></a></li>
                                                    <li><a href="product-page(sticky).html">sticky</a></li>
                                                    <li><a href="product-page(accordian).html">accordian</a></li>
                                                    <li><a href="product-page(bundle).html">bundle<span
                                                                class="new-tag">new</span></a></li>
                                                    <li><a href="product-page(image-swatch).html">image swatch <span
                                                                class="new-tag">new</span></a></li>
                                                    <li><a href="product-page(vertical-tab).html">vertical tab</a></li>
                                                </ul>
                                            </li>
                                            <li><a href="#">pages</a>
                                                <ul>
                                                    <li>
                                                        <a href="#">vendor <span class="new-tag">new</span></a>
                                                        <ul>
                                                            <li><a href="vendor-dashboard.html">vendor dashboard</a>
                                                            </li>
                                                            <li><a href="vendor-profile.html">vendor profile</a></li>
                                                            <li><a href="become-vendor.html">become vendor</a></li>
                                                        </ul>
                                                    </li>
                                                    <li>
                                                        <a href="#">account</a>
                                                        <ul>
                                                            <li><a href="product-page(left-image).html">account <span
                                                                        class="new-tag">new</span></a></li>
                                                            <li><a href="product-page(right-image).html">order history
                                                                    <span class="new-tag">new</span></a></li>
                                                            <li><a href="wishlist.html">wishlist</a></li>
                                                            <li><a href="cart.html">cart</a></li>
                                                            <li><a href="dashboard.html">Dashboard</a></li>
                                                            <li><a href="login.html">login</a></li>
                                                            <li><a href="register.html">register</a></li>
                                                            <li><a href="contact.html">contact</a></li>
                                                            <li><a href="forget_pwd.html">forget password</a></li>
                                                            <li><a href="profile.html">profile <span
                                                                        class="new-tag">new</span></a></li>
                                                            <li><a href="checkout.html">checkout</a></li>
                                                        </ul>
                                                    </li>
                                                    <li><a href="about-page.html">about us</a></li>
                                                    <li><a href="search.html">search</a></li>
                                                    <li><a href="typography.html">typography <span
                                                                class="new-tag">new</span></a></li>
                                                    <li><a href="review.html">review <span
                                                                class="new-tag">new</span></a></li>
                                                    <li><a href="order-success.html">order success</a></li>
                                                    <li>
                                                        <a href="#">compare</a>
                                                        <ul>
                                                            <li><a href="compare.html">compare</a></li>
                                                            <li><a href="compare-2.html">compare-2 <span
                                                                        class="new-tag">new</span></a></li>
                                                        </ul>
                                                    </li>
                                                    <li><a href="collection.html">collection</a></li>
                                                    <li><a href="lookbook.html">lookbook</a></li>
                                                    <li><a href="sitemap.html">site map <span
                                                                class="new-tag">new</span></a></li>
                                                    <li><a href="404.html">404</a></li>
                                                    <li><a href="coming-soon.html">coming soon <span
                                                                class="new-tag">new</span></a></li>
                                                    <li><a href="faq.html">FAQ</a></li>
                                                </ul>
                                            </li>
                                            <li>
                                                <a href="#">blog</a>
                                                <ul>
                                                    <li><a href="blog-page.html">left sidebar</a></li>
                                                    <li><a href="blog(right-sidebar).html">right sidebar</a></li>
                                                    <li><a href="blog(no-sidebar).html">no sidebar</a></li>
                                                    <li><a href="blog-details.html">blog details</a></li>
                                                </ul>
                                            </li>
                                        </ul>
                                    </nav>
                                </div>
                            </div>
                            <div class="brand-logo">
                            <a href="#"> 
                                     <img src="<?php echo base_url('uploads/images/company/'.Companydata()->logo);?>" class="img-fluid blur-up lazyload" style="height:60px;width:120px;"
										alt="<?php echo Companydata()->company_name; ?>">
                                </a>
                            </div>
                        </div>
                        <div class="menu-right pull-right">
                            <div>
                                <div class="icon-nav">
                                    <ul>
                                        <li class="onhover-div mobile-search">
                                            <div><img src="<?php echo base_url();?>multikart/assets/images/icon/search.png" onclick="openSearch()"
                                                    class="img-fluid blur-up lazyload" alt=""> <i class="ti-search"
                                                    onclick="openSearch()"></i></div>
                                            <div id="search-overlay" class="search-overlay">
                                                <div><span class="closebtn" onclick="closeSearch()"
                                                        title="Close Overlay">×</span>
                                                    <div class="overlay-content">
                                                        <div class="container">
                                                            <div class="row">
                                                                <div class="col-xl-12">
                                                                    <form>
                                                                        <div class="form-group">
                                                                            <input type="text" class="form-control"
                                                                                id="exampleInputPassword1"
                                                                                placeholder="Search a Product">
                                                                        </div>
                                                                        <button type="submit" class="btn btn-primary"><i
                                                                                class="fa fa-search"></i></button>
                                                                    </form>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </li>
                                        <li class="onhover-div mobile-setting">
                                            <div><img src="<?php echo base_url();?>multikart/assets/images/icon/setting.png"
                                                    class="img-fluid blur-up lazyload" alt=""> <i
                                                    class="ti-settings"></i></div>
                                            <div class="show-div setting">
                                                <h6>language</h6>
                                                <ul>
                                                    <li><a href="#">english</a></li>
                                                    <li><a href="#">french</a></li>
                                                </ul>
                                                <h6>currency</h6>
                                                <ul class="list-inline">
                                                    <li><a href="#">euro</a></li>
                                                    <li><a href="#">rupees</a></li>
                                                    <li><a href="#">pound</a></li>
                                                    <li><a href="#">doller</a></li>
                                                </ul>
                                            </div>
                                        </li>
                                        <li class="onhover-div mobile-cart">
                                            <div><img src="<?php echo base_url();?>multikart/assets/images/icon/cart.png"
                                                    class="img-fluid blur-up lazyload" alt=""> <i
                                                    class="ti-shopping-cart"></i></div>
                                            <ul class="show-div shopping-cart">
                                                <li>
                                                    <div class="media">
                                                        <a href="#"><img class="mr-3"
                                                                src="<?php echo base_url();?>multikart/assets/images/vegetables/pro/6.jpg" alt=""></a>
                                                        <div class="media-body">
                                                            <a href="#">
                                                                <h4>item name</h4>
                                                            </a>
                                                            <h4><span>1 x $ 299.00</span></h4>
                                                        </div>
                                                    </div>
                                                    <div class="close-circle"><a href="#"><i class="fa fa-times"
                                                                aria-hidden="true"></i></a></div>
                                                </li>
                                                <li>
                                                    <div class="media">
                                                        <a href="#"><img class="mr-3"
                                                                src="<?php echo base_url();?>multikart/assets/images/vegetables/pro/9.jpg" alt=""></a>
                                                        <div class="media-body">
                                                            <a href="#">
                                                                <h4>item name</h4>
                                                            </a>
                                                            <h4><span>1 x $ 299.00</span></h4>
                                                        </div>
                                                    </div>
                                                    <div class="close-circle"><a href="#"><i class="fa fa-times"
                                                                aria-hidden="true"></i></a></div>
                                                </li>
                                                <li>
                                                    <div class="total">
                                                        <h5>subtotal : <span>$299.00</span></h5>
                                                    </div>
                                                </li>
                                                <li>
                                                    <div class="buttons"><a href="cart.html" class="view-cart">view
                                                            cart</a> <a href="#" class="checkout">checkout</a></div>
                                                </li>
                                            </ul>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>
    <!-- header end -->


    <!-- home slider start -->
    <div class="home-slider fullpage full-slider">
        <div>
            <div class="home text-left p-left">
                <img src="<?php echo base_url();?>multikart/assets/images/home-banner/25.jpg" alt="" class="bg-img blur-up lazyload">
                <div class="container">
                    <div class="row">
                        <div class="col">
                            <div class="slider-contain">
                                <div>
                                    <h1>fresh coffee<br>& cup</h1>
                                    <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem
                                        Ipsum has been the industry's standard dummy text ever since the 1500</p><a
                                        href="#" class="btn btn-solid">view collection</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div>
            <div class="home text-left p-left">
                <img src="<?php echo base_url();?>multikart/assets/images/home-banner/24.jpg" alt="" class="bg-img blur-up lazyload">
                <div class="container">
                    <div class="row">
                        <div class="col">
                            <div class="slider-contain">
                                <div>
                                    <h1>fresh vegetable<br>& fruit</h1>
                                    <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem
                                        Ipsum has been the industry's standard dummy text ever since the 1500</p><a
                                        href="#" class="btn btn-solid">view collection</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div>
            <div class="home text-left p-left">
                <img src="<?php echo base_url();?>multikart/assets/images/home-banner/23.jpg" alt="" class="bg-img blur-up lazyload">
                <div class="container">
                    <div class="row">
                        <div class="col">
                            <div class="slider-contain">
                                <div>
                                    <h1>fresh strabery<br>& ice-cream</h1>
                                    <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem
                                        Ipsum has been the industry's standard dummy text ever since the 1500</p><a
                                        href="#" class="btn btn-solid">view collection</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div>
            <div class="home text-left p-left">
                <img src="<?php echo base_url();?>multikart/assets/images/home-banner/26.jpg" alt="" class="bg-img blur-up lazyload">
                <div class="container">
                    <div class="row">
                        <div class="col">
                            <div class="slider-contain">
                                <div>
                                    <h1>fresh fruit<br>& juice</h1>
                                    <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem
                                        Ipsum has been the industry's standard dummy text ever since the 1500</p><a
                                        href="#" class="btn btn-solid">view collection</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- home slider end -->


    <!--footer section -->
    <footer class="full-scroll-footer">
        <div class="sub-footer">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-xl-6 col-md-6 col-sm-12">
                        <div class="footer-end">
                        <p><i class="fa fa-copyright" aria-hidden="true"></i> All Data Reserve in <a href="http://ecommrs.com/">ecommrs.com</a></p>
                       
                        </div>
                    </div>
                    <div class="col-xl-6 col-md-6 col-sm-12">
                        <div class="payment-card-bottom text-right">
                            <p>Contact us: 123 456 7890</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>
    <!--footer section end -->


    <!--modal popup start-->
    <div class="modal fade bd-example-modal-lg theme-modal" id="exampleModal" tabindex="-1" role="dialog"
        aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-body modal6">
                    <div class="container-fluid p-0">
                        <div class="row">
                            <div class="col-12">
                                <div class="modal-bg">
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                            aria-hidden="true">&times;</span></button>
                                    <div class="offer-content"><img src="<?php echo base_url();?>multikart/assets/images/Offer-banner.png"
                                            class="img-fluid blur-up lazyload" alt="">
                                        <h2>newsletter</h2>
                                        <form
                                            action="https://pixelstrap.us19.list-manage.com/subscribe/post?u=5a128856334b598b395f1fc9b&amp;id=082f74cbda"
                                            class="auth-form needs-validation" method="post"
                                            id="mc-embedded-subscribe-form" name="mc-embedded-subscribe-form"
                                            target="_blank">
                                            <div class="form-group mx-sm-3">
                                                <input type="text" class="form-control" name="EMAIL" id="mce-EMAIL"
                                                    placeholder="Enter your email" required="required">
                                                <button type="submit" class="btn btn-solid"
                                                    id="mc-submit">subscribe</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--modal popup end-->

     <!-- theme setting -->
     <div id="setting_box" class="setting-box">
		<a href="javascript:void(0)" class="overlay" onclick="closeSetting()"></a>
		<div class="setting_box_body">
			
			<div class="setting-body">
			 
				<div class="setting-contant">
					<ul class="color-box">
						<li>
							<input id="ColorPicker1" type="color" value="#ff4c3b" name="Background">
							<span>theme deafult color</span>
						</li>
					</ul>
				</div>
			</div>
		</div>
	</div>
	<!-- theme setting -->

    <!-- Add to cart modal popup start-->
    <div class="modal fade bd-example-modal-lg theme-modal cart-modal" id="addtocart" tabindex="-1" role="dialog"
        aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-body modal1">
                    <div class="container-fluid p-0">
                        <div class="row">
                            <div class="col-12">
                                <div class="modal-bg addtocart">
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                    <div class="media">
                                        <a href="#">
                                            <img class="img-fluid blur-up lazyload pro-img"
                                                src="<?php echo base_url();?>multikart/assets/images/fashion/product/43.jpg" alt="">
                                        </a>
                                        <div class="media-body align-self-center text-center">
                                            <a href="#">
                                                <h6>
                                                    <i class="fa fa-check"></i>Item
                                                    <span>men full sleeves</span>
                                                    <span> successfully added to your Cart</span>
                                                </h6>
                                            </a>
                                            <div class="buttons">
                                                <a href="#" class="view-cart btn btn-solid">Your cart</a>
                                                <a href="#" class="checkout btn btn-solid">Check out</a>
                                                <a href="#" class="continue btn btn-solid">Continue shopping</a>
                                            </div>

                                            <div class="upsell_payment">
                                                <img src="<?php echo base_url();?>multikart/assets/images/payment_cart.png"
                                                    class="img-fluid blur-up lazyload" alt="">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="product-section">
                                        <div class="col-12 product-upsell text-center">
                                            <h4>Customers who bought this item also.</h4>
                                        </div>
                                        <div class="row" id="upsell_product">
                                            <div class="product-box col-sm-3 col-6">
                                                <div class="img-wrapper">
                                                    <div class="front">
                                                        <a href="#">
                                                            <img src="<?php echo base_url();?>multikart/assets/images/fashion/product/1.jpg"
                                                                class="img-fluid blur-up lazyload mb-1"
                                                                alt="cotton top">
                                                        </a>
                                                    </div>
                                                    <div class="product-detail">
                                                        <h6><a href="#"><span>cotton top</span></a></h6>
                                                        <h4><span>$25</span></h4>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="product-box col-sm-3 col-6">
                                                <div class="img-wrapper">
                                                    <div class="front">
                                                        <a href="#">
                                                            <img src="<?php echo base_url();?>multikart/assets/images/fashion/product/34.jpg"
                                                                class="img-fluid blur-up lazyload mb-1"
                                                                alt="cotton top">
                                                        </a>
                                                    </div>
                                                    <div class="product-detail">
                                                        <h6><a href="#"><span>cotton top</span></a></h6>
                                                        <h4><span>$25</span></h4>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="product-box col-sm-3 col-6">
                                                <div class="img-wrapper">
                                                    <div class="front">
                                                        <a href="#">
                                                            <img src="<?php echo base_url();?>multikart/assets/images/fashion/product/13.jpg"
                                                                class="img-fluid blur-up lazyload mb-1"
                                                                alt="cotton top">
                                                        </a>
                                                    </div>
                                                    <div class="product-detail">
                                                        <h6><a href="#"><span>cotton top</span></a></h6>
                                                        <h4><span>$25</span></h4>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="product-box col-sm-3 col-6">
                                                <div class="img-wrapper">
                                                    <div class="front">
                                                        <a href="#">
                                                            <img src="<?php echo base_url();?>multikart/assets/images/fashion/product/19.jpg"
                                                                class="img-fluid blur-up lazyload mb-1"
                                                                alt="cotton top">
                                                        </a>
                                                    </div>
                                                    <div class="product-detail">
                                                        <h6><a href="#"><span>cotton top</span></a></h6>
                                                        <h4><span>$25</span></h4>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Add to cart modal popup end-->


    <!-- tap to top start -->
    <div class="tap-top">
        <div><i class="fa fa-angle-double-up"></i></div>
    </div>
    <!-- tap to top end -->


    <!-- latest jquery-->
    <script src="<?php echo base_url();?>multikart/assets/js/jquery-3.3.1.min.js"></script>

    <!-- menu js-->
    <script src="<?php echo base_url();?>multikart/assets/js/menu.js"></script>

    <!-- lazyload js-->
    <script src="<?php echo base_url();?>multikart/assets/js/lazysizes.min.js"></script>

    <!-- popper js-->
    <script src="<?php echo base_url();?>multikart/assets/js/popper.min.js"></script>

    <!-- slick js-->
    <script src="<?php echo base_url();?>multikart/assets/js/slick.js"></script>

    <!-- Bootstrap js-->
    <script src="<?php echo base_url();?>multikart/assets/js/bootstrap.js"></script>

    <!-- Bootstrap Notification js-->
    <script src="<?php echo base_url();?>multikart/assets/js/bootstrap-notify.min.js"></script>

    <!-- Theme js-->
    <script src="<?php echo base_url();?>multikart/assets/js/script.js"></script>

    <script>
        
        function openSearch() {
            document.getElementById("search-overlay").style.display = "block";
        }

        function closeSearch() {
            document.getElementById("search-overlay").style.display = "none";
        }
    </script>
</body>

</html>
