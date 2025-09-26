<?php
if(isset($_POST['enviar'])){
    $id_factura=$_POST['id_factura'];
    $fecha_factura=$_POST['fecha_factura'];
    $id_cliente=$_POST['id_cliente'];

    include("conexion.php");
    $con=conexion();
     $sql="INSERT INTO facturas (id_factura, fecha_factura, id_cliente) VALUES( '$id_factura', '$fecha_factura','$id_cliente')";
     $resultado= mysqli_query($con,$sql);

     if($resultado){
        echo "La Información Ingresó correctamente a la Base de Datos";
        header("Location:facturascrud.php");
     }else{
        echo "La Información NO Ingresó  a la Base de Datos";
        header("Location:facturascrud.php");
     }
     
     
}



?>