<form class="form-horizontal mt-10" id="FrmBusqueda" name="FrmBusqueda">
<div class="row">
   <div class="col-sm-12">      
        <div class="form-group">
        <label for="txtscArtNombre" class="col-sm-2 control-label">Nombre</label>
        <div class="col-sm-5">         
          <input type="text" class="form-control input-sm" id="txtscArtNombre" name="scArtNombre"/>         
        </div>
         <label for="cbosnCategoriaID" class="col-sm-1 control-label">Categoria</label>
        <div class="col-sm-3">
            <select class="form-control input-sm" id="cbosnCategoriaID" name="snCategoriaID">
           <?php 
                   if(isset($Categoria)){
                     if(count($Categoria)>0){
                       ?>
                      <option value="0">Todas</option>
                      <?php
                      for ($i=0;$i<count($Categoria);$i++) {
                      ?>
                      <option value="<?php echo $Categoria[$i]['nCategoriaID'] ?>" ><?php echo $Categoria[$i]['cCatNombre'] ?></option>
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
   </div> 
   <div class="col-sm-12">
   <div class="table-responsive">          
     <table class="table table-custom" id="dtArticulo">
       <thead>
        <tr>                    
         <th style="width:10%;" class="text-center">Código</th>
         <th style="width:30%;" class="text-center">Nombre</th>
         <th style="width:11%;" class="text-left">Categoria</th>
         <th style="width:10%;" class="text-center">Unidad</th> 
         <th style="width:10%;" class="text-center">Moneda</th> 
         <th style="width:10%;" class="text-center">Precio</th> 
         <th style="width:10%;" class="text-center">Estado</th>
         <th style="width:9%;" class="no-sort text-center" colspan="3">Opciones</th>
       </tr>
      </thead>
      <tbody id="result_list_articulo"></tbody>
     </table>
   </div> 
  </div>
</div>
</form>