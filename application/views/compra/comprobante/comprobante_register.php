<form class="form-horizontal mt-10" role="form" id="FrmComprobante">
     <div class="form-group">
        <label for="txtdComComFecEmision" class="col-sm-2 control-label">Fecha</label>
        <div class="col-sm-2"> 
               <div class="input-group col-sm-12">    
                <input type="hidden" id="hdnComComprobanteID" name="nComComprobanteID" value="0" />            
                 <input type='date' class="form-control input-sm" id="txtdComComFecEmision" name="dComComFecEmision" value="<?php date_default_timezone_set('America/Lima');echo date("Y-m-d");?>"/>
                  <span class="input-group-addon">
                     <span class="fa fa-calendar"></span>
                 </span>
              </div>
            </div>
        <label for="cbonTipoMonedaID" class="col-sm-2 control-label">Moneda</label>
        <div class="col-sm-2"> 
              <select class="form-control input-sm mb-5" id="cbonTipoMonedaID" name="nTipoMonedaID">
           <?php 
                   if(isset($TipoMoneda)){
                     if(count($TipoMoneda)>0){                                           
                      for ($i=0;$i<count($TipoMoneda);$i++) {
                      ?>
                      <option value="<?php echo $TipoMoneda[$i]['nConValor'] ?>" ><?php echo $TipoMoneda[$i]['cConDescripcion'] ?></option>
                          <?php
                      }
                     }
                     else { ?>
                       <option value="">Sin registros</option>
                      <?php }
                    }
                  ?>
          </select>
          </div>
        <label for="txtnComComTasa" class="col-sm-2 control-label">T.C</label>
         <div class="col-sm-2"> 
         <input type="text" class="form-control input-sm" id="txtnComComTasa" value="1.0" name="nComComTasa" maxlength="6" />
       </div>
     </div>  

     <div class="form-group">
       <label for="cbonTipoComprobanteID" class="col-sm-2 control-label">Tipo</label>
       <div class="col-sm-2"> 
          <select class="form-control input-sm mb-5" id="cbonTipoComprobanteID" name="nTipoComprobanteID">
               <option value="1">01 Factura</option>
               <option value="3">03 Boleta de Venta</option>
          </select>
       </div>
       <label for="txtcComComNroSerie" class="col-sm-2 control-label">Serie</label>
       <div class="col-sm-2"> 
           <input type="text" class="form-control input-sm" id="txtcComComNroSerie" name="cComComNroSerie" maxlength="4"/>
       </div>
       <label for="txtcComComNroCorrelativo" class="col-sm-2 control-label">Numero</label>
       <div class="col-sm-2"> 
        <input type="text" class="form-control input-sm" id="txtcComComNroCorrelativo" name="cComComNroCorrelativo" maxlength="8"/>
       </div>
     </div>  
       
     <div class="form-group">
        <label for="txtcProvDocNro" class="col-sm-2 control-label">R.U.C</label>
        <div class="col-sm-3"> 
          <input type="hidden" name="nProveedorID" id="hdnProveedorID" value="0"/>
          <div class="input-group col-xs-12 col-sm-12 col-md-12 col-lg-12">
            <input type="text" class="form-control input-sm" id="txtcProvDocNro" name="cProvDocNro" maxlength="11"/>
            <span class="input-group-btn">
              <button class="btn btn-cyan btn-sm" type="button" id="btnBusProvNroDoc" data-toggle="tooltip" data-placement="top" data-title="Buscar" data-original-title="Buscar"><i class="fa fa-search" id="iconBusProvNroDoc"></i></button>
              <button class="btn btn-cyan btn-sm ml-5" type="button" id="btnAddProvNroDoc" data-toggle="tooltip" data-placement="top" data-title="Nuevo" data-original-title="Nuevo"><i class="fa fa-plus"></i></button>
            </span>
         </div>
       </div> 
	   <label for="cbonTipoFinalidadID" class="col-sm-1 control-label">Finalidad </label>
       <div class="col-sm-2"> 
           <select class="form-control input-sm mb-5" id="cbonTipoFinalidadID" name="nTipoFinalidadID">
                 <?php 
                   if(isset($Finalidad)){
                     if(count($Finalidad)>0){
                       ?>
                      <option value="">Seleccionar</option>
                      <?php
                      for ($i=0;$i<count($Finalidad);$i++) {
                      ?>
                      <option value="<?php echo $Finalidad[$i]['nConValor'] ?>" ><?php echo $Finalidad[$i]['cConDescripcion'] ?></option>
                          <?php
                      }
                     }
                     else { ?>
                       <option value="">Sin registros</option>
                      <?php }
                    }
                  ?>
           </select>
       </div>
	   <label for="cbonCondicionPagoID" class="col-sm-2 control-label">Condición pago </label>
       <div class="col-sm-2"> 
           <select class="form-control input-sm mb-5" id="cbonCondicionPagoID" name="nCondicionPagoID">
              <?php 
                   if(isset($CondicionPago)){
                     if(count($CondicionPago)>0){
                       ?>
                      <option value="">Seleccionar</option>
                      <?php
                      for ($i=0;$i<count($CondicionPago);$i++) {
                      ?>
                      <option value="<?php echo $CondicionPago[$i]['nConValor'] ?>" ><?php echo $CondicionPago[$i]['cConDescripcion'] ?></option>
                          <?php
                      }
                     }
                     else { ?>
                       <option value="">Sin registros</option>
                      <?php }
                    }
                  ?>
           </select>
       </div> 
     </div> 
 
     <div class="form-group">
      <label for="txtcClieFullName" class="col-sm-2 control-label">Razón social</label>
       <div class="col-sm-10"> 
         <input type="text" class="form-control input-sm" id="txtcProvFullName" name="cProvFullName" maxlength="150"/>
       </div>
      </div>
     <div class="form-group">
       <label for="txtcComComObservacion" class="col-sm-2 control-label">Observación</label>
       <div class="col-sm-10">        
         <input type="text" class="form-control input-sm" id="txtcComComObservacion" name="cComComObservacion" maxlength="150"/> 
       </div>
    </div> 
        
    <div class="form-group"  style="display: none;">      
        <label for="cbonTipoComprobanteAuxID" class="col-sm-2 control-label">Tipo guia</label>
        <div class="col-sm-4"> 
           <select class="form-control input-sm mb-5" id="cbonTipoComprobanteAuxID" name="nTipoComprobanteAuxID">
             <option>Guía de remisión - Remitente</option>
           </select>
         </div>
          <label class="col-sm-1 control-label">Serie</label>
           <div class="col-sm-2"> 
             <input type="text" class="form-control input-sm" maxlength="4"/>
           </div>
            <label class="col-sm-1 control-label">Numero</label>
           <div class="col-sm-2"> 
             <input type="text" class="form-control input-sm" maxlength="8"/>
           </div>
    </div> 

    <div class="form-group col-md-12 legend">
        <h4><strong>Detalle</strong> del comprobante</h4>
         <p>&nbsp;</p>
    </div>
    <div class="form-group">
       <label for="txtscArtNombre" class="col-sm-2 control-label">Artículo</label>
        <div class="col-sm-9">         
         <div class="input-group col-sm-12">
          <input type="hidden" id="hdsnTipoID" name="snTipoID">
          <input type="hidden" id="hdsnMasterID" name="snMasterID" />
          <input type="hidden" id="hdsnMasPresentacionID" name="snMasPresentacionID"/>
          <input type="hidden" id="hdscUnidMedNombre" name="scUnidMedNombre">
          <input type="hidden" id="hdsnMasPresEquivalencia" name="snMasPresEquivalencia"/>
          <input type="text" class="form-control input-sm" id="txtscArtNombre" name="scArtNombre"/>
          <span class="input-group-btn">
            <button class="btn btn-cyan btn-sm" type="button" id="btnBusArtNombre" data-toggle="tooltip" data-placement="top" data-title="Buscar" data-original-title="Buscar"><i class="fa fa-search" id="iconBusArtNombre"></i></button>
            <button class="btn btn-cyan btn-sm ml-5 hidden" type="button" id="btnBusArtAvanzada"><i class="glyphicon glyphicon-zoom-in"></i>&nbsp;Avanzada</button>
          </span>
       </div>
      </div> 
    </div>
    <div class="form-group">        
        <label for="txtnComComLinePrecio" class="col-sm-2 control-label">Precio</label>
        <div class="col-sm-2"> 
             <input type="text" class="form-control input-sm text-right" id="txtnComComLinePrecio" name="nComComLinePrecio" maxlength="10"/>
        </div>
       <label for="txtnComComLineCantidad" class="col-sm-1 control-label">Cantidad</label>
       <div class="col-sm-2">
            <div class="input-group">
                <input type="text" class="form-control input-sm text-right" id="txtnComComLineCantidad" name="nComComLineCantidad" maxlength="10">
                <span class="input-group-btn">
                    <button type="button" class="btn btn-success btn-sm rounded" id="btnAddProduct" data-toggle="tooltip" data-placement="top" data-title="Agregar"><i class="glyphicon glyphicon-plus"></i></button>
                </span>
            </div>
        </div>
       <label for="txtnComComLineImporte" class="col-sm-1 control-label">SubTotal</label>
        <div class="col-sm-2"> 
             <input type="text" class="form-control input-sm" id="txtnComComLineImporte" name="nComComLineImporte" readonly="readonly" />
        </div>
    </div>
    <div class="table-responsive mb-10">          
        <table class="table table-custom" id="dtItem">
         <thead>
          <tr>                    
           <th style="width:5%;" class="text-center">ITEM</th>
           <th style="width:40%;" class="text-center">DESCRIPCIÓN</th>
           <th style="width:20%;" class="text-center">UNIDAD</th>
           <th style="width:10%;" class="text-center">PRECIO</th> 
           <th style="width:5%;" class="text-center">CANTIDAD</th>
           <th style="width:15%;" class="text-center">SUBTOTAL</th> 
           <th style="width:5%;" class="text-center"></th>  
         </tr>
         </thead>
         <tbody id="list_item_compra"></tbody>
         <tfoot>
          <tr>
            <td></td>             
            <td></td> 
            <td></td> 
            <td class="text-right" style="vertical-align: middle;">I.G.V</td> 
            <td colspan="2">
              <div class="col-sm-12">   
                <select class="form-control input-sm" id="cbonTipoCalculoIgvID">
                  <option value="1">IGV Incluido</option>
                  <option value="2" selected="selected">IGV Disgregado</option>  
                  <option value="3">SIN IGV</option>
                </select>
               </div>
            </td>
            <td></td>
          </tr>
           <tr>
             <td></td>
             <td></td>
             <td></td>            
             <td class="text-right" colspan="2"><h4>SUB TOTAL</h4></td>
             <td class="text-right"><h4 id="tdSubTotal" class="inline-block text-success">S/. 0.00</h4>
             </td> 
              <td></td>           
           </tr> 
            <tr>
             <td></td>
             <td></td>
             <td></td>            
             <td class="text-right" colspan="2"><h4>IGV</h4></td>
             <td class="text-right"><h4 id="tdIgv" class="inline-block text-success">S/. 0.00</h4>
             </td> 
              <td></td>           
           </tr>
          <tr>
             <td></td>
             <td></td>
             <td></td>            
             <td class="text-right" colspan="2"><h4>TOTAL</h4></td>
             <td class="text-right"><h4 id="tdTotal" class="inline-block text-success">S/. 0.00</h4>
             </td>  
              <td></td>          
           </tr>  
         </tfoot>
         </table>
    </div> 

    <div class="form-group">
       <div class="col-sm-offset-3 col-sm-9">
        <button type="button" class="btn btn-rounded btn-default btn-sm" id="btnNewComprobante"><i class="fa fa-file-o"></i>&nbsp;&nbsp;Nuevo</button>&nbsp;
        <button type="button" class="btn btn-rounded btn-primary btn-sm" id="btnRegComprobante"><i class="fa fa-floppy-o"></i>&nbsp;&nbsp;<span>Guardar</span></button>
      </div>
    </div>
  </div> 
</form>