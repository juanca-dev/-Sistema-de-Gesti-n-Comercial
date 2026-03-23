<div class="col-md-12"> 
  <section class="tile"> 
     <div class="tile-body p-0">
        <div role="tabpanel" id="tabpanel">
         <ul class="nav nav-tabs" role="tablist">
              <li role="presentation" class="active">
                <a href="#tab-search" id="link-search" aria-controls="all" role="tab" data-toggle="tab" aria-expanded="false">Busqueda Constante</a>
              </li>
              <li role="presentation">
                <a href="#tab-register" id="link-register" aria-controls="superheroes" role="tab" data-toggle="tab" aria-expanded="false">Formulario Constante</a>
              </li>        
          </ul>
          <div class="tab-content">
             <div role="tabpanel" class="tab-pane active" id="tab-search">
                <div class="wrap-reset">
                  <?php $this->load->view('seguridad/constante/constante_list'); ?>
                </div>
             </div>
             <div role="tabpanel" class="tab-pane" id="tab-register">
                 <div class="wrap-reset">
                    <?php $this->load->view('seguridad/constante/constante_register'); ?>
                 </div>
             </div>      
          </div>
       </div>
      </div>
   </section>
</div>