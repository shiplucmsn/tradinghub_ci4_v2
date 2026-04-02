
/*--- Start Mission Section---*/

function previewFile(input){
    var file = $("input[type=file]").get(0).files[0];
    if(file){
        var reader = new FileReader();

        reader.onload = function(){
            $("#previewImgClients").attr("src", reader.result);
        }
        reader.readAsDataURL(file);
    }
}
    
function clientsDataEditFunc(id){      
        jQuery.ajax({
            type: "POST",
            url: base_url+"WebsiteEditableController/gettingDataClientsTable/"+id, 
            contentType: "application/json; charset=utf-8",
            dataType: "json",
            success: function (data) { 
                console.log(data);
                
                $('#clients_h_id').val(data.id);
                $('#updateClientsTitle').val(data.title);
                $('#updateLink').val(data.link);

                var photopath=  base_url+''+'uploads/images/website/'+''+data.image;
                $("#previewImgClients").attr("src",photopath); 


            },
            failure: function (data) {
                alert(data.d);
            }

    }); 
}

$("#clientsUpdateForm").submit(function (event) { 

    // alert(123);
    event.preventDefault(); 
    axios({
            method: 'post',
            url: base_url+"WebsiteEditableController/clientsUpdateData",
            data: new FormData(this),
        })
        .then(function (response) {
            if (response.data == 'success') {
                toastr.success('Clients successfully Updated', {
                    timeOut: 2000
                });
                setTimeout(() => {
                    location.reload();
                }, 2000);
                $("#clientsUpdateForm")[0].reset();
                
            }
        });		 
 
});



function openNavClients() {	
    document.getElementById("clientsSidebars").style.width = "25%";
    document.getElementById("body_right_side").style.marginLeft = "25%";
}

function closeClientsNav() {
    document.getElementById("clientsSidebars").style.width = "0";
    document.getElementById("body_right_side").style.marginLeft = "0";
}
	
    $("#clients-custom").click(function(){ 
        $("#footerConfigurationSidebar").hide();
        $("#gallerySidebars").hide();
        $("#homeVideoSidebars").hide();
        $("#menuSidebar").hide();
        $("#aboutSidebar").hide();
        $("#bannerSidebar").hide();
        $("#blogSidebars").hide();
        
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
		$("#workSidebars").hide();
		$("#sliderSidebar").hide();
		$("#chooseSidebars").hide();
         $("#clientsSidebars").show();

  });

/*--- End Mission Section ---*/
