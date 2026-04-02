<p style="color:red"><?php
$db = \Config\Database::connect();   $sesiondata= session()->get('AdminAccessName');?></p>
<!-- footer -->
<footer class="footer py-md-5 pt-md-3 pb-sm-5" id="footerAddressSection">
    <div class="container-fluid px-3">
        <?php if($sesiondata) {?>
            <div class="col-md-12">                        
                <div class="col-md-2" style="float:right;">
                        <a href="#footerAddressSection"  id="footerConfiguration"  onclick="footerConfigurationEditFunc(10);openNavFooterConfiguration();" style="color:white;font-weight:600"  class="btn btn-warning">Footer Configuation</a> 
                </div>                    
            </div>               
            <div class="clearfix"></div>
        <?php } ?>
        <div class="row p-sm-4 px-3 py-3">
            <div class="col-lg-3 col-md-4 footer-top mt-md-0 mt-sm-5">
         
            <?php foreach($web_footerAddress->getResult() as $key=>$footerAddressValue)
                    {
                    ?>
                        <?php if($sesiondata) {?>
                        <div class="edit-icon-bannerAddress">
                            <a href="#footerAddressection" id="footerAddress-custom"
                                onclick="footerAddressDataEditFunc(<?php echo $footerAddressValue->id?>);openNavFooterAddress();"><i
                                    class="fa fa-pencil"></i></a>
                        </div>
                        <?php } ?>
                <h2>
                    <!-- <a class="navbar-brand" href="<?php echo base_url('WebsiteTheme/')?>">
                        <img     class="footer-bottom-logo"   src="<?php echo base_url('uploads/images/website/'.$wlogo);?>" alt="<?php echo $title;?>">
                    </a> -->

                </h2>
                    
                        <div class="fv3-contact mt-2">
                            <p>
                                <?php echo $footerAddressValue->address1; ?>
                            </p>
                        </div>
                    <?php
                    }?>
            </div>


            <div class="col-lg-3 col-md-3 mt-lg-0 mt-4" id="footerNavSection">
                <div class="footerv2-w3ls">
                    <?php foreach($web_menusr->getResult() as $key=>$menuValue)
                        {
                        ?>
                        <?php if($sesiondata) {?>
                        <div class="edit-icon-bannerNav">
                            <a href="#footernavsection" id="foooterNav-custom"
                                onclick="footerNavDataEditFunc(<?php echo $menuValue->id?>); openNavFooterNav();"><i
                                    class="fa fa-pencil"></i></a>
                        </div>
                        <?php } ?>

                    <h3 class="mb-3 w3f_title">Navigation</h3>
                    <hr>
                    <ul class="list-w3pvtits">
                        <li>
                            <a href="<?php echo base_url('WebsiteTheme/')?>">
                                <?php echo $menuValue->home; ?>
                            </a>
                        </li>
                        <li class="my-2">
                            <a href="<?php echo base_url('WebsiteTheme/about')?>">
                                <?php echo $menuValue->about; ?>
                            </a>
                        </li>
                        <li class="my-2">
                            <a href="<?php echo base_url('WebsiteTheme/services')?>">
                                <?php echo $menuValue->services; ?>
                            </a>
                        </li>
                        <li class="mb-2">
                            <a href="<?php echo base_url('WebsiteTheme/client')?>">
                                <?php echo $menuValue->clients; ?>
                            </a>
                        </li>
                        <li class="mb-2">
                            <a href="<?php echo base_url('WebsiteTheme/gellary')?>">
                                <?php echo $menuValue->gallery; ?>
                            </a>
                        </li>
                        <li class="mb-2">
                            <a href="<?php echo base_url('WebsiteTheme/blog')?>">
                                <?php echo $menuValue->blog; ?>
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo base_url('WebsiteTheme/contact')?>">
                                <?php echo $menuValue->contact; ?>
                            </a>
                        </li>
                    </ul>
                    <?php
                        }?>
                </div>
            </div>


            <div class="col-lg-3  col-md-3 mt-lg-0 mt-4"  >
                    
                    <div class="footerv2-w3ls">
                    <h3 class="mb-3 w3f_title">Importants Links</h3>
                    <hr>
                    <ul class="list-w3pvtits">
                        <li>
                            <a href="<?php echo base_url('WebsiteTheme/mission')?>">
                                Our Mission
                            </a>
                        </li>
                        <li class="my-2">
                            <a href="<?php echo base_url('WebsiteTheme/vision')?>">
                                Our Vision
                            </a>
                    </li>
                        <li>
                            <a href="<?php echo base_url('WebsiteTheme/privacy')?>">
                                Privacy Policy
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="col-lg-2  col-md-2 mt-lg-0 mt-4" id="footerMapSection">
                         
                <?php foreach($web_map->getResult() as $key=>$mapValue)
                {
                ?>
                    <?php if($sesiondata) {?>
                    <div class="edit-icon-bannerMap">
                        <a href="#footerMapsection" id="foooterMap-custom"
                            onclick="footerMapDataEditFunc(<?php echo $mapValue->id?>); openNavFooterMap();"><i
                                class="fa fa-pencil"></i></a>
                    </div>
                    <?php }else{ ?>
                    <div class="footerv2-w3ls">
                        <iframe class="mt-lg-4 contact-form-wthreelayouts" 
                            src="<?php echo $mapValue->maplink; ?>" allowfullscreen>
                        </iframe>
                    </div>
                <?php }} ?>
            </div>
        </div>
    </div>
    <!-- //footer bottom -->
