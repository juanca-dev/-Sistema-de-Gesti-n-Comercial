<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8" />
<title>TECNOLOGÍA 3B - PANEL</title>
<meta name="description" content="SISTEMA COMERCIAL"/>
<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1" />         
<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
   <link  rel="shortcut icon" type="image/x-icon" href="<?php echo $this->config->base_url(); ?>resources/images/siscastillo.ico" />   
    <link rel="stylesheet" href="<?php echo $this->config->base_url(); ?>resources/css/vendor/bootstrap.min.css" type="text/css" /> 
    <link rel="stylesheet" href="<?php echo $this->config->base_url(); ?>resources/css/vendor/animate.css" type="text/css" /> 
    <link rel="stylesheet" href="<?php echo $this->config->base_url(); ?>resources/css/vendor/font-awesome.min.css" type="text/css" /> 
    <link rel="stylesheet" href="<?php echo $this->config->base_url(); ?>resources/js/vendor/animsition/css/animsition.min.css" type="text/css" /> 
    <link rel="stylesheet" href="<?php echo $this->config->base_url(); ?>resources/js/vendor/magnific-popup/magnific-popup.css" type="text/css" /> 
    <link rel="stylesheet" href="<?php echo $this->config->base_url(); ?>resources/js/vendor/chosen/chosen.css" type="text/css" /> 
     <link rel="stylesheet" href="<?php echo $this->config->base_url(); ?>resources/js/vendor/touchspin/jquery.bootstrap-touchspin.min.css" type="text/css" /> 
     <link rel="stylesheet" href="<?php echo $this->config->base_url(); ?>resources/js/vendor/datetimepicker/css/bootstrap-datetimepicker.min.css" type="text/css" /> 
  <link rel="stylesheet" href="<?php echo $this->config->base_url(); ?>resources/js/vendor/datatables/css/jquery.dataTables.min.css" type="text/css" /> 

  <link rel="stylesheet" href="<?php echo $this->config->base_url(); ?>resources/js/vendor/datatables/datatables.bootstrap.min.css" type="text/css" /> 

  <link rel="stylesheet" href="<?php echo $this->config->base_url(); ?>resources/js/vendor/datatables/extensions/ColReorder/css/dataTables.colReorder.min.css" type="text/css" /> 

  <link rel="stylesheet" href="<?php echo $this->config->base_url(); ?>resources/js/vendor/datatables/extensions/Responsive/css/dataTables.responsive.css" type="text/css" /> 

  <link rel="stylesheet" href="<?php echo $this->config->base_url(); ?>resources/js/vendor/datatables/extensions/ColVis/css/dataTables.colVis.min.css" type="text/css" /> 
<link rel="stylesheet" href="<?php echo $this->config->base_url(); ?>resources/js/vendor/datatables/extensions/TableTools/css/dataTables.tableTools.min.css" type="text/css" /> 
<link href="<?php echo $this->config->base_url(); ?>resources/js/vendor/jquery-ui/jquery-ui.css" rel="stylesheet" />
<link href="<?php echo $this->config->base_url(); ?>resources/js/vendor/treeview/jquery.treeview.css" rel="stylesheet" />
 <link rel="stylesheet" href="<?php echo $this->config->base_url(); ?>resources/css/main.css" type="text/css" />
    <script src="<?php echo $this->config->base_url(); ?>resources/js/vendor/modernizr/modernizr-2.8.3-respond-1.4.2.min.js"></script>
    <script language="javascript" type="text/javascript"> javascript: window.history.forward(1);</script>
