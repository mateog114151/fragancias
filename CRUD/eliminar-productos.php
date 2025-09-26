<!--Eliminar en la base de datos-->
<?php

include("conexion.php");
$con=conexion();

$id=$_GET['id'];

$sql="DELETE FROM productos WHERE id_producto='$id'";
$query=mysqli_query($con,$sql);

    if($query){
        Header("Location: productoscrud.php");
    }
?>