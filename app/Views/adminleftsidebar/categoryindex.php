
<div class="row">
	<div class="col-md-3 col-md-3 col-sm-6 col-xs-6" style="padding:5px;">
	  	 <a href="<?php echo base_url('Category/category_list');?>" class="btn btn-default btn-block btn-lg text-center buttoniconfour">
		   <img src="<?php echo base_url('uploads/images/setting/categorylist.png')?>" alt="category_list"	style="height:70px;">
		   <p> Category List </p>
		</a>
	</div>	 
	<div class="col-md-3 col-md-3 col-sm-6 col-xs-6" style="padding:5px;">
	  	 <a href="<?php echo base_url('Category/category_registration');?>" class="btn btn-default btn-block btn-lg text-center buttoniconfour">
		   <img src="<?php echo base_url('uploads/images/setting/categorylist.png')?>" alt="category_registration"	style="height:70px;">
		   <p>New Category</p>
		</a>
	</div>
	 
	<div class="col-md-3 col-md-3 col-sm-6 col-xs-6" style="padding:5px;">
	  	 <a href="<?php echo base_url('Category/sub_category_list');?>" class="btn btn-default btn-block btn-lg text-center buttoniconfour">
		   <img src="<?php echo base_url('uploads/images/setting/subcategory.png')?>" alt="sub_category_list"	style="height:70px;">
		   <p> Sub Category List </p>
		</a>
	</div>
	<div class="col-md-3 col-md-3 col-sm-6 col-xs-6" style="padding:5px;">
	  	 <a href="<?php echo base_url('Category/sub_category_registration');?>" class="btn btn-default btn-block btn-lg text-center buttoniconfour">
		   <img src="<?php echo base_url('uploads/images/setting/subcategory.png')?>" alt="sub_category_registration"	style="height:70px;">
		   <p>New Sub Category</p>
		</a>
	</div>
	<!-- <div class="col-md-3 col-md-3 col-sm-6 col-xs-6" style="padding:5px;">
	  	 <a href="<?php echo base_url('Category/last_category_list');?>" class="btn btn-default btn-block btn-lg text-center buttoniconfour">
		   <img src="<?php echo base_url('uploads/images/setting/subcategory.png')?>" alt="last_category_list"	style="height:70px;">
		   <p>Sub Child Category List</p>
		</a>
	</div>
	<div class="col-md-3 col-md-3 col-sm-6 col-xs-6" style="padding:5px;">
	  	 <a href="<?php echo base_url('Category/last_category_registration');?>" class="btn btn-default btn-block btn-lg text-center buttoniconfour">
		   <img src="<?php echo base_url('uploads/images/setting/subcategory.png')?>" alt="last_category_registration"	style="height:70px;">
		   <p>New Sub Child Category</p>
		</a>
	</div> -->
	<div class="col-md-3 col-md-3 col-sm-6 col-xs-6" style="padding:5px;">
	  	 <a href="<?php echo base_url('adminproducts/size_list');?>" class="btn btn-default btn-block btn-lg text-center buttoniconfour">
		   <img src="<?php echo base_url('uploads/images/setting/size.png')?>" alt="size_list"	style="height:70px;">
		   <p>Size List</p>
		</a>
	</div>
	<div class="col-md-3 col-md-3 col-sm-6 col-xs-6" style="padding:5px;">
	  	 <a href="<?php echo base_url('adminproducts/size_registration');?>" class="btn btn-default btn-block btn-lg text-center buttoniconfour">
		   <img src="<?php echo base_url('uploads/images/setting/size.png')?>" alt="size_registration"	style="height:70px;">
		   <p>New Size</p>
		</a>
	</div>
	<div class="col-md-3 col-md-3 col-sm-6 col-xs-6" style="padding:5px;">
	  	 <a href="<?php echo base_url('adminproducts/color_list');?>" class="btn btn-default btn-block btn-lg text-center buttoniconfour">
		   <img src="<?php echo base_url('uploads/images/setting/color.png')?>" alt="color_list"	style="height:70px;">
		   <p>Color List</p>
		</a>
	</div>
	<div class="col-md-3 col-md-3 col-sm-6 col-xs-6" style="padding:5px;">
	  	 <a href="<?php echo base_url('adminproducts/color_registration');?>" class="btn btn-default btn-block btn-lg text-center buttoniconfour">
		   <img src="<?php echo base_url('uploads/images/setting/color.png')?>" alt="color_registration"	style="height:70px;">
		   <p>New Color</p>
		</a>
	</div> 


</div>
<div class="row">
	<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 quicks" style="">
		<div class="text-center quicklink"> Quick Links</div>
	</div>
</div>
<?php echo view($quicklink);?>

 
