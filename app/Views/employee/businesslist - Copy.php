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
<?php 
    $b_cat_id =$this->input->get('b_cat_id');
    $b_s_cat_id =$this->input->get('b_s_cat_id');
	$postcode =$this->input->get('postcode');

?>
<div class="right_col" role="main">
	<div class="row">
		<div class="col-md-12 col-sm-12 col-xs-12">
			<?php echo form_open('', 'name="formUserSearch" id="form_check"');?>
			<div class="x_panel">
				<div class="x_title">
					<div class='col-md-12'>
						<div class='col-md-6'>
							Total Business (<?php echo count($business_list)?>)
						</div>
						<div class='col-md-6'>
							<a href="<?php echo base_url('Employee/businesscreate/');?>" class="btn btn-success pull-right" style="background-color:#3D9EA0">New Business  </a>

						</div>
					</div>
					<div class='col-md-12'>			 
						<form action="<?php echo base_url('Employee/businesslist');?>" method="get"
							accept-charset="utf-8">
							<div class="form-group col-md-3" style="padding:0">
								<label class="control-label">Business Category</label>
								<select class="form-control" name="b_cat_id" onchange="getbuscatID(this.value);">
								<option value="">Select</option >
									<?php foreach($cld_job_category as $value){?>
									<option value="<?php echo $value->id;?>" <?php if($value->id==$b_cat_id){echo 'selected';}?> ><?php echo $value->category_name;?></option>
									<?php }?>
								</select>
							</div>			
							<div class="form-group col-md-3" style="padding:0">
								<label class="control-label">Business Sub Category </label>
								<select   class="form-control" name="b_s_cat_id" id="showcatData">
									<option value="">Select</option >
									<?php foreach($b_s_categoryData as $value){?>
									<option value="<?php echo $value->id?>" <?php if($value->id==$b_s_cat_id){echo 'selected';}?> ><?php echo $value->sub_category_name;?></option>
									<?php }?>
								</select>
							</div>
						
							<div class="col-md-2" style="padding:0">
								<label class="control-label">Form Date </label>
								<input name="from_date" value="<?php echo $this->input->get('from_date'); ?>" class="form-control date-picker" type="text"
									placeholder="Search From Date" />
							</div>
							<div class="col-md-2" style="padding:0">
								<label class="control-label">To Date </label>
								<input name="to_date" value="<?php echo $this->input->get('to_date'); ?>" 	class="form-control date-picker" type="text" placeholder="Search To Date">
							</div>
						
							<div class="form-group col-md-1" style="padding:0">
								<label class="control-label">Post Code</label>
								<input type="text" class="form-control" value="<?php if($postcode){echo $postcode;}?>" name="postcode">
								
							</div>
							<div class="form-group col-md-1" style="padding:0"> 			 				
								<button type="submit" style="margin-top:23px;"  class="btn btn-success" > <i class="fa fa-search"></i> Search</button>
							</div>
						</form>
					</div>
					<div class="clearfix"></div>
				</div>
				<div class="x_content">
					<div style="width:100%"><?php echo session()->getFlashdata('successMsg');?></div>
					<div class="container">
						<table class="table table-striped" style="width:100%" >
							<thead>
								<tr>
									<th style="width:5%">SI</th>
									<th style="width:15%">Business Name</th>
									<th style="width:10%">Username/Password</th>
							 
									<th style="width:10%">Mobile</th>
									<th style="width:10%">ABN</th>
									<th style="width:10%">CATEGORY</th>
									<th style="width:10%">SUB CATEGORY</th>
									<th style="width:15%">Action</th>
								</tr>
							</thead>
							<tbody>
								<?php
								$userid=session()->get('posEmployeeId');
								$i=0;
								foreach($business_list as $value):	
									// echo "<pre>";
									// print_r($value);							 
									$id=$value->id;
									$bus_id=$value->id;
									$com_id=$value->com_id;
									 
									$cname=$value->cname;
									$username=$value->username;
									$password=$value->pass_hints;
									$cmobile=$value->cmobile;	
									$abn=$value->abn;	
									$b_cat_id=$value->b_cat_id;
								 	$b_s_cat_id=$value->b_s_cat_id;
									if(!empty($b_cat_id)){
										$queryresult=$db->query("SELECT * FROM cld_job_category where id= {$b_cat_id}")->getFirstRow();  
										 $category_name=$queryresult->category_name;	
									}
									if(!empty($b_s_cat_id)) {
										$queryRes=$db->query("SELECT * FROM cld_business_sub_category where id={$b_s_cat_id}")->getFirstRow();
										 if($queryRes){
											$sub_category_name=$queryRes->sub_category_name;
										 }else{
											$sub_category_name="No Image";
										 }
										//  echo "<pre>";
										//  print_r($sub_category_name);
										//  if($sub_category_name){
										// 	$sub_category_name= $sub_category_name;
										//  }else{
										// 	$sub_category_name='No NAME';
										//  }
									}

									$i++;

 
								?>
								<tr>
									<td><?php echo $i;?></td>
									<td><?php echo $cname; ?></td>
									<td><?php echo $username; ?>/<?php echo $password; ?></td>								 
									<td><?php echo $cmobile; ?></td>
									<td><?php echo $abn; ?></td>
									<td><?php echo $category_name;?></td> 
									<td><?php echo $sub_category_name;?></td> 
									<td>
										<a target="_blank" href="<?php echo base_url('Admin/login/'.$username.'-'.$password.'-'.$bus_id.'-'.$userid.'-'.$com_id);?>"
											class="btn btn-warning btn-sm">
											<span class="glyphicon glyphicon-send"></span>
										</a>
									 
										<a target="_blank" href="<?php echo base_url('business/businessdetails/'.$id);?>"
											class="btn btn-primary btn-sm">
											<span class="glyphicon glyphicon-eye-open"></span>
										</a>
										<a href="<?php echo base_url('Employee/businesscreate/'.$id);?>"
											class="btn btn-success btn-sm">
											<span class="glyphicon glyphicon-edit"></span>
										</a>
										 
									</td>
								</tr>
								<?php endforeach; ?>
							</tbody>
						</table>
						<?php echo $links; ?>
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

	 
