<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class ArtPresentacion_model extends CI_Model{
  function __construct(){
     parent::__construct();
  }
  function ListArtPresentacionByID($nMasterID){
    $this->db->select('artpres.nMasPresentacionID,unid.cUnidMedNombre,artpres.cMasPresAbreviacion,artpres.nMasPresEquivalencia,artpres.bMasPresDefecto,IFNULL(artpres.cMasPresCodigoBarra,"") AS cMasPresCodigoBarra,artpres.nMasPresEstado,artprec.nArtMasPreVenta');
    $this->db->join('artunidadmedida unid','unid.nUnidadMedidaId=artpres.nUnidadMedidaId','inner');
    $this->db->join('artmasprecio artprec','artpres.nMasPresentacionID=artprec.nMasPresentacionID','inner');     
    $this->db->where('artpres.nMasterID',$nMasterID);
    $this->db->order_by('artpres.nMasPresentacionID ASC');
    return $this->db->get('artmaspresentacion artpres')->result_array();
  } 
  function InsterArtPresentacion($artpresentacion){
  	$sql ="SELECT COUNT(artpres.nMasterID) AS num_rows FROM artmaspresentacion artpres WHERE artpres.cMasPresAbreviacion='$artpresentacion[cMasPresAbreviacion]' AND artpres.nMasterID=$artpresentacion[nMasterID]";    
    if($this->db->query($sql)->row()->num_rows > 0){
        return 'ExistcMasPresAbreviacion';
    }
  	else{ 
        $this->db->trans_start();     
        try{
        $artmaspresentacion= array( 
             'nMasterID'=>$artpresentacion['nMasterID'],
             'nUnidadMedidaID'=>$artpresentacion['nUnidadMedidaID'],         
             'cMasPresAbreviacion'=>$artpresentacion['cMasPresAbreviacion'],
             'nMasPresEquivalencia'=>$artpresentacion['nMasPresEquivalencia'],
             'cMasPresCodigoBarra'=>$artpresentacion['cMasPresCodigoBarra']=='' ? NULL : $artpresentacion['cMasPresCodigoBarra'],
             'nMasPresEstado'=>$artpresentacion['nMasPresEstado'],
             'bMasPresDefecto'=>$artpresentacion['bMasPresDefecto'],
             'dUsuFechaModify'=>$artpresentacion['dUsuFechaRegister'],
             'nUsuCodigoModify'=>$artpresentacion['nUsuCodigoRegister'],
             'cMasPresTransaccion'=>$artpresentacion['cMasPresTransaccion']
           );
        $this->db->insert('artmaspresentacion',$artmaspresentacion);
        $artmaspresentacion['nMasPresentacionID']=$this->db->insert_id();

        $artmasprecio=array(
             'nEstablecimientoID'=>$artpresentacion['nEstablecimientoID'],
             'nMasPresentacionID'=>$artmaspresentacion['nMasPresentacionID'],             
             'nArtMasPreVenta'=>$artpresentacion['nArtMasPreVenta'],
             'nArtMasPreEstado'=>$artpresentacion['nMasPresEstado'],
             'dUsuFechaRegister'=>$artpresentacion['dUsuFechaRegister'],
             'nUsuCodigoRegister'=>$artpresentacion['nUsuCodigoRegister'],
             'cArtMasPreTransaccion'=>$artpresentacion['cMasPresTransaccion']
           );
        $this->db->insert('artmasprecio',$artmasprecio);
        $artmasprecio['nArtMasPrecioID']=$this->db->insert_id();

         $this->db->trans_complete();
         if($this->db->trans_status()===TRUE){           
             $this->db->trans_commit();
             return $artmasprecio['nArtMasPrecioID'];        
         }
         else{
            $this->db->trans_rollback();
             return 'ERROR';        
         }
        }
        catch(exception $ex){
           $this->db->trans_rollback();
            return 'ERROR_EXCEPTION';
        } 
	  }
  }
   function UpdateArtPresentacion($artpresentacion){
  	$sql ="SELECT COUNT(artpres.nMasterID) AS num_rows FROM artmaspresentacion artpres WHERE artpres.cMasPresAbreviacion='$artpresentacion[cMasPresAbreviacion]' AND artpres.nMasterID=$artpresentacion[nMasterID] AND artpres.nMasPresentacionID<>$artpresentacion[nMasPresentacionID]";    
    if($this->db->query($sql)->row()->num_rows > 0){
        return 'ExistcMasPresAbreviacion';
    }
  	else{ 
        $this->db->trans_start();     
        try{
        $artmaspresentacion= array( 
             'nUnidadMedidaID'=>$artpresentacion['nUnidadMedidaID'],         
             'cMasPresAbreviacion'=>$artpresentacion['cMasPresAbreviacion'],
             'nMasPresEquivalencia'=>$artpresentacion['nMasPresEquivalencia'],
             'cMasPresCodigoBarra'=>$artpresentacion['cMasPresCodigoBarra']=='' ? NULL : $artpresentacion['cMasPresCodigoBarra'], 
             'dUsuFechaModify'=>$artpresentacion['dUsuFechaModify'],
             'nUsuCodigoModify'=>$artpresentacion['nUsuCodigoModify'],
             'cMasPresTransaccion'=>$artpresentacion['cMasPresTransaccion']
           );
        $this->db->where('nMasPresentacionID',$artpresentacion['nMasPresentacionID']);   
        $this->db->update('artmaspresentacion',$artmaspresentacion); 

        $artmasprecio=array(
             'nEstablecimientoID'=>$artpresentacion['nEstablecimientoID'],
             'nMasPresentacionID'=>$artpresentacion['nMasPresentacionID'],             
             'nArtMasPreVenta'=>$artpresentacion['nArtMasPreVenta'], 
             'dUsuFechaModify'=>$artpresentacion['dUsuFechaModify'],
             'nUsuCodigoModify'=>$artpresentacion['nUsuCodigoModify'],
             'cArtMasPreTransaccion'=>$artpresentacion['cMasPresTransaccion']
           );
        $this->db->where('nArtMasPrecioID',$artpresentacion['nArtMasPrecioID']);
        $this->db->update('artmasprecio',$artmasprecio); 

         $this->db->trans_complete();
         if($this->db->trans_status()===TRUE){           
             $this->db->trans_commit();
             return $artpresentacion['nArtMasPrecioID'];        
         }
         else{
            $this->db->trans_rollback();
             return 'ERROR';        
         }
        }
        catch(exception $ex){
           $this->db->trans_rollback();
            return 'ERROR_EXCEPTION';
        }  
	  }
  }
  function ObjectArtPresentacionByID($nMasPresentacionID){ 
     $this->db->select('artpres.nMasPresentacionID,artpres.nMasterID,artpres.nUnidadMedidaID,artpres.cMasPresAbreviacion,artpres.nMasPresEquivalencia,artpres.cMasPresCodigoBarra,artprec.nArtMasPrecioID,artprec.nArtMasPreVenta');  
     $this->db->from('artmaspresentacion artpres');
     $this->db->join('artmasprecio artprec','artpres.nMasPresentacionID=artprec.nMasPresentacionID','inner');
     $this->db->where('artpres.nMasPresentacionID',$nMasPresentacionID);
     return $this->db->get()->row_array();
  }
  function ChangeEstadoArtPresentacion($artpresentacion,$nMasPresentacionID){         
     $this->db->where('nMasPresentacionID', $nMasPresentacionID);
     return $this->db->update('artmaspresentacion',$artpresentacion);
  }
  function ChangeDefectoArtPresentacion($artpresentacion,$nMasPresentacionID){       
     $this->db->where('nMasterID', $artpresentacion['nMasterID']);     
     $this->db->update('artmaspresentacion',array('bMasPresDefecto'=>0));

     $this->db->where('nMasPresentacionID', $nMasPresentacionID);      
     return $this->db->update('artmaspresentacion',$artpresentacion);   
  }
}
?>