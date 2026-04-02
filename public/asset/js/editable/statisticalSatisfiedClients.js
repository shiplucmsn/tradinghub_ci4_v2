
/*--- Start ourExpert Section---*/

function previewFile(input){
    var file = $("input[type=file]").get(0).files[0];
    if(file){
        var reader = new FileReader();

        reader.onload = function(){
            $("#previewStatisClientsImg").attr("src", reader.result);
        }
        reader.readAsDataURL(file);
    }
}
    

function statisticalClientDataEditFunc(id){      
        jQuery.ajax({
            type: "POST",
            url: base_url+"WebsiteEditableController/gettingDataStatisClientsTable/"+id, 
            contentType: "application/json; charset=utf-8",
            dataType: "json",
            success: function (data) { 
                
                $('#statisclients_h_id').val(data.id);
                $('#StatisClientTitle').val(data.satisfied_clients);
                $('#statisClientsCount').val(data.satisfied_clients_count);

                var photopath=  base_url+''+'uploads/images/website/'+''+data.satisfied_clients_img;
                $("#previewStatisClientsImg").attr("src",photopath); 


            },
            failure: function (data) {
                alert(data.d);
            }

    }); 
}

$("#statisClientsUpdateForm").submit(function (event) { 
    event.preventDefault(); 
    axios({
            method: 'post',
            url: base_url+"WebsiteEditableController/statisClientsUpdateData",
            data: new FormData(this),
        })
        .then(function (response) {
            if (response.data == 'success') {
                toastr.success('Statistical Satisfied Clients Successfully Updated', {
                    timeOut: 2000
                });
                setTimeout(() => {
                    location.reload();
                }, 2000);
                $("#statisClientsUpdateForm")[0].reset();
                
            }
        });		 
 
});



function openStaClientNav() {	
    document.getElementById("statisClientsSidebars").style.width = "25%";
    document.getElementById("body_right_side").style.marginLeft = "25%";
}

function closeStatisClientsNav() {
    document.getElementById("statisClientsSidebars").style.width = "0";
    document.getElementById("body_right_side").style.marginLeft = "0";
}
	
$("#staClient-custom").click(function(){ 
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
    $("#statisticalProjectSidebars").hide();
    $("#statisClientsSidebars").show();

  });

/*--- End ourExpert Section ---*/
