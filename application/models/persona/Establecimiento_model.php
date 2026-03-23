<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Establecimiento_model extends CI_Model{
  function __construct(){
     parent::__construct();
  }
  function ListEstablecimiento(){
    $this->db->select('est.nEstablecimientoID,est.cEstKeyCode,est.cEstNombre');     
    $this->db->where('est.nEstEstado',1);
    return $this->db->get('establecimiento est')->result_array();
  } 
}
?>