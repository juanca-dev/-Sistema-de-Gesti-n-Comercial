<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Natural_model extends CI_Model{
  function __construct(){
     parent::__construct();
  }
  private function fnstr_replace($cadena){
    return str_replace("'",'',$cadena);
  }
  function InsertNatural($persona_natural){   
   $sql ="SELECT COUNT(nPersonaID) AS num_rows FROM persona WHERE
    cPerDocTipo=".$persona_natural['cPerDocTipo']." AND cPerDocNro='".$persona_natural['cPerDocNro']."'";     
   if($this->db->query($sql)->row()->num_rows > 0){

     if($persona_natural['nPersonaID']=='' || $persona_natural['nPersonaID']==0){
      return 'EXIST_NRODOC_PERSONA';
     } 
      $sql="SELECT COUNT(nPersonaID) AS num_rows FROM perrelacion WHERE nPersonaID='".$persona_natural['nPersonaID']."' AND nPerRelTipo=".$persona_natural['nPerRelTipo']."";
     if($this->db->query($sql)->row()->num_rows > 0){
            return 'EXIST_PERRELACION';
     }     
     $perrelacion=array(
          'nPersonaID' =>$persona_natural['nPersonaID'], 
          'nPerRelTipo' =>$persona_natural['nPerRelTipo'], 
          'nPerRelEstado' =>$persona_natural['nPerRelEstado'],
          'dUsuFechaRegister' =>$persona_natural['dUsuFechaRegister'],
          'nUsuCodigoRegister' =>$persona_natural['nUsuCodigoRegister']
          );       
      $this->db->insert('perrelacion',$perrelacion);

      $sql="SELECT COUNT(nPersonaID) AS num_rows FROM pernatural WHERE nPersonaID='".$persona_natural['nPersonaID']."'";
       if($this->db->query($sql)->row()->num_rows > 0){
            $pernatural=array(
            'nPerNatSexo'=>$persona_natural['nPerNatSexo'],
            'nPerNatEstadoCivil'=>$persona_natural['nPerNatEstadoCivil']
             );
         $this->db->where( 'nPersonaID' , $persona_natural['nPersonaID']);
         $this->db->update('pernatural',$pernatural);
       }
      return $persona_natural['nPersonaID'];
   }
   else{
     $this->db->trans_start();
     try{
        if($persona_natural['nPerNatSexo']==''){
           $persona_natural['nPerNatSexo']=NULL;
        }
        if($persona_natural['nPerNatEstadoCivil']==''){
          $persona_natural['nPerNatEstadoCivil']=NULL;
        }
       if($persona_natural['dPerFecNacimiento']==''){
          $persona_natural['dPerFecNacimiento']=NULL;
        }
        if($persona_natural['cPerDireccion']=='') {
          $persona_natural['cPerDireccion']=NULL;
        }
        else{
           $persona_natural['cPerDireccion']=$this->fnstr_replace($persona_natural['cPerDireccion']);
        }
        $persona=array(
            'nPerTipo' =>1, //persona natural
            'cPerApellido' =>trim($this->fnstr_replace($persona_natural['cPerApePaterno']))." ".trim($this->fnstr_replace($persona_natural['cPerApeMaterno'])), 
            'cPerNombre' =>$this->fnstr_replace($persona_natural['cPerNombre']), 
            'cPerDocTipo'=>$persona_natural['cPerDocTipo'], 
            'cPerDocNro' =>$persona_natural['cPerDocNro'], 
            'cPerDireccion' =>$persona_natural['cPerDireccion'], 
            'dPerFecNacimiento'=>$persona_natural['dPerFecNacimiento'],
            'cPerTipoTransaccion'=>$persona_natural['cPerTipoTransaccion'],
            'dUsuFechaRegister' =>$persona_natural['dUsuFechaRegister'],
            'nUsuCodigoRegister' =>$persona_natural['nUsuCodigoRegister']
            );       
         $this->db->insert('persona',$persona);
         $persona_natural['nPersonaID']=$this->db->insert_id();

         $pernatural=array(
            'nPersonaID' => $persona_natural['nPersonaID'],
            'cPerNatApePaterno' =>$this->fnstr_replace($persona_natural['cPerApePaterno']), 
            'cPerNatApeMaterno' =>$this->fnstr_replace($persona_natural['cPerApeMaterno']),
            'nPerNatSexo'=>$persona_natural['nPerNatSexo'],
            'nPerNatEstadoCivil'=>$persona_natural['nPerNatEstadoCivil']
             );
         $this->db->insert('pernatural',$pernatural);

         $perrelacion=array(
             'nPersonaID'=>$persona_natural['nPersonaID'],
             'nPerRelTipo' =>$persona_natural['nPerRelTipo'], 
             'nPerRelEstado'=>$persona_natural['nPerRelEstado'],
             'dUsuFechaRegister'=>$persona_natural['dUsuFechaRegister'],
             'nUsuCodigoRegister'=>$persona_natural['nUsuCodigoRegister']);
         $this->db->insert('perrelacion',$perrelacion); 

         $this->db->trans_complete();
         if($this->db->trans_status()===TRUE){           
           $this->db->trans_commit();
           return $persona_natural['nPersonaID'];        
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

  function UpdateNatural($persona_natural){   
     $sql ="SELECT COUNT(nPersonaID) AS num_rows FROM persona WHERE
    cPerDocTipo=".$persona_natural['cPerDocTipo']." AND cPerDocNro='".$persona_natural['cPerDocNro']."' AND nPersonaID<>".$persona_natural['nPersonaID']."";     
     if($this->db->query($sql)->row()->num_rows > 0){     
        return 'EXIST_NRODOC_DUPLICADO_PERSONA';
     }   
     $this->db->trans_start();
     try{
       if($persona_natural['nPerNatSexo']==''){
           $persona_natural['nPerNatSexo']=NULL;
        }
        if($persona_natural['nPerNatEstadoCivil']==''){
          $persona_natural['nPerNatEstadoCivil']=NULL;
        }
        if($persona_natural['dPerFecNacimiento']==''){
          $persona_natural['dPerFecNacimiento']=NULL;
        }
        if($persona_natural['cPerDireccion']=='') {
          $persona_natural['cPerDireccion']=NULL;
        }
        else{
           $persona_natural['cPerDireccion']=$this->fnstr_replace($persona_natural['cPerDireccion']);
        }
        $persona=array(             
            'cPerApellido' =>trim($this->fnstr_replace($persona_natural['cPerApePaterno']))." ".trim($this->fnstr_replace($persona_natural['cPerApeMaterno'])), 
            'cPerNombre' =>$this->fnstr_replace($persona_natural['cPerNombre']), 
            'cPerDocTipo'=>$persona_natural['cPerDocTipo'], 
            'cPerDocNro' =>$persona_natural['cPerDocNro'], 
            'cPerDireccion' =>$persona_natural['cPerDireccion'], 
            'dPerFecNacimiento'=>$persona_natural['dPerFecNacimiento'],
            'cPerTipoTransaccion'=>$persona_natural['cPerTipoTransaccion'],
            'dUsuFechaModify' =>$persona_natural['dUsuFechaRegister'],
            'nUsuCodigoModify' =>$persona_natural['nUsuCodigoRegister']
            );  
         $this->db->where('nPersonaID',$persona_natural['nPersonaID']);    
         $this->db->update('persona',$persona);

         $pernatural=array(           
            'cPerNatApePaterno' =>$this->fnstr_replace($persona_natural['cPerApePaterno']), 
            'cPerNatApeMaterno' =>$this->fnstr_replace($persona_natural['cPerApeMaterno']),
            'nPerNatSexo'=>$persona_natural['nPerNatSexo'],
            'nPerNatEstadoCivil'=>$persona_natural['nPerNatEstadoCivil']
             );
         $this->db->where( 'nPersonaID' , $persona_natural['nPersonaID']);
         $this->db->update('pernatural',$pernatural);

        $perrelacion=array('nPerRelEstado'=>$persona_natural['nPerRelEstado']);
         $this->db->where('nPersonaID',$persona_natural['nPersonaID']);
         $this->db->where( 'nPerRelTipo',$persona_natural['nPerRelTipo']);  
         $this->db->update('perrelacion',$perrelacion); 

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
  function ChangeEstadoNatural($persona_natural){
    $this->db->trans_start();
    try{
      $persona=array(
         'cPerTipoTransaccion'=>$persona_natural['cPerTipoTransaccion'],
         'dUsuFechaModify'=>$persona_natural['dUsuFechaModify'],
         'nUsuCodigoModify'=>$persona_natural['nUsuCodigoModify']
        );
       $this->db->where('nPersonaID',$persona_natural['nPersonaID']);
       $this->db->update('persona',$persona);

       $perrelacion=array('nPerRelEstado'=>$persona_natural['nPerRelEstado']);
       $this->db->where('nPersonaID',$persona_natural['nPersonaID']);
       $this->db->where( 'nPerRelTipo',$persona_natural['nPerRelTipo']);  
       $this->db->update('perrelacion',$perrelacion);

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
  function ListNatural($nPerRelTipo){
    $this->db->select('p.nPersonaID,p.cPerDocNro,CONCAT(p.cPerNombre," ",p.cPerApellido) as cPerFullName
     FROM persona p');
    $this->db->join('perrelacion pr','p.nPersonaID=pr.nPersonaID','inner');
    $this->db->where('pr.nPerRelTipo',$nPerRelTipo);
    $this->db->where('pr.nPerRelEstado','1');
    return $this->db->get()->result_array();
  }
  function ObjectNatural_By_cPerDocTipo_cPerDocNro($cPerDocTipo,$cPerDocNro){
      $this->db->select('p.nPersonaID,p.cPerDocNro,p.dPerFecNacimiento,p.cPerNombre,pn.cPerNatApePaterno,pn.cPerNatApeMaterno,IFNULL(pn.nPerNatEstadoCivil,0) AS nPerNatEstadoCivil,IFNULL(pn.nPerNatSexo,0) AS nPerNatSexo,p.cPerDireccion');
     $this->db->from('persona as p');
     $this->db->join('pernatural as pn','p.nPersonaID=pn.nPersonaID','inner');
     $this->db->where('p.cPerDocNro',$cPerDocNro);
     $this->db->where('p.cPerDocTipo',$cPerDocTipo);
     return $this->db->get()->row_array();
  }
  function ObjectNatural($nPersonaID,$nPerRelTipo){ 
     $this->db->select('p.nPersonaID,p.cPerDocNro,p.dPerFecNacimiento,p.cPerNombre,pn.cPerNatApePaterno,pn.cPerNatApeMaterno,IFNULL(pn.nPerNatEstadoCivil,0) AS nPerNatEstadoCivil,IFNULL(pn.nPerNatSexo,0) AS nPerNatSexo,pr.nPerRelEstado,p.cPerDireccion');  
     $this->db->from('persona as p');
     $this->db->join('pernatural as pn','p.nPersonaID=pn.nPersonaID','inner');
     $this->db->join('perrelacion as pr','p.nPersonaID=pr.nPersonaID AND pr.nPerRelTipo='.$nPerRelTipo.'','inner');
     $this->db->where('p.nPersonaID',$nPersonaID);
     return $this->db->get()->row_array();
  }
  function DatatableNaturalAll($nPerRelTipo,$cPerDocNro,$cPerFullName,$pagina_inicia, $total_paginas){
      $sql="SELECT p.nPersonaID,p.cPerApellido,p.cPerNombre,p.dPerFecNacimiento,p.cPerDocNro,IFNULL(sexo.cConDescripcion,'No especifica') AS cPerNatSexo,IFNULL(civil.cConDescripcion,'No especifica') AS cPerNatEstadoCivil,p.cPerDireccion,pr.nPerRelEstado FROM persona p 
          INNER JOIN pernatural pn ON p.nPersonaID=pn.nPersonaID 
          LEFT JOIN constante sexo ON pn.nPerNatSexo=sexo.nConValor AND sexo.nConCodigo=1001
          LEFT JOIN constante civil ON pn.nPerNatEstadoCivil=civil.nConValor AND civil.nConCodigo=1002
          INNER JOIN perrelacion pr ON p.nPersonaID=pr.nPersonaID AND pr.nPerRelTipo=$nPerRelTipo";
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