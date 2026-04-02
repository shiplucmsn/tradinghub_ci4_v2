<div class="container">
	<div class="row">
		<div class="col-md-12">
		<br>
			<?php
$db = \Config\Database::connect(); echo  session()->getFlashdata('smsMsg') ?> 
		  <style>
		  		#d ul>li>a {
					color: #053361;
				}
		  </style>
			<div id="d">
				<ul class="nav nav-tabs">
					<li class="active"><a href="#section1"  data-toggle="tab" aria-expanded="true">
					 <img src="<?php echo base_url('assets/icons/customer.png');?>" alt="" style="height: 22px;">
					    <strong> Manual</strong></a>
					</li>
                    <li class=""><a href="#section2" data-toggle="tab" aria-expanded="false">
						<img src="<?php echo base_url('assets/icons/users.png');?>" alt="" style="height: 22px;">
					<strong>Customer</strong></a></li>
					<li class=""><a href="#section3" data-toggle="tab" aria-expanded="false">
						<img src="<?php echo base_url('assets/icons/users.png');?>" alt="" style="height: 22px;">
					<strong>Employee</strong></a></li>
					<li class=""><a href="#section4" data-toggle="tab" aria-expanded="false">
						<img src="<?php echo base_url('assets/icons/supplier.png');?>" alt="" style="height: 22px;">
					<strong>Supplier</strong></a>
					</li>	
				</ul>	

				<div class="tab-content">
					<div class="tab-pane active" id="section1">
						<div class="col-md-7  well"> 
							<form action="<?php echo base_url('Ecommerce/sendCustomSmsAPIMenual');?>"	class="form-horizontal form-label-left" enctype="multipart/form-data" method="post"	accept-charset="utf-8"> 
								<div class="form-group">
									<label class="control-label">Sender<span  style="color:red">*</span></label>
									<input type="number" name="sender" required class="form-control" value="8809612451625" readonly>
								</div>
                                <div class="form-group">
									<label class="control-label">Receiver<span  style="color:red">*</span></label>
									<input type="text" name="receiver" required class="form-control" placeholder="01728055183">
								</div>
								<div class="form-group">
									<label class="control-label " for="message">Message<span style="color:red" >*</span>
									</label>
									<textarea name="message" required class="form-control col-md-7 col-xs-12"></textarea>
								</div>							
                                <button type="submit" class="btn btn-success btn-sm ">
									<span class="fa fa-send"  aria-hidden="true"></span> send
								</button>														
							</form>  
						</div>	
						<div class="col-md-5 table-responsive">	
 
							<h4 class="text-center">SMS List</h4>					 
							<table class="table table-striped" id="manualsmspagination">
								<thead>
									<tr>
										<th>S/R</th>
										<th>Receiver</th>
										<th>Message</th>
										<th> Admin Name</th>
										<th>Date</th>
										<th>Time</th>
										<th>Action</th>
									</tr>
									</thead>
									<tbody>
										<?php 
											$admin_type = session()->get('AdminType');
											if($admin_type === 'marketing'){
												$accessname = session()->get('SMSAccessName');
												$smsmanuallist=	$db->query("SELECT * FROM sms where sms_type='manual' && admin_type='$admin_type' && admin_name='$accessname'  ORDER BY `id` DESC ")->getResult();

											}else{ 
												$smsmanuallist=	$db->query("SELECT * FROM sms where sms_type='manual'  ORDER BY `id` DESC ")->getResult();

											}
										 
											$i=0;
											foreach ($smsmanuallist as $value){												 
												$dt = new DateTime($value->date);	
												$date = $dt->format('d/m/Y');
												$time = $dt->format('H:i:s');
												$i++;
										 ?>
										<tr>
											<td><?php echo $i; ?></td>
											<td><?php echo $value->recevier; ?></td>
											<td style="padding: 10px 0px;"><?php echo $value->message; ?></td>
											<td><?php echo $value->admin_name; ?></td>
											<td  ><?php echo $date;?> </td>
											<td ><?php echo $time;?></td>
											<td>
												<a href="javascript:void();"   onclick="remove('<?php echo $value->id;?>','sms','id');" class="btn btn-danger btn-sm">
													<i class="fa fa-trash" aria-hidden="true"></i>
												</a>
											</td>
										</tr>
										<?php } ?>
										 
									 
									</tbody>
							</table>
						</div>					
					</div>				
					<div class="tab-pane" id="section2">
						<div class="col-md-7  well ">  
							<form action="<?php echo base_url('Ecommerce/sendSmscustomer');?>"	class="form-horizontal form-label-left" enctype="multipart/form-data" method="post"	accept-charset="utf-8"> 
								<div class="form-group">
									<label class="control-label "> All Customer 
										<input type="checkbox" id="allcustomer" name="allcustomers" value="customer">
									</label>
								</div>
								<div class="form-group">
									<label class="control-label ">SMS Template
										<input type="checkbox" id="smstemplate_customer" name="smstemplate" value="customer">
									</label>
								</div>
								<div class="form-group" id="individualnumber_customer">
									<label class="control-label">Individual Customer (Optional) </label>
									<input type="text" name="individualnumber"  value="" class="form-control" id="individualnumber"  autocomplete="off" spellcheck="false"  placeholder="Individual Customer">
								
								</div>
								<div class="form-group">
									<label class="control-label">Customer Type </label>

									<select id="customer_type" class="form-control" name="customer_type">
										<option value="0">All Customers</option>										 
									  <?php if($customer_type){foreach($customer_type as $value){?>
										<option value="<?php echo $value->id; ?>"><?php echo $value->typeName; ?></option>
									  <?php }}?>										 
									</select>
								</div>
								
								<div class="form-group" id="custommessage_customer">
									<label class="control-label" for="message">Custom Message (Optional)</label>
									<textarea name="custommessage"  class="form-control col-md-7 col-xs-12"></textarea>
								</div>
								 
                                <button type="submit" class="btn btn-success btn-sm ">
									<span class="fa fa-send" aria-hidden="true"></span> send
								</button>														
							</form> 
							<div class="col-md-12 table-responsive">	
								<h4 class="text-center">Customer SMS List</h4>					 
								<table class="table table-striped" id="employeesmspagination">
									<thead>
										<tr>
											<th  style="width:5%;">S/R</th>
											<th  style="width:10%;">Receiver</th>
											<th  style="width:45%;">Message</th>
											<th  style="width:10%;">Admin Name</th>
											<th  style="width:10%;">Date</th>
											<th  style="width:10%;">Time</th>
											<th  style="width:10%;">Action</th>
										</tr>
										</thead>
										<tbody>
											<?php
											
											$admin_type = session()->get('AdminType');
											if($admin_type === 'marketing'){
												$accessname = session()->get('SMSAccessName');												 
												$customersmslist=	$db->query("SELECT * FROM sms where sms_type='customer' && admin_type='$admin_type' && admin_name='$accessname'  ORDER BY `id` DESC ")->getResult();

											}else{ 
												$customersmslist=	$db->query("SELECT * FROM sms where sms_type='customer'  ORDER BY `id` DESC ")->getResult();

											}
												$i=0;
												foreach ($customersmslist as $value){												 
													$dt = new DateTime($value->date);	
													$date = $dt->format('d/m/Y');
													$time = $dt->format('H:i:s');
													$i++;
													
											?>
											<tr>
												<td  style="width:5%;"><?php echo $i; ?></td>
												<td  style="width:10%;"><?php echo $value->recevier; ?></td>
												<td  style="padding: 10px 0px;width:45%;"><?php echo $value->message; ?></td>
												<td  style="width:10%;"><?php echo $value->admin_name; ?></td>
												<td  style="width:10%;" ><?php echo $date;?> </td>
												<td  style="width:10%;"><?php echo $time;?></td>
												<td  style="width:10%;">
													<a href="javascript:void();"   onclick="remove('<?php echo $value->id;?>','sms','id');" class="btn btn-danger btn-sm">
														<i class="fa fa-trash" aria-hidden="true"></i>
													</a>
												</td>
											</tr>
											<?php } ?>
											
										
										</tbody>
								</table>
							</div>	 
						</div>

						<div class="col-md-5">
						<h3>Customer List</h3>
							<table class="table table-striped"  id="myTable">
								<thead>
									<tr>
										 
										<th>Name</th>
										<th>Mobile</th> 
									</tr>
								</thead>
								<tbody>
									<?php 
										foreach ($allcustomer->getResult() as $value)
										{
											$cid=$value->id;
											$cmobile=$value->customermobile;
									?>
									<tr onclick="addcustomer('<?php echo $cid; ?>','<?php echo $cmobile; ?>')"  style="cursor:pointer">
									 
										<td><?php echo $value->customername; ?></td>
										 
										<td><?php echo $value->customermobile; ?></td>
									</tr>

									<?php }?>
									 
									 
								</tbody>
							</table>
						</div>					 
					</div>
					<div class="tab-pane" id="section3">
						<div class="col-md-7 well">  
							<form action="<?php echo base_url('Ecommerce/sendSmsemployee');?>"	class="form-horizontal form-label-left" enctype="multipart/form-data" method="post"	accept-charset="utf-8"> 
								<div class="form-group">
									<label class="control-label "> All Employee 
										<input type="checkbox" id="allemployee" name="allemployee" value="employee">
									</label>
								</div>

								<div class="form-group" id="individualnumber_employee">
									<label class="control-label">Individual Employee (Optional) </label>
									<input type="text" name="individualnumber"  class="form-control"  autocomplete="off" spellcheck="false"  placeholder="Individual Customer">
								
								</div>

								<div class="form-group">
									<label class="control-label"> SMS Template
										<input type="checkbox" id="smstemplate_employee" name="smstemplate" value="employee">
									</label>
								</div>


								<div class="form-group" id="custommessage_employee">
									<label class="control-label" for="message">Custom Message (Optional)
									</label>
									<textarea name="custommessage"  class="form-control col-md-7 col-xs-12"></textarea>
								</div>
								 
                                <button type="submit" class="btn btn-success btn-sm ">
									<span class="fa fa-send" aria-hidden="true"></span> send
								</button>														
							</form> 
						
						</div>
						<div class="col-md-5 table-responsive">	
							<h4 class="text-center">Employee SMS List</h4>					 
							<table class="table table-striped" id="employeesmspagination">
								<thead>
									<tr>
										<th>S/R</th>
										<th>Receiver</th>
										<th>Message</th>
										<th>Admin Name</th>
										<th>Date</th>
										<th>Time</th>
										<th>Action</th>
									</tr>
									</thead>
									<tbody>
										<?php 

											$admin_type = session()->get('AdminType');
											if($admin_type === 'marketing'){
												$accessname = session()->get('SMSAccessName');												 
												$employeesmslist=	$db->query("SELECT * FROM sms where sms_type='employee' && admin_type='$admin_type' && admin_name='$accessname'  ORDER BY `id` DESC ")->getResult();

											}else{ 
												$employeesmslist=	$db->query("SELECT * FROM sms where sms_type='employee'  ORDER BY `id` DESC ")->getResult();

											} 
										
											$i=0;
											foreach ($employeesmslist as $value){												 
												$dt = new DateTime($value->date);	
												$date = $dt->format('d/m/Y');
												$time = $dt->format('H:i:s');
												$i++;
										 ?>
										<tr>
											<td><?php echo $i; ?></td>
											<td><?php echo $value->recevier; ?></td>
											<td style="padding: 10px 0px;"><?php echo $value->message; ?></td>
											<td><?php echo $value->admin_name; ?></td>
											<td  ><?php echo $date;?> </td>
											<td ><?php echo $time;?></td>
											<td>
												<a href="javascript:void();"   onclick="remove('<?php echo $value->id;?>','sms','id');" class="btn btn-danger btn-sm">
													<i class="fa fa-trash" aria-hidden="true"></i>
												</a>
											</td>
										</tr>
										<?php } ?>
										 
									 
									</tbody>
							</table>
						</div>	
					</div>
					<div class="tab-pane" id="section4">
						<div class="col-md-7 well">  
							<form action="<?php echo base_url('Ecommerce/sendSmssupplier');?>"	class="form-horizontal form-label-left" enctype="multipart/form-data" method="post"	accept-charset="utf-8"> 
								<div class="form-group">
									<label class="control-label "> All Suppliers 
										<input type="checkbox" id="allsupplier" name="allsupplier" value="supplier">
									</label>
								</div>

								<div class="form-group" id="individualnumber_supplier">
									<label class="control-label">Individual Supplier (Optional) </label>
									<input type="text" name="individualnumber" class="form-control"  autocomplete="off" spellcheck="false"  placeholder="Individual Customer">
								
								</div>

								<div class="form-group">
									<label class="control-label"> SMS Template
										<input type="checkbox" id="smstemplate_supplier" name="smstemplate" value="supplier">
									</label>
								</div>
								<div class="form-group" id="custommessage_supplier">
									<label class="control-label" for="message">Custom Message (Optional)
									</label>
									<textarea name="custommessage"  class="form-control col-md-7 col-xs-12"></textarea>
								</div>								 
                                <button type="submit" class="btn btn-success btn-sm ">
									<span class="fa fa-send" aria-hidden="true"></span> send
								</button>														
							</form> 
						</div>
						<div class="col-md-5 table-responsive">	
							<h4 class="text-center">Supplier SMS List</h4>					 
							<table class="table table-striped" id="suppliersmspagination">
								<thead>
									<tr>
										<th>S/R</th>
										<th>Receiver</th>
										<th>Message</th>
										<th>Admin Name</th>
										<th>Date</th>
										<th>Time</th>
										<th>Action</th>
									</tr>
									</thead>
									<tbody>
										<?php 
											$admin_type = session()->get('AdminType');
											if($admin_type === 'marketing'){
												$accessname = session()->get('SMSAccessName');												 
												$suppliersmslist=	$db->query("SELECT * FROM sms where sms_type='supplier' && admin_type='$admin_type' && admin_name='$accessname'  ORDER BY `id` DESC ")->getResult();

											}else{ 
												$suppliersmslist=	$db->query("SELECT * FROM sms where sms_type='supplier'  ORDER BY `id` DESC ")->getResult();

											} 
										 
											$i=0;
											foreach ($suppliersmslist as $value){												 
												$dt = new DateTime($value->date);	
												$date = $dt->format('d/m/Y');
												$time = $dt->format('H:i:s');
												$i++;
										 ?>
										<tr>
											<td><?php echo $i; ?></td>
											<td><?php echo $value->recevier; ?></td>
											<td style="padding: 10px 0px;"><?php echo $value->message; ?></td>
											<td><?php echo $value->admin_name; ?></td>
											<td  ><?php echo $date;?> </td>
											<td ><?php echo $time;?></td>
											<td>
												<a href="javascript:void();"   onclick="remove('<?php echo $value->id;?>','sms','id');" class="btn btn-danger btn-sm">
													<i class="fa fa-trash" aria-hidden="true"></i>
												</a>
											</td>
										</tr>
										<?php } ?>									 
									 
									</tbody>
							</table>
						</div>
					</div>			 
                     
				</div>
			</div>
		</div>
	</div>
