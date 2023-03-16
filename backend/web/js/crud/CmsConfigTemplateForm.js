/********************* Modal create ************************/
$(document).on("change", "#cmsconfigtemplate-typecontent1", function(evt){
	let typeCnt = $(this);
	//$("#selectedItems li").remove();
	$("#contentData").html("");
	if(typeCnt.val()!="html" && typeCnt.val()!="sql"){
		$("#advSql").addClass("d-none");
		$("#contentData").removeClass("d-none");
		//initTextArea();
		//$("#contentBlock").removeClass("d-none");
		//$("#contentHtml").addClass("d-none");
		$.post(typeCnt.attr("data-url"), {type: $(this).val()}, function(items){
			console.log(items);
			$("#cmsconfigtemplate_contenthtml").val(JSON.stringify(items));
			if(typeCnt.val()=="gallery"){
				$.each(items, function(index, item){					
					//$("#deleteItems").append('<li class="list-group-item"><img src="'+typeCnt.attr('data-path')+'/m/'+item.fileName+'" width="80"> <span class="badge bg-success rounded-pill float-right">Seleccionar</span></li>');
					$("#contentData").append('<img src="'+typeCnt.attr('data-path')+'/m/'+item.fileName+'" width="130" class="img-thumbnail m-3">');
				});
			}
			if(typeCnt.val()=="category"){
				//$("#deleteItems li").remove();
				let listUl = document.createElement('ul');
				$(listUl).addClass("list-group");
				$.each(items, function(index, item){					
					$(listUl).append('<li class="list-group-item">'+item.title+' <span class="badge bg-success rounded-pill float-right">Seleccionar</span></li>');
				});
				$("#contentData").append(listUl);
			}
			if(typeCnt.val()=="package"){
				//$("#deleteItems li").remove();
				let listUl = document.createElement('ul');
				$(listUl).addClass("list-group");
				$.each(items, function(index, item){					
					$(listUl).append('<li class="list-group-item">'+item.title+' <span class="badge bg-success rounded-pill float-right">Seleccionar</span></li>');
				});
				$("#contentData").append(listUl);
			}
			if(typeCnt.val()=="page"){
				//$("#deleteItems li").remove();
				let listUl = document.createElement('ul');
				$(listUl).addClass("list-group");
				$.each(items, function(index, item){					
					$(listUl).append('<li class="list-group-item">'+item.title+' <span class="badge bg-success rounded-pill float-right">Seleccionar</span></li>');
				});
				$("#contentData").append(listUl);
			}
			if(typeCnt.val()=="block"){
				//$("#deleteItems li").remove();
				let listUl = document.createElement('ul');
				$(listUl).addClass("list-group");
				$.each(items, function(index, item){					
					$(listUl).append('<li class="list-group-item">'+item.title+' <span class="badge bg-success rounded-pill float-right">Seleccionar</span></li>');
				});
				$("#contentData").append(listUl);
			}
		});
		if(ckeditor1){			
			ckeditor1.destroy();
		}
	}
	else if(typeCnt.val()=="sql"){
		$("#advSql").removeClass("d-none");
		if(ckeditor1){			
			ckeditor1.destroy();
		}
	}
	else{
		$("#advSql").addClass("d-none");
		//$("#contentBlock").addClass("d-none");
		//$("#contentHtml").removeClass("d-none");
		//$("#deleteItems li").remove();
		//$("#selectedItems li").remove();
		//initCKEditor();
		initCKEditor();
		console.log(ckeditor1);
	}
});
$(document).on("click", "#sendQuery", function(evt){
	//$("#cmsconfigtemplate-contenthtml").val(sqlText);
	let typeCnt = $("#cmsconfigtemplate-typecontent");
	let typeData = $("#cmsconfigtemplate-lengthdata").val();
	$.post($(this).attr("data-url"), {type: $("#cmsconfigtemplate-typecontent").val()}, function(items){
		/*$("#contentData").html("");
		let listUl = document.createElement('ul');
		$(listUl).addClass("list-group");
		$.each(items, function(index, item){					
			$(listUl).append('<li class="list-group-item">'+item.title+' <span class="badge bg-success rounded-pill float-right">Seleccionar</span></li>');
		});
		$("#contentData").append(listUl);*/
		$("#contentData").html("");
		let listUl = document.createElement('ul');
		$(listUl).addClass("list-group");
		if(typeCnt.val()=="gallery"){
			$.each(items, function(index, item){					
				//$("#deleteItems").append('<li class="list-group-item"><img src="'+typeCnt.attr('data-path')+'/m/'+item.fileName+'" width="80"> <span class="badge bg-success rounded-pill float-right">Seleccionar</span></li>');
				$(listUl).append('<li class="list-group-item"><input type="'+(typeData=="simple"?"radio":"checkbox")+'" id="checkList'+index+'" name="checkList" value="'+item.id+'"> <label for="checkList'+index+'"><img src="'+typeCnt.attr('data-path')+'/m/'+item.fileName+'" width="130" class="img-thumbnail m-3"></label></li>');
			});
		}
		if(typeCnt.val()=="category"){
			$.each(items, function(index, item){					
				$(listUl).append('<li class="list-group-item"><input type="'+(typeData=="simple"?"radio":"checkbox")+'" id="checkList'+index+'" name="checkList" value="'+item.id+'"> <label for="checkList'+index+'">'+item.title+'</label></li>');
			});
			$("#contentData").append(listUl);
		}
		if(typeCnt.val()=="package"){
			$.each(items, function(index, item){					
				$(listUl).append('<li class="list-group-item"><input type="'+(typeData=="simple"?"radio":"checkbox")+'" id="checkList'+index+'" name="checkList" value="'+item.id+'"> <label for="checkList'+index+'">'+item.title+'</label></li>');
			});
			$("#contentData").append(listUl);
		}
		if(typeCnt.val()=="page"){
			$.each(items, function(index, item){					
				$(listUl).append('<li class="list-group-item"><input type="'+(typeData=="simple"?"radio":"checkbox")+'" id="checkList'+index+'" name="checkList" value="'+item.id+'"> <label for="checkList'+index+'">'+item.title+'</label></li>');
			});
			$("#contentData").append(listUl);
		}
		if(typeCnt.val()=="block"){
			$.each(items, function(index, item){					
				$(listUl).append('<li class="list-group-item"><input type="'+(typeData=="simple"?"radio":"checkbox")+'" id="checkList'+index+'" name="checkList" value="'+item.id+'"> <label for="checkList'+index+'">'+item.name+'</label></li>');
			});
		}
		$("#contentData").append(listUl);
	});
});

