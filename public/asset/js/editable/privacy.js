
/*--- Start Privacy Section---*/

function previewFile(input){
    var file = $("input[type=file]").get(0).files[0];
    if(file){
        var reader = new FileReader();

        reader.onload = function(){
            $("#previewImgPrivacy").attr("src", reader.result);
        }
        reader.readAsDataURL(file);
    }
}
    
function privacyDataEditFunc(id){      
        jQuery.ajax({
            type: "POST",
            url: base_url+"WebsiteEditableController/gettingDataPrivacyTable/"+id, 
            contentType: "application/json; charset=utf-8",
            dataType: "json",
            success: function (data) { 
                
                $('#privacy_h_id').val(data.id);
                $('#updatePrivacyTitle').val(data.title);
                $('#updatePrivacyDescrition').val(data.details);

                var photopath=  base_url+''+'uploads/images/website/'+''+data.image;
                $("#previewImgPrivacy").attr("src",photopath); 


            },
            failure: function (data) {
                alert(data.d);
            }

    }); 
}

$("#privacyUpdateForm").submit(function (event) { 
    event.preventDefault(); 
    axios({
            method: 'post',
            url: base_url+"WebsiteEditableController/privacyUpdateData",
            data: new FormData(this),
        })
        .then(function (response) {
            if (response.data == 'success') {
                toastr.success('Privacy successfully Updated', {
                    timeOut: 2000
                });
                setTimeout(() => {
                    location.reload();
                }, 2000);
                $("#privacyUpdateForm")[0].reset();
                
            }
        });		 
 
});



function openNavPrivacy() {	
    document.getElementById("privacySidebars").style.width = "25%";
    document.getElementById("body_right_side").style.marginLeft = "25%";
}

function closePrivacyNav() {
    document.getElementById("privacySidebars").style.width = "0";
    document.getElementById("body_right_side").style.marginLeft = "0";
}
	
    $("#privacy-custom").click(function(){ 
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
        $("#ourExpertSidebars").hide();
        $("#visionSidebars").hide();        
        $("#serviceSidebars").hide();
        $("#testimonialSidebars").hide();
		$("#portfolioSidebars").hide();
		$("#workSidebars").hide();
		$("#sliderSidebar").hide();
		$("#chooseSidebars").hide();
        $("#privacySidebars").show();


  });

/*--- End Privacy Section ---*/
