<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Login_model extends CI_Model {
	 function __construct(){
  		parent::__construct();
   }
   function IniciarSesion($cUsuUsuario,$cUsuClave){
     $sql="select u.nUsuarioID AS nUsuCodigo,u.cUsuUsuario,p.cPerNombre,p.cPerApellido,pc.nAreaID,a.cAreaAbreviacion,a.cAreaNombre
           from persona p
           inner join usuario u on p.nPersonaID=u.nUsuarioID  
           inner join percontrato pc on p.nPersonaID=pc.nPersonaID   
           inner join area a on pc.nAreaID=a.nAreaID               
           where u.cUsuUsuario='$cUsuUsuario' and u.cUsuClave='$cUsuClave' 
           and bUsuEstado=1 
           and pc.nPerContratoID IN(select MAX(pcMax.nPerContratoID) from percontrato pcMax WHERE pcMax.nPersonaID=pc.nPersonaID)";
     return $this->db->query($sql)->row();
  }
  function ListPermisoPorUsuario($nUsuCodigo){     
      $sql="select pag.nPaginaID AS nPagCodigo,pag.cPagNombre,pag.cPagUrl,pag.nPagPadre
            from pagina pag inner join permiso perm on pag.nPaginaID=perm.nPaginaID 
            where perm.nUsuarioID='$nUsuCodigo' and pag.bPagEstado=1 order by pag.nPagPadre,pag.nPagOrden ";
      $result=$this->db->query($sql);    
       return  $result->result_array();
    }  
}
?>