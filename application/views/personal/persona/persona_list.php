<form class="form-horizontal mt-10" id="step1" name="step1" role="form">
<div class="row">
   <div class="col-sm-12">      
        <div class="form-group">
        <label for="txtscPerDocNro" class="col-sm-1 control-label">Dni</label>
        <div class="col-sm-2">         
          <input type="text" class="form-control input-sm" id="txtscPerDocNro" name="scPerDocNro"/>         
        </div>
         <label for="txtscPerFullName" class="col-sm-3 control-label">Apellidos y nombres</label>
        <div class="col-sm-5">
           <input type="text" class="form-control input-sm" id="txtscPerFullName" name="scPerFullName"/>
         </div>     
    </div>  
   </div> 
   <div class="col-sm-12">
   <div class="table-responsive">          
     <table class="table table-custom" id="dtPersonal">
       <thead>
        <tr>                    
         <th style="width:10%;" class="text-center">DNI</th>
         <th style="width:15%;">Apellido</th>  
         <th style="width:15%;">Nombre</th>                     
         <th style="width:10%;" class="text-center">Fec.nacimiento</th>
         <th style="width:15%;" class="text-center">Sexo</th>
         <th style="width:15%;" class="text-center">Estado civil</th> 
         <th style="width:10%;" class="text-center">Estado</th>
         <th style="width:10%;" class="no-sort text-center" colspan="2">Opciones</th>
       </tr>
      </thead>
      <tbody id="result_list_personal"></tbody>
     </table>
   </div> 
  </div>
</div>
</form>