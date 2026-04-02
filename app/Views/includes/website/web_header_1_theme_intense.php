<!DOCTYPE html>
<html lang="zxx">

<head>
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
    <title><?php echo $title; ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta charset="utf-8" />
    <meta name="keywords" content="cmsn network" />

    <!-- Custom Theme files -->
    <link href="<?php echo base_url()?>web_asset/theme_intense/css/bootstrap.css" type="text/css" rel="stylesheet"
        media="all">
    <link href="<?php echo base_url()?>web_asset/theme_intense/css/style.css" type="text/css" rel="stylesheet"
        media="all">

    <link href="<?php echo base_url()?>web_asset/theme_intense/css/animation.css" type="text/css" rel="stylesheet"
        media="all">
    <!-- Owl Carousel -->
    <link rel="stylesheet" href="<?php echo base_url()?>web_asset/theme_intense/css/owl.carousel.css">
    <link rel="stylesheet" href="<?php echo base_url()?>web_asset/theme_intense/css/owl.theme.css">
    <link rel="stylesheet" href="<?php echo base_url()?>web_asset/theme_intense/css/owl.transitions.css">
    <!-- Prettyphoto Css -->
    <link rel="stylesheet" href="<?php echo base_url()?>web_asset/theme_intense/css/prettyPhoto.css">
    <link rel="stylesheet" href="<?php echo base_url()?>web_asset/theme_intense/css/animate.min.css">

    <link rel="stylesheet" href="<?php echo base_url()?>asset/css/editable/editable.css">
    <link rel="stylesheet" href="<?php echo base_url()?>asset/css/editable/clients.css">
    <!-- Theme CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link href="<?php echo base_url(); ?>asset/toastr/toastr.min.css" rel="stylesheet" />
    <script src="<?php echo base_url(); ?>web_asset/common/jquery.min.js"></script>
    <script src="<?php echo base_url()?>web_asset/theme_intense/js/owl.carousel.min.js"></script>






    <script>
    var base_url = "<?php echo base_url()?>";
    </script>

</head>


<?php 
	// $web_menu= $this->Index_model->getDataById('web_menu', '', '', 'id', 'desc', 1)->getFirstRow(); 
    $menuid=$web_menu->id ?? 0;
    $home=$web_menu->home ?? '';
    $about=$web_menu->about ?? '';
    $services=$web_menu->services ?? '';
    $clients=$web_menu->clients ?? '';

    $gallery=$web_menu->gallery ?? '';
    $blog=$web_menu->blog ?? '';    
    $onlineshop=$web_menu->onlineshop ?? '';
    $contact=$web_menu->contact ?? '';

    $homeshow=$web_menu->homeshow ?? '';
    $aboutshow=$web_menu->aboutshow ?? '';
    $serviceshow=$web_menu->serviceshow ?? '';
    $clientshow=$web_menu->clientshow ?? '';

    $galleryshow=$web_menu->galleryshow ?? '';
    $blogshow=$web_menu->blogshow ?? '';
    $onlineshopshow=$web_menu->onlineshopshow ?? '';
    $contactshow=$web_menu->contactshow ?? '';
 
  ?>


