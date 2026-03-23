<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Usuario extends CI_Controller{ 
  function __construct(){
    parent::__construct();
    if(!@$this->session->userdata('logged_user')->cUsuUsuario){          
       redirect ('login');   
    }        
    $this->load->model('seguridad/Usuario_model');
 } 
 function index(){   
        $this->load->view('plantilla/intranet/header');
        $this->load->view('plantilla/intranet/aside'); 
        $data['titulo'] =array('Panel Administración','Seguridad','Usuario');
        $this->load->view('plantilla/intranet/section_start',$data); 
        $this->load->view('seguridad/usuario/usuario_index');
        $this->load->view('plantilla/intranet/section_end'); 
        $this->load->view('msg_modal'); 
        $this->load->view('seguridad/usuario/persona_modal_list');
        $data['script'] =array('seguridad/jsManUsuario.js');
        $this->load->view('plantilla/intranet/footer',$data);
 }
 function InsUpdTranUsuario(){
   if($this->input->is_ajax_request()){ 
      $mensaje=array('Title'=>'Asistente de operaciones de registro','Type'=>'Exito','Description'=>null);
        $user=$this->input->post('usuario');//echo $user['persona']['cPerApePaterno'];
        date_default_timezone_set('America/Lima');
        $dUsuFechaRegister=date('Y-m-d H:i:s'); 
        $nUsuCodigoRegister=@$this->session->userdata('logged_user')->nUsuCodigo;       
        $rpta;
        if($user['persona']['cPerDocNro']==''){
           $user['persona']['cPerDocNro']=NULL;
        } 
        $user['usuario']['bUsuEstado']=$user['usuario']['bUsuEstado']==1 ? true:false;
        if($user['cAccion']=='INSERT'){
           $user['persona']['dUsuFechaRegister']=$dUsuFechaRegister; 
           $user['persona']['nUsuCodigoRegister']=$nUsuCodigoRegister;
           $user['persona']['cPerTipoTransaccion']='INSERTO';          
           $rpta=trim($this->Usuario_model->InsertTransUsuario($user));
           $mensaje['Description']='El registro ha sido insertado satisfactoriamente';
        }
        else{
           $user['persona']['dUsuFechaModify']=$dUsuFechaRegister; 
           $user['persona']['nUsuCodigoModify']=$nUsuCodigoRegister;
           $user['persona']['cPerTipoTransaccion']='MODIFICO';
           $rpta=trim($this->Usuario_model->UpdateTransUsuario($user)); 
           $mensaje['Description']='El registro ha sido modificado satisfactoriamente';
        } 
        if($rpta==='ExistDni'){
           $mensaje['Type']='Aviso';
           $mensaje['Description']='El Nro Doc de la persona ya existe';
        }        
        else if($rpta==='ExistID'){ 
            $mensaje['Type']='Aviso';
            $mensaje['Description']='La persona ya tiene un usuario';
        }
        else if($rpta==='ExistUser'){ 
            $mensaje['Type']='Aviso';
            $mensaje['Description']='El nombre de usuario ya existe';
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
  function ChangeEstadoUsuario(){
     if($this->input->is_ajax_request()){ 
        $mensaje=array('Title'=>'Asistente de operaciones de registro','Type'=>'Exito','Description'=>'El registro seleccionado ha sido cambio de estado');
        try{
          $nUsuCodigo=$this->input->post('nUsuCodigo');     
          $bUsuEstado=$this->input->post('bUsuEstado')==1 ? true:false;
          date_default_timezone_set('America/Lima');
          $dUsuFechaRegister=date('Y-m-d H:i:s');    
          $rpta=trim($this->Usuario_model->ChangeEstadoUsuario(array(             
                  'bUsuEstado'=>$bUsuEstado,
                  'dUsuFechaModify'=>$dUsuFechaRegister,
                  'nUsuCodigoModify'=>@$this->session->userdata('logged_user')->nUsuCodigo,
                  'cUsuTipoTransaccion'=>$bUsuEstado ? 'ACTIVO':'DESACTIVO',
                  'nUsuarioID'=>$nUsuCodigo
                )));     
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
  function ObjectUsuario(){ 
    if($this->input->is_ajax_request()){       
      echo json_encode($this->Usuario_model->ObjectUsuario($this->input->post('nUsuCodigo')));
    }
    else{
      $this->load->view('Error404');  
    }
  } 
  function TreeViewCheckBox(){
   if($this->input->is_ajax_request()){      
      $fila="<ul>"
               .$this->ItemTreeViewCheckBox();
             "</ul>";  
      echo $fila; 
    }
    else{
       $this->load->view('Error404');       
    }
  }     
  function ItemTreeViewCheckBox(){
      $lista=$this->Usuario_model->ListPagina();  
      $nivel = "";
      foreach($lista as $row){               
        if($row['nPagPadre'] == "0"){        
          $nivel .= "<li>                      
                      <input type=checkbox name=chkPermiso value=".$row['nPagCodigo']." />
                      <a style='text-decoration:none'>".$row['cPagNombre']."</a>";
          $cuerpo = $this->SubItemTreeViewCheckBox($row['nPagCodigo'] , $lista);
          if ($cuerpo != "<ul></ul>")
          { $nivel .= $cuerpo;}
          $nivel .= "</li>";
        }  
       }     
      $nivel .="";
     return $nivel;
   }  
   function SubItemTreeViewCheckBox($idelemento, $lista){ 
     if($idelemento != ""){                
      $hijosdirectos = "<ul>";
       foreach($lista as $row){               
         if($row['nPagPadre'] == $idelemento){
            $hijosdirectos .= "<li>                            
                        <input type=checkbox name=chkPermiso value=".$row['nPagCodigo']." />
                        <a style='text-decoration:none'>".$row['cPagNombre']."</a>";
             $cuerpo = $this->SubItemTreeViewCheckBox($row['nPagCodigo'] , $lista);
             if ($cuerpo != "<ul></ul>")
                 { $hijosdirectos .= $cuerpo;}                       
                $hijosdirectos .= "</li>";                      
             }                                            
          }
        $hijosdirectos .= "</ul>";              
       return $hijosdirectos;
      }                        
  }
  function DatatableUsuarioAll(){
     if($this->input->is_ajax_request()){    
       $cUsuUsuario=mb_strtoupper($this->input->post('scCampo'),'utf-8');
       $pagina_inicia=$this->input->post('iDisplayStart');
       $total_paginas=$this->input->post('iDisplayLength');
       $sEcho=$this->input->post('sEcho');       
       $result=$this->Usuario_model->DatatableUsuarioAll($cUsuUsuario,$pagina_inicia,$total_paginas);
       $num_rows=$result["num_rows"];
       $aaData=array();
       foreach ($result["result_array"] as $row){
         array_push($aaData,
            array(
                ($row['bUsuEstado']==1 ? '<a href="javascript:void(0)" name=linkEditar class="btn btn-default btn-rounded-20 btn-xs pull-center" title=Editar><i class="fa fa-pencil text-primary"></i></a>' :'&nbsp;'),
                ($row['bUsuEstado']==1 ? '<a href=javascript:void(0) name=linkDesactivar class="btn btn-default btn-rounded-20 btn-xs pull-center" title=Desactivar><i class="fa fa-trash-o text-success"></i></a>' :'<a href=javascript:void(0) class="btn btn-default btn-rounded-20 btn-xs pull-center" name=linkActivar title=Activar><i class="fa fa-refresh text-success"></i></a>'),
                $row['nUsuCodigo'], 
                $row['cPerFullName'],
                $row['cUsuUsuario'],                
                $row['dUsuFechaRegister'],                
                ($row['bUsuEstado']==1 ? '<span class="label bg-greensea">Activo</span>' :'<span class="label bg-lightred">Inactivo</span>'),               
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
  function DatatablePersona(){
      if($this->input->is_ajax_request()){    
         $scPerFullName=mb_strtoupper($this->input->post('scPerFullName'),'utf-8');
         $scPerDocNro=mb_strtoupper($this->input->post('scPerDocNro'),'utf-8');
         $pagina_inicia=$this->input->post('iDisplayStart');
         $total_paginas=$this->input->post('iDisplayLength');
         $sEcho=$this->input->post('sEcho');       
         $result=$this->Usuario_model->DatatableNatural(13,$scPerDocNro,$scPerFullName,$pagina_inicia,$total_paginas);
         $num_rows=$result["num_rows"];
         $aaData=array();
         foreach ($result["result_array"] as $row){
           array_push($aaData,
              array(
                 '<a href="javascript:void(0)" name=linkSeleccionar title=Seleccionar tabindex='.$row['nPersonaID'].'>'.$row['cPerDocNro'].'</a>',
                  $row['cPerNatApePaterno'],
                  $row['cPerNatApeMaterno'],               
                  $row['cPerNombre']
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