<?php
if($supplierDetails->getNumRows()>0){
	foreach($supplierDetails->getResult() as $supplier);
			$supplierId=$supplier->user_id;
			$fname=$supplier->fname;
			$lname=$supplier->lname;
			$company=$supplier->company;
			$mobile=$supplier->mobile;
			$email=$supplier->email;
			$gender=$supplier->gender;
			$address=$supplier->address;
			$website=$supplier->website;
			$photo=$supplier->photo;
}
else{
			$supplierId='';
			$fname= set_value('fname');
			$lname= set_value('lname');
			$company= set_value('company');
			$mobile=set_value('mobile');
			$email=set_value('email');
			$gender=set_value('gender');
			$address=set_value('address');
			$website= set_value('website');
			$photo='';
	}
?>


<style>
	.customtable{
	
	}	
	.customtable td{
		padding:5px;
	}
	.customtable{
}
.customtable th{
	background:#666;
	color:#fff;
	text-align:center;
	font-size:13px;
}
.customtable td{
	color:#000;
	text-align:center;
	font-size:12px;
	font-weight:bold;
}
</style>
<div class="right_col" role="main">
<div class="clearfix"></div>
<div class="row">
    <div class="col-md-12 col-sm-12 col-xs-12">
        <div class="x_panel">
            <div class="x_content">
                <div class="col-sm-12">   
                    <h2 style="font-size:18px; font-weight:bold">Details for <?php echo $fname.' '.$lname;?></h2>
                    <div class="col-sm-6">			                        
                        <table class="table-bordered customtable" width="100%">
                        <tr>
                            <td width="29%" height="37"><strong>First Name</strong></td>
                            <td width="3%" align="center"><strong>:</strong></td>
                            <td width="68%"><?php echo $fname;?></td>
                        </tr>
                        <tr>
                            <td width="29%" height="37"><strong>Last Name</strong></td>
                            <td width="3%" align="center"><strong>:</strong></td>
                            <td width="68%"><?php echo $lname;?></td>
                        </tr>
                        <tr>
                            <td width="29%" height="37"><strong>Company Name</strong></td>
                            <td width="3%" align="center"><strong>:</strong></td>
                            <td width="68%"><?php echo $company;?></td>
                        </tr>
                        <tr>
                            <td width="29%" height="37"><strong>Mobile</strong></td>
                            <td width="3%" align="center"><strong>:</strong></td>
                            <td width="68%"><?php echo $mobile;?></td>
                        </tr>
                        <tr>
                            <td width="29%" height="37"><strong>Email</strong></td>
                            <td width="3%" align="center"><strong>:</strong></td>
                            <td width="68%"><?php echo $email;?></td>
                        </tr>
                       
                        
                        </tr>
                    </table>
                    </div>
                    <div class="col-sm-6">			                        
                        <table class="table-bordered customtable" width="100%">                        
                        <tr>
                            <td width="29%" height="37"><strong>Website</strong></td>
                            <td width="3%" align="center"><strong>:</strong></td>
                            <td width="68%"><?php echo $website; ?></td>
                        </tr>
                        <tr>
                            <td width="29%" height="37"><strong>Address</strong></td>
                            <td width="3%" align="center"><strong>:</strong></td>
                            <td width="68%"><?php echo $address;?></td>
                        </tr>
                        
                        <tr>
                            <td width="29%" height="37"><strong>Photo</strong></td>
                            <td width="3%" align="center"><strong>:</strong></td>
                            <td width="68%">
                            <?php
                                if($photo!=""){
                                    echo '<img src="'.base_url('uploads/images/supplier/'.$photo).'" style="width:100px; height:auto" />';
                                }
                            ?>                                               
                            </td>
                        </tr>
                    </table>
                    </div>
                </div> 
                
                
            </div>
        </div>
    </div>
</div>
</div>
               
