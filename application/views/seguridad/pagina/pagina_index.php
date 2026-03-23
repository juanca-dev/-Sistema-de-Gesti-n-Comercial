<div class="col-md-6">  
   <form class="form-horizontal" role="form">
   <section class="panel panel-default">      
      <div class="panel-heading">
        <h2 class="panel-title custom-font"><i class="fa fa-table"></i>&nbsp;&nbsp;<strong>Estructura </strong></h2>
      </div> 
      <div class="panel-body">
        <div class="col-sm-12" id="TreeView"> 
                        
        </div>        
      </div>    
   </section>
 </form>
</div>
<div class="col-md-6">  
   <section class="panel panel-default">      
      <div class="panel-heading">
        <h2 class="panel-title custom-font"><i class="glyphicon glyphicon-book"></i>&nbsp;&nbsp;<strong>Formulario</strong></h2>
      </div> 
      <div class="panel-body">
         <form class="form-horizontal" role="form" id="FrmPagina">
            <div class="form-group">
               <label for="txtnPagCodigo" class="col-sm-3 control-label">Código</label>
               <div class="col-sm-4">
                  <input type="text" class="form-control input-sm" id="txtnPagCodigo" name="nPagCodigo" disabled="disabled" value="GENERADO" />
                </div>
            </div>           
              <div class="form-group">
                <label for="txtnPagPadre" class="col-sm-3 control-label">Página padre</label>
                <div class="col-sm-8"> 
                    <input type="hidden" id="hdnPagPadre" name="nPagPadre" value="0" />
                    <input type="text" class="form-control input-sm" id="txtcPagPadre" name="cPagPadre" disabled="disabled" value="ROOT" />
                </div>
            </div>
             <div class="form-group">
                <label for="txtcPagNombre" class="col-sm-3 control-label">Nombre página</label>
                <div class="col-sm-7"> 
                    <input type="text" class="form-control input-sm" id="txtcPagNombre" name="cPagNombre" maxlength="30" />
                </div>
            </div>
            <div class="form-group">
              <label for="txtcPagNombre" class="col-sm-3 control-label">Url página</label>
              <div class="col-sm-8"> 
                    <input type="text" class="form-control input-sm" id="txtcPagUrl" name="cPagUrl" maxlength="45" />
              </div>
            </div>
             <div class="form-group">
                <label for="txtnPagOrden" class="col-sm-3 control-label">Orden página</label>
                <div class="col-sm-3"> 
                    <input type="number" class="form-control input-sm" id="txtnPagOrden" name="nPagOrden" maxlength="2" value="1" />
                </div>
            </div>
             <div class="form-group">
                <label for="txtcPagDescripcion" class="col-sm-3 control-label">Descripción página</label>
                <div class="col-sm-8">
                     <textarea class="form-control" rows="3" id="txtcPagDescripcion" name="cPagDescripcion" style="resize:none" maxlength="100"></textarea>
                </div>
            </div>
            <div class="form-group">
              <label for="chkbPagEstado" class="col-sm-3 control-label">Estado</label>
                <div class="col-sm-5">
                 <label class="checkbox checkbox-custom-alt">
                    <input type="checkbox" checked="checked" id="chkbPagEstado" name="bPagEstado"><i></i>Activo
                 </label> 
                </div>
            </div>
            <div class="form-group">
                <div class="col-sm-offset-3 col-sm-9">
                   <button type="button" class="btn btn-default btn-sm" id="btnNewPagina"><i class="fa fa-file-o"></i>&nbsp;&nbsp;Nuevo</button>&nbsp;
                   <button type="button" class="btn btn-primary btn-sm" id="btnInsUpdPagina" disabled="disabled"><i class="fa fa-floppy-o"></i>&nbsp;&nbsp;<span>Guardar</span></button>
              </div>
            </div>
        </form>
    </div>
   </section>
</div>