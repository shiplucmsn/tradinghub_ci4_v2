  
<!DOCTYPE html>
<html lang="en">
<head>
<?php
$db = \Config\Database::connect(); 
    /* Company Info here */
    $qureyCompanyInfo = $db->get('company_info');
    $queryFirstCom = $qureyCompanyInfo->getFirstRow();
    // print "<pre>";
    // print_r($queryFirstCom);

    /* Category here */
    $qureyCat = $db->get('cld_job_category');
    $queryCategory = $qureyCat->getResult();  // Produces: SELECT * FROM mytable
?>
    <meta name="csrf-token" content="UEmfaJQBiRYOzBmorrLWrgPNo0iOnzoVbj8pkAQ7">
    <link rel="icon" href="" type="image/png" sizes="16x17">
    <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title><?php echo $queryFirstCom->company_name; ?> </title>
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
		<link rel="stylesheet" href="<?php echo base_url('asset_aus_hub/');?>css/uc_icon.css">    <!-- Modernizr -->
          <!--  Developer : Md.Haidar ali -->
		<link rel="stylesheet" href="<?php echo base_url('asset_aus_hub/');?>css/custom.css">     
		<link rel="stylesheet" href="<?php echo base_url('asset_aus_hub/');?>css/menu.css">    
		<link rel="stylesheet" href="<?php echo base_url('asset_aus_hub/');?>css/responsive.css">    

		<link rel="stylesheet" href="<?php echo base_url('asset_aus_hub/');?>css/lightbox.min.css">     
         <!-- mdbootstrap  --> 
		<script src="<?php echo base_url('asset_aus_hub/');?>js/modernizr-2.8.3.min.js"></script>
		<script src="<?php echo base_url('asset_aus_hub/');?>js/pin.v2.js"></script></head>
        
        <script src="<?php echo base_url('asset_aus_hub/');?>js/jquery.min.js"></script>
<body>

