$(function(){
  var Cargo={
    _fnInit:function(){
       $('#btnInsertarCargo').click(this._fnInsertUpdate); 
       $('#btnNuevaCargo').click(this._fnClear);
           this._fnDatatable();
           this._fnKeyPressSearch();  
           this._fnKeyPress();       
    },
   _fnKeyPress: function () { 
        $('#txtcCargoNombre,#txtscCargoNombre').keypress(function (event) {
           return Uti.KeyBoard.Letters(event);
        });
     },
    _fnClear:function(){                
            $('#txtcCargoNombre').val('');
            $('#chkbCargoEstado').iCheck('check');
            $('#btnInsertarCargo span').html('Guardar');
            $('#txtnCargoCodigo').val('GENERADO');
            $('#FrmCargo').parsley().reset();       
    },
    _fnInsertUpdate:function(){           
         $('#FrmCargo input:text').attr({'data-parsley-required':'true'});
            $('#FrmCargo').parsley().validate();
            if($('#FrmCargo').parsley().isValid()) {
      $.ajax({
        url:Uti.Url.Base+'persona/cargo/InsUpdCargo',
        type:'POST',
        data:{nCargoCodigo:$('#txtnCargoCodigo').val()=='GENERADO' ? 0 :$('#txtnCargoCodigo').val(),
        cCargoNombre:$.trim($('#txtcCargoNombre').val()),bCargoEstado:$('#chkbCargoEstado').is(':checked') ? 1 :0 },
        beforeSend:function(){Uti.Modal.Process('open');},
                success:function(response){        
                   var resultado=JSON.parse(response);
                    Uti.Modal.Message(resultado.Title,resultado.Description, resultado.Type, resultado.Function);
                   if(resultado.Type=="Exito"){
                        Cargo._fnClear();
                        $('#dtCargo').dataTable()._fnAjaxUpdate();                        
                   }
        },
        error: function (error) { Uti.Modal.Message(Uti.Message.Title.AssistantOperation, Uti.Message.Description.ErrorAjax, Uti.Message.Type.Error); },
        complete:function(complete){ Uti.Modal.Process();}
      })
      }
    },
    _fnChangeState:function(nCargoCodigo,bCargoEstado){  
            Cargo._fnClear();          
      $.ajax({
        url:Uti.Url.Base+'persona/cargo/ChangeEstadoCargo',
        type:'POST',
        data:{nCargoCodigo:nCargoCodigo,bCargoEstado:bCargoEstado},
                beforeSend:function(){Uti.Modal.Process('open');},
        success:function(response){        
                   var resultado=JSON.parse(response);
                    Uti.Modal.Message(resultado.Title,resultado.Description, resultado.Type, resultado.Function);
                   if(resultado.Type=="Exito"){
                      Cargo._fnClear();
                      $('#dtCargo').dataTable()._fnAjaxUpdate();                        
                   }
        },
        error: function (error) { Uti.Modal.Message(Uti.Message.Title.AssistantOperation, Uti.Message.Description.ErrorAjax, Uti.Message.Type.Error); },
        complete:function(complete){Uti.Modal.Process();}
      })      
    },
    _fnKeyPressSearch:function(){
            $('#txtscCargoNombre').keyup(function (event) {
                var keyCode = event.keyCode ? event.keyCode : event.which;
                if (!(keyCode == 32 || keyCode == '32')) {
                    if ($.trim($(this).val()) != "") {
                        Cargo._fnDatatable();
                    }
                };
            }).keydown(function (event) {
                var keyCode = event.keyCode ? event.keyCode : event.which;
                if (keyCode == 8 || keyCode == '8') {
                    var count = 0;
                    if ($.trim($(this).val()) != '') {
                        count = 1;
                        Cargo._fnDatatable();
                    }
                    else {
                        if (count == 1) {
                            Cargo._fnDatatable();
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
            var table = $('#dtCargo').dataTable({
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
                'sAjaxSource': Uti.Url.Base+'persona/cargo/DatatableCargoAll',
                'fnServerParams': function (aoData) {
                    aoData.push(                        
                        { 'name': 'scCampo', 'value': $.trim($('#txtscCargoNombre').val()) }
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
                         Cargo._fnClear();
                         Uti.Modal.Process('open',Uti.Message.Description.LoadingInformation);
                         $('#txtnCargoCodigo').val(data[2]);
                         $('#txtcCargoNombre').val(data[3]);
                         $('#chkbCargoEstado').iCheck('check');
                         $("#btnInsertarCargo span").html('Editar&nbsp;&nbsp;');
                        Uti.Modal.Process();                  
                    }).tooltip();
                    $(row).find('a[name=linkDesactivar]').click(function () {                     
                        Cargo._fnChangeState(data[2], 0);//$(this).attr("tabindex")
                    }).tooltip();
                    $(row).find('a[name=linkActivar]').click(function () {
                        Cargo._fnChangeState(data[2], 1);
                    }).tooltip();
                }
            })         
        }
  };
  Cargo._fnInit();
})