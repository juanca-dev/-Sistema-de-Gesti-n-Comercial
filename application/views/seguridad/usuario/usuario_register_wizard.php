<div class="col-md-5">
<div id="rootwizard" class="tab-container tab-wizard">
    <ul class="nav nav-tabs nav-justified nav-pills">
       <li class="active"><a href="#Persona" data-toggle="tab"><i class="fa fa-table"></i>&nbsp;&nbsp;Persona<span class="badge badge-default pull-right wizard-step">1</span></a>
       </li>
       <li><a href="#Usuario" data-toggle="tab"><i class="fa fa-clipboard"></i>&nbsp;&nbsp;Usuario<span class="badge badge-default pull-right wizard-step">2</span></a></li>
        <li><a href="#Permiso" data-toggle="tab"><i class="fa fa-clipboard"></i>&nbsp;Permiso<span class="badge badge-default pull-right wizard-step">3</span></a></li>
    </ul>
     <div class="tab-content">
         <div class="tab-pane active" id="Persona">
            <form class="form-horizontal" role="form" id="FrmPersona">
                  <div class="form-group">
                     <label class="col-sm-3 control-label">Código</label>
                     <div class="col-sm-4">
                        <input type="hidden" id="hdcAccion" value="INSERT"/>
                        <input type="text" class="form-control input-sm" id="txtnPerCodigo" name="nPerCodigo" disabled="disabled" value="GENERADO" />
                      </div>
                  </div>
                  <div class="form-group">
                    <label for="cbocPerDocTipo" class="col-sm-3 control-label">Tipo Doc</label>
                    <div class="col-sm-8"> 
                       <select class="form-control input-sm" id="cbocPerDocTipo" name="cPerDocTipo" disabled="disabled">
                         <option value="">Seleccionar</option>
                         <option value="0" tabindex="11">0:DOC.TRIB.NO.DOM.SIN.RUC</option>
                         <option value="1" tabindex="8" selected="selected">1:DOC.NACIONAL DE IDENTIDAD</option>
                         <option value="4" tabindex="8">4:CARNET DE EXTRANJERIA</option>
                         <option value="6" tabindex="11">6:REG.UNICO DE CONTRIBUYENTES</option>
                         <option value="7" tabindex="11">7:PASAPORTE</option>
                         <option value="A" tabindex="11">A:CED.DIPLOMATICA DE IDENTIDAD</option>
                       </select>
                    </div>
                  </div>   
                  <div class="form-group">
                      <label for="txtcPerDocNro" class="col-sm-3 control-label">Nro Doc</label>
                      <div class="col-sm-8"> 
                        <div class="input-group col-xs-12 col-sm-12 col-md-12 col-lg-12">         
                          <input type="text" class="form-control input-sm" id="txtcPerDocNro" name="cPerDocNro" maxlength="8"/>
                           <span class="input-group-btn">
                             <button class="btn btn-cyan btn-sm" style="margin-left: 5px" type="button" id="btnBusPersona" data-toggle="tooltip" data-placement="top" data-title="Buscar persona" data-original-title="Buscar persona"><i class="fa fa-search" id="iconBusPersona"></i>&nbsp;Buscar</button>
                           </span>
                        </div>
                      </div>
                  </div>
                 <div class="form-group">
                      <label for="txtcPerApePaterno" class="col-sm-3 control-label">Ape.Paterno</label>
                      <div class="col-sm-8"> 
                          <input type="text" class="form-control input-sm" id="txtcPerApePaterno" name="cPerApePaterno" maxlength="20" />
                      </div>
                  </div>
                 <div class="form-group">
                      <label for="txtcPerApeMaterno" class="col-sm-3 control-label">Ape.Materno</label>
                      <div class="col-sm-8"> 
                          <input type="text" class="form-control input-sm" id="txtcPerApeMaterno" name="cPerApeMaterno" maxlength="20" />
                      </div>
                  </div>
                  <div class="form-group">
                      <label for="txtcPerNombre" class="col-sm-3 control-label">Nombres</label>
                      <div class="col-sm-8"> 
                          <input type="text" class="form-control input-sm" id="txtcPerNombre" name="cPerNombre" maxlength="45" />
                      </div>
                  </div>                                        
              </form>
         </div>
         <div class="tab-pane" id="Usuario">      
             <form class="form-horizontal" role="form" id="FrmUsuario">                 
                  <div class="form-group">
                      <label for="txtcCatNombre" class="col-sm-2 control-label">Persona</label>
                      <div class="col-sm-10"> 
                          <input type="text" class="form-control input-sm" id="txtcPerFulName" name="cPerFullName" maxlength="50" disabled="disabled" />
                      </div>
                  </div>
                 <div class="form-group">
                      <label for="txtcUsuUsuario" class="col-sm-2 control-label">Usuario</label>
                      <div class="col-sm-6"> 
                          <input type="text" class="form-control input-sm" id="txtcUsuUsuario" name="cUsuUsuario" maxlength="15" />
                      </div>
                  </div>
                  <div class="form-group">
                      <label for="txtcUsuClave" class="col-sm-2 control-label">Clave</label>
                      <div class="col-sm-5"> 
                          <input type="password" class="form-control input-sm" id="txtcUsuClave" name="cUsuClave" maxlength="10"/>
                      </div>
                  </div>
                  <div class="form-group">
                    <label for="chkbUsuEstado" class="col-sm-2 control-label">Estado</label>
                      <div class="col-sm-5">
                       <label class="checkbox checkbox-custom-alt">
                          <input type="checkbox" checked="checked" id="chkbUsuEstado" name="bUsuEstado"><i></i>Activo
                       </label> 
                      </div>
                  </div>                  
              </form>
         </div>
         <div class="tab-pane" id="Permiso">
              <div class="col-sm-12 mb-10" id="TreeViewPermiso"></div>
         </div>                  
         <ul class="pager wizard">
           <li class="previous"><button class="btn btn-rounded-10 btn-ef btn-ef-2 btn-ef-2-amethyst btn-ef-2a mb-10 btn-sm"><i class="fa fa-reply"></i>&nbsp;&nbsp;Retornar</button></li>
            <li><button class="btn btn-rounded-40 btn-ef btn-ef-2 btn-ef-2-default btn-ef-2a mb-10 ml-10 btn-sm" id="btnNewUsuario">&nbsp;&nbsp;<i class="fa fa-file"></i>&nbsp;&nbsp;Nuevo&nbsp;&nbsp;&nbsp;&nbsp;</button></li>
           <li class="next"><button class="btn btn-rounded-40 btn-ef btn-ef-2 btn-ef-2-cyan btn-ef-2a mb-10 ml-10 btn-sm"><i class="fa fa-share"></i>&nbsp;&nbsp;Siguiente</button></li>
           <li class="next finish" style="display:none;"><button type="button" class="btn btn-rounded-10 btn-ef btn-ef-2 btn-ef-2-success btn-ef-2a mb-10 btn-sm" id="btnInsUpdUsuario"><i class="glyphicon glyphicon-ok"></i>&nbsp;&nbsp;&nbsp;<span>Guardar</span>&nbsp;</button></li>
         </ul>
     </div>
</div>
</div>