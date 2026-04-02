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

    <script type="text/javascript" src="<?php echo base_url('asset_aus_hub/custom/moment-with-locales.min.js');?>">
    </script>
    <script type="text/javascript"
        src="<?php echo base_url('asset/timepicker/'); ?>js/bootstrap-material-datetimepicker.js"></script>
    <!------------------- End datepicker -------------------->
 

 
</head>

<div class="loadingpage" id="loadingpage"
    style="z-index:1999; position:absolute; margin-left:38%; margin-top: 10%; display:none;">
    <img src="<?php echo base_url('asset/images/pageloading.gif'); ?>" width="170" />
</div>
 


<body class="nav-md" onload="paddyCashOpen();">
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
                <a class="navbar-brand" href="<?php echo base_url('Employee/dashboard/')?>">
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
                        <li><a href="<?php echo base_url('business/logout');?>"><i
                                    class="fa fa-sign-out fa-fw"></i> Logout</a></li>
                    </ul>
                    <!-- /.dropdown-user -->
                </li>
                <!-- /.dropdown -->
            </ul>
            <!-- /.navbar-top-links -->

        </div>
    </div>
    <!-- left side bar  -->
    <?php 
    
     $username= session()->get('username');
 echo "<br/>";
  $com_id= session()->get('com_id'); echo "<br/>";
  $bus_id= session()->get('busi_id'); echo "<br/>";
  $password= session()->get('pass_hints');
    
    
    ?>
    <div class="col-lg-2 col-md-2 col-sm-3 col-xs-12 printleft left-side"
        style="margin:0; padding:0;background: #ededed;">
        <div class="leftsidebar navbar-collapse" role="navigation"
            style="border-right: 1px solid #e1e5e6;min-height: 520px;">
            <ul class="nav" id="side-menu">
                <!-- Dashboard -->
                <li>
                    <a href="<?php echo base_url('Business/dashboard')?>">
                        <img src="<?php echo base_url('assets/icons/dashboard.png'); ?>" width="30">
                        Dashboard</a>
                </li>

                <li class="marginmenu">
                    <a href="<?php echo base_url('Admin/login/'.$username.'-'.$password.'-'.$bus_id.'-'.$com_id);?>">  Website</a>
                </li>
				<li class="marginmenu">
                    <a href="">

                        Market Place</a>
                </li>

				<li class="marginmenu">
                    <a href=" ">

                        Leads</a>
                </li>
				<li class="marginmenu">
                    <a href="">

                        Business Media</a>
                </li>


				<li class="marginmenu">
                    <a href=" ">

                        Business Search</a>
                </li>
                <li class="marginmenu">
                    <a href="">

                        Post a job</a>
                </li>

                <li class="marginmenu">
                    <a href=" ">

                        Hire Someone</a>
                </li>
				<li class="marginmenu">
                    <!-- <a href=" <?php //echo base_url('/emailtemplate/mailables'); ?>">Email marketing</a> -->
                    <a href="<?php echo base_url('Emailtemplate/index'); ?>">Email marketing</a>
                </li>
				<li class="marginmenu">
                    <a href=" ">

                        SMS Marketing</a>
                </li>
				<li class="marginmenu">
                    <a href="">

                        Clients</a>
                </li>
				<li class="marginmenu">
					<a href="<?php echo base_url('Employee/dashboard')?>">
					 
						Setting</a>
				</li>
				<li  >
					<a href="<?php echo base_url('Employee/dashboard')?>">
					 
						Buy credit</a>
				</li>
				



            </ul>
            
        </div>
    </div>


    <script>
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
	.marginmenu{
		margin-left:25px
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


    <!-- content -->
    <div class="col-lg-10 col-md-10 col-sm-10 col-xs-12 right-side">
