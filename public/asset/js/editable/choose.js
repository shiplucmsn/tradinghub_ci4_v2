
	
	function previewFile(input){
		var file = $("input[type=file]").get(0).files[0];
		if(file){
			var reader = new FileReader();

			reader.onload = function(){
				$("#previewChooseImg").attr("src", reader.result);
			}
			reader.readAsDataURL(file);
		}
	}    




$(document).ready(function(){

	$("#chooseUpdateForm").submit(function (event) {  
		 event.preventDefault(); 
		 axios({
				 method: 'post',			
				url: base_url+"WebsiteEditableController/chooseUpdatedata",
				 data: new FormData(this),
			 })
			 .then(function (response) {
				 if (response.data == 'success') {
					 toastr.success('Choose Successfully Updated', {
						 timeOut: 2000
					 });
					 setTimeout(() => {
						 location.reload();
					 }, 2000);
					 $("#chooseUpdateForm")[0].reset();
					 
				 }
			 });		 
	  
	 });
	  

});


	function chooseDataEditFunc(id)
	{	
		jQuery.ajax({
			type: "POST",
			url: base_url+"WebsiteEditableController/gettingDataChooseTable/"+id, 
			contentType: "application/json; charset=utf-8",
			dataType: "json",
			success: function (data) { 
				const starttime=performance.now();
				
				console.log(data);
				
				const endtime=performance.now();

				console.log(`loop took ${endtime-starttime} millisecond to finish`);

				$("#choose_h_id").val(data.id);
				$("#choose_title").val(data.title);				
				$("#sub_title").val(data.subtitle);				
				$("#choose_description").text(data.details);			
				var photopath=  base_url+''+'uploads/images/website/'+''+ data.image;				
				$("#previewImgChoose").attr("src",photopath);		
				

			}

		});
	}




function openNavChoose() {	
    document.getElementById("chooseSidebars").style.width = "25%";
    document.getElementById("body_right_side").style.marginLeft = "25%";
}

function closeNavChoose() {
    document.getElementById("chooseSidebars").style.width = "0";
    document.getElementById("body_right_side").style.marginLeft = "0";
}
	
$("#choose-custom").click(function(){ 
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
	$("#privacySidebars").hide(); 
	$("#testimonialSidebars").hide();
	$("#portfolioSidebars").hide();
	$("#workSidebars").hide();
	$("#sliderSidebar").hide();
	$("#serviceSidebars").hide();
	$("#chooseSidebars").show();
  });
 
 

