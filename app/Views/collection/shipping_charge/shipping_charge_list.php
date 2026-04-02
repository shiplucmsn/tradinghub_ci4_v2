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

<div class="right_col" role="main">
	<div class="">
		<div class="row">
			<div class="col-md-12 col-sm-12 col-xs-12">
				<div class="x_panel">
					<div class="x_title">
						<h2>Total Record (<?php echo $charge_list->getNumRows();?>)</h2>
						<h2 style="float:right"><a href="<?php echo base_url('administration/shipping_charge_registration');?>"
								class="btn btn-primary">New Entry</a></h2>
						<div class="clearfix"></div>

					</div>
					<div class="x_content">
						<div style="width:100%"><?php echo session()->getFlashdata('successMsg');?></div>
						<div class="container">
							<table class="table table-striped" width="100%">
								<thead>
									<tr>
										<th>SI</th>
										<th>Country</th>
                    <th>City</th>
										<th>Shipping Charge</th>
										<th>Date</th>
										<th>Action</th>
									</tr>
								</thead>
								<tbody>
									<?php
									$i=0;
                  foreach($charge_list->getResult() as $value):
									$id=$value->id;
                  $countryid=$value->country;
                  $countrydata =    $db->get_where('countryall', array('location_id'=> $countryid))->getRow();
                  $cityid=$value->city;
                  $citydata =    $db->get_where('countryall', array('parent_id'=> $cityid))->getRow();
               

									$charge=$value->charge;									
									$date=$value->date;
									
									
									$i++;
									?>
									<tr>
										<td><?php echo $i;?></td>
										<td><?php echo $countrydata->name; ?></td>
                    <td><?php echo $citydata->name; ?></td>
										<td><?php echo $charge; ?></td>
										<td><?php echo $date; ?></td>
										<td>
											<a href="<?php echo base_url('administration/shipping_charge_registration/'.$id);?>"
												class="btn btn-default btn-sm">
												<span class="glyphicon glyphicon-edit"></span> Edit
											</a>
											<a href="javascript:void();" onclick="openPage1('<?php echo $id;?>','shipping_charge','id');" 	class="btn btn-default btn-sm">
												<span class="glyphicon glyphicon-remove-circle"></span> Remove
											</a>
										</td>
									</tr>
									<?php
                     endforeach;
									?>

								</tbody>
							</table>
						</div>
					</div>
				</div>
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

		</script>

	</div>
