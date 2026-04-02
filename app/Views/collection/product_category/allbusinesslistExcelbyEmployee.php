<?php
$db = \Config\Database::connect(); 
    $b_cat_id =$this->input->get('b_cat_id');
    $b_s_cat_id =$this->input->get('b_s_cat_id');
	$postcode =$this->input->get('postcode');
	$emp_id =$this->input->get('emp_id');

?>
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
			<div class="col-md-10 reportbox">
				<div class="col-md-8 col-md-offset-2 businesslistdetails">
					<div class="col-md-12 col-xs-12 reportscount">
						<div class="col-md-8 col-xs-8">
							<p>Daily Count </p>
						</div>
						<div class="col-md-4 col-xs-4"><span>(<?php if(!empty($TotalBusinessToday)){ echo $TotalBusinessToday;}else{ echo 0;}?>)</span> </div>
					</div>
					<div class="col-md-12 col-xs-12 reportscount">
						<div class="col-md-8 col-xs-8">

							<p>Last Day Count</p>
						</div>
						<div class="col-md-4 col-xs-4"> <span>(<?php if(!empty($TotalBusinessLastDay)){ echo $TotalBusinessLastDay;}else{ echo 0;}?>)</span> </div>
					</div>
					<div class="col-md-12 col-xs-12 reportscount">
						<div class="col-md-8 col-xs-8">
							<p>Weekly Count </p>
						</div>
						<div class="col-md-4 col-xs-4"><span>(<?php if(!empty($TotalBusinessWeekly)){ echo $TotalBusinessWeekly;}else{ echo 0;}?>)</span> </div>
					</div>
					<div class="col-md-12 col-xs-12 reportscount">
						<div class="col-md-8 col-xs-8">
							<p>Monthly Count</p>
						</div>
						<div class="col-md-4 col-xs-4"><span>(<?php if(!empty($TotalBusinessMonthly)){ echo $TotalBusinessMonthly;}else{ echo 0;}?>)</span> </div>
					</div>
				</div>
					
			</div>
			
			<div class="x_panel">
				<div class="x_title">
					<h2>Total (<?php echo $allbusinesslist->getNumRows();?>)</h2>

					<div class="clearfix"></div>
				</div>
				<div class="x_content">
					<div style="width:100%"><?php echo session()->getFlashdata('successMsg');?></div>
                    <div class="col-md-12">
                    <form action="<?php echo base_url('admin/allbusinesslistExcelbyEmployee/');?>" method="get"
                        accept-charset="utf-8">
                        <div class="form-group col-md-2" style="padding:0">
                            <label class="control-label">Business Category</label>
                            <select class="form-control" name="b_cat_id" onchange="getbuscatID(this.value);">
                            <option value="">Select</option >
                                <?php foreach($cld_job_category as $value){?>
                                <option value="<?php echo $value->id;?>" <?php if($value->id==$b_cat_id){echo 'selected';}?> ><?php echo $value->category_name;?></option>
                                <?php }?>
                            </select>
                        </div>			
                        <div class="form-group col-md-2" style="padding:0">
                            <label class="control-label">Business Sub Category </label>
                            <select   class="form-control" name="b_s_cat_id" id="showcatData">
                                <option value="">Select</option >
                                <?php foreach($b_s_categoryData as $value){?>
                                <option value="<?php echo $value->id?>" <?php if($value->id==$b_s_cat_id){echo 'selected';}?> ><?php echo $value->sub_category_name;?></option>
                                <?php }?>
                            </select>
                        </div>
						<div class="form-group col-md-2" style="padding:0">
                            <label class="control-label">Employee </label>
                            <select   class="form-control" name="emp_id" >
                                <option value="">Select</option >
                                <?php foreach($clark as $value){?>
                                <option value="<?php echo $value->id?>" <?php if($value->id==$emp_id){echo 'selected';}?> ><?php echo $value->username;?></option>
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

					<div class="container table-responsive">
                    <form method="post" action="<?php echo base_url('admin/create_excelForEmployee'); ?>">
                        <button class="btn btn-info" type="submit">Excel Export</button>
						<table class="table table-striped">
							<thead>
								<tr>		
									<th>Checkbox</th>
									<th>CATEGORY</th>
									<th>SUB CATEGORY</th>
									<th>Social Media</th>
									<th>Website</th>
									<th>Post Code</th>					 
									<th>Employee Name</th>
									<th>Business Name</th>
									<th>User Name</th>
									<th>Email Address</th>
									<th>Mobile</th>
									<th>ABN</th>
								
									<th>Address</th>
								
							
									<th>Date</th>
									<th>Action</th>
								</tr>
							</thead>
							<tbody>
								<?php
								$i=0;
								foreach($allbusinesslist->getResult() as $value):
									$clarkid=$value->log_id;
									$id=$value->id;
									$cname=$value->cname;
									$cmobile=$value->cmobile;	
									$username=$value->username;
									$password=$value->cemail;
									$abn=$value->abn;	
									$b_cat_id=$value->b_cat_id;
									$b_s_cat_id=$value->b_s_cat_id;
									$cwebsite=$value->cwebsite;
									$sociallink=$value->sociallink;
                                    $queryresult=$db->query("SELECT * FROM cld_job_category where id = {$b_cat_id}")->getFirstRow();          $category_name=$queryresult->category_name;                 
                                	$queryrSubCat=$db->query("SELECT * FROM cld_business_sub_category where id = {$b_s_cat_id}")->getFirstRow();  
									$sub_category_name =$queryrSubCat->sub_category_name;

									$queryrClark=$db->query("SELECT * FROM clark where id = {$clarkid}")->getFirstRow();  
                                    $clarkname =$queryrClark->username;
																								
									$i++;

									// return Redirect('http://'.Session::get('storeName').'.ecommrs.com/Admin/login/'.$clientEmail.'/'.$clientPass);
								?>
								<tr>	
									<td>
										<div class="form-check">
											<input type="checkbox" class="form-check-input" value="<?php echo $id; ?>" name="checkvalue[]">
											
										</div>
                                    </td>    
									<td><?php echo $category_name; ?></td> 
									<td><?php echo $sub_category_name; ?></td> 	
									<td><?php echo $sociallink; ?></td>
									<td><?php echo $cwebsite; ?></td>
									<td><?php echo $value->postcode; ?></td> 	
									<td><?php echo $clarkname; ?></td>				 
									<td><?php echo $cname; ?></td>
									<td><?php echo $username; ?></td>
									<td><?php echo $password; ?></td>
									<td><?php echo $cmobile; ?></td>
									<td><?php echo $abn; ?></td>
							
								
									<td><?php echo "Street Name: ".$value->streetname.", Street Number: ".$value->streetnumber.", Post Code: ".$value->postcode; ?></td>
								
								
										<td><?php echo $value->created_at; ?></td>
									<td>
									
										<a href="<?php echo base_url('admin/businessview/'.$id);?>"
											class="btn btn-primary btn-sm">
											<span class="glyphicon glyphicon-eye-open"></span>
										</a>
										<a href="<?php echo base_url('admin/businesscreate/'.$id);?>"
											class="btn btn-success btn-sm">
											<span class="glyphicon glyphicon-edit"></span>
										</a>
										<a href="javascript:void();"
											onclick="openPage1('<?php echo $id;?>','cld_businesses','id');"
											class="btn btn-danger btn-sm">
											<span class="glyphicon glyphicon-remove-circle"></span>
										</a>
									</td>
								</tr>
								<?php endforeach; ?>

							</tbody>
						</table>
                        <div><?php echo $links; ?></div>
                        </form>
					</div>
				</div>
			</div>
			<?php //echo form_close();?>
		</div>
	</div>

	<script type="text/javascript">
	 
		$(document).ready(function () {
 		$('.date-picker').daterangepicker({
 			singleDatePicker: true,
 			calender_style: "picker_4",
 			format: 'YYYY-MM-DD'
 		}, function (start, end, label) {
 			console.log(start.toISOString(), end.toISOString(), label);
 		});
 	});


		$(document).ready(function() {
				$('.table_id').DataTable({
					"pageLength": 25
				});
			} );


	// ********************************************************
	// *            getbuscatID                    *
	// ********************************************************
	function getbuscatID(id) { 
		
		$.ajax({
			type: "POST",
			url: "<?php echo base_url('Employee/getsubCatData'); ?>/"+id,
			contentType: "application/json; charset=utf-8",
			dataType: "json",
			success : function(data){
				// console.log(data)
			var html = ''; 
			html += '<option value="">Select</option>';
			for(var i=0; i<data.length; i++){
			
				html += '<option value="'+ data[i].id+'">'+data[i].sub_category_name+'</option>';
			}
			$('#showcatData').html(html);
			}
		});
	}

 

	</script>

	<style>
	
	.reportbox {
 		border: 1px solid #3d9ea0;
 		padding: 10px;

 	}
	 .reportscount {
 		font-size: 14px;
 		font-weight: 600;
 	}
	</style>

</div>
