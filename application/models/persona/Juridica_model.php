<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Juridica_model extends CI_Model{
  function __construct(){
     parent::__construct();
  }
  private function fnstr_replace($cadena){
    return str_replace("'",'',$cadena);
  }
  function InsertJuridica($juridica){   
   $sql ="SELECT COUNT(nPersonaID) AS num_rows FROM persona WHERE
    cPerDocTipo=".$juridica['cPerDocTipo']." AND cPerDocNro='".$juridica['cPerDocNro']."'";     
   if($this->db->query($sql)->row()->num_rows > 0){
   if($juridica['nPersonaID']=='' || $juridica['nPersonaID']==0){
      return 'EXIST_NRODOC_PERSONA';
     } 
    $sql="SELECT COUNT(nPersonaID) AS num_rows FROM perrelacion WHERE nPersonaID='".$juridica['nPersonaID']."' AND nPerRelTipo=".$juridica['nPerRelTipo']."";
     if($this->db->query($sql)->row()->num_rows > 0){
            return 'EXIST_PERRELACION';
     }     
     $perrelacion=array(
          'nPersonaID' =>$juridica['nPersonaID'], 
          'nPerRelTipo' =>$juridica['nPerRelTipo'], 
          'nPerRelEstado' =>$juridica['nPerRelEstado'],
          'dUsuFechaRegister' =>$juridica['dUsuFechaRegister'],
          'nUsuCodigoRegister' =>$juridica['nUsuCodigoRegister']
          );       
      $this->db->insert('perrelacion',$perrelacion);

      $sql="SELECT COUNT(nPerJuridicaID) AS num_rows FROM perjuridica WHERE nPerJuridicaID='".$juridica['nPersonaID']."'";
       if($this->db->query($sql)->row()->num_rows > 0){
            $perjuridica=array(
            'nPerJurTipo'=>$juridica['nPerJurTipo'],
            'nPerJurEstado'=>$juridica['nPerJurEstado']
             );
         $this->db->where( 'nPerJuridicaID' , $juridica['nPersonaID']);
         $this->db->update('perjuridica',$perjuridica);
       }
      return $juridica['nPersonaID'];
   }
   else{
     $this->db->trans_start();
     try{
        $persona=array(
            'nPerTipo' =>2, //persona juridica
            'cPerApellido' =>$this->fnstr_replace($juridica['cPerApellido']), 
            'cPerNombre' =>$this->fnstr_replace($juridica['cPerNombre']), 
            'cPerDocTipo'=>$juridica['cPerDocTipo'], 
            'cPerDocNro' =>$juridica['cPerDocNro'], 
            'cPerDireccion' =>$this->fnstr_replace($juridica['cPerDireccion']), 
            'dPerFecNacimiento'=>$juridica['dPerFecNacimiento'],
            'cPerTipoTransaccion'=>$juridica['cPerTipoTransaccion'],
            'dUsuFechaRegister' =>$juridica['dUsuFechaRegister'],
            'nUsuCodigoRegister' =>$juridica['nUsuCodigoRegister']
            );       
         $this->db->insert('persona',$persona);
         $juridica['nPersonaID']=$this->db->insert_id();

         $perjuridica=array(
            'nPerJuridicaID' => $juridica['nPersonaID'],
            'nPerJurTipo' =>$juridica['nPerJurTipo'], 
            'nPerJurEstado' =>$juridica['nPerJurEstado']             
            );
         $this->db->insert('perjuridica',$perjuridica);

         $perrelacion=array(
             'nPersonaID'=>$juridica['nPersonaID'],
             'nPerRelTipo' =>$juridica['nPerRelTipo'], 
             'nPerRelEstado'=>$juridica['nPerRelEstado'],
             'dUsuFechaRegister'=>$juridica['dUsuFechaRegister'],
             'nUsuCodigoRegister'=>$juridica['nUsuCodigoRegister']);
         $this->db->insert('perrelacion',$perrelacion); 

         $this->db->trans_complete();
         if($this->db->trans_status()===TRUE){           
           $this->db->trans_commit();
           return $juridica['nPersonaID'];        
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

  function UpdateJuridica($juridica){   
     $sql ="SELECT COUNT(nPersonaID) AS num_rows FROM persona WHERE
    cPerDocTipo=".$juridica['cPerDocTipo']." AND cPerDocNro='".$juridica['cPerDocNro']."' AND nPersonaID<>".$juridica['nPersonaID']."";     
     if($this->db->query($sql)->row()->num_rows > 0){     
        return 'EXIST_NRODOC_DUPLICADO_PERSONA';
     }   
     $this->db->trans_start();
     try{
        $persona=array(             
            'cPerApellido' =>$this->fnstr_replace($juridica['cPerApellido']), 
            'cPerNombre' =>$this->fnstr_replace($juridica['cPerNombre']), 
            'cPerDocTipo'=>$juridica['cPerDocTipo'], 
            'cPerDocNro' =>$juridica['cPerDocNro'], 
            'cPerDireccion' =>$this->fnstr_replace($juridica['cPerDireccion']), 
            'dPerFecNacimiento'=>$juridica['dPerFecNacimiento'],
            'cPerTipoTransaccion'=>$juridica['cPerTipoTransaccion'],
            'dUsuFechaModify' =>$juridica['dUsuFechaRegister'],
            'nUsuCodigoModify' =>$juridica['nUsuCodigoRegister']
            );  
         $this->db->where('nPersonaID',$juridica['nPersonaID']);    
         $this->db->update('persona',$persona);

         $perjuridica=array(           
            'nPerJurTipo' =>$juridica['nPerJurTipo'], 
            'nPerJurEstado' =>$juridica['nPerJurEstado']             
             );
         $this->db->where( 'nPerJuridicaID' , $juridica['nPersonaID']);
         $this->db->update('perjuridica',$perjuridica);

        $perrelacion=array('nPerRelEstado'=>$juridica['nPerRelEstado']);
         $this->db->where('nPersonaID',$juridica['nPersonaID']);
         $this->db->where( 'nPerRelTipo',$juridica['nPerRelTipo']);  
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

  function ChangeEstadoJuridica($juridica){
    $this->db->trans_start();
    try{
      $persona=array(
         'cPerTipoTransaccion'=>$juridica['cPerTipoTransaccion'],
         'dUsuFechaModify'=>$juridica['dUsuFechaModify'],
         'nUsuCodigoModify'=>$juridica['nUsuCodigoModify']
        );
       $this->db->where('nPersonaID',$juridica['nPersonaID']);
       $this->db->update('persona',$persona);

       $perrelacion=array('nPerRelEstado'=>$juridica['nPerRelEstado']);
       $this->db->where('nPersonaID',$juridica['nPersonaID']);
       $this->db->where( 'nPerRelTipo',$juridica['nPerRelTipo']);  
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
  function ObjectJuridica_By_cPerDocTipo_cPerDocNro($cPerDocTipo,$cPerDocNro){
      $this->db->select('p.nPersonaID,p.cPerDocNro,p.dPerFecNacimiento,p.cPerNombre,p.cPerApellido,IFNULL(pj.nPerJurTipo,0) AS nPerJurTipo,IFNULL(pj.nPerJurEstado,0) AS nPerJurEstado,p.cPerDireccion');
     $this->db->from('persona as p');
     $this->db->join('perjuridica as pj','p.nPersonaID=pj.nPerJuridicaID','inner');
     $this->db->where('p.cPerDocNro',$cPerDocNro);
     $this->db->where('p.cPerDocTipo',$cPerDocTipo);
     return $this->db->get()->row_array();
  }
  function ObjectJuridica_By_nPersonaID_nPerRelTipo($nPersonaID,$nPerRelTipo){ 
     $this->db->select('p.nPersonaID,p.cPerDocNro,p.dPerFecNacimiento,p.cPerNombre,p.cPerApellido,IFNULL(pj.nPerJurTipo,0) AS nPerJurTipo,IFNULL(pj.nPerJurEstado,0) AS nPerJurEstado,pr.nPerRelEstado,p.cPerDireccion');  
     $this->db->from('persona as p');
     $this->db->join('perjuridica as pj','p.nPersonaID=pj.nPerJuridicaID','inner');
     $this->db->join('perrelacion as pr','p.nPersonaID=pr.nPersonaID AND pr.nPerRelTipo='.$nPerRelTipo.'','inner');
     $this->db->where('p.nPersonaID',$nPersonaID);
     return $this->db->get()->row_array();
  }
  function ObjectJuridicaBy_nPerRelTipo_cPerDocTipo_cPerDocNro($nPerRelTipo,$cPerDocTipo,$cPerDocNro){
    $this->db->select('p.nPersonaID,p.cPerApellido,(CASE WHEN p.cPerDocTipo=6 THEN "" ELSE p.cPerNombre END) AS cPerNombre,p.cPerDireccion');
    $this->db->from('persona p');
    $this->db->join('perrelacion pr','p.nPersonaID=pr.nPersonaID AND pr.nPerRelTipo='.$nPerRelTipo.'','inner');
     $this->db->where('p.cPerDocTipo',$cPerDocTipo);
     $this->db->where('p.cPerDocNro',$cPerDocNro);
     return $this->db->get()->row_array();
  }
  function DatatableJuridicaAll($nPerRelTipo,$cPerDocNro,$cPerFullName,$pagina_inicia, $total_paginas){
      $sql="SELECT p.nPersonaID,p.cPerApellido,p.cPerNombre,p.dPerFecNacimiento,p.cPerDocNro,IFNULL(tipo.cConDescripcion,'No especifica') AS cPerJurTipo,IFNULL(estado.cConDescripcion,'No especifica') AS cPerJurEstado,p.cPerDireccion,pr.nPerRelEstado FROM persona p 
          INNER JOIN perjuridica pj ON p.nPersonaID=pj.nPerJuridicaID 
          LEFT JOIN constante tipo ON pj.nPerJurTipo=tipo.nConValor AND tipo.nConCodigo=1030
          LEFT JOIN constante estado ON pj.nPerJurEstado=estado.nConValor AND estado.nConCodigo=1031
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