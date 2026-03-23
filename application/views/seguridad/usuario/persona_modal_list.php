 <div id="modal_search_persona" tabindex="-1" role="dialog" class="modal fade" aria-hidden="true">
   <div class="modal-dialog">
     <div class="modal-content">
       <div class="modal-header">
        <h3 class="modal-title custom-font text-center">FORMULARIO - BUSQUEDA DE PERSONA</h3></div>
       <div class="modal-body" style="margin:0px">
          <form class="form-horizontal mt-10">
            <div class="row">
               <div class="col-sm-12">      
                    <div class="form-group">
                    <label for="txtscPerDocNro" class="col-sm-1 control-label">Dni</label>
                    <div class="col-sm-3">         
                      <input type="text" class="form-control input-sm" id="txtscPerDocNro" name="scPerDocNro" placeholder="NÚMERO"/>         
                    </div>
                     <label for="txtscPerFullName" class="col-sm-2 control-label">Persona</label>
                    <div class="col-sm-6">
                       <input type="text" class="form-control input-sm" id="txtscPerFullName" name="scPerFullName" placeholder="APELLIDOS Y NOMBRES" />
                     </div>     
                </div>  
               </div> 
               <div class="col-sm-12">
               <div class="table-responsive">          
                 <table class="table table-custom" id="dtPersona">
                   <thead>
                    <tr>                    
                     <th style="width:20%;" class="text-center">DNI</th>
                     <th style="width:25%;">Ape.Paterno</th> 
                     <th style="width:25%;">Ape.Materno</th>  
                     <th style="width:30%;">Nombre</th>                     
                   </tr>
                  </thead>
                  <tbody id="result_list_personal"></tbody>
                 </table>
               </div> 
              </div>
            </div>
          </form>
        </div>
        <div class="modal-footer">
           <button type="button" data-dismiss="modal" class="btn btn-danger btn-ef btn-ef-4 btn-ef-4c"><i class="fa fa-times"></i>Cerrar</button>
         </div>
      </div>
 </div>
</div>