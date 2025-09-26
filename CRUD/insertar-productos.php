<?php
if(isset($_POST['enviar'])){
    $id_producto=$_POST['id_producto'];
    $descripcion_producto=$_POST['descripcion_producto'];
    $precio=$_POST['precio'];
    $id_categoria=$_POST['id_categoria'];
    $id_proveedor=$_POST['id_proveedor'];

    include("conexion.php");
    $con=conexion();
     $sql="INSERT INTO productos (id_producto, descripcion_producto , precio, id_categoria, id_proveedor) VALUES( '$id_producto','$descripcion_producto','$precio','$id_categoria','$id_proveedor')";
     $resultado= mysqli_query($con,$sql);

     if($resultado){
        echo "La Información Ingresó correctamente a la Base de Datos";
        header("Location:productoscrud.php");
     }else{
        echo "La Información NO Ingresó  a la Base de Datos";
        header("Location:productos-crud.php");
     }
     
     
}



?>