<style>
    .form-control {
        border: 1px solid #246aa8;
    }
    .searchbutton input[type=submit] {
        cursor: pointer;
        background: #777;
        color: #ffffff;
    }

</style>
<div class="frontend_content">
    <div class="slider-page"></div>
    
    <div class="col-md-12 col-xs-12" style="margin:0;padding:0;">
     
<div class="col-md-12">
<div style="clear:both"></div>
    <div style="padding-top:30px">
    <h1 class="text-center">Post Jobs Here</h1>
    <form method="post" action="" enctype="multipart/form-data">
    <div class="form-group col-md-12">
    <label for="inputAddress">Job Title <span class="text-danger">*</span></label>
    <input type="text" required name="job_title" class="form-control" id="inputAddress" placeholder="Job Title">
    <input type="hidden" name="jobid" value="">
    </div>

    <div class="form-row">
        <div class="form-group col-md-6">
        <label for="inputEmail4">Choose Category <span class="text-danger">*</span></label>
        <select id="inputState" onchange="chooseCagegory(this.value)" class="form-control" name="b_cat_id" required>
            <option value=""> -- Choose Category -- </option>
            <?php foreach($jobscatlist->getResult() as $key=>$value){ ?>
            <option value="<?php echo $value->id; ?>"><?php echo $value->category_name; ?></option>
            <?php } ?>
        </select>
        </div>        
    </div>
    <div class="form-row">        
        <div class="form-group col-md-6">
            <label for="inputEmail4">Choose Sub Category <span class="text-danger">*</span></label>
            <select id="subCategory" name="b_sub_cat_id" class="form-control" required>
                <option value=""> -- Choose Sub Category -- </option>
            </select>
        </div>  
    </div>
    <script>
        function chooseCagegory(id){
         data = ``;
           jQuery.post("<?php echo base_url('Customerlogin/ajaxSubCat/'); ?>"+id, function(res){
              objvalue =  JSON.parse(res);
            objvalue.forEach(obj => {
           
            data += `<option value="${obj.id}">${obj.sub_category_name}</option>`;
            });
             jQuery("#subCategory").html(data);
           });
        }

        
    </script>
    
    <div class="form-group col-md-12">
       <input type="hidden" name="com_id" value="<?php echo session()->get('comId'); ?>"/>
        <input type="hidden" name="bus_id" value="<?php echo session()->get('CustomerAccessId'); ?>"/>
        <label for="inputAddress2">Job Details <span class="text-danger">*</span></label>
        <textarea type="text" required name="job_details" class="form-control" id="inputAddress2" placeholder="Job Details"></textarea>
    </div>
    <div class="form-row">
        <div class="form-group col-md-6">
        <label for="inputCity">Budget <span class="text-danger">*</span></label>
        <input type="number" required name="budget" class="form-control" id="inputCity" placeholder="Budget">
        </div>
        <div class="form-group col-md-6">
            <label for="inputZip">When Required <span class="text-danger">*</span></label>
            <input type="text" name="when_requird" required placeholder="When Required" name="required" class="form-control" id="inputZip">
        </div>        
    </div>

    <div class="form-row">
        <div class="form-group col-md-4">
        <label for="inputCity">Screen Short 1 </label>
        <input type="file" name="screenshort1" class="form-control">
        </div>
        <div class="form-group col-md-4">
        <label for="inputCity">Screen Short 2 </label>
        <input type="file" name="screenshort2" class="form-control">
        </div>
        <div class="form-group col-md-4">
        <label for="inputCity">Screen Short 3 </label>
        <input type="file" name="screenshort3" class="form-control">
        </div>
        <div class="form-group col-md-4">
        <label for="inputCity">Screen Short 4 </label>
        <input type="file" name="screenshort4" class="form-control">
        </div>
        <div class="form-group col-md-4">
        <label for="inputCity">Screen Short 5 </label>
        <input type="file" name="screenshort5" class="form-control">
        </div>
        <div class="form-group col-md-4">
        <label for="inputCity">Screen Short 6 </label>
        <input type="file" name="screenshort6" class="form-control">
        </div>
                
    </div>
    
     <div class="form-group col-md-12">
        <button type="submit" class="btn btn-primary">Post job</button>
    </div>
    </form>
    </div>

    </div>
</div>  

</div>
<div style="clear:both"></div>
