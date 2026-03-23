<div id="modal-Exito" tabindex="-1" role="dialog" style="display: none;z-index:99999;" class="modal fade" aria-hidden="true">
   <div class="modal-dialog">
     <div class="modal-content">
       <div class="modal-header">
        <h3 class="modal-title custom-font text-center">Asistente de operaciones de registro</h3></div>
       <div class="modal-body">
          <div class="text-center">
             <a href="javascript:void(0)" class="myIcon icon-success icon-ef-5 icon-ef-5a icon-color"><i class="fa fa-check"></i></a>

             <h3 class="mb-4 custom-font mensaje">Información registrada con exito!</h3>
          </div>
        </div>
        <div class="modal-footer">
           <button type="button" data-dismiss="modal" class="btn btn-success btn-ef btn-ef-4 btn-ef-4c"><i class="fa fa-check"></i>Cerrar</button>
         </div>
      </div>
 </div>
</div> 
<div id="modal-Aviso" tabindex="-1" role="dialog" style="display: none;z-index:99999;" class="modal fade" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title custom-font text-center">Asistente de operaciones de registro</h3>
            </div>
            <div class="modal-body">
                <div class="text-center">
                     <a href="javascript:void(0)" class="myIcon icon-warning icon-ef-5 icon-ef-5a icon-color"><i class="fa fa-info"></i></a>
                    <h3 class="mb-4 custom-font mensaje">Información registrada con exito!</h3>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" data-dismiss="modal" class="btn btn-warning btn-ef btn-ef-4 btn-ef-4c"><i class="fa fa-info"></i>Cerrar</button>
            </div>
        </div>
    </div>
</div>
<div id="modal-Error" tabindex="-1" role="dialog" style="display: none;z-index:99999;" class="modal fade" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title custom-font text-center">Asistente de operaciones de registro</h3>
            </div>
            <div class="modal-body">
                <div class="text-center">                    
                  <a href="javascript:void(0)" class="myIcon icon-danger icon-ef-5 icon-ef-5a icon-color"><i class="fa fa-times"></i></a>                  
                    <h3 class="mb-4 custom-font mensaje">Información registrada con exito!</h3>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" data-dismiss="modal" class="btn btn-lightred btn-ef btn-ef-4 btn-ef-4c"><i class="fa fa-times"></i>Cerrar</button>
            </div>
        </div>
    </div>
</div>
<div id="modal-confirm" tabindex="-1" role="dialog" style="display: none;z-index:99999;"  class="modal modal-primary fade" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">               
                <input type="hidden" id="hdnConfirmID" value="0"/>
                <input type="hidden" id="hdnConfirmTipo" name="0">
                <h3 class="modal-title custom-font text-center">Asistente de operaciones de registro</h3>
            </div>
            <div class="modal-body">
                <div class="text-center">
                    <a href="javascript:void(0)" class="myIcon icon-danger icon-ef-5 icon-ef-5a icon-color"><i class="fa fa-question"></i></a>                  
                    <h3 class="mb-4 custom-font mensaje">Información registrada con exito!</h3>
                </div>
            </div>
            <div class="modal-footer">               
                <button type="button" id="btn-modal-yes" name="btn-modal-yes" class="btn btn-success btn-ef btn-ef-4 btn-ef-4c"><i class="fa fa-check"></i>&nbsp;<span>Si</span></button>
                <button type="button" id="btn-modal-not" data-dismiss="modal" class="btn btn-lightred btn-ef btn-ef-4 btn-ef-4c"><i class="fa fa-times"></i>&nbsp;<span>No</span></button>
            </div>
        </div>
    </div>
</div>