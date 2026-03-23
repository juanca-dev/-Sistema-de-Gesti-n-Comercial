 var Pagina={
    _fnShowHide: function(id,clase) {            
       $("." + clase).hide();
       $("#span_" + id).show(); 
    },
    _fnObjeto:function(nPagCodigo){
       $.ajax({
         url:Uti.Url.Base+'seguridad/pagina/ObjectPagina',
         type:'POST',
         data:{nPagCodigo:nPagCodigo},
         beforeSend:function(){Uti.Modal.Process('open');},
         success:function(response){
            var resultado=JSON.parse(response);            //Uti.Modal.Message(resultado.Title,resultado.Description, resultado.Type, resultado.Function);
            Pagina._fnClear();          
            $('#txtnPagCodigo').val(resultado.nPagCodigo);
            $('#txtcPagNombre').val($.trim(resultado.cPagNombre));
            $('#hdnPagPadre').val(resultado.nPagPadre);  
            cPagPadre=$('#linea'+resultado.nPagCodigo).parent().parent().attr('tabindex'); 
            $('#txtcPagPadre').val($.trim(cPagPadre==undefined ? 'ROOT':cPagPadre));
            $('#txtcPagUrl').val($.trim(resultado.cPagUrl));
            $('#txtnPagOrden').val(resultado.nPagOrden);
            $('#txtcPagDescripcion').val($.trim(resultado.cPagDescripcion));
            $('#chkbPagEstado').iCheck(resultado.bPagEstado==1 ? 'check':'uncheck');
            $("#btnInsUpdPagina span").html('Editar&nbsp;&nbsp;');
            $("#btnInsUpdPagina").attr('disabled',false);
         },
         error:function(error){},
         complete:function(complete){Uti.Modal.Process();}
       })   
    },
    _fnChangeState:function(nPagCodigo,bPagEstado){          
      $.ajax({
       url:Uti.Url.Base+'seguridad/pagina/ChangeEstadoPagina',
       type:'POST',
       data:{nPagCodigo:nPagCodigo,bPagEstado:bPagEstado},
       beforeSend:function(){Uti.Modal.Process('open');},
       success:function(response){              
         var resultado=JSON.parse(response);
         Uti.Modal.Message(resultado.Title,resultado.Description, resultado.Type, resultado.Function);
         if(resultado.Type=="Exito"){
            if (bPagEstado == 0) {             
              $('#lnkState' + nPagCodigo+' i').removeClass('fa-trash-o').addClass("fa-refresh");
              $('#lnkState' + nPagCodigo).attr({ 'onclick': 'Pagina._fnChangeState('+nPagCodigo +',1)', 'title': 'Activar Pagina'});
            }
            else {              
              $('#lnkState' + nPagCodigo+' i').removeClass('fa-refresh').addClass('fa-trash-o');               
              $('#lnkState' + nPagCodigo).attr({ 'onclick': 'Pagina._fnChangeState('+nPagCodigo +',0)', 'title': 'Desactivar pagina'});
            }
            Pagina._fnClear();                                          
         }
       },
       error:function(error){},
       complete:function(complete){Uti.Modal.Process();}
       })        
    }, 
    _fnClear:function(){                
      $('#txtcPagNombre,#txtcPagDescripcion,#txtcPagUrl').val(''),$('#hdnPagPadre').val('0'),$('#txtcPagPadre').val('ROOT');
      $('#txtnPagOrden').val(1);
      $('#chkbPagEstado').iCheck('check');
      $('#btnInsUpdPagina span').html('Guardar');
      $("#btnInsUpdPagina").attr('disabled',true);
      $('#txtnPagCodigo').val('GENERADO');
      $('#FrmPagina').parsley().reset();       
    }, 
    _fnAlert:function(){
       alert('--');
    },
    _fnAdd:function(nPagCodigo){
      Pagina._fnClear();
      $('#hdnPagPadre').val(nPagCodigo),$('#txtcPagPadre').val($('#link'+nPagCodigo).text());
      $('#txtcPagNombre').focus();
      $('#btnInsUpdPagina').attr('disabled',false);
    }    
   }
$(function(){
	 Pagina.prototype ={
		_fnInit:function(){
		   $('#btnInsUpdPagina').click(this._fnInsertUpdate); 
		   $('#btnNewPagina').click(this._fnClear);
        this._fnTreeView();
       //Pagina._fnAlert();        
		},
		_fnClear:Pagina._fnClear,
		_fnInsertUpdate:function(){           
	    $('#FrmPagina input:text,#txtnPagOrden').attr({'data-parsley-required':'true'});
      $('#FrmPagina').parsley().validate();
        if($('#FrmPagina').parsley().isValid()) {
      			$.ajax({
      				url:Uti.Url.Base+'seguridad/pagina/InsUpdPagina',
      				type:'POST',
      				data:{
                  nPagCodigo:$('#txtnPagCodigo').val()=='GENERADO' ? 0 :$('#txtnPagCodigo').val(),
          				cPagNombre:$.trim($('#txtcPagNombre').val()),
                  nPagPadre:$('#hdnPagPadre').val(),
                  cPagUrl:$.trim($('#txtcPagUrl').val()),
                  nPagOrden:$('#txtnPagOrden').val(),
                  cPagDescripcion:$.trim($('#txtcPagDescripcion').val()),
                  bPagEstado:$('#chkbPagEstado').is(':checked') ? 1 :0 
              },
      			  beforeSend:function(){Uti.Modal.Process('open');},
              success:function(response){				 
                 var resultado=JSON.parse(response);
                 Uti.Modal.Message(resultado.Title,resultado.Description, resultado.Type, resultado.Function);
                 if(resultado.Type=="Exito"){
               	    Pagina.prototype._fnClear();                                                    
                 }
      				},
      				error:function(error){},
      				complete:function(complete){ Uti.Modal.Process();}
			     })
		    }
		},		
    _fnTreeView:function(){   
      $("#TreeView").html("<img src="+base_url + "resources/images/ajax-loader.gif />");
      $.post(Uti.Url.Base+ "seguridad/pagina/TreeView", { },
      function (data) {              
        $("#TreeView").html(data).treeview({
          collapsed: false,
          animated: "medium",
          control: "#sidetreecontrol",
          persist: "location"
         }) 
          $('#lnkRoot').click(function(){
              Pagina.prototype._fnClear();
            $('#hdnPagPadre').val('0'),$('#txtcPagPadre').val('ROOT');
            $('#txtcPagNombre').focus();
            $('#btnInsUpdPagina').attr('disabled',false);
          })              
       });
    }      		 
	};
	Pagina.prototype._fnInit();
})