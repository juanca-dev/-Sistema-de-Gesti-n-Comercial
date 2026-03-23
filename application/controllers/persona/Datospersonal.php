<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Datospersonal extends CI_Controller{ 
   function __construct(){
    parent::__construct();
    if(!@$this->session->userdata('logged_user')->cUsuUsuario){          
            redirect ('login');     
    }
    $this->load->model('seguridad/Constante_model');
   }
   function index(){     
     $this->load->view('plantilla/intranet/header');
     $this->load->view('plantilla/intranet/aside'); 
     $data['titulo'] =array('Recursos Humanos','Gestión Personal','Datos persona'); 
     $this->load->view('plantilla/intranet/section_start',$data); 
     $data['EstadoCivil']=$this->Constante_model->ListConstante_By_nConCodigo(1002);
     $data['Sexo']=$this->Constante_model->ListConstante_By_nConCodigo(1001);
     $this->load->view('personal/persona/persona_index',$data);
     $this->load->view('plantilla/intranet/section_end'); 
     $this->load->view('msg_modal'); 
     $data['script'] =array('personal/jsManPersonal.js');
     $this->load->view('plantilla/intranet/footer',$data);
   }  
 }
 ?>