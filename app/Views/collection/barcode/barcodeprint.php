 
<div class="right_col" role="main">
	<div class="">
		<div class="clearfix"></div>
		<div class="row">
			<div class="col-md-12 col-sm-12 col-xs-12">
				<div class="x_panel">
					<div class="x_title">						 
						<div class="col-md-4">
						    <label for=""></label>
							<form action="<?php echo base_url('barcode/index'); ?>" method="get" accept-charset="utf-8">

								<div class="col-md-8" style="padding:0">
									<input type="text" name="keywords" class="form-control"	placeholder=" Product Name" />
								</div>
								<div class="col-md-4" style="padding:0">
									<input type="submit" value="Search" class="btn btn-success" />
								</div>
							 </form>
						</div>
                        <?php 
                            $category=$this->input->get('category');
                            $SubCatid=$this->input->get('SubCatid');
                        ?>
						<form action="<?php echo base_url('barcode/index'); ?>" method="get" accept-charset="utf-8">
							<div class="col-md-6">								
								<div class="col-md-6" >
									<label for="subcatshow">Category</label>
									<select name="category" class="form-control" onchange="Getcatdata(this.value);">
										<option value="">All Category</option>
										<?php
										foreach($allcategory->getResult() as $row){
										$caegory_title=$row->caegory_title;
										$cat_name=$row->cat_name;
										if($category == $caegory_title){
										?>
										<option selected value="<?php echo $caegory_title; ?>"><?php echo $cat_name; ?>
										</option>
										<?php }else?>
										<option value="<?php echo $caegory_title; ?>"><?php echo $cat_name; ?></option>
										<?php } ?>
									</select>
								</div>
								<div class="col-md-6">
									<label for="subcatshow">Sub Category</label>
									<select class="form-control" id="subcatshow" name="SubCatid" style="background: #e8f5e9; padding: 5px 0px;"> 
										<?php if($SubCatid){ ?>
										<option value="<?php echo $SubCatid; ?>"> <?php echo $SubCatid; ?></option>
										<?php } ?>
									</select>
								</div>
								
							</div>
							<div class="col-md-2"> 
								<input type="submit" class="btn btn-success" value="Search" style="margin-top:23px;" />
							</div>
						</form>
                        <div class="col-md-6"> 
					    	<a class="btn btn-sm btn-info " style="cursor:pointer" onclick="barcodeprint()"><i class="fa fa-print"></i> Print</a>
				    	</div>
                           
                    	<div class="clearfix"></div>

					</div>
                    
					<div class="x_content">
						<div style="width:100%">
							<?php echo session()->getFlashdata('successMsg');?>
						</div>
						<div class="container">
                            <?php
                            if($product_list){
                             foreach($product_list as $value){ 
                             
                                if($value->bar_code){
                           
                             ?>
                             <div class="col-md-2" style="padding: 5px;">
                                <div style="padding-left: 10px;" ><?php echo substr($value->product_name, 0, 15) ;?></div>
                                <div><img style="height:50px;width:120px;" src="<?php echo site_url('Barcode/barcode/'.$value->bar_code);?>"  alt="<?php echo substr($value->product_name, 0, 15) ;?>"></div>
                            </div>
                              

                            <?php } }} ?>

                            <div class="clearfix"></div>  
                            
							<div class="row">
								<div class="controls">
									<div id="paginationData" class="tsc_pagination">
										<ul>
											<?php echo $links  ?>
										</ul>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>

	</div>

    <script>
        function barcodeprint()
            {
                
                window.print();
                
            } 
    </script>	
    <style>
        @media print {
            #side-menu {
                display: none;
            }
            .nav_menu {
                display: none;
            }
            .backhide {
                display: none;
            }
            .printhide {
                display: none;
            }
            .leftsidehide {
                display: none;
            }
            .supplierhide {
                display: none;
            }
            
            .purchasehide {
                display: none;
            }
            
            .purchasedisplay {
                text-align:center;
                width:100% !important;
            }
            .x_title {
                display: none;
            }
            
            
        }

    </style>
	<script type="text/javascript">
    // ********************************************************
	// *                     Getcatdata                        *
	// ********************************************************
	function Getcatdata(cid) {
		 
		$.ajax({
			type: "POST",
			url: "<?php echo base_url('sell/GetSubCat'); ?>/"+cid,
			contentType: "application/json; charset=utf-8",
			dataType: "json",
			success : function(data){
				// console.log(data);
			var html = '<option value="">All</option>'; 
			for(var i=0; i<data.length; i++){
				html +='<option value="'+data[i].sub_cat_title+'">'+data[i].sub_cat_name+'</option>';
			}
			$('#subcatshow').html(html);
			}
		});
	}
	 

</script>
