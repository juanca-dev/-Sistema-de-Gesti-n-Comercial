$(function(){
   var Personal={
      _Init:{
           fnStart:function(){
               Personal._KeyBoard.fnKeyPress();
               Personal._Search.fnPersona();
               Personal._Date.fnFechaNacimiento();
               fnControl(); 
               function fnControl(){
                  $('#btnInsertarPersonal').on('click',function(){  
                    let cAccion =$(this).find('span').text(); 
                     Personal._InsertUpdate.fnInsUpdPersonal(cAccion);
                  });
                  $('#btnNuevaPersonal').click(function(){                    
                     Personal._Clear.fnPersonal();
                   });
                  $('#btnBusNroDoc').on('click',function(){
                    Personal._Object.fnPersonalByDNI();
                  });
               }  
            }      
      },     
      _Clear:{
         fnPersonal: function(){                
            $('#txtcPerDocNro,#txtcPerDireccion,#txtdPerFecNacimiento,#txtcPerNatApePaterno,#txtcPerNatApeMaterno,#txtcPerNombre').val('');
            $('#cbonPerNatSexo,#cbonPerNatEstadoCivil').val('');
            $('#txtcPerDocNro').focus();
            $('#chkbPerEstado').iCheck('check');
            $('#btnInsertarPersonal span').html('Guardar');
            $('#txtnPersonaID').val('GENERADO');
            $('#FrmPersonal').parsley().reset(); 
            $('#tabpanel ul li a:first').css({'cursor':'pointer'});
            $('#tabpanel ul li a[href=#tab-search]').unbind('click', false);
            $('#btnBusNroDoc').show();
            if($('#iconBusNroDoc').hasClass('fa-question')) {
             $('#txtcPerDocNro').prop({'disabled':false,'value':''});             
             $('#iconBusNroDoc').removeClass('fa-question').addClass('fa-search');
             $('#btnBusNroDoc').attr({'data-title': 'Buscar DNI', 'data-original-title': 'Buscar DNI' });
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
             $('#txtscPerFullName,#txtcPerNatApePaterno,#txtcPerNatApeMaterno,#txtcPerNombre').keypress(function (event) {
                  return Uti.KeyBoard.Letters(event);
               });
             }
       },
      _InsertUpdate:{
          fnInsUpdPersonal:function(cAccion){
            $('#FrmPersonal input:text').attr({'data-parsley-required':'true'});
            $('#FrmPersonal select').attr({'data-parsley-required':'true'});
            $('#FrmPersonal').parsley().validate();
            if($('#FrmPersonal').parsley().isValid()) {
            var personal=Object();  
                personal.cAccion=$.trim(cAccion);         
                personal.nPersonaID=$('#txtnPersonaID').val()=='GENERADO' ? 0 : $('#txtnPersonaID').val();
                personal.cPerDocNro=$.trim($('#txtcPerDocNro').val());
                personal.cPerApePaterno=$.trim($('#txtcPerNatApePaterno').val());
                personal.cPerApeMaterno=$.trim($('#txtcPerNatApeMaterno').val());                
                personal.cPerNombre=$.trim($('#txtcPerNombre').val());
                personal.dPerFecNacimiento=$('#txtdPerFecNacimiento').val();
                personal.nPerNatSexo=$('#cbonPerNatSexo').val();
                personal.nPerNatEstadoCivil=$('#cbonPerNatEstadoCivil').val();                    
                personal.nPerRelEstado=$('#chkbPerEstado').is(':checked') ? 1 :0;
                personal.nPerRelTipo=13;  
                personal.cPerDireccion=$.trim($('#txtcPerDireccion').val()); 
             $.ajax({
                url:Uti.Url.Base+'persona/natural/InsUpdNatural',
                type:'POST',
                data:{natural:personal},
                beforeSend:function(){Uti.Modal.Process('open');},
                success:function(response){  
                   var resultado=JSON.parse(response);
                   Uti.Modal.Message(resultado.Title,resultado.Description, resultado.Type, resultado.Function);
                   if(resultado.Type=="Exito"){
                        Personal._Clear.fnPersonal();
                       $('#dtPersonal').dataTable()._fnAjaxUpdate();                        
                   }
                },
                error: function (error) { Uti.Modal.Message(Uti.Message.Title.AssistantOperation, Uti.Message.Description.ErrorAjax, Uti.Message.Type.Error); },
                complete:function(complete){ Uti.Modal.Process();}
            })
          } 
        }          
       },
       _ChangeState:{
          fnPersonal:function(nPersonaID,nPerRelEstado){          
            $.ajax({
              url:Uti.Url.Base+'persona/natural/ChangeEstadoNatural',
              type:'POST',
              data:{nPersonaID:nPersonaID,nPerRelEstado:nPerRelEstado,nPerRelTipo:13 },
              beforeSend:function(){Uti.Modal.Process('open');},
              success:function(response){        
                 var resultado=JSON.parse(response);
                 Uti.Modal.Message(resultado.Title,resultado.Description, resultado.Type, resultado.Function);
                 if(resultado.Type=="Exito"){
                    Personal._Clear.fnPersonal();
                    $('#dtPersonal').dataTable()._fnAjaxUpdate();                        
                }
              },
              error: function (error) { Uti.Modal.Message(Uti.Message.Title.AssistantOperation, Uti.Message.Description.ErrorAjax, Uti.Message.Type.Error); },
              complete:function(complete){Uti.Modal.Process();}
            })    
         }
      },
      _Object:{
         fnPersonalByID:function(nPersonaID){
           $.ajax({
             url:Uti.Url.Base+'persona/natural/ObjectNatural',
             type:'POST',
             data:{nPersonaID:nPersonaID,nPerRelTipo:13},
             beforeSend:function(){Uti.Modal.Process('open',Uti.Message.Description.LoadingInformation);},
             success:function(response){
                var resultado=JSON.parse(response);
                Personal._Clear.fnPersonal();          
                $('#txtnPersonaID').val(resultado.nPersonaID);
                $('#txtcPerDocNro').val($.trim(resultado.cPerDocNro));
                $('#txtdPerFecNacimiento').val(resultado.dPerFecNacimiento);  
                $('#txtcPerNatApePaterno').val($.trim(resultado.cPerNatApePaterno));
                $('#txtcPerNatApeMaterno').val($.trim(resultado.cPerNatApeMaterno));
                $('#txtcPerNombre').val($.trim(resultado.cPerNombre));
                $('#cbonPerNatSexo').val(resultado.nPerNatSexo>0 ? resultado.nPerNatSexo: '');
                $('#cbonPerNatEstadoCivil').val(resultado.nPerNatEstadoCivil>0 ? resultado.nPerNatEstadoCivil :'');
                $('#chkbPerEstado').iCheck(resultado.nPerRelEstado==1 ? 'check':'uncheck');
                $('#txtcPerDireccion').val($.trim(resultado.cPerDireccion));
                $("#btnInsertarPersonal span").html('Editar&nbsp;&nbsp;');  
                $('#tabpanel ul li a:first').css({'cursor':'not-allowed'});
                $('#tabpanel ul li a[href=#tab-search]').bind('click', false); 
                $('#tabpanel ul li a[href=#tab-register]').tab('show');
                $('#btnBusNroDoc').hide();          
             },
             error: function (error) { Uti.Modal.Message(Uti.Message.Title.AssistantSearch, Uti.Message.Description.ErrorAjax, Uti.Message.Type.Error); },
             complete:function(complete){Uti.Modal.Process();}
           })   
        },
        fnPersonalByDNI:function(){
          if ($('#txtcPerDocNro').val().length<8){ 
            $('#txtcPerDocNro').focus();
            return;
          }; 
          if($('#iconBusNroDoc').hasClass('fa-question')) {
             $('#txtcPerDocNro').prop({'disabled':false,'value':''});             
             $('#iconBusNroDoc').removeClass('fa-question').addClass('fa-search');
             $('#btnBusNroDoc').attr({'data-title': 'Buscar DNI', 'data-original-title': 'Buscar DNI' });
             $('#txtnPersonaID').val('GENERADO');
             $('#txtcPerNatApePaterno,#txtcPerDireccion,#txtcPerNatApeMaterno,#txtcPerNombre,#txtdPerFecNacimiento').prop({ 'value': '', 'disabled': false });
             $('#cbonPerNatSexo,#cbonPerNatEstadoCivil').prop({ 'value': '', 'disabled': false });
             $('#chkbPerEstado').iCheck('check'); 
             $('#txtcPerDocNro').focus();
          }
          else{
          $.ajax({
             url:Uti.Url.Base+'persona/natural/ObjectNaturalByDni',
             type:'POST',
             data:{cPerDocNro:$('#txtcPerDocNro').val()},
             beforeSend:function(){Uti.Modal.Process('open',Uti.Message.Description.LoadingInformation);},
             success:function(response){
                 if(response=='null'){
                  $('#txtcPerDocNro').attr('disabled', true);
                  $('#iconBusNroDoc').removeClass('fa-search').addClass('fa-question');
                  $('#btnBusNroDoc').attr({'data-title': 'Nueva busqueda DNI', 'data-original-title': 'Nueva busqueda DNI' });
                  $('#txtnPersonaID').val('GENERADO');
                  $('#txtcPerNatApePaterno,#txtcPerDireccion,#txtcPerNatApeMaterno,#txtcPerNombre,#txtdPerFecNacimiento').prop({ 'value': '', 'disabled': false });
                  $('#cbonPerNatSexo,#cbonPerNatEstadoCivil').prop({ 'value': '', 'disabled': false });
                  $('#chkbPerEstado').iCheck('check'); 
                  $('#txtdPerFecNacimiento').focus();
                 }
                 else{
                  var resultado=JSON.parse(response);
                  Personal._Clear.fnPersonal();          
                  $('#txtnPersonaID').val(resultado.nPersonaID);
                  $('#txtcPerDocNro').val($.trim(resultado.cPerDocNro));
                  $('#txtdPerFecNacimiento').val(resultado.dPerFecNacimiento);  
                  $('#txtcPerNatApePaterno').val($.trim(resultado.cPerNatApePaterno));
                  $('#txtcPerNatApeMaterno').val($.trim(resultado.cPerNatApeMaterno));
                  $('#txtcPerNombre').val($.trim(resultado.cPerNombre));
                  $('#cbonPerNatSexo').val(resultado.nPerNatSexo>0 ? resultado.nPerNatSexo: '');
                  $('#cbonPerNatEstadoCivil').val(resultado.nPerNatEstadoCivil>0 ? resultado.nPerNatEstadoCivil :'');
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
        }        
      },
      _Search:{
         fnPersona:function(){
           Personal._fnDatatable();
            $('#txtscPerDocNro,#txtscPerFullName').keyup(function (event) {
                var keyCode = event.keyCode ? event.keyCode : event.which;
                if (!(keyCode == 32 || keyCode == '32')) {
                    if ($.trim($(this).val()) != "") {
                        Personal._fnDatatable();
                    }
                };
            }).keydown(function (event) {
                var keyCode = event.keyCode ? event.keyCode : event.which;
                if (keyCode == 8 || keyCode == '8') {
                    var count = 0;
                    if ($.trim($(this).val()) != '') {
                        count = 1;
                        Personal._fnDatatable();
                    }
                    else {
                        if (count == 1) {
                            Personal._fnDatatable();
                        }
                    }
                }
           })
          }
       },
      _fnDatatable: function () {
            var table = $('#dtPersonal').dataTable({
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
                'sAjaxSource': Uti.Url.Base + 'persona/natural/DatatablePersonalAll',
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
                    { 'bSortable': false, 'aTargets': [2], 'sClass': 'text-left' },
                    { 'bSortable': false, 'aTargets': [3], 'sClass': 'text-center' },
                    { 'bSortable': false, 'aTargets': [4], 'sClass': 'text-center' },
                    { 'bSortable': false, 'aTargets': [5], 'sClass': 'text-center' },
                    { 'bSortable': false, 'aTargets': [6], 'sClass': 'text-center' },
                    { 'bSortable': false, 'aTargets': [7], 'sClass': 'actions text-center' },
                    { 'bSortable': false, 'aTargets': [8], 'sClass': 'actions text-center' }
                ],
                'bSort': false,
                'rowCallback': function (row, data, dataIndex) {
                     //$('td', row).css('background-color', 'pink');                  
                    $(row).find('a[name=linkEditar]').click(function () {
                        Personal._Object.fnPersonalByID($(this).attr("tabindex"));       
                    }).tooltip();
                    $(row).find('a[name=linkDesactivar]').click(function () {                     
                        Personal._ChangeState.fnPersonal($(this).attr("tabindex"), 0); 
                    }).tooltip();
                    $(row).find('a[name=linkActivar]').click(function () {
                        Personal._ChangeState.fnPersonal($(this).attr("tabindex"), 1);
                    }).tooltip();
                }
            });                 
        }  
    }
    Personal._Init.fnStart();
})