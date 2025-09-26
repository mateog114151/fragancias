<?php

include("conexion.php");
$con = conexion();

$id = $_GET['id'];

// Eliminar facturas asociadas al cliente
$sql_facturas = "DELETE FROM facturas WHERE id_cliente='$id'";
$query_facturas = mysqli_query($con, $sql_facturas);

// Después de eliminar las facturas, eliminar el cliente
$sql_cliente = "DELETE FROM clientes WHERE id_cliente='$id'";
$query_cliente = mysqli_query($con, $sql_cliente);

if ($query_cliente) {
    Header("Location: clientescrud.php");
}
?>