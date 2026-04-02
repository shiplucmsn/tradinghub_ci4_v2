<p style="color:red"><?php   $sesiondata= session()->get('AdminAccessName');?></p>
<!-- contact page breadcrumns -->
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
        <li>&nbsp;&nbsp;contact us</li>
    </ul>
</div>
<!-- //breadcrumbs -->
<!-- Contact page -->
<section class="contact py-5 my-lg-5">
    <div class="container">
        <div class="row contact_information">
            <div class="col-md-6 contact_left">
                <?php foreach($web_map->getResult() as $key=>$mapValue)
                {
                ?>
                <div class="contact_border p-4">
                    <?php if($sesiondata) {?>
                    <div class="edit-icon-wrapper">
                        <a href="#footerAddressection" id="footerAddress-custom"
                            onclick="footerMapDataEditFunc(<?php echo $mapValue->id?>);openNavFooterMap();"><i
                                class="fa fa-pencil"></i></a>

                    </div>

                    <?php } ?>
                    <iframe src="<?php echo $mapValue->maplink; ?>"></iframe>
                </div>

                <?php } ?>
            </div>
            <div class="col-md-6 mt-md-0 mt-4">
                <div class="contact_right p-lg-5 p-4">
                    <form action="#" method="post">
                        <div class="w3_agileits_contact_left">
                            <h3 class="mb-3">Contact form</h3>
                            <input type="text" name="Name" placeholder="Your Name" required="">
                            <input type="email" name="Email" placeholder="Your Email" required="">
                            <input type="text" name="Phone" placeholder="Phone Number" required="">
                            <textarea placeholder="Your Message Here..." required=""></textarea>
                        </div>
                        <div class="w3_agileits_contact_right">
                            <button type="submit">Submit</button>
                        </div>
                        <div class="clearfix"> </div>
                    </form>
                </div>
            </div>
            <div class="col-lg-6 col-md-6">
                <div class="mt-5 information">
                    <?php if($sesiondata) {?>
                    <div class="edit-icon-wrapper">
                        <a href="#footerAddressection" id="footerAddress-custom"
                            onclick="footerAddressDataEditFunc(<?php echo $web_aboutData->id?>);openNavFooterAddress();"><i
                                class="fa fa-pencil"></i></a>

                    </div>

                    <?php } ?>
                    <h4 class="text-uppercase mb-4"><span class="fa fa-comments"></span> Address</h4>
                    <p class="contact-box__text"><?php echo $web_contactData->address1; ?></p>
                </div>
            </div>

        </div>
    </div>
</section>
<!-- //Contact page -->



<!-- move top -->
<div class="move-top text-right">
    <a href="#home" class="move-top">
        <span class="fa fa-angle-up  mb-3" aria-hidden="true"></span>
    </a>
</div>
