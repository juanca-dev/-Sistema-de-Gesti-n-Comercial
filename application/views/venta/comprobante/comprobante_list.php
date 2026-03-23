  <form class="form-horizontal" id="step1" name="step1" role="form">
 <div class="tile-body">
    <div class="row">
      <div class="col-sm-12">      
        <div class="form-group">
        <label for="txtscComComSerie" class="col-sm-2 control-label">Documento</label>
        <div class="col-sm-2">
              <input type="text" class="form-control input-sm mb-5" id="txtscVenComSerie" name="scVenComSerie" placeholder="Serie" /> 
        </div> 
         <div class="col-sm-2">
              <input type="text" class="form-control input-sm mb-5" id="txtscVenComCorrelativo" name="scVenComCorrelativo" placeholder="Numero" /> 
        </div> 
        <label for="txtscPerDocNroCliente" class="col-sm-2 control-label">Cliente</label>
        <div class="col-sm-4">         
          <input type="text" class="form-control input-sm" id="txtscPerDocNroCliente" name="scPerDocNroCliente" placeholder="N°Documento/Apellidos y Nombre"/>         
        </div>          
    </div>    
   </div>
   <div class="col-sm-12">
   <div class="table-responsive">          
     <table class="table table-custom" id="dtComprobante">
       <thead>
        <tr>                    
         <th style="width:10%;">Documento</th>
         <th style="width:10%;">Tipo</th>  
         <th style="width:10%;">Fecha</th> 
         <th style="width:34%;">Cliente</th>         
         <th style="width:10%;">Moneda</th>
         <th style="width:10%;">Importe</th>
         <th style="width:10%;">Estado</th>
         <th style="width:6%;" class="no-sort text-center" colspan="2">Acciones</th>
       </tr>
      </thead>
      <tbody id="result_list_comprobante"></tbody>
     </table>
   </div>
   </div>
  </div>
</div>
</form>