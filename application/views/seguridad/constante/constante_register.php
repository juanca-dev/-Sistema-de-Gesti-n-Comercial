 <form class="form-horizontal mt-10" role="form" id="FrmConstante">
    <div class="form-group">
       <label for="txtnConValor" class="col-sm-3 control-label">Codigo</label>
       <div class="col-sm-2">
          <input type="hidden" name="cConAccion" id="hdcConAccion" value="INSERT"/>
          <input type="text" class="form-control input-sm" id="txtnConValor" name="nConValor" maxlength="4" />
       </div>      
       <label for="chknConEstado" class="col-sm-2 control-label">Estado</label>
       <div class="col-sm-4">
         <label class="checkbox checkbox-custom-alt">
          <input type="checkbox" checked="checked" id="chknConEstado" name="nConEstado"><i></i>Activo
         </label>     
    </div>    
    </div> 
    <div class="form-group">    
      <label for="txtcConDescripcion" class="col-sm-3 control-label">Descripción</label>
      <div class="col-sm-8"> 
          <input type='text' class="form-control input-sm" id="txtcConDescripcion" name="cConDescripcion" maxlength="200"/>
      </div>
    </div>
    <div class="form-group">    
      <label for="txtcConAbreviacion" class="col-sm-3 control-label">Abreviación</label>
      <div class="col-sm-4"> 
           <input type='text' class="form-control input-sm" id="txtcConAbreviacion" name="cConAbreviacion" maxlength="20" />
      </div>
    </div>    
    <div class="form-group">
       <div class="col-sm-offset-3 col-sm-9">
        <button type="button" class="btn btn-rounded btn-default btn-sm" id="btnRetornarBusqueda"><i class="fa fa-chevron-circle-left"></i>&nbsp;&nbsp;Retornar</button>&nbsp;
        <button type="button" class="btn btn-rounded btn-primary btn-sm" id="btnInsertarConstante"><i class="fa fa-floppy-o"></i>&nbsp;&nbsp;<span>Guardar</span></button>
      </div>
    </div>
</form>