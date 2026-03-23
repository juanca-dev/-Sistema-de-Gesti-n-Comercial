$(function(){
   var Proveedor={
      _Init:{
           fnStart:function(){
               Proveedor._KeyBoard.fnKeyPress();
               Proveedor._Search.fnPersona();
               Proveedor._Date.fnFechaNacimiento();
               fnControl(); 
               function fnControl(){
                  $('#btnInsertarProveedor').on('click',function(){  
                    let cAccion =$(this).find('span').text(); 
                     Proveedor._InsertUpdate.fnInsUpdProveedor(cAccion);
                  });
                  $('#btnNuevaProveedor').click(function(){                    
                     Proveedor._Clear.fnProveedor();
                   });
                  $('#btnBusNroDoc').on('click',function(){
                    Proveedor._Object.fnProveedorByRUC();
                  });
                  $('#btnBusNroDocApi').on('click',function(){
                    Proveedor._Object.fnProveedorInfoNroDocumentoApiRest();
                 });
               }  
            }      
      },     
      _Clear:{
         fnProveedor: function(){                
            $('#txtcPerDocNro,#txtcPerDireccion,#txtdPerFecNacimiento,#txtcPerApellido,#txtcPerNombre').prop({'value':'', 'disabled': false});
            $('#cbonPerJurTipo,#cbonPerJurEstado').prop({'value':'', 'disabled':false});
            $('#txtcPerDocNro').focus();
            $('#chkbPerEstado').iCheck('check');
            $('#btnInsertarProveedor span').html('Guardar');
            $('#txtnPersonaID').val('GENERADO');
            $('#FrmProveedor').parsley().reset(); 
            $('#tabpanel ul li a:first').css({'cursor':'pointer'});
            $('#tabpanel ul li a[href=#tab-search]').unbind('click', false);
            $('#btnBusNroDoc').show();
            if($('#iconBusNroDoc').hasClass('fa-question')) {
             $('#txtcPerDocNro').prop({'disabled':false,'value':''});             
             $('#iconBusNroDoc').removeClass('fa-question').addClass('fa-search');
             $('#btnBusNroDoc').attr({'data-title': 'Buscar RUC', 'data-original-title': 'Buscar RUC' });
            }
          }      
       },
        _Date: {
           fnFechaNacimiento: function () {
            /*
             $('#txtdPerFecNacimiento').datepicker({
                 format: 'dd/mm/yyyy',
                 endDate: Uti.Date.Today(),
                 autoclose: true
               }).val(Uti.Date.Today());
               */
           }
        },
       _KeyBoard: {
           fnKeyPress: function () {
             $('#txtscPerDocNro,#txtcPerDocNro').keypress(function (event) {
                return Uti.KeyBoard.Numbers(event);
             });
             $('#txtscPerFullName,#txtcPerApellido,#txtcPerNombre').keypress(function (event) {
                  return Uti.KeyBoard.LettersAndNumbers(event);
               });
             }
       },
      _InsertUpdate:{
          fnInsUpdProveedor:function(cAccion){
            $('#FrmProveedor #txtcPerDocNro,#txtcPerApellido,#txtcPerDireccion,#cbonPerJurTipo,#cbonPerJurEstado').attr({'data-parsley-required':'true'});
            $('#FrmProveedor select').attr({'data-parsley-required':'true'});
            $('#FrmProveedor').parsley().validate();
            if($('#FrmProveedor').parsley().isValid()) {
            var ObjProveedor=Object();  
                ObjProveedor.cAccion=$.trim(cAccion);         
                ObjProveedor.nPersonaID=$('#txtnPersonaID').val()=='GENERADO' ? 0 : $('#txtnPersonaID').val();
                ObjProveedor.cPerDocNro=$.trim($('#txtcPerDocNro').val());
                ObjProveedor.cPerApellido=$.trim($('#txtcPerApellido').val());               
                ObjProveedor.cPerNombre=$.trim($('#txtcPerNombre').val());
                ObjProveedor.dPerFecNacimiento=$('#txtdPerFecNacimiento').val();
                ObjProveedor.nPerJurTipo=$('#cbonPerJurTipo').val();
                ObjProveedor.nPerJurEstado=$('#cbonPerJurEstado').val();                    
                ObjProveedor.nPerRelEstado=$('#chkbPerEstado').is(':checked') ? 1 :0;
                ObjProveedor.nPerRelTipo=7;  
                ObjProveedor.cPerDireccion=$.trim($('#txtcPerDireccion').val()); 
             $.ajax({
                url:Uti.Url.Base+'persona/juridica/InsUpdJuridica',
                type:'POST',
                data:{juridica:ObjProveedor},
                beforeSend:function(){Uti.Modal.Process('open');},
                success:function(response){  
                   var resultado=JSON.parse(response);
                   Uti.Modal.Message(resultado.Title,resultado.Description, resultado.Type, resultado.Function);
                   if(resultado.Type=="Exito"){
                        Proveedor._Clear.fnProveedor();
                       $('#dtProveedor').dataTable()._fnAjaxUpdate();                        
                   }
                },
                error: function (error) { Uti.Modal.Message(Uti.Message.Title.AssistantOperation, Uti.Message.Description.ErrorAjax, Uti.Message.Type.Error); },
                complete:function(complete){ Uti.Modal.Process();}
            })
          } 
        }          
       },
       _ChangeState:{
          fnProveedor:function(nPersonaID,nPerRelEstado){          
            $.ajax({
              url:Uti.Url.Base+'persona/juridica/ChangeEstadoJuridica',
              type:'POST',
              data:{nPersonaID:nPersonaID,nPerRelEstado:nPerRelEstado,nPerRelTipo:7},
              beforeSend:function(){Uti.Modal.Process('open');},
              success:function(response){        
                 var resultado=JSON.parse(response);
                 Uti.Modal.Message(resultado.Title,resultado.Description, resultado.Type, resultado.Function);
                 if(resultado.Type=="Exito"){
                    Proveedor._Clear.fnProveedor();
                    $('#dtProveedor').dataTable()._fnAjaxUpdate();                        
                }
              },
              error: function (error) { Uti.Modal.Message(Uti.Message.Title.AssistantOperation, Uti.Message.Description.ErrorAjax, Uti.Message.Type.Error); },
              complete:function(complete){Uti.Modal.Process();}
            })    
         }
      },
      _Object:{
         fnProveedorByID:function(nPersonaID){
           $.ajax({
             url:Uti.Url.Base+'persona/juridica/ObjectJuridicaByPersonaIDAndPerRelTipo',
             type:'POST',
             data:{nPersonaID:nPersonaID,nPerRelTipo:7},
             beforeSend:function(){Uti.Modal.Process('open',Uti.Message.Description.LoadingInformation);},
             success:function(response){
                var resultado=JSON.parse(response);
                Proveedor._Clear.fnProveedor();          
                $('#txtnPersonaID').val(resultado.nPersonaID);
                $('#txtcPerDocNro').val($.trim(resultado.cPerDocNro));
                $('#txtdPerFecNacimiento').val(resultado.dPerFecNacimiento);  
                $('#txtcPerApellido').val($.trim(resultado.cPerApellido));                
                $('#txtcPerNombre').val($.trim(resultado.cPerNombre));
                $('#cbonPerJurTipo').val(resultado.nPerJurTipo>0 ? resultado.nPerJurTipo: '');
                $('#cbonPerJurEstado').val(resultado.nPerJurEstado>0 ? resultado.nPerJurEstado :'');
                $('#chkbPerEstado').iCheck(resultado.nPerRelEstado==1 ? 'check':'uncheck');
                $('#txtcPerDireccion').val($.trim(resultado.cPerDireccion));
                $("#btnInsertarProveedor span").html('Editar&nbsp;&nbsp;');  
                $('#tabpanel ul li a:first').css({'cursor':'not-allowed'});
                $('#tabpanel ul li a[href=#tab-search]').bind('click', false); 
                $('#tabpanel ul li a[href=#tab-register]').tab('show');
                $('#btnBusNroDoc').hide();          
             },
             error: function (error) { Uti.Modal.Message(Uti.Message.Title.AssistantSearch, Uti.Message.Description.ErrorAjax, Uti.Message.Type.Error); },
             complete:function(complete){Uti.Modal.Process();}
           })   
        },
        fnProveedorByRUC:function(){
          if ($('#txtcPerDocNro').val().length<11){ 
            $('#txtcPerDocNro').focus();
            return;
          }; 
          if($('#iconBusNroDoc').hasClass('fa-question')) {
             $('#txtcPerDocNro').prop({'disabled':false,'value':''});             
             $('#iconBusNroDoc').removeClass('fa-question').addClass('fa-search');
             $('#btnBusNroDoc').attr({'data-title': 'Buscar RUC', 'data-original-title': 'Buscar RUC' });
             $('#txtnPersonaID').val('GENERADO');
             $('#txtcPerApellido,#txtcPerDireccion,#txtcPerNombre,#txtdPerFecNacimiento').prop({ 'value': '', 'disabled': false });
             $('#cbonPerJurTipo,#cbonPerJurEstado').prop({ 'value': '', 'disabled': false });
             $('#chkbPerEstado').iCheck('check'); 
             $('#txtcPerDocNro').focus();
          }
          else{
          $.ajax({
             url:Uti.Url.Base+'persona/juridica/ObjectJuridicaByRUC',
             type:'POST',
             data:{cPerDocNro:$('#txtcPerDocNro').val()},
             beforeSend:function(){Uti.Modal.Process('open',Uti.Message.Description.LoadingInformation);},
             success:function(response){
                 if($.trim(response)=='null' || response==null){
                  $('#txtcPerDocNro').attr('disabled', true);
                  $('#iconBusNroDoc').removeClass('fa-search').addClass('fa-question');
                  $('#btnBusNroDoc').attr({'data-title': 'Nueva busqueda RUC', 'data-original-title': 'Nueva busqueda RUC' });
                  $('#txtnPersonaID').val('GENERADO');
                  $('#txtcPerApellido,#txtcPerDireccion,#txtcPerNombre,#txtdPerFecNacimiento').prop({ 'value': '', 'disabled': false });
                  $('#cbonPerJurTipo,#cbonPerJurEstado').prop({ 'value': '', 'disabled': false });
                  $('#chkbPerEstado').iCheck('check'); 
                  $('#txtdPerFecNacimiento').focus();
                 }
                 else{
                  var resultado=JSON.parse(response);
                  Proveedor._Clear.fnProveedor();          
                  $('#txtnPersonaID').val(resultado.nPersonaID);
                  $('#txtcPerDocNro').val($.trim(resultado.cPerDocNro));
                  $('#txtdPerFecNacimiento').val(resultado.dPerFecNacimiento);  
                  $('#txtcPerApellido').val($.trim(resultado.cPerApellido));                  
                  $('#txtcPerNombre').val($.trim(resultado.cPerNombre));
                  $('#cbonPerJurTipo').val(resultado.nPerJurTipo>0 ? resultado.nPerJurTipo: '');
                  $('#cbonPerJurEstado').val(resultado.nPerJurEstado>0 ? resultado.nPerJurEstado :'');
                  $('#chkbPerEstado').iCheck('check'); 
                  $('#txtcPerDireccion').val($.trim(resultado.cPerDireccion));
                  $('#txtcPerDocNro').attr('disabled', true);
                  $('#iconBusNroDoc').removeClass('fa-search').addClass('fa-question'); 
                }                   
             },
             error: function (error) { Uti.Modal.Message(Uti.Message.Title.AssistantSearch, Uti.Message.Description.ErrorAjax, Uti.Message.Type.Error); },
             complete:function(complete){Uti.Modal.Process();}
           })  
         }         
        },
        fnProveedorInfoNroDocumentoApiRest:function(){             
            if ($('#txtcPerDocNro').val().length<11){ 
                $('#txtcPerDocNro').focus();
                return;
            }; 
            if($('#iconBusNroDoc').hasClass('fa-question')) {
               $('#txtcPerDocNro').prop({'disabled':false,'value':''});             
               $('#iconBusNroDoc').removeClass('fa-question').addClass('fa-search');
               $('#btnBusNroDoc').attr({'data-title': 'Buscar RUC', 'data-original-title': 'Buscar RUC'});
               $('#txtnPersonaID').val('GENERADO');
               $('#txtcPerApellido,#txtcPerDireccion,#txtcPerNombre,#txtdPerFecNacimiento').prop({ 'value': '', 'disabled': false });
               $('#cbonPerJurTipo,#cbonPerJurEstado').prop({ 'value': '', 'disabled': false });
               $('#chkbPerEstado').iCheck('check'); 
               $('#txtcPerDocNro').focus();
            }
            else{
              var proxy = 'https://cors-anywhere.herokuapp.com/';              
              var myUrl = 'http://www.servicios.negocioscastillo.com/api/Sunat/getInfoPersonaByRUC';              
              $.ajax({
               url: proxy + myUrl,
               type:'GET',
               data:{ Ruc:$('#txtcPerDocNro').val()},
               beforeSend:function(){Uti.Modal.Process('open',Uti.Message.Description.LoadingInformation);},
               success:function(resultado){
                  if($.trim(resultado.State)=='Ok'){                    
                      $('#chkbPerEstado').iCheck('check'); 
                      $('#txtcPerDocNro').attr('disabled', true);
                      $('#iconBusNroDoc').removeClass('fa-search').addClass('fa-question');                    
                      let FechaInicioActividad=$.trim(resultado.FechaInicioActividad).split('/').reverse().join('-');
                      $('#txtcPerDocNro').val($.trim(resultado.Ruc));
                      $("#txtcPerApellido").prop({ 'value': $.trim(resultado.RazonSocial), 'disabled': true });
                      $("#txtcPerNombre").prop({ 'value': $.trim(resultado.NombreComercial), 'disabled': true });
                      $("#txtdPerFecNacimiento").prop({ 'value': $.trim(FechaInicioActividad), 'disabled': true });
                      $("#txtcPerDireccion").prop({ 'value': $.trim(resultado.DireccionDomicilioFiscal), 'disabled': true });
                      $("#cbonPerJurTipo option").each(function (index, valor) {
                        if ($.trim($(valor).text()) == $.trim(resultado.TipoContribuyente)) {
                          $("#cbonPerJurTipo").prop({ 'value': $(valor).val(), 'disabled': true });
                          return false;
                         }
                      });
                      $("#cbonPerJurEstado option").each(function (index, valor) {
                        if ($.trim($(valor).text()) == $.trim(resultado.EstadoContribuyente)) {
                          $("#cbonPerJurEstado").prop({ 'value': $(valor).val(), 'disabled': true });
                           return false;
                          }
                      });
                   }
                   else{                    
                    $('#txtcPerDocNro').attr('disabled', true);
                    $('#iconBusNroDoc').removeClass('fa-search').addClass('fa-question');
                    $('#btnBusNroDoc').attr({'data-title': 'Nueva busqueda RUC', 'data-original-title': 'Nueva busqueda RUC' });
                    $('#txtnPersonaID').val('GENERADO');
                    $('#txtcPerApellido,#txtcPerDireccion,#txtcPerNombre,#txtdPerFecNacimiento').prop({ 'value': '', 'disabled': false });                    
                    $('#chkbPerEstado').iCheck('check'); 
                    $('#txtcPerDocNro').focus();
                     Uti.Modal.Message(Uti.Message.Title.AssistantSearch,$.trim(resultado.Mensaje), Uti.Message.Type.Aviso);
                  }                   
               },
               error: function (error) { Uti.Modal.Message(Uti.Message.Title.AssistantSearch, Uti.Message.Description.ErrorAjax, Uti.Message.Type.Error); },
               complete:function(complete){Uti.Modal.Process();}
             })
           } 
        }       
      },
      _Search:{
         fnPersona:function(){
           Proveedor._fnDatatable();
            $('#txtscPerDocNro,#txtscPerFullName').keyup(function (event) {
                var keyCode = event.keyCode ? event.keyCode : event.which;
                if (!(keyCode == 32 || keyCode == '32')) {
                    if ($.trim($(this).val()) != "") {
                        Proveedor._fnDatatable();
                    }
                };
            }).keydown(function (event) {
                var keyCode = event.keyCode ? event.keyCode : event.which;
                if (keyCode == 8 || keyCode == '8') {
                    var count = 0;
                    if ($.trim($(this).val()) != '') {
                        count = 1;
                        Proveedor._fnDatatable();
                    }
                    else {
                        if (count == 1) {
                            Proveedor._fnDatatable();
                        }
                    }
                }
           })
          }
       },
      _fnDatatable: function () {
            var table = $('#dtProveedor').dataTable({
                'oLanguage': {
                    'sUrl': Uti.DataTable.sUrl
                },
                'bProcessing': true,
                'bServerSide': true,
                'iDisplayLength': Uti.DataTable.iDisplayLength.NumRows15,              
                'sDom': '<r>t<Fp>',
                'bJQueryUI': false,
                'bAutoWidth': false,
                'bDestroy': true,
                'sServerMethod': "POST",
                'sAjaxSource': Uti.Url.Base + 'persona/juridica/DatatableProveedorAll',
                'fnServerParams': function (aoData) {
                    aoData.push(                        
                        { 'name': 'scPerDocNro', 'value': $.trim($('#txtscPerDocNro').val()) },
                        { 'name': 'scPerFullName', 'value': $('#txtscPerFullName').val() }
                    );
                },
                'sPaginationType': 'full_numbers',
                'columns': [],
                'aoColumnDefs': [                  
                    { 'bSortable': false, 'aTargets': [0], 'sClass': 'text-center' },                    
                    { 'bSortable': false, 'aTargets': [1], 'sClass': 'text-left' },
                    { 'bSortable': false, 'aTargets': [2], 'sClass': 'text-center' },
                    { 'bSortable': false, 'aTargets': [3], 'sClass': 'text-left' },
                    { 'bSortable': false, 'aTargets': [4], 'sClass': 'text-center' },
                    { 'bSortable': false, 'aTargets': [5], 'sClass': 'text-left' },
                    { 'bSortable': false, 'aTargets': [6], 'sClass': 'text-center' },
                    { 'bSortable': false, 'aTargets': [7], 'sClass': 'actions text-center' },
                    { 'bSortable': false, 'aTargets': [8], 'sClass': 'actions text-center' }
                ],
                'bSort': false,
                'rowCallback': function (row, data, dataIndex) {
                     //$('td', row).css('background-color', 'pink');                  
                    $(row).find('a[name=linkEditar]').click(function () {
                        Proveedor._Object.fnProveedorByID($(this).attr("tabindex"));       
                    }).tooltip();
                    $(row).find('a[name=linkDesactivar]').click(function () {                     
                        Proveedor._ChangeState.fnProveedor($(this).attr("tabindex"), 0); 
                    }).tooltip();
                    $(row).find('a[name=linkActivar]').click(function () {
                        Proveedor._ChangeState.fnProveedor($(this).attr("tabindex"), 1);
                    }).tooltip();
                }
            });                 
        }  
    }
    Proveedor._Init.fnStart();
})