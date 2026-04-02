  
<div class="right_col" role="main">
	<div class="">
		<div class="clearfix"></div>
		<div class="row">

			<div class="col-md-12 col-sm-12 col-xs-12">
				<?php echo form_open('', 'name="formUserSearch" id="form_check"');?>
				<div class="x_panel">


					<div class="x_title">
						<h2>Total Contact (<?php echo $web_message->getNumRows();?>)</h2>
						<h2 style="float:right">
							<a href="<?php echo base_url('WebsiteTheme/admincontactcreate');?>"
								class="btn btn-success">New Contact</a>

						</h2>
						<div class="clearfix"></div>

					</div>
					<div class="x_content">
						<div style="width:100%"><?php echo session()->getFlashdata('successMsg');?></div>
						<div class="container">
							<table class="table table-striped" width="100%">
								<thead>
									<tr>
										<th>SI</th>
										<th>Name</th>
										<th>Mobile</th>
										<th>Email</th>
										<th>Message</th>
										 
									</tr>
								</thead>
								<tbody>
									<?php
									$i=0;
                                    foreach($web_message->getResult() as $value):
									$id=$value->id;
									$name=$value->name;
									$mobile=$value->mobile;
									$email=$value->email;
									$message=$value->message;
									$i++;
									?>
									<tr>
										<td><?php echo $i;?></td>
										<td><?php echo $name; ?></td>
										<td> <?php echo $mobile; ?>
										</td>
										<td><?php echo $email; ?></td>
										<td><?php echo $message; ?></td>
										 
									</tr>
									<?php
                                    endforeach;
									?>

								</tbody>
							</table>
						</div>
					</div>
				</div>
				<?php echo form_close();?>
			</div>
		</div>


	</div>
