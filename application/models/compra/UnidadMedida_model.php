<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class UnidadMedida_model extends CI_Model{
  function __construct(){
     parent::__construct();
  }
  function ListUnidadMedida(){
    $this->db->select('unid.nUnidadMedidaID,unid.cUnidMedAbreviacion,unid.cUnidMedNombre');     
    $this->db->where('nUnidMedEstado',1);
    return $this->db->get('artunidadmedida unid')->result_array();
  } 
}
?>