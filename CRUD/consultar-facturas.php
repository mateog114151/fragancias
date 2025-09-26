<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8" />
		<meta http-equiv="X-UA-Compatible" content="IE=edge" />
		<meta
			name="viewport"
			content="width=device-width, initial-scale=1.0"
		/>
		<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400..900;1,400..900&display=swap" rel="stylesheet">
		<link rel="stylesheet" type="text/css" href="../styles.css">
		<link rel="stylesheet" type="text/css" href="../estilo.css">
		<link rel="stylesheet" type="text/css" href="../estilocss.css">
		<title>F&L</title>
		
	
</head>

<body>
		<header>
	

			<div class="container-navbar">
				<nav class="navbar container">
					<a href="/index.html">
						<div class="logo">
							<img src="../img/logo.png"  alt="Logo">
						</div>		
					</a>
					
					
					<i class="fa-solid fa-bars"></i>
					<ul class="menu">
					<li><a href="../index.html">INICIO</a></li>
						<li><a href="../Productos.html">PRODUCTOS</a></li>
						<li><a href="../Nosotros.html">NOSOTROS</a></li>
						<li><a href="../Productos.html">CATALOGO</a></li>
						<li><a href="#contacto">CONTACTOS</a></li>
					</ul>
							
					<a class="button" href="../Login.html">Inicio Sesion</a>
					<a class="button" href="../registro.html">Registro</a>
					
				</nav>
			</div>
			</div>

  </header>
  <br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
  <h1 class="titulotabla"> Facturas Lociones</h1>
        
        
  <div class="buscar">
                <div class="buscar1">
                <a class="botontabla" href="facturascrud.php">Volver</a>
                </div>
               
        </div>
        
        <!--Tabla HTML para desplegar la información resultado de la consulta realizada a la Base de datos -->
        <table>
                <thead>
                <!--Botón de Enlace al Formulario para agregar un Contacto -->
                <?php
                //Solicitud de conexión a la base de datos
                        include("conexion.php");
                        $con=conexion();
                        $id=$_POST['id_factura'];
                //Se realiza consulta a la base de datos
                        $sql="SELECT * FROM facturas where id_factura='$id'";
                        $resultado=mysqli_query($con,$sql);
                ?>
                        <tr>
                                <th>id_factura</th>
								<th>fecha_factura</th>
                                <th>id_cliente1</th>
                                
                                <th colspan="2">Acciones BD</th>
                        </tr>        
                </thead>
                <tbody>
                        <?php
                        //estructura de repetición para almacenar en el arreglo la información proporcionada por cada registro de la base de datos
                        while($filas=mysqli_fetch_assoc($resultado)){
                        ?>
                        <tr>
                                <!--Despliegue de la Información de cada registro de la BD en la Tabla HTML -->
                                <td><?php echo $filas['id_factura'] ?></td>
								<td><?php echo $filas['fecha_factura'] ?></td>
                                <td><?php echo $filas['id_cliente'] ?></td>
                                
                                <td><a class="botontabla" href="actualizar-facturas.php?id=<?php echo $filas['id_factura'] ?>">Editar</a></td>
                                <td><a class="botontabla" href="eliminar-facturas.php?id=<?php echo $filas['id_factura'] ?>">Eliminar</a></td>
                        </tr>
                        <?php
                        }
                        ?>
                </tbody>
        </table>



  <!--aqui empieza el footer-->
 <footer class="footer" id="contacto" >
			<div class="container container-footer">
				<div class="menu-footer">
					<div class="logo-1">
						<img src="../img/logo.png" alt="Logo">
					</div>	
					<div class="contact-info">
						<p class="title-footer">Información de Contacto</p>
						<ul>
							<li>
								Dirección: La esperanza calle 21 # 31-33
							</li>
							<li>Teléfono: 3234339389</li>
							<li>EmaiL: F&L@support.com</li>
						</ul>
						<div class="social-icons">
							<span class="facebook">
								<i class="fa-brands fa-facebook-f"></i>
							</span>
							<span class="twitter">
								<i class="fa-brands fa-twitter"></i>
							</span>
							<span class="youtube">
								<i class="fa-brands fa-youtube"></i>
							</span>
							<span class="pinterest">
								<i class="fa-brands fa-pinterest-p"></i>
							</span>
							<span class="instagram">
								<i class="fa-brands fa-instagram"></i>
							</span>
						</div>
					</div>

					<div class="information">
						<p class="title-footer" id="Contacto">Información</p>
						<ul>
							<li><a href="#">Acerca de Nosotros</a></li>
							<li><a href="#">Politicas de Privacidad</a></li>
							<li><a href="#">Términos y condiciones</a></li>
							<li><a href="#">Contactános</a></li>
						</ul>
					</div>

					

					
				</div>

			</div>
		</footer>
  <!--aqui termina el footer-->
  