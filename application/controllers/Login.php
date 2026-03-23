<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Login extends CI_Controller{
	function __construct(){
     parent::__construct();
     $this->load->model('seguridad/Login_model');
  }    
	function index(){
		$this->load->view('seguridad/login/acceso');
	} 
	function iniciarsesion() {
     if($this->input->is_ajax_request()){         	  
       $usuario = htmlspecialchars(addslashes($this->input->post('cUsuUsuario')));
       $clave = htmlspecialchars(addslashes($this->input->post('cUsuClave')));
    	 $logged_user = $this->Login_model->IniciarSesion($usuario,$clave);
    	 if($logged_user) {   
           $this->session->set_userdata('logged_user', $logged_user);  
           $menu = $this->menu_navegacion();
           $this->session->set_userdata('menu', $menu);       
           $url_principal = base_url() . "dashboard";
           $data = array(
                'Type' => "Exito",
                'Description' => $url_principal
           );
           echo json_encode($data);         
         }
         else {           
           $data = array(
                'Description' => 'Usuario o clave incorrecta',
                'Type' => "Denegado"
            );
            echo json_encode($data);
         }
      }
      else{ 
           redirect('login'); 
      }     
  }
  function close(){       
	   $this->session->unset_userdata('logged_user'); 
     redirect('login');
  }
  function menu_navegacion(){ 
    $listar=$this->Login_model->ListPermisoPorUsuario(@$this->session->userdata('logged_user')->nUsuCodigo);  
     $menu= "<li class=active><a href='".site_url('dashboard')."'>
                 <i class='fa fa-dashboard'></i>
                 <span>Dashboard</span></a> 
            </li>".$this->item_padres($listar); 
      return $menu;       
  } 
  function item_padres($listar){
     $nivel = "";
     $padres = array();
     foreach ($listar as $padre){
        if(!in_array($padre['nPagPadre'], $padres)){
              array_push($padres, $padre['nPagCodigo']);
        }
     }
     $con=0;
     foreach($listar as $row){
       if($row['nPagPadre'] == "0"){   
         $idPagina=$row['nPagCodigo'];                     
         $nombre =  $row['cPagNombre'] ;            
         $url = $row['cPagUrl'] ; 
         $con+=1;
         $open=($con==1)? "class='open'":"";
         $style=($con==1) ? "style='display: block;'":"";
         $link="";
         if(in_array($idPagina, $padres)){                       
           $link="<a href=#><i class='fa fa-delicious'></i><span>$nombre</span></a>";
         }
         else{                       
           $link="<a href='".site_url($url)."'><i class='fa fa-caret-right'></i>$nombre</a>";
         }
         $nivel .= "<li $open>$link";                    
         $cuerpo =rtrim($this->item_hijos($row['nPagCodigo'],$listar,$con));
         if ($cuerpo != "<ul></ul>"){
           $nivel .= $cuerpo;
         }
         $nivel .= "</li>";
        }  
     }     
     $nivel .="";
     return $nivel;
  }  
  function item_hijos($idelemento,$listar,$con){ 
    if($idelemento != ""){                
        $nivel = ($con==1 ? "<ul style='display:block;'>":"<ul>");
        $padres = array();
        foreach ($listar as $padre){
           if (!in_array($padre['nPagPadre'], $padres)){
              array_push($padres, $padre['nPagPadre']);
           }
        }
        foreach($listar as $row){
          if($row['nPagPadre'] == $idelemento){
             $idPagina=$row['nPagCodigo'];  
             $nombre =  $row['cPagNombre'] ;            
             $url = $row['cPagUrl'] ;  
             $link="";
             if (in_array($idPagina, $padres)){                       
              $link="<a href=#><i class='fa fa-delicious'></i><span>$nombre</span></a>";
             }
             else{                       
              $link="<a href='".site_url($url)."'><i class='fa fa-caret-right'></i>$nombre</a>";
             }
             $nivel .= "<li>$link";  
             $con=0;
             $cuerpo = rtrim($this->item_hijos($row['nPagCodigo'],$listar,$con));
             if ($cuerpo != "<ul></ul>"){
               $nivel .= $cuerpo;
             }      
           $nivel .= "</li>";
           }
         }                      
        $nivel .= "</ul>";              
      return $nivel;
     }      
  }  
}
?>