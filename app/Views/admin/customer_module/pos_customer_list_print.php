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
				  alert("Successfully saved");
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
<script type="text/javascript">
	checked = false;

	function checkedAll() {
		if (checked == false) {
			checked = true
		} else {
			checked = false
		}
		for (var i = 0; i < document.getElementById('form_check').elements.length; i++) {
			document.getElementById('form_check').elements[i].checked = checked;
		}
	}

	function approve() {
		var summeCode = document.getElementsByName("summe_code[]");
		var j = 0;
		var data = new Array();

		for (var i = 0; i < summeCode.length; i++) {
			if (summeCode[i].checked) {
				data[j] = summeCode[i].value;
				j++;

			}

		}
		if (data == "") {
			alert("Please check one or more!");
			return false;
		} else {
			var hrefdata = "<?php echo base_url();?>administration/approved?approve_val=" + data;
			window.location.href = hrefdata;
		}

	}

	function deapprove() {
		var summeCode = document.getElementsByName("summe_code[]");
		var j = 0;
		var data = new Array();

		for (var i = 0; i < summeCode.length; i++) {
			if (summeCode[i].checked) {
				data[j] = summeCode[i].value;
				j++;

			}

		}
		if (data == "") {
			alert("Please check one or more!");
			return false;
		} else {
			var hrefdata = "<?php echo base_url();?>administration/deapproved?deapprove_val=" + data;
			window.location.href = hrefdata;
		}

	}

	function deletedata() {
		var summeCode = document.getElementsByName("summe_code[]");
		var j = 0;
		var data = new Array();

		for (var i = 0; i < summeCode.length; i++) {
			if (summeCode[i].checked) {
				data[j] = summeCode[i].value;
				j++;

			}

		}
		if (data == "") {
			alert("Please check one or more!");
			return false;
		} else {
			var b = window.confirm('Are you sure, you want to delete this ?');
			if (b == true) {
				var hrefdata = "<?php echo base_url();?>administration/delete?brid=" + data;
				window.location.href = hrefdata;
			} else {
				return;
			}
		}

	}

</script>
<div class="right_col" role="main">
	<div class="clearfix"></div>
	<div class="row">
		<div class="col-md-12 col-sm-12 col-xs-12">
			<?php echo form_open('', 'name="formUserSearch" id="form_check"');?>
			<div class="x_panel">
				 
				<div class="x_content">
					<div style="width:100%"><?php echo session()->getFlashdata('successMsg');?></div>
					<div class="container">
						<table class="table">
							<thead>
								<tr>
									<th>SI</th>
									<th>Customer</th>
									<th>Contact</th>
									<th>Email</th>
									<th>Total</th>
									<th>Paid</th>
									<th class="text-danger">Due </th>
									<!-- <th>Actions</th> -->
								</tr>
							</thead>
							<tbody>
								<?php
									$i=1;
									$totadue = 0;
									foreach($customer_list as $value):
									$query =  $db->query("SELECT sum(paytotal) as amounttotal, sum(paidvalue) as paidtotal, sum(due_amount) as duetotal FROM sell where customer_id = {$value->id}");
										$resultdata = $query->getFirstRow();
									// print_r($resultdata);
									$dueValue =  ($resultdata->duetotal>0)?$resultdata->duetotal: 0;
									$totadue  += $dueValue;
								?>
								<tr>
									<td><?php echo $i++;?></td>
									<td align="left"><?php echo $value->customername; ?></td>
									<td align="left"><?php echo $value->customermobile; ?></td>
									<td align="left"><?php echo $value->customeremail; ?></td>
									<td align="left">
										<?php echo ($resultdata->amounttotal>0)?$resultdata->amounttotal: 0; ?></td>
									<td align="left"><?php echo ($resultdata->paidtotal>0)?$resultdata->paidtotal: 0; ?>
									</td>
									<td align="left" class="text-danger"><?php echo $dueValue; ?></td>

								</tr>
								<?php
									endforeach;
									?>

								<tr class="danger">
									<td colspan="6" class="text-center"> <strong>Total Due Amount </strong></td>
									<td class="text-danger"> <strong><?php echo  $totadue; ?></strong></td>
								</tr>
							</tbody>

						</table> 
					</div>
				</div>
			</div>
			<?php echo form_close();?>
		</div>
	</div>
</div>



<script> 
	window.print();
</script>
<style>
	@media print {

		.nav_menu {
			display: none !important;
		}

		.left-side {
			display: none !important;
		}
		#side-menu {
			display: none !important;
		}

		.print {
			display: none !important;
		}

		.addressone {
			width: 25%;
			float: left;
		}

		.imgprint {
			width: 25%;

		}
		.Logimgprint {
			width: 35%;

		}
		
		.invoiceprint {
			width: 100%;
		}

		.footeroptions {
			display: none !important;
		}
	}

</style>
