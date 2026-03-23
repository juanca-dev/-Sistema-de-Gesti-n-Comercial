<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Area extends CI_Controller{ 
  function __construct(){
    parent::__construct();
    if(!@$this->session->userdata('logged_user')->cUsuUsuario){          
            redirect ('login');     
    }        
    $this->load->model('persona/Area_model');
 } 
 function index(){   
        $this->load->view('plantilla/intranet/header');
        $this->load->view('plantilla/intranet/aside'); 
        $data['titulo'] =array('Recursos Humanos','Gestión personal','Area');   
        $this->load->view('plantilla/intranet/section_start',$data); 
        $this->load->view('personal/area/area_index');
        $this->load->view('plantilla/intranet/section_end'); 
        $this->load->view('msg_modal'); 
        $data['script'] =array('personal/jsManArea.js');
        $this->load->view('plantilla/intranet/footer',$data);
 }
 function InsUpdArea(){
   if($this->input->is_ajax_request()){  
      $nAreaCodigo=$this->input->post('nAreaCodigo');
      $cAreaNombre=mb_strtoupper($this->input->post('cAreaNombre'),'utf-8');
      $cAreaAbreviacion=mb_strtoupper($this->input->post('cAreaAbreviacion'),'utf-8');
      $bAreaEstado=$this->input->post('bAreaEstado')==1 ? true:false;
      date_default_timezone_set('America/Lima');
      $dUsuFechaRegister=date('Y-m-d H:i:s'); 
      $nUsuCodigoRegister=@$this->session->userdata('logged_user')->nUsuCodigo;   
      $mensaje=array('Title'=>'Asistente de operaciones de registro','Type'=>'Exito','Description'=>null);
      $rpta;
      if($nAreaCodigo==0){
         $rpta=trim($this->Area_model->InsertArea(array(
              'cAreaNombre'=>$cAreaNombre,
              'cAreaAbreviacion'=>$cAreaAbreviacion,
              'bAreaEstado'=>$bAreaEstado,
              'dUsuFechaRegister'=>$dUsuFechaRegister,
              'nUsuCodigoRegister'=>$nUsuCodigoRegister,
              'cAreaTipoTransaccion'=>'INSERTO'
            )));
         $mensaje['Description']='El registro ha sido insertado satisfactoriamente';
      }
      else{
         $rpta=trim($this->Area_model->UpdateArea(array(          
            'cAreaNombre'=>$cAreaNombre,
            'cAreaAbreviacion'=>$cAreaAbreviacion,
            'bAreaEstado'=>$bAreaEstado,
            'dUsuFechaModify'=>$dUsuFechaRegister,
            'nUsuCodigoModify'=>$nUsuCodigoRegister,
            'cAreaTipoTransaccion'=>'MODIFICO'
           ),$nAreaCodigo)); 
         $mensaje['Description']='El registro ha sido modificado satisfactoriamente';
      } 
      if($rpta==='ExistcAreaNombre'){
         $mensaje['Type']='Aviso';
         $mensaje['Description']='El nombre del area ya existe';
      }
      else if($rpta==='ExistcAreaAbreviacion'){
         $mensaje['Type']='Aviso';
         $mensaje['Description']='La abreviación pertenece a otra area';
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
 function ChangeEstadoArea(){
   if($this->input->is_ajax_request()){  
      $nAreaCodigo=$this->input->post('nAreaCodigo');     
      $bAreaEstado=$this->input->post('bAreaEstado')==1 ? true:false;
      date_default_timezone_set('America/Lima');
      $dUsuFechaRegister=date('Y-m-d H:i:s');    
      $rpta=trim($this->Area_model->ChangeEstadoArea(array(             
              'bAreaEstado'=>$bAreaEstado,
              'dUsuFechaModify'=>$dUsuFechaRegister,
              'nUsuCodigoModify'=>@$this->session->userdata('logged_user')->nUsuCodigo,
              'cAreaTipoTransaccion'=>$bAreaEstado ? 'ACTIVO':'DESACTIVO'
            ),$nAreaCodigo));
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
 function ListArea(){
   if($this->input->is_ajax_request()){  
   echo json_encode($this->Area_model->ListArea());
   }
   else{
       $this->load->view('Error404');       
   }
 }
 function DatatableAreaAll(){
     if($this->input->is_ajax_request()){    
       $cAreaNombre=mb_strtoupper($this->input->post('scCampo'),'utf-8');
       $pagina_inicia=$this->input->post('iDisplayStart');
       $total_paginas=$this->input->post('iDisplayLength');
       $sEcho=$this->input->post('sEcho');       
       $result=$this->Area_model->DatatableAreaAll($cAreaNombre,$pagina_inicia,$total_paginas);
       $num_rows=$result["num_rows"];
       $aaData=array();
       foreach ($result["result_array"] as $row){
         array_push($aaData,
            array(
                ($row['bAreaEstado']==1 ? '<a href="javascript:void(0)" name=linkEditar class="btn btn-default btn-rounded-20 btn-xs pull-center" title=Editar><i class="fa fa-pencil text-primary"></i></a>' :'&nbsp;'),
                ($row['bAreaEstado']==1 ? '<a href=javascript:void(0) name=linkDesactivar class="btn btn-default btn-rounded-20 btn-xs pull-center" title=Desactivar><i class="fa fa-trash-o text-success"></i></a>' :'<a href=javascript:void(0) class="btn btn-default btn-rounded-20 btn-xs pull-center" name=linkActivar title=Activar><i class="fa fa-refresh text-success"></i></a>'),
                $row['nAreaID'], 
                $row['cAreaNombre'],                
                $row['cAreaAbreviacion'],                
                ($row['bAreaEstado']==1 ? '<span class="label bg-greensea">Activo</span>' :'<span class="label bg-lightred">Inactivo</span>'),               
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