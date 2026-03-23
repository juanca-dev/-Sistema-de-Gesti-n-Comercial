$(function(){
	var Articulo={
		_fnInit:function(){  
       Articulo._fnTabBlock();    
		   $('#btnInsertarArticulo').click(this._fnInsertUpdateArticulo); 
       $('#btnInsertarArticuloUnidad').on('click',function(){
        Articulo._fnInsertUpdatePresentacion();
      }); 
		   $('#btnNuevaArticulo').click(this._fnClear);
       $('#btnRetornar').click(function(){
            Articulo._fnTabBlock();
       })
           this._fnDatatable();
           this._fnKeyPressSearch();
           this._fnKeyPress();         
		},
    _fnKeyPress: function () { 
       $('#txtcArtNombre,#txtcArtDescripcion,#txtscArtNombre,#txtscArtDescripcion').keypress(function (event) {
           return Uti.KeyBoard.LettersAndNumbers(event);
       });
    },
    _fnTabUnLock:function(){
        $('#tabpanel ul li a:first').css({'cursor':'not-allowed'});
        $('#link-tab-register').css({'cursor':'not-allowed'});
        $('#tabpanel ul li a[href=#tab-search]').bind('click', false); 
        $('#tabpanel ul li a[href=#tab-register]').bind('click', false); 
        $('#tabpanel ul li a[href=#tab-presentacion]').tab('show'); 
        $('#link-tab-presentacion').css({'cursor':'pointer'}); 
    },
    _fnTabBlock:function(){
      $('#link-tab-presentacion').css({'cursor':'not-allowed'});
      $('#tabpanel ul li a[href=#tab-presentacion]').bind('click', false);
      $('#tabpanel ul li a:first').css({'cursor':'pointer'});
      $('#tabpanel ul li a[href=#tab-search]').unbind('click', false);
      $('#link-tab-register').css({'cursor':'pointer'});
      $('#tabpanel ul li a[href=#tab-register]').unbind('click', false); 
      $('#tabpanel ul li a[href=#tab-search]').tab('show'); 
      Articulo._fnClearPresentacion();
    },
		_fnClear:function(){      
            $('#txtnArticuloID').val('GENERADO');          
            $('#txtcArtNombre,#cbonTipoID,#cbonCategoriaID,#cbonUnidadMedidaID,#txtcArtPresAbreviacion').val('');
            $('#txtcArtPresAbreviacion,#txtnArtPresEquivalencia').val('');
            $('#cbonUnidadMedidaID,#txtnArtMasPreVenta').val('');
            $('#cbonTipoMonedaID').val(1);
            $('#txtcMasPresCodigoBarra,#txtcArtUNSPSCCodigo').val('');
            $('#txtnArtMasStockIni,#txtnArtMasStockMin,#txtnArtMasStockMax').val('')
            $('#hdnArtPresentacionID,#hdnArtMasPrecioID,#hdnArtMasStockID,#hdnTipoMonedaID').val(0);
            $('#chknArtEstado,#chkbArtMasStockIgv,#chkbArtMasStockAfecto').iCheck('check');
            $('#chkbArtMasStockIsc').iCheck('uncheck');
            $('#btnInsertarArticulo span').html('Guardar');           
            $('#FrmArticulo').parsley().reset();  
            $('#txtcArtNombre').focus();   
            $('#tabpanel ul li a:first').css({'cursor':'pointer'});
            $('#tabpanel ul li a[href=#tab-search]').unbind('click', false);  
		},
    _fnClearPresentacion(){
           $('#hdnArtPresentacionID,#hdnArtMasPrecioID').val('0');          
            $('#txtcArtPresAbreviacionNew,#cbonUnidadMedidaNewID,#txtnArtPresEquivalenciaNew,#txtnArtMasPreVentaNew,#txtcMasPresCodigoBarraNew').val('');
            $('#btnInsertarArticuloUnidad span').html('Guardar');           
            $('#FrmEquivalencia').parsley().reset();  
            $('#cbonUnidadMedidaNewID').focus();           
    },
		_fnInsertUpdateArticulo:function(){           
	  	   $('#FrmArticulo #txtcArtNombre,#cbonCategoriaID,#cbonTipoID').attr({'data-parsley-required':'true'});
         $('#FrmArticulo #cbonUnidadMedidaID,#txtcArtPresAbreviacion,#txtnArtPresEquivalencia').attr({'data-parsley-required':'true'});
         $('#FrmArticulo #cbonTipoMonedaID,#txtnArtMasPreVenta').attr({'data-parsley-required':'true'});
         $('#FrmArticulo').parsley().validate();
         if($('#FrmArticulo').parsley().isValid()) {
			$.ajax({
				url:Uti.Url.Base+'compra/articulo/InsUpdArticulo',
				type:'POST',
				data:{
                    //artmaster
                    nMasterID:$('#txtnArticuloID').val()=='GENERADO' ? 0 :$('#txtnArticuloID').val(),
    				        nTipoID:$('#cbonTipoID').val(),
                    cMasNombre:$.trim($('#txtcArtNombre').val()),
                    cArtUNSPSCCodigo:$.trim($('#txtcArtUNSPSCCodigo').val()),
                    nCategoriaID:$('#cbonCategoriaID').val(),
                    nMasEstado:$('#chknArtEstado').is(':checked') ? 1 :0,
                    //artmaspresentacion
                    nMasPresentacionID:$('#hdnArtPresentacionID').val(),
                    nUnidadMedidaID:$('#cbonUnidadMedidaID').val(),
                    cMasPresAbreviacion:$.trim($('#txtcArtPresAbreviacion').val()),
                    nMasPresEquivalencia:$('#txtnArtPresEquivalencia').val(),
                    cMasPresCodigoBarra:$('#txtcMasPresCodigoBarra').val(),
                    //artmasprecio
                    nArtMasPrecioID:$('#hdnArtMasPrecioID').val(),
                    nEstablecimientoID:$('#cbonEstablecimientoID').val(),
                    nTipoMonedaID:$('#cbonTipoMonedaID').val(),
                    nArtMasPreVenta:$('#txtnArtMasPreVenta').val(),
                    //artmasstock                    
                    nArtMasStockID:$('#hdnArtMasStockID').val(),
                    bArtMasStockIgv:$('#chkbArtMasStockIgv').is(':checked') ? 1 :0,
                    bArtMasStockIsc:$('#chkbArtMasStockIsc').is(':checked') ? 1 :0,
                    bArtMasStockAfecto:$('#chkbArtMasStockAfecto').is(':checked') ? 1 :0,
                    nArtMasStockIni:$('#txtnArtMasStockIni').val(),
                    nArtMasStockMin:$('#txtnArtMasStockMin').val(),
                    nArtMasStockMax:$('#txtnArtMasStockMax').val()
               },
				beforeSend:function(){Uti.Modal.Process('open');},
                success:function(response){				 
                   var resultado=JSON.parse(response);
                    Uti.Modal.Message(resultado.Title,resultado.Description, resultado.Type, resultado.Function);
                   if(resultado.Type=="Exito"){
                   	    Articulo._fnClear();
                        $('#dtArticulo').dataTable()._fnAjaxUpdate();                        
                   }
				},
				error: function (error) { Uti.Modal.Message(Uti.Message.Title.AssistantOperation, Uti.Message.Description.ErrorAjax, Uti.Message.Type.Error); },
				complete:function(complete){ Uti.Modal.Process();}
			})
		  }
		},
    _fnInsertUpdatePresentacion:function(){           
        $('#FrmEquivalencia #cbonUnidadMedidaNewID,#txtcArtPresAbreviacionNew,#txtnArtPresEquivalenciaNew,#txtnArtMasPreVentaNew').attr({'data-parsley-required':'true'});
        $('#FrmEquivalencia').parsley().validate();
        if($('#FrmEquivalencia').parsley().isValid()) {
          $.ajax({
            url:Uti.Url.Base+'compra/artpresentacion/InsUpdArtPresentacion',
            type:'POST',
            data:{
                nMasterID:$('#hdnArticuloNewID').val(),
                nMasPresentacionID:$('#hdnArtPresentacionID').val()=='0' ? 0 :$('#hdnArtPresentacionID').val(),
                nUnidadMedidaID:$('#cbonUnidadMedidaNewID').val(),
                cMasPresAbreviacion:$.trim($('#txtcArtPresAbreviacionNew').val()),
                nMasPresEquivalencia:$('#txtnArtPresEquivalenciaNew').val(),
                cMasPresCodigoBarra:$('#txtcMasPresCodigoBarraNew').val(),
                nArtMasPrecioID:$('#hdnArtMasPrecioID').val()=='0' ? 0 :$('#hdnArtMasPrecioID').val(),
                nEstablecimientoID:$('#cbonEstablecimientoID').val(),
                nArtMasPreVenta:$('#txtnArtMasPreVentaNew').val()
           },
            beforeSend:function(){Uti.Modal.Process('open');},
                    success:function(response){        
                       var resultado=JSON.parse(response);
                       Uti.Modal.Process();
                        Uti.Modal.Message(resultado.Title,resultado.Description, resultado.Type, resultado.Function);
                       if(resultado.Type=="Exito"){
                          Articulo._fnClearPresentacion();
                          Articulo._fnPresentacionList();                      
                       }
            },
            error: function (error) { Uti.Modal.Message(Uti.Message.Title.AssistantOperation, Uti.Message.Description.ErrorAjax, Uti.Message.Type.Error); },
            complete:function(complete){ Uti.Modal.Process();}
          })
      }
    },
		_fnChangeStateArticulo:function(nArticuloID,nArtEstado){
			$.ajax({
				url:Uti.Url.Base+'compra/articulo/ChangeEstadoArticulo',
				type:'POST',
				data:{nMasterID:nArticuloID,nMasEstado:nArtEstado},
                beforeSend:function(){Uti.Modal.Process('open');},
				success:function(response){				 
                   var resultado=JSON.parse(response);
                    Uti.Modal.Message(resultado.Title,resultado.Description, resultado.Type, resultado.Function);
                   if(resultado.Type=="Exito"){                   	  
                      $('#dtArticulo').dataTable()._fnAjaxUpdate();                        
                   }
				},
				error: function (error) { Uti.Modal.Message(Uti.Message.Title.AssistantOperation, Uti.Message.Description.ErrorAjax, Uti.Message.Type.Error); },
				complete:function(complete){Uti.Modal.Process();}
			})		  
		},
    _fnChangeStatePresentacion:function(nArtPresentacionID,nArtPresEstado){ 
      $.ajax({
        url:Uti.Url.Base+'compra/artpresentacion/ChangeEstadoArtPresentacion',
        type:'POST',
        data:{nMasPresentacionID:nArtPresentacionID,nMasPresEstado:nArtPresEstado},
        beforeSend:function(){Uti.Modal.Process('open');},
        success:function(response){        
           var resultado=JSON.parse(response);
           Uti.Modal.Process();
            Uti.Modal.Message(resultado.Title,resultado.Description, resultado.Type, resultado.Function);
            if(resultado.Type=="Exito"){                      
                Articulo._fnPresentacionList();                        
            }
        },
        error: function (error) { Uti.Modal.Message(Uti.Message.Title.AssistantOperation, Uti.Message.Description.ErrorAjax, Uti.Message.Type.Error); },
        complete:function(complete){Uti.Modal.Process();}
      })      
    },
    _fnChangeDefaultPresentacion:function(nArtPresentacionID){
      $.ajax({
        url:Uti.Url.Base+'compra/artpresentacion/ChangeDefaultArtPresentacion',
        type:'POST',
        data:{nMasPresentacionID:nArtPresentacionID,nMasterID:$('#hdnArticuloNewID').val()},
        beforeSend:function(){Uti.Modal.Process('open');},
        success:function(response){        
           var resultado=JSON.parse(response);          
            Uti.Modal.Message(resultado.Title,resultado.Description, resultado.Type, resultado.Function);
            if(resultado.Type=="Exito"){                      
               // Articulo._fnPresentacionList();                        
            }
        },
        error: function (error) { Uti.Modal.Message(Uti.Message.Title.AssistantOperation, Uti.Message.Description.ErrorAjax, Uti.Message.Type.Error); },
        complete:function(complete){Uti.Modal.Process();}
      })      
    },
		_fnKeyPressSearch:function(){
            $('#cbosnCategoriaID').on('change',function(){
                 Articulo._fnDatatable();;
            })
            $('#txtscArtNombre').keyup(function (event) {               
                var keyCode = event.keyCode ? event.keyCode : event.which;
                if (!(keyCode == 32 || keyCode == '32')) {
                    if ($.trim($(this).val()) != "") {
                        Articulo._fnDatatable();
                    }
                };
            }).keydown(function (event) {
                var keyCode = event.keyCode ? event.keyCode : event.which;
                if (keyCode == 8 || keyCode == '8') {
                    var count = 0;
                    if ($.trim($(this).val()) != '') {
                        count = 1;
                        Articulo._fnDatatable();
                    }
                    else {
                        if (count == 1) {
                            Articulo._fnDatatable();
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
    _fnArticuloByID:function(nArticuloID){          
           $.ajax({
             url:Uti.Url.Base+'compra/articulo/ObjectArticuloByID',
             type:'POST',
             data:{nMasterID:nArticuloID},
             beforeSend:function(){Uti.Modal.Process('open',Uti.Message.Description.LoadingInformation);},
             success:function(response){
                var resultado=JSON.parse(response);
                 Articulo._fnClear();
                $('#txtnArticuloID').val(resultado.nMasterID);
                $('#cbonTipoID').val(resultado.nTipoID);
                $('#txtcArtNombre').val($.trim(resultado.cMasNombre));
                $('#txtcArtUNSPSCCodigo').val(resultado.cArtUNSPSCCodigo) 
                $('#cbonCategoriaID').val(resultado.nCategoriaID);  
                $('#chknArtEstado').iCheck(resultado.nMasEstado==1 ? 'check':'uncheck');

                $('#hdnArtPresentacionID').val(resultado.nMasPresentacionID);
                $('#cbonUnidadMedidaID').val(resultado.nUnidadMedidaID);             
                $('#txtcArtPresAbreviacion').val($.trim(resultado.cMasPresAbreviacion));                 
                $('#txtnArtPresEquivalencia').val(resultado.nMasPresEquivalencia);  
                $('#txtcMasPresCodigoBarra').val(resultado.cMasPresCodigoBarra)   

                $('#hdnArtMasPrecioID').val(resultado.nArtMasPrecioID);
                $('#cbonTipoMonedaID').val(resultado.nTipoMonedaID);
                $('#txtnArtMasPreVenta').val(Uti.Format.Numeric2(Uti.Convert.Numeric(resultado.nArtMasPreVenta))); 
               
                $('#hdnArtMasStockID').val(resultado.nArtMasStockID);
                $('#chkbArtMasStockIgv').iCheck(resultado.bArtMasStockIgv==1 ? 'check':'uncheck');
                $('#chkbArtMasStockIsc').iCheck(resultado.bArtMasStockIsc==1 ? 'check':'uncheck');
                $('#chkbArtMasStockAfecto').iCheck(resultado.bArtMasStockAfecto==1 ? 'check':'uncheck');
                $('#txtnArtMasStockIni').val(resultado.nArtMasStockIni);
                $('#txtnArtMasStockMin').val(resultado.nArtMasStockMin);
                $('#txtnArtMasStockMax').val(resultado.nArtMasStockMax);

                $("#btnInsertarArticulo span").html('Editar&nbsp;&nbsp;'); 
                $('#tabpanel ul li a:first').css({'cursor':'not-allowed'});
                $('#tabpanel ul li a[href=#tab-search]').bind('click', false); 
                $('#tabpanel ul li a[href=#tab-register]').tab('show');
             },
             error: function (error) { Uti.Modal.Message(Uti.Message.Title.AssistantSearch, Uti.Message.Description.ErrorAjax, Uti.Message.Type.Error); },
             complete:function(complete){Uti.Modal.Process();}
           })  
         },

    _fnArtPresentacionByID:function(nArtPresentacionID){          
           $.ajax({
             url:Uti.Url.Base+'compra/artpresentacion/ObjectArtPresentacionByID',
             type:'POST',
             data:{nMasPresentacionID:nArtPresentacionID},
             beforeSend:function(){Uti.Modal.Process('open',Uti.Message.Description.LoadingInformation);},
             success:function(response){
                var resultado=JSON.parse(response);
                 Articulo._fnClearPresentacion();              
                $('#hdnArtPresentacionID').val(resultado.nMasPresentacionID);
                $('#hdnArtMasPrecioID').val(resultado.nArtMasPrecioID);
                $('#cbonUnidadMedidaNewID').val(resultado.nUnidadMedidaID);             
                $('#txtcArtPresAbreviacionNew').val($.trim(resultado.cMasPresAbreviacion));                 
                $('#txtnArtPresEquivalenciaNew').val(resultado.nMasPresEquivalencia);
                $('#txtcMasPresCodigoBarraNew').val(resultado.cMasPresCodigoBarra); 
                $('#txtnArtMasPreVentaNew').val(Uti.Format.Numeric2(Uti.Convert.Numeric(resultado.nArtMasPreVenta))); 
                $("#btnInsertarArticuloUnidad span").html('Editar&nbsp;&nbsp;');                 
             },
             error: function (error) { Uti.Modal.Message(Uti.Message.Title.AssistantSearch, Uti.Message.Description.ErrorAjax, Uti.Message.Type.Error); },
             complete:function(complete){Uti.Modal.Process();}
           })  
         },
    _fnPresentacionList:function(){
            $("#result_list_artpresentacion").html('');          
             $.ajax({
                   url:Uti.Url.Base+'compra/artpresentacion/ListArtPresentacionByID',
                   type:'POST',
                   data:{nMasterID:$('#hdnArticuloNewID').val()},
                   beforeSend:function(){Uti.Modal.Process('open',Uti.Message.Description.LoadingInformation);},
                   success:function(response){
                      var resultado=JSON.parse(response);
                      for(i=0;i<resultado.length;i++){                        
                        html = "<tr>"
                                   + "<td class='text-center'>" +  resultado[i].nMasPresentacionID + "</td>"
                                   + "<td>" + $.trim(resultado[i].cUnidMedNombre) + "</td>"
                                   + "<td class='text-center'>" + $.trim(resultado[i].cMasPresAbreviacion) + "</td>"
                                   + "<td class='text-right'>" + resultado[i].nMasPresEquivalencia + "</td>"                                   
                                   + "<td class='text-right'>" +Uti.Format.Numeric2(Uti.Convert.Numeric(resultado[i].nArtMasPreVenta)) + "</td>"
                                   + "<td class='text-center'>" + resultado[i].cMasPresCodigoBarra + "</td>"
                                   + "<td class='text-center'><label class='checkbox checkbox-custom-alt'><input type=radio value="+resultado[i].nMasPresentacionID+" name=optbArtPresDefecto id=optbArtPresDefecto"+resultado[i].nMasPresentacionID+" " + (resultado[i].bMasPresDefecto==1 ? 'checked=checked' :'') + " /><i></i></label></td>"
                                   + "<td class='text-center'>"
                                      +"<div class='onoffswitch green inline-block medium'>"
                                      + "<input type=checkbox name=onoffswitch class='onoffswitch-checkbox' " + (resultado[i].nMasPresEstado==1 ? 'checked=checked' :'') + " id=switch"+resultado[i].nMasPresentacionID+" value="+resultado[i].nMasPresentacionID+">"
                                        + "<label class='onoffswitch-label' for=switch"+resultado[i].nMasPresentacionID+">"
                                          + "<span class='onoffswitch-inner'></span>"
                                          + "<span class='onoffswitch-switch'></span>"
                                        + "</label>"
                                      + "</div>"
                                   +"</td>"                                   
                                   + "<td class='text-center'>"+(resultado[i].nMasPresEstado==1 ? '<a href="javascript:void(0)" name=linkEditar id=linkEditar'+resultado[i].nMasPresentacionID+' tabindex='+resultado[i].nMasPresentacionID+' class="btn btn-default btn-rounded-20 btn-xs pull-center" title=Editar  tabindex='+resultado[i].nMasPresentacionID+'><i class="fa fa-pencil text-primary"></i></a>' :'&nbsp;')+"</td>"
                               "</tr>";
                        $("#result_list_artpresentacion").append(html); 
                        $('#linkEditar'+resultado[i].nMasPresentacionID).click(function(){                       
                           Articulo._fnArtPresentacionByID($(this).attr('tabindex'));
                        }).tooltip(); 
                        $('#switch'+resultado[i].nMasPresentacionID).click(function(){
                           Articulo._fnChangeStatePresentacion($(this).val(),$(this).is(':checked')? 1: 0);
                        });
                        $('#optbArtPresDefecto'+resultado[i].nMasPresentacionID).click(function(){
                           Articulo._fnChangeDefaultPresentacion($(this).val());
                        });
                      }                      
                      Articulo._fnTabUnLock();              
                   },
                   error: function (error) { Uti.Modal.Message(Uti.Message.Title.AssistantSearch, Uti.Message.Description.ErrorAjax, Uti.Message.Type.Error); },
                   complete:function(complete){Uti.Modal.Process();}
            })            
    },
    _fnDatatable: function () {
            var table = $('#dtArticulo').dataTable({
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
                'sAjaxSource': Uti.Url.Base+'compra/articulo/DatatableAll',
                'fnServerParams': function (aoData) {
                    aoData.push(                        
                        { 'name': 'scMasNombre', 'value': $.trim($('#txtscArtNombre').val()) },
                        { 'name': 'snCategoriaID', 'value': $('#cbosnCategoriaID').val() }
                    );
                },
                'sPaginationType': 'full_numbers',
                'aoColumnDefs': [                  
                    { 'bSortable': false, 'aTargets': [0], 'sClass': 'text-center' },
                    { 'bSortable': false, 'aTargets': [1], 'sClass': 'text-left' },
                    { 'bSortable': false, 'aTargets': [2], 'sClass': 'text-left' },
                    { 'bSortable': false, 'aTargets': [3], 'sClass': 'text-center' },
                    { 'bSortable': false, 'aTargets': [4], 'sClass': 'text-center' },
                    { 'bSortable': false, 'aTargets': [5], 'sClass': 'text-right' },
                    { 'bSortable': false, 'aTargets': [6], 'sClass': 'text-center' },
                    { 'bSortable': false, 'aTargets': [7], 'sClass': 'actions text-center' },
                    { 'bSortable': false, 'aTargets': [8], 'sClass': 'actions text-center' },
                    { 'bSortable': false, 'aTargets': [9], 'sClass': 'actions text-center' },
                ],
                'bSort': false,
                'rowCallback': function (row, data, dataIndex) {
                     //$('td', row).css('background-color', 'pink');                  
                    $(row).find('a[name=linkEditar]').click(function () {
                       Articulo._fnArticuloByID(data[0]);                                         
                    }).tooltip();
                    $(row).find('a[name=linkDesactivar]').click(function () {                    	
                        Articulo._fnChangeStateArticulo(data[0], 0);//$(this).attr("tabindex")
                    }).tooltip();
                    $(row).find('a[name=linkActivar]').click(function () {
                        Articulo._fnChangeStateArticulo(data[0], 1);
                    }).tooltip();
                     $(row).find('a[name=linkUnidadMedida]').click(function () {
                       $('#hdnArticuloNewID').val(data[0]);
                       $('#txtcArtNombreTitle').val(data[1]);
                        Articulo._fnPresentacionList();
                    }).tooltip();
                }
            })         
    }
	};
	Articulo._fnInit();
})