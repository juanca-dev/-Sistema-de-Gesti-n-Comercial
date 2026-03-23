$(function(){
  var Serie={
    _fnInit:function(){
	  $('#btnInsUpdSerie').click(this._fnInsertUpdate); 
	  $('#btnNewSerie').click(this._fnClear);      
      $('#cbosnVenSerieTipoComprobante').change(this._fnDatatable);      
      this._fnDatatable();
      this._fnSearch();         
	},
	_fnClear:function(){                   
      $('#cbonVenSerieTipoComprobante,#txtcVenSerieNumero,#txtnVenSerieCorrelativo,#txtnVenSerieInicia').val('');
      $('#txtcVenSerieFormatoCorrelativo').val('00000000'),$('#txtnVenSerieTermina').val('99999999');
      $('#chkbVenSerieEstado,#optElectronica').iCheck('check');
      $('#btnInsUpdSerie span').html('Guardar');
      $('#txtnVenSerieCodigo').val('GENERADO');
      $('#FrmSerie').parsley().reset();       
	},  
	_fnInsertUpdate:function(){
  	  $('#FrmSerie #txtcVenSerieNumero,#cbonVenSerieTipoComprobante,#txtnVenSerieCorrelativo,#txtcVenSerieFormatoCorrelativo,#txtnVenSerieInicia,#txtnVenSerieTermina').attr({'data-parsley-required':'true'});
      $('#FrmSerie').parsley().validate();
      if($('#FrmSerie').parsley().isValid()){               
  	    $.ajax({
  		  url:Uti.Url.Base+'Venta/Serie/InsUpdSerie',
  		  type:'POST',
  		  data:{
  		  	nVenSerieCodigo:$('#txtnVenSerieCodigo').val()=='GENERADO' ? 0 :$('#txtnVenSerieCodigo').val(),
            nVenSerieTipoEmision:$("input:radio[name=nVenSerieTipoEmision]:checked").val(),
            nVenSerieTipoComprobante:$('#cbonVenSerieTipoComprobante').val(),
    	    cVenSerieNumero:$.trim($('#txtcVenSerieNumero').val()),
    	    nVenSerieCorrelativo:$.trim($('#txtnVenSerieCorrelativo').val()),
    	    cVenSerieFormatoCorrelativo:$.trim($('#txtcVenSerieFormatoCorrelativo').val()),
    	    nVenSerieInicia:$.trim($('#txtnVenSerieInicia').val()),
    	    nVenSerieTermina:$.trim($('#txtnVenSerieTermina').val()),             
            bVenSerieEstado:$('#chkbVenSerieEstado').is(':checked') ? 1 :0
          },
          beforeSend:function(){Uti.Modal.Process('open');},
		  success:function(response){				 
             var resultado=JSON.parse(response);
             Uti.Modal.Message(resultado.Title,resultado.Description, resultado.Type, resultado.Function);
             if(resultado.Type=="Exito"){
            	 Serie._fnClear();
                 $('#dtSerie').dataTable()._fnAjaxUpdate();                        
             }
		  },
		  error:function(error){},
		  complete:function(complete){Uti.Modal.Process();}
		  })
		 }
	  },
	 _fnChangeState:function(nVenSerieCodigo,bVenSerieEstado){	
     Serie._fnClear();     	    
		 $.ajax({
			url:Uti.Url.Base+'Venta/Serie/ChangeStateSerie',
			type:'POST',
			data:{nVenSerieCodigo:nVenSerieCodigo,bVenSerieEstado:bVenSerieEstado},
      beforeSend:function(){Uti.Modal.Process('open');},
			success:function(response){				 
              var resultado=JSON.parse(response);
              Uti.Modal.Message(resultado.Title,resultado.Description, resultado.Type, resultado.Function);
              if(resultado.Type=="Exito"){            	 
                $('#dtSerie').dataTable()._fnAjaxUpdate();                        
              }
			},
			error:function(error){},
			complete:function(complete){Uti.Modal.Process();}
		  })		  
		},
		_fnSearch:function(){
            $('#txtscVenSerieNumero').keyup(function (event) {
                var keyCode = event.keyCode ? event.keyCode : event.which;
                if (!(keyCode == 32 || keyCode == '32')) {
                    if ($.trim($(this).val()) != "") {
                        Serie._fnDatatable();
                    }
                };
            }).keydown(function (event) {
                var keyCode = event.keyCode ? event.keyCode : event.which;
                if (keyCode == 8 || keyCode == '8') {
                    var count = 0;
                    if ($.trim($(this).val()) != '') {
                        count = 1;
                        Serie._fnDatatable();
                    }
                    else {
                        if (count == 1) {
                            Serie._fnDatatable();
                        }
                    }
                }
       });
	 }, 
	_fnDatatable: function () {
        var table = $('#dtSerie').dataTable({
         'oLanguage': {'sUrl': Uti.DataTable.sUrl},
         'bProcessing': true,
         'bServerSide': true,
         'iDisplayLength': Uti.DataTable.iDisplayLength.NumRows10,              
         'sDom': '<r>t<Fp>',
         'bJQueryUI': false,
         'bAutoWidth': false,
         'bDestroy': true,
         'sServerMethod': "POST",
         'sAjaxSource': Uti.Url.Base + 'Venta/Serie/DatatableSerieAll',
         'fnServerParams': function (aoData) {
             aoData.push(                        
                  { 'name': 'scCampo', 'value': $.trim($('#txtscVenSerieNumero').val()) },
                  { 'name': 'snCampo', 'value': $('#cbosnVenSerieTipoComprobante').val() }
                );
          },
          'sPaginationType': 'full_numbers',
          'aoColumnDefs': [
                    { 'bSortable': false, 'aTargets': [0], 'sClass': 'actions text-center' },
                    { 'bSortable': false, 'aTargets': [1], 'sClass': 'actions text-center' },
                    { 'bSortable': false, 'aTargets': [2], 'sClass': 'actions text-center' },
                    { 'bSortable': false, 'aTargets': [3], 'sClass': 'text-center' },
                    { 'bSortable': false, 'aTargets': [4], 'sClass': 'text-center' },
                    { 'bSortable': false, 'aTargets': [5], 'sClass': 'text-center' },
                    { 'bSortable': false, 'aTargets': [6], 'sClass': 'text-center' },
                    { 'bSortable': false, 'aTargets': [7], 'sClass': 'text-center' },
                    { 'bSortable': false, 'aTargets': [8], 'sClass': 'text-center' }
                   // { 'bSortable': false, 'aTargets': [9], 'sClass': 'text-center' }
            ],
           'bSort': false,
           'rowCallback': function (row, data, dataIndex){ 
               $(row).find('a[name=linkEditar]').click(function(posicion,controls) {
                  Serie._fnClear();   
                  Uti.Modal.Process('open','Cargando...');
                  $('#txtnVenSerieCodigo').val($(this).attr('nvenseriecodigo'));
                  nVenSerieTipoEmision=$(this).attr('nvenserietipoemision');               
                  $('input:radio[name=nVenSerieTipoEmision]').each(function(index,control){
                     if($(control).val()==nVenSerieTipoEmision){
                        $(control).iCheck('check');
                        return;
                     }
                  });                         
                  $('#cbonVenSerieTipoComprobante').val($(this).attr('nVenSerieTipoComprobante'));
                  $('#txtcVenSerieNumero').val($.trim(data[4]));
                  $('#txtnVenSerieCorrelativo').val($.trim(data[5]));
                  $('#txtcVenSerieFormatoCorrelativo').val($.trim($(this).attr('cVenSerieFormatoCorrelativo')));
                  $('#txtnVenSerieInicia').val($.trim(data[6]));
                  $('#txtnVenSerieTermina').val($.trim(data[7]));
                  $('#chkbVenSerieEstado').iCheck('check');
                  $("#btnInsUpdSerie span").html('Editar&nbsp;&nbsp;');
                  Uti.Modal.Process();                  
               }).tooltip();;
               $(row).find('a[name=linkDesactivar]').click(function (){
                  Serie._fnChangeState($(this).attr("tabindex"), 0);
               }).tooltip();;
               $(row).find('a[name=linkActivar]').click(function(){                              	  
                  Serie._fnChangeState($(this).attr("tabindex"), 1);
               }).tooltip();;                     
            }
          })            
        }      
	};
	Serie._fnInit();
})