<div class="col-md-6">  
   <section class="panel panel-default">      
      <div class="panel-heading">
        <h2 class="panel-title custom-font"><i class="glyphicon glyphicon-book"></i>&nbsp;&nbsp;<strong>Formulario</strong></h2>
      </div> 
      <div class="panel-body">
         <form class="form-horizontal" role="form" id="FrmCargo">
            <div class="form-group">
               <label for="txtnCargoCodigo" class="col-sm-3 control-label">Código</label>
               <div class="col-sm-4">
                  <input type="text" class="form-control input-sm" id="txtnCargoCodigo" name="nCargoCodigo" disabled="disabled" value="GENERADO" />
                </div>
            </div>
            <div class="form-group">
                <label for="txtcCargoNombre" class="col-sm-3 control-label">Cargo</label>
                <div class="col-sm-8"> 
                    <input type="text" class="form-control input-sm" id="txtcCargoNombre" name="cCargoNombre" maxlength="30" />
                </div>
            </div>
            <div class="form-group">
              <label for="chkbCargoEstado" class="col-sm-3 control-label">Estado</label>
                <div class="col-sm-5">
                 <label class="checkbox checkbox-custom-alt">
                    <input type="checkbox" checked="checked" id="chkbCargoEstado" name="bCargoEstado"><i></i>Activo
                 </label> 
                </div>
            </div>
            <div class="form-group">
                <div class="col-sm-offset-3 col-sm-9">
                   <button type="button" class="btn btn-default btn-sm" id="btnNuevaCargo"><i class="fa fa-file-o"></i>&nbsp;&nbsp;Nuevo</button>&nbsp;
                   <button type="button" class="btn btn-primary btn-sm" id="btnInsertarCargo"><i class="fa fa-floppy-o"></i>&nbsp;&nbsp;<span>Guardar</span></button>
              </div>
            </div>
        </form>
    </div>
   </section>
</div>
<div class="col-md-6">  
   <form class="form-horizontal" role="form">
   <section class="panel panel-default">      
      <div class="panel-heading">
        <h2 class="panel-title custom-font"><i class="fa fa-table"></i>&nbsp;&nbsp;<strong>Listado </strong></h2>
      </div> 
      <div class="panel-body">
        <div class="col-sm-12">
              <div class="form-group">
                <label for="txtcCargoNombre" class="col-sm-2 control-label">Cargo</label>
                <div class="col-sm-9">
                    <input type="text" class="form-control input-sm" id="txtscCargoNombre" name="scCargoNombre" maxlength="30" />
                </div>
            </div>
        </div>
        <div class="table-responsive">          
          <table class="table table-custom" id="dtCargo">
            <thead>
                <tr>
                  <th class="col-sm-1 no-sort text-center" colspan="2">Opciones</th>
                  <th class="col-sm-1 text-center">Código</th>
                  <th class="col-sm-4 text-center">Cargo</th>
                  <th class="col-sm-3 text-center">F.Registro</th>
                  <th class="col-sm-3 text-center">Estado</th>
                </tr>
            </thead>
            <tbody id="result_list_cargo"></tbody>
        </table>
      </div>
    </div>
   </section>
 </form>
</div>