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

    $id_producto=$_GET['id'];
    $sql="SELECT * FROM productos WHERE id_producto='$id_producto'";
    $query=mysqli_query($con,$sql);

     $filas=mysqli_fetch_array($query);
    ?>
  
  <!--FORMULARIO PARA ACTUALIZAR DATOS DEL CLIENTE -->


      <!-- Se programa el Formulario para enviar los datos al script PHP correspondiente a través del método post -->
      <form action="update-productos.php" method="post">
        <input type="number" name="id_producto" id="id_producto" placeholder="Digite el id del producto" readonly VALUE="<?php echo  $filas['id_producto'] ?>"></br>
        <input type="text" name="descripcion_producto" id="descripcion_producto" placeholder="Digite la descripcion del producto" VALUE="<?php echo  $filas['descripcion_producto'] ?>"></br>
		<input type="number" name="precio" id="precio" placeholder="Digite el precio del producto" VALUE="<?php echo  $filas['precio'] ?>"></br>
        
        
        <div>
        <button type="submit" name="enviar" value="AGREGAR">Agregar</button>
        <button type="reset">Limpiar</button>
        </div>
        <!-- Botón para regresar a la Página de Inicio del CRUD -->
        <a class="regresar" href="productoscrud.php">Regresar</a>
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
  