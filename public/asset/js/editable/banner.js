function previewFile(input){
    var file = $("input[type=file]").get(0).files[0];
    if(file){
        var reader = new FileReader();

        reader.onload = function(){
            $("#previewImg").attr("src", reader.result);
        }
        reader.readAsDataURL(file);
    }
}
    
function bannerDataEdiFunc(id){ 
   
    jQuery.ajax({
        type: "POST",
        url: base_url+"WebsiteEditableController/gettingDataBannerTable/"+id, 
        contentType: "application/json; charset=utf-8",
        dataType: "json",
        success: function (data) {
        

            const myJSON = JSON.stringify(data);

            console.log(myJSON);

            html = data.details;
            html = $(html).html(); 
            $("#banner_h_id").val(data.id);       
            $("#etitle").val(data.title); 
            $("#title_color").val(data.title_color);
            $("#titleFontSize").val(data.titleFontSize);
            $("#descriptionColor").val(data.descriptionColor);
            $("#descriptionFontSize").val(data.descriptionFontSize);


           

            // alert(data.details);
         
            // if(html){
            //     $("#edetails").text(html);
            // }else{
            //     $("#edetails").val(data.details);
            // }      
            

            // $('textarea#edetails').text(data.details);

            // two=$(data.details).text('');
         

            $('textarea#edetails').val(data.details);

            // console.log(data.details);
       
          
            var photopath=  base_url+''+'uploads/images/website/'+''+data.image;
            $("#previewImg").attr("src",photopath); 

            },
            failure: function (data) {
                alert(data.d);
            }

    });
}


$("#bannerUpdateForm").submit(function (event) { 
   
    event.preventDefault(); 
    axios({
            method: 'post',
            url: base_url+"WebsiteEditableController/bannerUpdatedata",
            data: new FormData(this),
        })
        .then(function (response) {
            if (response.data == 'success') {
                toastr.success('Banner successfully Updated', {
                    timeOut: 2000
                });
                setTimeout(() => {
                    location.reload();
                }, 2000);
                $("#bannerUpdateForm")[0].reset();
                
            }
        });      
 
});
 


function openNav() {
    document.getElementById("bannerSidebar").style.width = "25%";
    document.getElementById("body_right_side").style.marginLeft = "25%";
 
}

function closeNav() {
    document.getElementById("bannerSidebar").style.width = "0";
    document.getElementById("body_right_side").style.marginLeft = "0";
}

$("#banner-custom").click(function(){
    $("#footerConfigurationSidebar").hide();
    $("#gallerySidebars").hide();
    $("#homeVideoSidebars").hide();
    $("#menuSidebar").hide();
    $("#aboutSidebar").hide();    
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
    $("#bannerSidebar").show();
  });