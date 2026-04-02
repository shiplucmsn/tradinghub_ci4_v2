
	
	function previewFile(input){
		var file = $("input[type=file]").get(0).files[0];
		if(file){
			var reader = new FileReader();

			reader.onload = function(){
				$("#previewServiceImg").attr("src", reader.result);
			}
			reader.readAsDataURL(file);
		}
	}    



function serviceCatModelFunc(id){
	jQuery.ajax({
		type: "POST",
		url: base_url+"WebsiteEditableController/gettingDataServiceCategoryTable/"+id, 
		contentType: "application/json; charset=utf-8",
		dataType: "json",
		success: function (data) {
			$("#servicecat_h_id").val(data.id);       
			$("#catname").val(data.name); 

		},
		failure: function (data) {
			alert(data.d);
		}

});

}


$("#categoryUpdateForm").submit(function (event) {  
	event.preventDefault(); 
	axios({
			method: 'post',			
		   	url: base_url+"WebsiteEditableController/serviceCatUpdatedata",
			data: new FormData(this),
		})
		.then(function (response) {
			if (response.data == 'success') {
				toastr.success('Category successfully Updated', {
					timeOut: 2000
				});
				setTimeout(() => {
					location.reload();
				}, 2000);
				$("#categoryUpdateForm")[0].reset();
				
			}
		});	 
 
});



$(document).ready(function(){
	
	$("#serviceUpdateForm").submit(function (event) {  
		 event.preventDefault(); 
		 axios({
				 method: 'post',			
				url: base_url+"WebsiteEditableController/serviceUpdatedata",
				 data: new FormData(this),
			 })
			 .then(function (response) {
				 if (response.data == 'success') {
					 toastr.success('Service Successfully Updated', {
						 timeOut: 2000
					 });
					 setTimeout(() => {
						 location.reload();
					 }, 2000);
					 $("#serviceUpdateForm")[0].reset();
					 
				 }
			 });		 
	  
	 });
	  

});



	function serviceDataEditFunc(id)
	{	
		jQuery.ajax({
			type: "POST",
			url: base_url+"WebsiteEditableController/gettingDataServiceTable/"+id, 
			contentType: "application/json; charset=utf-8",
			dataType: "json",
			success: function (data) { 
				const starttime=performance.now();
				
				console.log(data);
				
				const endtime=performance.now();

				console.log(`loop took ${endtime-starttime} millisecond to finish`);

				$("#service_h_id").val(data.id);
				$("#servicetitle").val(data.title);
				$("#icon").val(data.icon);
				$("#servicedescrition").text(data.details);			
				var photopath=  base_url+''+'uploads/images/website/'+''+data.image;				
				$("#previewServiceImg").attr("src",photopath);

				// alert(data.name);
				
				var previousid =data.servicetype;
				html='';
				jQuery.ajax({
					type: "POST",
					url: base_url+"WebsiteEditableController/gettingserviceCategoryData/", 
					contentType: "application/json; charset=utf-8",
					dataType: "json",
					success: function (servicetypedata) { 
						for (var i = 0; i < servicetypedata.length; i++) {

							if(previousid==servicetypedata[i].id){
								html+=`
									<option selected    value="${servicetypedata[i].id}">${servicetypedata[i].name} </option>
								`;
							}else{
								html+=`
									<option  value="${servicetypedata[i].id}">${servicetypedata[i].name} </option>
								`;
							}							
						}
						$("#servicecategory").html(html);	
					}
		
				});
				

			}

		});
	}




function openServiceNav() {	
    document.getElementById("serviceSidebars").style.width = "25%";
    document.getElementById("body_right_side").style.marginLeft = "25%";
}

function closeServiceNav() {
    document.getElementById("serviceSidebars").style.width = "0";
    document.getElementById("body_right_side").style.marginLeft = "0";
}
	
$("#service-custom").click(function(){ 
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
	$("#chooseSidebars").hide();
	$("#serviceSidebars").show();
  });
 
 

