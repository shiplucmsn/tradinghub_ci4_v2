 

<div class="right_col" role="main">
    <div class="flex-1">
            <h2>Send Email</h2>
            <?php 
             $json = file_get_contents('./emailtemplate/app/Mail/templates.json');
             $newarray  = json_decode($json);
        
            // $arrFiles = array();
            //  $handle = opendir("./emailtemplate/app/Mail/templates.json");            
            // if ($handle) {
            //     while (($entry = readdir($handle)) !== FALSE) {
            //         $arrFiles[] = $entry;
            //     }
            // }            
            // closedir($handle);
            // $newarray = [];
            // foreach($arrFiles as $key=>$value){
           
            //     $newarray[$key] = pathinfo($value, PATHINFO_FILENAME);
            // }
            ?>
         
            <a class="btn btn-success pull-right" href="<?php echo base_url('/emailtemplate/maileclipse/templates'); ?>">Email Template Setup</a>
        </div>
       <div class="row">
            <div class="col-md-12">
                <div class="col-md-6" style="border-right:1px solid #607d8b47;">
                    <form id="formSubmit">
                        <div class="form-group">
                            <label for="exampleFormControlSelect1">Choose Category</label>
                            <select class="form-control" id="categoryValue">
                                <option value="">Choose Category</option>
                                <option value="1">Category One</option>
                                <option value="2">Category Two</option>
                                <option value="3">Category Three</option>
                                <option value="4">Category Four</option>
                                <option value="5">Category Five</option>
                            </select>
                        </div>

                         <div class="form-group">
                            <label for="exampleFormControlSelect1">Choose Template</label>
                            <select class="form-control" id="templateCategory">
                                <?php foreach($newarray as $key=> $vlaue){ ?>
                                <option><?php echo $vlaue->template_slug; ?></option>
                                <?php } ?>
                            </select>
                        </div>
                        

                        <div class="form-group">
                            <button type="button" onclick="formsubmit()" class="btn btn-primary">Send Email Address</button>
                        </div>
                        
                        </form>
                </div>
                <div class="col-md-6">
                   <p id="emailAddress">md.jewelmia52@gmail.com, md.jewelfarazi@gmail.com, farazi@gmail.com</p> 
                </div>
            </div>
       </div>

</div>

<script>
   function  formsubmit(){
   
        const emailAddress = $("#emailAddress").text();
        const categoryValue = $("#categoryValue").val();
        const templateCategory = $("#templateCategory").val();
        const data = { 'emailAddress': emailAddress ,'categoryValue': categoryValue,'templateCategory': templateCategory};
        fetch("<?php echo base_url('/emailtemplate/bulk-email-send'); ?>", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify(data),
            })
            .then((response) => response.json())
            .then((data) => {
                if(data.message){
                    console.log(data.message)
                }else{
                    console.log(data.message)
                }
                // console.log(data)
            }
            );
   
    
   }
</script>
