<?php 
session_start(); 
$error = $_GET['error'] ?? ''; 
$ok = $_GET['ok'] ?? ''; 
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Crear cuenta | Cafetería</title>
  <link rel="stylesheet" href="../assets/estilos.css" />

<style>
  body.auth-page{
    background:#1b130f url("../assets/fondo_cafe.jpg") center/cover fixed no-repeat;
    font-family: 'Segoe UI', Roboto, Inter, system-ui;
    color:#f8f7f4;
    position:relative;
  }
  .auth-bg{
    position:fixed;
    inset:0;
    background:rgba(0,0,0,.55);
    z-index:-1;
  }

  .auth-wrap{
    display:flex;
    justify-content:center;
    padding:30px 15px;
  }

  .auth-card{
    width:100%;
    max-width:420px;
    background:rgba(37,26,21,.92);
    border-radius:20px;
    border:1px solid rgba(255,255,255,.12);
    padding:28px;
    backdrop-filter:blur(4px);
    box-shadow:0 12px 32px rgba(0,0,0,.55);
  }

  .auth-head h1{
    font-family:Georgia, serif;
    color:#f4e3c1;
    margin:6px 0;
  }

  .auth-logo{
    font-size:40px;
    text-align:center;
  }

  .muted{
    color:#d1d1d1;
    margin-bottom:10px;
  }

  .alert{
    padding:10px 14px;
    border-radius:10px;
    margin-bottom:12px;
  }
  .alert.error{ background:rgba(239,68,68,.25); color:#fecaca; border:1px solid rgba(239,68,68,.35); }
  .alert.ok{ background:rgba(16,185,129,.25); color:#d1fae5; border:1px solid rgba(16,185,129,.35); }

  .input-group{
    margin-bottom:14px;
  }
  .input-group label{
    display:block;
    margin-bottom:5px;
    color:#f4e3c1;
    font-family:Georgia, serif;
  }

  input, select{
    width:100%;
    padding:10px;
    border-radius:10px;
    background:rgba(255,255,255,.10);
    border:1px solid rgba(255,255,255,.20);
    color:#fff;
    outline:none;
  }

  input::placeholder{
    color:#c9c9c9;
  }

  .input-with-action{
    display:flex;
  }
  .input-with-action input{
    flex:1;
    border-radius:10px 0 0 10px;
  }

  .btn-eye{
    padding:10px 14px;
    background:rgba(255,255,255,.12);
    color:#fff;
    border:none;
    border-radius:0 10px 10px 0;
    cursor:pointer;
  }
  .btn-eye:hover{
    background:rgba(255,255,255,.18);
  }

  .auth-actions{
    text-align:center;
    margin-top:14px;
  }

  .btn-primary{
    width:100%;
    padding:12px;
    border-radius:12px;
    background:#d4a574;
    border:none;
    font-size:1rem;
    cursor:pointer;
    transition:all .2s ease;
    color:#2b1c14;
    font-weight:bold;
  }
  .btn-primary:hover{
    filter:brightness(1.1);
    transform:translateY(-1px);
  }

  .auth-foot{
    margin-top:15px;
    text-align:center;
  }
  .auth-foot .link{
    color:#f4e3c1;
    text-decoration:underline;
  }
</style>

</head>
<body class="auth-page">
  <div class="auth-bg"></div>

  <main class="auth-wrap">
    <section class="auth-card">
      <header class="auth-head">
        <div class="auth-logo">☕</div>
        <h1>Crear cuenta</h1>
        <p class="muted">Regístrate para acceder al catálogo de la cafetería</p>
      </header>

      <?php if ($error): ?>
        <div class="alert error"><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>
      <?php if ($ok): ?>
        <div class="alert ok"><?= htmlspecialchars($ok) ?></div>
      <?php endif; ?>

      <form action="../controlador/RegistroController.php" method="POST" class="auth-form" onsubmit="return validarCodigo()">
        <div class="input-group">
          <label>Nombre</label>
          <input type="text" name="nombre" placeholder="Tu nombre" required />
        </div>

        <div class="input-group">
          <label>Correo</label>
          <input type="email" name="email" placeholder="tucorreo@ejemplo.com" required />
        </div>

        <div class="input-group">
          <label>Contraseña</label>
          <div class="input-with-action">
            <input id="pass" type="password" name="password" placeholder="Mínimo 6 caracteres" required />
            <button type="button" class="btn-eye" aria-label="Mostrar" onclick="togglePass()">👁️</button>
          </div>
        </div>

        <div class="input-group">
          <label>Rol</label>
          <select name="rol" id="rol" onchange="mostrarCodigo()">
            <option value="" disabled selected>Selecciona un rol</option>
            <option value="empleado">Empleado</option>
            <option value="admin">Administrador</option>
          </select>
        </div>

        <div class="input-group" id="codigo-rol" style="display:none;">
          <label>Código de acceso</label>
          <input type="text" name="codigo" id="codigo" placeholder="Ingresa el código correspondiente" />
        </div>

        <div class="auth-actions">
          <button type="submit" class="btn-primary">Registrarme</button>
        </div>
      </form>

      <footer class="auth-foot">
        <span class="muted">¿Ya tienes cuenta? <a href="login.php" class="link">Inicia sesión</a></span>
      </footer>
    </section>
  </main>

  <script>
    function togglePass(){
      const el = document.getElementById('pass');
      el.type = el.type === 'password' ? 'text' : 'password';
    }

    function mostrarCodigo(){
      const rol = document.getElementById('rol').value;
      document.getElementById('codigo-rol').style.display =
        (rol === 'empleado' || rol === 'admin') ? 'block' : 'none';
    }

    function validarCodigo(){
      const rol = document.getElementById('rol').value;
      const codigo = document.getElementById('codigo').value.trim();

      if(!rol){
        alert('Selecciona un rol antes de continuar.');
        return false;
      }

      if(codigo === ''){
        alert('Debes ingresar el código correspondiente.');
        return false;
      }

      if(rol === 'admin' && codigo !== 'cetis492025'){
        alert('Código incorrecto para administrador.');
        return false;
      }

      if(rol === 'empleado' && codigo !== 'cafebeta2025'){
        alert('Código incorrecto para empleado.');
        return false;
      }

      return true;
    }
  </script>
</body>
</html>
