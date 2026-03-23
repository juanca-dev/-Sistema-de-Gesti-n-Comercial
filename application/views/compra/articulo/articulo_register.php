 <form class="form-horizontal mt-10" role="form" id="FrmArticulo">
    <div class="form-group">
       <label for="cbonTipoID" class="col-sm-2 control-label">Tipo</label>
       <div class="col-sm-3"> 
         <select class="form-control input-sm" id="cbonTipoID" name="nTipoID">
           <?php 
                   if(isset($Tipo)){
                     if(count($Tipo)>0){
                       ?>
                      <option value="">Seleccionar</option>
                      <?php
                      for ($i=0;$i<count($Tipo);$i++) {
                      ?>
                      <option value="<?php echo $Tipo[$i]['nTipoID'] ?>" ><?php echo $Tipo[$i]['cTipoNombre'] ?></option>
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
       <label for="chknArtEstado" class="col-sm-1 control-label">Estado</label>
       <div class="col-sm-2">
         <label class="checkbox checkbox-custom-alt">
          <input type="checkbox" checked="checked" id="chknArtEstado" name="nArtEstado"><i></i>Activo
         </label>     
       </div> 
       <label for="txtnArticuloID" class="col-sm-1 control-label">Código</label>
       <div class="col-sm-2">         
          <input type="text" class="form-control input-sm" id="txtnArticuloID" name="nArticuloID" disabled="disabled" value="GENERADO" />
       </div>         
    </div> 
    <div class="form-group">   
       <label for="cbonCategoriaID" class="col-sm-2 control-label">Categoria</label>
       <div class="col-sm-3"> 
         <select class="form-control input-sm" id="cbonCategoriaID" name="nCategoriaID">
           <?php 
                   if(isset($Categoria)){
                     if(count($Categoria)>0){
                       ?>
                      <option value="">Seleccionar</option>
                      <?php
                      for ($i=0;$i<count($Categoria);$i++) {
                      ?>
                      <option value="<?php echo $Categoria[$i]['nCategoriaID'] ?>" ><?php echo $Categoria[$i]['cCatNombre'] ?></option>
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
       <label for="txtcArtNombre" class="col-sm-2 control-label">Nombre</label>
       <div class="col-sm-9"> 
         <input type="text" class="form-control input-sm" id="txtcArtNombre" name="cArtNombre" maxlength="150"/>
       </div>
    </div>
   <div class="form-group">
       <label for="cbonUnidadMedidaID" class="col-sm-2 control-label">Unidad Medida</label>
       <div class="col-sm-2"> 
         <select class="form-control input-sm" id="cbonUnidadMedidaID" name="nUnidadMedidaID">
           <?php 
                   if(isset($UnidadMedida)){
                     if(count($UnidadMedida)>0){
                       ?>
                      <option value="">Seleccionar</option>
                      <?php
                      for ($i=0;$i<count($UnidadMedida);$i++) {
                      ?>
                      <option value="<?php echo $UnidadMedida[$i]['nUnidadMedidaID'] ?>" cUnidMedAbreviacion="<?php echo $UnidadMedida[$i]['cUnidMedAbreviacion'] ?>"><?php echo $UnidadMedida[$i]['cUnidMedNombre'] ?></option>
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
       <label for="txtnArtPresEquivalencia" class="col-sm-1 control-label">Presentación</label>
         <div class="col-sm-3"> 
         <input type="text" class="form-control input-sm" id="txtcArtPresAbreviacion" name="cArtPresAbreviacion"/>
       </div>
       <label for="txtnArtPresEquivalencia" class="col-sm-1 control-label">Equivale</label>
       <div class="col-sm-2"> 
         <input type="number" class="form-control input-sm text-right" id="txtnArtPresEquivalencia" name="nArtPresEquivalencia" maxlength="5" value="1" />
       </div>
    </div>
    <div class="form-group">
      <label for="cbonTipoMonedaID" class="col-sm-2 control-label">Moneda</label>
      <div class="col-sm-2">
         <select class="form-control input-sm" id="cbonTipoMonedaID" name="nTipoMonedaID">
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
       <label for="txtnArtMasPreVenta" class="col-sm-1 control-label">Precio</label>
       <div class="col-sm-2"> 
         <input type="number" class="form-control input-sm text-right" id="txtnArtMasPreVenta" name="nArtMasPreVenta" />
       </div>      
       <div class="col-sm-2">
         <label class="checkbox checkbox-custom-alt">
          <input type="checkbox" checked="checked" id="chkbArtMasStockIgv" name="bArtMasStockIgv"><i></i>Afecto IGV
         </label>     
       </div> 
       <div class="col-sm-2">
         <label class="checkbox checkbox-custom-alt">
          <input type="checkbox" id="chkbArtMasStockIsc" name="bArtMasStockIsc"><i></i>Afecto ISC
         </label>     
       </div>     
    </div>
      <div class="form-group">
         <label for="txtcMasPresCodigoBarra" class="col-sm-2 control-label">Código barra</label>
      <div class="col-sm-2"> 
         <input type="text" class="form-control input-sm text-right" id="txtcMasPresCodigoBarra" name="cMasPresCodigoBarra" maxlength="10" />
       </div>
         <label for="txtcArtUNSPSCCodigo" class="col-sm-1 control-label">UNSPSC</label>
      <div class="col-sm-2"> 
         <input type="text" class="form-control input-sm text-right" id="txtcArtUNSPSCCodigo" name="cArtUNSPSCCodigo" maxlength="8" />
       </div>     
        <div class="col-sm-2">
         <label class="checkbox checkbox-custom-alt">
          <input type="checkbox" checked="checked" id="chkbArtMasStockAfecto" name="bArtMasStockAfecto"><i></i> Afecto a stock
          </label>     
       </div>  
      </div>
     <div class="form-group">
      <label for="txtnArtMasStockIni" class="col-sm-2 control-label">Stock inicial</label>
      <div class="col-sm-2"> 
         <input type="number" class="form-control input-sm text-right" id="txtnArtMasStockIni" name="nArtMasStockIni"/>
       </div>
       <label for="txtnArtMasStockMin" class="col-sm-1 control-label pr-0">Stock min</label>
      <div class="col-sm-2"> 
         <input type="number" class="form-control input-sm text-right" id="txtnArtMasStockMin" name="nArtMasStockMin"/>
       </div>
       <label for="txtnArtMasStockMax" class="col-sm-1 control-label pr-0">Stock max</label>
      <div class="col-sm-2"> 
         <input type="number" class="form-control input-sm text-right" id="txtnArtMasStockMax" name="nArtMasStockMax"/>
       </div>
       
     </div>
    <div class="form-group">
       <div class="col-sm-offset-2 col-sm-9">
        <button type="button" class="btn btn-rounded btn-default btn-sm" id="btnNuevaArticulo"><i class="fa fa-file-o"></i>&nbsp;&nbsp;Nuevo</button>&nbsp;
        <button type="button" class="btn btn-rounded btn-primary btn-sm" id="btnInsertarArticulo"><i class="fa fa-floppy-o"></i>&nbsp;&nbsp;<span>Guardar</span></button>
      </div>
    </div>
</form>