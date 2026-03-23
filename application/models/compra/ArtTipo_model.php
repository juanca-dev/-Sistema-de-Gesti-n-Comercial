<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class ArtTipo_model extends CI_Model{
  function __construct(){
     parent::__construct();
  }
  function ListTipo(){
    $this->db->select('tip.nTipoID,tip.cTipoNombre');     
    $this->db->where('tip.nTipoEstado',1);
    return $this->db->get('arttipo tip')->result_array();
  } 
}
?>