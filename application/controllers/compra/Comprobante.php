<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Comprobante extends CI_Controller{ 
  function __construct(){
    parent::__construct();
    if(!@$this->session->userdata('logged_user')->cUsuUsuario){          
            redirect ('login');     
    }
   $this->load->model('seguridad/Constante_model');
   $this->load->model('compra/ComComprobante_model');
  }
  function index(){     
     $this->load->view('plantilla/intranet/header');
     $this->load->view('plantilla/intranet/aside'); 
     $data['titulo'] =array('Comercial y Ventas','Gestión de Compras','Comprobante'); 
     $this->load->view('plantilla/intranet/section_start',$data);      
     $data['TipoMoneda']=$this->Constante_model->ListConstante_By_nConCodigo(1040); 
     $data['CondicionPago']=$this->Constante_model->ListConstante_By_nConCodigo(1041);
     $data['Finalidad']=$this->Constante_model->ListConstante_By_nConCodigo(1042); 
     $this->load->view('compra/comprobante/comprobante_index',$data);
     $this->load->view('plantilla/intranet/section_end'); 
     $this->load->view('msg_modal'); 
     $data['TipoContribuyente']=$this->Constante_model->ListConstante_By_nConCodigo(1030);
     $data['EstadoContribuyente']=$this->Constante_model->ListConstante_By_nConCodigo(1031);
     $this->load->view('compra/comprobante/proveedor_register',$data); 
     $data['script'] =array('compra/jsManComprobante.js');
     $this->load->view('plantilla/intranet/footer',$data);
  }

  function InsUpdComprobante(){
     if($this->input->is_ajax_request()){  
        $comprobante=$this->input->post('comprobante');        
        date_default_timezone_set('America/Lima');
        $dUsuFechaRegister=date('Y-m-d H:i:s');          
        $comprobante['dUsuFechaRegister']=$dUsuFechaRegister;
        $comprobante['nUsuCodigoRegister']=@$this->session->userdata('logged_user')->nUsuCodigo; 
        $mensaje=array('Title'=>'Asistente de operaciones de registro','Type'=>'Exito','Description'=>null);
        $rpta=NULL; 
        if($comprobante['nComComprobanteID']==0){
           $comprobante['cComComTransaccion']='INSERTO';
           $rpta=trim($this->ComComprobante_model->InsertTransComprobante($comprobante));
           $mensaje['Description']='El registro ha sido insertado satisfactoriamente';
        }
        else{ 
           $comprobante['cComComTransaccion']='MODIFICO';
           $rpta=trim($this->ComComprobante_model->UpdateTransComprobante($comprobante)); 
           $mensaje['Description']='El registro ha sido modificado satisfactoriamente';
        } 
        if($rpta==='OK'){        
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
  function ChangeEstadoComprobante(){
     if($this->input->is_ajax_request()){  
        $nComComprobanteID=$this->input->post('nComComprobanteID');     
        $nComComEstado=$this->input->post('nComComEstado');
        date_default_timezone_set('America/Lima');
        $dUsuFechaRegister=date('Y-m-d H:i:s');    
        $rpta=trim($this->ComComprobante_model->ChangeEstadoComprobante(array(             
                'nComComEstado'=>$nComComEstado,
                'dUsuFechaModify'=>$dUsuFechaRegister,
                'nUsuCodigoModify'=>@$this->session->userdata('logged_user')->nUsuCodigo,
                'cComComTransaccion'=>$nComComEstado==1 ? 'ACTIVO':'DESACTIVO'
              ),$nComComprobanteID));
        $mensaje=array('Title'=>'Asistente de operaciones de registro','Type'=>'Exito','Description'=>'El registro seleccionado ha sido anulado');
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
  function ObjectComprobanteByID(){
    if($this->input->is_ajax_request()){    
       echo json_encode($this->ComComprobante_model->ObjectComprobanteByID($this->input->post('nComComprobanteID'))
         );
    }
    else{
      $this->load->view('Error404');   
    }
   }

  function DatatableAll(){
      if($this->input->is_ajax_request()){    
         $scComComNroSerie=$this->input->post('scComComNroSerie');
         $scComComNroCorrelativo=$this->input->post('scComComNroCorrelativo');
         $scComComProveedor=mb_strtoupper($this->input->post('scComComProveedor'),'utf-8');
         $pagina_inicia=$this->input->post('iDisplayStart');
         $total_paginas=$this->input->post('iDisplayLength');
         $sEcho=$this->input->post('sEcho');       
         $result=$this->ComComprobante_model->DatatableAll($scComComNroSerie,$scComComNroCorrelativo,$scComComProveedor,$pagina_inicia,$total_paginas);
         $num_rows=$result["num_rows"];

        $myBotons = "<div class='btn-group'>";
             $myBotons .="<div class='input-group-prepend'>";
                $myBotons .= "<a name=linkOpciones title=Opciones class  style='cursor:pointer' data-toggle='dropdown'>";
                $myBotons .= "<i class='fa fa-ellipsis-v'></i>";
                $myBotons .= "</a>";
                $myBotons .= "<ul class='dropdown-menu'>";
                $myBotons .= "<li><a href=javascript:void(0) name=linkEditar><i class='fa fa-pencil text-primary'></i>Editar</a></li>";
                $myBotons .= "<li><a href=javascript:void(0) name=linkDesactivar><i class='fa fa-trash-o text-success'></i>Desactivar</a></li>"; 
                $myBotons .= "<li><a href=javascript:void(0) name=linkActivar><i class='fa fa-refresh text-success'></i>Activar</a></li>";
                $myBotons .= "<li><a href=javascript:void(0) name=linkEliminar><i class='fa fa-times text-lightred'></i>Eliminar</a></li>";
                $myBotons .= "<li class='divider'></li>";
                $myBotons .= "<li><a href=javascript:void(0) name=linkDescargar><i class='fa fa-file-pdf-o text-primary'></i>Descargar</a></li>";
                $myBotons .= "<li><a href=javascript:void(0) name=linkImprimir><i class='fa fa-print text-primary'></i>Imprimir</a></li>";
                $myBotons .= "</ul>";
            $myBotons .= "</div>";
        $myBotons .= "</div>";

         $aaData=array();
         foreach ($result["result_array"] as $row){
           array_push($aaData,
              array(
                  $row['dComComFecEmision'], 
                  $row['cTipoDocumento'], 
                  $row['cComComNroSerie']."-".$row['cComComNroCorrelativo'],
                  $row['cPerDocNro']."-".$row['cPerFullName'],
                  $row['cTipoMoneda'], 
                  number_format($row['nComComImporte'],2), 
                  ($row['nComComEstado']==1 ? '<span class="label bg-greensea">Activo</span>' :'<span class="label bg-lightred">Anulado</span>'),  
                  ($row['nComComEstado']==1 ? '<a href="javascript:void(0)" name=linkEditar class="btn btn-default btn-rounded-20 btn-xs pull-center" title=Editar  tabindex='.$row['nComComprobanteID'].'><i class="fa fa-pencil text-primary"></i></a>' :'&nbsp;'),                  
                  ($row['nComComEstado']==1 ? '<a href=javascript:void(0) name=linkDesactivar class="btn btn-default btn-rounded-20 btn-xs pull-center" title=Desactivar  tabindex='.$row['nComComprobanteID'].'><i class="fa fa-trash-o text-success"></i></a>' :'&nbsp;')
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