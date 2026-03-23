<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class VenSerie_model extends CI_Model{
  function __construct(){
     parent::__construct();
  }
  function InsertSerie($serie){     
   $sql ="SELECT COUNT(nVenSerieID) AS num_rows FROM venserie WHERE cVenSerieNumero='$serie[cVenSerieNumero]' AND nTipoComprobanteID='$serie[nTipoComprobanteID]'";
    if($this->db->query($sql)->row()->num_rows > 0){
        return 'existe';
    }
    else{
    	$array=array('nTipoEmisionID'=>$serie['nTipoEmisionID'],
          'nTipoComprobanteID'=>$serie['nTipoComprobanteID'],
    	  'cVenSerieNumero'=>$serie['cVenSerieNumero'],
          'nVenSerieInicia'=>$serie['nVenSerieInicia'],
          'nVenSerieCorrelativo'=>$serie['nVenSerieCorrelativo'],
          'cVenSerieFormatoCorrelativo'=>$serie['cVenSerieFormatoCorrelativo'],
          'nVenSerieTermina'=>$serie['nVenSerieTermina'],
          'nVenSerieEstado'=>$serie['bVenSerieEstado'],
          'dUsuFechaRegister'=>$serie['dUsuFechaRegister'],
          'nUsuCodigoRegister'=>$serie['nUsuCodigoRegister']           
    	 );
       return $this->db->insert('venserie',$array);          
    }
  }
  function UpdateSerie($serie){     
    $sql ="SELECT COUNT(nVenSerieID) AS num_rows FROM venserie WHERE cVenSerieNumero='$serie[cVenSerieNumero]' AND nTipoComprobanteID='$serie[nTipoComprobanteID]' AND nVenSerieID<>'$serie[nVenSerieID]'";
    if($this->db->query($sql)->row()->num_rows > 0){
        return 'existe';
    }
    else{
    	 $array=array('nTipoEmisionID'=>$serie['nTipoEmisionID'],
          'nTipoComprobanteID'=>$serie['nTipoComprobanteID'],
    	    'cVenSerieNumero'=>$serie['cVenSerieNumero'],
          'nVenSerieInicia'=>$serie['nVenSerieInicia'],
          'nVenSerieCorrelativo'=>$serie['nVenSerieCorrelativo'],
          'cVenSerieFormatoCorrelativo'=>$serie['cVenSerieFormatoCorrelativo'],
          'nVenSerieTermina'=>$serie['nVenSerieTermina'],
          'nVenSerieEstado'=>$serie['bVenSerieEstado'],
          'dUsuFechaModify'=>$serie['dUsuFechaModify'],
          'nUsuCodigoModify'=>$serie['nUsuCodigoModify'],
          'cVenSerieTipoTransaccion'=>$serie['cVenSerieTipoTransaccion']
    	 );
        $this->db->where('nVenSerieID', $serie['nVenSerieID']);
        return $this->db->update('venserie',$array);          
    }
  }
  function ChangeStateSerie($serie){
      $this->db->where('nVenSerieID',$serie['nVenSerieID']);
      return $this->db->update('venserie',$serie);
  }
  function DatatableSerieAll($nVenSerieTipoComprobante,$cVenSerieNumero,$pagina_inicia, $total_paginas){
      $sql="SELECT ser.nVenSerieID,ser.nTipoEmisionID,ser.nTipoComprobanteID,tipo.cConDescripcion AS 'cVenSerieTipoComproante',ser.cVenSerieNumero,ser.nVenSerieInicia,ser.nVenSerieCorrelativo,ser.cVenSerieFormatoCorrelativo,ser.nVenSerieTermina,ser.nVenSerieEstado as bVenSerieEstado 
       from venserie ser
       INNER JOIN constante tipo ON ser.nTipoComprobanteID=tipo.nConValor AND tipo.nConCodigo=1043 
       WHERE (ser.nTipoComprobanteID='$nVenSerieTipoComprobante' OR '$nVenSerieTipoComprobante'=0) AND ser.cVenSerieNumero Like '$cVenSerieNumero%'"; 
      $num_rows=$this->db->query($sql)->num_rows();
      $sql.=" limit $pagina_inicia,$total_paginas";         
      $result_array = array('num_rows' =>$num_rows ,'result_array'=> $this->db->query($sql)->result_array());
      return $result_array;         
  }
 }
 ?>