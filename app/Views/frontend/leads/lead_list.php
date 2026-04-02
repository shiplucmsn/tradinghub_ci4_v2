<style>
.form-control {
border: 1px solid #246aa8;
}
.searchbutton input[type=submit] {
cursor: pointer;
background: #777;
color: #ffffff;
}

</style>
<div class="frontend_content">
<div class="slider-page"></div>
<!-- ======================== business search and backround  Developer : Md.Haidar Ali -------------------------------->
<div class="col-md-12 col-xs-12" style="margin:0;padding:0;">
<div class="col-md-2 printleft left-side">
<br/>

<!-- Custom styles for this template-->

<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

<!-- Nav Item - Pages Collapse Menu -->
<?php foreach($jobcategory as $key=>$value){  
        $catId = $value->id;
        $bId = $value->busi_id;
        $db = \Config\Database::connect();
        $subQuery = $db->table('cld_business_sub_category')->getWhere(array('cat_id' => $catId, 'busi_id' => $bId));
        $queData = $subQuery->getResult();
        ?>
   

    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseTwo<?php echo $key; ?>"
            aria-expanded="true" aria-controls="collapseTwo<?php echo $key; ?>">
            <span><?php echo $value->category_name; ?></span>
        </a>
        <div id="collapseTwo<?php echo $key; ?>" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                 <?php foreach($queData as $k=>$val){  ?>
                <a class="collapse-item" href="<?php echo base_url("Leads/index?subcat=".$val->id); ?>"><?php echo $val->sub_category_name; ?></a>
               
               <?php } ?>
            </div>
        </div>
     <hr class="sidebar-divider">
    </li>
    <?php }  ?>
<style>
hr {
    margin-top: 2px;
    margin-bottom: 2px;
}
ul{list-style-type: none;}
</style>

</ul>
</div>
<div class="col-md-10 right-side strech">
 <p class="navbar-btn sidebar-toggle" data-toggle="offcanvas" role="button" id="clickleftber">
                    <span class="sr-only">Toggle navigation</span>
                  <button type="button" class="switchingicon btn btn-info">Customise leads</button> 
                <!-- <img width="33" class="switchingicon" src="<?php //echo base_url("asset_aus_hub/images/slide-left-on-a-row.png"); ?>"> -->
</p>
               
                
<div class="col-md-8 col-md-offset-2">
    
<div class="search-form-leads">
    <form action="" method="get">
        <!-- <div class="col-md-2"></div> -->
        
            <div class="col-md-10 col-xs-12 searchpadding">
                <div class="inner-addon left-addon">
                    <i class="glyphicon glyphicon-search"></i>
                    <input style="height:40px" class="form-control" name="search" type="text" placeholder="What Are You Looking for ?"
                        aria-label="Search">
                </div>
            </div>
            <div class="col-md-2 col-xs-12 searchbutton">
                <input style="height:40px" class="form-control" type="submit" value="search">
            </div>
        </form>
    </div>
</div>
<div style="clear:both"></div>
    <!-- <span></span> -->
    <div style="padding-top:30px ">
   
    <table class="table">            
    <tbody>
        <tr>
            <td style="font-weight:600; border-top: 0px"> 10 to 1000 <small>Leads</small></td>
            <td style="font-weight:600; border-top: 0px"> &nbsp; </td>
            <td class="pull-right" style="border-top: 0px"><span >Sort by </span>
                <select class="form-control" style="width:150px;display: inline;">
                    <option>LATEST</option>
                    <option>TRADING</option>
                    <option>POPULAR</option>
                </select>
            </td>
            <td style="border-top: 0px; font-size:18px;"><a href="" class="btn btn-info btn-block">More Leads</a></td>
        </tr>
            <?php foreach($businessData as $value){ ?>
        <tr>
            <td><?php echo $value->job_title; ?></td>
            <td>
                <p><img style="width:20px;" src="https://img.icons8.com/dotty/20/000000/taxi-location.png"/>
               <?php echo $value->buildingname.", ".$value->labelunit.", ".$value->streetnumber.", ".$value->streetname.", ".$value->state.", ".$value->postcode; ?><br/>
                <span style="font-weight:600; font-size:15px;"> Web Design</span><br/>
                <span style="font-size:12px;"> Posted 1h 43m ago</span>
                </p>
            </td>
            <td>
                <p class="text-center">
                    Aproximated Date to start<br/>
                    <?php echo $value->when_requird; ?>
                </p>
            </td>
            <td><br/>
            <a href="<?php echo base_url('customerlogin/leadsDetails/'.$value->id); ?>" class="btn btn-default btn-lg btn-block">Get in touch</a>
            </td>
        </tr>
        <?php } ?>                   
    </tbody>
    </table>
    <?php echo $links; ?>
</div>

</div>
</div>
</div>
 <script>
    jQuery('#clickleftber').on('click', function(){
        // $('.printleft').removeClass('current');
        jQuery(".switchingicon").toggleClass("switchingiconCss");
        jQuery('.printleft').toggleClass("collapse-left", 10000);
        jQuery(".right-side").toggleClass("strech", 10000);
        
    });
    /* for message timeout */
    jQuery(document).ready(function(){	
        jQuery(".alertDismissible").fadeTo(3000, 800).slideUp(1000, function(){
        jQuery(".alertDismissible").slideUp(1000);
        });
    });
	</script>
    <style>
    .tab .nav-tabs li a{
        font-size: 13px !important;
    }
    .switchingiconCss{                   
        /* transform: rotate(180deg); */
    } 
    .left-side {				
            display:none;
            -webkit-animation: slide-down .3s ease-out;
            -moz-animation: slide-down .3s ease-out;
        }
        
    @media screen and (min-width: 992px){
        .left-side.collapse-left {				
            display:block;
            -webkit-animation: slide-down .3s ease-out;
            -moz-animation: slide-down .3s ease-out;
        }
    }

    @media screen and (min-width: 992px){
    .right-side.strech {
        margin-left: 0;
        width:100%;
    }
    }

    @media (min-width: 1200px){
        .col-lg-2 {
            width: 18.66666667%;
        }
        .col-lg-10 {
            width: 100%;
        }
    }

    
    </style>
    
        <style>
            .sidebar-toggle {
            float: left;
            width:43px;
            height:43px;
            padding: 5px 5px;
            margin-top: 18px;
            margin-right: 0;
            margin-bottom: 8px;
            margin-left: 5px;
            background-color: transparent;
            background-image: none;
            border: 1px solid transparent;
            -webkit-border-radius: 0 !important;
            -moz-border-radius: 0 !important;
            border-radius: 0 !important;
        }
            </style>
            
        <style>
        .rightsideber{                   
            padding:20px;
            background:#ffffff;
            border: 1px solid #99999938;
            width:311px;
            right:0px;
            position:absolute;
            box-shadow: inset 0px 11px 8px -10px #CCC;
        }

        
        </style>
<div style="clear:both"></div>