<body>


    <?php $this->view('sidebar/menu.php'); ?>
    <?php $this->view('sidebar/banner.php'); ?>
    <?php $this->view('sidebar/about.php'); ?>
    <?php $this->view('sidebar/service.php'); ?>
    <?php $this->view('sidebar/portfolio.php'); ?>
    <?php $this->view('sidebar/ourExpert.php'); ?>
    <?php $this->view('sidebar/testimonial.php'); ?>
    <?php $this->view('sidebar/blog.php'); ?>
    <?php $this->view('sidebar/gallery.php'); ?>
    <?php $this->view('sidebar/footerNav.php'); ?>
    <?php $this->view('sidebar/footerAddress.php'); ?>
    <?php $this->view('sidebar/footerMap.php'); ?>
    <?php $this->view('sidebar/footerConfigurations.php'); ?>

    <?php $this->view('sidebar/mission.php'); ?>
    <?php $this->view('sidebar/vision.php'); ?>
    <?php $this->view('sidebar/privacy.php'); ?>
    <?php $this->view('sidebar/clients.php'); ?>
    <?php $this->view('sidebar/work.php'); ?>
    <?php $this->view('sidebar/homeVideo.php'); ?>


    <div id="body_right_side">
        <!-- header -->
        <header id="home">
            <div class="container">
                <div class="header d-lg-flex justify-content-between align-items-center py-sm-3 py-2 px-sm-2 px-1">
                    <!-- logo -->
                    <div id="logo">
                        <h1><a href="<?php echo base_url('WebsiteTheme/index/'.$uri3)?>">
                                <img style="width:100%; height:60px;" class="admin-logo"
                                    src="<?php echo base_url('uploads/images/website/'.$wlogo);?>"
                                    alt="<?php echo $title;?>">
                            </a></h1>
                    </div>
                    <!-- //logo -->
                    <!-- nav -->
                    <p style="color:red"><?php $sesiondata= session()->get('AdminAccessName');?></p>
                    <div class="nav_w3ls ml-lg-5">
                        <nav>
                            <label for="drop" class="toggle">Menu</label>
                            <input type="checkbox" id="drop" />
                            <ul class="menu">
                                <?php if($homeshow==1){?>


                                <li><a href="<?php echo base_url('WebsiteTheme/index/'.$uri3)?>" class="active"><?php echo $home ?> </a></li>
                                <?php }?>
                                <?php if($aboutshow==1){?>
                                <li><a href="<?php echo base_url('WebsiteTheme/about/'.$uri3)?>"><?php echo $about ?></a></li>
                                <?php }?>


                                <?php if($serviceshow==1){?>

                                <li>
                                    <label for="drop-2" class="toggle toogle-2"><?php echo $services ?> <span
                                            class="fa fa-angle-down" aria-hidden="true"></span>
                                    </label>

                                    <a href="<?php echo base_url('WebsiteTheme/services/'.$uri3)?>"><?php echo $services ?>
                                        <span class="fa fa-angle-down" aria-hidden="true"></span></a>
                                    <input type="checkbox" id="drop-2" />
                                    <ul>
                                        <?php foreach($all_service_cat as $c_data){ ?>
                                        <li><a href="<?php echo base_url('WebsiteTheme/servicescategorywise/'.$c_data->id); ?>"
                                                class="drop-text"><?php echo $c_data->name; ?></a></li>
                                        <?php } ?>
                                    </ul>
                                </li>

                                <?php }?>


                                <?php if($clientshow==1){?>
                                <li><a
                                        href="<?php echo base_url('WebsiteTheme/ourclients/'.$uri3)?>"><?php echo $clients ?></a>
                                </li>
                                <?php }?>
                                <?php if($galleryshow==1){?>
                                <li><a href="<?php echo base_url('WebsiteTheme/gallery/'.$uri3)?>"><?php echo $gallery ?></a>
                                </li>
                                <?php }?>
                                <?php if($blogshow==1){?>
                                <li><a href="<?php echo base_url('WebsiteTheme/blog/'.$uri3)?>"><?php echo $blog ?></a></li>
                                <?php }?>

                                <?php if($contactshow==1){?>
                                <li><a href="<?php echo base_url('WebsiteTheme/contact/'.$uri3)?>"><?php echo $contact ?></a>
                                </li>
                                <?php }?>
                                <?php if($sesiondata) {?>
                                <li class="admincustom"><a href="<?php echo base_url('admin/ecommercedashboard')?>"
                                        target="_blank">Admin</a> </li>
                                <?php } ?>

                                <?php if($sesiondata) {?>
                                <div class="edit-icon-header">

                                    <a id="menu-custom"
                                        onclick="menueditable(<?php echo $menuid ?>);openNavForMenu()"><i
                                            class="fa fa-pencil"></i></a>

                                </div>
                                <?php } ?>
                            </ul>
                        </nav>
                    </div>
                    <!-- //nav -->
                </div>
            </div>
        </header>
        <!-- //header -->
