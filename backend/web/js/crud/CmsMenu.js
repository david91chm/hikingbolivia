/********************* Modal create ************************/
$(document).on("click", "#openModal", function(evt){
	evt.preventDefault();
	var myWindow = $("#myModalForm");
	myWindow.find(".modal-title").text($(this).attr("title"));
	myWindow.find(".modal-body").load($(this).attr("href"));
	myWindow.modal("show");
});
/********************* Modal update ************************/
$(document).on("click", ".link_update", function(evt){
	evt.preventDefault();
	var myWindow = $("#myModalForm");
	myWindow.find(".modal-title").text("Modificar");
	myWindow.find(".modal-body").load($(this).attr("href"));
	myWindow.modal("show");
});

/********************* Submit form ************************/
$(document).on("click", ".saveForm", function(evt){
	$(".modal-body form").submit();
});
$( document ).on("submit", ".modal-body form", function(e){
	e.preventDefault();
	var elm=$(this);
	var myWindow = $("#myModalForm");
	var action=elm.attr("action");
	$.ajax({
		url:action,
		type:"POST",
		contentType:false,
		//data:data,
		data: new FormData( this ),
		processData:false,
		//datatype: 'json',
		cache:false,
		success : function(resp) {
			var id = Number(resp);
			if(!isNaN(id)){
				//$("#alertMain").addClass("");
				$("#alertMain").html('<p class="alert alert-success" role="alert">Gurdado correctamente!<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button></p>');
				setTimeout(function(){
					//$("#alertMain").removeClass("alert alert-success");
					$("#alertMain").html("");
				}, 3500);
				elm[0].reset();
				$.pjax.reload({container: "#gridAjaxCmsMenu"});
				myWindow.modal("hide");
			}
			else{				
				myWindow.find(".modal-body").html(resp);
			}
		},
	});
});

/********************* Modal delete ************************/
$(document).on("click", ".link_delete", function(evt){
	evt.preventDefault();
	var myWindow = $("#myModalDel");
	//myWindow.find(".modal-title").text("Modificar");
	myWindow.attr("data-href", $(this).attr("href"));
	myWindow.find(".modal-body").html("<p class='alert alert-danger'>¿Estás seguro de eliminar este elemento?</p>");
	myWindow.modal("show");
});
$(document).on("click", ".delItem", function(evt){
	var myWindow = $("#myModalDel");
	//alert(myWindow.attr("data-href"));
	$.post(myWindow.attr("data-href"), {}, function(resp){
		if(resp==1){
			$.pjax.reload({container: "#gridAjaxCmsMenu"});
			myWindow.modal("hide");
		}
	});
});
/********************* Modal language ************************/
$(document).on("click", ".language .btn-outline-primary", function(evt){
	evt.preventDefault();
	var myWindow = $("#myModalForm");
	myWindow.find(".modal-body").load($(this).attr("href"));
});
/********************* Modal view ************************/
$(document).on("click", ".link_view", function(evt){
	evt.preventDefault();
	var myWindow = $("#myModalView");
	//myWindow.find(".modal-title").text("Modificar");
	myWindow.find(".modal-body").load($(this).attr("href"));
	myWindow.modal("show");
});

$(document).on("change", "#cmsmenu-typelink", function(evt){
	var elm = $("#item-"+$(this).val());
	if(elm.length){
		elm.removeClass("d-none");
		elm.addClass("d-block");
		elm.siblings().removeClass("d-block");
		elm.siblings().addClass("d-none");
		$("#cmsmenu-linkurl").attr("readonly", true);
		//getListIems(elm.data("url"), $("#cmsmenu-linkurl").val());
		$.post(elm.data("url"), function(response){
			elm.find("select option").remove();
			elm.find("select").append("<option>...</option>");
			$.each(response, function(index, elmt){
				elm.find("select").append("<option value=\""+elmt.url+"\">"+elmt.title+"</option>");
			})
		}, 'json');
	}
	else{
		$(".itemLink").removeClass("d-block");
		$(".itemLink").addClass("d-none");
		if($(this).val()=="dropdown"){
			$("#cmsmenu-linkurl").val("#").attr("readonly", true);
		}
		else{
			$("#cmsmenu-linkurl").val("").removeAttr("readonly");
		}
	}
	
});

$(document).on("change", ".itemLink  select", function(evt){
	$("#cmsmenu-linkurl").val($(this).val()).attr("readonly", true);
	$("#cmsmenu-title").val($(this).find("option:selected").text());
});