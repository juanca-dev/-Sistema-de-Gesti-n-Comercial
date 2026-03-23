<div class="col-md-12"> 
  <section class="tile"> 
     <div class="tile-body p-0">
        <div role="tabpanel" id="tabpanel">
         <ul class="nav nav-tabs" role="tablist">
              <li class="active">
                <a href="#tab-search" role="tab" data-toggle="tab" aria-expanded="false">Busqueda Artículo</a>
              </li>
              <li>
                <a href="#tab-register" id="link-tab-register" role="tab" data-toggle="tab" aria-expanded="false">Formulario Artículo</a>
              </li>  
              <li>
                <a href="#tab-presentacion" id="link-tab-presentacion" role="tab" data-toggle="tab" aria-expanded="false">Equivalencia Artículo</a>
              </li>         
          </ul>
          <div class="tab-content">
             <div role="tabpanel" class="tab-pane active" id="tab-search">
                <div class="wrap-reset">
                  <?php $this->load->view('compra/articulo/articulo_list'); ?>
                </div>
             </div>
             <div role="tabpanel" class="tab-pane" id="tab-register">
                 <div class="wrap-reset">
                    <?php $this->load->view('compra/articulo/articulo_register'); ?>
                 </div>
             </div>  
               <div role="tabpanel" class="tab-pane" id="tab-presentacion">
                 <div class="wrap-reset">
                    <?php $this->load->view('compra/articulo/articulo_register_unidad'); ?>
                 </div>
             </div>       
          </div>
       </div>
      </div>
   </section>
</div>