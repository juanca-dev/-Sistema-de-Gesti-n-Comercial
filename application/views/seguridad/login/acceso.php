<!doctype html>
<html class="no-js" lang="">
<head>
    <meta charset="utf-8">  
    <title>TECNOLOGÍA 3B</title> 
    <meta name="description" content="NEGOCIOS CASTILLO"/>
    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">   
    <link rel="shortcut icon" type="image/x-icon" href="<?php echo $this->config->base_url(); ?>resources/images/siscastillo.ico" />
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="<?php echo $this->config->base_url(); ?>resources/css/vendor/bootstrap.min.css">
    <link rel="stylesheet" href="<?php echo $this->config->base_url(); ?>resources/css/vendor/animate.css">
    <link rel="stylesheet" href="<?php echo $this->config->base_url(); ?>resources/css/vendor/font-awesome.min.css">
    <link rel="stylesheet" href="<?php echo $this->config->base_url(); ?>resources/js/vendor/animsition/css/animsition.min.css">
    <link rel="stylesheet" href="<?php echo $this->config->base_url(); ?>resources/css/main.css">       
    <script src="<?php echo $this->config->base_url(); ?>resources/js/vendor/modernizr/modernizr-2.8.3-respond-1.4.2.min.js"></script>
     <script language="javascript" type="text/javascript"> javascript: window.history.forward(1);</script>
</head>
<body id="minovate" class="appWrapper">
        <div id="wrap" class="animsition">
            <div class="page page-core page-login">
                <div class="text-center"><h3 class="text-light text-white"><span class="text-lightred"><strong>SISTEMA</strong></span> <strong>COMERCIAL</strong></h3></div>
                <div class="container w-420 p-15 bg-white mt-40 text-center">
                    <h3 class="text-light text-greensea">ACCESO AL SISTEMA</h3>
                    <form name="FrmLogin" class="form-validation mt-20" id="FrmLogin">
                        <div class="form-group">
                            <input type="text" id="txtcUsuUsuario" class="form-control underline-input" placeholder="USUARIO">
                        </div>
                        <div class="form-group">
                            <input type="password" id="txtcUsuClave" placeholder="CONTRASEÑA" class="form-control underline-input">
                        </div>
                        <div class="form-group text-center mt-20">
                            <a href="javascript:void(0)" id="linkAcceder" class="btn btn-greensea b-0 br-2 mr-5">&nbsp;&nbsp;&nbsp;Iniciar sesión&nbsp;&nbsp;&nbsp;</a>
                            <label class="checkbox checkbox-custom-alt checkbox-custom-sm" style="display: none;">
                                <input type="checkbox"><i></i> Recuerdame
                            </label>
                            <a href="forgotpass.html" class="pull-right mt-10" style="display: none;">O ¿Olvidastes la contraseña?</a>
                        </div>
                    </form>
                    <hr class="b-3x" style="display: none;">
                    <div class="social-login text-center">                         
                    <h2 class="custom-font text-lightred" id="msg"></h2>
                    </div>
                    <div class="bg-slategray lt wrap-reset mt-40" style="display: none;">
                        <p class="m-0">
                            <a href="signup.html" class="text-uppercase">Crear una cuenta</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>       
  <script> var site_url = '<?php echo $this->config->site_url(); ?>index.php';</script>
    <script> var base_url = '<?php echo $this->config->base_url(); ?>';</script>   
    <script>window.jQuery || document.write('<script src="<?php echo $this->config->base_url(); ?>resources/js/vendor/jquery/jquery.min.js"><\/script>')</script>
    <script src="<?php echo $this->config->base_url(); ?>resources/js/vendor/bootstrap/bootstrap.min.js"></script>
    <script src="<?php echo $this->config->base_url(); ?>resources/js/vendor/jRespond/jRespond.min.js"></script>
    <script src="<?php echo $this->config->base_url(); ?>resources/js/vendor/sparkline/jquery.sparkline.min.js"></script>
    <script src="<?php echo $this->config->base_url(); ?>resources/js/vendor/slimscroll/jquery.slimscroll.min.js"></script>
    <script src="<?php echo $this->config->base_url(); ?>resources/js/vendor/animsition/js/jquery.animsition.min.js"></script>
    <script src="<?php echo $this->config->base_url(); ?>resources/js/vendor/screenfull/screenfull.min.js"></script>
    <script src="<?php echo $this->config->base_url(); ?>resources/js/vendor/parsley/parsley.min.js"></script>  
    <script src="<?php echo $this->config->base_url(); ?>resources/js/vendor/parsley/parsley_es.js"></script>         
    <script src="<?php echo $this->config->base_url(); ?>resources/js/main.js"></script>        
    <script src="<?php echo $this->config->base_url(); ?>resources/js/jsUti.js"></script>      
     <script src="<?php echo $this->config->base_url(); ?>resources/js/jsLogin.js"></script>    
  </body>
</html>