$(document).on("change", ".list-group-item input", function(){
	let listIds = [];
	$(".list-group-item input:checked").each(function(index, elm){
		//alert("ID: "+$(elm).val());
		listIds.push($(elm).val());
	});
	$("#cmsconfigtemplate-contenthtml").val(listIds.join(","));
});

$(document).on("click", "#sendSQL", function(evt){
	let sqlText = $("#sqlText").val();
	if(sqlText!=""){
		$("#cmsconfigtemplate-contenthtml").val(sqlText);
		$.post($(this).attr("data-url"), {sqlText:sqlText}, function(items){
			/*let listUl = document.createElement('ul');
			$(listUl).addClass("list-group");
			$.each(items, function(index, item){					
				$(listUl).append('<li class="list-group-item">'+item.title+' <span class="badge bg-success rounded-pill float-right">Seleccionar</span></li>');
			});
			$("#contentData").append(listUl);*/
			//$("#cmsconfigtemplate-contenthtml").val(JSON.stringify(items));
			$("#contentData").html("");
			let listUl = document.createElement('ul');
			$(listUl).addClass("list-group");
			$.each(items, function(index, item){					
				$(listUl).append('<li class="list-group-item">'+item.title+' <span class="badge bg-success rounded-pill float-right">Seleccionar</span></li>');
			});
			$("#contentData").append(listUl);
		});	
	}
	else{
		alert("Consulta incorrecto!");
	}
});

$(document).on("click", "#deleteItems .badge.bg-success", function(evt){
	let itemSelected = $(this).parent().clone();
	itemSelected.find('span').removeClass("bg-success").addClass("bg-danger").text("Descartar");
	$(this).parent().remove();
	$("#selectedItems").append(itemSelected);
});
$(document).on("click", "#selectedItems .badge.bg-danger", function(evt){
	let itemSelected = $(this).parent().clone();
	itemSelected.find('span').removeClass("bg-danger").addClass("bg-success").text("Seleccionar");
	$(this).parent().remove();
	$("#deleteItems").append(itemSelected);
});

