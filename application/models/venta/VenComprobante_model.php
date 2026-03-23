<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class VenComprobante_model extends CI_Model{
  function __construct(){
     parent::__construct();
  }
   function ListConstanteTipoDocumento(){
     $this->db->select('nConValor,cConAbreviacion,cConDescripcion');
     $this->db->where('nConCodigo',1013);
     $this->db->where('nConValor!=',0);
     $this->db->where('nConEstado',1);
     $this->db->where_in('nConValor',array(25,11));
    return $this->db->get('constante')->result_array();
  }  
  function InsertTransComprobante($comprobrante){ 
    $this->db->select('(serie.nVenSerieCorrelativo) AS cVenSerieLastCorrelativo,(CASE WHEN nVenSerieCorrelativo>=nVenSerieTermina THEN 1 ELSE 0 END) AS nVenSerieAgotado');
    $this->db->where('serie.nVenSerieID',$comprobrante['nVenSerieID']);
    $lastCorrelativo=$this->db->get('venserie serie')->row_array();   
    if($lastCorrelativo['nVenSerieAgotado']==1){
      return 'AGOTADA_SERIE_NUMERO';
    }
    $comprobrante['cVenComNroCorrelativo']=$lastCorrelativo['cVenSerieLastCorrelativo'];
    $sql ="SELECT COUNT(nVenComprobanteID) AS num_rows FROM vencomprobante WHERE cVenComNroSerie='$comprobrante[cVenComNroSerie]' AND cVenComNroCorrelativo='$comprobrante[cVenComNroCorrelativo]' AND nTipoComprobanteID='$comprobrante[nTipoComprobanteID]'";
    if($this->db->query($sql)->row()->num_rows > 0){
        return 'EXISTE_SERIE_NUMERO';
    }
    else{   
     $this->db->trans_start();       
     try{
        $vencomprobante= array(
         'nEstablecimientoID'=>$comprobrante['nEstablecimientoID'],
         'nVenCajaID'=>$comprobrante['nVenCajaID'],
         'nClienteID'=>$comprobrante['nClienteID'],
         'cClieDocTipoCodeSunat'=>$comprobrante['cClieDocTipoCodeSunat'],
         'cClieFullName'=>$comprobrante['cClieFullName'],
         'cClieDireccion'=>$comprobrante['cClieDireccion'],
         'nVenComOrigen'=>$comprobrante['nVenComOrigen'],
         'nTipoOperacionID'=>$comprobrante['nTipoOperacionID'],
         'cTipoOperacionCodeSunat'=>$comprobrante['cTipoOperacionCodeSunat'],
         'dVenComFecEmision'=>$comprobrante['dVenComFecEmision'],
         'nClaseMotivo'=>($comprobrante['nClaseMotivo']==0 || $comprobrante['nClaseMotivo']=='') ? NULL : $comprobrante['nClaseMotivo'],
         'nValorMotivoID'=>($comprobrante['nValorMotivoID']==0 || $comprobrante['nValorMotivoID']=='') ? NULL:$comprobrante['nValorMotivoID'],                  
         'nTipoComprobanteID' =>$comprobrante['nTipoComprobanteID'],
         'cTipoComprobanteCodeSunat'=>$comprobrante['cTipoComprobanteCodeSunat'],
         'nTipoEmisionID'=>$comprobrante['nTipoEmisionID'],         
         'cVenComNroSerie'=>$comprobrante['cVenComNroSerie'],
         'cVenComNroCorrelativo'=>$comprobrante['cVenComNroCorrelativo'],
         'nCondicionPagoID'=>$comprobrante['nCondicionPagoID'],
         'dVenComFecVencimiento'=>$comprobrante['dVenComFecVencimiento'], 
         'nTipoCalculoIgvID'=>$comprobrante['nTipoCalculoIgvID'],        
         'nTipoMonedaID'=>$comprobrante['nTipoMonedaID'],
         'cTipoMonedaCodeSunat'=>$comprobrante['cTipoMonedaCodeSunat'],
         'nVenComImporte'=>$comprobrante['nVenComImporte'],
         'nVenComTasa'=>$comprobrante['nVenComTasa'],
        'nVenComImporteEquiv'=>$comprobrante['nVenComImporte']*$comprobrante['nVenComTasa'],
         'cVenComObservacion'=>$comprobrante['cVenComObservacion'],
         'dUsuFechaRegister'=>$comprobrante['dUsuFechaRegister'],
         'nUsuCodigoRegister'=>$comprobrante['nUsuCodigoRegister'],
         'cVenComTransaccion'=>$comprobrante['cVenComTransaccion']
        );
         $this->db->insert('vencomprobante',$vencomprobante);  
         $comprobrante['nVenComprobanteID']=$this->db->insert_id();

         $vencomprobantelinea=array();

         if(!empty($comprobrante['lineas'])){
           for ($i=0;$i<count($comprobrante['lineas']);$i++) {
            $vencomprobantelinea[$i]['nVenComprobanteID']= $comprobrante['nVenComprobanteID'];
            $vencomprobantelinea[$i]['nVenComLineItem']= $comprobrante['lineas'][$i]['nVenComLineItem'];
            $vencomprobantelinea[$i]['nMasPresentacionID']= $comprobrante['lineas'][$i]['nMasPresentacionID'];
            $vencomprobantelinea[$i]['nMasterID']= $comprobrante['lineas'][$i]['nMasterID'];
            $vencomprobantelinea[$i]['nTipoID']= $comprobrante['lineas'][$i]['nTipoID'];
            $vencomprobantelinea[$i]['nTipoPrecioID']= $comprobrante['lineas'][$i]['nTipoPrecioID'];
            $vencomprobantelinea[$i]['cTipoPrecioCodeSunat']= $comprobrante['lineas'][$i]['cTipoPrecioCodeSunat'];
            $vencomprobantelinea[$i]['nVenComLinePrecio']= $comprobrante['lineas'][$i]['nVenComLinePrecio'];
            $vencomprobantelinea[$i]['nVenComLineCantidad']= $comprobrante['lineas'][$i]['nVenComLineCantidad'];
            $vencomprobantelinea[$i]['nVenComLineImporte']= $comprobrante['lineas'][$i]['nVenComLineImporte'];
            $vencomprobantelinea[$i]['nVenComLineIGV']= $comprobrante['lineas'][$i]['nVenComLineIGV'];
            $vencomprobantelinea[$i]['nVenComLinePorcentajeIGV']= $comprobrante['lineas'][$i]['nVenComLinePorcentajeIGV'];  
            $vencomprobantelinea[$i]['nVenComLineTotal']= $comprobrante['lineas'][$i]['nVenComLineTotal'];
            
           $this->db->select('pres.nMasPresEquivalencia');
           $this->db->where('pres.nMasterID',$comprobrante['lineas'][$i]['nMasterID']);
           $this->db->where('pres.bMasPresDefecto',1);
           $equivalenciaDefault=$this->db->get('artmaspresentacion pres')->row_array();

           $this->db->select('stock.nArtMasStockID,stock.nArtMasStockAct');
           $this->db->where('stock.nMasterID',$comprobrante['lineas'][$i]['nMasterID']);
           $this->db->where('stock.nEstablecimientoID',$comprobrante['nEstablecimientoID']);
           $stockActual=$this->db->get('artmasstock stock')->row_array();            
            
           $artmasstock=array(
             'nArtMasStockAct'=>$stockActual['nArtMasStockAct']-($comprobrante['lineas'][$i]['nVenComLineCantidad']*$comprobrante['lineas'][$i]['nMasPresEquivalencia'])/$equivalenciaDefault['nMasPresEquivalencia'],
             'dUsuFechaModify'=>$comprobrante['dUsuFechaRegister'],
             'nUsuCodigoModify'=>$comprobrante['nUsuCodigoRegister']
           );
           $this->db->where('nMasterID',$comprobrante['lineas'][$i]['nMasterID']);
           $this->db->where('nEstablecimientoID',$comprobrante['nEstablecimientoID']);
           $this->db->update('artmasstock',$artmasstock);            
          }         
        } 

        $this->db->insert_batch('vencomprobantelinea',$vencomprobantelinea); 
       
        $sql="UPDATE venserie set nVenSerieCorrelativo=nVenSerieCorrelativo+1 WHERE nVenSerieID=$comprobrante[nVenSerieID]";
        $this->db->query($sql);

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
  }
   function UpdateTransComprobante($comprobrante){    
     $this->db->trans_start();       
     try{
        $vencomprobante= array(
         /*'nEstablecimientoID'=>$comprobrante['nEstablecimientoID'],
         nVenCajaID'=>$comprobrante['nVenCajaID'],
         'nTipoComprobanteID' =>$comprobrante['nTipoComprobanteID'],
         'cTipoComprobanteCodeSunat'=>$comprobrante['cTipoComprobanteCodeSunat'],
         'nTipoEmisionID'=>$comprobrante['nTipoEmisionID'],         
         'cVenComNroSerie'=>$comprobrante['cVenComNroSerie'],
         'cVenComNroCorrelativo'=>$comprobrante['cVenComNroCorrelativo'],
         */
        'nClienteID'=>$comprobrante['nClienteID'],
        'cClieDocTipoCodeSunat'=>$comprobrante['cClieDocTipoCodeSunat'],
        'cClieFullName'=>$comprobrante['cClieFullName'],
        'cClieDireccion'=>$comprobrante['cClieDireccion'],
        'nVenComOrigen'=>$comprobrante['nVenComOrigen'],
        'nTipoOperacionID'=>$comprobrante['nTipoOperacionID'],
        'cTipoOperacionCodeSunat'=>$comprobrante['cTipoOperacionCodeSunat'],
        'dVenComFecEmision'=>$comprobrante['dVenComFecEmision'],
        'nClaseMotivo'=>($comprobrante['nClaseMotivo']==0 || $comprobrante['nClaseMotivo']=='') ? NULL : $comprobrante['nClaseMotivo'],
        'nValorMotivoID'=>($comprobrante['nValorMotivoID']==0 || $comprobrante['nValorMotivoID']=='') ? NULL:$comprobrante['nValorMotivoID'],
        'nCondicionPagoID'=>$comprobrante['nCondicionPagoID'],
        'dVenComFecVencimiento'=>$comprobrante['dVenComFecVencimiento'], 
        'nTipoCalculoIgvID'=>$comprobrante['nTipoCalculoIgvID'],        
        'nTipoMonedaID'=>$comprobrante['nTipoMonedaID'],
        'cTipoMonedaCodeSunat'=>$comprobrante['cTipoMonedaCodeSunat'],
        'nVenComImporte'=>$comprobrante['nVenComImporte'],
        'nVenComTasa'=>$comprobrante['nVenComTasa'],
        'nVenComImporteEquiv'=>$comprobrante['nVenComImporte']*$comprobrante['nVenComTasa'],
        'cVenComObservacion'=>$comprobrante['cVenComObservacion'],
        'dUsuFechaModify'=>$comprobrante['dUsuFechaRegister'],
        'nUsuCodigoModify'=>$comprobrante['nUsuCodigoRegister'],
        'cVenComTransaccion'=>$comprobrante['cVenComTransaccion']
       );
        $this->db->where('nVenComprobanteID',$comprobrante['nVenComprobanteID']);
        $this->db->update('vencomprobante',$vencomprobante);  
        
        //Inicio Agregar stock
         $this->db->select('line.nMasPresentacionID,line.nMasterID,line.nVenComLineCantidad'); 
         $this->db->where('line.nVenComprobanteID',$comprobrante['nVenComprobanteID']);
         $lineas=$this->db->get('vencomprobantelinea line')->result_array(); 
         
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
             'nArtMasStockAct'=>$stockActual['nArtMasStockAct']+($lineas[$i]['nVenComLineCantidad']*$presentacion['nMasPresEquivalencia'])/$equivalenciaDefault['nMasPresEquivalencia'],
             'dUsuFechaModify'=>$comprobrante['dUsuFechaRegister'],
             'nUsuCodigoModify'=>$comprobrante['nUsuCodigoRegister']
           );
            $this->db->where('nMasterID',$lineas[$i]['nMasterID']);
            $this->db->where('nEstablecimientoID',$comprobrante['nEstablecimientoID']);
            $this->db->update('artmasstock',$artmasstock);
         }
        //End Agregar stock
        
         $this->db->where('nVenComprobanteID',$comprobrante['nVenComprobanteID']);
         $this->db->delete('vencomprobantelinea');            

         $vencomprobantelinea=array();

         if(!empty($comprobrante['lineas'])){
           for ($i=0;$i<count($comprobrante['lineas']);$i++) {
            $vencomprobantelinea[$i]['nVenComprobanteID']= $comprobrante['nVenComprobanteID'];
            $vencomprobantelinea[$i]['nVenComLineItem']= $comprobrante['lineas'][$i]['nVenComLineItem'];
            $vencomprobantelinea[$i]['nMasPresentacionID']= $comprobrante['lineas'][$i]['nMasPresentacionID'];
            $vencomprobantelinea[$i]['nMasterID']= $comprobrante['lineas'][$i]['nMasterID'];
            $vencomprobantelinea[$i]['nTipoID']= $comprobrante['lineas'][$i]['nTipoID'];
            $vencomprobantelinea[$i]['nTipoPrecioID']= $comprobrante['lineas'][$i]['nTipoPrecioID'];
            $vencomprobantelinea[$i]['cTipoPrecioCodeSunat']= $comprobrante['lineas'][$i]['cTipoPrecioCodeSunat'];
            $vencomprobantelinea[$i]['nVenComLinePrecio']= $comprobrante['lineas'][$i]['nVenComLinePrecio'];
            $vencomprobantelinea[$i]['nVenComLineCantidad']= $comprobrante['lineas'][$i]['nVenComLineCantidad'];
            $vencomprobantelinea[$i]['nVenComLineImporte']= $comprobrante['lineas'][$i]['nVenComLineImporte'];
            $vencomprobantelinea[$i]['nVenComLineIGV']= $comprobrante['lineas'][$i]['nVenComLineIGV'];
            $vencomprobantelinea[$i]['nVenComLinePorcentajeIGV']= $comprobrante['lineas'][$i]['nVenComLinePorcentajeIGV'];  
            $vencomprobantelinea[$i]['nVenComLineTotal']= $comprobrante['lineas'][$i]['nVenComLineTotal'];
            
           $this->db->select('pres.nMasPresEquivalencia');
           $this->db->where('pres.nMasterID',$comprobrante['lineas'][$i]['nMasterID']);
           $this->db->where('pres.bMasPresDefecto',1);
           $equivalenciaDefault=$this->db->get('artmaspresentacion pres')->row_array();

           $this->db->select('stock.nArtMasStockID,stock.nArtMasStockAct');
           $this->db->where('stock.nMasterID',$comprobrante['lineas'][$i]['nMasterID']);
           $this->db->where('stock.nEstablecimientoID',$comprobrante['nEstablecimientoID']);
           $stockActual=$this->db->get('artmasstock stock')->row_array();            
            
           $artmasstock=array(
             'nArtMasStockAct'=>$stockActual['nArtMasStockAct']-($comprobrante['lineas'][$i]['nVenComLineCantidad']*$comprobrante['lineas'][$i]['nMasPresEquivalencia'])/$equivalenciaDefault['nMasPresEquivalencia'],
             'dUsuFechaModify'=>$comprobrante['dUsuFechaRegister'],
             'nUsuCodigoModify'=>$comprobrante['nUsuCodigoRegister']
           );
           $this->db->where('nMasterID',$comprobrante['lineas'][$i]['nMasterID']);
           $this->db->where('nEstablecimientoID',$comprobrante['nEstablecimientoID']);
           $this->db->update('artmasstock',$artmasstock);            
          }         
        } 

        $this->db->insert_batch('vencomprobantelinea',$vencomprobantelinea); 
       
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
  function ObjectComprobanteByID($nVenComprobanteID){ 
     $this->db->select('comp.nVenComprobanteID,comp.nClienteID,per.cPerDocNro,(CASE WHEN per.nPerTipo=1 THEN CONCAT(per.cPerApellido," ",per.cPerNombre) ELSE per.cPerApellido END) AS cPerFullName,comp.cClieDireccion,comp.nTipoComprobanteID,comp.cVenComNroSerie,comp.cVenComNroCorrelativo,comp.nTipoEmisionID,comp.dVenComFecEmision,comp.nValorMotivoID,comp.nCondicionPagoID,comp.dVenComFecVencimiento,comp.nTipoCalculoIgvID,comp.nTipoMonedaID,comp.nVenComTasa,comp.cVenComObservacion');
     $this->db->from('vencomprobante comp');    
     $this->db->join('persona per','per.nPersonaID=comp.nClienteID','inner');  
     $this->db->where('comp.nVenComprobanteID',$nVenComprobanteID);
     $comprobrante=$this->db->get()->row_array();

     $this->db->select('line.nVenComLineItem,line.nMasPresentacionID,line.nMasterID,art.cMasNombre,pres.cMasPresAbreviacion,pres.nMasPresEquivalencia,line.nTipoID,line.nVenComLinePrecio,line.nVenComLineCantidad,line.nVenComLineImporte,line.nVenComLinePorcentajeIGV');
     $this->db->from('vencomprobantelinea line');
     $this->db->join('artmaster art','line.nMasterID=art.nMasterID','inner');
     $this->db->join('artmaspresentacion pres','line.nMasPresentacionID=pres.nMasPresentacionID','inner');
     $this->db->where('line.nVenComprobanteID',$nVenComprobanteID);
     $this->db->order_by("line.nVenComLineItem", "asc");
     $comprobrante['lineas']=$this->db->get()->result_array();
     return $comprobrante;
  }
  function DatatableAll($cVenComNroSerie,$cVenComNroCorrelativo,$cVenComCliente,$pagina_inicia, $total_paginas){
      $sql="SELECT comp.nVenComprobanteID,DATE_FORMAT(comp.dVenComFecEmision,'%d/%m/%Y') AS dVenComFecEmision,tipodoc.cConDescripcion AS cTipoDocumento,comp.cVenComNroSerie,comp.cVenComNroCorrelativo,per.cPerDocNro,
          CASE WHEN per.nPerTipo=1 THEN CONCAT(per.cPerApellido,' ',per.cPerNombre) ELSE per.cPerApellido END AS cPerFullName,moneda.cConDescripcion AS cTipoMoneda,comp.nVenComImporte,comp.nVenComEstado 
          FROM vencomprobante comp
          INNER JOIN persona per ON comp.nClienteID=per.nPersonaID
          INNER JOIN constante tipodoc ON comp.nTipoComprobanteID=tipodoc.nConValor AND tipodoc.nConCodigo=1043          
          INNER JOIN constante moneda ON comp.nTipoMonedaID=moneda.nConValor AND moneda.nConCodigo=1040
          WHERE comp.cVenComNroSerie Like '$cVenComNroSerie%'";
       
       if($cVenComNroCorrelativo!=NULL && $cVenComNroCorrelativo!=''){
          $sql.=" AND comp.cVenComNroCorrelativo Like '%$cVenComNroCorrelativo%'";
       }
       if($cVenComCliente!=null && $cVenComCliente!=''){
        $sql.=" AND per.cPerDocNro LIKE '$cVenComCliente%' OR CONCAT(per.cPerApellido,' ',per.cPerNombre) LIKE '$cVenComCliente%'";
       }            
      $num_rows=$this->db->query($sql)->num_rows();
      $sql.=" order by comp.nVenComprobanteID DESC limit $pagina_inicia,$total_paginas";         
      $result_array = array('num_rows' =>$num_rows ,'result_array'=> $this->db->query($sql)->result_array());
      return $result_array;         
  }
 }
?>