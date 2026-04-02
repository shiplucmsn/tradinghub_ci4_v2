
/*--- Start Mission Section---*/

function homeVideoDataEditFunc(id){      
    jQuery.ajax({
        type: "POST",
        url: base_url+"WebsiteEditableController/gettingDataHomeVideoTable/"+id, 
        contentType: "application/json; charset=utf-8",
        dataType: "json",
        success: function (data) { 
            console.log(data);
            
            $('#homevideo_h_id').val(data.id);
            $('#updateHomeVidoeLink').val(data.video_link);


        },
        failure: function (data) {
            alert(data.d);
        }

}); 
}

$("#homeVidoeUpdateForm").submit(function (event) { 
event.preventDefault(); 
axios({
        method: 'post',
        url: base_url+"WebsiteEditableController/HomeVideoUpdateData",
        data: new FormData(this),
    })
    .then(function (response) {
        if (response.data == 'success') {
            toastr.success('Video successfully Updated', {
                timeOut: 2000
            });
            setTimeout(() => {
                location.reload();
            }, 2000);
            $("#homeVidoeUpdateForm")[0].reset();
            
        }
    });		 

});



function openHomeVidoNav() {	
document.getElementById("homeVideoSidebars").style.width = "25%";
document.getElementById("body_right_side").style.marginLeft = "25%";
}

function closeHomeVideoNav() {
document.getElementById("homeVideoSidebars").style.width = "0";
document.getElementById("body_right_side").style.marginLeft = "0";
}

$("#video-custom").click(function(){ 
    $("#footerConfigurationSidebar").hide();
    $("#gallerySidebars").hide();
    
    $("#menuSidebar").hide();
    $("#aboutSidebar").hide();$("#bannerSidebar").hide();
    $("#blogSidebars").hide();
    $("#clientsSidebars").hide();
    $("#footerAddressSidebars").hide();
    $("#footerMapSidebars").hide();
    $("#footerNavSidebars").hide();
    $("#missionSidebars").hide();
    $("#ourExpertSidebars").hide();
    $("#visionSidebars").hide();
    $("#privacySidebars").hide();
    $("#serviceSidebars").hide();
    $("#testimonialSidebars").hide();
	$("#portfolioSidebars").hide();
	$("#workSidebars").hide();
	$("#sliderSidebar").hide();
	$("#chooseSidebars").hide();
    $("#homeVideoSidebars").show();

});

/*--- End Mission Section ---*/
