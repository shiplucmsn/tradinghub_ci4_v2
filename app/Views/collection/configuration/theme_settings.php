  
<style>
	.approvebutton {
		border-radius: 5px;
		z-index: 199;
		position: absolute;
		background: #8bc34a9e;
		width: 95.5%;
		height: 94%;
		left: 16px;
		top: 19px;
	}

	.imageApprove {
		margin-top: 150px;
		margin-left: 200px;
	}
	.activebtn {
		border: 1px solid #ddd;
		background-color: white;
		width: 115px;
		padding: 5px 10px;
		border-radius: 2px;
		color: #000;
		line-height: 20px;
		font-size: 14px;
		font-weight: 600;
		-webkit-transition: 0.3s ease-in-out;
		transition: 0.3s ease-in-out;
        margin-left: 10px;
	}

	.activebtn:hover {
		background-color: #fff;
		color: #000;
		font-weight: 500;
		transition: 0.3s ease-in-out;

	}

	.activatedbtn {
		border: 1px solid #ddd;
		background-color: #fff;
		width: 115px;
		padding: 5px 15px;
		border-radius: 2px;
		color: #000;
		line-height: 20px;
		font-size: 14px;
		font-weight: 500;
        margin-left: 10px;
	}

	.previewbtn {
		border: 1px solid #ddd;
		background-color: white;
		text-align: center;
		width: 115px;
		padding: 5px 10px;
		border-radius: 2px;
		color: #000;
		line-height: 20px;
		font-size: 14px;
		font-weight: 600;
		-webkit-transition: 0.3s ease-in-out;
		transition: 0.3s ease-in-out;
        margin-left: 40px;
	}

	.previewbtn:hover {
		background-color: #fff;
		color: black;
		font-weight: 500;
		transition: 0.3s ease-in-out;

	}
	.bs-callout {
		padding: 5px;
		margin: 5px 0;
		border: 1px solid #eee;
		border-left-width: 1px;
		border-radius: 3px;
	}
	 
}


</style>
<div class="right_col" role="main">
	<div class="clearfix"></div>
	<div class="row">

		<div class="col-md-12 col-sm-12 col-xs-12">
		 
			<div class="x_panel">
			<a href="<?php echo base_url('admin/ecommercedashboard/');?>" class="btn btn-default btn-sm pull-right">Back</a> 
				<?php 
                    $themValue = $themedata->customeTheme;
                    $id = $themedata->id;
                    ?>
				<div class="x_title">
					<h2>Theme Settings</h2>
				</div>
				<div class="x_content">
                     <?php foreach($themelist as $value):
                     $themeid=$value->id;
                     $themelink=$value->themelink;
                     $themeimage=$value->image;
                        // echo "<pre>";
                        // print_r($value);
                    ?>
					<div class="col-md-6">
						<form method="post" action="">
							<input type="hidden" value="<?php echo $themeid;?>" name="customeTheme" />
							<input type="hidden" value="<?php echo $id; ?>" name="id" />
							<div class="bs-callout" id="callout-inline-form-width">
								<?php if($themValue ==$themeid){ ?>
								<div class="approvebutton">
									<img class="img-rounded imageApprove" width="80px" height="80px"
										src="<?php echo base_url('assets/images/approve.png'); ?>">
								</div>
								<?php } ?> 
                                <?php if($themeimage){?>
                                    <img class="img-rounded" style="height:390px; width:483px"   src="<?php echo base_url('uploads/images/product_theme/'.$themeimage); ?>">
                               
                                <?php } else{?>
                                    <iframe src="<?php echo base_url('/')?>"  style="height:390px; width:483px"  ></iframe>
                                <?php }?>
                                <div style="position: absolute;top: 15px;">
									<h3 class="text-center"><?php echo $value->themename;?></h3>
								</div>
								<div style="position: absolute;bottom: 2px;">
									<div class="col-md-4"></div>		
									<div class="col-md-3">
										<button type="submit" class="<?php echo ($themValue ==$themeid)? 'activatedbtn':'activebtn'; ?>"><?php echo ($themValue ==$themeid)? '<span class="glyphicon glyphicon-ok" aria-hidden="true"></span>  Activated':"Activate"; ?></button>
									</div>
									<div class="col-md-3">
										<a href="<?php echo $themelink; ?>" class="previewbtn btn-block" target="_blank">Preview </a>
									</div>
								</div>
							</div>
						</form>
					</div>
					
					<style>
						.mobile-fix-option{
								display:none !important;
							}
					</style>
                    <?php endforeach;?>
				</div>
				<?php echo $links;?>
			</div>
		</div>
	</div>
</div>
