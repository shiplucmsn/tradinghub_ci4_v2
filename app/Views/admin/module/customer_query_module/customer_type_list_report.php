 
    <div class="row">
        <div class="col-md-12 col-sm-12 col-xs-12">
            <div class="x_panel">
                <div style="width:100%"><?php echo session()->getFlashdata('successMsg');?></div>
                <div class="x_content">
                    <?php echo form_open_multipart('', 'class="form-horizontal form-label-left"');?>
                    <div id="registration_form">
                        <div class="panel-group" id="accordion">
                            <div class="panel panel-default ">
                                <div class="panel-heading print">
                                    <a data-toggle="collapse" data-parent="#accordion" href="#collapseOne">
                                        <h4 class="panel-title">Customer Type Information
                                            <a class="btn btn-sm btn-info pull-right"
                                                style="cursor:pointer;color:#fff;"
                                                onclick="customerreportprint()"><i class="fa fa-print"></i> Print
                                            </a>

                                        </h4>

                                    </a>
                                </div>
                                <div id="collapseOne" class="panel-collapse collapse in">
                                    <div class="panel-body">
                                        <table class="table table-striped" width="100%">
                                            <thead>
                                                <tr>
                                                    <th>SI</th>
                                                    <th>Type Name</th>

                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php  foreach($customertypedata as $key=>$value){ ?>
                                                <tr>
                                                    <td><?php echo  $key+1; ?></td>
                                                    <td><?php echo $value->typeName; ?></td>

                                                </tr>
                                                <?php } ?>

                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>

                </div>


            </div>
        </div>
    </div>
 
<script>
	function customerreportprint() {

		window.print();

	}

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
        
        .panel-title {
			display: none !important;
		}

		.footeroptions {
			display: none !important;
		}
	}

</style>
