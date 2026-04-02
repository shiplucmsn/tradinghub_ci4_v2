<div>
<br>
	<div class="row">
		<div class="col-md-12 col-sm-12 col-xs-12">
			<div class="col-md-12" style="padding:0px;">
				<div class="col-md-8">
					<?php 
						$from_date=$this->input->post('from_date');
						$to_date=$this->input->post('to_date');
					?>
					<!-- <a  href="<?php echo base_url('sell/salesreturnprint?from_date='.$from_date.'&&to_date='.$to_date); ?>"
						class="btn btn-primary"> <span class="glyphicon glyphicon-print"></span> Print</a> -->
				</div>
				<div class="col-md-4">
                     <form action="<?php echo base_url('posmanager/clarkwisereport');?>" method="post" accept-charset="utf-8">
                        <!-- <input type="text" name="keywords" class="form-control" style="float:left" placeholder="Search By: Product Name, Details,Code..">
                        <input type="submit" value="Search" class="btn btn-success"> -->
                        <div class="input-group add-on">
                            <input class="form-control" placeholder="Search Clark Name" name="clark_name" value="<?php echo $this->input->post('clark_name'); ?>"  type="text"> 
            
                            <div class="input-group-btn">
                                <button class="btn btn-primary" type="submit"><i class="glyphicon glyphicon-search"></i></button>
                            </div>
                        </div>
                        </form>

					
				</div>
			</div>
		</div>
	</div>
	<br>
	<div class="row">
		<div class="col-md-12">
			<table class="table table-striped">
				<thead>
					<tr>		
						<th>Customr</th>
						<th>Payable total</th>
						<th>Paid amount</th>
						<th>Due Amount</th>
						<th>Actions</th>
					</tr>
				</thead>
				<tbody class="salesInvoice">
						<?php  
						
						 $totalamount = 0;
						foreach($customerwisereport as $value) { 
							$totalamount +=  $value->totaldueamount;   
							?>
						<tr>
							<td> <?php echo ($value->username)? $value->username: 'Guest';?></td>
							<td> <?php echo $value->totalpay;?></td>
							<td> <?php echo $value->totalpaidvalue;?></td>
							<td> <?php echo $value->totaldueamount;?></td>
							<td><a href="<?php echo base_url("posmanager/clarkreportDetails/{$value->clark_id}"); ?>">Details</a></td>
						</tr>
					<?php } ?>

					<tr>						
						<td colspan="3" class="text-center text-danger">Total Due Amount</td>
						<td colspan="2" class="text-danger"> <?php echo $totalamount; ?></td>
					
					</tr>
				</tbody>
				
			</table>

			<p><?php echo $links; ?></p>
		</div>
	</div>
</div>
<script type="text/javascript">
	// ********************************************************
	// *                 date time picker                     *
	// ********************************************************
	$(document).ready(function () {
		$('.date-picker').daterangepicker({
			singleDatePicker: true,
			calender_style: "picker_4",
			format: 'YYYY-MM-DD'
		}, function (start, end, label) {
			console.log(start.toISOString(), end.toISOString(), label);
		});
	});
	// ********************************************************
	// *                    Sales Invoice search              *
	// ********************************************************

	$(document).ready(function () {
		$("#salesRetrunInvoiceSearch").on("keyup", function () {
			var value = $(this).val().toLowerCase();
			$(".salesInvoice tr").filter(function () {
				$(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
			});
		});

	});

</script>
