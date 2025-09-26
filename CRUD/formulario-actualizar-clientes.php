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


      <!--Script PHP Actualizar cliente -->
      <?php
        include("conexion.php");
        $con=conexion();

    $id_cliente=$_GET['id'];
    $sql="SELECT * FROM clientes WHERE id_cliente='$id_cliente'";
    $query=mysqli_query($con,$sql);

     $filas=mysqli_fetch_array($query);
    ?>
  
  <!--FORMULARIO PARA ACTUALIZAR DATOS DEL CLIENTE -->


      <!-- Se programa el Formulario para enviar los datos al script PHP correspondiente a través del método post -->
      <form action="update-clientes.php" method="post">
        <input type="number" name="id_cliente" id="id_cliente" placeholder="Digite el id del cliente" readonly VALUE="<?php echo  $filas['id_cliente'] ?>"></br>
		<input type="text" name="tipo_documento" id="tipo_documento" placeholder="Digite el tipo de documento del cliente" VALUE="<?php echo  $filas['tipo_documento'] ?>"></br>
        <input type="text" name="nombres" id="nombres" placeholder="Digite el nombre del cliente" VALUE="<?php echo  $filas['nombres'] ?>"></br>
        <input type="text" name="apellidos" id="apellidos" placeholder="Digite el apellido del cliente" VALUE="<?php echo  $filas['apellidos'] ?>"></br>
        <input type="text" name="direccion" id="direccion" placeholder="Digite la direccion del cliente" VALUE="<?php echo  $filas['direccion'] ?>"></br>
        <input type="number" name="celular" id="celular" placeholder="Digite el celular del cliente" VALUE="<?php echo  $filas['celular'] ?>"></br>
        <input type="text" name="email" id="email" placeholder="Digite el email del cliente" VALUE="<?php echo  $filas['email'] ?>"></br>
        <input type="date" name="fecha_nacimiento" id="fecha_nacimiento" placeholder="Digite la fecha de nacimiento del cliente" VALUE="<?php echo  $filas['fecha_nacimiento'] ?>"></br>
        <div>
        <button type="submit" name="enviar" value="AGREGAR">Agregar</button>
        <button type="reset">Limpiar</button>
        </div>
        <!-- Botón para regresar a la Página de Inicio del CRUD -->
        <a class="regresar" href="clientescrud.php">Regresar</a>
      </form>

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
  