 <div id="modal_cliente" tabindex="-1" role="dialog" class="modal fade" aria-hidden="true">
   <div class="modal-dialog">
     <div class="modal-content">
       <div class="modal-header">
        <h3 class="modal-title custom-font text-center">FORMULARIO - REGISTRO DE CLIENTE</h3></div>
       <div class="modal-body">
          <form class="form-horizontal mt-10" role="form" id="FrmCliente">
          <div class="form-group">
             <label for="txtnPersonaID" class="col-sm-3 control-label">Código</label>
             <div class="col-sm-3">
                <input type="text" class="form-control input-sm" id="txtnPersonaID" name="nPersonaID" disabled="disabled" value="GENERADO" />
             </div>      
             <label for="chkbPerEstado" class="col-sm-2 control-label">Estado</label>
             <div class="col-sm-4">
               <label class="checkbox checkbox-custom-alt">
                <input type="checkbox" checked="checked" id="chkbPerEstado" name="bPerEstado"><i></i>Activo
               </label>     
          </div>    
          </div>
          <div class="form-group">
             <label for="txtcPerDocNro" class="col-sm-3 control-label" id="lblcPerDocNro">DNI</label>
             <div class="col-sm-7"> 
               <div class="input-group col-xs-12 col-sm-12 col-md-12 col-lg-12">
               <input type="text" class="form-control input-sm" id="txtcPerDocNro" name="cPerDocNro" maxlength="8"/>
                <span class="input-group-btn ">
                  <button class="btn btn-cyan btn-sm" type="button" id="btnBusNroDoc" data-toggle="tooltip" data-placement="top" data-title="Buscar DNI" data-original-title="Buscar DNI"><i class="fa fa-search" id="iconBusNroDoc"></i></button>
                  <button class="btn btn-blue btn-sm ml-10" type="button" id="btnBusNroDocApi"><i class="fa fa-user-md" id="iconBusNroDocApi"></i><span>&nbsp;&nbsp;RENIEC</span></button>
                </span>
             </div>
            </div>  
          </div>
           <div class="form-group">    
            <label class="col-sm-3 control-label">Fecha nacimiento</label>
            <div class="col-sm-4">  
                <div class="input-group">
                    <input type='date' class="form-control input-sm" id="txtdPerFecNacimiento" name="dPerFecNacimiento" value="<?php echo date("Y-m-d");?>"
                     />
                    <span class="input-group-addon">
                        <span class="fa fa-calendar"></span>
                    </span>
                </div>
            </div>
          </div>
          <div class="form-group">
             <label for="txtcPerNatApePaterno" class="col-sm-3 control-label" id="lblcPerNatApePaterno">Apellido paterno</label>
             <div class="col-sm-8"> 
               <input type="text" class="form-control input-sm" id="txtcPerNatApePaterno" name="cPerNatApePaterno" maxlength="150"/>
             </div>
          </div>
           <div class="form-group natural">
             <label for="txtcPerNatApeMaterno" class="col-sm-3 control-label">Apellido materno</label>
             <div class="col-sm-8"> 
               <input type="text" class="form-control input-sm" id="txtcPerNatApeMaterno" name="cPerNatApeMaterno" maxlength="20"/>
             </div>
          </div>
         <div class="form-group">
             <label for="txtcPerNombre" class="col-sm-3 control-label" id=lblcPerNombre>Nombres</label>
             <div class="col-sm-8"> 
               <input type="text" class="form-control input-sm" id="txtcPerNombre" name="cPerNombre" maxlength="100"/>
             </div>
          </div>    
         <div class="form-group natural">
             <label for="txtcPerNombre" class="col-sm-3 control-label">Sexo</label>
             <div class="col-sm-8"> 
               <select class="form-control input-sm" id="cbonPerNatSexo" name="nPerNatSexo">
                 <?php 
                         if(isset($Sexo)){
                           if(count($Sexo)>0){
                             ?>
                            <option value="">Seleccionar</option>
                            <?php
                            for ($i=0;$i<count($Sexo);$i++) {
                            ?>
                            <option value="<?php echo $Sexo[$i]['nConValor'] ?>"><?php echo $Sexo[$i]['cConDescripcion'] ?></option>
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
          <div class="form-group natural">
             <label for="txtcPerNombre" class="col-sm-3 control-label">Estado civil</label>
             <div class="col-sm-8"> 
               <select type="text" class="form-control input-sm" id="cbonPerNatEstadoCivil" name="nPerNatEstadoCivil">
                         <?php 
                         if(isset($EstadoCivil)){
                           if(count($EstadoCivil)>0){
                             ?>
                            <option value="">Seleccionar</option>
                            <?php
                            foreach ($EstadoCivil as $Index => $Row) {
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
         <div class="form-group juridica">
             <label for="txtcPerNombre" class="col-sm-3 control-label">Tipo contribuyente</label>
             <div class="col-sm-8"> 
               <select class="form-control input-sm" id="cbonPerJurTipo" name="nPerJurTipo">
                 <?php 
                         if(isset($TipoContribuyente)){
                           if(count($TipoContribuyente)>0){
                             ?>
                            <option value="">Seleccionar</option>
                            <?php
                            for ($i=0;$i<count($TipoContribuyente);$i++) {
                            ?>
                            <option value="<?php echo $TipoContribuyente[$i]['nConValor'] ?>"><?php echo $TipoContribuyente[$i]['cConDescripcion'] ?></option>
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
          <div class="form-group juridica">
             <label for="txtcPerNombre" class="col-sm-3 control-label">Estado contribuyente</label>
             <div class="col-sm-8"> 
               <select type="text" class="form-control input-sm" id="cbonPerJurEstado" name="nPerJurEstado">
                         <?php 
                         if(isset($EstadoContribuyente)){
                           if(count($EstadoContribuyente)>0){
                             ?>
                            <option value="">Seleccionar</option>
                            <?php
                            foreach ($EstadoContribuyente as $Index => $Row) {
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
             <label for="txtcPerDireccion" class="col-sm-3 control-label">Dirección</label>
             <div class="col-sm-8"> 
               <input type="text" class="form-control input-sm" id="txtcPerDireccion" name="cPerDireccion" maxlength="200"/>
             </div>
          </div> 
      </form>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-primary btn-ef btn-ef-3 btn-ef-3c" id="btnInsertarCliente"><i class="fa fa-check"></i> Guardar</button>
           <button type="button" data-dismiss="modal" class="btn btn-danger btn-ef btn-ef-4 btn-ef-4c"><i class="fa fa-times"></i>Cerrar</button>
         </div>
      </div>
 </div>
</div>