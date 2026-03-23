<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Cargo extends CI_Controller { 
   function __construct(){
      parent::__construct();    
      if(!@$this->session->userdata('logged_user')->cUsuUsuario){          
           redirect ('login');    
      }    
      $this->load->model('persona/Cargo_model');
   } 
   function index(){   
        $this->load->view('plantilla/intranet/header');
        $this->load->view('plantilla/intranet/aside'); 
        $data['titulo'] =array('Recursos Humanos','Gestión Personal','Cargo');   
        $this->load->view('plantilla/intranet/section_start',$data); 
        $this->load->view('personal/cargo/cargo_index');
        $this->load->view('plantilla/intranet/section_end'); 
        $this->load->view('msg_modal'); 
        $data['script'] =array('personal/jsManCargo.js');
        $this->load->view('plantilla/intranet/footer',$data);
    }
   function InsUpdCargo(){
      if($this->input->is_ajax_request()){  
        $nCargoCodigo=$this->input->post('nCargoCodigo');
        $cCargoNombre=mb_strtoupper($this->input->post('cCargoNombre'),'utf-8');
        $bCargoEstado=$this->input->post('bCargoEstado')==1 ? true:false;
        date_default_timezone_set('America/Lima');
        $dUsuFechaRegister=date('Y-m-d H:i:s'); 
        $nUsuCodigoRegister=@$this->session->userdata('logged_user')->nUsuCodigo;   
        $mensaje=array('Title'=>'Asistente de operaciones de registro','Type'=>'Exito','Description'=>null);
        $rpta = "" ;
        if($nCargoCodigo==0){
           $rpta=trim($this->Cargo_model->InsertCargo(array(
                'cCargoNombre'=>$cCargoNombre,
                'bCargoEstado'=>$bCargoEstado,
                'dUsuFechaRegister'=>$dUsuFechaRegister,
                'nUsuCodigoRegister'=>$nUsuCodigoRegister,
                'cCargoTipoTransaccion'=>'INSERTO'
              )));
           $mensaje['Description']='El registro ha sido insertado satisfactoriamente';
        }
        else{
           $rpta=trim($this->Cargo_model->UpdateCargo(array(          
              'cCargoNombre'=>$cCargoNombre,
              'bCargoEstado'=>$bCargoEstado,
              'dUsuFechaModify'=>$dUsuFechaRegister,
              'nUsuCodigoModify'=>$nUsuCodigoRegister,
              'cCargoTipoTransaccion'=>'MODIFICO'
             ),$nCargoCodigo)); 
           $mensaje['Description']='El registro ha sido modificado satisfactoriamente';
        } 
        if($rpta==='existe'){
           $mensaje['Type']='Aviso';
           $mensaje['Description']='El nombre del cargo ya existe';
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
   function ChangeEstadoCargo(){
     if($this->input->is_ajax_request()){  
        $nCargoCodigo=$this->input->post('nCargoCodigo');     
        $bCargoEstado=$this->input->post('bCargoEstado')==1 ? true:false;
        date_default_timezone_set('America/Lima');
        $dUsuFechaRegister=date('Y-m-d H:i:s');    
        $rpta=trim($this->Cargo_model->ChangeEstadoCargo(array(             
                'bCargoEstado'=>$bCargoEstado,
                'dUsuFechaModify'=>$dUsuFechaRegister,
                'nUsuCodigoModify'=>@$this->session->userdata('logged_user')->nUsuCodigo,
                'cCargoTipoTransaccion'=>$bCargoEstado ? 'ACTIVO':'DESACTIVO'
              ),$nCargoCodigo));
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
   function ListCargo(){
     if($this->input->is_ajax_request()){  
     echo json_encode($this->Cargo_model->ListCargo());
     }
     else{
         $this->load->view('Error404');       
     }
   }
   function DatatableCargoAll(){
       if($this->input->is_ajax_request()){    
         $cCargoNombre=mb_strtoupper($this->input->post('scCampo'),'utf-8');
         $pagina_inicia=$this->input->post('iDisplayStart');
         $total_paginas=$this->input->post('iDisplayLength');
         $sEcho=$this->input->post('sEcho');       
         $result=$this->Cargo_model->DatatableCargoAll($cCargoNombre,$pagina_inicia,$total_paginas);
         $num_rows=$result["num_rows"];
         $aaData=array();
         foreach ($result["result_array"] as $row){
           array_push($aaData,
              array(
                  ($row['bCargoEstado']==1 ? '<a href="javascript:void(0)" name=linkEditar class="btn btn-default btn-rounded-20 btn-xs pull-center" title=Editar><i class="fa fa-pencil text-primary"></i></a>' :'&nbsp;'),
                  ($row['bCargoEstado']==1 ? '<a href=javascript:void(0) name=linkDesactivar class="btn btn-default btn-rounded-20 btn-xs pull-center" title=Desactivar><i class="fa fa-trash-o text-success"></i></a>' :'<a href=javascript:void(0) class="btn btn-default btn-rounded-20 btn-xs pull-center" name=linkActivar title=Activar><i class="fa fa-refresh text-success"></i></a>'),
                  $row['nCargoID'], 
                  $row['cCargoNombre'],                
                  $row['dUsuFechaRegister'],                
                  ($row['bCargoEstado']==1 ? '<span class="label bg-greensea">Activo</span>' :'<span class="label bg-lightred">Inactivo</span>'),               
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