<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class VenCajaApertura_model extends CI_Model{
  function __construct(){
     parent::__construct();
  }  

  function ListVenCajaAperSerieByEmitir($nEstablecimientoID,$cTipoComprobanteIDs,$nPersonaID,$nTipoEmisionID){
  	 $this->db->select('serie.nVenSerieID,caja.nVenCajaID,caja.cVenCajKeyCode,serie.nTipoEmisionID,serie.nTipoComprobanteID,serie.cVenSerieNumero,(serie.nVenSerieCorrelativo) AS cVenSerieLastCorrelativo');
     $this->db->from('vencaja caja');    
     $this->db->join('vencajaserie cajaserie','caja.nVenCajaID=cajaserie.nVenCajaID AND cajaserie.nVenCajSerieEstado=1','inner');  
     $this->db->join('venserie serie','cajaserie.nVenSerieID=serie.nVenSerieID AND serie.nVenSerieEstado=1','inner');
     $this->db->join('vencajauser cajauser','caja.nVenCajaID=cajauser.nVenCajaID AND cajauser.nVenCajUserEstado=1','inner');
     $this->db->where('caja.nEstablecimientoID',$nEstablecimientoID);   
     $this->db->where('cajauser.nPersonaID',$nPersonaID);
     $this->db->where('caja.nVenCajEstado',1);
     $this->db->where_in('serie.nTipoComprobanteID',explode(',',$cTipoComprobanteIDs));
     $this->db->where('serie.nTipoEmisionID',$nTipoEmisionID)->or_where('serie.nTipoComprobanteID',101);
    
     return $this->db->get()->result_array();   
  }
 }
 ?>
