<p style="color:red"><?php   $sesiondata= session()->get('AdminAccessName');?></p>
<!-- inner banner -->
<div class=" d-flex flex-column justify-content-center align-items-center">
    <div class="page-banner-wrapper">
        <img src="<?php echo base_url('uploads/images/website/'.$wbackgroundimage);?>" alt="Los Angeles">
    </div>
</div>
<!-- //inner banner -->

<!-- breadcrumbs -->
<div class="breadcumb-menu-wrap">
    <ul class="breadcumb-menu">
        <li>
            <a href="<?php echo base_url();?>">Home</a>
        </li>
        <li>&nbsp;&nbsp;ourclients</li>
    </ul>
</div>
<!-- //breadcrumbs -->
<section id="clients" class="section-bg">
    <div class="container">
        <div class="section-header">
            <h3>Our CLients</h3>
            <p>Meet our happy clients</p>
        </div>
        <div class="row no-gutters clients-wrap clearfix wow fadeInUp"
            style="visibility: visible; animation-name: fadeInUp;">
            <?php foreach($web_clientData->getResult() as  $value){?>
            <div class="col-lg-3 col-md-4 col-xs-6">
                <?php if($sesiondata) {?>
                <div class="edit-icon-banner">
                    <a href="#clientssection" id="clients-custom"
                        onclick="clientsDataEditFunc(<?php echo $value->id?>);openNavClients();"><i
                            class="fa fa-pencil"></i></a>
                </div>
                <?php }?>
                <div class="client-logo">
                    <img style="height:100px;" src="<?php echo base_url('uploads/images/website/'.$value->image);?>"
                        class="img-fluid" alt="">
                </div>
            </div>
            <?php } ?>
        </div>
    </div>
</section>
