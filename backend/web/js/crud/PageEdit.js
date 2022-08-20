/********************* Modal create ************************/
$("#attrModel").click(function(evt){
	evt.preventDefault();
	var myWindow = $("#myModalForm");
	myWindow.find(".modal-title").text($(this).attr("title"));
	myWindow.find(".modal-body").load($(this).data("href"));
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
				//$.pjax.reload({container: "#gridAjaxPage"});
				location.reload();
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
			$.pjax.reload({container: "#gridAjaxPage"});
			myWindow.modal("hide");
		}
	});
});

/********************* Modal delete Section ************************/
$(document).on("click", ".deleteSection", function(evt){
	evt.preventDefault();
	var myWindow = $("#modalDeleteSection");
	//myWindow.find(".modal-title").text("Modificar");
	myWindow.attr("data-href", $(this).data("href"));
	myWindow.find(".modal-body").html("<p class='alert alert-danger'>¿Estás seguro de eliminar esta sección?</p>");
	myWindow.modal("show");
});
$(document).on("click", ".deleteSectionItem", function(evt){
	var myWindow = $("#modalDeleteSection");
	//alert(myWindow.attr("data-href"));
	$.post(myWindow.attr("data-href"), {}, function(resp){
		if(resp==1){
			//$.pjax.reload({container: "#gridAjaxPage"});
			location.reload();
			myWindow.modal("hide");
		}
	});
});

/********************* Modal view ************************/
$(document).on("click", "#addSecction", function(evt){
	evt.preventDefault();
	var myWindow = $("#myModalView");
	myWindow.find(".modal-title").text("Añadir Seccion");
	myWindow.find(".modal-body").load($(this).data("href"));
	myWindow.modal("show");
});

/********************* Edit Page ************************/
$(document).on("click", ".link_edit", function(evt){
	evt.preventDefault();
	window.open($(this).attr("href"), "win", "");
	//alert($(this).attr("href"));
});

/********************* Select Section ************************/
var templateId = 0;
$(document).on("click", ".contentSection", function(evt){
	//templateId = $(this).html();
	templateId = $(this).attr("id");
	$(this).find(".listDataTemplate").prop("checked", true);
	$(this).siblings().find(".listDataTemplate").prop("checked", false);
	$(this).attr("style", "border:1px solid #007bff;");
	$(this).siblings().removeAttr("style");
	$("#saveContentSection").attr("disabled", false);
});
$(document).on("click", "#saveContentSection", function(evt){
	evt.preventDefault();
	/*var agencias = [];
	$('#Div input:checked').each(function(index, item){
		agencias.push(item.nextElementSibling.attributes.for.nodeValue);
	});*/
	var formData = new FormData();
	formData.append('templateId', templateId);
	var url = $(this).data("href");
	//alert(url);
	$.ajax({
		url: url,
		type: "POST",
		contentType: false,
		//data:data,
		data: formData,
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
				//elm[0].reset();
				//$.pjax.reload({container: "#gridAjaxPage"});
				location.reload();
				myWindow.modal("hide");
			}
			else{				
				//myWindow.find(".modal-body").html(resp);
			}
		},
	});
	//alert($(this).attr("href"));
});


/********************* save Section ************************/
$(document).on("click", "#btn_save", function(evt){
	evt.preventDefault();
	var formData = new FormData();
	
	$(".sectionBlock").each(function(index, element){
		var sectionId = $(this).find(".sectionEdit").attr("id");
		var sectId = $(this).data("id");
		var ckData = CKEDITOR.instances[sectionId].getData();
		//alert(ckData);
		formData.append('sections['+sectId+']', ckData);
	});
	var url = $(this).data("href");
	$.ajax({
		url: url,
		type: "POST",
		contentType: false,
		//data:data,
		data: formData,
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
				location.reload();
				//myWindow.modal("hide");
			}
		},
	});
});
/*editAreaLoader.init({
	id: "example_1"	// id of the textarea to transform		
	,start_highlight: true	// if start with highlight
	,allow_resize: "both"
	//,allow_toggle: true
	,word_wrap: true
	,language: "en"
	,syntax: "css",
	replace_tab_by_spaces: 4
});*/

$("#btnCssOpen").click(function(evt){
	evt.preventDefault();
	var modal1 = $("#modalEditCss");
	$.get($(this).attr("href"), function(resp){
		//alert(resp);
		$("#cssFileData").val(resp);
		editAreaLoader.init({
			id: "cssFileData"	// id of the textarea to transform		
			,start_highlight: true	// if start with highlight
			,allow_resize: "both"
			,allow_toggle: false
			,toolbar: "search, go_to_line, |, undo, redo, |, select_font, |, syntax_selection, |, change_smooth_selection, highlight, reset_highlight"
			,word_wrap: true
			,language: "en"
			,syntax: "css",
			replace_tab_by_spaces: 4
		});
	});
	modal1.modal("show");
	//alert("si");
}); //

/********************* save Section ************************/
$(document).on("click", "#saveContentCss", function(evt){
	evt.preventDefault();
	var formData = new FormData();
	var cssContent = editAreaLoader.getValue("cssFileData");
	formData.append('cssContent', cssContent);
	var url = $(this).data("href");
	$.ajax({
		url: url,
		type: "POST",
		contentType: false,
		//data:data,
		data: formData,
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
				location.reload();
				myWindow.modal("hide");
			}
		},
	});
});
$(document).on("keyup", "#page-title", function(evt){
	var urlText = formatUrl($(this).val());
	$("#page-urlpage").val(formatUrl($(this).val()));
});
function formatUrl(str){
	var from = "ÃÀÁÄÂÈÉËÊÌÍÏÎÒÓÖÔÙÚÜÛãàáäâèéëêìíïîòóöôùúüûÑñÇç", 
      to   = "AAAAAEEEEIIIIOOOOUUUUaaaaaeeeeiiiioooouuuunncc",
      mapping = {};
 
  for(var i = 0, j = from.length; i < j; i++ )
      mapping[ from.charAt( i ) ] = to.charAt( i );
	//alert(mapping);
	var ret = [];
      for( var i = 0, j = str.length; i < j; i++ ) {
          var c = str.charAt( i );
          if( mapping.hasOwnProperty( str.charAt( i ) ) )
              ret.push( mapping[ c ] );
          else
              ret.push( c );
      }
	return ret.join( '' ).replace( /[^-A-Za-z0-9]+/g, '-' ).toLowerCase();
}
/*function abrirVentana(url) {
	window.open(url, "win", "");
}
abrirVentana("'.Yii::app()->createAbsoluteUrl("/page/pag", array("url"=>$model->url)).'");*/