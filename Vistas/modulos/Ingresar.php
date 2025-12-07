<div class="login-box" style="width: 420px;">
  <div class="login-logo" style="margin-bottom: 30px;">
    <img src="Vistas/img/logo.png" class="img-responsive" style="max-height: 120px; margin: 0 auto; filter: drop-shadow(0 2px 4px rgba(0,0,0,0.2));">
    <h2 style="color: #3c8dbc; margin: 15px 0 0; font-weight: 300; text-shadow: 0 1px 1px rgba(0,0,0,0.1); font-size: 24px;">SISTEMA DE ACCESO</h2>
  </div>
  
  <div class="login-box-body" style="border-radius: 8px; box-shadow: 0 10px 30px rgba(0,0,0,0.15); background: linear-gradient(to bottom, #ffffff, #f9f9f9); border: none; position: relative; overflow: hidden;">
    
    <!-- Efecto decorativo superior -->
    <div style="position: absolute; top: 0; left: 0; right: 0; height: 5px; background: linear-gradient(to right, #3c8dbc, #00c0ef);"></div>
    
    <p class="login-box-msg" style="font-size: 18px; padding: 25px 0 15px; color: #555; margin-bottom: 30px; position: relative;">
      <span style="display: inline-block; padding-bottom: 10px; border-bottom: 2px solid #3c8dbc;">INICIO DE SESIÓN</span>
    </p>

    <form method="post">
      <div class="form-group has-feedback" style="margin-bottom: 30px; position: relative;">
        <input type="text" class="form-control" name="libreta" placeholder="Usuario o Matrícula" 
               style="height: 50px; border-radius: 4px; border: 1px solid #ddd; padding-left: 50px; font-size: 15px; box-shadow: inset 0 2px 4px rgba(0,0,0,0.05); transition: all 0.3s;"
               onfocus="this.style.borderColor='#3c8dbc'; this.style.boxShadow='0 0 0 3px rgba(60, 141, 188, 0.2)';"
               onblur="this.style.borderColor='#ddd'; this.style.boxShadow='inset 0 2px 4px rgba(0,0,0,0.05)';">
        <span class="glyphicon glyphicon-user form-control-feedback" style="left: 0; color: #777; line-height: 50px; width: 50px; font-size: 18px;"></span>
      </div>
      
      <div class="form-group has-feedback" style="margin-bottom: 30px; position: relative;">
        <input type="password" class="form-control" name="clave" placeholder="Contraseña" 
               style="height: 50px; border-radius: 4px; border: 1px solid #ddd; padding-left: 50px; font-size: 15px; box-shadow: inset 0 2px 4px rgba(0,0,0,0.05); transition: all 0.3s;"
               onfocus="this.style.borderColor='#3c8dbc'; this.style.boxShadow='0 0 0 3px rgba(60, 141, 188, 0.2)';"
               onblur="this.style.borderColor='#ddd'; this.style.boxShadow='inset 0 2px 4px rgba(0,0,0,0.05)';">
        <span class="glyphicon glyphicon-lock form-control-feedback" style="left: 0; color: #777; line-height: 50px; width: 50px; font-size: 18px;"></span>
      </div>
      
      <div class="row" style="margin-bottom: 20px;">
        <div class="col-xs-8">
          <div class="checkbox" style="padding-top: 7px;">
            <label style="color: #777; font-weight: normal;">
              <input type="checkbox" style="margin-right: 5px;"> Recordar sesión
            </label>
          </div>
        </div>
        <div class="col-xs-4">
          <a href="#" style="color: #777; float: right; padding-top: 7px; font-size: 13px;">¿Olvidó clave?</a>
        </div>
      </div>
      
      <div class="row">
        <div class="col-xs-12">
          <button type="submit" class="btn btn-primary btn-block btn-flat" 
                  style="height: 50px; font-size: 16px; background: linear-gradient(to bottom, #3c8dbc, #367fa9); border: none; border-radius: 4px; margin-top: 10px; text-transform: uppercase; letter-spacing: 1px; font-weight: 600; transition: all 0.3s; box-shadow: 0 4px 6px rgba(0,0,0,0.1);"
                  onmouseover="this.style.boxShadow='0 4px 10px rgba(0,0,0,0.2)'; this.style.transform='translateY(-1px)';"
                  onmouseout="this.style.boxShadow='0 4px 6px rgba(0,0,0,0.1)'; this.style.transform='translateY(0)';">
            <i class="fa fa-sign-in" style="margin-right: 8px;"></i> Ingresar
          </button>
        </div>
      </div>

      <?php
        $ingreso = new UsuariosC();
        $ingreso->IniciarSesionC();
      ?>
    </form>
    
    <div style="margin: 25px 0 15px; text-align: center; color: #999; font-size: 13px; position: relative;">
      <span style="display: inline-block; padding: 0 15px; background: linear-gradient(to bottom, #ffffff, #f9f9f9); position: relative; z-index: 1;">O acceda con</span>
      <div style="position: absolute; top: 50%; left: 0; right: 0; height: 1px; background: #eee; z-index: 0;"></div>
    </div>
    
    <div class="social-auth-links text-center" style="margin-bottom: 20px;">
      <a href="#" class="btn btn-block btn-social btn-facebook btn-flat" style="background: #3b5998; color: white; margin-bottom: 10px;">
        <i class="fa fa-facebook"></i> Facebook
      </a>
      <a href="#" class="btn btn-block btn-social btn-google btn-flat" style="background: #dd4b39; color: white;">
        <i class="fa fa-google"></i> Google
      </a>
    </div>
    
    <div style="text-align: center; color: #999; font-size: 13px; padding-top: 15px; border-top: 1px solid #eee;">
      ¿Nuevo en el sistema? <a href="#" style="color: #3c8dbc; font-weight: 600;">Regístrese aquí</a>
    </div>
  </div>
</div>