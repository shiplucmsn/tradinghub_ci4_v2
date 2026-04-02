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

    <link rel="stylesheet" href="<?php echo base_url();?>assets/css/table_responsive.css" />
    <link rel="stylesheet" href="<?php echo base_url();?>assets/css/adminresponsive.css" />
    <link rel="stylesheet" href="<?php echo base_url();?>assets/css/radio.css" />
    <link rel="stylesheet" href="<?php echo base_url();?>assets/css/pagination.css" />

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
    <link href="//cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet" />
    <script src="//cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

    <!------------------- datepicker -------------------->
    <link rel="stylesheet"
        href="<?php echo base_url('asset/timepicker/'); ?>css/bootstrap-material-datetimepicker.css" />
    <link href='http://fonts.googleapis.com/css?family=Roboto:400,500' rel='stylesheet' type='text/css'>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

    <script type="text/javascript" src="http://momentjs.com/downloads/moment-with-locales.min.js"></script>
    <script type="text/javascript"
        src="<?php echo base_url('asset/timepicker/'); ?>js/bootstrap-material-datetimepicker.js"></script>
    <!------------------- End datepicker -------------------->



</head>

<div class="loadingpage" id="loadingpage"
    style="z-index:1999; position:absolute; margin-left:38%; margin-top: 10%; display:none;">

    <img src="<?php echo base_url('asset/images/pageloading.gif'); ?>" width="170" />
</div>

