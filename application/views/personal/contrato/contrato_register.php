 <form class="form-horizontal mt-10" role="form" id="FrmContrato">
    <div class="form-group">
       <label for="txtnPerContratoID" class="col-sm-3 control-label">Codigo</label>
       <div class="col-sm-3">
          <input type="text" class="form-control input-sm" id="txtnPerContratoID" name="nPerContratoID" disabled="disabled" value="GENERADO" />
       </div>      
       <label for="chkbPerEstado" class="col-sm-2 control-label">Estado</label>
       <div class="col-sm-4">
         <label class="checkbox checkbox-custom-alt">
          <input type="checkbox" checked="checked"  disabled="disabled" id="chknPerConEstado" name="nPerConEstado"><i></i>Activo
         </label>     
    </div>    
    </div> 
    <div class="form-group">    
      <label class="col-sm-3 control-label">Fecha inicio</label>
      <div class="col-sm-4"> 
          <div class="input-group">
              <input type='date' class="form-control input-sm" id="txtdPerConFecIngreso" name="dPerConFecIngreso"/>
              <span class="input-group-addon">
                  <span class="fa fa-calendar"></span>
              </span>
          </div>
      </div>
    </div>
    <div class="form-group">    
      <label class="col-sm-3 control-label">Fecha fin</label>
      <div class="col-sm-4"> 
          <div class="input-group">
              <input type='date' class="form-control input-sm" id="txtdPerConFecTermino" name="dPerConFecTermino"/>
              <span class="input-group-addon">
                  <span class="fa fa-calendar"></span>
              </span>
          </div>
      </div>
    </div>
   <div class="form-group">
       <label for="txtcPerNombre" class="col-sm-3 control-label">Area</label>
       <div class="col-sm-7"> 
        <select class="form-control input-sm" id="cbonAreaID" name="nAreaID">
           <?php 
                   if(isset($Area)){
                     if(count($Area)>0){
                       ?>
                      <option value="">Seleccionar</option>
                      <?php
                      for ($i=0;$i<count($Area);$i++) {
                      ?>
                      <option value="<?php echo $Area[$i]['nAreaID'] ?>"><?php echo $Area[$i]['cAreaNombre'] ?></option>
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
      <label for="txtcPerNombre" class="col-sm-3 control-label">Cargo</label>
       <div class="col-sm-7"> 
         <select type="text" class="form-control input-sm" id="cbonCargoID" name="nCargoID">
                   <?php 
                   if(isset($Cargo)){
                     if(count($Cargo)>0){
                       ?>
                      <option value="">Seleccionar</option>
                      <?php
                      foreach ($Cargo as $Index => $Row) {
                      ?>
                      <option value="<?php echo $Row['nCargoID'] ?>"><?php echo $Row['cCargoNombre'] ?></option>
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
       <div class="col-sm-offset-3 col-sm-9">
        <button type="button" class="btn btn-rounded btn-default btn-sm" id="btnRetornarBusqueda"><i class="fa fa-chevron-circle-left"></i>&nbsp;&nbsp;Retornar</button>&nbsp;
        <button type="button" class="btn btn-rounded btn-primary btn-sm" id="btnInsertarContrato"><i class="fa fa-floppy-o"></i>&nbsp;&nbsp;<span>Guardar</span></button>
      </div>
    </div>
</form>