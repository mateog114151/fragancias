<!--Eliminar en la base de datos-->
<?php

include("conexion.php");
$con=conexion();

$id=$_GET['id'];

$sql="DELETE FROM proveedores WHERE id_proveedor='$id'";
$query=mysqli_query($con,$sql);

    if($query){
        Header("Location: proveedorescrud.php");
    }
?>