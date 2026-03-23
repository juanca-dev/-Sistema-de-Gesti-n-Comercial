  <?php  
    function startsWith($haystack, $needle){
     $length = strlen($needle);
     return (substr($haystack, 0, $length) === $needle);
    }
    function endsWith($haystack, $needle){
        $length = strlen($needle);
        return $length === 0 || 
        (substr($haystack, -$length) === $needle);
    } 
 ?>
 <aside id="sidebar">
   <div id="sidebar-wrap">
    <div class="panel-group slim-scroll" role="tablist">
      <div class="panel panel-default">
		  <div class="panel-heading" role="tab">
			<h1 class="panel-title">
			 <a data-toggle="collapse" href="#sidebarNav">
					 PANEL DE PERMISOS <i class="fa fa-angle-up"></i>
			 </a>
			</h1>
		  </div>
		  <div id="sidebarNav" class="panel-collapse collapse in" role="tabpanel">
			<div class="panel-body">        
			 <ul id="navigation">
			   <?php echo $this->session->userdata('menu');?>
			 </ul> 
			 </div>
		  </div>
      </div>     
     </div>
   </div>
</aside>  