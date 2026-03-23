   <form class="form-horizontal" id="step1" name="step1" role="form">
   <section class="tile">
      <div class="tile-body">
        <div class="col-sm-12">
              <div class="form-group">
                <label for="cbosnCatCodigo" class="col-sm-2 control-label">Personal</label>
                <div class="col-sm-8">
                    <select id="cbosnPersonaID" name="snPersonaID">
                      <?php 
                       if(isset($Personal)){
                          if(count($Personal)>0){
                            ?>
                             <option value="0">Eligar un personal</option>
                            <?php
                             for($i=0;$i<count($Personal);$i++){
                             ?>
                               <option value="<?php echo $Personal[$i]['nPersonaID']; ?>"><?php echo $Personal[$i]['cPerDocNro']." - ".$Personal[$i]['cPerFullName']; ?></option>
                            <?php
                            }
                           }
                           else{
                              ?>
                          <?php }
                        }
                      ?>
                    </select>
                </div>  
                  <div class="col-sm-2">
        <button type="button" class="btn btn-default" id="btnNuevaContrato" data-toggle="tooltip" data-placement="top" data-title="Agregar contrato" data-original-title="Agregar contrato"><i class="fa fa-plus"></i>&nbsp;&nbsp;Nuevo</button>
      </div>

            </div>
        </div>
        <div class="table-responsive">          
          <table class="table table-custom" id="dtContrato">
            <thead>
                <tr>                    
                  <th class="col-sm-1 text-center">Codigo</th>
                  <th class="col-sm-2 text-center">Fecha ingreso</th>  
                  <th class="col-sm-2 text-center">Fecha termino</th>
                  <th class="col-sm-2 text-center">Area</th>
                  <th class="col-sm-3 text-center">Cargo</th>
                  <th class="col-sm-1 text-center">Estado</th>
                  <th class="col-sm-1 no-sort text-center" colspan="2">Opciones</th>
                </tr>
            </thead>
            <tbody id="result_list_contrato"></tbody>
        </table>
      </div>
    </div>
   </section>
 </form>