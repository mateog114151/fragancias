<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, maximum-scale=1.0, minimum-scale=1.0" />
    <meta http-equiv="X-UA-Compatible" content="IE=Chrome">
    <meta name="description" content="Página web de FRAGANCIAS F&L">
    <meta name="keywords" content="">
    <meta name="author" content="Keiden Jimenez,Jesus Vera,Gabriel Delgado,Felipe Nieto">
    <meta name="application-name" content="FRAGANCIAS F&L">
    <meta name="generator" content="VSCode">
    <base href="Tienda de Lociones">
    <title>FRGANCIAS F&L</title>
    <link rel="stylesheet" type="text/css" href="../css/header.css">
    <link rel="stylesheet" type="text/css" href="../css/cuerpo.css">
    <link rel="stylesheet" type="text/css" href="../css/footer.css">
    <link rel="stylesheet" type="text/css" href="../css/card.css">
    <link rel="stylesheet" href="../css/estilocss.css">
    <link rel="stylesheet" href="../css/estilos.css">
    <!--Fuente de Google-->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&display=swap" rel="stylesheet">
</head>
<body>
<!--aqui empieza el header-->
  <header>
    <div class="header_content">
       <div class="img-logo">
            <img src="blob:https://web.whatsapp.com/f8f16a42-84a6-477f-bc77-b2c26fd2c032" alt="Logo">
        </div>
        <div class="logo">
            <h1 class=".roboto-thin"><b>FRAGANCIAS F&L</b> Tienda de lociones</h1>
        </div>
        <div class="menu">
                <nav>
                    <ul>
                        <li><a  href="../index.html">Inicio</a></li>
                        <li><a href="../servicio.html">Servicio</a></li>
                        <li><a href="../galeria.html">Galeria</a></li>
                        <li><a href="#">Contacto</a></li>
                    </ul>
            </nav>
        </div>
    </div>
    <div id="icono-desple">
      <img src="img/menu-desple.png" alt="menu desplegable">
    </div>
  </header>
  <!--aqui termina el header-->

  <!--aqui empieza la portada-->
  <main class="foto-portada">
    <article class="info-portada">
        <h1>Servicio Tienda FRAGANCIA F&L</h1>
        <p>Siente la magia en cada gota</p>
    </article>
  </main>

  <!--aqui termina la portada-->

      <!--Script PHP Actualizar Paciente-->
      <?php
        include("conexion.php");
        $con=conexion();

    $id_paciente=$_GET['id'];
    $sql="SELECT * FROM clientes WHERE id_cliente='$id_cliente'";
    $query=mysqli_query($con,$sql);

     $filas=mysqli_fetch_array($query);
    ?>
  
 
      <form action="update-paciente.php" method="post">
        <input type="text" name="id_cliente" id="id_cliente" placeholder="Digite ID Cliente" readonly VALUE="<?php echo  $filas['id_paciente'] ?>"></br>
        <input type="text" name="nombre" id="nombre" placeholder="Digite Nombre Cliente" VALUE="<?php echo  $filas['nombre_paciente'] ?>"></br>
        <input type="date" name="fecha" id="fecha" placeholder="Digite Fecha Nacimiento Cliente" VALUE="<?php echo  $filas['fecha_nacimiento'] ?>"></br>
        <input type="text" name="expedicion" id="expedicion" placeholder="Digite la expedicion de su documento" VALUE="<?php echo  $filas['especie_paciente'] ?>"></br>
        <div>
        <button type="submit" name="enviar" value="AGREGAR">Agregar</button>
        <button type="reset">Limpiar</button>
        </div>
      
        <a class="regresar" href="pacientecrud.php">Regresar</a>
      </form>



  <footer class="content-footer">

    <div class="logo-footer">
      <h1><b>FRAGANCIAS F&L</b> tienda de lociones</h1>
    </div>

    <div class="sub-content">
      
      <div class="correo-footer">
        <h4>correo: fraganciasfyl@gmail.com</h4>
      </div>

      <div class="redes-footer">
        <a href="#"> <img src="../img/facebook.png" alt="facebook"></a>
        <a href="#"> <img src="../img/instagram.png" alt="instagram"></a>
        <a href="#"> <img src="../img/twitter.png" alt="twitter"></a>
      </div>

      <div class="telefono-footer">
        <h4>Telefonos: +57 350 8649626 - +57 322 2629494</h4>
      </div>

    </div>
  </footer>
  <!--aqui termina el footer-->
