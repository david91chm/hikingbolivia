/********************* Modal create ************************/
$("#openModal").click(function(evt){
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
			console.log(resp);
			var id = Number(resp);
			//string.indexOf("") !== -1
			if(!isNaN(id)){
				//$("#alertMain").addClass("");
				$("#alertMain").html('<p class="alert alert-success" role="alert">Gurdado correctamente!<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button></p>');
				setTimeout(function(){
					//$("#alertMain").removeClass("alert alert-success");
					$("#alertMain").html("");
				}, 3500);
				elm[0].reset();
				$.pjax.reload({container: "#gridAjaxPage"});
				myWindow.modal("hide");
				var routeView = "/cmsapp/backend/web/index.php?r=page/view&id="+id;
				window.open(routeView, "win", "");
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

/********************* Modal view ************************/
$(document).on("click", ".link_view", function(evt){
	evt.preventDefault();
	var myWindow = $("#myModalView");
	//myWindow.find(".modal-title").text("Modificar");
	myWindow.find(".modal-body").load($(this).attr("href"));
	myWindow.modal("show");
});

/********************* Edit Page ************************/
$(document).on("click", ".link_edit", function(evt){
	evt.preventDefault();
	window.open($(this).attr("href"), "win", "");
	//alert($(this).attr("href"));
});

/*function abrirVentana(url) {
	window.open(url, "win", "");
}
abrirVentana("'.Yii::app()->createAbsoluteUrl("/page/pag", array("url"=>$model->url)).'");*/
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