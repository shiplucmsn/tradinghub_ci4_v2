

    <!--Google font-->
    <link href="https://fonts.googleapis.com/css?family=Lato:300,400,700,900" rel="stylesheet">

    <!-- Icons -->
    <link rel="stylesheet" type="text/css" href="<?php
$db = \Config\Database::connect(); echo base_url();?>multikart/assets/css/fontawesome.css">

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
    <link rel="stylesheet" type="text/css" href="<?php echo base_url();?>multikart/assets/css/color16.css" media="screen" id="color">
    <!-- customs -->
    <link rel="stylesheet" type="text/css" href="<?php echo base_url();?>assets/css/customs.css">

</head>

<body class="bg_cls">

    <!-- loader start -->
    <div class="loader_skeleton">
        <header class="header-5">
            <div class="container">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="main-menu">
                            <div class="menu-left">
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
                                            <?php
                                                foreach (querycatdata() as $row_cat) { 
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
                                <div class="top-header d-none d-sm-block">
                                    <ul class="header-dropdown">
                                        <?php  if (session()->get('userAccessId')) : ?>
                                        <li><a    href="<?php echo base_url('Customer/profile/'); ?>" data-lng="en">
                                                <i class="fa fa-user" aria-hidden="true"></i>
                                                <?php echo session()->get('customername');?></a></li>
                                        <li><a   href="<?php echo base_url('login/logout'); ?>" 
                                                data-lng="es">Logout</a></li>
                                        <?php else : ?>
                                        <li><a   href="<?php echo base_url('login')?>" data-lng="en"> <i
                                                    class="fa fa-user" aria-hidden="true"></i> Login</a></li>
                                        <li><a   href="<?php echo base_url('registration'); ?>"  data-lng="es">Create
                                                a Account</a></li>
                                        <?php endif; ?>

                                    </ul>
                                </div>
                                <div>
                                    <div class="icon-nav d-none d-sm-block">
                                        <ul>
                                            <li class="onhover-div mobile-search">
                                                <div><img src="<?php echo base_url();?>multikart/assets/images/jewellery/icon/search.png"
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
        </header>
        <div class="home-slider h-100vh">
            <div class="home"></div>
        </div>
        
    </div>
    <!-- loader end -->


    <!-- header start -->
    <header class="header-5">
        <div class="mobile-fix-option"></div>
        <div class="container">
            <div class="row">
                <div class="col-sm-12">
                    <div class="main-menu">
                        <div class="menu-left">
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
                                        <?php
                                                foreach (querycatdata() as $row_cat) { 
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
                            <div class="top-header">
                            <ul class="header-dropdown">
                                <?php  if (session()->get('userAccessId')) : ?>
                                <li><a    href="<?php echo base_url('Customer/profile/'); ?>" data-lng="en">
                                        <i class="fa fa-user" aria-hidden="true"></i>
                                        <?php echo session()->get('customername');?></a></li>
                                <li><a   href="<?php echo base_url('login/logout'); ?>" 
                                        data-lng="es">Logout</a></li>
                                <?php else : ?>
                                <li><a   href="<?php echo base_url('login')?>" data-lng="en"> <i
                                            class="fa fa-user" aria-hidden="true"></i> Login</a></li>
                                <li><a   href="<?php echo base_url('registration'); ?>"  data-lng="es">Create
                                        a Account</a></li>
                                <?php endif; ?>

                            </ul>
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
    </header>
    <!-- header end -->

