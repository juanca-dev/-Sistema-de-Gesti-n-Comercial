$(function(){
  var Constante=function(){  
    return{
       _fnInit:function(){       	
          Constante._Tab.fnDesactivarTabRegister();
          $('#cbosnConstante').on('change',function(){
          	 Constante._fnDatatable();
          });          
		  $('#btnInsertarConstante').on('click',function(){Constante._fnInsertUpdate();}); 
		  $('#btnAddItem').on('click',function(){
             Constante._Other.fnAddItem();
          });          
          $('#btnRetornarBusqueda').on('click',function(){
             Constante._fnClear();
             Constante._Other.fnRetornarBusqueda();
          });
       },       
	  _fnClear:function(){                
            $('#txtcConDescripcion,#txtcConAbreviacion').val('');
            $('#txtnConValor').prop({'value':'','disabled':false});
            $('#chknConEstado').iCheck('check');
            $('#txtcVenConCode').focus();
            $('#btnInsertarConstante span').html('Guardar'); 
            $('#hdcConAccion').val('INSERT');          
            $('#FrmConstante').parsley().reset();       
		},		
      _Other:{
         fnAddItem:function(){
          if($('#cbosnConstante').val()=='0'){           
             Uti.Modal.Message(Uti.Message.Title.AssistantOperation,'Debe seleccionar una constante', Uti.Message.Type.Aviso); 
          }
          else{
             $('#tabpanel ul li a:first').css({'cursor':'not-allowed'});
             $('#tabpanel ul li a[href=#tab-search]').bind('click', false); 
             $('#tabpanel ul li a:last').css({'cursor':'pointer'});
             $('#tabpanel ul li a[href=#tab-register]').unbind('click', false).css({'cursor':'pointer'});
             $('#tabpanel ul li a[href=#tab-register]').tab('show');
          }
         },
         fnRetornarBusqueda:function(){
           $('#tabpanel ul li a:first').css({'cursor':'pointer'});
           $('#tabpanel ul li a[href=#tab-search]').unbind('click', false);
           $('#tabpanel ul li a[href=#tab-register]').bind('click', false).css({'cursor':'not-allowed'});
           $('#tabpanel ul li a[href=#tab-search]').tab('show');
         }
      },
      _Tab:{
        fnDesactivarTabRegister:function(){
           $('#tabpanel ul li a:last').css({'cursor':'not-allowed'});
           $('#tabpanel ul li a[href=#tab-register]').bind('click', false);           
        }
      },
      _fnInsertUpdate:function(){           
	  	   $('#FrmConstante #txtnConValor,#txtcConDescripcion').attr({'data-parsley-required':'true'});
            $('#FrmConstante').parsley().validate();
            if($('#FrmConstante').parsley().isValid()) {
			$.ajax({
				url:Uti.Url.Base+'seguridad/constante/InsUpdConstante',
				type:'POST',
				data:{
                    nConValor:$('#txtnConValor').val(),
    				nConCodigo:$('#cbosnConstante').val(),
                    cConDescripcion:$.trim($('#txtcConDescripcion').val()),
                    cConAbreviacion:$.trim($("#txtcConAbreviacion").val()),
                    nConEstado:$('#chknConEstado').is(':checked') ? 1 :0,
                    cConAccion:$('#hdcConAccion').val()
                },
				beforeSend:function(){Uti.Modal.Process('open');},
                success:function(response){				 
                   var resultado=JSON.parse(response);
                    Uti.Modal.Message(resultado.Title,resultado.Description, resultado.Type, resultado.Function);
                   if(resultado.Type=="Exito"){
                   	  Constante._fnClear();
                      $('#dtConstante').dataTable()._fnAjaxUpdate();                        
                   }
				},
				error: function (error) { Uti.Modal.Message(Uti.Message.Title.AssistantOperation, Uti.Message.Description.ErrorAjax, Uti.Message.Type.Error); },
				complete:function(complete){ Uti.Modal.Process();}
			})
		  }
		},
		_fnChangeState:function(nConValor,nConEstado){
			$.ajax({
				url:Uti.Url.Base+'seguridad/constante/ChangeEstadoConstante',
				type:'POST',
				data:{nConCodigo:$('#cbosnConstante').val(), nConValor:nConValor,nConEstado:nConEstado},
                beforeSend:function(){Uti.Modal.Process('open');},
				success:function(response){				 
                   var resultado=JSON.parse(response);
                    Uti.Modal.Message(resultado.Title,resultado.Description, resultado.Type, resultado.Function);
                   if(resultado.Type=="Exito"){
                   	  Constante._fnClear();
                      $('#dtConstante').dataTable()._fnAjaxUpdate();                        
                   }
				},
				error: function (error) { Uti.Modal.Message(Uti.Message.Title.AssistantOperation, Uti.Message.Description.ErrorAjax, Uti.Message.Type.Error); },
				complete:function(complete){Uti.Modal.Process();}
			})		  
	   },
      _fnObject:function(nConValor){
           $.ajax({
             url:Uti.Url.Base+'seguridad/constante/ObjectConstanteByCodigoAndValor',
             type:'POST',
             data:{nConCodigo:$('#cbosnConstante').val(),nConValor:nConValor},
             beforeSend:function(){Uti.Modal.Process('open',Uti.Message.Description.LoadingInformation);},
             success:function(response){
                var resultado=JSON.parse(response);
                Constante._fnClear();          
                $('#txtnConValor').prop({'value':resultado.nConValor,'disabled':true});
                $('#txtcConAbreviacion').val($.trim(resultado.cConAbreviacion));
                $('#txtcConDescripcion').val($.trim(resultado.cConDescripcion));
                $('#chknConEstado').iCheck(resultado.nConEstado==1 ? 'check':'uncheck');
                $('#hdcConAccion').val('UPDATE');
                $("#btnInsertarConstante span").html('Editar&nbsp;&nbsp;');                  
                $('#tabpanel ul li a:first').css({'cursor':'not-allowed'});
                $('#tabpanel ul li a[href=#tab-search]').bind('click', false); 
                $('#tabpanel ul li a[href=#tab-register]').tab('show').css({'cursor':'pointer'});                                    
             },
             error: function (error) { Uti.Modal.Message(Uti.Message.Title.AssistantSearch, Uti.Message.Description.ErrorAjax, Uti.Message.Type.Error); },
             complete:function(complete){Uti.Modal.Process();}
           })  
       },
      _fnDatatable: function () {
         var table = $('#dtConstante').dataTable({
           'oLanguage': {'sUrl': Uti.DataTable.sUrl },
           'bProcessing': true,
           'bServerSide': true,
           'iDisplayLength': Uti.DataTable.iDisplayLength.NumRows25,              
           'sDom': '<r>t<Fp>',
           'bJQueryUI': false,
           'bAutoWidth': false,
           'bDestroy': true,
           'sServerMethod': "POST",
           'sAjaxSource': Uti.Url.Base+'seguridad/constante/DatatableConstanteAll',
           'fnServerParams': function (aoData) {
                aoData.push(                        
                   { 'name': 'nsConValor', 'value': $('#cbosnConstante').val() }
                );
            },
           'sPaginationType': 'full_numbers',
           'columns': [],
           'aoColumnDefs': [
                { 'bSortable': false, 'aTargets': [0], 'sClass': 'text-center' },
                { 'bSortable': false, 'aTargets': [1], 'sClass': 'text-center' },
                { 'bSortable': false, 'aTargets': [2], 'sClass': 'text-center' },
                { 'bSortable': false, 'aTargets': [3], 'sClass': 'text-left' },
                { 'bSortable': false, 'aTargets': [4], 'sClass': 'text-center' },
                { 'bSortable': false, 'aTargets': [5], 'sClass': 'text-center' },              
                { 'bSortable': false, 'aTargets': [6], 'sClass': 'actions text-center' },
                { 'bSortable': false, 'aTargets': [7], 'sClass': 'actions text-center' }
            ],
            'bSort': false,
            'rowCallback': function (row, data, dataIndex) {
               //$('td', row).css('background-color', 'pink');                  
                $(row).find('a[name=linkEditar]').click(function () {
                 Constante._fnObject($(this).attr("tabindex"));                      
                }).tooltip();
                $(row).find('a[name=linkDesactivar]').click(function () {                    	
                      Constante._fnChangeState($(this).attr('tabindex'), 0);
                }).tooltip();
                 $(row).find('a[name=linkActivar]').click(function () {
                         Constante._fnChangeState($(this).attr('tabindex'), 1);
                }).tooltip();
              }
           })         
        }   

       }
	}();
  Constante._fnInit();
});