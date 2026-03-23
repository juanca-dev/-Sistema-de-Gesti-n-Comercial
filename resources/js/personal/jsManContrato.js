 $(function(){
   var Contrato={
      _fnInit:function(){ 
           Contrato._Tab.fnDesactivarTabRegister();
           Start();
           function Start(){            
             $("#cbosnPersonaID").chosen({ no_results_text: "no  se encontro",
                 width:"100%" });
             $('#btnNuevaContrato').on('click',function(){
               Contrato._Other.fnNuevoContrato();
             });
             $('#btnInsertarContrato').on('click',function(){
                Contrato._InsertUpdate.fnContrato();
             });
             $('#btnRetornarBusqueda').on('click',function(){
               Contrato._Clear.fnContrato();
             });
             $('#cbosnPersonaID').change(function(){
              Contrato._Datatable.fnContrato();
             });
             
           }
      },
      _Clear:{
          fnContrato:function(){
            $('#txtdPerConFecIngreso,#txtdPerConFecTermino,#cbonAreaID,#cbonCargoID').val('');
            $('#chknPerConEstado').iCheck('check');
            $('#btnInsertarContrato span').html('Guardar');
            $('#txtnPerContratoID').val('GENERADO');
            $('#FrmContrato').parsley().reset(); 
            Contrato._Other.fnRetornarBusqueda();
          }           
      },
      _Other:{
         fnNuevoContrato:function(){
           if($('#cbosnPersonaID').val()=='0'){           
            return $('#cbosnPersonaID').focus();
           };
           activo=$('#result_list_contrato tr:first td:eq(5) span').hasClass('bg-greensea');
           if(activo){
             Uti.Modal.Message(Uti.Message.Title.AssistantOperation,'Tiene un contrato sin culminar,debe dar de baja al contrato', Uti.Message.Type.Aviso); 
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
      _InsertUpdate:{
          fnContrato:function(){          
           $('#FrmContrato #txtdPerConFecIngreso,#txtdPerConFecTermino').attr({'data-parsley-required':'true'});
           $('#FrmContrato select').attr({'data-parsley-required':'true'});
           $('#FrmContrato').parsley().validate();
           if($('#FrmContrato').parsley().isValid()) {            
             $.ajax({
                url:Uti.Url.Base+'persona/contrato/InsertUpdateContrato',
                type:'POST',
                data:{
                   nPerContratoID:$('#txtnPerContratoID').val()=='GENERADO' ? 0 :$('#txtnPerContratoID').val(),
                   nPersonaID:$('#cbosnPersonaID').val(),
                   nAreaID:$('#cbonAreaID').val(),
                   nCargoID:$('#cbonCargoID').val(),
                   dPerConFecIngreso:$('#txtdPerConFecIngreso').val(),
                   dPerConFecTermino:$('#txtdPerConFecTermino').val(),
                   nPerConEstado:$('#chknPerConEstado').is(':checked') ? 1 :0
                  },
                beforeSend:function(){Uti.Modal.Process('open');},
                success:function(response){  
                   var resultado=JSON.parse(response);
                   Uti.Modal.Message(resultado.Title,resultado.Description, resultado.Type, resultado.Function);
                   if(resultado.Type=="Exito"){
                        Contrato._Clear.fnContrato();
                        $('#dtContrato').dataTable()._fnAjaxUpdate();                        
                   }
                },
                error: function (error) { Uti.Modal.Message(Uti.Message.Title.AssistantOperation, Uti.Message.Description.ErrorAjax, Uti.Message.Type.Error); },
                complete:function(complete){ Uti.Modal.Process();}
               })
             }            
          }
       },
        _ChangeState:{
          fnContrato:function(nPerContratoID,nPerConEstado){          
            $.ajax({
              url:Uti.Url.Base+'persona/contrato/ChangeEstadoContrato',
              type:'POST',
              data:{nPerContratoID:nPerContratoID,nPerConEstado:nPerConEstado},
              beforeSend:function(){Uti.Modal.Process('open');},
              success:function(response){        
                 var resultado=JSON.parse(response);
                 Uti.Modal.Message(resultado.Title,resultado.Description, resultado.Type, resultado.Function);
                 if(resultado.Type=="Exito"){                    
                    $('#dtContrato').dataTable()._fnAjaxUpdate();                        
                }
              },
              error: function (error) { Uti.Modal.Message(Uti.Message.Title.AssistantOperation, Uti.Message.Description.ErrorAjax, Uti.Message.Type.Error); },
              complete:function(complete){Uti.Modal.Process();}
            })    
         }
      },
      _Object:{
         fnContratoByID:function(nPerContratoID){
           $.ajax({
             url:Uti.Url.Base+'persona/contrato/ObjectContratoByID',
             type:'POST',
             data:{nPerContratoID:nPerContratoID},
             beforeSend:function(){Uti.Modal.Process('open',Uti.Message.Description.LoadingInformation);},
             success:function(response){
                var resultado=JSON.parse(response);
                Contrato._Clear.fnContrato();          
                $('#txtnPerContratoID').val(resultado.nPerContratoID);
                $('#cbonAreaID').val($.trim(resultado.nAreaID));
                $('#cbonCargoID').val(resultado.nCargoID);  
                $('#txtdPerConFecIngreso').val(resultado.dPerConFecIngreso);
                $('#txtdPerConFecTermino').val(resultado.dPerConFecTermino);                
                $('#chknPerConEstado').iCheck(resultado.nPerConEstado==1 ? 'check':'uncheck');
                $("#btnInsertarContrato span").html('Editar&nbsp;&nbsp;');  
                $('#tabpanel ul li a:first').css({'cursor':'not-allowed'});
                $('#tabpanel ul li a[href=#tab-search]').bind('click', false); 
                $('#tabpanel ul li a[href=#tab-register]').tab('show').css({'cursor':'pointer'});                        
             },
             error: function (error) { Uti.Modal.Message(Uti.Message.Title.AssistantSearch, Uti.Message.Description.ErrorAjax, Uti.Message.Type.Error); },
             complete:function(complete){Uti.Modal.Process();}
           })  
          } 
        },
       _Datatable:{
           fnContrato:function(){
               var table = $('#dtContrato').dataTable({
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
                'sAjaxSource': Uti.Url.Base + 'persona/contrato/DatatableContratoAll',
                'fnServerParams': function (aoData) {
                    aoData.push(                        
                        { 'name': 'snPersonaID', 'value': $('#cbosnPersonaID').val() }                         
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
                    { 'bSortable': false, 'aTargets': [6], 'sClass': 'actions text-center' },
                    { 'bSortable': false, 'aTargets': [7], 'sClass': 'actions text-center' }
                ],
                'bSort': false,
                'rowCallback': function (row, data, dataIndex) {
                     //$('td', row).css('background-color', 'pink');                  
                    $(row).find('a[name=linkEditar]').click(function () {
                        Contrato._Object.fnContratoByID(data[0]);       
                    }).tooltip();
                    $(row).find('a[name=linkDesactivar]').click(function () {                     
                        Contrato._ChangeState.fnContrato(data[0],0); 
                    }).tooltip();
                    $(row).find('a[name=linkActivar]').click(function () {
                       Contrato._ChangeState.fnContrato(data[0],1); 
                    }).tooltip();
                }
             });  
           }
       }
     }
     Contrato._fnInit();
});