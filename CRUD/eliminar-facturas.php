<!--Eliminar en la base de datos-->
<?php

include("conexion.php");
$con=conexion();

$id=$_GET['id'];

$sql="DELETE FROM facturas WHERE id_factura='$id'";
$query=mysqli_query($con,$sql);

    if($query){
        Header("Location: facturascrud.php");
    }
?>