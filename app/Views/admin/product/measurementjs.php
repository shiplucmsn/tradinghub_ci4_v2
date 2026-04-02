<script>
    function measurementlist(){
        $.ajax({
            type  : 'ajax',
            url   : '<?php echo base_url('admin/MeasurementList')?>',
            async : false,
            dataType : 'json',
            success : function(data){
                var html = '';
                var i;
                for(i=0; i<data.length; i++){
                     //alert(data[i].measurement_name);
                    html += '<tr id="'+data[i].id+'">'+
                            '<td>'+data[i].id+'</td>'+
                            '<td>'+data[i].measurement_name+'</td>'+
                            '<td>'+data[i].date+'</td>'+
                            '<td style="text-align:right;">'+
                                '<a class="btn btn-danger btn-sm deleteRecord" onclick="deletemeasurement('+data[i].id+');"><span style="color: white;" class="glyphicon glyphicon-remove-circle"></span> </a>'+
                            '</td>'+
                            '</tr>';
                }
                $('#measurementlistrecord').html(html);
            }
        });
    }
 
    // saveMeasurement
    function saveMeasurement() {
        var measurement_name = $('#measurement_name').val();
        $.ajax({
            type: "POST",
            url: "<?php echo base_url('admin/saveMeasurement'); ?>",
            dataType: "JSON",
            data: {
                measurement_name: measurement_name
            },
            success: function (data) {
                $('#measurement_name').val("");
                measurementlist();
            }
        });
        return false;
    }
    // EditMeasurement
    function EditMeasurement(name,id){
        // html=+'';
        //     html=+`<div class="form-group">
        //             <div class="col-lg-4">
        //                     <label for="name">Measurement Name</label>
        //             </div>
        //             <div class="col-lg-8">
        //                 <input type="text" class="form-control" id="measurement_name" placeholder="Measurement Name" value=" ${name} ">
        //             </div>
        //         </div>
        //         <div class="form-group">
        //             <div class="col-lg-12">
        //             <br>
        //                 <div class="btn btn-success pull-right" data-dismiss="modal" onclick="updateMeasurement()">Submit</div>
        //             </div>
        //         </div>`;
        //     $('#list').html(html);
        //     measurementlist();
        
    }

    // deletemeasurement

    function deletemeasurement(id){
        // alert(id);
		$.ajax({
			type : "POST",
			url  : "<?php echo base_url('admin/measurementDelete');?>/"+id,
			dataType : "JSON",	
			success: function(data){
				measurementlist();
			}
		});
	 
    }

 

</script>
