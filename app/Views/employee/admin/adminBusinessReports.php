<?php
$db = \Config\Database::connect(); 
    $b_cat_id =$this->input->get('b_cat_id');
    $b_s_cat_id =$this->input->get('b_s_cat_id');
	$postcode =$this->input->get('postcode'); 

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
			
			<div class="x_panel">
				<div class="x_title">
					<h2>Total Category (<?php echo $allbusinesslist->getNumRows();?>)</h2>
					<div class="pull-right"><?php echo  $employeename; ?></div>
					<div class="clearfix"></div>
				</div>
				<div class="x_content">
					<div style="width:100%"><?php echo session()->getFlashdata('successMsg');?></div>
                    <div class="col-md-12">
                    <form action="<?php echo base_url('admin/adminBusinessReports/'.$emp_id);?>" method="get"
                        accept-charset="utf-8">		

                        <div class="form-group col-md-4" style="padding:0">
                            <label class="control-label">Business Category</label>
                            <select class="form-control" name="b_cat_id" onchange="getbuscatID(this.value);">
                            <option value="">Select Business Category</option >
                                <?php foreach($cld_job_category as $value){?>
                                <option value="<?php echo $value->id;?>" <?php if($value->id==$b_cat_id){echo 'selected';}?> ><?php echo $value->category_name;?></option>
                                <?php }?>
                            </select>
                        </div>			
                        <div class="form-group col-md-4" style="padding:0">
                            <label class="control-label">Business Sub Category </label>
                            <select   class="form-control" name="b_s_cat_id" id="showcatData">
                                <option value="">Select Business  Sub Category</option >
                                <?php foreach($b_s_categoryData as $value){?>
                                <option value="<?php echo $value->id?>" <?php if($value->id==$b_s_cat_id){echo 'selected';}?> ><?php echo $value->sub_category_name;?></option>
                                <?php }?>
                            </select>
                        </div>
                        <div class="form-group col-md-2" style="padding:0">
                            <label class="control-label">Post Code</label>
                            <input type="text" class="form-control" value="<?php if($postcode){echo $postcode;}?>" name="postcode">
                            
                        </div>
                        <div class="form-group col-md-2" style="padding:0"> 			 				
                            <button type="submit" style="margin-top:23px;"  class="btn btn-success" > <i class="fa fa-search"></i> Search</button>
                        </div>
                    </form>
                </div>

					<div class="container table-responsive">
                    <form method="post" action="<?php echo base_url('admin/create_excelforBusiness'); ?>" method="post">
						<input type="hidden" value="<?php echo $b_cat_id; ?>" name="b_cat_id">
						<input type="hidden" value="<?php  echo $b_s_cat_id;?>"  name="b_s_cat_id">
						<input type="hidden" value="<?php echo $postcode;  ?>" name="postcode">
						<input type="hidden" value="<?php echo $emp_id;  ?>" name="emp_id">
                        <button class="btn btn-info" type="submit">Excel Export</button>
						<table class="table table-striped">
							<thead>
								<tr>
									<th>SI</th>
									<th>Business Name</th>
									<th>User Name</th>
									<th>Email Address</th>
									<th>Mobile</th>
									<th>ABN</th>
									<th>Social Media</th>
									<th>Address</th>
									<th>CATEGORY</th>
									<th>SUB CATEGORY</th>
									<th>Website</th>
									<th>Action</th>
								</tr>
							</thead>
							<tbody>
								<?php
								$i=0;
								foreach($allbusinesslist->getResult() as $value):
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
																								
									$i++;

									// return Redirect('http://'.Session::get('storeName').'.ecommrs.com/Admin/login/'.$clientEmail.'/'.$clientPass);
								?>
								<tr>
									<td>
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" value="<?php echo $id; ?>" name="checkvalue[]">
                                        
                                    </div>
                                    </td>
									<td><?php echo 	$cname.' '. $value->log_id;;  ?></td>
									<td><?php echo $username; ?></td>
									<td><?php echo $password; ?></td>
									<td><?php echo $cmobile; ?></td>
									<td><?php echo $abn; ?></td>
									<td><?php echo $sociallink; ?></td>
									<td><?php echo "Street Name: ".$value->streetname.", Street Number: ".$value->streetnumber.", Post Code: ".$value->postcode; ?></td>
									<td><?php echo $category_name; ?></td> 
									<td><?php echo $sub_category_name; ?></td> 
									<td><?php echo $cwebsite; ?></td>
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
			for(var i=0; i<data.length; i++){
				html += '<option value="'+ data[i].id+'">'+data[i].sub_category_name+'</option>';
			}
			$('#showcatData').html(html);
			}
		});
	}

 

	</script>

</div>