</footer>
<!-- //footer -->
<?php 
 	 
      $footerConfifurationsData =$db->query("SELECT * FROM web_footer_configuation where id =10" )->getFirstRow();
        $footerConfifurationsData->addressFontSize;
  ?>
<!-- copyright -->
<div class="cpy-right text-center">
    <p class="text-bl">© <?php echo date('Y')?> <a target="_blank" href="<?php echo  $footerConfifurationsData->bottomFooterLink; ?>"> <?php echo  $footerConfifurationsData->bottomFooterTitle; ?>
         </a>
    </p>
</div>
<!-- //copyright -->
<!-- move top icon -->
<a href="#home" class="move-top text-center">
    <span class="fa fa-level-up" aria-hidden="true"></span>
</a>
<!-- //move top icon -->



<style>
    header {
        background:  <?php echo $menuValue->header_bg_Color; ?>;     
    }
    .menu li a.active {
        color: <?php echo $menuValue->menuColor; ?>;
        background: <?php echo $menuValue->menuHover_bg_Color; ?>;
    }
    .menu li a:hover {
        color: <?php echo $menuValue->menuHoverColor; ?>;
        background: <?php echo $menuValue->menuHover_bg_Color; ?>;
    }
    nav a {       
        color: <?php echo $menuValue->menuColor; ?>;
        font-size:  <?php echo $menuValue->menuSize; ?>px;
        
    }

    .admincustom  a   {
        color:  <?php echo $menuValue->menuColor; ?>;
        background:<?php echo $menuValue->menu_bg_Color; ?>;
        
    }
   
    .footer {
        background:<?php echo  $footerConfifurationsData->footerBGColor; ?>;
    }

    .cpy-right {    
        background:<?php echo  $footerConfifurationsData->bottomFooterBGColor; ?>;
    }
    .cpy-right p {
        color:<?php echo  $footerConfifurationsData->bottomFooterColor; ?>;
        
    }
    .cpy-right a {
        color: <?php echo  $footerConfifurationsData->bottomFooterColor; ?>;
    }

    .footer-bottom-logo{
        height:<?php echo  $footerConfifurationsData->footerLogoHeight; ?>;
        width:<?php echo  $footerConfifurationsData->footerLogoWidth; ?>;
    }
    .fv3-contact p{
        color: <?php echo  $footerConfifurationsData->addressColor; ?>;
        font-size: <?php echo  $footerConfifurationsData->addressFontSize; ?>;
    }

    .list-w3pvtits li a {
        color: <?php echo  $footerConfifurationsData->navigationColor; ?>;
        font-size: <?php echo  $footerConfifurationsData->navigationSize; ?>;
        
    }


</style>
</div>
<script src="<?php echo base_url(); ?>web_asset/common/popper.min.js"></script>
<script src="<?php echo base_url(); ?>web_asset/common/bootstrap.min.js"></script>
<script src="<?php echo base_url(); ?>asset/js/axios.min.js"></script>
<script src="<?php echo base_url(); ?>asset/toastr/toastr.min.js"></script>

<script src="<?php echo base_url()?>web_asset/theme_intense/js/isotope.pkgd.min.js"></script>
<script src="<?php echo base_url()?>web_asset/theme_intense/js/jquery.prettyPhoto.js"></script>
<script src="<?php echo base_url()?>web_asset/theme_intense/js/wow.min.js"></script>
<script src="<?php echo base_url()?>web_asset/theme_intense/js/theme.js"></script>
<script src="<?php echo base_url()?>web_asset/theme_intense/js/isotope.pkgd.min.js"></script>
<script src="<?php echo base_url()?>web_asset/theme_intense/js/jquery.prettyPhoto.js"></script>

<script src="<?php echo base_url()?>assets/ckeditor/ckeditor.js"></script>

<script src="<?php echo base_url('asset/js/editable/menu.js')?>"></script>
<script src="<?php echo base_url('asset/js/editable/banner.js')?>"></script>
<script src="<?php echo base_url('asset/js/editable/service.js')?>"></script>
<script src="<?php echo base_url('asset/js/editable/portfolio.js')?>"></script>
<script src="<?php echo base_url('asset/js/editable/blog.js')?>"></script>
<script src="<?php echo base_url('asset/js/editable/gallery.js')?>"></script>
<script src="<?php echo base_url('asset/js/editable/about.js')?>"></script>
<!-- <script src="<?php echo base_url('asset/js/editable/footer.js')?>"></script> -->
<script src="<?php echo base_url('asset/js/editable/our_expert.js')?>"></script>
<script src="<?php echo base_url('asset/js/editable/testimonial.js')?>"></script>
<script src="<?php echo base_url('asset/js/editable/footer_nav.js')?>"></script>
<script src="<?php echo base_url('asset/js/editable/footer_address.js')?>"></script>
<script src="<?php echo base_url('asset/js/editable/footer_map.js')?>"></script>
<script src="<?php echo base_url('asset/js/editable/footerConfiguration.js')?>"></script>
<script src="<?php echo base_url('asset/js/editable/mission.js')?>"></script>
<script src="<?php echo base_url('asset/js/editable/vision.js')?>"></script>
<script src="<?php echo base_url('asset/js/editable/privacy.js')?>"></script>
<script src="<?php echo base_url('asset/js/editable/clients.js')?>"></script>
<script src="<?php echo base_url('asset/js/editable/work.js')?>"></script>
<script src="<?php echo base_url('asset/js/editable/home_video.js')?>"></script>

</body>

</html>
