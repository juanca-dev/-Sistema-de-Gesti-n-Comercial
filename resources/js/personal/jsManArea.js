$(function(){
	var Area={
		_fnInit:function(){
		   $('#btnInsertarArea').click(this._fnInsertUpdate); 
		   $('#btnNuevaArea').click(this._fnClear);
           this._fnDatatable();
           this._fnKeyPressSearch();
           this._fnKeyPress();         
		},
         _fnKeyPress: function () { 
             $('#txtcAreaNombre,#txtscAreaNombre,#txtcAreaAbreviacion').keypress(function (event) {
                  return Uti.KeyBoard.Letters(event);
             });
         },
		_fnClear:function(){                
            $('#txtcAreaNombre,#txtcAreaAbreviacion').val('');
            $('#chkbAreaEstado').iCheck('check');
            $('#btnInsertarArea span').html('Guardar');
            $('#txtnAreaCodigo').val('GENERADO');
            $('#FrmArea').parsley().reset();  
            $('#txtcAreaNombre').focus();     
		},
		_fnInsertUpdate:function(){           
	  	   $('#FrmArea input:text').attr({'data-parsley-required':'true'});
            $('#FrmArea').parsley().validate();
            if($('#FrmArea').parsley().isValid()) {
			$.ajax({
				url:Uti.Url.Base+'persona/area/InsUpdArea',
				type:'POST',
				data:{nAreaCodigo:$('#txtnAreaCodigo').val()=='GENERADO' ? 0 :$('#txtnAreaCodigo').val(),
				cAreaNombre:$.trim($('#txtcAreaNombre').val()),
                cAreaAbreviacion:$.trim($('#txtcAreaAbreviacion').val()),
                bAreaEstado:$('#chkbAreaEstado').is(':checked') ? 1 :0 },
				beforeSend:function(){Uti.Modal.Process('open');},
                success:function(response){				 
                   var resultado=JSON.parse(response);
                    Uti.Modal.Message(resultado.Title,resultado.Description, resultado.Type, resultado.Function);
                   if(resultado.Type=="Exito"){
                   	    Area._fnClear();
                        $('#dtArea').dataTable()._fnAjaxUpdate();                        
                   }
				},
				error: function (error) { Uti.Modal.Message(Uti.Message.Title.AssistantOperation, Uti.Message.Description.ErrorAjax, Uti.Message.Type.Error); },
				complete:function(complete){ Uti.Modal.Process();}
			})
		  }
		},
		_fnChangeState:function(nAreaCodigo,bAreaEstado){	 
            Area._fnClear();    	    
			$.ajax({
				url:Uti.Url.Base+'persona/area/ChangeEstadoArea',
				type:'POST',
				data:{nAreaCodigo:nAreaCodigo,bAreaEstado:bAreaEstado},
                beforeSend:function(){Uti.Modal.Process('open');},
				success:function(response){				 
                   var resultado=JSON.parse(response);
                    Uti.Modal.Message(resultado.Title,resultado.Description, resultado.Type, resultado.Function);
                   if(resultado.Type=="Exito"){
                   	  Area._fnClear();
                      $('#dtArea').dataTable()._fnAjaxUpdate();                        
                   }
				},
				error: function (error) { Uti.Modal.Message(Uti.Message.Title.AssistantOperation, Uti.Message.Description.ErrorAjax, Uti.Message.Type.Error); },
				complete:function(complete){Uti.Modal.Process();}
			})		  
		},
		_fnKeyPressSearch:function(){
            $('#txtscAreaNombre').keyup(function (event) {               
                var keyCode = event.keyCode ? event.keyCode : event.which;
                if (!(keyCode == 32 || keyCode == '32')) {
                    if ($.trim($(this).val()) != "") {
                        Area._fnDatatable();
                    }
                };
            }).keydown(function (event) {
                var keyCode = event.keyCode ? event.keyCode : event.which;
                if (keyCode == 8 || keyCode == '8') {
                    var count = 0;
                    if ($.trim($(this).val()) != '') {
                        count = 1;
                        Area._fnDatatable();
                    }
                    else {
                        if (count == 1) {
                            Area._fnDatatable();
                        }
                    }
                }
             }).keypress(function(event){
                 var keyCode = event.keyCode ? event.keyCode : event.which;
                  if (keyCode == 13 || keyCode == '13') {
                     event.preventDefault();   
                  }                            
            });
		}, 
		_fnDatatable: function () {
            var table = $('#dtArea').dataTable({
                'oLanguage': {
                    'sUrl': Uti.DataTable.sUrl
                },
                'bProcessing': true,
                'bServerSide': true,
                'iDisplayLength': Uti.DataTable.iDisplayLength.NumRows10,              
                'sDom': '<r>t<Fp>',
                'bJQueryUI': false,
                'bAutoWidth': false,
                'bDestroy': true,
                'sServerMethod': "POST",
                'sAjaxSource': Uti.Url.Base+'persona/area/DatatableAreaAll',
                'fnServerParams': function (aoData) {
                    aoData.push(                        
                        { 'name': 'scCampo', 'value': $.trim($('#txtscAreaNombre').val()) }
                    );
                },
                'sPaginationType': 'full_numbers',
                'aoColumnDefs': [
                    { 'bSortable': false, 'aTargets': [0], 'sClass': 'actions text-center' },
                    { 'bSortable': false, 'aTargets': [1], 'sClass': 'actions text-center' },
                    { 'bSortable': false, 'aTargets': [2], 'sClass': 'text-center' },
                    { 'bSortable': false, 'aTargets': [3], 'sClass': 'text-left' },
                    { 'bSortable': false, 'aTargets': [4], 'sClass': 'text-center' },
                    { 'bSortable': false, 'aTargets': [5], 'sClass': 'text-center' }
                ],
                'bSort': false,
                'rowCallback': function (row, data, dataIndex) {
                     //$('td', row).css('background-color', 'pink');                  
                    $(row).find('a[name=linkEditar]').click(function () {
                         Area._fnClear();
                         Uti.Modal.Process('open',Uti.Message.Description.LoadingInformation);
                         $('#txtnAreaCodigo').val(data[2]);
                         $('#txtcAreaNombre').val(data[3]);
                         $('#txtcAreaAbreviacion').val(data[4]);
                         $('#chkbAreaEstado').iCheck('check');
                         $("#btnInsertarArea span").html('Editar&nbsp;&nbsp;');
                        Uti.Modal.Process();                  
                    }).tooltip();
                    $(row).find('a[name=linkDesactivar]').click(function () {                    	
                        Area._fnChangeState(data[2], 0);//$(this).attr("tabindex")
                    }).tooltip();
                    $(row).find('a[name=linkActivar]').click(function () {
                        Area._fnChangeState(data[2], 1);
                    }).tooltip();
                }
            })         
        }
	};
	Area._fnInit();
})