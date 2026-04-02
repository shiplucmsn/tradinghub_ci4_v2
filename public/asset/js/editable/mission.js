
/*--- Start Mission Section---*/

    function previewFile(input){
        var file = $("input[type=file]").get(0).files[0];
        if(file){
            var reader = new FileReader();

            reader.onload = function(){
                $("#previewmissionImg").attr("src", reader.result);
            }
            reader.readAsDataURL(file);
        }
    }
    
    function missionDataEditFunc(id){      
        jQuery.ajax({
            type: "POST",
            url: base_url+"WebsiteEditableController/gettingDataMissionTable/"+id, 
            contentType: "application/json; charset=utf-8",
            dataType: "json",
            success: function (data) { 
                console.log(data);
                
                $('#mission_h_id').val(data.id);
                $('#updateMissionTitle').val(data.mission_title);
                $('#updateMissionDescrition').val(data.mission);

                var photopath=  base_url+''+'uploads/images/website/'+''+data.missionimage;
                $("#previewmissionImg").attr("src",photopath); 


            },
            failure: function (data) {
                alert(data.d);
            }

    }); 
}

$("#missionUpdateForm").submit(function (event) { 
    event.preventDefault(); 
    axios({
            method: 'post',
            url: base_url+"WebsiteEditableController/missionUpdateData",
            data: new FormData(this),
        })
        .then(function (response) {
            if (response.data == 'success') {
                toastr.success('Mission successfully Updated', {
                    timeOut: 2000
                });
                setTimeout(() => {
                    location.reload();
                }, 2000);
                $("#missionUpdateForm")[0].reset();
                
            }
        });		 
 
});



function openNavMission() {	
    document.getElementById("missionSidebars").style.width = "25%";
    document.getElementById("body_right_side").style.marginLeft = "25%";
}

function closeMissionNav() {
    document.getElementById("missionSidebars").style.width = "0";
    document.getElementById("body_right_side").style.marginLeft = "0";
}
	
    $("#mission-custom").click(function(){ 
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
        $("#ourExpertSidebars").hide();
        $("#visionSidebars").hide();
        $("#privacySidebars").hide();
        $("#serviceSidebars").hide();
        $("#testimonialSidebars").hide();
		$("#portfolioSidebars").hide();
		$("#workSidebars").hide();
		$("#sliderSidebar").hide();
		$("#chooseSidebars").hide();
     $("#missionSidebars").show();

  });

/*--- End Mission Section ---*/
