<div class="container">
<?php 
				$from_date=$this->input->get('from_date');
				$to_date=$this->input->get('to_date');
			?>
  <div class="col-md-2">
    <h2 style="color: #ff8800!important;">All SMS Report</h2> 
  </div>  
  <div class="col-md-9 smsprint">
  <br>
    <table width="100%">
        <tr>
          <?php 
            $admin_type = session()->get('AdminType');
            if($admin_type === 'marketing'){
          ?>
          <form action="<?php echo base_url('Marketing/datewisereport');?>" method="get" accept-charset="utf-8">
          <?php } else{ ?>
          <form action="<?php echo base_url('Ecommerce/datewisereport');?>" method="get" accept-charset="utf-8">
          <?php }?>
            <div class="col-md-5" style="padding:0px">
              <input name="from_date" value="<?php echo $from_date;?>" autocomplete="off"class="form-control date-picker" required type="text" id=""
                placeholder="Search From Date" />
            </div>
            <div class="col-md-5" style="padding:0px">
              <input name="to_date" value="<?php echo $to_date; ?>" autocomplete="off" class="form-control date-picker" required type="text" id="to_date"
                placeholder="Search To Date">
            </div>
            <div class="col-md-2" style="padding:0px">
              <input type="submit" value="Search" class="btn btn-success">
            </div>
          </form>
        </tr>
      </table>
  </div>
  <div class="col-md-1 smsprint" >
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
        <th style="width:10%;">Admin Name</th>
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
        <td style="width:10%;"><?php echo $value->admin_name; ?></td>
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
    .sidebar{
			display:none;
		}
		.nav_menu{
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
