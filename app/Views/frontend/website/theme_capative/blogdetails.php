 
    <!-- inner banner -->
    <div class="d-flex flex-column justify-content-center align-items-center">
      <img src="<?php echo base_url('uploads/images/website/'.$wbackgroundimage);?>" style="height:300px;width:100%"
 		alt="Los Angeles">
    </div>
    <!-- //inner banner -->
    <!-- breadcrumbs -->
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb d-flex justify-content-center">
            <li class="breadcrumb-item">
                <a href="<?php echo base_url('WebsiteTheme');?>" class="m-0">Home</a>
            </li>
            <li class="breadcrumb-item active" aria-current="page">Blog post</li>
        </ol>
    </nav>
    <!-- //breadcrumbs -->
    <?php 
    
    // echo "<pre>";
    // print_r($blogdetails);
    // echo $blogdetails->title;
    ?>
    <!-- blog post-->
    <section class="post-wthree align-w3" id="blog">
        <div class="container">
            <div class="wthree_pvt_title text-center">
                <h4 class="w3pvt-title">blog post </h4>               
            </div>
            <div class="row">
                <!-- right side -->
                <div class="col-lg-4 event-right">
                    <div class="event-right1">
                        <div class="categories mb-4 p-sm-4 p-3 border">
                            <h3 class="courses-title ">Categories</h3>
                            <ul>
                                <?php foreach($bloglist as  $value){?>
                                <li class="mt-3">
                                    <span class="fa fa-check mr-2"></span>
                                    <a href="<?php echo base_url('WebsiteTheme/blogDetails/'.$value->id); ?>"><?php echo $value->title; ?></a>
                                </li>
                                <?php } ?>
                            </ul>
                        </div>
                        
                    </div>
                </div>
                <!-- //right side -->
                <div class="col-lg-8 single-left mt=lg=0 mt-4">
                     
                    <div class="single-left1">
                        <h5 class="card-title">
                            <?php echo $blogdetails->title; ?>
                        </h5>
                        <p>  <?php echo  $blogdetails->details; ?>
                        </p>
                        <div class="mt-4">
                            <span class="badge badge-primary">Posted  <?php echo $blogdetails->date;?></span>
                            
                        </div>
                        <hr>
                        <img src="<?php echo base_url('uploads/images/website/'.$blogdetails->image);?>" style="width:100%;height:500px;" alt=" " class="img-fluid img-thumbnail" />

                        
                    </div>
                 
                    
                     
                </div>
                <!-- //left side -->
            </div>
        </div>
    </section>
    <!-- //blog post -->
   
