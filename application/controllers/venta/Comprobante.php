<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Comprobante extends CI_Controller{ 
  function __construct(){
    parent::__construct();
    if(!@$this->session->userdata('logged_user')->cUsuUsuario){          
           redirect ('login');      
    }
    $this->load->model('venta/VenComprobante_model');
    $this->load->model('Seguridad/Constante_model');
  }
  function index(){  
      $this->load->view('plantilla/intranet/header');
      $this->load->view('plantilla/intranet/aside'); 
      $data['titulo'] =array('Comercial y Ventas','Gestión Venta','Comprobante');   
      $this->load->view('plantilla/Intranet/section_start',$data); 
      $data['TipoMoneda']=$this->Constante_model->ListConstante_By_nConCodigo(1040); 
      $data['CondicionPago']=$this->Constante_model->ListConstante_By_nConCodigo(1041);
      $data['TipoDocumento']=$this->VenComprobante_model->ListConstanteTipoDocumento();
      $data['TipoOperacion']=$this->Constante_model->ListConstante_By_nConCodigo(1059);
      $this->load->view('venta/comprobante/comprobante_index',$data);
      $this->load->view('plantilla/intranet/section_end'); 
      $this->load->view('msg_modal'); 
      $data['EstadoCivil']=$this->Constante_model->ListConstante_By_nConCodigo(1002);
      $data['Sexo']=$this->Constante_model->ListConstante_By_nConCodigo(1001);
      $data['TipoContribuyente']=$this->Constante_model->ListConstante_By_nConCodigo(1030);
      $data['EstadoContribuyente']=$this->Constante_model->ListConstante_By_nConCodigo(1031);
      $this->load->view('venta/comprobante/cliente_register',$data); 
      $data['script'] =array('venta/jsManComprobante.js');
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
        if($comprobante['nVenComprobanteID']==0){
           $comprobante['cVenComTransaccion']='INSERTO';
           $rpta=trim($this->VenComprobante_model->InsertTransComprobante($comprobante));
           $mensaje['Description']='El registro ha sido insertado satisfactoriamente';
        }
        else{ 
           $comprobante['cVenComTransaccion']='MODIFICO';
           $rpta=trim($this->VenComprobante_model->UpdateTransComprobante($comprobante)); 
           $mensaje['Description']='El registro ha sido modificado satisfactoriamente';
        } 
        if($rpta==='AGOTADA_SERIE_NUMERO'){
            $mensaje['Type']='Aviso';
            $mensaje['Description']='El número correlativo de la serie asignado ha excedido';
        }
        else if($rpta==='EXISTE_SERIE_NUMERO'){
           $mensaje['Type']='Aviso';
           $mensaje['Description']='El número y la serie del documento que desea registrar o modificar ya existe';
        }
        else if($rpta==='OK'){        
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
  function ObjectComprobanteByID(){
    if($this->input->is_ajax_request()){    
       echo json_encode($this->VenComprobante_model->ObjectComprobanteByID($this->input->post('nVenComprobanteID'))
         );
    }
    else{
      $this->load->view('Error404');   
    }
   }
  function DatatableAll(){
     if($this->input->is_ajax_request()){
       $scVenComSerie=$this->input->post('scVenComSerie');
       $scVenComCorrelativo=$this->input->post('scVenComCorrelativo');
       $scVenComCliente=mb_strtoupper($this->input->post('scVenComCliente'),'utf-8');
       $pagina_inicia=$this->input->post('iDisplayStart');
       $total_paginas=$this->input->post('iDisplayLength');
       $sEcho=$this->input->post('sEcho');       
       $result=$this->VenComprobante_model->DatatableAll($scVenComSerie,$scVenComCorrelativo,$scVenComCliente,$pagina_inicia,$total_paginas);
       $num_rows=$result['num_rows'];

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
       foreach ($result['result_array'] as $row){
         array_push($aaData,
            array(                
                $row['cVenComNroSerie'].' - '.$row['cVenComNroCorrelativo'], 
                $row['cTipoDocumento'], 
                $row['dVenComFecEmision'],                
                $row['cPerDocNro']."-".$row['cPerFullName'], 
                $row['cTipoMoneda'],
                number_format($row['nVenComImporte'],2),
                ($row['nVenComEstado']==1 ? '<span class="label bg-greensea">Activo</span>' :'<span class="label bg-lightred">Inactivo</span>'),               
                ($row['nVenComEstado']==1 ? '<a href="javascript:void(0)" name=linkEditar title=Editar tabindex='.$row['nVenComprobanteID'].'><i class="fa fa-pencil text-primary"></i></a>' :'&nbsp;'),
                ($row['nVenComEstado']==1 ? '<a href=javascript:void(0) name=linkDesactivar title=Desactivar tabindex='.$row['nVenComprobanteID'].'><i class="fa fa-trash-o text-success"></i></a>' :'<a href=javascript:void(0) name=linkActivar title=Activar tabindex='.$row['nVenComprobanteID'].'><i class="fa fa-refresh text-success"></i></a>')                             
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
}
?>