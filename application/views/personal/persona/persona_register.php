 <form class="form-horizontal mt-10" role="form" id="FrmPersonal">
    <div class="form-group">
       <label for="txtnPersonaID" class="col-sm-3 control-label">Código</label>
       <div class="col-sm-3">
          <input type="text" class="form-control input-sm" id="txtnPersonaID" name="nPersonaID" disabled="disabled" value="GENERADO" />
       </div>      
      
    </div>
    <div class="form-group">
       <label for="txtcPerNombre" class="col-sm-3 control-label">DNI</label>
       <div class="col-sm-3"> 
         <div class="input-group col-xs-12 col-sm-12 col-md-12 col-lg-12">
         <input type="text" class="form-control input-sm" id="txtcPerDocNro" name="cPerDocNro" maxlength="8"/>
          <span class="input-group-btn">
            <button class="btn btn-cyan btn-sm" type="button" id="btnBusNroDoc" data-toggle="tooltip" data-placement="top" data-title="Buscar DNI" data-original-title="Buscar DNI"><i class="fa fa-search" id="iconBusNroDoc"></i></button>
          </span>
       </div>
      </div>  
       <label for="chkbPerEstado" class="col-sm-2 control-label">Estado</label>
       <div class="col-sm-4">
         <label class="checkbox checkbox-custom-alt">
          <input type="checkbox" checked="checked" id="chkbPerEstado" name="bPerEstado"><i></i>Activo
         </label>     
    </div>    
    </div>
    <div class="form-group">
      <label class="col-sm-3 control-label">Fecha nacimiento</label>
      <div class="col-sm-3"> 
          <div class="input-group">
              <input type='date' class="form-control input-sm" id="txtdPerFecNacimiento" name="dPerFecNacimiento"/>
              <span class="input-group-addon">
                  <span class="fa fa-calendar"></span>
              </span>
          </div>
      </div>
      <label for="txtcPerNombre" class="col-sm-2 control-label">Nombres</label>
       <div class="col-sm-3"> 
         <input type="text" class="form-control input-sm" id="txtcPerNombre" name="cPerNombre" maxlength="40"/>
       </div>
    </div> 
    <div class="form-group">
       <label for="txtcPerNombre" class="col-sm-3 control-label">Apellido paterno</label>
       <div class="col-sm-3"> 
         <input type="text" class="form-control input-sm" id="txtcPerNatApePaterno" name="cPerNatApePaterno" maxlength="20"/>
       </div> 
       <label for="txtcPerNombre" class="col-sm-2 control-label">Apellido materno</label>
       <div class="col-sm-3"> 
         <input type="text" class="form-control input-sm" id="txtcPerNatApeMaterno" name="cPerNatApeMaterno" maxlength="20"/>
       </div>
    </div> 
   <div class="form-group">
       <label for="txtcPerNombre" class="col-sm-3 control-label">Sexo</label>
       <div class="col-sm-3"> 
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
       <label for="txtcPerNombre" class="col-sm-2 control-label">Estado civil</label>
       <div class="col-sm-3"> 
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
     <div class="form-group">
       <label for="txtcPerDireccion" class="col-sm-3 control-label">Dirección</label>
       <div class="col-sm-8"> 
         <input type="text" class="form-control input-sm" id="txtcPerDireccion" name="cPerDireccion" maxlength="200"/>
       </div>
    </div>   
    <div class="form-group">
       <div class="col-sm-offset-3 col-sm-9">
        <button type="button" class="btn btn-rounded btn-default btn-sm" id="btnNuevaPersonal"><i class="fa fa-file-o"></i>&nbsp;&nbsp;Nuevo</button>&nbsp;
        <button type="button" class="btn btn-rounded btn-primary btn-sm" id="btnInsertarPersonal"><i class="fa fa-floppy-o"></i>&nbsp;&nbsp;<span>Guardar</span></button>
      </div>
    </div>
</form>
<script type="text/javascript">
$(document).ready(function() {
    
    // 1. Evento para el botón de búsqueda de DNI
    $("#btnBusNroDoc").click(function(e) {
        e.preventDefault();
        
        var dni = $("#txtcPerDocNro").val();
        
        // Validación básica de longitud
        if (dni.length != 8) {
            alert("Por favor, ingrese un DNI válido de 8 dígitos.");
            return;
        }

        // Efecto visual de carga
        var icon = $("#iconBusNroDoc");
        icon.removeClass("fa-search").addClass("fa-spinner fa-spin");
        $("#btnBusNroDoc").prop("disabled", true);

        $.ajax({
    // ESTA ES LA RUTA CORRECTA A TU LARAGON
    url: "<?php echo base_url(); ?>persona/natural/consultaDni",
    type: "POST",
    data: { cPerDocNro: dni }, // El nombre debe coincidir con el controlador
    dataType: "json",
    success: function(response) {
        // Decolecta devuelve nombres, apellidoPaterno, apellidoMaterno
        if (response.nombres) {
            $("#txtcPerNombre").val(response.nombres);
            $("#txtcPerNatApePaterno").val(response.apellidoPaterno);
            $("#txtcPerNatApeMaterno").val(response.apellidoMaterno);
        } else {
            alert("No se encontraron datos.");
        }
    },
    error: function() {
        alert("Error al conectar con tu controlador PHP.");
    }
});
    });

    // 2. Limpiar formulario (Opcional: para el botón 'Nuevo')
    $("#btnNuevaPersonal").click(function(){
        $("#FrmPersonal")[0].reset();
        $("#txtnPersonaID").val("GENERADO");
    });

});
</script>

