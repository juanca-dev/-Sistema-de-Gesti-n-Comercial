<form class="form-horizontal mt-10" id="FrmBusqueda" name="FrmBusqueda">
<div class="row">
   <div class="col-sm-12">      
        <div class="form-group">
        <label for="txtscComComSerie" class="col-sm-2 control-label">Documento</label>
        <div class="col-sm-2">
              <input type="text" class="form-control input-sm mb-5" id="txtscComComNroSerie" name="scComComNroSerie" placeholder="Serie" /> 
        </div> 
         <div class="col-sm-2">
              <input type="text" class="form-control input-sm mb-5" id="txtscComComNroCorrelativo" name="scComComNroCorrelativo" placeholder="Numero" /> 
        </div> 
        <label for="txtscPerDocNroRazSocial" class="col-sm-2 control-label">Ruc/Razón social</label>
        <div class="col-sm-4">         
          <input type="text" class="form-control input-sm" id="txtscPerDocNroRazSocial" name="scPerDocNroRazSocial" />         
        </div>          
    </div>  
   </div> 
   <div class="col-sm-12">
   <div class="table-responsive">          
     <table class="table table-custom" id="dtComprobante">
       <thead>
        <tr>                    
         <th style="width:10%;" class="text-center">Fecha</th>
         <th style="width:11%;" class="text-center">Tipo</th>
         <th style="width:10%;" class="text-center">Documento</th>
         <th style="width:33%;" class="text-left">Razón social</th>
         <th style="width:10%;" class="text-center">Moneda</th> 
         <th style="width:10%;" class="text-center">Importe</th> 
         <th style="width:10%;" class="text-center">Estado</th>
         <th style="width:6%;" class="no-sort text-center" colspan="2">Opciones</th>
       </tr>
      </thead>
      <tbody></tbody>
     </table>
   </div> 
  </div>
</div>
</form>