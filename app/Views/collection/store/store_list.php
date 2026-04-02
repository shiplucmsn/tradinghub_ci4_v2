<script type="text/JavaScript">
function openPage1(pid,tablename,colid)
{
	var b = window.confirm('Are you sure, you want to Delete This ?');
	if(b==true){
		$.ajax({
			   type: "GET",
			   url: '<?php echo base_url()?>administration/deleteData/'+tablename+'/'+colid,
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

<div class="row">
  <div class="col-md-12 col-sm-12 col-xs-12">
      <div class="x_panel">
          <div class="x_title">
              <h2>Total Store (<?php if($admin_list){echo $admin_list->getNumRows();}?>)</h2>
              <h2 style="float:right"><a href="<?php echo base_url('administration/storecreate');?>" class="btn btn-primary">Store Create</a></h2>
              <div class="clearfix"></div>
          </div>
          <div class="x_content">
          <div style="width:100%"><?php echo session()->getFlashdata('successMsg');?></div>
          <div class="container">
            <table class="table table-striped">
              <thead>
                <tr>
                  <th>SI</th>
                  <th>Account No.</th>
                  <th>Store Name</th>
                  <th>Email</th>                  
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                <?php
                if($admin_list){
                    $i=0;
                    foreach($admin_list->getResult() as $admin):
                    $admin_id=$admin->id;
                    $accountno=$admin->accountno;
                    $storename=$admin->storename;
                    $email=$admin->email;
                    $i++;
                  ?>
                <tr>
                  <td><?php echo $i;?></td>
                  <td><?php echo $accountno; ?></td>
                  <td><?php echo $storename; ?></td>
                  <td><?php echo $email; ?></td>
                 
                    <td> 
                      <a href="<?php echo base_url('administration/storecreate/'.$admin_id);?>" class="btn btn-primary btn-sm">
                          <span class="glyphicon glyphicon-edit"></span>  
                      </a> 
                      <a href="javascript:void();" onclick="openPage1('<?php echo $admin_id;?>','store','id');" class="btn btn-danger btn-sm">
                          <span class="glyphicon glyphicon-remove-circle"></span>  
                      </a>
                    </td>
                </tr>
              <?php
                  endforeach; }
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
