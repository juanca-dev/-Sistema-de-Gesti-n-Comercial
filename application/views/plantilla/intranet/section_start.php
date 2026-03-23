<section id="content">
  <div class="page page-fullwidth-layout">
   <div class="pageheader">                       
    <div class="page-bar">
     <ul class="page-breadcrumb">
       <?php
       if (isset($titulo)){
         if(is_array($titulo)){
          $count=0;
          foreach ($titulo as $row){ 
            $count+=1;
          echo "<li>
                <a href=javascript:void(0)>".($count==1 ? '<i class="fa fa-home"></i>' :"")."            
                 $row</a>
               </li>";
           }
          }
        }
        ?> 
        <!--
       <li>
         <a href="javascript:void(0)"><i class="fa fa-home"></i> AulaVirtual</a>
       </li>
       <li>
         <a href="javascript:void(0)">Administrador</a>
       </li>
       <li>
         <a href="javascript:void(0)">Categoria</a>
       </li>
       <li>
         <a href="javascript:void(0)">Mantenedor</a>
       </li>
     -->
      </ul>                            
     </div>
    </div>
    <div class="pagecontent"><!--inicio pagecontent-->
     <div class="row">