<style>
.sidebar {
    width: 225px;
    min-height: 1165px;
    margin: 0;
    background-repeat: no-repeat;
    background-attachment: fixed;
    background: white;
    color: white;

}
</style>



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

                <a href="#">
                    <img width="33" class="switchingicon"
                        src="<?php echo base_url('assets/icons/slide-left-on-a-row.png'); ?>">
                </a>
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
                <?php    $businessId= session()->get('businessId');?>
                <li>
                    <div>
                        <a href="<?php echo base_url('WebsiteTheme/index/'.$businessId)?>" target="_blank"
                            class="btn btn-primary btn-sm">
                            Customization</a>
                    </div>

                </li>
            </ul>
            <!-- /.navbar-top-links -->

        </div>
    </div>

    <!-- left side bar  -->
    <div class="col-lg-2 col-md-2 col-sm-3 col-xs-12 printleft left-side collapse-left"
        style="margin:0; padding:0;background: #ededed;">
        <div class="navbar-default sidebar" role="navigation">
            <div class="sidebar-nav navbar-collapse">
                <ul class="nav" id="side-menu">
                    <li>
                        <a href="<?php echo base_url('admin/websiteAdminDashboard')?>">
                            <img src="<?php echo base_url('assets/icons/dashboard.png'); ?>" width="30">
                            Dashboard</a>
                    </li>

                    <!-- //marketing  -->
                    <!-- <li>
 						<a href="#"><img src="<?php echo base_url('assets/icons/sms.png'); ?>"
 								width="22">Marketing<span class="fa arrow"></span></a>
 						<ul class="nav nav-second-level"> -->
                    <!-- <li>
 								<a href="<?php echo base_url('Ecommerce/smsdashboard');?>">
 									<img src="<?php echo base_url('assets/icons/sub_arrow.png'); ?>" width="22">
 									Dashboard</a>
 							</li>
 							<li>
 								<a href="<?php echo base_url('Ecommerce/smspanel');?>">
 									<img src="<?php echo base_url('assets/icons/sub_arrow.png'); ?>" width="22">
 									SMS Panel</a>
 							</li>
 							<li>
 								<a href="<?php echo base_url('Ecommerce/smstemplate');?>">
 									<img src="<?php echo base_url('assets/icons/sub_arrow.png'); ?>" width="22">
 									SMS Template</a>
 							</li>
 							<li>
 								<a href="<?php echo base_url('Ecommerce/smssettings');?>">
 									<img src="<?php echo base_url('assets/icons/sub_arrow.png'); ?>" width="22">
 									SMS Settings</a>
 							</li>
 							<li>
 								<a href="#"><img src="<?php echo base_url('assets/icons/sub_arrow.png'); ?>"
 										width="22">Reports<span class="fa arrow"></span></a>
 								<ul class="nav nav-second-level" style="padding: 0px 0px 0px 12px;">
 									<li>
 										<a href="<?php echo base_url('Ecommerce/smsdailyreport');?>">
 											<img src="<?php echo base_url('assets/icons/sub_arrow.png'); ?>"
 												width="22">
 											Daily Report</a>
 									</li>
 									<li>
 										<a href="<?php echo base_url('Ecommerce/datewisereport');?>">
 											<img src="<?php echo base_url('assets/icons/sub_arrow.png'); ?>"
 												width="22">
 											Date wise Report</a>
 									</li>
 								</ul> -->
                    <!-- /.nav-second-level -->
                    <!-- </li>



 						</ul> -->
                    <!-- /.nav-second-level -->
                    <!-- </li> -->
                    <!--Website  -->
                    <li class="active">
                        <a href="#">
                            <img src="<?php echo base_url('assets/icons/total-sales-1.png');?>" width="22">
                            Website<span class="fa arrow"></span>
                        </a>

                        <ul class="nav nav-second-level">
                            <li>
                                <a href="<?php echo base_url('WebsiteTheme/webbannerlist');?>">
                                    <img src="<?php echo base_url('assets/icons/sub_arrow.png'); ?>" width="22">
                                    Banner</a>
                            </li>
                            <li>
                                <a href="<?php echo base_url('WebsiteTheme/adminAbout');?>">
                                    <img src="<?php echo base_url('assets/icons/sub_arrow.png'); ?>" width="22">
                                    About</a>
                            </li>
                            <li>
                                <a href="<?php echo base_url('WebsiteTheme/adminChooseUs');?>">
                                    <img src="<?php echo base_url('assets/icons/sub_arrow.png'); ?>" width="22">
                                    Why Choose</a>
                            </li>
                            <li>
                                <a href="<?php echo base_url('WebsiteTheme/adminmissionlist');?>">
                                    <img src="<?php echo base_url('assets/icons/sub_arrow.png'); ?>" width="22">
                                    Mission & Vision</a>
                            </li>

                            <li>
                                <a href="<?php echo base_url('WebsiteTheme/adminalbumlist');?>">
                                    <img src="<?php echo base_url('assets/icons/sub_arrow.png'); ?>" width="22">
                                    Album</a>
                            </li>

                            <li>
                                <a href="<?php echo base_url('WebsiteTheme/admingallerylist');?>">
                                    <img src="<?php echo base_url('assets/icons/sub_arrow.png'); ?>" width="22">
                                    Gallery</a>
                            </li>
                            <li>
                                <a href="<?php echo base_url('WebsiteTheme/adminportfoliolist');?>">
                                    <img src="<?php echo base_url('assets/icons/sub_arrow.png'); ?>" width="22">
                                    Portfolio</a>
                            </li>
                            <li>
                                <a href="<?php echo base_url('WebsiteTheme/adminserviceslist');?>">
                                    <img src="<?php echo base_url('assets/icons/sub_arrow.png'); ?>" width="22">
                                    Services</a>
                            </li>
                            <li>
                                <a href="<?php echo base_url('WebsiteTheme/adminbloglist');?>">
                                    <img src="<?php echo base_url('assets/icons/sub_arrow.png'); ?>" width="22">
                                    Blog</a>
                            </li>
                            <li>
                                <a href="<?php echo base_url('WebsiteTheme/admintestimoniallist');?>">
                                    <img src="<?php echo base_url('assets/icons/sub_arrow.png'); ?>" width="22">
                                    Testimonial</a>
                            </li>
                            <li>
                                <a href="<?php echo base_url('WebsiteTheme/adminclientlist');?>">
                                    <img src="<?php echo base_url('assets/icons/sub_arrow.png'); ?>" width="22">
                                    Client</a>
                            </li>
                            <li>
                                <a href="<?php echo base_url('WebsiteTheme/adminourexpertlist');?>">
                                    <img src="<?php echo base_url('assets/icons/sub_arrow.png'); ?>" width="22">
                                    Our Expert</a>
                            </li>
                            <li>
                                <a href="<?php echo base_url('WebsiteTheme/adminworkprocesslist');?>">
                                    <img src="<?php echo base_url('assets/icons/sub_arrow.png'); ?>" width="22">
                                    Work Process</a>
                            </li>
                            <li>
                                <a href="<?php echo base_url('Ecommerce/offer_list');?>">
                                    <img src="<?php echo base_url('assets/icons/sub_arrow.png'); ?>" width="22">
                                    Offer
                                </a>
                            </li>
                            <li><a href="<?php echo base_url('WebsiteTheme/vediobannerlist')?>">
                                    <img src="<?php echo base_url('assets/icons/sub_arrow.png'); ?>" width="22"> Video
                                    Banner</a> </li>
                            <li><a href="<?php echo base_url('WebsiteTheme/usermessagelist')?>">
                                    <img src="<?php echo base_url('assets/icons/sub_arrow.png'); ?>" width="22">User
                                    Message List</a> </li>

                            <li>
                                <a href="<?php echo base_url('WebsiteTheme/adminprivacylist');?>">
                                    <img src="<?php echo base_url('assets/icons/sub_arrow.png'); ?>" width="22">
                                    Privacy</a>
                            </li>
                            <li>
                                <a href="<?php echo base_url('WebsiteTheme/adminMenulist');?>">
                                    <img src="<?php echo base_url('assets/icons/sub_arrow.png'); ?>" width="22">
                                    Menu</a>
                            </li>
                            <li>
                                <a href="<?php echo base_url('WebsiteTheme/admincontactList');?>">
                                    <img src="<?php echo base_url('assets/icons/sub_arrow.png'); ?>" width="22">
                                    Contact</a>
                            </li>
                        </ul>
                        <!-- /.nav-second-level -->
                    </li>


 
                    <li>
 						<a href="#"><img src="<?php echo base_url('assets/icons/main_settings.png'); ?>"
 								width="22">Settings</a>
 						<ul class="nav nav-second-level"> 
 							<li>
 								<a href="<?php echo base_url('Ecommerce/configuration');?>">
 									<img src="<?php echo base_url('assets/icons/sub_arrow.png'); ?>" width="22">
 									Configuration</a>
 							</li> 							 
 							 <li>
 								<a href="<?php echo base_url('Ecommerce/themeSetting');?>">
 									<img src="<?php echo base_url('assets/icons/sub_arrow.png'); ?>" width="22">
 									Theme </a>
 							</li> 
 						 </ul> 					 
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

    .navbar-top-links li a {
        padding: 5px;
        min-height: 27px;
        margin-top: 10px;
    }
    </style>

    <!-- content -->
    <div class="col-lg-10 col-md-10 col-sm-10 col-xs-12 right-side strech">
