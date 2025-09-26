<?php

include("conexion.php");
$con=conexion();

$id=$_GET['id'];

$sql="DELETE FROM clientes WHERE id_cliente='$id'";
$query=mysqli_query($con,$sql);

    if($query){
        Header("Location: clientecrud.php");
    }
?>