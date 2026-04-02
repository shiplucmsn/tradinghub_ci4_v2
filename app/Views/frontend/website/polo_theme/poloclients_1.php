<p style="color:red"><?php   $sesiondata= session()->get('AdminAccessName');?></p>



 <!-- breadcrumbs -->
 <nav aria-label="breadcrumb" style="margin-top: 93px">
     <ol class="breadcrumb d-flex justify-content-center ">
         <li class="breadcrumb-item">
             <a href="<?php echo base_url('/');?>" class="m-0">Home</a>
         </li>
         <li class="breadcrumb-item active" aria-current="page">Our Clients</li>
     </ol>
 </nav>
 
<!-- Clients -->


<section id="clients" class="service-section-app _clients-section-app pad-tb">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="common-heading text-b">
                    <!-- <span>Our happy customers</span> -->
                    <h2 class="mb30">Some of our Clients</h2>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12">
                <div class="client-logoset">
                    <ul class="row text-center clearfix apppg">
                        <?php foreach($web_clientData->getResult() as  $value){?>
                        <li class="col-lg-2 col-md-3 col-sm-4 col-6 mt30 wow fadeIn" data-wow-delay=".2s">
                            <?php if($sesiondata) {?>
                            <div class="edit-icon-banner">
                                <a href="#clientssection" id="clients-custom"
                                    onclick="clientsDataEditFunc(<?php echo $value->id?>);openNavClients();"><i
                                        class="fa fa-pencil"></i></a>
                            </div>
                            <?php }?>
                            <div class="brand-logo hoshd"><img
                                    src="<?php echo base_url('uploads/images/website/'.$value->image);?>" alt="clients"
                                    class="img-fluid" id="clientImg"></div>
                            <!-- <p>Shutter, USA</p> -->
                        </li>
                        <?php } ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>