/*CKEDITOR.replace('cmsconfigtemplate-contenthtml', {
  height: 260,
  removeButtons: 'PasteFromWord'
});*/
var ckeditor1;
var editArea1;
/*ckeditor1 = CKEDITOR.replace( 'cmsconfigtemplate-contenthtml', {
	height: 150,
	extraAllowedContent: 'i(*)[*]{*};span(*)[*]{*};em(*)[*]{*}',
	forcePasteAsPlainText: false,
	toolbarGroups: [
			{ name: 'document', groups: [ 'mode', 'document', 'doctools' ] },
			{ name: 'clipboard', groups: [ 'clipboard', 'undo' ] },
			{ name: 'editing', groups: [ 'find', 'selection', 'spellchecker', 'editing' ] },
			{ name: 'forms', groups: [ 'forms' ] },
			{ name: 'basicstyles', groups: [ 'basicstyles', 'cleanup' ] },
			{ name: 'paragraph', groups: [ 'list', 'indent', 'blocks', 'align', 'bidi', 'paragraph' ] },
			{ name: 'links', groups: [ 'links' ] },
			{ name: 'insert', groups: [ 'insert' ] },
			{ name: 'styles', groups: [ 'styles' ] },
			{ name: 'colors', groups: [ 'colors' ] },
			{ name: 'tools', groups: [ 'tools' ] },
			{ name: 'others', groups: [ 'others' ] },
			{ name: 'about', groups: [ 'about' ] }
		],
	removeButtons: 'Save,NewPage,ExportPdf,Preview,Print,Templates,Cut,Copy,Paste,PasteText,PasteFromWord,SelectAll,Scayt,Find,Replace,Form,Checkbox,Radio,TextField,Textarea,Select,Button,ImageButton,HiddenField,RemoveFormat,CopyFormatting,About,Maximize,Font,Table,CreateDiv,Blockquote,HorizontalRule,Smiley,SpecialChar,PageBreak,Undo,Redo'
} );*/
initCKEditor();
function initCKEditor(){
	//editArea1.EA_delete_callback();
	//editAreaLoader.execCommand("cmsconfigtemplate-contenthtml", 'set_editable', "off");
	//editAreaLoader.toggle("cmsconfigtemplate-contenthtml", "off");
	editArea1 = null;

	//ckeditor1.destroy(true);
	if($("#cmsconfigtemplate-typecontent").val()=="html"){		
		ckeditor1 = CKEDITOR.replace( 'cmsconfigtemplate_contenthtml', {
			height: 150,
			extraAllowedContent: 'i(*)[*]{*};span(*)[*]{*};em(*)[*]{*}',
			forcePasteAsPlainText: false,
			toolbarGroups: [
					{ name: 'document', groups: [ 'mode', 'document', 'doctools' ] },
					{ name: 'clipboard', groups: [ 'clipboard', 'undo' ] },
					{ name: 'editing', groups: [ 'find', 'selection', 'spellchecker', 'editing' ] },
					{ name: 'forms', groups: [ 'forms' ] },
					{ name: 'basicstyles', groups: [ 'basicstyles', 'cleanup' ] },
					{ name: 'paragraph', groups: [ 'list', 'indent', 'blocks', 'align', 'bidi', 'paragraph' ] },
					{ name: 'links', groups: [ 'links' ] },
					{ name: 'insert', groups: [ 'insert' ] },
					{ name: 'styles', groups: [ 'styles' ] },
					{ name: 'colors', groups: [ 'colors' ] },
					{ name: 'tools', groups: [ 'tools' ] },
					{ name: 'others', groups: [ 'others' ] },
					{ name: 'about', groups: [ 'about' ] }
				],
			removeButtons: 'Save,NewPage,ExportPdf,Preview,Print,Templates,Cut,Copy,Paste,PasteText,PasteFromWord,SelectAll,Scayt,Find,Replace,Form,Checkbox,Radio,TextField,Textarea,Select,Button,ImageButton,HiddenField,RemoveFormat,CopyFormatting,About,Maximize,Font,Table,CreateDiv,Blockquote,HorizontalRule,Smiley,SpecialChar,PageBreak,Undo,Redo'
		} );
	}
	console.log("init");
}
if(ckeditor1){
	CKEDITOR.instances["cmsconfigtemplate_contenthtml"].on('change', function() { 
		$("#cmsconfigtemplate-contenthtml").val(this.getData());
		console.log(this.getData());
	});

}
function initTextArea(){
	ckeditor1.destroy();
	//CKEDITOR.instances["cmsconfigtemplate-contenthtml"].destroy();
	/*editArea1 = editAreaLoader.init({
		id : "cmsconfigtemplate-contenthtml"		// textarea id
		,syntax: "SQL"			// syntax to be uses for highgliting
		,start_highlight: true,		// to display with highlight mode on start-up
		allow_toggle: false,
		replace_tab_by_spaces:4,
		min_height:150,
		toolbar: "search, go_to_line, |, undo, redo, |, select_font, |, change_smooth_selection, reset_highlight"
	});*/
}