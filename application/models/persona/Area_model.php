<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Area_model extends CI_Model{
  function __construct(){
     parent::__construct();
  }
  function InsertArea($area){   
    $sql ="SELECT COUNT(nAreaID) AS num_rows FROM area WHERE cAreaNombre='$area[cAreaNombre]'";    
    if($this->db->query($sql)->row()->num_rows > 0){
        return 'ExistcAreaNombre';
    }
    $sql ="SELECT COUNT(nAreaID) AS num_rows FROM area WHERE cAreaAbreviacion='$area[cAreaAbreviacion]'";  
     if($this->db->query($sql)->row()->num_rows > 0){
        return 'ExistcAreaAbreviacion';
    } 
    return $this->db->insert('area',$area);
  }
  function UpdateArea($area,$nAreaCodigo){     
    $sql ="SELECT COUNT(nAreaID) AS num_rows FROM area WHERE cAreaNombre='$area[cAreaNombre]' AND nAreaID<>$nAreaCodigo";
    if($this->db->query($sql)->row()->num_rows > 0){
       return 'ExistcAreaNombre';
    }
    $sql ="SELECT COUNT(nAreaID) AS num_rows FROM area WHERE cAreaAbreviacion='$area[cAreaAbreviacion]' AND nAreaID<>$nAreaCodigo";
    if($this->db->query($sql)->row()->num_rows > 0){
       return 'ExistcAreaAbreviacion';
    }    
    $this->db->where('nAreaID', $nAreaCodigo);
    return $this->db->update('area',$area);
  }
  function ChangeEstadoArea($area,$nAreaCodigo){         
       $this->db->where('nAreaID', $nAreaCodigo);
      return $this->db->update('area',$area);
  }
  function DatatableAreaAll($cAreaNombre,$pagina_inicia, $total_paginas){
      $sql="SELECT a.nAreaID,a.cAreaNombre,a.cAreaAbreviacion,a.bAreaEstado,DATE_FORMAT(a.dUsuFechaRegister,'%d-%m-%Y %H:%i:%s') AS dUsuFechaRegister from area a WHERE cAreaNombre Like '$cAreaNombre%'"; 
      $num_rows=$this->db->query($sql)->num_rows();
      $sql.=" limit $pagina_inicia,$total_paginas";         
      $result_array = array('num_rows' =>$num_rows ,'result_array'=> $this->db->query($sql)->result_array());
      return $result_array;         
  }
  function ListArea(){
     $this->db->select('nAreaID,cAreaNombre');
     $this->db->where('bAreaEstado',1);
     return $this->db->get('area')->result_array();
  }
}