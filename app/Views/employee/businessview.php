 <div class="right_col" role="main">
 	<div class="row">
	 <br>
 		<div class="col-md-12 col-sm-12 col-xs-12">
 			<table class="table table-bordered">
 				<tbody>
 					<tr>
 						<th style="width:20%">ABN</th>
 						<td style="width:30%"> <?php echo $businessview->abn;?></td>
 						<th style="width:20%">ACN</th>
 						<td style="width:30%"><?php echo $businessview->acn;?></td>

 					</tr>
 					<tr>
 						<th>Name</th>
 						<td><?php echo $businessview->cname;?></td>
 						<th>Building Name</th>
 						<td> <?php echo $businessview->buildingname;?></td>
 					</tr>

 					<tr>
 						<th>Label / Unit</th>
 						<td><?php echo $businessview->labelunit;?></td>
 						<th>Street Number</th>
 						<td><?php echo $businessview->streetnumber;?></td>
 					</tr>
 					<tr>
 						<th>Street Name</th>
 						<td><?php echo $businessview->streetname;?></td>
 						<th>Job Category</th>
 						<td><?php echo $businessview->businesssuberb;?></td>
 					</tr>
					 <tr>
 						<th>Business Suberbs</th>
 						<td><?php echo $businessview->businesssuberb;?></td>
 						<th>State</th>
 						<td><?php echo $businessview->state;?></td>

 					</tr>
					 <tr>
 						<th>Post Code</th>
 						<td><?php echo $businessview->postcode;?></td>
 						<th>Mobile</th>
 						<td><?php echo $businessview->cmobile;?></td>

 					</tr>
					 <tr>
 						<th>E-mail</th>
 						<td><?php echo $businessview->cemail;?></td>
						<th>Background Image</th>
 						<td><?php echo $businessview->cbackgroundimage;?></td>
 						 

 					</tr>
					 <tr>
 						<th>Long Details</th>
 						<td><?php echo $businessview->clongdetails;?></td>
 						<th>Short Details</th>
 						<td><?php echo $businessview->cshortdetails;?></td>

 					</tr>
					 <tr>
 						<th>Map</th>
 						<td><?php echo $businessview->cmap;?></td>
 						<th>Thumbnail</th>
 						<td><?php echo $businessview->cthumbnail;?></td>

 					</tr>
				 

 				</tbody>
 			</table>
 		</div>
 	</div>
 </div>
