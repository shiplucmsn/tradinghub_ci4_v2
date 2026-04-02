 <!-- inner banner -->
 <div class=" d-flex flex-column justify-content-center align-items-center">
 	<img src="<?php echo base_url('uploads/images/website/'.$wbackgroundimage);?>" style="height:300px;width:100%"
 		alt="Los Angeles">
 </div>
 <?php   $sesiondata= session()->get('AdminAccessName');?>
 <!-- //inner banner -->
 <!-- breadcrumbs -->
 <nav aria-label="breadcrumb">
 	<ol class="breadcrumb d-flex justify-content-center ">
 		<li class="breadcrumb-item">
 			<a href="<?php echo base_url('WebsiteTheme');?>" class="m-0">Home</a>
 		</li>
 		<li class="breadcrumb-item active" aria-current="page">Our Clients</li>
 	</ol>
 </nav>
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
 				<div class="client-logo"> <img
                 src="<?php echo base_url('uploads/images/website/'.$value->image);?>" class="img-fluid"
 						alt=""> </div>
 			</div>
             <?php } ?>
 		</div>
 	</div>
 </section>


<style>

.section-header h3 {
     font-size: 36px;
     color: #283d50;
     text-align: center;
     font-weight: 500;
     position: relative
 }

 .section-header p {
     text-align: center;
     margin: auto;
     font-size: 15px;
     padding-bottom: 60px;
     color: #556877;
     width: 50%
 }

 #clients {
     padding: 60px 0
 }

 #clients .clients-wrap {
     border-top: 1px solid #d6eaff;
     border-left: 1px solid #d6eaff;
     margin-bottom: 30px
 }

 #clients .client-logo {
     padding: 64px;
     display: -webkit-box;
     display: -webkit-flex;
     display: -ms-flexbox;
     display: flex;
     -webkit-box-pack: center;
     -webkit-justify-content: center;
     -ms-flex-pack: center;
     justify-content: center;
     -webkit-box-align: center;
     -webkit-align-items: center;
     -ms-flex-align: center;
     align-items: center;
     border-right: 1px solid #d6eaff;
     border-bottom: 1px solid #d6eaff;
     overflow: hidden;
     background: #fff;
     height: 160px
 }

 #clients img {
     transition: all 0.4s ease-in-out
 }
</style>