</div>

<script>

					 
	//indivual number customer
	$(document).ready(function(){
		$("#allcustomer").click(function(){
			$("#individualnumber_customer").toggle(1000);
		});
	});
	//sms template customer
	$(document).ready(function(){
		$("#smstemplate_customer").click(function(){
			$("#custommessage_customer").toggle(1000);
		});
	});
	//indivual number employee
		$(document).ready(function(){
		$("#allemployee").click(function(){
			$("#individualnumber_employee").toggle(1000);
		});
	});
	//sms template employee
	$(document).ready(function(){
		$("#smstemplate_employee").click(function(){
			$("#custommessage_employee").toggle(1000);
		});
	});

	//indivual number Supplier
	$(document).ready(function(){
		$("#allsupplier").click(function(){
			$("#individualnumber_supplier").toggle(1000);
		});
	});
	//sms template Supplier
	$(document).ready(function(){
		$("#smstemplate_supplier").click(function(){
			$("#custommessage_supplier").toggle(1000);
		});
	}); 

	// table pagination   
	$(document).ready( function ()
	{
		$('#myTable').DataTable();
	});
	$(document).ready( function ()
	 {
		$('#manualsmspagination').DataTable();
	});
	$(document).ready( function ()
	 {
		$('#employeesmspagination').DataTable();
	});
	$(document).ready( function ()
	 {
		$('#suppliersmspagination').DataTable();
	});
	// add customer number
	function addcustomer(cid,cmobile)
	{
		let individualvalue=$('#individualnumber').val();
		
		if(individualvalue){
			//console.log("First------------>",cmobile);
			let res = individualvalue.split(",");
			let countvalue = 1;
			// For loop for checking
			for(var i = 0; i <res.length; i++){											
				if(res[i] === cmobile){
						countvalue = 0;
				}
			}
		
			if(countvalue === 1){
					compain = individualvalue +','+ cmobile;
			}else{
					compain = individualvalue;
			}
			$("#individualnumber").val(compain);
		}else{
			//console.log("Second------------>",cmobile);
				compain =  cmobile;
				$("#individualnumber").attr('value',compain);
		}
	}
	$('#individualnumber').keyup(function(){
		var valdata = $(this).val();
		console.log(valdata);
		$('#individualnumber').attr('value',valdata);
	})	
	// delete 
	function remove(pid,tablename,colid)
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
