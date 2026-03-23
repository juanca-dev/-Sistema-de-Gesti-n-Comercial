<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Juridica extends CI_Controller{ 
   function __construct(){
    parent::__construct();
    if(!@$this->session->userdata('logged_user')->cUsuUsuario){          
            redirect ('login');     
    }        
    $this->load->model('persona/Juridica_model');   
   }

   function InsUpdJuridica(){
    if($this->input->is_ajax_request()){ 
      $mensaje=array('Title'=>'Asistente de operaciones de registro','Type'=>'Exito','Description'=>null);
        $juridica=$this->input->post('juridica');//echo $user['persona']['cPerApePaterno'];
        date_default_timezone_set('America/Lima');
        $dUsuFechaRegister=date('Y-m-d H:i:s'); 
        $nUsuCodigoRegister=@$this->session->userdata('logged_user')->nUsuCodigo;       
        $rpta=NULL;
        $juridica['dUsuFechaRegister']=$dUsuFechaRegister; 
        $juridica['nUsuCodigoRegister']=$nUsuCodigoRegister;
        $juridica['cPerDocTipo']='6';//ruc      
        if($juridica['cAccion']=='Guardar'){          
           $juridica['cPerTipoTransaccion']='INSERTO';          
           $rpta=trim($this->Juridica_model->InsertJuridica($juridica));
           $mensaje['nPersonaID']=$rpta;
           $mensaje['Description']='El registro ha sido insertado satisfactoriamente';
        }
        else{           
           $juridica['cPerTipoTransaccion']='MODIFICO';
           $rpta=trim($this->Juridica_model->UpdateJuridica($juridica)); 
           $mensaje['Description']='El registro ha sido modificado satisfactoriamente';
        } 
        if($rpta==='EXIST_NRODOC_PERSONA'){
           $mensaje['Type']='Aviso';
           $mensaje['Description']='El R.U.C de la persona ya ha sido registrado';
        }
        else if($rpta==='EXIST_NRODOC_DUPLICADO_PERSONA'){
           $mensaje['Type']='Aviso';
           $mensaje['Description']='El R.U.C le pertenece a otra persona';
        }
        else if($rpta==='EXIST_PERRELACION'){ 
            $mensaje['Type']='Aviso';
            $mensaje['Description']='La persona ya se encuentra registrada';
        }
        else if($rpta==='OK' || $rpta>=1){ 
            $mensaje['Type']='Exito';             
        }
        else if($rpta==='ERROR'){
           $mensaje['Type']='Error';
           $mensaje['Description']='No se pudo realizar la operación';
        }
        else{
           $mensaje['Type']='Error';
           $mensaje['Description']='Se produjo un error de Exception';
        }
       echo json_encode($mensaje);
   }
   else{
       $this->load->view('Error404');       
   }
   }
   function ObjectJuridicaByPersonaIDAndPerRelTipo(){
       if($this->input->is_ajax_request()){    
          echo json_encode(
            $this->Juridica_model->ObjectJuridica_By_nPersonaID_nPerRelTipo($this->input->post('nPersonaID'),$this->input->post('nPerRelTipo'))
          );
       }
       else{
         $this->load->view('Error404');   
       }
   }
   function ObjectJuridicaByRuc(){
       if($this->input->is_ajax_request()){    
          echo json_encode(
            $this->Juridica_model->ObjectJuridica_By_cPerDocTipo_cPerDocNro(6,$this->input->post('cPerDocNro'))
          );
       }
       else{
         $this->load->view('Error404');   
       }
   }
  function ObjectJuridicaBy_nPerRelTipo_cPerDocTipo_cPerDocNro(){
       if($this->input->is_ajax_request()){    
          echo json_encode(
            $this->Juridica_model->ObjectJuridicaBy_nPerRelTipo_cPerDocTipo_cPerDocNro($this->input->post('nPerRelTipo'),$this->input->post('cPerDocTipo'),$this->input->post('cPerDocNro'))
          );
       }
       else{
         $this->load->view('Error404');   
       }
  }
  function ChangeEstadoJuridica(){
     if($this->input->is_ajax_request()){ 
        $mensaje=array('Title'=>'Asistente de operaciones de registro','Type'=>'Exito','Description'=>'El registro seleccionado ha sido cambio de estado');
        try{          
          date_default_timezone_set('America/Lima');
          $dUsuFechaRegister=date('Y-m-d H:i:s');    
          $rpta=trim($this->Juridica_model->ChangeEstadoJuridica(
            array('nPerRelEstado'=>$this->input->post('nPerRelEstado'),
                  'nPersonaID'=>$this->input->post('nPersonaID'),
                  'nPerRelTipo'=>$this->input->post('nPerRelTipo'),
                  'dUsuFechaModify'=>$dUsuFechaRegister,
                  'nUsuCodigoModify'=>@$this->session->userdata('logged_user')->nUsuCodigo,
                  'cPerTipoTransaccion'=>$this->input->post('nPerRelEstado')==1 ? 'ACTIVO':'DESACTIVO'                  
                )
           ));     
          if($rpta==='ERROR'){ 
             $mensaje['Type']='Error';
             $mensaje['Description']='No se pudo cambiar el estado del registro';
          } 
          if($rpta==='ERROR_EXCEPTION'){ 
             $mensaje['Type']='Error';
             $mensaje['Description']='No se pudo cambiar el estado del registro';
             $mensaje['Exception']='Se produjo un error de Exception'; 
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
  function DatatableClienteAll(){
      if($this->input->is_ajax_request()){    
         $scPerFullName=mb_strtoupper($this->input->post('scPerFullName'),'utf-8');
         $scPerDocNro=mb_strtoupper($this->input->post('scPerDocNro'),'utf-8');
         $pagina_inicia=$this->input->post('iDisplayStart');
         $total_paginas=$this->input->post('iDisplayLength');
         $sEcho=$this->input->post('sEcho');       
         $result=$this->Juridica_model->DatatableJuridicaAll(16,$scPerDocNro,$scPerFullName,$pagina_inicia,$total_paginas);
         $num_rows=$result["num_rows"];
         $aaData=array();
         foreach ($result["result_array"] as $row){
           array_push($aaData,
              array(
                  $row['cPerDocNro'], 
                  $row['cPerApellido']." ".$row['cPerNombre'], 
                  $row['dPerFecNacimiento'], 
                  $row['cPerJurTipo'], 
                  $row['cPerJurEstado'], 
                  $row['cPerDireccion'],
                  ($row['nPerRelEstado']==1 ? '<span class="label bg-greensea">Activo</span>' :'<span class="label bg-lightred">Inactivo</span>'),  
                  ($row['nPerRelEstado']==1 ? '<a href="javascript:void(0)" name=linkEditar class="btn btn-default btn-rounded-20 btn-xs pull-center" title=Editar  tabindex='.$row['nPersonaID'].'><i class="fa fa-pencil text-primary"></i></a>' :'&nbsp;'),
                  ($row['nPerRelEstado']==1 ? '<a href=javascript:void(0) name=linkDesactivar class="btn btn-default btn-rounded-20 btn-xs pull-center" title=Desactivar  tabindex='.$row['nPersonaID'].'><i class="fa fa-trash-o text-success"></i></a>' :'<a href=javascript:void(0) class="btn btn-default btn-rounded-20 btn-xs pull-center" name=linkActivar title=Activar  tabindex='.$row['nPersonaID'].'><i class="fa fa-refresh text-success"></i></a>')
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
    function DatatableProveedorAll(){
      if($this->input->is_ajax_request()){    
         $scPerFullName=mb_strtoupper($this->input->post('scPerFullName'),'utf-8');
         $scPerDocNro=mb_strtoupper($this->input->post('scPerDocNro'),'utf-8');
         $pagina_inicia=$this->input->post('iDisplayStart');
         $total_paginas=$this->input->post('iDisplayLength');
         $sEcho=$this->input->post('sEcho');       
         $result=$this->Juridica_model->DatatableJuridicaAll(7,$scPerDocNro,$scPerFullName,$pagina_inicia,$total_paginas);
         $num_rows=$result["num_rows"];
         $aaData=array();
         foreach ($result["result_array"] as $row){
           array_push($aaData,
              array(
                  $row['cPerDocNro'], 
                  $row['cPerApellido']." ".$row['cPerNombre'], 
                  $row['dPerFecNacimiento'], 
                  $row['cPerJurTipo'], 
                  $row['cPerJurEstado'], 
                  $row['cPerDireccion'],
                  ($row['nPerRelEstado']==1 ? '<span class="label bg-greensea">Activo</span>' :'<span class="label bg-lightred">Inactivo</span>'),  
                  ($row['nPerRelEstado']==1 ? '<a href="javascript:void(0)" name=linkEditar class="btn btn-default btn-rounded-20 btn-xs pull-center" title=Editar  tabindex='.$row['nPersonaID'].'><i class="fa fa-pencil text-primary"></i></a>' :'&nbsp;'),
                  ($row['nPerRelEstado']==1 ? '<a href=javascript:void(0) name=linkDesactivar class="btn btn-default btn-rounded-20 btn-xs pull-center" title=Desactivar  tabindex='.$row['nPersonaID'].'><i class="fa fa-trash-o text-success"></i></a>' :'<a href=javascript:void(0) class="btn btn-default btn-rounded-20 btn-xs pull-center" name=linkActivar title=Activar  tabindex='.$row['nPersonaID'].'><i class="fa fa-refresh text-success"></i></a>')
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