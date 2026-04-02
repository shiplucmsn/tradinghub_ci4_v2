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

 
					<div class="x_content">
						<div style="width:100%"><?php echo session()->getFlashdata('successMsg');?></div>
						<div class="container">
							<table class="table table-bordered" width="100%">
								 
								<tbody>
									<?php
									$i=0;
                                    foreach($about->getResult() as $value):
									$id=$value->id;
									$title=$value->title;
									$subtitle=$value->subtitle;
									$details=$value->details;
									$logo=$value->logo;
									$backgroundimage=$value->backgroundimage;
									$image=$value->image;
									$i++;
									?>
								<tr>
									<th>Title:</th>
									<td><?php echo $title; ?></td>
								</tr>
								<tr>
									<th>Sub Title:</th>
									<td><?php echo $subtitle; ?></td>
								</tr>
								<tr>
									<th style="width:20%;">Logo:</th>
									<td>
										<?php if($logo!=""){?>
											<img src="<?php echo base_url('uploads/images/website/'.$logo); ?>"
												style="width:80px; height:50px" />
										<?php } ?>
									</td>
								</tr>
								<tr>
									<th style="width:20%;">Background Image:</th>
									<td>
										<?php if($backgroundimage!=""){?>
											<img src="<?php echo base_url('uploads/images/website/'.$backgroundimage); ?>"
												style="width:80px; height:50px" />
										<?php } ?>
									</td>
								</tr>
								<tr>
									<th style="width:20%;">Image:</th>
									<td>
										<?php if($image!=""){?>
											<img src="<?php echo base_url('uploads/images/website/'.$image); ?>"
												style="width:80px; height:50px" />
										<?php } ?>
									</td>
								</tr>
								<tr>
									<th>About:</th>
									<td><?php echo $details; ?></td>
								</tr>
								<tr>
									<th>Action:</th>
									<td>
										<a href="<?php echo base_url('WebsiteTheme/adminAboutcreate/'.$id);?>"
											class="btn btn-success btn-sm">
											<span class="glyphicon glyphicon-edit"></span>
										</a>
										<a href="javascript:void();"
											onclick="openPage1('<?php echo $id;?>','web_about','id');"
											class="btn btn-danger btn-sm">
											<span class="glyphicon glyphicon-remove-circle"></span>
										</a>
									</td>
								</tr>
								<?php   endforeach; 	?>
									

								</tbody>
							</table>
 
						</div>
					</div>
				</div>
				<?php echo form_close();?>
			</div>
		</div>


	</div>
