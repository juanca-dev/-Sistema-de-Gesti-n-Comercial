</div> 
    <script> 
        var site_url = '<?php echo $this->config->site_url(); ?>index.php';
        var base_url = '<?php echo $this->config->base_url(); ?>';
    </script>        
        <script src="<?php echo $this->config->base_url(); ?>resources/js/vendor/jquery/jquery.min.js"></script>
        <script src="<?php echo $this->config->base_url(); ?>resources/js/vendor/jquery-ui/jquery-ui.min.js"></script>
        <script src="<?php echo $this->config->base_url(); ?>resources/js/vendor/bootstrap/bootstrap.min.js"></script>
        <script src="<?php echo $this->config->base_url(); ?>resources/js/vendor/jRespond/jRespond.min.js"></script>
        <script src="<?php echo $this->config->base_url(); ?>resources/js/vendor/sparkline/jquery.sparkline.min.js"></script>
        <script src="<?php echo $this->config->base_url(); ?>resources/js/vendor/slimscroll/jquery.slimscroll.min.js"></script>
        <script src="<?php echo $this->config->base_url(); ?>resources/js/vendor/animsition/js/jquery.animsition.min.js"></script>
        <script src="<?php echo $this->config->base_url(); ?>resources/js/vendor/screenfull/screenfull.min.js"></script> 
         <script src="<?php echo $this->config->base_url(); ?>resources/js/vendor/magnific-popup/jquery.magnific-popup.min.js"></script> 
         <script src="<?php echo $this->config->base_url(); ?>resources/js/vendor/chosen/chosen.jquery.min.js"></script> 
         <script src="<?php echo $this->config->base_url(); ?>resources/js/vendor/touchspin/jquery.bootstrap-touchspin.min.js"></script>
        <script src="<?php echo $this->config->base_url(); ?>resources/js/vendor/countTo/jquery.countTo.js"></script> 
        <script src="<?php echo $this->config->base_url(); ?>resources/js/vendor/daterangepicker/moment.min.js"></script> 
         <script src="<?php echo $this->config->base_url(); ?>resources/js/vendor/datetimepicker/js/bootstrap-datetimepicker.min.js"></script>
        <script src="<?php echo $this->config->base_url(); ?>resources/js/vendor/raty-fa/jquery.raty-fa.js"></script>
        <script src="<?php echo $this->config->base_url(); ?>resources/js/vendor/typeahead/typeahead.bundle.min.js"></script>
        <script src="<?php echo $this->config->base_url(); ?>resources/js/vendor/handlebars/handlebars-v3.0.3.js"></script>
        <script src="<?php echo $this->config->base_url(); ?>resources/js/vendor/datatables/js/jquery.dataTables.min.js"></script>      
        <script src="<?php echo $this->config->base_url(); ?>resources/js/vendor/datatables/extensions/ColReorder/js/dataTables.colReorder.min.js"></script>      
        <script src="<?php echo $this->config->base_url(); ?>resources/js/vendor/datatables/extensions/Responsive/js/dataTables.responsive.min.js"></script>  
        <script src="<?php echo $this->config->base_url(); ?>resources/js/vendor/datatables/extensions/ColVis/js/dataTables.colVis.min.js"></script> 
        <script src="<?php echo $this->config->base_url(); ?>resources/js/vendor/datatables/extensions/TableTools/js/dataTables.tableTools.min.js"></script>
        <script src="<?php echo $this->config->base_url(); ?>resources/js/vendor/datatables/extensions/dataTables.bootstrap.js"></script> 
        <script src="<?php echo $this->config->base_url(); ?>resources/js/vendor/icheck/icheck.min.js"></script> 
        <script src="<?php echo $this->config->base_url(); ?>resources/js/vendor/parsley/parsley.min.js"></script>
        <script src="<?php echo $this->config->base_url(); ?>resources/js/vendor/parsley/parsley_es.js"></script>
        <script src="<?php echo $this->config->base_url(); ?>resources/js/vendor/form-wizard/jquery.bootstrap.wizard.min.js"></script>
        <script src="<?php echo $this->config->base_url(); ?>resources/js/main.js"></script>
        <script src="<?php echo $this->config->base_url(); ?>resources/js/vendor/treeview/jquery.treeview.js"></script>
        <script src="<?php echo $this->config->base_url(); ?>resources/js/vendor/treeview/jquery.cookie.js"></script> 
        <script src="<?php echo $this->config->base_url(); ?>resources/js/jsUti.js"></script> 
        <?php
        if (isset($script)){
         if(is_array($script)){
          foreach ($script as $row){
           echo "<script src=".$this->config->base_url()."resources/js/$row></script>"; 
           }
         }
        }
       ?>       
    </body>
</html>