<?php
if(isset($_POST['enviar'])){
    $id_categoria=$_POST['id_categoria'];
    $descripcion_categoria=$_POST['descripcion_categoria'];

    include("conexion.php");
    $con=conexion();
     $sql="INSERT INTO categorias (id_categoria, descripcion_categoria) VALUES( '$id_categoria', '$descripcion_categoria')";
     $resultado= mysqli_query($con,$sql);

     if($resultado){
        echo "La Información Ingresó correctamente a la Base de Datos";
        header("Location:categoriascrud.php");
     }else{
        echo "La Información NO Ingresó  a la Base de Datos";
        header("Location:categoriascrud.php");
     }
     
     
}



?>