<?php
    include("conexion.php");
    $con=conexion();

    $id_producto=$_POST['id_producto'];
    $desccripcion_producto=$_POST['desccripcion_producto'];
    $precio=$_POST['precio'];
    
     
    $sql="UPDATE productos SET id_producto='$id_producto', descripcion_producto='$descripcion_producto',precio='$precio' WHERE id_producto='$id_producto'";
    
    $query=mysqli_query($con,$sql);

    if($query){
          Header("Location: produsctoscrud.php");
        }
    ?>