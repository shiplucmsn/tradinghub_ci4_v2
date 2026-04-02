<div class="right_col" role="main">
	<div class="clearfix"></div>
	
	<div class="row">
		<div class="col-md-12 col-sm-12 col-xs-12">
			<div class="x_panel">
				<div class="x_content">		
				<?php $businessId= session()->get('businessId');?>		 
                    <iframe src="<?php echo base_url('WebsiteTheme/index/'.$businessId)?>" title="W3Schools Free Online Web Tutorials">
                    </iframe>
				</div> 
			</div>
		</div>
	</div>
</div>





<style>


    iframe{
        width:100%;
        height:1000px;
        padding:0px;
		border:0px;
		
    }
</style>
 
