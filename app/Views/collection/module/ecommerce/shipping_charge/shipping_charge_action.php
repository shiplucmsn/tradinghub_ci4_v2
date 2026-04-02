<?php
if($chargeUpdate->getNumRows()>0){
	foreach($chargeUpdate->getResult() as $value);
	$id=$value->id;
    $countryid=$value->country;
    $cityid=$value->city;
	$charge=$value->charge;
	$date=$value->date;
}
else{
	$id = '';
    $countryid=0;
    $city=0;
	$charge='';
	$date='';
	}
?>
 
<div class="right_col" role="main">
	<div class="">
		<div class="row">
			<div class="col-md-12 col-sm-12 col-xs-12">
				<div class="x_panel">
					<div class="x_title"> 
						<div class="clearfix"></div>
					</div>
					<div class="x_content">
						<?php echo form_open_multipart('', 'class="form-horizontal form-label-left"');?>
						<div id="registration_form">
							<div class="panel-group" id="accordion">
								<div class="panel panel-default">
									<div class="panel-heading">
										<a data-toggle="collapse" data-parent="#accordion" href="#collapseOne">
											<h4 class="panel-title">
												Shipping Charge Entry</h4>
										</a>
									</div>

									<div id="collapseOne" class="panel-collapse collapse in">
										<div class="panel-body"> 
											<div class="form-group">
												<label class="control-label col-md-3 col-sm-3 col-xs-12">Country</label>
												<div class="col-md-6 col-sm-6 col-xs-12">
                                                   <select class="form-control" name="country"  id="country_id"  onchange="getcity(this.value);">
                                                        <?php foreach($allcountry as $value): 
                                                            if($countryid){    
                                                        ?> 
                                                        <option <?php if($value->location_id==$countryid  ) echo 'selected="selected"';?> value="<?php echo $value->location_id; ?>" > <?php echo $value->name; ?> </option> 
                                                        <?php }else{?>
                                                        <option <?php if($value->location_id==22  ) echo 'selected="selected"';?> value="<?php echo $value->location_id; ?>" > <?php echo $value->name; ?> </option> 
                                                        <?php } endforeach; ?>                                       
                                                    </select>
												</div>
											</div>
                                            <div class="form-group">
												<label class="control-label col-md-3 col-sm-3 col-xs-12">Town/City</label>
												<div class="col-md-6 col-sm-6 col-xs-12">
                                                    <select class="form-control" name="city"  id="cityshow" >
                                                        <?php foreach($allcity as $value):
                                                            if($cityid){
                                                        ?> 
                                                        <option <?php if($value->location_id==$cityid  ) echo 'selected="selected"';?> value="<?php echo $value->location_id; ?>" > <?php echo $value->name; ?> </option> 
                                                            <?php }else{?>
                                                        <option <?php if($value->location_id==316  ) echo 'selected="selected"';?> value="<?php echo $value->location_id; ?>" > <?php echo $value->name; ?> </option> 
                                                        <?php } endforeach; ?>                                       
                                                    </select>
												</div>
											</div>
											<div class="form-group">
												<label class="control-label col-md-3 col-sm-3 col-xs-12">Total
													Charge</label>
												<div class="col-md-6 col-sm-6 col-xs-12">
													<input type="text" name="charge" id="charge" class="form-control col-md-7 col-xs-12" onchange="totalprice()"
														onkeyup="totalprice()" placeholder='Total Amount'
														value="<?php echo $charge; ?>"  >
												</div>
											</div>
										</div>
									</div>
								</div>

							</div>
						</div>

						<div class="ln_solid"></div>
						<div class="form-group">
							<div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
								<input type="hidden" name="id" value="<?php echo $id; ?>">
								<input type="reset" class="btn btn-primary" value="Reset">
								<input type="submit" name="registration" class="btn btn-success" value="Submit">
							</div>
						</div>
						<?php echo form_close();?>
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

<script>
         
         // ********************************************************
         // *                     getcity                        *
         // ********************************************************
         function getcity(cid) {
             
             $.ajax({
                 type: "POST",
                 url: "<?php echo base_url('Registration/Getcity'); ?>/" + cid,
                 contentType: "application/json; charset=utf-8",
                 dataType: "json",
                 success : function(data){
                 var html = ''; 
                 for(var i=0; i<data.length; i++){
                     html += '<option value="'+ data[i].location_id+'">'+data[i].name+'</option>';
                 }
                 $('#cityshow').html(html);
                 }
             });
         }
     
    </script>
