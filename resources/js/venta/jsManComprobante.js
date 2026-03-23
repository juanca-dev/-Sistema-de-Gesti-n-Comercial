$(function(){
   var Comprobante=function(){
   let item = 0 ;
   let linea =new Object();
   return{
       _Init:{
         fnStart:function(){
            this.fnControl();
            Comprobante._Other.fnFacturaBoletaRecibo();
            Comprobante._KeyBoard.fnKeyPress();
            Comprobante._Autocomplete.fnArticulo();
            Comprobante._Autocomplete.fnClienteByDocumento();
            Comprobante._Autocomplete.fnClienteByFullName();
            Comprobante._Datatable.fnComprobante();
         },
         fnControl: function () {
             $('#btnBusArtNombre').on('click',function(){
               $('#hdsnTipoID').val(0);
               $("#hdsnMasterID").val(0);
               $('#hdsnMasPresentacionID').val(0);
               $('#hdsnMasPresEquivalencia').val(0); 
               $("#txtscArtNombre").prop({ 'value': '', 'disabled': false });
               $('#iconBusArtNombre').removeClass('fa-question').addClass('fa-search');
               $('#hdscUnidMedNombre').val('');                   
               $('#txtnVenComLinePrecio,#txtnVenComLineCantidad,#txtnVenComLineImporte').val('');
               $('#txtscArtNombre').focus();
             });
             $('#cbonTipoMonedaID').on('change',function(){
                $('#txtnVenComTasa').val('');
                if($(this).val()==1){
                  $('#txtnVenComTasa').val('1.0');
                }else{
                  $('#txtnVenComTasa').focus();
                }
             });
             $('#btnAddProduct').on('click',function(){
                 Comprobante._Other.fnAddItemCompra();
             });
             $('#txtnVenComLineCantidad').keypress(function (event) {
                var keyCode = event.keyCode ? event.keyCode : event.which;
                if (keyCode == 13 || keyCode == '13') {
                   Comprobante._Other.fnAddItemCompra();
                }
             });
              $('#txtnVenComLineCantidad,#txtnVenComLineImporte').keyup(function () { Comprobante._Other.fnCalcularTotal(); });

             $('#btnBusClieNroDoc').on('click',function(){
                 Comprobante._Clear.fnCliente();                 
                 Comprobante._Search.fnClienteByTipoDocAndNroDoc();                 
             });
              $('#btnAddClieNroDoc').on('click',function(){
                 Comprobante._Clear.fnCliente();                 
                 Comprobante._Other.fnAddCliente();                 
             });
             $('#btnBusNroDoc').on('click',function(){ 
                 Comprobante._Search.fnClienteByNroDocumento(); 
             });
             $('#btnBusNroDocApi').on('click',function(){
                Comprobante._Search.fnClienteInfoNroDocumentoApiRest();
             });
             $('#btnInsertarCliente').on('click',function(){  
                Comprobante._InsertUpdate.fnInsCliente(); 
             });
             $('#btnNewComprobante').on('click',function(){
                Comprobante._Clear.fnComprobante();
             });
             $('#btnInsUpComprobante').on('click',function(){
                Comprobante._InsertUpdate.fnComprobante();
             });
             $('#btn-modal-yes').on('click',function(){
                Comprobante._Delete.fnComprobante();
              });
             $('#cbonTipoCalculoIgvID').on('change',function(){
                Comprobante._Other.fnTotales();
             });
             $('input:radio[name=nTipoEmisionID]').on('change', function () { Comprobante._Other.fnFacturaBoletaRecibo();});

         }
       },
       _Other:{                
               fnAddItemCompra: function () {                
                   nVenComLineItem = parseInt($("#list_item_venta tr").length) + 1;
                   nMasPresentacionID = $('#hdsnMasPresentacionID');
                   nMasterID=$('#hdsnMasterID');
                   nTipoID=$('#hdsnTipoID');
                   cVenComLineProducto = $("#txtscArtNombre");  
                   cVenComLineUnidMedida = $('#hdscUnidMedNombre');                 
                   nVenComLineCantidad = $("#txtnVenComLineCantidad");
                   nVenComLinePrecio = $("#txtnVenComLinePrecio");
                   nVenComLineImporte = $("#txtnVenComLineImporte");
                   nMasPresEquivalencia =$("#hdsnMasPresEquivalencia")
                   if (cVenComLineProducto.val() == '') {
                       cVenComLineProducto.focus();
                   }
                   else if (nVenComLineCantidad.val() == "" || nVenComLineCantidad.val() == 0) {
                       nVenComLineCantidad.focus();
                   }
                   else if (nVenComLinePrecio.val() == "" || nVenComLinePrecio.val() == 0) {
                       nVenComLinePrecio.focus();
                   }
                   else {
                       existe = 0;
                       $("#list_item_venta tr").each(function (index, valor) {
                           trnMasterID = $(valor).children("td").eq(1).find("input:hidden[name=hdnMasterID]").val();
                           trnMasPresentacionID = $(valor).children("td").eq(1).find("input:hidden[name=hdnMasPresentacionID]").val();                            
                           if (nMasterID.val() == trnMasterID && nMasPresentacionID.val() == trnMasPresentacionID) {
                               Uti.Modal.Message(Uti.Message.Title.AssistantSearch, "El articulo : " + cVenComLineProducto.val() + " ya ha sido agregado", Uti.Message.Type.Aviso);
                               existe = 1;
                               return;
                           }
                       });
                       if (existe == 0) {
                           item += 1;
                           linea.item = item;
                           linea.nVenComLineItem = nVenComLineItem;
                           linea.nMasPresentacionID = nMasPresentacionID.val();
                           linea.nMasterID = nMasterID.val();
                           linea.nTipoID = nTipoID.val();
                           linea.cVenComLineProducto = cVenComLineProducto.val().split('-')[0];
                           linea.cVenComLineUnidMedida = cVenComLineUnidMedida.val();
                           linea.nVenComLinePrecio = nVenComLinePrecio.val();
                           linea.nVenComLineCantidad = nVenComLineCantidad.val();
                           linea.nVenComLineImporte = nVenComLineImporte.val();
                           linea.nMasPresEquivalencia =nMasPresEquivalencia.val();
                           Comprobante._Other.fnGrillaLinea();
                           Comprobante._Other.fnTotales();   
                       };
                       nMasterID.val(0),nMasPresentacionID.val(0),nTipoID.val(0),cVenComLineProducto.prop({'value':'', 'disabled': false }).focus();
                       cVenComLineUnidMedida.val(''),nVenComLineCantidad.val(''),nVenComLinePrecio.val(''),nVenComLineImporte.val(''),nMasPresEquivalencia.val(0);
                   };
                $('#iconBusArtNombre').removeClass('fa-question').addClass('fa-search'); 
              },
              fnDelItemCompra: function (control) {
                   fila = $(control).parent().parent().index();
                   $("#list_item_venta tr:eq(" + fila + ")").fadeOut(400, function () {
                       $(this).remove();
                       Comprobante._Other.fnTotales();
                       var count = 0;
                       $("#list_item_venta tr").each(function (index, valor) {
                           count += 1;
                           $(valor).children("td").eq(0).text(count);
                       });                        
                   });
               },
              fnCalcularTotal: function () {
                 nVenComLineCantidad = $("#txtnVenComLineCantidad").val() == "" ? 0 : $("#txtnVenComLineCantidad").val();
                 nVenVenLinePrecio = $("#txtnVenComLinePrecio").val() == "" ? 0 : $("#txtnVenComLinePrecio").val();
                 nVenLineImporte = parseFloat(nVenComLineCantidad) * parseFloat(nVenVenLinePrecio);                     
                 $("#txtnVenComLineImporte").val(Uti.Format.Numeric2(nVenLineImporte));                    
              },
              fnCalcularTotalByFila: function (control) {
                    fila = $(control).parent().parent().index();                    
                    punitario = Uti.Convert.Numeric($("#list_item_venta tr:eq(" + fila + ") td:eq(3)").find("input:text[name=txtnVenComLinePrecio]").val());
                    cantidad = Uti.Convert.Numeric($("#list_item_venta tr:eq(" + fila + ") td:eq(4)").find("input:text[name=txtnVenComLineCantidad]").val());
                    importe = parseFloat(punitario * parseFloat(cantidad == 0 ? 0 : cantidad == "" ? 0 : cantidad));
                    $("#list_item_venta tr:eq(" + fila + ") td:eq(5)").find("input:text[name=txtnVenComLineImporte]").val(Uti.Format.Numeric2(importe));
                    this.fnTotales();
              },
              fnTotales: function () {
                    let sumImporte = 0, sumIGV = 0;
                    nTipoCalculoIgvID = $('#cbonTipoCalculoIgvID').val();
                    let nVenComLinePorcentajeIGV = 18; 
                    $("#list_item_venta tr").each(function (index, fila) {                        
                       let nVenComLinePrecio = parseFloat($(fila).children("td").eq(3).find("input:text[name=txtnVenComLinePrecio]").val());
                       let nVenComLineCantidad = parseFloat($(fila).children("td").eq(4).find("input:text[name=txtnVenComLineCantidad]").val());
                       let nVenComLineImporte = parseFloat(nVenComLinePrecio * parseFloat(nVenComLineCantidad==0 ? 0 : nVenComLineCantidad=='' ? 0 : nVenComLineCantidad));
                       let nVenComLineTotal = nVenComLineImporte;
                       if (nTipoCalculoIgvID == 1) {
                          nVenComLineTotal = nVenComLineImporte / (1 + nVenComLinePorcentajeIGV/100);
                          nVenComLineIGV = nVenComLineTotal * (nVenComLinePorcentajeIGV / 100);
                       }
                       if (nTipoCalculoIgvID == 2) {                                 
                           nVenComLineIGV = nVenComLineTotal * (nVenComLinePorcentajeIGV/100);                                  
                       }
                       if (nTipoCalculoIgvID == 3) {                                  
                           nVenComLineIGV = 0;
                       }
                       sumImporte += nVenComLineTotal;
                       sumIGV += nVenComLineIGV;
                    });
                    $('#tdSubTotal').text(isNaN(sumImporte) ? '0.0': Uti.Format.Numeric2(sumImporte));
                    $('#tdIgv').text(isNaN(sumIGV) ? '0.0' : Uti.Format.Numeric2(sumIGV));                     
                    $('#tdTotal').text(isNaN(sumImporte+sumIGV) ? '0.0' : Uti.Format.Numeric2(sumImporte+sumIGV));               
              },
              fnGrillaLinea:function(){
                 html = "<tr>"
                       + "<td class='text-center'>" + linea.nVenComLineItem + "</td>"
                       + "<td><input type=hidden name=hdnMasPresentacionID value=" + linea.nMasPresentacionID + " />"
                       + "<input type=hidden name=hdnMasterID value=" + linea.nMasterID + " />"
                       + "<input type=hidden name=hdnTipoID value=" + linea.nTipoID + " />"
                       + "<input type=hidden name=hdnMasPresEquivalencia value=" + linea.nMasPresEquivalencia + " />" + $.trim(linea.cVenComLineProducto) + "</td>"
                       + "<td class='text-center'>" + linea.cVenComLineUnidMedida + "</td>"
                       + "<td><input type=text value=" + linea.nVenComLinePrecio + " name=txtnVenComLinePrecio id=txtnVenComLinePrecio" + linea.item + " class='form-control input-sm' style='text-align:right;padding-right:4px;min-width:100px' onkeypress='return Uti.KeyBoard.Decimal(event,this,2);' /></td>"
                       + "<td><input type=text value=" + linea.nVenComLineCantidad + " name=txtnVenComLineCantidad id=txtnVenComLineCantidad" + linea.item + " class='form-control input-sm' style='text-align:right;padding-right:4px;min-width:100px' onkeypress='return Uti.KeyBoard.Decimal(event,this,2);' /></td>"
                       + "<td><input type=text value=" + linea.nVenComLineImporte + " name=txtnVenComLineImporte class='form-control input-sm' style='text-align:right;padding-right:4px;min-width:100px' disabled=disabled /></td>"
                       + "<td class='text-center'><a href=javascript:void(0)  id=linkEliminar" + linea.item + " class='btn btn-danger btn-xs rounded tooltips' data-toggle=tooltip data-placement=top data-title=Eliminar data-original-title=Eliminar><i class='fa fa-times'></i></a></td>"
                      "</tr>";
                      $("#list_item_venta").append(html);
                      $('#txtnVenComLinePrecio' + linea.item).keyup(function () {
                         Comprobante._Other.fnCalcularTotalByFila($(this));
                      });
                      $('#txtnVenComLineCantidad' + linea.item).keyup(function () {
                         Comprobante._Other.fnCalcularTotalByFila($(this));
                      });
                      $('#linkEliminar' + linea.item).click(function () {
                         Comprobante._Other.fnDelItemCompra($(this));
                      }).tooltip();                        
              },
              fnFacturaBoletaRecibo:function(){
                 let nTipoEmisionID = $("input:radio[name=nTipoEmisionID]:checked").val();
                    $.ajax({
                        url: Uti.Url.Base + '/venta/apertura/ListFacturaBoletaRecibo',
                        type: 'POST',
                        async: true,
                        cache: true,
                        data: {
                            nEstablecimientoID: $('#cbonEstablecimientoID option:selected').val(), 
                            nTipoEmisionID: nTipoEmisionID
                        },
                      //beforeSend:function(){Uti.Modal.Process('open',Uti.Message.Description.LoadingInformation);},
                        success: function (response) {
                           var resultado=JSON.parse(response);
                            Uti.Modal.Message(resultado.Title, resultado.Description, resultado.Type, resultado.Function);
                            var html = '';
                            $('#hdnVenSerieCodigoF,#hdnVenSerieCodigoB,#hdnVenSerieCodigoRC,#hdnVenSerieTipoEmisionF,#hdnVenSerieTipoEmisionB,#hdnVenSerieTipoEmisionRC').val(0);
                            $('#txtcVenSerieNumeroF,#txtcVenSerieCorrelativoF,#txtcVenSerieNumeroB,#txtcVenSerieCorrelativoB').prop({ 'value': '', 'disabled': (nTipoEmisionID == 3 ? false : true) });
                            $('#txtcVenSerieNumeroRC,#txtcVenSerieCorrelativoRC').val('');
                            if (resultado.length > 0) {
                                for (i = 0; i < resultado.length; i++) {
                                  $('#hdnVenCajaID').val(resultado[i].nVenCajaID);
                                  $('#txtcVenCajKeyCode').val(resultado[i].cVenCajKeyCode);
                                    if (resultado[i].nTipoComprobanteID == 1) {
                                        $('#hdnVenSerieCodigoF').val(resultado[i].nVenSerieID);
                                        $('#hdnVenSerieTipoEmisionF').val(resultado[i].nTipoEmisionID);
                                        $('#txtcVenSerieNumeroF').prop({'value': resultado[i].cVenSerieNumero, 'disabled': 'disabled'});
                                        $('#txtcVenSerieCorrelativoF').val(resultado[i].cVenSerieLastCorrelativo);                                      
                                    }
                                    else if (resultado[i].nTipoComprobanteID == 3) { 
                                        $('#hdnVenSerieCodigoB').val(resultado[i].nVenSerieID);
                                        $('#hdnVenSerieTipoEmisionB').val(resultado[i].nTipoEmisionID);
                                        $('#txtcVenSerieNumeroB').prop({ 'value': resultado[i].cVenSerieNumero,'disabled':'disabled'});
                                        $('#txtcVenSerieCorrelativoB').val(resultado[i].cVenSerieLastCorrelativo);
                                    }                               
                                    else {
                                        $('#hdnVenSerieCodigoRC').val(resultado[i].nVenSerieID);
                                        $('#hdnVenSerieTipoEmisionRC').val(resultado[i].nTipoEmisionID);
                                        $('#txtcVenSerieNumeroRC').val(resultado[i].cVenSerieNumero);
                                        $('#txtcVenSerieCorrelativoRC').val(resultado[i].cVenSerieLastCorrelativo);
                                    }
                                }
                            }
                            else {
                               
                            }
                        },
                        error: function (error) { Uti.Modal.Message(Uti.Message.Title.AssistantOperation, Uti.Message.Description.ErrorAjax, Uti.Message.Type.Error); },
                        complete: function (complete) {
                            // Uti.Modal.Process();
                        }
                    });
              },
              fnAddCliente:function(){
                   $('#txtcPerDocNro').val($('#txtcPerClieDocNro').val());
                   $('#modal_cliente').modal({
                         backdrop: 'static', keyboard: false
                     }); 
                     if($('#cboTipoDocumento').val()>22){ 
                        $('.juridica').hide(),$('.natural').show();
                        $('#lblcPerDocNro').text('DNI');
                        $('#txtcPerDocNro').attr('maxlength','8');
                        $('#lblcPerNatApePaterno').text('Apellido paterno'); 
                        $('#lblcPerNombre').text('Nombres'); 
                        $('#btnBusNroDocApi span').html('&nbsp;&nbsp;RENIEC');    
                     }else{
                        $('.juridica').show(),$('.natural').hide();
                        $('#lblcPerNatApePaterno').text('Razón social'); 
                        $('#lblcPerNombre').text('Nombre comercial');
                        $('#lblcPerDocNro').text('RUC');
                        $('#txtcPerDocNro').attr('maxlength','11');                        
                        $('#btnBusNroDocApi span').html('&nbsp;&nbsp;SUNAT');
                     }
              }
        },      
       _Clear:{
          fnCliente:function(){
             $('#txtcPerDocNro,#txtcPerDireccion,#txtdPerFecNacimiento,#txtcPerNatApePaterno,#txtcPerNatApeMaterno,#txtcPerNombre').prop({'value':'','disabled':false});
             $('#cbonPerNatSexo,#cbonPerNatEstadoCivil').prop({'value':'','disabled':false}); 
             $('#txtnPersonaID').val('GENERADO');
             $('#chkbPerEstado').iCheck('check'); 
             $('#FrmCliente').parsley().reset(); 
             if($('#iconBusNroDoc').hasClass('fa-question')) {
               $('#txtcPerDocNro').prop({'disabled':false,'value':''});             
               $('#iconBusNroDoc').removeClass('fa-question').addClass('fa-search');
               $('#btnBusNroDoc').attr({'data-title': 'Buscar nro documento', 'data-original-title': 'Buscar nro documento' });
             }
         },
         fnComprobante:function(){
           $('#FrmComprobante').parsley().reset(); 
           $('#btnBusClieNroDoc').click();
           $('#cbonTipoMonedaID').val('1');
           $('#txtnVenComTasa').val('1.0');
           $('#cbonCondicionPagoID').val('1');            
           $('#btnBusArtNombre').click();                 
           $('#btnInsUpComprobante span').html('Guardar');
           $('#hdnVenComprobanteID').val('0');
           $('input:radio[name=nTipoEmisionID]').attr('disabled',false);           
           $('#tabpanel ul li a:first').css({'cursor':'pointer'});
           $('#tabpanel ul li a[href=#tab-search]').unbind('click', false); 
           $("#list_item_venta").html('');
           Comprobante._Other.fnTotales(); 
           Comprobante._Other.fnFacturaBoletaRecibo();                             
          }
       },
       _KeyBoard: {
          fnKeyPress: function () {
            $('#txtcPerClieDocNro').keypress(function (event) {
               return Uti.KeyBoard.Numbers(event);
            }); 
            $('#txtnVenComLinePrecio,#txtnVenComLineCantidad').keypress(function (event) {
               return Uti.KeyBoard.Decimal(event, $(this), 2);
            });
            $('#txtscVenComSerie,#txtscVenComCorrelativo,#txtscPerDocNroCliente').keypress(function(event){
             var keyCode = event.keyCode ? event.keyCode : event.which;
               if (keyCode == 13 || keyCode == '13') {
                 event.preventDefault();  
                 Comprobante._Datatable.fnComprobante(); 
                }                            
              });
            }
       },
       _Search:{
          fnClienteByTipoDocAndNroDoc:function(){           
      	    if ($('#txtcPerClieDocNro').val().length<$('#cboTipoDocumento option:selected').attr('maxlength')){ 
              $('#txtcPerClieDocNro').focus(); 
              return;
            }; 
            if($('#iconBusClieNroDoc').hasClass('fa-question')) {
             $('#txtcPerClieDocNro,#txtcClieFullName').prop({'disabled':false,'value':''}); 
             $('#cboTipoDocumento').prop('disabled',false); 
             $('#iconBusClieNroDoc').removeClass('fa-question').addClass('fa-search');
             $('#btnBusClieNroDoc').attr({'data-title': 'Buscar nro documento', 'data-original-title': 'Buscar nro documento' });
             $('#hdnClienteID,#txtcClieFullName,#txtcClieDireccion').val(''); 
             $('#txtcPerClieDocNro').focus();
            }
            else{
              $.ajax({
             url:Uti.Url.Base+'persona/juridica/ObjectJuridicaBy_nPerRelTipo_cPerDocTipo_cPerDocNro',
             type:'POST',
             data:{nPerRelTipo:16,cPerDocTipo:$('#cboTipoDocumento option:selected').attr('tabindex'),cPerDocNro:$('#txtcPerClieDocNro').val()},             
             beforeSend:function(){Uti.Modal.Process('open',Uti.Message.Description.LoadingInformation);},
             success:function(response){
             	 $('#btnBusClieNroDoc').attr({'data-title': 'Nueva busqueda', 'data-original-title': 'Nueva busqueda' });
                 $('#iconBusClieNroDoc').removeClass('fa-search').addClass('fa-question');                 
                 $('#txtcPerClieDocNro,#cboTipoDocumento').attr('disabled', true); 
                 $('#hdnClienteID').val(''); 
                 if(response=='null'){
                 	 $('#txtcPerDocNro').val($('#txtcPerClieDocNro').val());
                 	 $('#modal_cliente').modal({
                     		 backdrop: 'static', keyboard: false
                     }); 
                     if($('#cboTipoDocumento').val()>22){ 
                       	$('.juridica').hide(),$('.natural').show();
                        $('#lblcPerDocNro').text('DNI');
                        $('#txtcPerDocNro').attr('maxlength','8');
                       	$('#lblcPerNatApePaterno').text('Apellido paterno'); 
                       	$('#lblcPerNombre').text('Nombres'); 
                        $('#btnBusNroDocApi span').html('&nbsp;&nbsp;RENIEC');   	
                     }else{
                       	$('.juridica').show(),$('.natural').hide();
                       	$('#lblcPerNatApePaterno').text('Razón social'); 
                       	$('#lblcPerNombre').text('Nombre comercial');
                        $('#lblcPerDocNro').text('RUC');
                        $('#txtcPerDocNro').attr('maxlength','11');                        
                        $('#btnBusNroDocApi span').html('&nbsp;&nbsp;SUNAT');
                     }
                 }
                 else{
                   var resultado=JSON.parse(response); 
                   $('#hdnClienteID').val(resultado.nPersonaID);  
                   $('#txtcClieFullName').prop({'value':$.trim(resultado.cPerApellido+' '+resultado.cPerNombre),'disabled':true}); 
                   $('#txtcClieDireccion').val($.trim(resultado.cPerDireccion)); 
                 }               
             },
             error: function (error) { Uti.Modal.Message(Uti.Message.Title.AssistantSearch, Uti.Message.Description.ErrorAjax, Uti.Message.Type.Error); },
             complete:function(complete){Uti.Modal.Process();}
             });
             }
      	   }, 
      	  fnClienteByNroDocumento:function(){
          let tipo_documento=$('#cboTipoDocumento option:selected');
          if ($('#txtcPerDocNro').val().length<tipo_documento.attr('maxlength')){ 
            $('#txtcPerDocNro').focus();
            return;
          }; 
          if($('#iconBusNroDoc').hasClass('fa-question')) {
             $('#txtcPerDocNro').prop({'disabled':false,'value':''});             
             $('#iconBusNroDoc').removeClass('fa-question').addClass('fa-search');
             $('#btnBusNroDoc').attr({'data-title': 'Buscar '+tipo_documento.attr('title'), 'data-original-title': 'Buscar '+tipo_documento.attr('title') });
             $('#txtnPersonaID').val('GENERADO');
             $('#txtcPerNatApePaterno,#txtcPerDireccion,#txtcPerNatApeMaterno,#txtcPerNombre,#txtdPerFecNacimiento').prop({ 'value': '', 'disabled': false });
             $('#cbonPerNatSexo,#cbonPerNatEstadoCivil,#cbonPerJurTipo,#cbonPerJurEstado').prop({ 'value': '', 'disabled': false });
             $('#chkbPerEstado').iCheck('check'); 
             $('#txtcPerDocNro').focus();
          }
          else{
            $.ajax({
               url:Uti.Url.Base+'persona/'+ (tipo_documento.val()==1 ? 'natural/ObjectNaturalByDni' : 'juridica/ObjectJuridicaByRuc'),
               type:'POST',
               data:{cPerDocNro:$('#txtcPerDocNro').val()},
               beforeSend:function(){Uti.Modal.Process('open',Uti.Message.Description.LoadingInformation);},
               success:function(response){
                   if($.trim(response)=='null' ||response==null){
                    $('#txtcPerDocNro').attr('disabled', true);
                    $('#iconBusNroDoc').removeClass('fa-search').addClass('fa-question');
                    $('#btnBusNroDoc').attr({'data-title': 'Nueva busqueda '+tipo_documento.attr('title'), 'data-original-title': 'Nueva busqueda '+tipo_documento.attr('title') });
                    $('#txtnPersonaID').val('GENERADO');
                    $('#txtcPerNatApePaterno,#txtcPerDireccion,#txtcPerNatApeMaterno,#txtcPerNombre,#txtdPerFecNacimiento').prop({ 'value': '', 'disabled': false });
                    $('#cbonPerNatSexo,#cbonPerNatEstadoCivil').prop({ 'value': '', 'disabled': false });
                    $('#chkbPerEstado').iCheck('check'); 
                    $('#txtdPerFecNacimiento').focus();
                   }
                   else{
                    var resultado=JSON.parse(response);                       
                    $('#txtnPersonaID').val(resultado.nPersonaID);
                    $('#txtcPerDocNro').val($.trim(resultado.cPerDocNro));
                    $('#txtdPerFecNacimiento').val(resultado.dPerFecNacimiento);             
                    $('#txtcPerNombre').val($.trim(resultado.cPerNombre));
                    $('#chkbPerEstado').iCheck('check'); 
                    $('#txtcPerDireccion').val($.trim(resultado.cPerDireccion));
                    $('#txtcPerDocNro').attr('disabled', true);
                    $('#iconBusNroDoc').removeClass('fa-search').addClass('fa-question'); 
                    if(tipo_documento.val()==1){
                      $('#txtcPerNatApePaterno').val($.trim(resultado.cPerNatApePaterno));
                      $('#txtcPerNatApeMaterno').val($.trim(resultado.cPerNatApeMaterno));
                      $('#cbonPerNatSexo').val(resultado.nPerNatSexo>0 ? resultado.nPerNatSexo: '');
                      $('#cbonPerNatEstadoCivil').val(resultado.nPerNatEstadoCivil>0 ? resultado.nPerNatEstadoCivil :'');
                    }
                    else{
                       $('#txtcPerNatApePaterno').val($.trim(resultado.cPerApellido));
                       $('#cbonPerJurTipo').val(resultado.nPerJurTipo>0 ? resultado.nPerJurTipo: '');
                       $('#cbonPerJurEstado').val(resultado.nPerJurEstado>0 ? resultado.nPerJurEstado :'');
                    }
                  }                   
               },
               error: function (error) { Uti.Modal.Message(Uti.Message.Title.AssistantSearch, Uti.Message.Description.ErrorAjax, Uti.Message.Type.Error); },
               complete:function(complete){Uti.Modal.Process();}
             }) 
           } 
         },
         fnClienteInfoNroDocumentoApiRest:function(){
            let tipo_documento=$('#cboTipoDocumento option:selected');
            if ($('#txtcPerDocNro').val().length<tipo_documento.attr('maxlength')){ 
              $('#txtcPerDocNro').focus();
              return;
            }; 
            if($('#iconBusNroDoc').hasClass('fa-question')) {
               $('#txtcPerDocNro').prop({'disabled':false,'value':''});             
               $('#iconBusNroDoc').removeClass('fa-question').addClass('fa-search');
               $('#btnBusNroDoc').attr({'data-title': 'Buscar '+tipo_documento.attr('title'), 'data-original-title': 'Buscar '+tipo_documento.attr('title') });
               $('#txtnPersonaID').val('GENERADO');
               $('#txtcPerNatApePaterno,#txtcPerDireccion,#txtcPerNatApeMaterno,#txtcPerNombre,#txtdPerFecNacimiento').prop({ 'value': '', 'disabled': false });
               $('#cbonPerNatSexo,#cbonPerNatEstadoCivil,#cbonPerJurTipo,#cbonPerJurEstado').prop({ 'value': '', 'disabled': false });
               $('#chkbPerEstado').iCheck('check'); 
               $('#txtcPerDocNro').focus();
            }
            else{
              var proxy = 'https://cors-anywhere.herokuapp.com/';
              var myUrl ='http://www.servicios.negocioscastillo.com/api/Reniec/getInfoPersonaByDNI';
              var data={Dni:$('#txtcPerDocNro').val()};             
              if(tipo_documento.val()==11){
                 myUrl ='http://www.servicios.negocioscastillo.com/api/Sunat/getInfoPersonaByRUC';              
                 data={Ruc:$('#txtcPerDocNro').val()}
              };
              $.ajax({
               url: proxy + myUrl,
               type:'GET',
               data:data,
               beforeSend:function(){Uti.Modal.Process('open',Uti.Message.Description.LoadingInformation);},
               success:function(resultado){
                  if($.trim(resultado.State)=='Ok'){
                      //var resultado=JSON.parse(response);                       
                      //$('#txtnPersonaID').val(resultado.nPersonaID);
                      $('#chkbPerEstado').iCheck('check'); 
                      $('#txtcPerDocNro').attr('disabled', true);
                      $('#iconBusNroDoc').removeClass('fa-search').addClass('fa-question'); 
                      if(tipo_documento.val()>19){
                        $('#txtcPerNombre').prop({'value':$.trim(resultado.Nombres),'disabled':true});
                        $('#txtcPerDocNro').val($.trim(resultado.Dni));
                        $('#txtcPerNatApePaterno').prop({'value':$.trim(resultado.ApellidoPaterno),'disabled':true});
                        $('#txtcPerNatApeMaterno').prop({'value':$.trim(resultado.ApellidoMaterno),'disabled':true});
                        $('#cbonPerNatSexo').val('');
                        $('#cbonPerNatEstadoCivil').val('');
                        $('#txtcPerDireccion').val('');
                        $('#txtdPerFecNacimiento').val('');                     
                      }
                      else{
                        let FechaInicioActividad=$.trim(resultado.FechaInicioActividad).split('/').reverse().join('-');
                         $('#txtcPerDocNro').val($.trim(resultado.Ruc));
                         $("#txtcPerNatApePaterno").prop({ 'value': $.trim(resultado.RazonSocial), 'disabled': true });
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
                   }
                   else{                    
                    $('#txtcPerDocNro').attr('disabled', true);
                    $('#iconBusNroDoc').removeClass('fa-search').addClass('fa-question');
                    $('#btnBusNroDoc').attr({'data-title': 'Nueva busqueda '+tipo_documento.attr('title'), 'data-original-title': 'Nueva busqueda '+tipo_documento.attr('title') });
                    $('#txtnPersonaID').val('GENERADO');
                    $('#txtcPerNatApePaterno,#txtcPerDireccion,#txtcPerNatApeMaterno,#txtcPerNombre,#txtdPerFecNacimiento').prop({ 'value': '', 'disabled': false });
                    $('#cbonPerNatSexo,#cbonPerNatEstadoCivil').prop({ 'value': '', 'disabled': false });
                    $('#chkbPerEstado').iCheck('check'); 
                    $('#txtdPerFecNacimiento').focus();
                     Uti.Modal.Message(Uti.Message.Title.AssistantSearch,$.trim(resultado.Mensaje), Uti.Message.Type.Aviso);
                  }                   
               },
               error: function (error) { Uti.Modal.Message(Uti.Message.Title.AssistantSearch, Uti.Message.Description.ErrorAjax, Uti.Message.Type.Error); },
               complete:function(complete){Uti.Modal.Process();}
             })
           }
         },
         fnComprobanteByID:function(nVenComprobanteID){
            $.ajax({
             url:Uti.Url.Base+'venta/comprobante/ObjectComprobanteByID',
             type:'POST',
             data:{nVenComprobanteID:nVenComprobanteID},
             beforeSend:function(){Uti.Modal.Process('open',Uti.Message.Description.LoadingInformation);},
             success:function(response){
                var resultado=JSON.parse(response);
                $('#hdnClienteID').val(resultado.nClienteID);   
                $('#txtcPerClieDocNro').val(resultado.cPerDocNro);
                $('#txtcClieFullName').val($.trim(resultado.cPerFullName));
                $('#txtcClieDireccion').val($.trim(resultado.cClieDireccion));
                $('#cbonTipoMonedaID').val(resultado.nTipoMonedaID);
                $('#txtnVenComTasa').val(resultado.nVenComTasa);
                $('#cbonCondicionPagoID').val(resultado.nCondicionPagoID);
                $('#hdnVenComprobanteID').val(resultado.nVenComprobanteID);
                $('#txtdVenComFecEmision').val(resultado.dVenComFecEmision);
                $('#cbonTipoComprobanteID').val(resultado.nTipoComprobanteID);                
                $('#txtcVenComNroSerie').val($.trim(resultado.cVenComNroSerie));              
                $('#txtcVenComNroCorrelativo').val($.trim(resultado.cVenComNroCorrelativo));                 
                $('#txtcVenComObservacion').val($.trim(resultado.cVenComObservacion));  
                $('#cbonTipoCalculoIgvID').val(resultado.nTipoCalculoIgvID);
                $('input:radio[name=nTipoEmisionID]').each(function(index,control){
                  if($(control).val()==resultado.nTipoEmisionID){
                     $(control).iCheck('check');
                     return;
                  }
                });
                $('input:radio[name=nTipoEmisionID]').attr('disabled',true);
                $("#list_item_venta").html('');
                for(i = 0; i < resultado.lineas.length; i++){
                   linea.item = resultado.lineas[i].nVenComLineItem;
                   linea.nVenComLineItem = resultado.lineas[i].nVenComLineItem;
                   linea.nMasPresentacionID = resultado.lineas[i].nMasPresentacionID;
                   linea.nMasterID = resultado.lineas[i].nMasterID;
                   linea.nTipoID = resultado.lineas[i].nTipoID;
                   linea.cVenComLineProducto = resultado.lineas[i].cMasNombre;
                   linea.cVenComLineUnidMedida = resultado.lineas[i].cMasPresAbreviacion;
                   linea.nVenComLinePrecio = resultado.lineas[i].nVenComLinePrecio;
                   linea.nVenComLineCantidad = resultado.lineas[i].nVenComLineCantidad;
                   linea.nVenComLineImporte = Uti.Format.Numeric2(Uti.Convert.Numeric(resultado.lineas[i].nVenComLineImporte));
                   linea.nMasPresEquivalencia = resultado.lineas[i].nMasPresEquivalencia;
                   Comprobante._Other.fnGrillaLinea();
                };
                Comprobante._Other.fnTotales();   
                $("#btnInsUpComprobante span").html('Editar&nbsp;&nbsp;'); 
                $('#tabpanel ul li a:first').css({'cursor':'not-allowed'});
                $('#tabpanel ul li a[href=#tab-search]').bind('click', false); 
                $('#tabpanel ul li a[href=#tab-register]').tab('show');
                $('#btnBusClieNroDoc').attr({'data-title': 'Buscar', 'data-original-title': 'Buscar' });
                $('#iconBusClieNroDoc').removeClass('fa-search').addClass('fa-question');                 
                $('#txtcPerClieDocNro').attr('disabled', true);
             },
             error: function (error) { Uti.Modal.Message(Uti.Message.Title.AssistantSearch, Uti.Message.Description.ErrorAjax, Uti.Message.Type.Error); },
             complete:function(complete){Uti.Modal.Process();}
             });
            }
        },
        _Autocomplete:{
            fnArticulo: function () {
                $("#txtscArtNombre").autocomplete({                      
                  source: function (request, response) {
                    $.ajax({
                        url: Uti.Url.Base + 'compra/articulo/AutocompleteArticulo',
                        data: {
                            nEstablecimientoID:$('#cbonEstablecimientoID').val(),
                            term: $.trim(request.term)
                        },                                    
                        type: "POST",
                        dataType:'json',
                        success: function (resultado) {
                             Uti.Modal.Message(resultado.Title, resultado.Description, resultado.Type, resultado.Function);
                             response(resultado);
                        },
                        error: function (error) { Uti.Modal.Message(Uti.Message.Title.AssistantSearch, Uti.Message.Description.ErrorAjax, Uti.Message.Type.Error); }
                    });
                 },                       
                 select: function (e, ui) {  
                    $('#hdsnTipoID').val(ui.item.nTipoID);                        
                    $("#hdsnMasterID").val(ui.item.nMasterID);
                    $('#hdsnMasPresentacionID').val(ui.item.nMasPresentacionID);
                    $('#hdscUnidMedNombre').val(ui.item.cUnidMedNombre);
                    $('#hdsnMasPresEquivalencia').val(ui.item.nMasPresEquivalencia);
                    $('#txtnVenComLinePrecio').val(Uti.Format.Numeric2(Uti.Convert.Numeric(ui.item.nArtMasPreVenta)));
                    $("#txtscArtNombre").prop({ 'value': ui.item.value, 'disabled': 'disabled' });
                    $('#iconBusArtNombre').removeClass('fa-search').addClass('fa-question');                   
                    $('#txtnVenComLineCantidad').val(1).focus();
                    Comprobante._Other.fnCalcularTotal();
                  },
                  minLength: 3
                });
                $('.ui-autocomplete').css({ 'max-height': '150px', 'overflow-y': 'auto', 'overflow-x': 'hidden' });
            },
            fnClienteByDocumento: function () {
                $("#txtcPerClieDocNro").autocomplete({                      
                  source: function (request, response) {
                    $.ajax({
                        url: Uti.Url.Base + 'persona/persona/AutocompletePersonaBy_nPerRelTipo_cPerDocTipo_cPerDocNro',
                        data:{
                          nPerRelTipo:16,
                          cPerDocTipo:$('#cboTipoDocumento option:selected').attr('tabindex'),
                          cPerDocNro:$('#txtcPerClieDocNro').val()
                        },                                 
                        type: "POST",
                        dataType:'json',
                        success: function (resultado) {                          
                             Uti.Modal.Message(resultado.Title, resultado.Description, resultado.Type, resultado.Function);
                             response(resultado);
                        },
                        error: function (error) { Uti.Modal.Message(Uti.Message.Title.AssistantSearch, Uti.Message.Description.ErrorAjax, Uti.Message.Type.Error); }
                    });
                 },                       
                 select: function (e, ui) {
                   $('#hdnClienteID').val(ui.item.id);  
                   $('#txtcClieFullName').prop({'value':$.trim(ui.item.cPerFullName),'disabled':'disabled'}); 
                   $('#txtcClieDireccion').val($.trim(ui.item.cPerDireccion));
                   $('#txtcPerClieDocNro,#cboTipoDocumento').prop('disabled',true);
                   $('#btnBusClieNroDoc').attr({'data-title': 'Nueva busqueda', 'data-original-title': 'Nueva busqueda' });
                   $('#iconBusClieNroDoc').removeClass('fa-search').addClass('fa-question');  
                  },
                  minLength: 2
                });
                $('.ui-autocomplete').css({ 'max-height': '150px', 'overflow-y': 'auto', 'overflow-x': 'hidden' });
            },
            fnClienteByFullName: function () {
                $("#txtcClieFullName").autocomplete({                      
                  source: function (request, response) {
                    $.ajax({
                        url: Uti.Url.Base + 'persona/persona/AutocompletePersonaBy_nPerRelTipo_cPerDocTipo_cPerFullName',
                        data:{
                          nPerRelTipo:16,
                          cPerDocTipo:$('#cboTipoDocumento option:selected').attr('tabindex'),
                          cPerFullName:$('#txtcClieFullName').val()
                        },                                 
                        type: "POST",
                        dataType:'json',
                        success: function (resultado) {                          
                             Uti.Modal.Message(resultado.Title, resultado.Description, resultado.Type, resultado.Function);
                             response(resultado);
                        },
                        error: function (error) { Uti.Modal.Message(Uti.Message.Title.AssistantSearch, Uti.Message.Description.ErrorAjax, Uti.Message.Type.Error); }
                    });
                 },                       
                 select: function (e, ui) {
                   $('#hdnClienteID').val(ui.item.id);  
                   $('#txtcPerClieDocNro').prop({'value':$.trim(ui.item.cPerDocNro),'disabled':'disabled'}); 
                   $('#txtcClieDireccion').val($.trim(ui.item.cPerDireccion));
                   $('#txtcClieFullName,#cboTipoDocumento').prop('disabled',true);
                   $('#btnBusClieNroDoc').attr({'data-title': 'Nueva busqueda', 'data-original-title': 'Nueva busqueda' });
                   $('#iconBusClieNroDoc').removeClass('fa-search').addClass('fa-question');  
                  },
                  minLength: 2
                });
                $('.ui-autocomplete').css({ 'max-height': '150px', 'overflow-y': 'auto', 'overflow-x': 'hidden' });
            }
        },
       _InsertUpdate:{		   
          fnInsCliente:function(){           
            $('#FrmCliente').parsley().reset(); 
            let tipo_documento=$('#cboTipoDocumento option:selected');
            $('#FrmCliente #txtcPerDocNro,#txtcPerNatApePaterno,#txtcPerDireccion').attr({'data-parsley-required':'true'});
            if(tipo_documento.val()>19){
                $('#FrmCliente #txtcPerNatApeMaterno,#txtcPerNombre').attr({'data-parsley-required':'true'});
                $('#FrmCliente #cbonPerNatSexo,#cbonPerNatEstadoCivil').attr({'data-parsley-required':'true'});
            }
            else{              
               $('#FrmCliente #cbonPerJurTipo,#cbonPerJurEstado').attr({'data-parsley-required':'true'});
            };            
            $('#FrmCliente').parsley().validate();
            if($('#FrmCliente').parsley().isValid()) {
               let data={};
               var ObjCliente=Object();  
                  ObjCliente.cAccion='Guardar';         
                  ObjCliente.nPersonaID=$('#txtnPersonaID').val()=='GENERADO' ? 0 : $('#txtnPersonaID').val();
                  ObjCliente.cPerDocNro=$.trim($('#txtcPerDocNro').val());                 
                  ObjCliente.cPerNombre=$.trim($('#txtcPerNombre').val());
                  ObjCliente.dPerFecNacimiento=$('#txtdPerFecNacimiento').val();
                  ObjCliente.nPerRelEstado=$('#chkbPerEstado').is(':checked') ? 1 :0;
                  ObjCliente.nPerRelTipo=16;  
                  ObjCliente.cPerDireccion=$.trim($('#txtcPerDireccion').val()); 
                 if(tipo_documento.val()>19){
                    ObjCliente.cPerApePaterno=$.trim($('#txtcPerNatApePaterno').val());
                    ObjCliente.cPerApeMaterno=$.trim($('#txtcPerNatApeMaterno').val());                
                    ObjCliente.nPerNatSexo=$('#cbonPerNatSexo').val();
                    ObjCliente.nPerNatEstadoCivil=$('#cbonPerNatEstadoCivil').val(); 
                    data={natural:ObjCliente}
                  }
                  else{
                    ObjCliente.cPerApellido=$.trim($('#txtcPerNatApePaterno').val());
                    ObjCliente.nPerJurTipo=$('#cbonPerJurTipo').val();
                    ObjCliente.nPerJurEstado=$('#cbonPerJurEstado').val();
                    data={juridica:ObjCliente}
                  }

               $.ajax({
                  url:Uti.Url.Base+'persona/'+ (tipo_documento.val()>19 ? 'natural/InsUpdNatural' : 'juridica/InsUpdJuridica'),
                  type:'POST',
                  data:data,
                  beforeSend:function(){Uti.Modal.Process('open');},
                  success:function(response){  
                     var resultado=JSON.parse(response);
                     Uti.Modal.Message(resultado.Title,resultado.Description, resultado.Type, resultado.Function);
                     if(resultado.Type=="Exito"){                     
                        $('#modal_cliente').modal('hide');
                        $('#txtcClieDireccion').val($('#txtcPerDireccion').val());
                        $('#hdnClienteID').val(resultado.nPersonaID);
                        if(tipo_documento.val()>19){
                          $('#txtcClieFullName').prop({'value':$('#txtcPerNatApePaterno').val()+ ' '+$('#txtcPerNatApeMaterno').val()+' '+ $('#txtcPerNombre').val(),'disabled':true});
                        } 
                        else{
                          $('#txtcClieFullName').prop({'value':$('#txtcPerNatApePaterno').val(),'disabled':true});
                        }                                    
                     }
                  },
                  error: function (error) { Uti.Modal.Message(Uti.Message.Title.AssistantOperation, Uti.Message.Description.ErrorAjax, Uti.Message.Type.Error); },
                  complete:function(complete){ Uti.Modal.Process();}
               })
            }
          },
          fnComprobante:function(){
               $('#FrmComprobante #cbonTipoOperacionID,#txtcPerClieDocNro').attr({'data-parsley-required':'true'});
               $('#FrmComprobante #cbonTipoMonedaID,#txtnVenComTasa,#cbonCondicionPagoID,#txtdVenComFecEmision').attr({'data-parsley-required':'true'});
               $('#FrmComprobante #cboTipoDocumento,#txtcVenComSerie,#txtcVenComCorrelativo').attr({'data-parsley-required':'true'});
               $('#FrmComprobante').parsley().validate();
               if($('#FrmComprobante').parsley().isValid()){
                   var cabecera=new Object();                    
                    cabecera.nVenComprobanteID=$('#hdnVenComprobanteID').val()=='' ? 0 :$('#hdnVenComprobanteID').val();
                    cabecera.nEstablecimientoID=$('#cbonEstablecimientoID').val(); 
                    cabecera.nVenCajaID=$('#hdnVenCajaID').val();
                    cabecera.nClienteID=$('#hdnClienteID').val();
                    cabecera.cClieDocTipoCodeSunat=$('#cboTipoDocumento option:selected').attr('tabindex');
                    cabecera.cClieFullName=$.trim($('#txtcClieFullName').val());
                    cabecera.cClieDireccion=$.trim($('#txtcClieDireccion').val()); 
                    cabecera.nClaseMotivo=0;
                    cabecera.nValorMotivoID=0;                   
                    cabecera.nVenComOrigen=1001;//Formulario Venta
                    cabecera.nTipoOperacionID=$('#cbonTipoOperacionID').val();
                    cabecera.cTipoOperacionCodeSunat=$('#cbonTipoOperacionID option:selected').attr('tabindex');
                    cabecera.dVenComFecEmision=$('#txtdVenComFecEmision').val();
                    cabecera.nVenSerieReciboIngCodigo = $('#hdnVenSerieCodigoRC').val();
                    cabecera.cVenComNroSerieReciboCaja = $('#txtcVenSerieNumeroRC').val();
                    cabecera.cVenComNroCorrelativoReciboCaja = $('#txtcVenSerieCorrelativoRC').val();                  
                    if ($('#cboTipoDocumento').val() >= 22) {                         
                          cabecera.nTipoComprobanteID=3;
                          cabecera.cTipoComprobanteCodeSunat='03';
                          cabecera.nVenSerieID=$('#hdnVenSerieCodigoB').val(); 
                          cabecera.cVenComNroSerie = $.trim($("#txtcVenSerieNumeroB").val());
                          cabecera.cVenComNroCorrelativo = $.trim($("#txtcVenSerieCorrelativoB").val());
                     }
                     else {                         
                          cabecera.nTipoComprobanteID=1;
                          cabecera.cTipoComprobanteCodeSunat='01';
                          cabecera.nVenSerieID=$('#hdnVenSerieCodigoF').val();                              
                          cabecera.cVenComNroSerie = $.trim($("#txtcVenSerieNumeroF").val());
                          cabecera.cVenComNroCorrelativo = $.trim($("#txtcVenSerieCorrelativoF").val());
                    };
                    cabecera.nTipoEmisionID= $("input:radio[name=nTipoEmisionID]:checked").val();
                    cabecera.nCondicionPagoID=$('#cbonCondicionPagoID').val();
                    cabecera.dVenComFecVencimiento=$('#txtdVenComFecVencimiento').val();
                    cabecera.nTipoMonedaID=$('#cbonTipoMonedaID').val();
                    cabecera.cTipoMonedaCodeSunat=$('#cbonTipoMonedaID option:selected').attr('tabindex');
                    cabecera.nVenComTasa=$('#txtnVenComTasa').val();
                    cabecera.nTipoCalculoIgvID=$('#cbonTipoCalculoIgvID').val();
                    cabecera.cVenComObservacion=$.trim($('#txtcVenComObservacion').val()); 
                    cabecera.nVenComImporte=0;                    
                    cabecera.lineas=new Array();
                    if ($("#list_item_venta tr").length == 0) {
                         Uti.Modal.Message(Uti.Message.Title.AssistantDetalleLinea, Uti.Message.Description.RequiredDetalleLinea, Uti.Message.Type.Aviso);
                         return;
                    }
                    else{ 
                       nTipoCalculoIgvID = $('#cbonTipoCalculoIgvID').val();
                       nVenComLinePorcentajeIGV=18; 
                       $("#list_item_venta tr").each(function (index, fila) {
                             nVenComLinePrecio = parseFloat($(fila).children("td").eq(3).find("input:text[name=txtnVenComLinePrecio]").val());
                             nVenComLineCantidad = parseFloat($(fila).children("td").eq(4).find("input:text[name=txtnVenComLineCantidad]").val());
                             nVenComLineImporte = nVenComLinePrecio * nVenComLineCantidad;
                             nVenComLineIGV = 0;

                             if (nTipoCalculoIgvID == 1) {
                                  nVenComLineTotal = nVenComLineImporte / (1 + nVenComLinePorcentajeIGV/100);
                                  nVenComLineIGV = nVenComLineTotal * (nVenComLinePorcentajeIGV / 100);
                                  cabecera.nVenComImporte+=nVenComLineImporte;
                             }
                             if (nTipoCalculoIgvID == 2) {                                 
                                  nVenComLineIGV = nVenComLineImporte * (nVenComLinePorcentajeIGV/100); 
                                  nVenComLineTotal = nVenComLineImporte+nVenComLineIGV;
                                  cabecera.nVenComImporte+=nVenComLineTotal;
                             }
                             if (nTipoCalculoIgvID == 3) {                                  
                                  nVenComLineIGV = 0;
                                  nVenComLineTotal = nVenComLineImporte;
                                  cabecera.nComComImporte+=nVenComLineTotal
                             }
                           
                             cabecera.lineas.push({
                                 nVenComprobanteID: cabecera.nVenComprobanteID,
                                 nVenComLineItem: $(fila).children("td").eq(0).text(),
                                 nMasPresentacionID: $(fila).children("td").eq(1).find("input:hidden[name=hdnMasPresentacionID]").val(),
                                 nMasterID: $(fila).children("td").eq(1).find("input:hidden[name=hdnMasterID]").val(),
                                 nTipoID: $(fila).children("td").eq(1).find("input:hidden[name=hdnTipoID]").val(),
                                 nTipoPrecioID:cabecera.nTipoCalculoIgvID,
                                 cTipoPrecioCodeSunat:$('#cbonTipoCalculoIgvID option:selected').attr('codigo'),
                                 nVenComLinePrecio: nVenComLinePrecio,
                                 nVenComLineCantidad: nVenComLineCantidad,
                                 nVenComLineImporte: nVenComLineImporte,
                                 nVenComLinePorcentajeIGV:nVenComLinePorcentajeIGV,
                                 nVenComLineIGV:nVenComLineIGV,
                                 nVenComLineTotal:nVenComLineTotal,
                                 nMasPresEquivalencia:$(fila).children("td").eq(1).find('input:hidden[name=hdnMasPresEquivalencia]').val()                            
                             });
                             
                        });
                    };
                   $.ajax({
                   url:Uti.Url.Base+'venta/comprobante/InsUpdComprobante',
                   type:'POST',
                   data:{ comprobante:cabecera },
                   beforeSend:function(){Uti.Modal.Process('open');},
                   success:function(response){        
                        var resultado=JSON.parse(response);
                        Uti.Modal.Message(resultado.Title,resultado.Description, resultado.Type, resultado.Function);
                        if(resultado.Type=="Exito"){
                           Comprobante._Clear.fnComprobante();
                          $('#dtComprobante').dataTable()._fnAjaxUpdate();                        
                       }
                   },
                   error: function (error) { Uti.Modal.Message(Uti.Message.Title.AssistantOperation, Uti.Message.Description.ErrorAjax, Uti.Message.Type.Error); },
                   complete:function(complete){ Uti.Modal.Process();}
                   })
              }
            }
       },
       _Datatable:{
          fnComprobante:function(){
            $('#dtComprobante').dataTable({
             'oLanguage': {'sUrl': Uti.DataTable.sUrl},
             'bProcessing': true,
             'bServerSide': true,
             'iDisplayLength': Uti.DataTable.iDisplayLength.NumRows10,              
             'sDom': '<r>t<Fp>',
             'bJQueryUI': false,
             'bAutoWidth': false,
             'bDestroy': true,
             'sServerMethod': "POST",
             'sAjaxSource': Uti.Url.Base+'venta/comprobante/DatatableAll',
             'fnServerParams': function (aoData) {
                aoData.push(                        
                    { 'name': 'scVenComSerie', 'value': $.trim($('#txtscVenComSerie').val()) },
                    { 'name': 'scVenComCorrelativo', 'value': $.trim($('#txtscVenComCorrelativo').val()) },
                    { 'name': 'scVenComCliente', 'value': $.trim($('#txtscPerDocNroCliente').val()) }
                 );
             },
             'sPaginationType': 'full_numbers',
             'aoColumnDefs': [                  
                 { 'bSortable': false, 'aTargets': [0], 'sClass': 'text-center' },
                 { 'bSortable': false, 'aTargets': [1], 'sClass': 'text-center' },
                 { 'bSortable': false, 'aTargets': [2], 'sClass': 'text-center' },
                 { 'bSortable': false, 'aTargets': [3], 'sClass': 'text-left' },
                 { 'bSortable': false, 'aTargets': [4], 'sClass': 'text-center' },
                 { 'bSortable': false, 'aTargets': [5], 'sClass': 'text-right' },
                 { 'bSortable': false, 'aTargets': [6], 'sClass': 'text-center' },
                 { 'bSortable': false, 'aTargets': [7], 'sClass': 'actions text-center' },
                 { 'bSortable': false, 'aTargets': [8], 'sClass': 'actions text-center' }                    
              ],
              'bSort': false,
              'rowCallback': function (row, data, dataIndex) {
                //$('td', row).css('background-color', 'pink');                  
                $(row).find('a[name=linkEditar]').click(function () {
                     Comprobante._Search.fnComprobanteByID($(this).attr("tabindex"));                                         
                 }).tooltip();
                 $(row).find('a[name=linkDesactivar]').click(function () {                     
                    Comprobante._Delete.fnConfirmar($(this).attr('tabindex'));
                 }).tooltip();
                 $(row).find('a[name=linkActivar]').click(function () {
                     Comprobante._Delete.fnConfirmar($(this).attr('tabindex'));
                  }).tooltip();                 
                }
               })  
             }
           }
      }
   }();
   Comprobante._Init.fnStart();
});