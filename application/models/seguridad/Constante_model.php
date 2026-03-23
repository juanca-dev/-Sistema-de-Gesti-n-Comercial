<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Constante_model extends CI_Model{
  function __construct(){
     parent::__construct();
  }
  function ListConstante_By_nConCodigo($nConCodigo){
     $this->db->select('nConValor,cConAbreviacion,cConDescripcion');
     $this->db->where('nConCodigo',$nConCodigo);
     $this->db->where('nConValor!=',0);
     $this->db->where('nConEstado',1);
    return $this->db->get('constante')->result_array();
  }  
  function InsertConstante($constante){     
    $sql ="SELECT COUNT(nConValor) AS num_rows FROM constante WHERE nConCodigo=$constante[nConCodigo] AND nConValor=$constante[nConValor]";
    if($this->db->query($sql)->row()->num_rows > 0){
        return 'ExistValor';
    }
    else{  
        return $this->db->insert('constante',
          array(
          'nConCodigo'=>$constante['nConCodigo'],
          'nConValor'=>$constante['nConValor'],
          'cConAbreviacion'=>$constante['cConAbreviacion'],
          'cConDescripcion'=>$constante['cConDescripcion'],
          'nConEstado'=>$constante['nConEstado'],
          'dConFecRegistro'=>$constante['dConFecRegistro']
        ));          
    }
  }
  function UpdateConstante($constante){     
    $sql ="SELECT COUNT(nConValor) AS num_rows FROM constante WHERE nConCodigo=$constante[nConCodigo] AND cConDescripcion='$constante[cConDescripcion]' AND nConValor<>$constante[nConValor]";
    if($this->db->query($sql)->row()->num_rows > 0){
        return 'ExistDescripcion';
    }
    else{ 
        $this->db->where('nConValor',$constante['nConValor']);
        $this->db->where('nConCodigo',$constante['nConCodigo']);
        return $this->db->update('constante',
          array(
          'cConAbreviacion'=>$constante['cConAbreviacion'],
          'cConDescripcion'=>$constante['cConDescripcion'],
          'nConEstado'=>$constante['nConEstado'],
          'dConFecRegistro'=>$constante['dConFecRegistro']
        ));          
    }
  }
  function ChangeEstadoConstante($constante){
      $this->db->where('nConValor',$constante['nConValor']);
      $this->db->where('nConCodigo',$constante['nConCodigo']);
      return $this->db->update('constante',array( 
        'nConEstado'=>$constante['nConEstado'],
        'dConFecRegistro'=>$constante['dConFecRegistro']
       ));
  }  
  function ObjectConstanteByCodigoAndValor($nConCodigo,$nConValor){
     $this->db->select('c.nConCodigo,c.nConValor,c.cConAbreviacion,c.cConDescripcion,c.nConEstado');
     $this->db->where('c.nConCodigo',$nConCodigo);
     $this->db->where('c.nConValor',$nConValor);
     return $this->db->get('constante c')->row_array();
  }
  function DatatableConstanteAll($nConValor,$pagina_inicia, $total_paginas){
      $sql="SELECT c.nConCodigo,c.nConValor,c.cConAbreviacion,c.cConDescripcion,c.nConEstado ,DATE_FORMAT(c.dConFecRegistro,'%d-%m-%Y %H:%i:%s') AS dConFecRegistro from constante c WHERE c.nConCodigo=$nConValor AND c.nConValor!=0"; 
      $num_rows=$this->db->query($sql)->num_rows();
      $sql.=" limit $pagina_inicia,$total_paginas";         
      $result_array = array('num_rows' =>$num_rows ,'result_array'=> $this->db->query($sql)->result_array());
      return $result_array;         
 }
}
?>