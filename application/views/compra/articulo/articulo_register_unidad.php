 <form class="form-horizontal mt-10" role="form" id="FrmEquivalencia">
  <div class="row">
    <div class="col-sm-12">
    <div class="form-group">
       <input type="hidden" name="nArtPresentacionID" id="hdnArtPresentacionID"/ value="0"/>
       <input type="hidden" name="nArtMasPrecioID" id="hdnArtMasPrecioID"/ value="0/"> 
       <input type="hidden" name="nArtMasStockID" id="hdnArtMasStockID"/ value="0"/> 
       <label class="col-sm-2 control-label">Nombre</label>
       <div class="col-sm-9"> 
         <input type="hidden" name="nArticuloNewID" id="hdnArticuloNewID">
         <input type="text" class="form-control input-sm" id="txtcArtNombreTitle" readonly="readonly" />
       </div>
    </div>
    <div class="form-group">      
     
        <label for="cbonUnidadMedidaNewID" class="col-sm-2 control-label">Unidad Medida</label>
       <div class="col-sm-2"> 
         <select class="form-control input-sm" id="cbonUnidadMedidaNewID" name="nUnidadMedidaNewID">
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
        <label for="txtcArtPresAbreviacionNew" class="col-sm-1 control-label">Presentación</label>
         <div class="col-sm-3"> 
         <input type="text" class="form-control input-sm" id="txtcArtPresAbreviacionNew" name="cArtPresAbreviacionNew"/>
       </div>
       <label for="txtnArtPresEquivalenciaNew" class="col-sm-1 control-label">Equivale</label>
       <div class="col-sm-2"> 
         <input type="number" class="form-control input-sm text-right" id="txtnArtPresEquivalenciaNew" name="nArtPresEquivalenciaNew" maxlength="5" value="1" />
       </div>
       
    </div>
    <div class="form-group">
       <label for="txtnArtMasPreVentaNew" class="col-sm-2 control-label">Precio</label>
              <div class="col-sm-2"> 
         <input type="number" class="form-control input-sm text-right" id="txtnArtMasPreVentaNew" name="nArtMasPreVentaNew"/>
       </div>
   <label for="txtcMasPresCodigoBarraNew" class="col-sm-1 control-label pr-0">Cód.barra</label>
          <div class="col-sm-2"> 
         <input type="text" class="form-control input-sm text-right" id="txtcMasPresCodigoBarraNew" name="cMasPresCodigoBarraNew" maxlength="10" />
       </div>
    </div>
     <div class="form-group">
       <div class="col-sm-offset-2 col-sm-9">
        <button type="button" class="btn btn-rounded btn-default btn-sm" id="btnRetornar"><i class="fa fa-reply"></i>&nbsp;&nbsp;Retornar</button>&nbsp;
        <button type="button" class="btn btn-rounded btn-primary btn-sm" id="btnInsertarArticuloUnidad"><i class="fa fa-floppy-o"></i>&nbsp;&nbsp;<span>Guardar</span></button>
      </div>
    </div>
  </div>
     <div class="col-sm-12">
       <div class="table-responsive">          
         <table class="table table-custom" id="dtArtPresentacion">
           <thead>
            <tr>                    
             <th style="width:10%;vertical-align: middle;" class="text-center">Código</th>
             <th style="width:15%;vertical-align: middle;" class="text-left">Unidad Medida</th>
             <th style="width:15%;vertical-align: middle;" class="text-center">Presentación</th>
             <th style="width:10%;vertical-align: middle;" class="text-center">Equivalencia</th> 
             <th style="width:10%;vertical-align: middle;" class="text-center">Precio</th> 
             <th style="width:10%;vertical-align: middle;" class="text-center">Cod.Barra</th> 
             <th style="width:10%;vertical-align: middle;" class="text-center">Defecto</th> 
             <th style="width:10%;vertical-align: middle;" class="text-center">Estado</th>
             <th style="width:10%;vertical-align: middle;" class="no-sort text-center">Opciones</th>
           </tr>
          </thead>
          <tbody id="result_list_artpresentacion"></tbody>
         </table>
      </div> 
     </div>
    </div>
</form>