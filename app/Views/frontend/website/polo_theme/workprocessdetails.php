      <!-- Page Content -->
      <section id="page-content" class="sidebar-right">
      	<div class="container">
      		<div class="row">
      			<!-- content -->
      			<div class="content col-lg-9">
      				<!-- Blog -->
      				<div id="blog" class="single-post">
      					<!-- Post single item-->
      					<div class="post-item">
      						<div class="post-item-wrap">
      							<div class="post-image">
      								<a href="#">									 
      									<img alt="" src="<?php echo base_url('uploads/images/website/'.$workprocessdetailsData->image);?>">									 
									</a>
      							</div>
      							<div class="post-item-description">
      								<h2><?php echo $workprocessdetailsData->title;?></h2>
      								<div class="post-meta">
      									<span class="post-meta-date"><i class="fa fa-calendar-o"></i>
      										<?php echo $workprocessdetailsData->date;?></span>


      								</div>


      								<p><?php echo $workprocessdetailsData->details;?> </p>
      							</div>


      						</div>
      					</div>
      					<!-- end: Post single item-->
      				</div>
      			</div>
      			<!-- end: content -->
      			<!-- Sidebar-->
      			<div class="sidebar sticky-sidebar col-lg-3">

      				<!--Tabs with Posts-->
      				<div class="widget">

      					<div class="post-thumbnail-list">
      						<?php 
									foreach($workprocessallData as $value){ 
									?>
      						<div class="post-thumbnail-entry">
      							<img alt="" style="height:50px"
      								src="<?php echo base_url('uploads/images/website/'.$value->image);?>">
      							<div class="post-thumbnail-content">
      								<a
      									href="<?php echo base_url('WebsiteTheme/workprocessdetails/'.$value->id)?>"><?php echo $value->title;?></a>
      								<span class="post-date"><i
      										class="icon-clock"></i><?php echo $value->date;?></span>
      							</div>
      						</div>
      						<?php }?>
      					</div>

      				</div>
      				<!--End: Tabs with Posts-->


      			</div>
      			<!-- end: Sidebar-->
      		</div>
      	</div>
      </section>
      <!-- end: Page Content -->
