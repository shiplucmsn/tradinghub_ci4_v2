<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $title;?></title>

    <script src="<?php echo base_url();?>assets/javascript/jquery-3.4.1.min.js"></script>
    <!-- <script src="<?php echo base_url();?>asset/js/jquery.min.js"></script> -->
    <link href="<?php echo base_url();?>asset/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Lato&display=swap" rel="stylesheet">
    <!-- <link href="<?php echo base_url();?>asset/fonts/css/font-awesome.min.css" rel="stylesheet"> -->
    <link href="<?php echo base_url();?>asset/css/animate.min.css" rel="stylesheet">
    <link href="<?php echo base_url();?>asset/css/custom.css" rel="stylesheet">


    <link rel="stylesheet" href="<?php echo base_url();?>asset/css/dataTables.responsive.css" />
    <link rel="stylesheet" href="<?php echo base_url();?>asset/css/dataTables.bootstrap.css" />
    <script src="<?php echo base_url()?>asset/js/jquery.dataTables.min.js"></script>
    <script src="<?php echo base_url()?>asset/js/dataTables.responsive.js"></script>
    <script src="<?php echo base_url()?>asset/js/dataTables.bootstrap.min.js"></script>

    <link rel="stylesheet" href="<?php echo base_url();?>asset/lightbox/simpleLightbox.min.css" />
    <script src="<?php echo base_url()?>asset/lightbox/simpleLightbox.min.js"></script>


    <script src="<?php echo base_url();?>assets/ckeditor/ckeditor.js"></script>


    <!-- MetisMenu CSS -->
    <link href="<?php echo base_url()?>assets/pos/vendor/metisMenu/metisMenu.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="<?php echo base_url()?>assets/pos/dist/css/sb-admin-2.css" rel="stylesheet">
    <link href="<?php echo base_url()?>assets/pos/dist/css/custom.css" rel="stylesheet">

    <!-- Morris Charts CSS -->
    <link href="<?php echo base_url()?>assets/pos/vendor/morrisjs/morris.css" rel="stylesheet">
    <!-- Custom Fonts -->
    <link href="<?php echo base_url()?>assets/pos/vendor/font-awesome/css/font-awesome.min.css" rel="stylesheet"
        type="text/css">
    <!-- Metis Menu Plugin JavaScript -->
    <script src="<?php echo base_url()?>assets/pos/vendor/metisMenu/metisMenu.min.js"></script>

    <!-- Morris Charts JavaScript -->
    <script src="<?php echo base_url()?>assets/pos/vendor/raphael/raphael.min.js"></script>
    <script src="<?php echo base_url()?>assets/pos/vendor/morrisjs/morris.min.js"></script>


    <!-- Custom Theme JavaScript -->
    <script src="<?php echo base_url()?>assets/pos/dist/js/sb-admin-2.js"></script>
    <script src="<?php echo base_url()?>asset/js/supplier.js"></script>

    <script src="<?php echo base_url(); ?>asset/js/axios.min.js"></script>
    <link href="<?php echo base_url('asset_aus_hub/custom/toastr.min.css');?>" rel="stylesheet" />
    <script src="<?php echo base_url('asset_aus_hub/custom/toastr.min.js');?>"></script>

    <link href="<?php echo base_url('asset_aus_hub/custom/bootstrap-datetimepicker.css');?>" rel="stylesheet" />
    <script type="text/javascript" src="<?php echo base_url('asset_aus_hub/custom/moment.js');?>"></script>

    <script type="text/javascript"
        src="<?php echo base_url('asset_aus_hub/custom/	bootstrap-datetimepicker.min.js');?>"></script>



    <!------------------- datepicker -------------------->
    <link rel="stylesheet"
        href="<?php echo base_url('asset/timepicker/'); ?>css/bootstrap-material-datetimepicker.css" />
    <link href='<?php echo base_url('asset_aus_hub/custom/css.css');?>' rel='stylesheet' type='text/css'>
    <link href="<?php echo base_url('asset_aus_hub/custom/icon.css');?>" rel="stylesheet">

    <script type="text/javascript"
        src="<?php echo base_url('asset/timepicker/'); ?>js/bootstrap-material-datetimepicker.js"></script>
    <!------------------- End datepicker -------------------->