<script src="<?php echo base_url('asset_aus_hub/');?>js/jquery.min.js"></script>
<header>

    <div class="header-area header_p">
        <div class="container">
            <div class="row">
                <div class="responsive responsive2">
                    <div id="mySidenav" class="sidenav">
                        <a href="javascript:void(0)" class="closebtn" onclick="closeNav()">&times;</a>
                        <ul>
                            <li><a class="active" href="<?php echo base_url('');?>">Home</a></li>
                            <!-- <li><a href="#">Services</a></li>
                            <li><a href="#">Gallery</a></li>
                            <li><a href="#">Reviews</a></li>
                            <li><a href="#">Blogs</a></li>
                            <li><a href="#">FAQ For test</a></li>
                            <li><a href="#">FAQ</a></li> -->
                            <li class="dropdown">
                                <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">Marketplace <span class="caret"></span></a>
                                <ul class="dropdown-menu dropdown-menu2">
                                                             
                                    <?php foreach($queryCategory as $value){                                                   ?> 
                                        <li><a href="<?php echo base_url('jobs/index/');?><?php echo $value->id; ?>"><?php echo $value->category_name; ?> </a></li>            
                                                                                                            <?php } ?>                                        
                                </ul>
                            </li> 
                            <li><a href="<?php echo base_url('');?>businessform">Add Business</a></li>
                            <li><a href="<?php echo base_url('');?>business">Search Business</a></li>
                            <li><a href="<?php echo base_url('');?>contactus">Contact</a></li>
                            <!-- <li><a href="<?php echo base_url('');?>quotation">Add Marketplace</a></li>
                            <li><a href="<?php echo base_url('');?>quotation">Instant Quote</a></li>
                            <li> -->
                            <a  href="<?php echo base_url('');?>customerlogin">Login</a></li>
                        </ul>
                    </div>
                    <span style="cursor:pointer" onclick="openNav()">&#9776;</span>
                </div>
            </div>
            <div class="row">
                <!--header-logo-start-->
                <div class="col-md-2 col-sm-2 col-xs-3">
                    <div class="header-logo">
                        <a href="<?php echo base_url('');?>">
                            <img src="<?php echo base_url('uploads/images/company/');?><?php echo $queryFirstCom->logo; ?>" alt="home-logo">
                        </a>

                    </div>
                </div>
                <!--header-menu-start-->
                <div class="col-md-5 col-sm-5 col-xs-9">
                    <div class="header-menu">
                        <ul id="menu">  
                        <li>
                            <a href="<?php echo base_url('');?>">Home</a>
                        </li>
                        <!-- <li>
                            <a href="#">Services</a>
                        </li> 
                        <li>
                            <a href="#">Gallery</a>
                        </li>
                        <li>
                            <a href="#">Reviews</a>
                        </li>  
                        <li>
                            <a href="#">FAQ</a>
                        </li>   -->                                  
                        <!-- ------------- Job Menu ------------>
                        
                        <li id="dropdownhover"><a href="#" class="drop"> Marketplace  <span class="caret"></span></a><!-- Begin 4 columns Item -->     
                            <div class="dropdown_5columns"><!-- Begin 4 columns container -->
                                <div class="col_1">
                                    <ul class="slidemenuclass">                                            
                                    <?php foreach($queryCategory as $value){                                                   ?> 
                                        <li><a href="<?php echo base_url('jobs/index/');?><?php echo $value->id; ?>"><?php echo $value->category_name; ?> </a></li>            
                                                                                                            <?php } ?> 
                                                                         
                                    </ul> 
                                </div>                                       
                                
                            </div><!-- End 4 columns container -->
                        
                        </li><!-- End 4 columns Item -->
                        <li><a href="<?php echo base_url('');?>contactus">Contact</a> </li>                                         
                        <li><a href="<?php echo base_url('');?>business">Search Business</a></li>                                            
                        </ul>
                    </div>
                </div>
                <!-- header-right-area-->
                <div class="col-md-5 col-sm-5">
                    <div class="header-right hidet_2">
                        <ul> 
                            <!-- <li class="active">
                                <a href="<?php //echo base_url('');?>quotation"><span class="glyphicon glyphicon-plus"></span> Market</a>
                            </li> 
                            <li class="active">
                                <a href="<?php //echo base_url('');?>businessform"><span class="glyphicon glyphicon-plus"></span> Business</a>
                            </li>                               
                            <li class="active">
                                <a href="<?php //echo base_url('');?>quotation">Instant Quote</a>
                            </li> -->
                                <li class="active">
                                    <a  href="<?php echo base_url('');?>/customerlogin">Login</a>
                                </li>
                                 
                           
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>
<img src="<?php echo base_url('');?>/images/loading.gif" id="loadingimage" width="100" style="width:90px; height:90px; position:absolute; margin-top:18%; margin-left:45%; z-index:199999; display:none;"/>
<style>
.header-right ul li ul li a{
    display: inline-block;
    font-size: 14px;
   text-transform: none !important;
    color: #333;
    line-height: 18px;
}
.header-right ul li ul li {
    display: inline-block;
    font-size: 14px;
    padding: 5px 2px;
    color: #333;
    line-height: 18px;
}

.dropdown-menu2 {
    position: relative !important; 
    top: 100%;
    left: 0;
    z-index: 1000;
    display: none;
    float: left;
    min-width: 160px;
    padding: 5px 0;
    margin: 2px 0 0;
    font-size: 14px;
    text-align: left;
    list-style: none;
    background-color: #565656;
    background-clip: padding-box;
    border: 1px solid #ccc;
    border: 1px solid rgba(0,0,0,.15);
    border-radius: 4px;
    -webkit-box-shadow: 0 6px 12px rgba(0,0,0,.175);
    box-shadow: 0 6px 12px rgba(0,0,0,.175);
}


</style>
