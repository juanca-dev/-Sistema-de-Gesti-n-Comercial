<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Natural extends CI_Controller{ 

    function __construct(){
        parent::__construct();
        if(!$this->session->userdata('logged_user')){          
            redirect ('login');     
        }        
        $this->load->model('persona/Natural_model');   
    }

    function InsUpdNatural(){
        if($this->input->is_ajax_request()){ 
            $mensaje=array('Title'=>'Asistente de operaciones de registro','Type'=>'Exito','Description'=>null);
            $personal=$this->input->post('natural');
            date_default_timezone_set('America/Lima');
            $dUsuFechaRegister=date('Y-m-d H:i:s'); 
            $nUsuCodigoRegister=$this->session->userdata('logged_user')->nUsuCodigo;       
            $rpta=NULL;
            $personal['dUsuFechaRegister']=$dUsuFechaRegister; 
            $personal['nUsuCodigoRegister']=$nUsuCodigoRegister;
            $personal['cPerDocTipo']='1';//dni      
            if($personal['cAccion']=='Guardar'){          
                $personal['cPerTipoTransaccion']='INSERTO';          
                $rpta=trim($this->Natural_model->InsertNatural($personal));
                $mensaje['nPersonaID']=$rpta;
                $mensaje['Description']='El registro ha sido insertado satisfactoriamente';
            }
            else{           
                $personal['cPerTipoTransaccion']='MODIFICO';
                $rpta=trim($this->Natural_model->UpdateNatural($personal)); 
                $mensaje['Description']='El registro ha sido modificado satisfactoriamente';
            } 
            if($rpta==='EXIST_NRODOC_PERSONA'){
                $mensaje['Type']='Aviso';
                $mensaje['Description']='El D.N.I de la persona ya ha sido registrado';
            }
            else if($rpta==='EXIST_NRODOC_DUPLICADO_PERSONA'){
                $mensaje['Type']='Aviso';
                $mensaje['Description']='El D.N.I le pertenece a otra persona';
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

    function ObjectNatural(){
        if($this->input->is_ajax_request()){    
            echo json_encode($this->Natural_model->ObjectNatural($this->input->post('nPersonaID'),$this->input->post('nPerRelTipo')));
        }
        else{
            $this->load->view('Error404');   
        }
    }

    function ObjectNaturalByDni(){
        if($this->input->is_ajax_request()){    
            echo json_encode($this->Natural_model->ObjectNatural_By_cPerDocTipo_cPerDocNro(1,$this->input->post('cPerDocNro')));
        }
        else{
            $this->load->view('Error404');   
        }
    }

    function ChangeEstadoNatural(){
        if($this->input->is_ajax_request()){ 
            $mensaje=array('Title'=>'Asistente de operaciones de registro','Type'=>'Exito','Description'=>'El registro seleccionado ha sido cambio de estado');
            try{          
                date_default_timezone_set('America/Lima');
                $dUsuFechaRegister=date('Y-m-d H:i:s');    
                $rpta=trim($this->Natural_model->ChangeEstadoNatural(
                    array('nPerRelEstado'=>$this->input->post('nPerRelEstado'),
                          'nPersonaID'=>$this->input->post('nPersonaID'),
                          'nPerRelTipo'=>$this->input->post('nPerRelTipo'),
                          'dUsuFechaModify'=>$dUsuFechaRegister,
                          'nUsuCodigoModify'=>$this->session->userdata('logged_user')->nUsuCodigo,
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

    function DatatablePersonalAll(){
        if($this->input->is_ajax_request()){    
            $scPerFullName=mb_strtoupper($this->input->post('scPerFullName'),'utf-8');
            $scPerDocNro=mb_strtoupper($this->input->post('scPerDocNro'),'utf-8');
            $pagina_inicia=$this->input->post('iDisplayStart');
            $total_paginas=$this->input->post('iDisplayLength');
            $sEcho=$this->input->post('sEcho');       
            $result=$this->Natural_model->DatatableNaturalAll(13,$scPerDocNro,$scPerFullName,$pagina_inicia,$total_paginas);
            $num_rows=$result["num_rows"];
            $aaData=array();
            foreach ($result["result_array"] as $row){
                array_push($aaData,
                    array(
                        $row['cPerDocNro'], 
                        $row['cPerApellido'],                
                        $row['cPerNombre'], 
                        $row['dPerFecNacimiento'], 
                        $row['cPerNatSexo'], 
                        $row['cPerNatEstadoCivil'],                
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

    function DatatableClienteAll(){
        if($this->input->is_ajax_request()){    
            $scPerFullName=mb_strtoupper($this->input->post('scPerFullName'),'utf-8');
            $scPerDocNro=mb_strtoupper($this->input->post('scPerDocNro'),'utf-8');
            $pagina_inicia=$this->input->post('iDisplayStart');
            $total_paginas=$this->input->post('iDisplayLength');
            $sEcho=$this->input->post('sEcho');       
            $result=$this->Natural_model->DatatableNaturalAll(16,$scPerDocNro,$scPerFullName,$pagina_inicia,$total_paginas);
            $num_rows=$result["num_rows"];
            $aaData=array();
            foreach ($result["result_array"] as $row){
                array_push($aaData,
                    array(
                        $row['cPerDocNro'], 
                        $row['cPerApellido']." ".$row['cPerNombre'], 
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

    // ESTA ES LA FUNCIÓN NUEVA CORREGIDA
  public function consultaDni() {
        if($this->input->is_ajax_request()){
            $dni = $this->input->post('cPerDocNro'); 
            
            // TU TOKEN REAL DE DECOLECTA
            $token = 'sk_14137.cY0NX7ipuGS00HjyNlWY6kBwFm8bjOSO'; 
            
            // La URL solo lleva el número
            $url = "https://api.decolecta.com/v1/reniec/dni?numero=" . $dni;

            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            
            // ESTA ES LA PARTE CLAVE: Enviar el token como Bearer Token
            curl_setopt($ch, CURLOPT_HTTPHEADER, array(
                'Authorization: Bearer ' . $token,
                'Content-Type: application/json'
            ));
            
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // Para Laragon local
            curl_setopt($ch, CURLOPT_TIMEOUT, 15);

            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);
            
            if ($httpCode == 200) {
                echo $response; // Retorna los datos de la persona
            } else {
                // Si el código no es 200, algo salió mal (Token, límite o DNI no existe)
                echo json_encode(array(
                    'success' => false, 
                    'Description' => 'No se encontró el DNI o el servicio no responde'
                ));
            }
        } else {
            $this->load->view('Error404');
        }
    }
}