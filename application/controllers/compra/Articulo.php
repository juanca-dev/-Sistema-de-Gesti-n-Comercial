<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Articulo extends CI_Controller{ 
  function __construct(){
    parent::__construct();
    if(!@$this->session->userdata('logged_user')->cUsuUsuario){          
            redirect ('login');     
    }
    $this->load->model('compra/UnidadMedida_model');
    $this->load->model('compra/Categoria_model');
    $this->load->model('compra/ArtTipo_model');
    $this->load->model('seguridad/Constante_model'); 
    $this->load->model('compra/Articulo_model');
  }
  function index(){     
     $this->load->view('plantilla/intranet/header');
     $this->load->view('plantilla/intranet/aside'); 
     $data['titulo'] =array('Comercial y Ventas','Gestión de Compras','Artículo'); 
     $this->load->view('plantilla/intranet/section_start',$data); 
     $data['UnidadMedida']=$this->UnidadMedida_model->ListUnidadMedida(); 
     $data['Categoria']=$this->Categoria_model->ListCategoria(); 
     $data['Tipo']=$this->ArtTipo_model->ListTipo();    
     $data['TipoMoneda']=$this->Constante_model->ListConstante_By_nConCodigo(1040);     
     $this->load->view('compra/articulo/articulo_index',$data);
     $this->load->view('plantilla/intranet/section_end'); 
     $this->load->view('msg_modal'); 
     $data['script'] =array('compra/jsManArticulo.js');
     $this->load->view('plantilla/intranet/footer',$data);
   } 
  function InsUpdArticulo(){
      if($this->input->is_ajax_request()){  
        //artmaster
        $nMasterID=$this->input->post('nMasterID');
        $nTipoID=$this->input->post('nTipoID');
        $cArtUNSPSCCodigo=$this->input->post('cArtUNSPSCCodigo');
        $cMasNombre=mb_strtoupper($this->input->post('cMasNombre'),'utf-8');
        $nCategoriaID=$this->input->post('nCategoriaID');
        $nMasEstado=$this->input->post('nMasEstado');
        //artmaspresentacion
        $nMasPresentacionID=$this->input->post('nMasPresentacionID');
        $nUnidadMedidaID=$this->input->post('nUnidadMedidaID');
        $cMasPresAbreviacion=mb_strtoupper($this->input->post('cMasPresAbreviacion'),'utf-8');
        $nMasPresEquivalencia=$this->input->post('nMasPresEquivalencia');
        $cMasPresCodigoBarra=$this->input->post('cMasPresCodigoBarra');
        //artmasprecio
        $nArtMasPrecioID=$this->input->post('nArtMasPrecioID');
        $nEstablecimientoID=$this->input->post('nEstablecimientoID');
        $nTipoMonedaID=$this->input->post('nTipoMonedaID');
        $nArtMasPreVenta=$this->input->post('nArtMasPreVenta');
        //artmasstock
        $nArtMasStockID=$this->input->post('nArtMasStockID');
        $bArtMasStockIgv=$this->input->post('bArtMasStockIgv');
        $bArtMasStockIsc=$this->input->post('bArtMasStockIsc');
        $bArtMasStockAfecto=$this->input->post('bArtMasStockAfecto');
        $nArtMasStockIni=$this->input->post('nArtMasStockIni');
        $nArtMasStockMin=$this->input->post('nArtMasStockMin');
        $nArtMasStockMax=$this->input->post('nArtMasStockMax');

        date_default_timezone_set('America/Lima');
        $dUsuFechaRegister=date('Y-m-d H:i:s'); 
        $nUsuCodigoRegister=@$this->session->userdata('logged_user')->nUsuCodigo;   
        $mensaje=array('Title'=>'Asistente de operaciones de registro','Type'=>'Exito','Description'=>null);
        $rpta;
        if($nMasterID==0){
           $rpta=trim($this->Articulo_model->InsertTransArticulo(array(
                'nTipoID'=>$nTipoID,
                'cMasNombre'=>$cMasNombre,
                'cArtUNSPSCCodigo'=>$cArtUNSPSCCodigo,
                'nCategoriaID'=>$nCategoriaID,
                'nMasEstado'=>$nMasEstado,
                'nUnidadMedidaID'=>$nUnidadMedidaID,
                'cMasPresAbreviacion'=>$cMasPresAbreviacion,
                'nMasPresEquivalencia'=>$nMasPresEquivalencia,
                'cMasPresCodigoBarra'=>$cMasPresCodigoBarra,
                'nEstablecimientoID'=>$nEstablecimientoID,
                'nTipoMonedaID'=>$nTipoMonedaID,
                'nArtMasPreVenta'=>$nArtMasPreVenta,
                'bArtMasStockIgv'=>$bArtMasStockIgv,
                'bArtMasStockIsc'=>$bArtMasStockIsc,
                'bArtMasStockAfecto'=>$bArtMasStockAfecto,
                'nArtMasStockIni'=>$nArtMasStockIni,
                'nArtMasStockMin'=>$nArtMasStockMin,
                'nArtMasStockMax'=>$nArtMasStockMax,
                'dUsuFechaRegister'=>$dUsuFechaRegister,
                'nUsuCodigoRegister'=>$nUsuCodigoRegister,
                'cMasTipoTransaccion'=>'INSERTO'
              )));
           $mensaje['Description']='El registro ha sido insertado satisfactoriamente';
        }
        else{
           $rpta=trim($this->Articulo_model->UpdateTransArticulo(array(  
                'nMasterID'=>$nMasterID, 
                 'nTipoID'=>$nTipoID,
                'cMasNombre'=>$cMasNombre,
                'cArtUNSPSCCodigo'=>$cArtUNSPSCCodigo,               
                'nCategoriaID'=>$nCategoriaID,
                'nMasEstado'=>$nMasEstado,
                'nMasPresentacionID'=>$nMasPresentacionID,
                'nUnidadMedidaID'=>$nUnidadMedidaID,
                'cMasPresAbreviacion'=>$cMasPresAbreviacion,
                'nMasPresEquivalencia'=>$nMasPresEquivalencia,
                'cMasPresCodigoBarra'=>$cMasPresCodigoBarra,
                'nArtMasPrecioID'=>$nArtMasPrecioID,
                'nEstablecimientoID'=>$nEstablecimientoID,
                'nTipoMonedaID'=>$nTipoMonedaID,
                'nArtMasPreVenta'=>$nArtMasPreVenta,
                'nArtMasStockID'=>$nArtMasStockID,
                'bArtMasStockIgv'=>$bArtMasStockIgv,
                'bArtMasStockIsc'=>$bArtMasStockIsc,
                'bArtMasStockAfecto'=>$bArtMasStockAfecto,
                'nArtMasStockIni'=>$nArtMasStockIni,
                'nArtMasStockMin'=>$nArtMasStockMin,
                'nArtMasStockMax'=>$nArtMasStockMax,
                'dUsuFechaRegister'=>$dUsuFechaRegister,
                'nUsuCodigoRegister'=>$nUsuCodigoRegister,
                'cMasTipoTransaccion'=>'MODIFICO'
             ))); 
           $mensaje['Description']='El registro ha sido modificado satisfactoriamente';
        } 
        if($rpta==='ExistcMasNombre'){
           $mensaje['Type']='Aviso';
           $mensaje['Description']='El nombre del articulo ya existe';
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
   function ChangeEstadoArticulo(){
     if($this->input->is_ajax_request()){  
        $nMasterID=$this->input->post('nMasterID');     
        $nMasEstado=$this->input->post('nMasEstado');
        date_default_timezone_set('America/Lima');
        $dUsuFechaRegister=date('Y-m-d H:i:s');    
        $rpta=trim($this->Articulo_model->ChangeEstadoArticulo(array(             
                'nMasEstado'=>$nMasEstado,
                'dUsuFechaModify'=>$dUsuFechaRegister,
                'nUsuCodigoModify'=>@$this->session->userdata('logged_user')->nUsuCodigo,
                'cMasTipoTransaccion'=>$nMasEstado==1 ? 'ACTIVO':'DESACTIVO'
              ),$nMasterID));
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
   function ObjectArticuloByID(){
       if($this->input->is_ajax_request()){    
          echo json_encode(
            $this->Articulo_model->ObjectArticuloByID($this->input->post('nMasterID'))
          );
       }
       else{
         $this->load->view('Error404');   
       }
   }
   function DatatableAll(){
      if($this->input->is_ajax_request()){    
         $scMasNombre=mb_strtoupper($this->input->post('scMasNombre'),'utf-8');
         $snCategoriaID=$this->input->post('snCategoriaID');
         $pagina_inicia=$this->input->post('iDisplayStart');
         $total_paginas=$this->input->post('iDisplayLength');
         $sEcho=$this->input->post('sEcho');       
         $result=$this->Articulo_model->DatatableAll($scMasNombre,$snCategoriaID,$pagina_inicia,$total_paginas);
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
                  $row['nMasterID'], 
                  $row['cMasNombre'], 
                  $row['cCatNombre'],
                  $row['cUnidMedNombre'],
                  $row['cTipoMonedaNombre'],
                  number_format($row['nArtMasPreVenta'],2),
                  ($row['nMasEstado']==1 ? '<span class="label bg-greensea">Activo</span>' :'<span class="label bg-lightred">Inactivo</span>'),  
                  ($row['nMasEstado']==1 ? '<a href="javascript:void(0)" name=linkEditar class="btn btn-default btn-rounded-20 btn-xs pull-center" title=Editar  tabindex='.$row['nMasterID'].'><i class="fa fa-pencil text-primary"></i></a>' :'&nbsp;'),
                  ($row['nMasEstado']==1 ? '<a href="javascript:void(0)" name=linkUnidadMedida class="btn btn-default btn-rounded-20 btn-xs pull-center" title="Agregar Unidad"  tabindex='.$row['nMasterID'].'><i class="fa fa-plus text-primary"></i></a>' :'&nbsp;'),
                  ($row['nMasEstado']==1 ? '<a href=javascript:void(0) name=linkDesactivar class="btn btn-default btn-rounded-20 btn-xs pull-center" title=Desactivar  tabindex='.$row['nMasterID'].'><i class="fa fa-trash-o text-success"></i></a>' :'<a href=javascript:void(0) class="btn btn-default btn-rounded-20 btn-xs pull-center" name=linkActivar title=Activar  tabindex='.$row['nMasterID'].'><i class="fa fa-refresh text-success"></i></a>')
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
   function AutocompleteArticulo(){
       if($this->input->is_ajax_request()){    
          echo json_encode(
            $this->Articulo_model->AutocompleteArticulo($this->input->post('nEstablecimientoID'),$this->input->post('term'))
          );
       }
       else{
         $this->load->view('Error404');   
       }
   }
}
?>