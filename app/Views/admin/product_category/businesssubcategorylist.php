<script type="text/JavaScript">
	function openPage1(pid,tablename,colid)
{
	var b = window.confirm('Are you sure, you want to Delete This ?');
	if(b==true){
		$.ajax({
			   type: "GET",
			   url: '<?php
$db = \Config\Database::connect(); echo base_url()?>administration/deleteData/'+tablename+'/'+colid,
			   data: "deleteId="+pid,
			   success: function() {
				  alert("Successfully Delete");
				  window.location.reload(true);
				},
				error: function() {
				  alert("There was an error. Try again please!");
				}
		 });
	}
	else{
	 return;
	} 
} 
</script>
<div class="right_col" role="main">
	<div class="row">
		<div class="col-md-12 col-sm-12 col-xs-12">
			<?php echo form_open('', 'name="formUserSearch" id="form_check"');?>
			<div class="x_panel">
				<div class="x_title">
					<h2>Total Category (<?php echo $businesssubcategorylist->getNumRows();?>)</h2>
					<a href="<?php echo base_url('admin/exportTableFromdatabase/'.'businessSubCat')?>" class="btn btn-link btn-float has-text pull-right"> <i class="glyphicon glyphicon-download"></i> Export Business Sub Category</a>
				
					<h2 style="float:right">
						<a href="<?php echo base_url('admin/businessubcategorycreate');?>" class="btn btn-success">
							Business Sub  Category Create </a>

					</h2>
					<div class="clearfix"></div>
				</div>
				<div class="x_content">
					<div style="width:100%"><?php echo session()->getFlashdata('successMsg');?></div>
					<div class="container">
						<table class="table table-striped table_id">
							<thead>
								<tr>
									<th>SI</th>
									<th>Cat. Name</th>
									<th>Sub Cat. Name</th>
									<th>Thumbnail</th>		
									<th>About Image</th>	
									<th>Background</th>	
									<th>Gallery</th>								 
									<th>Status</th>
									<th>Action</th>
								</tr>
							</thead>
							<tbody>
								<?php
								$i=0;
								foreach($businesssubcategorylist->getResult() as $value):
									// echo "<pre>";
									// print_r($value);
									$id=$value->id;
									$cat_id=$value->cat_id;
									$bcatdata=$db->query("SELECT * FROM cld_job_category where id =$cat_id" )->getFirstRow();
									
									$catname=  $bcatdata->category_name;
									$sub_category_name=$value->sub_category_name;
									$status=$value->status;	
									$thumbnail=$value->thumbnail;
									$backgroundImage=$value->backgroundImage;		
									$aboutimage=$value->aboutimage;
									$gallery=$value->gallery;			
									$i++; 
									$gallerySlice = explode(",",$gallery); 
								?>
								<tr>
									<td><?php echo $i;?></td>
									<td><?php echo $catname; ?></td>
									<td><?php echo $sub_category_name;?></td>
									<td>
										<?php if($thumbnail!=""){?>
											<img src="<?php echo base_url('uploads/images/business/thumbnail/'.$thumbnail);?>" style="width:100px; height:50px" />
										<?php }else{ ?>
											<img src="<?php echo base_url('uploads/images/product_category/no-image.jpg');?>" style="width:100px; height:50px" />
										<?php }?>
									</td>	
									<td>
										<?php if($aboutimage!=""){?>
											<img src="<?php echo base_url('uploads/images/business/aboutimage/'.$aboutimage);?>" style="width:100px; height:50px" />
										<?php }else{ ?>
											<img src="<?php echo base_url('uploads/images/product_category/no-image.jpg');?>" style="width:100px; height:50px" />
										<?php }?>
									</td>	
									<td>
										<?php if($backgroundImage!=""){?>
											<img src="<?php echo base_url('uploads/images/business/backgroundImage/'.$backgroundImage);?>" style="width:100px; height:50px" />
										<?php }else{ ?>
											<img src="<?php echo base_url('uploads/images/product_category/no-image.jpg');?>" style="width:100px; height:50px" />
										<?php }?>
									</td>	
									<td>
										<?php if(!empty($gallery)){  ?>
											<img src="<?php echo base_url('uploads/images/business/gallery/'.$gallerySlice['0']);?>" style="width:100px; height:50px" />
										<?php }else{ ?>
											<img src="<?php echo base_url('uploads/images/product_category/no-image.jpg');?>" style="width:100px; height:50px" />
										<?php }?>
									</td>
									 
									<td>
										<?php
											if($status==1){
												?>
										<span style="background:#060; padding:5px; color:white;"><i
												class="fa fa-check"></i></span>
										<?php } else{ ?>
										<span style="background:#C00; padding:5px; color:white;"><i
												class="fa fa-close"></i></span>
										<?php 	} ?>
									</td>
									<td>
										<a href="<?php echo base_url('admin/businessubcategorycreate/'.$id);?>"
											class="btn btn-success btn-sm">
											<span class="glyphicon glyphicon-edit"></span>
										</a>
										<a href="javascript:void();"
											onclick="openPage1('<?php echo $id;?>','cld_business_sub_category','id');"
											class="btn btn-danger btn-sm">
											<span class="glyphicon glyphicon-remove-circle"></span>
										</a>
									</td>
								</tr>
								<?php endforeach; ?>

							</tbody>
						</table>
					</div>
				</div>
			</div>
			<?php echo form_close();?>
		</div>
	</div>

	<script type="text/javascript">
		$(document).ready(function () {
			$('.date-picker').daterangepicker({
				singleDatePicker: true,
				calender_style: "picker_4"
			}, function (start, end, label) {
				console.log(start.toISOString(), end.toISOString(), label);
			});
		});

		$(document).ready(function() {
				$('.table_id').DataTable({
					"pageLength": 25
				});
			} );

	

	</script>

</div>
