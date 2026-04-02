<p style="color:red"><?php   $sesiondata= session()->get('AdminAccessName');?></p>
    
    <!-- breadcrumbs -->
    <section aria-label="breadcrumb" style="margin-top: 100px;">
        <ol class="breadcrumb d-flex justify-content-center">
            <li class="breadcrumb-item">
                <a href="<?php echo base_url('/')?>" class="m-0">Home</a>
            </li>
            <li class="breadcrumb-item active" aria-current="page">Mission</li>
        </ol>
    </section>
    <!-- //breadcrumbs -->

    <!-- Start Our Mission Module Sr -->
    <section id="page-content missionSection" class="sidebar-right" >
      	<div class="container">
      		<div class="row blog-details">    			
				<div class="col-lg-12 col-md-12 mb-30">
                    <?php foreach($web_mission->getResult() as $key=>$missionValue)
                    {
                    ?>
                    <?php if($sesiondata) {?>
                    <div class="edit-icon-banner">
                        <a href="#missionsection" id="mission-custom"
                            onclick="missionDataEditFunc(<?php echo $missionValue->id?>);openNavMission();"><i
                                class="fa fa-pencil"></i></a>
                    </div>
                    <?php }?>
                    <div class="news-details-layout1">
                        <div class="position-relative mb-30">
                            <img src="<?php echo base_url('uploads/images/website/'.$missionValue->missionimage);?>" alt="news-details" class="img-fluid">
                            <div class="topic-box-top-sm">
                                <div class="topic-box-sm color-cinnabar mb-20">Business</div>
                            </div>
                        </div>
                        <h2 class="title-semibold-dark size-c30"><?php echo $missionValue->mission_title?></h2>
						<p><?php echo $missionValue->mission?></p>
                       
					</div>
                    <?php 
                    }?>
                </div>
                

      		</div>
      	</div>
    </section>
    <!-- End Our Mission Module Sr -->
 
