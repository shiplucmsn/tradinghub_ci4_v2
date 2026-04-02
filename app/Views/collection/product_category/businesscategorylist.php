<script type="text/JavaScript">
	function openPage1(pid,tablename,colid)
{
	var b = window.confirm('Are you sure, you want to Delete This ?');
	if(b==true){
		$.ajax({
			   type: "GET",
			   url: '<?php echo base_url()?>administration/deleteData/'+tablename+'/'+colid,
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
					<h2>Total Category (<?php echo $businesscategorylist->getNumRows();?>)</h2>

					<a href="<?php echo base_url('admin/exportTableFromdatabase/'.'businessCat')?>" class="btn btn-link btn-float has-text pull-right"> <i class="glyphicon glyphicon-download"></i> Export Business Category</a>
				
					<h2 style="float:right">
						<a href="<?php echo base_url('admin/businesscategorycreate');?>" class="btn btn-success">New
							Business Category </a>

					</h2>
					<div class="clearfix"></div>
				</div>
				<div class="x_content">
					<div style="width:100%"><?php echo session()->getFlashdata('successMsg');?></div>
					<div class="container">
						<table class="table table-striped table_id">
							<thead>
								<tr>
									<th style="width:10%">SI</th>
									<th style="width:20%">Business Category Name</th>
									<th style="width:20%">Image</th>
									<th style="width:20%">Status</th>
									<th style="width:20%">Action</th>
								</tr>
							</thead>
							<tbody>
								<?php
								$i=0;
								foreach($businesscategorylist->getResult() as $value):
									$id=$value->id;
									$cat_name=$value->category_name;
									$catImage=$value->image;
									$status=$value->status;	
									$image=$value->image;		
															
									$i++;
								?>
								<tr>
									<td><?php echo $i;?></td>
									<td><?php echo $cat_name; ?></td>

									<td>
										<?php if($catImage!=""){?>
											<img src="<?php echo base_url('uploads/images/business/business_cat/'.$catImage);?>" style="width:100px; height:50px" />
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
										<a href="<?php echo base_url('admin/businesscategorycreate/'.$id);?>"
											class="btn btn-success btn-sm">
											<span class="glyphicon glyphicon-edit"></span>
										</a>
										<a href="javascript:void();"
											onclick="openPage1('<?php echo $id;?>','cld_job_category','id');"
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
