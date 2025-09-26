<?php
    include("conexion.php");
    $con=conexion();

    $id_proveedor=$_POST['id_proveedor'];
    $tipo_documento=$_POST['tipo_documento'];
    $nombres=$_POST['nombres'];
    $apellidos=$_POST['apellidos'];
    $direccion=$_POST['direccion'];
    $celula=$_POST['celular'];
    $email=$_POST['email'];
    
     
    $sql="UPDATE proveedores SET id_proveedor='$id_proveedor', tipo_documento='$tipo_documento',nombres='$nombres', apellidos='$spellidos', direccion='$direccion', celular='$celular', email='$email' WHERE id_proveedor='$id_proveedor'";
    
    $query=mysqli_query($con,$sql);

    if($query){
          Header("Location: proveedorescrud.php");
        }
    ?>