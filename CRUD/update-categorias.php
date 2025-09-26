<?php
    include("conexion.php");
    $con=conexion();

    $id_categoria=$_POST['id_categoria'];
    $descripcion_categoria=$_POST['descripcion_categoria'];
    
    
     
    $sql="UPDATE categorias SET id_categoria='$id_cstegoria', descripcion_categoria='$descripcion_categoria' WHERE id_categoria='$id_categoria'";
    
    $query=mysqli_query($con,$sql);

    if($query){
          Header("Location: categoriascrud.php");
        }
    ?>