<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Trading hubs</title>

    <script src="<?php echo base_url('') ?>assets/javascript/jquery-3.4.1.min.js"></script>
    <link href="<?php echo base_url('') ?>asset/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Lato&display=swap" rel="stylesheet">
    <link href="<?php echo base_url('') ?>/asset/css/custom.css" rel="stylesheet">
    <!-- MetisMenu CSS -->
    <link href="<?php echo base_url('') ?>assets/pos/vendor/metisMenu/metisMenu.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="<?php echo base_url('') ?>assets/pos/dist/css/sb-admin-2.css" rel="stylesheet">
    <!-- Custom Fonts -->
    <link href="<?php echo base_url('') ?>assets/pos/vendor/font-awesome/css/font-awesome.min.css"
          rel="stylesheet" type="text/css">
    <!-- Metis Menu Plugin JavaScript -->
    <script src="<?php echo base_url('')?>assets/pos/vendor/metisMenu/metisMenu.min.js"></script>
    <!-- Custom Theme JavaScript -->
    <script src="<?php echo base_url('') ?>assets/pos/dist/js/sb-admin-2.js"></script>
    <script src="<?php echo base_url('') ?>asset/js/bootstrap.min.js"></script>
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>

</head>


<style>
    .sidebar {
        width: 234px;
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
    .nav_menu {
        float: left;
        border-bottom: 1px solid #3d9ea0;
        width: 100%;
        background: #3d9ea0;
        color: #fff;
        text-align:center;
        height: 34px;
        padding: 7px;
    }
    .profile{
        height: 30px;
        border: 1px solid #3d9ea0;
        border-radius: 20px;
    }
</style>

<body class="nav-md" onload="paddyCashOpen();">
<!-- admin top header  -->
<div class="top_nav">
    <div class="nav_menu">
        Business Networking  <a style="color: white;float: right; padding-right:1%" href="<?php echo base_url('customerlogin/customerLogout'); ?>">Logout</a>
    </div>

</div>
<!-- left side bar  -->
<div class="col-lg-2 col-md-2 col-sm-3 col-xs-12 printleft left-side"
     style="margin:0; padding:0;background: #ededed;">
    <div class="leftsidebar navbar-collapse" role="navigation" style="border-right: 1px solid #e1e5e6;">
        <ul class="nav" id="side-menu">
            <li>
                <?php //foreach ( $postData as $data){ $cthumbnail = $data->cthumbnail; $cthumbnail; } ?>
                <a href="<?php echo base_url('') ?>customerlogin/customerProfile/<?php echo (!empty($id)) ? $id : '' ?>">
                    <?php if(empty($cthumbnail)){?>
                        <img class="profile" src="<?php echo base_url('')?>asset/images/default.jpg" >
                    <?php } else{ ?>
                        <img class="profile" src="<?php echo base_url('')?>uploads/images/business/<?php echo $cthumbnail;?>" >
                    <?php } ?>
                    <?php echo (!empty($cname)) ?  ( $cname ) :(''); ?>
                </a>
            </li>
            <li><a href="<?php echo base_url('')?>">Friends (<span>2000</span>)</a></li>
            <li><a href="<?php echo base_url('')?>">Accept Friends Request (<span>6</span>)</a></li>
            <li><a href="<?php echo base_url('')?>">Find Friends </a></li>
            <li><a href="<?php echo base_url('')?>">Photos/Video</a></li>
            <li><a href="<?php echo base_url('')?>">Marketplace</a></li>
            <li><a href="<?php echo base_url('')?>">Leads</a></li>
            <li><a href="<?php echo base_url('')?>">Post a job</a></li>
            <li><a href="<?php echo base_url('')?>">Communicate</a></li>
            <li>
                <a href="#">  New Message (<span>6</span>) <span class="fa arrow"></span></a>
                <ul class="nav nav-second-level" style="padding: 0px 0px 0px 12px;background: rgb(248, 248, 248);">

                    <li>
                        <a href="<?php echo base_url('') ?>">
                            <img src="<?php echo base_url('')?>assets/icons/sub_arrow.png" width="22">
                            CMSN BD PTY LTD.(<span>6</span>)  </a>
                    </li>
                    <li>
                        <a href="<?php echo base_url('') ?>">
                            <img src="<?php echo base_url('')?>assets/icons/sub_arrow.png" width="22">
                            E commerce(<span>2</span>)  </a>
                    </li>
                    <li>
                        <a href="<?php echo base_url('') ?>">
                            <img src="<?php echo base_url('')?>assets/icons/sub_arrow.png" width="22">
                            Express Bahan.(<span>6</span>)  </a>
                    </li>
                </ul>
            </li>
            <li><a href="<?php echo base_url('')?>">Promote Business</a></li>
            <li><a href="<?php echo base_url('')?>">Create Business Page</a></li>
        </ul>

    </div>
</div>
<!-- content -->
<div class="col-lg-10 col-md-10 col-sm-10 col-xs-12">



