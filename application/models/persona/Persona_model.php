<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Persona_model extends CI_Model{
  function __construct(){
     parent::__construct();
  }

  function ObjectPersonaBy_nPerRelTipo_cPerDocTipo_cPerDocNro($nPerRelTipo,$cPerDocTipo,$cPerDocNro){
    $this->db->select('p.nPersonaID,p.cPerApellido,(CASE WHEN p.cPerDocTipo=6 THEN "" ELSE p.cPerNombre END) AS cPerNombre,p.cPerDireccion');
    $this->db->from('persona p');
    $this->db->join('perrelacion pr','p.nPersonaID=pr.nPersonaID AND pr.nPerRelTipo='.$nPerRelTipo.'','inner');
     $this->db->where('p.cPerDocTipo',$cPerDocTipo);
     $this->db->where('p.cPerDocNro',$cPerDocNro);
     return $this->db->get()->row_array();
  }
  function ListPersonaBy_nPerRelTipo_cPerDocTipo_cPerDocNro($nPerRelTipo,$cPerDocTipo,$cPerDocNro){
    $this->db->select('p.nPersonaID,p.cPerDocNro,p.cPerApellido,(CASE WHEN p.cPerDocTipo=6 THEN "" ELSE p.cPerNombre END) AS cPerNombre,p.cPerDireccion');
    $this->db->from('persona p');
    $this->db->join('perrelacion pr','p.nPersonaID=pr.nPersonaID AND pr.nPerRelTipo='.$nPerRelTipo.'','inner');
     $this->db->where('p.cPerDocTipo',$cPerDocTipo);
     $this->db->like('p.cPerDocNro',$cPerDocNro);
     $this->db->limit(200);
     return $this->db->get()->result_array();
  }
  function ListPersonaBy_nPerRelTipo_cPerDocTipo_cPerFullName($nPerRelTipo,$cPerDocTipo,$cPerFullName){
    $this->db->select('p.nPersonaID,p.cPerDocNro,p.cPerApellido,(CASE WHEN p.cPerDocTipo=6 THEN "" ELSE p.cPerNombre END) AS cPerNombre,p.cPerDireccion');
    $this->db->from('persona p');
    $this->db->join('perrelacion pr','p.nPersonaID=pr.nPersonaID AND pr.nPerRelTipo='.$nPerRelTipo.'','inner');
     $this->db->where('p.cPerDocTipo',$cPerDocTipo);
     $this->db->like('CONCAT(p.cPerApellido," ",p.cPerNombre)',$cPerFullName);
     $this->db->limit(200);
     return $this->db->get()->result_array();
  }
}
?>