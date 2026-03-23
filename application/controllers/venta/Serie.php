<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Serie extends CI_Controller{ 
  function __construct(){
    parent::__construct();
    if(!@$this->session->userdata('logged_user')->cUsuUsuario){          
           redirect ('login');      
    }        
    $this->load->model('venta/VenSerie_model');
    $this->load->model('seguridad/Constante_model');
  } 
  function Index(){   
      $data['TipoComprobante']=$this->Constante_model->ListConstante_By_nConCodigo(1043);
      $this->load->view('plantilla/intranet/header');
      $this->load->view('plantilla/intranet/aside'); 
      $data['titulo'] =array('Comercial y Ventas','Gestión Venta','Serie');   
      $this->load->view('plantilla/intranet/section_start',$data); 
      $this->load->view('venta/serie/FrmManSerie');
      $this->load->view('plantilla/intranet/section_end'); 
      $this->load->view('msg_modal'); 
      $data['script'] =array('venta/jsManSerie.js');
      $this->load->view('plantilla/intranet/footer',$data);
  }
  function InsUpdSerie(){
    if($this->input->is_ajax_request()){  
      $serie=array('nVenSerieID'=>$this->input->post('nVenSerieCodigo'),
       'nTipoEmisionID'=>$this->input->post('nVenSerieTipoEmision'),
       'nTipoComprobanteID'=>$this->input->post('nVenSerieTipoComprobante'),
       'cVenSerieNumero'=>$this->input->post('cVenSerieNumero'),
       'nVenSerieInicia'=>$this->input->post('nVenSerieInicia'),
       'nVenSerieCorrelativo'=>$this->input->post('nVenSerieCorrelativo'),
       'cVenSerieFormatoCorrelativo'=>$this->input->post('cVenSerieFormatoCorrelativo'),
       'nVenSerieTermina'=>$this->input->post('nVenSerieTermina'),
       'bVenSerieEstado'=>$this->input->post('bVenSerieEstado')==1 ? true :false
      );       
      date_default_timezone_set('America/Lima');
      $dUsuFechaRegister=date('Y-m-d H:i:s'); 
      $nUsuCodigoRegister=@$this->session->userdata('logged_user')->nUsuCodigo;   
      $mensaje=array('Title'=>'Asistente de operaciones de registro','Type'=>'Exito','Description'=>null);
        $rpta;
        if($serie['nVenSerieID']==0){
          $serie['dUsuFechaRegister']=$dUsuFechaRegister;
          $serie['nUsuCodigoRegister']=$nUsuCodigoRegister;

          $rpta=trim($this->VenSerie_model->InsertSerie($serie));
           $mensaje['Description']='El registro ha sido insertado satisfactoriamente';
        }
        else{
          $serie['dUsuFechaModify']=$dUsuFechaRegister;
          $serie['nUsuCodigoModify']=$nUsuCodigoRegister;
          $serie['cVenSerieTipoTransaccion']='MODIFICO';
          $rpta=trim($this->VenSerie_model->UpdateSerie($serie)); 
          $mensaje['Description']='El registro ha sido modificado satisfactoriamente';
        } 
        if($rpta==='existe'){
           $mensaje['Type']='Aviso';
           $mensaje['Description']='El numero de serie y tipo de comprobante ya existe';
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
  function ChangeStateSerie(){
   if($this->input->is_ajax_request()){ 
      date_default_timezone_set('America/Lima');       
      $rpta=trim($this->VenSerie_model->ChangeStateSerie(array( 
              'nVenSerieID'=>$this->input->post('nVenSerieCodigo'),          
              'nVenSerieEstado'=>$this->input->post('bVenSerieEstado')==1 ? true:false,
              'dUsuFechaModify'=>date('Y-m-d H:i:s'),
              'nUsuCodigoModify'=>@$this->session->userdata('logged_user')->nUsuCodigo,
              'cVenSerieTipoTransaccion'=>$this->input->post('bVenSerieEstado')==1 ? 'ACTIVO':'DESACTIVO'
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
 function DatatableSerieAll(){
     if($this->input->is_ajax_request()){
       $nVenSerieTipoComprobante=$this->input->post('snCampo');       
       $cVenSerieNumero=mb_strtoupper($this->input->post('scCampo'),'utf-8');
       $pagina_inicia=$this->input->post('iDisplayStart');
       $total_paginas=$this->input->post('iDisplayLength');
       $sEcho=$this->input->post('sEcho');       
       $result=$this->VenSerie_model->DatatableSerieAll($nVenSerieTipoComprobante,$cVenSerieNumero,$pagina_inicia,$total_paginas);
       $num_rows=$result['num_rows'];
       $aaData=array();
       foreach ($result['result_array'] as $row){
         array_push($aaData,
            array(
                ($row['bVenSerieEstado']==1 ? '<a href="javascript:void(0)" name=linkEditar title=Editar nVenSerieCodigo='.$row['nVenSerieID'].' nVenSerieTipoEmision='.$row['nTipoEmisionID'].' nVenSerieTipoComprobante='.$row['nTipoComprobanteID'].' cVenSerieFormatoCorrelativo='.$row['cVenSerieFormatoCorrelativo'].'><i class="fa fa-pencil text-primary"></i></a>' :'&nbsp;'),
                ($row['bVenSerieEstado']==1 ? '<a href=javascript:void(0) name=linkDesactivar title=Desactivar tabindex='.$row['nVenSerieID'].'><i class="fa fa-trash-o text-success"></i></a>' :'<a href=javascript:void(0) name=linkActivar title=Activar tabindex='.$row['nVenSerieID'].'><i class="fa fa-refresh text-success"></i></a>'),
                ($row['nTipoEmisionID']==1 ? 'Electrónica':($row['nTipoEmisionID'] == 2 ? 'Física' : 'Manual')), 
                $row['cVenSerieTipoComproante'], 
                $row['cVenSerieNumero'],                
                $row['nVenSerieCorrelativo'],               
                $row['nVenSerieInicia'],
                $row['nVenSerieTermina'],
                ($row['bVenSerieEstado']==1 ? '<span class="label bg-greensea">Activo</span>' :'<span class="label bg-lightred">Inactivo</span>')                            
              )
         );                         
       };
       $arreglo =array('sEcho'=>$sEcho,'iTotalRecords'=>$num_rows,'iTotalDisplayRecords'=>$num_rows,'aaData'=>$aaData); 
        echo json_encode($arreglo);
    }
    else{
        $this->load->view('Error404');  
    }
  }
}?>