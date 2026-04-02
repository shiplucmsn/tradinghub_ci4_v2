/*--- Start About Module Sr ---*/
function previewFile(input){
    alert(input);
  
    var file = $("input[type=file]").get(0).files[0];
    if(file){
        var reader = new FileReader();

        reader.onload = function(){
            $("#previewImgAboutbackground").attr("src", reader.result);
        }
        reader.readAsDataURL(file);
    }
}
function previewImageFront(input){
    var file = $("input[type=file]").get(0).files[0];
    if(file){
        var reader = new FileReader();

        reader.onload = function(){
            $("#previewImgAbout1").attr("src", reader.result);
        }
        reader.readAsDataURL(file);
    }
}
function previewImageFront2(input){
    var file = $("input[type=file]").get(0).files[0];
    if(file){
        var reader = new FileReader();

        reader.onload = function(){
            $("#previewImgAbout2").attr("src", reader.result);
        }
        reader.readAsDataURL(file);
    }
}
function previewImageFront3(input){
    var file = $("input[type=file]").get(0).files[0];
    if(file){
        var reader = new FileReader();

        reader.onload = function(){
            $("#previewImgAbout3").attr("src", reader.result);
        }
        reader.readAsDataURL(file);
    }
}
function previewImageFront4(input){
    var file = $("input[type=file]").get(0).files[0];
    if(file){
        var reader = new FileReader();

        reader.onload = function(){
            $("#previewImgAbout4").attr("src", reader.result);
        }
        reader.readAsDataURL(file);
    }
}
    
function aboutDataEditFunc(id){      
        jQuery.ajax({
            type: "POST",
            url: base_url+"WebsiteEditableController/gettingDataAboutTable/"+id, 
            contentType: "application/json; charset=utf-8",
            dataType: "json",
            success: function (data) { 
                
                $('#about_h_id').val(data.id);
                $('#about_title').val(data.title);
                $('#about_descrition').val(data.details);
                $('#about_descrition2').val(data.details_two);
                $('#about_descrition3').val(data.details_three);
                $('#about_descrition4').val(data.details_four);
            
                var backgroundphotopath=  base_url+''+'uploads/images/website/'+''+data.backgroundimage;
                $("#previewImgAboutbackground").attr("src",backgroundphotopath); 

                var photopath=  base_url+''+'uploads/images/website/'+''+data.image;
                $("#previewImgAbout1").attr("src",photopath); 

                var photopath=  base_url+''+'uploads/images/website/'+''+data.image_two;
                $("#previewImgAbout2").attr("src",photopath); 
                
                var photopath=  base_url+''+'uploads/images/website/'+''+data.image_three;
                $("#previewImgAbout3").attr("src",photopath); 

                var photopath=  base_url+''+'uploads/images/website/'+''+data.image_four;
                $("#previewImgAbout4").attr("src",photopath); 



            },
            failure: function (data) {
                alert(data.d);
            }

    }); 
}

$("#aboutUpdateForm").submit(function (event) { 
    event.preventDefault(); 
    axios({
            method: 'post',
            url: base_url+"WebsiteEditableController/aboutUpdatedataHomePage",
            data: new FormData(this),
        })
        .then(function (response) {
            if (response.data == 'success') {
                toastr.success('About successfully Updated', {
                    timeOut: 2000
                });
                setTimeout(() => {
                    location.reload();
                }, 2000);
                $("#aboutUpdateForm")[0].reset();
                
            }
        });		 
 
});
 
 
/*--- End About Module ---*/



function openNavAbout() {
    document.getElementById("aboutSidebar").style.width = "25%";
    document.getElementById("body_right_side").style.marginLeft = "25%";
 
}

function closeNavAbout() {
    document.getElementById("aboutSidebar").style.width = "0";
    document.getElementById("body_right_side").style.marginLeft = "0";
}

$("#about-custom").click(function(){
    $("#footerConfigurationSidebar").hide();
    $("#gallerySidebars").hide();
    $("#homeVideoSidebars").hide();
    $("#menuSidebar").hide(); 
    $("#bannerSidebar").hide();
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
    $("#aboutSidebar").show();
  });
 
 