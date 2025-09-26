<?php
    include("conexion.php");
    $con=conexion();

    $id_factura=$_POST['id_factura'];
    $fecha_factura=$_POST['fecha_factura'];
    
    
     
    $sql="UPDATE facturas SET id_factura='$id_producto', fecha_factura='$fecha_factura' WHERE id_factura='$id_factura'";
    
    $query=mysqli_query($con,$sql);

    if($query){
          Header("Location: facturascrud.php");
        }
    ?>