<body class="nav-md">
    <!-- admin top header  -->
    <div class="top_nav">
        <div class="nav_menu">
            <div class="navbar-header col-lg-2 col-md-2 col-sm-3 col-xs-12"
                style="height: 58px; background:none repeat scroll 0 0 #607d8b38;">
                <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-collapse">
                    <span class="sr-only">Toggle navigation</span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                </button>
                <a class="navbar-brand" href="<?php echo base_url('admin/websiteAdminDashboard/')?>">
                    <img width="138" style="width:138px; height:34px;" height="34" class="admin-logo"
                        src="<?php echo base_url('uploads/images/company/'.$clogo);?>" alt="<?php echo $cname;?>">
                </a>

            </div>
            <div class="navbar-btn sidebar-toggle navbar-brand" id="clickleftber">
                <img width="33" class="switchingicon"
                    src="<?php echo base_url('assets/icons/slide-left-on-a-row.png'); ?>">
            </div>

            <ul class="nav navbar-top-links navbar-right">

                <!-- /.dropdown -->
                <li class="dropdown">
                    <a class="dropdown-toggle" data-toggle="dropdown" href="#">
                        <i class="fa fa-user fa-fw"></i> <i class="fa fa-caret-down"></i>
                    </a>
                    <ul class="dropdown-menu dropdown-user">
                        <li><a href="#"><i class="fa fa-user fa-fw"></i>
                                <?php echo session()->get('AdminAccessName');?></a></li>
                        <li class="divider"></li>
                        <li><a href="<?php echo base_url('Admin/logout');?>"><i class="fa fa-sign-out fa-fw"></i>
                                Logout</a></li>
                    </ul>
                    <!-- /.dropdown-user -->
                </li>
                <!-- /.dropdown -->
            </ul>
            <!-- /.navbar-top-links -->

        </div>
    </div>
    <!-- left side bar  -->
    <div class="col-lg-2 col-md-2 col-sm-3 col-xs-12 printleft left-side"
        style="margin:0; padding:0;background: #ededed;">
        <div class="navbar-default sidebar" role="navigation">
            <div class="sidebar-nav navbar-collapse">
                <ul class="nav" id="side-menu">
                    <li>
                        <a href="<?php echo base_url('admin/websiteAdminDashboard')?>">
                            <img src="<?php echo base_url('assets/icons/dashboard.png'); ?>" width="30">
                            Dashboard</a>
                    </li>

                    <!--Website  -->
                    <li>
                        <a href="<?php echo base_url('WebsiteTheme/webbannerlist');?>">
                            <img src="<?php echo base_url('assets/icons/banner.png'); ?>" width="22">
                            Banner</a>
                    </li>
                    <li>
                        <a href="<?php echo base_url('WebsiteTheme/adminAboutcreate');?>">
                            <img src="<?php echo base_url('assets/icons/about.png'); ?>" width="22">
                            About</a>
                    </li>
                    <li>
                        <a href="<?php echo base_url('WebsiteTheme/adminMissionVisioncreate');?>">
                            <img src="<?php echo base_url('assets/icons/mission.png'); ?>" width="22">
                            Mission & Vision</a>
                    </li>

                    <li>
                        <a href="<?php echo base_url('WebsiteTheme/admingallerycreate');?>">
                            <img src="<?php echo base_url('assets/icons/gallery.png'); ?>" width="22">
                            Gallery</a>
                    </li>
                    <li>
                        <a href="<?php echo base_url('WebsiteTheme/adminserviceslist');?>">
                            <img src="<?php echo base_url('assets/icons/services.png'); ?>" width="22">
                            Services</a>
                    </li>
                    <li>
                        <a href="<?php echo base_url('WebsiteTheme/adminblogcreate');?>">
                            <img src="<?php echo base_url('assets/icons/blog.png'); ?>" width="22">
                            Blog</a>
                    </li>
                    <li>
                        <a href="<?php echo base_url('WebsiteTheme/admintestimonialcreate');?>">
                            <img src="<?php echo base_url('assets/icons/testimonial.png'); ?>" width="22">
                            Testimonial</a>
                    </li>
                    <li>
                        <a href="<?php echo base_url('WebsiteTheme/adminclientcreate');?>">
                            <img src="<?php echo base_url('assets/icons/client.png'); ?>" width="22">
                            Client</a>
                    </li>
                    <li>
                        <a href="<?php echo base_url('WebsiteTheme/adminourexpertcreate');?>">
                            <img src="<?php echo base_url('assets/icons/expert.png'); ?>" width="22">
                            Our Expert</a>
                    </li>
                    <li>
                        <a href="<?php echo base_url('WebsiteTheme/adminworkprocesscreate');?>">
                            <img src="<?php echo base_url('assets/icons/process.png'); ?>" width="22">
                            Work Process</a>
                    </li>
                    <li>
                        <a href="<?php echo base_url('Ecommerce/offer_registration');?>">
                            <img src="<?php echo base_url('assets/icons/offer.png'); ?>" width="22">
                            Offer
                        </a>
                    </li>
                    <li><a href="<?php echo base_url('WebsiteTheme/usermessagelist')?>">
                            <img src="<?php echo base_url('assets/icons/message.png'); ?>" width="22"> User Message
                            List</a> </li>
                    <li>
                        <a href="<?php echo base_url('WebsiteTheme/admincontactcreate');?>">
                            <img src="<?php echo base_url('assets/icons/contact.png'); ?>" width="22">
                            Contact</a>
                    </li>


                </ul>
            </div>
            <!-- /.sidebar-collapse -->
        </div>
    </div>


    <script>
    $(".switchingicon").toggleClass("switchingiconCss");
    $('#clickleftber').on('click', function() {
        // $('.printleft').removeClass('current');
        $('.printleft').toggleClass('collapse-left');
        $('.right-side').toggleClass('strech');
        $(".switchingicon").toggleClass("switchingiconCss");
    });

    /* for message timeout */
    $(document).ready(function() {
        $(".alertDismissible").fadeTo(3000, 800).slideUp(1000, function() {
            $(".alertDismissible").slideUp(1000);
        });
    });
    </script>
    <style>
    .left-side {
        display: block;
    }

    .switchingiconCss {
        transform: rotate(180deg);
    }

    @media screen and (min-width: 992px) {
        .left-side.collapse-left {
            display: none;
            -webkit-animation: slide-down .3s ease-out;
            -moz-animation: slide-down .3s ease-out;
        }
    }

    @media screen and (min-width: 992px) {
        .right-side.strech {
            margin-left: 0;
            width: 100%;
        }
    }
    </style>


    <style>
    .form-control {
        border-radius: 0;
        line-height: 30px;
        width: 100%;
        border-left: none;
        border-top: none;
        border-right: none;
        border-bottom: 1px solid #3d9ea0;
    }

    .sidebar {
        width: 225px;
        min-height: 1165px;
        margin: 0;
        background-repeat: no-repeat;
        background-attachment: fixed;
        background: #f8f8f8;
        border-right: 1px solid #312c2c66;


    }

    .sidebar ul li {
        border-bottom: none;
    }

    .navbar-toggle .icon-bar {
        display: block;
        width: 22px;
        height: 2px;
        border-radius: 1px;
        background: black;
    }

    .navbar-brand,
    .navbar-nav>li>a {
        font-weight: 500;
        color: #000000 !important;
        margin-left: 0 !important;
        line-height: 32px;
    }

    .nav>li>a {
        color: #053361;
    }


    .nav_menu {
        float: left;
        border-bottom: 1px solid #b3949475;
        width: 100%;
        background: #fcfcfc;
    }

    .sidebar .sidebar-nav.navbar-collapse {
        padding-left: 0;
        padding-right: 0;
        background: #fcfcfc !important;
        min-height: 1200px;

    }

    .sidebar ul li a.active {
        background: #3d9ea0 !important;
        color: #fff;
    }
    </style>



    <!-- content -->
    <div class="col-lg-10 col-md-10 col-sm-10 col-xs-12 right-side" style="padding:0">
