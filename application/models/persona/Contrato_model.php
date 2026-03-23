<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Contrato_model extends CI_Model{
  function __construct(){
     parent::__construct();
  }
  function InsertContrato($contrato){   	 
  	   $percontrato=array(
	  	  'nPersonaID'=>$contrato['nPersonaID'],
	  	  'nAreaID'=>$contrato['nAreaID'],
	  	  'nCargoID'=>$contrato['nCargoID'],
	  	  'dPerConFecIngreso'=>$contrato['dPerConFecIngreso'],
	  	  'dPerConFecTermino'=>$contrato['dPerConFecTermino'],
	  	  'nPerConEstado'=>$contrato['nPerConEstado'],
	  	  'dUsuFechaRegister'=>$contrato['dUsuFechaRegister'],
	  	  'nUsuCodigoRegister'=>$contrato['nUsuCodigoRegister']
     	 );
       return $this->db->insert('percontrato',$percontrato);
  }
    function UpdateContrato($contrato){      
       $percontrato=array(
        'nPersonaID'=>$contrato['nPersonaID'],
        'nAreaID'=>$contrato['nAreaID'],
        'nCargoID'=>$contrato['nCargoID'],
        'dPerConFecIngreso'=>$contrato['dPerConFecIngreso'],
        'dPerConFecTermino'=>$contrato['dPerConFecTermino'],
        'nPerConEstado'=>$contrato['nPerConEstado'],
        'cPerConTipoTransaccion'=>'MODIFICO',
        'dUsuFechaModify'=>$contrato['dUsuFechaRegister'],
        'nUsuCodigoModify'=>$contrato['nUsuCodigoRegister']
       );
       $this->db->where('nPerContratoID',$contrato['nPerContratoID']);
       return $this->db->update('percontrato',$percontrato);
  }
  function ChangeEstadoContrato($contrato){ 
        $percontrato=array( 
        'cPerConTipoTransaccion'=>$contrato['cPerConTipoTransaccion'], 
        'dPerConFecTermino'=>$contrato['dPerConFecTermino'],
        'nPerConEstado'=>$contrato['nPerConEstado'],
        'dUsuFechaModify'=>$contrato['dUsuFechaModify'],
        'nUsuCodigoModify'=>$contrato['nUsuCodigoModify']
       );        
       $this->db->where('nPerContratoID', $contrato['nPerContratoID']);
      return $this->db->update('percontrato',$percontrato);
  }
  function ObjectContratoByID($nPerContratoID){
     $this->db->select('pc.nPerContratoID,pc.nPersonaID,pc.nAreaID,pc.nCargoID,pc.dPerConFecIngreso,pc.dPerConFecTermino,pc.nPerConEstado');
     $this->db->where('pc.nPerContratoID',$nPerContratoID);
     return $this->db->get('percontrato pc')->row_array();
  }
  function DatatableContratoAll($nPersonaID,$pagina_inicia,$total_paginas){
      $sql="SELECT pc.nPerContratoID,
      (select max(nPerContratoID) FROM percontrato prmax where prmax.nPersonaID=pc.nPersonaID) as nPerContratoIDMax,
      a.cAreaNombre,c.cCargoNombre,
       pc.dPerConFecIngreso,pc.dPerConFecTermino,pc.nPerConEstado
       FROM percontrato pc 
       INNER JOIN area a ON pc.nAreaID=a.nAreaID 
       INNER JOIN cargo c ON pc.nCargoID=c.nCargoID
       WHERE pc.nPersonaID='$nPersonaID' ORDER BY pc.nPerContratoID DESC";
      $num_rows=$this->db->query($sql)->num_rows();
      $sql.=" limit $pagina_inicia,$total_paginas";         
      $result_array = array('num_rows' =>$num_rows ,'result_array'=> $this->db->query($sql)->result_array());
      return $result_array;   
  }
}
?>