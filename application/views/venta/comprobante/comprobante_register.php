 <form class="form-horizontal mt-10" role="form" id="FrmComprobante">
    <div class="form-group">  
       <input type="hidden" id="hdnVenComprobanteID" name="nVenComprobanteID" value="0" />
       <label class="col-sm-2 control-label">Recibo de caja</label>
       <div class="col-sm-2"> 
        <input type="hidden" id="hdnVenSerieCodigoRC" /><input type="hidden" id="hdnVenSerieTipoEmisionRC" />
         <input type="text" id="txtcVenSerieNumeroRC" name="cVenSerieNumeroRC" class="form-control input-sm" disabled="disabled" placeholder="Serie" />
       </div>
        <div class="col-sm-2"> 
         <input type="text" id="txtcVenSerieCorrelativoRC" name="cVenSerieCorrelativoRC" class="form-control input-sm" disabled="disabled" placeholder="Número" />
       </div>    
       <label class="col-sm-2 control-label">Caja</label>
       <div class="col-sm-4"> 
         <input type="hidden" id="hdnVenCajaID" name="nVenCajaID"/>
         <input type="text" id="txtcVenCajKeyCode" class="form-control input-sm" disabled="disabled" />
       </div>
  </div>
  <div class="form-group">      
       <label class="col-sm-2 control-label">Boleta Venta</label>
       <div class="col-sm-2"> 
         <input type="hidden" id="hdnVenSerieCodigoB" /><input type="hidden" id="hdnVenSerieTipoEmisionB" />
         <input type="text" id="txtcVenSerieNumeroB" name="cVenSerieNumeroB" class="form-control input-sm" disabled="disabled" placeholder="Serie" />
       </div>  
         <div class="col-sm-2"> 
         <input type="text" id="txtcVenSerieCorrelativoB" name="cVenSerieCorrelativoB" class="form-control input-sm" disabled="disabled" placeholder="Número" />
       </div>    
        <label class="col-sm-2 control-label">Factura</label>
       <div class="col-sm-2"> 
        <input type="hidden" id="hdnVenSerieCodigoF" /><input type="hidden" id="hdnVenSerieTipoEmisionF" />
         <input type="text" id="txtcVenSerieNumeroF" name="cVenSerieNumeroF" class="form-control input-sm" disabled="disabled" placeholder="Serie" />
       </div>
        <div class="col-sm-2"> 
         <input type="text" id="txtcVenSerieCorrelativoF" name="cVenSerieCorrelativoF" class="form-control input-sm" disabled="disabled" placeholder="Número" />
       </div>
  </div>
  <div class="form-group">
     <label class="col-sm-2 control-label">Tipo de emisión</label>
     <div class="col-sm-4">
       <label class="checkbox-inline checkbox-custom mr-40">
       <input name="nTipoEmisionID" id="optElectronica" type="radio" value="1"/><i></i>Electrónica
       </label>
       <label class="checkbox-inline checkbox-custom ml-40">
        <input name="nTipoEmisionID" id="optFisica" checked="checked" type="radio" value="2"/><i></i>Física
       </label>
       <label class="checkbox-inline checkbox-custom hidden">
        <input name="nTipoEmisionID" id="optManual" type="radio" value="3"/><i></i>Manual
       </label>
     </div>
    <label for="cbonTipoOperacionID" class="col-sm-2 control-label">Tipo de operación</label>
    <div class="col-sm-4"> 
          <select class="form-control input-sm mb-5" id="cbonTipoOperacionID" name="nTipoOperacionID">
           <?php 
                   if(isset($TipoOperacion)){
                     if(count($TipoOperacion)>0){                                           
                      for ($i=0;$i<count($TipoOperacion);$i++) {
                      ?>
                      <option value="<?php echo $TipoOperacion[$i]['nConValor'] ?>" tabindex="<?php echo $TipoOperacion[$i]['cConAbreviacion'] ?>"><?php echo $TipoOperacion[$i]['cConDescripcion'] ?></option>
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
       <label for="cbonTipoMonedaID" class="col-sm-2 control-label">Moneda</label>
        <div class="col-sm-2"> 
          <select class="form-control input-sm mb-5" id="cbonTipoMonedaID" name="nTipoMonedaID">
           <?php 
                   if(isset($TipoMoneda)){
                     if(count($TipoMoneda)>0){                                           
                      for ($i=0;$i<count($TipoMoneda);$i++) {
                      ?>
                      <option value="<?php echo $TipoMoneda[$i]['nConValor'] ?>" tabindex="<?php echo $TipoMoneda[$i]['cConAbreviacion'] ?>"><?php echo $TipoMoneda[$i]['cConDescripcion'] ?></option>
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
        <label for="txtdVenComFecEmision" class="col-sm-2 control-label">Fecha emisión</label>
       <div class="col-sm-2"> 
         <div class="input-group col-sm-12">
          <input type='date' class="form-control input-sm" id="txtdVenComFecEmision" name="dVenComFecEmision" value="<?php date_default_timezone_set('America/Lima');echo date("Y-m-d");?>"/>
          <span class="input-group-addon">
             <span class="fa fa-calendar"></span>
          </span>
         </div>
      </div>
      <label for="txtnVenComTasa" class="col-sm-2 control-label">T.C</label>
      <div class="col-sm-2"> 
         <input type="numeric" class="form-control input-sm" id="txtnVenComTasa" name="nVenComTasa" value="1.0" maxlength="6" />
       </div>
  </div>  
  <div class="form-group">
     <label for="cbonCondicionPagoID" class="col-sm-2 control-label">Condición pago</label>
        <div class="col-sm-2"> 
          <select class="form-control input-sm mb-5" id="cbonCondicionPagoID" name="nCondicionPagoID">
           <?php 
                   if(isset($CondicionPago)){
                     if(count($CondicionPago)>0){                                           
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
     <label for="txtdVenComFecVencimiento" class="col-sm-2 control-label">Fecha vencimiento</label>
       <div class="col-sm-2"> 
         <div class="input-group col-sm-12">                   
          <input type='date' class="form-control input-sm" id="txtdVenComFecVencimiento" name="dVenComFecVencimiento" value="<?php date_default_timezone_set('America/Lima');echo date("Y-m-d");?>"/>
          <span class="input-group-addon">
             <span class="fa fa-calendar"></span>
          </span>
         </div>
      </div>
  </div>
   <hr/>    
   <div class="form-group">
       <label for="cboTipoDocumento" class="col-sm-2 control-label">Tipo de documento</label>
       <div class="col-sm-4"> 
          <select class="form-control input-sm mb-5" id="cboTipoDocumento" name="cboTipoDocumento">
           <?php 
                   if(isset($TipoDocumento)){
                     if(count($TipoDocumento)>0){                                           
                      for ($i=0;$i<count($TipoDocumento);$i++) {
                      ?>
                      <option value="<?php echo $TipoDocumento[$i]['nConValor'] ?>" tabindex="<?php echo $TipoDocumento[$i]['cConAbreviacion'] ?>" ><?php echo $TipoDocumento[$i]['cConDescripcion'] ?></option>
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
       <label for="txtcPerClieDocNro" class="col-sm-2 control-label">Nro documento</label>
       <div class="col-sm-3"> 
         <input type="hidden" name="nClienteID" id="hdnClienteID" value="0"/>
         <div class="input-group col-xs-12 col-sm-12 col-md-12 col-lg-12">
         <input type="text" class="form-control input-sm" id="txtcPerClieDocNro" name="cPerClieDocNro" maxlength="11"/>
          <span class="input-group-btn">
            <button class="btn btn-cyan btn-sm" type="button" id="btnBusClieNroDoc" data-toggle="tooltip" data-placement="top" data-title="Buscar" data-original-title="Buscar"><i class="fa fa-search" id="iconBusClieNroDoc"></i></button>
            <button class="btn btn-cyan btn-sm ml-5" type="button" id="btnAddClieNroDoc" data-toggle="tooltip" data-placement="top" data-title="Nuevo" data-original-title="Nuevo"><i class="fa fa-plus"></i></button>
          </span>
       </div>
    </div> 
  </div>
    <div class="form-group">
       <label for="txtcClieFullName" class="col-sm-2 control-label">Cliente</label>
       <div class="col-sm-9"> 
         <input type="text" class="form-control input-sm" id="txtcClieFullName" name="cClieFullName" maxlength="150" />
       </div>
    </div>
    <div class="form-group">
       <label for="txtcClieDireccion" class="col-sm-2 control-label">Dirección</label>
       <div class="col-sm-9"> 
         <input type="text" class="form-control input-sm" id="txtcClieDireccion" name="cClieDireccion" maxlength="150"/>
       </div>
    </div>
         <div class="form-group">
       <label for="txtcVenComObservacion" class="col-sm-2 control-label">Observación</label>
       <div class="col-sm-10">        
         <input type="text" class="form-control input-sm" id="txtcVenComObservacion" name="cVenComObservacion" maxlength="150"/> 
       </div>
    </div> 
    <hr/>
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
        <label for="txtnVenComLinePrecio" class="col-sm-2 control-label">Precio</label>
        <div class="col-sm-2"> 
             <input type="text" class="form-control input-sm text-right" id="txtnVenComLinePrecio" name="nVenComLinePrecio" maxlength="10"/>
        </div>
       <label for="txtnVenComLineCantidad" class="col-sm-1 control-label">Cantidad</label>
       <div class="col-sm-2">
            <div class="input-group">
                <input type="text" class="form-control input-sm text-right" id="txtnVenComLineCantidad" name="nVenComLineCantidad" maxlength="10">
                <span class="input-group-btn">
                    <button type="button" class="btn btn-success btn-sm rounded" id="btnAddProduct" data-toggle="tooltip" data-placement="top" data-title="Agregar"><i class="glyphicon glyphicon-plus"></i></button>
                </span>
            </div>
        </div>
       <label for="txtnComComLineImporte" class="col-sm-1 control-label">SubTotal</label>
        <div class="col-sm-2"> 
             <input type="text" class="form-control input-sm" id="txtnVenComLineImporte" name="nVenComLineImporte" readonly="readonly" />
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
         <tbody id="list_item_venta"></tbody>
         <tfoot>
          <tr>
            <td></td>             
            <td></td> 
            <td></td> 
            <td class="text-right" style="vertical-align: middle;">I.G.V</td> 
            <td colspan="2"><div class="col-sm-12">   
              <select class="form-control input-sm" id="cbonTipoCalculoIgvID">
                <option value="1" codigo="01">IGV Incluido</option>
                <option value="2" codigo="02" selected="selected">IGV Disgregado</option>  
                <option value="3" codigo="03">SIN IGV</option>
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
        <button type="button" class="btn btn-rounded btn-primary btn-sm" id="btnInsUpComprobante"><i class="fa fa-floppy-o"></i>&nbsp;&nbsp;<span>Guardar</span></button>
      </div>
    </div>
</form>