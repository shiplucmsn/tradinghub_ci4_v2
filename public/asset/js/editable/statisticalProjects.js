
/*--- Start ourExpert Section---*/

function previewFile(input){
    var file = $("input[type=file]").get(0).files[0];
    if(file){
        var reader = new FileReader();

        reader.onload = function(){
            $("#previewStaProjectImg").attr("src", reader.result);
        }
        reader.readAsDataURL(file);
    }
}
    

function statisticalProjectDataEditFunc(id){      
        jQuery.ajax({
            type: "POST",
            url: base_url+"WebsiteEditableController/gettingDataStatisProjectTable/"+id, 
            contentType: "application/json; charset=utf-8",
            dataType: "json",
            success: function (data) { 
                
                $('#statisticalproject_h_id').val(data.id);
                $('#StaProjectTitle').val(data.project);
                $('#staProCount').val(data.project_count);

                var photopath=  base_url+''+'uploads/images/website/'+''+data.project_img;
                $("#previewStaProjectImg").attr("src",photopath); 


            },
            failure: function (data) {
                alert(data.d);
            }

    }); 
}

$("#statisticalProjectUpdateForm").submit(function (event) { 
    event.preventDefault(); 
    axios({
            method: 'post',
            url: base_url+"WebsiteEditableController/statisProjectUpdateData",
            data: new FormData(this),
        })
        .then(function (response) {
            if (response.data == 'success') {
                toastr.success('Statistical Project Successfully Updated', {
                    timeOut: 2000
                });
                setTimeout(() => {
                    location.reload();
                }, 2000);
                $("#statisticalProjectUpdateForm")[0].reset();
                
            }
        });		 
 
});



function openStaProjectNav() {	
    document.getElementById("statisticalProjectSidebars").style.width = "25%";
    document.getElementById("body_right_side").style.marginLeft = "25%";
}

function closeStatisticalProjecttNav() {
    document.getElementById("statisticalProjectSidebars").style.width = "0";
    document.getElementById("body_right_side").style.marginLeft = "0";
}
	
$("#staProject-custom").click(function(){ 
    $("#footerConfigurationSidebar").hide();
    $("#gallerySidebars").hide();
    $("#homeVideoSidebars").hide();
    $("#menuSidebar").hide();
    $("#aboutSidebar").hide();
    $("#bannerSidebar").hide();
    $("#blogSidebars").hide();
    $("#clientsSidebars").hide();
    $("#footerAddressSidebars").hide();
    $("#footerMapSidebars").hide();
    $("#footerNavSidebars").hide();
    $("#missionSidebars").hide(); 
    $("#visionSidebars").hide();
    $("#privacySidebars").hide();
    $("#serviceSidebars").hide();
    $("#testimonialSidebars").hide();
	$("#portfolioSidebars").hide();
	$("#workSidebars").hide();
	$("#ourExpertSidebars").hide();
    $("#statisticalGrowthTitleSidebars").hide();
    $("#statisticalProjectSidebars").show();

  });

/*--- End ourExpert Section ---*/
