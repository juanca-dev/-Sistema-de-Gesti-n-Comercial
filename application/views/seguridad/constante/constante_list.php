   <form class="form-horizontal" id="step1" name="step1" role="form">
   <section class="tile">
      <div class="tile-body">
        <div class="col-sm-12">
              <div class="form-group">
                <label for="cbosnCatCodigo" class="col-sm-2 control-label">Constante</label>
                <div class="col-sm-8">
                    <select id="cbosnConstante" name="snConstante" class="form-control input-sm" >
                      <?php 
                       if(isset($Tablas)){
                          if(count($Tablas)>0){
                            ?>
                             <option value="0">Eligar Constante</option>
                            <?php
                             for($i=0;$i<count($Tablas);$i++){
                             ?>
                               <option value="<?php echo $Tablas[$i]['nConValor']; ?>"><?php echo $Tablas[$i]['cConDescripcion']; ?></option>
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
        <button type="button" class="btn btn-default btn-sm" id="btnAddItem" data-toggle="tooltip" data-placement="top" data-title="Agregar item" data-original-title="Agregar item"><i class="fa fa-plus"></i>&nbsp;&nbsp;Nuevo</button>
      </div>
      </div>
        </div>
        <div class="table-responsive">          
          <table class="table table-custom" id="dtConstante">
            <thead>
                <tr>                    
                  <th class="col-sm-1 text-center">Codigo</th>
                  <th class="col-sm-1 text-center">Valor</th>
                  <th class="col-sm-1 text-center">Abreviación</th>  
                  <th class="col-sm-3 text-center">Descripcion</th>
                  <th class="col-sm-2 text-center">Fecha Registro</th>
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