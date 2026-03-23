<div class="col-md-5">  
   <section class="panel panel-default">      
      <div class="panel-heading">
        <h2 class="panel-title custom-font"><i class="glyphicon glyphicon-book"></i>&nbsp;&nbsp;<strong>Formulario</strong></h2>
      </div> 
      <div class="panel-body">
         <form class="form-horizontal" role="form" id="FrmSerie">
            <div class="form-group">
               <label class="col-sm-3 control-label">Código</label>
               <div class="col-sm-4">
                  <input type="text" class="form-control input-sm" id="txtnVenSerieCodigo" name="nVenSerieCodigo" disabled="disabled" value="GENERADO" />
                </div>
            </div>
            <div class="form-group">
              <label class="col-sm-3 control-label">Tipo</label>
              <div class="col-sm-9">
                <label class="checkbox-inline checkbox-custom">
               <input name="nVenSerieTipoEmision" id="optElectronica" checked="checked" type="radio" value="1"/><i></i>Electrónica
               </label>
              <label class="checkbox-inline checkbox-custom">
               <input name="nVenSerieTipoEmision" id="optFisica" type="radio" value="2"/><i></i>Física
              </label>
              <label class="checkbox-inline checkbox-custom hidden">
               <input name="nVenSerieTipoEmision" id="optManual" type="radio" value="3"/><i></i>Manual
              </label>
              </div>
            </div>
             <div class="form-group notfile">
                <label for="cbonVenSerieTipoComprobante" class="col-sm-3 control-label">Comprobante</label>
                <div class="col-sm-8">
                    <select class="form-control input-sm" id="cbonVenSerieTipoComprobante" name="nVenSerieTipoComprobante">
                  <?php 
                   if(isset($TipoComprobante)){
                     if(count($TipoComprobante)>0){
                       ?>
                      <option value="">Seleccionar</option>
                      <?php
                      foreach ($TipoComprobante as $Index => $Row) {
                      ?>
                      <option value="<?php echo $Row['nConValor'] ?>"><?php echo $Row['cConDescripcion'] ?></option>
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
               <label for="txtcVenSerieNumero" class="col-sm-3 control-label">Serie</label>
                <div class="col-sm-6"> 
                    <input type="text" class="form-control input-sm" id="txtcVenSerieNumero" name="cVenSerieNumero" maxlength="4" />
                </div>
            </div>
           <div class="form-group">
                <label for="txtnVenSerieCorrelativo" class="col-sm-3 control-label">Nro Actual</label>
                <div class="col-sm-6"> 
                    <input type="text" class="form-control input-sm" id="txtnVenSerieCorrelativo" name="nVenSerieCorrelativo" maxlength="8" />
                </div>
            </div>
            <div class="form-group">
                <label for="txtcVenSerieFormatoCorrelativo" class="col-sm-3 control-label">Formato</label>
                <div class="col-sm-6"> 
                    <input type="text" class="form-control input-sm" id="txtcVenSerieFormatoCorrelativo" name="cVenSerieFormatoCorrelativo" maxlength="8" value="00000000" />
                </div>
            </div>
            <div class="form-group">
                <label for="txtnVenSerieInicia" class="col-sm-3 control-label">Inicia</label>
                <div class="col-sm-6"> 
                    <input type="text" class="form-control input-sm" id="txtnVenSerieInicia" name="nVenSerieInicia" maxlength="8" />
                </div>
            </div>
             <div class="form-group">
                <label for="txtnVenSerieTermina" class="col-sm-3 control-label">Termina</label>
                <div class="col-sm-6"> 
                  <input type="text" class="form-control input-sm" id="txtnVenSerieTermina" name="nVenSerieTermina" maxlength="8" value="99999999" />
                </div>
            </div>
            <div class="form-group">
              <label for="chkbVenSerieEstado" class="col-sm-3 control-label">Estado</label>
                <div class="col-sm-5">
                 <label class="checkbox checkbox-custom-alt">
                    <input type="checkbox" checked="checked" id="chkbVenSerieEstado" name="bVenSerieEstado"><i></i>Activo
                 </label> 
                </div>
            </div>
            <div class="form-group">
                <div class="col-sm-offset-3 col-sm-9">
                   <button type="button" class="btn btn-default btn-sm" id="btnNewSerie"><i class="fa fa-file-o"></i>&nbsp;&nbsp;Nuevo</button>&nbsp;
                   <button type="button" class="btn btn-primary btn-sm" id="btnInsUpdSerie"><i class="fa fa-floppy-o"></i>&nbsp;&nbsp;<span>Guardar</span></button>
              </div>
            </div>
        </form>
    </div>
   </section>
</div>
<div class="col-md-7">  
   <form class="form-horizontal" role="form">
   <section class="panel panel-default">      
      <div class="panel-heading">
        <h2 class="panel-title custom-font"><i class="fa fa-table"></i>&nbsp;&nbsp;<strong>Listado </strong></h2>
      </div> 
      <div class="panel-body">
        <div class="col-sm-12">
          <div class="form-group">
          <label for="cbosnCatCodigo" class="col-sm-2 control-label">Comprobante</label>
              <div class="col-sm-5">
                    <select class="form-control input-sm" id="cbosnVenSerieTipoComprobante" name="snVenSerieTipoComprobante">
                       <?php 
                   if(isset($TipoComprobante)){
                     if(count($TipoComprobante)>0){
                       ?>
                      <option value="0">TODOS</option>
                      <?php
                      foreach ($TipoComprobante as $Index => $Row) {
                      ?>
                      <option value="<?php echo $Row['nConValor'] ?>"><?php echo $Row['cConDescripcion'] ?></option>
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
           <label for="txtcCatNombre" class="col-sm-1 control-label">Serie</label>
           <div class="col-sm-4">
              <input type="text" class="form-control input-sm" id="txtscVenSerieNumero" name="scVenSerieNumero" maxlength="4" />
           </div>
          </div>
        </div>
        <div class="table-responsive">          
          <table class="table table-custom" id="dtSerie">
            <thead>
                   <tr>
                     <th class="no-sort text-center" colspan="2">Acciones</th>
                     <th>Tipo</th>
                     <th>Comprobante</th>                     
                     <th>Serie</th>
                     <th>Nro<br/>Actual</th>                     
                     <th>Inicia</th>
                     <th>Termina</th>
                     <th>Estado</th>                   
                    </tr>
            </thead>
            <tbody id="result_list_serie"></tbody>
        </table>
      </div>
    </div>
   </section>
 </form>
</div>