 <div class="right_col" role="main">
 	<div class="row">
	 <br>
 		<div class="col-md-12 col-sm-12 col-xs-12">
 			<table class="table table-bordered">
 				<tbody>
 					<tr>
 						<th style="width:20%">ABN</th>
 						<td style="width:30%"> <?php echo $companyview->abn;?></td>
 						<th style="width:20%">ACN</th>
 						<td style="width:30%"><?php echo $companyview->acn;?></td>

 					</tr>
 					<tr>
 						<th>Name</th>
 						<td><?php echo $companyview->cname;?></td>
 						<th>Building Name</th>
 						<td> <?php echo $companyview->buildingname;?></td>
 					</tr>

 					<tr>
 						<th>Label / Unit</th>
 						<td><?php echo $companyview->labelunit;?></td>
 						<th>Street Number</th>
 						<td><?php echo $companyview->streetnumber;?></td>
 					</tr>
 					<tr>
 						<th>Street Name</th>
 						<td><?php echo $companyview->streetname;?></td>
 						<th>Job Category</th>
 						<td><?php echo $companyview->businesssuberb;?></td>
 					</tr>
					 <tr>
 						<th>Business Suberbs</th>
 						<td><?php echo $companyview->businesssuberb;?></td>
 						<th>State</th>
 						<td><?php echo $companyview->state;?></td>

 					</tr>
					 <tr>
 						<th>Post Code</th>
 						<td><?php echo $companyview->postcode;?></td>
 						<th>Mobile</th>
 						<td><?php echo $companyview->cmobile;?></td>

 					</tr>
					 <tr>
 						<th>E-mail</th>
 						<td><?php echo $companyview->cemail;?></td>
						<th>Background Image</th>
 						<td><?php echo $companyview->cbackgroundimage;?></td>
 						 

 					</tr>
					 <tr>
 						<th>Long Details</th>
 						<td><?php echo $companyview->clongdetails;?></td>
 						<th>Short Details</th>
 						<td><?php echo $companyview->cshortdetails;?></td>

 					</tr>
					 <tr>
 						<th>Thumbnail</th>
 						<td><?php echo $companyview->cthumbnail;?></td>
						 <th ></th>
 						<td></td>

 					</tr> 
				 

 				</tbody>
 			</table>
			 <div class="col-md-12"> 
				<?php if(!empty($companyview->cmap)){ ?>
				<?php echo $companyview->cmap;?>
				<?php }else{?>
				<iframe
					src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3310.70947879778!2d150.9977169147803!3d-33.92287602929795!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x6b12be7dfcbeb2f1%3A0xa9d7d9c48f5388dd!2sCMSN%20Network!5e0!3m2!1sen!2sbd!4v1606018085578!5m2!1sen!2sbd"
					style=" " frameborder="0" style="border:0;" allowfullscreen=""
					aria-hidden="false" tabindex="0"></iframe>

				<?php }?>
				<style>
				iframe{
					height: 200px !important;
					width: 100% !important;
				}
				</style>
			 </div>
 		</div>
 	</div>
 </div>
