<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Persona extends CI_Controller{ 
   function __construct(){
    parent::__construct();
    if(!@$this->session->userdata('logged_user')->cUsuUsuario){          
            redirect ('login');     
    }        
    $this->load->model('persona/Persona_model');   
   }

  function AutocompletePersonaBy_nPerRelTipo_cPerDocTipo_cPerDocNro(){
     if($this->input->is_ajax_request()){ 

      $result_array=$this->Persona_model->ListPersonaBy_nPerRelTipo_cPerDocTipo_cPerDocNro($this->input->post('nPerRelTipo'),$this->input->post('cPerDocTipo'),$this->input->post('cPerDocNro'));

      $lista=array(); 
      foreach ($result_array as $row){  
         $lista[]= array(
         	'id' => $row['nPersonaID'],
            'value' => $row['cPerDocNro'],
            'cPerFullName' => $row['cPerApellido'].' '.$row['cPerNombre'],            
            'cPerDireccion'=>$row['cPerDireccion']                         
           );
      }      
       echo json_encode($lista);       
     }
     else{
       $this->load->view('Error404');   
     }
  }
  function AutocompletePersonaBy_nPerRelTipo_cPerDocTipo_cPerFullName(){
     if($this->input->is_ajax_request()){  

      $result_array=  $this->Persona_model->ListPersonaBy_nPerRelTipo_cPerDocTipo_cPerFullName($this->input->post('nPerRelTipo'),$this->input->post('cPerDocTipo'),$this->input->post('cPerFullName'));

      $lista=array(); 
      foreach ($result_array as $row){  
         $lista[]= array(
         	'id' => $row['nPersonaID'],
            'value' => $row['cPerApellido'].' '.$row['cPerNombre'],
            'cPerDocNro' => $row['cPerDocNro'],             
            'cPerDireccion'=>$row['cPerDireccion']                         
           );
      }      
       echo json_encode($lista);  
     }
     else{
       $this->load->view('Error404');   
     }
  }
}
?>