<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Dashboard extends CI_Controller { 
   function __construct(){
      parent::__construct();       
      if(!@$this->session->userdata('logged_user')->cUsuUsuario){          
        redirect('login');      
      }   
   } 
   function index(){   
     $this->load->view('plantilla/intranet/header');
     $this->load->view('plantilla/intranet/aside'); 
     $data['titulo'] =array('Home','Dashboard');
     $this->load->view('plantilla/intranet/section_start',$data); 
     $this->load->view('dashboard');
     $this->load->view('plantilla/intranet/section_end');  
     $this->load->view('plantilla/intranet/footer');
   }
 }
 ?>