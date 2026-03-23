<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Usuario_model extends CI_Model{
  function __construct(){
     parent::__construct();
  }
  function InsertTransUsuario($user){ 
   if($user['persona']['nPersonaID']==0){//Cuando es un usuario nuevo
     if(!($user['persona']['cPerDocNro']=='' || $user['persona']['cPerDocNro']==NULL)){
	    $sql ="SELECT COUNT(nPersonaID) AS num_rows FROM persona WHERE cPerDocTipo='".$user['persona']['cPerDocTipo']."' AND cPerDocNro='".$user['persona']['cPerDocNro']."'";     
	    if($this->db->query($sql)->row()->num_rows > 0){
	        return 'ExistDni';
	    }
     }
   } 
   $sql="SELECT COUNT(nUsuarioID) AS num_rows FROM usuario WHERE nUsuarioID=".$user['usuario']['nUsuarioID']."";
   if($this->db->query($sql)->row()->num_rows>0){
      return 'ExistID';
   }   
   $sql="SELECT COUNT(nUsuarioID) AS num_rows FROM usuario WHERE cUsuUsuario='".$user['usuario']['cUsuUsuario']."'";
   if($this->db->query($sql)->row()->num_rows>0){
     	return 'ExistUser';
   }
   else{
     $this->db->trans_start();
     try{
        if($user['persona']['nPersonaID']==0){//Cuando es un usuario nuevo
        	$persona=array(
  	     		'nPerTipo' =>1, //persona natural
  	     		'cPerApellido' =>$user['persona']['cPerApellido'], 
  	     		'cPerNombre' =>$user['persona']['cPerNombre'], 
  	     		'cPerDocTipo' =>$user['persona']['cPerDocTipo'], 
  	     		'cPerDocNro' =>$user['persona']['cPerDocNro'], 
  	     		'dUsuFechaRegister' =>$user['persona']['dUsuFechaRegister'],
  	     		'nUsuCodigoRegister' =>$user['persona']['nUsuCodigoRegister']
  	        );       
          $this->db->insert('persona',$persona);
          $user['usuario']['nUsuarioID']=$this->db->insert_id();
          
          $pernatural=array(
  	        	'nPersonaID' => $user['usuario']['nUsuarioID'],
  	        	'cPerNatApePaterno' =>$user['persona']['cPerApePaterno'], 
  	        	'cPerNatApeMaterno' =>$user['persona']['cPerApeMaterno']
  	           );
          $this->db->insert('pernatural',$pernatural); 
        }
        $user['usuario']['dUsuFechaRegister']=$user['persona']['dUsuFechaRegister'];
        $user['usuario']['nUsuCodigoRegister']=$user['persona']['nUsuCodigoRegister'];
        $user['usuario']['cUsuTipoTransaccion']=$user['persona']['cPerTipoTransaccion'];
        $this->db->insert('usuario',$user['usuario']);

        if(!empty($user['permiso'])){
          for ($i=0;$i<count($user['permiso']);$i++) {
             $user['permiso'][$i]['nUsuarioID']=$user['usuario']['nUsuarioID'];
             $user['permiso'][$i]['dPermFecRegistro']=$user['usuario']['dUsuFechaRegister'];
           }
          $this->db->insert_batch('permiso',$user['permiso']); 
        }
        
        $this->db->trans_complete();
        if($this->db->trans_status()===TRUE){           
           $this->db->trans_commit();
           return 'OK';        
	      }
		    else{
          $this->db->trans_rollback();
		       return 'ERROR';	       
		    }
      }    
      catch(Exception $Ex){
          $this->db->trans_rollback();
          return 'ERROR_EXCEPTION';	
      }    
     }
   }
   function UpdateTransUsuario($user){ 
   if(!($user['persona']['cPerDocNro']=='' || $user['persona']['cPerDocNro']==NULL)){
     $sql ="SELECT COUNT(nPersonaID) AS num_rows FROM persona WHERE cPerDocTipo='".$user['persona']['cPerDocTipo']."' AND cPerDocNro='".$user['persona']['cPerDocNro']."' AND nPersonaID<>'".$user['persona']['nPersonaID']."'";     
      if($this->db->query($sql)->row()->num_rows > 0){
          return 'ExistDni';
      }
   }   
   $sql="SELECT COUNT(nUsuarioID) AS num_rows FROM usuario WHERE cUsuUsuario='".$user['usuario']['cUsuUsuario']."' AND nUsuarioID<>'".$user['usuario']['nUsuarioID']."'";
   if($this->db->query($sql)->row()->num_rows>0){
      return 'ExistUser';
   }
   else{
     $this->db->trans_start();
     try{
        $persona=array(          
          'cPerApellido' =>$user['persona']['cPerApellido'], 
          'cPerNombre' =>$user['persona']['cPerNombre'], 
          'cPerDocTipo' =>$user['persona']['cPerDocTipo'], 
          'cPerDocNro' =>$user['persona']['cPerDocNro'],
          'dUsuFechaModify'=>$user['persona']['dUsuFechaModify'],
          'nUsuCodigoModify'=>$user['persona']['nUsuCodigoModify'],
          'cPerTipoTransaccion'=>$user['persona']['cPerTipoTransaccion']
          ); 
        $this->db->where('nPersonaID',$user['usuario']['nUsuarioID']); 
        $this->db->update('persona',$persona);        
        
        $pernatural=array(
            'nPersonaID' => $user['usuario']['nUsuarioID'],
            'cPerNatApePaterno' =>$user['persona']['cPerApePaterno'], 
            'cPerNatApeMaterno' =>$user['persona']['cPerApeMaterno']
             );
        $this->db->where('nPersonaID',$user['usuario']['nUsuarioID']); 
        $this->db->update('pernatural',$pernatural);

        $user['usuario']['dUsuFechaModify']=$user['persona']['dUsuFechaModify'];
        $user['usuario']['nUsuCodigoModify']=$user['persona']['nUsuCodigoModify'];
        $user['usuario']['cUsuTipoTransaccion']=$user['persona']['cPerTipoTransaccion'];
        $this->db->where('nUsuarioID',$user['usuario']['nUsuarioID']); 
        $this->db->update('usuario',$user['usuario']);

        $this->db->where('nUsuarioID',$user['usuario']['nUsuarioID']);
        $this->db->delete('permiso');
        if(!empty($user['permiso'])){
          for ($i=0;$i<count($user['permiso']);$i++) {
              $user['permiso'][$i]['nUsuarioID']=$user['usuario']['nUsuarioID'];
              $user['permiso'][$i]['dPermFecRegistro']=$user['usuario']['dUsuFechaModify'];
          }
          $this->db->insert_batch('permiso',$user['permiso']); 
        }
        
        $this->db->trans_complete();
        if($this->db->trans_status()===TRUE){           
           $this->db->trans_commit();
           return 'OK';        
        }
        else{
          $this->db->trans_rollback();
           return 'ERROR';         
        }
      }    
      catch(Exception $Ex){
          $this->db->trans_rollback();
          return 'ERROR_EXCEPTION'; 
      }    
     }
  }  
  function ChangeEstadoUsuario($usuario){
      $this->db->where('nUsuarioID',$usuario['nUsuarioID']);
      return $this->db->update('usuario',$usuario);
  }
  function ObjectUsuario($nUsuCodigo){ 
     $this->db->select('user.nUsuarioID as nUsuCodigo,user.cUsuUsuario,user.cUsuClave,user.bUsuEstado,per.cPerDocTipo,per.cPerDocNro
      ,nat.cPerNatApeMaterno,nat.cPerNatApePaterno');
     $this->db->select('per.cPerNombre,perm.nPaginaID as nPagCodigo');  
     $this->db->from('usuario as user' );
     $this->db->join('persona as per','user.nUsuarioID=per.nPersonaID','inner');
     $this->db->join('pernatural as nat','per.nPersonaID=nat.nPersonaID','inner');
     $this->db->join('permiso as perm','user.nUsuarioID=perm.nUsuarioID','left');
     $this->db->where('user.nUsuarioID',$nUsuCodigo);
     return $this->db->get()->result_array();
  }
  function ListPagina(){ 
      $this->db->select('nPaginaID as nPagCodigo,cPagNombre,nPagPadre'); 
      $this->db->where('bPagEstado',1);
      $this->db->order_by('nPagPadre,nPagOrden ASC');
     return $this->db->get('pagina')->result_array();
  }
  function DatatableUsuarioAll($cUsuUsuario,$pagina_inicia, $total_paginas){
      $sql="SELECT u.nUsuarioID as nUsuCodigo,u.cUsuUsuario,u.bUsuEstado,CONCAT(IFNULL(p.cPerDocNro,'SIN DNI'),' - ',p.cPerApellido,' ',p.cPerNombre) AS cPerFullName,DATE_FORMAT(u.dUsuFechaRegister,'%d-%m-%Y %H:%i:%s') AS dUsuFechaRegister from usuario u inner join persona p on u.nUsuarioID=p.nPersonaID WHERE cUsuUsuario Like '$cUsuUsuario%'"; 
      $num_rows=$this->db->query($sql)->num_rows();
      $sql.=" limit $pagina_inicia,$total_paginas";         
      $result_array = array('num_rows' =>$num_rows ,'result_array'=> $this->db->query($sql)->result_array());
      return $result_array;         
  }
   function DatatableNatural($nPerRelTipo,$cPerDocNro,$cPerFullName,$pagina_inicia, $total_paginas){
      $sql="SELECT p.nPersonaID,pn.cPerNatApePaterno,pn.cPerNatApeMaterno,p.cPerNombre,p.cPerDocNro 
          FROM persona p 
          INNER JOIN pernatural pn ON p.nPersonaID=pn.nPersonaID 
          INNER JOIN perrelacion pr ON p.nPersonaID=pr.nPersonaID AND pr.nPerRelEstado=1 AND pr.nPerRelTipo=$nPerRelTipo";
       if($cPerDocNro!=NULL && $cPerFullName!=NULL){
          $sql.=" WHERE p.cPerDocNro Like '$cPerDocNro%'
           AND CONCAT(p.cPerApellido,' ',p.cPerNombre) Like '$cPerFullName%'";
       }
       else if(!($cPerDocNro==NULL)){
           $sql.=" WHERE p.cPerDocNro Like '$cPerDocNro%'";
       }
       else if(!($cPerFullName==NULL)){
         $sql.=" WHERE CONCAT(p.cPerApellido,' ',p.cPerNombre) like '$cPerFullName%'";
       }       
      $num_rows=$this->db->query($sql)->num_rows();
      $sql.=" limit $pagina_inicia,$total_paginas";         
      $result_array = array('num_rows' =>$num_rows ,'result_array'=> $this->db->query($sql)->result_array());
      return $result_array;         
  }
}
?>