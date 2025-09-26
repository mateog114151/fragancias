<?php
include("conexion.php");
$con = conexion();

$id = $_GET['id'];

// Eliminar productos relacionados
$sql_delete_products = "DELETE FROM productos WHERE id_categoria='$id'";
mysqli_query($con, $sql_delete_products);

// Eliminar la categoría
$sql_delete_category = "DELETE FROM categorias WHERE id_categoria='$id'";
$query = mysqli_query($con, $sql_delete_category);

if ($query) {
    Header("Location: categoriascrud.php");
}
?>