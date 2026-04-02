  
<!DOCTYPE html>
<html lang="en">
<head>
<?php 
    $db = \Config\Database::connect();
    $qureyCompanyInfo = $db->table('company_info')->get();
    $queryFirstCom = $qureyCompanyInfo->getRow();
    $qureyCat = $db->table('cld_job_category')->get();
    $queryCategory = $qureyCat->getResult();
?>
    <meta name="csrf-token" content="UEmfaJQBiRYOzBmorrLWrgPNo0iOnzoVbj8pkAQ7">
    <link rel="icon" href="" type="image/png" sizes="16x17">
    <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title><?php echo isset($queryFirstCom->company_name) ? $queryFirstCom->company_name : 'Trading Hub'; ?> </title>
        <meta name="description" content="Need It Done | Need It Done">
		<meta name="keywords" content="Need It Done | Need It Done">
		<meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport"><meta name="viewport" content="width=device-width, initial-scale=1">
		<meta property="og:site_name" content="Need It Done"/>
		<meta property="og:locale" content="bn_BD"/><meta property="og:type" content="article"/>
		<meta property="og:title" content="Need It Done"/>
		<meta property="og:description" content="Need It Done | Need It Done"/>
		<meta property="og:url" content="#" /><meta property="og:image" content=""/>
		<meta property="fb:pages" content="d5587474"/>
        <meta name="csrf-token" content="PiJbQnnBIEMFwC8Zf7CGkGQpTJanSShlIeQv9cNq">
		<link href="https://fonts.googleapis.com/css?family=Yantramanav:300,400,500,700" rel="stylesheet">
		<link href="https://fonts.googleapis.com/css?family=Metal+Mania|Open+Sans:300,300i,400,400i,600,600i,700,700i,800,800i"
			rel="stylesheet">

        <!-- <link rel="shortcut icon" href="<?php //echo base_url('uploads/images/company/'.$fevicon);?>" type="image/x-icon"> -->
        <link rel="icon" href="/favicon.ico" type="image/x-icon">
		<link rel="stylesheet" href="<?php echo base_url('asset_aus_hub/');?>css/all.min.css">
		<link rel="stylesheet" href="<?php echo base_url('asset_aus_hub/');?>css/plugin.css">
		<link rel="stylesheet" href="<?php echo base_url('asset_aus_hub/');?>css/flaticon.css">		
		<link rel="stylesheet" href="<?php echo base_url('asset_aus_hub/');?>css/style.css">
		<link rel="stylesheet" href="<?php echo base_url('asset_aus_hub/');?>css/uc_icon.css">   
         <!-- Modernizr -->
          <!--  Developer : Md.Haidar ali -->
		<link rel="stylesheet" href="<?php echo base_url('asset_aus_hub/');?>css/custom.css">     
		<link rel="stylesheet" href="<?php echo base_url('asset_aus_hub/');?>css/menu.css">    
		<link rel="stylesheet" href="<?php echo base_url('asset_aus_hub/');?>css/responsive.css">    

		<link rel="stylesheet" href="<?php echo base_url('asset_aus_hub/');?>css/lightbox.min.css">     
         <!-- mdbootstrap  --> 
		<script src="<?php echo base_url('asset_aus_hub/');?>js/modernizr-2.8.3.min.js"></script>
		<script src="<?php echo base_url('asset_aus_hub/');?>js/pin.v2.js"></script>
        <script src="<?php echo base_url('asset_aus_hub/');?>js/jquery.min.js"></script>
        <link href="<?php echo base_url('asset_aus_hub/');?>css/sb-admin-2.min.css" rel="stylesheet">
        <!-- React Js Included  -->
         <link rel="stylesheet" href="<?php echo base_url('assets/application/style.css');?>">
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.0/jquery.validate.min.js"></script>

</head>
        

<body>

<header>

    <div class="header-area header_p">
        <div class="container-fluid">
            <div class="row">
                <div class="responsive responsive2">
                    <div id="mySidenav" class="sidenav">
                        <a href="javascript:void(0)" class="closebtn" onclick="closeNav()">&times;</a>
                        <ul> 
                            <li> <a  class="active" href="<?php echo base_url('Leads');?>">Leads</a></li>                        
                            <li> <a href="<?php echo base_url('');?>">B2B Wholesale Online</a></li>
                            <li> <a href="<?php echo base_url('');?>">B2C Online Shopping</a></li>
                            <li><a href="<?php echo base_url('business');?>">Search Business</a></li>     
                            <li><a href="<?php echo base_url('customerlogin');?>">Business Network</a></li>
                            <!-- <li><a href="#">Login</a></li> -->
                            <!-- <li><a href="<?php //echo base_url('borrow');?>">Online-application</a></li>  -->
                            <li><a href="<?php echo base_url('quotation');?>">Register Individual</a></li> 
                            <li> <a href="<?php echo base_url('businessform');?>">Register Business</a> </li>        
                             
                        </ul>
                    </div>
                    <span style="cursor:pointer" onclick="openNav()">&#9776;</span>
                </div>
            </div>
            <div class="row">
                <!--header-logo-start-->
                <div class="col-md-2 col-sm-2 col-xs-3 ">
                    <div class="header-logo">
                        <a href="<?php echo base_url('');?>">
                            <?php if (!empty($queryFirstCom) && !empty($queryFirstCom->logo)): ?>
                                <img src="<?php echo base_url('uploads/images/company/');?><?php echo $queryFirstCom->logo; ?>" alt="home-logo">
                            <?php else: ?>
                                <img src="<?php echo base_url('assets/images/logo.png');?>" alt="home-logo">
                            <?php endif; ?>
                        </a>
                  

                    </div>
                </div>
                
                <!--header-menu-start-->
                <div class="col-md-6 col-sm-5 col-xs-9">

                    <div class="header-menu ">
                        <ul id="menu">
                             <li><a href="<?php echo base_url('/');?>">Home</a></li>   
                            <li> <a href="<?php echo base_url('/Leads');?>">Leads</a></li>                        
                            <li> <a href="<?php echo base_url('/');?>">Wholesale</a></li>
                            <li> <a href="<?php echo base_url('/');?>">Consumer Shoping</a></li>
                                
                            <!-- <li><a href="<?php echo base_url('customerlogin/');?>">Business Network</a> </li> -->
                        </ul>
                    </div>
                </div>
                <!-- header-right-area-->
                <div class="col-md-4 col-sm-5">
                    <div class="header-right hidet_2">
                        <ul> 
                         
                                
                            <!-- <li >
                                <a class="btn btn-primary commoncolor " href="<?php echo base_url('Application/index');?>"><span class="glyphicon glyphicon-plus"></span> Online Application</a>
                            </li> 
                            <li>
                                <a class="btn btn-primary commoncolor " href="<?php echo base_url('');?>quotation"><span class="glyphicon glyphicon-plus"></span> Register Individual</a>
                            </li> 
                            <li >
                                <a class="btn btn-primary commoncolor " href="<?php echo base_url('');?>businessform"><span class="glyphicon glyphicon-plus"></span> Register Business</a>
                            </li>     -->
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>

