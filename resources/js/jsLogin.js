$(function(){
var Login={
	 _fnInit:function(){
          $('#linkAcceder').on('click',function(){Login._fnLogin()});
	  },
	  _fnLogin:function(){
            $('#FrmLogin #txtcUsuUsuario,#txtcUsuClave').attr({'data-parsley-required':'true'});
            $('#FrmLogin').parsley().validate();
            if($('#FrmLogin').parsley().isValid()) {
			$.ajax({
				url:Uti.Url.Base+'login/iniciarsesion',
				type:'POST',
				data:{
                    cUsuUsuario:$('#txtcUsuUsuario').val(),
                    cUsuClave:$('#txtcUsuClave').val()    				 
                 },
                beforeSend:function(){Uti.Modal.Process('open','Conectando');},
				success:function(response){				 
                   var resultado=JSON.parse(response);                    
                   if(resultado.Type=="Exito"){
                   	     window.location.href = resultado.Description;                                           
                   }
                   else{
                   	$('#msg').html(resultado.Description);   
                   }
				},
				error:function(error){},
				complete:function(complete){Uti.Modal.Process();}
			})
		  }
	  }
	} 
	Login._fnInit();
});