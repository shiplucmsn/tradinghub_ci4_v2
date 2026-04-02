
	
	function previewFile(input){
		var file = $("input[type=file]").get(0).files[0];
		if(file){
			var reader = new FileReader();

			reader.onload = function(){
				$("#previewWorkImg").attr("src", reader.result);
			}
			reader.readAsDataURL(file);
		}
	} 



$(document).ready(function(){
	
	$("#workUpdateForm").submit(function (event) {  
		 event.preventDefault(); 
		 axios({
				 method: 'post',			
				url: base_url+"WebsiteEditableController/workUpdatedata",
				 data: new FormData(this),
			 })
			 .then(function (response) {
				 if (response.data == 'success') {
					 toastr.success('Work Process Successfully Updated', {
						 timeOut: 2000
					 });
					 setTimeout(() => {
						 location.reload();
					 }, 2000);
					 $("#workUpdateForm")[0].reset();
					 
				 }
			 });		 
	  
	 });
	  

});

	function workDataEditFunc(id)
	{	
		jQuery.ajax({
			type: "POST",
			url: base_url+"WebsiteEditableController/gettingDataWorkTable/"+id, 
			contentType: "application/json; charset=utf-8",
			dataType: "json",
			success: function (data) { 

				console.log(data);

				$("#work_h_id").val(data.id);
				$("#worktitle").val(data.title);
				$("#workdescrition").text(data.details);			
				var photopath=  base_url+''+'uploads/images/website/'+''+data.image;				
				$("#previewWorkImg").attr("src",photopath);

				// alert(data.name);		
				
				

			}

		});
	}



function openWorkNav() {	
    document.getElementById("workSidebars").style.width = "25%";
    document.getElementById("body_right_side").style.marginLeft = "25%";
}

function closeWorkNav() {
    document.getElementById("workSidebars").style.width = "0";
    document.getElementById("body_right_side").style.marginLeft = "0";
}
	
$("#work-custom").click(function(){ 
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
	$("#serviceSidebars").hide();
	$("#portfolioSidebars").hide();
	$("#sliderSidebar").hide();
	$("#chooseSidebars").hide();
	$("#workSidebars").show();
  });
 
 

