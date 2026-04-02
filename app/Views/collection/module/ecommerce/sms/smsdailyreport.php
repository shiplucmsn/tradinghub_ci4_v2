<div class="container">
  
  <div class="col-md-6">
    <h2 style="color: #ff8800!important;">Daily sms Report</h2> 
  </div>  
  <div class="col-md-6 smsprint" >
    <br>
    <a  onclick="dailysmsprint();" class="btn btn-primary btn-sm pull-right"> <span class="glyphicon glyphicon-print"></span> Print</a>
  </div>          
  <table class="table table-striped" id="myTable">
    <thead>
      <tr>
        <th style="width:10%;">S/R</th>
        <th style="width:10%;">Mobile</th>
        <th style="width:10%;">Sent Time</th>
        <th style="width:10%;">Sender ID</th>
        <th style="width:10%;">SMS Type</th>
        <th style="width:40%;">SMS Text</th>
        <th style="width:10%;">Status</th>
      </tr>
    </thead>
    <tbody>
    <?php 
        if($deliveryreport){
        $i=0;
        foreach($deliveryreport as $value){           
        $i++;
        $type=$value->sms_type;
        if($type === 'sales'){
            $sms_type="Sales";
        }elseif($type === 'manual'){
            $sms_type="Manual";
        }elseif($type === 'customer'){
            $sms_type="Customer";
        }elseif($type === 'employee'){
            $sms_type="Employee";
        }else{
            $sms_type="Supplier";
        }
    ?>
      <tr>
        <td style="width:10%;"><?php echo $i;?></td>
        <td style="width:10%;"><?php echo $value->recevier; ?></td>
        <td style="width:10%;"><?php echo $value->date; ?></td>
        <td style="width:10%;"><?php echo $value->sender; ?></td>
        <td style="width:10%;"><?php echo $sms_type; ?></td>
        <td style="width:40%;"><?php echo $value->message; ?></td>
        <td style="color:green;width:10%;" ><?php  if($value->status==1){echo "Delivered";} ?></td>
      </tr>
        <?php }} ?>
     
    </tbody>
  </table>
</div>

<script>

	// table pagination   
	$(document).ready( function ()
	{
		$('#myTable').DataTable();
	});
 
function dailysmsprint() {
  window.print();
} 
</script>
<style>
	@media print {
    
		.nav_menu{
			display:none;
		}
    .sidebar{
			display:none;
		}

    .dataTables_length{
			display:none;
		}
    .dataTables_filter{
			display:none;
		}

    .dataTables_info{
			display:none;
		}
    .dataTables_paginate{
			display:none;
		}
     
    .footeroptions{
			display:none;
		}
    .smsprint{
			display:none;
		}
    
	}


</style>
