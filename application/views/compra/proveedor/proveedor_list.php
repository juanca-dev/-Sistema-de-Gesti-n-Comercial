<form class="form-horizontal mt-10" id="FrmBusqueda" name="FrmBusqueda">
<div class="row">
   <div class="col-sm-12">      
        <div class="form-group">
        <label for="txtscPerDocNro" class="col-sm-2 control-label">Ruc</label>
        <div class="col-sm-2">         
          <input type="text" class="form-control input-sm" id="txtscPerDocNro" name="scPerDocNro"/>         
        </div>
         <label for="txtscPerFullName" class="col-sm-2 control-label">Razón social</label>
        <div class="col-sm-5">
           <input type="text" class="form-control input-sm" id="txtscPerFullName" name="scPerFullName"/>
         </div>     
    </div>  
   </div> 
   <div class="col-sm-12">
   <div class="table-responsive">          
     <table class="table table-custom" id="dtProveedor">
       <thead>
        <tr>                    
         <th style="width:10%;" class="text-center">RUC</th>
         <th style="width:20%;">Razón social</th>
         <th style="width:10%;" class="text-center">Fec.Actividad</th>
         <th style="width:13%;" class="text-center">Tipo contribuyente</th>
         <th style="width:10%;" class="text-center">Estado contribuyente</th> 
         <th style="width:18%;">Dirección</th>  
         <th style="width:9%;" class="text-center">Estado</th>
         <th style="width:10%;" class="no-sort text-center" colspan="2">Opciones</th>
       </tr>
      </thead>
      <tbody id="result_list_Proveedor"></tbody>
     </table>
   </div> 
  </div>
</div>
</form>