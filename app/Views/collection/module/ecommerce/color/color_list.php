<script type="text/JavaScript">
	function openPage1(pid,tablename,colid)
{
	var b = window.confirm('Are you sure, you want to Delete This ?');
	if(b==true){
		$.ajax({
			   type: "GET",
			   url: '<?php echo base_url()?>Ecommerce/deleteData/'+tablename+'/'+colid,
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
				<div class="x_panel">
					<div class="x_title">
						<h2 style="float:left">Total color (<?php echo $color_list->getNumRows();?>)</h2>
						<h2 style="float:right"><a href="<?php echo base_url('Ecommerce/color_registration');?>"
								class="btn btn-primary"> <i class="fa fa-bars" aria-hidden="true"></i> New color</a></h2>
						<div class="clearfix"></div>
			</div>
					<div class="x_content">
						<div style="width:100%"><?php echo session()->getFlashdata('successMsg');?></div>
						<div class="container">
							<table class="table table-striped" width="100%">
								<thead>
									<tr>
										<th>ID</th>
										<th>Color</th>
										<th>Action</th>
									</tr>
								</thead>
								<tbody>
									<?php
									$i=0;
									  foreach($color_list->getResult() as $colorData):
										// echo "<pre>";
										// print_r($colorData);
									$color_id=$colorData->color_id;
									$cat_id=$colorData->cat_id;
									$colorname=$colorData->color;
									$colorCode=$colorData->color_title;
									
									$cateQuery = $this->Index_model->getAllItemTable('category','caegory_title',$cat_id,'','','cid','desc');
									if($cateQuery->getNumRows() > 0){
										foreach($cateQuery->getResult() as $catRow);
										$cat_name=$catRow->cat_name;
									}
									else{
										$cat_name='';
									}
									$i++;
									?>
									<tr>
										<td><?php echo $color_id;?></td>
										<td><?php echo $colorname; ?></td>
										<!-- <td width="33%">
											<div
												style=" width:20px; height:20px; border:1px solid #000; float:left; margin:2px; background:<?php echo $colorCode;?>"
												title="<?php //echo $catWiseSize; ?>"></div>
										</td> -->
										<td>
											<a href="<?php echo base_url('Ecommerce/color_registration/'.$color_id);?>"
												class="btn btn-default btn-sm">
												<span class="fa fa-pencil"></span> Edit </a>
											<a href="javascript:void();" onclick="openPage1('<?php echo $color_id;?>','color','color_id');"
												class="btn btn-default btn-sm">
												<span class="fa fa-trash"></span> Remove </a> </td>
									</tr>
									<?php
                 					  endforeach;
									?>
								</tbody>
							</table>
							<div class="row">
								<div class="controls">
									<div id="paginationData" class="tsc_pagination">
										<ul><?php echo "<li>". $pagination."</li>"; ?></ul>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
</div>
