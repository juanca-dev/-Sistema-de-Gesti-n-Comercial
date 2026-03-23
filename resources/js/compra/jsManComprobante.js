$(function(){
	var Comprobante=function(){
    let item = 0 ;
    let linea =new Object();
		return{
           _Init:{
           	  fnStart:function(){
                  this.fnControl();
                  Comprobante._KeyBoard.fnKeyPress();
                  Comprobante._Autocomplete.fnArticulo();
                  Comprobante._Autocomplete.fnProveedorByDocumento();
                  Comprobante._Autocomplete.fnProveedorByFullName();
                  Comprobante._Datatable.fnComprobante();
           	  },
              fnControl: function () {
                 $('#btnBusArtNombre').on('click',function(){
                      $('#hdsnTipoID').val(0);
                      $("#hdsnMasterID").val(0);
                      $('#hdsnMasPresentacionID').val(0);
                      $("#txtscArtNombre").prop({ 'value': '', 'disabled': false });
                      $('#iconBusArtNombre').removeClass('fa-question').addClass('fa-search');
                      $('#hdscUnidMedNombre,#hdsnMasPresEquivalencia').val('');                   
                      $('#txtnComComLinePrecio,#txtnComComLineCantidad,#txtnComComLineImporte').val('');
                      $('#txtscArtNombre').focus();
                 });
                 $('#btnAddProduct').on('click',function(){
                     Comprobante._Other.fnAddItemCompra();
                 });
                 $('#txtnComComLineCantidad').keypress(function (event) {
                    var keyCode = event.keyCode ? event.keyCode : event.which;
                    if (keyCode == 13 || keyCode == '13') {
                        Comprobante._Other.fnAddItemCompra();
                    }
                 });
                 $('#txtnComComLineCantidad,#txtnComComLinePrecio').keyup(function () { Comprobante._Other.fnCalcularTotal(); });
                 $('#btnBusProvNroDoc').on('click',function(){
                      Comprobante._Clear.fnProveedor();                 
                      Comprobante._Search.fnProveedorByRUC();                 
                 });
                 $('#btnBusNroDocApi').on('click',function(){
                   Comprobante._Search.fnProveedorApiRestByRUC();
                 });  
                 $('#btnBusNroDoc').on('click',function(){ 
                    Comprobante._Search.fnJuridicaByRUC(); 
                 }); 
                 $('#btnAddProvNroDoc').on('click',function(){
                     Comprobante._Clear.fnProveedor();
                     $('#modal_proveedor').modal({
                         backdrop: 'static', keyboard: false
                     });  
                 });
                 $('#btnInsertarProveedor').on('click',function(){ 
                    Comprobante._InsertUpdate.fnProveedor(); 
                 });
                 $('#btnNewComprobante').on('click',function(){
                    Comprobante._Clear.fnComprobante();
                 });
                 $('#cbonTipoMonedaID').on('change',function(){
                     $('#txtnComComTasa').val('');
                     if($(this).val()==1){
                        $('#txtnComComTasa').val('1.0');
                     }else{
                        $('#txtnComComTasa').focus();
                     }
                 });
                 $('#btnRegComprobante').on('click',function(){
                    Comprobante._InsertUpdate.fnComprobante();
                 });
                 $('#btn-modal-yes').on('click',function(){
                    Comprobante._Delete.fnComprobante();
                 });
                 $('#cbonTipoCalculoIgvID').on('change',function(){
                   Comprobante._Other.fnTotales();
                 });
              }
           },
           _Other:{                
               fnAddItemCompra: function () {                
                   nComComLineItem = parseInt($("#list_item_compra tr").length) + 1;
                   nMasPresentacionID = $('#hdsnMasPresentacionID');
                   nMasterID=$('#hdsnMasterID');
                   nTipoID=$('#hdsnTipoID');
                   cComComLineProducto = $("#txtscArtNombre");  
                   cComComLineUnidMedida = $('#hdscUnidMedNombre');                 
                   nComComLineCantidad = $("#txtnComComLineCantidad");
                   nComComLinePrecio = $("#txtnComComLinePrecio");
                   nComComLineImporte = $("#txtnComComLineImporte");
                   nMasPresEquivalencia =$("#hdsnMasPresEquivalencia")
                   if (cComComLineProducto.val() == '') {
                       cComComLineProducto.focus();
                   }
                   else if (nComComLineCantidad.val() == "" || nComComLineCantidad.val() == 0) {
                       nComComLineCantidad.focus();
                   }
                   else if (nComComLinePrecio.val() == "" || nComComLinePrecio.val() == 0) {
                       nComComLinePrecio.focus();
                   }
                   else {
                       existe = 0;
                       $("#list_item_compra tr").each(function (index, valor) {
                           trnMasterID = $(valor).children("td").eq(1).find("input:hidden[name=hdnMasterID]").val();
                           trnMasPresentacionID = $(valor).children("td").eq(1).find("input:hidden[name=hdnMasPresentacionID]").val();                            
                           if (nMasterID.val() == trnMasterID && nMasPresentacionID.val() == trnMasPresentacionID) {
                               Uti.Modal.Message(Uti.Message.Title.AssistantSearch, "El articulo : " + cComComLineProducto.val() + " ya ha sido agregado", Uti.Message.Type.Aviso);
                               existe = 1;
                               return;
                           }
                       });
                       if (existe == 0) {
                           item += 1;
                           linea.item = item;
                           linea.nComComLineItem = nComComLineItem;
                           linea.nMasPresentacionID = nMasPresentacionID.val();
                           linea.nMasterID = nMasterID.val();
                           linea.nTipoID = nTipoID.val();
                           linea.cComComLineProducto = cComComLineProducto.val().split('-')[0];
                           linea.cComComLineUnidMedida = cComComLineUnidMedida.val();
                           linea.nComComLinePrecio = nComComLinePrecio.val();
                           linea.nComComLineCantidad = nComComLineCantidad.val();
                           linea.nComComLineImporte = nComComLineImporte.val();
                           linea.nMasPresEquivalencia =nMasPresEquivalencia.val();
                           Comprobante._Other.fnGrillaLinea();
                           Comprobante._Other.fnTotales();   
                       };
                       nMasterID.val(0),nMasPresentacionID.val(0),nTipoID.val(0),cComComLineProducto.prop({'value':'', 'disabled': false }).focus();
                       cComComLineUnidMedida.val(''),nComComLineCantidad.val(''),nComComLinePrecio.val('');nComComLineImporte.val('');
                   };
                $('#iconBusArtNombre').removeClass('fa-question').addClass('fa-search'); 
              },
              fnDelItemCompra: function (control) {
                   fila = $(control).parent().parent().index();
                   $("#list_item_compra tr:eq(" + fila + ")").fadeOut(400, function () {
                       $(this).remove();
                       Comprobante._Other.fnTotales();
                       var count = 0;
                       $("#list_item_compra tr").each(function (index, valor) {
                           count += 1;
                           $(valor).children("td").eq(0).text(count);
                       });                        
                   });
               },
              fnCalcularTotal: function () {
                 nVenComLineCantidad = $("#txtnComComLineCantidad").val() == "" ? 0 : $("#txtnComComLineCantidad").val();
                 nVenVenLinePrecio = $("#txtnComComLinePrecio").val() == "" ? 0 : $("#txtnComComLinePrecio").val();
                 nVenLineImporte = parseFloat(nVenComLineCantidad) * parseFloat(nVenVenLinePrecio);                     
                 $("#txtnComComLineImporte").val(Uti.Format.Numeric2(nVenLineImporte));                    
              },
              fnCalcularTotalByFila: function (control) {
                    fila = $(control).parent().parent().index();                    
                    punitario = Uti.Convert.Numeric($("#list_item_compra tr:eq(" + fila + ") td:eq(3)").find("input:text[name=txtnComComLinePrecio]").val());
                    cantidad = Uti.Convert.Numeric($("#list_item_compra tr:eq(" + fila + ") td:eq(4)").find("input:text[name=txtnComComLineCantidad]").val());
                    importe = parseFloat(punitario * parseFloat(cantidad == 0 ? 0 : cantidad == "" ? 0 : cantidad));
                    $("#list_item_compra tr:eq(" + fila + ") td:eq(5)").find("input:text[name=txtnComComLineImporte]").val(Uti.Format.Numeric2(importe));
                    this.fnTotales();
              },
              fnTotales: function () {
                    let sumImporte = 0, sumIGV = 0;
                    nTipoCalculoIgvID = $('#cbonTipoCalculoIgvID').val();
                    let nComComLinePorcentajeIGV = 18; 
                    $("#list_item_compra tr").each(function (index, fila) {                        
                       let nComComLinePrecio = parseFloat($(fila).children("td").eq(3).find("input:text[name=txtnComComLinePrecio]").val());
                       let nComComLineCantidad = parseFloat($(fila).children("td").eq(4).find("input:text[name=txtnComComLineCantidad]").val());
                       let nComComLineImporte = parseFloat(nComComLinePrecio * parseFloat(nComComLineCantidad==0 ? 0 : nComComLineCantidad=='' ? 0 : nComComLineCantidad));
                       let nComComLineTotal = nComComLineImporte;
                       if (nTipoCalculoIgvID == 1) {
                          nComComLineTotal = nComComLineImporte / (1 + nComComLinePorcentajeIGV/100);
                          nComComLineIGV = nComComLineTotal * (nComComLinePorcentajeIGV / 100);
                       }
                       if (nTipoCalculoIgvID == 2) {                                 
                           nComComLineIGV = nComComLineTotal * (nComComLinePorcentajeIGV/100);                                  
                       }
                       if (nTipoCalculoIgvID == 3) {                                  
                           nComComLineIGV = 0;
                       }
                       sumImporte += nComComLineTotal;
                       sumIGV += nComComLineIGV;
                    });
                    $('#tdSubTotal').text(isNaN(sumImporte) ? '0.0': Uti.Format.Numeric2(sumImporte));
                    $('#tdIgv').text(isNaN(sumIGV) ? '0.0' : Uti.Format.Numeric2(sumIGV));                     
                    $('#tdTotal').text(isNaN(sumImporte+sumIGV) ? '0.0' : Uti.Format.Numeric2(sumImporte+sumIGV));               
              },
              fnGrillaLinea(){
                 html = "<tr>"
                       + "<td class='text-center'>" + linea.nComComLineItem + "</td>"
                       + "<td><input type=hidden name=hdnMasPresentacionID value=" + linea.nMasPresentacionID + " />"
                       + "<input type=hidden name=hdnMasterID value=" + linea.nMasterID + " />"
                       + "<input type=hidden name=hdnTipoID value=" + linea.nTipoID + " />"
                       + "<input type=hidden name=hdnMasPresEquivalencia value=" + linea.nMasPresEquivalencia + " />" + $.trim(linea.cComComLineProducto) + "</td>"
                       + "<td class='text-center'>" + linea.cComComLineUnidMedida + "</td>"
                       + "<td><input type=text value=" + linea.nComComLinePrecio + " name=txtnComComLinePrecio id=txtnComComLinePrecio" + linea.item + " class='form-control input-sm' style='text-align:right;padding-right:4px;min-width:100px' onkeypress='return Uti.KeyBoard.Decimal(event,this,2);' /></td>"
                       + "<td><input type=text value=" + linea.nComComLineCantidad + " name=txtnComComLineCantidad id=txtnComComLineCantidad" + linea.item + " class='form-control input-sm' style='text-align:right;padding-right:4px;min-width:100px' onkeypress='return Uti.KeyBoard.Decimal(event,this,2);' /></td>"
                       + "<td><input type=text value=" + linea.nComComLineImporte + " name=txtnComComLineImporte class='form-control input-sm' style='text-align:right;padding-right:4px;min-width:100px' disabled=disabled /></td>"
                       + "<td class='text-center'><a href=javascript:void(0)  id=linkEliminar" + linea.item + " class='btn btn-danger btn-xs rounded tooltips' data-toggle=tooltip data-placement=top data-title=Eliminar data-original-title=Eliminar><i class='fa fa-times'></i></a></td>"
                      "</tr>";
                      $("#list_item_compra").append(html);
                      $('#txtnComComLinePrecio' + linea.item).keyup(function () {
                         Comprobante._Other.fnCalcularTotalByFila($(this));
                      });
                      $('#txtnComComLineCantidad' + linea.item).keyup(function () {
                         Comprobante._Other.fnCalcularTotalByFila($(this));
                      });
                      $('#linkEliminar' + linea.item).click(function () {
                         Comprobante._Other.fnDelItemCompra($(this));
                      }).tooltip();                        
              }
           },
           _Clear:{
              fnProveedor:function(){
               $('#txtcPerDocNro,#txtcPerDireccion,#txtdPerFecNacimiento,#txtcPerApellido,#txtcPerNombre').prop({'value':'','disabled':false});
               $('#cbonPerJurTipo,#cbonPerJurEstado').prop({'value':'','disabled':false}); 
               $('#txtnPersonaID').val('GENERADO');
               $('#chkbPerEstado').iCheck('check'); 
               $('#FrmProveedor').parsley().reset(); 
               if($('#iconBusNroDoc').hasClass('fa-question')) {
                 $('#txtcPerDocNro').prop({'disabled':false,'value':''});             
                 $('#iconBusNroDoc').removeClass('fa-question').addClass('fa-search');
                 $('#btnBusNroDoc').attr({'data-title': 'Buscar', 'data-original-title': 'Buscar' });
                }
              },
              fnComprobante:function(){                
                $('#cbonTipoRecepcionID,#cbonTipoFinalidadID').val('');
                $('#btnBusProvNroDoc').click();
                $('#cbonTipoMonedaID').val('1');
                $('#txtnComComTasa').val('1.0')
                $('#cbonCondicionPagoID,#cbonTipoComprobanteID,#txtcComComNroSerie,#txtcComComNroCorrelativo').val('');
                $('#btnBusArtNombre').click();                 
                $('#btnRegComprobante span').html('Guardar');
                $('#hdnComComprobanteID').val('0');
                $('#FrmComprobante').parsley().reset(); 
                $('#tabpanel ul li a:first').css({'cursor':'pointer'});
                $('#tabpanel ul li a[href=#tab-search]').unbind('click', false); 
                $("#list_item_compra").html('');
                Comprobante._Other.fnTotales();                              
              }              
           },
           _KeyBoard: {
                fnKeyPress: function () {
                    $('#txtcProvDocNro').keypress(function (event) {
                        return Uti.KeyBoard.Numbers(event);
                    });                  
                    $('#txtnComComLinePrecio,#txtnComComLineCantidad').keypress(function (event) {
                        return Uti.KeyBoard.Decimal(event, $(this), 2);
                    });
                    $('#txtscComComNroSerie,#txtscComComNroCorrelativo,#txtscPerDocNroRazSocial').keypress(function(event){
                      var keyCode = event.keyCode ? event.keyCode : event.which;
                      if (keyCode == 13 || keyCode == '13') {
                         event.preventDefault();  
                         Comprobante._Datatable.fnComprobante(); 
                      }                            
                    });
                }
            },
           _Search:{
             fnProveedorByRUC:function(){
              if ($('#txtcProvDocNro').val().length<11){ 
                $('#txtcProvDocNro').focus(); 
                return;
              }; 
              if($('#iconBusProvNroDoc').hasClass('fa-question')) {
                 $('#txtcProvDocNro,#txtcProvFullName').prop({'disabled':false,'value':''}); 
                 $('#iconBusProvNroDoc').removeClass('fa-question').addClass('fa-search');
                 $('#btnBusClieNroDoc').attr({'data-title': 'Buscar', 'data-original-title': 'Buscar' });
                 $('#hdnProveedorID,#txtcProvFullName').val(''); 
                 $('#txtcProvDocNro').focus();
              }
              else{
                $.ajax({
                 url:Uti.Url.Base+'persona/juridica/ObjectJuridicaBy_nPerRelTipo_cPerDocTipo_cPerDocNro',
                 type:'POST',
                 data:{nPerRelTipo:7,cPerDocTipo:'6',cPerDocNro:$('#txtcProvDocNro').val()},
                 beforeSend:function(){Uti.Modal.Process('open',Uti.Message.Description.LoadingInformation);},
                 success:function(response){
                   $('#btnBusClieNroDoc').attr({'data-title': 'Nueva busqueda', 'data-original-title': 'Nueva busqueda' });
                     $('#iconBusProvNroDoc').removeClass('fa-search').addClass('fa-question');                 
                     $('#txtcProvDocNro').attr('disabled', true); 
                     $('#hdnProveedorID').val(''); 
                     if(response=='null'){
                       $('#txtcPerDocNro').val($('#txtcProvDocNro').val());
                       $('#modal_proveedor').modal({
                             backdrop: 'static', keyboard: false
                       });                   
                     }
                     else{
                       var resultado=JSON.parse(response); 
                       $('#hdnProveedorID').val(resultado.nPersonaID);  
                       $('#txtcProvFullName').prop({'value':$.trim(resultado.cPerApellido),'disabled':true});
                     }               
                 },
                 error: function (error) { Uti.Modal.Message(Uti.Message.Title.AssistantSearch, Uti.Message.Description.ErrorAjax, Uti.Message.Type.Error); },
                 complete:function(complete){Uti.Modal.Process();}
               });
             }
             },
             fnJuridicaByRUC:function(){              
              if ($('#txtcPerDocNro').val().length<11){ 
                $('#txtcPerDocNro').focus();
                return;
              }; 
              if($('#iconBusNroDoc').hasClass('fa-question')) {
                 $('#txtcPerDocNro').prop({'disabled':false,'value':''});             
                 $('#iconBusNroDoc').removeClass('fa-question').addClass('fa-search');
                 $('#btnBusNroDoc').attr({'data-title': 'Buscar', 'data-original-title': 'Buscar' });
                 $('#txtnPersonaID').val('GENERADO');
                 $('#txtcPerDireccion,#txtcPerApellido,#txtcPerNombre,#txtdPerFecNacimiento').prop({ 'value': '', 'disabled': false });
                 $('#cbonPerJurTipo,#cbonPerJurEstado').prop({ 'value': '', 'disabled': false });
                 $('#chkbPerEstado').iCheck('check'); 
                 $('#txtcPerDocNro').focus();
              }
              else{
                $.ajax({
                   url:Uti.Url.Base+'persona/juridica/ObjectJuridicaByRuc',
                   type:'POST',
                   data:{cPerDocNro:$('#txtcPerDocNro').val()},
                   beforeSend:function(){Uti.Modal.Process('open',Uti.Message.Description.LoadingInformation);},
                   success:function(response){
                       if($.trim(response)=='null' ||response==null){
                        $('#txtcPerDocNro').attr('disabled', true);
                        $('#iconBusNroDoc').removeClass('fa-search').addClass('fa-question');
                        $('#btnBusNroDoc').attr({'data-title': 'Buscar', 'data-original-title': 'Buscar'});
                        $('#txtnPersonaID').val('GENERADO');
                        $('#txtcPerDireccion,#txtcPerApellido,#txtcPerNombre,#txtdPerFecNacimiento').prop({ 'value': '', 'disabled': false });
                        $('#cbonPerJurTipo,#cbonPerJurEstado').prop({ 'value': '', 'disabled': false });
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
                        $('#txtcPerApellido').val($.trim(resultado.cPerApellido));
                        $('#cbonPerJurTipo').val(resultado.nPerJurTipo>0 ? resultado.nPerJurTipo: '');
                        $('#cbonPerJurEstado').val(resultado.nPerJurEstado>0 ? resultado.nPerJurEstado :'');
                      }                   
                   },
                   error: function (error) { Uti.Modal.Message(Uti.Message.Title.AssistantSearch, Uti.Message.Description.ErrorAjax, Uti.Message.Type.Error); },
                   complete:function(complete){Uti.Modal.Process();}
                 }) 
               } 
             },
              fnProveedorApiRestByRUC:function(){           
              if ($('#txtcPerDocNro').val().length<11){ 
                $('#txtcPerDocNro').focus();
                return;
              }; 
              if($('#iconBusNroDoc').hasClass('fa-question')) {
                 $('#txtcPerDocNro').prop({'disabled':false,'value':''});             
                 $('#iconBusNroDoc').removeClass('fa-question').addClass('fa-search');
                 $('#btnBusNroDoc').attr({'data-title': 'Buscar', 'data-original-title': 'Buscar' });
                 $('#txtnPersonaID').val('GENERADO');
                 $('#txtcPerApellido,#txtcPerDireccion,#txtcPerNombre,#txtdPerFecNacimiento').prop({ 'value': '', 'disabled': false });
                 $('#cbonPerJurTipo,#cbonPerJurEstado').prop({ 'value': '', 'disabled': false });
                 $('#chkbPerEstado').iCheck('check'); 
                 $('#txtcPerDocNro').focus();
              }
            else{
                let proxy = 'https://cors-anywhere.herokuapp.com/';
                let myUrl ='http://www.servicios.negocioscastillo.com/api/Sunat/getInfoPersonaByRUC';
                $.ajax({
                 url: proxy + myUrl,
                 type:'GET',
                 data:{Ruc:$('#txtcPerDocNro').val()},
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
                      $('#btnBusNroDoc').attr({'data-title': 'Buscar', 'data-original-title': 'Buscar' });
                      $('#txtnPersonaID').val('GENERADO');
                      $('#txtcPerApellido,#txtcPerDireccion,#txtcPerNombre,#txtdPerFecNacimiento').prop({ 'value': '', 'disabled': false });
                      $('#cbonPerJurTipo,#cbonPerJurEstado').prop({ 'value': '', 'disabled': false });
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
            fnComprobanteByID:function(nComComprobanteID){
            $.ajax({
             url:Uti.Url.Base+'compra/comprobante/ObjectComprobanteByID',
             type:'POST',
             data:{nComComprobanteID:nComComprobanteID},
             beforeSend:function(){Uti.Modal.Process('open',Uti.Message.Description.LoadingInformation);},
             success:function(response){
                var resultado=JSON.parse(response);                 
                $('#cbonTipoFinalidadID').val(resultado.nValorMotivoID); 
                $('#hdnProveedorID').val(resultado.nProveedorID);   
                $('#txtcProvDocNro').val(resultado.cPerDocNro);
                $('#txtcProvFullName').val($.trim(resultado.cPerFullName));
                $('#cbonTipoMonedaID').val(resultado.nTipoMonedaID);
                $('#txtnComComTasa').val(resultado.nComComTasa);
                $('#cbonCondicionPagoID').val(resultado.nCondicionPagoID);
                $('#hdnComComprobanteID').val(resultado.nComComprobanteID);
                $('#txtdComComFecEmision').val(resultado.dComComFecEmision);
                $('#cbonTipoComprobanteID').val(resultado.nTipoComprobanteID);                
                $('#txtcComComNroSerie').val($.trim(resultado.cComComNroSerie));              
                $('#txtcComComNroCorrelativo').val($.trim(resultado.cComComNroCorrelativo));                 
                $('#txtcComComObservacion').val($.trim(resultado.cComComObservacion));  
                $('#cbonTipoCalculoIgvID').val(resultado.nTipoCalculoIgvID);
                $("#list_item_compra").html('');
                for(i = 0; i < resultado.lineas.length; i++){
                   linea.item = resultado.lineas[i].nComComLineItem;
                   linea.nComComLineItem = resultado.lineas[i].nComComLineItem;
                   linea.nMasPresentacionID = resultado.lineas[i].nMasPresentacionID;
                   linea.nMasterID = resultado.lineas[i].nMasterID;
                   linea.nTipoID = resultado.lineas[i].nTipoID;
                   linea.cComComLineProducto = resultado.lineas[i].cMasNombre;
                   linea.cComComLineUnidMedida = resultado.lineas[i].cMasPresAbreviacion;
                   linea.nComComLinePrecio = resultado.lineas[i].nComComLinePrecio;
                   linea.nComComLineCantidad = resultado.lineas[i].nComComLineCantidad;
                   linea.nComComLineImporte = Uti.Format.Numeric2(Uti.Convert.Numeric(resultado.lineas[i].nComComLineImporte));
                   linea.nMasPresEquivalencia = resultado.lineas[i].nMasPresEquivalencia;
                   Comprobante._Other.fnGrillaLinea();
                };
                Comprobante._Other.fnTotales();   
                $("#btnRegComprobante span").html('Editar&nbsp;&nbsp;'); 
                $('#tabpanel ul li a:first').css({'cursor':'not-allowed'});
                $('#tabpanel ul li a[href=#tab-search]').bind('click', false); 
                $('#tabpanel ul li a[href=#tab-register]').tab('show');
                $('#btnBusProvNroDoc').attr({'data-title': 'Buscar', 'data-original-title': 'Buscar' });
                $('#iconBusProvNroDoc').removeClass('fa-search').addClass('fa-question');                 
                $('#txtcProvDocNro').attr('disabled', true);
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
                            $("#txtscArtNombre").prop({ 'value': ui.item.value, 'disabled': 'disabled' });
                            $('#iconBusArtNombre').removeClass('fa-search').addClass('fa-question');                   
                            $('#txtnComComLinePrecio').focus();
                        },
                        minLength: 3
                    });
                    $('.ui-autocomplete').css({ 'max-height': '150px', 'overflow-y': 'auto', 'overflow-x': 'hidden' });
              },
              fnProveedorByDocumento: function () {
                $("#txtcProvDocNro").autocomplete({                      
                  source: function (request, response) {
                    $.ajax({
                        url: Uti.Url.Base + 'persona/persona/AutocompletePersonaBy_nPerRelTipo_cPerDocTipo_cPerDocNro',
                        data:{
                          nPerRelTipo:7,cPerDocTipo:'6',                        
                          cPerDocNro:$('#txtcProvDocNro').val()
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
                   $('#hdnProveedorID').val(ui.item.id);  
                   $('#txtcProvFullName').prop({'value':$.trim(ui.item.cPerFullName),'disabled':'disabled'}); 
                   $('#txtcProvDocNro').prop('disabled',true);
                   $('#btnBusProvNroDoc').attr({'data-title': 'Buscar', 'data-original-title': 'Buscar' });
                   $('#iconBusProvNroDoc').removeClass('fa-search').addClass('fa-question');  
                  },
                  minLength: 2
                });
                $('.ui-autocomplete').css({ 'max-height': '150px', 'overflow-y': 'auto', 'overflow-x': 'hidden' });
            },
            fnProveedorByFullName: function () {
                $("#txtcProvFullName").autocomplete({                      
                  source: function (request, response) {
                    $.ajax({
                        url: Uti.Url.Base + 'persona/persona/AutocompletePersonaBy_nPerRelTipo_cPerDocTipo_cPerFullName',
                        data:{                           
                          nPerRelTipo:7,cPerDocTipo:'6',                          
                          cPerFullName:$('#txtcProvFullName').val()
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
                   $('#hdnProveedorID').val(ui.item.id);  
                   $('#txtcProvDocNro').prop({'value':$.trim(ui.item.cPerDocNro),'disabled':'disabled'}); 
                   $('#txtcProvFullName').prop('disabled',true);
                   $('#btnBusProvNroDoc').attr({'data-title': 'Buscar', 'data-original-title': 'Buscar' });
                   $('#iconBusProvNroDoc').removeClass('fa-search').addClass('fa-question');  
                  },
                  minLength: 2
                });
                $('.ui-autocomplete').css({ 'max-height': '150px', 'overflow-y': 'auto', 'overflow-x': 'hidden' });
            }
           },
           _InsertUpdate:{
             fnProveedor:function(){
              $('#FrmProveedor').parsley().reset();           
              $('#FrmProveedor #txtcPerDocNro,#txtcPerNombre,#txtcPerApellido,#txtcPerDireccion').attr({'data-parsley-required':'true'});
              $('#FrmProveedor #cbonPerJurTipo,#cbonPerJurEstado').attr({'data-parsley-required':'true'});
              $('#FrmProveedor').parsley().validate();
              if($('#FrmProveedor').parsley().isValid()){
                   var ObjProveedor=Object();  
                   ObjProveedor.cAccion='Guardar';         
                   ObjProveedor.nPersonaID=$('#txtnPersonaID').val()=='GENERADO' ? 0 : $('#txtnPersonaID').val();
                   ObjProveedor.cPerDocNro=$.trim($('#txtcPerDocNro').val());                 
                   ObjProveedor.cPerNombre=$.trim($('#txtcPerNombre').val());
                   ObjProveedor.dPerFecNacimiento=$('#txtdPerFecNacimiento').val();
                   ObjProveedor.nPerRelEstado=$('#chkbPerEstado').is(':checked') ? 1 :0;
                   ObjProveedor.nPerRelTipo=7;  
                   ObjProveedor.cPerDireccion=$.trim($('#txtcPerDireccion').val());                  
                   ObjProveedor.cPerApellido=$.trim($('#txtcPerApellido').val());
                   ObjProveedor.nPerJurTipo=$('#cbonPerJurTipo').val();
                   ObjProveedor.nPerJurEstado=$('#cbonPerJurEstado').val();
                   $.ajax({
                    url:Uti.Url.Base+'persona/juridica/InsUpdJuridica',
                    type:'POST',
                    data:{juridica:ObjProveedor},
                    beforeSend:function(){Uti.Modal.Process('open');},
                    success:function(response){  
                       var resultado=JSON.parse(response);
                       Uti.Modal.Message(resultado.Title,resultado.Description, resultado.Type, resultado.Function);
                       if(resultado.Type=="Exito"){                     
                          $('#modal_proveedor').modal('hide');                        
                          $('#hdnProveedorID').val(resultado.nPersonaID);
                          $('#txtcProvFullName').prop({'value':$('#txtcPerApellido').val(),'disabled':true});
                      }
                    },
                    error: function (error) { Uti.Modal.Message(Uti.Message.Title.AssistantOperation, Uti.Message.Description.ErrorAjax, Uti.Message.Type.Error); },
                    complete:function(complete){ Uti.Modal.Process();}
                  })
               }
            },
            fnComprobante:function(){
               $('#FrmComprobante #cbonTipoRecepcionID,#cbonTipoFinalidadID,#txtcProvDocNro').attr({'data-parsley-required':'true'});
               $('#FrmComprobante #cbonTipoMonedaID,#txtnComComTasa,#cbonCondicionPagoID,#txtdComComFecEmision').attr({'data-parsley-required':'true'});
               $('#FrmComprobante #cbonTipoComprobanteID,#txtcComComNroSerie,#txtcComComNroCorrelativo').attr({'data-parsley-required':'true'});
               $('#FrmComprobante').parsley().validate();
               if($('#FrmComprobante').parsley().isValid()){
                   var cabecera=new Object();
                    cabecera.nComComprobanteID=$('#hdnComComprobanteID').val()=='' ? 0 :$('#hdnComComprobanteID').val();
                    cabecera.nEstablecimientoID=$('#cbonEstablecimientoID').val();                   
                    cabecera.nClaseMotivo=1042,
                    cabecera.nValorMotivoID=$('#cbonTipoFinalidadID').val();
                    cabecera.nTipoEmisionID=1;
                    cabecera.nProveedorID=$('#hdnProveedorID').val();
                    cabecera.nTipoMonedaID=$('#cbonTipoMonedaID').val();
                    cabecera.nComComTasa=$('#txtnComComTasa').val();
                    cabecera.nCondicionPagoID=$('#cbonCondicionPagoID').val();
                    cabecera.dComComFecEmision=$('#txtdComComFecEmision').val();
                    cabecera.nTipoCalculoIgvID=$('#cbonTipoCalculoIgvID').val();
                    cabecera.nTipoComprobanteID=$('#cbonTipoComprobanteID').val();
                    cabecera.cComComNroSerie=$('#txtcComComNroSerie').val();
                    cabecera.cComComNroCorrelativo=$('#txtcComComNroCorrelativo').val();
                    cabecera.cComComObservacion=$.trim($('#txtcComComObservacion').val()); 
                    cabecera.nComComImporte=0;                    
                    cabecera.lineas=new Array();
                    if ($("#list_item_compra tr").length == 0) {
                         Uti.Modal.Message(Uti.Message.Title.AssistantDetalleLinea, Uti.Message.Description.RequiredDetalleLinea, Uti.Message.Type.Aviso);
                         return;
                    }
                    else{ 
                       nTipoCalculoIgvID = $('#cbonTipoCalculoIgvID').val();
                       nComComLinePorcentajeIGV=18; 
                       $("#list_item_compra tr").each(function (index, fila) {
                             nComComLinePrecio = parseFloat($(fila).children("td").eq(3).find("input:text[name=txtnComComLinePrecio]").val());
                             nComComLineCantidad = parseFloat($(fila).children("td").eq(4).find("input:text[name=txtnComComLineCantidad]").val());
                             nComComLineImporte = nComComLinePrecio * nComComLineCantidad;
                             nComComLineIGV = 0;

                             if (nTipoCalculoIgvID == 1) {
                                  nComComLineTotal = nComComLineImporte / (1 + nComComLinePorcentajeIGV/100);
                                  nComComLineIGV = nComComLineTotal * (nComComLinePorcentajeIGV / 100);
                                  cabecera.nComComImporte+=nComComLineImporte;
                             }
                             if (nTipoCalculoIgvID == 2) {                                 
                                  nComComLineIGV = nComComLineImporte * (nComComLinePorcentajeIGV/100); 
                                  nComComLineTotal = nComComLineImporte+nComComLineIGV;
                                  cabecera.nComComImporte+=nComComLineTotal;
                             }
                             if (nTipoCalculoIgvID == 3) {                                  
                                  nComComLineIGV = 0;
                                  nComComLineTotal = nComComLineImporte;
                                  cabecera.nComComImporte+=nComComLineTotal
                             }
                           
                             cabecera.lineas.push({
                                 nComComprobanteID: cabecera.nComComprobanteID,
                                 nComComLineItem: $(fila).children("td").eq(0).text(),
                                 nMasPresentacionID: $(fila).children("td").eq(1).find("input:hidden[name=hdnMasPresentacionID]").val(),
                                 nMasterID: $(fila).children("td").eq(1).find("input:hidden[name=hdnMasterID]").val(),
                                 nTipoID: $(fila).children("td").eq(1).find("input:hidden[name=hdnTipoID]").val(),
                                 nComComLinePrecio: nComComLinePrecio,
                                 nComComLineCantidad: nComComLineCantidad,
                                 nComComLineImporte: nComComLineImporte,
                                 nComComLinePorcentajeIGV:nComComLinePorcentajeIGV,
                                 nComComLineIGV:nComComLineIGV,
                                 nComComLineTotal:nComComLineTotal,
                                 nMasPresEquivalencia:$(fila).children("td").eq(1).find('input:hidden[name=hdnMasPresEquivalencia]').val()                            
                             });
                             
                        });
                    };
                   $.ajax({
                   url:Uti.Url.Base+'compra/comprobante/InsUpdComprobante',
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
           _Delete:{
             fnConfirmar: function (Id) {
                Uti.Modal.Message(Uti.Message.Title.AssistantOperation, Uti.Message.Description.QuestionDelete, Uti.Message.Type.Confirmar);
                $('#hdnConfirmID').val(Id);
             },
             fnComprobante(nComComEstado){  
              $('#modal-confirm').modal('hide');                     
                $.ajax({
                  url:Uti.Url.Base+'compra/comprobante/ChangeEstadoComprobante',
                  type:'POST',
                  data:{nComComprobanteID:$('#hdnConfirmID').val(),nComComEstado:nComComEstado},
                  beforeSend:function(){Uti.Modal.Process('open');},
                  success:function(response){        
                      var resultado=JSON.parse(response);
                      Uti.Modal.Message(resultado.Title,resultado.Description, resultado.Type, resultado.Function);
                      if(resultado.Type=="Exito"){                               
                         $('#dtComprobante').dataTable()._fnAjaxUpdate();                        
                      }
                  },
                  error: function (error) { Uti.Modal.Message(Uti.Message.Title.AssistantOperation, Uti.Message.Description.ErrorAjax, Uti.Message.Type.Error); },
                  complete:function(complete){Uti.Modal.Process();}
                })      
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
                'sAjaxSource': Uti.Url.Base+'compra/comprobante/DatatableAll',
                'fnServerParams': function (aoData) {
                    aoData.push(                        
                        { 'name': 'scComComNroSerie', 'value': $.trim($('#txtscComComNroSerie').val()) },
                        { 'name': 'scComComNroCorrelativo', 'value': $.trim($('#txtscComComNroCorrelativo').val()) },
                        { 'name': 'scComComProveedor', 'value': $.trim($('#txtscPerDocNroRazSocial').val()) }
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