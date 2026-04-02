	
	function previewFile(input){
		var file = $("input[type=file]").get(0).files[0];
		if(file){
			var reader = new FileReader();

			reader.onload = function(){
				$("#previewSliderImg").attr("src", reader.result);
			}
			reader.readAsDataURL(file);
		}
	}    




$(document).ready(function(){
	
	$("#sliderUpdateForm").submit(function (event) {  
		 event.preventDefault(); 
		 axios({
				 method: 'post',			
				url: base_url+"WebsiteEditableController/sliderUpdatedata",
				 data: new FormData(this),
			 })
			 .then(function (response) {
				 if (response.data == 'success') {
					 toastr.success('Slider Successfully Updated', {
						 timeOut: 2000
					 });
					 setTimeout(() => {
						 location.reload();
					 }, 2000);
					 $("#sliderUpdateForm")[0].reset();
					 
				 }
			 });		 
	  
	 });
	  

});



	function sliderEditFunc(id)
	{	
		jQuery.ajax({
			type: "POST",
			url: base_url+"WebsiteEditableController/gettingDataSliderTable/"+id, 
			contentType: "application/json; charset=utf-8",
			dataType: "json",
			success: function (data) { 

				const starttime=performance.now();
				
				console.log(data);
				
				const endtime=performance.now();

				console.log(`loop took ${endtime-starttime} millisecond to finish`);

				$("#slider_h_id").val(data.id);
				$("#slidertitle").val(data.title);
				$("#sliderdescription").text(data.details);			
				var photopath=  base_url+''+'uploads/images/website/'+''+data.image;				
				$("#previewServiceImg").attr("src",photopath);

				
			}

		});
	}




function openSliderNav() {	
    document.getElementById("sliderSidebars").style.width = "25%";
    document.getElementById("body_right_side").style.marginLeft = "25%";
}

function closeSliderNav() {
    document.getElementById("sliderSidebars").style.width = "0";
    document.getElementById("body_right_side").style.marginLeft = "0";
}
	
$("#slider-custom").click(function(){ 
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
	$("#testimonialSidebars").hide();
	$("#portfolioSidebars").hide();
	$("#workSidebars").hide();
	$("#serviceSidebars").hide();
	$("#chooseSidebars").hide();
	$("#sliderSidebar").show();
  });
 
 

