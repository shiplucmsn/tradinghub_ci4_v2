<script type="text/JavaScript">
	function openPage1(pid,tablename,colid)
{
	var b = window.confirm('Are you sure, you want to Delete This ?');
	if(b==true){
		$.ajax({
			   type: "GET",
			   url: '<?php
$db = \Config\Database::connect(); echo base_url()?>Ecommerce/deleteData/'+tablename+'/'+colid,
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
	<div class=""> 
		<div class="clearfix"></div>
		<div class="row">
			<div class="col-md-12 col-sm-12 col-xs-12">
				<?php echo form_open('', 'name="formUserSearch" id="form_check"');?>
				<div class="x_panel">
					<div class="x_title">
						<h2>Total Theme (<?php echo $themelist->getNumRows();?>)</h2>
						<h2 style="float:right">
							<a href="<?php echo base_url('Ecommerce/createtheme');?>"
								class="btn btn-primary">Create Theme</a>
							 
						 
						</h2>
						<div class="clearfix"></div>
					</div>
					<div class="x_content">
						<div style="width:100%"><?php echo session()->getFlashdata('successMsg');?></div>
						<div class="container">
							<table class="table table-striped" width="100%">
								<thead>
									<tr>
										<th>SI</th>  
										<th>Cat name</th>
										<th>Image</th>	
										<th>Theme Name</th>	
										<th>Theme Link</th>									 								 
										<th>Status</th>
										<th>Action</th>
									</tr>
								</thead>
								<tbody>
									<?php
									$i=0;
                                    foreach($themelist->getResult() as $value):
										$id=$value->id; 
									  	$themeid=$value->tcid;
										$themeimage=$value->image;
										$themename=$value->themename;
										$themelink=$value->themelink;
										$status=$value->status;	
										$themecategorydata=$db->query("SELECT * FROM themecat where id=$themeid")->getFirstRow(); 
										// $catname= $themecategorydata->catname;
										 
										 						 
										$i++;
									?>
									<tr>
										<td><?php echo $i;?></td> 
										<td><?php echo $themecategorydata->catname;;?></td>
										<td>
										<?php if($themeimage){?>
											<img src="<?php echo base_url('uploads/images/product_theme/'.$themeimage);?>" style="width:100px; height:50px" />
										<?php }else{?>
											<img src="<?php echo base_url('asset/images/noimage.png');?>" style="width:50px; height:50px" />
										<?php }?>
										</td>
										<td><?php echo $themename;?></td> 
										<td><?php echo $themelink;?></td> 
										<td>
											<?php if($status==1){ ?>
											<span style="background:#060; padding:5px; color:white;"><i
													class="fa fa-check"></i></span>
											<?php } else{ ?>
											<span style="background:#C00; padding:5px; color:white;"><i
													class="fa fa-close"></i></span>
											<?php 	} ?>
										</td>
										<td>
											<a href="<?php echo base_url('Ecommerce/createtheme/'.$id);?>"
												class="btn btn-success btn-sm">
												<span class="glyphicon glyphicon-edit"></span>
											</a>
											<a href="javascript:void();"
												onclick="openPage1('<?php echo $id;?>','theme','id');"
												class="btn btn-danger btn-sm">
												<span class="glyphicon glyphicon-remove-circle"></span>
											</a>
										</td>
									</tr>
									<?php
                                    endforeach;
									?>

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

		</script>

	</div>
