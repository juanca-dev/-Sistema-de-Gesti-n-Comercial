<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Pagina extends CI_Controller{ 
  function __construct(){
    parent::__construct();
    if(!@$this->session->userdata('logged_user')->cUsuUsuario){          
           redirect ('login/');      
    }        
    $this->load->model('seguridad/Pagina_model');
 } 
 function index(){   
        $this->load->view('plantilla/intranet/header');
        $this->load->view('plantilla/intranet/aside'); 
        $data['titulo'] =array('Panel Administración','Seguridad','Pagina');  
        $this->load->view('plantilla/intranet/section_start',$data); 
        $this->load->view('seguridad/pagina/pagina_index');
        $this->load->view('plantilla/intranet/section_end'); 
        $this->load->view('msg_modal'); 
        $data['script'] =array('seguridad/jsManPagina.js');
        $this->load->view('plantilla/intranet/footer',$data);
 }
 function InsUpdPagina(){
   if($this->input->is_ajax_request()){ 
      $mensaje=array('Title'=>'Asistente de operaciones de registro','Type'=>'Exito','Description'=>null); 
      try{
        $nPagCodigo=$this->input->post('nPagCodigo');
        $cPagNombre=$this->input->post('cPagNombre');
        $cPagUrl=$this->input->post('cPagUrl');
        $cPagDescripcion=$this->input->post('cPagDescripcion');
        $nPagPadre=$this->input->post('nPagPadre');
        $bPagEstado=$this->input->post('bPagEstado')==1 ? true:false;
        $nPagOrden=$this->input->post('nPagOrden');
        date_default_timezone_set('America/Lima');
        $dUsuFechaRegister=date('Y-m-d H:i:s'); 
        $nUsuCodigoRegister=@$this->session->userdata('logged_user')->nUsuCodigo; 
        $rpta;
        if($nPagCodigo==0){
          $rpta=trim($this->Pagina_model->InsertPagina(array(
                'cPagNombre'=>$cPagNombre,
                'cPagUrl'=>$cPagUrl,
                'cPagDescripcion'=>$cPagDescripcion,
                'nPagPadre'=>$nPagPadre,
                'nPagOrden'=>$nPagOrden,
                'bPagEstado'=>$bPagEstado,
                'dUsuFechaRegister'=>$dUsuFechaRegister,
                'nUsuCodigoRegister'=>$nUsuCodigoRegister,
                'cPagTipoTransaccion'=>'INSERTO'
              )));
         $mensaje['Description']='El registro ha sido insertado satisfactoriamente';
        }
        else{
           $rpta=trim($this->Pagina_model->UpdatePagina(array(          
              'cPagNombre'=>$cPagNombre,
              'cPagUrl'=>$cPagUrl,
              'cPagDescripcion'=>$cPagDescripcion,
              'nPagPadre'=>$nPagPadre,
              'nPagOrden'=>$nPagOrden,
              'bPagEstado'=>$bPagEstado,
              'dUsuFechaModify'=>$dUsuFechaRegister,
              'nUsuCodigoModify'=>$nUsuCodigoRegister,
              'cPagTipoTransaccion'=>'MODIFICO'
             ),$nPagCodigo)); 
           $mensaje['Description']='El registro ha sido modificado satisfactoriamente';
        } 
        if($rpta==='existe'){
           $mensaje['Type']='Aviso';
           $mensaje['Description']='La Url de la pagina ya existe';
        }
        else if($rpta>0){        
           $mensaje['Type']='Exito';
        }
        else{
           $mensaje['Type']='Error';
           $mensaje['Description']='No se pudo realizar la operación';
        }    
      }
      catch(Exception $e){
         $mensaje['Type']='Error';
         $mensaje['Description']='No se pudo realizar la operación';
         $mensaje['Exception']='Se produjo un error de Exception: '.$e->getMessage();
       }
     echo json_encode($mensaje);
  }
  else{
       $this->load->view('Error404');       
   }
 }
 function ChangeEstadoPagina(){
   if($this->input->is_ajax_request()){ 
      $mensaje=array('Title'=>'Asistente de operaciones de registro','Type'=>'Exito','Description'=>'El registro seleccionado ha sido cambio de estado');
      try{
        $nPagCodigo=$this->input->post('nPagCodigo');     
        $bPagEstado=$this->input->post('bPagEstado')==1 ? true:false;
        date_default_timezone_set('America/Lima');
        $dUsuFechaRegister=date('Y-m-d H:i:s');    
        $rpta=trim($this->Pagina_model->ChangeEstadoPagina(array(             
                'bPagEstado'=>$bPagEstado,
                'dUsuFechaModify'=>$dUsuFechaRegister,
                'nUsuCodigoModify'=>@$this->session->userdata('logged_user')->nUsuCodigo,
                'cPagTipoTransaccion'=>$bPagEstado ? 'ACTIVO':'DESACTIVO'
              ),$nPagCodigo));     
        if($rpta===0){ 
           $mensaje['Type']='Error';
           $mensaje['Description']='No se pudo cambiar el estado del registro';
        }      
      }
      catch(Exception $e){
         $mensaje['Type']='Error';
         $mensaje['Description']='No se pudo realizar la operación';
         $mensaje['Exception']='Se produjo un error de Exception: '.$e->getMessage();
      }
      echo json_encode($mensaje);
  }
  else{
       $this->load->view('Error404');       
   }
 } 
 function ObjectPagina(){
   if($this->input->is_ajax_request()){ 
     echo json_encode($this->Pagina_model->ObjectPagina($this->input->post('nPagCodigo')));
   }
   else{
      $this->load->view('Error404');  
   }
 }
 function TreeView(){
   if($this->input->is_ajax_request()){      
      $fila="<ul>";            
      $fila.="<li>
               <a style='cursor:default;text-decoration:none'>
                  &nbsp;ROOT&nbsp;&nbsp;
               </a>
               <span><a href=javascript:void(0) class='btn btn-primary btn btn-xs' id=lnkRoot>
                  <i class='fa fa-plus'></i>&nbsp; Agregar</a>
                </span>
               <ul>".$this->ItemTreeView() ."</ul>
             </li>";         
      $fila.="</ul>";  
      echo $fila; 
    }
    else{
       $this->load->view('Error404');       
    }
  }     
  function ItemTreeView(){
      $lista=$this->Pagina_model->ListPaginaAll();  
      $nivel = "";
      foreach($lista as $row){
         $nPagCodigo=$row['nPagCodigo'];         
        if($row['nPagPadre'] == "0"){ 
          $nombre=$row['cPagNombre'];            
          $url=$row['cPagUrl'] ;          
          $add="<a id=lnkAdd".$row['nPagCodigo']." onclick=Pagina._fnAdd(".$row['nPagCodigo'].") class='btn btn-default btn-rounded-20 btn-xs' data-toggle=tooltip data-original-title=Agregar title><i class='fa fa-plus'></i></a>";
          $edit = "<a id=lnkEditar".$row['nPagCodigo']." onclick=Pagina._fnObjeto($nPagCodigo) class='btn btn-default btn-rounded-20 btn-xs'><i class='fa fa-pencil text-primary'></i></a>";
          $desac = "<a id=lnkState".$row['nPagCodigo']." onclick=Pagina._fnChangeState($nPagCodigo,0) class='btn btn-default btn-rounded-20 btn-xs'><i class='fa fa-trash-o text-success'></i></a>";
          $act  = "<a id=lnkState".$row['nPagCodigo']." onclick=Pagina._fnChangeState($nPagCodigo,1) class='btn btn-default btn-rounded-20 btn-xs'><i class='fa fa-refresh text-success'></i></a>";
          $nivel .= "<li id=linea".$row['nPagCodigo']." tabindex='$nombre'>
               <a id=link".$row['nPagCodigo']." onmouseover=Pagina._fnShowHide($nPagCodigo,1000) style='text-decoration:none'>$nombre</a>
               <span id=span_$nPagCodigo class=1000 style='display:none'>
                  &nbsp;&nbsp;$add&nbsp;&nbsp;&nbsp;$edit&nbsp;&nbsp;&nbsp;
                 ".($row['bPagEstado'] ? $desac :$act).
                "</span>";
          $cuerpo = $this->SubItemTreeView($row['nPagCodigo'] , $lista);
          if ($cuerpo != "<ul></ul>")
          { $nivel .= $cuerpo;}
          $nivel .= "</li>";
        }  
       }     
      $nivel .="";
     return $nivel;
   }  
   function SubItemTreeView($idelemento, $lista){ 
     if($idelemento != ""){                
      $hijosdirectos = "<ul>";
       foreach($lista as $row){
         $nPagCodigo= $row['nPagCodigo'];         
         if($row['nPagPadre'] == $idelemento){           
            $nombre=$row['cPagNombre'] ;            
            $url=$row['cPagUrl'] ; 
            $add="<a id=lnkAdd".$row['nPagCodigo']." onclick=Pagina._fnAdd(".$row['nPagCodigo'].") class='btn btn-default btn-rounded-20 btn-xs' data-toggle=tooltip data-original-title=Agregar><i class='fa fa-plus'></i></a>";
            $edit="<a id=lnkEditar".$row['nPagCodigo']." onclick=Pagina._fnObjeto($nPagCodigo) class='btn btn-default btn-rounded-20 btn-xs'><i class='fa fa-pencil text-primary'></i></a>";
            $desac="<a id=lnkState".$row['nPagCodigo']." onclick=Pagina._fnChangeState($nPagCodigo,0) class='btn btn-default btn-rounded-20 btn-xs'><i class='fa fa-trash-o text-success'></i></a>";
            $act="<a id=lnkState".$row['nPagCodigo']." onclick=Pagina._fnChangeState($nPagCodigo,1) class='btn btn-default btn-rounded-20 btn-xs'><i class='fa fa-refresh text-success'></i></a>";
           $hijosdirectos .= "<li id=linea".$row['nPagCodigo']." tabindex='$nombre'>
               <a id=link".$row['nPagCodigo']." onmouseover=Pagina._fnShowHide($nPagCodigo,1000) style='text-decoration:none'>$nombre</a>
               <span id=span_$nPagCodigo class=1000 style='display:none'>
                  &nbsp;&nbsp;$add&nbsp;&nbsp;&nbsp;$edit&nbsp;&nbsp;&nbsp;
                 ".($row['bPagEstado'] ? $desac :$act).
                "</span>";
             $cuerpo = $this->SubItemTreeView($row['nPagCodigo'] , $lista);
             if ($cuerpo != "<ul></ul>")
                 { $hijosdirectos .= $cuerpo;}                       
                $hijosdirectos .= "</li>";                      
             }                                            
          }
        $hijosdirectos .= "</ul>";              
       return $hijosdirectos;
      }                        
   }
}
?>