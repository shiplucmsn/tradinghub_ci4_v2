
/*--- Start Vision Section---*/

function previewFile(input){
    var file = $("input[type=file]").get(0).files[0];
    if(file){
        var reader = new FileReader();

        reader.onload = function(){
            $("#previewImgVision").attr("src", reader.result);
        }
        reader.readAsDataURL(file);
    }
}
    
function visionDataEditFunc(id){      
        jQuery.ajax({
            type: "POST",
            url: base_url+"WebsiteEditableController/gettingDataVisionTable/"+id, 
            contentType: "application/json; charset=utf-8",
            dataType: "json",
            success: function (data) { 
                
                $('#vision_h_id').val(data.id);
                $('#updateVisionTitle').val(data.vision_title);
                $('#updateVisionDescrition').val(data.vision);

                var photopath=  base_url+''+'uploads/images/website/'+''+data.visionimage;
                $("#previewImgVision").attr("src",photopath); 


            },
            failure: function (data) {
                alert(data.d);
            }

    }); 
}

$("#visionUpdateForm").submit(function (event) { 
    event.preventDefault(); 
    axios({
            method: 'post',
            url: base_url+"WebsiteEditableController/visionUpdateData",
            data: new FormData(this),
        })
        .then(function (response) {
            if (response.data == 'success') {
                toastr.success('Vision successfully Updated', {
                    timeOut: 2000
                });
                setTimeout(() => {
                    location.reload();
                }, 2000);
                $("#visionUpdateForm")[0].reset();
                
            }
        });		 
 
});



function openNavVision() {	
    document.getElementById("visionSidebars").style.width = "25%";
    document.getElementById("body_right_side").style.marginLeft = "25%";
}

function closeVisionNav() {
    document.getElementById("visionSidebars").style.width = "0";
    document.getElementById("body_right_side").style.marginLeft = "0";
}
	
    $("#vision-custom").click(function(){ 
        $("#footerConfigurationSidebar").hide();
        $("#gallerySidebars").hide();
        $("#homeVideoSidebars").hide();
        $("#menuSidebar").hide();
        $("#aboutSidebar").hide();$("#bannerSidebar").hide();
        $("#blogSidebars").hide();
        $("#clientsSidebars").hide();
        $("#footerAddressSidebars").hide();
        $("#footerMapSidebars").hide();
        $("#footerNavSidebars").hide();
        $("#missionSidebars").hide();
        $("#ourExpertSidebars").hide();       
        $("#privacySidebars").hide();
        $("#serviceSidebars").hide();
        $("#testimonialSidebars").hide();
		$("#portfolioSidebars").hide();
		$("#workSidebars").hide();
		$("#sliderSidebar").hide();
		$("#chooseSidebars").hide();
        $("#visionSidebars").show();

  });

/*--- End Vision Section ---*/
