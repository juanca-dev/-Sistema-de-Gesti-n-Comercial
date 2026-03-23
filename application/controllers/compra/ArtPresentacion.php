<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class ArtPresentacion extends CI_Controller{ 
  function __construct(){
    parent::__construct();
    if(!@$this->session->userdata('logged_user')->cUsuUsuario){          
            redirect ('login');     
    }
    $this->load->model('compra/ArtPresentacion_model');
  }

  function InsUpdArtPresentacion(){
      if($this->input->is_ajax_request()){  
        $nMasPresentacionID=$this->input->post('nMasPresentacionID');
        $nMasterID=$this->input->post('nMasterID');             
        $nUnidadMedidaID=$this->input->post('nUnidadMedidaID');
        $cMasPresAbreviacion=mb_strtoupper($this->input->post('cMasPresAbreviacion'),'utf-8');
        $nMasPresEquivalencia=$this->input->post('nMasPresEquivalencia');
        $nMasPresEstado=1;
        $cMasPresCodigoBarra=$this->input->post('cMasPresCodigoBarra');
        $bMasPresDefecto=0;
        $nArtMasPrecioID=$this->input->post('nArtMasPrecioID');
        $nArtMasPreVenta=$this->input->post('nArtMasPreVenta');
        $nEstablecimientoID=$this->input->post('nEstablecimientoID');
        date_default_timezone_set('America/Lima');
        $dUsuFechaRegister=date('Y-m-d H:i:s'); 
        $nUsuCodigoRegister=@$this->session->userdata('logged_user')->nUsuCodigo;   
        $mensaje=array('Title'=>'Asistente de operaciones de registro','Type'=>'Exito','Description'=>null);
        $rpta;
        if($nMasPresentacionID==0){
           $rpta=trim($this->ArtPresentacion_model->InsterArtPresentacion(array(
                'nMasterID'=>$nMasterID,
                'nUnidadMedidaID'=>$nUnidadMedidaID,
                'cMasPresAbreviacion'=>$cMasPresAbreviacion,
                'nMasPresEquivalencia'=>$nMasPresEquivalencia,
                'cMasPresCodigoBarra'=>$cMasPresCodigoBarra,
                'bMasPresDefecto'=>$bMasPresDefecto,   
                'nMasPresEstado'=>$nMasPresEstado,           
                'dUsuFechaRegister'=>$dUsuFechaRegister,
                'nUsuCodigoRegister'=>$nUsuCodigoRegister,
                'cMasPresTransaccion'=>'INSERTO',
                'nArtMasPreVenta'=>$nArtMasPreVenta,
                'nEstablecimientoID'=>$nEstablecimientoID
              )));
           $mensaje['Description']='El registro ha sido insertado satisfactoriamente';
        }
        else{
           $rpta=trim($this->ArtPresentacion_model->UpdateArtPresentacion(array(
                'nMasPresentacionID'=>$nMasPresentacionID,
                'nMasterID'=>$nMasterID,
                'nUnidadMedidaID'=>$nUnidadMedidaID,
                'cMasPresAbreviacion'=>$cMasPresAbreviacion,
                'nMasPresEquivalencia'=>$nMasPresEquivalencia, 
                'cMasPresCodigoBarra'=>$cMasPresCodigoBarra,                
                'dUsuFechaModify'=>$dUsuFechaRegister,
                'nUsuCodigoModify'=>$nUsuCodigoRegister,
                'cMasPresTransaccion'=>'MODIFICO',
                'nArtMasPrecioID'=>$nArtMasPrecioID,
                'nArtMasPreVenta'=>$nArtMasPreVenta,
                'nEstablecimientoID'=>$nEstablecimientoID
             ))); 
           $mensaje['Description']='El registro ha sido modificado satisfactoriamente';
        } 
        if($rpta==='ExistcMasPresAbreviacion'){
           $mensaje['Type']='Aviso';
           $mensaje['Description']='La unidad medida y abreviación ya existe';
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
  function ChangeEstadoArtPresentacion(){
     if($this->input->is_ajax_request()){  
        $nMasPresentacionID=$this->input->post('nMasPresentacionID');     
        $nMasPresEstado=$this->input->post('nMasPresEstado');
        date_default_timezone_set('America/Lima');
        $dUsuFechaRegister=date('Y-m-d H:i:s');    
        $rpta=trim($this->ArtPresentacion_model->ChangeEstadoArtPresentacion(array(             
                'nMasPresEstado'=>$nMasPresEstado,
                'dUsuFechaModify'=>$dUsuFechaRegister,
                'nUsuCodigoModify'=>@$this->session->userdata('logged_user')->nUsuCodigo,
                'cMasPresTransaccion'=>$nMasPresEstado==1 ? 'ACTIVO':'DESACTIVO'
              ),$nMasPresentacionID));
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
    function ChangeDefaultArtPresentacion(){
     if($this->input->is_ajax_request()){  
        $nMasPresentacionID=$this->input->post('nMasPresentacionID');     
        $nMasterID=$this->input->post('nMasterID');
        date_default_timezone_set('America/Lima');
        $dUsuFechaRegister=date('Y-m-d H:i:s');    
        $rpta=trim($this->ArtPresentacion_model->ChangeDefectoArtPresentacion(array(            
                'nMasterID'=>$nMasterID,
                'dUsuFechaModify'=>$dUsuFechaRegister,
                'nUsuCodigoModify'=>@$this->session->userdata('logged_user')->nUsuCodigo,
                'bMasPresDefecto'=>1
              ),$nMasPresentacionID));
        $mensaje=array('Title'=>'Asistente de operaciones de registro','Type'=>'Exito','Description'=>'Se cambio la unidad base por defecto');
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
  function ListArtPresentacionByID(){
       if($this->input->is_ajax_request()){    
          echo json_encode(
            $this->ArtPresentacion_model->ListArtPresentacionByID($this->input->post('nMasterID'))
          );
       }
       else{
         $this->load->view('Error404');   
       }
  }
  function ObjectArtPresentacionByID(){
       if($this->input->is_ajax_request()){    
          echo json_encode(
            $this->ArtPresentacion_model->ObjectArtPresentacionByID($this->input->post('nMasPresentacionID'))
          );
       }
       else{
         $this->load->view('Error404');   
       }
  }
 }
 ?>