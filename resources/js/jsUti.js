var Uti={
	  Url: {
        Base:base_url,
        Site:site_url
      },     
	  DataTable:{
	    	sUrl:base_url+'resources/js/spanish-config.txt',
	    	iDisplayLength:{
	    		NumRows5:5,
	    		NumRows10:10,
	    		NumRows15:15,
	    		NumRows20:20,
	    		NumRows25:25,
	    		NumRows30:30,
	    		NumRows35:35,
	    		NumRows40:40,
	    		NumRows45:45,
	    		NumRows50:50,
          NumRows1000:1000  		
	    	},
	    	_fnAjaxUpdate:function(IdTabla){
	    		$('#'+IdTabla).dataTable()._fnAjaxUpdate(); 
	    	}   
	  },
	  KeyBoard:{
	  	   Letters: function (e) {
                tecla = (document.all) ? e.keyCode : e.which; // 2
                if (tecla == 8) return true; // 3
                patron = /[A-Za-zñÑáéíóúÁÉÍÓÚ\s]/; // 4   
                te = String.fromCharCode(tecla); // 5
                return patron.test(te); // 6
            },
            Numbers: function (e) {
                var key = window.Event ? e.which : e.keyCode;
                return ((key >= 48 && key <= 57) || (key == 8));
            },
            LettersAndNumbers: function (e) {
                tecla = (document.all) ? e.keyCode : e.which; // 2
                if (tecla == 8) return true; // 3
                patron = /[A-Za-z0-9ñÑáéíóúÁÉÍÓÚ\s]/; // 4   
                te = String.fromCharCode(tecla); // 5
                return patron.test(te); // 6
            },
	  	   	Decimal: function (evt, control,num_decimales) {
                var charCode = (evt.which) ? evt.which : event.keyCode;
                if (charCode > 31 && (charCode < 48 || charCode > 57) && charCode != 46)
                    return false;
                else {
                    var len = $(control).val().length;
                    var index = $(control).val().indexOf('.');
                    if (index > 0 && charCode == 46) {
                        return false;
                    }
                    if (index > 0) {
                        var CharAfterdot = (len + 1) - index;
                        if (CharAfterdot > num_decimales+1) {
                            return false;
                        }
                    }
                }
                return true;
            }      
	  },
      Download: {
            Bytes: function (ByteArray, ReportName) {
                var blob = new Blob([ByteArray]);
                var link = document.createElement('a');
                link.href = window.URL.createObjectURL(blob);
                var fileName = ReportName;
                link.download = fileName;
                link.click();
            },
            Base64: function (cadenaBase64, ReportName) {
                var ArrayByte = Uti.Convert.Base64ToArrayByte(cadenaBase64);
                var blob = new Blob([ArrayByte]);
                var link = document.createElement('a');
                link.href = window.URL.createObjectURL(blob);                
                var fileName = ReportName;
                link.download = fileName;
                link.click();
            }            
      },
	  Message: {
            Title: {
                AssistantSearch: 'Asistente de busqueda de información',
                AssistantOperation: 'Asistente de operaciones de registro',
                AssistantDetalleLinea: 'Asistente de detalle de lineas'               
            },
            Type: {
                Error: 'Error',
                Alerta: 'Alerta',
                Aviso: 'Aviso',
                Confirmar:'Confirmar'
            },
            Description: {
                ErrorAjax: 'Ha ocurrido un error con su petición, Comuniquese con su Proveedor de servicio',
                ProcessInformation: 'Procesando informaci&oacute;n.',
                LoadingInformation: 'Cargando informaci&oacute;n.',
                QuestionDelete: '¿Esta seguro de eliminar este registro?',
                RequiredDetalleLinea: 'Debe agregar al menos una linea al detalle',
                RequiredSeleccionarDetalleLinea: 'Debe elegir almenos una opcion del detalle de la lista'
            }            
       },
	  Convert:{
	  	String:{

	  	},
	  	Numeric:function(valor){
           vari =String($.trim(valor)=='' ? 0 :valor).split(",").join("");
           return parseFloat(vari);
	  	},
        Base64ToArrayByte:function(cadenaBase64) {
              var binaryString = window.atob(cadenaBase64);
              var binaryLen = binaryString.length;
              var bytes = new Uint8Array(binaryLen);
              for (var i = 0; i < binaryLen; i++) {
                var ascii = binaryString.charCodeAt(i);
                bytes[i] = ascii;
              }
              return bytes;
       }
	  },
	  Format:{
          Numeric2:function(valor){
               return valor.toFixed(2);
          }
	  }, 
	  Modal:{
	  	  Message: function(title, msg, tipo,funcion=null) {
          if(tipo=='Confirmar'){
             tipo='confirm';
          }
	        $('#modal-' + tipo).modal('show');
	        $('#modal-' + tipo + ' .mensaje').html(msg);
	        $('#modal-' + tipo + ' .modal-title').html(title);       
           },
           Process:function(modo,msg){
             if(modo=='open'){
             	if (!msg) msg = 'Procesando..';
              $('body').prepend("<div id='ajax-overlay'><div id='ajax-overlay-body' class='center'><i class='fa fa-spinner fa-pulse fa-3x fa-fw'></i><span class='sr-only' style='position:relative'><br/>" + msg + "</span></div></div>");
              $("#ajax-overlay").css({
		            position: 'absolute',
		            color: '#FFFFFF',
		            top: '0',
		            left: '0',
		            width: '100%',
		            height: '100%',
		            position: 'fixed',
		            background: 'rgba(39, 38, 46, 0.67)',
		            'text-align': 'center',
		            'z-index': '9999'
		        });
		        $("#ajax-overlay-body").css({
		            position: 'absolute',
		            top: '40%',
		            left: '50%',
		            width: '120px',
		            height: '48px',
		            'margin-top': '-12px',
		            'margin-left': '-60px',
		            //background: 'rgba(39, 38, 46, 0.1)',
		            '-webkit-border-radius':    '10px',
		            '-moz-border-radius':       '10px',
		            'border-radius':            '10px'
		        });
       			 $("#ajax-overlay").fadeIn(50);
             }
             else{
             	$("#ajax-overlay").fadeOut(100, function(){
		            $("#ajax-overlay").remove();
		        });
             }
           }        
	  },
	  Date: {
            Today: function () {
                var date = new Date();
                var month = date.getMonth() + 1;
                var day = date.getDate();                 
                var current_date = (day < 10 ? '0' : '') + day + '/' + (month < 10 ? '0' : '') + month + '/' + date.getFullYear();
                return current_date;
            }
      },
    SetTimeout: {
            Debounce: function (fn, delay=500) {
             let timeoutID;
              return function (...args) {
                if (timeoutID) clearTimeout(timeoutID);
                timeoutID = setTimeout(() => {
                    fn(...args)
                }, delay);
             }
           }
    }
}