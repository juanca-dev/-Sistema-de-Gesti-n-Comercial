<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class ComComprobante_model extends CI_Model{
  function __construct(){
     parent::__construct();
  }

  function InsertTransComprobante($comprobrante){    
     $this->db->trans_start();       
     try{
    		$comcomprobante= array(
         'nEstablecimientoID'=>$comprobrante['nEstablecimientoID'],
         'nProveedorID'=>$comprobrante['nProveedorID'],
    		 'nTipoComprobanteID' =>$comprobrante['nTipoComprobanteID'],    		  
    		 'cComComNroSerie'=>$comprobrante['cComComNroSerie'],
    		 'cComComNroCorrelativo'=>$comprobrante['cComComNroCorrelativo'],
         'nTipoEmisionID'=>$comprobrante['nTipoEmisionID'],
         'dComComFecEmision'=>$comprobrante['dComComFecEmision'],
         'nClaseMotivo'=>$comprobrante['nClaseMotivo'],
         'nValorMotivoID'=>$comprobrante['nValorMotivoID'],
         'nCondicionPagoID'=>$comprobrante['nCondicionPagoID'],
         'nTipoCalculoIgvID'=>$comprobrante['nTipoCalculoIgvID'],
        //'dComComFecVencimiento'=>$comprobrante['dComComFecVencimiento'],
         'nTipoMonedaID'=>$comprobrante['nTipoMonedaID'],
         'nComComImporte'=>$comprobrante['nComComImporte'],
         'nComComTasa'=>$comprobrante['nComComTasa'],
         'nComComEquivalente'=>$comprobrante['nComComImporte']*$comprobrante['nComComTasa'],
         'cComComObservacion'=>$comprobrante['cComComObservacion'],
    		 'dUsuFechaRegister'=>$comprobrante['dUsuFechaRegister'],
    		 'nUsuCodigoRegister'=>$comprobrante['nUsuCodigoRegister'],
    		 'cComComTransaccion'=>$comprobrante['cComComTransaccion']
    		);
	       $this->db->insert('comcomprobante',$comcomprobante);  
	       $comprobrante['nComComprobanteID']=$this->db->insert_id();

         $comcomprobantelinea=array();

	       if(!empty($comprobrante['lineas'])){
           for ($i=0;$i<count($comprobrante['lineas']);$i++) {
		        $comcomprobantelinea[$i]['nComComprobanteID']= $comprobrante['nComComprobanteID'];
		        $comcomprobantelinea[$i]['nComComLineItem']= $comprobrante['lineas'][$i]['nComComLineItem'];
		        $comcomprobantelinea[$i]['nMasPresentacionID']= $comprobrante['lineas'][$i]['nMasPresentacionID'];
		        $comcomprobantelinea[$i]['nMasterID']= $comprobrante['lineas'][$i]['nMasterID'];
            $comcomprobantelinea[$i]['nTipoID']= $comprobrante['lineas'][$i]['nTipoID'];
		        $comcomprobantelinea[$i]['nComComLinePrecio']= $comprobrante['lineas'][$i]['nComComLinePrecio'];
		        $comcomprobantelinea[$i]['nComComLineCantidad']= $comprobrante['lineas'][$i]['nComComLineCantidad'];
		        $comcomprobantelinea[$i]['nComComLineImporte']= $comprobrante['lineas'][$i]['nComComLineImporte'];
		        $comcomprobantelinea[$i]['nComComLineIGV']= $comprobrante['lineas'][$i]['nComComLineIGV'];
		        $comcomprobantelinea[$i]['nComComLinePorcentajeIGV']= $comprobrante['lineas'][$i]['nComComLinePorcentajeIGV'];  
		        $comcomprobantelinea[$i]['nComComLineTotal']= $comprobrante['lineas'][$i]['nComComLineTotal'];

            $this->db->select('pres.nMasPresEquivalencia');
            $this->db->where('pres.nMasterID',$comprobrante['lineas'][$i]['nMasterID']);
            $this->db->where('pres.bMasPresDefecto',1);
            $equivalenciaDefault=$this->db->get('artmaspresentacion pres')->row_array();

           $this->db->select('stock.nArtMasStockID,stock.nArtMasStockAct');
           $this->db->where('stock.nMasterID',$comprobrante['lineas'][$i]['nMasterID']);
           $this->db->where('stock.nEstablecimientoID',$comprobrante['nEstablecimientoID']);
           $stockActual=$this->db->get('artmasstock stock')->row_array();            
            
           $artmasstock=array(
             'nArtMasStockAct'=>$stockActual['nArtMasStockAct']+($comprobrante['lineas'][$i]['nComComLineCantidad']*$comprobrante['lineas'][$i]['nMasPresEquivalencia'])/$equivalenciaDefault['nMasPresEquivalencia'],
             'dUsuFechaModify'=>$comprobrante['dUsuFechaRegister'],
             'nUsuCodigoModify'=>$comprobrante['nUsuCodigoRegister']
           );
            $this->db->where('nMasterID',$comprobrante['lineas'][$i]['nMasterID']);
            $this->db->where('nEstablecimientoID',$comprobrante['nEstablecimientoID']);
            $this->db->update('artmasstock',$artmasstock);
		      }		      
       	} 

	      $this->db->insert_batch('comcomprobantelinea',$comcomprobantelinea); 
       
		     $this->db->trans_complete();
		     if($this->db->trans_status()===TRUE){           
		         $this->db->trans_commit();
		         return 'OK';      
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
   function UpdateTransComprobante($comprobrante){    
     $this->db->trans_start();       
     try{
        $comcomprobante= array(
          'nEstablecimientoID'=>$comprobrante['nEstablecimientoID'],
          'nProveedorID'=>$comprobrante['nProveedorID'],
          'nTipoComprobanteID' =>$comprobrante['nTipoComprobanteID'],         
          'cComComNroSerie'=>$comprobrante['cComComNroSerie'],
          'cComComNroCorrelativo'=>$comprobrante['cComComNroCorrelativo'],
          'nTipoEmisionID'=>$comprobrante['nTipoEmisionID'],
          'dComComFecEmision'=>$comprobrante['dComComFecEmision'],
          'nClaseMotivo'=>$comprobrante['nClaseMotivo'],
          'nValorMotivoID'=>$comprobrante['nValorMotivoID'],
          'nCondicionPagoID'=>$comprobrante['nCondicionPagoID'],
          'nTipoCalculoIgvID'=>$comprobrante['nTipoCalculoIgvID'],
          //'dComComFecVencimiento'=>$comprobrante['dComComFecVencimiento'],
          'nTipoMonedaID'=>$comprobrante['nTipoMonedaID'],
          'nComComImporte'=>$comprobrante['nComComImporte'],
          'nComComTasa'=>$comprobrante['nComComTasa'],
          'nComComEquivalente'=>$comprobrante['nComComImporte']*$comprobrante['nComComTasa'],
          'cComComObservacion'=>$comprobrante['cComComObservacion'],
          'dUsuFechaModify'=>$comprobrante['dUsuFechaRegister'],
          'nUsuCodigoModify'=>$comprobrante['nUsuCodigoRegister'],
          'cComComTransaccion'=>$comprobrante['cComComTransaccion']
         );
         $this->db->where('nComComprobanteID',$comprobrante['nComComprobanteID']);
         $this->db->update('comcomprobante',$comcomprobante);  
       
         //Descontamos los stock
         $this->db->select('line.nMasPresentacionID,line.nMasterID,line.nComComLineCantidad'); 
         $this->db->where('line.nComComprobanteID',$comprobrante['nComComprobanteID']);
         $lineas=$this->db->get('comcomprobantelinea line')->result_array(); 
         
         for ($i=0; $i <count($lineas); $i++) {

           $this->db->select('pres.nMasPresEquivalencia');
           $this->db->where('pres.nMasterID',$lineas[$i]['nMasterID']);
           $this->db->where('pres.bMasPresDefecto',1);
           $equivalenciaDefault=$this->db->get('artmaspresentacion pres')->row_array();

           $this->db->select('stock.nArtMasStockID,stock.nArtMasStockAct');
           $this->db->where('stock.nMasterID',$lineas[$i]['nMasterID']);
           $this->db->where('stock.nEstablecimientoID',$comprobrante['nEstablecimientoID']);
           $stockActual=$this->db->get('artmasstock stock')->row_array();            
            
           $this->db->select('pres.nMasPresEquivalencia');
           $this->db->where('pres.nMasPresentacionID',$lineas[$i]['nMasPresentacionID']);
           $presentacion=$this->db->get('artmaspresentacion pres')->row_array();
            
           $artmasstock=array(
             'nArtMasStockAct'=>$stockActual['nArtMasStockAct']-($lineas[$i]['nComComLineCantidad']*$presentacion['nMasPresEquivalencia'])/$equivalenciaDefault['nMasPresEquivalencia'],
             'dUsuFechaModify'=>$comprobrante['dUsuFechaRegister'],
             'nUsuCodigoModify'=>$comprobrante['nUsuCodigoRegister']
           );
            $this->db->where('nMasterID',$lineas[$i]['nMasterID']);
            $this->db->where('nEstablecimientoID',$comprobrante['nEstablecimientoID']);
            $this->db->update('artmasstock',$artmasstock);
         }

         $this->db->where('nComComprobanteID',$comprobrante['nComComprobanteID']);
         $this->db->delete('comcomprobantelinea'); 

         $comcomprobantelinea=array();
          
          if(!empty($comprobrante['lineas'])){
          for ($i=0;$i<count($comprobrante['lineas']);$i++) {
           $comcomprobantelinea[$i]['nComComprobanteID']= $comprobrante['nComComprobanteID'];
           $comcomprobantelinea[$i]['nComComLineItem']= $comprobrante['lineas'][$i]['nComComLineItem'];
           $comcomprobantelinea[$i]['nMasPresentacionID']= $comprobrante['lineas'][$i]['nMasPresentacionID'];
           $comcomprobantelinea[$i]['nMasterID']= $comprobrante['lineas'][$i]['nMasterID'];
           $comcomprobantelinea[$i]['nTipoID']= $comprobrante['lineas'][$i]['nTipoID'];
           $comcomprobantelinea[$i]['nComComLinePrecio']= $comprobrante['lineas'][$i]['nComComLinePrecio'];
           $comcomprobantelinea[$i]['nComComLineCantidad']= $comprobrante['lineas'][$i]['nComComLineCantidad'];
           $comcomprobantelinea[$i]['nComComLineImporte']= $comprobrante['lineas'][$i]['nComComLineImporte'];
           $comcomprobantelinea[$i]['nComComLineIGV']= $comprobrante['lineas'][$i]['nComComLineIGV'];
           $comcomprobantelinea[$i]['nComComLinePorcentajeIGV']= $comprobrante['lineas'][$i]['nComComLinePorcentajeIGV'];  
           $comcomprobantelinea[$i]['nComComLineTotal']= $comprobrante['lineas'][$i]['nComComLineTotal'];

           $this->db->select('pres.nMasPresEquivalencia');
           $this->db->where('pres.nMasterID',$comprobrante['lineas'][$i]['nMasterID']);
           $this->db->where('pres.bMasPresDefecto',1);
           $equivalenciaDefault=$this->db->get('artmaspresentacion pres')->row_array();

           $this->db->select('stock.nArtMasStockID,stock.nArtMasStockAct');
           $this->db->where('stock.nMasterID',$comprobrante['lineas'][$i]['nMasterID']);
           $this->db->where('stock.nEstablecimientoID',$comprobrante['nEstablecimientoID']);
           $stockActual=$this->db->get('artmasstock stock')->row_array();            
            
            /*
           $artmasstock[$i]['nMasterID']=$comprobrante['lineas'][$i]['nMasterID'];
           $artmasstock[$i]['nArtMasStockAct']=$stockActual['nArtMasStockAct']+($comprobrante['lineas'][$i]['nComComLineCantidad']*$comprobrante['lineas'][$i]['nMasPresEquivalencia'])/$equivalenciaDefault['nMasPresEquivalencia'];
           $artmasstock[$i]['dUsuFechaModify']=$comprobrante['dUsuFechaRegister'];
           $artmasstock[$i]['nUsuCodigoModify']=$comprobrante['nUsuCodigoRegister'];
          */

           $artmasstock=array(
             'nArtMasStockAct'=>$stockActual['nArtMasStockAct']+($comprobrante['lineas'][$i]['nComComLineCantidad']*$comprobrante['lineas'][$i]['nMasPresEquivalencia'])/$equivalenciaDefault['nMasPresEquivalencia'],
             'dUsuFechaModify'=>$comprobrante['dUsuFechaRegister'],
             'nUsuCodigoModify'=>$comprobrante['nUsuCodigoRegister']
           );
            $this->db->where('nMasterID',$comprobrante['lineas'][$i]['nMasterID']);
            $this->db->where('nEstablecimientoID',$comprobrante['nEstablecimientoID']);
            $this->db->update('artmasstock',$artmasstock);
          }         
         }

         $this->db->insert_batch('comcomprobantelinea',$comcomprobantelinea);
         /*
         $this->db->where('nEstablecimientoID',$comprobrante['nEstablecimientoID']);
         $this->db->update_batch('artmasstock',$artmasstock,'nMasterID');
         */
         $this->db->trans_complete();
         if($this->db->trans_status()===TRUE){           
             $this->db->trans_commit();
             return 'OK';      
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
   function ChangeEstadoComprobante($comprobrante,$nComComprobanteID){         
      $this->db->where('nComComprobanteID', $nComComprobanteID);
      return $this->db->update('comcomprobante',$comprobrante);
  }
  function ObjectComprobanteByID($nComComprobanteID){ 
     $this->db->select('comp.nComComprobanteID,comp.nProveedorID,per.cPerDocNro,(CASE WHEN per.nPerTipo=1 THEN CONCAT(per.cPerApellido," ",per.cPerNombre) ELSE per.cPerApellido END) AS cPerFullName,comp.nTipoComprobanteID,comp.cComComNroSerie,comp.cComComNroCorrelativo,comp.nTipoEmisionID,comp.dComComFecEmision,comp.nValorMotivoID,comp.nCondicionPagoID,comp.dComComFecVencimiento,comp.nTipoCalculoIgvID,comp.nTipoMonedaID,comp.nComComTasa,comp.cComComObservacion');
     $this->db->from('comcomprobante comp');    
     $this->db->join('persona per','per.nPersonaID=comp.nProveedorID','inner');  
     $this->db->where('comp.nComComprobanteID',$nComComprobanteID);
     $comprobrante=$this->db->get()->row_array();

     $this->db->select('line.nComComLineItem,line.nMasPresentacionID,line.nMasterID,art.cMasNombre,pres.cMasPresAbreviacion,pres.nMasPresEquivalencia,line.nTipoID,line.nComComLinePrecio,line.nComComLineCantidad,line.nComComLineImporte,line.nComComLinePorcentajeIGV');
     $this->db->from('comcomprobantelinea line');
     $this->db->join('artmaster art','line.nMasterID=art.nMasterID','inner');
     $this->db->join('artmaspresentacion pres','line.nMasPresentacionID=pres.nMasPresentacionID','inner');
     $this->db->where('line.nComComprobanteID',$nComComprobanteID);
     $this->db->order_by("line.nComComLineItem", "asc");
     $comprobrante['lineas']=$this->db->get()->result_array();
     return $comprobrante;
  }
  function DatatableAll($cComComNroSerie,$cComComNroCorrelativo,$cComComProveedor,$pagina_inicia, $total_paginas){
      $sql="SELECT comp.nComComprobanteID,DATE_FORMAT(comp.dComComFecEmision,'%d/%m/%Y') AS dComComFecEmision,tipodoc.cConDescripcion AS cTipoDocumento,comp.cComComNroSerie,comp.cComComNroCorrelativo,per.cPerDocNro,
          CASE WHEN per.nPerTipo=1 THEN CONCAT(per.cPerApellido,' ',per.cPerNombre) ELSE per.cPerApellido END AS cPerFullName,moneda.cConDescripcion AS cTipoMoneda,comp.nComComImporte,comp.nComComEstado 
          FROM comcomprobante comp
          INNER JOIN persona per ON comp.nProveedorID=per.nPersonaID
          INNER JOIN constante tipodoc ON comp.nTipoComprobanteID=tipodoc.nConValor AND tipodoc.nConCodigo=1043          
          INNER JOIN constante moneda ON comp.nTipoMonedaID=moneda.nConValor AND moneda.nConCodigo=1040
          WHERE comp.cComComNroSerie Like '$cComComNroSerie%'";
       
       if($cComComNroCorrelativo!=NULL && $cComComNroCorrelativo!=''){
          $sql.=" AND comp.cComComNroCorrelativo Like '%$cComComNroCorrelativo%'";
       }
       if($cComComProveedor!=null && $cComComProveedor!=''){
        $sql.=" AND per.cPerDocNro LIKE '$cComComProveedor%' OR CONCAT(per.cPerApellido,' ',per.cPerNombre) LIKE '$cComComProveedor%'";
       }            
      $num_rows=$this->db->query($sql)->num_rows();
      $sql.=" order by comp.nComComprobanteID DESC limit $pagina_inicia,$total_paginas";         
      $result_array = array('num_rows' =>$num_rows ,'result_array'=> $this->db->query($sql)->result_array());
      return $result_array;         
  }
}
?>