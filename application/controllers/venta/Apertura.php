<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Apertura extends CI_Controller{ 
  function __construct(){
    parent::__construct();
    if(!@$this->session->userdata('logged_user')->cUsuUsuario){          
            redirect ('login');     
    }
    $this->load->model('venta/VenCajaApertura_model');    
  }

  function ListFacturaBoletaRecibo(){
    if($this->input->is_ajax_request()){ 
       $nUsuCodigo=@$this->session->userdata('logged_user')->nUsuCodigo;  
       $nTipoEmisionID=$this->input->post('nTipoEmisionID'); 
       $cTipoComprobanteIDs ='1,3,101';
       echo json_encode($this->VenCajaApertura_model->ListVenCajaAperSerieByEmitir($this->input->post('nEstablecimientoID'),$cTipoComprobanteIDs,$nUsuCodigo,$nTipoEmisionID)
         );
    }
    else{
      $this->load->view('Error404');   
    }
   }
}
?>