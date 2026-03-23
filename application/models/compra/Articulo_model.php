<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Articulo_model extends CI_Model{
  function __construct(){
     parent::__construct();
  }
  function InsertTransArticulo($article){    
    $sql ="SELECT COUNT(nMasterID) AS num_rows FROM artmaster WHERE cMasNombre='$article[cMasNombre]'";    
    if($this->db->query($sql)->row()->num_rows > 0){
        return 'ExistcMasNombre';
    }
    else{
       $this->db->trans_start();       
    	try{
    		$articulo= array(
          'nTipoID'=>$article['nTipoID'],
          'nCategoriaID'=>$article['nCategoriaID'],
    		 	'cMasNombre' =>$article['cMasNombre'], 
          'cArtUNSPSCCodigo'=>$article['cArtUNSPSCCodigo']=='' ? NULL: $article['cArtUNSPSCCodigo'],  		  
    		 	'nMasEstado'=>$article['nMasEstado'],
    		 	'dUsuFechaRegister'=>$article['dUsuFechaRegister'],
    		 	'nUsuCodigoRegister'=>$article['nUsuCodigoRegister'],
    		 	'cMasTipoTransaccion'=>$article['cMasTipoTransaccion']
    		 );
	         $this->db->insert('artmaster',$articulo);  
	         $articulo['nMasterID']=$this->db->insert_id();

	         $artmaspresentacion= array(
	         	'nMasterID' =>$articulo['nMasterID'],
	          'nUnidadMedidaID'=>$article['nUnidadMedidaID'],
	          'cMasPresAbreviacion'=>$article['cMasPresAbreviacion'],
		        'nMasPresEquivalencia'=>$article['nMasPresEquivalencia'],
            'cMasPresCodigoBarra'=>$article['cMasPresCodigoBarra']=='' ? NULL : $article['cMasPresCodigoBarra'],
		        'nMasPresEstado'=>$article['nMasEstado'],
		        'bMasPresDefecto'=>1,
		        'dUsuFechaRegister'=>$article['dUsuFechaRegister'],
		        'nUsuCodigoRegister'=>$article['nUsuCodigoRegister'],
		        'cMasPresTransaccion'=>$article['cMasTipoTransaccion']
	         );
	         $this->db->insert('artmaspresentacion',$artmaspresentacion);
           $artmaspresentacion['nMasPresentacionID']=$this->db->insert_id();

           $artmasprecio=array(
             'nEstablecimientoID'=>$article['nEstablecimientoID'],
             'nMasPresentacionID'=>$artmaspresentacion['nMasPresentacionID'],             
             'nArtMasPreVenta'=>$article['nArtMasPreVenta'],
             'nArtMasPreEstado'=>$article['nMasEstado'],
             'dUsuFechaRegister'=>$article['dUsuFechaRegister'],
             'nUsuCodigoRegister'=>$article['nUsuCodigoRegister'],
             'cArtMasPreTransaccion'=>$article['cMasTipoTransaccion']
           );
           $this->db->insert('artmasprecio',$artmasprecio);
           $artmasprecio['nArtMasPrecioID']=$this->db->insert_id();

           $artmasstock=array(
             'nEstablecimientoID'=>$article['nEstablecimientoID'],
             'nMasterID'=>$articulo['nMasterID'],
             'nTipoMonedaID'=>$article['nTipoMonedaID'],
             'bArtMasStockIgv'=>$article['bArtMasStockIgv'],
             'bArtMasStockIsc'=>$article['bArtMasStockIsc'],
             'bArtMasStockAfecto'=>$article['bArtMasStockAfecto'],
             'nArtMasStockIni'=>($article['nArtMasStockIni']=='' || $article['nArtMasStockIni']==0) ? NULL :$article['nArtMasStockIni'],
             'nArtMasStockMin'=>($article['nArtMasStockMin']=='' || $article['nArtMasStockMin']==0) ? NULL :$article['nArtMasStockMin'],
             'nArtMasStockMax'=>($article['nArtMasStockMax']=='' || $article['nArtMasStockMax']==0) ? NULL : $article['nArtMasStockMax'],
              'dUsuFechaRegister'=>$article['dUsuFechaRegister'],
             'nUsuCodigoRegister'=>$article['nUsuCodigoRegister'],
             'cArtMasStockTransaccion'=>$article['cMasTipoTransaccion']
           );
           $this->db->insert('artmasstock',$artmasstock); 

		     $this->db->trans_complete();
		     if($this->db->trans_status()===TRUE){           
		         $this->db->trans_commit();
		         return $articulo['nMasterID'];        
		     }
		     else{
		        $this->db->trans_rollback();
		         return 'ERROR';        
		     }
        }
        catch(Exception $ex){
			      $this->db->trans_rollback();
            return 'ERROR_EXCEPTION'; 
        }        
    } 
 }
 function UpdateTransArticulo($article){    
    $sql ="SELECT COUNT(art.nMasterID) AS num_rows FROM artmaster art WHERE art.cMasNombre='$article[cMasNombre]' AND art.nMasterID<>$article[nMasterID]";    
    if($this->db->query($sql)->row()->num_rows > 0){
        return 'ExistcMasNombre';
    }
    else{
       $this->db->trans_start();       
      try{
        $articulo= array(
          'nCategoriaID'=>$article['nCategoriaID'],
          'nTipoID'=>$article['nTipoID'],
          'cMasNombre' =>$article['cMasNombre'],  
		      'cArtUNSPSCCodigo'=>$article['cArtUNSPSCCodigo']=='' ? NULL: $article['cArtUNSPSCCodigo'],        
          'nMasEstado'=>$article['nMasEstado'],
          'dUsuFechaModify'=>$article['dUsuFechaRegister'],
          'nUsuCodigoModify'=>$article['nUsuCodigoRegister'],
          'cMasTipoTransaccion'=>$article['cMasTipoTransaccion']
         );
           $this->db->where('nMasterID',$article['nMasterID']);
           $this->db->update('artmaster',$articulo);            

           $artmaspresentacion= array( 
            'nUnidadMedidaID'=>$article['nUnidadMedidaID'],         
            'cMasPresAbreviacion'=>$article['cMasPresAbreviacion'],
            'nMasPresEquivalencia'=>$article['nMasPresEquivalencia'],
		      	'cMasPresCodigoBarra'=>$article['cMasPresCodigoBarra']=='' ? NULL : $article['cMasPresCodigoBarra'],
            'nMasPresEstado'=>$article['nMasEstado'],
            'bMasPresDefecto'=>1,
            'dUsuFechaModify'=>$article['dUsuFechaRegister'],
            'nUsuCodigoModify'=>$article['nUsuCodigoRegister'],
            'cMasPresTransaccion'=>$article['cMasTipoTransaccion']
           );
           $this->db->where('bMasPresDefecto',1);
           $this->db->where('nMasPresentacionID',$article['nMasPresentacionID']);
           $this->db->update('artmaspresentacion',$artmaspresentacion);
           
           $artmasprecio=array(
             'nEstablecimientoID'=>$article['nEstablecimientoID'],
             'nMasPresentacionID'=>$article['nMasPresentacionID'],             
             'nArtMasPreVenta'=>$article['nArtMasPreVenta'],
             'nArtMasPreEstado'=>$article['nMasEstado'],
             'dUsuFechaModify'=>$article['dUsuFechaRegister'],
             'nUsuCodigoModify'=>$article['nUsuCodigoRegister'],
             'cArtMasPreTransaccion'=>$article['cMasTipoTransaccion']
           );
           $this->db->where('nArtMasPrecioID',$article['nArtMasPrecioID']);
           $this->db->update('artmasprecio',$artmasprecio);

          $artmasstock=array(
             'nEstablecimientoID'=>$article['nEstablecimientoID'],
             'nMasterID'=>$article['nMasterID'],
             'nTipoMonedaID'=>$article['nTipoMonedaID'],
             'bArtMasStockIgv'=>$article['bArtMasStockIgv'],
             'bArtMasStockIsc'=>$article['bArtMasStockIsc'],
             'bArtMasStockAfecto'=>$article['bArtMasStockAfecto'],
             'nArtMasStockIni'=>($article['nArtMasStockIni']=='' || $article['nArtMasStockIni']==0) ? NULL :$article['nArtMasStockIni'],
             'nArtMasStockMin'=>($article['nArtMasStockMin']=='' || $article['nArtMasStockMin']==0) ? NULL :$article['nArtMasStockMin'],
             'nArtMasStockMax'=>($article['nArtMasStockMax']=='' || $article['nArtMasStockMax']==0) ? NULL : $article['nArtMasStockMax'],
             'dUsuFechaModify'=>$article['dUsuFechaRegister'],
             'nUsuCodigoModify'=>$article['nUsuCodigoRegister'],
             'cArtMasStockTransaccion'=>$article['cMasTipoTransaccion']
           );
          $this->db->where('nArtMasStockID',$article['nArtMasStockID']);
           $this->db->update('artmasstock',$artmasstock);

         $this->db->trans_complete();
         if($this->db->trans_status()===TRUE){           
             $this->db->trans_commit();
             return $article['nMasterID'];        
         }
         else{
            $this->db->trans_rollback();
             return 'ERROR';        
         }
        }
        catch(Exception $ex){
      $this->db->trans_rollback();
            return 'ERROR_EXCEPTION'; 
        }        
    } 
 }
  function ChangeEstadoArticulo($artmaster,$nMasterID){         
       $this->db->where('nMasterID', $nMasterID);
      return $this->db->update('artmaster',$artmaster);
  }
   function ObjectArticuloByID($nMasterID){ 
     $this->db->select('art.nMasterID,art.nTipoID,art.cArtUNSPSCCodigo,art.cMasNombre,art.nCategoriaID,art.nMasEstado,artpres.nMasPresentacionID,artpres.nUnidadMedidaID,artpres.cMasPresAbreviacion,artpres.nMasPresEquivalencia,artpres.cMasPresCodigoBarra,artprec.nArtMasPrecioID,artprec.nEstablecimientoID,artstock.nTipoMonedaID,artprec.nArtMasPreVenta,artstock.nArtMasStockID,artstock.bArtMasStockIgv,artstock.bArtMasStockIsc,artstock.bArtMasStockAfecto,artstock.nArtMasStockIni,artstock.nArtMasStockMin,artstock.nArtMasStockMax');
     $this->db->from('artmaster art');    
     $this->db->join('artmaspresentacion artpres','art.nMasterID=artpres.nMasterID AND artpres.bMasPresDefecto=1','inner');  
     $this->db->join('artmasprecio artprec','artpres.nMasPresentacionID=artprec.nMasPresentacionID','inner');
     $this->db->join('artmasstock artstock','art.nMasterID=artstock.nMasterID AND artprec.nEstablecimientoID=artstock.nEstablecimientoID');
     $this->db->where('art.nMasterID',$nMasterID);
     return $this->db->get()->row_array();
  }
  function DatatableAll($cMasNombre,$nCategoriaID,$pagina_inicia, $total_paginas){
      $sql="SELECT art.nMasterID,art.cMasNombre,cat.cCatNombre,unid.cUnidMedNombre,art.nMasEstado,moneda.cConDescripcion AS cTipoMonedaNombre, artprec.nArtMasPreVenta FROM artmaster art
          INNER JOIN artcategoria cat ON art.nCategoriaID=cat.nCategoriaID
          INNER JOIN artmaspresentacion artpres ON art.nMasterID=artpres.nMasterID 
          AND artpres.bMasPresDefecto=1
          INNER JOIN artunidadmedida unid ON artpres.nUnidadMedidaID=unid.nUnidadMedidaID
          INNER JOIN artmasprecio artprec ON artpres.nMasPresentacionID=artprec.nMasPresentacionID
          INNER JOIN artmasstock artstock ON art.nMasterID=artstock.nMasterID AND artprec.nEstablecimientoID=artstock.nEstablecimientoID
          INNER JOIN constante moneda ON artstock.nTipoMonedaID=moneda.nConValor AND moneda.nConCodigo=1040";
      if($cMasNombre!=NULL && $nCategoriaID==0){
          $sql.=" WHERE art.cMasNombre Like '$cMasNombre%'";
       }
       if($cMasNombre!=NULL && $nCategoriaID>0){
           $sql.=" WHERE art.cMasNombre Like '$cMasNombre%' AND art.nCategoriaID ='$nCategoriaID'";
       }        
       if($cMasNombre=='' && $nCategoriaID>0){
           $sql.=" WHERE art.cMasNombre Like '$cMasNombre%' AND art.nCategoriaID ='$nCategoriaID'";
       } 
      $num_rows=$this->db->query($sql)->num_rows();
      $sql.=" order by art.nMasterID DESC limit $pagina_inicia,$total_paginas";         
      $result_array = array('num_rows' =>$num_rows ,'result_array'=> $this->db->query($sql)->result_array());
      return $result_array;         
  }

  function AutocompleteArticulo($nEstablecimientoID,$cMasNombre){ 
      $lista=array(); 
      $this->db->select('art.nMasterID,art.nTipoID,unid.cUnidMedNombre,artpres.nMasPresentacionID,art.cMasNombre,artpres.cMasPresAbreviacion,artpres.nMasPresEquivalencia,artprec.nArtMasPreVenta');
      $this->db->from('artmaster art');
      $this->db->join('artmaspresentacion artpres','art.nMasterID=artpres.nMasterID AND artpres.nMasPresEstado=1','inner');
      $this->db->join('artunidadmedida unid', 'artpres.nUnidadMedidaID=unid.nUnidadMedidaID','inner');
      $this->db->join('artmasprecio artprec','artpres.nMasPresentacionID=artprec.nMasPresentacionID AND artprec.nEstablecimientoID='.$nEstablecimientoID,'inner');
      $this->db->where('art.nMasEstado',1);
      $this->db->like('art.cMasNombre', $cMasNombre,'after'); 
      $this->db->limit(200);
      
      foreach ($this->db->get()->result_array() as $row){  
         $lista[]= array('id' => $row['nMasterID'],
                        'value' => $row['cMasNombre'].' - '.$row['cMasPresAbreviacion'],
                        'nMasterID' => $row['nMasterID'],
                        'nTipoID'=>$row['nTipoID'],
                        'nArtMasPreVenta'=>$row['nArtMasPreVenta'],
                        'nMasPresentacionID' => $row['nMasPresentacionID'],
                        'cUnidMedNombre' => $row['cMasPresAbreviacion'],
                        'nMasPresEquivalencia'=>$row['nMasPresEquivalencia']
                      );
      }
       return $lista;
    }  
}
?>