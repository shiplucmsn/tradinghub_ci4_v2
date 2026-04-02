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
                                    foreach($web_mission->getResult() as $value):
									$id=$value->id;
									$title=$value->title;
									$details=$value->details;
									$missionimage=$value->missionimage;
									$backgroundimage=$value->backgroundimage;
									$visionimage=$value->visionimage;
									$i++;
									?>
									 <tr>
									<th>Title:</th>
									<td><?php echo $title; ?></td>
								</tr>
								<tr>
									<th style="width:20%;">Logo:</th>
									<td>
										<?php if($missionimage!=""){?>
											<img src="<?php echo base_url('uploads/images/website/'.$missionimage); ?>"
												style="width:80px; height:50px" />
										<?php } ?>
									</td>
								</tr>
								<tr>
									<th style="width:20%;">Image:</th>
									<td>
										<?php if($visionimage!=""){?>
											<img src="<?php echo base_url('uploads/images/website/'.$visionimage); ?>"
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
									<th>Details:</th>
									<td><?php echo $details; ?></td>
								</tr>
								<tr>
									<th>Action:</th>
									<td>
										<a href="<?php echo base_url('WebsiteTheme/adminMissionVisioncreate/'.$id);?>"
											class="btn btn-success btn-sm">
											<span class="glyphicon glyphicon-edit"></span>
										</a>
										<a href="javascript:void();"
											onclick="openPage1('<?php echo $id;?>','web_mission','id');"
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
