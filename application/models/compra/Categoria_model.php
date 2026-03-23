<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Categoria_model extends CI_Model{
  function __construct(){
     parent::__construct();
  }
  function ListCategoria(){
    $this->db->select('cat.nCategoriaID,cat.cCatNombre');     
    $this->db->where('nCatEstado',1);
    return $this->db->get('artcategoria cat')->result_array();
  } 
}
?>