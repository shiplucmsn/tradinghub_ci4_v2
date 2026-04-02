<script type="text/JavaScript">
	function openPage1(pid,tablename,colid)
{
	var b = window.confirm('Are you sure, you want to Delete This ?');
	if(b==true){
		$.ajax({
			   type: "GET",
			   url: '<?php echo base_url()?>WebsiteTheme/deleteData/'+tablename+'/'+colid,
			   data: "deleteId="+pid,
			   success: function() {
				  alert("Successfully Deleted");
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
						<h2>Total Expert (<?php echo $web_expert->getNumRows();?>)</h2>
						<h2 style="float:right">
							<a href="<?php echo base_url('WebsiteTheme/adminourexpertcreate');?>"
								class="btn btn-success">New Expert</a>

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
										<th>Name</th>
										<th>Designation</th>
										<th>Image</th>
										<th>Details</th>
										<th>Action</th>
									</tr>
								</thead>
								<tbody>
									<?php
									$i=0;
                                    foreach($web_expert->getResult() as $value):
									$id=$value->id;
									$title=$value->title;
									$details=$value->details;
									$designation=$value->designation;
									
									$image=$value->image;
									$i++;
									?>
									<tr>
										<td><?php echo $i;?></td>
										<td><?php echo $title; ?></td>
										<td><?php echo $designation; ?></td>
										<td><?php if($image!=""){?>
											<img src="<?php echo base_url('uploads/images/website/'.$image); ?>"
												style="width:80px; height:50px" />
											<?php } ?>
										</td>
										<td><?php echo $details; ?></td>
										<td>
											<a href="<?php echo base_url('WebsiteTheme/adminourexpertcreate/'.$id);?>"
												class="btn btn-success btn-sm">
												<span class="glyphicon glyphicon-edit"></span>
											</a>
											<a href="javascript:void();"
												onclick="openPage1('<?php echo $id;?>','web_expert','id');"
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


	</div>
