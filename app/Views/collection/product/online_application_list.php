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
	<div class="">
		<div class="clearfix"></div>
		<div class="row">
			<div class="col-md-12 col-sm-12 col-xs-12">
				<div class="x_panel"><br/>
					<h1>Application List</h1>
					<div class="x_content">
						<div style="width:100%">
							<?php echo session()->getFlashdata('successMsg');?>
						</div>
						 <div class="col-md-12">
							<div class="col-md-6 pull-right">
							<div class="col-md-4">
								<p style="font-size:18px; font-weight:500;">Employee Status</p>
							</div>
							<?php $searching = $this->input->get('searching'); ?>
							<div class="col-md-8">
									<div class="form-group">                          
										<form method="get">
											<select class="form-control" name="searching" onchange="this.form.submit()">
												<option value="">All</option>
												<option <?php echo ($searching == 'Pending')?'selected': ''; ?>  value="Pending">Pending</option>
												<option <?php echo ($searching == 'Approved')?'selected': ''; ?>  value="Approved">Approved</option>
												<option <?php echo ($searching == 'Canceled')?'selected': ''; ?>  value="Canceled">Canceled</option>
											</select>
										</form>                            
									</div>
							</div>
				    	</div>
				    	</div>


						<div class="container">
							<table class="table table-striped" width="100%">
								<thead>
									<tr>
										<th>Name</th>
										<th>Date of birth</th>
										<th>Mobile/Phone</th> 
										<th>Email</th>
										<th>Address</th>
										<th>Type</th>
										<th>Loan</th>
										<th>Bank Email</th>
										<th>Bank date of birth</th>
										<th>Status</th>
										<th>Action</th>
									</tr>
								</thead>
								<tbody>
									<?php
										foreach($applicationList as $key=>$value):
											if($value->customeremail){
												$statusValue = "default";
												if($value->employee_status == 'Pending'){
													$statusValue = "warning";
												}else if($value->employee_status == 'Canceled'){
													$statusValue = "danger";
												}else if($value->employee_status == 'Approved'){
													$statusValue = "success";
												}
										?>
									<tr class="<?php echo $statusValue; ?>">
										<td>
											<?php echo $value->name_title.' '.$value->fname.' '.$value->lname; ?>
										</td>
										<td>
											<?php echo $value->date_of_birth_year.'-'.$value->date_of_birth_month.'-'.$value->date_of_birth_day; ?>
										</td>
										<td>
											<?php echo $value->customermobile; ?>
										</td>
										<td>
											<?php echo $value->customeremail; ?>
										</td>
										<td>
											<?php echo $value->address; ?>
										</td> 
										<td>
											<?php echo $value->employee_status; ?>
										</td> 
										<td>
											<?php echo $value->loan_term; ?>
										</td> 
										<td>
											<?php echo $value->bank_email; ?>
										</td> 
										<td>
											<?php echo $value->bank_date_of_birth_year.'-'.$value->bank_date_of_birth_month.'-'.$value->bank_date_of_birth_day; ?>
										</td>
										<td>
											<?php echo $value->employee_status; ?>
										</td>
										<td>
											<a href="<?php echo base_url('adminproducts/customerDetails/'.$value->customer_log_id);?>"
												
												class="btn btn-info btn-sm">View Details</span>
											</a>
											<!-- <a href="javascript:void();" style="background: #f93f3f; color: white;"
												onclick="openPage1('<?php //echo $value->id;?>','product','product_id');"
												class="btn btn-default btn-sm">
												<span class="glyphicon glyphicon-remove-circle"></span>
											</a> -->
										</td>
									</tr>
									<?php
										}
									endforeach;
									?>
								</tbody>
							</table>
							<div class="row">
								<div class="controls">
									<div id="paginationData" class="tsc_pagination">
										<ul>
											<?php echo $links  ?>
										</ul>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>

	</div>
	<script type="text/javascript">
// ********************************************************
	// *                     Getcatdata                        *
	// ********************************************************
	function Getcatdata(cid) {
		 
		$.ajax({
			type: "POST",
			url: "<?php echo base_url('sell/GetSubCat'); ?>/"+cid,
			contentType: "application/json; charset=utf-8",
			dataType: "json",
			success : function(data){
				// console.log(data);
			var html = '<option value="">All</option>'; 
			for(var i=0; i<data.length; i++){
				html +='<option value="'+data[i].sub_cat_title+'">'+data[i].sub_cat_name+'</option>';
			}
			$('#subcatshow').html(html);
			}
		});
	}
	 

</script>
