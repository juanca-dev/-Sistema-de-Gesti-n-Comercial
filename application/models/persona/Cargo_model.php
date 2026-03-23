<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Cargo_model extends CI_Model{
  function __construct(){
     parent::__construct();
  }
  function InsertCargo($cargo){   
    $sql ="SELECT COUNT(nCargoID) AS num_rows FROM cargo WHERE cCargoNombre='$cargo[cCargoNombre]'";    
    if($this->db->query($sql)->row()->num_rows > 0){
        return 'existe';
    }
    else{
       return $this->db->insert('cargo',$cargo);          
    }
  }
  function UpdateCargo($cargo,$nCargoID){     
    $sql ="SELECT COUNT(nCargoID) AS num_rows FROM cargo WHERE cCargoNombre='$cargo[cCargoNombre]' AND nCargoID<>$nCargoID";
    if($this->db->query($sql)->row()->num_rows > 0){
        return 'existe';
    }
    else{       
        $this->db->where('nCargoID', $nCargoID);
        return $this->db->update('cargo',$cargo);          
    }
  }
  function ChangeEstadoCargo($cargo,$nCargoID){         
       $this->db->where('nCargoID', $nCargoID);
      return $this->db->update('cargo',$cargo);
  }
  function DatatableCargoAll($cCargoNombre,$pagina_inicia, $total_paginas){
      $sql="SELECT nCargoID,cCargoNombre,bCargoEstado,DATE_FORMAT(dUsuFechaRegister,'%d-%m-%Y %H:%i:%s') AS dUsuFechaRegister from cargo WHERE cCargoNombre Like '$cCargoNombre%'"; 
      $num_rows=$this->db->query($sql)->num_rows();
      $sql.=" limit $pagina_inicia,$total_paginas";         
      $result_array = array('num_rows' =>$num_rows ,'result_array'=> $this->db->query($sql)->result_array());
      return $result_array;         
  }
  function ListCargo(){
     $this->db->select('nCargoID,cCargoNombre');
     $this->db->where('bCargoEstado',1);
     return $this->db->get('cargo')->result_array();
  }
}