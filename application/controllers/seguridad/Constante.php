<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Constante extends CI_Controller{ 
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
     $data['titulo'] =array('Panel Administración','Seguridad','Constante');   
     $this->load->view('plantilla/intranet/section_start',$data);
     $data['Tablas']=$this->Constante_model->ListConstante_By_nConCodigo(0);
     $this->load->view('seguridad/constante/constante_index',$data);
     $this->load->view('plantilla/intranet/section_end'); 
     $this->load->view('msg_modal'); 
     $data['script'] =array('seguridad/jsManConstante.js');
     $this->load->view('plantilla/intranet/footer',$data);
 }
 function InsUpdConstante(){
      if($this->input->is_ajax_request()){  
        $nConCodigo=$this->input->post('nConCodigo');        
        $nConValor=$this->input->post('nConValor');    
        $cConAbreviacion=mb_strtoupper($this->input->post('cConAbreviacion'),'utf-8');
        $cConDescripcion=mb_strtoupper($this->input->post('cConDescripcion'),'utf-8');
        $nConEstado=$this->input->post('nConEstado');
        $cConAccion=mb_strtoupper($this->input->post('cConAccion'),'utf-8');
        date_default_timezone_set('America/Lima');
        $dUsuFechaRegister=date('Y-m-d H:i:s');  
        $mensaje=array('Title'=>'Asistente de operaciones de registro','Type'=>'Exito','Description'=>null);
        $rpta;      
        if($cConAccion=='INSERT'){          
           $rpta=trim($this->Constante_model->InsertConstante(array(
                'nConCodigo'=>$nConCodigo,
                'nConValor'=>$nConValor,
                'cConAbreviacion'=>$cConAbreviacion,
                'cConDescripcion'=>$cConDescripcion,
                'nConEstado'=>$nConEstado,
                'dConFecRegistro'=>$dUsuFechaRegister
            )));
           $mensaje['Description']='El registro ha sido insertado satisfactoriamente';
        }
        else{
           $rpta=trim($this->Constante_model->UpdateConstante(array(
                'nConCodigo'=>$nConCodigo,
                'nConValor'=>$nConValor,
                'cConAbreviacion'=>$cConAbreviacion,
                'cConDescripcion'=>$cConDescripcion,
                'nConEstado'=>$nConEstado,
                'dConFecRegistro'=>$dUsuFechaRegister
            ))); 
           $mensaje['Description']='El registro ha sido modificado satisfactoriamente';
        } 
        if($rpta==='ExistDescripcion'){
           $mensaje['Type']='Aviso';
           $mensaje['Description']='El descripción de la constante ya existe';
        }        
        else if($rpta>0){        
           $mensaje['Type']='Exito';
        }
        else if($rpta>0){        
           $mensaje['Type']='Exito';
        }
        else{
           $mensaje['Type']='Error';
           $mensaje['Description']='No se pudo realizar la operación';
        }    
        echo json_encode($mensaje);
    }
    else{
         $this->load->view('Error404');       
     }
 }
 function ChangeEstadoConstante(){
     if($this->input->is_ajax_request()){  
        $nConCodigo=$this->input->post('nConCodigo'); 
        $nConValor=$this->input->post('nConValor');   
        $nConEstado=$this->input->post('nConEstado');
        date_default_timezone_set('America/Lima');
        $dUsuFechaRegister=date('Y-m-d H:i:s');    
        $rpta=trim($this->Constante_model->ChangeEstadoConstante(array(
                'nConCodigo'=>$nConCodigo,   
                'nConValor'=>$nConValor,
                'nConEstado'=>$nConEstado,
                'dConFecRegistro'=>$dUsuFechaRegister
              )));
        $mensaje=array('Title'=>'Asistente de operaciones de registro','Type'=>'Exito','Description'=>'El registro seleccionado ha sido cambio de estado');
        if($rpta===0){ 
           $mensaje['Type']='Error';
           $mensaje['Description']='No se pudo cambiar el estado del registro';
        }
        echo json_encode($mensaje);
    }
    else{
         $this->load->view('Error404');       
     }
 } 
 function ObjectConstanteByCodigoAndValor(){
       if($this->input->is_ajax_request()){    
          echo json_encode(
            $this->Constante_model->ObjectConstanteByCodigoAndValor($this->input->post('nConCodigo'),$this->input->post('nConValor'))
          );
       }
       else{
         $this->load->view('Error404');   
       }
 }
 function DatatableConstanteAll(){
   if($this->input->is_ajax_request()){   
      $nsConValor=$this->input->post('nsConValor');
      $pagina_inicia=$this->input->post('iDisplayStart');
      $total_paginas=$this->input->post('iDisplayLength');
      $sEcho=$this->input->post('sEcho');       
      $result=$this->Constante_model->DatatableConstanteAll($nsConValor,$pagina_inicia,$total_paginas);
      $num_rows=$result["num_rows"];
      $aaData=array();
      foreach ($result["result_array"] as $row){
         array_push($aaData,
            array(
             $row['nConCodigo'], 
             $row['nConValor'],
             $row['cConAbreviacion'],
             $row['cConDescripcion'],
             $row['dConFecRegistro'],             
             ($row['nConEstado']==1 ? '<span class="label bg-greensea">Activo</span>' :'<span class="label bg-lightred">Inactivo</span>'),             
             ($row['nConEstado']==1 ? '<a href="javascript:void(0)" name=linkEditar class="btn btn-default btn-rounded-20 btn-xs pull-center" title=Editar tabindex='.$row['nConValor'].'><i class="fa fa-pencil text-primary"></i></a>' :'&nbsp;'),
             ($row['nConEstado']==1 ? '<a href=javascript:void(0) name=linkDesactivar class="btn btn-default btn-rounded-20 btn-xs pull-center" title=Desactivar tabindex='.$row['nConValor'].'><i class="fa fa-trash-o text-success"></i></a>' :'<a href=javascript:void(0) class="btn btn-default btn-rounded-20 btn-xs pull-center" name=linkActivar title=Activar tabindex='.$row['nConValor'].'><i class="fa fa-refresh text-success"></i></a>')              
              )
           );                         
         };
         $arreglo =array("sEcho"=>$sEcho,"iTotalRecords"=>$num_rows,"iTotalDisplayRecords"=>$num_rows,"aaData" =>$aaData); 
          echo json_encode($arreglo);
      }
      else{
          $this->load->view('Error404');   
      }
   }

}
?>