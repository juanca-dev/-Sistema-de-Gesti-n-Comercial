$(function(){
    var Usuario={
        _fnInit:function(){
           $('#btnInsUpdUsuario').click(this._fnInsertUpdate); 
           $('#btnNewUsuario').click(this._fnClear);
           $('#txtcPerApePaterno,#txtcPerApeMaterno,#txtcPerNombre').keyup(function(){
             $('#txtcPerFulName').val($('#txtcPerApePaterno').val().concat(' ',$('#txtcPerApeMaterno').val(),' ',$('#txtcPerNombre').val()))
           });
           $('#btnBusPersona').on('click',function(){
              $('#modal_search_persona').modal({
               backdrop: 'static', keyboard: false
               });
              Usuario._fnKeyPressSearchPersona();
           })
           this._fnWizard();
           this._fnDatatable();
           this._fnKeyPressSearch();  
           this._fnTreeView();       
        },
        _fnWizard:function(){
            var wizard=$('#rootwizard').bootstrapWizard({
              onTabShow: function(tab, navigation, index) {
                  var $total = navigation.find('li').length;
                  var $current = index+1;                 
                  if($current >= $total) {
                      $('#rootwizard').find('.pager .next').hide();
                      $('#rootwizard').find('.pager .finish').show();
                      $('#rootwizard').find('.pager .finish').removeClass('disabled');
                   } else {
                      $('#rootwizard').find('.pager .next').show();
                      $('#rootwizard').find('.pager .finish').hide();
                   }
               },
              onNext: function(tab, navigation, index) {  
                 switch (index){
                    case 1:                    
                         $('#FrmPersona #txtcPerApePaterno,#txtcPerApeMaterno,#txtcPerNombre,#cbocPerDocTipo').attr({'data-parsley-required':'true'});
                           $('#FrmPersona').parsley().validate();
                           if(!($('#FrmPersona').parsley().isValid())) { 
                             return false;
                           }                     
                       break;
                    case 2:  
                         $('#FrmUsuario #txtcPerFulName,#txtcUsuUsuario,#txtcUsuClave').attr({'data-parsley-required':'true'});
                           $('#FrmUsuario').parsley().validate();
                           if(!($('#FrmUsuario').parsley().isValid())) { 
                             return false;
                           }                        
                      break;                    
                 }                                              
               },
               onTabClick: function(tab, navigation, index){                             
                    var countTabs = navigation.find("li").length; 
                    var tabIndex =$(tab).index(); 
                    var current = (index + 1); 
                    if (current < countTabs+1) {
                        if (tabIndex < current) {
                            return false;
                        }
                    }                 
                  }                  
              });
         },
        _fnClear:function(){ 
            $('#txtcPerDocNro,#txtcPerApePaterno,#txtcPerApeMaterno,#txtcPerNombre').val('');             
            $('#txtcUsuUsuario,#txtcUsuClave,#txtcPerFulName').val('');
            $('#chkbUsuEstado').iCheck('check');
            $('#btnInsUpdUsuario span').html('Guardar');
            $('#txtnPerCodigo').val('GENERADO');
            $("#TreeViewPermiso input:checkbox[name=chkPermiso]").prop("checked",false);
            $('#rootwizard').bootstrapWizard('show',0);
            $('#FrmUsuario').parsley().reset();
            $('#FrmPersona').parsley().reset(); 
            $('#hdcAccion').val('INSERT');            
        },
        _fnInsertUpdate:function(){           
           $('#FrmUsuario input:text').attr({'data-parsley-required':'true'});
            $('#FrmUsuario').parsley().validate();
            if($('#FrmUsuario').parsley().isValid()) {
            var user=Object();
                user.cAccion=$('#hdcAccion').val();
                user.persona=new Object({
                    nPersonaID:$('#txtnPerCodigo').val()=='GENERADO' ? 0 : $('#txtnPerCodigo').val(),
                    cPerDocTipo:$('#cbocPerDocTipo').val(),                   
                    cPerDocNro:$.trim($('#txtcPerDocNro').val()),
                    cPerApePaterno:$.trim($('#txtcPerApePaterno').val()),
                    cPerApeMaterno:$.trim($('#txtcPerApeMaterno').val()),
                    cPerApellido:$.trim($('#txtcPerApePaterno').val())+' '+$.trim($('#txtcPerApeMaterno').val()),                    
                    cPerNombre:$.trim($('#txtcPerNombre').val())                     
                });               
                user.usuario=new Object({
                    nUsuarioID:user.persona.nPersonaID,
                    cUsuUsuario:$.trim($('#txtcUsuUsuario').val()),
                    cUsuClave:$.trim($('#txtcUsuClave').val()),
                    bUsuEstado:$('#chkbUsuEstado').is(':checked') ? 1 :0
                });               
                user.permiso=new Array();
                $('#TreeViewPermiso input:checkbox[name=chkPermiso]:checked').each(function(posicion,valor){
                    user.permiso.push({
                        nUsuarioID:user.persona.nPersonaID,
                        nPaginaID:$(valor).val()
                    });
                });
            $.ajax({
                url:Uti.Url.Base+'seguridad/Usuario/InsUpdTranUsuario',
                type:'POST',
                data:{usuario:user},
                beforeSend:function(){Uti.Modal.Process('open');},
                success:function(response){              
                   var resultado=JSON.parse(response);
                    Uti.Modal.Message(resultado.Title,resultado.Description, resultado.Type, resultado.Function);
                   if(resultado.Type=="Exito"){
                        Usuario._fnClear();
                        $('#dtUsuario').dataTable()._fnAjaxUpdate();                        
                   }
                },
                error: function (error) { Uti.Modal.Message(Uti.Message.Title.AssistantOperation, Uti.Message.Description.ErrorAjax, Uti.Message.Type.Error); },
                complete:function(complete){ Uti.Modal.Process();}
            })
          }
        },
        _fnChangeState:function(nUsuCodigo,bUsuEstado){         
            $.ajax({
                url:Uti.Url.Base+'seguridad/usuario/ChangeEstadoUsuario',
                type:'POST',
                data:{nUsuCodigo:nUsuCodigo,bUsuEstado:bUsuEstado},
                beforeSend:function(){Uti.Modal.Process('open');},
                success:function(response){              
                   var resultado=JSON.parse(response);
                    Uti.Modal.Message(resultado.Title,resultado.Description, resultado.Type, resultado.Function);
                   if(resultado.Type=="Exito"){
                      Usuario._fnClear();
                      $('#dtUsuario').dataTable()._fnAjaxUpdate();                        
                   }
                },
                error: function (error) { Uti.Modal.Message(Uti.Message.Title.AssistantOperation, Uti.Message.Description.ErrorAjax, Uti.Message.Type.Error); },
                complete:function(complete){Uti.Modal.Process();}
            })        
        },
        _fnObject:function(nUsuCodigo){
           $.ajax({
             url:Uti.Url.Base+'seguridad/Usuario/ObjectUsuario',
             type:'POST',
             data:{nUsuCodigo:nUsuCodigo},
             beforeSend:function(){Uti.Modal.Process('open',Uti.Message.Description.LoadingInformation);},
             success:function(response){     
                Usuario._fnClear();         
                var resultado=JSON.parse(response);
                //Uti.Modal.Message(resultado.Title,resultado.Description, resultado.Type, resultado.Function);
               $('#hdcAccion').val('UPDATE');
               if(resultado.length>0){                          
                  $('#txtnPerCodigo').val(resultado[0].nUsuCodigo);
                  $('#txtcPerDocNro').val($.trim(resultado[0].cPerDocNro));
                  $('#txtcPerApePaterno').val($.trim(resultado[0].cPerNatApePaterno));
                  $('#txtcPerApeMaterno').val($.trim(resultado[0].cPerNatApeMaterno));
                  $('#txtcPerNombre').val(resultado[0].cPerNombre).keyup(); 
                  $('#txtcUsuUsuario').val(resultado[0].cUsuUsuario);
                  $('#txtcUsuClave').val(resultado[0].cUsuClave);                
                  for(i=0;i<resultado.length;i++){                   
                     $("#TreeViewPermiso input:checkbox[name=chkPermiso]").each(function(){
                        if ($(this).val() == resultado[i].nPagCodigo){
                           $(this).prop('checked',true);
                           return;                                                   
                        }
                     }) 
                  }                               
                }
                $("#btnInsUpdUsuario span").html('Editar&nbsp;&nbsp;');              
             },
             error: function (error) { Uti.Modal.Message(Uti.Message.Title.AssistantSearch, Uti.Message.Description.ErrorAjax, Uti.Message.Type.Error); },
             complete:function(complete){Uti.Modal.Process();}
           })   
        },
        _fnKeyPressSearch:function(){
            $('#txtscUsuUsuario').keyup(function (event) {
                var keyCode = event.keyCode ? event.keyCode : event.which;
                if (!(keyCode == 32 || keyCode == '32')) {
                    if ($.trim($(this).val()) != "") {
                        Usuario._fnDatatable();
                    }
                };
            }).keydown(function (event) {
                var keyCode = event.keyCode ? event.keyCode : event.which;
                if (keyCode == 8 || keyCode == '8') {
                    var count = 0;
                    if ($.trim($(this).val()) != '') {
                        count = 1;
                        Usuario._fnDatatable();
                    }
                    else {
                        if (count == 1) {
                            Usuario._fnDatatable();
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
            var table = $('#dtUsuario').dataTable({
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
                'sAjaxSource': Uti.Url.Base+'seguridad/Usuario/DatatableUsuarioAll',
                'fnServerParams': function (aoData) {
                    aoData.push(                        
                        { 'name': 'scCampo', 'value': $.trim($('#txtscUsuUsuario').val()) }
                    );
                },
                'sPaginationType': 'full_numbers',
                'aoColumnDefs': [
                    { 'bSortable': false, 'aTargets': [0], 'sClass': 'actions text-center' },
                    { 'bSortable': false, 'aTargets': [1], 'sClass': 'actions text-center' },
                    { 'bSortable': false, 'aTargets': [2], 'sClass': 'text-center' },
                    { 'bSortable': false, 'aTargets': [3], 'sClass': 'text-left' },
                    { 'bSortable': false, 'aTargets': [4], 'sClass': 'text-left' },
                    { 'bSortable': false, 'aTargets': [5], 'sClass': 'text-center' },
                    { 'bSortable': false, 'aTargets': [6], 'sClass': 'text-center' }
                ],
                'bSort': false,
                'rowCallback': function (row, data, dataIndex) {
                     //$('td', row).css('background-color', 'pink');                  
                    $(row).find('a[name=linkEditar]').click(function () {                        
                         Usuario._fnObject(data[2]);
                    }).tooltip();
                    $(row).find('a[name=linkDesactivar]').click(function () {                       
                        Usuario._fnChangeState(data[2], 0);//$(this).attr("tabindex")
                    }).tooltip();
                    $(row).find('a[name=linkActivar]').click(function () {
                        Usuario._fnChangeState(data[2], 1);
                    }).tooltip();
                }
            });           
        },    
        _fnKeyPressSearchPersona:function(){
           Usuario._fnDatatablePersona();
            $('#txtscPerDocNro,#txtscPerFullName').keyup(function (event) {
                var keyCode = event.keyCode ? event.keyCode : event.which;
                if (!(keyCode == 32 || keyCode == '32')) {
                    if ($.trim($(this).val()) != "") {
                        Usuario._fnDatatablePersona();
                    }
                };
            }).keydown(function (event) {
                var keyCode = event.keyCode ? event.keyCode : event.which;
                if (keyCode == 8 || keyCode == '8') {
                    var count = 0;
                    if ($.trim($(this).val()) != '') {
                        count = 1;
                        Usuario._fnDatatablePersona();
                    }
                    else {
                        if (count == 1) {
                            Usuario._fnDatatablePersona();
                        }
                    }
                }
           })
         },   
        _fnDatatablePersona: function () {
            var table = $('#dtPersona').dataTable({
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
                'sAjaxSource': Uti.Url.Base+'seguridad/Usuario/DatatablePersona',
                'fnServerParams': function (aoData) {
                    aoData.push(
                        { 'name': 'scPerDocNro', 'value': $.trim($('#txtscPerDocNro').val()) },
                        { 'name': 'scPerFullName', 'value': $('#txtscPerFullName').val() }
                    );
                },
                'sPaginationType': 'full_numbers',
                'aoColumnDefs': [
                    { 'bSortable': false, 'aTargets': [0], 'sClass': 'actions text-center' },
                    { 'bSortable': false, 'aTargets': [1], 'sClass': 'actions text-left' },
                    { 'bSortable': false, 'aTargets': [2], 'sClass': 'actions text-left' },
                    { 'bSortable': false, 'aTargets': [3], 'sClass': 'text-left' }
                ],
                'bSort': false,
                'rowCallback': function (row, data, dataIndex) {
                     //$('td', row).css('background-color', 'pink');                  
                    $(row).find('a[name=linkSeleccionar]').click(function () {                        
                         $('#txtnPerCodigo').val($(this).attr('tabindex'));
                         $('#hdcAccion').val('INSERT');
                         $('#txtcPerDocNro').val($(this).text());
                         $('#txtcPerApePaterno').val(data[1]);
                         $('#txtcPerApeMaterno').val(data[2]);
                         $('#txtcPerNombre').val(data[3]);
                         $('#modal_search_persona').modal('hide');
                         $('#txtcPerNombre').keyup();
                    }).tooltip();
                }
            });           
        },
        _fnTreeView:function(){   
          $('#TreeViewPermiso').html("<img src="+base_url + "resources/images/ajax-loader.gif />");
            $.post(Uti.Url.Base+ "seguridad/Usuario/TreeViewCheckBox", { },function (data) {              
               $('#TreeViewPermiso').html(data).treeview({
                 collapsed: true,
                 animated: "medium",
                 control: "#sidetreecontrol",
                 persist: "location"
               });
               $("#TreeViewPermiso input[type='checkbox']").change(function () {
                $(this).siblings('ul')
                       .find("input[type='checkbox']")
                       .prop('checked', this.checked);
            });                   
           });
        }           
    };
    Usuario._fnInit();
})