</head>
<body id="minovate" class="appWrapper">
  <div id="wrap" class="animsition">
            <section id="header">
                <header class="clearfix">
                    <!-- Branding -->
                    <div class="branding">
                        <a class="brand" href="<?php site_url('Dashboard'); ?>">
                            <span><strong>SISTEMA</strong> COMERCIAL</span>
                        </a>
                        <a href="#" class="offcanvas-toggle visible-xs-inline"><i class="fa fa-bars"></i></a>
                    </div>                 
                    <ul class="nav-left pull-left list-unstyled list-inline">
                        <li class="sidebar-collapse divided-right">
                            <a href="#" class="collapse-sidebar">
                                <i class="fa fa-outdent"></i>
                            </a>
                        </li>
                        <li class="dropdown divided-right settings">
                            <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                                <i class="fa fa-cog"></i>
                            </a>
                            <ul class="dropdown-menu with-arrow animated littleFadeInUp" role="menu">
                                <li>
                                    <div class="form-group">
                                        <div class="row">
                                            <label class="col-xs-8 control-label">Cabecera fija</label>
                                            <div class="col-xs-4 control-label">
                                                <div class="onoffswitch lightred small">
                                                    <input type="checkbox" name="onoffswitch" class="onoffswitch-checkbox" id="fixed-header" checked="">
                                                    <label class="onoffswitch-label" for="fixed-header">
                                                        <span class="onoffswitch-inner"></span>
                                                        <span class="onoffswitch-switch"></span>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </li>
                                <li>
                                    <div class="form-group">
                                        <div class="row">
                                            <label class="col-xs-8 control-label">Menu fijo</label>
                                            <div class="col-xs-4 control-label">
                                                <div class="onoffswitch lightred small">
                                                    <input type="checkbox" name="onoffswitch" class="onoffswitch-checkbox" id="fixed-aside" checked="">
                                                    <label class="onoffswitch-label" for="fixed-aside">
                                                        <span class="onoffswitch-inner"></span>
                                                        <span class="onoffswitch-switch"></span>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </li>
                            </ul>
                        </li>
                    </ul>
                    <div class="search" id="main-search">   
                    <?php 
                       $ci = &get_instance();
                       $ci->load->model("persona/Establecimiento_model");
                       $establecimiento= $ci->Establecimiento_model->ListEstablecimiento();
                     ?>
                        <select class="form-control underline-input" id="cbonEstablecimientoID" name="cbonEstablecimientoID">
                            <?php 
                           if(isset($establecimiento)){
                             if(count($establecimiento)>0){
                               
                              for ($i=0;$i<count($establecimiento);$i++) {
                              ?>
                              <option value="<?php echo $establecimiento[$i]['nEstablecimientoID'] ?>" ><?php echo $establecimiento[$i]['cEstNombre'] ?></option>
                                  <?php
                              }
                             }
                             else { ?>
                               <option value="">Sin registros</option>
                              <?php }
                            }
                          ?>
                        </select>
                    </div>                 
                    <ul class="nav-right pull-right list-inline">
                        <!--
                        <li class="dropdown users">
                            <a href class="dropdown-toggle" data-toggle="dropdown">
                                <i class="fa fa-user"></i>
                                <span class="badge bg-lightred">2</span>
                            </a>
                            <div class="dropdown-menu pull-right with-arrow panel panel-default animated littleFadeInUp" role="menu">
                                <div class="panel-heading">
                                    You have <strong>2</strong> requests
                                </div>
                                <ul class="list-group">
                                    <li class="list-group-item">
                                        <a href="#" class="media">
                                            <span class="pull-left media-object thumb thumb-sm">
                                                <img src="<?php echo $this->config->base_url(); ?>resources/images/arnold-avatar.jpg" alt="" class="img-circle">
                                            </span>
                                            <div class="media-body">
                                                <span class="block">Arnold sent you a request</span>
                                                <small class="text-muted">15 minutes ago</small>
                                            </div>
                                        </a>
                                    </li>
                                </ul>
                                <div class="panel-footer">
                                    <a href="#">Show all requests <i class="fa fa-angle-right pull-right"></i></a>
                                </div>
                            </div>
                        </li>
                        <li class="dropdown messages">
                            <a href class="dropdown-toggle" data-toggle="dropdown">
                                <i class="fa fa-envelope"></i>
                                <span class="badge bg-lightred">4</span>
                            </a>
                            <div class="dropdown-menu pull-right with-arrow panel panel-default animated littleFadeInDown" role="menu">
                                <div class="panel-heading">
                                    You have <strong>4</strong> messages
                                </div>
                                <ul class="list-group">
                                    <li class="list-group-item">
                                        <a href="#" class="media">
                                            <span class="pull-left media-object thumb thumb-sm">
                                                <img src="<?php echo $this->config->base_url(); ?>resources/images/ici-avatar.jpg" alt="" class="img-circle">
                                            </span>
                                            <div class="media-body">
                                                <span class="block">Imrich sent you a message</span>
                                                <small class="text-muted">12 minutes ago</small>
                                            </div>
                                        </a>
                                    </li>
                                </ul>
                                <div class="panel-footer">
                                    <a href="#">Show all messages <i class="pull-right fa fa-angle-right"></i></a>
                                </div>
                            </div>
                        </li>
                        <li class="dropdown notifications">
                            <a href class="dropdown-toggle" data-toggle="dropdown">
                                <i class="fa fa-bell"></i>
                                <span class="badge bg-lightred">3</span>
                            </a>
                            <div class="dropdown-menu pull-right with-arrow panel panel-default animated littleFadeInLeft">
                                <div class="panel-heading">
                                    You have <strong>3</strong> notifications
                                </div>
                                <ul class="list-group">
                                    <li class="list-group-item">
                                        <a href="#" class="media">
                                            <span class="pull-left media-object media-icon bg-danger">
                                                <i class="fa fa-ban"></i>
                                            </span>
                                            <div class="media-body">
                                                <span class="block">User Imrich cancelled account</span>
                                                <small class="text-muted">6 minutes ago</small>
                                            </div>
                                        </a>
                                    </li>
                                </ul>
                                <div class="panel-footer">
                                    <a href="#">Show all notifications <i class="fa fa-angle-right pull-right"></i></a>
                                </div>
                            </div>
                        </li>
                        -->
                        <li class="dropdown nav-profile">
                            <a href class="dropdown-toggle" data-toggle="dropdown">
                                <img src="<?php echo $this->config->base_url(); ?>resources/images/avatar.png" alt="" class="img-circle size-30x30">
                                <span><?php 
                                 echo $this->session->userdata('logged_user')->cUsuUsuario;
                                ?>
                             <i class="fa fa-angle-down"></i></span>
                            </a>
                            <ul class="dropdown-menu animated littleFadeInRight" role="menu">
                                <!--
                                <li>
                                    <a href="#">
                                        <span class="badge bg-greensea pull-right">86%</span>
                                        <i class="fa fa-user"></i>Profile
                                    </a>
                                </li>
                                <li>
                                    <a href="#">
                                        <span class="label bg-lightred pull-right">new</span>
                                        <i class="fa fa-check"></i>Tasks
                                    </a>
                                </li>
                                <li>
                                    <a href="#">
                                        <i class="fa fa-cog"></i>Settings
                                    </a>
                                </li>
                                <li class="divider"></li>
                                <li >
                                    <a href="#">
                                        <i class="fa fa-lock"></i>Lock
                                    </a>
                                </li>
                               -->
                                <li>
                                    <a href="<?php echo site_url('login/close') ?>">
                                        <i class="fa fa-sign-out"></i>Cerrar sesión
                                    </a>
                                </li>
                            </ul>
                        </li>
                        <li class="toggle-right-sidebar">
                            <a href="javascript:void(0)" style="display: none;">
                                <i class="fa fa-comments"></i>
                            </a>
                        </li>
                    </ul>
                </header>
 </section>      