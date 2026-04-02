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
<br/>
	<div class="row">
		<div class="col-md-12 col-sm-12 col-xs-12">
		<div class="col-md-10">
			<?php echo session()->getFlashdata('successMsg');?>
		</div>
			<div class="x_panel">
				<div class="x_title">
					<h2 class="col-sm-12 col-md-4 col-lg-4">
					<form action="<?php echo base_url('Posmanager/'); ?>dueInvoice" method="get" accept-charset="utf-8">
						<input type="text" name="invoice_id" class="form-control" style="width:70%; float:left"
							placeholder="Invoice Number" value="<?php echo $this->input->get('invoice_id'); ?>" />
						<input type="submit" value="Search" class="btn btn-info" />
						<?php echo form_close();?>
					</h2>
					
				
					<div class="clearfix"></div>

				</div>
				<div class="x_content">
				<!------------------------ invoice dashboard ------------------>
				<div class="container">
					<table class="table table-striped" width="100%">
						<thead>
							<tr>
								<th>SL</th>
								<th>In.No</th>
								<th>Client</th>
								<th>Amount</th>									 
								<th>Invoice Date</th>
								<th>Actions</th>	
							</tr>
						</thead>
						<tbody>
						<?php 
						$i = 1;
							
							foreach($customerwisereport as $value) { ?>
							<tr>						
								<td><?php echo $i++; ?></td>
								<td><?php echo $value->invoice_id; ?></td>
								<td> <?php echo ($value->customername)?$value->customername: 'Guest'; ?></td>
								<td><?php echo $value->due_amount; ?></td>	
								<td> <?php echo $value->date; ?></td>
								<td>					
									<a class="btn-info btn-xs" href="<?php echo base_url('Posmanager/invoicedetails/'.$value->invoice_id); ?>/<?php echo $value->customer_id; ?>"> Invoice</a>
                                </td>
							</tr>
							<?php } ?>
							
						</tbody>
					</table>
					<p><?php echo $links; ?></p>					
				</div>
			</div>
		</div>
	</div>
	</div>

<style>
.panel-default>.panel-heading {
	background: radial-gradient( circle 328px at 2.9% 15%, rgb(191, 224, 251) 0%, rgb(232, 233, 251) 25.8%, rgb(252, 239, 250) 50.8%, rgb(234, 251, 251) 77.6%, rgb(240, 251, 244) 100.7% );
}
.notification .badge {
	border-radius: 45%;
	background: #d80a0a;
	color: white;
	font-weight:700;
	}
</style>
