<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Cliente extends CI_Controller{ 
  function __construct(){
    parent::__construct();
    if(!@$this->session->userdata('logged_user')->cUsuUsuario){          
            redirect ('login');     
    }        
    $this->load->model('persona/Natural_model');
    $this->load->model('seguridad/Constante_model');
 }
 function natural(){     
     $this->load->view('plantilla/intranet/header');
     $this->load->view('plantilla/intranet/aside'); 
     $data['titulo'] =array('Comercial y Ventas','Gestión Ventas','Cliente natural'); 
     $this->load->view('plantilla/intranet/section_start',$data); 
     $data['EstadoCivil']=$this->Constante_model->ListConstante_By_nConCodigo(1002);
     $data['Sexo']=$this->Constante_model->ListConstante_By_nConCodigo(1001);
     $this->load->view('venta/cliente/natural/natural_index',$data);
     $this->load->view('plantilla/intranet/section_end'); 
     $this->load->view('msg_modal'); 
     $data['script'] =array('venta/jsManClienteNatural.js');
     $this->load->view('plantilla/intranet/footer',$data);
   } 
   function juridico(){     
     $this->load->view('plantilla/intranet/header');
     $this->load->view('plantilla/intranet/aside'); 
     $data['titulo'] =array('Comercial y Ventas','Gestión Ventas','Cliente juridico'); 
     $this->load->view('plantilla/intranet/section_start',$data); 
     $data['TipoContribuyente']=$this->Constante_model->ListConstante_By_nConCodigo(1030);
     $data['EstadoContribuyente']=$this->Constante_model->ListConstante_By_nConCodigo(1031);
     $this->load->view('venta/cliente/juridico/juridico_index',$data);
     $this->load->view('plantilla/intranet/section_end'); 
     $this->load->view('msg_modal'); 
     $data['script'] =array('venta/jsManClienteJuridico.js');
     $this->load->view('plantilla/intranet/footer',$data);
   }   
}
?>