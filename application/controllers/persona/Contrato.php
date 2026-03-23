<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Contrato extends CI_Controller { 
   function __construct(){
      parent::__construct();    
      if(!@$this->session->userdata('logged_user')->cUsuUsuario){          
           redirect ('login');    
      }    
      $this->load->model('persona/Cargo_model');
      $this->load->model('persona/Area_model');
      $this->load->model('persona/Natural_model');
      $this->load->model('persona/Contrato_model');
   } 
   function index(){   
        $this->load->view('plantilla/intranet/header');
        $this->load->view('plantilla/intranet/aside'); 
        $data['titulo'] =array('Recursos Humanos','Gestión Personal','Contrato');   
        $this->load->view('plantilla/intranet/section_start',$data); 
        $data['Cargo']=$this->Cargo_model->ListCargo();
        $data['Area']=$this->Area_model->ListArea();
        $data['Personal']=$this->Natural_model->ListNatural(13);
        $this->load->view('personal/contrato/contrato_index',$data);
        $this->load->view('plantilla/intranet/section_end'); 
        $this->load->view('msg_modal'); 
        $data['script'] =array('personal/jsManContrato.js');
        $this->load->view('plantilla/intranet/footer',$data);
    }
    function InsertUpdateContrato(){
      if($this->input->is_ajax_request()){
       date_default_timezone_set('America/Lima'); 
       $contrato['nPerContratoID']=$this->input->post('nPerContratoID'); 
       $contrato['nPersonaID']=$this->input->post('nPersonaID');
       $contrato['nAreaID']=$this->input->post('nAreaID');
       $contrato['nCargoID']=$this->input->post('nCargoID');
       $contrato['dPerConFecIngreso']=$this->input->post('dPerConFecIngreso');
       $contrato['dPerConFecTermino']=$this->input->post('dPerConFecTermino');
       $contrato['nPerConEstado']=$this->input->post('nPerConEstado');
       $contrato['dUsuFechaRegister']=date('Y-m-d H:i:s');
       $contrato['nUsuCodigoRegister']=@$this->session->userdata('logged_user')->nUsuCodigo;

       $mensaje=array('Title'=>'Asistente de operaciones de registro','Type'=>'Exito','Description'=>null);
       if($contrato['nPerContratoID']==0){
          $mensaje['Description']='El registro ha sido insertado satisfactoriamente';
         if($this->Contrato_model->InsertContrato($contrato)==0){
           $mensaje['Type']='Error';
           $mensaje['Description']='No se pudo realizar la operación';
          }  
        }
        else{
            $mensaje['Description']='El registro ha sido modificado satisfactoriamente';
         if($this->Contrato_model->UpdateContrato($contrato)==0){
           $mensaje['Type']='Error';
           $mensaje['Description']='No se pudo realizar la operación';
          } 
        }  
       echo json_encode($mensaje);   
      }
      else{
        $this->load->view('Error404');  
      }
    }
    function ChangeEstadoContrato(){
     if($this->input->is_ajax_request()){   
        date_default_timezone_set('America/Lima');           
        $rpta=trim($this->Contrato_model->ChangeEstadoContrato(array( 
              'nPerContratoID'=>$this->input->post('nPerContratoID'),
              'nPerConEstado'=>$this->input->post('nPerConEstado'),
              'dUsuFechaModify'=>date('Y-m-d H:i:s'),
              'nUsuCodigoModify'=>@$this->session->userdata('logged_user')->nUsuCodigo,
              'cPerConTipoTransaccion'=>$this->input->post('nPerConEstado')==1 ? 'ACTIVO':'DESACTIVO',
              'dPerConFecTermino'=>date('Y-m-d')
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
   function ObjectContratoByID(){
       if($this->input->is_ajax_request()){    
          echo json_encode(
            $this->Contrato_model->ObjectContratoByID($this->input->post('nPerContratoID'))
          );
       }
       else{
         $this->load->view('Error404');   
       }
   }
   function DatatableContratoAll(){
       if($this->input->is_ajax_request()){    
         $nPersonaID=$this->input->post('snPersonaID');
         $pagina_inicia=$this->input->post('iDisplayStart');
         $total_paginas=$this->input->post('iDisplayLength');
         $sEcho=$this->input->post('sEcho');       
         $result=$this->Contrato_model->DatatableContratoAll($nPersonaID,$pagina_inicia,$total_paginas);
         $num_rows=$result["num_rows"];
         $aaData=array();
         foreach ($result["result_array"] as $row){
           array_push($aaData,
              array(                 
                  $row['nPerContratoID'], 
                  $row['dPerConFecIngreso'],                
                  $row['dPerConFecTermino'],
                  $row['cAreaNombre'], 
                  $row['cCargoNombre'],                 
                  ($row['nPerConEstado']==1 ? '<span class="label bg-greensea">Activo</span>' :'<span class="label bg-lightred">Baja</span>'
                  ),
                  (($row['nPerContratoID']==$row['nPerContratoIDMax'] && $row['nPerConEstado']==1) ? '<a href="javascript:void(0)" name=linkEditar class="btn btn-default btn-rounded-20 btn-xs pull-center" title=Editar><i class="fa fa-pencil text-primary"></i></a>' :'&nbsp;'
                  ),
                  ($row['nPerContratoID']==$row['nPerContratoIDMax'] ? $row['nPerConEstado']==1 ? '<a href=javascript:void(0) name=linkDesactivar class="btn btn-default btn-rounded-20 btn-xs pull-center" title="Dar de baja"><i class="fa fa-trash-o text-success"></i></a>' :'<a href=javascript:void(0) class="btn btn-default btn-rounded-20 btn-xs pull-center" name=linkActivar title=Activar><i class="fa fa-refresh text-success"></i></a>':'&nbsp;'
                 )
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