<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Pagina_model extends CI_Model{
  function __construct(){
     parent::__construct();
  }
  function InsertPagina($pagina){    
    $sql ="SELECT COUNT(nPaginaID) AS num_rows FROM pagina WHERE cPagUrl='$pagina[cPagUrl]' AND cPagUrl!='#'";     
    if($this->db->query($sql)->row()->num_rows > 0){
        return 'existe';
    }
    else{
       return $this->db->insert('pagina',$pagina);          
    }
  }
   function UpdatePagina($pagina,$nPagCodigo){     
    $sql ="SELECT COUNT(nPaginaID) AS num_rows FROM pagina WHERE cPagUrl='$pagina[cPagUrl]' AND cPagUrl!='#' AND nPaginaID<>$nPagCodigo";
    if($this->db->query($sql)->row()->num_rows > 0){
        return 'existe';
    }
    else{       
        $this->db->where('nPaginaID', $nPagCodigo);
        return $this->db->update('pagina',$pagina);          
    }
  }
  function ChangeEstadoPagina($pagina,$nPagCodigo){         
       $this->db->where('nPaginaID', $nPagCodigo);
      return $this->db->update('pagina',$pagina);
  }   
  function ListPaginaAll(){ 
      $this->db->select('nPaginaID AS nPagCodigo,cPagNombre,bPagEstado,nPagPadre,cPagUrl'); 
      $this->db->order_by('nPagPadre,nPagOrden ASC');
     return $this->db->get('pagina')->result_array();
  }
  function ObjectPagina($nPagCodigo){ 
     $this->db->select('nPaginaID AS nPagCodigo,cPagNombre,bPagEstado,nPagPadre,cPagUrl,nPagOrden,cPagDescripcion');  
     $this->db->where('nPaginaID',$nPagCodigo);
     return $this->db->get('pagina')->row_array();
  }
}