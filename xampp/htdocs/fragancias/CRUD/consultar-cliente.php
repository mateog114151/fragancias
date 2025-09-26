<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, maximum-scale=1.0, minimum-scale=1.0" />
    <meta http-equiv="X-UA-Compatible" content="IE=Chrome">
    <meta name="description" content="Página web de tiendas de lociones">
    <meta name="keywords" content="Lociones,fragancias,humectantes,Cremas">
    <meta name="author" content="Keiden Jimenez">
    <meta name="application-name" content="Tienda de perfumes">
    <meta name="generator" content="VSCode">
    <base href="Proyecto FRAGANCIAS F&L">
    <title>PET-Romaval-1</title>
    <link rel="stylesheet" type="text/css" href="../css/header.css">
    <link rel="stylesheet" type="text/css" href="../css/cuerpo.css">
    <link rel="stylesheet" type="text/css" href="../css/footer.css">
    <link rel="stylesheet" type="text/css" href="../css/card.css">
    <link rel="stylesheet" href="../css/estilocss.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&display=swap" rel="stylesheet">
</head>
<body>
  <header>
    <div class="header_content">
       <div class="img-logo">
            <img src="blob:c:\Users\Estudiante 24\Downloads\WhatsApp Image 2024-10-30 at 3.46.21 PM.jpeg" alt="Logo">
        </div>
        <div class="logo">
            <h1 class=".roboto-thin"><b>TIENDA DE FRAGANCIAS F&L</b> TIENDA DE LOCIONES</h1>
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
  

 
  <main class="foto-portada">
    <article class="info-portada">
        <h1>TIENDA DE LOCIONES FRAGANCIAS F&L</h1>
        <p>"Siente la magia en cada gota"</p>
    </article>
  </main>



  <h1 class="titulotabla">cliente</h1>
        
        
  <div class="buscar">
                <div class="buscar1">
                <a class="botontabla" href="clientecrud.php">Volver</a>
                </div>
               
        </div>
        
        
        <table>
                <thead>
                
                <?php
                
                        include("conexion.php");
                        $con=conexion();
                        $id=$_POST['id_cliente'];
               
                        $sql="SELECT id_paciente, nombre_clientee, fecha_nacimiento, ,FROM pacientes where id_paciente='$id'";
                        $resultado=mysqli_query($con,$sql);
                ?>
                        <tr>
                                <th>Id Cliente</th>
                                <th>Nombre Cliente</th>
                                <th>Fecha Nacimiento</th>
                                <th>Numero de identificacion</th>
                                <th colspan="2">Acciones BD</th>
                        </tr>        
                </thead>
                <tbody>
                        <?php
                        
                        while($filas=mysqli_fetch_assoc($resultado)){
                        ?>
                        <tr>
                                
                                <td><?php echo $filas['id_cliente'] ?></td>
                                <td><?php echo $filas['nombre_cliente'] ?></td>
                                <td><?php echo $filas['fecha_nacimiento'] ?></td>
                                <td><?php echo $filas['Numero de identificacion'] ?></td>
                                <td><?php echo $filas[''] ?></td>
                                <td><a class="botontabla" href="actualizar-contacto.php?id=<?php echo $filas['id_cliente'] ?>">Editar</a></td>
                                <td><a class="botontabla" href="eliminar-cliente.php?id=<?php echo $filas['id_cliente'] ?>">Eliminar</a></td>
                        </tr>
                        <?php
                        }
                        ?>
                </tbody>
        </table>


  <!--aqui empieza el footer-->
  <footer class="content-footer">

    <div class="logo-footer">
      <h1><b>FRAGANCIAS F&L</b> TIENDA DE PERFUMES</h1>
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
        <h4>Telefonos: +57 310 3479227 - +57 304 6493452</h4>
      </div>

    </div>
  </footer>
  <!--aqui termina el footer-->
